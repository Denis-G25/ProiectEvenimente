<?php
require_once 'includes/functions.php';
require_login();
$user=current_user();
$id=$_GET['id']??0; $a=$_GET['a']??'';
$rez=get_reservation($id);
if(!$rez) redirect('rezervari.php');
if($a==='aproba' && $user['role']==='admin' && $rez['owner_id']==$user['id']){
    $pdo->prepare("UPDATE rezervari SET status='aprobata' WHERE id=?")->execute([$id]);
    $pdo->prepare("INSERT INTO zile_blocate (sala_id,data_start,data_end,motiv) VALUES (?,?,?,'Rezervare aprobata')")->execute([$rez['sala_id'],$rez['data_start'],$rez['data_end']]);
    create_documents_for_reservation($id);
    notify_user($rez['client_id'], 'Rezervare aprobata', 'Rezervarea pentru '.$rez['sala_nume'].' a fost aprobata.');
    $_SESSION['flash']='Rezervare aprobata. Contractul si factura au fost generate.';
} elseif($a==='respinge' && $user['role']==='admin' && $rez['owner_id']==$user['id']){
    $pdo->prepare("UPDATE rezervari SET status='respinsa' WHERE id=?")->execute([$id]);
    notify_user($rez['client_id'], 'Rezervare respinsa', 'Rezervarea pentru '.$rez['sala_nume'].' a fost respinsa.');
    $_SESSION['flash']='Rezervare respinsa.';
} elseif($a==='anuleaza' && $user['role']==='client' && $rez['client_id']==$user['id']){
    $pdo->prepare("UPDATE rezervari SET status='anulata' WHERE id=?")->execute([$id]);
    notify_user($rez['owner_id'], 'Rezervare anulata', 'Clientul a anulat rezervarea pentru '.$rez['sala_nume'].'.');
    $_SESSION['flash']='Rezervare anulata.';
}
redirect('rezervari.php');
?>
