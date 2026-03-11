<?php

namespace App\Lib;

use App\Models\User;
use App\Lib\Logger;
use PDO;
use PDOException;
use SessionHandlerInterface;

/**
 * Session class
 */
class Session implements SessionHandlerInterface{
    private $user = false;
    private static $dbConnection;

    public function __construct() {

        try {
            $this->checkSessionExists();
        }
        catch (\Exception $e) {

            Logger::getLogger()->critical("Session creation error: ", ['exception' => $e]);
            die();
        }
        session_set_save_handler($this, true);
        session_start();

        if (isset($_SESSION['user'])) {
            $this->user = $_SESSION['user'];
        }
    }

    public function __destruct() {
        session_write_close();
    }

    public function open(string $path, string $name): bool {

        try {

            self::$dbConnection = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME,
                DB_USER,
                DB_PASSWORD
            );

        }
        catch(PDOException $e) {

            Logger::getLogger()->critical("Session DB connection error:", ['exception'=>$e]);
            die();
        }

        return isset(self::$dbConnection);
    }

    public function close(): bool {

        self::$dbConnection = null;

        return true;
    }

    public function read(string $id): string|false {

        try {

            $sql = "SELECT data FROM sessions WHERE id = :id";

            $statement = self::$dbConnection->prepare($sql);

            $statement->execute(compact("id"));

            if($statement->rowCount() == 1) {

                $result = $statement->fetch(PDO::FETCH_ASSOC);

                return $result['data'];

            } else {

                return "";

            }

        }
        catch(PDOException $e) {

            Logger::getLogger()->critical("could not execute query:", ['exception'=>$e]);
            die();
        }
    }

    public function write(string $id, string $data): bool {

        try {

            $sql = "REPLACE INTO sessions (id, data) VALUES (:id, :data)";

            $statement = self::$dbConnection->prepare($sql);

            $result = $statement->execute(compact("id","data"));

            return $result;

        }
        catch(PDOException $e) {

            Logger::getLogger()->critical("could not execute query:", ['exception'=>$e]);
            die();
        }
    }

    public function destroy(string $id): bool {

        try {

            $sql = "DELETE FROM sessions WHERE id = :id";

            $statement = self::$dbConnection->prepare($sql);

            $result = $statement->execute(compact("id"));

            return $result;

        }
        catch(PDOException $e) {

            Logger::getLogger()->critical("could not execute query:", ['exception'=>$e]);
            die();
        }
    }

    public function gc(int $max_lifetime): int|false {

        try {

            $sql = "DELETE FROM sessions
                WHERE DATE_ADD(last_accessed, INTERVAL $max_lifetime SECOND) < NOW()";

            $statement = self::$dbConnection->prepare($sql);

            $statement->execute();

            return $statement ? $statement->rowCount() : false;

        }
        catch(PDOException $e) {

            Logger::getLogger()->error("could not execute query:", ['exception'=>$e]);
            die();
        }
    }

    public function checkSessionExists() {

        if (session_status() === PHP_SESSION_ACTIVE) {
            throw new \Exception("Session already active");
        }

    }

    /**
     * Determine if user is logged in
     */
    public function isLoggedIn() {

        return $this->user;

    }

    /**
     * Return logged in user
     */
    public function getUser() {

        return $this->user;

    }

    /**
     * Login user
     */
    public function login(User $userObj) : bool {

        $this->user = $userObj;

        $_SESSION['user'] = $userObj;

        return true;

    }

    /**
     * Logout user
     */
    public function logout() : bool {

        $this->user = false;

        $_SESSION = [];

        session_destroy();

        return true;

    }

}