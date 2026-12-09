<?php
echo $_SERVER['REQUEST_METHOD'],'', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), "\n";
echo json_encode($_GET), "\n";
?>