<?php
// Author: HAMAILI Ahmed-IMAD
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/layout.php';

$pdo = db();
$message = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $personId = (int) ($_POST['person_id'] ?? 0);
    $itemId = (int) ($_POST['item_id'] ?? 0);
    $quantity = max(1, (int) ($_POST['quantity'] ?? 1));

    try {
        $stmt = $pdo->prepare(
            'INSERT INTO allocations (person_id, item_id, quantity)
             VALUES (:person_id, :item_id, :quantity)
             ON CONFLICT (person_id, item_id)
             DO UPDATE SET quantity = allocations.quantity + EXCLUDED.quantity'
        );
        $stmt->execute([
            ':person_id' => $personId,
            ':item_id' => $itemId,
            ':quantity' => $quantity,
        ]);
        $message = 'Allocation saved successfully.';
    } catch (Throwable $e) {
        $error = 'Database error: ' . $e->getMessage();
    }
}

$persons = $pdo->query('SELECT id, first_name, last_name FROM persons ORDER BY last_name, first_name')->fetchAll();
$items = $pdo->query('SELECT id, name FROM items ORDER BY name')->fetchAll();

page_header('Allocate Item to a Person');
if ($message) echo '<p class="ok">' . h($message) . '</p>';
if ($error) echo '<p class="error">' . h($error) . '</p>';
?>
<form method="post">
    <label>Person</label>
    <select name="person_id" required>
        <?php foreach ($persons as $person): ?>
            <option value="<?= h((string) $person['id']) ?>"><?= h($person['first_name'] . ' ' . $person['last_name']) ?></option>
        <?php endforeach; ?>
    </select>

    <label>Item</label>
    <select name="item_id" required>
        <?php foreach ($items as $item): ?>
            <option value="<?= h((string) $item['id']) ?>"><?= h($item['name']) ?></option>
        <?php endforeach; ?>
    </select>

    <label>Quantity</label>
    <input name="quantity" type="number" min="1" value="1" required>

    <button type="submit">Allocate Item</button>
</form>
<?php page_footer(); ?>
