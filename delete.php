<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$isPost = ($_SERVER['REQUEST_METHOD'] === 'POST');

// The ID comes from the hidden input on POST and from the link on GET.
$rawId = $isPost ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null);
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$record = false;

if ($id !== false) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();
}

// Delete only after a POST confirmation.
if ($record && $isPost) {
    $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $stmt->execute([':id' => $id]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Product</title>
</head>
<body>
    <h1>Delete Product</h1>

<?php if (!$record): ?>
    <p>Record not found.</p>
    <p><a href="index.php">Back</a></p>
<?php else: ?>
    <p>Are you sure you want to delete this product?</p>
    <ul>
        <li><strong>ID:</strong> <?php echo e($record['id']); ?></li>
        <li><strong>Product Name:</strong> <?php echo e($record['product_name']); ?></li>
        <li><strong>Category:</strong> <?php echo e($record['category']); ?></li>
    </ul>

    <form method="post" action="delete.php">
        <input type="hidden" name="id" value="<?php echo (int) $record['id']; ?>">
        <button type="submit">Confirm Delete</button>
        <a href="index.php">Cancel</a>
    </form>
<?php endif; ?>
</body>
</html>
