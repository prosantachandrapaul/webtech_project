<?php require __DIR__ . "/staff_parts.php"; ?>
<!DOCTYPE html><html><head><title>Notifications</title><link rel="stylesheet" href="../views/css/staff_style.css"></head><body>
<?php staffHeader("Notifications", "notifications", $me); staffFlash(); ?>
<div class="panel"><h3>Send a notification</h3>
<form method="post" action="staff_notifications.php">
<label>Case <select name="case_id" id="caseSelect" required><?php foreach($caseOptions as $c): ?><option value="<?= (int)$c["case_id"] ?>">C-<?= (int)$c["case_id"] ?> - <?= htmlspecialchars($c["title"]) ?></option><?php endforeach; ?></select></label>
<label>Send to <select name="sendTo" id="sendTo"><option>Client</option><option>Lawyer</option><option>Client and Lawyer</option></select></label>
<label>Message <textarea name="message" id="message" rows="3" placeholder="Example: Hearing moved to 3 December, 11:00 AM." required></textarea></label>
<button type="submit" name="action" value="send" class="btn">Send notification</button>
</form></div>
<div class="panel"><h3>Sent notifications</h3>
<?php if (!$notifications): ?><p class="empty">Nothing sent yet.</p>
<?php else: foreach($notifications as $n): ?><div class="note"><b><?= htmlspecialchars($n["title"] ?? "Case") ?></b> to <?= htmlspecialchars($n["receiver_id"] ? "User #".$n["receiver_id"] : "Recipient") ?><br><?= nl2br(htmlspecialchars($n["message"] ?? "")) ?><br><small><?= htmlspecialchars($n["created_at"]) ?></small></div><?php endforeach; endif; ?>
</div>
<?php staffFooter(); ?></body></html>