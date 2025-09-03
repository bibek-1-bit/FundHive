<?php
// Start session and include database
session_start();
require 'db_connection.php';

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to access this page.");
}

$user_id = $_SESSION['user_id'];
$campaign_id = $_GET['campaign_id'] ?? null;

if (!$campaign_id) {
    die("Campaign not specified.");
}

// Fetch campaign details
try {
    $stmt = $pdo->prepare("SELECT * FROM campaigns WHERE campaign_id = :campaign_id AND user_id = :user_id");
    $stmt->bindParam(':campaign_id', $campaign_id, PDO::PARAM_INT);
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $campaign = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$campaign) {
        die("You are not authorized to manage this campaign.");
    }
} catch (PDOException $e) {
    die("Error fetching campaign: " . $e->getMessage());
}

// Handle updates
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $target_amount = $_POST['target_amount'];
    $place = $_POST['place'];

    try {
        $stmt = $pdo->prepare("UPDATE campaigns SET title = :title, description = :description, target_amount = :target_amount, place = :place WHERE campaign_id = :campaign_id AND user_id = :user_id");
        $stmt->bindParam(':title', $title, PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $stmt->bindParam(':target_amount', $target_amount, PDO::PARAM_INT);
        $stmt->bindParam(':place', $place, PDO::PARAM_STR);
        $stmt->bindParam(':campaign_id', $campaign_id, PDO::PARAM_INT);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: update_sucessful.php?success=Campaign updated successfully");
        exit;
    } catch (PDOException $e) {
        die("Error updating campaign: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Campaign</title>
  <style>
    /* Global Body Style */
body {
    font-family: Arial, sans-serif;
    background-color: #f8f9fa;
    margin: 0;
    padding: 0;
    color: #333;
}

/* Manage Campaign Page Styling */
.manage-campaign {
    max-width: 800px; /* Increased width for better layout handling */
    margin: 50px auto;
    padding: 20px;
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    text-align: center; /* Center text within the container */
}

.manage-campaign h1 {
    margin-bottom: 20px;
    color: #2c3e50;
}

.form-container {
    padding: 20px;
    margin: 0 auto;
    max-width: 600px; /* Adjusted max-width for responsiveness */
    background: #f9f9f9; /* Light background for the form */
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.form-container label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
    color: #555; /* Slightly darker text for labels */
}

.form-container input, 
.form-container textarea {
    width: calc(100% - 22px); /* Adjusted width to account for padding */
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    margin-bottom: 15px;
    font-size: 14px;
    box-sizing: border-box; /* Ensures padding is included in the width calculation */
}

.form-container textarea {
    height: 150px; 
    resize: vertical; 
}

.buttons {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

.btn-save, 
.btn-delete {
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 4px;
    color: white;
    font-size: 14px;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s ease; /* Smooth transition for button hover states */
}

.btn-save {
    background-color: #28a745;
}

.btn-save:hover {
    background-color: #218838;
}

.btn-delete {
    background-color: #dc3545;
}

.btn-delete:hover {
    background-color: #c82333;
}
</style>
</head>
<body>
  <div class="manage-campaign">
    <h1>Manage Campaign</h1>
    <form method="POST" enctype="multipart/form-data" class="form-container">
      <label>Title:</label>
      <input type="text" name="title" value="<?php echo htmlspecialchars($campaign['title']); ?>" required><br>
      <label>Description:</label>
      <textarea name="description" required><?php echo htmlspecialchars($campaign['description']); ?></textarea><br>
      <label>Target Amount:</label>
      <input type="number" name="target_amount" id="target_amount" value="<?php echo htmlspecialchars($campaign['target_amount']); ?>" required><br>
      <label>Place:</label>
      <input type="text" name="place" value="<?php echo htmlspecialchars($campaign['place']); ?>" required><br>
      <label>Contact Number:</label>
      <input type="tel" name="phone" value="<?php echo htmlspecialchars($campaign['phone']); ?>" pattern="[0-9]{10}" required><br>
      <label>Category:</label>
      <select name="category" required>
        <option value="education" <?php if ($campaign['category'] == 'education') echo 'selected'; ?>>Education</option>
        <option value="medical" <?php if ($campaign['category'] == 'medical') echo 'selected'; ?>>Medical</option>
        <option value="community" <?php if ($campaign['category'] == 'community') echo 'selected'; ?>>Community</option>
        <option value="creative" <?php if ($campaign['category'] == 'creative') echo 'selected'; ?>>Creative</option>
        <option value="other" <?php if ($campaign['category'] == 'other') echo 'selected'; ?>>Other</option>
      </select><br>
     
      <label>Upload Cover Photo:</label>
      <input type="file" name="campaign_photo" accept="image/*"><br>
      <img src="<?php echo htmlspecialchars($campaign['campaign_photo']); ?>" alt="Campaign Cover Photo" style="max-width: 200px;"><br>
      <div class="buttons">
        <button type="submit" class="btn-save">Save Changes</button>
        <a href="delete_campaign_user.php?campaign_id=<?php echo $campaign_id; ?>" class="btn-delete" onclick="return confirm('Are you sure?')">Delete Campaign</a>
      </div>
    </form>
  </div>
  <script>
  function validateForm() {
            const targetAmount = document.getElementById("target_amount").value;
            if (targetAmount <= 0) {
                alert("Target amount must be a positive value.");
                return false;
            }
        }
            </script>
</body>
</html>
