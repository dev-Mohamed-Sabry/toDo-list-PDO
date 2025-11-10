<?php

namespace TODOLIST_PDO\Classes\Validation;

require_once __DIR__ . "/Validator.php";

use TODOLIST_PDO\Classes\Validation\Validator;

class Required implements Validator
{
    public function check($key, $value)
    {
        return empty($value) ? ucfirst($key) . " " . " is required" : false;
    }
}