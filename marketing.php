<?php
$page_title='Marketing / Afis';
require_once 'includes/header.php';
require_role(['admin','superadmin']);
$user=current_user();
if($user['role']==='admin') { $stmt=$pdo->prepare("SELECT * FROM sali WHERE owner_id=?"); $stmt->execute([$user['id']]); }
else { $stmt=$pdo->query("SELECT * FROM sali"); }
$sali=$stmt->fetchAll(PDO::FETCH_ASSOC);
$generated=null;
if($_SERVER['REQUEST_METHOD']==='POST'){
    $stmt=$pdo->prepare("SELECT * FROM sali WHERE id=?"); $stmt->execute([$_POST['sala_id']]); $s=$stmt->fetch(PDO::FETCH_ASSOC);
    $titlu=$_POST['titlu'] ?: 'Rezerva '. $s['nume'] .' pentru evenimentul tau';
    $continut=$_POST['continut'] ?: 'Locatia '.$s['nume'].' din '.$s['localitate'].' este potrivita pentru evenimente speciale. Capacitate: '.$s['capacitate'].' persoane. Pret de la '.$s['pret_normal'].' RON. Rezerva acum pe platforma EventHall!';
    $pdo->prepare("INSERT INTO postari_marketing (sala_id,titlu,continut,platforma) VALUES (?,?,?,?)")->execute([$_POST['sala_id'],$titlu,$continut,$_POST['platforma']]);
    $generated=['titlu'=>$titlu,'continut'=>$continut,'platforma'=>$_POST['platforma'],'sala'=>$s['nume']];
}
$posts=$pdo->query("SELECT pm.*, s.nume FROM postari_marketing pm JOIN sali s ON pm.sala_id=s.id ORDER BY pm.created_at DESC LIMIT 10")->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Generare postare / afis marketing</h1>
<div class="card"><form method="post"><div class="form-row"><div><label>Locatie</label><select name="sala_id"><?php foreach($sali as $s): ?><option value="<?= e($s['id']) ?>"><?= e($s['nume']) ?></option><?php endforeach; ?></select></div><div><label>Platforma</label><select name="platforma"><option>Afis</option><option>Facebook</option><option>Instagram</option><option>TikTok</option><option>LinkedIn</option></select></div></div><label>Titlu optional</label><input name="titlu"><label>Continut optional</label><textarea name="continut"></textarea><button>Genereaza si salveaza</button></form></div>
<?php if($generated): ?><div class="poster"><h1><?= e($generated['titlu']) ?></h1><h2><?= e($generated['sala']) ?></h2><p><?= e($generated['continut']) ?></p><p><strong>Platforma:</strong> <?= e($generated['platforma']) ?></p><button onclick="printPage()">Print / Save as PDF</button></div><?php endif; ?>
<h2>Postari salvate</h2><table><tr><th>Locatie</th><th>Titlu</th><th>Platforma</th><th>Continut</th></tr><?php foreach($posts as $p): ?><tr><td><?= e($p['nume']) ?></td><td><?= e($p['titlu']) ?></td><td><?= e($p['platforma']) ?></td><td><?= e($p['continut']) ?></td></tr><?php endforeach; ?></table>
<?php require_once 'includes/footer.php'; ?>
