
<?php

require_once dirname(__DIR__) . '/app/helpers/autenticacao.php';

exigirAdministrador();

require_once dirname(__DIR__) . '/app/models/Conteudo.php';

$modelConteudo = new Conteudo();

$conteudos = $modelConteudo->listar();

require_once dirname(__DIR__) . '/app/views/admin/conteudos.php';
