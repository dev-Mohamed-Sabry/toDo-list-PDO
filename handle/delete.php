<?php

require_once __DIR__ . "/../inc/connection.php";
require_once __DIR__ . "/../App.php";

if ($request->checkGet('id')) {
    $id = $request->get('id');
    // $name = $request->get('name');

    $statement = $conn->prepare("SELECT id FROM todo WHERE id=:id");
    $statement->bindParam(":id", $id, PDO::PARAM_INT);
    $statement->execute();

    if ($statement->rowCount() > 0) {
        $statement = $conn->prepare("DELETE FROM todo WHERE id=:id ");
        $statement->bindParam(":id", $id, PDO::PARAM_INT);
        $output = $statement->execute();

        if ($output) {
            $session->set("success", "Status Deleted Successfully");
            $request->header("../index.php");
            exit;
        } else {
            $session->set("errors", ["Error While Deleting"]);
            $request->header("../index.php");
            exit;
        }
    } else {
        $session->set("errors", ["Note Not Found"]);
        $request->header("../index.php");
    }
} else {
    $session->set("errors", ["Note Not Found"]);
    $request->header("../index.php");
}
