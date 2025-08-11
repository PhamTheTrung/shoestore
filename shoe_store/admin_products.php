<?php
require 'connect.php';
session_start();

$action = $_GET['action'] ?? '';
$product_id = $_GET['id'] ?? 0;
$edit_product = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Chỉ xử lý nếu đây là form sản phẩm
    if (isset($_POST['product_form'])) {
        $product_name = $_POST['product_name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $image_url = $_POST['image_url'];
        $stock_quantity = $_POST['stock_quantity'];
        $id_to_update = $_POST['product_id'] ?? 0;

        // Cập nhật sản phẩm
        if ($id_to_update > 0) {
            $stmt = $conn->prepare("UPDATE products SET product_name = ?, description = ?, price = ?, image_url = ?, stock_quantity = ? WHERE product_id = ?");
            $stmt->bind_param("ssdsii", $product_name, $description, $price, $image_url, $stock_quantity, $id_to_update);
            $stmt->execute();
        } 
        // Thêm sản phẩm mới
        else {
            $stmt = $conn->prepare("INSERT INTO products (product_name, description, price, image_url, stock_quantity) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdsi", $product_name, $description, $price, $image_url, $stock_quantity);
            $stmt->execute();
        }
        $stmt->close();
        header("Location: admin_products.php"); // Tải lại trang để thấy thay đổi
        exit();
    }
}
if ($action === 'delete' && $product_id > 0) {
    $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_products.php");
    exit();
}
if ($action === 'edit' && $product_id > 0) {
    $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_product = $result->fetch_assoc();
    $stmt->close();
}
$products = $conn->query("SELECT * FROM products ORDER BY product_id DESC");

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management | FashionFeet Admin</title>
    <style>
        :root { --primary: #121212; --secondary: #ff6b6b; --light: #f8f9fa; --gray: #6c757d; --info: #17a2b8; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; color: var(--primary); margin: 0; padding: 0; }
        .container { max-width: 1200px; margin: 20px auto; padding: 20px; background-color: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1, h2 { color: var(--primary); }
        h1 { text-align: center; border-bottom: 2px solid var(--secondary); padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: var(--primary); color: white; }
        tr:nth-child(even) { background-color: var(--light); }
        td img { max-width: 80px; height: auto; border-radius: 4px; }
        .actions a { color: var(--secondary); text-decoration: none; font-weight: bold; margin-right: 15px; }
        .actions a:hover { text-decoration: underline; }
        .form-container { background-color: var(--light); padding: 25px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #eee; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 5px; }
        .form-group input, .form-group textarea { width: 100%; padding: 10px; border-radius: 4px; border: 1px solid #ccc; box-sizing: border-box; }
        .btn { background-color: var(--secondary); color: white; padding: 12px 20px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; font-weight: bold; text-decoration: none; display: inline-block; }
        .btn:hover { opacity: 0.9; }
        .btn-cancel { background-color: var(--gray); margin-left: 10px; }
        .btn-nav { background-color: var(--info); }
        .nav-buttons { text-align: center; margin-bottom: 25px; }
        .nav-buttons .btn { margin: 0 10px; }
    </style>
</head>
<body>

    <div class="container">
        <h1>👟 Product Management FashionFeet</h1>

        <div class="nav-buttons">
            <a href="index.php" class="btn">🏠 Back to Home</a>
            <a href="admin_users.php" class="btn btn-nav">👥 User Management</a>
        </div>

        <div class="form-container">
            <h2><?php echo $edit_product ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm mới'; ?></h2>
            <form action="admin_products.php" method="post">
                <input type="hidden" name="product_form" value="1">
                <input type="hidden" name="product_id" value="<?php echo $edit_product['product_id'] ?? 0; ?>">

                <div class="form-group">
                    <label for="product_name">Product Name</label>
                    <input type="text" id="product_name" name="product_name" value="<?php echo htmlspecialchars($edit_product['product_name'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="description">Describe</label>
                    <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($edit_product['description'] ?? ''); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="price">Price</label>
                    <input type="number" id="price" name="price" step="1000" value="<?php echo $edit_product['price'] ?? ''; ?>" required>
                </div>
                <div class="form-group">
                    <label for="stock_quantity">Inventory quantity</label>
                    <input type="number" id="stock_quantity" name="stock_quantity" value="<?php echo $edit_product['stock_quantity'] ?? 0; ?>" required>
                </div>
                <div class="form-group">
                    <label for="image_url">Image URL</label>
                    <input type="text" id="image_url" name="image_url" value="<?php echo htmlspecialchars($edit_product['image_url'] ?? ''); ?>">
                </div>
                <button type="submit" class="btn"><?php echo $edit_product ? 'Cập nhật' : 'Thêm sản phẩm'; ?></button>
                <?php if ($edit_product): ?>
                    <a href="admin_products.php" class="btn btn-cancel">Cancel</a>
                <?php endif; ?>
            </form>
        </div>


        <h2>List of available products</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Inventory</th>
                    <th>Act</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($products->num_rows > 0): ?>
                    <?php while($product = $products->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $product['product_id']; ?></td>
                            <td><img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="Ảnh sản phẩm"></td>
                            <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                            <td><?php echo number_format($product['price'], 0, ',', '.'); ?>đ</td>
                            <td><?php echo $product['stock_quantity']; ?></td>
                            <td class="actions">
                                <a href="admin_products.php?action=edit&id=<?php echo $product['product_id']; ?>">Fix</a>
                                <a href="admin_products.php?action=delete&id=<?php echo $product['product_id']; ?>" onclick="return confirm('Are you sure you want to delete this product?');">Erase</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;">No products yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
<?php
$conn->close();
?>