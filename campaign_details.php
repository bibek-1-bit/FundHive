<?php

require 'db_connection.php';
session_start();

if (!isset($_GET['campaign_id'])) {
    die("Campaign ID is required.");
}

$campaign_id = $_GET['campaign_id'];
$user_id = $_SESSION['user_id'];

try {
    // Fetch campaign details along with the creator's name
    $stmt = $pdo->prepare("SELECT c.*, u.name AS creator_name 
                           FROM campaigns c
                           JOIN users u ON c.user_id = u.id
                           WHERE c.campaign_id = :campaign_id");
    $stmt->execute([':campaign_id' => $campaign_id]);
    $campaign = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$campaign) {
        die("Campaign not found.");
    }

    // Fetch total donations for this campaign
    $stmt = $pdo->prepare("SELECT SUM(amount) AS total_donated FROM donation WHERE campaign_id = :campaign_id");
    $stmt->execute([':campaign_id' => $campaign_id]);
    $donation = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_donated = $donation['total_donated'] ?? 0;

    // Fetch all donors for this campaign
    $stmt = $pdo->prepare("SELECT u.name AS donor_name, d.amount AS donation_amount
                           FROM donation d
                           JOIN users u ON d.user_id = u.id
                           WHERE d.campaign_id = :campaign_id");
    $stmt->execute([':campaign_id' => $campaign_id]);
    $donors = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate percentage progress
    $target_amount = $campaign['target_amount'];
    $progress = ($target_amount > 0) ? ($total_donated / $target_amount) * 100 : 0;
    $progress = min(100, max(0, $progress)); // Ensure value is between 0 and 100

    $is_creator = ($campaign['user_id'] == $user_id);
} catch (PDOException $e) {
    die("Error fetching campaign details: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($campaign['title']); ?> - FundHive</title>
</head>
<body>
    <header>
        <div class="navbar">
            <h1>FundHive</h1>
            <nav>
                <a href="dashboard.php">Dashboard</a>
                <a href="all_campaigns.php">All Campaigns</a>
                <a href="logout.php">Logout</a>
            </nav>
        </div>
    </header>

    <section class="campaign-container">
        <div class="campaign">
            <img class="campaign-image" src="<?php echo htmlspecialchars($campaign['photo'] ?: 'default-campaign.jpg'); ?>" alt="Campaign Image">
            <div class="campaign-details">
                <h2><?php echo htmlspecialchars($campaign['title']); ?></h2>
                <p class="description"><?php echo nl2br(htmlspecialchars($campaign['description'])); ?></p>
                
                <div class="campaign-stats">
                    <p><strong>Target Amount:</strong> Rs. <?php echo number_format($target_amount); ?></p>
                    <p><strong>Total Raised:</strong> Rs. <?php echo number_format($total_donated); ?></p>
                </div>
                
                <!-- Donation Progress Bar -->
                <div class="progress-container">
                    <div class="progress-bar" style="width: <?php echo $progress; ?>%"> 
                        <?php echo round($progress, 2); ?>% 
                    </div>
                </div>
                
                <p><strong>Location:</strong> <?php echo htmlspecialchars($campaign['place']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($campaign['phone']); ?></p>
                <p><strong>Category:</strong> <?php echo htmlspecialchars($campaign['category']); ?></p>
                <p><strong>Start Date:</strong> <?php echo htmlspecialchars($campaign['start_date']); ?></p>
                <p><strong>End Date:</strong> <?php echo htmlspecialchars($campaign['end_date']); ?></p>
                <p><strong>Posted By:</strong> <?php echo htmlspecialchars($campaign['creator_name']); ?></p>
                
                <div class="action-buttons">
                    <?php if ($is_creator): ?>
                        <a class="btn primary" href="manage_campaign.php?campaign_id=<?php echo $campaign['campaign_id']; ?>">Manage Campaign</a>
                    <?php else: ?>
                        <a class="btn success" href="donation_option.php?campaign_id=<?php echo $campaign['campaign_id']; ?>">Donate Now</a>
                    <?php endif; ?>
                    <button class="btn secondary" onclick="showDonors()">View Donors</button>
                </div>
            </div>
        </div>
    </section>

   <!-- Modal for Donor Details -->
<div id="donorModal" class="modal">
    <div class="modal-content">
        <!-- Close Button -->
        <span class="close-btn" onclick="closeModal()">&times;</span>
        <h3>Donations</h3>
        <table>
            <thead>
                <tr>
                    <th>Donors</th>
                    <th>Donation Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($donors as $donor): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($donor['donor_name']); ?></td>
                        <td>Rs. <?php echo number_format($donor['donation_amount']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>


    <!-- CSS -->
    <style>
        /* General Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f4f8;
            color: #333;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        h1, h2 {
            font-weight: bold;
        }

        /* Navbar */
        .navbar {
            background-color:rgb(74, 132, 194);
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .navbar h1 {
            font-size: 2rem;
            font-weight: 600;
        }

        .navbar nav a {
            margin: 0 20px;
            color: #ecf0f1;
            font-size: 1.1rem;
        }

        .navbar nav a:hover {
            color: #f39c12;
        }

        /* Campaign Container */
        .campaign-container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 30px;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .campaign {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 40px;
            align-items: center;
        }

        .campaign-image {
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .campaign-details {
            padding: 20px;
        }

        .campaign h2 {
            font-size: 2.2rem;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .description {
            font-size: 1.1rem;
            color:rgb(72, 73, 73);
            margin-bottom: 20px;
        }

        .campaign-stats p {
            font-size: 1.2rem;
            color: #34495e;
            margin-bottom: 8px;
        }

        .progress-container {
            width: 100%;
            background-color: #ecf0f1;
            border-radius: 5px;
            margin: 20px 0;
            height: 30px;
        }

        .progress-bar {
            height: 100%;
            background-color: #27ae60;
            border-radius: 5px;
            text-align: center;
            color: white;
            line-height: 30px;
            font-weight: bold;
        }

        /* Action Buttons */
        .action-buttons {
            margin-top: 30px;
            display: flex;
            gap: 20px;
        }

        .btn {
            display: inline-block;
            padding: 14px 35px;
            font-size: 1.1rem;
            border-radius: 6px;
            text-align: center;
            transition: background-color 0.3s, transform 0.3s, box-shadow 0.3s;
        }

        .btn.primary {
            background-color: #3498db;
            color: white;
            border: none;
        }

        .btn.primary:hover {
            background-color: #2980b9;
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }

        .btn.success {
            background-color: #2ecc71;
            color: white;
            border: none;
        }

        .btn.success:hover {
            background-color: #27ae60;
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(46, 204, 113, 0.3);
        }

        .btn.secondary {
            background-color: #95a5a6;
            color: white;
            border: none;
        }

        .btn.secondary:hover {
            background-color: #7f8c8d;
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(127, 140, 141, 0.3);
        }

        /* Modal Styles */
.modal {
    display: none;
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.4);
}

.modal-content {
    background-color: white;
    margin: 15% auto;
    padding: 20px;
    border-radius: 8px;
    width: 80%;
    max-width: 600px;
    position: relative; /* Add this to position the close button properly */
}

.close-btn {
    color: #aaa;
    font-size: 28px;
    font-weight: bold;
    position: absolute;
    top: 10px;
    right: 20px;
    cursor: pointer;
}

.close-btn:hover,
.close-btn:focus {
    color: black;
    text-decoration: none;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table, th, td {
    border: 1px solid #ddd;
    padding: 8px;
}

th {
    background-color: #f2f2f2;
    text-align: left;
}

    </style>

    <!-- JavaScript -->
    <script>
        function showDonors() {
            document.getElementById("donorModal").style.display = "block";
        }

        function closeModal() {
            document.getElementById("donorModal").style.display = "none";
        }
    </script>

</body>
</html>
