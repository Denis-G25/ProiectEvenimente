<?php
$page_title = 'Locatii disponibile';
require_once 'includes/header.php';
$q = trim($_GET['q'] ?? '');
$judet = trim($_GET['judet'] ?? '');
$capacitate = trim($_GET['capacitate'] ?? '');
$pret_max = trim($_GET['pret_max'] ?? '');
$tag = trim($_GET['tag'] ?? '');

$sql = "SELECT s.*, u.company_name, COALESCE(ROUND(AVG(rv.rating),1), 0) AS rating_mediu
        FROM sali s
        JOIN users u ON s.owner_id = u.id
        LEFT JOIN reviews rv ON rv.sala_id = s.id
        LEFT JOIN sala_tags st ON st.sala_id = s.id
        LEFT JOIN tags t ON t.id = st.tag_id
        WHERE s.status = 'activa'";
$params = [];
if ($q) { $sql .= " AND (s.nume LIKE ? OR s.descriere LIKE ? OR s.localitate LIKE ? OR s.adresa LIKE ?)"; $like="%$q%"; array_push($params,$like,$like,$like,$like); }
if ($judet) { $sql .= " AND s.judet LIKE ?"; $params[] = "%$judet%"; }
if ($capacitate) { $sql .= " AND s.capacitate >= ?"; $params[] = $capacitate; }
if ($pret_max) { $sql .= " AND s.pret_normal <= ?"; $params[] = $pret_max; }
if ($tag) { $sql .= " AND t.nume LIKE ?"; $params[] = "%$tag%"; }
$sql .= " GROUP BY s.id ORDER BY s.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$sali = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<section class="hero">
    <h1>Rezerva sali pentru evenimente</h1>
    <p>Clientii pot vedea locatii fara cont, dar pentru rezervare trebuie autentificare. Proprietarii gestioneaza rezervari, documente si postari marketing.</p>
</section>

<section class="filters">
    <h2>Filtre locatii</h2>
    <form method="get" class="form-row">
        <div><label>Cautare</label><input name="q" value="<?= e($q) ?>" placeholder="nume, descriere, locatie"></div>
        <div><label>Judet</label><input name="judet" value="<?= e($judet) ?>" placeholder="Bihor"></div>
        <div><label>Capacitate minima</label><input type="number" name="capacitate" value="<?= e($capacitate) ?>"></div>
        <div><label>Pret maxim</label><input type="number" name="pret_max" value="<?= e($pret_max) ?>"></div>
        <div><label>Tag</label><input name="tag" value="<?= e($tag) ?>" placeholder="nunta, lac, conferinta"></div>
        <div><label>&nbsp;</label><button>Cauta</button></div>
    </form>
</section>

<div class="grid">
<?php foreach ($sali as $sala): ?>
    <div class="card">
        <h2><?= e($sala['nume']) ?></h2>
        <p><?= e($sala['descriere']) ?></p>
        <p><strong>Locatie:</strong> <?= e($sala['localitate']) ?>, <?= e($sala['judet']) ?></p>
        <p><strong>Capacitate:</strong> <?= e($sala['capacitate']) ?> persoane</p>
        <p><strong>Pret normal:</strong> <?= e($sala['pret_normal']) ?> RON</p>
        <p><strong>Rating:</strong> <?= $sala['rating_mediu'] ? e($sala['rating_mediu']) . '/5' : 'Fara rating' ?></p>
        <p>
            <?php foreach (tags_for_sala($sala['id']) as $t): ?>
                <span class="badge"><?= e($t) ?></span>
            <?php endforeach; ?>
        </p>
        <a class="btn" href="sala.php?id=<?= e($sala['id']) ?>">Detalii</a>
        <?php if ($user && $user['role'] === 'client'): ?>
            <a class="btn success" href="rezerva.php?sala_id=<?= e($sala['id']) ?>">Rezerva</a>
        <?php elseif (!$user): ?>
            <a class="btn secondary" href="login.php">Login pentru rezervare</a>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
</div>
<?php require_once 'includes/footer.php'; ?>
