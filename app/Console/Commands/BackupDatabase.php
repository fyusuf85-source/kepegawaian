<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;

#[Signature('backup:db')]
#[Description('Backup database MySQL ke folder storage/backups, simpan 7 hari terakhir')]
class BackupDatabase extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $backupDir = base_path('storage/backups');
        if (! is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $connection = config('database.default', 'mysql');
        $dbConfig = config("database.connections.{$connection}", []);

        $dbHost = (string) ($dbConfig['host'] ?? '127.0.0.1');
        $dbPort = (string) ($dbConfig['port'] ?? '3306');
        $dbName = (string) ($dbConfig['database'] ?? '');
        $dbUser = (string) ($dbConfig['username'] ?? '');
        $dbPass = (string) ($dbConfig['password'] ?? '');

        if ($dbName === '' || $dbUser === '') {
            $this->error('Konfigurasi database tidak lengkap.');

            return self::FAILURE;
        }

        $mysqldump = $this->resolveMysqldumpBinary();
        $date = now()->format('Ymd_His');
        $backupFile = $backupDir.DIRECTORY_SEPARATOR.'pis_backup_'.$date.'.sql';

        $command = [
            $mysqldump,
            '-u', $dbUser,
            '-P', $dbPort,
            '-h', $dbHost,
            '--single-transaction',
            $dbName,
            '--result-file='.$backupFile,
        ];

        $result = Process::env($dbPass !== '' ? ['MYSQL_PWD' => $dbPass] : [])->run($command);

        if ($result->successful() && file_exists($backupFile)) {
            $this->info("Backup berhasil: {$backupFile}");

            $cutoff = now()->subDays(7)->timestamp;
            foreach (glob($backupDir.DIRECTORY_SEPARATOR.'pis_backup_*.sql') ?: [] as $file) {
                if (filemtime($file) < $cutoff) {
                    unlink($file);
                    $this->info("Menghapus backup lama: {$file}");
                }
            }

            return self::SUCCESS;
        }

        $this->error('Backup gagal: '.($result->errorOutput() ?: $result->output()));

        return self::FAILURE;
    }

    private function resolveMysqldumpBinary(): string
    {
        $configured = env('MYSQLDUMP_PATH');
        if (is_string($configured) && $configured !== '') {
            return $configured;
        }

        $candidates = [
            base_path('.tools/mysql/mysql-8.4.9-winx64/bin/mysqldump.exe'),
            'C:\\Program Files\\MySQL\\MySQL Server 8.4\\bin\\mysqldump.exe',
        ];

        foreach ($candidates as $candidate) {
            if (file_exists($candidate)) {
                return $candidate;
            }
        }

        return 'mysqldump';
    }
}
