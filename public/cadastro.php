
<?php

require_once dirname(__DIR__) . '/app/controllers/AuthController.php';

$auth = new AuthController();

$mensagem = $auth->cadastrar();

require_once dirname(__DIR__) . '/app/views/auth/cadastro.php';
