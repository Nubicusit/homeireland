<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Database\Connection;

final class LegacyTableName
{
    public static function resolve(Connection $connection, string $table, string $legacyTable): string
    {
        if ($connection->getDriverName() !== 'mysql') {
            return $table;
        }

        // Laravel's hasTable check ignores case, even on servers where SQL identifiers are case-sensitive.
        $tables = $connection->getSchemaBuilder()->getTableListing();
        $legacyExists = in_array($connection->getTablePrefix() . $legacyTable, $tables, true);

        return $legacyExists ? $legacyTable : $table;
    }
}
