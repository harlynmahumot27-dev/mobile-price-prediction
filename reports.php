<?php
session_start();
$featureColumns = [
    'Battery_power_mAh',
    'Bluetooh',
    'Speed_of_microprocessor',
    'Dual_sim',
    'Front_camera',
    '4G',
    'Internal_memeory_gb',
    'Mobile_depth',
    'Mobile_weight',
    'Cores_of_processor',
    'Primary_camera',
    'px_height',
    'Pixel_width',
    'Ram_mb',
    'Screen_height',
    'Screen_weight',
    'talk_time',
    '3G',
    'touch_screen',
    'wifi'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobi-Price | Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">
            <i class="fas fa-mobile-screen-button"></i>
            <div>
                <span>MOBI-PRICE</span>
            </div>
        </div>

        <nav class="nav-menu">
            <a href="dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="history.php"><i class="fas fa-clock-rotate-left"></i> History</a>
            <a href="reports.php" class="active"><i class="fas fa-file-lines"></i> Reports</a>
            <a href="logout.php" class="logout"><i class="fas fa-power-off"></i> Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div>
                <p class="eyebrow">Manual detection report</p>
                <h1>Reports</h1>
            </div>
            <div class="topbar-actions">
                <button type="button" class="mini-action" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Report
                </button>
            </div>
        </header>

        <section class="metric-grid">
            <div class="metric-card">
                <span>Report Scope</span>
                <strong>Manual</strong>
                <small>Dashboard input classification</small>
            </div>
            <div class="metric-card">
                <span>Features Used</span>
                <strong>20</strong>
                <small>Device details and connectivity</small>
            </div>
            <div class="metric-card">
                <span>Price Classes</span>
                <strong>4</strong>
                <small>Low to Very High cost</small>
            </div>
            <div class="metric-card">
                <span>Predictions</span>
                <strong id="reportPredictionCount">0</strong>
                <small>Saved dashboard detections</small>
            </div>
        </section>

        <section class="report-document">
            <div class="report-cover panel">
                <div>
                    <p class="eyebrow">Mobi-Price Analytics</p>
                    <h2>Mobile Price Classification Report</h2>
                    <p>
                        This report is based on manual device specifications entered in the Dashboard.
                        No dataset upload is required. The system records dashboard detections and summarizes
                        the resulting price range classes.
                    </p>
                </div>
                <div class="report-stamp">
                    <span>Generated</span>
                    <strong><?php echo date('Y-m-d'); ?></strong>
                </div>
            </div>

            <div class="report-grid">
                <section class="panel report-section">
                    <div class="panel-header compact">
                        <h2>1. Report Objective</h2>
                    </div>
                    <p class="report-text">
                        The objective is to classify a mobile phone into a price range category using battery,
                        RAM, storage, processor, camera, display, screen size, weight, depth, talk time, and
                        connectivity features.
                    </p>
                </section>

                <section class="panel report-section">
                    <div class="panel-header compact">
                        <h2>2. Price Range Labels</h2>
                    </div>
                    <div class="label-grid">
                        <span>Class 0 - Low Cost</span>
                        <span>Class 1 - Medium Cost</span>
                        <span>Class 2 - High Cost</span>
                        <span>Class 3 - Very High Cost</span>
                    </div>
                </section>
            </div>

            <section class="panel report-section">
                <div class="panel-header">
                    <div>
                        <p class="eyebrow">Input schema</p>
                        <h2>3. Dashboard Fields Included</h2>
                    </div>
                    <span class="status-pill"><i class="fas fa-table-columns"></i> Manual inputs</span>
                </div>
                <div class="column-list">
                    <?php foreach ($featureColumns as $column): ?>
                        <span><?php echo htmlspecialchars($column); ?></span>
                    <?php endforeach; ?>
                </div>
            </section>

            <div class="report-grid">
                <section class="panel report-section">
                    <div class="panel-header compact">
                        <h2>4. Prediction Summary</h2>
                    </div>
                    <div id="reportPredictionSummary" class="summary-list">
                        <div><span>Total predictions</span><strong>0</strong></div>
                        <div><span>Most recent result</span><strong>--</strong></div>
                        <div><span>Average score</span><strong>--</strong></div>
                        <div><span>Common main driver</span><strong>--</strong></div>
                    </div>
                </section>

                <section class="panel report-section">
                    <div class="panel-header compact">
                        <h2>5. What To Put In The Report</h2>
                    </div>
                    <ul class="report-list">
                        <li>Purpose of the mobile price range detector.</li>
                        <li>List of dashboard input fields and valid ranges.</li>
                        <li>Explanation of the four price classes.</li>
                        <li>Latest prediction result and main feature driver.</li>
                        <li>Conclusion on which specification most affects the detected class.</li>
                    </ul>
                </section>
            </div>

            <section class="panel report-section">
                <div class="panel-header compact">
                    <h2>6. Recent Predictions</h2>
                </div>
                <div id="reportRecentPredictions" class="prediction-history-list">
                    <div class="empty-state">
                        <i class="fas fa-chart-line"></i>
                        <h3>No predictions yet</h3>
                        <p>Run a dashboard detection first so report data appears here.</p>
                    </div>
                </div>
            </section>
        </section>
    </main>
</div>

<script>
const reportHistory = JSON.parse(localStorage.getItem('mobiPricePredictionHistory') || '[]');
const predictionCount = document.getElementById('reportPredictionCount');
const summary = document.getElementById('reportPredictionSummary');
const recent = document.getElementById('reportRecentPredictions');

predictionCount.textContent = reportHistory.length;

function getCommonDriver(history) {
    const counts = {};
    history.forEach((item) => counts[item.driver] = (counts[item.driver] || 0) + 1);
    return Object.entries(counts).sort((a, b) => b[1] - a[1])[0]?.[0] || '--';
}

if (reportHistory.length > 0) {
    const latest = reportHistory[0];
    const averageScore = Math.round(reportHistory.reduce((sum, item) => sum + Number(item.score || 0), 0) / reportHistory.length);

    summary.innerHTML = `
        <div><span>Total predictions</span><strong>${reportHistory.length}</strong></div>
        <div><span>Most recent result</span><strong>Class ${latest.classValue} - ${latest.label}</strong></div>
        <div><span>Average score</span><strong>${averageScore}</strong></div>
        <div><span>Common main driver</span><strong>${getCommonDriver(reportHistory)}</strong></div>
    `;

    recent.innerHTML = reportHistory.slice(0, 5).map((item) => `
        <article class="prediction-item">
            <div>
                <span class="history-date">${item.date}</span>
                <h3>Class ${item.classValue} - ${item.label}</h3>
                <p>Score ${item.score}; main driver: ${item.driver}</p>
            </div>
            <div class="prediction-specs">
                <span>${Number(item.ram).toLocaleString()} MB RAM</span>
                <span>${Number(item.battery).toLocaleString()} mAh</span>
                <span>${item.storage} GB storage</span>
                <span>${item.display}</span>
            </div>
        </article>
    `).join('');
}
</script>
</body>
</html>
