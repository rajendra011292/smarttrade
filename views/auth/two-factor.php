<?php
$csrf_token = $_SESSION['csrf_token'] ?? '';
$error = $_SESSION['flash']['message'] ?? '';
$error_type = $_SESSION['flash']['type'] ?? '';
?>

<div>
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Two-Factor Authentication</h2>
        <p class="text-gray-600 dark:text-gray-400">Enter the 6-digit code from your authenticator app</p>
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
    <form method="POST" action="/auth/verify-2fa" class="space-y-6">
        <!-- CSRF Token -->
        <input type="hidden" name="_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

        <!-- Code Input -->
        <div>
            <label for="code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Verification Code
            </label>
            <div class="flex gap-2 justify-center">
                <input 
                    type="text" 
                    id="code" 
                    name="code" 
                    required
                    maxlength="6"
                    inputmode="numeric"
                    placeholder="000000"
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 text-center text-2xl font-mono tracking-widest focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                >
            </div>
        </div>

        <!-- Info -->
        <div class="p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
            <p class="text-sm text-blue-700 dark:text-blue-300">
                Open your authenticator app and enter the 6-digit code shown.
            </p>
        </div>

        <!-- Submit Button -->
        <button 
            type="submit"
            class="w-full py-3 px-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold rounded-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
        >
            Verify Code
        </button>
    </form>

    <!-- Divider -->
    <div class="mt-8 relative">
        <div class="absolute inset-0 flex items-center">
            <div class="w-full border-t border-gray-300 dark:border-gray-600"></div>
        </div>
        <div class="relative flex justify-center text-sm">
            <span class="px-2 bg-white dark:bg-gray-800 text-gray-600 dark:text-gray-400">Alternative options</span>
        </div>
    </div>

    <!-- Alternative Method -->
    <div class="mt-8 space-y-3">
        <a href="/auth/backup-codes" class="block p-4 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 text-center transition-colors text-blue-600 dark:text-blue-400 font-medium">
            Use Backup Code
        </a>
    </div>
</div>
