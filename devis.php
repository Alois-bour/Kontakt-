<?php
// Reçoit le formulaire de devis et l'envoie par e-mail, puis en accuse réception au client.
// Aucune donnée du formulaire n'est enregistrée sur le serveur.
// Réglages : fichier « kontaktcom-devis.php » placé à côté du dossier public, hors du dépôt (voir README).
declare(strict_types=1);

// $consigne : le message dit quoi faire, le formulaire l'affiche tel quel.
function repondre(int $code, string $message, bool $consigne = false): never
{
    http_response_code($code);
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex');
    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        header('Content-Type: application/json; charset=utf-8');
        exit(json_encode(['message' => $message, 'consigne' => $consigne], JSON_UNESCAPED_UNICODE));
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

// Habillage commun aux deux e-mails. Tableaux et styles en ligne : les messageries ignorent le CSS moderne.
function gabarit(string $apercu, string $titre, string $contenu): string
{
    return <<<HTML
    <!doctype html>
    <html lang="fr">
    <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <meta name="color-scheme" content="light">
    <title>$titre</title>
    </head>
    <body style="margin:0;padding:0;background:#eef0fb;color:#171b40;font-family:'Instrument Sans',Helvetica,Arial,sans-serif;font-size:16px;line-height:1.6">
    <div style="display:none;max-height:0;overflow:hidden">$apercu</div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef0fb"><tr><td align="center" style="padding:24px 12px">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff">
    <tr><td style="background:#171c42;padding:24px 28px 32px">
    <table role="presentation" cellpadding="0" cellspacing="0"><tr>
    <td style="padding-right:8px"><img src="https://kontaktcom.fr/apple-touch-icon.png" width="40" height="40" alt="" style="display:block;border:0"></td>
    <td style="color:#ffffff;font-size:20px;font-weight:600">Kontaktcom</td>
    </tr></table>
    <h1 style="margin:28px 0 0;color:#ffffff;font-size:30px;line-height:1.15;font-weight:600;letter-spacing:-0.03em">$titre</h1>
    </td></tr>
    <tr><td style="padding:28px;word-break:break-word">$contenu</td></tr>
    </table>
    </td></tr></table>
    </body>
    </html>
    HTML;
}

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
$corps = '';
$rangees = '';
foreach ($lignes as $intitule => $valeur) {
    $corps .= $intitule . ' : ' . ($valeur === '' ? 'non renseigné' : $valeur) . "\n";
    if ($valeur !== '') {
        $rangees .= '<tr><td width="110" valign="top" style="padding:10px 12px 10px 0;border-bottom:1px solid #cfd4ec;color:#4a5076">' . $intitule
            . '</td><td valign="top" style="padding:10px 0;border-bottom:1px solid #cfd4ec;font-weight:600">' . html($valeur) . '</td></tr>';
    }
}
$corps .= "\nBesoin :\n" . $besoin . "\n";

$repondre = 'mailto:' . rawurlencode($email) . '?subject=' . rawurlencode('Votre demande de devis');
$envoye = envoyer(
    $destinataire,
    $expediteur,
    'Demande de devis : ' . $projet . ', ' . $nom,
    $corps,
    gabarit(
        html(mb_substr(preg_replace('/\s+/u', ' ', $besoin), 0, 120)),
        'Nouvelle demande de devis',
        '<h2 style="margin:0 0 8px;font-size:18px">Son besoin</h2>'
        . '<p style="margin:0 0 28px;padding:16px 18px;background:#eef0fb">' . nl2br(html($besoin)) . '</p>'
        . '<h2 style="margin:0 0 4px;font-size:18px">Ses informations</h2>'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 28px">' . $rangees . '</table>'
        . '<table role="presentation" cellpadding="0" cellspacing="0"><tr><td style="background:#ffd98a;border-radius:8px">'
        . '<a href="' . html($repondre) . '" style="display:inline-block;padding:13px 22px;color:#171b40;font-weight:600;text-decoration:none">Répondre au client</a></td></tr></table>',
    ),
    ['Reply-To' => $email],
);
if (!$envoye) {
    error_log('devis.php : échec de mail()');
    repondre(500, 'L’envoi n’a pas abouti.');
}
// Accusé de réception. Son texte est fixe, hormis le type de projet, choisi dans notre liste : rien de ce que
// le visiteur a écrit n'y figure, pour qu'un robot ne puisse pas s'en servir pour diffuser un message.
// Un échec ne gêne pas la demande.
// Au plus 10 par heure.
if (sousLaLimite('accuses', 10, false)) {
    $etapes = [
        'Nous lisons' => 'Votre demande est étudiée par la personne qui suivra votre projet.',
        'Nous échangeons' => 'Nous revenons vers vous pour préciser ce qui doit l’être.',
        'Vous décidez' => 'Vous recevez un devis qui détaille ce qui est compris. Rien ne commence sans votre accord.',
    ];
    $suite = '';
    $suiteHtml = '';
    $n = 0;
    foreach ($etapes as $etape => $detail) {
        $n++;
        $suite .= "$n. $etape. $detail\n";
        $suiteHtml .= '<tr><td width="32" valign="top" style="padding:0 0 16px;font-size:20px;line-height:1.3;font-weight:600;color:#4a5076">' . $n
            . '</td><td valign="top" style="padding:0 0 16px"><strong>' . $etape . '</strong><br>' . $detail . '</td></tr>';
    }
    $accuse = "Bonjour,\n\n"
        . "Merci pour votre demande de devis. Elle nous est bien parvenue et nous vous répondrons par e-mail.\n\n"
        . "Votre projet : $projet\n\n"
        . "Et maintenant ?\n$suite\n"
        . "Un oubli, une précision ? Répondez simplement à ce message.\n\n"
        . "Kontaktcom\nAgence digitale à Nancy\nhttps://kontaktcom.fr\n\n"
        . "Vous n’avez rien demandé ? Quelqu’un a sans doute saisi votre adresse par erreur : ignorez ce message.\n";
    $accuseHtml = gabarit(
        'Nous l’étudions et nous vous répondrons par e-mail.',
        'Votre demande est bien arrivée',
        '<p style="margin:0 0 16px">Bonjour,</p>'
        . '<p style="margin:0 0 24px">Merci pour votre demande de devis. Elle nous est bien parvenue et nous vous répondrons par e-mail.</p>'
        . '<p style="margin:0 0 28px;padding:14px 18px;background:#eef0fb">Votre projet : <strong>' . $projet . '</strong></p>'
        . '<h2 style="margin:0 0 14px;font-size:20px;line-height:1.3">Et maintenant ?</h2>'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0">' . $suiteHtml . '</table>'
        . '<h2 style="margin:12px 0 6px;font-size:20px;line-height:1.3">Un oubli, une précision ?</h2>'
        . '<p style="margin:0 0 28px">Répondez simplement à ce message.</p>'
        . '<p style="margin:0;padding-top:20px;border-top:1px solid #cfd4ec"><strong>Kontaktcom</strong><br>Agence digitale à Nancy<br><a href="https://kontaktcom.fr" style="color:#171b40">kontaktcom.fr</a></p>'
        . '<p style="margin:20px 0 0;font-size:14px;color:#4a5076">Vous n’avez rien demandé ? Quelqu’un a sans doute saisi votre adresse par erreur : ignorez ce message.</p>',
    );
    envoyer($email, $expediteur, 'Votre demande de devis est bien reçue', $accuse, $accuseHtml, ['Auto-Submitted' => 'auto-replied'])
        || error_log("devis.php : échec de l'accusé de réception");
}

// Sans JavaScript, le navigateur va lui-même à la page de confirmation.
if (!str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
    header('Location: /devis/confirmation/', true, 303);
    exit;
}
repondre(200, 'Votre demande a bien été envoyée. Merci.');
