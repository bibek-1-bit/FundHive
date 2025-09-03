<?php
require 'db_connection.php';
session_start();

if ($_SESSION['user_name'] !== 'admin') {
    die("Access denied.");
}

$stmt = $pdo->query("SELECT * FROM campaign_requests WHERE status = 'pending'");
$campaign_requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Review Campaigns</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            margin: 20px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            padding: 15px;
            background-color: #4CAF50;
            color: white;
            border-radius: 8px 8px 0 0;
        }
        .top-bar a, .top-bar button {
            padding: 10px 15px;
            background-color: white;
            color: #4CAF50;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .top-bar a:hover, .top-bar button:hover {
            background-color: #ddd;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        button {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        .approve-btn {
            background-color: #28a745;
            color: white;
        }
        .disapprove-btn {
            background-color: #dc3545;
            color: white;
        }
        .approve-btn:hover, .disapprove-btn:hover {
            opacity: 0.8;
        }
        .filter-bar {
            margin-bottom: 20px;
            text-align: right;
        }
        .filter-bar input {
            padding: 8px;
            width: 200px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .permission-document {
            word-wrap: break-word;
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
    <script>
        function searchCampaigns() {
            let input = document.getElementById("searchInput").value.toLowerCase();
            let rows = document.querySelectorAll("tbody tr");
            rows.forEach(row => {
                let title = row.children[0].textContent.toLowerCase();
                row.style.display = title.includes(input) ? "" : "none";
            });
        }
    </script>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <h2>Admin Dashboard</h2>
            <div>
                <a href="logout.php">Logout</a>
                <button onclick="window.location.href = 'delete_campaign.php';">Manage Campaigns</button>
            </div>
        </div>

        <h1>Review Pending Campaign Requests</h1>
        <div class="filter-bar">
            <input type="text" id="searchInput" onkeyup="searchCampaigns()" placeholder="Search by title...">
        </div>
        <table>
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
                    <th>Permission Document</th> <!-- Added column for permission document -->
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($campaign_requests as $request) : ?>
                    <tr>
                        <td><?php echo htmlspecialchars($request['title']); ?></td>
                        <td><?php echo htmlspecialchars($request['description']); ?></td>
                        <td><?php echo htmlspecialchars($request['target_amount']); ?></td>
                        <td><?php echo htmlspecialchars($request['place']); ?></td>
                        <td><?php echo htmlspecialchars($request['phone']); ?></td>
                        <td><?php echo htmlspecialchars($request['category']); ?></td>
                        <td><?php echo htmlspecialchars($request['start_date']); ?></td>
                        <td><?php echo htmlspecialchars($request['end_date']); ?></td>
                        <td>
                            <!-- Display permission document -->
                            <div class="permission-document">
                                <?php if (!empty($request['permission_document'])): ?>
                                    <a href="uploads/<?php echo htmlspecialchars($request['permission_document']); ?>" target="_blank">View Document</a>
                                <?php else: ?>
                                    No document available
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <form action="approval.php" method="POST">
                                <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                <button type="submit" name="action" value="approve" class="approve-btn">Approve</button>
                                <button type="submit" name="action" value="disapprove" class="disapprove-btn">Disapprove</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
