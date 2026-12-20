<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;

/**
 * Ek özellik #41: Veritabanı yedeği alma (.sql indirilebilir yedek).
 * PDO üzerinden çalıştığı için tüm işletim sistemlerinde ek araç gerekmeden çalışır.
 */
class DatabaseBackupController extends Controller
{
    public function download()
    {
        abort_unless(auth()->user()->role === 'yönetici', 403);

        $pdo = DB::connection()->getPdo();
        $driver = DB::connection()->getDriverName();
        $filename = 'pusulagezi-yedek-'.now()->format('Y-m-d_H-i-s').'.sql';

        $sql = "-- Pusula Gezi Veritabani Yedegi\n";
        $sql .= '-- Tarih: '.now()->format('d.m.Y H:i:s')."\n";
        $sql .= "-- Surucu: {$driver}\n\n";

        if ($driver === 'mysql') {
            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
            $tables = array_map('current', $pdo->query('SHOW TABLES')->fetchAll(\PDO::FETCH_NUM));

            foreach ($tables as $table) {
                $createStmt = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(\PDO::FETCH_NUM);
                $sql .= "DROP TABLE IF EXISTS `{$table}`;\n";
                $sql .= ($createStmt[1] ?? '').";\n\n";

                $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll(\PDO::FETCH_ASSOC);
                foreach ($rows as $row) {
                    $columns = '`'.implode('`, `', array_keys($row)).'`';
                    $values = array_map(function ($val) use ($pdo) {
                        return $val === null ? 'NULL' : $pdo->quote((string) $val);
                    }, array_values($row));
                    $sql .= "INSERT INTO `{$table}` ({$columns}) VALUES (".implode(', ', $values).");\n";
                }
                $sql .= "\n";
            }

            $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        } else {
            // SQLite vb. test ortamı için basit yedek
            $tables = $pdo->query("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'")->fetchAll(\PDO::FETCH_ASSOC);
            foreach ($tables as $t) {
                $sql .= $t['sql'].";\n\n";
            }
        }

        ActivityLog::record('yedekledi', null, 'Veritabanı SQL yedeğini indirdi: '.$filename);

        return response($sql, 200, [
            'Content-Type' => 'application/sql; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}
