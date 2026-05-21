<?php
// --- PHP LOGIC SECTION ---
// Pwede nimo ni ilisan og actual SQL query puhon
$projectName = "Mobile Price Analysis";
$totalData = 2000;
$avgRam = "2,124 MB";
$categories = 4;
$accuracy = "92.5%"; // Pananglitan sa imong ML model performance
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $projectName; ?> Dashboard</title>
    <link rel="stylesheet" href="indexstyle.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>

    <div class="sidebar">
        <h2><?php echo $projectName; ?></h2>
        <ul class="nav-links">
            <li style="background: #38bdf8; color: #1e293b; font-weight: bold;">Dashboard</li>
            <li>Dataset View</li>
            <li>Model Prediction</li>
            <li>Visualization</li>
            <li>Settings</li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1>Analytics Overview</h1>
            <div class="user-info">
                <span>Welcome, <strong>Admin</strong></span>
            </div>
        </div>

        <div class="card-grid">
            <div class="card">
                <h3>Total Records</h3>
                <div class="value"><?php echo number_format($totalData); ?></div>
            </div>

            <div class="card" style="border-top-color: #10b981;">
                <h3>Avg RAM Capacity</h3>
                <div class="value"><?php echo $avg_ram; ?></div>
            </div>

            <div class="card" style="border-top-color: #f59e0b;">
                <h3>Price Ranges</h3>
                <div class="value"><?php echo $categories; ?></div>
            </div>

            <div class="card" style="border-top-color: #8b5cf6;">
                <h3>Model Accuracy</h3>
                <div class="value"><?php echo $accuracy; ?></div>
            </div>
        </div>

        <div style="margin-top: 30px; background: white; padding: 40px; border-radius: 15px; text-align: center; color: #94a3b8; border: 2px dashed #e2e8f0;">
            <h3>Data Visualization Area</h3>
            <p>I-insert imong Chart.js o Plotly graphs dinhi dapit.</p>
        </div>
    </div>

</body>
</html>