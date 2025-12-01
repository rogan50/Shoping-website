<?php
// connect to database
$conn = new mysqli("localhost", "root", "", "cart");

if (isset($_POST["add"])) {

    // form values
    $name = $_POST["name"];
    $price = $_POST["price"];

    // handle image upload
    $imageName = $_FILES["image"]["name"];
    $imageTmp = $_FILES["image"]["tmp_name"];

    // save image inside images folder
    move_uploaded_file($imageTmp, "images/" . $imageName);

    // insert into database
    $sql = "INSERT INTO products (name, price, image) 
            VALUES ('$name', '$price', 'images/$imageName')";
    $conn->query($sql);

    echo "<p style='color:green;'>Product added!</p>";
}

// *Delete product section*
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // get image file name
    $res = $conn->query("SELECT image FROM products WHERE id=$id");
    $row = $res->fetch_assoc();
    $imageFile = $row['image'];

    // delete image file from folder
    if (file_exists($imageFile)) {
        unlink($imageFile);
    }

    // delete from database
    $conn->query("DELETE FROM products WHERE id=$id");
    echo "<p style='color:red;'>Product deleted!</p>";
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Admin Panel </title>
        <style>
            body {
                font-family: 'segoe UI' , Tahoma, Geneva, Verdana, sans-serif;
                background: #f0f4f8;
                margin: 0;
                padding: 0;
            }

            nav {
                background-color: rgb(226, 60, 88);
                color: white;
                padding: 10px;
                display: flex;
                justify-content: space-between;
                font-size: 20px;
                height: 50px;
                width: 100%;
            }

            .footer {
                background-color: rgb(226, 60, 88);
            }
            h2 {
                text-align:center;
                margin: 20px 0;
                color: #333;
            }

            form {
                background: #fff;
                max-width: 500px;
                margin: 20px auto;
                padding: 25px;
                border-radius: 0 5px 15px rgba(0, 0, 0, 0.1);
            }
            input[type="text"], input[type="number"], input[type="file"]{
                width: 100%;
                padding: 12px;
                margin: 10px 0;
                border: 1px solid #ccc;
                border-radius: 6px;
                box-sizing: border-box;
                font-size: 16px;
            }

            button {
                width: 100%;
                padding: 12px;
                background: limegreen;
                color: white;
                border:none;
                border-radius: 6px;
                font-size: 16px;
                cursor: pointer;
                transition: background 0.3s;
            }

            button:hover {
                background: green;
            }

            p {
                text-align: center;
                color: green;
                font-weight: bold;
                font-size: 25px;
            }

            table {
                width: 90%;
                margin: 30px auto;
                border-collapse: collapse;
                background: #fff;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            th, td {
                padding: 12px 15px;
                text-align: center;
            }
            th {
                background: limegreen;
                color: white;
            }

            tr:nth-child(even) {
                background: #f2f2f2;
            }
            img {
                border-radius: 6px;
            }

            a {
                padding: 6px 12px;
                background: #dc3545;
                color: white;
                text-decoration: none;
                border-radius: 6px;
                transition: background 0.3s;
            }

            a:hover {
                background: #a71d2a;
            }

            @media screen and (max-width: 600px) {
                form, table {
                    width: 96%;
                }
                th, td, {
                    font-size: 14px;
                    padding: 8px;
                }
            }
        </style>
    <head>
<body>
    <nav> </nav>

<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Product name" required><br><br>
    <input type="number" name="price" placeholder="Price" required><br><br>
    <input type="file" name="image" required><br><br>
    <button type="submit" name="add">Add Product</button>
</form>

<hr>

<h2>All Products</h2>
<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
        <th>Image</th>
        <th>Action</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM products");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['price']."</td>";
        echo "<td><img src='".$row['image']."' width='100'></td>";
        echo "<td><a href='?delete=".$row['id']."' onclick='return confirm(\"Are you sure you want to delete this product?\")'>Delete</a></td>";
        echo "</tr>";
    }
    ?>
</table>

<footer>
    <div class="footer"></div>
</footer>
</body>
</html>