<?php
// Écrans de l'administration. Le cadre et l'aperçu viennent des pages Astro de src/pages/gestion/, transformées à la construction.
declare(strict_types=1);

function h(?string $t): string { return htmlspecialchars((string) $t, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function cadre(string $titre, string $contenu, string $nonce, bool $menu = true): never
{
    ob_start();
    require __DIR__ . '/cadre.php';
    $page = (string) ob_get_clean();
    $page = str_replace('<script type="module"', '<script type="module" nonce="' . $nonce . '"', $page);
    $barre = '';
    if ($menu) {
        $ici = is_string($_GET['page'] ?? null) ? $_GET['page'] : 'demandes';
        foreach (['demande' => ['Demandes', '/gestion/'], 'article' => ['Articles', '/gestion/?page=articles'], 'realisation' => ['Réalisations', '/gestion/?page=realisations']] as $debut => [$l, $lien]) {
            $barre .= "<a href=\"$lien\"" . (str_starts_with($ici, $debut) ? ' aria-current="page"' : '') . ">$l</a>";
        }
        $barre = '<nav aria-label="Administration">' . $barre . '</nav>'
            . '<form method="post" action="/gestion/?page=deconnexion">' . jeton() . '<button class="simple">Se déconnecter</button></form>';
        $avis = $_SESSION['avis'] ?? null;
        $garde = $_SESSION['enregistre'] ?? '';
        unset($_SESSION['avis'], $_SESSION['enregistre']);
        $contenu = ($avis ? '<p class="avis" role="status" data-enregistre="' . h($garde) . '">' . h($avis) . '</p>' : '') . $contenu;
    }
    header('Content-Type: text/html; charset=utf-8');
    // strtr remplace en une fois : un texte saisi ne peut pas contenir un repère qui serait remplacé ensuite.
    exit(strtr($page, ['KC-TITRE' => h($titre), 'KC-BARRE' => $barre, 'KC-CONTENU' => $contenu]));
}

function jeton(): string { return '<input type="hidden" name="jeton" value="' . h($_SESSION['jeton'] ?? '') . '">'; }

function vueConnexion(?string $message, ?string $ref = null): string
{
    return '<div class="entree"><h1>Administration</h1>'
        . ($message ? '<p class="alerte" role="alert">' . h($message) . '</p>' : '')
        . '<form method="post" action="/gestion/?page=connexion' . ($ref ? "&amp;ref=$ref" : '') . '">' . jeton()
        . '<div class="champ"><label for="mot_de_passe">Mot de passe</label><input id="mot_de_passe" name="mot_de_passe" type="password" autocomplete="current-password" required autofocus></div>'
        . (!empty(reglages()['code']) ? '<div class="champ"><label for="code">Code de votre application</label><input id="code" name="code" inputmode="numeric" autocomplete="one-time-code" maxlength="7" required></div>' : '')
        . '<button class="bouton">Se connecter</button></form></div>';
}

/** Place de l'état, demandé par le script une fois la page affichée. */
const PLACE_ETAT = '<div data-etat role="status"><p class="etat">Contrôle de la mise en ligne…</p></div>';

/** @return array{etat:string,html:string} */
function vueEtat(Depot $depot): array
{
    $etat = $depot->publication();
    return ['etat' => $etat['etat'], 'html' => '<p class="etat">' . match ($etat['etat']) {
        'enligne' => 'Le site est à jour.',
        'encours' => 'Mise en ligne en cours. Comptez 5 à 10 minutes.',
        'refusee' => 'La dernière mise en ligne a été refusée. Le site n’a pas changé. <a href="' . h($etat['lien']) . '">Voir le détail</a>',
        default => 'L’état de la mise en ligne n’est pas disponible.',
    } . '</p>'
        . ($depot->joursCle !== null && $depot->joursCle < 21 ? '<p class="alerte">La clé GitHub prend fin dans ' . max(0, $depot->joursCle) . ' jour(s). Créez-en une nouvelle, puis relancez l’installation sur le serveur.</p>' : '')];
}

function dateCourte(string $d): string
{
    if (!dateValable($d)) return '';
    [$a, $m, $j] = array_map('intval', explode('-', $d));
    return ($j === 1 ? '1er' : $j) . ' ' . ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'][$m - 1] . " $a";
}

function vueArticles(array $articles): string
{
    $lignes = '';
    foreach ($articles as $a) {
        $lignes .= '<li><div><a href="/gestion/?page=article&amp;nom=' . h($a['nom']) . '">' . h($a['titre']) . '</a><p>'
            . ($a['brouillon'] ? 'Brouillon' : 'En ligne, publié le ' . dateCourte($a['publie'])) . (isset(THEMES[$a['theme']]) ? ', ' . mb_strtolower(THEMES[$a['theme']]) : '') . '</p></div>'
            . ($a['brouillon'] ? '' : '<a class="lien" href="/conseils/' . h($a['nom']) . '/" target="_blank" rel="noopener">Voir la page</a>') . '</li>';
    }
    return '<div class="tete"><h1>Articles</h1><a class="bouton" href="/gestion/?page=article">Nouvel article</a></div>' . PLACE_ETAT
        . ($lignes ? "<ul class=\"liste\">$lignes</ul>" : '<p>Aucun article pour le moment.</p>');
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
    foreach (['titre' => 'Titre de partie', 'gras' => 'Gras', 'liste' => 'Liste', 'etapes' => 'Liste numérotée', 'lien' => 'Lien', 'tableau' => 'Tableau', 'exemple' => 'Exemple fictif', 'source' => 'Source'] as $o => $l) $outils .= "<button type=\"button\" data-outil=\"$o\">$l</button>";
    $boutons = $publie
        ? '<button class="bouton" name="faire" value="publier">Publier les modifications</button>'
        : '<button class="bouton" name="faire" value="publier">Publier</button><button class="bouton discret" name="faire" value="brouillon">Enregistrer le brouillon</button>';
    return '<p class="retour"><a href="/gestion/?page=articles">Tous les articles</a></p><h1>' . ($nom === '' ? 'Nouvel article' : h($a['titre'] ?: 'Sans titre')) . '</h1>'
        . '<p class="note">' . ($publie ? 'En ligne' : 'Brouillon, invisible sur le site') . '</p>' . vueErreurs($e)
        . '<form method="post" action="/gestion/?page=article' . ($nom === '' ? '' : '&amp;nom=' . h($nom)) . '" data-article="' . h($nom ?: 'nouveau') . '" novalidate>' . jeton() . '<input type="hidden" name="version" value="' . h($version) . '">'
        // La touche Entrée enregistre sans publier par surprise.
        . ($publie ? '' : '<button class="cache" name="faire" value="brouillon" tabindex="-1" aria-hidden="true">Enregistrer</button>')
        . '<fieldset><legend>L’article</legend>'
        . $c('titre', 'La question que se pose votre client, avec ses mots.')
        . ($nom === '' ? champ('nom', 'Adresse de la page', $nouveauNom, $e, 80, 'Elle se remplit toute seule et ne pourra plus changer : kontaktcom.fr/conseils/…') : '')
        . $c('resume', 'Une phrase, affichée sous le titre et dans la liste des conseils.', 'lignes')
        . $c('bref', 'La réponse complète en deux ou trois phrases, avant le détail.', 'lignes')
        . '<div class="champ"><label for="corps">Texte</label><p class="aide" id="a-corps">Le sommaire se crée avec les titres de partie. Les espaces et les guillemets français s’ajoutent tout seuls.</p>'
        . "<div class=\"outils\" role=\"toolbar\" aria-label=\"Mise en forme\" hidden>$outils</div>"
        . '<textarea id="corps" name="corps" rows="24" spellcheck="true" aria-describedby="a-corps' . (isset($e['corps']) ? ' e-corps" aria-invalid="true' : '') . '">' . h($a['corps']) . '</textarea>'
        . (isset($e['corps']) ? '<p class="erreur" id="e-corps">' . h($e['corps']) . '</p>' : '') . '</div></fieldset>'
        . '<fieldset><legend>Invitation à demander un devis</legend>' . $c('appel_titre') . $c('appel_texte', '', 'lignes') . $c('appel_projet', 'Dans le formulaire de devis.', 'text', PROJETS) . '</fieldset>'
        . '<fieldset><legend>Classement et Google</legend><div class="paire">' . $c('theme', '', 'text', ['' => 'Choisir'] + THEMES) . $c('publie', '', 'date') . '</div>'
        . $c('relu', 'Seulement après une vraie mise à jour du contenu. Cette date est affichée.', 'date')
        . $c('description', 'Affichée dans les résultats de recherche. 160 caractères environ.', 'lignes') . $c('titreSeo', 'S’il doit être différent du titre.') . '</fieldset>'
        . '<div class="actions">' . $boutons . '<button class="bouton discret" formaction="/gestion/?page=apercu" formtarget="apercu" data-apercu>Aperçu</button></div>'
        . ($nom === '' ? '' : '<details><summary>' . ($publie ? 'Retirer du site' : 'Supprimer') . '</summary>' . ($publie
            ? '<p>L’article disparaît du site et reste ici en brouillon. Les liens reçus d’autres sites ne mèneront plus nulle part.</p><button class="bouton discret" name="faire" value="brouillon">Retirer du site</button>'
            : '<p>Le brouillon est supprimé pour de bon.</p><button class="bouton discret" name="faire" value="supprimer">Supprimer ce brouillon</button>') . '</details>')
        . '</form><dialog aria-label="Aperçu de l’article"><div><b>Aperçu</b><button type="button" class="simple" data-fermer>Fermer</button></div><iframe name="apercu" title="Aperçu de l’article" sandbox="allow-same-origin"></iframe></dialog>';
}

function vueDemandes(array $liste, string $filtre): string
{
    $groupes = [
        '' => ['En cours', fn($d) => in_array($d['etat'], DEMANDES_OUVERTES, true)],
        'a-repondre' => ['À répondre', fn($d) => $d['etat'] === 'a-repondre'],
        'devis-envoye' => ['Devis envoyé', fn($d) => $d['etat'] === 'devis-envoye'],
        'a-relancer' => ['À relancer', 'aRelancer'],
        'gagnee' => ['Gagnées', fn($d) => $d['etat'] === 'gagnee'],
        'perdue' => ['Perdues', fn($d) => $d['etat'] === 'perdue'],
    ];
    if (!isset($groupes[$filtre])) $filtre = '';
    $onglets = '';
    foreach ($groupes as $cle => [$l, $garde]) $onglets .= '<a href="/gestion/' . ($cle ? "?page=demandes&amp;etat=$cle" : '') . '"' . ($cle === $filtre ? ' aria-current="true"' : '') . ">$l <small>" . count(array_filter($liste, $garde)) . '</small></a>';
    $s = '';
    foreach (array_filter($liste, $groupes[$filtre][1]) as $d) {
        $l = $d['lignes'];
        $s .= '<li><div><a href="/gestion/?page=demande&amp;ref=' . h($d['reference']) . '">' . h(($l['Structure'] ?? '') !== '' ? "$l[Nom], $l[Structure]" : $l['Nom']) . '</a><p>' . h($l['Projet'] . ', reçue le ' . dateCourte(substr($d['recue'], 0, 10))) . '</p></div><p>'
            . (aRelancer($d) ? '<strong>À relancer</strong> depuis le ' . dateCourte($d['relance']) : h(ETATS_DEMANDE[$d['etat']]) . ($d['relance'] !== '' && in_array($d['etat'], DEMANDES_OUVERTES, true) ? ', relance le ' . dateCourte($d['relance']) : '')) . '</p></li>';
    }
    return '<div class="tete"><h1>Demandes de devis</h1>' . ($liste ? '<a class="lien" href="/gestion/?page=export">Exporter pour Excel</a>' : '') . "</div><nav class=\"onglets\" aria-label=\"Demandes par état\">$onglets</nav>"
        . ($s ? "<ul class=\"liste\">$s</ul>" : '<p class="rien">' . ($liste ? 'Aucune demande ici.' : 'Les prochaines demandes envoyées depuis le site apparaîtront ici. Les anciennes restent dans votre messagerie.') . '</p>');
}

function vueDemande(array $d, array $e): string
{
    $l = $d['lignes'];
    $details = '';
    foreach ($l as $nom => $v) $details .= '<div><dt>' . h($nom) . '</dt><dd>' . h($v) . '</dd></div>';
    $suivi = '<li>' . dateCourte(substr($d['recue'], 0, 10)) . ' : demande reçue</li>';
    foreach ($d['suivi'] as [$jour, $etat]) $suivi .= '<li>' . dateCourte($jour) . ' : ' . h(mb_strtolower(ETATS_DEMANDE[$etat] ?? $etat)) . '</li>';
    $ref = h($d['reference']);
    $courriel = 'mailto:' . str_replace('%40', '@', rawurlencode($l['E-mail'])) . '?subject=' . rawurlencode("Votre demande de devis $d[reference]");
    return '<p class="retour"><a href="/gestion/">Toutes les demandes</a></p><h1>' . h($l['Nom']) . "</h1><p class=\"note\">$ref</p>" . vueErreurs($e)
        . '<div class="agir"><a class="bouton" href="' . h($courriel) . '">Répondre</a><a class="lien" href="https://mail.google.com/mail/#search/' . $ref . '" target="_blank" rel="noopener noreferrer">Voir les e-mails dans Gmail</a></div>'
        . '<section class="fiche"><h2>Son besoin</h2><p class="besoin">' . h($d['besoin']) . "</p><dl>$details</dl></section>"
        . "<form method=\"post\" action=\"/gestion/?page=demande&amp;ref=$ref\" data-fiche novalidate>" . jeton() . '<input type="hidden" name="version" value="' . h($d['version']) . '"><fieldset><legend>Votre suivi</legend>'
        . champ('etat', 'État', $d['etat'], $e, 20, '', 'text', false, ETATS_DEMANDE)
        . '<div class="paire">' . champ('relance', 'Relancer le', $d['relance'], $e, 10, 'La demande passe alors dans « À relancer ».', 'date', true)
        . champ('contact', 'Dernier contact', $d['contact'], $e, 10, 'La fiche s’efface trois ans après, le ' . (dateValable($d['contact']) ? dateCourte(finDemande($d)) : 'jour indiqué') . '.', 'date') . '</div>'
        . champ('notes', 'Vos notes', $d['notes'], $e, 5000, 'Pour vous seul. Restez factuel : le client peut demander à les lire.', 'lignes', true)
        . '</fieldset><div class="actions"><button class="bouton" name="faire" value="enregistrer">Enregistrer</button></div>'
        . "<section><h2>Historique</h2><ul class=\"suivi\">$suivi</ul></section>"
        . '<details><summary>Effacer cette fiche</summary><p>À faire si le client le demande. Pensez aussi aux e-mails dans votre messagerie.</p><button class="bouton discret" name="faire" value="supprimer">Effacer la fiche</button></details></form>';
}

function vueRealisations(array $liste, string $version): string
{
    $s = '';
    $dernier = count($liste) - 1;
    foreach ($liste as $n => $r) {
        $ordre = '';
        foreach (['monter' => 'Monter', 'descendre' => 'Descendre'] as $f => $l) $ordre .= '<button class="simple" name="faire" value="' . $f . '"' . (($f === 'monter' ? $n === 0 : $n === $dernier) ? ' disabled' : '') . '>' . $l . '<span class="invisible"> ' . h($r['nom']) . '</span></button>';
        $s .= '<li><img src="/gestion/?page=image&amp;f=' . h(rawurlencode(basename($r['capture']))) . '" alt="" width="160" height="90" loading="lazy"><div><a href="/gestion/?page=realisation&amp;n=' . $n . '">' . h($r['nom']) . '</a><p>' . h($r['secteur']) . '</p></div>'
            . '<form method="post" action="/gestion/?page=realisations">' . jeton() . '<input type="hidden" name="version" value="' . h($version) . '"><input type="hidden" name="n" value="' . $n . '">' . $ordre . '</form></li>';
    }
    return '<div class="tete"><h1>Réalisations</h1><a class="bouton" href="/gestion/?page=realisation">Ajouter un client</a></div>' . PLACE_ETAT . "<ul class=\"liste images\">$s</ul>";
}

function vueRealisation(array $r, ?int $n, string $version, array $e): string
{
    $c = fn(string $f, string $aide = '', string $type = 'text') => champ($f, CHAMPS_REALISATION[$f][0], $r[$f] ?? '', $e, CHAMPS_REALISATION[$f][1], $aide, $type, !CHAMPS_REALISATION[$f][2]);
    $image = function (string $f, string $intitule, string $aide, bool $facultatif) use ($r, $e) {
        return '<div class="champ"><label for="' . $f . '">' . $intitule . ($facultatif ? ' <small>(facultatif)</small>' : '') . '</label><p class="aide" id="a-' . $f . '">' . $aide . '</p>'
            . (!empty($r[$f]) ? '<img class="actuelle" src="/gestion/?page=image&amp;f=' . h(rawurlencode(basename($r[$f]))) . '" alt="Image actuelle">' : '')
            . '<input id="' . $f . '" name="' . $f . '" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="a-' . $f . (isset($e[$f]) ? " e-$f\" aria-invalid=\"true" : '') . '">'
            . (isset($e[$f]) ? "<p class=\"erreur\" id=\"e-$f\">" . h($e[$f]) . '</p>' : '')
            . ($facultatif && !empty($r[$f]) ? '<label class="case"><input type="checkbox" name="sans_mobile" value="1"> Retirer cette image</label>' : '') . '</div>';
    };
    return '<p class="retour"><a href="/gestion/?page=realisations">Toutes les réalisations</a></p><h1>' . h($n === null ? 'Nouvelle réalisation' : $r['nom']) . '</h1>' . vueErreurs($e)
        . '<form method="post" enctype="multipart/form-data" action="/gestion/?page=realisation' . ($n === null ? '' : "&amp;n=$n") . '" novalidate>' . jeton() . '<input type="hidden" name="version" value="' . h($version) . '">'
        . '<fieldset><legend>Le client</legend>' . $c('nom') . '<div class="paire">' . $c('secteur', 'Par exemple « Restaurant à Nancy ».') . $c('url', 'Commence par https://') . '</div>' . $c('activite', '', 'lignes') . $c('prestation', 'Uniquement ce que vous avez réellement fait.', 'lignes') . '</fieldset>'
        . '<fieldset><legend>Les images</legend>' . $image('capture', 'Capture sur ordinateur', 'Haut de la page, 1 900 pixels de large de préférence, sans la barre du navigateur. 8 Mo au plus.', false)
        . $c('page', 'Si ce n’est pas la page d’accueil.') . $image('mobile', 'Capture sur téléphone', 'La première réalisation qui en a une est mise en avant sur la page Sites internet.', true)
        . champ('teinte', CHAMPS_REALISATION['teinte'][0], ($r['teinte'] ?? '') ?: '#6980a4', $e, 7, 'Elle teinte légèrement le fond derrière la capture.', 'color') . '</fieldset>'
        . '<fieldset><legend>Liste des lieux</legend><p class="aide">En bas de la page Réalisations. Laissez vide pour ne pas y figurer.</p>' . $c('lieu', 'Par exemple « Nancy ».') . $c('lieuTexte', '', 'lignes') . '</fieldset>'
        . '<div class="actions"><button class="bouton" name="faire" value="publier">' . ($n === null ? 'Ajouter et publier' : 'Publier les modifications') . '</button></div>'
        . ($n === null ? '' : '<details><summary>Retirer ce client</summary><p>La réalisation et ses images disparaissent du site.</p><button class="bouton discret" name="faire" value="supprimer">Retirer du site</button></details>') . '</form>';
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
