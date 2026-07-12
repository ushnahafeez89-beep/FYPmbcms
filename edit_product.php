<?php
require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$db = getDB();

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: products.php");
    exit;
}

$id = (int)$_GET['id'];

/* ==========================
   GET PRODUCT
========================== */

$stmt = $db->prepare("
SELECT *
FROM products
WHERE id=?
LIMIT 1
");

$stmt->execute([$id]);

$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    die("Product not found.");
}

/* ==========================
   UPDATE PRODUCT
========================== */

if (isset($_POST['update_product'])) {

    $name = trim($_POST['name']);

    $slug = strtolower($name);
    $slug = preg_replace('/[^A-Za-z0-9]+/', '-', $slug);
    $slug = trim($slug, '-');

    $brand_id = (int)$_POST['brand_id'];
    $category_id = (int)$_POST['category_id'];

    $description = trim($_POST['description']);

    $price = $_POST['price'];

    $discount_price = !empty($_POST['discount_price'])
        ? $_POST['discount_price']
        : NULL;

    $stock = $_POST['stock'];

    $sku = !empty($_POST['sku'])
        ? $_POST['sku']
        : NULL;

    $size = !empty($_POST['size'])
        ? $_POST['size']
        : NULL;

    $color = !empty($_POST['color'])
        ? $_POST['color']
        : NULL;

    $status = $_POST['status'];

    $featured = isset($_POST['featured']) ? 1 : 0;

    /* IMAGE */

    $images = $product['images'];

    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] == 0 &&
        !empty($_FILES['image']['name'])
    ) {

        if (!is_dir("../uploads")) {
            mkdir("../uploads",0777,true);
        }

        $filename = time() . "_" .
            basename($_FILES['image']['name']);

        move_uploaded_file(
            $_FILES['image']['tmp_name'],
            "../uploads/".$filename
        );

        $images = json_encode([$filename]);
    }

    $sql = "
    UPDATE products
    SET

    brand_id=?,
    category_id=?,
    name=?,
    slug=?,
    description=?,
    price=?,
    discount_price=?,
    stock=?,
    sku=?,
    images=?,
    size=?,
    color=?,
    status=?,
    featured=?

    WHERE id=?
    ";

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
        $featured,
        $id

    ]);

    header("Location: products.php");
    exit;
}

/* ==========================
   LOAD BRANDS & CATEGORIES
========================== */

$brands = $db->query("
SELECT *
FROM brands
ORDER BY name ASC
")->fetchAll(PDO::FETCH_ASSOC);

$categories = $db->query("
SELECT *
FROM categories
ORDER BY name ASC
")->fetchAll(PDO::FETCH_ASSOC);

?>
<div class="container-fluid">

    <div class="row">

        <?php include '../includes/sidebar.php'; ?>

        <div class="col-md-9 col-lg-10 p-4">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h4>Edit Product</h4>

                </div>

                <div class="card-body">

                    <form method="POST" enctype="multipart/form-data">

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Product Name
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control"
                                    value="<?= htmlspecialchars($product['name']); ?>"
                                    required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Brand
                                </label>

                                <select
                                    name="brand_id"
                                    class="form-select"
                                    required>

                                    <?php foreach($brands as $brand): ?>

                                    <option
                                        value="<?= $brand['id']; ?>"
                                        <?= ($product['brand_id']==$brand['id']) ? 'selected' : ''; ?>>

                                        <?= htmlspecialchars($brand['name']); ?>

                                    </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Category
                                </label>

                                <select
                                    name="category_id"
                                    class="form-select"
                                    required>

                                    <?php foreach($categories as $category): ?>

                                    <option
                                        value="<?= $category['id']; ?>"
                                        <?= ($product['category_id']==$category['id']) ? 'selected' : ''; ?>>

                                        <?= htmlspecialchars($category['name']); ?>

                                    </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <div class="col-md-3 mb-3">

                                <label class="form-label">
                                    Price
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    name="price"
                                    class="form-control"
                                    value="<?= $product['price']; ?>"
                                    required>

                            </div>

                            <div class="col-md-3 mb-3">

                                <label class="form-label">
                                    Discount Price
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    name="discount_price"
                                    class="form-control"
                                    value="<?= $product['discount_price']; ?>">

                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Stock
                                </label>

                                <input
                                    type="number"
                                    name="stock"
                                    class="form-control"
                                    value="<?= $product['stock']; ?>">

                            </div>

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    SKU
                                </label>

                                <input
                                    type="text"
                                    name="sku"
                                    class="form-control"
                                    value="<?= htmlspecialchars($product['sku']); ?>">

                            </div>

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Size
                                </label>

                                <input
                                    type="text"
                                    name="size"
                                    class="form-control"
                                    value="<?= htmlspecialchars($product['size']); ?>">
                            </div>

                        </div>
                                                <div class="row">

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Color
                                </label>

                                <input
                                    type="text"
                                    name="color"
                                    class="form-control"
                                    value="<?= htmlspecialchars($product['color']); ?>">

                            </div>

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Status
                                </label>

                                <select
                                    name="status"
                                    class="form-select">

                                    <option value="active"
                                        <?= ($product['status']=='active') ? 'selected' : ''; ?>>
                                        Active
                                    </option>

                                    <option value="inactive"
                                        <?= ($product['status']=='inactive') ? 'selected' : ''; ?>>
                                        Inactive
                                    </option>

                                    <option value="out_of_stock"
                                        <?= ($product['status']=='out_of_stock') ? 'selected' : ''; ?>>
                                        Out Of Stock
                                    </option>

                                </select>

                            </div>

                            <div class="col-md-4 mb-3 d-flex align-items-end">

                                <div class="form-check">

                                    <input
                                        type="checkbox"
                                        class="form-check-input"
                                        id="featured"
                                        name="featured"
                                        value="1"
                                        <?= ($product['featured']==1) ? 'checked' : ''; ?>>

                                    <label
                                        class="form-check-label"
                                        for="featured">

                                        Featured Product

                                    </label>

                                </div>

                            </div>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Description
                            </label>

                            <textarea
                                name="description"
                                rows="5"
                                class="form-control"><?= htmlspecialchars($product['description']); ?></textarea>

                        </div>

                        <?php

                        $currentImage = "";

                        if(!empty($product['images'])){

                            $imgs = json_decode($product['images'], true);

                            if(is_array($imgs) && count($imgs)>0){

                                $currentImage = "../uploads/".$imgs[0];

                            }

                        }

                        ?>

                        <?php if($currentImage!=""): ?>

                        <div class="mb-3">

                            <label class="form-label">
                                Current Image
                            </label>

                            <br>

                            <img
                                src="<?= $currentImage; ?>"
                                width="150"
                                class="img-thumbnail">

                        </div>

                        <?php endif; ?>

                        <div class="mb-3">

                            <label class="form-label">
                                Change Image
                            </label>

                            <input
                                type="file"
                                name="image"
                                class="form-control"
                                accept="image/*">

                        </div>

                        <div class="text-end">

                            <a href="products.php"
                               class="btn btn-secondary">

                                Cancel

                            </a>

                            <button
                                type="submit"
                                name="update_product"
                                class="btn btn-primary">

                                <i class="fas fa-save"></i>

                                Update Product

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
<?php require_once '../includes/footer.php'; ?>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // Image Preview
    const imageInput = document.querySelector('input[name="image"]');

    if (imageInput) {

        imageInput.addEventListener("change", function (e) {

            if (!e.target.files.length) return;

            const reader = new FileReader();

            reader.onload = function (event) {

                let oldImg = document.getElementById("previewImage");

                if (!oldImg) {

                    oldImg = document.createElement("img");
                    oldImg.id = "previewImage";
                    oldImg.width = 150;
                    oldImg.className = "img-thumbnail mt-2";

                    imageInput.parentNode.appendChild(oldImg);
                }

                oldImg.src = event.target.result;
            };

            reader.readAsDataURL(e.target.files[0]);

        });

    }

});
</script>

</body>
</html>