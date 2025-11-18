<div class="container mx-auto px-4 py-8">
    <!-- Header with Back Button -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                <?php echo htmlspecialchars($position['symbol']); ?> #<?php echo htmlspecialchars($position['id']); ?>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ml-2 
                    <?php echo $position['status'] === 'open' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200'; ?>">
                    <?php echo ucfirst(htmlspecialchars($position['status'])); ?>
                </span>
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Created <?php echo date('M j, Y g:i A', strtotime($position['created_at'])); ?>
            </p>
        </div>
        <a href="/position" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Back to Positions
        </a>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">
            <p><?php echo htmlspecialchars($_SESSION['success']);
                unset($_SESSION['success']); ?></p>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">
            <p><?php echo htmlspecialchars($_SESSION['error']);
                unset($_SESSION['error']); ?></p>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column: Trade Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Trade Summary Card -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden rounded-lg">
                <div class="px-4 py-5 sm:px-6 bg-gray-50 dark:bg-gray-700">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                        Trade Summary
                    </h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500 dark:text-gray-400">
                        Key details about this position
                    </p>
                </div>
                <div class="border-t border-gray-200 dark:border-gray-700">
                    <dl>
                        <div class="bg-gray-50 dark:bg-gray-800 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Symbol</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2 font-mono">
                                <?php echo htmlspecialchars($position['symbol']); ?>
                                <span class="text-xs text-gray-500 dark:text-gray-400 ml-2">
                                    (<?php echo htmlspecialchars($position['sector'] ?? 'N/A'); ?>)
                                </span>
                            </dd>
                        </div>
                        <div class="bg-white dark:bg-gray-700 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Timeframe</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                                <?php echo htmlspecialchars($position['timeframe']); ?>
                            </dd>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-800 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Market Conditions</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                                <?php echo htmlspecialchars($position['market_conditions'] ?? 'N/A'); ?>
                            </dd>
                        </div>
                        <div class="bg-white dark:bg-gray-700 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Market Bias</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                                <?php echo htmlspecialchars(ucfirst($position['market_bias'] ?? 'N/A')); ?>
                            </dd>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-800 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Execution Reason</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                                <?php echo nl2br(htmlspecialchars($position['execution_reason'])); ?>
                            </dd>
                        </div>
                        <div class="bg-white dark:bg-gray-700 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Execution Date</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                                <?php echo date('M j, Y', strtotime($position['execution_date'])); ?>
                            </dd>
                        </div>
                        <?php if ($position['status'] === 'closed'): ?>
                            <div class="bg-gray-50 dark:bg-gray-800 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Exit Reason</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                                    <?php echo nl2br(htmlspecialchars($position['exit_reason'] ?? 'N/A')); ?>
                                </dd>
                            </div>
                            <div class="bg-white dark:bg-gray-700 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Exit Date</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                                    <?php echo $position['exit_date'] ? date('M j, Y', strtotime($position['exit_date'])) : 'N/A'; ?>
                                </dd>
                            </div>
                        <?php endif; ?>
                    </dl>
                </div>
            </div>

            <!-- Entry & Exit Points -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden rounded-lg">
                <div class="px-4 py-5 sm:px-6 bg-gray-50 dark:bg-gray-700">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                        Entry & Exit Points
                    </h3>
                </div>
                <div class="border-t border-gray-200 dark:border-gray-700">
                    <dl>
                        <div class="bg-white dark:bg-gray-800 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Entry Price</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2 font-mono">
                                <?php echo number_format($position['entry_price'], 2); ?>
                            </dd>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Stop Loss</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2 font-mono">
                                <?php echo number_format($position['stop_loss'], 2); ?>
                                <span class="text-xs text-<?php echo $position['stop_loss'] < $position['entry_price'] ? 'red' : 'green'; ?>-600 dark:text-<?php echo $position['stop_loss'] < $position['entry_price'] ? 'red' : 'green'; ?>-400 ml-2">
                                    (<?php echo $position['stop_loss'] < $position['entry_price'] ? 'Below' : 'Above'; ?> Entry: <?php
                                                                                                                                    $diff = abs($position['entry_price'] - $position['stop_loss']);
                                                                                                                                    echo number_format($diff, 2);
                                                                                                                                    ?>)
                                </span>
                            </dd>
                        </div>
                        <div class="bg-white dark:bg-gray-800 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Take Profit</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2 font-mono">
                                <?php echo number_format($position['take_profit'], 2); ?>
                                <span class="text-xs text-<?php echo $position['take_profit'] > $position['entry_price'] ? 'green' : 'red'; ?>-600 dark:text-<?php echo $position['take_profit'] > $position['entry_price'] ? 'green' : 'red'; ?>-400 ml-2">
                                    (<?php echo $position['take_profit'] > $position['entry_price'] ? 'Above' : 'Below'; ?> Entry: <?php
                                                                                                                                    $diff = abs($position['take_profit'] - $position['entry_price']);
                                                                                                                                    echo number_format($diff, 2);
                                                                                                                                    ?>)
                                </span>
                            </dd>
                        </div>
                        <?php if ($position['status'] === 'closed'): ?>
                            <div class="bg-gray-50 dark:bg-gray-700 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Exit Price</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2 font-mono">
                                    <?php echo number_format($position['exit_price'], 2); ?>
                                    <?php if ($position['exit_price'] > 0): ?>
                                        <span class="text-xs <?php echo $position['profit_loss'] >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'; ?> ml-2">
                                            (<?php echo $position['profit_loss'] >= 0 ? '+' : ''; ?><?php echo number_format($position['profit_loss'], 2); ?>
                                            | <?php echo $position['profit_loss_percent'] >= 0 ? '+' : ''; ?><?php echo number_format($position['profit_loss_percent'], 2); ?>%)
                                        </span>
                                    <?php endif; ?>
                                </dd>
                            </div>
                        <?php endif; ?>
                    </dl>
                </div>
            </div>

            <!-- Strategy & Notes -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden rounded-lg">
                <div class="px-4 py-5 sm:px-6 bg-gray-50 dark:bg-gray-700">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                        Strategy & Notes
                    </h3>
                </div>
                <div class="border-t border-gray-200 dark:border-gray-700">
                    <dl>
                        <div class="bg-white dark:bg-gray-800 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Entry Strategy</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                                <?php echo nl2br(htmlspecialchars($position['entry_strategy'] ?? 'N/A')); ?>
                            </dd>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Exit Strategy</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                                <?php echo nl2br(htmlspecialchars($position['exit_strategy'] ?? 'N/A')); ?>
                            </dd>
                        </div>
                        <div class="bg-white dark:bg-gray-800 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Plan Notes</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 sm:col-span-2">
                                <?php echo nl2br(htmlspecialchars($position['plan_note'] ?? 'No notes available.')); ?>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Right Column: Risk & Psychology -->
        <div class="space-y-6">
            <!-- Risk Management -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden rounded-lg">
                <div class="px-4 py-5 sm:px-6 bg-gray-50 dark:bg-gray-700">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                        Risk Management
                    </h3>
                </div>
                <div class="border-t border-gray-200 dark:border-gray-700">
                    <dl>
                        <div class="bg-white dark:bg-gray-800 px-4 py-5 sm:grid sm:grid-cols-2 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Position Size</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 text-right font-mono">
                                <?php echo number_format($position['position_size'], 2); ?> shares
                            </dd>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-5 sm:grid sm:grid-cols-2 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Capital Used</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 text-right font-mono">
                                <?php echo number_format($position['capital_used'], 2); ?>
                            </dd>
                        </div>
                        <div class="bg-white dark:bg-gray-800 px-4 py-5 sm:grid sm:grid-cols-2 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Risk Amount</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 text-right font-mono">
                                <?php echo number_format(($position['capital'] * $position['risk_percent']) / 100, 2); ?>
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    (<?php echo $position['risk_percent']; ?>% of <?php echo number_format($position['capital'], 2); ?>)
                                </span>
                            </dd>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-5 sm:grid sm:grid-cols-2 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Reward:Risk Ratio</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 text-right font-mono">
                                <?php echo number_format($position['reward_ratio'], 2); ?>:1
                            </dd>
                        </div>
                        <div class="bg-white dark:bg-gray-800 px-4 py-5 sm:grid sm:grid-cols-2 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Estimated Profit</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0 text-right font-mono">
                                <?php echo number_format($position['estimated_profit'], 2); ?>
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    (<?php echo number_format(($position['estimated_profit'] / $position['capital_used']) * 100, 2); ?>%)
                                </span>
                            </dd>
                        </div>
                        <?php if ($position['status'] === 'closed'): ?>
                            <div class="bg-gray-50 dark:bg-gray-700 px-4 py-5 sm:grid sm:grid-cols-2 sm:gap-4 sm:px-6">
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Actual P&L</dt>
                                <dd class="mt-1 text-sm <?php echo $position['profit_loss'] >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'; ?> sm:mt-0 text-right font-mono">
                                    <?php echo $position['profit_loss'] >= 0 ? '+' : ''; ?><?php echo number_format($position['profit_loss'], 2); ?>
                                    <span class="text-xs">
                                        (<?php echo $position['profit_loss_percent'] >= 0 ? '+' : ''; ?><?php echo number_format($position['profit_loss_percent'], 2); ?>%)
                                    </span>
                                </dd>
                            </div>
                        <?php endif; ?>
                    </dl>
                </div>
            </div>

            <!-- Psychology -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden rounded-lg">
                <div class="px-4 py-5 sm:px-6 bg-gray-50 dark:bg-gray-700">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                        Psychology
                    </h3>
                </div>
                <div class="border-t border-gray-200 dark:border-gray-700">
                    <dl>
                        <div class="bg-white dark:bg-gray-800 px-4 py-5 sm:grid sm:grid-cols-2 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Confidence Level</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0">
                                <?php if (isset($position['confidence_level'])): ?>
                                    <div class="flex items-center">
                                        <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                                            <div class="bg-<?php
                                                            echo $position['confidence_level'] >= 4 ? 'green' : ($position['confidence_level'] >= 3 ? 'blue' : 'yellow');
                                                            ?>-600 h-2.5 rounded-full" style="width: <?php echo $position['confidence_level'] * 20; ?>%"></div>
                                        </div>
                                        <span class="ml-2 text-xs font-mono">
                                            <?php
                                            $levels = [1 => 'Very Low', 2 => 'Low', 3 => 'Medium', 4 => 'High', 5 => 'Very High'];
                                            echo $levels[$position['confidence_level']] ?? 'N/A';
                                            ?>
                                        </span>
                                    </div>
                                <?php else: ?>
                                    <span class="text-gray-400">Not set</span>
                                <?php endif; ?>
                            </dd>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-5 sm:grid sm:grid-cols-2 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Emotion</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white sm:mt-0">
                                <?php if (isset($position['emotion'])): ?>
                                    <div class="flex items-center">
                                        <div class="w-full bg-gray-200 rounded-full h-2.5 dark:bg-gray-700">
                                            <div class="bg-<?php
                                                            echo $position['emotion'] <= 2 ? 'green' : ($position['emotion'] <= 3 ? 'yellow' : 'red');
                                                            ?>-600 h-2.5 rounded-full" style="width: <?php echo $position['emotion'] * 20; ?>%"></div>
                                        </div>
                                        <span class="ml-2 text-xs font-mono">
                                            <?php
                                            $emotions = [1 => 'Very Fearful', 2 => 'Cautious', 3 => 'Neutral', 4 => 'Confident', 5 => 'Greedy'];
                                            echo $emotions[$position['emotion']] ?? 'N/A';
                                            ?>
                                        </span>
                                    </div>
                                <?php else: ?>
                                    <span class="text-gray-400">Not set</span>
                                <?php endif; ?>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden rounded-lg">
                <div class="px-4 py-5 sm:px-6 bg-gray-50 dark:bg-gray-700">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                        Actions
                    </h3>
                </div>
                <div class="border-t border-gray-200 dark:border-gray-700 px-4 py-5 sm:p-6">
                    <div class="space-y-4">
                        <?php if ($position['status'] === 'open'): ?>
                            <a href="/position/<?php echo $position['id']; ?>/close" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                Close Position
                            </a>
                        <?php endif; ?>

                        <a href="/position/<?php echo $position['id']; ?>/edit" class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white dark:border-gray-600 dark:hover:bg-gray-600">
                            Edit Position
                        </a>

                        <?php if ($position['plan_id']): ?>
                            <a href="/plan/<?php echo $position['plan_id']; ?>" class="w-full flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-white dark:border-gray-600 dark:hover:bg-gray-600">
                                View Original Plan
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Content -->
    <div class="mt-8">
        <div class="bg-white dark:bg-gray-800 shadow overflow-hidden rounded-lg">
            <div class="px-4 py-5 sm:px-6 bg-gray-50 dark:bg-gray-700">
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                    Trade Journal
                </h3>
                <p class="mt-1 max-w-2xl text-sm text-gray-500 dark:text-gray-400">
                    Updates and notes for this position
                </p>
            </div>
            <div class="border-t border-gray-200 dark:border-gray-700 px-4 py-5 sm:p-6">
                <div class="text-center text-gray-500 dark:text-gray-400 py-4">
                    <p>Journal entries will appear here</p>
                    <p class="text-sm mt-2">
                        <a href="#" class="text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300">
                            Add your first journal entry
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>