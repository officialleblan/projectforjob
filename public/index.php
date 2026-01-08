<?php
header('Content-Type: application/json');
require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/../config/db.php";
var_dump(DB::getConnection());
exit;
?>