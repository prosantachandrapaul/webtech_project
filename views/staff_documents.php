<?php require __DIR__ . "/staff_parts.php"; ?>
<!DOCTYPE html><html><head><title>Case Documents</title><link rel="stylesheet" href="../views/css/staff_style.css"></head><body>
<?php staffHeader("Case Documents", "documents", $me); staffFlash(); ?>
<div class="panel"><h3>Add document</h3>
<form method="post" action="staff_documents.php" enctype="multipart/form-data">
<label>Case <select name="case_id" id="caseSelect" required><?php foreach($caseOptions as $c): ?><option value="<?= (int)$c["case_id"] ?>">C-<?= (int)$c["case_id"] ?> - <?= htmlspecialchars($c["title"]) ?></option><?php endforeach; ?></select></label>
<label>Choose file <input type="file" name="docFile" id="docFile" required></label>
<label>Document type <select name="docType" id="docType"><option>Evidence</option><option>Petition</option><option>Court Order</option><option>ID / Proof</option><option>Other</option></select></label>
<button type="submit" name="action" value="add" class="btn">Add document</button>
</form></div>
<div class="panel">
<?php if (!$documents): ?><p class="empty">No documents yet. Add the first one.</p>
<?php else: ?><div class="tablewrap"><table><tr><th>Case</th><th>File Name</th><th>Type</th><th>Date Added</th><th>Action</th></tr>
<?php foreach($documents as $d): ?><tr><td><?= htmlspecialchars($d["title"]) ?></td><td><?= htmlspecialchars($d["file_name"]) ?></td><td><?= htmlspecialchars($d["file_type"] ?? "") ?></td><td><?= htmlspecialchars($d["uploaded_at"]) ?></td><td><a class="mini" href="../<?= htmlspecialchars($d["file_path"]) ?>" target="_blank">Open</a><form method="post" action="staff_documents.php" style="display:inline" onsubmit="return confirm('Delete this document?')"><input type="hidden" name="document_id" value="<?= (int)$d["document_id"] ?>"><button type="submit" name="action" value="delete" class="mini del">Delete</button></form></td></tr><?php endforeach; ?>
</table></div><?php endif; ?>
</div>
<?php staffFooter(); ?></body></html>