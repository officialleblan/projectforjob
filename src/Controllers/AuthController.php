<?php
namespace Src\Controllers;

require_once __DIR__ . "/../../config/db.php";
require_once __DIR__ . "/../Helpers/JWT.php";

use DB;
use JWT;
use Src\Controllers\AuthController;

class AuthController {

    // Регистрация
    public function register() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (empty($data["login"]) || empty($data["password"]) || empty($data["password_confirm"])) {
            http_response_code(400);
            echo json_encode(["error" => "Missing fields"]);
            return;
        }

        if ($data["password"] !== $data["password_confirm"]) {
            http_response_code(400);
            echo json_encode(["error" => "Password mismatch"]);
            return;
        }

        $pdo = DB::getConnection();
        $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
        $stmt->execute([$data["login"]]);
        if ($stmt->fetch()) {
            http_response_code(400);
            echo json_encode(["error" => "User exists"]);
            return;
        }

        $stmt = $pdo->prepare("INSERT INTO users(login, password_hash) VALUES(?, ?)");
        $stmt->execute([
            $data["login"],
            password_hash($data["password"], PASSWORD_BCRYPT)
        ]);

        $id = $pdo->lastInsertId();
        echo json_encode(["token" => JWT::encode($id)]);
    }

    // Логин
    public function login() {
        $data = json_decode(file_get_contents("php://input"), true);

        if (empty($data["login"]) || empty($data["password"])) {
            http_response_code(400);
            echo json_encode(["error" => "Missing fields"]);
            return;
        }

        $pdo = DB::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
        $stmt->execute([$data["login"]]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($data["password"], $user["password_hash"])) {
            http_response_code(401);
            echo json_encode(["error" => "Invalid credentials"]);
            return;
        }

        echo json_encode(["token" => JWT::encode($user["id"])]);
    }
}
$routes["POST"]["/auth/register"] = [AuthController::class, "register"];
$routes["POST"]["/auth/login"] = [AuthController::class, "login"];
?>