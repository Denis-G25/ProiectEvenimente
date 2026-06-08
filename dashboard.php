<?php
$page_title = 'Dashboard';
require_once 'includes/header.php';
require_login();
$user = current_user();

function count_query($sql, $params = []) {
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

if ($user['role'] === 'superadmin') {
    $stats = [
        'Proprietari' => count_query("SELECT COUNT(*) FROM users WHERE role='admin'"),
        'Clienti' => count_query("SELECT COUNT(*) FROM users WHERE role='client'"),
        'Locatii' => count_query("SELECT COUNT(*) FROM sali"),
        'Rezervari' => count_query("SELECT COUNT(*) FROM rezervari"),
    ];
} elseif ($user['role'] === 'admin') {
    $stats = [
        'Locatiile mele' => count_query("SELECT COUNT(*) FROM sali WHERE owner_id=?", [$user['id']]),
        'Fara raspuns' => count_query("SELECT COUNT(*) FROM rezervari r JOIN sali s ON r.sala_id=s.id WHERE s.owner_id=? AND r.status='fara_raspuns'", [$user['id']]),
        'Aprobate' => count_query("SELECT COUNT(*) FROM rezervari r JOIN sali s ON r.sala_id=s.id WHERE s.owner_id=? AND r.status='aprobata'", [$user['id']]),
        'Viitoare' => count_query("SELECT COUNT(*) FROM rezervari r JOIN sali s ON r.sala_id=s.id WHERE s.owner_id=? AND r.data_start>=CURDATE()", [$user['id']]),
    ];
} else {
    $stats = [
        'Rezervarile mele' => count_query("SELECT COUNT(*) FROM rezervari WHERE client_id=?", [$user['id']]),
        'Aprobate' => count_query("SELECT COUNT(*) FROM rezervari WHERE client_id=? AND status='aprobata'", [$user['id']]),
        'In asteptare' => count_query("SELECT COUNT(*) FROM rezervari WHERE client_id=? AND status='fara_raspuns'", [$user['id']]),
        'Anulate' => count_query("SELECT COUNT(*) FROM rezervari WHERE client_id=? AND status='anulata'", [$user['id']]),
    ];
}
?>
<h1>Dashboard <?= e($user['role']) ?></h1>
<p>Bine ai venit, <?= e($user['name']) ?>.</p>
<div class="grid">
    <?php foreach ($stats as $label => $value): ?>
        <div class="card"><div class="stat"><?= e($value) ?></div><strong><?= e($label) ?></strong></div>
    <?php endforeach; ?>
</div>
<div class="card">
    <h2>Actiuni rapide</h2>
    <?php if ($user['role'] === 'superadmin'): ?>
        <a class="btn" href="admini.php">Gestioneaza proprietari/admini</a>
        <a class="btn" href="rezervari.php">Toate rezervarile</a>
    <?php elseif ($user['role'] === 'admin'): ?>
        <a class="btn" href="sali_admin.php">Sali/locatii mele</a>
        <a class="btn" href="sala_form.php">Adauga locatie</a>
        <a class="btn" href="rezervari.php">Cereri rezervare</a>
        <a class="btn" href="raport.php">Raport inchirieri</a>
        <a class="btn" href="marketing.php">Postari/Afise marketing</a>
    <?php else: ?>
        <a class="btn" href="index.php">Cauta locatie</a>
        <a class="btn" href="rezervari.php">Istoric rezervari</a>
    <?php endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
