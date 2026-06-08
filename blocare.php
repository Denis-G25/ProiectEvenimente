<?php
$page_title = 'Blocare zile locatie';
require_once 'includes/header.php';
require_role(['admin','superadmin']);
$user = current_user();
$sala_id = $_GET['sala_id'] ?? $_POST['sala_id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM sali WHERE id=?");
$stmt->execute([$sala_id]);
$sala = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$sala || ($user['role']==='admin' && $sala['owner_id'] != $user['id'])) redirect('sali_admin.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO zile_blocate (sala_id,data_start,data_end,motiv) VALUES (?,?,?,?)");
    $stmt->execute([$sala_id, $_POST['data_start'], $_POST['data_end'], $_POST['motiv']]);
    $_SESSION['flash']='Perioada blocata.';
    redirect('blocare.php?sala_id='.$sala_id);
}
$blocari = $pdo->prepare("SELECT * FROM zile_blocate WHERE sala_id=? ORDER BY data_start DESC");
$blocari->execute([$sala_id]);
?>
<h1>Blocare zile - <?= e($sala['nume']) ?></h1>
<div class="card"><form method="post"><input type="hidden" name="sala_id" value="<?= e($sala_id) ?>"><div class="form-row"><div><label>Data start</label><input type="date" name="data_start" required></div><div><label>Data end</label><input type="date" name="data_end" required></div><div><label>Motiv</label><input name="motiv"></div></div><button>Blocheaza perioada</button></form></div>
<table><tr><th>Data start</th><th>Data end</th><th>Motiv</th></tr><?php foreach($blocari as $b): ?><tr><td><?= e($b['data_start']) ?></td><td><?= e($b['data_end']) ?></td><td><?= e($b['motiv']) ?></td></tr><?php endforeach; ?></table>
<?php require_once 'includes/footer.php'; ?>
