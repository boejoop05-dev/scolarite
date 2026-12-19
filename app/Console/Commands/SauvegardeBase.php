<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

class SauvegardeBase extends Command
{
    protected $signature = 'sauvegarde:base {--garder=14 : Nombre de sauvegardes à conserver}';

    protected $description = 'Sauvegarde la base de données dans storage/app/private/sauvegardes';

    public function handle(): int
    {
        $config = config('database.connections.' . config('database.default'));

        $dossier = storage_path('app/private/sauvegardes');
        File::ensureDirectoryExists($dossier);
        $fichier = $dossier . '/sauvegarde-' . now()->format('Y-m-d_His') . '.sql';

        $commande = [
            env('DB_DUMP_PATH', 'mysqldump'),
            '--host=' . $config['host'],
            '--port=' . $config['port'],
            '--user=' . $config['username'],
        ];

        if (! empty($config['password'])) {
            $commande[] = '--password=' . $config['password'];
        }

        $commande[] = '--result-file=' . $fichier;
        $commande[] = $config['database'];

        $resultat = Process::run($commande);

        if ($resultat->failed()) {
            $this->error('La sauvegarde a échoué : ' . $resultat->errorOutput());
            return self::FAILURE;
        }

        // On ne garde que les N sauvegardes les plus récentes
        $anciennes = collect(File::files($dossier))
            ->sortByDesc(fn ($f) => $f->getMTime())
            ->slice((int) $this->option('garder'));

        foreach ($anciennes as $f) {
            File::delete($f->getPathname());
        }

        $this->info('Sauvegarde créée : ' . $fichier);

        return self::SUCCESS;
    }
}
