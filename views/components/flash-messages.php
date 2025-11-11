<?php
if (isset($_SESSION['flash'])):
    $flash = $_SESSION['flash'];
    $type = $flash['type'] ?? 'info';
    $bgColor = match($type) {
        'success' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-100',
        'error' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-100',
        'warning' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-100',
        default => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-100'
    };
?>
<div class="container mx-auto px-4 mt-4">
    <div class="p-4 rounded-lg <?php echo $bgColor; ?>">
        <?php echo htmlspecialchars($flash['message'] ?? ''); ?>
    </div>
</div>
<?php
    unset($_SESSION['flash']);
endif;
?>