<?php
// Author: HAMAILI Ahmed-IMAD
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/layout.php';

$message = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $age = trim($_POST['age'] ?? '');

    if ($firstName === '' || $lastName === '') {
        $error = 'First name and last name are required.';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO persons (first_name, last_name, age) VALUES (:first_name, :last_name, :age)');
            $stmt->execute([
                ':first_name' => $firstName,
                ':last_name' => $lastName,
                ':age' => $age === '' ? null : (int) $age,
            ]);
            $message = 'Person added successfully.';
        } catch (Throwable $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

page_header('Add a New Person');
if ($message) echo '<p class="ok">' . h($message) . '</p>';
if ($error) echo '<p class="error">' . h($error) . '</p>';
?>
<form method="post">
    <label>First Name</label>
    <input name="first_name" required>

    <label>Last Name</label>
    <input name="last_name" required>

    <label>Age</label>
    <input name="age" type="number" min="0">

    <button type="submit">Add Person</button>
</form>
<?php page_footer(); ?>
