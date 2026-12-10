<?php
$statistics = require __DIR__ . "/donor-statistics-data.php";
$nationalityCounts = $statistics["nationalityCounts"];
$totalDonors = $statistics["totalDonors"];
$percentage = static function (int $count) use ($totalDonors): string {
    return $totalDonors > 0 ? number_format(($count / $totalDonors) * 100, 1) . "%" : "0%";
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nationality Statistics</title>
    <link rel="icon" href="favicon.ico" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&subset=latin,cyrillic-ext" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="plugins/bootstrap/css/bootstrap.css" rel="stylesheet">
    <link href="plugins/node-waves/waves.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="css/themes/all-themes.css" rel="stylesheet">
    <style>
        .statistics-card { background: #fff; margin-bottom: 20px; padding: 20px; box-shadow: 0 2px 6px rgba(0, 0, 0, .12); }
        .statistics-card h3 { margin: 0 0 8px; font-size: 15px; color: #777; }
        .statistics-card .value { font-size: 28px; font-weight: 700; color: #333; }
        .statistics-chart { height: 320px; }
    </style>
</head>
<body class="theme-red">
    <div class="page-loader-wrapper"><div class="loader"><div class="preloader"><div class="spinner-layer pl-red"><div class="circle-clipper left"><div class="circle"></div></div><div class="circle-clipper right"><div class="circle"></div></div></div></div><p>Please wait...</p></div></div>
    <div class="overlay"></div>
    <nav class="navbar">
        <div class="container-fluid"><div class="navbar-header">
            <a href="javascript:void(0);" class="bars"></a>
            <a class="navbar-brand" href="index.php">SIMPLE BLOOD DONORS MANAGEMENT SYSTEM</a>
        </div></div>
    </nav>
    <section>
        <aside id="leftsidebar" class="sidebar">
            <div class="user-info"><div class="image"><img src="images/user.png" width="48" height="48" alt="User"></div><div class="info-container"><div class="name">Donor management</div><div class="email">Statistics</div></div></div>
            <div class="menu">
                <ul class="list">
                    <li class="header">MAIN NAVIGATION</li>
                    <li><a href="index.php"><i class="material-icons">home</i><span>Home</span></a></li>
                    <li class="active">
                        <a href="javascript:void(0);" class="menu-toggle"><i class="material-icons">widgets</i><span>Donors</span></a>
                        <ul class="ml-menu">
                            <li><a href="adddonor.html">Add Donors</a></li>
                            <li><a href="viewdonor.php">View Donors</a></li>
                            <li><a href="editdonor.php">Edit Donors</a></li>
                            <li><a href="deletedonor.php">Remove Donors</a></li>
                            <li><a href="statistiques.php">Tabac Statistics</a></li>
                            <li class="active"><a href="nationality-statistics.php">Nationality Statistics</a></li>
                        </ul>
                    </li>
                    <li><a href="javascript:void(0);" class="menu-toggle"><i class="material-icons">assignment</i><span>Campaign</span></a>
                        <ul class="ml-menu">
                            <li><a href="addcampaign.html">Create Campaign</a></li>
                            <li><a href="editcampaign.php">Edit Campaign Details</a></li>
                            <li><a href="viewcampaign.php">View Campaign</a></li>
                            <li><a href="deletecampaign.php">Remove Campaign</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </aside>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="block-header"><h2>NATIONALITY STATISTICS</h2></div>
            <?php if ($statistics["usingSampleData"]): ?>
                <div class="alert alert-warning" role="status">Sample statistics only: the database is unavailable or has no donor records.</div>
            <?php endif; ?>
            <div class="row clearfix">
                <div class="col-md-3 col-sm-6"><div class="statistics-card"><h3>Total donors</h3><div class="value"><?= $totalDonors ?></div></div></div>
                <div class="col-md-3 col-sm-6"><div class="statistics-card"><h3>Nationalities recorded</h3><div class="value"><?= count(array_diff(array_keys($nationalityCounts), ["Not recorded"])) ?></div></div></div>
                <div class="col-md-3 col-sm-6"><div class="statistics-card"><h3>Most common nationality</h3><div class="value"><?= htmlspecialchars((string) array_key_first($nationalityCounts), ENT_QUOTES, 'UTF-8') ?></div></div></div>
            </div>
            <div class="row clearfix">
                <div class="col-md-6">
                    <div class="statistics-card">
                        <h3>Donors by nationality (pie chart)</h3>
                        <div class="statistics-chart"><canvas id="nationality-pie" role="img" aria-label="Pie chart of donor nationalities"></canvas></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="statistics-card">
                        <h3>Donors by nationality (histogram)</h3>
                        <div class="statistics-chart"><canvas id="nationality-histogram" role="img" aria-label="Histogram of donor nationalities"></canvas></div>
                    </div>
                </div>
            </div>
            <div class="statistics-card">
                <h3>Nationality breakdown</h3>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead><tr><th>Nationality</th><th>Donors</th><th>Share</th></tr></thead>
                        <tbody>
                            <?php foreach ($nationalityCounts as $nationality => $count): ?>
                                <tr><td><?= htmlspecialchars($nationality, ENT_QUOTES, 'UTF-8') ?></td><td><?= $count ?></td><td><?= $percentage($count) ?></td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <script src="plugins/jquery/jquery.min.js"></script>
    <script src="plugins/bootstrap/js/bootstrap.js"></script>
    <script src="plugins/node-waves/waves.js"></script>
    <script src="plugins/chartjs/Chart.bundle.js"></script>
    <script src="js/admin.js"></script>
    <script src="js/demo.js"></script>
    <script>
        var nationalityLabels = <?= json_encode(array_keys($nationalityCounts), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
        var nationalityValues = <?= json_encode(array_values($nationalityCounts)) ?>;
        var palette = ["#e91e63", "#03a9f4", "#4caf50", "#ff9800", "#9c27b0", "#00bcd4", "#795548", "#607d8b"];
        var nationalityColors = nationalityLabels.map(function (label, index) {
            return palette[index % palette.length];
        });
        new Chart(document.getElementById("nationality-pie").getContext("2d"), {
            type: "pie",
            data: { labels: nationalityLabels, datasets: [{ data: nationalityValues, backgroundColor: nationalityColors }] },
            options: { responsive: true, maintainAspectRatio: false, legend: { position: "bottom" } }
        });
        new Chart(document.getElementById("nationality-histogram").getContext("2d"), {
            type: "bar",
            data: { labels: nationalityLabels, datasets: [{ label: "Donors", data: nationalityValues, backgroundColor: nationalityColors }] },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: { display: false },
                scales: { yAxes: [{ ticks: { beginAtZero: true, stepSize: 1 } }] }
            }
        });
    </script>
</body>
</html>
