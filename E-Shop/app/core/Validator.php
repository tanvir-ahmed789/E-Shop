<?php

class Validator {
    private $errors = [];
    
    public function validate($data, $rules) {
        foreach ($rules as $field => $ruleSet) {
            $rulesArray = explode('|', $ruleSet);
            $value = $data[$field] ?? null;
            
            foreach ($rulesArray as $rule) {
                $this->applyRule($field, $value, $rule, $data);
            }
        }
        
        return empty($this->errors);
    }
    
    private function applyRule($field, $value, $rule, $data) {
        $ruleParts = explode(':', $rule);
        $ruleName = $ruleParts[0];
        $ruleParam = $ruleParts[1] ?? null;
        
        switch ($ruleName) {
            case 'required':
                if (empty(trim($value))) {
                    $this->addError($field, ucfirst($field) . ' is required');
                }
                break;
                
            case 'email':
                if ($value && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->addError($field, 'Valid email is required');
                }
                break;
                
            case 'min':
                if ($value && strlen($value) < $ruleParam) {
                    $this->addError($field, ucfirst($field) . ' must be at least ' . $ruleParam . ' characters');
                }
                break;
                
            case 'max':
                if ($value && strlen($value) > $ruleParam) {
                    $this->addError($field, ucfirst($field) . ' must not exceed ' . $ruleParam . ' characters');
                }
                break;
                
            case 'numeric':
                if ($value && !is_numeric($value)) {
                    $this->addError($field, ucfirst($field) . ' must be a number');
                }
                break;
                
            case 'min_value':
                if ($value && $value < $ruleParam) {
                    $this->addError($field, ucfirst($field) . ' must be at least ' . $ruleParam);
                }
                break;
                
            case 'max_value':
                if ($value && $value > $ruleParam) {
                    $this->addError($field, ucfirst($field) . ' must not exceed ' . $ruleParam);
                }
                break;
                
            case 'confirmed':
                if ($value !== ($data[$field . '_confirmation'] ?? null)) {
                    $this->addError($field, ucfirst($field) . ' does not match');
                }
                break;
                
            case 'unique':
                $this->checkUnique($field, $value, $ruleParam);
                break;
                
            case 'file':
                if (!$value || $value['error'] === UPLOAD_ERR_NO_FILE) {
                    break;
                }
                if ($value['error'] !== UPLOAD_ERR_OK) {
                    $this->addError($field, 'File upload error');
                }
                if ($ruleParam) {
                    $allowedTypes = explode(',', $ruleParam);
                    $fileExt = strtolower(pathinfo($value['name'], PATHINFO_EXTENSION));
                    if (!in_array($fileExt, $allowedTypes)) {
                        $this->addError($field, 'Invalid file type. Allowed: ' . $ruleParam);
                    }
                }
                break;
                
            case 'image':
                if ($value && $value['error'] !== UPLOAD_ERR_NO_FILE) {
                    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    $fileExt = strtolower(pathinfo($value['name'], PATHINFO_EXTENSION));
                    if (!in_array($fileExt, $allowedTypes)) {
                        $this->addError($field, 'Only image files are allowed (jpg, jpeg, png, gif, webp)');
                    }
                    if ($value['size'] > MAX_FILE_SIZE) {
                        $this->addError($field, 'File size must not exceed 5MB');
                    }
                }
                break;
        }
    }
    
    private function checkUnique($field, $value, $ruleParam) {
        if (!$value) return;
        
        $parts = explode(',', $ruleParam);
        $table = $parts[0];
        $column = $parts[1] ?? $field;
        $exceptId = $parts[2] ?? null;
        
        $db = Database::getInstance();
        
        $sql = "SELECT id FROM {$table} WHERE {$column} = ?";
        $params = [$value];
        
        if ($exceptId) {
            $sql .= " AND id != ?";
            $params[] = $exceptId;
        }
        
        $result = $db->selectOne($sql, $params);
        
        if ($result) {
            $this->addError($field, ucfirst($field) . ' already exists');
        }
    }
    
    private function addError($field, $message) {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = [];
        }
        $this->errors[$field][] = $message;
    }
    
    public function getErrors() {
        return $this->errors;
    }
    
    public function getFirstError($field) {
        return $this->errors[$field][0] ?? null;
    }
    
    public function errorsToArray() {
        $errors = [];
        foreach ($this->errors as $field => $messages) {
            $errors[$field] = $messages[0];
        }
        return $errors;
    }
}
