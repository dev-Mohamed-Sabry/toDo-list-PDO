<?php


require_once __DIR__ . "/Classes/Request.php";
require_once __DIR__ . "/Classes/Session.php";
require_once __DIR__ . "/Classes/Validation/Validation.php";


use TODOLIST_PDO\Classes\Request\Request;
use TODOLIST_PDO\Classes\Session\Session;
use TODOLIST_PDO\Classes\Validation\Validation;


$request = new Request();
$session = new Session();
$validation = new Validation();
