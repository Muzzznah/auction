<?php

namespace App\Models;
use App\Lib\Helper;
use App\Lib\Model;
use App\Exceptions\ClassException;

class User extends Model {
    use Helper;
    protected static $table_name = "users";

    protected $id = 0;
    protected $username;
    protected $password;
    protected $email;
    protected $verify = "";
    protected $active = 0;

    public function __construct($username, $password, $email) {
        $this->username = $username;
        $this->password = password_hash(
            $password ?? "",
            PASSWORD_BCRYPT,
            ['cost' => 10]
        );
        $this->email = $email;
    }

    public static $errorArray = [
        "pass" => "Passwords do not match!",
        "taken" => "Username taken, please use another.",
        "no" => "Incorrect login details!",
        "failedlogin" => "Incorrect login, please try again!"
    ];


    public static function auth(string $email, string $password) {

        try {
            $user = static::findFirst(["email" => $email]);

            if (password_verify($password, $user->get('password'))) {
                return $user;
            }

        } catch (ClassException $e) {
            // empty catch
        }

        return false;
    }
}