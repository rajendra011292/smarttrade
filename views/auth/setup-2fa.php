<?php
$csrf_token = $_SESSION['csrf_token'] ?? '';
$qr_code = $_SESSION['qr_code'] ?? '';
$secret = $_SESSION['secret'] ?? '';
?>

<div>
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Enable Two-Factor Authentication</h2>
        <p class="text-gray-600 dark:text-gray-400">Secure your account with 2FA</p>
    </div>

    <!-- Step 1 -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Step 1: Scan QR Code</h3>
        <div class="p-6 bg-gray-100 dark:bg-gray-700 rounded-lg text-center mb-4">
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                Scan this QR code with your authenticator app (Google Authenticator, Authy, etc.)
            </p>
            <div class="inline-block p-4 bg-white rounded-lg">
                <!-- QR Code Image would be generated here -->
                <div class="w-48 h-48 bg-gray-200 flex items-center justify-center rounded">
                    <span class="text-gray-500">QR Code</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Step 2 -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Step 2: Or Enter Manually</h3>
        <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg mb-4">
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Manual Entry Code:</p>
            <div class="flex items-center gap-2">
                <code class="flex-1 p-3 bg-white dark:bg-gray-600 rounded border border-gray-200 dark:border-gray-500 font-mono text-lg">
                    <?php echo htmlspecialchars($secret); ?>
                </code>
                <button type="button" class="px-3 py-2 text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 font-medium">
                    Copy
                </button>
            </div>
        </div>
    </div>

    <!-- Step 3 -->
    <div class="mb-8">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Step 3: Verify & Save Backup Codes</h3>
        <form method="POST" action="/auth/confirm-2fa" class="space-y-4">
            <input type="hidden" name="_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
            
            <div>
                <label for="code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Enter 6-digit code from your app
                </label>
                <input 
                    type="text" 
                    id="code" 
                    name="code" 
                    required
                    maxlength="6"
                    inputmode="numeric"
                    placeholder="000000"
                    class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 text-center text-2xl font-mono focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                >
            </div>

            <!-- Warning -->
            <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
                <p class="text-sm text-amber-700 dark:text-amber-300">
                    <strong>Important:</strong> Save your backup codes in a safe place. You'll need them if you lose access to your authenticator app.
                </p>
            </div>

            <button 
                type="submit"
                class="w-full py-3 px-4 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-lg transition-all transform hover:scale-105"
            >
                Enable 2FA
            </button>
        </form>
    </div>
</div>