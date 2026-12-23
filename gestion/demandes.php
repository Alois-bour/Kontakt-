<?php
// Demandes de devis : une fiche par fichier, dans le dossier privé du serveur. Jamais dans le dépôt GitHub.
// Chargé aussi par devis.php : ne définir ici que des noms propres aux demandes.
declare(strict_types=1);
require_once __DIR__ . '/acces.php';

const ETATS_DEMANDE = ['a-repondre' => 'À répondre', 'devis-envoye' => 'Devis envoyé', 'gagnee' => 'Gagnée', 'perdue' => 'Perdue'];
const DEMANDES_OUVERTES = ['a-repondre', 'devis-envoye'];
/** Durée annoncée sur la page Confidentialité et dans src/data/site.ts : les modifier ensemble. */
const CONSERVATION_DEMANDE = '+3 years';
const MOTIF_REFERENCE = '/\AKC-[A-F0-9]{10}\z/';

function fichierDemande(string $reference): string
{
    if (!preg_match(MOTIF_REFERENCE, $reference)) throw new InvalidArgumentException('Référence invalide');
    return dossierPrive('demandes') . "/$reference.json";
}

/** Écrit à part, puis met en place d'un coup : une coupure ne laisse pas de fiche abîmée. */
function ecrireDemande(array $d): void
{
    $f = fichierDemande($d['reference']);
    $neuf = $f . '.' . bin2hex(random_bytes(4));
    $json = json_encode($d, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
    if (file_put_contents($neuf, $json) !== strlen($json) || !chmod($neuf, 0600) || !rename($neuf, $f)) {
        @unlink($neuf);
        throw new RuntimeException('La fiche ne peut pas être écrite.');
    }
}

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
    return is_array($d) && ($d['reference'] ?? '') === $reference ? $d + ['version' => sha1($source)] : null;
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
    $lignes = [['Référence', 'Reçue le', 'État', 'Relance', 'Dernier contact', ...$colonnes, 'Besoin', 'Notes']];
    foreach ($liste as $d) $lignes[] = [$d['reference'], substr($d['recue'], 0, 10), ETATS_DEMANDE[$d['etat']] ?? '', $d['relance'], $d['contact'], ...array_map(fn($c) => $d['lignes'][$c] ?? '', $colonnes), $d['besoin'], $d['notes']];
    return "\u{FEFF}" . implode("\r\n", array_map(fn($l) => implode(';', array_map($case, $l)), $lignes)) . "\r\n";
}
