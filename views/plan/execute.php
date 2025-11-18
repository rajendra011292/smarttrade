<div>
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">Execute Plan: <?php echo htmlspecialchars($plan['symbol']); ?></h1>
        <p class="text-gray-600 dark:text-gray-400">Modify your plan entry, exit, or risk parameters</p>
    </div>

    <!-- Current Plan Info -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg border border-blue-200 dark:border-blue-800">
            <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Current Entry</p>
            <p class="text-lg font-bold text-gray-900 dark:text-white">₹<?php echo number_format($plan['entry_price'], 2); ?></p>
        </div>
        <div class="bg-red-50 dark:bg-red-900/20 p-4 rounded-lg border border-red-200 dark:border-red-800">
            <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Current SL</p>
            <p class="text-lg font-bold text-gray-900 dark:text-white">₹<?php echo number_format($plan['stop_loss'], 2); ?></p>
        </div>
        <div class="bg-green-50 dark:bg-green-900/20 p-4 rounded-lg border border-green-200 dark:border-green-800">
            <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Current TP</p>
            <p class="text-lg font-bold text-gray-900 dark:text-white">₹<?php echo number_format($plan['take_profit'], 2); ?></p>
        </div>
        <div class="bg-purple-50 dark:bg-purple-900/20 p-4 rounded-lg border border-purple-200 dark:border-purple-800">
            <p class="text-xs text-gray-600 dark:text-gray-400 mb-1">Current RR</p>
            <p class="text-lg font-bold text-gray-900 dark:text-white"><?php echo number_format($plan['reward_ratio'], 2); ?></p>
        </div>
    </div>

    <!-- Form -->
    <form method="POST" action="/plan/<?php echo $plan['id']; ?>/execute" class="bg-white dark:bg-gray-800 rounded-lg shadow p-8 max-w-4xl">
        <!-- CSRF Token, Method Spoofing, and Plan ID -->
        <input type="hidden" name="_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
        <input type="hidden" name="_method" value="PUT">
        <input type="hidden" name="plan_id" value="<?php echo $plan['id']; ?>">

        <!-- Reason for Execution -->
         <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="mb-8 pb-8 border-b border-gray-200 dark:border-gray-700">
            <label for="reason_for_execution" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Reason for Execution <span class="text-red-600">*</span>
            </label>
            <textarea 
                id="reason_for_execution" 
                name="reason_for_execution" 
                required
                rows="3"
                placeholder="Explain what changed and why you're executing the plan..."
                class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            ></textarea>
        </div>
         
            <div>
                <label for="execution_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Execution Date <span class="text-red-600">*</span>
                </label>
                <input 
                    type="date" 
                    id="execution_date" 
                    name="execution_date" 
                    required
                    value="<?php echo date('Y-m-d'); ?>"
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>
            </div>

        <!-- Entry Details -->
        <div class="mb-8 pb-8 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Entry Details</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div>
                    <label for="entry_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Entry Price
                    </label>
                    <input 
                        type="number" 
                        id="entry_price" 
                        name="entry_price" 
                        step="0.01"
                        placeholder="Leave blank to keep current"
                        value="<?php echo htmlspecialchars($plan['entry_price']); ?>"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>

                <div>
                    <label for="stop_loss" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Stop Loss
                    </label>
                    <input 
                        type="number" 
                        id="stop_loss" 
                        name="stop_loss" 
                        step="0.01"
                        placeholder="Leave blank to keep current"
                        value="<?php echo htmlspecialchars($plan['stop_loss']); ?>"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>

                <div>
                    <label for="take_profit" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Take Profit
                    </label>
                    <input 
                        type="number" 
                        id="take_profit" 
                        name="take_profit" 
                        step="0.01"
                        placeholder="Leave blank to keep current"
                        value="<?php echo htmlspecialchars($plan['take_profit']); ?>"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="capital" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Capital (₹)
                    </label>
                    <input 
                        type="number" 
                        id="capital" 
                        name="capital" 
                        step="0.01"
                        placeholder="Leave blank to keep current"
                        value="<?php echo htmlspecialchars($plan['capital']); ?>"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>

                <div>
                    <label for="risk_percent" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Risk % (0.1 - 5%)
                    </label>
                    <input 
                        type="number" 
                        id="risk_percent" 
                        name="risk_percent" 
                        step="0.1"
                        min="0.1"
                        max="5"
                        placeholder="Leave blank to keep current"
                        value="<?php echo htmlspecialchars($plan['risk_percent']); ?>"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>
            </div>
        </div>

        <!-- Risk Matrix (Updated) -->
        <div class="mb-8 pb-8 border-b border-gray-200 dark:border-gray-700 p-6 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Updated Risk Matrix</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Position Size</p>
                    <p id="position_size" class="text-2xl font-bold text-blue-600 dark:text-blue-400">-</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Capital Used</p>
                    <p id="capital_used" class="text-2xl font-bold text-blue-600 dark:text-blue-400">₹ -</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Reward-to-Risk</p>
                    <p id="reward_ratio" class="text-2xl font-bold text-blue-600 dark:text-blue-400">-</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-1">Est. Profit</p>
                    <p id="estimated_profit" class="text-2xl font-bold text-blue-600 dark:text-blue-400">₹ -</p>
                </div>
            </div>
        </div>

        <!-- Strategy Updates -->
        <div class="mb-8 pb-8 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Strategy Updates (Optional)</h2>
            
            <div class="mb-6">
                <label for="entry_strategy" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Entry Strategy
                </label>
                <textarea 
                    id="entry_strategy" 
                    name="entry_strategy" 
                    rows="3"
                    placeholder="Update entry strategy if needed..."
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                ><?php echo htmlspecialchars($plan['entry_strategy'] ?? ''); ?></textarea>
            </div>

            <div class="mb-6">
                <label for="exit_strategy" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Exit Strategy
                </label>
                <textarea 
                    id="exit_strategy" 
                    name="exit_strategy" 
                    rows="3"
                    placeholder="Update exit strategy if needed..."
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                ><?php echo htmlspecialchars($plan['exit_strategy'] ?? ''); ?></textarea>
            </div>

            <div>
                <label for="plan_note" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Notes
                </label>
                <textarea 
                    id="plan_note" 
                    name="plan_note" 
                    rows="3"
                    placeholder="Add or update notes..."
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                ><?php echo htmlspecialchars($plan['plan_note'] ?? ''); ?></textarea>
            </div>
        </div>

        <!-- Trading Psychology -->
        <div class="mb-8 pb-8 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Trading Psychology</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="confidence_level" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Confidence Level (1-5)
                    </label>
                    <div class="flex items-center gap-4">
                        <input 
                            type="range" 
                            id="confidence_level" 
                            name="confidence_level" 
                            min="1" 
                            max="5" 
                            value="<?php echo htmlspecialchars($plan['confidence_level'] ?? '3'); ?>"
                            class="flex-1"
                            required
                        >
                        <span id="confidence_display" class="text-2xl font-bold text-blue-600 dark:text-blue-400 w-12 text-right">
                            <?php echo htmlspecialchars($plan['confidence_level'] ?? '3'); ?>
                        </span>
                    </div>
                    <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-1">
                        <span>Low</span>
                        <span>High</span>
                    </div>
                </div>

                <div>
                    <label for="emotion" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Emotion (1-5: Fearful→Greedy)
                    </label>
                    <div class="flex items-center gap-4">
                        <input 
                            type="range" 
                            id="emotion" 
                            name="emotion" 
                            min="1" 
                            max="5" 
                            value="<?php echo htmlspecialchars($plan['emotion'] ?? '3'); ?>"
                            class="flex-1"
                            required
                        >
                        <span id="emotion_display" class="text-2xl font-bold text-blue-600 dark:text-blue-400 w-12 text-right">
                            <?php echo htmlspecialchars($plan['emotion'] ?? '3'); ?>
                        </span>
                    </div>
                    <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-1">
                        <span>Fearful</span>
                        <span>Greedy</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex gap-4">
            <button 
                type="submit"
                class="px-8 py-3 bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 text-white font-semibold rounded-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
            >
                Execute Plan
            </button>
            <a href="/plan/show?id=<?php echo $plan['id']; ?>" class="px-8 py-3 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-semibold rounded-lg transition-colors flex items-center">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
// Real-time risk matrix calculation on adjust page
document.addEventListener('DOMContentLoaded', function() {
    const inputs = ['entry_price', 'stop_loss', 'take_profit', 'capital', 'risk_percent'];
    const confidenceSlider = document.getElementById('confidence_level');
    const emotionSlider = document.getElementById('emotion');

    // Update slider displays
    if (confidenceSlider) {
        confidenceSlider.addEventListener('input', function() {
            document.getElementById('confidence_display').textContent = this.value;
        });
    }

    if (emotionSlider) {
        emotionSlider.addEventListener('input', function() {
            document.getElementById('emotion_display').textContent = this.value;
        });
    }

    function calculateRiskMatrix() {
        const entry = parseFloat(document.getElementById('entry_price').value) || 0;
        const sl = parseFloat(document.getElementById('stop_loss').value) || 0;
        const tp = parseFloat(document.getElementById('take_profit').value) || 0;
        const capital = parseFloat(document.getElementById('capital').value) || 0;
        const riskPercent = parseFloat(document.getElementById('risk_percent').value) || 0;

        if (entry > 0 && sl > 0 && tp > 0 && capital > 0 && riskPercent > 0) {
            const riskAmount = (capital * riskPercent) / 100;
            const pointsAtRisk = Math.abs(entry - sl);
            const pointsAtProfit = Math.abs(tp - entry);

            if (pointsAtRisk > 0) {
                const positionSize = (riskAmount / pointsAtRisk).toFixed(2);
                const capitalUsed = (positionSize * entry).toFixed(2);
                const rewardRatio = (pointsAtProfit / pointsAtRisk).toFixed(2);
                const estimatedProfit = (positionSize * pointsAtProfit).toFixed(2);

                document.getElementById('position_size').textContent = positionSize;
                document.getElementById('capital_used').textContent = '₹ ' + parseFloat(capitalUsed).toLocaleString('en-IN', {maximumFractionDigits: 2});
                document.getElementById('reward_ratio').textContent = rewardRatio;
                document.getElementById('estimated_profit').textContent = '₹ ' + parseFloat(estimatedProfit).toLocaleString('en-IN', {maximumFractionDigits: 2});
            }
        }
    }

    inputs.forEach(input => {
        document.getElementById(input).addEventListener('input', calculateRiskMatrix);
    });

    // Initial calculation
    calculateRiskMatrix();
});
</script>