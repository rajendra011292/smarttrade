<?php

ob_start();
?>
<h1>Analysis Dashboard</h1>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
