<?php

$success = $session->get("success");

if ($success) {
    echo "<div class='title'><p class='success'>$success</p></div>";
    $session->remove("success");
}
