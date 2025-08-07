<?php
function checkAuth($required_role = null) {
    session_start();
    
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../login.php');
        exit();
    }
    
    if ($required_role && $_SESSION['role'] != $required_role) {
        header('Location: ../unauthorized.php');
        exit();
    }
    
    return true;
}
?>