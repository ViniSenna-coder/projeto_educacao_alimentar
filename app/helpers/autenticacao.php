
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// VERIFICAR LOGIN
function exigirLogin(): void
{
    if (empty($_SESSION['usuario_id'])) {
        header('Location: login.php');
        exit;
    }
}

// VERIFICAR ADMINISTRADOR
function exigirAdministrador(): void
{
    exigirLogin();

    if (($_SESSION['usuario_tipo'] ?? '') !== 'admin') {
        header('Location: usuario.php');
        exit;
    }
}

// VERIFICAR USUARIO COMUM
function exigirUsuario(): void
{
    exigirLogin();

    if (($_SESSION['usuario_tipo'] ?? '') !== 'usuario') {
        header('Location: admin.php');
        exit;
    }
}
