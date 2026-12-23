<?php
// Chiffres de Matomo pour l'accueil : des totaux par mois, jamais une visite reliée à une demande (voir la page Confidentialité).
declare(strict_types=1);
require_once __DIR__ . '/acces.php';

const ADRESSE_MATOMO = 'https://kontaktcom.fr/matomo/index.php';
const FRAICHEUR_VISITES = 3600;
/** Types de provenance de Matomo. Un type inconnu garde le nom donné par Matomo. */
const PROVENANCES = [1 => 'Accès direct', 2 => 'Moteurs de recherche', 3 => 'Autres sites', 6 => 'Campagnes', 7 => 'Réseaux sociaux', 8 => 'Assistants IA'];

/** Interroge Matomo. La clé part dans le corps de la requête : elle n'apparaît pas dans les journaux. */
function interrogerMatomo(string $cle, array $requetes): array
{
    $c = curl_init(reglages()['matomo_adresse'] ?? ADRESSE_MATOMO);
    curl_setopt_array($c, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_TIMEOUT => 40, CURLOPT_USERAGENT => 'kontaktcom-gestion',
        CURLOPT_POSTFIELDS => http_build_query(['module' => 'API', 'method' => 'API.getBulkRequest', 'format' => 'JSON', 'token_auth' => $cle,
            'urls' => array_map(fn($r) => http_build_query($r + ['idSite' => 1, 'period' => 'month', 'date' => 'last12', 'language' => 'fr']), $requetes)]),
    ]);
    $r = curl_exec($c);
    $code = (int) curl_getinfo($c, CURLINFO_RESPONSE_CODE);
    $d = json_decode((string) $r, true);
    if ($r === false) throw new Incident('Matomo ne répond pas.');
    if ($code === 401) throw new Incident('Matomo refuse la clé. Créez-en une autre, puis enregistrez-la dans les réglages.');
    if ($code !== 200 || !is_array($d) || !array_is_list($d) || count($d) !== count($requetes)) throw new Incident("Matomo a répondu une erreur ($code).");
    foreach ($d as $x) {
        if (($x['result'] ?? '') === 'error') {
            error_log('gestion : Matomo, ' . ($x['message'] ?? ''));
            throw new Incident('Cette clé Matomo n’a pas accès aux visites du site.');
        }
    }
    return $d;
}

/** Totaux des douze derniers mois. @return array{mois:array,visites:int,devis:int,envoyees:int,provenances:array,pages:array,lu:int} */
function calculerVisites(string $cle): array
{
    [$resume, $sources, $pages] = interrogerMatomo($cle, [
        ['method' => 'VisitsSummary.get', 'columns' => 'nb_visits'],
        ['method' => 'Referrers.getReferrerType'],
        ['method' => 'Actions.getPageUrls', 'flat' => 1, 'filter_limit' => -1],
    ]);
    $v = ['mois' => [], 'visites' => 0, 'devis' => 0, 'envoyees' => 0, 'provenances' => [], 'pages' => [], 'lu' => time()];
    foreach ($resume as $mois => $x) {
        // Un mois sans visite est une liste vide ; avec une seule colonne, Matomo peut rendre le nombre seul.
        $n = (int) (is_array($x) ? $x['nb_visits'] ?? 0 : $x);
        $v['mois'][$mois] = $n;
        $v['visites'] += $n;
    }
    foreach ($sources as $lignes) foreach ($lignes as $l) {
        $nom = PROVENANCES[(int) ($l['referrer_type'] ?? 0)] ?? (string) $l['label'];
        $v['provenances'][$nom] = ($v['provenances'][$nom] ?? 0) + (int) $l['nb_visits'];
    }
    foreach ($pages as $lignes) foreach ($lignes as $l) {
        // « nb_visits » compte une visite une seule fois, même si la page a été rechargée.
        $chemin = parse_url((string) ($l['url'] ?? ''), PHP_URL_PATH);
        if (!is_string($chemin)) continue;
        $n = (int) $l['nb_visits'];
        if ($chemin === '/devis/') $v['devis'] += $n;
        if ($chemin === '/devis/confirmation/') $v['envoyees'] += $n;
        else $v['pages'][$chemin] = ($v['pages'][$chemin] ?? 0) + $n;
    }
    arsort($v['provenances']);
    arsort($v['pages']);
    return $v;
}

/** Chiffres gardés une heure. Si Matomo ne répond pas, les derniers connus restent affichés. */
function lireVisites(string $cle): array
{
    $copie = dossierPrive() . '/visites.json';
    $v = json_decode((string) @file_get_contents($copie), true);
    if (is_array($v) && $v['lu'] > time() - FRAICHEUR_VISITES) return $v;
    try {
        $neuf = calculerVisites($cle);
        ecrireFichier($copie, $neuf);
        return $neuf;
    } catch (Incident $i) {
        if (is_array($v)) return $v + ['souci' => $i->getMessage()];
        throw $i;
    }
}

/** Titre d'une page du site, lu dans la page installée. */
function titrePage(string $chemin): string
{
    if ($chemin === '/') return 'Accueil';
    if (str_contains($chemin, '..')) return $chemin;
    $html = (string) @file_get_contents(dossierPublic() . rtrim($chemin, '/') . '/index.html', false, null, 0, 4000);
    if (!preg_match('~<title>(.*?)(?: \| Kontaktcom)?</title>~s', $html, $m)) return $chemin;
    return html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
}
