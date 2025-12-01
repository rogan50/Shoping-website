<?php
$conn = new mysqli("localhost", "root", "", "cart");

//Check connection
if($conn->connect_error) {
    die("connection failed");
}

//read all products from database
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $conn->query($sql);

//put all products inside an array
$products = [];

while($row = $result->fetch_assoc()) {
    if(trim($row["name"]) === "" ||
    trim($row["price"]) === "" ||
    trim($row["image"]) === "")
    {
        continue;
    }
    $products[] = $row;
}

header("Content-Type: application/json");
echo json_encode($products);
?>