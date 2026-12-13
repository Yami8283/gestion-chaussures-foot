<?php

function startSession()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

function currentUser()
{
    startSession();
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

function isLoggedIn()
{
    return currentUser() !== null;
}

function requireLogin()
{
    if (!isLoggedIn()) {
        Flight::redirect('/login');
        exit;
    }
}

function requireRole($role)
{
    $user = currentUser();
    if ($user === null || $user['role'] !== $role) {
        Flight::render('error', ['code' => 403, 'title' => 'Acces refuse', 'message' => 'Vous n\'avez pas les droits pour cette action.', 'backUrl' => '/']);
        exit;
    }
}

function requireAnyRole($roles)
{
    $user = currentUser();
    if ($user === null || !in_array($user['role'], $roles)) {
        Flight::render('error', ['code' => 403, 'title' => 'Acces refuse', 'message' => 'Vous n\'avez pas les droits pour cette action.', 'backUrl' => '/']);
        exit;
    }
}

function setFlash($message)
{
    startSession();
    $_SESSION['flash'] = $message;
}

function getFlash()
{
    startSession();
    if (isset($_SESSION['flash'])) {
        $message = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $message;
    }
    return null;
}

function generateCsrfToken()
{
    startSession();
    $token = bin2hex(random_bytes(32));
    $_SESSION['csrf_token'] = $token;
    return $token;
}

function verifyCsrfToken($token)
{
    startSession();
    if (isset($_SESSION['csrf_token']) && $_SESSION['csrf_token'] === $token) {
        unset($_SESSION['csrf_token']); // Le jeton est à usage unique
        return true;
    }
    return false;
}