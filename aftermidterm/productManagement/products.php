<?php
require ("config.php");

// wuxuu ka hortagaa in calaamadda ' ay jebiso SQL-ka
foreach ($_POST as $key => $value) {
    $_POST[$key] = $conn->real_escape_string($value);
}

$action = $_POST["action"];

$select = "SELECT id, Name AS name, Category AS category, `Date` AS date,
           Buy AS purchase_price, Sell AS selling_price, Qty AS quantity FROM products";

function readAll($conn) {
    global $select;
    $result = $conn->query($select);

    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    echo json_encode(["status" => true, "message" => "Products Found", "data" => $data]);
}

function read($conn) {
    global $select;
    extract($_POST);
    $result = $conn->query("$select WHERE id = '$id'");

    if ($result->num_rows > 0) {
        $data = $result->fetch_assoc();
        echo json_encode(["status" => true, "message" => "Product Found", "data" => $data]);
    } else {
        echo json_encode(["status" => false, "message" => "Product Not Found"]);
    }
}

function create($conn) {
    extract($_POST);

    $sql = "INSERT INTO products (Name, Category, `Date`, Buy, Sell, Qty)
            VALUES ('$name', '$category', '$date', '$purchase_price', '$selling_price', '$quantity')";

    if ($conn->query($sql)) {
        echo json_encode(["status" => true, "message" => "Product has been saved successfully"]);
    } else {
        echo json_encode(["status" => false, "message" => "Product has not been saved: " . $conn->error]);
    }
}

function update($conn) {
    extract($_POST);

    $sql = "UPDATE products SET Name='$name', Category='$category', `Date`='$date',
            Buy='$purchase_price', Sell='$selling_price', Qty='$quantity' WHERE id = '$id'";

    if ($conn->query($sql)) {
        echo json_encode(["status" => true, "message" => "Product has been updated successfully"]);
    } else {
        echo json_encode(["status" => false, "message" => "Product has not been updated: " . $conn->error]);
    }
}

function delete($conn) {
    extract($_POST);

    if ($conn->query("DELETE FROM products WHERE id = '$id'")) {
        echo json_encode(["status" => true, "message" => "Product has been deleted successfully"]);
    } else {
        echo json_encode(["status" => false, "message" => "Product has not been deleted"]);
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
