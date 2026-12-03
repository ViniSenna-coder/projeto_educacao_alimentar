
<?php

require_once dirname(__DIR__) . '/app/helpers/autenticacao.php';

// Limpar os dados da sessão
$_SESSION = [];

// Remover cookie da sessão
if (ini_get('session.use_cookies')) {

    $parametros = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $parametros['path'],
        $parametros['domain'],
        $parametros['secure'],
        $parametros['httponly']
    );
}

// Destruir sessão
session_destroy();

// Redirecionar
header('Location: login.php');
exit;
