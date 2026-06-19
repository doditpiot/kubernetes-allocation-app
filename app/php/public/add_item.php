<?php
// Author: HAMAILI Ahmed-IMAD
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/layout.php';

$message = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name === '') {
        $error = 'Item name is required.';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO items (name) VALUES (:name) ON CONFLICT (name) DO NOTHING');
            $stmt->execute([':name' => $name]);
            $message = 'Item saved successfully.';
        } catch (Throwable $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

page_header('Add a New Item');
if ($message) echo '<p class="ok">' . h($message) . '</p>';
if ($error) echo '<p class="error">' . h($error) . '</p>';
?>
<form method="post">
    <label>Item Name</label>
    <input name="name" required>
    <button type="submit">Add Item</button>
</form>
<?php page_footer(); ?>
