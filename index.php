<?php

require_once("librerias/smarty-5.5.1/libs/Smarty.class.php");
require_once("bd.php");

$smarty = new Smarty\Smarty();
$smarty->setTemplateDir('./templates')
       ->setCompileDir('./templates_c');

$smarty->assign('noticias', $db);

// Ejemplo de propaganda adicional
$propaganda = [
  ['imagen' => 'assets/banner1.jpg', 'link' => 'https://ejemplo.com'],
  ['imagen' => 'assets/banner2.jpg', 'link' => 'https://otro.com']
];
$smarty->assign('propaganda', $propaganda);

$smarty->display('index.tpl');
