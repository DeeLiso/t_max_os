<?php require 'auth.php'; requireLogin(); require 'config.php';

$uploadDir = __DIR__ . '/uploads/';

function uploadImage($file) {
    global $uploadDir;
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($ext, $allowed)) return null;
    $name = 'product_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    move_uploaded_file($file['tmp_name'], $uploadDir . $name);
    return 'uploads/' . $name;
}

function deleteImage($path) {
    global $uploadDir;
    if (!empty($path) && strpos($path, 'uploads/') === 0) {
        $full = __DIR__ . '/' . $path;
        if (file_exists($full)) unlink($full);
    }
}

$products = $conn->query("SELECT * FROM products ORDER BY id")->fetch_all(MYSQLI_ASSOC);
$orders = $conn->query("SELECT * FROM orders ORDER BY id")->fetch_all(MYSQLI_ASSOC);
$catsRes = $conn->query("SELECT name FROM categories ORDER BY id");
$categories = [];
while ($r = $catsRes->fetch_row()) $categories[] = $r[0];
$banners = $conn->query("SELECT * FROM banners ORDER BY id")->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_product'])) {
        $id = (int)$_POST['product_id'];
        $image = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $old = $conn->query("SELECT image FROM products WHERE id=$id")->fetch_row();
            if ($old) deleteImage($old[0]);
            $image = uploadImage($_FILES['image']);
        }
        $sql = "UPDATE products SET name=?, category=?, price=?, oldPrice=?, stock=?, badge=?, description=?" . ($image ? ", image=?" : "") . " WHERE id=?";
        $stmt = $conn->prepare($sql);
        if ($image) {
            $stmt->bind_param("ssddisssi", $_POST['name'], $_POST['category'], $_POST['price'], $_POST['oldPrice'], $_POST['stock'], $_POST['badge'], $_POST['description'], $image, $id);
        } else {
            $stmt->bind_param("ssddisssi", $_POST['name'], $_POST['category'], $_POST['price'], $_POST['oldPrice'], $_POST['stock'], $_POST['badge'], $_POST['description'], $id);
        }
        $stmt->execute();
        $success = 'Product updated successfully!';
        // Refresh
        $products = $conn->query("SELECT * FROM products ORDER BY id")->fetch_all(MYSQLI_ASSOC);
    }
    if (isset($_POST['add_product'])) {
        $imgPath = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $imgPath = uploadImage($_FILES['image']);
        }
        $stmt = $conn->prepare("INSERT INTO products (name, category, price, oldPrice, image, stock, rating, badge, description) VALUES (?, ?, ?, ?, ?, ?, 0, 'New', ?)");
        $stmt->bind_param("ssddsis", $_POST['name'], $_POST['category'], $_POST['price'], $_POST['oldPrice'], $imgPath, $_POST['stock'], $_POST['description']);
        $stmt->execute();
        $success = 'Product added successfully!';
        $products = $conn->query("SELECT * FROM products ORDER BY id")->fetch_all(MYSQLI_ASSOC);
    }
    if (isset($_POST['delete_product'])) {
        $id = (int)$_POST['product_id'];
        $old = $conn->query("SELECT image FROM products WHERE id=$id")->fetch_row();
        if ($old) deleteImage($old[0]);
        $conn->query("DELETE FROM products WHERE id=$id");
        $success = 'Product deleted successfully!';
        $products = $conn->query("SELECT * FROM products ORDER BY id")->fetch_all(MYSQLI_ASSOC);
    }
    if (isset($_POST['update_order'])) {
        $id = (int)$_POST['order_id'];
        $stmt = $conn->prepare("UPDATE orders SET customer=?, product=?, amount=?, status=? WHERE id=?");
        $stmt->bind_param("ssdsi", $_POST['customer'], $_POST['product'], $_POST['amount'], $_POST['status'], $id);
        $stmt->execute();
        $success = 'Order updated successfully!';
        $orders = $conn->query("SELECT * FROM orders ORDER BY id")->fetch_all(MYSQLI_ASSOC);
    }
    if (isset($_POST['delete_order'])) {
        $id = (int)$_POST['order_id'];
        $conn->query("DELETE FROM orders WHERE id=$id");
        $success = 'Order deleted successfully!';
        $orders = $conn->query("SELECT * FROM orders ORDER BY id")->fetch_all(MYSQLI_ASSOC);
    }
    if (isset($_POST['update_banner'])) {
        $id = (int)$_POST['banner_id'];
        $image = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $old = $conn->query("SELECT image FROM banners WHERE id=$id")->fetch_row();
            if ($old) deleteImage($old[0]);
            $image = uploadImage($_FILES['image']);
        }
        $sql = "UPDATE banners SET title=?, subtitle=?, btnText=?" . ($image ? ", image=?" : "") . " WHERE id=?";
        $stmt = $conn->prepare($sql);
        if ($image) {
            $stmt->bind_param("ssssi", $_POST['title'], $_POST['subtitle'], $_POST['btnText'], $image, $id);
        } else {
            $stmt->bind_param("sssi", $_POST['title'], $_POST['subtitle'], $_POST['btnText'], $id);
        }
        $stmt->execute();
        $success = 'Banner updated successfully!';
        $banners = $conn->query("SELECT * FROM banners ORDER BY id")->fetch_all(MYSQLI_ASSOC);
    }
    if (isset($_POST['delete_banner'])) {
        $id = (int)$_POST['banner_id'];
        $old = $conn->query("SELECT image FROM banners WHERE id=$id")->fetch_row();
        if ($old) deleteImage($old[0]);
        $conn->query("DELETE FROM banners WHERE id=$id");
        $success = 'Banner deleted successfully!';
        $banners = $conn->query("SELECT * FROM banners ORDER BY id")->fetch_all(MYSQLI_ASSOC);
    }
}

$page = $_GET['page'] ?? 'overview';
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : null;
$editOrderId = isset($_GET['edit_order']) ? (int)$_GET['edit_order'] : null;
$editBannerId = isset($_GET['edit_banner']) ? (int)$_GET['edit_banner'] : null;
$editProduct = null;
$editOrder = null;
$editBanner = null;
if ($editId) {
    $res = $conn->query("SELECT * FROM products WHERE id=$editId");
    $editProduct = $res->fetch_assoc();
}
if ($editOrderId) {
    $res = $conn->query("SELECT * FROM orders WHERE id=$editOrderId");
    $editOrder = $res->fetch_assoc();
}
if ($editBannerId) {
    $res = $conn->query("SELECT * FROM banners WHERE id=$editBannerId");
    $editBanner = $res->fetch_assoc();
}

$totalProducts = count($products);
$totalStock = array_sum(array_column($products, 'stock'));
$totalRevenue = array_sum(array_column($orders, 'amount'));
$totalOrders = count($orders);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - T-MAX</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@400;500;700&display=swap">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container nav-container">
            <a href="index.php" class="logo"><i class="fa-solid fa-dragon"></i> T-MAX</a>
            <div class="hamburger">
                <i class="fas fa-bars"></i>
            </div>
            <nav>
                <ul class="nav-links">
                    <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                </ul>
            </nav>
        </div>
        <div class="nav-actions-bar">
            <div class="container nav-actions-inner">
                <div class="nav-actions-left">
                    <span class="user-greeting"><i class="fas fa-user-circle"></i> <?= htmlspecialchars($_SESSION['name']) ?></span>
                </div>
                <div class="nav-actions-right">
                    <a href="index.php" class="nav-icon-btn" title="Home"><i class="fas fa-home"></i></a>
                    <a href="logout.php" class="nav-icon-btn" title="Logout" style="color:var(--accent-color)"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>
        </div>
    </header>

    <main class="dashboard-main">
        <div class="container">
            <div class="dash-header">
                <div>
                    <h1 class="dashboard-title">Dashboard</h1>
                    <p class="dashboard-subtitle">Welcome back, <strong><?= htmlspecialchars($_SESSION['name']) ?></strong>!</p>
                </div>
                <div class="dash-tabs">
                    <a href="dashboard.php?page=overview" class="dash-tab <?= $page === 'overview' ? 'active' : '' ?>"><i class="fas fa-chart-bar"></i> Overview</a>
                    <a href="dashboard.php?page=products" class="dash-tab <?= $page === 'products' ? 'active' : '' ?>"><i class="fas fa-box"></i> Products</a>
                    <a href="dashboard.php?page=banners" class="dash-tab <?= $page === 'banners' ? 'active' : '' ?>"><i class="fas fa-images"></i> Banners</a>
                </div>
            </div>

            <?php if (isset($success)): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
            <?php endif; ?>

            <?php if ($page === 'overview'): ?>
                <div class="dashboard-grid">
                    <div class="dashboard-card">
                        <div class="card-icon"><i class="fas fa-shopping-cart"></i></div>
                        <div class="card-data">
                            <h3>Total Orders</h3>
                            <p class="card-number"><?= $totalOrders ?></p>
                        </div>
                    </div>
                    <div class="dashboard-card">
                        <div class="card-icon"><i class="fas fa-dollar-sign"></i></div>
                        <div class="card-data">
                            <h3>Revenue</h3>
                            <p class="card-number">$<?= number_format($totalRevenue) ?></p>
                        </div>
                    </div>
                    <div class="dashboard-card">
                        <div class="card-icon"><i class="fas fa-box"></i></div>
                        <div class="card-data">
                            <h3>Products</h3>
                            <p class="card-number"><?= $totalProducts ?></p>
                        </div>
                    </div>
                    <div class="dashboard-card">
                        <div class="card-icon"><i class="fas fa-warehouse"></i></div>
                        <div class="card-data">
                            <h3>Total Stock</h3>
                            <p class="card-number"><?= $totalStock ?></p>
                        </div>
                    </div>
                </div>

                <?php if ($editOrder): ?>
                    <div class="dashboard-table-wrapper">
                        <h2><i class="fas fa-edit"></i> Edit Order #<?= $editOrder['id'] ?></h2>
                        <form method="POST" class="product-form">
                            <input type="hidden" name="order_id" value="<?= $editOrder['id'] ?>">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Customer Name</label>
                                    <input type="text" name="customer" class="form-control" value="<?= htmlspecialchars($editOrder['customer']) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Product</label>
                                    <input type="text" name="product" class="form-control" value="<?= htmlspecialchars($editOrder['product']) ?>" required>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Amount ($)</label>
                                    <input type="number" step="0.01" name="amount" class="form-control" value="<?= $editOrder['amount'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Status</label>
                                    <select name="status" class="form-control" required>
                                        <?php foreach (['Delivered', 'Shipped', 'Pending', 'Cancelled'] as $s): ?>
                                            <option value="<?= $s ?>" <?= $editOrder['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="submit" name="update_order" class="btn"><i class="fas fa-save"></i> Save Changes</button>
                                <a href="dashboard.php?page=overview" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>

                <div class="dashboard-table-wrapper">
                    <h2>Recent Orders</h2>
                    <div class="table-scroll">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>#<?= $order['id'] ?></td>
                                    <td><?= htmlspecialchars($order['customer']) ?></td>
                                    <td><?= htmlspecialchars($order['product']) ?></td>
                                    <td>$<?= number_format($order['amount']) ?></td>
                                    <td>
                                        <span class="status <?= strtolower($order['status']) ?>"><?= $order['status'] ?></span>
                                    </td>
                                    <td class="action-cell">
                                        <a href="dashboard.php?page=overview&edit_order=<?= $order['id'] ?>" class="btn-icon btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                                        <form method="POST" style="display:inline" onsubmit="return confirm('Delete order #<?= $order['id'] ?>?')">
                                            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                            <button type="submit" name="delete_order" class="btn-icon btn-delete" title="Delete"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                </div>

            <?php elseif ($page === 'products'): ?>
                <?php if ($editProduct): ?>
                    <div class="dashboard-table-wrapper">
                        <h2><i class="fas fa-edit"></i> Edit Product: <?= htmlspecialchars($editProduct['name']) ?></h2>
                        <form method="POST" class="product-form" enctype="multipart/form-data">
                            <input type="hidden" name="product_id" value="<?= $editProduct['id'] ?>">
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Product Name</label>
                                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($editProduct['name']) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Category</label>
                                    <select name="category" class="form-control" required>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= $cat ?>" <?= $editProduct['category'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Price ($)</label>
                                    <input type="number" step="0.01" name="price" class="form-control" value="<?= $editProduct['price'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Old Price ($)</label>
                                    <input type="number" step="0.01" name="oldPrice" class="form-control" value="<?= $editProduct['oldPrice'] ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Stock</label>
                                    <input type="number" name="stock" class="form-control" value="<?= $editProduct['stock'] ?>" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Product Image</label>
                                <div class="file-upload-wrapper">
                                    <?php if (!empty($editProduct['image']) && strpos($editProduct['image'], 'http') === 0): ?>
                                        <div class="current-img">
                                            <img src="<?= htmlspecialchars($editProduct['image']) ?>" alt="Current" class="upload-preview">
                                            <span class="img-label">Current (URL) - upload new to replace</span>
                                        </div>
                                    <?php elseif (!empty($editProduct['image'])): ?>
                                        <div class="current-img">
                                            <img src="<?= htmlspecialchars($editProduct['image']) ?>" alt="Current" class="upload-preview">
                                            <span class="img-label">Current image</span>
                                        </div>
                                    <?php endif; ?>
                                    <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control file-input">
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Badge</label>
                                    <input type="text" name="badge" class="form-control" value="<?= htmlspecialchars($editProduct['badge']) ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($editProduct['description']) ?></textarea>
                            </div>
                            <div class="form-actions">
                                <button type="submit" name="update_product" class="btn"><i class="fas fa-save"></i> Save Changes</button>
                                <a href="dashboard.php?page=products" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>

                <div class="dashboard-table-wrapper">
                    <div class="table-header">
                        <h2><i class="fas fa-box"></i> Product Management</h2>
                        <button class="btn" onclick="document.getElementById('addForm').classList.toggle('hidden')">
                            <i class="fas fa-plus"></i> Add Product
                        </button>
                    </div>

                    <form method="POST" class="product-form hidden" id="addForm" enctype="multipart/form-data">
                        <h3><i class="fas fa-plus-circle"></i> New Product</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Product Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Category</label>
                                <select name="category" class="form-control" required>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat ?>"><?= $cat ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Price ($)</label>
                                <input type="number" step="0.01" name="price" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Old Price ($)</label>
                                <input type="number" step="0.01" name="oldPrice" class="form-control">
                            </div>
                            <div class="form-group">
                                <label>Stock</label>
                                <input type="number" name="stock" class="form-control" value="0">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Product Image</label>
                            <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control file-input">
                        </div>
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="2"></textarea>
                        </div>
                        <button type="submit" name="add_product" class="btn"><i class="fas fa-plus"></i> Add Product</button>
                    </form>

                    <div class="table-scroll">
                    <table class="dashboard-table product-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Badge</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $p): ?>
                                <tr>
                                    <td>
                                        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="product-thumb" onerror="this.src='https://via.placeholder.com/60'">
                                    </td>
                                    <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                                    <td><span class="badge-cat"><?= htmlspecialchars($p['category']) ?></span></td>
                                    <td>
                                        <span class="prod-price">$<?= number_format($p['price'], 2) ?></span>
                                        <span class="prod-old-price">$<?= number_format($p['oldPrice'], 2) ?></span>
                                    </td>
                                    <td>
                                        <span class="stock-badge stock-<?= $p['stock'] > 20 ? 'high' : ($p['stock'] > 5 ? 'mid' : 'low') ?>">
                                            <?= $p['stock'] ?>
                                        </span>
                                    </td>
                                    <td><span class="prod-badge"><?= htmlspecialchars($p['badge']) ?></span></td>
                                    <td class="action-cell">
                                        <a href="dashboard.php?page=products&edit=<?= $p['id'] ?>" class="btn-icon btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                                        <form method="POST" style="display:inline" onsubmit="return confirm('Delete <?= htmlspecialchars($p['name']) ?>?')">
                                            <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                            <button type="submit" name="delete_product" class="btn-icon btn-delete" title="Delete"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    </div>
                </div>

            <?php elseif ($page === 'banners'): ?>
                <?php if ($editBanner): ?>
                    <div class="dashboard-table-wrapper">
                        <h2><i class="fas fa-edit"></i> Edit Banner</h2>
                        <form method="POST" class="product-form" enctype="multipart/form-data">
                            <input type="hidden" name="banner_id" value="<?= $editBanner['id'] ?>">
                            <div class="form-group">
                                <label>Title</label>
                                <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($editBanner['title']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Subtitle</label>
                                <textarea name="subtitle" class="form-control" rows="3"><?= htmlspecialchars($editBanner['subtitle']) ?></textarea>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Button Text</label>
                                    <input type="text" name="btnText" class="form-control" value="<?= htmlspecialchars($editBanner['btnText']) ?>">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Banner Image</label>
                                <div class="file-upload-wrapper">
                                    <?php if (!empty($editBanner['image'])): ?>
                                        <div class="current-img">
                                            <img src="<?= htmlspecialchars($editBanner['image']) ?>" alt="Current" class="upload-preview" style="width:80px;height:50px;object-fit:cover">
                                            <span class="img-label">Current image</span>
                                        </div>
                                    <?php endif; ?>
                                    <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp" class="form-control file-input">
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="submit" name="update_banner" class="btn"><i class="fas fa-save"></i> Save Changes</button>
                                <a href="dashboard.php?page=banners" class="btn btn-secondary"><i class="fas fa-times"></i> Cancel</a>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>

                <div class="dashboard-table-wrapper">
                    <div class="table-header">
                        <h2><i class="fas fa-images"></i> Banner Slides</h2>
                    </div>
                    <div class="banner-list">
                        <?php foreach ($banners as $b): ?>
                            <div class="banner-card">
                                <div class="banner-card-img">
                                    <img src="<?= htmlspecialchars($b['image']) ?>" alt="<?= htmlspecialchars($b['title']) ?>">
                                </div>
                                <div class="banner-card-info">
                                    <h3><?= htmlspecialchars($b['title']) ?></h3>
                                    <p><?= htmlspecialchars($b['subtitle']) ?></p>
                                    <span class="badge-cat"><?= htmlspecialchars($b['btnText']) ?></span>
                                </div>
                                <div class="banner-card-actions">
                                    <a href="dashboard.php?page=banners&edit_banner=<?= $b['id'] ?>" class="btn-icon btn-edit" title="Edit"><i class="fas fa-edit"></i></a>
                                    <form method="POST" style="display:inline" onsubmit="return confirm('Delete this banner?')">
                                        <input type="hidden" name="banner_id" value="<?= $b['id'] ?>">
                                        <button type="submit" name="delete_banner" class="btn-icon btn-delete" title="Delete"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
