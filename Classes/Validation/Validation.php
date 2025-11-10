<?php

namespace TODOLIST_PDO\Classes\Validation;

require_once __DIR__ . "/Required.php";
require_once __DIR__ . "/Str.php";


class Validation
{
    private $errors = [];
    public function validate($key, $value, $rules)
    {


        foreach ($rules as $rule) {
            // جلب مسار كل ملف ديناميك و بالتالي يكون عندنا أكسس على الكلاس و نطلع منه أوبجكت
            $rule = "TODOLIST_PDO\\Classes\\Validation\\" . $rule;
            // var_dump($rule);
            $object = new $rule;
            $error = $object->check($key, $value);

            if ($error != false) {
                $this->errors[] = $error;
            }
        }
    }

    public function getError()
    {
        return $this->errors;
    }
}
