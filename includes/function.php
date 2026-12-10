<?php
function debug() {
    foreach (func_get_args() as $arg) {
        echo "<pre>".print_r($arg, true)."</pre>";
    }
}
function debuv() {
    foreach (func_get_args() as $arg) {
        echo "<pre>";
        var_dump($arg);
        echo "</pre>";
    }
}
?>