<?php

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$db = getDB();

/*=====================================
ADD CATEGORY
=====================================*/

if (isset($_POST['add_category'])) {

    $name = trim($_POST['name']);

    if ($name != "") {

        $check = $db->prepare("
            SELECT id
            FROM categories
            WHERE name = ?
        ");

        $check->execute([$name]);

        if ($check->rowCount() == 0) {

            $insert = $db->prepare("
                INSERT INTO categories(name)
                VALUES(?)
            ");

            $insert->execute([$name]);

            header("Location: categories.php?success=added");
            exit();

        } else {

            $error = "Category already exists.";

        }

    } else {

        $error = "Category name is required.";

    }
}

/*=====================================
DELETE CATEGORY
=====================================*/

if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $delete = $db->prepare("
        DELETE FROM categories
        WHERE id = ?
    ");

    $delete->execute([$id]);

    header("Location: categories.php?success=deleted");
    exit();
}

/*=====================================
EDIT CATEGORY
=====================================*/

if (isset($_POST['update_category'])) {

    $id   = (int)$_POST['id'];
    $name = trim($_POST['name']);

    if ($name != "") {

        $update = $db->prepare("
            UPDATE categories
            SET name = ?
            WHERE id = ?
        ");

        $update->execute([$name, $id]);

        header("Location: categories.php?success=updated");
        exit();
    }
}

/*=====================================
GET ALL CATEGORIES
=====================================*/

$stmt = $db->query("
    SELECT *
    FROM categories
    ORDER BY id DESC
");

$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Categories</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body class="bg-light">

<div class="container-fluid">

<div class="row">

<?php include '../includes/sidebar.php'; ?>

<div class="col-md-9 col-lg-10 p-4">

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold">

            <i class="fas fa-list"></i>

            Manage Categories

        </h2>

        <p class="text-muted">

            Add, Edit and Delete Categories

        </p>

    </div>

</div>

<?php if(isset($_GET['success'])): ?>

<div class="alert alert-success">

<?php

if($_GET['success']=="added"){

    echo "Category Added Successfully.";

}

elseif($_GET['success']=="updated"){

    echo "Category Updated Successfully.";

}

elseif($_GET['success']=="deleted"){

    echo "Category Deleted Successfully.";

}

?>

</div>

<?php endif; ?>

<?php if(isset($error)): ?>

<div class="alert alert-danger">

<?= $error; ?>

</div>

<?php endif; ?>

<div class="card shadow-sm mb-4">

<div class="card-header bg-primary text-white">

    <h5 class="mb-0">

        Add New Category

    </h5>

</div>

<div class="card-body">

<form method="POST">

<div class="row">

<div class="col-md-10">

<input
type="text"
name="name"
class="form-control"
placeholder="Enter Category Name"
required>

</div>

<div class="col-md-2">

<button
type="submit"
name="add_category"
class="btn btn-success w-100">

<i class="fas fa-plus"></i>

Add

</button>

</div>

</div>

</form>

</div>

</div>
<div class="card shadow-sm">

    <div class="card-header bg-dark text-white">

        <h5 class="mb-0">

            Categories List

        </h5>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>ID</th>

                        <th>Category Name</th>

                        <th width="180">Actions</th>

                    </tr>

                </thead>

                <tbody>

                <?php if(count($categories)>0): ?>

                    <?php foreach($categories as $category): ?>

                    <tr>

                        <td>

                            <?= $category['id']; ?>

                        </td>

                        <td>

                            <?= htmlspecialchars($category['name']); ?>

                        </td>

                        <td>

                            <!-- Edit Button -->

                            <button
                                class="btn btn-warning btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#edit<?= $category['id']; ?>">

                                <i class="fas fa-edit"></i>

                                Edit

                            </button>

                            <!-- Delete -->

                            <a
                                href="categories.php?delete=<?= $category['id']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Delete this category?')">

                                <i class="fas fa-trash"></i>

                                Delete

                            </a>

                        </td>

                    </tr>

                    <!-- Edit Modal -->

                    <div
                        class="modal fade"
                        id="edit<?= $category['id']; ?>"
                        tabindex="-1">

                        <div class="modal-dialog">

                            <div class="modal-content">

                                <form method="POST">

                                    <div class="modal-header">

                                        <h5 class="modal-title">

                                            Edit Category

                                        </h5>

                                        <button
                                            type="button"
                                            class="btn-close"
                                            data-bs-dismiss="modal"></button>

                                    </div>

                                    <div class="modal-body">

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= $category['id']; ?>">

                                        <input
                                            type="text"
                                            name="name"
                                            class="form-control"
                                            value="<?= htmlspecialchars($category['name']); ?>"
                                            required>

                                    </div>

                                    <div class="modal-footer">

                                        <button
                                            type="submit"
                                            name="update_category"
                                            class="btn btn-primary">

                                            Update

                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="3" class="text-center">

                            No Categories Found

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>