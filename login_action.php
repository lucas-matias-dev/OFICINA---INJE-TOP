<?php
session_start();
require_once '../../config.php';

if ($_SERVER === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    $database = new Database();
    $db = $database->getConnection();

    $stmt = $db->prepare("SELECT user_id, username, password_hash, role FROM users WHERE email = :email AND is_active = 1");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        // Prevenção de Fixação de Sessão
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['last_activity'] = time(); // Para timeout de inatividade

        header("Location:../../public/index.php");
        exit;
    } else {
        header("Location:../../public/login.php?error=credenciais_invalidas");
        exit;
    }
}