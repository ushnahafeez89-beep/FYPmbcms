<?php
// admin/brands.php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$db = getDB();

// Fetch all brands
$stmt = $db->query("SELECT * FROM brands ORDER BY created_at DESC");
$brands = $stmt->fetchAll();
?>

<div class="container-fluid">
    <div class="row">
        <?php include '../includes/sidebar.php'; ?>

        <div class="col-md-9 col-lg-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Manage Brands</h2>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBrandModal">
                    <i class="fas fa-plus"></i> Add New Brand
                </button>
            </div>

            <div class="card">
                <div class="card-body">
                    <table class="table table-hover" id="brandsTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Brand Logo</th>
                                <th>Brand Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>

<?php foreach($brands as $brand): ?>

<tr>

    <td><?= $brand['id']; ?></td>

    <td>

        <?php if(!empty($brand['logo'])): ?>

            <img src="../<?= $brand['logo']; ?>"
                 width="60"
                 height="60"
                 style="object-fit:cover;border-radius:5px;">

        <?php else: ?>

            <span class="text-muted">No Image</span>

        <?php endif; ?>

    </td>

    <td><?= htmlspecialchars($brand['name']); ?></td>

    <td><?= htmlspecialchars($brand['description']); ?></td>

    <td>

        <?php if($brand['status']=="active"): ?>

            <span class="badge bg-success">Active</span>

        <?php else: ?>

            <span class="badge bg-secondary">Inactive</span>

        <?php endif; ?>

    </td>

    <td>

        <!-- EDIT BUTTON -->

     <a href="edit_brand.php?id=<?= $brand['id']; ?>" class="btn btn-sm btn-warning">
    <i class="fas fa-edit"></i> Edit
</a>


        <!-- DELETE BUTTON -->

        <a href="delete_brand.php?id=<?= $brand['id']; ?>"
   class="btn btn-sm btn-danger"
   onclick="return confirm('Are you sure you want to delete this brand?');">
   <i class="fas fa-trash"></i> Delete
</a>
    </td>

</tr>



<!-- ==========================
        EDIT MODAL
=========================== -->

<div class="modal fade"
     id="edit<?= $brand['id']; ?>">

<div class="modal-dialog">

<div class="modal-content">

<form method="POST"
      enctype="multipart/form-data">

<div class="modal-header">

<h5>Edit Brand</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>

<div class="modal-body">

<input
type="hidden"
name="id"
value="<?= $brand['id']; ?>">

<input
type="hidden"
name="old_logo"
value="<?= $brand['logo']; ?>">


<div class="mb-3">

<label>Brand Name</label>

<input
type="text"
name="name"
class="form-control"
value="<?= htmlspecialchars($brand['name']); ?>"
required>

</div>


<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"><?= htmlspecialchars($brand['description']); ?></textarea>

</div>


<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-control">

<option
value="active"
<?= $brand['status']=="active"?"selected":""; ?>>

Active

</option>

<option
value="inactive"
<?= $brand['status']=="inactive"?"selected":""; ?>>

Inactive

</option>

</select>

</div>


<div class="mb-3">

<label>Logo</label>

<input
type="file"
name="logo"
class="form-control">

</div>

</div>

<div class="modal-footer">

<button
type="submit"
name="update_brand"
class="btn btn-success">

Update Brand

</button>

</div>

</form>

</div>

</div>

</div>

<?php endforeach; ?>

</tbody>
                        
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Add Brand Modal -->
<div class="modal fade" id="addBrandModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="add_brand.php" method="POST" enctype="multipart/form-data">

                <div class="modal-header">
                    <h5 class="modal-title">Add New Brand</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-3">
                        <label>Brand Name</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               required>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <textarea
                            name="description"
                            class="form-control"
                            rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label>Brand Logo</label>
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

                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>

                        </select>
                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button
                        type="submit"
                        name="add_brand"
                        class="btn btn-primary">

                        <i class="fas fa-save"></i>
                        Save Brand

                    </button>

                </div>

            </form>

        </div>
    </div>
</div>


<?php require_once '../includes/footer.php'; ?>

<script>
$(document).ready(function() {
    $('#brandsTable').DataTable();
});
</script>