<?php
    require 'config.php';

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }

    $user_id = $_SESSION['user_id'];
    $error = '';
    $success = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
        $item_name = trim($_POST['item_name'] ?? '');
        $quantity = intval($_POST['quantity'] ?? 0);
        $category = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (empty($item_name) || empty($category)) {
            $error = "Item name and category are required";
        } elseif ($quantity < 0) {
            $error = "Quanitity cannot be negative";
        } else {
            $conn = getConnection();
            $stmt = $conn->prepare("INSERT INTO inventory (user_id, item_name, quantity, category, description) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("isiss", $user_id, $item_name, $quantity, $category, $description);

            if ($stmt->execute()) {
                $success = "Item added successfully!";
            } else {
                $error = "Error adding items. Please try again";
            }
            $stmt->close();
            $conn->close();
        }
    }

$conn = getConnection();
$stmt = $conn->prepare("SELECT * FROM inventory WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$items = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            align-items: flex-start;
            padding-top: 40px;
        }
        .dashboard-header {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
        }
        .dashboard-content {
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.5);
            margin-bottom: 30px;
        }
        .table-responsive {
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 20px;
        }
        .table {
            color: var(--light-color);
            margin-bottom: 0;
        }
        .table thead {
            border-bottom: 2px solid var(--border-color);
        }
        .table thead th {
            color: var(--primary-color);
            font-weight: 600;
            padding: 15px;
            border-bottom: 2px solid var(--primary-color);
        }
        .table tbody td {
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }
        .table tbody tr:hover {
            background: rgba(35, 134, 54, 0.1);
        }
        .badge {
            padding: 6px 12px;
            font-weight: 500;
        }
        .form-section {
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-11 col-lg-10">
                <div class="dashboard-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="mb-2">
                                <i class="bi bi-box-seam" style="color: var(--primary-color);"></i>
                                Inventory Management
                            </h1>
                            <p class="mb-0" style="color: var(--secondary-color);">
                                Manage your items and stock
                            </p>
                        </div>
                        <div>
                            <a href="dashboard.php" class="btn btn-outline-secondary me-2">
                                <i class="bi bi-arrow-left"></i> Back
                            </a>
                            <a href="logout.php" class="btn btn-danger">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                        </div>
                    </div>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?php echo htmlspecialchars($error); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <?php echo htmlspecialchars($success); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="dashboard-content">
                    <h3 class="mb-4" style="color: var(--light-color);">
                        <i class="bi bi-plus-circle"></i>
                        Add New Item
                    </h3>

                    <div class="form-section">
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="add">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="item_name" class="form-label">
                                        <i class="bi bi-tag"></i> Item Name
                                    </label>
                                    <input type="text" class="form-control" id="item_name" name="item_name" 
                                           placeholder="Enter item name" required>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="quantity" class="form-label">
                                        <i class="bi bi-123"></i> Quantity
                                    </label>
                                    <input type="number" class="form-control" id="quantity" name="quantity" 
                                           placeholder="0" min="0" value="0" required>
                                </div>

                                <div class="col-md-3 mb-3">
                                    <label for="category" class="form-label">
                                        <i class="bi bi-folder"></i> Category
                                    </label>
                                    <select class="form-control" id="category" name="category" required>
                                        <option value="">Select Category</option>
                                        <option value="Electronics">Electronics</option>
                                        <option value="Furniture">Furniture</option>
                                        <option value="Office Supplies">Office Supplies</option>
                                        <option value="Tools">Tools</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                                <div class="col-12 mb-3">
                                    <label for="description" class="form-label">
                                        <i class="bi bi-chat-left-text"></i> Description
                                    </label>
                                    <textarea class="form-control" id="description" name="description" 
                                              rows="3" placeholder="Enter item description (optional)"></textarea>
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-plus-circle"></i> Add Item
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="dashboard-content">
                    <h3 class="mb-4" style="color: var(--light-color);">
                        <i class="bi bi-list-ul"></i>
                        Inventory List
                        <span class="badge bg-success ms-2"><?php echo count($items); ?> items</span>
                    </h3>

                    <div class="table-responsive">
                        <?php if (empty($items)): ?>
                            <div class="text-center py-5">
                                <i class="bi bi-inbox" style="font-size: 64px; color: var(--border-color);"></i>
                                <p class="mt-3" style="color: var(--secondary-color);">No items in inventory yet. Add your first item above!</p>
                            </div>
                        <?php else: ?>
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Item Name</th>
                                        <th>Category</th>
                                        <th>Quantity</th>
                                        <th>Description</th>
                                        <th>Created At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($items as $index => $item): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td><strong><?php echo htmlspecialchars($item['item_name']); ?></strong></td>
                                            <td>
                                                <span class="badge bg-info">
                                                    <?php echo htmlspecialchars($item['category']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge <?php echo $item['quantity'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                                    <?php echo $item['quantity']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo htmlspecialchars($item['description'] ?: '-'); ?></td>
                                            <td><?php echo date('d M Y H:i', strtotime($item['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>