<?php
declare(strict_types=1);

// Le ticket et la référence sont indépendants. Aucun champ du formulaire ne passe par le disque.
const DUREE_RECU = 300;

function dossierRecus(): string
{
    return sys_get_temp_dir() . '/kontaktcom-recus-' . substr(hash('sha256', __DIR__), 0, 16);
}

function creerRecu(string $reference): ?string
{
    $dossier = dossierRecus();
    if (!is_dir($dossier) && !@mkdir($dossier, 0700) && !is_dir($dossier)) {
        return null;
    }
    // Supprime aussi les tickets non utilisés si le navigateur n'a pas suivi la redirection.
    foreach (glob($dossier . '/*.recu') ?: [] as $ancien) {
        if (@filemtime($ancien) < time() - DUREE_RECU) {
            @unlink($ancien);
        }
    }
    $ticket = bin2hex(random_bytes(24));
    $chemin = $dossier . '/' . hash('sha256', $ticket) . '.recu';
    return @file_put_contents($chemin, $reference, LOCK_EX) === strlen($reference) ? $ticket : null;
}

function ouvrirRecu(mixed $ticket): ?string
{
    if (!is_string($ticket) || !preg_match('/\A[a-f0-9]{48}\z/', $ticket)) {
        return null;
    }
    $chemin = dossierRecus() . '/' . hash('sha256', $ticket) . '.recu';
    $date = @filemtime($chemin);
    $reference = @file_get_contents($chemin);
    // Seule la requête qui réussit à supprimer le fichier peut afficher le reçu.
    if (!$date || !$reference || !@unlink($chemin) || time() - $date >= DUREE_RECU) {
        return null;
    }
    return preg_match('/\AKC-[A-F0-9]{10}\z/', $reference) ? $reference : null;
}
