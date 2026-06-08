<?php
$page_title='Notificari';
require_once 'includes/header.php';
require_login();
$user=current_user();
$pdo->prepare("UPDATE notificari SET citita=1 WHERE user_id=?")->execute([$user['id']]);
$stmt=$pdo->prepare("SELECT * FROM notificari WHERE user_id=? ORDER BY created_at DESC"); $stmt->execute([$user['id']]); $notificari=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Notificari</h1>
<?php foreach($notificari as $n): ?><div class="card"><h3><?= e($n['titlu']) ?></h3><p><?= e($n['mesaj']) ?></p><small><?= e($n['created_at']) ?></small></div><?php endforeach; ?>
<?php require_once 'includes/footer.php'; ?>
