<?php
$page_title = 'Document rezervare';
require_once 'includes/header.php';
require_login();
$user=current_user();
$id=$_GET['id']??0; $tip=$_GET['tip']??'contract';
$rez=get_reservation($id);
if(!$rez) redirect('rezervari.php');
if($user['role']==='client' && $rez['client_id']!=$user['id']) redirect('rezervari.php');
if($user['role']==='admin' && $rez['owner_id']!=$user['id']) redirect('rezervari.php');
if($rez['status']==='aprobata') create_documents_for_reservation($id);
$stmt=$pdo->prepare("SELECT * FROM documente WHERE rezervare_id=? AND tip_document=?");
$stmt->execute([$id,$tip]);
$doc=$stmt->fetch(PDO::FETCH_ASSOC);
$serie=$doc['serie'] ?? strtoupper(substr($tip,0,3));
$numar=$doc['numar'] ?? str_pad($id,4,'0',STR_PAD_LEFT);
?>
<div class="no-print"><button onclick="printPage()">Print / Save as PDF</button> <a class="btn secondary" href="rezervari.php">Inapoi</a></div>
<div class="document">
<h1><?= e(strtoupper($tip)) ?> seria <?= e($serie) ?> nr. <?= e($numar) ?></h1>
<p><strong>Data generare:</strong> <?= date('d.m.Y') ?></p>
<hr>
<h2>Date proprietar</h2>
<p><strong>Nume/Firma:</strong> <?= e($rez['owner_name']) ?> / <?= e($rez['company_name']) ?></p>
<p><strong>Cod fiscal:</strong> <?= e($rez['fiscal_code']) ?></p>
<p><strong>Adresa:</strong> <?= e($rez['owner_address']) ?></p>
<h2>Date client</h2>
<p><strong>Nume:</strong> <?= e($rez['client_name']) ?></p>
<p><strong>Email:</strong> <?= e($rez['client_email']) ?> | <strong>Telefon:</strong> <?= e($rez['client_phone']) ?></p>
<h2>Date locatie si rezervare</h2>
<p><strong>Locatie:</strong> <?= e($rez['sala_nume']) ?></p>
<p><strong>Adresa locatie:</strong> <?= e($rez['adresa']) ?>, <?= e($rez['localitate']) ?>, <?= e($rez['judet']) ?></p>
<p><strong>Eveniment:</strong> <?= e($rez['tip_eveniment']) ?></p>
<p><strong>Perioada:</strong> <?= e($rez['data_start']) ?> - <?= e($rez['data_end']) ?>, <?= e($rez['ora_start']) ?> - <?= e($rez['ora_end']) ?></p>
<p><strong>Numar persoane:</strong> <?= e($rez['numar_persoane']) ?></p>
<p><strong>Suma totala:</strong> <?= e($rez['pret_total']) ?> RON</p>
<?php if($tip==='contract'): ?><p>Prin prezentul contract, proprietarul pune la dispozitia clientului locatia mentionata pentru perioada aprobata. Clientul se obliga sa respecte conditiile locatiei si plata stabilita.</p><?php endif; ?>
<?php if($tip==='factura'): ?><p>Factura este generata in mod demonstrativ pentru proiect. Plata poate fi simulata prin modulul de plata mock.</p><?php endif; ?>
<p><strong>Semnatura proprietar:</strong> ____________________</p>
<p><strong>Semnatura client:</strong> ____________________</p>
</div>
<?php require_once 'includes/footer.php'; ?>
