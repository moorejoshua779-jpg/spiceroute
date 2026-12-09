<?php
// index.php - Protected SpiceRoute Transit dashboard
require_once __DIR__ . '/includes/auth.php';
require_login();

require_once __DIR__ . '/includes/db.php';

$statsStmt = $pdo->query("
    SELECT
        COUNT(*) AS total_routes,
        SUM(CASE WHEN status = 'Active' THEN 1 ELSE 0 END) AS active_routes,
        SUM(CASE WHEN status = 'Delayed' THEN 1 ELSE 0 END) AS delayed_routes
    FROM routes
");
$stats = $statsStmt->fetch() ?: ['total_routes' => 0, 'active_routes' => 0, 'delayed_routes' => 0];

$routesStmt = $pdo->query('SELECT id, route_code, zone_label, origin, destination, fare_ec, status FROM routes ORDER BY route_code ASC');
$routesList = $routesStmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="panel" aria-labelledby="dash-heading">
    <h1 id="dash-heading">Welcome, <?= htmlspecialchars($_SESSION['full_name'] ?? 'Commuter', ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="subtitle">
        SpiceRoute Transit commuter overview &mdash;
        <span class="tooltip-wrap" tabindex="0" data-tooltip="Fares shown in Eastern Caribbean Dollars (EC$)">EC$ Fare Guide</span>.
    </p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
        <div style="background: var(--bg-subtle); padding: 1rem; border-radius: 8px;">
            <strong>Total Routes</strong>
            <div style="font-size: 1.6rem; font-weight: 700; color: var(--primary);"><?= (int) $stats['total_routes'] ?></div>
        </div>
        <div style="background: var(--bg-subtle); padding: 1rem; border-radius: 8px;">
            <strong>Active Services</strong>
            <div style="font-size: 1.6rem; font-weight: 700; color: var(--success-text);"><?= (int) $stats['active_routes'] ?></div>
        </div>
        <div style="background: var(--bg-subtle); padding: 1rem; border-radius: 8px;">
            <strong>Delayed / Diverted</strong>
            <div style="font-size: 1.6rem; font-weight: 700; color: var(--accent);"><?= (int) $stats['delayed_routes'] ?></div>
        </div>
    </div>

    <h2>Quick Fare Estimator</h2>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; align-items: end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label for="fare-route-select">Select Route</label>
            <select id="fare-route-select">
                <?php foreach ($routesList as $r): ?>
                    <option value="<?= htmlspecialchars((string) $r['fare_ec'], ENT_QUOTES, 'UTF-8') ?>">
                        <?= htmlspecialchars($r['route_code'] . ' — ' . $r['origin'] . ' to ' . $r['destination'] . ' (EC$' . number_format((float) $r['fare_ec'], 2) . ')', ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label for="fare-passengers">Passengers</label>
            <input type="number" id="fare-passengers" min="1" max="50" value="1">
        </div>
        <div>
            <p style="margin: 0; font-weight: 700; font-size: 1.1rem;">
                Estimated Total: <span id="fare-total" style="color: var(--primary);">EC$2.50</span>
            </p>
        </div>
    </div>

    <div style="margin-top: 1.5rem; display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <a href="routes.php" class="btn btn-primary">Manage &amp; Filter Routes</a>
        <a href="contact.php" class="btn" style="background: var(--bg-subtle); color: var(--text-main);">Send Commuter Message</a>
    </div>
</section>

<script>
(function () {
    const selectEl = document.getElementById('fare-route-select');
    const qtyEl = document.getElementById('fare-passengers');
    const outEl = document.getElementById('fare-total');
    if (!selectEl || !qtyEl || !outEl) return;

    function updateFare() {
        const fare = parseFloat(selectEl.value) || 0;
        const qty = Math.max(1, parseInt(qtyEl.value, 10) || 1);
        outEl.textContent = 'EC$' + (fare * qty).toFixed(2);
    }

    selectEl.addEventListener('change', updateFare);
    qtyEl.addEventListener('input', updateFare);
    updateFare();
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>