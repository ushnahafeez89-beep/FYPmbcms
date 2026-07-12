<?php
require_once '../config/database.php';

$db = getDB();

if(isset($_POST['add_user']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $role = $_POST['role'];
    $status = $_POST['status'];

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users
    (name,email,phone,address,role,password,status,created_at,updated_at)
    VALUES
    (?,?,?,?,?,?,?,NOW(),NOW())";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        $name,
        $email,
        $phone,
        $address,
        $role,
        $password,
        $status
    ]);

    header("Location: users.php");
    exit;
}
?>