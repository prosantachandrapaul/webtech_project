<?php require __DIR__ . "/staff_parts.php"; ?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Staff Dashboard</title><link rel="stylesheet" href="../views/css/staff_style.css"></head><body>
<?php staffHeader("Dashboard", "staff", $me); ?>
<div class="stats">
    <div class="stat"><b><?= (int)$stats["cases"] ?></b><span>Assigned cases</span></div>
    <div class="stat"><b><?= (int)$stats["open"] ?></b><span>Open cases</span></div>
    <div class="stat"><b><?= (int)$stats["hearings"] ?></b><span>Upcoming hearings</span></div>
    <div class="stat"><b><?= htmlspecialchars($stats["next"]) ?></b><span>Next hearing</span></div>
</div>
<div class="panel"><h3>Staff workspace</h3><p>Use the menu to manage assigned cases, case documents, hearing schedules and notifications.</p></div>
<?php staffFooter(); ?></body></html>