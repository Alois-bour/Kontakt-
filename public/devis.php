<?php
// Reçoit le formulaire de devis et l'envoie par e-mail, puis en accuse réception au client.
// Aucune donnée du formulaire n'est enregistrée sur le serveur.
// Réglages : fichier « kontaktcom-devis.php » placé à côté du dossier public, hors du dépôt (voir README).
declare(strict_types=1);

function repondre(int $code, string $message): never
{
    http_response_code($code);
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex');
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        header('Content-Type: application/json; charset=utf-8');
        exit(json_encode(['message' => $message], JSON_UNESCAPED_UNICODE));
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

// Au plus 10 accusés de réception par heure, tous visiteurs confondus. Le compteur ne contient aucune donnée personnelle.
function accuseAutorise(): bool
{
    $f = @fopen(sys_get_temp_dir() . '/kontaktcom-accuses-' . substr(sha1(__DIR__), 0, 12), 'c+');
    if (!$f || !flock($f, LOCK_EX)) {
        return false;
    }
    $heure = date('YmdH');
    [$quand, $nombre] = array_pad(explode(' ', (string) stream_get_contents($f)), 2, '0');
    $nombre = $quand === $heure ? (int) $nombre : 0;
    $permis = $nombre < 10;
    if ($permis) {
        ftruncate($f, 0);
        rewind($f);
        fwrite($f, $heure . ' ' . ($nombre + 1));
    }
    fclose($f);
    return $permis;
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

// Champ piège, invisible pour les visiteurs : rempli, il signale un robot.
if (champ('site_perso', 200) !== '') {
    repondre(400, 'Envoi refusé.');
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
$corps = '';
foreach ($lignes as $intitule => $valeur) {
    $corps .= $intitule . ' : ' . ($valeur === '' ? 'non renseigné' : $valeur) . "\n";
}
$corps .= "\nBesoin :\n" . $besoin . "\n";

$envoye = mail(
    $destinataire,
    mb_encode_mimeheader('Demande de devis : ' . $projet, 'UTF-8', 'B'),
    chunk_split(base64_encode($corps)),
    [
        'From' => 'Kontaktcom <' . $expediteur . '>',
        'Reply-To' => $email,
        'MIME-Version' => '1.0',
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Content-Transfer-Encoding' => 'base64',
    ],
    '-f' . $expediteur,
);
if (!$envoye) {
    error_log('devis.php : échec de mail()');
    repondre(500, 'L’envoi n’a pas abouti.');
}
// Accusé de réception. Son texte est fixe : rien de ce que le visiteur a saisi n'y figure, pour
// qu'un robot ne puisse pas s'en servir pour diffuser un message. Un échec ne gêne pas la demande.
if (accuseAutorise()) {
    $accuse = "Bonjour,\n\n"
        . "Nous avons bien reçu votre demande de devis. Nous l'étudions et nous vous répondrons par e-mail.\n\n"
        . "Un oubli, une précision ? Répondez simplement à ce message ou appelez le 06 78 81 39 36.\n\n"
        . "Kontaktcom\nAgence digitale à Nancy\nhttps://kontaktcom.fr\n\n"
        . "Vous n'avez rien demandé ? Quelqu'un a sans doute saisi votre adresse par erreur : ignorez ce message.\n";
    mail(
        $email,
        mb_encode_mimeheader('Votre demande de devis est bien reçue', 'UTF-8', 'B'),
        chunk_split(base64_encode($accuse)),
        [
            'From' => 'Kontaktcom <' . $expediteur . '>',
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding' => 'base64',
            'Auto-Submitted' => 'auto-replied',
        ],
        '-f' . $expediteur,
    ) || error_log("devis.php : échec de l'accusé de réception");
}

// Sans JavaScript, le navigateur va lui-même à la page de confirmation.
if (!str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
    header('Location: /devis/confirmation/', true, 303);
    exit;
}
repondre(200, 'Votre demande a bien été envoyée. Merci.');
