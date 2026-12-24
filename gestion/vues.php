<?php
// Écrans de l'administration. Le cadre et l'aperçu viennent des pages Astro de src/pages/gestion/, transformées à la construction.
declare(strict_types=1);

function h(?string $t): string { return htmlspecialchars((string) $t, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

/** Icônes au trait, dessinées sur une grille de 24. */
function icone(string $n): string
{
    static $d = [
        'accueil' => 'M4 20V10M10 20V4M16 20v-7M22 20H2', 'demandes' => 'M4 13h4l1.5 3h5L16 13h4M4 13l2.5-8h11L20 13v6H4z', 'articles' => 'M6 3h8l4 4v14H6zM14 3v4h4M9 12h6M9 16h6', 'realisations' => 'M3 5h18v14H3zM3 9h18M7 13h5M7 16h3',
        'site' => 'M14 4h6v6M20 4l-9 9M18 14v6H4V6h6', 'reglages' => 'M4 7h9M17 7h3M4 17h3M11 17h9M15 4.5v5M9 14.5v5', 'sortir' => 'M14 4H5v16h9M10 12h11M17 8l4 4-4 4', 'chercher' => 'M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM16 16l5 5', 'plus' => 'M12 5v14M5 12h14',
        'repondre' => 'M10 6 4 12l6 6M4 12h10a6 6 0 0 1 6 6v1', 'telephone' => 'M6 3h3l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v3a3 3 0 0 1-3 3A15 15 0 0 1 3 6a3 3 0 0 1 3-3z', 'courriel' => 'M3 6h18v13H3zM3 7l9 7 9-7', 'export' => 'M12 4v11M7 10l5 5 5-5M4 20h16',
        'fermer' => 'M6 6l12 12M18 6 6 18', 'retour' => 'M15 5l-7 7 7 7', 'gras' => 'M7 5h6a3.5 3.5 0 0 1 0 7H7zM7 12h7a3.5 3.5 0 0 1 0 7H7z', 'liste' => 'M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01', 'etapes' => 'M10 6h10M10 12h10M10 18h10M4 4.5 5.5 4v5M4 14.5c.4-1 2.6-1 2.4.6-.1.9-2.4 2-2.4 3.4h2.6',
        'lien' => 'M10 14a4 4 0 0 0 6 .5l3-3a4 4 0 0 0-6-6l-1 1M14 10a4 4 0 0 0-6-.5l-3 3a4 4 0 0 0 6 6l1-1', 'tableau' => 'M4 5h16v14H4zM4 10h16M4 14.5h16M11 10v9', 'exemple' => 'M5 5v14M10 8h9M10 12h9M10 16h5', 'source' => 'M7 4h10v16l-5-4-5 4z',
        'oeil' => 'M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12zM12 9.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5z', 'haut' => 'M12 19V5M6 11l6-6 6 6', 'bas' => 'M12 5v14M6 13l6 6 6-6', 'image' => 'M4 5h16v14H4zM4 16l5-5 4 4 3-3 4 4M15 9h.01', 'calendrier' => 'M4 6h16v14H4zM4 10h16M8 3v4M16 3v4', 'ok' => 'M5 12.5l4.5 4.5L19 7.5',
    ];
    return '<svg class="icone" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' . $d[$n] . '"/></svg>';
}

function cadre(string $titre, string $contenu, string $nonce, bool $menu = true): never
{
    ob_start();
    require __DIR__ . '/cadre.php';
    $page = (string) ob_get_clean();
    $page = str_replace('<script type="module"', '<script type="module" nonce="' . $nonce . '"', $page);
    $barre = '';
    if ($menu) {
        $ici = is_string($_GET['page'] ?? null) ? $_GET['page'] : 'accueil';
        if ($ici === 'nouvelle') $ici = 'demandes';
        $attente = count(array_filter(lireDemandes(), fn($d) => $d['etat'] === 'a-repondre' || aRelancer($d)));
        $liens = '';
        foreach (['accueil' => ['Accueil', '/gestion/'], 'demandes' => ['Demandes', '/gestion/?page=demandes'], 'articles' => ['Articles', '/gestion/?page=articles'], 'realisations' => ['Réalisations', '/gestion/?page=realisations']] as $cle => [$l, $lien]) {
            $liens .= "<a href=\"$lien\"" . (str_starts_with($ici, rtrim($cle, 's')) ? ' aria-current="page"' : '') . '>' . icone($cle) . "<span>$l</span>"
                . ($cle === 'demandes' ? '<b id="attente"' . ($attente ? '' : ' hidden') . '>' . $attente . '<span class="invisible"> à traiter</span></b>' : '') . '</a>';
        }
        $barre = '<nav class="menu" aria-label="Administration">' . $liens . '</nav><div class="pied"><div data-etat role="status"><p>Contrôle du site…</p></div><a href="/gestion/?page=reglages"' . ($ici === 'reglages' ? ' aria-current="page"' : '') . '>' . icone('reglages') . '<span>Réglages</span></a><a href="/" target="_blank" rel="noopener">' . icone('site') . '<span>Voir le site</span></a>'
            . '<form method="post" action="/gestion/?page=deconnexion">' . jeton() . '<button>' . icone('sortir') . '<span>Se déconnecter</span></button></form></div>';
        $avis = $_SESSION['avis'] ?? null;
        $garde = $_SESSION['enregistre'] ?? '';
        unset($_SESSION['avis'], $_SESSION['enregistre']);
        $contenu .= '<div class="annonces" role="status">' . ($avis ? '<p class="avis" data-enregistre="' . h($garde) . '">' . h($avis) . '</p>' : '') . '</div>';
    }
    header('Content-Type: text/html; charset=utf-8');
    // strtr remplace en une fois : un texte saisi ne peut pas contenir un repère qui serait remplacé ensuite.
    exit(strtr($page, ['KC-TITRE' => h($titre), 'KC-GENRE' => $menu ? 'app' : 'seuil', 'KC-BARRE' => $barre, 'KC-CONTENU' => $contenu]));
}

function jeton(): string { return '<input type="hidden" name="jeton" value="' . h($_SESSION['jeton'] ?? '') . '">'; }

function vueConnexion(?string $message, ?string $ref = null): string
{
    return '<div class="entree"><h1>Bonjour</h1><p>Connectez-vous pour gérer votre site.</p>'
        . ($message ? '<p class="alerte" role="alert">' . h($message) . '</p>' : '')
        . '<form method="post" action="/gestion/?page=connexion' . ($ref ? "&amp;ref=$ref" : '') . '">' . jeton()
        . '<div class="champ"><label for="mot_de_passe">Mot de passe</label><input id="mot_de_passe" name="mot_de_passe" type="password" autocomplete="current-password" required autofocus></div>'
        . (!empty(reglages()['code']) ? '<div class="champ"><label for="code">Code de votre application</label><input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="7" required></div>' : '')
        . '<button class="bouton">Se connecter</button></form></div>';
}

/** État de la mise en ligne, demandé par le script une fois la page affichée. @return array{etat:string,html:string} */
function vueEtat(Depot $depot): array
{
    $etat = $depot->publication();
    return ['etat' => $etat['etat'], 'html' => '<p>' . match ($etat['etat']) {
        'enligne' => 'Le site est à jour.',
        'encours' => 'Mise en ligne en cours, 5 à 10 minutes.',
        'refusee' => 'Mise en ligne refusée. Le site n’a pas changé. <a href="' . h($etat['lien']) . '">Voir pourquoi</a>',
        default => 'État du site indisponible.',
    } . '</p>'
        . ($depot->joursCle !== null && $depot->joursCle < 21 ? '<p>La clé GitHub prend fin dans ' . max(0, $depot->joursCle) . ' jour(s). Créez-en une autre, puis relancez l’installation.</p>' : '')];
}

function dateCourte(string $d): string
{
    if (!dateValable($d)) return '';
    [$a, $m, $j] = array_map('intval', explode('-', $d));
    return ($j === 1 ? '1er' : $j) . ' ' . ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'][$m - 1] . " $a";
}


/* Demandes */

const COLONNES_VIDES = [
    'a-repondre' => 'Tout est traité. Les demandes envoyées depuis le site arrivent ici.',
    'en-discussion' => 'Glissez une demande ici dès que vous y avez répondu.',
    'devis-envoye' => 'Glissez une demande ici quand le devis est parti.',
    'gagnee' => 'Les projets acceptés.',
    'perdue' => 'Celles qui n’aboutissent pas.',
];

function jours(string $depuis, string $jusque): int { return (int) (new DateTime($depuis))->diff(new DateTime($jusque))->format('%r%a'); }

function anciennete(string $recue): string
{
    return match ($n = jours(substr($recue, 0, 10), date('Y-m-d'))) { 0 => 'aujourd’hui', 1 => 'hier', default => $n < 31 ? "il y a $n jours" : preg_replace('/ ' . date('Y') . '$/', '', dateCourte(substr($recue, 0, 10))) };
}

function texteRelance(array $d): string
{
    if ($d['relance'] === '' || !in_array($d['etat'], DEMANDES_OUVERTES, true)) return '';
    $n = jours(date('Y-m-d'), $d['relance']);
    return match (true) { $n < 0 => 'Relance en retard de ' . -$n . ($n === -1 ? ' jour' : ' jours'), $n === 0 => 'À relancer aujourd’hui', $n === 1 => 'À relancer demain', default => 'Relance le ' . preg_replace('/ ' . date('Y') . '$/', '', dateCourte($d['relance'])) };
}

/** Ce que la recherche parcourt : la fiche, son état, ses dates en toutes lettres et le téléphone sans espaces. */
function texteCherche(array $d): string
{
    return mb_strtolower(implode(' ', [...array_values($d['lignes']), preg_replace('/\D/', '', $d['lignes']['Téléphone'] ?? ''), $d['besoin'], $d['notes'], $d['reference'], ETATS_DEMANDE[$d['etat']], dateCourte(substr($d['recue'], 0, 10)),
        dateCourte($d['relance']), texteRelance($d), $d['montant'], $d['montant'] !== '' ? euros((float) $d['montant']) : '', $d['etat'] === 'perdue' ? RAISONS_PERTE[$d['raison']] ?? '' : '']));
}

function carteDemande(array $d, ?string $ouverte): string
{
    $l = $d['lignes'];
    $relance = texteRelance($d);
    return '<li class="carte" draggable="true" data-ref="' . h($d['reference']) . '" data-version="' . h($d['version']) . '" style="view-transition-name:' . strtolower(h($d['reference'])) . '" data-texte="' . h(texteCherche($d)) . '">'
        . '<a href="/gestion/?page=demande&amp;ref=' . h($d['reference']) . '" draggable="false"' . ($ouverte === $d['reference'] ? ' aria-current="true"' : '') . '>' . h($l['Nom']) . '</a>'
        . (($l['Structure'] ?? '') !== '' ? '<p>' . h($l['Structure']) . '</p>' : '') . '<p class="extrait">' . h(mb_strimwidth($d['besoin'], 0, 150, '…')) . '</p>'
        . ($d['montant'] !== '' ? '<p class="somme">' . euros((float) $d['montant']) . '</p>' : '')
        . '<p class="bas"><span>' . h($l['Projet']) . '</span><span>' . ($relance ? '<strong' . (aRelancer($d) ? ' class="presse"' : '') . ">$relance</strong>" : anciennete($d['recue'])) . '</span></p></li>';
}

/** Résultat de la recherche, écrit par le script à la place du résumé. */
const RESULTAT = '<p id="resultat" role="status" hidden></p>';

function vueDemandes(array $liste, ?array $ouverte, array $e = [], ?array $nouvelle = null): string
{
    $compte = fn(string $etat) => count(array_filter($liste, fn($d) => $d['etat'] === $etat));
    $relances = count(array_filter($liste, 'aRelancer'));
    $n = $compte('a-repondre');
    $resume = $n + $relances === 0 ? 'Rien d’urgent. Vous êtes à jour.'
        : implode(' et ', array_filter([$n ? ($n > 1 ? "$n demandes attendent" : 'Une demande attend') . ' une réponse' : '', $relances ? ($relances > 1 ? "$relances relances sont" : 'une relance est') . ' à faire' : ''])) . '.';
    $colonnes = '';
    foreach (ETATS_DEMANDE as $etat => $nom) {
        $ici = array_filter($liste, fn($d) => $d['etat'] === $etat);
        // Les relances à faire passent devant.
        usort($ici, fn($a, $b) => [aRelancer($b), $b['recue']] <=> [aRelancer($a), $a['recue']]);
        $colonnes .= "<section class=\"colonne\" data-colonne=\"$etat\" aria-labelledby=\"c-$etat\"><h2 id=\"c-$etat\">$nom " . (in_array($etat, ['devis-envoye', 'gagnee'], true) && sommeDemandes($ici) > 0 ? '<small>' . euros(sommeDemandes($ici)) . '</small> ' : '') . '<span class="n" data-n="' . count($ici) . '">' . count($ici) . '</span></h2><ul>'
            . implode('', array_map(fn($d) => carteDemande($d, $ouverte['reference'] ?? null), $ici)) . '</ul><p class="vide">' . COLONNES_VIDES[$etat] . '</p></section>';
    }
    return '<div class="ecran demandes"><header class="tete"><div><h1>Demandes</h1><p id="resume">' . mb_strtoupper(mb_substr($resume, 0, 1)) . mb_substr($resume, 1) . '</p>' . RESULTAT . '</div>'
        . '<label class="recherche">' . icone('chercher') . '<span class="invisible">Rechercher une demande</span><input type="search" id="recherche" placeholder="Nom, mot, date, montant…" autocomplete="off"></label>'
        . ($liste ? '<a class="rond" href="/gestion/?page=export" title="Exporter pour Excel">' . icone('export') . '<span class="invisible">Exporter pour Excel</span></a>' : '') . '<a class="bouton" href="/gestion/?page=nouvelle" data-ajouter>' . icone('plus') . 'Ajouter</a></header>'
        . '<div class="tableau" data-jeton="' . h($_SESSION['jeton']) . '">' . $colonnes . '</div><aside class="volet" aria-label="Fiche de la demande"' . ($ouverte || $nouvelle ? '' : ' hidden') . '>' . ($ouverte ? voletDemande($ouverte, $e, memeClient($ouverte, $liste)) : ($nouvelle ? voletNouvelle($nouvelle, $e) : '')) . '</aside></div>';
}

function voletDemande(array $d, array $e, array $autres = []): string
{
    $l = $d['lignes'];
    $ref = h($d['reference']);
    $details = '';
    foreach (array_diff_key($l, ['Nom' => 1, 'Structure' => 1]) as $nom => $v) {
        $details .= '<div><dt>' . h($nom) . '</dt><dd>' . ($nom === 'E-mail' ? '<button type="button" class="copier" data-copier="' . h($v) . '" title="Copier l’adresse">' . h($v) . '</button>' : h($v)) . '</dd></div>';
    }
    $suivi = '';
    foreach (array_reverse($d['suivi']) as [$jour, $etat]) $suivi .= '<li><span>' . h(ETATS_DEMANDE[$etat] ?? $etat) . '</span> ' . dateCourte($jour) . '</li>';
    $suivi .= '<li><span>Demande reçue</span> ' . dateCourte(substr($d['recue'], 0, 10)) . '</li>';
    $etats = '';
    foreach (ETATS_DEMANDE as $cle => $nom) $etats .= '<label><input type="radio" name="etat" value="' . $cle . '"' . ($cle === $d['etat'] ? ' checked' : '') . "><span>$nom</span></label>";
    $rapides = '';
    foreach (['+1 day' => 'Demain', '+3 days' => 'Dans 3 jours', '+1 week' => 'Dans une semaine', '+1 month' => 'Dans un mois'] as $quand => $nom) $rapides .= '<button type="button" data-relance="' . date('Y-m-d', strtotime($quand)) . "\">$nom</button>";
    $preferences = lirePreferences();
    $reponses = '';
    foreach (liensReponse($d, $preferences) as [$nom, $lien]) $reponses .= '<li><a data-repondre href="' . h($lien) . '"' . ($preferences['messagerie'] === 'gmail' ? ' target="_blank" rel="noopener noreferrer"' : '') . '>' . h($nom) . '</a></li>';
    $dejaVu = '';
    foreach ($autres as $a) $dejaVu .= '<li><a data-ouvrir href="/gestion/?page=demande&amp;ref=' . h($a['reference']) . '">' . h($a['lignes']['Projet'] ?? 'Demande') . '</a> ' . h(dateCourte(substr($a['recue'], 0, 10)) . ', ' . mb_strtolower(ETATS_DEMANDE[$a['etat']]) . ($a['montant'] !== '' ? ', ' . euros((float) $a['montant']) : '')) . '</li>';
    return '<div class="volet-tete"><div><h2 tabindex="-1">' . h($l['Nom']) . '</h2><p>' . h(($l['Structure'] ?? '') !== '' ? "$l[Structure], $ref" : $ref) . '</p></div><a class="rond" href="/gestion/?page=demandes" data-fermer-volet title="Fermer">' . icone('fermer') . '<span class="invisible">Fermer la fiche</span></a></div>'
        . '<div class="volet-corps">' . vueErreurs($e)
        . '<div class="gestes">' . ($reponses ? '<details class="repondre"><summary class="bouton">' . icone('repondre') . 'Répondre</summary><ul>' . $reponses . '<li><a href="/gestion/?page=reglages#reponses">Modifier les modèles</a></li></ul></details>' : '')
        . (($l['Téléphone'] ?? '') !== '' ? '<a class="bouton' . ($reponses ? ' discret' : '') . '" data-repondre href="tel:' . h(preg_replace('/[^\d+]/', '', $l['Téléphone'])) . '">' . icone('telephone') . 'Appeler</a>' : '')
        . '<a class="bouton discret" href="https://mail.google.com/mail/#search/' . $ref . '" target="_blank" rel="noopener noreferrer">' . icone('courriel') . 'Gmail</a></div>'
        . '<section><h3>Son besoin</h3><p class="besoin">' . h($d['besoin'] ?: 'Pas encore décrit.') . "</p><dl>$details</dl></section>" . ($dejaVu ? "<section><h3>Ses autres demandes</h3><ul class=\"deja\">$dejaVu</ul></section>" : '')
        . "<form method=\"post\" action=\"/gestion/?page=demande&amp;ref=$ref\" data-fiche novalidate>" . jeton() . '<input type="hidden" name="version" value="' . h($d['version']) . '">'
        . '<fieldset><legend>Où en êtes-vous ?</legend><div class="segments">' . $etats . '</div></fieldset>'
        . '<div class="champ montant"><label for="montant">Montant du devis</label><span class="unite"><input id="montant" name="montant" inputmode="decimal" autocomplete="off" placeholder="2 500" value="' . h($d['montant'] === '' || isset($e['montant']) ? $d['montant'] : trim(str_replace('€', '', euros((float) $d['montant'])), " \u{00A0}")) . '"' . (isset($e['montant']) ? ' aria-invalid="true" aria-describedby="e-montant"' : '') . '><span aria-hidden="true">€</span></span>' . (isset($e['montant']) ? '<p class="erreur" id="e-montant">' . h($e['montant']) . '</p>' : '') . '<p class="aide">Visible par vous seul.</p></div>'
        . '<div class="raison">' . champ('raison', 'Pourquoi est-elle perdue ?', $d['raison'], $e, 30, '', 'text', false, ['' => 'Choisir'] + RAISONS_PERTE) . '</div>'
        . '<fieldset><legend>Relancer</legend><div class="rapides">' . $rapides . '</div><div class="date"><label for="relance">Le</label><input id="relance" name="relance" type="date" value="' . h($d['relance']) . '"><button type="button" data-relance="">Retirer</button></div>' . (isset($e['relance']) ? '<p class="erreur">' . h($e['relance']) . '</p>' : '') . '</fieldset>'
        . '<fieldset><legend><label for="notes">Vos notes</label></legend><textarea id="notes" name="notes" maxlength="5000" placeholder="Ce qui a été dit, ce qui reste à préciser…">' . h($d['notes']) . '</textarea><p class="aide">Le client peut demander à les lire.</p></fieldset>'
        . '<p class="sauvegarde" aria-live="polite">Tout s’enregistre automatiquement.</p><noscript><button class="bouton">Enregistrer</button></noscript>'
        . "<details><summary>Historique et conservation</summary><ol class=\"histoire\">$suivi</ol>"
        . '<div class="champ"><label for="contact">Dernier contact</label><input id="contact" name="contact" type="date" max="' . date('Y-m-d') . '" value="' . h($d['contact']) . '">' . (isset($e['contact']) ? '<p class="erreur" id="e-contact">' . h($e['contact']) . '</p>' : '') . '</div>'
        . '<p class="aide">La fiche s’effacera trois ans après, le ' . (dateValable($d['contact']) ? dateCourte(finDemande($d)) : 'jour indiqué') . '.</p></details>'
        . '<details><summary>Effacer cette fiche</summary><p>Elle est effacée pour de bon. À faire si le client le demande, avec ses e-mails dans votre messagerie.</p><button class="bouton danger" name="faire" value="supprimer">Effacer définitivement</button></details></form></div>';
}

function voletNouvelle(array $a, array $e): string
{
    $c = fn(string $n, int $max, string $type = 'text', bool $facultatif = false, array $choix = [], string $aide = '') => champ(adresse($n), $n, $a[$n] ?? '', $e, $max, $aide, $type, $facultatif, $choix);
    $liste = fn(array $l) => array_combine($l, $l);
    return '<div class="volet-tete"><div><h2 tabindex="-1">Ajouter une demande</h2><p>Reçue par téléphone, par recommandation, lors d’une rencontre…</p></div><a class="rond" href="/gestion/?page=demandes" data-fermer-volet title="Fermer">' . icone('fermer') . '<span class="invisible">Fermer</span></a></div>'
        . '<div class="volet-corps">' . vueErreurs($e) . '<form method="post" action="/gestion/?page=nouvelle" data-nouvelle novalidate>' . jeton()
        . $c('Nom', 150) . $c('Structure', 150, 'text', true)
        . '<div class="paire">' . $c('Téléphone', 30, 'tel') . $c('E-mail', 254, 'email') . '</div>'
        . '<div class="paire">' . $c('Projet', 50, 'text', false, $liste(PROJETS_DEMANDE)) . $c('Profil', 50, 'text', true, ['' => 'Choisir'] + $liste(PROFILS_DEMANDE)) . '</div>'
        . champ('besoin', 'Son besoin', $a['besoin'] ?? '', $e, 5000, '', 'lignes', true)
        . '<div class="paire">' . $c('Origine', 50, 'text', false, $liste(ORIGINES)) . champ('recue', 'Reçue le', $a['recue'], $e, 10, '', 'date') . '</div>'
        . '<div class="gestes"><button class="bouton">Ajouter la demande</button></div></form></div>';
}

/* Accueil */

const MOIS_COURTS = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];

function nombre(int $n, string $un, string $plusieurs): string { return "$n " . ($n > 1 ? $plusieurs : $un); }

function delaiEnMots(float $heures): string
{
    if ($heures < 1) return 'Moins d’une heure';
    if ($heures < 24) return nombre((int) round($heures), 'heure', 'heures');
    return nombre((int) round($heures / 24), 'jour', 'jours');
}

/** Barres horizontales triées : le nom, la barre et sa valeur. */
function repartition(string $titre, array $n): string
{
    $max = max($n);
    $s = '';
    foreach ($n as $nom => $v) $s .= '<li><span>' . h((string) $nom) . '</span><i style="--l:' . round($v / $max * 100, 1) . '%"></i><b>' . $v . '</b></li>';
    return "<section class=\"panneau\"><h2>$titre</h2><ul class=\"barres\">$s</ul></section>";
}

/** Barres verticales, un mois par barre. @param array<string,array{0:int,1?:string,2?:int}> $mois  nombre, précision au survol, seconde colonne du tableau */
function grapheMois(string $titre, array $mois, array $unite, array $colonnes): string
{
    $max = max(1, ...array_column($mois, 0));
    $barres = $table = '';
    foreach ($mois as $m => $v) {
        [$an, $mm] = array_map('intval', explode('-', $m));
        $barres .= '<li style="--h:' . round($v[0] / $max, 3) . '"><span class="info"><strong>' . nombre($v[0], ...$unite) . '</strong>' . ($v[1] ?? '') . '<br>' . MOIS_COURTS[$mm - 1] . " $an" . ($m === date('Y-m') ? ', en cours' : '') . '</span><b>' . ($v[0] ?: '') . '</b><i></i><span>' . MOIS_COURTS[$mm - 1] . ($mm === 1 ? "<br>$an" : '') . '</span></li>';
        $table .= '<tr><th scope="row">' . MOIS_COURTS[$mm - 1] . " $an</th><td>$v[0]</td>" . (isset($colonnes[1]) ? '<td>' . ($v[2] ?? 0) . '</td>' : '') . '</tr>';
    }
    return "<section class=\"panneau large\"><h2>$titre <span>" . array_sum(array_column($mois, 0)) . '</span></h2><ol class="mois" aria-hidden="true">' . $barres . '</ol>'
        . '<details><summary>Voir les chiffres</summary><table><thead><tr><th scope="col">Mois</th>' . implode('', array_map(fn($t) => "<th scope=\"col\">$t</th>", $colonnes)) . '</tr></thead><tbody>' . $table . '</tbody></table></details></section>';
}

/** Demandes à traiter, ce qui attend depuis le plus longtemps d'abord : [jours d'attente, quoi, demande]. */
function aFaire(array $liste): array
{
    $faire = [];
    foreach ($liste as $d) {
        if (aRelancer($d)) $faire[] = [jours($d['relance'], date('Y-m-d')), texteRelance($d), $d];
        elseif ($d['etat'] === 'a-repondre') {
            $n = jours(substr($d['recue'], 0, 10), date('Y-m-d'));
            $faire[] = [$n, $n === 0 ? 'Reçue aujourd’hui' : 'Attend une réponse depuis ' . nombre($n, 'jour', 'jours'), $d];
        }
    }
    usort($faire, fn($a, $b) => $b[0] <=> $a[0]);
    return $faire;
}

function vueAccueil(array $liste): string
{
    $auj = date('Y-m-d');
    $semaine = ['Dimanche', 'Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'][(int) date('w')];
    $tete = '<div class="ecran accueil"><header class="tete"><div><h1>Aujourd’hui</h1><p>' . $semaine . ' ' . dateCourte($auj) . '</p></div><a class="bouton" href="/gestion/?page=nouvelle">' . icone('plus') . 'Ajouter une demande</a></header>';
    if (!$liste) {
        return $tete . '<section class="panneau"><h2>Votre première demande</h2><p>Les demandes envoyées depuis la page Devis de votre site arriveront ici, avec ce qu’il faut faire et vos chiffres. Vous pouvez aussi ajouter une demande reçue par téléphone ou par recommandation.</p></section>' . placeVisites() . '</div>';
    }
    $faire = aFaire($liste);
    $s = '';
    foreach (array_slice($faire, 0, 8) as [$n, $quoi, $d]) {
        $l = $d['lignes'];
        $s .= '<li><a href="/gestion/?page=demande&amp;ref=' . h($d['reference']) . '"><b>' . h($l['Nom']) . '</b><span>' . h(implode(', ', array_filter([$l['Structure'] ?? '', $l['Projet'] ?? '']))) . '</span></a><p' . ($n > 1 ? ' class="presse"' : '') . ">$quoi</p></li>";
    }
    $reste = count($faire) - 8;
    $aFaire = '<section class="groupe"><h2>À faire <span>' . count($faire) . '</span></h2>' . ($s ? "<ul class=\"lignes-app faire\">$s</ul>" . ($reste > 0 ? '<p class="suite"><a href="/gestion/?page=demandes">Et ' . nombre($reste, 'autre', 'autres') . ' dans le tableau</a></p>' : '')
        : '<p class="panneau calme">' . icone('ok') . 'Rien à faire aujourd’hui. Vous êtes à jour.</p>') . '</section>';

    $c = statistiquesDemandes($liste);
    $g = count($c['gagnees']);
    $decidees = $g + count($c['perdues']);
    $sans = fn(array $l) => count(array_filter($l, fn($d) => $d['montant'] === ''));
    $manque = fn(array $l) => $sans($l) ? ', dont ' . $sans($l) . ' sans montant' : '';
    $chiffre = fn(string $nom, string $valeur, string $detail) => "<div><dt>$nom</dt><dd><strong>$valeur</strong><span>$detail</span></dd></div>";
    $chiffres = '<section class="groupe"><h2>Vos chiffres <span>12 derniers mois</span></h2><dl class="panneau chiffres">'
        . $chiffre('Devis en attente', euros(sommeDemandes($c['attente'])), nombre(count($c['attente']), 'devis envoyé', 'devis envoyés') . $manque($c['attente']))
        . $chiffre('Gagné', euros(sommeDemandes($c['gagnees'])), nombre($g, 'projet', 'projets') . $manque($c['gagnees']))
        // Sous dix décisions, un pourcentage tromperait.
        . $chiffre('Devis gagnés', $decidees === 0 ? 'Aucune décision' : ($decidees < 10 ? "$g sur $decidees" : round($g / $decidees * 100) . "\u{00A0}%"), $decidees === 0 ? 'Classez vos demandes en gagnées ou perdues' : ($decidees < 10 ? 'demandes gagnées ou perdues' : "$g sur $decidees demandes décidées"))
        . $chiffre('Délai de réponse', $c['delai'] === null ? 'Pas encore connu' : delaiEnMots($c['delai']), $c['delai'] === null ? 'Passez une demande « En discussion » quand vous répondez' : ($c['reponses'] > 1 ? 'habituel, sur ' . $c['reponses'] . ' réponses' : 'pour une seule réponse')) . '</dl></section>';

    $mois = array_map(fn($v) => [$v['recues'], $v['gagnees'] ? ', dont ' . nombre($v['gagnees'], 'gagnée', 'gagnées') : '', $v['gagnees']], $c['mois']);
    $graphe = grapheMois('Demandes reçues par mois', $mois, ['demande', 'demandes'], ['Reçues', 'Gagnées depuis']);
    return $tete . $aFaire . $chiffres . '<div class="graphes">' . $graphe . ($c['recues'] ? repartition('Par projet', $c['projets']) . repartition('Par profil', $c['profils']) : '')
        . (count($c['origines']) > 1 ? repartition('Par origine', $c['origines']) : '') . ($c['raisons'] ? repartition('Pourquoi elles sont perdues', $c['raisons']) : '') . '</div><p class="aide">Les fiches effacées ne comptent plus dans ces chiffres.</p>' . placeVisites() . '</div>';
}

/** Visites du site : chargées après l'affichage, Matomo peut mettre plusieurs secondes à répondre. */
function placeVisites(): string
{
    return '<section class="groupe visites" id="visites"><h2>Visites du site <span>12 derniers mois</span></h2>' . (lirePreferences()['matomo'] !== ''
        ? '<div data-visites role="status"><p class="panneau">Lecture de Matomo…</p></div>'
        : '<p class="panneau">Vos visites peuvent s’afficher ici, à côté de vos demandes. <a href="/gestion/?page=reglages#visites">Relier Matomo</a></p>') . '</section>';
}

function vueVisites(array $v): string
{
    $lu = date('G \h i', $v['lu']);
    $note = '<p class="aide">' . (isset($v['souci']) ? h($v['souci']) . ' Derniers chiffres connus : ' . dateCourte(date('Y-m-d', $v['lu'])) . ", $lu. " : "Chiffres de $lu. ")
        . 'Les visiteurs qui refusent la mesure ne sont pas comptés.</p>';
    if (!$v['visites']) return '<p class="panneau">Matomo n’a encore compté aucune visite.</p>' . $note;
    // Sous cent visites, un pourcentage tromperait.
    $part = fn(int $n) => $v['visites'] < 100 ? "$n sur $v[visites] visites" : str_replace('.', ',', (string) round($n / $v['visites'] * 100, 1)) . "\u{00A0}% des visites";
    $etape = fn(string $nom, int $n, string $detail) => "<li><span>$nom</span><strong>" . number_format($n, 0, ',', "\u{00A0}") . "</strong><span>$detail</span></li>";
    $parcours = '<ol class="panneau parcours">' . $etape('Visites', $v['visites'], 'sur tout le site') . $etape('Page Devis ouverte', $v['devis'], $part($v['devis'])) . $etape('Demande envoyée', $v['envoyees'], $part($v['envoyees'])) . '</ol>';
    $pages = [];
    foreach (array_slice($v['pages'], 0, 8, true) as $chemin => $n) $pages[titrePage((string) $chemin)] = $n;
    return $parcours . '<div class="graphes">' . grapheMois('Visites par mois', array_map(fn($n) => [$n], $v['mois']), ['visite', 'visites'], ['Visites'])
        . ($v['provenances'] ? repartition('D’où viennent vos visiteurs', $v['provenances']) : '') . ($pages ? repartition('Pages les plus vues', $pages) : '') . '</div>' . $note;
}

/* Réglages */

function vueReglages(array $p, array $e): string
{
    $modeles = '';
    $vide = ['nom' => '', 'objet' => 'Votre demande de devis {référence}', 'texte' => ''];
    foreach ([...$p['modeles'], ...(count($p['modeles']) < MODELES_MAX ? [$vide] : [])] as $k => $m) {
        $neuf = $k === count($p['modeles']);
        $modeles .= '<details' . (isset($e['modeles']) && ($m['nom'] === '') !== ($m['texte'] === '') ? ' open' : '') . '><summary>' . ($neuf ? 'Ajouter un modèle' : h($m['nom'] ?: 'Sans nom')) . '</summary><div class="modele">'
            . "<div class=\"champ\"><label for=\"m$k-nom\">Nom</label><input id=\"m$k-nom\" name=\"modeles[$k][nom]\" type=\"text\" maxlength=\"60\" value=\"" . h($m['nom']) . '"></div>'
            . "<div class=\"champ\"><label for=\"m$k-objet\">Objet de l’e-mail</label><input id=\"m$k-objet\" name=\"modeles[$k][objet]\" type=\"text\" maxlength=\"150\" value=\"" . h($m['objet']) . '"></div>'
            . "<div class=\"champ\"><label for=\"m$k-texte\">Texte</label><textarea id=\"m$k-texte\" name=\"modeles[$k][texte]\" maxlength=\"1500\">" . h($m['texte']) . '</textarea></div></div></details>';
    }
    $matin = (int) @file_get_contents(dossierPrive() . '/matin');
    // Si le crontab ne peut pas être lu, rien n'est écrit : les autres tâches (déploiement) seraient effacées.
    $commande = 't=$(crontab -l) && { echo "$t" | grep -v gestion/matin.php; echo "3 8 * * 1-5 $(command -v php) $HOME/public_html/gestion/matin.php"; } | crontab -';
    $appareils = '';
    foreach (lireNotifications()['appareils'] as $a) $appareils .= '<li data-appareil="' . h($a['id']) . '"><span>' . h($a['nom']) . ' <small>depuis le ' . dateCourte($a['ajoute']) . '</small></span><form method="post" action="/gestion/?page=reglages">' . jeton() . '<input type="hidden" name="id" value="' . h($a['id']) . '"><button class="effacer" name="faire" value="appareil-retirer">Désactiver<span class="invisible"> ' . h($a['nom']) . '</span></button></form></li>';
    $choix = fn(string $v, string $nom, string $aide) => "<label class=\"choix\"><input type=\"radio\" name=\"messagerie\" value=\"$v\"" . ($p['messagerie'] === $v ? ' checked' : '') . "><span><b>$nom</b><span>$aide</span></span></label>";
    return '<div class="ecran reglages-app"><header class="tete"><div><h1>Réglages</h1></div></header>' . ($e ? '<p class="alerte" role="alert">' . h(reset($e)) . '</p>' : '')
        . '<section class="panneau" id="notifications"><h2>Notifications</h2><p>Votre téléphone vous prévient dès qu’une demande arrive par le site, sans afficher le nom du client. Avec l’e-mail du matin, il rappelle aussi ce qu’il y a à faire.</p>'
        . '<form method="post" action="/gestion/?page=reglages" data-notifications data-cle="' . h(clePublique()) . '">' . jeton() . '<input type="hidden" name="faire" value="appareil"><input type="hidden" name="adresse"><input type="hidden" name="p256dh"><input type="hidden" name="auth"><input type="hidden" name="nom"><p class="aide" data-info>Les notifications demandent un navigateur récent, avec JavaScript.</p><button type="button" class="bouton" hidden>Activer sur cet appareil</button></form>'
        . ($appareils ? "<ul class=\"appareils\">$appareils</ul>" . '<form method="post" action="/gestion/?page=reglages">' . jeton() . '<button class="bouton discret" name="faire" value="appareil-essai">Envoyer un essai</button></form>' : '') . '</section>'
        . '<section class="panneau" id="installer"><h2>Installer l’application</h2><p>Sur iPhone, ouvrez cette page dans Safari : bouton Partager, puis « Sur l’écran d’accueil ». Sur Android : menu du navigateur, puis « Installer l’application ».</p></section>'
        . '<section class="panneau" id="reponses"><h2>Répondre à un client</h2><form method="post" action="/gestion/?page=reglages">' . jeton()
        . '<fieldset><legend>Ouvrir les réponses dans</legend>' . $choix('application', 'La messagerie de l’appareil', 'Mail, Outlook ou l’application choisie par défaut.') . $choix('gmail', 'Gmail', 'Dans un nouvel onglet du navigateur.') . '</fieldset>'
        . '<fieldset><legend>Modèles</legend><p class="aide">Ils apparaissent sous « Répondre ». {nom}, {structure}, {projet} et {référence} sont remplacés par ceux du client. Videz un modèle pour le retirer.</p>' . $modeles . '</fieldset>'
        . '<button class="bouton" name="faire" value="reponses">Enregistrer les réponses</button></form></section>'
        . '<section class="panneau" id="visites"><h2>Visites du site</h2>' . ($p['matomo'] !== ''
            ? '<p>Matomo est relié. L’accueil affiche des totaux, mis à jour chaque heure.</p><form method="post" action="/gestion/?page=reglages">' . jeton() . '<button class="bouton discret" name="faire" value="matomo-retirer">Retirer la clé</button></form>'
            : '<p>Reliez Matomo avec une clé en lecture seule. Elle reste sur votre serveur et ne s’affiche plus ensuite.</p><form method="post" action="/gestion/?page=reglages" autocomplete="off">' . jeton()
                . champ('cle', 'Clé Matomo', '', $e, 32, '32 lettres et chiffres. Créez-la avec un compte Matomo qui a seulement le droit de voir.', 'password') . '<button class="bouton" name="faire" value="matomo">Relier Matomo</button></form>') . '</section>'
        . '<section class="panneau" id="matin"><h2>E-mail du matin</h2><p>' . ($matin > time() - 4 * 86400 ? 'Actif. Dernier contrôle le ' . dateCourte(date('Y-m-d', $matin)) . '.' : 'Pas encore actif.') . ' Du lundi au vendredi vers 8 h, vous recevez la liste des réponses et des relances à faire. Aucun e-mail si vous êtes à jour.</p>'
        . '<p class="aide">Pour l’activer, copiez cette ligne dans le terminal du serveur :</p><div class="commande"><code>' . h($commande) . '</code><button type="button" class="bouton discret" data-copier="' . h($commande) . '">Copier</button></div></section>' . '</div>';
}

/* Articles */

function vueArticles(array $articles): string
{
    $s = '';
    foreach ([true => 'Brouillons', false => 'En ligne'] as $brouillon => $nom) {
        $ici = array_filter($articles, fn($a) => $a['brouillon'] === (bool) $brouillon);
        if (!$ici) continue;
        $s .= "<section class=\"groupe\"><h2>$nom <span>" . count($ici) . '</span></h2><ul class="lignes-app">';
        foreach ($ici as $a) {
            if (isset($a['souci'])) {
                $s .= '<li data-texte="' . h($a['nom']) . '"><div><b>' . h($a['nom']) . '</b><span>Illisible ici : ' . h($a['souci']) . ' À corriger dans GitHub.</span></div></li>';
                continue;
            }
            $s .= '<li data-texte="' . h(mb_strtolower("$a[titre] $a[resume]")) . '"><a href="/gestion/?page=article&amp;nom=' . h($a['nom']) . '"><b>' . h($a['titre']) . '</b><span>' . h($a['resume'] ?: 'Pas encore de résumé') . '</span></a><p>' . h(THEMES[$a['theme']] ?? 'Sans thème') . '</p><p>' . ($brouillon ? 'Invisible' : dateCourte($a['relu'] ?: $a['publie'])) . '</p>'
                . ($brouillon ? '' : '<a class="rond" href="/conseils/' . h($a['nom']) . '/" target="_blank" rel="noopener" title="Voir la page">' . icone('site') . '<span class="invisible">Voir la page « ' . h($a['titre']) . ' »</span></a>') . '</li>';
        }
        $s .= '</ul></section>';
    }
    return '<div class="ecran"><header class="tete"><div><h1>Articles</h1><p id="resume">Les conseils publiés sur votre site.</p>' . RESULTAT . '</div><label class="recherche">' . icone('chercher') . '<span class="invisible">Rechercher un article</span><input type="search" id="recherche" placeholder="Rechercher" autocomplete="off"></label><a class="bouton" href="/gestion/?page=article">' . icone('plus') . 'Écrire</a></header>'
        . ($s ?: '<p class="vide">Aucun article pour le moment. Commencez par la question que vos clients posent le plus souvent.</p>') . '</div>';
}

function champ(string $nom, string $intitule, string $valeur, array $e, int $max, string $aide = '', string $type = 'text', bool $facultatif = false, array $choix = []): string
{
    $decrit = trim(($aide ? "a-$nom " : '') . (isset($e[$nom]) ? "e-$nom" : ''));
    $attr = 'id="' . $nom . '" name="' . $nom . '"' . ($decrit ? " aria-describedby=\"$decrit\"" : '') . (isset($e[$nom]) ? ' aria-invalid="true"' : '');
    $s = '<div class="champ"><label for="' . $nom . '">' . h($intitule) . ($facultatif ? ' <small>(facultatif)</small>' : '') . '</label>' . ($aide ? "<p class=\"aide\" id=\"a-$nom\">" . h($aide) . '</p>' : '');
    if ($choix) {
        $s .= "<select $attr>";
        foreach ($choix as $v => $l) $s .= '<option value="' . h((string) $v) . '"' . ((string) $v === $valeur ? ' selected' : '') . '>' . h($l) . '</option>';
        $s .= '</select>';
    } elseif ($type === 'lignes') $s .= "<textarea $attr rows=\"3\" maxlength=\"$max\">" . h($valeur) . '</textarea>';
    else $s .= "<input $attr type=\"$type\" value=\"" . h($valeur) . '"' . ($type === 'text' ? " maxlength=\"$max\"" : '') . '>';
    return $s . (isset($e[$nom]) ? "<p class=\"erreur\" id=\"e-$nom\">" . h($e[$nom]) . '</p>' : '') . '</div>';
}

function vueErreurs(array $e): string
{
    if (!$e) return '';
    return '<p class="alerte" role="alert">' . h($e['general'] ?? 'Rien n’est encore enregistré : ' . (count($e) > 1 ? count($e) . ' champs sont' : 'un champ est') . ' à corriger.') . '</p>';
}

function vueArticle(array $a, string $nom, bool $publie, string $version, array $e, string $nouveauNom = ''): string
{
    $c = fn(string $n, string $aide = '', string $type = 'text', array $choix = []) => champ($n, CHAMPS_ARTICLE[$n][0], $a[$n], $e, CHAMPS_ARTICLE[$n][1], $aide, $type, !CHAMPS_ARTICLE[$n][2], $choix);
    $outils = '';
    foreach (['titre' => 'Partie', 'gras' => '', 'liste' => '', 'etapes' => '', 'lien' => '', 'tableau' => 'Tableau', 'exemple' => 'Exemple', 'source' => 'Source'] as $o => $l) {
        $aide = ['titre' => 'Titre de partie', 'gras' => 'Gras (Ctrl + B)', 'liste' => 'Liste', 'etapes' => 'Liste numérotée', 'lien' => 'Lien (Ctrl + K)', 'tableau' => 'Insérer un tableau', 'exemple' => 'Insérer un exemple fictif', 'source' => 'Insérer une source'][$o];
        $outils .= "<button type=\"button\" data-outil=\"$o\" title=\"$aide\" aria-label=\"$aide\">" . ($o === 'titre' ? '' : icone($o)) . ($l ? "<span>$l</span>" : '') . '</button>';
    }
    $pages = '';
    foreach (glob(dossierPublic() . '/{,conseils/}*/index.html', GLOB_BRACE) ?: [] as $f) {
        $chemin = substr(dirname($f), strlen(dossierPublic())) . '/';
        if (!preg_match('~^/(gestion|matomo)/~', $chemin)) $pages .= '<option value="' . h($chemin) . '">';
    }
    $gros = fn(string $n, string $invite) => '<label class="invisible" for="' . $n . '">' . CHAMPS_ARTICLE[$n][0] . '</label><textarea class="nu" id="' . $n . '" name="' . $n . '" rows="1" maxlength="' . CHAMPS_ARTICLE[$n][1] . '" placeholder="' . $invite . '"' . (isset($e[$n]) ? " aria-invalid=\"true\" aria-describedby=\"e-$n\"" : '') . '>' . h($a[$n]) . '</textarea>' . (isset($e[$n]) ? "<p class=\"erreur\" id=\"e-$n\">" . h($e[$n]) . '</p>' : '');
    $boutons = $publie
        ? '<button class="bouton" name="faire" value="publier">Publier les changements</button>'
        : '<button class="bouton discret" name="faire" value="brouillon">Garder en brouillon</button><button class="bouton" name="faire" value="publier">Publier</button>';
    return '<form class="redaction" method="post" action="/gestion/?page=article' . ($nom === '' ? '' : '&amp;nom=' . h($nom)) . '" data-article="' . h($nom ?: 'nouveau') . '" novalidate>' . jeton() . '<input type="hidden" name="version" value="' . h($version) . '">'
        // La touche Entrée enregistre sans publier par surprise.
        . ($publie ? '' : '<button class="cache" name="faire" value="brouillon" tabindex="-1" aria-hidden="true">Enregistrer</button>')
        . '<header class="barre"><a class="rond" href="/gestion/?page=articles" title="Tous les articles">' . icone('retour') . '<span class="invisible">Tous les articles</span></a><p>' . ($publie ? 'En ligne' : ($nom === '' ? 'Nouvel article' : 'Brouillon')) . '<span id="modifie" hidden>, modifié</span></p>'
        . '<div class="actions"><button class="bouton discret" formaction="/gestion/?page=apercu" formtarget="apercu" data-apercu>' . icone('oeil') . '<span>Aperçu</span></button>' . $boutons . '</div></header>'
        . '<div class="feuille"><h1 class="invisible">' . ($nom === '' ? 'Nouvel article' : h($a['titre'] ?: 'Sans titre')) . '</h1>' . vueErreurs($e)
        . '<div class="titre">' . $gros('titre', 'La question de votre client') . '</div><div class="resume">' . $gros('resume', 'Une phrase de résumé') . '</div>'
        . '<div class="bref"><b>En bref</b>' . $gros('bref', 'La réponse complète en deux ou trois phrases, avant le détail.') . '</div>'
        . "<div class=\"outils\" role=\"toolbar\" aria-label=\"Mise en forme\" hidden>$outils<button type=\"button\" class=\"brut\" data-brut aria-pressed=\"false\" title=\"Voir le texte sans mise en forme\">Texte brut</button></div>"
        . '<div class="outils-tableau" hidden><button type="button" data-case="ligne">Ajouter une ligne</button><button type="button" data-case="colonne">Ajouter une colonne</button><button type="button" data-case="moins">Retirer la ligne</button><button type="button" data-case="tout">Retirer le tableau</button></div>'
        . '<label class="invisible" for="corps">Texte de l’article</label><textarea id="corps" name="corps" rows="24" spellcheck="true"' . (isset($e['corps']) ? ' aria-describedby="e-corps" aria-invalid="true"' : '') . '>' . h($a['corps']) . '</textarea>'
        . (isset($e['corps']) ? '<p class="erreur" id="e-corps">' . h($e['corps']) . '</p>' : '') . '</div>'
        . '<aside class="reglages" aria-label="Réglages de l’article"><section class="controle"><h2>Avant de publier</h2><ul id="controle"></ul></section>'
        . '<details open><summary>Classement</summary>' . $c('theme', '', 'text', ['' => 'Choisir'] + THEMES) . $c('publie', 'La vraie date, transmise à Google.', 'date') . $c('relu', 'Affichée. Seulement après une vraie mise à jour.', 'date')
        . ($nom === '' ? champ('nom', 'Adresse de la page', $nouveauNom, $e, 80, 'Ne change plus après la création.') : '') . '</details>'
        . '<details open><summary>Dans Google</summary><div class="google" aria-hidden="true"><p id="g-titre"></p><p>kontaktcom.fr › conseils</p><p id="g-texte"></p></div>' . $c('description', '', 'lignes') . '<p class="compte" data-compte="description" data-ideal="160"></p>' . $c('titreSeo', 'S’il doit être différent du titre.') . '</details>'
        . '<details open><summary>Invitation au devis</summary>' . $c('appel_titre') . $c('appel_texte', '', 'lignes') . $c('appel_projet', '', 'text', PROJETS) . '</details>'
        . ($nom === '' ? '' : '<details class="fin"><summary>' . ($publie ? 'Retirer du site' : 'Supprimer') . '</summary>' . ($publie
            ? '<p>L’article disparaît du site et redevient un brouillon.</p><button class="bouton danger" name="faire" value="brouillon">Retirer du site</button>'
            : '<p>Le brouillon est supprimé pour de bon.</p><button class="bouton danger" name="faire" value="supprimer">Supprimer ce brouillon</button>') . '</details>') . '</aside></form>'
        . '<dialog class="plein" id="apercu" aria-label="Aperçu de l’article"><div><b>Aperçu</b><div class="largeurs"><button type="button" data-largeur="100%" aria-pressed="true">Ordinateur</button><button type="button" data-largeur="390px" aria-pressed="false">Téléphone</button></div><button type="button" class="rond" data-fermer title="Fermer">' . icone('fermer') . '<span class="invisible">Fermer l’aperçu</span></button></div><iframe name="apercu" title="Aperçu de l’article" sandbox="allow-same-origin"></iframe></dialog>'
        . '<dialog class="petit" id="lien" aria-labelledby="t-lien"><form method="dialog"><h2 id="t-lien">Ajouter un lien</h2><div class="champ"><label for="url">Adresse, ou page du site</label><input id="url" list="pages" placeholder="https://" autocomplete="off"></div><datalist id="pages">' . $pages . '</datalist><div class="gestes"><button class="bouton" value="ok">Ajouter</button><button class="bouton discret" value="">Annuler</button></div></form></dialog>';
}

/* Réalisations */

function vueRealisations(array $liste, string $version, bool $affichee, string $versionAffichage): string
{
    $s = '';
    $dernier = count($liste) - 1;
    foreach ($liste as $n => $r) {
        $ordre = '';
        foreach (['monter' => ['haut', 'Avancer'], 'descendre' => ['bas', 'Reculer']] as $f => [$i, $l]) $ordre .= '<button class="rond" name="faire" value="' . $f . '" title="' . $l . '"' . (($f === 'monter' ? $n === 0 : $n === $dernier) ? ' disabled' : '') . '>' . icone($i) . '<span class="invisible">' . $l . ' ' . h($r['nom']) . '</span></button>';
        $s .= '<li' . (empty($r['masquee']) ? '' : ' class="masquee"') . ' draggable="true" data-n="' . $n . '" style="--teinte:' . h($r['teinte'] ?? '#6980a4') . ";view-transition-name:client-" . h(adresse($r['nom'])) . '">' . (empty($r['capture']) ? '<span class="sans-image">' . icone('realisations') . '</span>' : '<img src="/gestion/?page=image&amp;f=' . h(rawurlencode(basename($r['capture']))) . '" alt="" width="640" height="360" draggable="false">')
            . '<div><a href="/gestion/?page=realisation&amp;n=' . $n . '" draggable="false">' . h($r['nom']) . '</a><p>' . (empty($r['masquee']) ? '' : '<b>Masqué</b> · ') . h(TYPES_REALISATION[$r['type'] ?? 'site'] ?? 'Type à choisir') . (estSite($r) ? ' · ' . h($r['secteur'] ?? '') : '') . '</p></div>'
            . '<form method="post" action="/gestion/?page=realisations">' . jeton() . '<input type="hidden" name="version" value="' . h($version) . '"><input type="hidden" name="n" value="' . $n . '">' . $ordre . '</form></li>';
    }
    return '<div class="ecran"><header class="tete"><div><h1>Réalisations</h1><p>Dans l’ordre du site. Glissez une carte ou utilisez les flèches.</p></div><a class="bouton" href="/gestion/?page=realisation">' . icone('plus') . 'Ajouter un client</a></header>'
        . '<form class="panneau" method="post" action="/gestion/?page=realisations">' . jeton() . '<input type="hidden" name="version_affichage" value="' . h($versionAffichage) . '"><input type="hidden" name="faire" value="page">'
        . '<button class="interrupteur" role="switch" aria-checked="' . ($affichee ? 'true' : 'false') . '" name="afficher" value="' . ($affichee ? '0' : '1') . '"><span><b>Afficher la page Réalisations</b><span>' . ($affichee ? 'Elle est dans le menu, dans les liens du site et dans Google.' : 'Elle est retirée du menu, des liens du site et de Google. Son adresse fonctionne toujours. Les aperçus des autres pages mènent au site de chaque client.') . '</span></span></button></form>'
        . '<ul class="galerie">' . $s . '</ul></div>';
}

function vueRealisation(array $r, ?int $n, string $version, array $e): string
{
    $c = fn(string $f, string $aide = '', string $type = 'text') => champ($f, CHAMPS_REALISATION[$f][0], $r[$f] ?? '', $e, CHAMPS_REALISATION[$f][1], $aide, $type, !CHAMPS_REALISATION[$f][2]);
    $source = fn(string $f) => !empty($r[$f]) ? '/gestion/?page=image&amp;f=' . h(rawurlencode(basename($r[$f]))) : '';
    $image = fn(string $f, string $intitule, string $aide, bool $facultatif) => '<div class="depot"><label for="' . $f . '"><span class="vignette">' . ($source($f) ? '<img src="' . $source($f) . '" alt="">' : icone('image')) . "</span><b>$intitule</b>" . ' <small' . ($facultatif ? '' : ' data-ligne') . '>(facultatif)</small><span class="aide" id="a-' . $f . "\">$aide</span></label>"
        . '<input id="' . $f . '" name="' . $f . '" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="a-' . $f . (isset($e[$f]) ? " e-$f\" aria-invalid=\"true" : '') . '">' . (isset($e[$f]) ? "<p class=\"erreur\" id=\"e-$f\">" . h($e[$f]) . '</p>' : '')
        . ($source($f) ? '<label class="case"' . ($facultatif ? '' : ' data-ligne') . '><input type="checkbox" name="sans_' . $f . '" value="1"> Retirer cette image</label>' : '') . '</div>';
    $type = ($r['type'] ?? '') ?: 'site';
    $types = '';
    foreach (TYPES_REALISATION as $v => $l) $types .= '<label><input type="radio" name="type" value="' . $v . '"' . ($v === $type ? ' checked' : '') . '><span>' . $l . '</span></label>';
    $types = '<fieldset id="type" tabindex="-1"><legend>Type de projet</legend><div class="segments quatre">' . $types . '</div>' . (isset($e['type']) ? '<p class="erreur" id="e-type">' . h($e['type']) . '</p>' : '')
        . '<p class="aide" data-site>Présenté en grand sur la page Réalisations, et en aperçu sur l’accueil et les pages des sites.</p><p class="aide" data-type="logiciel">Avec une capture, présentée en grand sur la page Réalisations ; sans capture, une ligne. Une ligne aussi sur PME et Logiciels métier, où s’affichent les images de la première application qui en a.</p><p class="aide" data-type="autre">Une ligne sur la page Réalisations, sans image.</p></fieldset>';
    return '<form class="redaction client" method="post" enctype="multipart/form-data" action="/gestion/?page=realisation' . ($n === null ? '' : "&amp;n=$n") . '" novalidate>' . jeton() . '<input type="hidden" name="version" value="' . h($version) . '">'
        . '<header class="barre"><a class="rond" href="/gestion/?page=realisations" title="Toutes les réalisations">' . icone('retour') . '<span class="invisible">Toutes les réalisations</span></a><h1>' . h($n === null ? 'Nouveau client' : $r['nom']) . '</h1><div class="actions"><button class="bouton" name="faire" value="publier">' . ($n === null ? 'Ajouter au site' : 'Publier les changements') . '</button></div></header>'
        . '<div class="feuille">' . vueErreurs($e) . '<fieldset><label class="interrupteur"><input type="checkbox" role="switch" id="affichee" name="affichee" value="1"' . (empty($r['masquee']) ? ' checked' : '') . (isset($e['affichee']) ? ' aria-invalid="true" aria-describedby="e-affichee"' : '') . '><span><b>Afficher sur le site</b><span>Désactivé, le projet reste ici mais disparaît de toutes les pages.</span></span></label>' . (isset($e['affichee']) ? '<p class="erreur" id="e-affichee">' . h($e['affichee']) . '</p>' : '') . '</fieldset>' . $types . '<fieldset data-image><legend>Images</legend><div class="depots">' . $image('capture', 'Capture sur ordinateur', 'Glissez une image ici, ou cliquez. 1 900 pixels de large de préférence.', false) . $image('mobile', 'Capture sur téléphone', 'Le premier client qui en a une est mis en avant.', true) . '</div>' . $c('page', 'Pour un site : la page montrée, si ce n’est pas l’accueil. Pour une application : par exemple « Données fictives. »') . '</fieldset>'
        . '<fieldset><legend>Client</legend>' . $c('nom') . '<div class="paire" data-site>' . $c('secteur', 'Par exemple « Restaurant à Nancy ».') . $c('url', 'Commence par https://') . '</div>' . '<div data-site>' . $c('activite', '', 'lignes') . '</div>' . $c('prestation', 'Uniquement ce que vous avez réellement fait. Pour une application, une phrase courte suffit.', 'lignes') . '<div data-site>' . $c('lieu', 'Affiché en bas de la page Réalisations, par exemple « Nancy ».') . '</div></fieldset>'
        . ($n === null ? '' : '<details class="fin"><summary>Retirer ce client</summary><p>La réalisation et ses images disparaissent du site.</p><button class="bouton danger" name="faire" value="supprimer">Retirer du site</button></details>') . '</div>'
        . '<aside class="reglages" aria-label="Rendu sur le site"><h2>Sur votre site</h2><div class="rendu" id="rendu" style="--teinte:' . h(($r['teinte'] ?? '') ?: '#6980a4') . '"><div><b data-rendu="nom"></b><p data-rendu="activite" data-site></p><p data-rendu="prestation"></p><u data-rendu="url" data-site></u></div><img alt=""' . ($source('capture') ? ' src="' . $source('capture') . '"' : ' hidden') . '></div>'
        . '<div data-site>' . champ('teinte', CHAMPS_REALISATION['teinte'][0], ($r['teinte'] ?? '') ?: '#6980a4', $e, 7, 'Elle teinte légèrement le fond.', 'color') . '</div></aside></form>';
}

function apercu(array $a): never
{
    [$html, $parties] = rendre($a['corps']);
    ob_start();
    require __DIR__ . '/modele.php';
    $page = (string) ob_get_clean();
    // Le modèle contient une seule partie : elle est répétée pour chaque titre du texte.
    $page = (string) preg_replace('~<h2 id="kc-sommaire">.*?</h2>~s', '', $page, 1);
    $page = (string) preg_replace_callback('~<li[^>]*>\s*<a href="#kc-sommaire"[^>]*>.*?</a>\s*</li>~s', fn($m) => implode('', array_map(fn($p) => str_replace(['#kc-sommaire', 'KC-SOMMAIRE'], ["#$p[0]", $p[1]], $m[0]), $parties)), $page, 1);
    $vide = fn(string $v, string $s) => $v === '' ? "[$s]" : $v;
    $t = [];
    foreach (['titre' => 'Titre', 'resume' => 'Résumé', 'bref' => 'En bref', 'appel_titre' => 'Titre de l’invitation', 'appel_texte' => 'Texte de l’invitation'] as $n => $s) $t['KC-' . strtoupper(strtr($n, '_', '-'))] = h(ponctuer($vide($a[$n], $s)));
    header('Content-Type: text/html; charset=utf-8');
    header("Content-Security-Policy: default-src 'self'; script-src 'none'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; frame-ancestors 'self'; form-action 'none'");
    exit(strtr($page, $t + ['KC-CORPS' => $html]));
}
