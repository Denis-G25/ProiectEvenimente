<?php
$page_title = 'Rezervari';
require_once 'includes/header.php';
require_login();
$user = current_user();
$sql = reservation_query_base();
$params=[];
if ($user['role']==='admin') { $sql .= " WHERE s.owner_id=?"; $params[]=$user['id']; }
elseif ($user['role']==='client') { $sql .= " WHERE r.client_id=?"; $params[]=$user['id']; }
$sql .= " ORDER BY r.data_start DESC";
$stmt=$pdo->prepare($sql); $stmt->execute($params); $rezervari=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Rezervari</h1>
<table>
<tr><th>ID</th><th>Client</th><th>Sala</th><th>Data</th><th>Status</th><th>Pret</th><th>Actiuni</th></tr>
<?php foreach($rezervari as $r): ?>
<tr>
<td>#<?= e($r['id']) ?></td><td><?= e($r['client_name']) ?><br><?= e($r['client_email']) ?></td><td><?= e($r['sala_nume']) ?></td><td><?= e($r['data_start']) ?> - <?= e($r['data_end']) ?></td><td><span class="badge <?= $r['status']==='aprobata'?'ok':($r['status']==='respinsa'?'danger':'warn') ?>"><?= e($r['status']) ?></span></td><td><?= e($r['pret_total']) ?> RON</td>
<td>
<?php if ($user['role']==='admin' && $r['status']==='fara_raspuns'): ?>
<a class="btn success" href="rezervare_actiune.php?id=<?= e($r['id']) ?>&a=aproba">Aproba</a>
<a class="btn danger" href="rezervare_actiune.php?id=<?= e($r['id']) ?>&a=respinge">Respinge</a>
<?php endif; ?>
<?php if ($user['role']==='client' && in_array($r['status'], ['fara_raspuns','aprobata'])): ?>
<a class="btn danger" onclick="return confirmDelete('Anulezi rezervarea?')" href="rezervare_actiune.php?id=<?= e($r['id']) ?>&a=anuleaza">Anuleaza</a>
<?php endif; ?>
<?php if ($r['status']==='aprobata'): ?>
<a class="btn" href="document.php?id=<?= e($r['id']) ?>&tip=contract">Contract</a>
<a class="btn" href="document.php?id=<?= e($r['id']) ?>&tip=factura">Factura</a>
<a class="btn" href="document.php?id=<?= e($r['id']) ?>&tip=rezervare">Rezervare</a>
<a class="btn secondary" href="plata.php?id=<?= e($r['id']) ?>">Plata mock</a>
<?php endif; ?>
<?php if ($user['role']==='client' && $r['status']==='aprobata'): ?><a class="btn warning" href="review.php?rezervare_id=<?= e($r['id']) ?>">Rating</a><?php endif; ?>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php require_once 'includes/footer.php'; ?>
