<?php
include 'vendor/autoload.php';
$templates = new League\Plates\Engine('templates');
include($_SERVER['DOCUMENT_ROOT'] . "/ws/include.php");

$writelink = ['airport' => 24, 'intercity' => 39, 'city' => 23, 'service' => 32];
$CCpu->lang = $CCpu->mainLang;
$Pagelinks = $CCpu->alterlinks($writelink);
$defaultLinks = $CCpu->getPagesURLs();
$Db->setlang($CCpu->lang);
$Main->lang = $CCpu->lang;
$GLOBALS['ar_define_langterms'] = $Main->GetDefineLangTerms($CCpu->lang);
$pageData = ['template' => 'home-figma-test'];

require_once 'controllers/controller.php';
$controllerobj = new controller();

mb_internal_encoding('UTF-8');
header('Content-Type: text/html; charset=utf-8');
echo $controllerobj->homefigmatest(); // $$$$$ Supply the complete refresh payload on the standalone test route.
