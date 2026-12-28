<?php require __DIR__ . "/staff_parts.php"; ?>
<!DOCTYPE html><html><head><title>Hearing Schedule</title><link rel="stylesheet" href="../views/css/staff_style.css"></head><body>
<?php staffHeader("Hearing Schedule", "hearings", $me); staffFlash(); ?>
<div class="panel"><h3>Schedule hearing</h3>
<form method="post" action="staff_hearings.php">
<label>Case <select name="case_id" id="caseSelect" required><?php foreach($caseOptions as $c): ?><option value="<?= (int)$c["case_id"] ?>">C-<?= (int)$c["case_id"] ?> - <?= htmlspecialchars($c["title"]) ?></option><?php endforeach; ?></select></label>
<label>Hearing date <input type="date" name="hearDate" id="hearDate" required min="<?= date("Y-m-d") ?>"></label>
<label>Time <input type="time" name="hearTime" id="hearTime" required></label>
<label>Location <input type="text" name="hearLocation" id="hearLocation" required></label>
<button type="submit" name="action" value="add" class="btn">Schedule hearing</button>
</form></div>
<div class="panel">
<?php if (!$hearings): ?><p class="empty">No hearings yet. Schedule the first one.</p>
<?php else: ?><div class="tablewrap"><table><tr><th>Case</th><th>Date</th><th>Time</th><th>Location</th><th>Action</th></tr>
<?php foreach($hearings as $h): ?><tr><td><?= htmlspecialchars($h["title"]) ?></td><td><?= htmlspecialchars($h["hearing_date"]) ?></td><td><?= htmlspecialchars($h["hearing_time"]) ?></td><td><?= htmlspecialchars($h["location"] ?? $h["court_name"] ?? "") ?></td><td>
<form method="post" action="staff_hearings.php" style="display:inline">
<input type="hidden" name="hearing_id" value="<?= (int)$h["hearing_id"] ?>">
<input type="date" name="hearDate" value="<?= htmlspecialchars($h["hearing_date"]) ?>" required style="width:auto">
<input type="time" name="hearTime" value="<?= htmlspecialchars($h["hearing_time"]) ?>" required style="width:auto">
<input type="text" name="hearLocation" value="<?= htmlspecialchars($h["location"] ?? "") ?>" required style="width:130px">
<button type="submit" name="action" value="update" class="mini">Update</button></form>
<form method="post" action="staff_hearings.php" style="display:inline" onsubmit="return confirm('Delete this hearing?')"><input type="hidden" name="hearing_id" value="<?= (int)$h["hearing_id"] ?>"><button type="submit" name="action" value="delete" class="mini del">Delete</button></form>
</td></tr><?php endforeach; ?></table></div><?php endif; ?>
</div>
<?php staffFooter(); ?></body></html>