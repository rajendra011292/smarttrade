<div>
    <!-- Page Header -->
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">Plan: <?php echo htmlspecialchars($plan['symbol']); ?></h1>
            <p class="text-gray-600 dark:text-gray-400">Created on <?php echo date('M d, Y H:i', strtotime($plan['created_at'])); ?></p>
        </div>
        <div class="flex gap-2">
            <?php
                $statusColors = [
                    'planned' => 'amber',
                    'executed' => 'green',
                    'cancelled' => 'red'
                ];
                $statusColor = $statusColors[$plan['status']] ?? 'gray';
            ?>
            <span class="px-4 py-2 bg-<?php echo $statusColor; ?>-100 dark:bg-<?php echo $statusColor; ?>-900 text-<?php echo $statusColor; ?>-700 dark:text-<?php echo $statusColor; ?>-200 rounded-lg text-sm font-semibold uppercase">
                <?php echo $plan['status']; ?>
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            
            <!-- Plan Details -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Plan Details</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Entry Details -->
                    <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-3">Entry Details</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Entry Price:</span>
                                <span class="font-semibold text-gray-900 dark:text-white">₹<?php echo number_format($plan['entry_price'], 2); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Stop Loss:</span>
                                <span class="font-semibold text-red-600 dark:text-red-400">₹<?php echo number_format($plan['stop_loss'], 2); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Take Profit:</span>
                                <span class="font-semibold text-green-600 dark:text-green-400">₹<?php echo number_format($plan['take_profit'], 2); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Risk Matrix -->
                    <div class="p-4 bg-purple-50 dark:bg-purple-900/20 rounded-lg border border-purple-200 dark:border-purple-800">
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-3">Risk Matrix</h3>
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Position Size:</span>
                                <span class="font-semibold text-gray-900 dark:text-white"><?php echo number_format($plan['position_size'], 2); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Capital Used:</span>
                                <span class="font-semibold text-gray-900 dark:text-white">₹<?php echo number_format($plan['capital_used'], 2); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">R:R Ratio:</span>
                                <span class="font-semibold text-blue-600 dark:text-blue-400"><?php echo number_format($plan['reward_ratio'], 2); ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600 dark:text-gray-400">Est. Profit:</span>
                                <span class="font-semibold text-green-600 dark:text-green-400">₹<?php echo number_format($plan['estimated_profit'], 2); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Meta Information -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Timeframe</p>
                        <p class="font-semibold text-gray-900 dark:text-white"><?php echo strtoupper($plan['timeframe']); ?></p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Market Bias</p>
                        <span class="inline-block px-3 py-1 bg-amber-100 dark:bg-amber-900 text-amber-700 dark:text-amber-200 rounded-full text-sm font-medium">
                            <?php echo ucfirst($plan['market_bias']); ?>
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Risk %</p>
                        <p class="font-semibold text-gray-900 dark:text-white"><?php echo $plan['risk_percent']; ?>%</p>
                    </div>
                </div>

                <!-- Strategies -->
                <?php if (!empty($plan['entry_strategy'])): ?>
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Entry Strategy</h3>
                        <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap"><?php echo htmlspecialchars($plan['entry_strategy']); ?></p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($plan['exit_strategy'])): ?>
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Exit Strategy</h3>
                        <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap"><?php echo htmlspecialchars($plan['exit_strategy']); ?></p>
                    </div>
                <?php endif; ?>

                <?php if (!empty($plan['plan_note'])): ?>
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white mb-2">Notes</h3>
                        <p class="text-gray-700 dark:text-gray-300 whitespace-pre-wrap"><?php echo htmlspecialchars($plan['plan_note']); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Event Log -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Event Log</h2>
                
                <?php if (empty($events)): ?>
                    <p class="text-gray-600 dark:text-gray-400">No events recorded yet.</p>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($events as $event): ?>
                            <div class="pb-4 border-b border-gray-200 dark:border-gray-700 last:border-b-0">
                                <div class="flex items-start justify-between mb-2">
                                    <h4 class="font-semibold text-gray-900 dark:text-white capitalize">
                                        <?php echo str_replace('_', ' ', $event['event_type']); ?>
                                    </h4>
                                    <span class="text-sm text-gray-500 dark:text-gray-400">
                                        <?php echo date('M d, Y H:i', strtotime($event['created_at'])); ?>
                                    </span>
                                </div>
                                <?php if (!empty($event['reason'])): ?>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                        <strong>Reason:</strong> <?php echo htmlspecialchars($event['reason']); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Sidebar: Actions & Metrics -->
        <div>
            
            <!-- Confidence & Emotion -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
                <h3 class="font-bold text-gray-900 dark:text-white mb-4">Assessment</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Confidence</p>
                        <div class="flex items-center gap-2">
                            <div class="flex-1 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-blue-600 dark:bg-blue-400 h-2 rounded-full" style="width: <?php echo ($plan['confidence_level'] ?? 0) * 20; ?>%"></div>
                            </div>
                            <span class="text-lg font-bold text-blue-600 dark:text-blue-400">
                                <?php echo $plan['confidence_level'] ?? '-'; ?>/5
                            </span>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Emotion</p>
                        <div class="flex items-center gap-2">
                            <div class="flex-1 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                <div class="bg-purple-600 dark:bg-purple-400 h-2 rounded-full" style="width: <?php echo ($plan['emotion'] ?? 0) * 20; ?>%"></div>
                            </div>
                            <span class="text-lg font-bold text-purple-600 dark:text-purple-400">
                                <?php echo $plan['emotion'] ?? '-'; ?>/5
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <?php if ($plan['status'] === 'planned'): ?>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
                    <h3 class="font-bold text-gray-900 dark:text-white mb-4">Actions</h3>
                    <div class="space-y-3">
                        <a href="/plan/<?php echo $plan['id']; ?>/edit" class="block w-full py-2 px-4 bg-amber-600 hover:bg-amber-700 text-white rounded-lg font-medium text-center transition-colors">
                            Adjust Plan
                        </a>
                        <a href="/plan/<?php echo $plan['id']; ?>/execute" 
   onclick="return confirm('Are you sure you want to execute this plan?')" 
   class="block w-full py-2 px-4 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium text-center transition-colors">
    Execute
</a>
                        <button onclick="cancelModal(<?php echo $plan['id']; ?>)" class="block w-full py-2 px-4 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium text-center transition-colors">
                            Cancel
                        </button>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Back Button -->
            <a href="/plan" class="block w-full py-2 px-4 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-900 dark:text-white rounded-lg font-medium text-center transition-colors">
                Back to Plans
            </a>
        </div>
    </div>
</div>

<!-- Cancel Modal -->
<div id="cancelModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Cancel Plan</h3>
        <form method="POST" action="/plan/cancel">
            <input type="hidden" name="_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
            <input type="hidden" name="plan_id" id="cancel_plan_id" value="">
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Reason for Cancellation <span class="text-red-600">*</span>
                </label>
                <textarea 
                    name="reason_for_cancel" 
                    required
                    rows="3"
                    placeholder="Explain why you're cancelling this plan..."
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-red-500 focus:border-transparent"
                ></textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="flex-1 py-2 px-4 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors">
                    Cancel Plan
                </button>
                <button type="button" onclick="closeModal('cancelModal')" class="flex-1 py-2 px-4 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-900 dark:text-white rounded-lg font-medium transition-colors">
                    Go Back
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function executeModal(planId) {
    document.getElementById('modal_plan_id').value = planId;
    document.getElementById('executeModal').classList.remove('hidden');
}

function cancelModal(planId) {
    document.getElementById('cancel_plan_id').value = planId;
    document.getElementById('cancelModal').classList.remove('hidden');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const executeModal = document.getElementById('executeModal');
    const cancelModal = document.getElementById('cancelModal');
    
    if (event.target === executeModal) {
        executeModal.classList.add('hidden');
    }
    if (event.target === cancelModal) {
        cancelModal.classList.add('hidden');
    }
});
</script>