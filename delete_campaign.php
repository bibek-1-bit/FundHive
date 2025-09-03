<?php
require 'db_connection.php';
session_start();

// Ensure only admins can access this page
if ($_SESSION['user_name'] !== 'admin') {
    die("Access denied.");
}

// Fetch all running campaigns
$stmt = $pdo->query("SELECT * FROM campaigns");
$running_campaigns = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Running Campaigns</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        .top-bar {
            display: flex;
            justify-content: flex-start;
            gap: 20px;
            padding: 15px;
            background-color: #4CAF50;
            color: white;
            border-bottom: 3px solid #3e8e41;
        }

        .top-bar a {
            padding: 10px 20px;
            background-color: #333;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
        }

        .top-bar a:hover {
            background-color: #555;
        }

        h1 {
            margin: 40px 0;
            text-align: center;
            color: #333;
            font-size: 32px;
        }

        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        table, th, td {
            border: 1px solid #ddd;
        }

        th, td {
            padding: 15px;
            text-align: left;
        }

        th {
            background-color: #4CAF50;
            color: white;
            font-weight: 600;
        }

        td {
            background-color: white;
        }

        td button {
            padding: 8px 16px;
            background-color: #f44336;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        td button:hover {
            background-color: #d32f2f;
        }

        .action-buttons {
            display: flex;
            justify-content: space-between;
        }

        .action-buttons button {
            padding: 8px 16px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }

        .action-buttons button:hover {
            background-color: #45a049;
        }

        .search-container {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }

        .search-container input {
            padding: 10px;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ddd;
            width: 300px;
            margin-right: 10px;
        }

        .search-container button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
        }

        .search-container button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <a href="admin_review.php">Back to Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>

    <h1>Running Campaigns</h1>

    <!-- Search Bar -->
    <div class="search-container">
        <input type="text" placeholder="Search campaigns by title..." id="searchBar">
        <button onclick="searchCampaigns()">Search</button>
    </div>

    <table id="campaignsTable">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Target Amount</th>
                <th>Place</th>
                <th>Phone</th>
                <th>Category</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($running_campaigns as $campaign) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($campaign['title']); ?></td>
                    <td><?php echo htmlspecialchars($campaign['description']); ?></td>
                    <td><?php echo htmlspecialchars($campaign['target_amount']); ?></td>
                    <td><?php echo htmlspecialchars($campaign['place']); ?></td>
                    <td><?php echo htmlspecialchars($campaign['phone']); ?></td>
                    <td><?php echo htmlspecialchars($campaign['category']); ?></td>
                    <td><?php echo htmlspecialchars($campaign['start_date']); ?></td>
                    <td><?php echo htmlspecialchars($campaign['end_date']); ?></td>
                    <td>
                        <div class="action-buttons">
                            <form action="" method="POST" onsubmit="return confirm('Are you sure you want to delete this campaign?');">
                                <input type="hidden" name="campaign_id" value="<?php echo $campaign['campaign_id']; ?>">
                                <button type="submit" name="action" value="delete">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script>
        function searchCampaigns() {
            let input = document.getElementById('searchBar').value.toLowerCase();
            let rows = document.querySelectorAll('#campaignsTable tbody tr');
            
            rows.forEach(row => {
                let title = row.cells[0].textContent.toLowerCase();
                if (title.includes(input)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
    </script>

    <?php
    // Delete campaign functionality
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
        $campaign_id = $_POST['campaign_id'];

        // Prepare and execute the deletion
        $stmt = $pdo->prepare("DELETE FROM campaigns WHERE campaign_id = ?");
        $stmt->execute([$campaign_id]);

        if ($stmt->rowCount() > 0) {
            // Redirect back to the campaigns page
            header("Location: delete_campaign.php");
            exit;
        } else {
            echo "<script>alert('Error: Unable to delete campaign. Please try again later.');</script>";
        }
    }
    ?>
</body>
</html>
