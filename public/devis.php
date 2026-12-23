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

// Compte les envois de l'heure en cours, tous visiteurs confondus, et dit s'il en reste. Le compteur ne contient aucune
// donnée personnelle. S'il est illisible, la réponse est $sinon.
function sousLaLimite(string $quoi, int $max, bool $sinon): bool
{
    $f = @fopen(sys_get_temp_dir() . "/kontaktcom-$quoi-" . substr(sha1(__DIR__), 0, 12), 'c+');
    if (!$f || !flock($f, LOCK_EX)) {
        return $sinon;
    }
    $heure = date('YmdH');
    [$quand, $nombre] = array_pad(explode(' ', (string) stream_get_contents($f)), 2, '0');
    $nombre = $quand === $heure ? (int) $nombre : 0;
    $permis = $nombre < $max;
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

function html(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

require_once __DIR__ . '/emails-devis.php';
require_once __DIR__ . '/recu-devis.php';

// Envoie un e-mail en deux versions, texte et mise en forme : la messagerie choisit.
function envoyer(string $a, string $expediteur, string $objet, string $texte, string $html, array $entetes): bool
{
    $limite = 'kontaktcom-' . bin2hex(random_bytes(12));
    $corps = '';
    foreach (['plain' => $texte, 'html' => $html] as $type => $contenu) {
        $corps .= "--$limite\r\nContent-Type: text/$type; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($contenu)) . "\r\n";
    }
    return mail(
        $a,
        mb_encode_mimeheader($objet, 'UTF-8', 'B'),
        $corps . "--$limite--\r\n",
        [
            'From' => 'Kontaktcom <' . $expediteur . '>',
            'MIME-Version' => '1.0',
            'Content-Type' => 'multipart/alternative; boundary="' . $limite . '"',
        ] + $entetes,
        '-f' . $expediteur,
    );
}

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

// Au plus 20 demandes par heure. Si le compteur est illisible, la demande passe : mieux vaut un robot qu'un client perdu.
if (!sousLaLimite('demandes', 20, true)) {
    repondre(400, 'Trop de demandes arrivent en ce moment. Réessayez dans une heure, ou écrivez à contact@kontaktcom.fr.', true);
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

// La notification a été acceptée. Ne jamais inciter à renvoyer en cas d'échec de l'accusé.
if (sousLaLimite('accuses', 10, false)) {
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
