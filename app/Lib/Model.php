<?php

namespace App\Lib;

use App\Exceptions\ClassException;
use PDO;
use ReflectionClass;
use ReflectionException;
use ReflectionProperty;
use App\Lib\Database;
use App\Lib\Logger;

/**
 * Class Model
 * @package App\Lib
 */
abstract class Model {

    use Helper;

    /**
     * Find records
     */
    public static function find($cond = null, string|null $groupBy = null,
                                string|null $orderBy = null, $limit = null): array {

        $db = Database::getConnection();

        $sql = "SELECT * FROM " . static::$table_name;

        if (is_array($cond)) {

            $sql .= " WHERE ";

            $bindings = [];

            foreach ($cond as $key => $value) {
                $bindings[] = "`$key`=:$key";
            }

            $sql .= implode(" AND ", $bindings);

        } else if ($cond != null) {

            $sql .= " WHERE $cond";
        }

        if (isset($groupBy)) {
            $sql .= " GROUP BY $groupBy";
        }

        if (isset($orderBy)) {
            $sql .= " ORDER BY $orderBy";
        }

        if (isset($limit)) {
            $sql .= " LIMIT $limit";
        }

        $results = $db->fetch($sql, get_called_class(), $cond);

        return $results;
    }

    /**
     * Find first record
     */
    public static function findFirst($cond = null, string|null $groupBy = null) {

        $objs = static::find($cond, $groupBy, null, 1);

        if (empty($objs)) {
            throw new ClassException("Model not found");
        }

        return array_shift($objs);
    }

    /**
     * Get all records
     */
    public static function all(string|null $groupBy = null,
                               string|null $orderBy = null): array {

        $objs = static::find(null, $groupBy, $orderBy, null);

        if (empty($objs)) {
            throw new ClassException("Model not found");
        }

        return $objs;
    }

    public function create($cond = []) {

        // check duplicates
        if (!empty($cond)) {
            $condObj = static::find($cond);
            if (!empty($condObj)) {
                return false;
            }
        }

        // insert into DB
        $newId = $this->insert();

        // assign id
        $this->id = $newId;

        return $this;
    }

    private function getColumnNames(): array {

        $db = Database::getConnection();

        // get table fields
        $table_data = ($db->sqlQuery(
            "DESCRIBE " . static::$table_name,
            null,
            true
        )->fetchAll(\PDO::FETCH_ASSOC));

        // extract field names
        $table_props = array_map(function ($a) {
            return $a['Field'];
        }, $table_data);

        try {

            $reflect = new ReflectionClass(get_called_class());
            $reflectProps = $reflect->getProperties();

            $props = array_column(
                array_map(function ($a) {
                    $a->setAccessible(true);
                    return [$a->getName(), $a->getValue($this)];
                }, $reflectProps),
                1,
                0
            );

        } catch (ReflectionException $e) {

            Logger::getLogger()->critical("Reflection error:", ['exception' => $e]);
            die();
        }

        // match object props with DB fields
        $names = array_intersect_key($props, array_flip($table_props));

        return $names;
    }

    private function insert(): string {

        $db = Database::getConnection();

        $bindVals = $this->getColumnNames();

        // build SQL
        $sql = "INSERT INTO " . static::$table_name . " ";
        $sql .= "(" . implode(", ", array_keys($bindVals)) . ")";
        $sql .= " VALUES (";

        $bindings = [];

        foreach (array_keys($bindVals) as $key) {
            $bindings[] = ":$key";
        }

        $sql .= implode(", ", $bindings);
        $sql .= ")";

        // execute query
        $db->sqlQuery($sql, $bindVals);

        // get last inserted id
        $lastId = $db->lastInsertId();

        return $lastId;
    }
}