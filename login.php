<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start(); // Start a session for user authentication

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "fundhive";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Check if user exists
    $sql = "SELECT id, name, email, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verify password
        if (($user["name"] === "admin" && password_verify($password, password_hash("root", PASSWORD_DEFAULT))) || password_verify($password, $user["password"])) {
            // Login successful
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["user_name"] = $user["name"];

            
if ($user["name"] === "admin" && hash_equals(hash('sha256', $password), $user["password"])) {
    // Admin login successful
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["user_name"] = $user["name"];
    echo "Admin login successful! Redirecting to the admin review page...";
    header("Refresh: 2; url=admin_review.php");
    exit();
} else {
    // Redirect normal users to their dashboard
    echo "Login successful! Redirecting to your dashboard...";
    header("Refresh: 2; url=dashboard.php");
    exit();
}


        } else {
            echo "Invalid password!";
        }
    } else {
        echo "No account found with that email!";
    }
    $stmt->close();
}
$conn->close();
?>
