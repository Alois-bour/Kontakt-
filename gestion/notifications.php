<?php
// Notifications sur les appareils de Kontaktcom (Web Push : RFC 8030, 8291 et 8292), sans bibliothèque.
// Le message est chiffré pour l'appareil : Apple, Google ou Mozilla le transportent sans pouvoir le lire.
// Chargé aussi par devis.php et matin.php : un échec ici ne doit jamais empêcher une demande ou un e-mail de passer.
declare(strict_types=1);
require_once __DIR__ . '/acces.php';

const APPAREILS_MAX = 10;
/** Services d'envoi des navigateurs. Toute autre adresse est refusée. */
const SERVICES_PUSH = '/\A(fcm\.googleapis\.com|([a-z0-9-]+\.)*push\.apple\.com|([a-z0-9-]+\.)*push\.services\.mozilla\.com|([a-z0-9-]+\.)*notify\.windows\.com)\z/';

function b64url(string $o): string { return rtrim(strtr(base64_encode($o), '+/', '-_'), '='); }
function deB64url(string $t): string { return (string) base64_decode(strtr($t, '-_', '+/')); }

function lireNotifications(): array
{
    $n = json_decode((string) @file_get_contents(dossierPrive() . '/notifications.json'), true);
    return (is_array($n) ? $n : []) + ['cle' => '', 'publique' => '', 'appareils' => []];
}
function ecrireNotifications(array $n): void { ecrireFichier(dossierPrive() . '/notifications.json', $n); }

/** Point public d'une clé P-256, non compressé (65 octets). */
function pointPublic(OpenSSLAsymmetricKey $cle): string
{
    $ec = openssl_pkey_get_details($cle)['ec'];
    return "\x04" . str_pad($ec['x'], 32, "\0", STR_PAD_LEFT) . str_pad($ec['y'], 32, "\0", STR_PAD_LEFT);
}

function cleNeuve(): OpenSSLAsymmetricKey
{
    return openssl_pkey_new(['private_key_type' => OPENSSL_KEYTYPE_EC, 'curve_name' => 'prime256v1']) ?: throw new RuntimeException('Le serveur ne sait pas créer de clé.');
}

/** Clé qui identifie ce site auprès des services d'envoi, créée une seule fois. */
function clePublique(): string
{
    $n = lireNotifications();
    if ($n['publique'] === '') {
        $cle = cleNeuve();
        if (!openssl_pkey_export($cle, $pem)) throw new RuntimeException('La clé ne peut pas être enregistrée.');
        $n['cle'] = $pem;
        $n['publique'] = b64url(pointPublic($cle));
        ecrireNotifications($n);
    }
    return $n['publique'];
}

function hoteAccepte(string $adresse): bool
{
    $u = parse_url($adresse);
    if (!is_array($u) || isset($u['user']) || isset($u['pass'])) return false;
    // Service d'essai, seulement s'il est écrit dans les réglages du serveur.
    if (isset(reglages()['push_essai']) && str_starts_with($adresse, reglages()['push_essai'])) return true;
    return ($u['scheme'] ?? '') === 'https' && !isset($u['port']) && preg_match(SERVICES_PUSH, $u['host'] ?? '') === 1;
}

/** Chiffre un message pour un appareil (aes128gcm). La clé et le sel ne servent qu'une fois. */
function chiffrer(string $message, string $pointAppareil, string $secret, ?OpenSSLAsymmetricKey $ephemere = null, ?string $sel = null): string
{
    $ephemere ??= cleNeuve();
    $sel ??= random_bytes(16);
    $moi = pointPublic($ephemere);
    // Enveloppe SubjectPublicKeyInfo d'un point P-256.
    $pem = "-----BEGIN PUBLIC KEY-----\n" . chunk_split(base64_encode(hex2bin('3059301306072a8648ce3d020106082a8648ce3d030107034200') . $pointAppareil), 64, "\n") . "-----END PUBLIC KEY-----\n";
    $lui = openssl_pkey_get_public($pem);
    $commun = $lui ? openssl_pkey_derive($lui, $ephemere, 32) : false;
    if ($commun === false) throw new RuntimeException('Clé d’appareil invalide.');
    $ikm = hash_hkdf('sha256', $commun, 32, "WebPush: info\0" . $pointAppareil . $moi, $secret);
    $cle = hash_hkdf('sha256', $ikm, 16, "Content-Encoding: aes128gcm\0", $sel);
    $nonce = hash_hkdf('sha256', $ikm, 12, "Content-Encoding: nonce\0", $sel);
    $chiffre = openssl_encrypt($message . "\x02", 'aes-128-gcm', $cle, OPENSSL_RAW_DATA, $nonce, $etiquette);
    if ($chiffre === false) throw new RuntimeException('Le message ne peut pas être chiffré.');
    return $sel . pack('N', 4096) . chr(65) . $moi . $chiffre . $etiquette;
}

/** Jeton signé demandé par les services d'envoi (VAPID, ES256). */
function jetonVapid(string $adresse, string $pem): string
{
    $u = parse_url($adresse);
    $origine = "$u[scheme]://$u[host]" . (isset($u['port']) ? ":$u[port]" : '');
    $t = b64url('{"typ":"JWT","alg":"ES256"}') . '.' . b64url(json_encode(['aud' => $origine, 'exp' => time() + 12 * 3600, 'sub' => 'mailto:contact@kontaktcom.fr'], JSON_UNESCAPED_SLASHES));
    if (!openssl_sign($t, $der, $pem, OPENSSL_ALGO_SHA256)) throw new RuntimeException('Le jeton ne peut pas être signé.');
    // OpenSSL rend une séquence DER de deux entiers ; le jeton veut les deux nombres sur 32 octets.
    $i = 3;
    $lire = function () use ($der, &$i): string {
        $l = ord($der[$i]);
        $n = substr($der, $i + 1, $l);
        $i += $l + 2;
        return str_pad(ltrim($n, "\0"), 32, "\0", STR_PAD_LEFT);
    };
    return $t . '.' . b64url($lire() . $lire());
}

/**
 * Envoie une notification à tous les appareils, en parallèle. Un appareil qui n'existe plus est retiré.
 * @param array{titre:string,texte:string,url:string,nombre?:int} $message
 * @return int nombre d'appareils atteints
 */
function notifier(array $message, int $limite = 8): int
{
    $n = lireNotifications();
    if (!$n['appareils']) return 0;
    $corps = json_encode($message, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    $multi = curl_multi_init();
    $envois = [];
    foreach ($n['appareils'] as $a) {
        try {
            $c = curl_init($a['adresse']);
            curl_setopt_array($c, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => min(4, $limite), CURLOPT_TIMEOUT => $limite, CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_POSTFIELDS => chiffrer($corps, deB64url($a['p256dh']), deB64url($a['auth'])),
                CURLOPT_HTTPHEADER => ['Content-Type: application/octet-stream', 'Content-Encoding: aes128gcm', 'TTL: 86400', 'Urgency: high', 'Expect:', 'Authorization: vapid t=' . jetonVapid($a['adresse'], $n['cle']) . ', k=' . $n['publique']]]);
            curl_multi_add_handle($multi, $c);
            $envois[$a['id']] = $c;
        } catch (Throwable $t) {
            error_log('gestion : notification, ' . $t->getMessage());
        }
    }
    do {
        curl_multi_exec($multi, $reste);
        if ($reste) curl_multi_select($multi, 0.5);
    } while ($reste);
    $atteints = 0;
    $partis = [];
    foreach ($envois as $id => $c) {
        $code = (int) curl_getinfo($c, CURLINFO_RESPONSE_CODE);
        if ($code >= 200 && $code < 300) $atteints++;
        elseif ($code === 404 || $code === 410) $partis[] = $id;
        else error_log("gestion : notification refusée ($code) " . mb_substr((string) curl_multi_getcontent($c), 0, 200));
    }
    if ($partis) {
        // Relu juste avant d'écrire : un appareil ajouté pendant l'envoi est gardé.
        $n = lireNotifications();
        $n['appareils'] = array_values(array_filter($n['appareils'], fn($a) => !in_array($a['id'], $partis, true)));
        ecrireNotifications($n);
    }
    return $atteints;
}

/** Prévient d'une nouvelle demande, une fois la réponse partie vers le client. Sans nom : l'écran verrouillé peut être vu. */
function annoncerDemande(string $reference, string $projet): void
{
    if (!lireNotifications()['appareils']) return;
    register_shutdown_function(function () use ($reference, $projet) {
        try {
            // Sans l'une de ces fonctions, le client attendrait la fin de l'envoi : on le limite alors à trois secondes.
            $libre = true;
            if (function_exists('fastcgi_finish_request')) fastcgi_finish_request();
            elseif (function_exists('litespeed_finish_request')) litespeed_finish_request();
            else $libre = false;
            $attente = count(array_filter(lireDemandes(), fn($d) => $d['etat'] === 'a-repondre' || aRelancer($d)));
            notifier(['titre' => 'Nouvelle demande de devis', 'texte' => $projet, 'url' => "/gestion/?page=demande&ref=$reference", 'nombre' => $attente], $libre ? 8 : 3);
        } catch (Throwable $t) {
            error_log('devis.php : notification, ' . $t->getMessage());
        }
    });
}
