<?php
// Get the setup data from the controller
$setup = $setup ?? [];
$timeframes = $timeframes ?? [];
$chartPatterns = $chartPatterns ?? [];
$marketConditions = $marketConditions ?? [];
$indicators = $indicators ?? [];
$checklistItems = $checklistItems ?? [];

// Helper function to safely decode JSON fields
function safeJsonDecode($value, $default = []) {
    if (is_array($value)) {
        return $value;
    }
    if (is_string($value)) {
        $decoded = json_decode($value, true);
        return json_last_error() === JSON_ERROR_NONE ? $decoded : $default;
    }
    return $default;
}

// Decode JSON fields
$marketConditionsSelected = isset($setup['market_conditions']) ? safeJsonDecode($setup['market_conditions']) : [];
$indicatorsSelected = isset($setup['indicators']) ? safeJsonDecode($setup['indicators']) : [];
$checklistSelected = isset($setup['checklist']) ? safeJsonDecode($setup['checklist']) : [];
$screenshots = isset($setup['screenshots']) ? safeJsonDecode($setup['screenshots']) : [];

// Get flash messages
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// Get validation errors
$errors = $_SESSION['validation_errors'] ?? [];
unset($_SESSION['validation_errors']);

// Get old form data
$old = $_SESSION['form_data'] ?? [];
unset($_SESSION['form_data']);

// Helper function to get old input or fall back to setup data
function old($field, $default = '') {
    global $old, $setup;
    return $old[$field] ?? $setup[$field] ?? $default;
}

// Helper function to check if a checkbox should be checked
function checked($value, $array) {
    if (!is_array($array)) {
        $array = [];
    }
    return in_array($value, $array) ? 'checked' : '';
}
?>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edit Trading Setup</h1>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                Update your trading setup details below.
            </p>
        </div>

        <?php if ($flash): ?>
            <div class="mb-6 p-4 rounded-md <?= $flash['type'] === 'error' ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' : 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' ?>">
                <?= htmlspecialchars($flash['message']) ?>
            </div>
        <?php endif; ?>

        <form action="/setup/<?= $setup['id'] ?>/update" method="POST" enctype="multipart/form-data" class="space-y-6">
            <!-- CSRF Token and Method Spoofing -->
            <input type="hidden" name="_token" value="<?= $csrf_token ?>">
            <input type="hidden" name="_method" value="PUT">
            
            <!-- Setup Name -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <div>
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white">Basic Information</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Basic details about your trading setup.
                    </p>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    <div class="sm:col-span-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Setup Name <span class="text-red-500">*</span>
                        </label>
                        <div class="mt-1">
                            <input type="text" name="name" id="name" 
                                   value="<?= htmlspecialchars(old('name', $setup['name'] ?? '')) ?>" 
                                   class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                   required>
                        </div>
                        <?php if (isset($errors['name'])): ?>
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                <?= htmlspecialchars($errors['name']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="primary_timeframe" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Primary Timeframe <span class="text-red-500">*</span>
                        </label>
                        <div class="mt-1">
                            <select id="primary_timeframe" name="primary_timeframe" 
                                    class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                    required>
                                <option value="">Select a timeframe</option>
                                <?php foreach ($timeframes as $value => $label): ?>
                                    <option value="<?= $value ?>" <?= (old('primary_timeframe', $setup['primary_timeframe'] ?? '') == $value) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <?php if (isset($errors['primary_timeframe'])): ?>
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                <?= htmlspecialchars($errors['primary_timeframe']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="chart_pattern" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Chart Pattern
                        </label>
                        <div class="mt-1">
                            <select id="chart_pattern" name="chart_pattern" 
                                    class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="">Select a pattern (optional)</option>
                                <?php foreach ($chartPatterns as $value => $label): ?>
                                    <option value="<?= $value ?>" <?= (old('chart_pattern', $setup['chart_pattern'] ?? '') == $value) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($label) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="sm:col-span-6">
                        <label for="pattern_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Pattern Description
                        </label>
                        <div class="mt-1">
                            <textarea id="pattern_description" name="pattern_description" rows="3" 
                                     class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white"><?= htmlspecialchars(old('pattern_description', $setup['pattern_description'] ?? '')) ?></textarea>
                        </div>
                        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                            Describe the chart pattern in detail.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Market Conditions -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <div>
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white">Market Conditions</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Select the market conditions that apply to this setup.
                    </p>
                </div>

                <div class="mt-6">
                    <div class="space-y-4">
                        <?php foreach ($marketConditions as $value => $label): ?>
                            <div class="flex items-start">
                                <div class="flex items-center h-5">
                                    <input id="market_<?= $value ?>" name="market_conditions[]" type="checkbox" 
                                           value="<?= $value ?>" 
                                           <?= checked($value, is_array($marketConditionsSelected) ? $marketConditionsSelected : []) ?>
                                           class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="market_<?= $value ?>" class="font-medium text-gray-700 dark:text-gray-300">
                                        <?= htmlspecialchars($label) ?>
                                    </label>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Entry and Exit Criteria -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <div>
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white">Entry and Exit Criteria</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Define the entry, take profit, and stop loss criteria.
                    </p>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    <div class="sm:col-span-6">
                        <label for="entry_criteria" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Entry Criteria <span class="text-red-500">*</span>
                        </label>
                        <div class="mt-1">
                            <textarea id="entry_criteria" name="entry_criteria" rows="3" 
                                     class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                     required><?= htmlspecialchars(old('entry_criteria', $setup['entry_criteria'] ?? '')) ?></textarea>
                        </div>
                        <?php if (isset($errors['entry_criteria'])): ?>
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">
                                <?= htmlspecialchars($errors['entry_criteria']) ?>
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="take_profit" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Take Profit
                        </label>
                        <div class="mt-1">
                            <input type="text" name="take_profit" id="take_profit" 
                                   value="<?= htmlspecialchars(old('take_profit', $setup['take_profit'] ?? '')) ?>" 
                                   class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="stop_loss" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Stop Loss
                        </label>
                        <div class="mt-1">
                            <input type="text" name="stop_loss" id="stop_loss" 
                                   value="<?= htmlspecialchars(old('stop_loss', $setup['stop_loss'] ?? '')) ?>" 
                                   class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="invalidation_criteria" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Invalidation Criteria
                        </label>
                        <div class="mt-1">
                            <input type="text" name="invalidation_criteria" id="invalidation_criteria" 
                                   value="<?= htmlspecialchars(old('invalidation_criteria', $setup['invalidation_criteria'] ?? '')) ?>" 
                                   class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Risk Management -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <div>
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white">Risk Management</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Define your risk parameters for this setup.
                    </p>
                </div>

                <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    <div class="sm:col-span-2">
                        <label for="risk_percentage" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Risk Percentage
                        </label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input type="number" name="risk_percentage" id="risk_percentage" 
                                   value="<?= htmlspecialchars(old('risk_percentage', $setup['risk_percentage'] ?? '')) ?>" 
                                   step="0.01" min="0" max="100" 
                                   class="focus:ring-blue-500 focus:border-blue-500 block w-full pr-10 sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                   placeholder="1.0">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">%</span>
                            </div>
                        </div>
                    </div>

                    <div class="sm:col-span-4">
                        <label for="risk_notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Risk Notes
                        </label>
                        <div class="mt-1">
                            <input type="text" name="risk_notes" id="risk_notes" 
                                   value="<?= htmlspecialchars(old('risk_notes', $setup['risk_notes'] ?? '')) ?>" 
                                   class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Technical Indicators -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <div>
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white">Technical Indicators</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Select the technical indicators used in this setup.
                    </p>
                </div>

                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                    <?php foreach ($indicators as $value => $label): ?>
                        <div class="flex items-start">
                            <div class="flex items-center h-5">
                                <input id="indicator_<?= $value ?>" name="indicators[]" type="checkbox" 
                                       value="<?= $value ?>" 
                                       <?= checked($value, is_array($indicatorsSelected) ? $indicatorsSelected : []) ?>
                                       class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600">
                            </div>
                            <div class="ml-3 text-sm">
                                <label for="indicator_<?= $value ?>" class="font-medium text-gray-700 dark:text-gray-300">
                                    <?= htmlspecialchars($label) ?>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Setup Checklist -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <div>
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white">Setup Checklist</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Create a checklist for this trading setup.
                    </p>
                </div>

                <div class="mt-6 space-y-4" id="checklist-container">
                    <?php
                    // Display existing checklist items
                    if (!empty($checklistSelected) && is_array($checklistSelected)) {
                        foreach ($checklistSelected as $index => $item) {
                            if (!empty($item)) { // Skip empty items
                                echo '<div class="flex items-start checklist-item">';
                                echo '<div class="flex items-center h-5">';
                                echo '<input type="checkbox" name="checklist[]" value="' . htmlspecialchars($item) . '" ' . 
                                     'class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600">';
                                echo '</div>';
                                echo '<div class="ml-3 text-sm flex-1">';
                                echo '<input type="text" name="checklist[]" value="' . htmlspecialchars($item) . '" ' . 
                                     'class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">';
                                echo '</div>';
                                echo '<button type="button" class="ml-2 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 remove-checklist-item">';
                                echo '<i class="fas fa-times"></i>';
                                echo '</button>';
                                echo '</div>';
                            }
                        }
                    }
                    
                    // If no checklist items or empty array, add one empty item
                    if (empty($checklistSelected) || !is_array($checklistSelected) || count($checklistSelected) === 0) {
                        echo '<div class="flex items-start checklist-item">';
                        echo '<div class="flex items-center h-5">';
                        echo '<input type="checkbox" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600">';
                        echo '</div>';
                        echo '<div class="ml-3 text-sm flex-1">';
                        echo '<input type="text" name="checklist[]" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Add a checklist item">';
                        echo '</div>';
                        echo '<button type="button" class="ml-2 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 remove-checklist-item">';
                        echo '<i class="fas fa-times"></i>';
                        echo '</button>';
                        echo '</div>';
                    }
                    ?>
                </div>

                <div class="mt-4">
                    <button type="button" id="add-checklist-item" 
                            class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <i class="fas fa-plus mr-1"></i> Add Item
                    </button>
                </div>
            </div>

            <!-- Additional Notes -->
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <div>
                    <h2 class="text-lg font-medium text-gray-900 dark:text-white">Additional Notes</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Add any additional notes or observations about this setup.
                    </p>
                </div>

                <div class="mt-6">
                    <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Description
                    </label>
                    <div class="mt-1">
                        <textarea id="description" name="description" rows="4" 
                                 class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white"><?= htmlspecialchars(old('description', $setup['description'] ?? '')) ?></textarea>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Screenshots
                    </label>
                    <div class="mt-2 flex flex-wrap gap-4" id="screenshot-preview">
                        <?php if (!empty($screenshots)): ?>
                            <?php foreach ($screenshots as $screenshot): ?>
                                <div class="relative group">
                                    <img src="/storage/<?= htmlspecialchars(ltrim($screenshot, '/')) ?>" alt="Screenshot" 
                                     class="h-24 w-24 object-cover rounded-md">
                                    <button type="button" 
                                            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity"
                                            onclick="removeScreenshot(this, '<?= htmlspecialchars($screenshot) ?>')">
                                        <i class="fas fa-times h-3 w-3"></i>
                                    </button>
                                    <input type="hidden" name="existing_screenshots[]" value="<?= htmlspecialchars(ltrim($screenshot, '/')) ?>">
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="mt-2">
                        <input type="file" id="screenshots" name="screenshots[]" multiple 
                               class="block w-full text-sm text-gray-500
                                      file:mr-4 file:py-2 file:px-4
                                      file:rounded-md file:border-0
                                      file:text-sm file:font-semibold
                                      file:bg-blue-50 file:text-blue-700
                                      hover:file:bg-blue-100
                                      dark:file:bg-blue-900 dark:file:text-blue-200
                                      dark:hover:file:bg-blue-800"
                               accept="image/*">
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                            Upload screenshots of the setup (PNG, JPG, JPEG up to 5MB)
                        </p>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex justify-end space-x-3">
                <a href="/setup" 
                   class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-600">
                    Cancel
                </a>
                <button type="submit" 
                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Update Setup
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Add Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
    // Add new checklist item
    document.getElementById('add-checklist-item').addEventListener('click', function() {
        const container = document.getElementById('checklist-container');
        const newItem = document.createElement('div');
        newItem.className = 'flex items-start checklist-item';
        newItem.innerHTML = `
            <div class="flex items-center h-5">
                <input type="checkbox" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600">
            </div>
            <div class="ml-3 text-sm flex-1">
                <input type="text" name="checklist[]" class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Add a checklist item">
            </div>
            <button type="button" class="ml-2 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 remove-checklist-item">
                <i class="fas fa-times"></i>
            </button>
        `;
        container.appendChild(newItem);
    });

    // Remove checklist item
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-checklist-item')) {
            const item = e.target.closest('.checklist-item');
            if (document.querySelectorAll('.checklist-item').length > 1) {
                item.remove();
            } else {
                // If it's the last item, just clear the input
                item.querySelector('input[type="text"]').value = '';
            }
        }
    });

    // Preview uploaded screenshots
    document.getElementById('screenshots').addEventListener('change', function(e) {
        const preview = document.getElementById('screenshot-preview');
        const files = e.target.files;
        
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            if (!file.type.match('image.*')) continue;
            
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative group';
                div.innerHTML = `
                    <img src="${e.target.result}" alt="Preview" class="h-24 w-24 object-cover rounded-md">
                    <button type="button" 
                            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition-opacity"
                            onclick="this.parentElement.remove()">
                        <i class="fas fa-times h-3 w-3"></i>
                    </button>
                    <input type="hidden" name="screenshots[]" value="${e.target.result}">
                `;
                preview.appendChild(div);
            }
            
            reader.readAsDataURL(file);
        }
        
        // Reset the file input to allow uploading the same file again
        this.value = '';
    });

    // Function to remove existing screenshot
    function removeScreenshot(button, filename) {
        const container = document.getElementById('screenshot-preview');
        const removedInput = document.createElement('input');
        removedInput.type = 'hidden';
        removedInput.name = 'removed_screenshots[]';
        removedInput.value = filename;
        document.querySelector('form').appendChild(removedInput);
        button.closest('.relative').remove();
    }

    // Initialize any required JS components
    document.addEventListener('DOMContentLoaded', function() {
        // Add any initialization code here
    });
</script>
