<?php
$page_title='Plata mock';
require_once 'includes/header.php';
require_login();
$user=current_user();
$id=$_GET['id']??$_POST['id']??0;
$rez=get_reservation($id);
if(!$rez) redirect('rezervari.php');
if($user['role']==='client' && $rez['client_id']!=$user['id']) redirect('rezervari.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
    $cod='MOCK-TRX-'.time();
    $stmt=$pdo->prepare("SELECT id FROM plati WHERE rezervare_id=?"); $stmt->execute([$id]); $exists=$stmt->fetchColumn();
    if($exists){ $pdo->prepare("UPDATE plati SET status='platita', metoda=?, cod_tranzactie=?, data_plata=NOW() WHERE rezervare_id=?")->execute([$_POST['metoda'],$cod,$id]); }
    else { $pdo->prepare("INSERT INTO plati (rezervare_id,suma,metoda,status,cod_tranzactie,data_plata) VALUES (?,?,?,'platita',?,NOW())")->execute([$id,$rez['pret_total'],$_POST['metoda'],$cod]); }
    notify_user($rez['owner_id'], 'Plata mock confirmata', 'A fost simulata plata pentru rezervarea #'.$id.'.');
    $_SESSION['flash']='Plata mock a fost confirmata.';
    redirect('rezervari.php');
}
?>
<div class="card"><h1>Plata simulata</h1><p>Rezervare #<?= e($id) ?> - <?= e($rez['sala_nume']) ?> | Suma: <?= e($rez['pret_total']) ?> RON</p><form method="post"><input type="hidden" name="id" value="<?= e($id) ?>"><label>Metoda</label><select name="metoda"><option value="card_mock">Card mock</option><option value="transfer_bancar_mock">Transfer bancar mock</option><option value="cash">Cash</option></select><button>Confirma plata simulata</button></form></div>
<?php require_once 'includes/footer.php'; ?>
