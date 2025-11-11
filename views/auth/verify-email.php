<?php
$csrf_token = $_SESSION['csrf_token'] ?? '';
$user_email = $_SESSION['user_email'] ?? 'your email';
$error = $_SESSION['flash']['message'] ?? '';
$error_type = $_SESSION['flash']['type'] ?? '';
?>

<div>
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Verify Your Email</h2>
        <p class="text-gray-600 dark:text-gray-400">We've sent a verification link to your email</p>
    </div>

    <!-- Email Sent Message -->
    <div class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
        <div class="flex">
            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd"></path>
            </svg>
            <div class="ml-3">
                <p class="text-sm font-medium text-blue-700 dark:text-blue-300">
                    Verification email sent
                </p>
                <p class="text-sm text-blue-600 dark:text-blue-200 mt-1">
                    Check your inbox at <strong><?php echo htmlspecialchars($user_email); ?></strong>
                </p>
            </div>
        </div>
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

    <!-- Instructions -->
    <div class="space-y-4 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">What to do next:</h3>
        <ol class="list-decimal list-inside space-y-2 text-gray-600 dark:text-gray-400">
            <li>Check your email inbox (and spam folder)</li>
            <li>Click the verification link in the email</li>
            <li>Your account will be fully activated</li>
        </ol>
    </div>

    <!-- Resend Email Form -->
    <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg mb-6">
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
            Didn't receive the email?
        </p>
        <form method="POST" action="/auth/resend-verification">
            <input type="hidden" name="_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
            <button 
                type="submit"
                class="w-full py-2 px-4 bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300 font-semibold rounded-lg hover:bg-blue-200 dark:hover:bg-blue-800 transition-colors"
            >
                Resend Verification Email
            </button>
        </form>
    </div>

    <!-- Tips -->
    <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
        <p class="text-sm text-amber-700 dark:text-amber-300">
            <strong>Tip:</strong> Check your spam or promotions folder if you don't see the email in your inbox. Add us to your contacts to prevent future emails from going to spam.
        </p>
    </div>

    <!-- Logout Link -->
    <div class="mt-8 text-center">
        <a href="/auth/logout" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white">
            Not <?php echo htmlspecialchars($user_email); ?>? <span class="text-blue-600 dark:text-blue-400 hover:underline">Use a different account</span>
        </a>
    </div>
</div>