<?php
$csrf_token = $_SESSION['csrf_token'] ?? '';
$token = $_GET['token'] ?? '';
$error = $_SESSION['flash']['message'] ?? '';
$error_type = $_SESSION['flash']['type'] ?? '';
?>

<div>
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Create New Password</h2>
        <p class="text-gray-600 dark:text-gray-400">Enter your new password below</p>
    </div>

    <!-- Error Message -->
    <?php if (!empty($error) && $error_type === 'error'): ?>
    <div class="mb-6 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg" role="alert">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-red-600 dark:text-red-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
            </svg>
            <span class="text-red-700 dark:text-red-200 font-medium"><?php echo htmlspecialchars($error); ?></span>
        </div>
    </div>
    <?php endif; ?>

    <!-- Form -->
    <form method="POST" action="/auth/reset-password" class="space-y-6">
        <!-- CSRF Token -->
        <input type="hidden" name="_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
        
        <!-- Reset Token -->
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

        <!-- Password Input -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                New Password
            </label>
            <input 
                type="password" 
                id="password" 
                name="password" 
                required
                placeholder="••••••••"
                minlength="8"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
            >
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Minimum 8 characters</p>
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirm" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Confirm Password
            </label>
            <input 
                type="password" 
                id="password_confirm" 
                name="password_confirm" 
                required
                placeholder="••••••••"
                minlength="8"
                class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
            >
        </div>

        <!-- Password Requirements -->
        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
            <p class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password requirements:</p>
            <ul class="text-sm text-gray-600 dark:text-gray-400 space-y-1">
                <li>✓ At least 8 characters</li>
                <li>✓ Mix of uppercase and lowercase</li>
                <li>✓ At least one number</li>
                <li>✓ Avoid common passwords</li>
            </ul>
        </div>

        <!-- Submit Button -->
        <button 
            type="submit"
            class="w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
        >
            Reset Password
        </button>
    </form>

    <!-- Back to Login -->
    <div class="mt-8 text-center">
        <a href="/auth/login" class="inline-flex items-center text-blue-600 dark:text-blue-400 font-semibold hover:text-blue-700 dark:hover:text-blue-300 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Login
        </a>
    </div>
</div>