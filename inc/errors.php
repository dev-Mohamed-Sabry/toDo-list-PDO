<?php


$errors = $session->get("errors");

if ($errors) {
    foreach ($errors as $error) {
        echo "<div class='title'><p class='error'>$error</p></div>";
    }
    $session->remove("errors");
}
