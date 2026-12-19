<?php
require_once __DIR__ . "/../html/database.php";

$users = [
    [
        "id" => 1,
        "name" => "Admin",
        "email" => "admin@gmail.com",
        "phone_number" => "081200000001",
        "password" => "admin123",
        "role" => "admin"
    ],
    [
        "id" => 2,
        "name" => "Budi",
        "email" => "budi@gmail.com",
        "phone_number" => "081200000002",
        "password" => "member123",
        "role" => "member"
    ]
];

$success = true;

foreach ($users as $user) {
    $hash = password_hash($user["password"], PASSWORD_DEFAULT);

    $res = query("INSERT IGNORE INTO users (user_id, name, email, phone_number, password, role)
        VALUES ({$user['id']}, '{$user['name']}', '{$user['email']}', '{$user['phone_number']}', '$hash', '{$user['role']}')");

    if (!$res) {
        $success = false;
    }
}

if ($success) {
    echo "Seeding success";
} else {
    echo "Seeding failed";
}