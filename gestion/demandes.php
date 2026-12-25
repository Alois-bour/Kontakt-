<?php
// Demandes de devis : une fiche par fichier, dans le dossier privé du serveur. Jamais dans le dépôt GitHub.
// Chargé aussi par devis.php : ne définir ici que des noms propres aux demandes.
declare(strict_types=1);
require_once __DIR__ . '/acces.php';

const ETATS_DEMANDE = ['a-repondre' => 'À répondre', 'en-discussion' => 'En discussion', 'devis-envoye' => 'Devis envoyé', 'gagnee' => 'Gagnée', 'perdue' => 'Perdue'];
const DEMANDES_OUVERTES = ['a-repondre', 'en-discussion', 'devis-envoye'];
const RAISONS_PERTE = ['prix' => 'Prix trop élevé', 'delai' => 'Délai trop long', 'silence' => 'Plus de réponse', 'autre-prestataire' => 'Autre prestataire choisi', 'abandon' => 'Projet abandonné', 'hors-sujet' => 'Demande hors sujet', 'autre' => 'Autre raison'];
const ORIGINES = ['Téléphone', 'E-mail', 'Recommandation', 'Rencontre', 'Autre'];
const PROJETS_DEMANDE = ['Site internet', 'Site de vente en ligne', 'Logiciel métier', 'Site et logiciel', 'Maintenance', 'À définir'];
const PROFILS_DEMANDE = ['Artisan', 'Commerçant', 'PME', 'Grande entreprise', 'Association', 'Collectivité', 'Autre'];
/** Durée annoncée sur la page Confidentialité et dans src/data/site.ts : les modifier ensemble. */
const CONSERVATION_DEMANDE = '+3 years';
const MOTIF_REFERENCE = '/\AKC-[A-F0-9]{10}\z/';

function fichierDemande(string $reference): string
{
    if (!preg_match(MOTIF_REFERENCE, $reference)) throw new InvalidArgumentException('Référence invalide');
    return dossierPrive('demandes') . "/$reference.json";
}

function ecrireDemande(array $d): void { ecrireFichier(fichierDemande($d['reference']), $d); }

/** Garde une demande reçue par le formulaire. Sans administration installée, rien n'est conservé. */
function conserverDemande(string $reference, array $lignes, string $besoin): bool
{
    if (!is_file(fichierReglages())) return false;
    ecrireDemande(['reference' => $reference, 'recue' => date('c'), 'etat' => 'a-repondre', 'relance' => '', 'contact' => date('Y-m-d'), 'notes' => '',
        'lignes' => array_filter($lignes, fn($v) => $v !== ''), 'besoin' => $besoin, 'suivi' => []]);
    // L'effacement ne dépend pas des visites de l'administration : chaque demande reçue le déclenche aussi.
    lireDemandes();
    return true;
}

function lireDemande(string $reference): ?array
{
    $source = @file_get_contents(fichierDemande($reference));
    if ($source === false) return null;
    $d = json_decode($source, true);
    return is_array($d) && ($d['reference'] ?? '') === $reference ? $d + ['version' => sha1($source), 'montant' => '', 'raison' => ''] : null;
}

/** Date d'effacement. Jamais avant la durée annoncée depuis la réception, même si le dernier contact est faux. */
function finDemande(array $d): string { return date('Y-m-d', strtotime(max($d['contact'], substr($d['recue'], 0, 10)) . ' ' . CONSERVATION_DEMANDE)); }

/** Toutes les fiches, la plus récente d'abord. Celles dont la durée de conservation est passée sont effacées. */
function lireDemandes(): array
{
    $liste = [];
    foreach (glob(dossierPrive('demandes') . '/KC-*.json') ?: [] as $f) {
        $reference = basename($f, '.json');
        $d = preg_match(MOTIF_REFERENCE, $reference) ? lireDemande($reference) : null;
        if (!$d) { error_log("gestion : fiche illisible $reference"); continue; }
        if (finDemande($d) < date('Y-m-d')) { @unlink($f); continue; }
        $liste[] = $d;
    }
    usort($liste, fn($a, $b) => strcmp($b['recue'], $a['recue']));
    return $liste;
}

function aRelancer(array $d): bool { return in_array($d['etat'], DEMANDES_OUVERTES, true) && $d['relance'] !== '' && $d['relance'] <= date('Y-m-d'); }

/** Tableau pour Excel : point-virgule et accents lisibles. */
function exporterDemandes(array $liste): string
{
    $colonnes = ['Projet', 'Profil', 'Nom', 'Structure', 'E-mail', 'Téléphone', 'Budget', 'Échéance'];
    // Une case qui commence par ces signes serait exécutée comme une formule.
    $case = fn(string $v) => '"' . str_replace('"', '""', (preg_match('/\A[=+\-@\t]/', $v) ? "'" : '') . $v) . '"';
    $lignes = [['Référence', 'Reçue le', 'Origine', 'État', 'Montant', 'Raison de la perte', 'Relance', 'Dernier contact', ...$colonnes, 'Besoin', 'Notes']];
    foreach ($liste as $d) $lignes[] = [$d['reference'], substr($d['recue'], 0, 10), $d['lignes']['Origine'] ?? 'Site', ETATS_DEMANDE[$d['etat']] ?? '', str_replace('.', ',', $d['montant']), $d['etat'] === 'perdue' ? RAISONS_PERTE[$d['raison']] ?? '' : '', $d['relance'], $d['contact'], ...array_map(fn($c) => $d['lignes'][$c] ?? '', $colonnes), $d['besoin'], $d['notes']];
    return "\u{FEFF}" . implode("\r\n", array_map(fn($l) => implode(';', array_map($case, $l)), $lignes)) . "\r\n";
}

/** Ajoute une demande reçue autrement que par le site. Rend sa référence. */
function ajouterDemande(array $lignes, string $besoin, string $jour): string
{
    $reference = 'KC-' . strtoupper(bin2hex(random_bytes(5)));
    ecrireDemande(['reference' => $reference, 'recue' => date('c', $jour === date('Y-m-d') ? time() : strtotime("$jour 12:00")), 'etat' => 'a-repondre', 'relance' => '', 'contact' => $jour, 'notes' => '',
        'lignes' => array_filter($lignes, fn($v) => $v !== ''), 'besoin' => $besoin, 'suivi' => []]);
    return $reference;
}

/** Autres demandes de la même personne, reconnue à son adresse e-mail ou à son téléphone. */
function memeClient(array $d, array $liste): array
{
    $email = mb_strtolower($d['lignes']['E-mail'] ?? '');
    // Les neuf derniers chiffres : « 06 12… » et « +33 6 12… » sont le même numéro.
    $tel = fn(array $x) => substr((string) preg_replace('/\D/', '', $x['lignes']['Téléphone'] ?? ''), -9);
    $mien = $tel($d);
    return array_values(array_filter($liste, fn($x) => $x['reference'] !== $d['reference']
        && (($email !== '' && mb_strtolower($x['lignes']['E-mail'] ?? '') === $email) || (strlen($mien) === 9 && $tel($x) === $mien))));
}

/** « 2 500,50 € » devient « 2500.50 ». Rend null si ce n'est pas un montant. */
function lireMontant(string $t): ?string
{
    $t = str_replace(',', '.', (string) preg_replace('/[\s\x{00A0}\x{202F}€]/u', '', $t));
    if ($t === '') return '';
    if (!preg_match('/\A\d{1,7}(\.\d{1,2})?\z/', $t)) return null;
    return rtrim(rtrim(number_format((float) $t, 2, '.', ''), '0'), '.') ?: '0';
}

function euros(float $n): string { return number_format($n, floor($n) === $n ? 0 : 2, ',', "\u{00A0}") . "\u{00A0}€"; }
function sommeDemandes(array $liste): float { return array_sum(array_map(fn($d) => (float) $d['montant'], $liste)); }

/** Jour de la dernière entrée dans l'état actuel. */
function jourEtat(array $d): string
{
    foreach (array_reverse($d['suivi']) as $s) if ($s[1] === $d['etat']) return $s[0];
    return substr($d['recue'], 0, 10);
}

/** Heures entre la réception et la première réponse, pour une demande venue du site. Null si on ne sait pas. */
function delaiReponse(array $d): ?float
{
    $s = $d['suivi'][0] ?? null;
    // Une demande classée « perdue » d'emblée n'a pas reçu de réponse.
    if (!$s || $s[1] === 'perdue' || isset($d['lignes']['Origine'])) return null;
    // Les premières fiches ne gardaient que le jour.
    return max(0, (strtotime($s[2] ?? "$s[0] 23:59") - strtotime($d['recue'])) / 3600);
}

/** Chiffres du tableau de bord, sur les douze derniers mois, mois en cours compris. */
function statistiquesDemandes(array $liste): array
{
    $debut = date('Y-m-01', strtotime(date('Y-m-01') . ' -11 months'));
    $recues = array_filter($liste, fn($d) => substr($d['recue'], 0, 10) >= $debut);
    $mois = [];
    for ($i = 0; $i < 12; $i++) $mois[date('Y-m', strtotime("$debut +$i months"))] = ['recues' => 0, 'gagnees' => 0];
    foreach ($recues as $d) {
        $m = substr($d['recue'], 0, 7);
        if (!isset($mois[$m])) continue;
        $mois[$m]['recues']++;
        if ($d['etat'] === 'gagnee') $mois[$m]['gagnees']++;
    }
    $par = function (callable $cle, array $dans): array {
        $n = [];
        foreach ($dans as $d) { $k = $cle($d); $n[$k] = ($n[$k] ?? 0) + 1; }
        arsort($n);
        return $n;
    };
    $delais = array_values(array_filter(array_map('delaiReponse', $recues), fn($h) => $h !== null));
    sort($delais);
    $n = count($delais);
    $gagnees = array_filter($liste, fn($d) => $d['etat'] === 'gagnee' && jourEtat($d) >= $debut);
    $perdues = array_filter($liste, fn($d) => $d['etat'] === 'perdue' && jourEtat($d) >= $debut);
    return [
        'mois' => $mois, 'recues' => count($recues), 'gagnees' => $gagnees, 'perdues' => $perdues,
        'attente' => array_filter($liste, fn($d) => $d['etat'] === 'devis-envoye'),
        // Médiane : un oubli de trois semaines ne fausse pas le délai habituel.
        'delai' => $n ? ($delais[intdiv($n - 1, 2)] + $delais[intdiv($n, 2)]) / 2 : null, 'reponses' => $n,
        'projets' => $par(fn($d) => $d['lignes']['Projet'] ?? 'À définir', $recues),
        'profils' => $par(fn($d) => $d['lignes']['Profil'] ?? 'Non précisé', $recues),
        'origines' => $par(fn($d) => $d['lignes']['Origine'] ?? 'Site', $recues),
        'raisons' => $par(fn($d) => RAISONS_PERTE[$d['raison']] ?? 'Non précisée', $perdues),
    ];
}
