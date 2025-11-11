<?php

ob_start();
?>
<h1>Edit Plan</h1>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
