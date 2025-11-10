<?php

namespace TODOLIST_PDO\Classes\Request;

class Request
{

    public function get($key)
    {
        return isset($_GET[$key]) ? $_GET[$key] : null;
    }

    public function post($key)
    {
        return isset($_POST[$key]) ? $_POST[$key] : null;
    }

    public function checkGet($key)
    {
        return isset($_GET[$key]);
    }
    public function checkPost($key)
    {
        return isset($_POST[$key]);
    }

    public function trimHtmlChars($key)
    {
        return trim(htmlspecialchars(($key)));
    }


    public function header($file)
    {
        return header("location:$file");
    }
}
