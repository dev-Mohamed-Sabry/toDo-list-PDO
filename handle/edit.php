<?php
require_once __DIR__ . "/../inc/connection.php";
require_once __DIR__ . "/../App.php";



//submit    ,   id

if ($request->checkGet('id') && $request->checkPost("submit")) {
    $id = $request->get("id");
    $title = $request->trimHtmlChars($request->post("title"));


    // Validation
    $validation->validate("title", $title, ["Required", "Str"]);
    $errors = $validation->getError();

    if (empty($errors)) {
        // UPDATE
        $statement =  $conn->prepare("SELECT id FROM todo WHERE `id`=:id");
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        $statement->execute();

        if ($statement->rowCount() > 0) {
            $statement = $conn->prepare("UPDATE  todo SET `title`=:title WHERE id=:id");
            $statement->bindParam(":title", $title, PDO::PARAM_STR);
            $statement->bindParam(":id", $id, PDO::PARAM_INT);
            $output =  $statement->execute();
            if ($output) {
                $session->set("success", "Note Updated Successfully");
                $request->header("../index.php");
                exit;
            } else {
                $session->set("errors", ["Error While Editing"]);
                $request->header("../index.php");
                exit;
            }
        } else {
            $session->set("errors", $errors);
            $request->header("../edit.php?id=$id");
            exit;
        }
    } else {
        $session->set("errors", ["Note Not Found"]);
        $request->header("../index.php");
        exit;
    }
} else {
    $session->set("errors", ["Something Went Wrong"]);
    $request->header("../index.php");
    exit;
}
