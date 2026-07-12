<?php
require_once '../config/database.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    $logo = "";

    // Upload Folder
    $uploadDir = "../uploads/brands/";

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Upload Image
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {

        $fileName = time() . "_" . basename($_FILES['logo']['name']);
        $targetFile = $uploadDir . $fileName;

        $imageType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

        $allowed = ['jpg','jpeg','png','gif','webp'];

        if(in_array($imageType,$allowed)){

            if(move_uploaded_file($_FILES['logo']['tmp_name'],$targetFile)){

                // Database me relative path save hoga
                $logo = "uploads/brands/".$fileName;

            }

        }

    }

    $stmt = $db->prepare("
        INSERT INTO brands(name,description,logo,status)
        VALUES(?,?,?,?)
    ");

    $stmt->execute([
        $name,
        $description,
        $logo,
        $status
    ]);

    header("Location: brands.php?success=added");
    exit;

}

header("Location: brands.php");
exit;
?>