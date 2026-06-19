<?php
// Author: HAMAILI Ahmed-IMAD
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/layout.php';

$rows = db()->query(
    'SELECT p.last_name, p.first_name, i.name AS item_name, a.quantity
     FROM allocations a
     JOIN persons p ON p.id = a.person_id
     JOIN items i ON i.id = a.item_id
     ORDER BY p.last_name, p.first_name, i.name'
)->fetchAll();

page_header('Allocations');
?>
<?php if (!$rows): ?>
    <p>No allocation has been saved yet.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Item</th>
                <th>Quantity</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= h($row['last_name']) ?></td>
                    <td><?= h($row['first_name']) ?></td>
                    <td><?= h($row['item_name']) ?></td>
                    <td><?= h((string) $row['quantity']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<?php page_footer(); ?>
