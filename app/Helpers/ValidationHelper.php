<?php
namespace App\Helpers;

class ValidationHelper {
    public static function validate($data, $rules) {
        $errors = [];
        
        foreach ($rules as $field => $fieldRules) {
            $rules_array = explode('|', $fieldRules);
            
            foreach ($rules_array as $rule) {
                $error = self::checkRule($field, $data[$field] ?? null, $rule);
                if ($error) {
                    $errors[$field][] = $error;
                }
            }
        }
        
        return empty($errors) ? true : $errors;
    }
    
    private static function checkRule($field, $value, $rule) {
        if ($rule === 'required' && empty($value)) {
            return ucfirst($field) . ' is required';
        }
        
        if (strpos($rule, 'min:') === 0) {
            $min = (int)str_replace('min:', '', $rule);
            if (strlen($value) < $min) {
                return ucfirst($field) . ' must be at least ' . $min . ' characters';
            }
        }
        
        if (strpos($rule, 'max:') === 0) {
            $max = (int)str_replace('max:', '', $rule);
            if (strlen($value) > $max) {
                return ucfirst($field) . ' must not exceed ' . $max . ' characters';
            }
        }
        
        if ($rule === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return ucfirst($field) . ' must be a valid email';
        }
        
        if ($rule === 'numeric' && !is_numeric($value)) {
            return ucfirst($field) . ' must be numeric';
        }
        
        return null;
    }
}