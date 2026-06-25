<?php
include "config.php";
include "auth.php";

// Require login to access this page
requireLogin();

// Get filter inputs
$search = isset($_GET['search']) ? $_GET['search'] : '';
$category = isset($_GET['category']) ? $_GET['category'] : '';
$supplier = isset($_GET['supplier']) ? $_GET['supplier'] : '';

// Build dynamic query for products - now includes who added it
$sql = "
    SELECT
        p.id,
        p.name,
        p.price,
        p.stock,
        p.description,
        c.name AS category,
        s.name AS supplier,
        p.created_at,
        u.username AS added_by_user
    FROM products p
    JOIN categories c ON p.category_id = c.id
    JOIN suppliers s ON p.supplier_id = s.id
    LEFT JOIN users u ON p.added_by = u.id
    WHERE 1=1
";

// Add search filter
if (!empty($search)) {
    $sql .= " AND (p.name LIKE '%" . $conn->real_escape_string($search) . "%' 
              OR p.description LIKE '%" . $conn->real_escape_string($search) . "%')";
}

// Add category filter
if (!empty($category)) {
    $sql .= " AND c.name = '" . $conn->real_escape_string($category) . "'";
}

// Add supplier filter
if (!empty($supplier)) {
    $sql .= " AND s.name = '" . $conn->real_escape_string($supplier) . "'";
}

$sql .= " ORDER BY p.id DESC";

$result = $conn->query($sql);

// Get categories for dropdown
$categories = $conn->query("SELECT DISTINCT name FROM categories ORDER BY name");

// Get suppliers for dropdown
$suppliers = $conn->query("SELECT DISTINCT name FROM suppliers ORDER BY name");

// Build stats query with same filters
$stats_sql = "
    SELECT 
        COUNT(*) AS total,
        SUM(stock) AS total_stock,
        SUM(price * stock) AS total_value,
        SUM(CASE WHEN stock < 20 THEN 1 ELSE 0 END) AS low_stock_count
    FROM products p
    JOIN categories c ON p.category_id = c.id
    JOIN suppliers s ON p.supplier_id = s.id
    WHERE 1=1
";

// Apply same filters to stats
if (!empty($search)) {
    $stats_sql .= " AND (p.name LIKE '%" . $conn->real_escape_string($search) . "%' 
                    OR p.description LIKE '%" . $conn->real_escape_string($search) . "%')";
}

if (!empty($category)) {
    $stats_sql .= " AND c.name = '" . $conn->real_escape_string($category) . "'";
}

if (!empty($supplier)) {
    $stats_sql .= " AND s.name = '" . $conn->real_escape_string($supplier) . "'";
}

$stats = $conn->query($stats_sql)->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products - Inventory System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container">
    <h1>Product Inventory</h1>

    <!-- Summary Stats -->
    <div class="stats">
        <div class="stat-box">
            <h3><?= number_format($stats['total']); ?></h3>
            <p>Total Products</p>
        </div>
        <div class="stat-box">
            <h3><?= number_format($stats['total_stock']); ?></h3>
            <p>Total Stock</p>
        </div>
        <div class="stat-box">
            <h3>₱<?= number_format($stats['total_value'], 2); ?></h3>
            <p>Total Value</p>
        </div>
        <div class="stat-box warning">
            <h3><?= number_format($stats['low_stock_count']); ?></h3>
            <p>Low Stock Items</p>
        </div>
    </div>

    <!-- Search and Filter Form -->
    <form method="GET" action="" class="filters">
        <input 
            type="text" 
            name="search" 
            placeholder="Search products..." 
            value="<?= htmlspecialchars($search); ?>"
        >
        
        <select name="category">
            <option value="">All Categories</option>
            <?php while ($c = $categories->fetch_assoc()): ?>
                <option value="<?= $c['name']; ?>" <?= ($category == $c['name']) ? 'selected' : ''; ?>>
                    <?= $c['name']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <select name="supplier">
            <option value="">All Suppliers</option>
            <?php while ($s = $suppliers->fetch_assoc()): ?>
                <option value="<?= $s['name']; ?>" <?= ($supplier == $s['name']) ? 'selected' : ''; ?>>
                    <?= $s['name']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Filter</button>
        <a href="index.php" class="reset-btn">Reset</a>
    </form>

    <!-- Products Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Category</th>
                <th>Supplier</th>
                <th>Added By</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr class="<?= ($row['stock'] < 20) ? 'low-stock' : ''; ?>">
                    <td><?= $row['id']; ?></td>
                    <td>
                        <strong><?= htmlspecialchars($row['name']); ?></strong>
                        <?php if ($row['stock'] < 20): ?>
                            <span class="badge">Low Stock</span>
                        <?php endif; ?>
                    </td>
                    <td>₱<?= number_format($row['price'], 2); ?></td>
                    <td><?= $row['stock']; ?></td>
                    <td><?= htmlspecialchars($row['category']); ?></td>
                    <td><?= htmlspecialchars($row['supplier']); ?></td>
                    <td>
                        <span class="added-by">
                             <?= $row['added_by_user'] ? htmlspecialchars($row['added_by_user']) : '<em>Unknown</em>'; ?>
                        </span>
                    </td>
                    <td><?= date('M d, Y', strtotime($row['created_at'])); ?></td>
                    <td class="action-buttons">
                        <?php if (isAdmin()): ?>
                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn-edit">Edit</a>
                            <a href="delete.php?id=<?= $row['id']; ?>" 
                               class="btn-delete-small"
                               onclick="return (<?= htmlspecialchars($row['name']); ?>?');">
                                Delete
                            </a>
                        <?php else: ?>
                            <span class="text-muted">View Only</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="9" style="text-align: center; padding: 40px; color: #999;">
                        No products found matching your criteria
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>