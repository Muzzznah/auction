<?php
namespace App\Lib;

use PDO;
use PDOException;
use ReflectionClass;
use ReflectionException;
use RuntimeException;

class Database {
    private static $databaseObj;
    private $connection;

    public static function getConnection(): Database {
        if (!self::$databaseObj)
            self::$databaseObj = new self();
        return self::$databaseObj;
    }

    private function __construct() {
        try {
            $this->connection = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASSWORD,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );

        } catch (PDOException $e) {
            Logger::getLogger()->critical("could not create DB connection:", ['exception' => $e]);
            throw new RuntimeException(
                "Database connection failed. Check MariaDB host, database name, username, password, and the PDO MySQL extension.",
                0,
                $e
            );
        }
    }

    public function __destruct() {
        $this->connection = null;
    }

    public function sqlQuery(string $sql, $bindVal = null, bool $retStmt = false) {

        try {
            $statement = $this->connection->prepare($sql);

            if (is_array($bindVal)) {
                $result = $statement->execute($bindVal);
            } else {
                $result = $statement->execute();
            }

            if ($retStmt) {
                return $statement;
            } else {
                return $result;
            }

        } catch (PDOException $e) {
            Logger::getLogger()->critical("could not execute query:", ['exception' => $e]);
            throw new RuntimeException("Database query failed: " . $e->getMessage(), 0, $e);
        }
    }

    public function fetch(string $sql, string $class, $bindVal = null): array {

        $statement = $this->sqlQuery($sql, $bindVal, true);

        if ($statement->rowCount() == 0) {
            return [];
        }

        try {
            $reflect = new ReflectionClass($class);

            if ($reflect->getConstructor() == null) {
                $ctor_args = [];
            } else {
                $num = count($reflect->getConstructor()->getParameters());
                $ctor_args = array_fill(0, $num, null);
            }

            return $statement->fetchAll(
                PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE,
                $class,
                $ctor_args
            );

        } catch (ReflectionException $e) {
            Logger::getLogger()->critical("Reflection error:", ['exception' => $e]);
            throw new RuntimeException("Reflection error while hydrating query results.", 0, $e);
        }
    }


    public function lastInsertId(): string {
        return $this->connection->lastInsertId();
    }

    public function rowCount(string $sql, $bindVal = null): int {
        $statement = $this->sqlQuery($sql, $bindVal, true);
        return $statement->rowCount();
    }
}
