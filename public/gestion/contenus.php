<?php
// Fiches des articles et des réalisations : lecture, contrôle, écriture, aperçu.
// Les règles suivent src/content.config.ts, src/data/realisations.ts et src/data/texte.ts : les modifier ensemble.
declare(strict_types=1);

const ARTICLES = 'src/content/conseils/';
const BROUILLONS = 'src/content/brouillons/';
const REALISATIONS = 'src/content/realisations.json';
/** Pages que Kontaktcom peut masquer (src/data/site.ts). */
const AFFICHAGE = 'src/content/affichage.json';
const CAPTURES = 'src/assets/realisations/';
const INSECABLE = "\u{00A0}";
const THEMES = ['site' => 'Site internet', 'logiciel' => 'Logiciel métier'];
const PROJETS = ['' => 'Aucun', 'site' => 'Un site internet', 'vente' => 'Un site de vente en ligne', 'logiciel' => 'Un logiciel métier', 'maintenance' => 'Une maintenance'];

/** Champs d'un article : nom, puis [intitulé, longueur maximale, obligatoire pour publier]. */
const CHAMPS_ARTICLE = [
    'titre' => ['Titre', 90, true], 'resume' => ['Résumé', 200, true], 'theme' => ['Thème', 20, true], 'publie' => ['Date de publication', 10, true],
    'relu' => ['Mis à jour le', 10, false], 'bref' => ['En bref', 500, true], 'description' => ['Description pour Google', 180, true], 'titreSeo' => ['Titre pour Google', 70, false],
    'appel_titre' => ['Titre de l’invitation', 90, true], 'appel_texte' => ['Texte de l’invitation', 250, true], 'appel_projet' => ['Projet coché d’avance', 20, false],
    'corps' => ['Article', 60000, true],
];
/** Le type décide où la réalisation apparaît et quels champs elle demande. */
const TYPES_REALISATION = ['site' => 'Site internet', 'vente' => 'Vente en ligne', 'logiciel' => 'Application', 'autre' => 'Autre'];
/** Champs réservés aux sites et aux boutiques, présentés en grand. */
const CHAMPS_SITE = ['secteur', 'url', 'activite', 'teinte', 'lieu'];
const CHAMPS_REALISATION = [
    'nom' => ['Nom du client', 60, true], 'type' => ['Type de projet', 20, true], 'secteur' => ['Secteur', 60, true], 'url' => ['Adresse du site', 200, true], 'activite' => ['Activité du client', 300, true],
    'prestation' => ['Travail réalisé', 600, true], 'page' => ['Légende de la capture', 60, false], 'teinte' => ['Couleur du client', 7, true],
    'lieu' => ['Lieu', 40, false],
];

function adresse(string $t): string
{
    $t = str_replace(['œ', 'Œ', 'æ', 'Æ'], ['oe', 'oe', 'ae', 'ae'], $t);
    $t = strtr(mb_strtolower($t), ['à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a', 'ç' => 'c', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i', 'ñ' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ý' => 'y', 'ÿ' => 'y']);
    return trim((string) preg_replace('/[^a-z0-9]+/', '-', $t), '-');
}

/** Texte envoyé, nettoyé mais jamais coupé : un texte trop long est refusé, puis rendu entier. */
function saisie(string $nom, bool $lignes = false): string
{
    return nettoyer($_POST[$nom] ?? '', $lignes);
}

function nettoyer(mixed $v, bool $lignes = false): string
{
    if (!is_string($v)) $v = '';
    if (!mb_check_encoding($v, 'UTF-8')) $v = '';
    $v = str_replace(["\r\n", "\r"], "\n", $v);
    $v = (string) preg_replace('/[\x00-\x08\x0B-\x1F\x7F]/', '', $v);
    if (!$lignes) $v = (string) preg_replace('/\s*\n\s*/', ' ', $v);
    return trim($v);
}

/* Articles */

function lireArticle(string $source): array
{
    if (!preg_match('/^---\n(.*?)\n---\n(.*)$/s', str_replace("\r\n", "\n", $source), $m)) throw new Illisible('Le début de cet article est illisible.');
    $a = array_fill_keys(array_keys(CHAMPS_ARTICLE), '');
    $groupe = '';
    foreach (explode("\n", $m[1]) as $ligne) {
        if (trim($ligne) === '') continue;
        if (!preg_match('/^( {2})?([A-Za-z]+):(?: (.*))?$/', $ligne, $l)) throw new Illisible('Une ligne de cet article est illisible : ' . mb_substr($ligne, 0, 60));
        $valeur = trim($l[3] ?? '');
        if ($l[1] === '') $groupe = $valeur === '' ? "$l[2]_" : '';
        if ($l[1] === '' && $valeur === '') continue;
        if ($valeur[0] === '"') $valeur = json_decode($valeur, true, 2) ?? throw new Illisible("Le champ $l[2] est illisible.");
        elseif ($valeur[0] === "'") $valeur = str_replace("''", "'", substr($valeur, 1, -1));
        elseif (in_array($valeur[0], ['|', '>', '[', '{', '&', '*'], true)) throw new Illisible("Le champ $l[2] est écrit dans un format non prévu.");
        $nom = ($l[1] === '' ? '' : $groupe) . $l[2];
        // Un champ inconnu serait perdu à l'enregistrement : mieux vaut s'arrêter.
        if (!isset($a[$nom])) throw new Illisible("Champ non prévu dans l’administration : $nom.");
        $a[$nom] = (string) $valeur;
    }
    $a['corps'] = trim($m[2]);
    return $a;
}

function ecrireArticle(array $a): string
{
    $q = fn(string $v) => json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    $l = ['---', 'titre: ' . $q($a['titre']), 'resume: ' . $q($a['resume']), 'theme: ' . ($a['theme'] ?: '""'), 'publie: ' . ($a['publie'] ?: '""')];
    if ($a['relu'] !== '') $l[] = 'relu: ' . $a['relu'];
    $l[] = 'bref: ' . $q($a['bref']);
    $l[] = 'description: ' . $q($a['description']);
    if ($a['titreSeo'] !== '') $l[] = 'titreSeo: ' . $q($a['titreSeo']);
    array_push($l, 'appel:', '  titre: ' . $q($a['appel_titre']), '  texte: ' . $q($a['appel_texte']));
    if ($a['appel_projet'] !== '') $l[] = '  projet: ' . $a['appel_projet'];
    return implode("\n", $l) . "\n---\n" . $a['corps'] . "\n";
}

function dateValable(string $d): bool
{
    return preg_match('/^(\d{4})-(\d\d)-(\d\d)$/', $d, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

/** @return array<string,string> champ, puis message. Un brouillon peut rester incomplet. */
function erreursArticle(array $a, bool $publier, string $nom, array $articles): array
{
    $e = [];
    foreach (CHAMPS_ARTICLE as $champ => [$intitule, $max, $requis]) {
        if (mb_strlen($a[$champ]) > $max) $e[$champ] = "Trop long : $max caractères au plus.";
        elseif ($publier && $requis && $a[$champ] === '') $e[$champ] = 'À remplir avant de publier.';
    }
    if ($a['titre'] === '') $e['titre'] = 'Donnez au moins un titre.';
    if ($a['theme'] !== '' && !isset(THEMES[$a['theme']])) $e['theme'] = 'Choisissez un thème.';
    if (!isset(PROJETS[$a['appel_projet']])) $e['appel_projet'] = 'Choisissez un projet de la liste.';
    foreach (['publie', 'relu'] as $d) if ($a[$d] !== '' && !dateValable($a[$d])) $e[$d] = 'Cette date n’existe pas.';
    if (isset($e['corps'])) return $e;
    if (preg_match('/<\/?[a-z!]/i', $a['corps'])) $e['corps'] = 'Le texte contient du code HTML (signe « < » suivi d’une lettre). Retirez-le.';
    elseif (str_contains($a['corps'], '![')) $e['corps'] = 'Les images ne sont pas prévues dans le texte d’un article.';
    elseif ($publier && ($faux = liensAbsents($a['corps'], [$nom => $a['corps']] + $articles))) $e['corps'] = 'Ces liens ne mènent à aucune page du site, ou à une partie qui n’existe pas : ' . implode(', ', $faux);
    elseif ($publier && ($perdues = partiesCitees("/conseils/$nom", ancres($a['corps']), array_diff_key($articles, [$nom => 1])))) $e['corps'] = 'D’autres articles mènent à une partie de celui-ci dont le titre a changé. Remettez ce titre, ou modifiez d’abord ces liens : ' . implode(', ', $perdues);
    if ($publier) foreach ($a as $champ => $v) if (str_contains($v, '[À COMPLÉTER')) $e[$champ] = 'Il reste un passage « [À COMPLÉTER] ».';
    return $e;
}

/** Texte des articles publiés, par nom. Un article illisible ici est ignoré : le contrôle avant publication le verra. */
function textesPublies(Depot $depot): array
{
    $textes = [];
    foreach (array_keys($depot->fichiers()) as $chemin) {
        if (!str_starts_with($chemin, ARTICLES)) continue;
        try { $textes[basename($chemin, '.md')] = lireArticle((string) $depot->lire($chemin))['corps']; } catch (Illisible) {}
    }
    return $textes;
}

/** Ancres des parties d'un article, comme sur le site. */
function ancres(string $corps): array { return array_column(rendre($corps)[1], 0); }

/** Liens internes d'un texte : [lien, chemin sans barre finale, ancre]. */
function liensInternes(string $corps): array
{
    preg_match_all('/\]\(([\/#][^)\s]*)/', $corps, $m);
    return array_map(function (string $lien) {
        [$chemin, $ancre] = explode('#', $lien, 2) + [1 => ''];
        return [$lien, rtrim(rawurldecode(explode('?', $chemin)[0]), '/'), $ancre];
    }, array_values(array_unique($m[1])));
}

/**
 * Liens internes que le contrôle avant publication refuserait (scripts/verifier-publication.mjs : garder les mêmes règles).
 * @param array<string,string> $articles  nom, puis texte des articles publiés, celui-ci compris
 */
function liensAbsents(string $corps, array $articles): array
{
    $faux = [];
    foreach (liensInternes($corps) as [$lien, $chemin, $ancre]) {
        if ($lien[0] === '#') $bon = in_array($ancre, ancres($corps), true);
        // Les articles se lisent dans le dépôt : ils peuvent être plus récents que les pages installées.
        elseif (preg_match('~^/conseils/([^/]+)$~', $chemin, $m)) $bon = isset($articles[$m[1]]) && ($ancre === '' || in_array($ancre, ancres($articles[$m[1]]), true));
        else {
            $bon = false;
            $base = dossierPublic() . $chemin;
            foreach (str_contains($chemin, '..') ? [] : ["$base/index.html", "$base/index.php", $base] as $f) {
                if (!is_file($f)) continue;
                $bon = $ancre === '' || str_contains((string) file_get_contents($f), 'id="' . htmlspecialchars($ancre) . '"');
                break;
            }
        }
        if (!$bon) $faux[] = $lien;
    }
    return $faux;
}

/** Liens des articles vers une partie de cette page qui n'existerait plus. */
function partiesCitees(string $page, array $ancres, array $articles): array
{
    $perdues = [];
    foreach ($articles as $corps) {
        foreach (liensInternes($corps) as [$lien, $chemin, $ancre]) if ($chemin === $page && $ancre !== '' && !in_array($ancre, $ancres, true)) $perdues[] = $lien;
    }
    return array_values(array_unique($perdues));
}

/** Pages du site qui mènent à cet article par un lien écrit dans leur contenu. */
function pagesQuiCitent(string $nom): array
{
    $pages = [];
    $racine = dossierPublic();
    foreach (array_merge(["$racine/index.html"], glob("$racine/*/index.html") ?: [], glob("$racine/conseils/*/index.html") ?: []) as $f) {
        $chemin = substr(dirname($f), strlen($racine)) . '/';
        if ($chemin === '/conseils/' || $chemin === "/conseils/$nom/") continue;
        $html = (string) @file_get_contents($f);
        // Dans un article, seul le texte compte : la liste « À lire aussi » se refait toute seule.
        if (str_starts_with($chemin, '/conseils/')) $html = (string) preg_replace('/^.*?class="corps"|<\/article>.*$/s', '', $html);
        if (preg_match('~href="/conseils/' . preg_quote($nom, '~') . '/[#"]~', $html)) $pages[] = $chemin;
    }
    return $pages;
}

/* Réalisations */

function lireRealisations(?string $source): array
{
    $l = json_decode((string) $source, true);
    if (!is_array($l) || !array_is_list($l)) throw new Incident('La liste des réalisations est illisible.');
    return $l;
}

function ecrireRealisations(array $l): string
{
    // Deux espaces par niveau, comme le reste du dépôt.
    $json = json_encode(array_values($l), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    return preg_replace_callback('/^( {4})+/m', fn($m) => str_repeat('  ', intdiv(strlen($m[0]), 4)), $json) . "\n";
}

/** Site ou boutique. Une fiche d'avant les types est un site. */
function estSite(array $r): bool
{
    return in_array($r['type'] ?? 'site', ['site', 'vente'], true);
}

/** Il en faut toujours un : l'accueil et les pages des sites montrent au moins un exemple. */
function siteAffiche(array $r): bool { return estSite($r) && empty($r['masquee']); }

function lireAffichage(?string $source): array
{
    $a = json_decode((string) $source, true);
    return ['pageRealisations' => ($a['pageRealisations'] ?? true) !== false];
}

function erreursRealisation(array $r, array $autres): array
{
    $e = [];
    $site = estSite($r);
    foreach (CHAMPS_REALISATION as $nom => [$intitule, $max, $requis]) {
        if (!$site && in_array($nom, CHAMPS_SITE, true)) continue;
        if ($requis && $r[$nom] === '') $e[$nom] = 'À remplir.';
        elseif (mb_strlen($r[$nom]) > $max) $e[$nom] = "Trop long : $max caractères au plus.";
        elseif (str_contains($r[$nom], '[À COMPLÉTER')) $e[$nom] = 'Il reste un passage « [À COMPLÉTER] ».';
    }
    if (!isset($e['type']) && !isset(TYPES_REALISATION[$r['type']])) $e['type'] = 'Choisissez un type.';
    if (!isset($e['type']) && !siteAffiche($r) && !array_filter($autres, 'siteAffiche')) $e[$site ? 'affichee' : 'type'] = 'Gardez au moins un site internet ou une vente en ligne affiché.';
    if ($site && !isset($e['url']) && (!str_starts_with($r['url'], 'https://') || !filter_var($r['url'], FILTER_VALIDATE_URL))) $e['url'] = 'L’adresse complète commence par https://';
    if ($site && !isset($e['teinte']) && !preg_match('/^#[0-9a-f]{6}$/i', $r['teinte'])) $e['teinte'] = 'Choisissez une couleur, par exemple #d6b56e.';
    if (!isset($e['nom']) && adresse($r['nom']) === '') $e['nom'] = 'Écrivez un nom avec des lettres.';
    if (!isset($e['nom']) && in_array(adresse($r['nom']), array_map(fn($a) => adresse($a['nom']), $autres), true)) $e['nom'] = 'Ce client est déjà dans la liste.';
    return $e;
}

/** Contrôle une image envoyée. Rend [chemin, contenu], ou null si aucun fichier n'a été choisi. */
function imageRecue(string $champ, string $nom, int $largeurMin, ?string &$erreur): ?array
{
    $f = $_FILES[$champ] ?? null;
    if (!$f || $f['error'] === UPLOAD_ERR_NO_FILE) return null;
    if (in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $f['size'] > 8_000_000) { $erreur = 'Image trop lourde : 8 Mo au plus.'; return null; }
    if ($f['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($f['tmp_name'])) { $erreur = 'L’image n’est pas arrivée. Réessayez.'; return null; }
    $i = @getimagesize($f['tmp_name']);
    $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$i[2] ?? 0] ?? null;
    if (!$ext) { $erreur = 'Choisissez une image JPG, PNG ou WebP.'; return null; }
    if ($i[0] < $largeurMin) { $erreur = "Image trop petite : $i[0] pixels de large, il en faut au moins $largeurMin."; return null; }
    if ($i[0] * $i[1] > 40_000_000) { $erreur = 'Image trop grande : réduisez ses dimensions.'; return null; }
    $contenu = (string) file_get_contents($f['tmp_name']);
    return [CAPTURES . $nom . '-' . substr(sha1($contenu), 0, 8) . ".$ext", $contenu];
}

/** Petite copie d'une capture pour les listes. Rend null si le serveur ne sait pas la fabriquer. */
function vignette(string $version, string $image): ?string
{
    $copie = dossierPrive('copies') . "/$version-640.webp";
    if (is_file($copie)) return (string) file_get_contents($copie);
    if (!function_exists('imagewebp') || !($i = @imagecreatefromstring($image))) return null;
    $petite = imagescale($i, 640);
    ob_start();
    $fait = $petite && imagewebp($petite, null, 78);
    $contenu = (string) ob_get_clean();
    if (!$fait || $contenu === '') return null;
    file_put_contents($copie, $contenu, LOCK_EX);
    return $contenu;
}

/* Aperçu : même mise en forme que src/data/texte.ts, pour les éléments proposés par la barre d'outils. */

function ponctuer(string $t): string
{
    $n = INSECABLE;
    $t = (string) preg_replace(["/(\p{L})'(?=\p{L})/u", '/"([^"]+)"/u', '/“ */u', '/ *”/u', '/ +([:;!?»€])/u', '/« +/u', '/(\d) (?=\d{3}(?!\d))/'], ['$1’', '« $1 »', '« ', ' »', "$n$1", "«$n", "$1$n"], $t);
    return $t;
}

function enLigne(string $t): string
{
    $t = htmlspecialchars(ponctuer($t), ENT_NOQUOTES, 'UTF-8');
    $t = (string) preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/u', function ($m) {
        $lien = str_replace(INSECABLE, ' ', $m[2]);
        return preg_match('~^(https?://|mailto:|/|#)~', $lien) ? '<a href="' . str_replace('"', '&quot;', $lien) . '">' . $m[1] . '</a>' : $m[1];
    }, $t);
    $t = (string) preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $t);
    return (string) preg_replace('/(?<![\w*])[*_]([^*_\n]+)[*_](?![\w*])/u', '<em>$1</em>', $t);
}

/** @return array{0:string,1:array} corps HTML, puis parties [ancre, titre] */
function rendre(string $texte): array
{
    $html = '';
    $parties = [];
    foreach (preg_split('/\n{2,}/', trim($texte)) ?: [] as $bloc) {
        $lignes = explode("\n", trim($bloc));
        // Un titre peut être suivi de texte sans ligne vide.
        while ($lignes && preg_match('/^(#{1,4}) +(.+?)#*$/u', $lignes[0], $m)) {
            $titre = enLigne(trim($m[2]));
            if (strlen($m[1]) < 3) {
                $id = adresse(strip_tags($titre)) ?: 'partie';
                $memes = count(array_filter($parties, fn($p) => $p[0] === $id || str_starts_with($p[0], "$id-")));
                if ($memes) $id .= '-' . ($memes + 1);
                $parties[] = [$id, strip_tags($titre)];
                $html .= "<h2 id=\"$id\">$titre</h2>";
            } else $html .= "<h3>$titre</h3>";
            array_shift($lignes);
        }
        if (!$lignes) continue;
        $tous = fn(string $motif) => count(preg_grep($motif, $lignes) ?: []) === count($lignes);
        if ($tous('/^>/')) {
            $html .= '<div class="exemple">' . rendre((string) preg_replace('/^> ?/m', '', implode("\n", $lignes)))[0] . '</div>';
        } elseif (count($lignes) > 1 && $tous('/^\|.*\|\s*$/') && preg_match('/^[|\s:-]+$/', $lignes[1])) {
            $cases = fn(string $l) => array_map('trim', explode('|', trim(trim($l), '|')));
            $html = (string) preg_replace('/<p><strong>([^<]+)<\/strong><\/p>$/u', '<table><caption>$1</caption>', $html, 1, $n);
            if (!$n) $html .= '<table>';
            $html .= '<thead><tr>' . implode('', array_map(fn($c) => '<th scope="col">' . enLigne($c) . '</th>', $cases($lignes[0]))) . '</tr></thead><tbody>';
            foreach (array_slice($lignes, 2) as $l) {
                $html .= '<tr>';
                foreach ($cases($l) as $i => $c) $html .= $i === 0 && preg_match('/^\*\*([^*]+)\*\*$/u', $c, $m) ? '<th scope="row">' . enLigne($m[1]) . '</th>' : '<td>' . enLigne($c) . '</td>';
                $html .= '</tr>';
            }
            $html .= '</tbody></table>';
        } elseif (preg_match('/^(?:([-*+])|\d+[.)]) /', $lignes[0], $m)) {
            $genre = ($m[1] ?? '') === '' ? 'ol' : 'ul';
            $points = [];
            foreach ($lignes as $l) {
                if (preg_match('/^(?:[-*+]|\d+[.)]) +(.*)$/u', $l, $p)) $points[] = $p[1];
                else $points[count($points) - 1] .= ' ' . trim($l);
            }
            $html .= "<$genre>" . implode('', array_map(fn($p) => '<li>' . enLigne($p) . '</li>', $points)) . "</$genre>";
        } else {
            // Deux espaces en fin de ligne : retour à la ligne demandé dans l'éditeur.
            $p = str_replace("  \n", '<br>', enLigne(implode("\n", $lignes)));
            $html .= (preg_match('/^Sources?' . INSECABLE . ':/u', $p) ? '<p class="source">' : '<p>') . "$p</p>";
        }
    }
    return [$html, $parties];
}
