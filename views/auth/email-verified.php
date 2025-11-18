<?php
$user_name = $_SESSION['user_name'] ?? 'User';
?>

<div>
    <!-- Header -->
    <div class="mb-8 text-center">
        <div class="mb-4">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 dark:bg-green-900">
                <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
            </div>
        </div>
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Email Verified!</h2>
        <p class="text-gray-600 dark:text-gray-400">Your account is now fully activated</p>
    </div>

    <!-- Welcome Message -->
    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-6 mb-6">
        <p class="text-green-700 dark:text-green-300">
            Welcome to SmartTrade, <strong><?php echo htmlspecialchars($user_name); ?></strong>! 
            Your account is ready to use. Start creating trading setups and plans to manage your trades effectively.
        </p>
    </div>

    <!-- Quick Start Guides -->
    <div class="space-y-3 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Quick Start:</h3>
        
        <a href="/setup/create" class="block p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="font-medium text-gray-900 dark:text-white">Create Your First Setup</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Define your trading setup and conditions</p>
                </div>
                <svg class="w-5 h-5 text-gray-400 dark:text-gray-600 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
        </a>

        <a href="/plan/create" class="block p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="font-medium text-gray-900 dark:text-white">Create Trading Plan</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Plan your next trade with entry and exit rules</p>
                </div>
                <svg class="w-5 h-5 text-gray-400 dark:text-gray-600 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
        </a>

        <a href="/market" class="block p-4 border border-gray-200 dark:border-gray-700 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8L5.257 19.393A2 2 0 005 20h14a2 2 0 002-2V7z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="font-medium text-gray-900 dark:text-white">Check Market Overview</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">View market trends and sector analysis</p>
                </div>
                <svg class="w-5 h-5 text-gray-400 dark:text-gray-600 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
        </a>
    </div>

    <!-- CTA Button -->
    <a href="/dashboard" class="block w-full py-3 px-4 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-lg text-center transition-all transform hover:scale-105">
        Go to Dashboard
    </a>

    <!-- Footer Link -->
    <div class="mt-6 text-center">
        <p class="text-sm text-gray-600 dark:text-gray-400">
            Need help? Check our <a href="#" class="text-blue-600 dark:text-blue-400 hover:underline">documentation</a>
        </p>
    </div>
</div>