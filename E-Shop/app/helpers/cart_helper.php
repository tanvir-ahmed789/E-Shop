<?php

function cart_count() {
    if (is_logged_in()) {
        return Cart::getCartCount(user_id());
    }
    return Cart::getCartCount(null, Session::getSessionId());
}

function cart_total() {
    if (is_logged_in()) {
        return Cart::getCartTotal(user_id());
    }
    return Cart::getCartTotal(null, Session::getSessionId());
}

function cart_items() {
    if (is_logged_in()) {
        return Cart::getCartItems(user_id());
    }
    return Cart::getCartItems(null, Session::getSessionId());
}

function add_to_cart($productId, $quantity = 1) {
    if (is_logged_in()) {
        return Cart::addItem(user_id(), $productId, $quantity);
    }
    return Cart::addItem(null, $productId, $quantity, Session::getSessionId());
}

function remove_from_cart($cartId) {
    Cart::removeItem($cartId);
}

function update_cart_item($cartId, $quantity) {
    Cart::updateQuantity($cartId, $quantity);
}

function clear_cart() {
    if (is_logged_in()) {
        Cart::clearCart(user_id());
    } else {
        Cart::clearCart(null, Session::getSessionId());
    }
}

function format_currency($amount) {
    return 'Tk ' . number_format($amount, 2);
}
