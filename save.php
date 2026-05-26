<?php
$name = $_POST["name"] ?? "";
$password = $_POST["password"] ?? "";

if (!$name || !$password) {
    echo "Missing data";
    exit;
}

$line = $name . " : " . $password . "\n";

file_put_contents("passwords.txt", $line, FILE_APPEND);

echo "Password saved successfully";
?>
