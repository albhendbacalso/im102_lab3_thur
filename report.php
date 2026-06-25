<?php
include "config.php";
include "auth.php";

// Require login to access this page
requireLogin();

// Overall Summary
$overall = $conn->query("
    SELECT 
        COUNT(*) AS total_products,
        SUM(stock) AS total_stock,
        SUM(price * stock) AS total_value,
        AVG(price) AS avg_price,
        COUNT(DISTINCT category_id) AS total_categories,
        COUNT(DISTINCT supplier_id) AS total_suppliers
    FROM products
")->fetch_assoc();

// Per-Category Report
$category_report = $conn->query("
    SELECT 
        c.name,
        COUNT(p.id) AS products,
        COALESCE(SUM(p.stock), 0) AS total_stock,
        COALESCE(SUM(p.price * p.stock), 0) AS total_value,
        COALESCE(AVG(p.price), 0) AS avg_price
    FROM categories c
    LEFT JOIN products p ON c.id = p.category_id
    GROUP BY c.id, c.name
    ORDER BY total_value DESC
");

// Per-Supplier Report
$supplier_report = $conn->query("
    SELECT 
        s.name,
        s.contact_person,
        COUNT(p.id) AS products,
        COALESCE(SUM(p.stock), 0) AS total_stock,
        COALESCE(SUM(p.price * p.stock), 0) AS total_value
    FROM suppliers s
    LEFT JOIN products p ON s.id = p.supplier_id
    GROUP BY s.id, s.name, s.contact_person
    ORDER BY products DESC
");

// Low Stock Products
$low_stock = $conn->query("
    SELECT 
        p.name,
        p.stock,
        p.price,
        c.name AS category,
        s.name AS supplier
    FROM products p
    JOIN categories c ON p.category_id = c.id
    JOIN suppliers s ON p.supplier_id = s.id
    WHERE p.stock < 20
    ORDER BY p.stock ASC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports - Inventory System</title>
    <link rel="stylesheet" href="style.css?">
</head>
<body>

<?php include "navbar.php"; ?>

<div class="container">
    <h1> Inventory Reports</h1>

    <!-- Overall Summary -->
    <h2>Overall Summary</h2>
    <div class="stats">
        <div class="stat-box">
            <h3><?= number_format($overall['total_products']); ?></h3>
            <p>Total Products</p>
        </div>
        <div class="stat-box">
            <h3><?= number_format($overall['total_stock']); ?></h3>
            <p>Total Stock Units</p>
        </div>
        <div class="stat-box">
            <h3>₱<?= number_format($overall['total_value'], 2); ?></h3>
            <p>Total Inventory Value</p>
        </div>
        <div class="stat-box">
            <h3>₱<?= number_format($overall['avg_price'], 2); ?></h3>
            <p>Average Price</p>
        </div>
        <div class="stat-box">
            <h3><?= number_format($overall['total_categories']); ?></h3>
            <p>Categories</p>
        </div>
        <div class="stat-box">
            <h3><?= number_format($overall['total_suppliers']); ?></h3>
            <p>Suppliers</p>
        </div>
    </div>

    <!-- Category Breakdown -->
    <h2>Per-Category Breakdown</h2>
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th>Products</th>
                <th>Total Stock</th>
                <th>Total Value</th>
                <th>Avg Price</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $category_report->fetch_assoc()): ?>
            <tr>
                <td><strong><?= htmlspecialchars($row['name']); ?></strong></td>
                <td><?= number_format($row['products']); ?></td>
                <td><?= number_format($row['total_stock']); ?></td>
                <td>₱<?= number_format($row['total_value'], 2); ?></td>
                <td>₱<?= number_format($row['avg_price'], 2); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Supplier Breakdown -->
    <h2>Per-Supplier Breakdown</h2>
    <table>
        <thead>
            <tr>
                <th>Supplier</th>
                <th>Contact Person</th>
                <th>Products</th>
                <th>Total Stock</th>
                <th>Total Value</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $supplier_report->fetch_assoc()): ?>
            <tr>
                <td><strong><?= htmlspecialchars($row['name']); ?></strong></td>
                <td><?= htmlspecialchars($row['contact_person']); ?></td>
                <td><?= number_format($row['products']); ?></td>
                <td><?= number_format($row['total_stock']); ?></td>
                <td>₱<?= number_format($row['total_value'], 2); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Low Stock Alert -->
    <h2> Low Stock Alert (Below 20 units)</h2>
    <?php if ($low_stock->num_rows > 0): ?>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Current Stock</th>
                <th>Price</th>
                <th>Category</th>
                <th>Supplier</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $low_stock->fetch_assoc()): ?>
            <tr class="low-stock">
                <td><strong><?= htmlspecialchars($row['name']); ?></strong></td>
                <td><span class="badge"><?= $row['stock']; ?></span></td>
                <td>₱<?= number_format($row['price'], 2); ?></td>
                <td><?= htmlspecialchars($row['category']); ?></td>
                <td><?= htmlspecialchars($row['supplier']); ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
    <p style="text-align: center; color: #28a745; padding: 20px; background: #d4edda; border-radius: 6px;">
        ✓ All products are well stocked!
    </p>
    <?php endif; ?>
</div>

</body>
</html>