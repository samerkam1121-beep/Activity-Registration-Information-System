<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
    if ($id) {
        $check = $pdo->prepare("SELECT id FROM registrations WHERE id = :id");
        $check->execute(['id'=>$id]);
        if ($check->fetch()) {
            $delete = $pdo->prepare("DELETE FROM registrations WHERE id = :id");
            $delete->execute(['id'=>$id]);
        }
    }
    header('Location: index.php'); exit;
}
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
$stmt = $id ? $pdo->prepare("SELECT * FROM registrations WHERE id = :id") : false;
if ($stmt) { $stmt->execute(['id'=>$id]); $record=$stmt->fetch(); } else { $record=false; }
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Delete Record</title></head><body>
<h1>Confirm Deletion</h1><?php if (!$record): ?><p>Record not found.</p><?php else: ?>
<p>Are you sure you want to delete this record?</p><p><strong>ID:</strong> <?= (int)$record['id'] ?></p>
<p><strong>Registration Number:</strong> <?= htmlspecialchars((string)$record['registration_number'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Participant Name:</strong> <?= htmlspecialchars((string)$record['participant_name'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Activity Name:</strong> <?= htmlspecialchars((string)$record['activity_name'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Event Period:</strong> <?= htmlspecialchars((string)$record['event_period'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Status:</strong> <?= htmlspecialchars((string)$record['status'], ENT_QUOTES, 'UTF-8') ?></p>

<form method="post"><input type="hidden" name="id" value="<?= (int)$record['id'] ?>"><button type="submit">Confirm Delete</button></form>
<?php endif; ?><p><a href="index.php">Cancel</a></p></body></html>
