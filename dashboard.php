<?php
// Start session
session_start();

if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to access this page.");
}

// Get the logged-in user's info
$user_id = $_SESSION['user_id'];

// Include database connection
require 'db_connection.php';

// Fetch user name
try {
    $stmt = $pdo->prepare("SELECT name FROM users WHERE id = :user_id");
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    $user_name = $user ? htmlspecialchars($user['name']) : "User"; // Fallback if name not found
} catch (PDOException $e) {
    die("Error fetching user information: " . $e->getMessage());
}

// Fetch all campaigns, including those created by other users
try {
    $stmt = $pdo->prepare("SELECT * FROM campaigns ORDER BY campaign_id DESC");
    $stmt->execute();
    $campaigns = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching campaigns: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FundHive - Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Header Section -->
  <!-- Header Section -->
<header>
  <div class="container">
    <h1>FundHive</h1>
    <nav>
      <a href="dashboard.php" class="active">Dashboard</a>
      <a href="all_campaigns.php">Campaigns</a> <!-- Link to view all campaigns -->
      <a href="howITworks.html">How It Works</a>
      
      <span><strong>Welcome <?php echo $user_name; ?></strong></span>

      <!-- Notification Link -->
      <?php
      // Fetch unread notifications count for the logged-in user
$stmt = $pdo->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = :user_id AND status = 'unread'");
$stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$unread_notifications = $stmt->fetchColumn();

      ?>

      <a href="notifications.php" class="button">
        Notifications
        <?php if ($unread_notifications > 0): ?>
          <span class="notification-count"><?php echo $unread_notifications; ?></span>
        <?php endif; ?>
      </a>

      <a href="logout.php" class="button">Logout</a>
    </nav>
  </div>
</header>


  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h2>We're so excited to have you here!</h2>
      <p>Manage your campaigns or explore others to donate.</p>
      <a href="campaign_creation.html" class="button primary">Start a Campaign</a>
    </div>
  </section>

  <!-- All Campaigns Section -->
  <section id="campaigns" class="campaigns">
    <div class="container">
      <h2>Available Campaigns</h2>
      <div class="campaign-grid">
        <?php if ($campaigns): ?>
          <?php foreach ($campaigns as $campaign): ?>
            <div class="campaign-card">
              <img src="<?php echo $campaign['photo'] ?: 'default-campaign.jpg'; ?>" alt="Campaign Image">
              
              <h3><?php echo htmlspecialchars($campaign['title']); ?></h3>
              <p><strong>Target:</strong> Rs.<?php echo htmlspecialchars($campaign['target_amount']); ?></p>
              <p><strong>Location:</strong> <?php echo htmlspecialchars($campaign['place']); ?></p>
              <a href="campaign_details.php?campaign_id=<?php echo $campaign['campaign_id']; ?>" class="button">View Details</a>
              <?php if ($campaign['user_id'] == $user_id): ?>
                  <a href="manage_campaign.php?campaign_id=<?php echo $campaign['campaign_id']; ?>" class="button">Manage</a>
              <?php else: ?>
                  <a href="donation_option.php?campaign_id=<?php echo $campaign['campaign_id']; ?>" class="button">Donate</a>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p>No campaigns available at the moment.</p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Footer Section -->
  <footer>
    <div class="container">
      <p>&copy; 2024 FundHive. All rights reserved.</p>
      <nav>
        <a href="#privacy-policy">Privacy Policy</a>
        <a href="#terms">Terms of Service</a>
      </nav>
    </div>
  </footer>

<!-- Code injected by live-server -->
<script>
	// <![CDATA[  <-- For SVG support
	if ('WebSocket' in window) {
		(function () {
			function refreshCSS() {
				var sheets = [].slice.call(document.getElementsByTagName("link"));
				var head = document.getElementsByTagName("head")[0];
				for (var i = 0; i < sheets.length; ++i) {
					var elem = sheets[i];
					var parent = elem.parentElement || head;
					parent.removeChild(elem);
					var rel = elem.rel;
					if (elem.href && typeof rel != "string" || rel.length == 0 || rel.toLowerCase() == "stylesheet") {
						var url = elem.href.replace(/(&|\?)_cacheOverride=\d+/, '');
						elem.href = url + (url.indexOf('?') >= 0 ? '&' : '?') + '_cacheOverride=' + (new Date().valueOf());
					}
					parent.appendChild(elem);
				}
			}
			var protocol = window.location.protocol === 'http:' ? 'ws://' : 'wss://';
			var address = protocol + window.location.host + window.location.pathname + '/ws';
			var socket = new WebSocket(address);
			socket.onmessage = function (msg) {
				if (msg.data == 'reload') window.location.reload();
				else if (msg.data == 'refreshcss') refreshCSS();
			};
			if (sessionStorage && !sessionStorage.getItem('IsThisFirstTime_Log_From_LiveServer')) {
				console.log('Live reload enabled.');
				sessionStorage.setItem('IsThisFirstTime_Log_From_LiveServer', true);
			}
		})();
	}
	else {
		console.error('Upgrade your browser. This Browser is NOT supported WebSocket for Live-Reloading.');
	}
	// ]]>
</script>
</body>
</html>