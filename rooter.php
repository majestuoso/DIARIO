<?php
require_once('noticia.php');
require_once('nosotros.php');
require_once('propaganda.php');

$action = $_GET['action'] ?? 'home';

switch ($action) {
    case 'nosotros':
        $nosotros = new Nosotros();
        $nosotros->show();
        break;

    case 'noticia':
        $noticia = new Noticia();
        $noticia->show();
        break;

    case 'propaganda':
        $propaganda = new Propaganda();
        $propaganda->show();
        break;

    case 'home':
    case 'inicio':
        require_once('bd.php');
        require_once('libs/smarty-5.5.1/libs/Smarty.class.php');

        $smarty = new Smarty\Smarty();
        $smarty->setTemplateDir('./templates')
               ->setCompileDir('./templates_c');

        $smarty->assign('noticias', $db);
        $smarty->display('index.tpl');
        break;

    default:
        include('templates/home.tpl');
        break;
}
