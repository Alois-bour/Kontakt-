<?php
// Reçoit le formulaire de devis et l'envoie par e-mail, puis en accuse réception au client.
// Si l'administration est installée, la demande y est aussi gardée, hors du dossier public (gestion/demandes.php).
// Réglages : fichier « kontaktcom-devis.php » placé à côté du dossier public, hors du dépôt (voir README).
declare(strict_types=1);

// $consigne : le message dit quoi faire, le formulaire l'affiche tel quel.
function repondre(int $code, string $message, bool $consigne = false, ?string $recu = null): never
{
    http_response_code($code);
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex');
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        header('Content-Type: application/json; charset=utf-8');
        exit(json_encode(['message' => $message, 'consigne' => $consigne, 'recu' => $recu], JSON_UNESCAPED_UNICODE));
    }
    // Navigateur sans JavaScript
    header('Content-Type: text/html; charset=utf-8');
    $texte = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    exit("<!doctype html><html lang=\"fr\"><meta charset=\"utf-8\"><meta name=\"viewport\" content=\"width=device-width\"><title>Demande de devis | Kontaktcom</title><body style=\"font:1.1rem/1.6 sans-serif;max-width:40rem;margin:4rem auto;padding:0 1.25rem\"><h1>Demande de devis</h1><p>$texte</p><p><a href=\"/devis/\">Revenir au formulaire</a></p></body></html>");
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    repondre(405, 'Utilisez le formulaire pour envoyer votre demande.');
}

// Refuse les envois lancés depuis un autre site.
$origine = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origine !== '') {
    $hote = parse_url($origine, PHP_URL_HOST);
    if ($hote !== parse_url('http://' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST)) {
        repondre(403, 'Envoi refusé.');
    }
}

// Empreinte du visiteur pour l'heure en cours, ou null si son adresse ne le distingue pas des autres.
function empreinteVisiteur(string $sel): ?string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    // Adresse interne : le serveur voit un relais, pas le visiteur. Le limiter bloquerait tout le monde.
    if ($ip === ($_SERVER['SERVER_ADDR'] ?? null) || !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
        return null;
    }
    // En IPv6, un même accès dispose de milliards d'adresses : seule sa première moitié compte.
    $octets = (string) inet_pton($ip);
    return substr(hash_hmac('sha256', strlen($octets) === 16 ? substr($octets, 0, 8) : $octets, $sel), 0, 16);
}

// Compte les envois de l'heure en cours, par visiteur puis tous ensemble. Rend null si celui-ci passe, sinon la limite
// atteinte : « visiteur » ou « tous ». Un envoi refusé ne compte pas : un visiteur bloqué ne peut pas bloquer les autres.
// Le registre ne contient aucune adresse, seulement des empreintes. Sa clé change chaque heure et tout est alors effacé.
// S'il est illisible, la réponse est $sinon.
function limiteAtteinte(string $quoi, int $parVisiteur, int $enTout, ?string $sinon): ?string
{
    $f = @fopen(sys_get_temp_dir() . "/kontaktcom-limite-$quoi-" . substr(sha1(__DIR__), 0, 12), 'c+');
    if (!$f || !flock($f, LOCK_EX)) {
        return $sinon;
    }
    $heure = date('YmdH');
    $r = json_decode((string) stream_get_contents($f), true);
    if (($r['heure'] ?? null) !== $heure) {
        $r = ['heure' => $heure, 'sel' => bin2hex(random_bytes(16)), 'total' => 0, 'visiteurs' => []];
    }
    $qui = empreinteVisiteur($r['sel']);
    $limite = match (true) {
        $qui !== null && ($r['visiteurs'][$qui] ?? 0) >= $parVisiteur => 'visiteur',
        $r['total'] >= $enTout => 'tous',
        default => null,
    };
    if ($limite === null) {
        $r['total']++;
        if ($qui !== null) {
            $r['visiteurs'][$qui] = ($r['visiteurs'][$qui] ?? 0) + 1;
        }
        ftruncate($f, 0);
        rewind($f);
        fwrite($f, json_encode($r));
        @chmod(stream_get_meta_data($f)['uri'], 0600);
    }
    fclose($f);
    return $limite;
}

function champ(string $nom, int $max, bool $multiligne = false): string
{
    $v = $_POST[$nom] ?? '';
    if (!is_string($v) || !mb_check_encoding($v, 'UTF-8')) {
        return '';
    }
    // Les champs d'une ligne perdent leurs retours : ils ne peuvent pas ajouter d'en-têtes à l'e-mail.
    $v = $multiligne
        ? preg_replace('/[^\P{C}\n\t]/u', '', str_replace(["\r\n", "\r"], "\n", $v))
        : preg_replace('/[\p{C}\s]+/u', ' ', $v);
    return mb_substr(trim((string) $v), 0, $max);
}

require_once __DIR__ . '/emails-devis.php';
require_once __DIR__ . '/recu-devis.php';

// Champ piège, invisible pour les visiteurs : rempli, il signale un robot.
if (champ('site_perso', 200) !== '') {
    repondre(400, 'Envoi refusé.');
}
// Temps passé sur la page, mesuré par le navigateur. Personne ne remplit ce formulaire en moins de trois secondes.
$duree = champ('duree', 12);
if (ctype_digit($duree) && (int) $duree < 3000) {
    // Pas de code 429 : o2switch le retient et le navigateur attend plus d'une minute.
    repondre(400, 'L’envoi était trop rapide. Attendez quelques secondes, puis réessayez.', true);
}

$projets = ['site' => 'Site internet', 'vente' => 'Site de vente en ligne', 'logiciel' => 'Logiciel métier', 'les-deux' => 'Site et logiciel', 'maintenance' => 'Maintenance', 'a-definir' => 'À définir'];
$projet = $projets[champ('projet', 20)] ?? '';
$profil = champ('profil', 50);
$besoin = champ('besoin', 5000, true);
$nom = champ('nom', 150);
$email = filter_var(champ('email', 254), FILTER_VALIDATE_EMAIL);
if ($projet === '' || $profil === '' || $besoin === '' || $nom === '' || $email === false) {
    repondre(422, 'Certains champs obligatoires sont vides ou invalides.');
}

$fichier = dirname(__DIR__) . '/kontaktcom-devis.php';
$reglages = is_file($fichier) ? require $fichier : null;
$destinataire = filter_var($reglages['destinataire'] ?? '', FILTER_VALIDATE_EMAIL);
$expediteur = filter_var($reglages['expediteur'] ?? '', FILTER_VALIDATE_EMAIL);
if (!$destinataire || !$expediteur) {
    error_log('devis.php : réglages absents ou invalides');
    repondre(503, 'L’envoi est momentanément indisponible.');
}

// Au plus 5 demandes par visiteur et 60 en tout, par heure. Registre illisible : la demande passe, mieux vaut un robot qu'un client perdu.
$limite = limiteAtteinte('demandes', 5, 60, null);
if ($limite !== null) {
    $raison = $limite === 'visiteur' ? 'Vous avez déjà envoyé plusieurs demandes.' : 'Trop de demandes arrivent en ce moment.';
    repondre(400, "$raison Réessayez dans une heure, ou écrivez à contact@kontaktcom.fr.", true);
}

$reference = 'KC-' . strtoupper(bin2hex(random_bytes(5)));
$lignes = [
    'Projet' => $projet,
    'Profil' => $profil,
    'Nom' => $nom,
    'Structure' => champ('structure', 150),
    'E-mail' => $email,
    'Téléphone' => champ('telephone', 30),
    'Budget' => champ('budget', 100),
    'Échéance' => champ('echeance', 100),
];
// Sans JavaScript, la durée manque : la demande arrive quand même, avec un avertissement.
if (!ctype_digit($duree)) {
    $lignes['À vérifier'] = 'Envoyée sans JavaScript. C’est parfois le signe d’un robot.';
}
// La fiche est un confort : si elle ne peut pas être écrite, l'e-mail part quand même.
$fiche = false;
try {
    require_once __DIR__ . '/gestion/demandes.php';
    $fiche = conserverDemande($reference, $lignes, $besoin);
} catch (Throwable $t) {
    error_log('devis.php : fiche non enregistrée, ' . $t->getMessage());
}
[$texte, $miseEnPage] = notificationAgence($lignes, $besoin, $reference, $fiche ? "https://kontaktcom.fr/gestion/?page=demande&ref=$reference" : null);
$envoye = envoyer(
    $destinataire,
    $expediteur,
    "[$reference] Demande de devis · $projet · $nom",
    $texte,
    $miseEnPage,
    ['Reply-To' => $email],
);
if (!$envoye) {
    error_log('devis.php : échec de mail()');
    // Le client est invité à recommencer : sa première fiche ferait doublon.
    if ($fiche) @unlink(fichierDemande($reference));
    repondre(500, 'L’envoi n’a pas abouti.');
}

// Notification sur le téléphone de l'agence : préparée ici, envoyée après la réponse au client.
if ($fiche) {
    try {
        require_once __DIR__ . '/gestion/notifications.php';
        annoncerDemande($reference, $projet);
    } catch (Throwable $t) {
        error_log('devis.php : notification, ' . $t->getMessage());
    }
}

// L'e-mail à l'agence a été accepté. Ne jamais inciter à renvoyer en cas d'échec de l'accusé.
if (limiteAtteinte('accuses', 3, 30, 'tous') === null) {
    [$accuse, $accuseHtml] = accuseClient($projet, $reference);
    envoyer($email, $expediteur, "Votre demande de devis a bien été reçue · $reference", $accuse, $accuseHtml,
        ['Auto-Submitted' => 'auto-replied', 'Reply-To' => 'contact@kontaktcom.fr'])
        || error_log("devis.php : échec de l'accusé de réception");
}

$recu = creerRecu($reference);
header('Cache-Control: no-store');
if ($recu !== null && !str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
    header('Location: /devis/confirmation/?recu=' . $recu, true, 303);
    exit;
}
repondre(200, "Votre demande de devis a bien été envoyée. Référence : $reference.", false, $recu);
