<?php
session_start();
include 'config.php'; // Include your database connection file

// Set your hardcoded login credentials (can be customized)
$valid_username = "daroobalgie";
$valid_password = "daroo2009"; // Change this to your preferred password

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php"); // Redirect to the login form
    exit;
}

// Handle login form submission
if (isset($_POST['username']) && isset($_POST['password'])) {
    if ($_POST['username'] === $valid_username && $_POST['password'] === $valid_password) {
        $_SESSION['loggedin'] = true;
    } else {
        $error = "Invalid username or password.";
    }
}

// Fetch orders if the user is logged in
$orders = [];
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    $sql = "SELECT * FROM orders ORDER BY id DESC";
    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        $orders = $result->fetch_all(MYSQLI_ASSOC);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daroobalgie Dashboard</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body class="page-body">

<?php if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) { ?>

    <!-- Login Form -->
    <div class="login-container">
        <h2 class="heading-secondary">Login to Access Dashboard</h2>
        <?php if (isset($error)) { echo "<p class='error-message'>$error</p>"; } ?>
        <form method="POST" action="">
            <input type="text" name="username" placeholder="Username" required><br>
            <input type="password" name="password" placeholder="Password" required><br>
            <button type="submit" class="login-btn">Login</button>
        </form>
    </div>

<?php } else { ?>

    <!-- Orders Dashboard (Only visible if logged in) -->
    <div class="dashboard-container">
        <h1 class="dashboard-title">Order Dashboard</h1>
        <a href="?logout=true&redirect=services.html" class="logout-btn">Logout</a>
        <table class="order-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Contact Number</th>
                    <th>Delivery Address</th>
                    <th>Container Type</th>
                    <th>Quantity</th>
                    <th>Message</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (!empty($orders)) {
                    foreach ($orders as $order) {
                        echo "<tr>";
                        echo "<td>" . $order['id'] . "</td>";
                        echo "<td>" . $order['name'] . "</td>";
                        echo "<td>" . $order['contact_number'] . "</td>";
                        echo "<td>" . $order['address'] . "</td>";
                        echo "<td>" . $order['container_type'] . "</td>";
                        echo "<td>" . $order['quantity'] . "</td>";
                        echo "<td>" . $order['message'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No orders yet.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

<?php } ?>

</body>
</html>

<?php
$conn->close(); // Close the database connection
?>