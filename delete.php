<?php
require_once 'db.php';

// Only allow POST requests for deletion
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?error=invalid_request');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id <= 0) {
    header('Location: index.php?error=invalid_id');
    exit;
}

// Verify the record exists before deleting
$checkStmt = $pdo->prepare("SELECT id FROM tasks WHERE id = :id");
$checkStmt->execute([':id' => $id]);

if (!$checkStmt->fetch()) {
    header('Location: index.php?error=not_found');
    exit;
}

// Delete using a prepared DELETE statement
$deleteStmt = $pdo->prepare("DELETE FROM tasks WHERE id = :id");
$deleteStmt->execute([':id' => $id]);

header('Location: index.php?msg=deleted');
exit;