<?php

use Firebase\JWT\JWT as JWTLib;
use Firebase\JWT\Key;

class JWT {
    private static string $key = "super_secret_key"; // лучше поменять на что-то уникальное

    public static function encode($userId) {
        $payload = [
            "id" => $userId,
            "iat" => time(),
            "exp" => time() + 60*60*24 // токен живёт 24 часа
        ];
        return JWTLib::encode($payload, self::$key, "HS256");
    }

    public static function decode($token) {
        return JWTLib::decode($token, new Key(self::$key, "HS256"));
    }
}
?>