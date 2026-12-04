
<?php

require_once dirname(__DIR__) . '/app/helpers/autenticacao.php';

exigirAdministrador();

require_once dirname(__DIR__) . '/app/controllers/ConteudoController.php';

$controller = new ConteudoController();

// SE FOR UMA SOLICITAÇÃO POST, ATUALIZA A PUBLICAÇÃO
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $controller->atualizar();

} else {

    // SE FOR GET, CARREGA A PUBLICAÇÃO PARA EDIÇÃO
    $controller->editar();

}
