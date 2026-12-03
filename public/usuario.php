
<?php

require_once dirname(__DIR__) . '/app/helpers/autenticacao.php';

exigirUsuario();

require_once dirname(__DIR__) . '/app/views/usuario/perfil.php';
