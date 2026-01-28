<?php
session_start();

// CSRF token generation
if(!isset($_SESSION['csrf_token'])){
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Escape output
function e($str){
    return htmlspecialchars($str);
}

// Check if user is logged in
function is_logged_in(){
    return isset($_SESSION['user_id']);
}

// Check if admin
function is_admin(){
    return isset($_SESSION['role']) && $_SESSION['role']=='admin';
}

// Redirect helper
function redirect($url){
    header("Location: $url");
    exit;
}
