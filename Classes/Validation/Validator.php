<?php


namespace TODOLIST_PDO\Classes\Validation;

interface Validator
{
    public function check($key, $value);
}
