<div>
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">Create Trading Plan</h1>
        <p class="text-gray-600 dark:text-gray-400">Define your trade entry, exit, and risk management rules</p>
    </div>

    <!-- Form -->
    <form method="POST" action="/plan" class="bg-white dark:bg-gray-800 rounded-lg shadow p-8 max-w-4xl">
        <!-- CSRF Token -->
        <input type="hidden" name="_token" value="<?php echo htmlspecialchars($csrf_token); ?>">

        <!-- Section A: Meta Information -->
        <div class="mb-8 pb-8 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Meta Information</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Symbol -->
                <div>
                    <label for="symbol" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Symbol <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="symbol" 
                        name="symbol" 
                        required
                        placeholder="INFY, RELIANCE, BANKNIFTY, etc."
                        value="<?php echo htmlspecialchars($_SESSION['form_data']['symbol'] ?? ''); ?>"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <?php if (isset($_SESSION['form_errors']['symbol'])): ?>
                        <p class="text-red-600 dark:text-red-400 text-sm mt-1"><?php echo $_SESSION['form_errors']['symbol']; ?></p>
                    <?php endif; ?>
                </div>

                <!-- Timeframe -->
                <div>
                    <label for="timeframe" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Timeframe <span class="text-red-600">*</span>
                    </label>
                    <select 
                        id="timeframe" 
                        name="timeframe" 
                        required
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="">Select Timeframe</option>
                        <?php foreach ($timeframes as $tf): ?>
                            <option value="<?php echo $tf; ?>" <?php echo ($_SESSION['form_data']['timeframe'] ?? '') === $tf ? 'selected' : ''; ?>>
                                <?php echo strtoupper($tf); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($_SESSION['form_errors']['timeframe'])): ?>
                        <p class="text-red-600 dark:text-red-400 text-sm mt-1"><?php echo $_SESSION['form_errors']['timeframe']; ?></p>
                    <?php endif; ?>
                </div>

                <!-- Sector -->
                <div>
                    <label for="sector" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Sector
                    </label>
                    <select 
                        id="sector" 
                        name="sector"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="">Select Sector (Optional)</option>
                        <?php foreach ($sectors as $sec): ?>
                            <option value="<?php echo $sec; ?>" <?php echo ($_SESSION['form_data']['sector'] ?? '') === $sec ? 'selected' : ''; ?>>
                                <?php echo $sec; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Market Bias -->
                <div>
                    <label for="market_bias" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Market Bias <span class="text-red-600">*</span>
                    </label>
                    <select 
                        id="market_bias" 
                        name="market_bias" 
                        required
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                        <option value="bullish" <?php echo ($default_bias === 'bullish' || ($_SESSION['form_data']['market_bias'] ?? '') === 'bullish') ? 'selected' : ''; ?>>Bullish</option>
                        <option value="bearish" <?php echo ($default_bias === 'bearish' || ($_SESSION['form_data']['market_bias'] ?? '') === 'bearish') ? 'selected' : ''; ?>>Bearish</option>
                        <option value="neutral" <?php echo ($default_bias === 'neutral' || ($_SESSION['form_data']['market_bias'] ?? '') === 'neutral') ? 'selected' : ''; ?>>Neutral</option>
                        <option value="choppy" <?php echo ($_SESSION['form_data']['market_bias'] ?? '') === 'choppy' ? 'selected' : ''; ?>>Choppy</option>
                    </select>
                </div>
            </div>

            <!-- Market Conditions -->
            <div class="mt-6">
                <label for="market_conditions" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Market Conditions
                </label>
                <textarea 
                    id="market_conditions" 
                    name="market_conditions" 
                    rows="2"
                    placeholder="Describe current market conditions, support/resistance levels, etc."
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                ><?php echo htmlspecialchars($_SESSION['form_data']['market_conditions'] ?? ''); ?></textarea>
            </div>
        </div>

        <!-- Section B: Entry Details -->
        <div class="mb-8 pb-8 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Entry Details</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Entry Price -->
                <div>
                    <label for="entry_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Entry Price <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="entry_price" 
                        name="entry_price" 
                        required
                        step="0.01"
                        placeholder="0.00"
                        value="<?php echo htmlspecialchars($_SESSION['form_data']['entry_price'] ?? ''); ?>"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <?php if (isset($_SESSION['form_errors']['entry_price'])): ?>
                        <p class="text-red-600 dark:text-red-400 text-sm mt-1"><?php echo $_SESSION['form_errors']['entry_price']; ?></p>
                    <?php endif; ?>
                </div>

                <!-- Stop Loss -->
                <div>
                    <label for="stop_loss" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Stop Loss <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="stop_loss" 
                        name="stop_loss" 
                        required
                        step="0.01"
                        placeholder="0.00"
                        value="<?php echo htmlspecialchars($_SESSION['form_data']['stop_loss'] ?? ''); ?>"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <?php if (isset($_SESSION['form_errors']['stop_loss'])): ?>
                        <p class="text-red-600 dark:text-red-400 text-sm mt-1"><?php echo $_SESSION['form_errors']['stop_loss']; ?></p>
                    <?php endif; ?>
                </div>

                <!-- Take Profit -->
                <div>
                    <label for="take_profit" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Take Profit <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="take_profit" 
                        name="take_profit" 
                        required
                        step="0.01"
                        placeholder="0.00"
                        value="<?php echo htmlspecialchars($_SESSION['form_data']['take_profit'] ?? ''); ?>"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <?php if (isset($_SESSION['form_errors']['take_profit'])): ?>
                        <p class="text-red-600 dark:text-red-400 text-sm mt-1"><?php echo $_SESSION['form_errors']['take_profit']; ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Capital -->
                <div>
                    <label for="capital" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Capital (₹) <span class="text-red-600">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="capital" 
                        name="capital" 
                        required
                        step="0.01"
                        placeholder="0.00"
                        value="<?php echo htmlspecialchars($_SESSION['form_data']['capital'] ?? ''); ?>"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <?php if (isset($_SESSION['form_errors']['capital'])): ?>
                        <p class="text-red-600 dark:text-red-400 text-sm mt-1"><?php echo $_SESSION['form_errors']['capital']; ?></p>
                    <?php endif; ?>
                </div>

                <!-- Risk % -->
                <div>
                    <label for="risk_percent" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                        Risk % <span class="text-red-600">*</span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">(0.1 - 5%)</span>
                    </label>
                    <input 
                        type="number" 
                        id="risk_percent" 
                        name="risk_percent" 
                        required
                        step="0.1"
                        min="0.1"
                        max="5"
                        placeholder="1"
                        value="<?php echo htmlspecialchars($_SESSION['form_data']['risk_percent'] ?? '1'); ?>"
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <?php if (isset($_SESSION['form_errors']['risk_percent'])): ?>
                        <p class="text-red-600 dark:text-red-400 text-sm mt-1"><?php echo $_SESSION['form_errors']['risk_percent']; ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Section C: Risk Matrix (Display Only) -->
        <div class="mb-8 pb-8 border-b border-gray-200 dark:border-gray-700 p-6 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Risk Matrix (Auto-Calculated)</h2>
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

        <!-- Section D: Trade Thesis -->
        <div class="mb-8 pb-8 border-b border-gray-200 dark:border-gray-700">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">Trade Thesis</h2>
            
            <!-- Entry Strategy -->
            <div class="mb-6">
                <label for="entry_strategy" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Entry Strategy
                </label>
                <textarea 
                    id="entry_strategy" 
                    name="entry_strategy" 
                    rows="3"
                    placeholder="Describe your entry strategy, signals, and conditions..."
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                ><?php echo htmlspecialchars($_SESSION['form_data']['entry_strategy'] ?? ''); ?></textarea>
            </div>

            <!-- Exit Strategy -->
            <div class="mb-6">
                <label for="exit_strategy" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Exit Strategy
                </label>
                <textarea 
                    id="exit_strategy" 
                    name="exit_strategy" 
                    rows="3"
                    placeholder="Describe your exit strategy, profit targets, and exit conditions..."
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                ><?php echo htmlspecialchars($_SESSION['form_data']['exit_strategy'] ?? ''); ?></textarea>
            </div>

            <!-- Plan Notes -->
            <div class="mb-6">
                <label for="plan_note" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Additional Notes
                </label>
                <textarea 
                    id="plan_note" 
                    name="plan_note" 
                    rows="3"
                    placeholder="Any additional notes or observations..."
                    class="w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                ><?php echo htmlspecialchars($_SESSION['form_data']['plan_note'] ?? ''); ?></textarea>
            </div>

            <!-- Confidence & Emotion -->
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
                            value="<?php echo htmlspecialchars($_SESSION['form_data']['confidence_level'] ?? '3'); ?>"
                            class="flex-1"
                        >
                        <span id="confidence_display" class="text-2xl font-bold text-blue-600 dark:text-blue-400 w-12 text-right">
                            <?php echo htmlspecialchars($_SESSION['form_data']['confidence_level'] ?? '3'); ?>
                        </span>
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
                            value="<?php echo htmlspecialchars($_SESSION['form_data']['emotion'] ?? '3'); ?>"
                            class="flex-1"
                        >
                        <span id="emotion_display" class="text-2xl font-bold text-blue-600 dark:text-blue-400 w-12 text-right">
                            <?php echo htmlspecialchars($_SESSION['form_data']['emotion'] ?? '3'); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex gap-4">
            <button 
                type="submit"
                class="px-8 py-3 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white font-semibold rounded-lg transition-all transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
            >
                Save Plan
            </button>
            <button 
                type="reset"
                class="px-8 py-3 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-semibold rounded-lg transition-colors"
            >
                Reset
            </button>
            <a href="/plan" class="px-8 py-3 bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 dark:hover:bg-gray-600 text-gray-900 dark:text-white font-semibold rounded-lg transition-colors flex items-center">
                Cancel
            </a>
        </div>
    </form>
</div>

<script>
// Real-time risk matrix calculation
document.addEventListener('DOMContentLoaded', function() {
    const inputs = ['entry_price', 'stop_loss', 'take_profit', 'capital', 'risk_percent'];
    const confidenceSlider = document.getElementById('confidence_level');
    const emotionSlider = document.getElementById('emotion');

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

    confidenceSlider.addEventListener('input', function() {
        document.getElementById('confidence_display').textContent = this.value;
    });

    emotionSlider.addEventListener('input', function() {
        document.getElementById('emotion_display').textContent = this.value;
    });

    // Initial calculation
    calculateRiskMatrix();
});
</script>