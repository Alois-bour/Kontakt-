<?php
// Lit et enregistre les contenus dans la branche « main » du dépôt GitHub. Un enregistrement = un seul commit, même avec des images.
declare(strict_types=1);

/** Message destiné à la personne connectée. */
class Incident extends RuntimeException {}
class Conflit extends Incident {}
/** Article écrit dans une forme que l'administration ne sait pas relire sans risque. */
class Illisible extends Incident {}

final class Depot
{
    private ?array $arbre = null;
    private ?string $tete = null;
    /** Connexion gardée ouverte entre deux appels. */
    private ?CurlHandle $lien = null;
    /** Jours restants avant la fin de la clé, si GitHub l'indique. */
    public ?int $joursCle = null;

    public function __construct(private string $cle, private string $api = 'https://api.github.com', private string $nom = 'Alois-bour/Kontakt-') {}

    /** @return array{0:int,1:array} */
    public function appeler(string $methode, string $chemin, ?array $corps = null): array
    {
        $c = $this->lien ??= curl_init();
        curl_reset($c);
        curl_setopt_array($c, [
            CURLOPT_URL => "$this->api/repos/$this->nom$chemin",
            CURLOPT_ENCODING => '',
            CURLOPT_CUSTOMREQUEST => $methode,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_TIMEOUT => 40,
            CURLOPT_HTTPHEADER => ["Authorization: Bearer $this->cle", 'Accept: application/vnd.github+json', 'X-GitHub-Api-Version: 2022-11-28', 'User-Agent: kontaktcom-gestion', 'Content-Type: application/json', 'Expect:'],
            CURLOPT_HEADERFUNCTION => function ($_, string $l) {
                if (stripos($l, 'github-authentication-token-expiration:') === 0 && ($t = strtotime(trim(substr($l, 39))))) $this->joursCle = (int) floor(($t - time()) / 86400);
                return strlen($l);
            },
        ]);
        if ($corps !== null) curl_setopt($c, CURLOPT_POSTFIELDS, json_encode($corps, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR));
        $r = curl_exec($c);
        $code = (int) curl_getinfo($c, CURLINFO_RESPONSE_CODE);
        if ($r === false) throw new Incident('GitHub ne répond pas. Rien n’a été enregistré. Réessayez dans quelques minutes.');
        return [$code, json_decode((string) $r, true) ?? []];
    }

    private function exiger(string $methode, string $chemin, ?array $corps = null): array
    {
        [$code, $r] = $this->appeler($methode, $chemin, $corps);
        if ($code >= 200 && $code < 300) return $r;
        error_log("gestion : $methode $chemin a répondu $code " . ($r['message'] ?? ''));
        throw new Incident(match (true) {
            $code === 401 => 'La clé GitHub est refusée ou périmée. Créez-en une nouvelle, puis relancez l’installation sur le serveur.',
            $code === 403 || $code === 404 => 'La clé GitHub n’a pas les droits nécessaires sur le dépôt.',
            default => "GitHub a répondu une erreur ($code). Rien n’a été enregistré.",
        });
    }

    /**
     * Dernière version de « main ». Elle est retenue une minute pour passer vite d'un écran à l'autre ;
     * un enregistrement la redemande toujours, donc une copie ancienne ne peut rien écraser.
     */
    public function tete(bool $fraiche = false): string
    {
        $copie = dossierPrive() . '/tete';
        if (!$fraiche && $this->tete === null && @filemtime($copie) > time() - 60) $this->tete = trim((string) file_get_contents($copie)) ?: null;
        if ($fraiche || $this->tete === null) $this->retenir($this->exiger('GET', '/git/ref/heads/main')['object']['sha']);
        return $this->tete;
    }

    private function retenir(string $sha): void
    {
        if ($sha !== $this->tete) $this->arbre = null;
        $this->tete = $sha;
        file_put_contents(dossierPrive() . '/tete', $sha, LOCK_EX);
    }

    /** Fichiers du dépôt : chemin, puis identifiant de version. */
    public function fichiers(): array
    {
        if ($this->arbre === null) {
            $copie = dossierPrive('copies') . '/liste-' . $this->tete() . '.json';
            $this->arbre = is_file($copie) ? json_decode((string) file_get_contents($copie), true) : null;
            if (is_array($this->arbre)) return $this->arbre;
            $r = $this->exiger('GET', '/git/trees/' . $this->tete() . '?recursive=1');
            if (!empty($r['truncated'])) throw new Incident('La liste des fichiers du dépôt est incomplète.');
            $this->arbre = array_column(array_filter($r['tree'], fn($e) => $e['type'] === 'blob'), 'sha', 'path');
            file_put_contents($copie, json_encode($this->arbre), LOCK_EX);
        }
        return $this->arbre;
    }

    public function version(string $chemin): ?string { return $this->fichiers()[$chemin] ?? null; }

    public function lire(string $chemin): ?string
    {
        $sha = $this->version($chemin);
        if ($sha === null || !preg_match('/^[0-9a-f]{40}$/', $sha)) return null;
        // Une version ne change jamais de contenu : la copie locale reste valable.
        $copie = dossierPrive('copies') . "/$sha";
        if (is_file($copie)) return (string) file_get_contents($copie);
        $r = $this->exiger('GET', "/git/blobs/$sha");
        $contenu = (string) base64_decode($r['content'] ?? '');
        file_put_contents($copie, $contenu, LOCK_EX);
        foreach (glob(dossierPrive('copies') . '/*') ?: [] as $f) if (filemtime($f) < time() - 60 * 86400) @unlink($f);
        return $contenu;
    }

    /**
     * @param array<string,?string> $fichiers  chemin, puis contenu, ou null pour supprimer
     * @param array<string,?string> $attendus  chemin, puis version lue avant modification (null : le fichier ne doit pas exister)
     */
    public function enregistrer(string $message, array $fichiers, array $attendus): string
    {
        $prets = [];
        foreach ($fichiers as $chemin => $contenu) {
            $prets[] = ['path' => $chemin, 'mode' => '100644', 'type' => 'blob', 'sha' => $contenu === null ? null
                : $this->exiger('POST', '/git/blobs', ['content' => base64_encode($contenu), 'encoding' => 'base64'])['sha']];
        }
        for ($essai = 0; $essai < 3; $essai++) {
            $this->tete(true);
            foreach ($attendus as $chemin => $sha) {
                if ($this->version($chemin) !== $sha) throw new Conflit('Ce contenu a été modifié ailleurs depuis que vous l’avez ouvert. Copiez vos changements, puis rouvrez-le.');
            }
            $arbre = $this->exiger('POST', '/git/trees', ['base_tree' => $this->exiger('GET', '/git/commits/' . $this->tete())['tree']['sha'], 'tree' => $prets])['sha'];
            $commit = $this->exiger('POST', '/git/commits', ['message' => $message, 'tree' => $arbre, 'parents' => [$this->tete()]])['sha'];
            // Sans forcer : si « main » a avancé entre-temps, GitHub refuse et on repart de la nouvelle version.
            [$code] = $this->appeler('PATCH', '/git/refs/heads/main', ['sha' => $commit, 'force' => false]);
            if ($code === 200) { $this->retenir($commit); return $commit; }
            if ($code !== 422 && $code !== 409) throw new Incident("GitHub a refusé l’enregistrement ($code). Rien n’a changé.");
        }
        throw new Incident('Le dépôt change en ce moment. Réessayez dans une minute.');
    }

    /** Où en est la mise en ligne : enligne, encours, refusee ou inconnu. */
    public function publication(): array
    {
        [$code, $r] = $this->appeler('GET', '/actions/runs?branch=main&event=push&per_page=1');
        $run = $r['workflow_runs'][0] ?? null;
        if ($code !== 200 || !$run) return ['etat' => 'inconnu'];
        if ($run['status'] !== 'completed' || $run['head_sha'] !== $this->tete(true)) {
            // Un commit tout juste reçu n'a pas encore de contrôle.
            return ['etat' => 'encours'];
        }
        if ($run['conclusion'] !== 'success') return ['etat' => 'refusee', 'lien' => $run['html_url']];
        $installee = trim((string) @file_get_contents(dirname(dossierPublic()) . '/kontaktcom-deploiement/version'));
        if ($installee === '') return ['etat' => 'inconnu'];
        return ['etat' => $installee === $this->exiger('GET', '/git/ref/heads/production')['object']['sha'] ? 'enligne' : 'encours'];
    }
}
