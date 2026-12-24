<?php
require ("config.php");

$action = $_POST["action"];

function readAll($conn) {

    $sql = "SELECT * FROM students";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

    $data = [];

    while ($row = $result->fetch_assoc()) {

    $data[] = $row;

    }

    echo json_encode(["status" => true, "message" => "Students Found", "data" => $data]);

    } else {

    echo json_encode(["status" => false, "message" => "Students Not Found"]);


    }

}

function read($conn) {
    extract($_POST);
    $sql = "SELECT * FROM students WHERE id = '$id'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

    $data = $result->fetch_assoc();

    echo json_encode(["status" => true, "message" => "Students Found", "data" => $data]);

    } else {

    echo json_encode(["status" => false, "message" => "Students Not Found"]);


    }

}

function create($conn) {
    extract($_POST);

    $sql = "INSERT INTO `students`(Fullname, `Email`, `$place_of_birthh`, `Gender`, `Faculty`, `Comment`) 
    VALUES ('$Fullname', '$Email', '$$place_of_birth', '$Gender', '$Faculty', '$Comment')";

    $result = $conn->query($sql);
    if ($result) {
        echo json_encode(["status" => true, "message" => "Students has been saved successfully"]);

    } else {
        echo json_encode(["status" => false, "message" => "Students has not been saved successfully" . $conn->error]);

    }

}

function update($conn) {
    extract($_POST);

    $sql = "UPDATE `students` SET `Fullname`='$Fullname',`Email`='$Email',`Place of Birth`='$Place of Birth',`Gender`='$Gender',`Faculty`='$Faculty',`Comment`='$Comment' WHERE id = '$id'";

    $result = $conn->query($sql);
    if ($result) {
        echo json_encode(["status" => true, "message" => "Students has been updated successfully"]);

    } else {
        echo json_encode(["status" => false, "message" => "Students has not been updated successfully"]);

    }

}


function delete($conn) {
    extract($_POST);

    $sql = "DELETE FROM students WHERE id = '$id'";

    $result = $conn->query($sql);
    if ($result) {
        echo json_encode(["status" => true, "message" => "Students has been deleted successfully"]);

    } else {
        echo json_encode(["status" => false, "message" => "Students has not been deleted successfully"]);

    }

}



if ($action == "create") {
    create($conn);
} else if ($action == "update") {
    update($conn);
} else if ($action == "readAll") {
    readAll($conn);
} else if ($action == "read") {
    read($conn);
} else if ($action == "delete") {
    delete($conn);
}


?>