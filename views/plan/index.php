<?php

ob_start();
?>
<h1>Plans</h1>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
