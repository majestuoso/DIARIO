<?php
require_once('bd.php');
require_once('libs/smarty-5.5.1/libs/Smarty.class.php');

class Noticia {
    public function show() {
        $id = $_GET['id'] ?? null;
        $noticia = null;

        foreach ($GLOBALS['db'] as $item) {
            if ($item['id'] == $id) {
                $noticia = $item;
                break;
            }
        }

        if ($noticia) {
            $smarty = new Smarty\Smarty();
            $smarty->setTemplateDir('./templates')
                   ->setCompileDir('./templates_c');

            $smarty->assign('noticia', $noticia);
            $smarty->display('noticia.tpl');
        } else {
            echo "Noticia no encontrada.";
        }
    }
}
