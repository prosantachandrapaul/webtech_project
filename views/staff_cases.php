<?php require __DIR__ . "/staff_parts.php"; ?>
<!DOCTYPE html><html><head><title>Assigned Cases</title><link rel="stylesheet" href="../views/css/staff_style.css"></head><body>
<?php staffHeader("Assigned Cases", "cases", $me); staffFlash(); ?>
<div class="panel">
    <h3>Add case record</h3>
    <form method="post" action="staff_cases.php">
        <label>Case title <input type="text" name="title" id="caseTitle" required></label>
        <label>Client name <input type="text" name="client" id="caseClient" required></label>
        <label>Lawyer name <input type="text" name="lawyer" id="caseLawyer" required></label>
        <button type="submit" name="action" value="add" class="btn">Add case record</button>
    </form>
</div>
<div class="panel">
    <form method="get" action="staff_cases.php" class="bar">
        <input type="hidden" >
        <input type="text" name="search" id="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by case, client or lawyer">
        <button type="submit" class="mini">Search</button>
    </form>
    <?php if (!$cases): ?><p class="empty">No available cases were found in the cases table. Clear the search or ask an administrator to add a case.</p>
    <?php else: ?><div class="tablewrap"><table><tr><th>ID</th><th>Case Title</th><th>Client</th><th>Lawyer</th><th>Status</th><th>Action</th></tr>
    <?php foreach ($cases as $case): ?>
    <tr>
        <td>C-<?= (int)$case["case_id"] ?></td>
        <td><?= htmlspecialchars($case["title"]) ?></td>
        <td><?= htmlspecialchars($case["client"] ?? "Not available") ?></td>
        <td><?= htmlspecialchars($case["lawyer"] ?? "Not available") ?></td>
        <td>
            <form method="post" action="staff_cases.php" class="bar" style="margin:0">
                <input type="hidden" name="case_id" value="<?= (int)$case["case_id"] ?>">
                <input type="text" name="title" value="<?= htmlspecialchars($case["title"]) ?>" required style="min-width:120px">
                <select name="status">
                    <option value="open" <?= $case["status"]=="open"?"selected":"" ?>>Pending</option>
                    <option value="in_progress" <?= $case["status"]=="in_progress"?"selected":"" ?>>In Progress</option>
                    <option value="closed" <?= $case["status"]=="closed"?"selected":"" ?>>Closed</option>
                </select>
                <button type="submit" name="action" value="update" class="mini">Update</button>
            </form>
        </td>
        <td><form method="post" action="staff_cases.php" onsubmit="return confirm('Remove this case from your assigned list?')">
            <input type="hidden" name="case_id" value="<?= (int)$case["case_id"] ?>">
            <button type="submit" name="action" value="delete" class="mini del">Delete</button>
        </form></td>
    </tr>
    <?php endforeach; ?></table></div><?php endif; ?>
</div>
<?php staffFooter(); ?></body></html>