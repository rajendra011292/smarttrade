<?php

ob_start();
?>
<h1>Positions</h1>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
