<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (Kategori::query()->count() === 0 && Buku::query()->count() === 0) {
            $this->runSqlFile(database_path('seeders/data/katalog.sql'));
        }

        User::query()->firstOrCreate(
            ['email' => 'admin@bukuku.test'],
            [
                'nama' => 'Admin BukuKu',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ],
        );

        User::query()->firstOrCreate(
            ['email' => 'budi@bukuku.test'],
            [
                'nama' => 'Budi Santoso',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ],
        );
    }

    /**
     * Execute a SQL file one statement at a time, ignoring line comments.
     */
    private function runSqlFile(string $path): void
    {
        $sql = file_get_contents($path);

        foreach ($this->splitStatements($sql) as $statement) {
            DB::statement($statement);
        }
    }

    /**
     * @return array<int, string>
     */
    private function splitStatements(string $sql): array
    {
        $lines = preg_split('/\R/', $sql) ?: [];
        $sql = collect($lines)
            ->reject(fn (string $line): bool => str_starts_with(ltrim($line), '--'))
            ->implode("\n");

        $statements = [];
        $current = '';
        $inString = false;

        for ($i = 0, $length = strlen($sql); $i < $length; $i++) {
            $char = $sql[$i];

            if ($inString) {
                // Keep escaped characters (for example \') inside the literal.
                if ($char === '\\' && $i + 1 < $length) {
                    $current .= $char.$sql[++$i];

                    continue;
                }

                // MySQL also escapes a quote by doubling it.
                if ($char === "'" && $i + 1 < $length && $sql[$i + 1] === "'") {
                    $current .= "''";
                    $i++;

                    continue;
                }

                if ($char === "'") {
                    $inString = false;
                }
            } elseif ($char === "'") {
                $inString = true;
            }

            if ($char === ';' && ! $inString) {
                $statement = trim($current);
                if ($statement !== '') {
                    $statements[] = $statement;
                }
                $current = '';

                continue;
            }

            $current .= $char;
        }

        $statement = trim($current);
        if ($statement !== '') {
            $statements[] = $statement;
        }

        return $statements;
    }
}
