<?php
require_once 'config.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
$stmt = $id ? $pdo->prepare("SELECT * FROM registrations WHERE id = :id") : false;
if ($stmt) { $stmt->execute(['id'=>$id]); $record=$stmt->fetch(); } else { $record=false; }
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>View Record</title></head><body>
<h1>Record Details</h1><?php if (!$record): ?><p>Record not found.</p><?php else: ?>
<p><strong>ID:</strong> <?= (int)$record['id'] ?></p><p><strong>Registration Number:</strong> <?= htmlspecialchars((string)$record['registration_number'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Participant Name:</strong> <?= htmlspecialchars((string)$record['participant_name'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Activity Name:</strong> <?= htmlspecialchars((string)$record['activity_name'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Event Period:</strong> <?= htmlspecialchars((string)$record['event_period'], ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Status:</strong> <?= htmlspecialchars((string)$record['status'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<p><a href="index.php">Back</a></p></body></html>
