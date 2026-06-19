<?php
// Author: HAMAILI Ahmed-IMAD
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/layout.php';
page_header('Person-Item Allocation System');
?>
<p>This small PHP application is used to test PostgreSQL, Nginx, PHP-FPM and Kubernetes service exposure.</p>
<div class="nav">
    <a href="add_person.php">Add a person</a>
    <a href="add_item.php">Add an item</a>
    <a href="allocate_item.php">Allocate an item to a person</a>
    <a href="show_alloc.php">Show allocations</a>
</div>
<?php page_footer(); ?>
