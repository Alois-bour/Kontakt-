<?php
// Réglages modifiables dans l'administration : modèles de réponse, messagerie, clé Matomo. Gardés dans le dossier privé.
declare(strict_types=1);
require_once __DIR__ . '/acces.php';

const MODELES_MAX = 12;
const MODELES_DEPART = [
    ['nom' => 'Premier contact', 'objet' => 'Votre demande de devis {référence}', 'texte' => "Bonjour,\n\nMerci pour votre demande. J’ai bien lu votre message et j’aimerais en parler avec vous pour comprendre votre besoin.\n\nQuand seriez-vous disponible pour un échange ?\n\nBien à vous,\nKontaktcom"],
    ['nom' => 'Demander une précision', 'objet' => 'Votre demande de devis {référence}', 'texte' => "Bonjour,\n\nMerci pour votre demande. Pour préparer un devis juste, il me manque une information :\n\n[votre question]\n\nBien à vous,\nKontaktcom"],
    ['nom' => 'Envoyer le devis', 'objet' => 'Votre devis {référence}', 'texte' => "Bonjour,\n\nVous trouverez votre devis en pièce jointe. Il précise ce qui est compris et le prix.\n\nJe reste à votre disposition si un point mérite une explication.\n\nBien à vous,\nKontaktcom"],
    ['nom' => 'Relancer', 'objet' => 'Votre devis {référence}', 'texte' => "Bonjour,\n\nJe reviens vers vous au sujet du devis que je vous ai envoyé. Avez-vous pu le lire ? Y a-t-il un point à revoir ?\n\nBien à vous,\nKontaktcom"],
];

function lirePreferences(): array
{
    $p = json_decode((string) @file_get_contents(dossierPrive() . '/preferences.json'), true);
    return (is_array($p) ? $p : []) + ['modeles' => MODELES_DEPART, 'messagerie' => 'application', 'matomo' => ''];
}

function ecrirePreferences(array $p): void { ecrireFichier(dossierPrive() . '/preferences.json', $p); }

/** Liens de réponse d'une demande : [nom, adresse du lien], le message vide en premier. */
function liensReponse(array $d, array $preferences): array
{
    $l = $d['lignes'];
    if (!isset($l['E-mail'])) return [];
    $mots = ['{nom}' => $l['Nom'], '{structure}' => $l['Structure'] ?? '', '{projet}' => mb_strtolower($l['Projet'] ?? ''), '{référence}' => $d['reference'], '{reference}' => $d['reference']];
    $liens = [];
    foreach ([['nom' => 'Message vide', 'objet' => 'Votre demande de devis {référence}', 'texte' => ''], ...$preferences['modeles']] as $m) {
        $objet = rawurlencode(strtr($m['objet'], $mots));
        $texte = rawurlencode(str_replace("\n", "\r\n", strtr($m['texte'], $mots)));
        $a = str_replace('%40', '@', rawurlencode($l['E-mail']));
        $liens[] = [$m['nom'], $preferences['messagerie'] === 'gmail'
            ? "https://mail.google.com/mail/?view=cm&fs=1&to=$a&su=$objet&body=$texte"
            : "mailto:$a?subject=$objet" . ($texte === '' ? '' : "&body=$texte")];
    }
    return $liens;
}
