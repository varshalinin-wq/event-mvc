<?php
require_once __DIR__ . '/config.php';

function db()
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    return $pdo;
}

function ensure_database()
{
    try {
        $pdo = db();

        $required = ['services', 'packages', 'bookings', 'quotes', 'tasks', 'payments', 'users', 'roles'];
        $missing = [];

        $check = $pdo->prepare("
            SELECT COUNT(*) FROM information_schema.tables
            WHERE table_schema = :db AND table_name = :t
        ");

        foreach ($required as $name) {
            $check->execute([':db' => DB_NAME, ':t' => $name]);
            if ((int)$check->fetchColumn() === 0) {
                $missing[] = $name;
            }
        }

        if (count($missing) === count($required)) {
            $schemaFile = dirname(__DIR__) . '/database/schema.sql';
            $seedFile = dirname(__DIR__) . '/database/seed.sql';

            if (!file_exists($schemaFile) || !file_exists($seedFile)) {
                return 'Database schema or seed file missing.';
            }

            run_sql_file($pdo, $schemaFile);
            run_sql_file($pdo, $seedFile);
        } elseif (!empty($missing)) {
            return 'Database is missing required tables. Run database/schema.sql and database/seed.sql.';
        }

        return '';
    } catch (PDOException $e) {
        $message = $e->getMessage();
        if (strpos($message, 'Unknown database') !== false) {
            return "Database not found. Create database '" . DB_NAME . "' and run database/schema.sql and database/seed.sql.";
        }
        return 'Database error: ' . $message;
    } catch (Exception $e) {
        return 'Database error: ' . $e->getMessage();
    }
}

function run_sql_file($pdo, $filePath)
{
    $sql = file_get_contents($filePath);
    if ($sql === false) {
        throw new Exception('Unable to read SQL file: ' . $filePath);
    }

    $sql = str_replace(["\r\n", "\r"], "\n", $sql);
    $lines = explode("\n", $sql);
    $clean = [];

    foreach ($lines as $line) {
        $trim = trim($line);
        if ($trim === '' || strpos($trim, '--') === 0 || strpos($trim, '#') === 0) {
            continue;
        }
        $clean[] = $line;
    }

    $sql = implode("\n", $clean);
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($statements as $statement) {
        $pdo->exec($statement);
    }
}
