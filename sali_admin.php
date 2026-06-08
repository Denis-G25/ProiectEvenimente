<?php
$page_title = 'Locatiile mele';
require_once 'includes/header.php';
require_role(['admin','superadmin']);
$user = current_user();
if ($user['role'] === 'superadmin') {
    $stmt = $pdo->query("SELECT s.*, u.name AS owner_name FROM sali s JOIN users u ON s.owner_id=u.id ORDER BY s.created_at DESC");
} else {
    $stmt = $pdo->prepare("SELECT s.*, u.name AS owner_name FROM sali s JOIN users u ON s.owner_id=u.id WHERE s.owner_id=? ORDER BY s.created_at DESC");
    $stmt->execute([$user['id']]);
}
$sali = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Administrare locatii</h1>
<a class="btn success" href="sala_form.php">Adauga locatie</a>
<table>
<tr><th>Nume</th><th>Proprietar</th><th>Localitate</th><th>Capacitate</th><th>Pret</th><th>Status</th><th>Actiuni</th></tr>
<?php foreach ($sali as $s): ?>
<tr>
<td><?= e($s['nume']) ?></td><td><?= e($s['owner_name']) ?></td><td><?= e($s['localitate']) ?></td><td><?= e($s['capacitate']) ?></td><td><?= e($s['pret_normal']) ?> RON</td><td><?= e($s['status']) ?></td>
<td>
<a class="btn" href="sala_form.php?id=<?= e($s['id']) ?>">Editeaza</a>
<a class="btn secondary" href="blocare.php?sala_id=<?= e($s['id']) ?>">Blocheaza zile</a>
<a class="btn danger" onclick="return confirmDelete('Stergi locatia?')" href="sterge_sala.php?id=<?= e($s['id']) ?>">Sterge</a>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php require_once 'includes/footer.php'; ?>
