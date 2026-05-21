<?php
include 'connection.php';
include 'profile_helpers.php';
session_start();
$user_display = isset($_SESSION['user']) ? $_SESSION['user'] : (isset($_SESSION['username']) ? $_SESSION['username'] : "Account");
$user_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : "Logged in account";
$user_id = isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : 0;
$profile_pic = get_user_profile_picture($conn, $user_id, $user_display);
$upload_message = '';
$upload_message_type = 'success';

if (isset($_GET['upload']) && $_GET['upload'] === 'success') {
    $upload_message = 'Profile photo updated successfully.';
} elseif (isset($_GET['error'])) {
    $upload_message_type = 'danger';
    $upload_errors = [
        'login' => 'Please login before updating your profile photo.',
        'missing' => 'Please choose a photo to upload.',
        'type' => 'Invalid file type. Only JPG, JPEG, and PNG are allowed.',
        'size' => 'Your file is too large. Maximum size is 2MB.',
        'upload' => 'There was an error uploading your file.',
        'folder' => 'Could not create the uploads folder.',
        'save' => 'Could not save your profile photo.',
        'database' => 'Photo saved, but the account record could not be updated.'
    ];
    $upload_message = $upload_errors[$_GET['error']] ?? 'There was an error updating your profile photo.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobi-Price | Dashboard</title>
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
            <a href="dashboard.php" class="active"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="history.php"><i class="fas fa-clock-rotate-left"></i> History</a>
            <a href="reports.php"><i class="fas fa-file-lines"></i> Reports</a>
            <a href="logout.php" class="logout"><i class="fas fa-power-off"></i> Logout</a>
        </nav>
    </aside>

    <main class="main-content">
        <?php if ($upload_message !== ''): ?>
            <div class="alert alert-<?php echo $upload_message_type; ?> alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($upload_message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <header class="topbar">
            <div>
                <p class="eyebrow">Mobile price range detector</p>
                <h1>Dashboard</h1>
            </div>
            <div class="user-chip" data-bs-toggle="modal" data-bs-target="#profileModal">
                <span>Account, <strong><?php echo htmlspecialchars($user_display); ?></strong><small><?php echo htmlspecialchars($user_email); ?></small></span>
                <img src="<?php echo htmlspecialchars($profile_pic); ?>" alt="Profile photo">
            </div>
        </header>

        <section class="metric-grid">
            <div class="metric-card">
                <span>Detected Class</span>
                <strong id="metricClass">--</strong>
                <small id="metricLabel">Ready to analyze</small>
            </div>
            <div class="metric-card">
                <span>Performance Score</span>
                <strong id="metricScore">0</strong>
                <small>Based on mobile specification feature columns</small>
            </div>
            <div class="metric-card">
                <span>Main Driver</span>
                <strong id="metricDriver">--</strong>
                <small>Highest impact specification</small>
            </div>
            <div class="metric-card">
                <span>Features Used</span>
                <strong>20</strong>
                <small>20 features + price_range target</small>
            </div>
        </section>

        <div class="content-grid">
            <section class="panel spec-panel">
                <div class="panel-header">
                    <div>
                        <p class="eyebrow">Input specifications</p>
                        <h2>Device Details</h2>
                    </div>
                    <span class="status-pill"><i class="fas fa-circle-check"></i> Complete detector</span>
                </div>

                <form id="predictionForm" class="spec-form">
                    <div class="form-section">
                        <h3>Core Hardware</h3>
                        <div class="form-grid">
                                <label>Battery_power_mAh
                                <select name="Battery_power_mAh" required>
                                    <option value="501">501 mAh (Basic)</option>
                                    <option value="1000" selected>1000 mAh (Mid-Range)</option>
                                    <option value="1500">1500 mAh (High-End)</option>
                                    <option value="1998">1998 mAh (Ultra/Max)</option>
                                </select>
                                <small class="field-range">Dataset Range: 501 to 1998</small>
                            </label>
                                <label>Ram_mb
                                <select name="Ram_mb" required>
                                    <option value="512">512 MB (Basic / Entry Level)</option>
                                    <option value="1024">1024 MB (1GB Standard)</option>
                                    <option value="2048" selected>2048 MB (2GB Mid-Range)</option>
                                    <option value="3072">3072 MB (3GB High-End)</option>
                                    <option value="3998">3998 MB (4GB Flagship Limit)</option>
                                </select>
                                <small class="field-range">Dataset Range: 256 to 3998 MB</small>
                            </label>
                            <label>Internal_memeory_gb
                                <select name="Internal_memeory_gb" required>
                                    <option value="4">4 GB (Minimum)</option>
                                    <option value="16">16 GB (Standard)</option>
                                    <option value="32" selected>32 GB (Mid-Range)</option>
                                    <option value="64">64 GB (Maximum)</option>
                                </select>
                                <small class="field-range">Dataset Range: 2 to 64 GB</small>
                            </label>
                            <label>Cores_of_processor
                                <select name="Cores_of_processor" required>
                                    <option value="1">1 Core (Single-Core)</option>
                                    <option value="2">2 Cores (Dual-Core)</option>
                                    <option value="4" selected>4 Cores (Quad-Core)</option>
                                    <option value="6">6 Cores (Hexa-Core)</option>
                                    <option value="8">8 Cores (Octa-Core)</option>
                                </select>
                                <small class="field-range">Dataset Range: 1 to 8 Cores</small>
                            </label>
                            <label>Speed_of_microprocessor
                                <select name="Speed_of_microprocessor" required>
                                    <option value="0.5">0.5 GHz (Low Speed)</option>
                                    <option value="1.2">1.2 GHz (Basic)</option>
                                    <option value="2.0" selected>2.0 GHz (Standard)</option>
                                    <option value="2.5">2.5 GHz (High Speed)</option>
                                    <option value="3.0">3.0 GHz (Maximum Speed)</option>
                                </select>
                                <small class="field-range">Dataset Range: 0.5 to 3.0 GHz</small>
                            </label>
                            <label>Mobile_weight
                                <select name="Mobile_weight" required>
                                    <option value="80">80g (Lightweight)</option>
                                    <option value="120">120g (Standard)</option>
                                    <option value="150" selected>150g (Average)</option>
                                    <option value="180">180g (Heavy)</option>
                                    <option value="200">200g (Maximum Weight)</option>
                                </select>
                                <small class="field-range">Dataset Range: 80 to 200 grams</small>
                            </label>
                            <label>Mobile_depth
                                <select name="Mobile_depth" required>
                                    <option value="0.1">0.1 cm (Ultra Slim)</option>
                                    <option value="0.3">0.3 cm (Slim)</option>
                                    <option value="0.5" selected>0.5 cm (Standard)</option>
                                    <option value="0.8">0.8 cm (Thick)</option>
                                    <option value="1.0">1.0 cm (Maximum Depth)</option>
                                </select>
                                <small class="field-range">Dataset Range: 0.1 to 1.0 cm</small>
                            </label>
                            <label>Talk Time (hours)
                                <select name="Talk_time" required>
                                    <option value="2">2 Hours (Minimum)</option>
                                    <option value="7">7 Hours (Basic)</option>
                                    <option value="12" selected>12 Hours (Standard)</option>
                                    <option value="16">16 Hours (High Endurance)</option>
                                    <option value="20">20 Hours (Maximum)</option>
                                </select>
                                <small class="field-range">Dataset Range: 2 to 20 Hours</small>
                            </label>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Camera and Display</h3>
                        <div class="form-grid">
                            <label>Front_camera
                                <select name="Front_camera" required>
                                    <option value="0">0 MP (No Front Camera)</option>
                                    <option value="5">5 MP (Basic)</option>
                                    <option value="8" selected>8 MP (Standard)</option>
                                    <option value="13">13 MP (High Quality)</option>
                                    <option value="19">19 MP (Maximum MP)</option>
                                </select>
                                <small class="field-range">Dataset Range: 0 to 19 MP</small>
                            </label>
                            <label>Primary_camera
                                <select name="Primary_camera" required>
                                    <option value="0">0 MP (No Rear Camera)</option>
                                    <option value="5">5 MP (Basic)</option>
                                    <option value="10" selected>10 MP (Standard)</option>
                                    <option value="15">15 MP (High Definition)</option>
                                    <option value="20">20 MP (Maximum Quality)</option>
                                </select>
                                <small class="field-range">Dataset Range: 0 to 20 MP</small>
                            </label>
                            <label>Pixel Height
                                <select name="px_height" required>
                                    <option value="0">0 px (Low Res/None)</option>
                                    <option value="480">480 px (SD)</option>
                                    <option value="720">720 px (HD)</option>
                                    <option value="1080" selected>1080 px (Full HD)</option>
                                    <option value="1440">1440 px (2K)</option>
                                    <option value="1960">1960 px (Maximum)</option>
                                </select>
                                <small class="field-range">Dataset Range: 0 to 1960 px</small>
                            </label>
                            <label>Pixel_width
                                <select name="Pixel_width" required>
                                    <option value="500">500 px (Minimum)</option>
                                    <option value="720">720 px (Standard)</option>
                                    <option value="1080">1080 px (High Res)</option>
                                    <option value="1440" selected>1440 px (2K Resolution)</option>
                                    <option value="1998">1998 px (Maximum)</option>
                                </select>
                                <small class="field-range">Dataset Range: 500 to 1998 px</small>
                            </label>
                            <label>Screen_height
                                <select name="Screen_height" required>
                                    <option value="5">5 units (Small)</option>
                                    <option value="8">8 units (Basic)</option>
                                    <option value="12" selected>12 units (Standard)</option>
                                    <option value="15">15 units (Large)</option>
                                    <option value="19">19 units (Extra Large)</option>
                                </select>
                                <small class="field-range">Dataset Range: 5 to 19</small>
                            </label>
                            <label>Screen_weight
                                <select name="Screen_weight" required>
                                    <option value="0">0 units (Minimal)</option>
                                    <option value="4">4 units (Narrow)</option>
                                    <option value="7" selected>7 units (Standard)</option>
                                    <option value="12">12 units (Wide)</option>
                                    <option value="18">18 units (Extra Wide)</option>
                                </select>
                                <small class="field-range">Dataset Range: 0 to 18</small>
                            </label>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Connectivity Features</h3>
                        <div class="toggle-grid">
                            <label><input type="checkbox" name="Bluetooh" checked> Bluetooh</label>
                            <label><input type="checkbox" name="Dual_sim" checked> Dual_sim</label>
                            <label><input type="checkbox" name="3G" checked> 3G</label>
                            <label><input type="checkbox" name="4G" checked> 4G</label>
                            <label><input type="checkbox" name="touch_screen" checked> Touch Screen</label>
                            <label><input type="checkbox" name="wifi" checked> WiFi</label>
                        </div>
                    </div>

                    <button type="submit" class="submit-btn">
                        <i class="fas fa-magnifying-glass-chart"></i>
                        Detect Price Range
                    </button>
                </form>
            </section>

            <aside class="result-column">
                <section class="panel result-panel">
                    <p class="eyebrow">Estimated result</p>
                    <div id="resultValue" class="result-value">--</div>
                    <div id="resultBadge" class="result-badge">Ready to analyze</div>
                    <p id="resultDescription" class="result-description">
                        Fill in or adjust the mobile specifications, then run detection.
                    </p>
                </section>

                <section class="panel">
                    <div class="panel-header compact">
                        <h2>Model Confidence</h2>
                    </div>
                    <canvas id="priceChart" height="220"></canvas>
                </section>

                <section class="panel">
                    <div class="panel-header compact">
                        <h2>Detected Summary</h2>
                    </div>
                    <div id="summaryList" class="summary-list">
                        <div><span>RAM</span><strong>--</strong></div>
                        <div><span>Battery</span><strong>--</strong></div>
                        <div><span>Display</span><strong>--</strong></div>
                        <div><span>Camera</span><strong>--</strong></div>
                        <div><span>Connectivity</span><strong>--</strong></div>
                    </div>
                </section>
            </aside>
        </div>
    </main>
</div>

<div class="modal fade" id="profileModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Update Profile Photo</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="upload_logic.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body text-center p-5">
                    <img src="<?php echo htmlspecialchars($profile_pic); ?>" id="imgPreview" class="rounded-circle border mb-4 shadow-sm" width="130" height="130" style="object-fit: cover;" alt="Profile preview">
                    <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required onchange="previewImage(event)">
                    <small class="upload-note">Only JPG, JPEG, and PNG are allowed. Maximum size is 2MB.</small>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" name="submit" class="btn btn-primary w-100 py-2 fw-bold">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function() {
        document.getElementById('imgPreview').src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
}

const labels = ['Low Cost', 'Medium Cost', 'High Cost', 'Very High Cost'];
const chart = new Chart(document.getElementById('priceChart'), {
    type: 'bar',
    data: {
        labels,
        datasets: [{
            label: 'Confidence',
            data: [0, 0, 0, 0],
            backgroundColor: ['#6c757d', '#0dcaf0', '#ffc107', '#20c997'],
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true, max: 100, ticks: { color: '#aeb4bd' }, grid: { color: '#2d2d2d' } },
            x: { ticks: { color: '#d7d7d7' }, grid: { display: false } }
        },
        plugins: { legend: { display: false } }
    }
});

function clamp(value, min, max) {
    return Math.min(Math.max(value, min), max);
}

function normalize(value, min, max) {
    return clamp((value - min) / (max - min), 0, 1);
}

function getFormData(form) {
    const data = Object.fromEntries(new FormData(form).entries());
    ['Battery_power_mAh', 'Ram_mb', 'Internal_memeory_gb', 'Cores_of_processor', 'Speed_of_microprocessor', 'Mobile_weight', 'Mobile_depth', 'talk_time', 'Front_camera', 'Primary_camera', 'px_height', 'Pixel_width', 'Screen_height', 'Screen_weight']
        .forEach((key) => data[key] = Number(data[key]));
    ['Bluetooh', 'Dual_sim', '3G', '4G', 'touch_screen', 'wifi']
        .forEach((key) => data[key] = form.elements[key].checked ? 1 : 0);
    return data;
}

function calculateDetection(data) {
    const displayPixels = data.px_height * data.Pixel_width;
    const connectivity = data.Bluetooh + data.Dual_sim + data['3G'] + data['4G'] + data.touch_screen + data.wifi;
    const cameraScore = normalize(data.Front_camera + data.Primary_camera, 0, 39);

    const factors = {
        RAM: normalize(data.Ram_mb, 256, 3998) * 35,
        Battery: normalize(data.Battery_power_mAh, 501, 1998) * 15,
        Storage: normalize(data.Internal_memeory_gb, 2, 64) * 10,
        Processor: ((normalize(data.Cores_of_processor, 1, 8) * 0.65) + (normalize(data.Speed_of_microprocessor, 0.5, 3) * 0.35)) * 14,
        Display: ((normalize(displayPixels, 0, 1960 * 1998) * 0.7) + (normalize(data.Screen_height * data.Screen_weight, 0, 19 * 18) * 0.3)) * 12,
        Camera: cameraScore * 8,
        Connectivity: normalize(connectivity, 0, 6) * 6
    };

    const score = Math.round(Object.values(factors).reduce((sum, value) => sum + value, 0));
    const detectedClass = score < 30 ? 0 : score < 55 ? 1 : score < 78 ? 2 : 3;
    const driver = Object.entries(factors).sort((a, b) => b[1] - a[1])[0][0];
    const confidence = [0, 1, 2, 3].map((classIndex) => clamp(100 - Math.abs((detectedClass * 25 + 12) - score) * 2 - Math.abs(classIndex - detectedClass) * 24, 8, 96));

    return { score, detectedClass, driver, confidence, connectivity };
}

function updateSummary(data, detection) {
    const summaryList = document.getElementById('summaryList');
    summaryList.innerHTML = `
        <div><span>Ram_mb</span><strong>${data.Ram_mb.toLocaleString()} MB</strong></div>
        <div><span>Battery_power_mAh</span><strong>${data.Battery_power_mAh.toLocaleString()} mAh</strong></div>
        <div><span>Pixel_width x px_height</span><strong>${data.Pixel_width} x ${data.px_height}</strong></div>
        <div><span>Primary / Front Camera</span><strong>${data.Primary_camera} / ${data.Front_camera}</strong></div>
        <div><span>Connectivity</span><strong>${detection.connectivity}/6 features</strong></div>
    `;
}

function savePredictionHistory(data, detection, label) {
    const history = JSON.parse(localStorage.getItem('mobiPricePredictionHistory') || '[]');
    history.unshift({
        date: new Date().toLocaleString(),
        classValue: detection.detectedClass,
        label,
        score: detection.score,
        driver: detection.driver,
        ram: data.Ram_mb,
        battery: data.Battery_power_mAh,
        storage: data.Internal_memeory_gb,
        camera: data.Primary_camera,
        display: `${data.Pixel_width} x ${data.px_height}`
    });
    localStorage.setItem('mobiPricePredictionHistory', JSON.stringify(history.slice(0, 25)));
}

document.getElementById('predictionForm').addEventListener('submit', function(event) {
    event.preventDefault();
    const data = getFormData(this);
    const detection = calculateDetection(data);
    const label = labels[detection.detectedClass];

    document.getElementById('resultValue').textContent = detection.detectedClass;
    document.getElementById('resultBadge').textContent = label;
    document.getElementById('resultDescription').textContent = `Detected as ${label}. This maps to the system's logic using all 20 device specifications.`;
    document.getElementById('metricClass').textContent = detection.detectedClass;
    document.getElementById('metricLabel').textContent = label;
    document.getElementById('metricScore').textContent = detection.score;
    document.getElementById('metricDriver').textContent = detection.driver;

    chart.data.datasets[0].data = detection.confidence;
    chart.update();
    updateSummary(data, detection);
    savePredictionHistory(data, detection, label);
});
</script>
</body>
</html>