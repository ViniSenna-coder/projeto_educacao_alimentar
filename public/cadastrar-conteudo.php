
<?php

require_once dirname(__DIR__) . '/app/helpers/autenticacao.php';

exigirAdministrador();

require_once dirname(__DIR__) . '/app/views/admin/cadastrar-conteudo.php';
