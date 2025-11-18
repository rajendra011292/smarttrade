
<div>
    <!-- Page Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">Create Trading Setup</h1>
        <p class="text-gray-600 dark:text-gray-400">Define your trade entry, exit, and risk management rules</p>
    </div>
    
    <form action="/setup/store" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 rounded-lg shadow p-8 ">
        <!-- CSRF Token -->
       <input type="hidden" name="_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
        
        <!-- Setup Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Setup Name *</label>
            <input type="text" id="name" name="name" required
                   class="mt-1 block w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        </div>

        <!-- Market Condition -->
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Market Condition *</label>
            <div class="mt-2 space-x-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="market_conditions[]" value="trend" 
                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600">
                    <span class="ml-2 text-gray-700 dark:text-gray-300">Trend</span>
                </label>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="market_conditions[]" value="range" 
                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600">
                    <span class="ml-2 text-gray-700 dark:text-gray-300">Range</span>
                </label>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="market_conditions[]" value="volatility" 
                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600">
                    <span class="ml-2 text-gray-700 dark:text-gray-300">Volatility</span>
                </label>
            </div>
        </div>

        <!-- Timeframes Used -->
        <div>
            <label for="timeframes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Timeframes Used *</label>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                <div>
                    <label for="primary_timeframe" class="block text-sm text-gray-500 dark:text-gray-400">Primary Timeframe</label>
                    <select id="primary_timeframe" name="primary_timeframe" required
                            class="mt-1 block w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Select Primary Timeframe</option>
                        <option value="1m">1 Minute</option>
                        <option value="5m">5 Minutes</option>
                        <option value="15m">15 Minutes</option>
                        <option value="1h">1 Hour</option>
                        <option value="4h">4 Hours</option>
                        <option value="1d">Daily</option>
                        <option value="1w">Weekly</option>
                    </select>
                </div>
                <div>
                    <label for="confirmation_timeframe" class="block text-sm text-gray-500 dark:text-gray-400">Confirmation Timeframe</label>
                    <select id="confirmation_timeframe" name="confirmation_timeframe"
                            class="mt-1 block w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Select Confirmation Timeframe</option>
                        <option value="1m">1 Minute</option>
                        <option value="5m">5 Minutes</option>
                        <option value="15m">15 Minutes</option>
                        <option value="1h">1 Hour</option>
                        <option value="4h">4 Hours</option>
                        <option value="1d">Daily</option>
                        <option value="1w">Weekly</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Entry Criteria -->
        <div>
            <label for="entry_criteria" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Entry Criteria *</label>
            <textarea id="entry_criteria" name="entry_criteria" rows="3" required
                     class="mt-1 block w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                     placeholder="Describe the exact conditions to enter the trade..."></textarea>
        </div>

        <!-- Exit Criteria -->
        <div>
            <label for="exit_criteria" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Exit Criteria *</label>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-2">
                <div>
                    <label for="take_profit" class="block text-sm text-gray-500 dark:text-gray-400 mb-2">Take Profit Rules</label>
                    <textarea id="take_profit" name="take_profit" rows="3"
                             class="mt-1 block w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                             placeholder="Take profit rules..."></textarea>
                </div>
                <div>
                    <label for="stop_loss" class="block text-sm text-gray-500 dark:text-gray-400 mb-2">Stop Loss Rules</label>
                    <textarea id="stop_loss" name="stop_loss" rows="3"
                             class="mt-1 block w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                             placeholder="Stop loss rules..."></textarea>
                </div>
            </div>
        </div>

        <!-- Invalidation Criteria -->
        <div>
            <label for="invalidation_criteria" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Invalidation Criteria</label>
            <textarea id="invalidation_criteria" name="invalidation_criteria" rows="2"
                     class="mt-1 block w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                     placeholder="When does this setup become invalid?"></textarea>
        </div>

        <!-- Risk Guidelines -->
        <div>
            <label for="risk_guidelines" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Risk Guidelines</label>
            <div class="mt-2 space-y-2">
                <div class="flex items-center">
                    <input type="number" step="0.01" min="0" max="100" id="risk_percentage" name="risk_percentage"
                           class="w-24 px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="%">
                    <span class="ml-2 text-sm text-gray-500 dark:text-gray-400">% of capital per trade</span>
                </div>
                <textarea id="risk_notes" name="risk_notes" rows="2"
                         class="mt-1 block w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                         placeholder="Additional risk management notes..."></textarea>
            </div>
        </div>

        <!-- Indicators Required -->
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Indicators Required</label>
            <div class="mt-2 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2">
                <?php 
                $commonIndicators = ['EMA', 'SMA', 'VWAP', 'RSI', 'MACD', 'Bollinger Bands', 'Volume Profile', 'Pivot Points', 'Fibonacci', 'ATR', 'Ichimoku', 'Stochastic'];
                foreach ($commonIndicators as $indicator): ?>
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="indicators[]" value="<?= strtolower(str_replace(' ', '_', $indicator)) ?>" 
                               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600">
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300"><?= $indicator ?></span>
                    </label>
                <?php endforeach; ?>
                <div class="col-span-full">
                    <input type="text" name="custom_indicator" 
                           class="mt-1 block w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Add custom indicator...">
                </div>
            </div>
        </div>

        <!-- Chart Pattern / Structure -->
        <div>
            <label for="chart_pattern" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Chart Pattern / Structure</label>
            <select id="chart_pattern" name="chart_pattern" 
                    class="mt-1 block w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">Select a pattern (if applicable)</option>
                <option value="head_shoulders">Head and Shoulders</option>
                <option value="double_top">Double Top/Bottom</option>
                <option value="triangle">Triangle</option>
                <option value="flag">Flag/Pennant</option>
                <option value="wedge">Wedge</option>
                <option value="channel">Channel</option>
                <option value="other">Other</option>
            </select>
            <textarea id="pattern_description" name="pattern_description" rows="2"
                     class="mt-2 block w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                     placeholder="Additional pattern details..."></textarea>
        </div>

        <!-- Checklist Items -->
        <div>
            <label for="checklist" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Pre-Trade Checklist</label>
            <div id="checklist-items" class="mt-2 space-y-2">
                <div class="flex items-center">
                    <input type="text" name="checklist[]" 
                           class="block w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Add a checklist item">
                    <button type="button" onclick="addChecklistItem()" 
                            class="ml-2 p-1 text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Notes / Description -->
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Notes / Description</label>
            <textarea id="description" name="description" rows="3"
                     class="mt-1 block w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                     placeholder="Additional notes about the setup logic, variations, or important considerations..."></textarea>
        </div>

        <!-- Sample Images / Snapshots -->
        <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Sample Images / Snapshots</label>
            <div class="mt-2 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md dark:border-gray-600">
                <div class="space-y-1 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                        <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <div class="flex text-sm text-gray-600 dark:text-gray-400">
                        <label for="file-upload" class="relative cursor-pointer bg-white dark:bg-gray-800 rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500">
                            <span>Upload files</span>
                            <input id="file-upload" name="screenshots[]" type="file" class="sr-only" multiple accept="image/*">
                        </label>
                        <p class="pl-1">or drag and drop</p>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">PNG, JPG, GIF up to 5MB</p>
                </div>
            </div>
            <div id="file-list" class="mt-2 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2"></div>
        </div>

        <!-- Form Actions -->
        <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200 dark:border-gray-700">
            <button type="button" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:bg-gray-600">
                Cancel
            </button>
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Save Setup
            </button>
        </div>
    </form>
</div>

<script>
    // Add checklist item
    function addChecklistItem() {
        const container = document.getElementById('checklist-items');
        const newItem = document.createElement('div');
        newItem.className = 'flex items-center';
        newItem.innerHTML = `
            <input type="text" name="checklist[]" 
                   class="block w-full px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                   placeholder="Add a checklist item">
            <button type="button" onclick="this.parentElement.remove()" 
                    class="ml-2 p-1 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        `;
        container.appendChild(newItem);
        newItem.querySelector('input').focus();
    }

    // Handle file upload preview
    document.getElementById('file-upload').addEventListener('change', function(e) {
        const fileList = document.getElementById('file-list');
        fileList.innerHTML = '';
        
        Array.from(e.target.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(event) {
                const preview = document.createElement('div');
                preview.className = 'relative group';
                preview.innerHTML = `
                    <div class="relative h-32 overflow-hidden rounded-md border border-gray-200 dark:border-gray-600">
                        <img src="${event.target.result}" class="h-full w-full object-cover" alt="${file.name}">
                        <div class="absolute inset-0 bg-black bg-opacity-50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                            <button type="button" onclick="removeFile(${index})" class="p-1 bg-red-500 text-white rounded-full hover:bg-red-600 focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400 truncate">${file.name}</p>
                `;
                fileList.appendChild(preview);
            };
            reader.readAsDataURL(file);
        });
    });

    // Remove file from preview
    function removeFile(index) {
        const input = document.getElementById('file-upload');
        const files = Array.from(input.files);
        files.splice(index, 1);
        
        // Create new DataTransfer to update the file input
        const dataTransfer = new DataTransfer();
        files.forEach(file => dataTransfer.items.add(file));
        input.files = dataTransfer.files;
        
        // Trigger change event to update the preview
        input.dispatchEvent(new Event('change'));
    }
</script>


