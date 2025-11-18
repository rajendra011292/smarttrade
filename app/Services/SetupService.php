<?php
namespace App\Services;

use App\Models\Setup;

class SetupService {
    private $setupModel;
    
    public function __construct() {
        $this->setupModel = new Setup();
    }
    
    public function getAll() {
        return $this->setupModel->getAll();
    }
    
    public function get($id) {
        return $this->setupModel->get($id);
    }
    
    public function createSetup($userId, $data) {
        // Debug: Log the received data
        error_log('SetupService: createSetup called with data: ' . print_r($data, true));
        
        // Validate the setup data
        $validation = $this->validateSetup($data);
        if (!$validation['valid']) {
            error_log('SetupService: Validation failed - ' . print_r($validation['errors'], true));
            return [
                'success' => false, 
                'errors' => $validation['errors']
            ];
        }
        
        // Handle file uploads if any
        $screenshots = [];
        if (!empty($_FILES['screenshots']['name'][0])) {
            $screenshots = $this->handleFileUploads($_FILES['screenshots']);
            if (isset($screenshots['error'])) {
                return [
                    'success' => false, 
                    'error' => $screenshots['error']
                ];
            }
        }
        
        // Prepare setup data
        $setupData = [
            'name' => $data['name'],
            'market_conditions' => $data['market_conditions'] ?? [],
            'primary_timeframe' => $data['primary_timeframe'] ?? null,
            'confirmation_timeframe' => $data['confirmation_timeframe'] ?? null,
            'entry_criteria' => $data['entry_criteria'] ?? null,
            'take_profit' => $data['take_profit'] ?? null,
            'stop_loss' => $data['stop_loss'] ?? null,
            'invalidation_criteria' => $data['invalidation_criteria'] ?? null,
            'risk_percentage' => $data['risk_percentage'] ?? null,
            'risk_notes' => $data['risk_notes'] ?? null,
            'indicators' => $data['indicators'] ?? [],
            'chart_pattern' => $data['chart_pattern'] ?? null,
            'pattern_description' => $data['pattern_description'] ?? null,
            'checklist' => $data['checklist'] ?? [],
            'description' => $data['description'] ?? null,
            'screenshots' => $screenshots
        ];
        
        // Save setup
        $result = $this->setupModel->create($setupData);
        
        if (!$result) {
            return [
                'success' => false, 
                'error' => 'Failed to create setup. Please try again.'
            ];
        }
        
        $setupId = $this->setupModel->lastInsertId();
        
        return [
            'success' => true,
            'setupId' => $setupId,
            'message' => 'Trading setup created successfully!'
        ];
    }
    
    /**
     * Validate setup data
     */
    private function validateSetup($data) {
        $errors = [];
        
        // Required fields
        $required = [
            'name' => 'Setup Name',
            'primary_timeframe' => 'Primary Timeframe',
            'entry_criteria' => 'Entry Criteria'
        ];
        
        foreach ($required as $field => $label) {
            if (empty($data[$field])) {
                $errors[] = "$label is required";
            }
        }
        
        // Validate risk percentage if provided
        if (!empty($data['risk_percentage'])) {
            if (!is_numeric($data['risk_percentage']) || $data['risk_percentage'] <= 0 || $data['risk_percentage'] > 100) {
                $errors[] = 'Risk percentage must be a number between 0 and 100';
            }
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
    
    /**
     * Handle file uploads for setup screenshots
     */
    private function handleFileUploads($files) {
        $uploadedFiles = [];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        $uploadDir = __DIR__ . '/../../public/uploads/setups/';
        
        // Create upload directory if it doesn't exist
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        
        foreach ($files['tmp_name'] as $key => $tmpName) {
            $fileName = $files['name'][$key];
            $fileSize = $files['size'][$key];
            $fileType = $files['type'][$key];
            $fileTmpName = $files['tmp_name'][$key];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            // Validate file type
            if (!in_array($fileType, $allowedTypes)) {
                return ['error' => 'Invalid file type. Only JPG, PNG, and GIF are allowed.'];
            }
            
            // Validate file size
            if ($fileSize > $maxSize) {
                return ['error' => 'File size exceeds maximum allowed size of 5MB'];
            }
            
            // Generate unique filename
            $newFileName = uniqid('setup_') . '.' . $fileExt;
            $destination = $uploadDir . $newFileName;
            
            // Move uploaded file
            if (move_uploaded_file($fileTmpName, $destination)) {
                $uploadedFiles[] = [
                    'name' => $fileName,
                    'path' => '/uploads/setups/' . $newFileName,
                    'size' => $fileSize,
                    'type' => $fileType,
                    'uploaded_at' => date('Y-m-d H:i:s')
                ];
            }
        }
        
        return $uploadedFiles;
    }
    
    public function update($id, $data) {
        // Validate the setup data
        $validation = $this->validateSetup($data);
        if (!$validation['valid']) {
            return [
                'success' => false, 
                'errors' => $validation['errors']
            ];
        }
        
        // Handle file uploads if any
        if (!empty($_FILES['screenshots']['name'][0])) {
            $screenshots = $this->handleFileUploads($_FILES['screenshots']);
            if (isset($screenshots['error'])) {
                return [
                    'success' => false, 
                    'error' => $screenshots['error']
                ];
            }
            $data['screenshots'] = $screenshots;
        }
        
        // Update the setup
        $result = $this->setupModel->update($id, $data);
        
        if (!$result) {
            return [
                'success' => false, 
                'error' => 'Failed to update setup. Please try again.'
            ];
        }
        
        return [
            'success' => true,
            'message' => 'Trading setup updated successfully!'
        ];
    }
    
    public function delete($id) {
        return $this->setupModel->delete($id);
    }
}