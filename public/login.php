
<?php

require_once dirname(__DIR__) . '/app/controllers/AuthController.php';

$auth = new AuthController();

$mensagem = $auth->login();

require_once dirname(__DIR__) . '/app/views/auth/login.php';
