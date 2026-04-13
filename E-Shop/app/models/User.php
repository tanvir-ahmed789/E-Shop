<?php

class User extends Model {
    protected static $table = 'users';
    
    public static function findByEmail($email) {
        return self::where('email', $email);
    }
    
    public static function findByEmailOrFail($email) {
        $user = self::findByEmail($email);
        if (!$user) {
            throw new Exception('User not found');
        }
        return $user;
    }
    
    public static function verifyPassword($email, $password) {
        $user = self::findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
    
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }
    
    public static function createUser($data) {
        $data['password'] = self::hashPassword($data['password']);
        return self::create($data);
    }
}
