<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = $_POST['item_name'];
    $amount = $_POST['amount'];
    $category = $_POST['category'];

    $sql = "INSERT INTO expenses (item_name, amount, category) VALUES ('$item', '$amount', '$category')";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>