<?php
session_start();

require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

$db = getDB();

if (!isset($_GET['id'])) {
    header("Location: users.php");
    exit();
}

$id = (int)$_GET['id'];

// Get User
$stmt = $db->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

// Update User
if (isset($_POST['update_user'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $role = $_POST['role'];
    $status = $_POST['status'];

    if (!empty($_POST['password'])) {

        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $db->prepare("
        UPDATE users SET
        name=?,
        email=?,
        phone=?,
        address=?,
        role=?,
        status=?,
        password=?,
        updated_at=NOW()
        WHERE id=?
        ");

        $stmt->execute([
            $name,
            $email,
            $phone,
            $address,
            $role,
            $status,
            $password,
            $id
        ]);

    } else {

        $stmt = $db->prepare("
        UPDATE users SET
        name=?,
        email=?,
        phone=?,
        address=?,
        role=?,
        status=?,
        updated_at=NOW()
        WHERE id=?
        ");

        $stmt->execute([
            $name,
            $email,
            $phone,
            $address,
            $role,
            $status,
            $id
        ]);
    }

    header("Location: users.php");
    exit();
}
?>

<div class="container-fluid">
<div class="row">

<?php include '../includes/sidebar.php'; ?>

<div class="col-md-9 col-lg-10 p-4">

<div class="card">

<div class="card-header bg-primary text-white">
<h4>Edit User</h4>
</div>

<div class="card-body">

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control"
value="<?= htmlspecialchars($user['name']) ?>" required>
</div>

<div class="col-md-6 mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control"
value="<?= htmlspecialchars($user['email']) ?>" required>
</div>

<div class="col-md-6 mb-3">
<label>Phone</label>
<input type="text" name="phone" class="form-control"
value="<?= htmlspecialchars($user['phone']) ?>">
</div>

<div class="col-md-6 mb-3">
<label>Role</label>

<select name="role" class="form-select">

<option value="admin" <?= $user['role']=="admin"?"selected":"" ?>>Admin</option>

<option value="manager" <?= $user['role']=="manager"?"selected":"" ?>>Manager</option>

<option value="customer" <?= $user['role']=="customer"?"selected":"" ?>>Customer</option>

</select>

</div>

<div class="col-md-6 mb-3">
<label>Status</label>

<select name="status" class="form-select">

<option value="active" <?= $user['status']=="active"?"selected":"" ?>>Active</option>

<option value="inactive" <?= $user['status']=="inactive"?"selected":"" ?>>Inactive</option>

</select>

</div>

<div class="col-md-6 mb-3">
<label>New Password (Optional)</label>

<input type="password"
name="password"
class="form-control"
placeholder="Leave blank to keep current password">

</div>

<div class="col-12 mb-3">
<label>Address</label>

<textarea
name="address"
class="form-control"
rows="3"><?= htmlspecialchars($user['address']) ?></textarea>

</div>

</div>

<button type="submit"
name="update_user"
class="btn btn-success">

<i class="fas fa-save"></i>

Update User

</button>

<a href="users.php" class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</div>

</div>

<?php require_once '../includes/footer.php'; ?>