<?php
require_once('librerias/smarty-5.5.1/libs/Smarty.class.php');

class Propaganda {
    public function show() {
        $smarty = new Smarty\Smarty();
        $smarty->setTemplateDir('templates');
        $smarty->setCompileDir('templates_c');
        $smarty->display('propaganda.tpl');
    }
}
