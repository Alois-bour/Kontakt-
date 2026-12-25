# Le site de dev

Adresse : <https://dev.kontaktcom.fr>, protégée par un identifiant et un mot de passe. On y vérifie les modifications avant de les mettre en ligne.

## Au quotidien

1. Une modification est fusionnée dans la branche `dev`.
2. GitHub la contrôle, puis dépose le site construit dans la branche `production-dev`.
3. Le serveur l'installe sur le site de dev, en 5 à 10 minutes environ.
4. Quand tout est bon, fusionner la pull request de `dev` vers `main` (« Create a merge commit », pas « Squash ») : le site en ligne se met à jour. Tout ce qui est sur `dev` part ensemble.

Les articles et les réalisations se modifient toujours dans l'administration du site en ligne et sont publiés directement. Fusionner `main` dans `dev` avant chaque nouveau travail pour les y retrouver.

## Ce qui est séparé du site en ligne

- **Dossier** : `~/dev/public`, jamais un dossier placé directement à côté de `public_html`. Le formulaire et l'administration cherchent leurs réglages un niveau au-dessus du dossier public : à côté de `public_html`, le site de dev écrirait dans les vraies demandes.
- **Formulaire** : réglages dans `~/dev/kontaktcom-devis.php`. Les e-mails partent vraiment, à l'adresse choisie et à celle saisie dans le formulaire. Aucune fiche n'est créée.
- **Administration** : `/gestion/` répond qu'elle n'est pas installée. Ne pas y lancer `installer.php` : elle enregistrerait sur `main`, donc sur le site en ligne.
- **Matomo** : seules les visites de `kontaktcom.fr` sont comptées.

`scripts/deployer.sh` ajoute la protection au début du `.htaccess` à chaque installation. Sans fichier de mot de passe, il n'installe rien.

Si `scripts/deployer.sh` change, le recopier sur le serveur et refaire l'installation :

```bash
cd ~/dev/deploiement && rm -rf copie && git clone -q --depth 1 -b dev github-kontaktcom:Alois-bour/Kontakt-.git copie && install -m 700 copie/scripts/deployer.sh deployer.sh && rm -f version; rm -rf copie; BRANCHE=production-dev PUBLIC=~/dev/public SUIVI=~/dev/deploiement ./deployer.sh
```

## Première installation

### 1. Le sous-domaine

1. Chez le gestionnaire du DNS (serveurs `anycast.me`, OVH), ajouter une entrée **A** : sous-domaine `dev`, même adresse IP que `kontaktcom.fr` (109.234.166.10 au 25 décembre 2026).
2. Dans cPanel, **Domaines**, créer `dev.kontaktcom.fr` avec la racine `dev/public`. Ne pas partager la racine de `kontaktcom.fr`.
3. Une fois le DNS actif, créer le certificat HTTPS du sous-domaine dans cPanel. Laisser **Forcer la redirection HTTPS** désactivé : le script s'en charge.

### 2. Le mot de passe

Dans le terminal du serveur. Le mot de passe est demandé sans s'afficher :

```bash
mkdir -p ~/dev/deploiement && read -rp 'Identifiant : ' u && read -rsp 'Mot de passe : ' p && echo && printf '%s' "$p" | U="$u" php -r 'echo getenv("U"), ":", password_hash(stream_get_contents(STDIN), PASSWORD_BCRYPT), "\n";' > ~/dev/deploiement/motdepasse && chmod 644 ~/dev/deploiement/motdepasse; unset u p
```

Relancer cette commande pour changer le mot de passe. Il prend effet tout de suite.

### 3. L'installation

La clé GitHub du site en ligne sert aussi ici. Copier le script et installer la première version :

```bash
cd ~/dev/deploiement && rm -rf copie && git clone -q --depth 1 -b dev github-kontaktcom:Alois-bour/Kontakt-.git copie && install -m 700 copie/scripts/deployer.sh deployer.sh; rm -rf copie; BRANCHE=production-dev PUBLIC=~/dev/public SUIVI=~/dev/deploiement ./deployer.sh
```

Ouvrir le site dans une fenêtre privée : le mot de passe doit être demandé. Programmer ensuite l'installation toutes les 5 minutes :

```bash
t=$(crontab -l) && { echo "$t" | grep -v dev/deploiement; echo '*/5 * * * * BRANCHE=production-dev PUBLIC=$HOME/dev/public SUIVI=$HOME/dev/deploiement $HOME/dev/deploiement/deployer.sh >> $HOME/dev/deploiement/journal.txt 2>&1'; } | crontab - ; crontab -l
```

La liste affichée doit contenir cette ligne et toutes les tâches déjà présentes.

### 4. Le formulaire

Facultatif. Sans ce fichier, le formulaire du site de dev répond que l'envoi est indisponible.

```bash
cp ~/kontaktcom-devis.php ~/dev/kontaktcom-devis.php
```

Modifier ensuite `destinataire` dans la copie pour recevoir les essais ailleurs que dans la boîte des vraies demandes.
