<?php
session_start();
$_SESSION['visites'] = ($_SESSION['visites']??0) +1;
echo "visites n°".$_SESSION['visites'];
?>