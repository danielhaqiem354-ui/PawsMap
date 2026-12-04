
<?php
require_once __DIR__ . '/config.php';

// Retrieve reports from database
$result = $db->query("SELECT * FROM reports ORDER BY id DESC");
$reports = $result->fetch_all(MYSQLI_ASSOC);

// Count reports
$total = count($reports);

$counts = [
    'Needs Help' => 0,
    'Feeding Spot' => 0,
    'Up for Adoption' => 0
];

foreach ($reports as $report) {
    if (isset($counts[$report['category']])) {
        $counts[$report['category']]++;
    }
}

// Category styles
function categoryClass($category) {
    switch ($category) {
        case 'Needs Help':
            return 'needs-help';
        case 'Feeding Spot':
            return 'feeding-spot';
        case 'Up for Adoption':
            return 'adoption';
        default:
            return '';
    }
}

// Prevent unsafe HTML output
function e($value) {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>PawsMap | Dashboard</title>

    <style>

        :root {
            --primary: #2F6B4F;
            --dark-green: #1D4735;
            --soft-green: #D3E8D9;
            --cream: #FAF7F2;
            --orange: #E99042;
            --red: #C64545;
            --white: #FFFFFF;
            --muted: #65736A;
            --border: #DFE7E0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: var(--cream);
            color: var(--dark-green);
        }

        /* Header */

        header {
            background: #EEF5EF;
            border-bottom: 1px solid var(--border);
            padding: 18px 5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo {
            width: 48px;
            height: 48px;
            background: var(--soft-green);
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 25px;
        }

        .brand h1 {
            margin: 0;
            font-size: 24px;
        }

        .brand p {
            margin: 4px 0 0;
            font-size: 13px;
            color: var(--muted);
        }

        .dashboard-label {
            font-size: 14px;
            font-weight: bold;
        }

        /* Main content */

        .container {
            max-width: 1450px;
            margin: auto;
            padding: 30px;
        }

        .hero {
            background: var(--soft-green);
            border-radius: 24px;
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .hero-icon {
            background: var(--primary);
            color: white;
            min-width: 65px;
            height: 65px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            font-size: 32px;
        }

        .hero h2 {
            margin: 0 0 10px;
            font-size: 30px;
        }

        .hero p {
            margin: 0;
            line-height: 1.6;
        }

        .section-title {
            margin-top: 32px;
            margin-bottom: 16px;
            font-size: 21px;
        }

        .subtitle {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.5;
        }

        /* Overview cards */

        .overview {
            display: grid;
            grid-template-columns:
                repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .stat-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 3px 8px #0000000A;
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            margin-bottom: 15px;
            font-size: 23px;
            background: var(--soft-green);
        }

        .stat-card h3 {
            margin: 0;
            font-size: 15px;
        }

        .stat-card strong {
            display: block;
            font-size: 34px;
            margin-top: 10px;
        }

        .needs-help {
            background: #F7E3E3;
            color: #A93232;
        }

        .feeding-spot {
            background: #FFF0DE;
            color: #955019;
        }

        .adoption {
            background: #D3E8D9;
            color: #1D4735;
        }

        /* Reports section */

        .report-panel {
            background: white;
            border: 1px solid var(--border);
            border-radius: 22px;
            padding: 25px;
            margin-top: 30px;
            box-shadow: 0 3px 8px #0000000A;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
        }

        .panel-heading h2 {
            margin: 0;
        }

        .refresh-btn {
            background: var(--primary);
            color: white;
            padding: 12px 18px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .refresh-btn:hover {
            background: var(--dark-green);
        }

        /* Search and filter */

        .filters {
            display: flex;
            gap: 12px;
            margin: 24px 0;
            flex-wrap: wrap;
        }

        .filters input,
        .filters select {
            padding: 13px;
            border: 1px solid #CCD7CF;
            border-radius: 12px;
            background: #F6F8F5;
            color: var(--dark-green);
            font-size: 14px;
            outline-color: var(--primary);
        }

        .filters input {
            flex: 1;
            min-width: 200px;
        }

        /* Reports table */

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th {
            background: #EEF5EF;
            text-align: left;
            color: var(--dark-green);
            white-space: nowrap;
        }

        th, td {
            padding: 17px 13px;
            border-bottom: 1px solid #E8EDE9;
            vertical-align: middle;
        }

        td {
            line-height: 1.6;
        }

        tr:hover td {
            background: #FAFCFA;
        }

        .category-badge {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 12px;
            white-space: nowrap;
        }

        .reporter {
            font-weight: bold;
        }

        .description {
            min-width: 220px;
            overflow-wrap: anywhere;
        }

        .empty-message {
            text-align: center;
            padding: 35px;
            color: var(--muted);
        }

        /* Footer */

        footer {
            text-align: center;
            padding: 28px;
            font-size: 13px;
            color: var(--muted);
        }

        @media (max-width: 600px) {

            .container {
                padding: 16px;
            }

            .dashboard-label {
                display: none;
            }

            .hero {
                padding: 20px;
            }

            .hero h2 {
                font-size: 22px;
            }

            .hero-icon {
                min-width: 48px;
                height: 48px;
                font-size: 24px;
            }

            .overview {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .report-panel {
                padding: 15px;
            }

            .filters select {
                width: 100%;
            }
        }

    </style>

</head>

<body>

    <!-- Website Header -->

    <header>

        <div class="brand">

            <div class="logo">🐾</div>

            <div>
                <h1>PawsMap</h1>
                <p>Community Stray Animal Map</p>
            </div>

        </div>

        <div class="dashboard-label">
            Animal Report Dashboard
        </div>

    </header>

    <main class="container">

        <!-- Welcome Section -->

        <section class="hero">

            <div class="hero-icon">♥</div>

            <div>
                <h2>Every Paw Matters 🐾</h2>

                <p>
                    Monitor community reports, locate stray
                    animals and support rescue efforts.
                    Together, we can make a difference.
                </p>
            </div>

        </section>

        <!-- Report Statistics -->

        <h2 class="section-title">Report Overview</h2>

        <div class="overview">

            <div class="stat-card">

                <div class="stat-icon">📋</div>

                <h3>Total Reports</h3>

                <strong><?= $total ?></strong>

            </div>

            <div class="stat-card">

                <div class="stat-icon needs-help">✚</div>

                <h3>Needs Help</h3>

                <strong style="color: #C64545">
                    <?= $counts['Needs Help'] ?>
                </strong>

            </div>

            <div class="stat-card">

                <div class="stat-icon feeding-spot">🍴</div>

                <h3>Feeding Spot</h3>

                <strong style="color: #955019">
                    <?= $counts['Feeding Spot'] ?>
                </strong>

            </div>

            <div class="stat-card">

                <div class="stat-icon adoption">⌂</div>

                <h3>Up for Adoption</h3>

                <strong style="color: #2F6B4F">
                    <?= $counts['Up for Adoption'] ?>
                </strong>

            </div>

        </div>

        <!-- Animal Reports -->

        <section class="report-panel">

            <div class="panel-heading">

                <div>

                    <h2>Animal Reports</h2>

                    <p class="subtitle">
                        View reports submitted through PawsMap.
                    </p>

                </div>

                <a href="index.php" class="refresh-btn">
                    ↻ Refresh Reports
                </a>

            </div>

            <!-- Search and Category Filter -->

            <div class="filters">

                <input
                    type="search"
                    id="searchInput"
                    aria-label="Search reports"
                    placeholder="Search animal reports..."
                    oninput="filterReports()"
                >

                <select
                    id="categoryFilter"
                    aria-label="Filter by category"
                    onchange="filterReports()"
                >

                    <option value="">All Categories</option>

                    <option value="Needs Help">
                        Needs Help
                    </option>

                    <option value="Feeding Spot">
                        Feeding Spot
                    </option>

                    <option value="Up for Adoption">
                        Up for Adoption
                    </option>

                </select>

            </div>

            <!-- Report Table -->

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>
                            <th>ID</th>
                            <th>Reporter</th>
                            <th>Category</th>
                            <th>Animal Details</th>
                            <th>Date & Time</th>
                            <th>Latitude</th>
                            <th>Longitude</th>
                            <th>Device</th>
                        </tr>

                    </thead>

                    <tbody id="reportTable">

                    <?php foreach ($reports as $report): ?>

                        <tr class="report-row"
                            data-category="<?= e($report['category']) ?>">

                            <td>
                                #<?= e($report['id']) ?>
                            </td>

                            <td class="reporter">
                                <?= e($report['username']) ?>
                            </td>

                            <td>

                                <span class="category-badge <?= categoryClass($report['category']) ?>">

                                    <?= e($report['category']) ?>

                                </span>

                            </td>

                            <td class="description">
                                <?= e($report['description']) ?>
                            </td>

                            <td>
                                <?= e($report['created_at']) ?>
                            </td>

                            <td>
                                <?= e($report['latitude']) ?>
                            </td>

                            <td>
                                <?= e($report['longitude']) ?>
                            </td>

                            <td>
                                <?= e($report['device_info']) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                        <tr id="noResults"
                            style="display: <?= empty($reports) ? 'table-row' : 'none' ?>">

                            <td colspan="8" class="empty-message">
                                No animal reports found.
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

    <!-- Footer -->

    <footer>

        <p>🐾 Every Paw Matters</p>

        <p>
            &copy; 2026 ICT602 PawsMap Team.
            Helping Paws, Connecting Communities.
        </p>

    </footer>

    <!-- Search and Filter Function -->

    <script>

        function filterReports() {

            const search = document
                .getElementById('searchInput')
                .value.toLowerCase().trim();

            const category = document
                .getElementById('categoryFilter')
                .value;

            const rows = document.querySelectorAll(
                '.report-row'
            );

            let visible = 0;

            rows.forEach(function(row) {

                const text = row.textContent.toLowerCase();

                const reportCategory = row.dataset.category;

                const matchesSearch = text.includes(search);

                const matchesCategory =
                    category === '' ||
                    reportCategory === category;

                const show =
                    matchesSearch && matchesCategory;

                row.style.display = show ? '' : 'none';

                if (show) {
                    visible++;
                }

            });

            document.getElementById('noResults')
                .style.display =
                    visible === 0 ? 'table-row' : 'none';

        }

    </script>

</body>
</html>
