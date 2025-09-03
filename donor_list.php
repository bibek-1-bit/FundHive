<?php
// Database connection using PDO
$host = 'localhost'; // or your database host
$dbname = 'fundhive'; // your database name
$username = 'root'; // your database username
$password = ''; // your database password (if any)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Handle any exceptions
    die("Connection failed: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor List</title>
    <style>
        /* Modal Styles */
        .modal {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgba(0,0,0,0.4); /* Black with transparency */
            padding-top: 60px;
        }

        /* Modal Content */
        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%; /* Adjust as needed */
        }

        /* The Close Button */
        .close-btn {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }

        .close-btn:hover,
        .close-btn:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }

        /* Styling for the Donor List */
        ul {
            list-style-type: none;
            padding: 0;
        }

        ul li {
            margin: 10px 0;
            font-size: 16px;
            color: #333;
        }

        /* Button Styling */
        #viewDonorBtn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
        }

        #viewDonorBtn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<!-- Button to trigger modal -->
<button id="viewDonorBtn">View Donor</button>

<!-- Modal Structure -->
<div id="donorModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" id="closeBtn">&times;</span>
        <h2>Donor Details</h2>
        <?php
        // SQL query to fetch donor details
        $sql = "SELECT u.name, d.amount FROM donation d JOIN users u ON d.user_id = u.id";

        // Prepare and execute the SQL query
        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        // Check if results exist
        if ($stmt->rowCount() > 0) {
            echo "<ul>";
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<li>Donor Name: " . $row["name"] . " - Donation Amount: " . $row["amount"] . "</li>";
            }
            echo "</ul>";
        } else {
            echo "No donations found";
        }
        ?>
    </div>
</div>

<!-- JavaScript to handle modal behavior -->
<script>
    // Get the modal
    var modal = document.getElementById("donorModal");

    // Get the button that opens the modal
    var btn = document.getElementById("viewDonorBtn");

    // Get the <span> element that closes the modal
    var closeBtn = document.getElementById("closeBtn");

    // When the user clicks the button, open the modal
    btn.onclick = function() {
        modal.style.display = "block";
    }

    // When the user clicks on <span> (x), close the modal
    closeBtn.onclick = function() {
        modal.style.display = "none";
    }

    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>

</body>
</html>
