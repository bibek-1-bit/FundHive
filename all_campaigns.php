<?php

require 'db_connection.php';
session_start();


if (!isset($_SESSION['user_id'])) {
    die("You must be logged in to access this page.");
}

$user_id = $_SESSION['user_id'];

try {
    // Fetch all campaigns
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
  <title>FundHive - All Campaigns</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Header Section -->
  <header>
    <div class="container">
      <h1>FundHive</h1>
      <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="all_campaigns.php" class="active">Campaigns</a>
        <a href="howITworks.html">How It Works</a>
     
        <a href="logout.php" class="button">Logout</a>
      </nav>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-content">
      <h2>Explore All Campaigns</h2>
      <p>Support the causes you believe in or manage your campaigns.</p>
    </div>
  </section>

  <!-- All Campaigns Section -->
  <section id="campaigns" class="campaigns">
    <div class="container">
      <h2>All Campaigns</h2>
      <div class="campaign-grid">
        <?php if ($campaigns): ?>
          <?php foreach ($campaigns as $campaign): ?>
            <div class="campaign-card">
             
              <img src="<?php echo $campaign['photo'] ?: 'default-campaign.jpg'; ?>" alt="Campaign Image">
              <h3><?php echo htmlspecialchars($campaign['title']); ?></h3>
             
              <p><strong>Target:</strong> Rs.<?php echo htmlspecialchars($campaign['target_amount']); ?></p>
              <p><strong>Location:</strong> <?php echo htmlspecialchars($campaign['place']); ?></p>

              
              <?php if ($campaign['user_id'] == $user_id): ?>
                
                <a href="manage_campaign.php?campaign_id=<?php echo $campaign['campaign_id']; ?>" class="button">Manage</a>
              <?php else: ?>
               
                <a href="donation_option.php?campaign_id=<?php echo $campaign['campaign_id']; ?>" class="button">Donate</a>
              <?php endif; ?>

             
              <a href="campaign_details.php?campaign_id=<?php echo $campaign['campaign_id']; ?>" class="button secondary">View Details</a>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p>No campaigns found. <a href="campaign_creation.php" class="button primary">Start a Campaign</a></p>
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

</body
