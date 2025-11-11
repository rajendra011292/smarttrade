<?php

ob_start();
?>
<h1>Setups</h1>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
