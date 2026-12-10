<?php
include_once __DIR__."/includes/config.php";
include_once __DIR__."/includes/class.php";
include_once __DIR__."/includes/function.php";

$app = new Application($config);
$module = isset($_REQUEST['module']) ? $_REQUEST['module'] : "halamanlogin";
$action = isset($_REQUEST['action']) ? $_REQUEST['action'] : "index";

if (!($module == "halamanlogin" && in_array($action, array("index", "halamanlogin")))) {
    if (!isset($_SESSION['user'])) {
        header("Location:".$app->domain);
    }
}

$content = $app->getController($module, $action);

include_once __DIR__."/page.php";
?>