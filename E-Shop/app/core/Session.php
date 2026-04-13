<?php

class Session {
    
    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }
    
    public static function get($key, $default = null) {
        return $_SESSION[$key] ?? $default;
    }
    
    public static function has($key) {
        return isset($_SESSION[$key]);
    }
    
    public static function remove($key) {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }
    
    public static function flash($key, $value = null) {
        if ($value === null) {
            $flash = self::get('flash_' . $key);
            self::remove('flash_' . $key);
            return $flash;
        }
        self::set('flash_' . $key, $value);
    }
    
    public static function destroy() {
        session_destroy();
    }
    
    public static function regenerate() {
        session_regenerate_id(true);
    }
    
    public static function getSessionId() {
        return session_id();
    }
    
    public static function setUserData($key, $value) {
        $_SESSION['user_data'][$key] = $value;
    }
    
    public static function getUserData($key = null) {
        if ($key === null) {
            return $_SESSION['user_data'] ?? [];
        }
        return $_SESSION['user_data'][$key] ?? null;
    }
    
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    public static function getUserId() {
        return $_SESSION['user_id'] ?? null;
    }
    
    public static function getUserRole() {
        return $_SESSION['user_role'] ?? 'guest';
    }
}
