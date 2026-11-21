<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

// Saves the whole database (every table and its data) to one .sql file.
// Run it with: php artisan inn:export-sql
// It uses the same database login as the site, so there's no password to type
class ExportSql extends Command
{
    protected $signature = 'inn:export-sql';

    protected $description = 'Save the database to database/collins-coulee.sql';

    public function handle(): void
    {
        // Tables that only hold temporary stuff. We keep the table, but not what's in it
        $skipData = ['sessions', 'cache', 'cache_locks', 'jobs', 'job_batches', 'failed_jobs'];

        $lines = [];
        $lines[] = '-- Collins Coulee Inn database with sample data';
        $lines[] = '-- Made with: php artisan inn:export-sql';
        $lines[] = '-- Load it with: mysql -u root -p collins_coulee < database/collins-coulee.sql';
        $lines[] = '';
        // Lets tables load in any order, even if they point at each other
        $lines[] = 'SET FOREIGN_KEY_CHECKS=0;';
        $lines[] = '';

        foreach (DB::select('SHOW TABLES') as $row) {
            // Each row is one table name
            $table = array_values((array) $row)[0];

            // The exact CREATE TABLE command MySQL would use to make this table again
            $create = (array) DB::select('SHOW CREATE TABLE `'.$table.'`')[0];

            $lines[] = 'DROP TABLE IF EXISTS `'.$table.'`;';
            $lines[] = $create['Create Table'].';';

            if (! in_array($table, $skipData)) {
                // One INSERT line for each row in the table
                foreach (DB::table($table)->get() as $record) {
                    $values = [];

                    foreach ((array) $record as $value) {
                        // quote() adds the quotes and escapes things like apostrophes safely
                        $values[] = $value === null ? 'NULL' : DB::getPdo()->quote($value);
                    }

                    $lines[] = 'INSERT INTO `'.$table.'` VALUES ('.implode(', ', $values).');';
                }
            }

            $lines[] = '';
        }

        $lines[] = 'SET FOREIGN_KEY_CHECKS=1;';

        file_put_contents(database_path('collins-coulee.sql'), implode("\n", $lines)."\n");

        $this->info('Saved database/collins-coulee.sql');
    }
}
