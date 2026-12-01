<?php

use Illuminate\Database\Connection;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

/**
 * Contact messages allow up to 2000 characters (ContactRequest), but the
 * original column was created as VARCHAR(255). This widens only
 * `messages.message` to TEXT so valid submissions are stored intact.
 *
 * The project runs on MySQL in production (.env DB_CONNECTION=mysql) and on
 * SQLite for the test suite. SQLite ignores VARCHAR length declarations, so
 * only MySQL/PostgreSQL/SQL Server need DDL here.
 *
 * MySQL keeps the project's configured character set and collation explicitly,
 * and every statement/query runs on the single connection resolved from the
 * migration's Schema instance.
 *
 * Rollback deliberately refuses to run when any stored message is longer than
 * 255 characters, so narrowing the column can never silently truncate data.
 */
return new class extends Migration
{
    private const PREVIOUS_LENGTH = 255;

    private const FALLBACK_CHARSET = 'utf8mb4';

    private const FALLBACK_COLLATION = 'utf8mb4_unicode_ci';

    public function up(): void
    {
        $connection = Schema::getConnection();

        if (! $this->hasMessageColumn($connection)) {
            return;
        }

        $driver = $connection->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $connection->statement(sprintf(
                'ALTER TABLE `messages` MODIFY `message` TEXT CHARACTER SET %s COLLATE %s NOT NULL',
                $this->mysqlCharset($connection),
                $this->mysqlCollation($connection)
            ));

            return;
        }

        if ($driver === 'pgsql') {
            $connection->statement('ALTER TABLE "messages" ALTER COLUMN "message" TYPE TEXT');

            return;
        }

        if ($driver === 'sqlsrv') {
            $connection->statement('ALTER TABLE [messages] ALTER COLUMN [message] NVARCHAR(MAX) NOT NULL');
        }

        // SQLite: TEXT affinity already allows any length; no DDL required.
    }

    public function down(): void
    {
        $connection = Schema::getConnection();

        if (! $this->hasMessageColumn($connection)) {
            return;
        }

        $driver = $connection->getDriverName();

        if (! in_array($driver, ['mysql', 'mariadb', 'pgsql', 'sqlsrv'], true)) {
            return;
        }

        $longest = $this->longestStoredMessage($connection, $driver);

        if ($longest > self::PREVIOUS_LENGTH) {
            throw new RuntimeException(
                'Rollback aborted: messages.message contains rows longer than '
                .self::PREVIOUS_LENGTH.' characters (longest: '.$longest.'). '
                .'Export or shorten those rows before rolling back so no message is truncated.'
            );
        }

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $connection->statement(sprintf(
                'ALTER TABLE `messages` MODIFY `message` VARCHAR(255) CHARACTER SET %s COLLATE %s NOT NULL',
                $this->mysqlCharset($connection),
                $this->mysqlCollation($connection)
            ));

            return;
        }

        if ($driver === 'pgsql') {
            $connection->statement('ALTER TABLE "messages" ALTER COLUMN "message" TYPE VARCHAR(255)');

            return;
        }

        $connection->statement('ALTER TABLE [messages] ALTER COLUMN [message] NVARCHAR(255) NOT NULL');
    }

    private function hasMessageColumn(Connection $connection): bool
    {
        $schema = $connection->getSchemaBuilder();

        return $schema->hasTable('messages') && $schema->hasColumn('messages', 'message');
    }

    private function longestStoredMessage(Connection $connection, string $driver): int
    {
        $column = match ($driver) {
            'mysql', 'mariadb' => '`message`',
            'pgsql' => '"message"',
            'sqlsrv' => '[message]',
        };

        // SQL Server LEN() ignores trailing spaces, so appending a non-space
        // character forces the full stored length to be counted.
        $length = $driver === 'sqlsrv'
            ? 'LEN('.$column." + N'x') - 1"
            : 'CHAR_LENGTH('.$column.')';

        $value = $connection->table('messages')
            ->selectRaw('COALESCE(MAX('.$length.'), 0) AS longest')
            ->value('longest');

        return (int) $value;
    }

    private function mysqlCharset(Connection $connection): string
    {
        return $this->mysqlIdentifier($connection->getConfig('charset'), self::FALLBACK_CHARSET);
    }

    private function mysqlCollation(Connection $connection): string
    {
        return $this->mysqlIdentifier($connection->getConfig('collation'), self::FALLBACK_COLLATION);
    }

    private function mysqlIdentifier($value, string $fallback): string
    {
        $value = (string) $value;

        return preg_match('/^[A-Za-z0-9_]+$/', $value) === 1 ? $value : $fallback;
    }
};
