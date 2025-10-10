<?php
require_once("libs/smarty-5.5.1/libs/Smarty.class.php");

class Nosotros {
    public function show() {
        $smarty = new Smarty\Smarty();
        $smarty->setTemplateDir('./templates')
               ->setCompileDir('./templates_c');

        $equipo = ['Editor: Juan Garay', 'Fotografía: Steve Gomez'];
        $smarty->assign('nosotros', $equipo);

        $smarty->display('nosotros.tpl');
    }
}
