<?php

function is_logged_in() {
    return Session::isLoggedIn();
}

function user_id() {
    return Session::getUserId();
}

function user_role() {
    return Session::getUserRole();
}

function is_admin() {
    return user_role() === 'admin';
}

function auth_user() {
    if (!is_logged_in()) {
        return null;
    }
    return User::find(user_id());
}

function is_guest() {
    return !is_logged_in();
}

function is_authenticated() {
    return is_logged_in();
}

function login_user($user) {
    Session::regenerate();
    Session::set('user_id', $user['id']);
    Session::set('user_role', $user['role']);
    Session::set('user_data', [
        'name' => $user['name'],
        'email' => $user['email']
    ]);
    
    if (isset($_COOKIE['session_id'])) {
        Cart::migrateSessionToUser($_COOKIE['session_id'], $user['id']);
        setcookie('session_id', '', time() - 3600, '/');
    }
}

function logout_user() {
    Session::destroy();
}
