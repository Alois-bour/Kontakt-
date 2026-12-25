<?php
// Réglages, session et connexion de l'administration. Les secrets restent à côté du dossier public (voir docs/back-office.md).
declare(strict_types=1);

const INACTIVITE = 4 * 3600;
const DUREE_MAX = 12 * 3600;
const ESSAIS_ADRESSE = 5;
const ESSAIS_TOTAL = 40;

function dossierPublic(): string { return dirname(__DIR__); }
function fichierReglages(): string { return dirname(dossierPublic()) . '/kontaktcom-gestion.php'; }

/** Dossier privé : sessions, essais de connexion, copies des fichiers lus. */
function dossierPrive(string $sous = ''): string
{
    $d = dirname(dossierPublic()) . '/kontaktcom-gestion' . ($sous === '' ? '' : "/$sous");
    if (!is_dir($d) && !@mkdir($d, 0700, true) && !is_dir($d)) {
        throw new RuntimeException('Le dossier privé de l’administration ne peut pas être créé.');
    }
    return $d;
}

/** Écrit à part, puis met en place d'un coup : une coupure ne laisse pas de fichier abîmé. */
function ecrireFichier(string $fichier, array $contenu): void
{
    $neuf = $fichier . '.' . bin2hex(random_bytes(4));
    $json = json_encode($contenu, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
    if (file_put_contents($neuf, $json) !== strlen($json) || !chmod($neuf, 0600) || !rename($neuf, $fichier)) {
        @unlink($neuf);
        throw new RuntimeException('Le fichier ne peut pas être écrit.');
    }
}

function reglages(): ?array
{
    static $r = false;
    if ($r === false) {
        $r = is_file(fichierReglages()) ? require fichierReglages() : null;
        if (!is_array($r) || empty($r['mot_de_passe']) || empty($r['cle_github'])) $r = null;
    }
    return $r;
}

function enHttps(): bool
{
    return ($_SERVER['HTTPS'] ?? '') === 'on' || ($_SERVER['HTTPS'] ?? '') === '1' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

function ouvrirSession(): void
{
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.gc_maxlifetime', (string) DUREE_MAX);
    ini_set('session.gc_probability', '1');
    ini_set('session.gc_divisor', '50');
    session_save_path(dossierPrive('sessions'));
    session_name('kc_gestion');
    // « Lax » : le lien reçu par e-mail ouvre la fiche sans redemander la connexion. Les envois sont protégés par le jeton.
    session_set_cookie_params(['lifetime' => 0, 'path' => '/gestion/', 'secure' => enHttps(), 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
    $t = time();
    // Un mot de passe changé ferme toutes les sessions ouvertes.
    if (isset($_SESSION['debut']) && ($t - $_SESSION['debut'] > DUREE_MAX || $t - $_SESSION['vu'] > INACTIVITE || $_SESSION['empreinte'] !== empreinte())) {
        fermerSession();
        session_start();
        session_regenerate_id(true);
    }
    if (isset($_SESSION['debut'])) $_SESSION['vu'] = $t;
    $_SESSION['jeton'] ??= bin2hex(random_bytes(24));
}

function empreinte(): string { return hash('sha256', reglages()['mot_de_passe'] . (reglages()['code'] ?? '')); }
function connecte(): bool { return isset($_SESSION['debut']); }
function fermerSession(): void { $_SESSION = []; session_destroy(); }

/** Refuse un envoi qui ne vient pas d'un formulaire de l'administration. */
function verifierJeton(): bool { return is_string($_POST['jeton'] ?? null) && hash_equals($_SESSION['jeton'], $_POST['jeton']); }

/** Lit et modifie le registre des essais sous verrou : deux requêtes simultanées ne peuvent pas se doubler. */
function registre(callable $agir): mixed
{
    $f = fopen(dossierPrive() . '/essais.json', 'c+');
    if (!$f || !flock($f, LOCK_EX)) throw new RuntimeException('Le registre des connexions est illisible.');
    $d = json_decode((string) stream_get_contents($f), true) ?: [];
    $d['echecs'] = array_values(array_filter($d['echecs'] ?? [], fn($e) => $e[0] > time() - 3600));
    $retour = $agir($d);
    ftruncate($f, 0);
    rewind($f);
    fwrite($f, json_encode($d));
    fclose($f);
    return $retour;
}

/** Appareil déjà connecté : un témoin signé, qui ne donne aucun accès mais échappe à la limite commune. */
function signerAppareil(string $id): string { return "$id." . hash_hmac('sha256', "appareil $id", reglages()['mot_de_passe']); }
function appareilConnu(): ?string
{
    $t = $_COOKIE['kc_appareil'] ?? null;
    if (!is_string($t) || !preg_match('/\A([a-f0-9]{32})\.[a-f0-9]{64}\z/', $t, $m)) return null;
    return hash_equals(signerAppareil($m[1]), $t) ? $m[1] : null;
}

/** Tente une connexion. Rend null si elle réussit, sinon le message à afficher. */
function seConnecter(string $motDePasse, string $code): ?string
{
    $secret = reglages()['code'] ?? null;
    $pas = $secret ? pasDuCode($secret, $code) : null;
    $appareil = appareilConnu();
    $adresse = substr(hash('sha256', ($appareil ?? $_SERVER['REMOTE_ADDR'] ?? '') . reglages()['mot_de_passe']), 0, 16);
    // La limite commune freine une attaque venue de partout, sans enfermer dehors le propriétaire :
    // un appareil déjà connecté, ou un code de téléphone juste, passe encore.
    $reconnu = $appareil !== null || $pas !== null;
    // L'essai est compté avant d'être vérifié, puis effacé s'il réussit.
    $refus = registre(function (array &$d) use ($adresse, $reconnu) {
        $ici = array_filter($d['echecs'], fn($e) => $e[1] === $adresse && $e[0] > time() - 900);
        if (count($ici) >= ESSAIS_ADRESSE) return 'Trop d’essais. Attendez un quart d’heure, puis réessayez.';
        if (!$reconnu && count($d['echecs']) >= ESSAIS_TOTAL) return 'Trop d’essais venus d’autres appareils. Connectez-vous depuis un appareil déjà utilisé, ou attendez une heure.';
        $d['echecs'] = array_slice([...$d['echecs'], [time(), $adresse]], -500);
        return null;
    });
    if ($refus !== null) return $refus;
    $bon = password_verify($motDePasse, reglages()['mot_de_passe']);
    if ($secret) {
        // Un code ne sert qu'une fois.
        $bon = $bon && $pas !== null && registre(function (array &$d) use ($pas) {
            if ($pas <= ($d['pas'] ?? 0)) return false;
            $d['pas'] = $pas;
            return true;
        });
    }
    if (!$bon) return $secret ? 'Mot de passe ou code incorrect.' : 'Mot de passe incorrect.';
    registre(function (array &$d) use ($adresse) { $d['echecs'] = array_values(array_filter($d['echecs'], fn($e) => $e[1] !== $adresse)); });
    setcookie('kc_appareil', signerAppareil($appareil ?? bin2hex(random_bytes(16))), ['expires' => time() + 180 * 86400, 'path' => '/gestion/', 'secure' => enHttps(), 'httponly' => true, 'samesite' => 'Lax']);
    session_regenerate_id(true);
    $_SESSION = ['debut' => time(), 'vu' => time(), 'empreinte' => empreinte(), 'jeton' => bin2hex(random_bytes(24))];
    return null;
}

/* Code à usage unique d'une application d'authentification (RFC 6238, 6 chiffres, 30 secondes). */
const BASE32 = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
function codeA(string $secret, int $pas): string
{
    $bits = '';
    foreach (str_split($secret) as $c) $bits .= str_pad(decbin((int) strpos(BASE32, $c)), 5, '0', STR_PAD_LEFT);
    $cle = '';
    foreach (str_split($bits, 8) as $o) if (strlen($o) === 8) $cle .= chr(bindec($o));
    $h = hash_hmac('sha1', pack('J', $pas), $cle, true);
    $i = ord($h[19]) & 15;
    return str_pad((string) ((unpack('N', substr($h, $i, 4))[1] & 0x7fffffff) % 1000000), 6, '0', STR_PAD_LEFT);
}
function pasDuCode(string $secret, string $code): ?int
{
    $code = preg_replace('/\D/', '', $code);
    $maintenant = intdiv(time(), 30);
    foreach ([$maintenant, $maintenant - 1, $maintenant + 1] as $pas) if (hash_equals(codeA($secret, $pas), $code)) return $pas;
    return null;
}
