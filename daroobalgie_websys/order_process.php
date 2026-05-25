<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $contact_number = $_POST['contact_number'];
    $address = $_POST['address'];
    $container_type = $_POST['container_type'];
    $quantity = $_POST['quantity'];
    $message = $_POST['message'];

    // If the selected value is "Other", override it with the custom value from the text input
    if ($container_type === "Other" && !empty($_POST['otherContainer'])) {
        $container_type = $_POST['otherContainer'];
    }

    // Insert order into the database
    $sql = "INSERT INTO orders (name, contact_number, address, container_type, quantity, message)
            VALUES ('$name', '$contact_number', '$address', '$container_type', '$quantity', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "Order placed successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    // Automatically delete orders older than 24 hours
    $delete_sql = "DELETE FROM orders WHERE created_at < NOW() - INTERVAL 1 DAY";
    $conn->query($delete_sql);

    // Close the connection once at the end
    $conn->close();
}
?>
