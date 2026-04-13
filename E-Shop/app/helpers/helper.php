<?php

function base_path($path = '') {
    return '/project1/ecommerce/public' . ($path ? '/' . ltrim($path, '/') : '');
}

function asset($path) {
    return base_path('/assets/' . ltrim($path, '/'));
}

function format_date($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

function format_datetime($datetime, $format = 'd M Y, h:i A') {
    return date($format, strtotime($datetime));
}

function truncate($text, $length = 100) {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . '...';
}

function slugify($text) {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

function upload_image($file, $folder = 'products') {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        return null;
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        return null;
    }
    
    $uploadDir = UPLOAD_PATH . $folder . '/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $destination = $uploadDir . $filename;
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $folder . '/' . $filename;
    }
    
    return null;
}

function delete_image($imagePath) {
    $fullPath = UPLOAD_PATH . $imagePath;
    if (file_exists($fullPath)) {
        unlink($fullPath);
    }
}

function get_image_url($image, $default = 'default.png') {
    if ($image && file_exists(UPLOAD_PATH . $image)) {
        return base_path('/assets/images/' . $image);
    }
    return base_path('/assets/images/' . $default);
}

function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function old($field, $default = '') {
    return $_POST[$field] ?? $default;
}

function redirect($url) {
    header("Location: " . BASE_URL . $url);
    exit();
}

function back() {
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit();
}

function flash($type, $message) {
    Session::flash($type, $message);
}

function has_flash($type) {
    return Session::has('flash_' . $type);
}

function get_flash($type) {
    return Session::flash($type);
}
