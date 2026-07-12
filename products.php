<?php
// admin/products.php

require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$db = getDB();

/* ============================
   ADD PRODUCT
============================ */

if (isset($_POST['add_product'])) {

    $name            = trim($_POST['name']);
    $slug            = strtolower(trim($name));
    $slug            = preg_replace('/[^A-Za-z0-9-]+/', '-', $slug);

    $brand_id        = (int)$_POST['brand_id'];
    $category_id     = (int)$_POST['category_id'];

    $description     = trim($_POST['description']);

    $price           = $_POST['price'];
    $discount_price  = !empty($_POST['discount_price']) ? $_POST['discount_price'] : NULL;

    $stock           = $_POST['stock'];

    $sku             = !empty($_POST['sku']) ? $_POST['sku'] : NULL;
    $size            = !empty($_POST['size']) ? $_POST['size'] : NULL;
    $color           = !empty($_POST['color']) ? $_POST['color'] : NULL;

    $status          = $_POST['status'];
    $featured        = isset($_POST['featured']) ? 1 : 0;

    /* IMAGE */

   $images = '["' . $filename . '"]';

    if (!empty($_FILES['image']['name'])) {

        if (!is_dir("../uploads")) {
            mkdir("../uploads", 0777, true);
        }

        $filename = time() . "_" . basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../uploads/" . $filename
        );

       $images = '["'.$filename.'"]';
    }
   

    $sql = "INSERT INTO products
    (
        brand_id,
        category_id,
        name,
        slug,
        description,
        price,
        discount_price,
        stock,
        sku,
        images,
        size,
        color,
        status,
        featured,
        created_at
    )

    VALUES
    (
        ?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW()
    )";

    $stmt = $db->prepare($sql);

    $stmt->execute([
        $brand_id,
        $category_id,
        $name,
        $slug,
        $description,
        $price,
        $discount_price,
        $stock,
        $sku,
        $images,
        $size,
        $color,
        $status,
        $featured
    ]);

    header("Location: products.php");
    exit;
}

/* ============================
   DELETE PRODUCT
============================ */

if (isset($_GET['delete'])) {

    $id = (int)$_GET['delete'];

    $stmt = $db->prepare("DELETE FROM products WHERE id=?");
    $stmt->execute([$id]);

    header("Location: products.php");
    exit;
}

/* ============================
   BRANDS
============================ */

$brands = $db->query("
SELECT *
FROM brands
ORDER BY name ASC
")->fetchAll(PDO::FETCH_ASSOC);

/* ============================
   CATEGORIES
============================ */

$categories = $db->query("
SELECT *
FROM categories
ORDER BY name ASC
")->fetchAll(PDO::FETCH_ASSOC);

/* ============================
   PRODUCTS
============================ */

$products = $db->query("
SELECT
p.*,
b.name AS brand_name,
c.name AS category_name

FROM products p

LEFT JOIN brands b
ON p.brand_id=b.id

LEFT JOIN categories c
ON p.category_id=c.id

ORDER BY p.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

?>
<div class="container-fluid">

    <div class="row">

        <?php include '../includes/sidebar.php'; ?>

        <div class="col-md-9 col-lg-10 p-4">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h2>Manage Products</h2>

                <button class="btn btn-primary"
                        data-bs-toggle="modal"
                        data-bs-target="#addProductModal">

                    <i class="fas fa-plus"></i> Add New Product

                </button>

            </div>

            <div class="card shadow">

                <div class="card-body">

                    <table id="productsTable"
                           class="table table-bordered table-hover">

                        <thead class="table-dark">

                        <tr>

                            <th>Image</th>
                            <th>Name</th>
                            <th>Brand</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Discount</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Action</th>

                        </tr>

                        </thead>

                        <tbody>

                        <?php if(count($products)>0): ?>

                        <?php foreach($products as $product): ?>

                        <?php

                        $image = "../assets/images/placeholder.jpg";

                        if(!empty($product['images']))
                        {
                            $imgs = json_decode($product['images'], true);

                            if(is_array($imgs) && count($imgs)>0)
                            {
                                $image = "../uploads/".$imgs[0];
                            }
                        }

                        ?>

                        <tr>

                            <td>

                                <img src="<?= $image; ?>"
                                     width="60"
                                     height="60"
                                     style="object-fit:cover;border-radius:5px;">

                            </td>

                            <td>

                                <?= htmlspecialchars($product['name']); ?>

                            </td>

                            <td>

                                <?= htmlspecialchars($product['brand_name']); ?>

                            </td>

                            <td>

                                <?= htmlspecialchars($product['category_name']); ?>

                            </td>

                            <td>

                                Rs.
                                <?= number_format($product['price'],2); ?>

                            </td>

                            <td>

                                <?php

                                if($product['discount_price']!=NULL)
                                {
                                    echo "Rs. ".number_format($product['discount_price'],2);
                                }
                                else
                                {
                                    echo "-";
                                }

                                ?>

                            </td>

                            <td>

                                <?= $product['stock']; ?>

                            </td>

                            <td>

                                <?php

                                if($product['status']=="active")
                                {
                                    echo '<span class="badge bg-success">Active</span>';
                                }
                                elseif($product['status']=="inactive")
                                {
                                    echo '<span class="badge bg-secondary">Inactive</span>';
                                }
                                else
                                {
                                    echo '<span class="badge bg-danger">Out of Stock</span>';
                                }

                                ?>

                            </td>

                            <td>

                                <a href="edit_product.php?id=<?= $product['id']; ?>"
                                   class="btn btn-warning btn-sm">

                                    Edit

                                </a>

                                <a href="products.php?delete=<?= $product['id']; ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this product?')">

                                    Delete

                                </a>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                        <?php else: ?>

                        <tr>

                            <td colspan="9" class="text-center">

                                No Products Found

                            </td>

                        </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>
            <!-- ==========================
     ADD PRODUCT MODAL
========================== -->

<div class="modal fade" id="addProductModal" tabindex="-1">

    <div class="modal-dialog modal-xl">

        <div class="modal-content">

            <form method="POST" enctype="multipart/form-data">

                <div class="modal-header">

                    <h5 class="modal-title">Add Product</h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>

                </div>

                <div class="modal-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label>Product Name</label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Brand</label>

                            <select name="brand_id"
                                    class="form-select"
                                    required>

                                <option value="">Select Brand</option>

                                <?php foreach($brands as $brand): ?>

                                <option value="<?= $brand['id']; ?>">

                                    <?= htmlspecialchars($brand['name']); ?>

                                </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label>Category</label>

                            <select name="category_id"
                                    class="form-select"
                                    required>

                                <option value="">Select Category</option>

                                <?php foreach($categories as $category): ?>

                                <option value="<?= $category['id']; ?>">

                                    <?= htmlspecialchars($category['name']); ?>

                                </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Price</label>

                            <input type="number"
                                   step="0.01"
                                   name="price"
                                   class="form-control"
                                   required>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-4 mb-3">

                            <label>Discount Price</label>

                            <input type="number"
                                   step="0.01"
                                   name="discount_price"
                                   class="form-control">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label>Stock</label>

                            <input type="number"
                                   name="stock"
                                   class="form-control"
                                   value="0">

                        </div>

                        <div class="col-md-4 mb-3">

                            <label>SKU</label>

                            <input type="text"
                                   name="sku"
                                   class="form-control">

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label>Size</label>

                            <input type="text"
                                   name="size"
                                   class="form-control"
                                   placeholder="S,M,L,XL">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Color</label>

                            <input type="text"
                                   name="color"
                                   class="form-control"
                                   placeholder="Black, White">

                        </div>

                    </div>

                    <div class="mb-3">

                        <label>Description</label>

                        <textarea name="description"
                                  rows="4"
                                  class="form-control"></textarea>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label>Status</label>

                            <select name="status"
                                    class="form-select">

                                <option value="active">

                                    Active

                                </option>

                                <option value="inactive">

                                    Inactive

                                </option>

                                <option value="out_of_stock">

                                    Out Of Stock

                                </option>

                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label>Product Image</label>

                            <input type="file"
                                   name="image"
                                   class="form-control"
                                   accept="image/*">

                        </div>

                    </div>

                    <div class="form-check">

                        <input type="checkbox"
                               class="form-check-input"
                               id="featured"
                               name="featured"
                               value="1">

                        <label class="form-check-label"
                               for="featured">

                            Featured Product

                        </label>

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal">

                        Cancel

                    </button>

                    <button type="submit"
                            name="add_product"
                            class="btn btn-primary">

                        <i class="fas fa-save"></i>

                        Save Product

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

    if ($.fn.DataTable) {

        $('#productsTable').DataTable({
            responsive: true,
            pageLength: 10,
            ordering: true,
            searching: true,
            info: true,
            autoWidth: false,
            destroy: true
        });

    }

});
</script>

</body>
</html>