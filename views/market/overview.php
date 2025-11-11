<?php

ob_start();
?>
<h1>Market Overview</h1>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
