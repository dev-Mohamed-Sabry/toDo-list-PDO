<?php

namespace TODOLIST_PDO\Classes\Validation;

require_once __DIR__ . "/Validator.php";

use TODOLIST_PDO\Classes\Validation\Validator;

class Str implements Validator
{
    public function check($key, $value)
    {
        return is_numeric($value) ? ucfirst($key) . " " . "must be string" : false;
    }
}
