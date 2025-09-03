<?php
require 'db_connection.php';
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to donate.");
}

$user_id = $_SESSION['user_id'];

// Check if campaign_id is passed
if (!isset($_GET['campaign_id'])) {
    die("Campaign ID is required.");
}

$campaign_id = $_GET['campaign_id'];

// Fetch campaign details for the selected campaign
try {
    $stmt = $pdo->prepare("SELECT c.*, u.name AS creator_name 
                           FROM campaigns c
                           JOIN users u ON c.user_id = u.id
                           WHERE c.campaign_id = :campaign_id");
    $stmt->execute([':campaign_id' => $campaign_id]);
    $campaign = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$campaign) {
        die("Campaign not found.");
    }
} catch (PDOException $e) {
    die("Error fetching campaign details: " . $e->getMessage());
}

// Server-side validation for donation amount
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['amount']) && $_POST['amount'] < 10) {
        die("Donation amount must be at least Rs. 10.");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donate - FundHive</title>
    <style>
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fa;
            margin: 0;
            padding: 0;
            color: #333;
        }

        header {
            background-color: #007bff;
            color: white;
            padding: 15px 0;
            text-align: center;
        }

        nav {
            margin-top: 10px;
        }

        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .donation-details {
            padding: 30px;
            text-align: center;
        }

        .container {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 0 auto;
        }

        h2 {
            color: #007bff;
            margin-bottom: 20px;
        }

        p {
            font-size: 16px;
            margin: 10px 0;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .form-group input {
            padding: 10px;
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }

        .form-group input[type="number"]:focus {
            border-color: #007bff;
            outline: none;
        }

        button {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            font-size: 18px;
            cursor: pointer;
        }

        button:hover {
            background-color: #218838;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            padding: 20px;
            background-color: #007bff;
            color: white;
        }
    
    </style>
</head>
<body>
    <header>
        <h1>FundHive</h1>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="all_campaigns.php">All Campaigns</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <section class="donation-details">
        <div class="container">
            <h2>Donate to: <?php echo htmlspecialchars($campaign['title']); ?></h2>
            
            <p><strong>Target Amount:</strong> Rs. <?php echo htmlspecialchars($campaign['target_amount']); ?></p>

            <!-- Donation Form -->
            <form action="process_donation.php" method="POST">
                <input type="hidden" name="campaign_id" value="<?php echo $campaign['campaign_id']; ?>">

                <div class="form-group">
                    <label for="amount">Donation Amount:</label>
                    <input type="number" name="amount" id="amount" placeholder="Enter donation amount" required min="10" step="0.01">
                </div>

                <button type="submit">Donate via esewa</button>
            </form>
        </div>
    </section>

</body>
</html>
