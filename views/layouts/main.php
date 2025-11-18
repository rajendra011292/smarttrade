<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartTrade - Trading Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors">
    
    <!-- Navbar -->
    <?php require_once __DIR__ . '/../components/navbar.php'; ?>
    
    <!-- Flash Messages -->
    <?php require_once __DIR__ . '/../components/flash-messages.php'; ?>
    
    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        <?php echo $content ?? ''; ?>
    </main>
    
    <!-- Footer -->
    <?php require_once __DIR__ . '/../components/footer.php'; ?>
    
    <script src="/js/app.js"></script>
</body>
</html>