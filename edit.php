<?php
require_once 'config.php';
$errors = [];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
if ($_SERVER['REQUEST_METHOD'] === 'POST') $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
$stmt = $id ? $pdo->prepare("SELECT * FROM registrations WHERE id = :id") : false;
if ($stmt) { $stmt->execute(['id'=>$id]); $record=$stmt->fetch(); } else { $record=false; }
$values = $record ?: array_fill_keys(['registration_number', 'participant_name', 'activity_name', 'event_period', 'status'], '');
if (!$record) $errors[] = 'Record not found.';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $record) {
    $data = [];
    foreach (['registration_number', 'participant_name', 'activity_name', 'event_period', 'status'] as $field) { $data[$field] = trim($_POST[$field] ?? ''); $values[$field] = $data[$field]; }
    
    foreach (['registration_number', 'participant_name', 'activity_name', 'event_period', 'status'] as $field) {
        if ($data[$field] === '') $errors[] = ucfirst(str_replace('_',' ',$field)) . ' is required.';
    }
    if (!$errors) {
        if (!in_array($data['status'], ['Registered', 'Withdrawn'], true)) $errors[] = 'Choose a valid registration status.';
    }

    if (!$errors) {
        $data['id'] = $id;
        $update = $pdo->prepare("UPDATE registrations SET registration_number = :registration_number, participant_name = :participant_name, activity_name = :activity_name, event_period = :event_period, status = :status WHERE id = :id");
        $update->execute($data);
        header('Location: index.php'); exit;
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Edit Record</title></head><body>
<h1>Edit Activity Registration Information System Record</h1>
<?php foreach ($errors as $error): ?><p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endforeach; ?>
<?php if ($record): ?><form method="post"><input type="hidden" name="id" value="<?= (int)$id ?>">
<p><label>Registration Number<br><input type="text" name="registration_number" value="<?= htmlspecialchars((string)($values['registration_number'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="30" required></label></p>
<p><label>Participant Name<br><input type="text" name="participant_name" value="<?= htmlspecialchars((string)($values['participant_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required></label></p>
<p><label>Activity Name<br><input type="text" name="activity_name" value="<?= htmlspecialchars((string)($values['activity_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required></label></p>
<p><label>Event Period<br><input type="text" name="event_period" value="<?= htmlspecialchars((string)($values['event_period'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" maxlength="50" required></label></p>
<p><label>Status<br><select name="status" required>
<option value="Registered" <?= ($values['status'] ?? '') === 'Registered' ? 'selected' : '' ?>>Registered</option>
<option value="Withdrawn" <?= ($values['status'] ?? '') === 'Withdrawn' ? 'selected' : '' ?>>Withdrawn</option></select></label></p><button type="submit">Update</button></form><?php endif; ?>
<p><a href="index.php">Back</a></p></body></html>
