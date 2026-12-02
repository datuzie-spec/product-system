<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$records = $pdo->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Information System</title>
</head>
<body>
    <h1>Product Information System</h1>

    <p><a href="create.php">Add New</a></p>

    <table border="1" cellpadding="6" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
<?php if (count($records) === 0): ?>
        <tr>
            <td colspan="6">No records found.</td>
        </tr>
<?php else: ?>
<?php foreach ($records as $record): ?>
        <tr>
            <td><?php echo e($record['id']); ?></td>
            <td><?php echo e($record['product_name']); ?></td>
            <td><?php echo e($record['category']); ?></td>
            <td><?php echo e(number_format((float) $record['price'], 2)); ?></td>
            <td><?php echo e($record['stock']); ?></td>
            <td>
                <a href="view.php?id=<?php echo (int) $record['id']; ?>">View</a> |
                <a href="edit.php?id=<?php echo (int) $record['id']; ?>">Edit</a> |
                <a href="delete.php?id=<?php echo (int) $record['id']; ?>">Delete</a>
            </td>
        </tr>
<?php endforeach; ?>
<?php endif; ?>
    </table>
</body>
</html>
