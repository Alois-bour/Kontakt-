<?php
// E-mail et notification du matin : ce qu'il y a à faire, seulement s'il y a quelque chose. Lancé par le serveur (voir Réglages) : php matin.php
// « php matin.php essai » l'envoie dans tous les cas.
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
foreach (['depot', 'contenus', 'demandes', 'notifications', 'vues'] as $f) require_once __DIR__ . "/$f.php";
require_once dirname(__DIR__) . '/emails-devis.php';

$essai = ($argv[1] ?? '') === 'essai';
if (!reglages()) exit("L'administration n'est pas installée.\n");
$fichier = dirname(dossierPublic()) . '/kontaktcom-devis.php';
$r = is_file($fichier) ? require $fichier : [];
$destinataire = filter_var($r['destinataire'] ?? '', FILTER_VALIDATE_EMAIL);
$expediteur = filter_var($r['expediteur'] ?? '', FILTER_VALIDATE_EMAIL);
if (!$destinataire || !$expediteur) exit("Les adresses du formulaire de devis manquent.\n");

$faire = aFaire(lireDemandes());
file_put_contents(dossierPrive() . '/matin', (string) time());
if (!$faire && !$essai) exit;

$n = count($faire);
$titre = $n ? nombre($n, 'demande à suivre', 'demandes à suivre') : 'Rien à faire aujourd’hui';
if ($faire) {
    try { notifier(['titre' => 'À faire aujourd’hui', 'texte' => $titre, 'url' => '/gestion/', 'nombre' => $n]); } catch (Throwable $t) { error_log('matin.php : ' . $t->getMessage()); }
}
$texte = "$titre\n\n";
$lignes = '';
foreach ($faire as [, $quoi, $d]) {
    $lien = 'https://kontaktcom.fr/gestion/?page=demande&ref=' . $d['reference'];
    $qui = implode(', ', array_filter([$d['lignes']['Nom'], $d['lignes']['Structure'] ?? '']));
    $texte .= "- $qui : $quoi\n  $lien\n";
    $lignes .= '<tr><td style="padding:12px 0;border-bottom:1px solid #d6d0c3"><a style="color:#141b2d;font-weight:bold;text-decoration:underline" href="' . html($lien) . '">' . html($qui) . '</a><div style="color:#4f5768;margin-top:3px;font-size:15px">' . html($quoi) . '</div></td></tr>';
}
$html = gabarit($titre, 'À faire', 'aujourd’hui.', '', $lignes ? "<table role=\"presentation\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\">$lignes</table>" : '<p style="margin:0">Vous êtes à jour. Cet e-mail d’essai confirme que l’envoi fonctionne.</p>',
    'Envoyé par votre administration les matins où il y a quelque chose à faire.');
echo envoyer($destinataire, $expediteur, $titre, $texte, $html, ['Auto-Submitted' => 'auto-generated']) ? ($essai ? "E-mail d'essai envoyé.\n" : '') : "L'e-mail n'est pas parti.\n";
