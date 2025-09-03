<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'db_connection.php';

// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to create a campaign.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get user ID from session
        $user_id = $_SESSION['user_id'];

        // Get form inputs and sanitize them
        $title = htmlspecialchars($_POST['title']);
        $description = htmlspecialchars($_POST['description']);
        $target_amount = filter_var($_POST['target_amount'], FILTER_VALIDATE_FLOAT);
        $place = htmlspecialchars($_POST['place']);
        $phone = filter_var($_POST['phone'], FILTER_SANITIZE_NUMBER_INT);
        $category = htmlspecialchars($_POST['category']);
        $dates = explode(" to ", htmlspecialchars($_POST['campaign_dates']));
        $start_date = $dates[0];
        $end_date = $dates[1];
        $status = 'pending'; // Default status

        // Allowed file extensions
        $allowed_photo_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        $allowed_doc_extensions = ['pdf', 'jpg', 'jpeg', 'png'];
        $max_file_size = 2 * 1024 * 1024; // 2MB

        // Handle campaign photo upload
        if (isset($_FILES['campaign_photo']) && $_FILES['campaign_photo']['error'] === 0) {
            $photo_name = $_FILES['campaign_photo']['name'];
            $photo_tmp_name = $_FILES['campaign_photo']['tmp_name'];
            $photo_size = $_FILES['campaign_photo']['size'];
            $photo_ext = strtolower(pathinfo($photo_name, PATHINFO_EXTENSION));

            if (!in_array($photo_ext, $allowed_photo_extensions) || $photo_size > $max_file_size) {
                throw new Exception("Invalid campaign photo file type or size.");
            }

            $photo_new_name = uniqid('campaign_', true) . '.' . $photo_ext;
            $photo_upload_path = 'uploads/' . $photo_new_name;
            if (!move_uploaded_file($photo_tmp_name, $photo_upload_path)) {
                throw new Exception("Failed to upload campaign photo.");
            }
        } else {
            throw new Exception("Error uploading campaign photo.");
        }

        // Handle permission document upload
        if (isset($_FILES['permission_document']) && $_FILES['permission_document']['error'] === 0) {
            $doc_name = $_FILES['permission_document']['name'];
            $doc_tmp_name = $_FILES['permission_document']['tmp_name'];
            $doc_size = $_FILES['permission_document']['size'];
            $doc_ext = strtolower(pathinfo($doc_name, PATHINFO_EXTENSION));

            if (!in_array($doc_ext, $allowed_doc_extensions) || $doc_size > $max_file_size) {
                throw new Exception("Invalid permission document file type or size.");
            }

            $doc_new_name = uniqid('permission_', true) . '.' . $doc_ext;
            $doc_upload_path = 'permission_documents/' . $doc_new_name;  // Store relative path
            if (!move_uploaded_file($doc_tmp_name, 'uploads/' . $doc_upload_path)) {
                throw new Exception("Failed to upload permission document.");
            }
        } else {
            throw new Exception("Error uploading permission document.");
        }

        // Insert campaign request into the database
        $stmt = $pdo->prepare("INSERT INTO campaign_requests 
            (user_id, title, description, target_amount, photo, permission_document, place, phone, category, start_date, end_date, status) 
            VALUES 
            (:user_id, :title, :description, :target_amount, :photo, :permission_document, :place, :phone, :category, :start_date, :end_date, :status)");
        
        $stmt->execute([
            ':user_id' => $user_id,
            ':title' => $title,
            ':description' => $description,
            ':target_amount' => $target_amount,
            ':photo' => $photo_upload_path,
            ':permission_document' => $doc_upload_path,  // Store relative path in database
            ':place' => $place,
            ':phone' => $phone,
            ':category' => $category,
            ':start_date' => $start_date,
            ':end_date' => $end_date,
            ':status' => $status
        ]);

        header('Location: pending.php?campaign_id=' . $pdo->lastInsertId());
        exit;
    } catch (PDOException $e) {
        error_log("Database Error: " . $e->getMessage(), 3, '/path/to/error.log');
        echo "Error occurred while creating the campaign. Please try again later.";
    } catch (Exception $e) {
        echo $e->getMessage();
    }
} else {
    echo "Invalid request method.";
}
?>
