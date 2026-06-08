<?php
$page_title='Raport inchirieri';
require_once 'includes/header.php';
require_role(['admin','superadmin']);
$user=current_user();
$start=$_GET['start']??date('Y-m-01'); $end=$_GET['end']??date('Y-m-t');
$sql=reservation_query_base()." WHERE r.data_start BETWEEN ? AND ?"; $params=[$start,$end];
if($user['role']==='admin'){ $sql.=" AND s.owner_id=?"; $params[]=$user['id']; }
$sql.=" ORDER BY r.data_start"; $stmt=$pdo->prepare($sql); $stmt->execute($params); $rows=$stmt->fetchAll(PDO::FETCH_ASSOC);
$total=0; foreach($rows as $r){ if($r['status']==='aprobata') $total += (float)$r['pret_total']; }
?>
<h1>Raport inchirieri</h1>
<div class="card"><form method="get" class="form-row"><div><label>Start</label><input type="date" name="start" value="<?= e($start) ?>"></div><div><label>End</label><input type="date" name="end" value="<?= e($end) ?>"></div><div><label>&nbsp;</label><button>Genereaza raport</button></div></form><p><strong>Total aprobat:</strong> <?= e($total) ?> RON</p></div>
<table><tr><th>ID</th><th>Sala</th><th>Client</th><th>Data</th><th>Status</th><th>Pret</th><th>Documente</th></tr><?php foreach($rows as $r): ?><tr><td>#<?= e($r['id']) ?></td><td><?= e($r['sala_nume']) ?></td><td><?= e($r['client_name']) ?></td><td><?= e($r['data_start']) ?></td><td><?= e($r['status']) ?></td><td><?= e($r['pret_total']) ?></td><td><?php if($r['status']==='aprobata'): ?><a href="document.php?id=<?= e($r['id']) ?>&tip=contract">Contract</a> | <a href="document.php?id=<?= e($r['id']) ?>&tip=factura">Factura</a><?php endif; ?></td></tr><?php endforeach; ?></table>
<?php require_once 'includes/footer.php'; ?>
