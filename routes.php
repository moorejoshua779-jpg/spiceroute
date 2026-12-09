<?php
// routes.php - Bus route directory and full CRUD management
require_once __DIR__ . '/includes/auth.php';
require_login();

require_once __DIR__ . '/includes/db.php';

$errors = [];
$success = '';
$editRoute = null;

// Handle Create / Update / Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $del = $pdo->prepare('DELETE FROM routes WHERE id = :id');
            $del->execute(['id' => $id]);
            $success = 'Route deleted.';
        }
    } elseif ($action === 'create' || $action === 'update') {
        $id = (int) ($_POST['id'] ?? 0);
        $routeCode = strtoupper(trim($_POST['route_code'] ?? ''));
        $zoneLabel = trim($_POST['zone_label'] ?? '');
        $origin = trim($_POST['origin'] ?? '');
        $destination = trim($_POST['destination'] ?? '');
        $fareEc = (float) ($_POST['fare_ec'] ?? 0);
        $status = $_POST['status'] ?? 'Active';

        if ($routeCode === '' || $zoneLabel === '' || $origin === '' || $destination === '') {
            $errors[] = 'Route code, zone, origin, and destination are required.';
        }
        if ($fareEc <= 0) {
            $errors[] = 'Fare must be greater than EC$0.00.';
        }
        if (!in_array($status, ['Active', 'Delayed', 'Diverted'], true)) {
            $errors[] = 'Invalid route status selected.';
        }

        if (empty($errors)) {
            try {
                if ($action === 'create') {
                    $stmt = $pdo->prepare(
                        'INSERT INTO routes (route_code, zone_label, origin, destination, fare_ec, status)
                         VALUES (:route_code, :zone_label, :origin, :destination, :fare_ec, :status)'
                    );
                    $stmt->execute([
                        'route_code' => $routeCode,
                        'zone_label' => $zoneLabel,
                        'origin' => $origin,
                        'destination' => $destination,
                        'fare_ec' => $fareEc,
                        'status' => $status,
                    ]);
                    $success = 'New bus route added.';
                } elseif ($action === 'update' && $id > 0) {
                    $stmt = $pdo->prepare(
                        'UPDATE routes
                         SET route_code = :route_code,
                             zone_label = :zone_label,
                             origin = :origin,
                             destination = :destination,
                             fare_ec = :fare_ec,
                             status = :status
                         WHERE id = :id'
                    );
                    $stmt->execute([
                        'route_code' => $routeCode,
                        'zone_label' => $zoneLabel,
                        'origin' => $origin,
                        'destination' => $destination,
                        'fare_ec' => $fareEc,
                        'status' => $status,
                        'id' => $id,
                    ]);
                    $success = 'Bus route updated.';
                }
            } catch (PDOException $e) {
                $errors[] = 'Could not save route (check that the route code is unique).';
            }
        }
    }
}

// Check if editing an existing route
if (isset($_GET['edit'])) {
    $editId = (int) $_GET['edit'];
    if ($editId > 0) {
        $stmt = $pdo->prepare('SELECT * FROM routes WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $editId]);
        $editRoute = $stmt->fetch() ?: null;
    }
}

// Search & status filter
$search = trim($_GET['q'] ?? '');
$statusFilter = $_GET['status'] ?? '';

$sql = 'SELECT * FROM routes WHERE 1=1';
$params = [];

if ($search !== '') {
    $sql .= ' AND (route_code LIKE :q OR zone_label LIKE :q OR origin LIKE :q OR destination LIKE :q)';
    $params['q'] = '%' . $search . '%';
}
if (in_array($statusFilter, ['Active', 'Delayed', 'Diverted'], true)) {
    $sql .= ' AND status = :status';
    $params['status'] = $statusFilter;
}
$sql .= ' ORDER BY route_code ASC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$routes = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="panel" aria-labelledby="routes-heading">
    <h1 id="routes-heading">Grenada Bus Routes</h1>
    <p class="subtitle">Search active transit corridors or manage route schedules and fares.</p>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <!-- Search & Filter Form -->
    <form method="get" action="routes.php" style="display: grid; grid-template-columns: 2fr 1fr auto; gap: 0.75rem; margin-bottom: 1.5rem; align-items: end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label for="q">Search Route, Zone, or Stop</label>
            <input type="text" id="q" name="q" placeholder="e.g. Grand Anse, Zone 2, SG-GA-01" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All Statuses</option>
                <?php foreach (['Active', 'Delayed', 'Diverted'] as $st): ?>
                    <option value="<?= $st ?>" <?= $statusFilter === $st ? 'selected' : '' ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>

    <!-- Routes Table -->
    <div style="overflow-x: auto; margin-bottom: 2rem;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 2px solid var(--border); background: var(--bg-subtle);">
                    <th style="padding: 0.75rem;">Code</th>
                    <th style="padding: 0.75rem;">Zone</th>
                    <th style="padding: 0.75rem;">Origin</th>
                    <th style="padding: 0.75rem;">Destination</th>
                    <th style="padding: 0.75rem;">Fare (EC$)</th>
                    <th style="padding: 0.75rem;">Status</th>
                    <th style="padding: 0.75rem;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($routes)): ?>
                    <tr>
                        <td colspan="7" style="padding: 1rem; color: var(--text-muted);">No routes matched your filter.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($routes as $r): ?>
                        <tr style="border-bottom: 1px solid var(--border);">
                            <td style="padding: 0.75rem; font-weight: 600;"><?= htmlspecialchars($r['route_code'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td style="padding: 0.75rem;"><?= htmlspecialchars($r['zone_label'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td style="padding: 0.75rem;"><?= htmlspecialchars($r['origin'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td style="padding: 0.75rem;"><?= htmlspecialchars($r['destination'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td style="padding: 0.75rem;">EC$<?= number_format((float) $r['fare_ec'], 2) ?></td>
                            <td style="padding: 0.75rem;"><?= htmlspecialchars($r['status'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td style="padding: 0.75rem; white-space: nowrap;">
                                <a href="routes.php?edit=<?= (int) $r['id'] ?>" style="color: var(--primary); font-weight: 600; margin-right: 0.5rem;">Edit</a>
                                <form method="post" action="routes.php" style="display: inline;" onsubmit="return confirm('Delete this route?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                    <button type="submit" style="background: none; border: none; color: var(--danger-text); font-weight: 600; cursor: pointer; padding: 0;">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Add / Edit Route Form -->
    <h2><?= $editRoute ? 'Edit Route (' . htmlspecialchars($editRoute['route_code'], ENT_QUOTES, 'UTF-8') . ')' : 'Add New Route' ?></h2>
    <form method="post" action="routes.php">
        <input type="hidden" name="action" value="<?= $editRoute ? 'update' : 'create' ?>">
        <?php if ($editRoute): ?>
            <input type="hidden" name="id" value="<?= (int) $editRoute['id'] ?>">
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <div class="form-group">
                <label for="route_code">Route Code</label>
                <input type="text" id="route_code" name="route_code" placeholder="SG-WD-04" value="<?= htmlspecialchars($editRoute['route_code'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="form-group">
                <label for="zone_label">Zone</label>
                <input type="text" id="zone_label" name="zone_label" placeholder="Zone 1" value="<?= htmlspecialchars($editRoute['zone_label'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="form-group">
                <label for="origin">Origin</label>
                <input type="text" id="origin" name="origin" placeholder="St. George Terminal" value="<?= htmlspecialchars($editRoute['origin'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="form-group">
                <label for="destination">Destination</label>
                <input type="text" id="destination" name="destination" placeholder="Woodlands" value="<?= htmlspecialchars($editRoute['destination'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="form-group">
                <label for="fare_ec">Fare (EC$)</label>
                <input type="number" step="0.25" min="0.50" id="fare_ec" name="fare_ec" value="<?= htmlspecialchars((string) ($editRoute['fare_ec'] ?? '2.50'), ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="form-group">
                <label for="form_status">Status</label>
                <select id="form_status" name="status">
                    <?php $curStatus = $editRoute['status'] ?? 'Active'; ?>
                    <?php foreach (['Active', 'Delayed', 'Diverted'] as $st): ?>
                        <option value="<?= $st ?>" <?= $curStatus === $st ? 'selected' : '' ?>><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <button type="submit" class="btn btn-primary"><?= $editRoute ? 'Update Route' : 'Add Route' ?></button>
        <?php if ($editRoute): ?>
            <a href="routes.php" class="btn" style="background: var(--bg-subtle); color: var(--text-main); margin-left: 0.5rem;">Cancel</a>
        <?php endif; ?>
    </form>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>