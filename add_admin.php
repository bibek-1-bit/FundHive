<?php
// Include the database connection file
include 'db_connection.php'; 

try {
    // Hash the admin password
    $admin_password = password_hash("root@", PASSWORD_DEFAULT); // Replace "root" with your desired admin password

    // Insert the admin credentials into the users table
    $sql = "INSERT INTO users (name, email, password) VALUES ('admin', 'admin@gmail.com', :password)"
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':password', $admin_password);

    // Execute the query
    if ($stmt->execute()) {
        echo "Admin account created successfully!";
    } else {
        echo "Failed to create the admin account.";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
