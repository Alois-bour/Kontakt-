<?php
// Installe ou met à jour les réglages de l'administration. Se lance dans le terminal du serveur : php installer.php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
if (PHP_VERSION_ID < 80100) exit("Il faut PHP 8.1 ou plus récent. Version actuelle : " . PHP_VERSION . "\n");
foreach (['curl', 'mbstring', 'json'] as $m) if (!extension_loaded($m)) exit("Il manque le module PHP « $m ». Activez-le dans cPanel, puis recommencez.\n");
umask(0077);
require_once __DIR__ . '/acces.php';
require_once __DIR__ . '/depot.php';

function demander(string $question, bool $secret = false): string
{
    echo $question;
    $cacher = $secret && function_exists('stream_isatty') && stream_isatty(STDIN);
    if ($cacher) shell_exec('stty -echo');
    $r = fgets(STDIN);
    if ($cacher) { shell_exec('stty echo'); echo "\n"; }
    if ($r === false) exit("\nInstallation arrêtée. Rien n'a changé.\n");
    return trim($r);
}

$r = reglages() ?? [];
$deja = (bool) $r;
echo "\nAdministration de Kontaktcom\n" . ($deja ? "Déjà installée. Appuyez sur Entrée pour garder un réglage.\n" : '') . "Ce que vous tapez en secret ne s'affiche pas : c'est normal.\n\n";

while (true) {
    $m = demander('Mot de passe (12 caractères au moins) : ', true);
    if ($m === '' && $deja) break;
    if (mb_strlen($m) < 12) { echo "Trop court.\n"; continue; }
    if (strlen($m) > 72) { echo "Trop long : 72 caractères au plus.\n"; continue; }
    if ($m !== demander('Le même, une seconde fois : ', true)) { echo "Les deux sont différents.\n"; continue; }
    $r['mot_de_passe'] = password_hash($m, PASSWORD_BCRYPT, ['cost' => 12]);
    break;
}

while (true) {
    $c = demander("\nClé GitHub (elle commence par github_pat_) : ", true);
    if ($c === '' && $deja) break;
    try {
        $d = new Depot($c, ...array_filter(['api' => $r['api'] ?? null, 'nom' => $r['depot'] ?? null]));
        [$code, $depot] = $d->appeler('GET', '');
        if ($code !== 200) { echo "GitHub refuse cette clé ($code). Vérifiez qu'elle est complète et qu'elle vise le dépôt Kontakt-.\n"; continue; }
        if (empty($depot['permissions']['push'])) { echo "Cette clé ne peut pas écrire. Réglez « Contents » sur « Read and write ».\n"; continue; }
        if ($d->appeler('GET', '/actions/runs?per_page=1')[0] !== 200) echo "Attention : sans « Actions » en lecture, l'état de la mise en ligne ne s'affichera pas.\n";
    } catch (Incident $i) { echo $i->getMessage() . "\n"; continue; }
    $r['cle_github'] = $c;
    echo "Clé acceptée.\n";
    break;
}

$a = strtolower(demander("\nDemander aussi un code sur votre téléphone ? " . (!empty($r['code']) ? '(Entrée : garder, n : retirer, o : changer) ' : '(o/n) ')));
if ($a === 'n') unset($r['code']);
if (str_starts_with($a, 'o')) {
    $secret = '';
    for ($i = 0; $i < 32; $i++) $secret .= BASE32[random_int(0, 31)];
    echo "Dans votre application d'authentification, ajoutez un compte avec cette clé :\n\n  " . chunk_split($secret, 4, ' ') . "\n\n";
    while (pasDuCode($secret, demander('Code affiché par l’application : ')) === null) echo "Ce code ne correspond pas. Attendez le suivant.\n";
    $r['code'] = $secret;
}

// Écrit à part, puis mis en place d'un coup : un arrêt en route ne laisse pas un fichier incomplet.
$f = fichierReglages();
file_put_contents("$f.neuf", "<?php\n// Réglages de l'administration : ne pas partager. Pour les changer, relancer installer.php.\nreturn " . var_export($r, true) . ";\n");
chmod("$f.neuf", 0600);
if (!rename("$f.neuf", $f)) exit("Impossible d'écrire $f\n");
dossierPrive('sessions');
dossierPrive('copies');
@unlink(dossierPrive() . '/essais.json');
echo "\nC'est prêt : https://kontaktcom.fr/gestion/\n\n";
