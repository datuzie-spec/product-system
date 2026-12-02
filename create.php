<?php
require_once 'config.php';

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$errors = [];
$values = [
    'product_name' => '',
    'category' => '',
    'price' => '',
    'stock' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($values) as $field) {
        $values[$field] = (isset($_POST[$field]) && is_string($_POST[$field]))
            ? trim($_POST[$field]) : '';
    }

    // Required fields (trimmed, so spaces alone are rejected).
    if ($values['product_name'] === '') {
        $errors[] = 'Product Name is required.';
    }
    if (mb_strlen($values['product_name'], 'UTF-8') > 100) {
        $errors[] = 'Product Name must be at most 100 characters.';
    }
    if ($values['category'] === '') {
        $errors[] = 'Category is required.';
    }
    if (mb_strlen($values['category'], 'UTF-8') > 50) {
        $errors[] = 'Category must be at most 50 characters.';
    }
    if ($values['price'] === '') {
        $errors[] = 'Price is required.';
    }
    if ($values['stock'] === '') {
        $errors[] = 'Stock is required.';
    }
    // Case rule: price >= 0 with at most two decimal places.
    if ($values['price'] !== '' && !preg_match('/^[0-9]{1,8}(\.[0-9]{1,2})?$/', $values['price'])) {
        $errors[] = 'Price must be a number of 0 or more with at most two decimal places.';
    }
    // Case rule: stock must be a whole number >= 0.
    if ($values['stock'] !== '' && !preg_match('/^[0-9]{1,9}$/', $values['stock'])) {
        $errors[] = 'Stock must be a whole number of 0 or more.';
    }

    if (count($errors) === 0) {
        $stmt = $pdo->prepare('INSERT INTO products (product_name, category, price, stock) VALUES (:product_name, :category, :price, :stock)');
        $stmt->execute([
            ':product_name' => $values['product_name'],
            ':category' => $values['category'],
            ':price' => $values['price'],
            ':stock' => $values['stock']
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Product</title>
</head>
<body>
    <h1>Add Product</h1>

<?php if ($errors): ?>
    <ul style="color: red;">
<?php foreach ($errors as $error): ?>
        <li><?php echo e($error); ?></li>
<?php endforeach; ?>
    </ul>
<?php endif; ?>

    <form method="post" action="create.php">
    <p>
        <label for="product_name">Product Name:</label><br>
        <input type="text" id="product_name" name="product_name" value="<?php echo e($values['product_name']); ?>" maxlength="100" required>
    </p>
    <p>
        <label for="category">Category:</label><br>
        <input type="text" id="category" name="category" value="<?php echo e($values['category']); ?>" maxlength="50" required>
    </p>
    <p>
        <label for="price">Price:</label><br>
        <input type="number" id="price" name="price" value="<?php echo e($values['price']); ?>" min="0" step="0.01" required>
    </p>
    <p>
        <label for="stock">Stock:</label><br>
        <input type="number" id="stock" name="stock" value="<?php echo e($values['stock']); ?>" min="0" step="1" required>
    </p>
        <button type="submit">Save</button>
        <a href="index.php">Cancel</a>
    </form>

    <p><a href="index.php">Back</a></p>
</body>
</html>
