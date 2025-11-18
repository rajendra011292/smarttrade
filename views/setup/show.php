

<div class="container mx-auto px-4 py-8">
    <!-- Header with title and actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white"><?= htmlspecialchars($setup['name'] ?? 'Trading Setup') ?></h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Created on <?= date('M j, Y', strtotime($setup['created_at'] ?? 'now')) ?>
                <?php if (!empty($setup['updated_at']) && $setup['updated_at'] !== $setup['created_at']): ?>
                    • Last updated <?= date('M j, Y', strtotime($setup['updated_at'])) ?>
                <?php endif; ?>
            </p>
        </div>
        <div class="mt-4 md:mt-0 flex space-x-2">
            <a href="/setup/<?= $setup['id'] ?? '' ?>/edit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Edit Setup
            </a>
            <a href="/setup" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:bg-gray-600">
                Back to List
            </a>
            <a href="/setup/<?= $setup['id'] ?? '' ?>/delete" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                Delete Setup
            </a>
        </div>
    </div>


    <!-- Main content grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left column -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Setup Overview -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Setup Overview</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Primary Timeframe</p>
                        <p class="mt-1 text-sm text-gray-900 dark:text-white">
                            <?= !empty($setup['primary_timeframe']) ? htmlspecialchars($setup['primary_timeframe']) : 'Not specified' ?>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Confirmation Timeframe</p>
                        <p class="mt-1 text-sm text-gray-900 dark:text-white">
                            <?= !empty($setup['confirmation_timeframe']) ? htmlspecialchars($setup['confirmation_timeframe']) : 'Not specified' ?>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Risk Percentage</p>
                        <p class="mt-1 text-sm text-gray-900 dark:text-white">
                            <?= isset($setup['risk_percentage']) ? htmlspecialchars($setup['risk_percentage']) . '%' : 'Not specified' ?>
                        </p>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Chart Pattern</p>
                        <p class="mt-1 text-sm text-gray-900 dark:text-white">
                            <?= !empty($setup['chart_pattern']) ? htmlspecialchars($setup['chart_pattern']) : 'Not specified' ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Entry Criteria -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Entry Criteria</h2>
                <div class="prose max-w-none text-gray-600 dark:text-gray-300">
                    <?= !empty($setup['entry_criteria']) ? nl2br(htmlspecialchars($setup['entry_criteria'])) : '<p class="text-gray-400 italic">No entry criteria specified.</p>' ?>
                </div>
            </div>

            <!-- Risk Management -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Risk Management</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-md font-medium text-gray-900 dark:text-white mb-2">Stop Loss</h3>
                        <div class="prose max-w-none text-gray-600 dark:text-gray-300">
                            <?= !empty($setup['stop_loss']) ? nl2br(htmlspecialchars($setup['stop_loss'])) : '<p class="text-gray-400 italic">No stop loss specified.</p>' ?>
                        </div>
                    </div>
                    <div>
                        <h3 class="text-md font-medium text-gray-900 dark:text-white mb-2">Take Profit</h3>
                        <div class="prose max-w-none text-gray-600 dark:text-gray-300">
                            <?= !empty($setup['take_profit']) ? nl2br(htmlspecialchars($setup['take_profit'])) : '<p class="text-gray-400 italic">No take profit specified.</p>' ?>
                        </div>
                    </div>
                    <?php if (!empty($setup['risk_notes'])): ?>
                    <div class="md:col-span-2">
                        <h3 class="text-md font-medium text-gray-900 dark:text-white mb-2">Risk Notes</h3>
                        <div class="prose max-w-none text-gray-600 dark:text-gray-300">
                            <?= nl2br(htmlspecialchars($setup['risk_notes'])) ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Invalidation Criteria -->
            <?php if (!empty($setup['invalidation_criteria'])): ?>
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Invalidation Criteria</h2>
                <div class="prose max-w-none text-gray-600 dark:text-gray-300">
                    <?= nl2br(htmlspecialchars($setup['invalidation_criteria'])) ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Description -->
            <?php if (!empty($setup['description'])): ?>
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Additional Notes</h2>
                <div class="prose max-w-none text-gray-600 dark:text-gray-300">
                    <?= nl2br(htmlspecialchars($setup['description'])) ?>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Right column -->
        <div class="space-y-6">
            <!-- Market Conditions -->
            <?php if (!empty($setup['market_conditions'])): ?>
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Market Conditions</h2>
                <ul class="space-y-2">
                    <?php foreach ($setup['market_conditions'] as $condition): ?>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-sm text-gray-700 dark:text-gray-300"><?= htmlspecialchars($condition) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Indicators -->
            <?php if (!empty($setup['indicators'])): ?>
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Indicators</h2>
                <ul class="space-y-2">
                    <?php foreach ($setup['indicators'] as $indicator): ?>
                        <li class="flex items-start">
                            <svg class="h-5 w-5 text-blue-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            <span class="text-sm text-gray-700 dark:text-gray-300"><?= htmlspecialchars($indicator) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Checklist -->
            <?php if (!empty($setup['checklist'])): ?>
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Checklist</h2>
                <ul class="space-y-3">
                    <?php foreach ($setup['checklist'] as $item): ?>
                        <li class="flex items-start">
                            <input type="checkbox" class="mt-1 h-4 w-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500" id="checklist-<?= htmlspecialchars(str_replace(' ', '-', strtolower($item))) ?>">
                            <label for="checklist-<?= htmlspecialchars(str_replace(' ', '-', strtolower($item))) ?>" class="ml-3 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                <?= htmlspecialchars($item) ?>
                            </label>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Pattern Description -->
            <?php if (!empty($setup['pattern_description'])): ?>
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Pattern Description</h2>
                <div class="prose max-w-none text-sm text-gray-600 dark:text-gray-300">
                    <?= nl2br(htmlspecialchars($setup['pattern_description'])) ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

