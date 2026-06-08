<?php
$page_title = 'Rezervare locatie';
require_once 'includes/header.php';
require_role('client');
$user = current_user();
$sala_id = $_GET['sala_id'] ?? $_POST['sala_id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM sali WHERE id=? AND status='activa'");
$stmt->execute([$sala_id]);
$sala = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$sala) redirect('index.php');
$error='';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data_start = $_POST['data_start'];
    $data_end = $_POST['data_end'];
    $conflict = $pdo->prepare("SELECT COUNT(*) FROM zile_blocate WHERE sala_id=? AND NOT (data_end < ? OR data_start > ?)");
    $conflict->execute([$sala_id, $data_start, $data_end]);
    if ($conflict->fetchColumn() > 0) {
        $error = 'Locatia este blocata/ocupata in perioada aleasa.';
    } else {
        $pret = $_POST['pret_total'] ?: $sala['pret_normal'];
        $stmt = $pdo->prepare("INSERT INTO rezervari (client_id,sala_id,tip_eveniment,data_start,data_end,ora_start,ora_end,numar_persoane,mesaj_client,status,pret_total) VALUES (?,?,?,?,?,?,?,?,?,'fara_raspuns',?)");
        $stmt->execute([$user['id'],$sala_id,$_POST['tip_eveniment'],$data_start,$data_end,$_POST['ora_start'],$_POST['ora_end'],$_POST['numar_persoane'],$_POST['mesaj_client'],$pret]);
        $rez_id = $pdo->lastInsertId();
        notify_user($sala['owner_id'], 'Rezervare noua', 'Ai primit o cerere noua pentru ' . $sala['nume']);
        notify_user($user['id'], 'Rezervare trimisa', 'Rezervarea ta asteapta raspunsul proprietarului.');
        $_SESSION['flash']='Rezervare trimisa. Status: fara raspuns.';
        redirect('rezervari.php');
    }
}
?>
<h1>Rezervare - <?= e($sala['nume']) ?></h1>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<div class="card"><form method="post"><input type="hidden" name="sala_id" value="<?= e($sala_id) ?>">
<div class="form-row">
<div><label>Tip eveniment</label><input name="tip_eveniment" required placeholder="nunta, conferinta"></div>
<div><label>Data start</label><input type="date" name="data_start" required></div>
<div><label>Data end</label><input type="date" name="data_end" required></div>
<div><label>Ora start</label><input type="time" name="ora_start"></div>
<div><label>Ora end</label><input type="time" name="ora_end"></div>
<div><label>Numar persoane</label><input type="number" name="numar_persoane"></div>
<div><label>Pret total propus/mock</label><input type="number" step="0.01" name="pret_total" value="<?= e($sala['pret_normal']) ?>"></div>
</div>
<label>Mesaj client</label><textarea name="mesaj_client"></textarea>
<button>Trimite cerere rezervare</button>
</form></div>
<?php require_once 'includes/footer.php'; ?>
