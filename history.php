<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobi-Price | History</title>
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
            <a href="history.php" class="active"><i class="fas fa-clock-rotate-left"></i> History</a>
            <a href="reports.php"><i class="fas fa-file-lines"></i> Reports</a>
            <a href="logout.php" class="logout"><i class="fas fa-power-off"></i> Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div>
                <p class="eyebrow">Detection activity</p>
                <h1>History</h1>
            </div>
        </header>

        <section class="metric-grid">
            <div class="metric-card">
                <span>Prediction Records</span>
                <strong id="predictionCount">0</strong>
                <small>Saved from dashboard detections</small>
            </div>
            <div class="metric-card">
                <span>Latest Result</span>
                <strong id="latestClass">--</strong>
                <small id="latestLabel">No prediction yet</small>
            </div>
            <div class="metric-card">
                <span>Average Score</span>
                <strong id="averageScore">--</strong>
                <small>Across saved predictions</small>
            </div>
            <div class="metric-card">
                <span>Common Driver</span>
                <strong id="commonDriver">--</strong>
                <small>Most frequent main feature</small>
            </div>
        </section>

        <section class="panel">
            <div class="panel-header">
                <div>
                    <p class="eyebrow">Manual prediction log</p>
                    <h2>Prediction History</h2>
                </div>
                <button type="button" class="history-clear" id="clearPredictionHistory">
                    <i class="fas fa-trash"></i> Clear
                </button>
            </div>

            <div id="predictionHistoryList" class="prediction-history-list">
                <div class="empty-state">
                    <i class="fas fa-chart-line"></i>
                    <h3>No predictions yet</h3>
                    <p>Run a detection in the Dashboard so the result appears here.</p>
                    <a href="dashboard.php" class="mini-action">Go to Dashboard</a>
                </div>
            </div>
        </section>
    </main>
</div>

<script>
const list = document.getElementById('predictionHistoryList');
const count = document.getElementById('predictionCount');
const latestClass = document.getElementById('latestClass');
const latestLabel = document.getElementById('latestLabel');
const averageScore = document.getElementById('averageScore');
const commonDriver = document.getElementById('commonDriver');
const clearBtn = document.getElementById('clearPredictionHistory');

function getCommonDriver(history) {
    const counts = {};
    history.forEach((item) => counts[item.driver] = (counts[item.driver] || 0) + 1);
    return Object.entries(counts).sort((a, b) => b[1] - a[1])[0]?.[0] || '--';
}

function renderPredictionHistory() {
    const history = JSON.parse(localStorage.getItem('mobiPricePredictionHistory') || '[]');
    count.textContent = history.length;

    if (history.length === 0) {
        latestClass.textContent = '--';
        latestLabel.textContent = 'No prediction yet';
        averageScore.textContent = '--';
        commonDriver.textContent = '--';
        list.innerHTML = `
            <div class="empty-state">
                <i class="fas fa-chart-line"></i>
                <h3>No predictions yet</h3>
                <p>Run a detection in the Dashboard so the result appears here.</p>
                <a href="dashboard.php" class="mini-action">Go to Dashboard</a>
            </div>
        `;
        return;
    }

    const latest = history[0];
    latestClass.textContent = latest.classValue;
    latestLabel.textContent = latest.label;
    averageScore.textContent = Math.round(history.reduce((sum, item) => sum + Number(item.score || 0), 0) / history.length);
    commonDriver.textContent = getCommonDriver(history);

    list.innerHTML = history.map((item) => `
        <article class="prediction-item">
            <div>
                <span class="history-date">${item.date}</span>
                <h3>Class ${item.classValue} - ${item.label}</h3>
                <p>Score ${item.score} with ${item.driver} as main driver</p>
            </div>
            <div class="prediction-specs">
                <span>${Number(item.ram).toLocaleString()} MB RAM</span>
                <span>${Number(item.battery).toLocaleString()} mAh</span>
                <span>${item.storage} GB</span>
                <span>${item.camera} camera</span>
                <span>${item.display}</span>
            </div>
        </article>
    `).join('');
}

clearBtn.addEventListener('click', function() {
    localStorage.removeItem('mobiPricePredictionHistory');
    renderPredictionHistory();
});

renderPredictionHistory();
</script>
</body>
</html>
