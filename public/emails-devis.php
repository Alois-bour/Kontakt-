<?php
declare(strict_types=1);

function html(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Envoie un e-mail en deux versions, texte et mise en forme : la messagerie choisit.
function envoyer(string $a, string $expediteur, string $objet, string $texte, string $html, array $entetes): bool
{
    $limite = 'kontaktcom-' . bin2hex(random_bytes(12));
    $corps = '';
    foreach (['plain' => $texte, 'html' => $html] as $type => $contenu) {
        $corps .= "--$limite\r\nContent-Type: text/$type; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n"
            . chunk_split(base64_encode($contenu)) . "\r\n";
    }
    return mail(
        $a,
        mb_encode_mimeheader($objet, 'UTF-8', 'B'),
        $corps . "--$limite--\r\n",
        [
            'From' => 'Kontaktcom <' . $expediteur . '>',
            'MIME-Version' => '1.0',
            'Content-Type' => 'multipart/alternative; boundary="' . $limite . '"',
        ] + $entetes,
        '-f' . $expediteur,
    );
}

// Tables et styles en ligne pour les messageries. Couleurs de src/styles/tokens.css.
// Les seuls fragments HTML reçus par ce gabarit sont produits par les fonctions ci-dessous.
function gabarit(string $apercu, string $titre, string $accent, string $reference, string $contenu, string $note): string
{
    $apercu = html($apercu);
    $titre = html($titre);
    $accent = html($accent);
    $reference = html($reference);
    $note = html($note);
    $ligneReference = $reference === '' ? '' : '<p style="margin:0;color:#c8ccd6;font-size:14px">Référence&nbsp; <strong style="color:#ffffff;letter-spacing:.5px">' . $reference . '</strong></p>';
    return <<<HTML
    <!doctype html>
    <html lang="fr">
    <head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="color-scheme" content="light">
      <title>$titre $accent</title>
      <style>
        @media only screen and (max-width: 520px) {
          .marge { padding: 10px 6px !important; }
          .bloc { padding: 24px 18px !important; }
          .titre { font-size: 30px !important; }
          .champ, .valeur { display: block !important; width: auto !important; }
          .champ { border: 0 !important; padding: 10px 0 0 !important; }
          .valeur { padding: 2px 0 10px !important; }
        }
      </style>
    </head>
    <body style="margin:0;padding:0;background:#f4f1ea;color:#141b2d;font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:1.55">
    <div style="display:none;max-height:0;overflow:hidden;mso-hide:all">$apercu</div>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#f4f1ea"><tr>
    <td class="marge" align="center" style="padding:28px 12px">
    <!--[if mso]><table role="presentation" width="600" cellpadding="0" cellspacing="0"><tr><td><![endif]-->
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#ffffff" style="max-width:600px;table-layout:fixed;border-radius:14px;text-align:left;color:#141b2d;font-family:Arial,Helvetica,sans-serif">
    <tr><td class="bloc" bgcolor="#141b2d" style="border-radius:14px 14px 0 0;padding:30px 36px 32px">
      <table role="presentation" cellpadding="0" cellspacing="0"><tr>
        <td style="padding-right:7px"><img alt="" width="34" height="34" style="display:block;border:0" src="https://kontaktcom.fr/apple-touch-icon.png"></td>
        <td style="color:#ffffff;font-size:21px;font-weight:bold;letter-spacing:-1px">Kontaktcom</td>
      </tr></table>
      <h1 class="titre" style="margin:26px 0 18px;color:#ffffff;font-size:38px;letter-spacing:-1.4px;line-height:1.1">$titre<br><span style="color:#ff5a4e">$accent</span></h1>
      $ligneReference
    </td></tr>
    <tr><td class="bloc" style="padding:30px 36px;overflow-wrap:anywhere;word-break:break-word">$contenu</td></tr>
    <tr><td class="bloc" style="padding:22px 36px 26px;border-top:1px solid #d6d0c3;color:#4f5768;font-size:14px;line-height:1.5">
      <a style="color:#141b2d;font-weight:bold;text-decoration:underline" href="https://kontaktcom.fr/">Kontaktcom</a> &nbsp;·&nbsp; Agence digitale à Nancy
      <p style="margin:8px 0 0">$note</p>
    </td></tr></table>
    <!--[if mso]></td></tr></table><![endif]-->
    </td></tr></table></body></html>
    HTML;
}

function boutonCourriel(string $adresse, string $objet, string $texte): string
{
    $lien = html('mailto:' . str_replace('%40', '@', rawurlencode($adresse)) . '?subject=' . rawurlencode($objet));
    return '<table role="presentation" cellpadding="0" cellspacing="0"><tr><td bgcolor="#ff5a4e" style="border-radius:48px;mso-padding-alt:14px 22px">'
        . '<a style="display:inline-block;padding:14px 22px;color:#141b2d;font-size:16px;font-weight:bold;line-height:1.3;text-decoration:none" href="' . $lien . '">' . html($texte) . ' &rarr;</a></td></tr></table>';
}

// Ne reprendre aucun texte libre du visiteur dans l'accusé, même son nom.
// Le projet provient de la liste fermée de devis.php.
function accuseClient(string $projet, string $reference): array
{
    $etapes = [
        'Nous étudions votre demande' => 'La personne qui vous répondra suivra aussi votre projet.',
        'Nous échangeons avec vous' => 'Ensemble, nous précisons vos priorités et les contraintes de votre projet.',
        'Vous décidez' => 'Vous recevez un devis détaillé. Rien ne commence sans votre accord.',
    ];
    $intro = 'Nous avons bien reçu votre demande de devis. Nous vous répondrons à cette adresse.';
    $note = 'Si vous n’avez pas fait cette demande, vous pouvez ignorer ce message.';
    $texte = "Bonjour,\n\nMerci pour votre confiance. $intro\n\nProjet : $projet\nRéférence : $reference\n\nEt maintenant ?\n";
    $bloc = '<p style="margin:0 0 18px">Bonjour,</p><p style="margin:0 0 22px">' . $intro . '</p>'
        . '<p style="margin:0 0 26px;padding:14px 16px;background:#f4f1ea;border-radius:8px;color:#4f5768">Votre projet &nbsp; <strong style="color:#141b2d">' . html($projet) . '</strong></p>'
        . '<h2 style="margin:0 0 18px;font-size:23px;letter-spacing:-.6px;line-height:1.25">Et maintenant ?</h2>'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0">';
    $i = 0;
    foreach ($etapes as $titre => $detail) {
        ++$i;
        $texte .= "\n$i. $titre\n$detail\n";
        $bloc .= '<tr><td width="38" valign="top" style="padding:0 10px 18px 0">'
            . '<div style="background:#f4f1ea;border-bottom:2px solid #ff5a4e;border-radius:6px;color:#141b2d;font-weight:bold;width:32px;text-align:center;line-height:32px">' . $i . '</div></td>'
            . '<td valign="top" style="padding:0 0 18px;line-height:1.45"><strong>' . html($titre) . '</strong>'
            . '<div style="color:#4f5768;margin-top:3px;font-size:15px">' . html($detail) . '</div></td></tr>';
    }
    $bloc .= '</table><p style="margin:4px 0 16px">Un détail à ajouter ? Répondez directement à cet e-mail.</p>'
        . boutonCourriel('contact@kontaktcom.fr', "Précision sur ma demande $reference", 'Ajouter une précision');
    $texte .= "\nUn détail à ajouter ? Répondez à cet e-mail ou écrivez à contact@kontaktcom.fr en rappelant la référence $reference.\n\nKontaktcom · Agence digitale à Nancy\nhttps://kontaktcom.fr/\n\n$note";
    return [$texte, gabarit("Votre demande $reference a bien été reçue. Découvrez la suite.", 'Merci pour', 'votre confiance.', $reference, $bloc, $note)];
}

function notificationAgence(array $lignes, string $besoin, string $reference, ?string $fiche = null): array
{
    $texte = "Nouvelle demande de devis · $reference\n\n";
    $rangees = '';
    foreach ($lignes as $intitule => $valeur) {
        if ($valeur === '') continue;
        $texte .= "$intitule : $valeur\n";
        $rangees .= '<tr><th class="champ" width="28%" align="left" valign="top" style="padding:10px 8px 10px 0;border-bottom:1px solid #d6d0c3;font-size:14px;font-weight:normal;color:#4f5768">' . html($intitule)
            . '</th><td class="valeur" valign="top" style="padding:10px 0;border-bottom:1px solid #d6d0c3;font-size:15px;font-weight:bold;word-break:break-word;overflow-wrap:anywhere">' . html($valeur) . '</td></tr>';
    }
    $texte .= "\nBesoin exprimé :\n$besoin\n\nRépondre directement à ce message pour contacter le client." . ($fiche ? "\n\nFiche de suivi : $fiche" : '');
    $bloc = '<h2 style="margin:0 0 10px;font-size:21px;letter-spacing:-.5px">Besoin exprimé</h2>'
        . '<div style="margin:0 0 24px;padding:16px;background:#f4f1ea;border-radius:8px;line-height:1.55;word-break:break-word;overflow-wrap:anywhere">' . nl2br(html($besoin)) . '</div>'
        . '<h2 style="margin:0 0 6px;font-size:21px;letter-spacing:-.5px">Détails de la demande</h2>'
        . '<table width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 24px;table-layout:fixed">' . $rangees . '</table>'
        . boutonCourriel($lignes['E-mail'], "Votre demande de devis $reference", 'Répondre au client')
        . ($fiche ? '<p style="margin:18px 0 0"><a style="color:#141b2d;text-decoration:underline" href="' . html($fiche) . '">Ouvrir la fiche de suivi</a></p>' : '');
    return [$texte, gabarit("Nouvelle demande $reference depuis le formulaire Kontaktcom.", 'Nouvelle demande', 'de devis.', $reference, $bloc,
        'La fonction « Répondre » de votre messagerie s’adresse directement au client.')];
}
