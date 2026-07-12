<?php
require_once '../config/database.php';

$db = getDB();

// Check ID
if (!isset($_GET['id'])) {
    header("Location: brands.php");
    exit;
}

$id = $_GET['id'];

// Get Brand
$stmt = $db->prepare("SELECT * FROM brands WHERE id = ?");
$stmt->execute([$id]);
$brand = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$brand) {
    die("Brand not found.");
}

// Delete Logo
if (!empty($brand['logo'])) {

    $logoPath = "../" . $brand['logo'];

    if (file_exists($logoPath)) {
        unlink($logoPath);
    }

}

// Delete Record
$delete = $db->prepare("DELETE FROM brands WHERE id = ?");
$delete->execute([$id]);

header("Location: brands.php?deleted=1");
exit;
?>