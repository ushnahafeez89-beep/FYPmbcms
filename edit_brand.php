<?php
require_once '../config/database.php';

$db = getDB();

// Brand ID check
if (!isset($_GET['id'])) {
    header("Location: brands.php");
    exit;
}

$id = $_GET['id'];

// Brand data fetch
$stmt = $db->prepare("SELECT * FROM brands WHERE id = ?");
$stmt->execute([$id]);
$brand = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$brand) {
    die("Brand not found.");
}

// Update
if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    $logo = $brand['logo'];

    // New Logo Upload
    if (!empty($_FILES['logo']['name'])) {

        $uploadDir = "../uploads/brands/";

        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . "_" . $_FILES['logo']['name'];
        $target = $uploadDir . $fileName;

        $ext = strtolower(pathinfo($target, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($ext, $allowed)) {

            if (move_uploaded_file($_FILES['logo']['tmp_name'], $target)) {

                // Delete old logo
                if (!empty($brand['logo']) && file_exists("../" . $brand['logo'])) {
                    unlink("../" . $brand['logo']);
                }

                $logo = "uploads/brands/" . $fileName;
            }
        }
    }

    $update = $db->prepare("
        UPDATE brands
        SET
            name = ?,
            description = ?,
            logo = ?,
            status = ?
        WHERE id = ?
    ");

    $update->execute([
        $name,
        $description,
        $logo,
        $status,
        $id
    ]);

    header("Location: brands.php?updated=1");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Brand</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card">

<div class="card-header bg-warning">

<h4>Edit Brand</h4>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Brand Name</label>

<input
type="text"
name="name"
class="form-control"
value="<?= htmlspecialchars($brand['name']) ?>"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"
rows="4"><?= htmlspecialchars($brand['description']) ?></textarea>

</div>

<div class="mb-3">

<label>Current Logo</label><br>

<?php if (!empty($brand['logo'])) { ?>

<img
src="../<?= $brand['logo']; ?>"
width="120">

<?php } ?>

</div>

<div class="mb-3">

<label>Change Logo</label>

<input
type="file"
name="logo"
class="form-control">

</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-control">

<option value="active"
<?= $brand['status']=="active" ? "selected":"" ?>>
Active
</option>

<option value="inactive"
<?= $brand['status']=="inactive" ? "selected":"" ?>>
Inactive
</option>

</select>

</div>

<button class="btn btn-success">

Update Brand

</button>

<a href="brands.php" class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</body>

</html>