<?php
$page_title = 'Detalii locatie';
require_once 'includes/header.php';
$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT s.*, u.name AS owner_name, u.company_name FROM sali s JOIN users u ON s.owner_id=u.id WHERE s.id=?");
$stmt->execute([$id]);
$sala = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$sala) redirect('index.php');
$reviews = $pdo->prepare("SELECT r.*, u.name FROM reviews r JOIN users u ON r.client_id=u.id WHERE r.sala_id=? ORDER BY r.created_at DESC");
$reviews->execute([$id]);
$blocari = $pdo->prepare("SELECT * FROM zile_blocate WHERE sala_id=? ORDER BY data_start");
$blocari->execute([$id]);
?>
<div class="card">
<h1><?= e($sala['nume']) ?></h1>
<p><?= e($sala['descriere']) ?></p>
<p><strong>Proprietar:</strong> <?= e($sala['owner_name']) ?> / <?= e($sala['company_name']) ?></p>
<p><strong>Adresa:</strong> <?= e($sala['adresa']) ?>, <?= e($sala['localitate']) ?>, <?= e($sala['judet']) ?></p>
<p><strong>Capacitate:</strong> <?= e($sala['capacitate']) ?> | <strong>Pret normal:</strong> <?= e($sala['pret_normal']) ?> RON | <strong>Weekend:</strong> <?= e($sala['pret_weekend']) ?> RON</p>
<p><strong>Rating:</strong> <?= e(avg_rating($sala['id'])) ?></p>
<p><?php foreach(tags_for_sala($sala['id']) as $t): ?><span class="badge"><?= e($t) ?></span><?php endforeach; ?></p>
<?php if ($user && $user['role']==='client'): ?><a class="btn success" href="rezerva.php?sala_id=<?= e($sala['id']) ?>">Fa rezervare</a><?php elseif(!$user): ?><a class="btn" href="login.php">Login pentru rezervare</a><?php endif; ?>
</div>
<div class="grid">
<div class="card"><h2>Zile/perioade blocate</h2><?php foreach($blocari as $b): ?><p><span class="badge warn"><?= e($b['data_start']) ?> - <?= e($b['data_end']) ?></span> <?= e($b['motiv']) ?></p><?php endforeach; ?></div>
<div class="card"><h2>Review-uri</h2><?php foreach($reviews as $r): ?><p><strong><?= e($r['name']) ?></strong> - <?= e($r['rating']) ?>/5<br><?= e($r['comentariu']) ?></p><?php endforeach; ?></div>
</div>
<?php require_once 'includes/footer.php'; ?>
