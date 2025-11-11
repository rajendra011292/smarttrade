<?php

ob_start();
?>
<h1>View Position</h1>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
