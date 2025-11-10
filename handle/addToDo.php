<?php

require_once __DIR__ . "/../inc/connection.php";
require_once __DIR__ . "/../App.php";
require_once __DIR__ . "/../Classes/Validation/Required.php";
require_once __DIR__ . "/../Classes/Validation/Str.php";


// Submit
if ($request->checkPost('submit')) {
    //  Catch data
    $title = $request->trimHtmlChars($request->post("title"));
    //  Validation with Column name From DB
    $validation->validate("title", $title, ["Required", "Str"]);
    //  error
    $errors = $validation->getError();
    // var_dump($errors);

    // INSERT INTO DATABASE
    if (empty($errors)) {
        $statement = $conn->prepare("INSERT INTO todo (`title`) VALUES (:title)");
        $statement->bindParam(":title", $title, PDO::PARAM_STR);
        $output = $statement->execute();
        if ($output) {
            $session->set("success", "Data Inserted Successfully");
            $request->header("../index.php");
            exit;
        } else {
            $session->set("errors", ["Something Went Wrong"]);
            $request->header("../index.php");
        }
    } else {
        $session->set("errors", $errors);
        $request->header("../index.php");
    }
} else {
    //  Redirect to Index
    $request->header("../index.php");
    exit;
}





// Insert


// REturn Errors