<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>View Product</title>
</head>
<body>
    <h1>View Product</h1>

<?php if (!$record): ?>
    <p>Record not found.</p>
<?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
        <tr><th align="left">ID</th><td><?php echo e($record['id']); ?></td></tr>
        <tr><th align="left">Product Name</th><td><?php echo e($record['product_name']); ?></td></tr>
        <tr><th align="left">Category</th><td><?php echo e($record['category']); ?></td></tr>
        <tr><th align="left">Price</th><td><?php echo e(number_format((float) $record['price'], 2)); ?></td></tr>
        <tr><th align="left">Stock</th><td><?php echo e($record['stock']); ?></td></tr>
    </table>
    <p>
        <a href="edit.php?id=<?php echo (int) $record['id']; ?>">Edit</a>
    </p>
<?php endif; ?>

    <p><a href="index.php">Back</a></p>
</body>
</html>
