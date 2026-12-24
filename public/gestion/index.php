<?php
// Administration du site : demandes de devis, articles et réalisations. Mode d'emploi et installation dans docs/back-office.md.
declare(strict_types=1);
foreach (['acces', 'depot', 'contenus', 'demandes', 'preferences', 'visites', 'notifications', 'vues'] as $f) require_once __DIR__ . "/$f.php";

$nonce = base64_encode(random_bytes(16));
header('Cache-Control: private, no-store, max-age=0');
header('X-Robots-Tag: noindex, nofollow');
header('Referrer-Policy: same-origin');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-$nonce'; style-src 'self' 'unsafe-inline'; img-src 'self' data: blob:; frame-ancestors 'self'; form-action 'self'; base-uri 'none'; object-src 'none'");
ini_set('display_errors', '0');

$methode = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$page = is_string($_GET['page'] ?? null) ? $_GET['page'] : 'accueil';
$ref = is_string($_GET['ref'] ?? null) && preg_match(MOTIF_REFERENCE, $_GET['ref']) ? $_GET['ref'] : null;
$versPage = function (string $requete, ?string $avis = null): never {
    if ($avis !== null) $_SESSION['avis'] = $avis;
    header("Location: /gestion/$requete", true, 303);
    exit;
};
$rendreJson = function (array $d): never {
    header('Content-Type: application/json; charset=utf-8');
    exit(json_encode($d, JSON_UNESCAPED_UNICODE));
};

try {
    if (!reglages()) {
        http_response_code(404);
        cadre('Administration', '<h1>Administration</h1><p>Elle n’est pas encore installée sur ce serveur.</p>', $nonce, false);
    }
    if (enHttps() === false && !in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) {
        http_response_code(403);
        cadre('Administration', '<h1>Connexion refusée</h1><p>Cette page s’ouvre seulement en https.</p>', $nonce, false);
    }
    ouvrirSession();

    if (!connecte()) {
        $message = null;
        if ($methode === 'POST' && $page === 'connexion') {
            $mdp = is_string($_POST['mot_de_passe'] ?? null) ? $_POST['mot_de_passe'] : '';
            $code = is_string($_POST['code'] ?? null) ? $_POST['code'] : '';
            $message = verifierJeton() ? seConnecter($mdp, $code) : 'La page était ouverte depuis trop longtemps. Recommencez.';
            if ($message === null) $versPage($ref ? "?page=demande&ref=$ref" : '');
            http_response_code(403);
        } elseif ($page === 'etat') {
            http_response_code(403);
            $rendreJson(['etat' => 'deconnecte']);
        } elseif ($methode === 'POST') {
            http_response_code(403);
            $message = 'Vous avez été déconnecté et rien n’a été enregistré. Après la connexion, rouvrez la même page dans ce navigateur : votre texte vous sera proposé.';
        }
        cadre('Connexion', vueConnexion($message, $ref), $nonce, false);
    }

    // Un envoi trop lourd arrive vide : le jeton manque, mais la cause est la taille des images.
    if ($methode === 'POST' && !$_POST && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) throw new Incident('Les images envoyées sont trop lourdes pour le serveur. Réduisez-les, puis recommencez.');
    if ($methode === 'POST' && !verifierJeton()) {
        http_response_code(403);
        throw new Incident('Envoi refusé. Rouvrez la page, puis recommencez.');
    }
    $depot = new Depot(reglages()['cle_github'], ...array_filter(['api' => reglages()['api'] ?? null, 'nom' => reglages()['depot'] ?? null]));

    switch ($page) {
        case 'deconnexion':
            if ($methode === 'POST') fermerSession();
            $versPage('');

        case 'etat':
            // La session est rendue tout de suite : ce contrôle ne retarde pas les autres écrans.
            session_write_close();
            $rendreJson(vueEtat($depot));

        case 'accueil':
            cadre('Accueil', vueAccueil(lireDemandes()), $nonce);

        case 'visites':
            session_write_close();
            try { $rendreJson(['html' => vueVisites(lireVisites(lirePreferences()['matomo']))]); }
            catch (Incident $i) { $rendreJson(['html' => '<p class="panneau">' . h($i->getMessage()) . ' <a href="/gestion/?page=reglages#visites">Ouvrir les réglages</a></p>']); }

        case 'reglages':
            $p = lirePreferences();
            $e = [];
            if ($methode === 'POST') {
                $faire = $_POST['faire'] ?? '';
                if ($faire === 'reponses') {
                    $p['messagerie'] = ($_POST['messagerie'] ?? '') === 'gmail' ? 'gmail' : 'application';
                    $p['modeles'] = [];
                    foreach (is_array($_POST['modeles'] ?? null) ? array_slice($_POST['modeles'], 0, MODELES_MAX) : [] as $k => $m) {
                        $m = is_array($m) ? $m : [];
                        $un = ['nom' => nettoyer($m['nom'] ?? ''), 'objet' => nettoyer($m['objet'] ?? ''), 'texte' => nettoyer($m['texte'] ?? '', true)];
                        // Un modèle vidé est retiré.
                        if ($un['nom'] === '' && $un['texte'] === '') continue;
                        if ($un['nom'] === '' || $un['texte'] === '') $e['modeles'] = 'Donnez un nom et un texte à chaque modèle, ou videz les deux pour le retirer.';
                        if (mb_strlen($un['nom']) > 60 || mb_strlen($un['objet']) > 150 || mb_strlen($un['texte']) > 1500) $e['modeles'] = 'Un modèle est trop long : 1500 caractères au plus pour le texte.';
                        $p['modeles'][] = $un;
                    }
                    if (!$e) { ecrirePreferences($p); $versPage('?page=reglages', 'Vos réponses sont enregistrées.'); }
                } elseif ($faire === 'appareil') {
                    $a = ['adresse' => nettoyer($_POST['adresse'] ?? ''), 'p256dh' => nettoyer($_POST['p256dh'] ?? ''), 'auth' => nettoyer($_POST['auth'] ?? ''), 'nom' => mb_substr(nettoyer($_POST['nom'] ?? ''), 0, 60) ?: 'Appareil', 'ajoute' => date('Y-m-d')];
                    $point = deB64url($a['p256dh']);
                    if (strlen($a['adresse']) > 1000 || !hoteAccepte($a['adresse']) || strlen($point) !== 65 || $point[0] !== "\x04" || strlen(deB64url($a['auth'])) !== 16) throw new Incident('Ce navigateur a donné une adresse de notification inconnue.');
                    $a['id'] = substr(hash('sha256', $a['adresse']), 0, 16);
                    clePublique();
                    $n = lireNotifications();
                    $n['appareils'] = array_slice([...array_filter($n['appareils'], fn($x) => $x['id'] !== $a['id']), $a], -APPAREILS_MAX);
                    ecrireNotifications($n);
                    $versPage('?page=reglages', 'Les notifications sont actives sur cet appareil.');
                } elseif ($faire === 'appareil-retirer') {
                    $n = lireNotifications();
                    $n['appareils'] = array_values(array_filter($n['appareils'], fn($x) => $x['id'] !== ($_POST['id'] ?? '')));
                    ecrireNotifications($n);
                    $versPage('?page=reglages', 'Cet appareil ne recevra plus de notification.');
                } elseif ($faire === 'appareil-essai') {
                    $recus = notifier(['titre' => 'Essai réussi', 'texte' => 'Les notifications de Kontaktcom arrivent bien ici.', 'url' => '/gestion/']);
                    $versPage('?page=reglages', $recus ? 'Notification envoyée à ' . nombre($recus, 'appareil', 'appareils') . '. Elle arrive en quelques secondes.' : 'Aucun appareil n’a pu être prévenu. Désactivez puis réactivez les notifications.');
                } elseif ($faire === 'matomo') {
                    $cle = nettoyer($_POST['cle'] ?? '');
                    if (!preg_match('/\A[a-f0-9]{32}\z/', $cle)) $e['cle'] = 'Une clé Matomo compte 32 lettres et chiffres.';
                    else {
                        try { $v = calculerVisites($cle); } catch (Incident $i) { $e['cle'] = $i->getMessage(); }
                    }
                    if (!$e) {
                        ecrireFichier(dossierPrive() . '/visites.json', $v);
                        ecrirePreferences(['matomo' => $cle] + $p);
                        $versPage('', 'Matomo est relié : vos visites s’affichent plus bas.');
                    }
                } elseif ($faire === 'matomo-retirer') {
                    ecrirePreferences(['matomo' => ''] + $p);
                    @unlink(dossierPrive() . '/visites.json');
                    $versPage('?page=reglages', 'La clé Matomo est retirée d’ici. Supprimez-la aussi dans Matomo.');
                }
                if ($e) http_response_code(422);
            }
            cadre('Réglages', vueReglages($p, $e), $nonce);

        case 'nouvelle':
            $a = ['Projet' => 'À définir', 'Origine' => 'Téléphone', 'recue' => date('Y-m-d')];
            if ($methode !== 'POST') cadre('Ajouter une demande', vueDemandes(lireDemandes(), null, [], $a), $nonce);
            $e = [];
            foreach (['Nom' => 150, 'Structure' => 150, 'E-mail' => 254, 'Téléphone' => 30, 'Projet' => 50, 'Profil' => 50, 'Origine' => 50] as $champ => $max) {
                $a[$champ] = saisie(adresse($champ));
                if (mb_strlen($a[$champ]) > $max) $e[adresse($champ)] = "Trop long : $max caractères au plus.";
            }
            $a += ['besoin' => saisie('besoin', true)];
            $a['recue'] = saisie('recue');
            if ($a['Nom'] === '') $e['nom'] = 'Indiquez un nom.';
            if ($a['E-mail'] !== '' && !filter_var($a['E-mail'], FILTER_VALIDATE_EMAIL)) $e['e-mail'] = 'Cette adresse n’est pas valide.';
            if ($a['E-mail'] === '' && $a['Téléphone'] === '') $e['telephone'] = 'Indiquez un téléphone ou une adresse e-mail.';
            if (!in_array($a['Projet'], PROJETS_DEMANDE, true)) $e['projet'] = 'Choisissez un projet de la liste.';
            if ($a['Profil'] !== '' && !in_array($a['Profil'], PROFILS_DEMANDE, true)) $e['profil'] = 'Choisissez un profil de la liste.';
            if (!in_array($a['Origine'], ORIGINES, true)) $e['origine'] = 'Choisissez une origine de la liste.';
            if (!dateValable($a['recue']) || $a['recue'] > date('Y-m-d') || $a['recue'] < date('Y-m-d', strtotime('-1 year'))) $e['recue'] = 'Indiquez une date de l’année écoulée.';
            if (mb_strlen($a['besoin']) > 5000) $e['besoin'] = 'Trop long : 5000 caractères au plus.';
            if ($e) {
                http_response_code(422);
                cadre('À corriger', vueDemandes(lireDemandes(), null, $e, $a), $nonce);
            }
            $lignes = array_diff_key($a, ['besoin' => 1, 'recue' => 1]);
            $versPage('?page=demande&ref=' . ajouterDemande($lignes, $a['besoin'], $a['recue']), 'La demande est ajoutée.');

        case 'demandes':
            cadre('Demandes de devis', vueDemandes(lireDemandes(), null), $nonce);

        case 'export':
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="demandes-' . date('Y-m-d') . '.csv"');
            exit(exporterDemandes(lireDemandes()));

        case 'demande':
            $d = $ref ? lireDemande($ref) : null;
            if (!$d) { http_response_code(404); throw new Incident('Cette demande n’existe pas, ou a été effacée.'); }
            if ($methode !== 'POST') cadre($d['lignes']['Nom'] ?? $ref, vueDemandes(lireDemandes(), $d), $nonce);
            if (($_POST['faire'] ?? '') === 'supprimer') {
                if (!unlink(fichierDemande($ref))) throw new Incident('La fiche n’a pas pu être effacée.');
                $versPage('?page=demandes', 'La fiche est effacée. Les e-mails restent dans votre messagerie.');
            }
            $avant = $d['etat'];
            $e = [];
            // Une carte glissée ne change que son état ou sa relance : le reste vient de la fiche.
            if (in_array($_POST['faire'] ?? '', ['deplacer', 'relancer'], true)) $_POST += ['relance' => $d['relance'], 'contact' => $d['contact'], 'notes' => $d['notes'], 'montant' => $d['montant'], 'raison' => $d['raison']];
            $n = ['etat' => saisie('etat'), 'relance' => saisie('relance'), 'contact' => saisie('contact'), 'notes' => saisie('notes', true), 'montant' => saisie('montant'), 'raison' => saisie('raison')];
            $montant = lireMontant($n['montant']);
            if ($montant === null) $e['montant'] = 'Écrivez un montant en euros, par exemple 2 500.';
            else $n['montant'] = $montant;
            if ($n['raison'] !== '' && !isset(RAISONS_PERTE[$n['raison']])) $e['raison'] = 'Choisissez une raison de la liste.';
            if (!isset(ETATS_DEMANDE[$n['etat']])) $e['etat'] = 'Choisissez un état.';
            $recue = substr($d['recue'], 0, 10);
            if ($n['relance'] !== '' && (!dateValable($n['relance']) || $n['relance'] < $recue)) $e['relance'] = 'Indiquez une date après la réception de la demande.';
            // Une date trop ancienne ferait effacer la fiche.
            if (!dateValable($n['contact']) || $n['contact'] > date('Y-m-d') || $n['contact'] < $recue) $e['contact'] = 'Indiquez une date entre la réception de la demande et aujourd’hui.';
            if (mb_strlen($n['notes']) > 5000) $e['notes'] = 'Trop long : 5000 caractères au plus.';
            if (saisie('version') !== $d['version']) $e['general'] = 'Cette fiche a été modifiée dans un autre onglet. Copiez vos notes, puis rouvrez-la.';
            $lue = saisie('version');
            $d = $n + $d;
            if ($e) {
                http_response_code(422);
                cadre('À corriger', vueDemandes(lireDemandes(), ['version' => $lue] + $d, $e), $nonce);
            }
            if ($n['etat'] !== $avant) {
                $d['suivi'][] = [date('Y-m-d'), $n['etat'], date('c')];
                // Répondre et envoyer un devis sont des contacts.
                if (in_array($n['etat'], ['en-discussion', 'devis-envoye'], true)) $d['contact'] = date('Y-m-d');
            }
            unset($d['version']);
            ecrireDemande($d);
            $versPage("?page=demande&ref=$ref");

        case 'articles':
            $articles = [];
            foreach ([ARTICLES => false, BROUILLONS => true] as $dossier => $brouillon) {
                foreach (array_keys($depot->fichiers()) as $chemin) {
                    if (!preg_match('~^' . preg_quote($dossier, '~') . '([a-z0-9-]+)\.md$~', $chemin, $m)) continue;
                    // Un article écrit autrement, hors d'ici, ne doit pas cacher les autres.
                    try { $a = lireArticle((string) $depot->lire($chemin)); }
                    catch (Illisible $i) { $a = ['titre' => $m[1], 'souci' => $i->getMessage()] + array_fill_keys(array_keys(CHAMPS_ARTICLE), ''); }
                    $articles[] = ['nom' => $m[1], 'brouillon' => $brouillon] + $a;
                }
            }
            usort($articles, fn($a, $b) => [$b['brouillon'], $b['publie']] <=> [$a['brouillon'], $a['publie']] ?: strcmp($a['nom'], $b['nom']));
            cadre('Articles', vueArticles($articles), $nonce);

        case 'article':
            $nom = is_string($_GET['nom'] ?? null) ? $_GET['nom'] : '';
            if ($nom !== '' && !preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $nom)) throw new Incident('Cet article n’existe pas.');
            $enLigne = $nom === '' ? null : $depot->version(ARTICLES . "$nom.md");
            $enBrouillon = $nom === '' ? null : $depot->version(BROUILLONS . "$nom.md");
            if ($nom !== '' && !$enLigne && !$enBrouillon) throw new Incident('Cet article n’existe pas, ou a été supprimé.');
            $chemin = $enLigne ? ARTICLES . "$nom.md" : BROUILLONS . "$nom.md";
            $publie = $enLigne !== null;
            if ($methode !== 'POST') {
                $a = $nom === '' ? ['theme' => '', 'publie' => date('Y-m-d')] + array_fill_keys(array_keys(CHAMPS_ARTICLE), '') : lireArticle((string) $depot->lire($chemin));
                cadre($nom === '' ? 'Nouvel article' : $a['titre'], vueArticle($a, $nom, $publie, $enLigne ?? $enBrouillon ?? '', []), $nonce);
            }
            $faire = is_string($_POST['faire'] ?? null) ? $_POST['faire'] : 'brouillon';
            $lue = saisie('version');
            if ($faire === 'supprimer') {
                if ($publie || $nom === '') throw new Incident('Retirez d’abord cet article du site.');
                $depot->enregistrer("Administration : supprime le brouillon $nom", [$chemin => null], [$chemin => $lue]);
                $versPage('?page=articles', 'Le brouillon est supprimé.');
            }
            $a = [];
            foreach (array_keys(CHAMPS_ARTICLE) as $champ) $a[$champ] = saisie($champ, $champ === 'corps');
            $publier = $faire === 'publier';
            $e = [];
            $cible = $nom;
            if ($nom === '') {
                $cible = saisie('nom') ?: adresse($a['titre']);
                if (!preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $cible) || strlen($cible) > 80) $e['nom'] = 'Des lettres sans accent, des chiffres et des tirets, 80 caractères au plus.';
                elseif ($depot->version(ARTICLES . "$cible.md") || $depot->version(BROUILLONS . "$cible.md")) $e['nom'] = 'Un article utilise déjà cette adresse.';
            }
            $e += erreursArticle($a, $publier, $cible, $publier ? textesPublies($depot) : []);
            if ($publie && !$publier && ($pages = pagesQuiCitent($nom))) {
                $e['general'] = 'Cet article ne peut pas être retiré : ces pages y mènent encore : ' . implode(', ', $pages);
            }
            if ($e) {
                http_response_code(422);
                cadre('À corriger', vueArticle($a, $nom, $publie, $lue, $e, $nom === '' ? saisie('nom') : ''), $nonce);
            }
            $avant = $nom === '' ? null : $chemin;
            $apres = ($publier ? ARTICLES : BROUILLONS) . "$cible.md";
            $fichiers = [$apres => ecrireArticle($a)];
            $attendus = [$apres => $avant === $apres ? $lue : null];
            if ($avant !== null && $avant !== $apres) { $fichiers[$avant] = null; $attendus[$avant] = $lue; }
            try {
                $depot->enregistrer('Administration : ' . ($publier ? ($publie ? 'modifie' : 'publie') : ($publie ? 'retire du site' : 'enregistre le brouillon')) . " $cible", $fichiers, $attendus);
            } catch (Incident $i) {
                http_response_code(409);
                cadre('Non enregistré', vueArticle($a, $nom, $publie, $lue, ['general' => $i->getMessage()], $nom === '' ? $cible : ''), $nonce);
            }
            $_SESSION['enregistre'] = $nom === '' ? 'nouveau' : $nom;
            $versPage('?page=articles', $publier ? 'C’est enregistré. La mise en ligne prend 5 à 10 minutes.' : ($publie ? 'L’article va être retiré du site et reste ici en brouillon.' : 'Le brouillon est enregistré. Il n’est pas visible sur le site.'));

        case 'apercu':
            if ($methode !== 'POST') $versPage('?page=articles');
            $a = [];
            foreach (array_keys(CHAMPS_ARTICLE) as $champ) $a[$champ] = saisie($champ, $champ === 'corps');
            apercu($a);

        case 'realisations':
            $liste = lireRealisations($depot->lire(REALISATIONS));
            if ($methode === 'POST' && ($_POST['faire'] ?? '') === 'page') {
                $afficher = saisie('afficher') === '1';
                $json = json_encode(['pageRealisations' => $afficher], JSON_THROW_ON_ERROR | JSON_PRETTY_PRINT);
                $depot->enregistrer('Administration : ' . ($afficher ? 'affiche' : 'masque') . ' la page Réalisations', [AFFICHAGE => str_replace('    ', '  ', $json) . "\n"], [AFFICHAGE => saisie('version_affichage') ?: null]);
                $versPage('?page=realisations', 'La page Réalisations sera ' . ($afficher ? 'affichée' : 'masquée') . ' dans 5 à 10 minutes.');
            }
            if ($methode === 'POST') {
                $n = (int) ($_POST['n'] ?? -1);
                $vers = isset($_POST['vers']) ? (int) $_POST['vers'] : $n + (($_POST['faire'] ?? '') === 'monter' ? -1 : 1);
                if (!isset($liste[$n], $liste[$vers])) $versPage('?page=realisations');
                array_splice($liste, $vers, 0, array_splice($liste, $n, 1));
                $depot->enregistrer('Administration : change l’ordre des réalisations', [REALISATIONS => ecrireRealisations($liste)], [REALISATIONS => saisie('version')]);
                $versPage('?page=realisations', 'Le nouvel ordre est enregistré. La mise en ligne prend 5 à 10 minutes.');
            }
            cadre('Réalisations', vueRealisations($liste, (string) $depot->version(REALISATIONS), lireAffichage($depot->lire(AFFICHAGE))['pageRealisations'], (string) $depot->version(AFFICHAGE)), $nonce);

        case 'realisation':
            $liste = lireRealisations($depot->lire(REALISATIONS));
            $n = ($_GET['n'] ?? '') === '' ? null : (int) $_GET['n'];
            if ($n !== null && !isset($liste[$n])) throw new Incident('Cette réalisation n’existe pas.');
            $actuelle = $n === null ? [] : $liste[$n];
            if ($methode !== 'POST') cadre($actuelle['nom'] ?? 'Nouvelle réalisation', vueRealisation($actuelle, $n, (string) $depot->version(REALISATIONS), []), $nonce);

            $lue = saisie('version');
            $fichiers = [];
            $liensPerdus = fn(array $l) => implode(', ', partiesCitees('/realisations', array_map(fn($c) => adresse($c['nom']), array_filter($l, fn($c) => empty($c['masquee']))), textesPublies($depot)));
            if (($_POST['faire'] ?? '') === 'supprimer') {
                if ($n === null) $versPage('?page=realisations');
                array_splice($liste, $n, 1);
                if (!array_filter($liste, 'siteAffiche')) throw new Incident('Gardez au moins un site internet ou une vente en ligne affiché.');
                if ($perdues = $liensPerdus($liste)) throw new Incident("Un article mène encore à ce client. Modifiez d’abord ce lien : $perdues");
                $message = "retire la réalisation $actuelle[nom]";
            } else {
                // Les champs inconnus de l'administration sont conservés.
                $r = $actuelle;
                foreach (array_keys(CHAMPS_REALISATION) as $champ) $r[$champ] = saisie($champ);
                unset($r['masquee']);
                if (empty($_POST['affichee'])) $r['masquee'] = true;
                $e = erreursRealisation($r, array_values(array_filter($liste, fn($i) => $i !== $n, ARRAY_FILTER_USE_KEY)));
                // Les champs masqués pour ce type gardent leur ancienne valeur : changer de type ne perd rien.
                if (!estSite($r)) foreach (CHAMPS_SITE as $champ) $r[$champ] = $actuelle[$champ] ?? '';
                foreach (['capture' => 1200, 'mobile' => 350] as $champ => $largeur) {
                    $souci = null;
                    $image = imageRecue($champ, (adresse($r['nom']) ?: 'client') . ($champ === 'mobile' ? '-mobile' : ''), $largeur, $souci);
                    if ($souci) $e[$champ] = $souci;
                    if ($image) { $r[$champ] = "/$image[0]"; $fichiers[$image[0]] = $image[1]; }
                    elseif (!empty($_POST["sans_$champ"]) && ($champ === 'mobile' || !estSite($r))) unset($r[$champ]);
                }
                if (!isset($e['nom']) && $n !== null && ($perdues = $liensPerdus(array_replace($liste, [$n => $r])))) $e[isset($r['masquee']) ? 'affichee' : 'nom'] = 'Un article mène à ce client' . (isset($r['masquee']) ? '' : ' sous son ancien nom') . ". Modifiez d’abord ce lien : $perdues";
                if (empty($r['capture']) && (estSite($r) || !empty($r['mobile']))) $e['capture'] ??= estSite($r) ? 'Ajoutez une capture du site.' : 'Ajoutez aussi une capture sur ordinateur, ou retirez celle du téléphone.';
                if ($e) {
                    if ($fichiers) $e['general'] = 'Choisissez de nouveau vos images : elles n’ont pas été gardées.';
                    http_response_code(422);
                    cadre('À corriger', vueRealisation(['capture' => $actuelle['capture'] ?? null, 'mobile' => $actuelle['mobile'] ?? null] + $r, $n, $lue, $e), $nonce);
                }
                foreach (['page', ...CHAMPS_SITE] as $f) if ($r[$f] === '') unset($r[$f]);
                if ($n === null) $liste[] = $r; else $liste[$n] = $r;
                $message = ($n === null ? 'ajoute' : 'modifie') . " la réalisation $r[nom]";
            }
            // Les captures qui ne servent plus sont retirées du dépôt.
            $utiles = array_merge(array_column($liste, 'capture'), array_column($liste, 'mobile'));
            foreach (['capture', 'mobile'] as $champ) {
                $ancienne = $actuelle[$champ] ?? '';
                if (str_starts_with($ancienne, '/' . CAPTURES) && !in_array($ancienne, $utiles, true) && $depot->version(substr($ancienne, 1))) $fichiers[substr($ancienne, 1)] = null;
            }
            $fichiers[REALISATIONS] = ecrireRealisations($liste);
            try {
                $depot->enregistrer("Administration : $message", $fichiers, [REALISATIONS => $lue]);
            } catch (Incident $i) {
                if (!isset($r)) throw $i;
                http_response_code(409);
                cadre('Non enregistré', vueRealisation($r, $n, $lue, ['general' => $i->getMessage()]), $nonce);
            }
            $versPage('?page=realisations', 'C’est enregistré. La mise en ligne prend 5 à 10 minutes.');

        case 'image':
            // Captures du dépôt, montrées dans l'administration seulement.
            $f = is_string($_GET['f'] ?? null) ? $_GET['f'] : '';
            if (!preg_match('~^[A-Za-z0-9._-]+\.(jpg|jpeg|png|webp)$~', $f, $m) || ($image = $depot->lire(CAPTURES . $f)) === null) { http_response_code(404); exit; }
            session_write_close();
            header('Cache-Control: private, max-age=86400');
            if ($petite = vignette((string) $depot->version(CAPTURES . $f), $image)) {
                header('Content-Type: image/webp');
                exit($petite);
            }
            header('Content-Type: image/' . ($m[1] === 'jpg' ? 'jpeg' : $m[1]));
            exit($image);

        default:
            $versPage('');
    }
} catch (Incident $i) {
    if (http_response_code() === 200) http_response_code(502);
    if ($page === 'etat') $rendreJson(['etat' => 'inconnu', 'html' => '<p>' . h($i->getMessage()) . '</p>']);
    cadre('Un souci', '<div class="ecran"><h1>Un souci</h1><p class="alerte" role="alert">' . h($i->getMessage()) . '</p><p><a class="lien" href="/gestion/">Revenir à l’accueil</a></p></div>', $nonce, session_status() === PHP_SESSION_ACTIVE && connecte());
} catch (Throwable $t) {
    error_log('gestion : ' . $t);
    http_response_code(500);
    cadre('Un souci', '<h1>Un souci</h1><p class="alerte" role="alert">L’administration a rencontré une erreur. Rien n’a été enregistré.</p><p><a class="lien" href="/gestion/">Recommencer</a></p>', $nonce, false);
}
