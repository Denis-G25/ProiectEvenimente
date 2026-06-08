<?php
$page_title='Rating / Review';
require_once 'includes/header.php';
require_role('client');
$user=current_user();
$rez_id=$_GET['rezervare_id']??$_POST['rezervare_id']??0;
$rez=get_reservation($rez_id);
if(!$rez || $rez['client_id']!=$user['id'] || $rez['status']!=='aprobata') redirect('rezervari.php');
$already=$pdo->prepare("SELECT id FROM reviews WHERE rezervare_id=? AND client_id=?"); $already->execute([$rez_id,$user['id']]);
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(!$already->fetch()){
        $pdo->prepare("INSERT INTO reviews (client_id,sala_id,rezervare_id,rating,comentariu) VALUES (?,?,?,?,?)")->execute([$user['id'],$rez['sala_id'],$rez_id,$_POST['rating'],$_POST['comentariu']]);
        $_SESSION['flash']='Review adaugat.';
    }
    redirect('rezervari.php');
}
?>
<div class="card"><h1>Review pentru <?= e($rez['sala_nume']) ?></h1><form method="post"><input type="hidden" name="rezervare_id" value="<?= e($rez_id) ?>"><label>Rating</label><select name="rating"><option>5</option><option>4</option><option>3</option><option>2</option><option>1</option></select><label>Comentariu</label><textarea name="comentariu"></textarea><button>Trimite review</button></form></div>
<?php require_once 'includes/footer.php'; ?>
