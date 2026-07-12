<?php
session_start();

require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: dashboard.php");
    exit();
}

require_once '../includes/header.php';

$db = getDB();

$stmt = $db->prepare("
SELECT
id,
name,
phone,
address,
role,
status,
email,
last_login,
created_at
FROM users
ORDER BY id DESC
");

$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">

<div class="row">

<?php include '../includes/sidebar.php'; ?>

<div class="col-md-9 col-lg-10 p-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>Manage Users</h2>

<button
class="btn btn-primary"
data-bs-toggle="modal"
data-bs-target="#addUserModal">

<i class="fas fa-user-plus"></i>

Add New User

</button>

</div>

<div class="card">

<div class="card-body">

<table
class="table table-hover"
id="usersTable">

<thead class="table-light">

<tr>

<th>ID</th>

<th>Name</th>

<th>Email</th>

<th>Phone</th>

<th>Role</th>

<th>Status</th>

<th>Last Login</th>

<th>Joined</th>

<th>Actions</th>

</tr>

</thead>

<tbody>
    <?php if(count($users)>0): ?>

<?php foreach($users as $user): ?>

<tr>

<td><?= $user['id']; ?></td>

<td>
    <strong><?= htmlspecialchars($user['name']); ?></strong>
</td>

<td>
    <?= htmlspecialchars($user['email']); ?>
</td>

<td>
    <?= htmlspecialchars($user['phone']); ?>
</td>

<td>
<?php
$color = "primary";

if($user['role']=="admin"){
    $color="danger";
}
elseif($user['role']=="manager"){
    $color="warning";
}
elseif($user['role']=="customer"){
    $color="info";
}
?>

<span class="badge bg-<?= $color; ?>">
<?= ucfirst($user['role']); ?>
</span>

</td>

<td>

<?php if($user['status']=="active"){ ?>

<span class="badge bg-success">
Active
</span>

<?php }else{ ?>

<span class="badge bg-secondary">
Inactive
</span>

<?php } ?>

</td>

<td>

<?= !empty($user['last_login']) ? $user['last_login'] : 'Never'; ?>

</td>

<td>

<?= date("d M, Y",strtotime($user['created_at'])); ?>

</td>

<td>

<a href="edit_user.php?id=<?= $user['id']; ?>"
class="btn btn-warning btn-sm">

<i class="fas fa-edit"></i>

Edit

</a>

<a href="delete_user.php?id=<?= $user['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this user?')">

<i class="fas fa-trash"></i>

Delete

</a>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="9" class="text-center">

No Users Found

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>
<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <form action="add_user.php" method="POST">

                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-plus"></i> Add New User
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text"
                                   name="phone"
                                   class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role</label>

                            <select name="role" class="form-select">
                                <option value="admin">Admin</option>
                                <option value="manager">Manager</option>
                                <option value="customer">Customer</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Status</label>

                            <select name="status" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <label class="form-label">Address</label>

                            <textarea name="address"
                                      class="form-control"
                                      rows="3"></textarea>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit"
                            name="add_user"
                            class="btn btn-primary">

                        <i class="fas fa-save"></i>
                        Save User

                    </button>

                </div>

            </form>

        </div>
    </div>
</div>

</div>
</div>
</div>

<?php require_once '../includes/footer.php'; ?>

<script>
$(document).ready(function () {
    $('#usersTable').DataTable();
});
</script>