<?php
// about.php - Project overview and Grenada transit zone reference
require_once __DIR__ . '/includes/header.php';
?>

<section class="panel" aria-labelledby="about-heading">
    <h1 id="about-heading">About SpiceRoute Transit</h1>
    <p class="subtitle">Connecting commuters across Grenada's bus zones with clear route, fare, and service updates.</p>

    <p>
        SpiceRoute Transit provides a centralized digital directory for Grenada's public bus network, helping daily riders check active terminals, zone classifications, and official Eastern Caribbean Dollar (EC$) fares before heading to the stand.
    </p>

    <h2>Grenada Bus Zone Overview</h2>
    <ul>
        <li><strong>Zone 1 &amp; Zone 2:</strong> St. George's town circuits, Grand Anse, Lance Aux Epines, and Woodlands corridors.</li>
        <li><strong>Zone 3 &amp; Zone 4:</strong> Western coastal routes serving Grand Roy, Gouyave, and Victoria.</li>
        <li><strong>Zone 5 &amp; Zone 6:</strong> Eastern and northern corridors connecting St. David, Grenville, and Sauteurs.</li>
    </ul>

    <p style="margin-top: 1.5rem;">
        <a href="routes.php" class="btn btn-primary">Explore Routes</a>
    </p>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>