<?php
session_start();
date_default_timezone_set('Asia/Jayapura');
require_once "../vendor/autoload.php";
require_once "../app/config/config.php";
require_once "../app/core/Database.php";
require_once "../app/includes/auth.php";
require_once "../app/includes/functions.php";
require_once "../app/core/Controller.php";
require_once "../app/core/Flash.php";
require_once "../app/core/App.php";
$app = new App();