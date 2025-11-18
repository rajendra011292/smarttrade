<div>
    <!-- Page Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">Trading Plans</h1>
            <p class="text-gray-600 dark:text-gray-400">Manage your trading plans and strategies</p>
        </div>
        <a href="/plan/create" class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-lg font-semibold transition-all transform hover:scale-105">
            + Create Plan
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-l-4 border-blue-600">
            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Plans</p>
            <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1"><?php echo $stats['total_plans'] ?? 0; ?></p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-l-4 border-amber-600">
            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Planned</p>
            <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1"><?php echo $stats['planned'] ?? 0; ?></p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-l-4 border-green-600">
            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Executed</p>
            <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1"><?php echo $stats['executed'] ?? 0; ?></p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 border-l-4 border-red-600">
            <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Avg RR</p>
            <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1"><?php echo number_format($stats['avg_rr'] ?? 0, 2); ?></p>
        </div>
    </div>

    <!-- Filters and Search -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <div class="flex flex-col md:flex-row gap-4 items-center">
            <form method="GET" action="/plan" class="flex-1 flex gap-2">
                <input 
                    type="text" 
                    name="search" 
                    placeholder="Search symbol or sector..." 
                    value="<?php echo htmlspecialchars($search); ?>"
                    class="flex-1 px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                    Search
                </button>
            </form>
        </div>

        <!-- Status Filter Chips -->
        <div class="mt-4 flex flex-wrap gap-2">
            <a href="/plan" class="px-4 py-2 rounded-full text-sm font-medium transition-colors <?php echo empty($status) ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white hover:bg-gray-300 dark:hover:bg-gray-600'; ?>">
                All
            </a>
            <a href="/plan#status=planned" class="px-4 py-2 rounded-full text-sm font-medium transition-colors <?php echo $status === 'planned' ? 'bg-amber-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white hover:bg-gray-300 dark:hover:bg-gray-600'; ?>">
                Planned
            </a>
            <a href="/plan#status=executed" class="px-4 py-2 rounded-full text-sm font-medium transition-colors <?php echo $status === 'executed' ? 'bg-green-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white hover:bg-gray-300 dark:hover:bg-gray-600'; ?>">
                Executed
            </a>
            <a href="/plan#status=cancelled" class="px-4 py-2 rounded-full text-sm font-medium transition-colors <?php echo $status === 'cancelled' ? 'bg-red-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white hover:bg-gray-300 dark:hover:bg-gray-600'; ?>">
                Cancelled
            </a>
        </div>
    </div>

    <!-- Plans Table -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <?php if (empty($plans)): ?>
            <div class="text-center py-12">
                <svg class="w-12 h-12 mx-auto text-gray-400 dark:text-gray-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                </svg>
                <p class="text-gray-600 dark:text-gray-400 mb-4">No plans yet. Create your first trading plan!</p>
                <a href="/plan/create" class="inline-block px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition-colors">
                    Create Plan
                </a>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Symbol</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Timeframe</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Entry</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">RR</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Confidence</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Created</th>
                            <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <?php foreach ($plans as $plan): ?>
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="font-semibold text-gray-900 dark:text-white"><?php echo htmlspecialchars($plan['symbol']); ?></span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                                    <?php echo htmlspecialchars($plan['timeframe']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                    ₹<?php echo number_format($plan['entry_price'], 2); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-200 rounded-full text-sm font-medium">
                                        <?php echo number_format($plan['reward_ratio'], 2); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php 
                                        $conf = $plan['confidence_level'] ?? 0;
                                        $confColor = $conf >= 4 ? 'green' : ($conf >= 3 ? 'yellow' : 'red');
                                    ?>
                                    <span class="px-3 py-1 bg-<?php echo $confColor; ?>-100 dark:bg-<?php echo $confColor; ?>-900 text-<?php echo $confColor; ?>-700 dark:text-<?php echo $confColor; ?>-200 rounded-full text-sm font-medium">
                                        <?php echo $conf; ?>/5
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <?php 
                                        $statusColors = [
                                            'planned' => 'amber',
                                            'executed' => 'green',
                                            'cancelled' => 'red'
                                        ];
                                        $statusColor = $statusColors[$plan['status']] ?? 'gray';
                                    ?>
                                    <span class="px-3 py-1 bg-<?php echo $statusColor; ?>-100 dark:bg-<?php echo $statusColor; ?>-900 text-<?php echo $statusColor; ?>-700 dark:text-<?php echo $statusColor; ?>-200 rounded-full text-xs font-semibold uppercase">
                                        <?php echo $plan['status']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">
                                    <?php echo date('M d, Y', strtotime($plan['created_at'])); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="flex gap-2 justify-end">
                                        <a href="/plan/<?php echo $plan['id']; ?>" class="px-3 py-1 bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-200 rounded text-sm font-medium hover:bg-blue-200 dark:hover:bg-blue-800 transition-colors">
                                            View
                                        </a>
                                        <?php if ($plan['status'] === 'planned'): ?>
                                            <a href="/plan/<?php echo $plan['id']; ?>/edit" class="px-3 py-1 bg-amber-100 dark:bg-amber-900 text-amber-700 dark:text-amber-200 rounded text-sm font-medium hover:bg-amber-200 dark:hover:bg-amber-800 transition-colors">
                                                Adjust
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <span class="text-sm text-gray-600 dark:text-gray-400">
                        Page <?php echo $page; ?> of <?php echo $total_pages; ?> (<?php echo $total; ?> total)
                    </span>
                    <div class="flex gap-2">
                        <?php if ($page > 1): ?>
                            <a href="/plan?page=<?php echo $page - 1; ?>" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                                Previous
                            </a>
                        <?php endif; ?>
                        <?php if ($page < $total_pages): ?>
                            <a href="/plan?page=<?php echo $page + 1; ?>" class="px-4 py-2 bg-gray-200 dark:bg-gray-700 text-gray-900 dark:text-white rounded hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors">
                                Next
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>