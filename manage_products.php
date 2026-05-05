<?php
session_start();
require 'db.php';

// ✅ Only logged-in admin can see this page
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

// ✅ Handle Add Product
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category_id = $_POST['category_id'];

    // ✅ Handle image upload
    $image = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "images/"; // 👈 use your actual folder name
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $image = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $image;
        move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath);
    }

    $stmt = $conn->prepare("INSERT INTO Productmst (name, description, price, stock, category_id, image_url) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdiss", $name, $description, $price, $stock, $category_id, $image);
    $stmt->execute();
}

// ✅ Handle Edit Product
if (isset($_POST['edit_product'])) {
    $id = $_POST['product_id'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    $stmt = $conn->prepare("UPDATE Productmst SET price = ?, stock = ? WHERE product_id = ?");
    $stmt->bind_param("dii", $price, $stock, $id);
    $stmt->execute();
    header("Location: manage_products.php");
    exit();
}

// ✅ Handle Delete Product
if (isset($_POST['delete_product'])) {
    $id = $_POST['product_id'];

    $stmt = $conn->prepare("DELETE FROM Productmst WHERE product_id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: manage_products.php");
    exit();
}

// ✅ Fetch products
$sql = "SELECT p.product_id, p.name, p.description, p.price, p.stock, p.image_url, c.category_name
        FROM Productmst p
        JOIN Categorymst c ON p.category_id = c.category_id
        ORDER BY p.product_id ASC";
$result = $conn->query($sql);

// ✅ Fetch categories for dropdown
$catResult = $conn->query("SELECT category_id, category_name FROM Categorymst");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow p-4">
        <h2 class="mb-4">📦 Manage Products</h2>

        <!-- ✅ Add Product Form -->
        <h4>Add New Product</h4>
        <form method="POST" enctype="multipart/form-data" class="row g-3 mb-4">
            <div class="col-md-3">
                <input type="text" name="name" class="form-control" placeholder="Product Name" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="description" class="form-control" placeholder="Description" required>
            </div>
            <div class="col-md-2">
                <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="stock" class="form-control" placeholder="Stock" required>
            </div>
            <div class="col-md-2">
                <select name="category_id" class="form-select" required>
                    <option value="">Select Category</option>
                    <?php while ($cat = $catResult->fetch_assoc()): ?>
                        <option value="<?php echo $cat['category_id']; ?>">
                            <?php echo $cat['category_name']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <!-- 🔹 Image Upload -->
            <div class="col-md-3">
                <input type="file" name="image" class="form-control" accept="image/*" required>
            </div>
            <div class="col-md-12">
                <button type="submit" name="add_product" class="btn btn-success">Add Product</button>
            </div>
        </form>

       <!-- ✅ Products Table -->
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price (₹)</th>
                    <th>Stock</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['product_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <td><?php echo number_format($row['price'], 2); ?></td>
                        <td><?php echo $row['stock']; ?></td>
                        <td><?php echo htmlspecialchars($row['category_name']); ?></td>
                        <td>
                            <!-- Edit Form -->
                            <form method="POST" style="display:inline-block;">
                                <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                                <input type="number" step="0.01" name="price" value="<?php echo $row['price']; ?>" style="width:90px;">
                                <input type="number" name="stock" value="<?php echo $row['stock']; ?>" style="width:70px;">
                                <button type="submit" name="edit_product" class="btn btn-sm btn-primary">Update</button>
                            </form>

                            <!-- Delete Form -->
                            <form method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this product?');">
                                <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                                <button type="submit" name="delete_product" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <a href="admin_index.php" class="btn btn-secondary mt-3">⬅ Back to Dashboard</a>
    </div>
</div>
</body>
</html>
