<?php
if (session_status() === PHP_SESSION_NONE) {
	session_start();
}

require_once "controllers/controller.php";
require_once "models/model.php";
$mvc = new ControllerEnlacesPaginas();
$mvc -> plantilla();
?>