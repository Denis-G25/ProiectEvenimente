<?php
require_once 'includes/functions.php';
require_role(['admin','superadmin']);
$user = current_user();
$id = $_GET['id'] ?? 0;
if ($user['role'] === 'admin') {
    $stmt = $pdo->prepare("DELETE FROM sali WHERE id=? AND owner_id=?");
    $stmt->execute([$id, $user['id']]);
} else {
    $stmt = $pdo->prepare("DELETE FROM sali WHERE id=?");
    $stmt->execute([$id]);
}
$_SESSION['flash'] = 'Locatie stearsa.';
redirect('sali_admin.php');
?>
