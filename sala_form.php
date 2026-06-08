<?php
$page_title = 'Formular locatie';
require_once 'includes/header.php';
require_role(['admin','superadmin']);
$user = current_user();
$id = $_GET['id'] ?? null;
$sala = null;
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM sali WHERE id=?");
    $stmt->execute([$id]);
    $sala = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$sala || ($user['role']==='admin' && $sala['owner_id'] != $user['id'])) redirect('sali_admin.php');
}
$admins = $pdo->query("SELECT id, name FROM users WHERE role='admin' ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $owner_id = $user['role'] === 'superadmin' ? $_POST['owner_id'] : $user['id'];
    $fields = ['nume','descriere','tara','judet','localitate','adresa','capacitate','pret_normal','pret_weekend','pret_sezon','detalii_preturi','status'];
    $data = [];
    foreach ($fields as $f) $data[$f] = $_POST[$f] ?? '';
    $checks = ['are_mancare','are_suport_media','are_sonorizare','are_lac','family_friendly','are_loc_joaca'];
    foreach ($checks as $c) $data[$c] = isset($_POST[$c]) ? 1 : 0;
    if ($id) {
        $stmt = $pdo->prepare("UPDATE sali SET owner_id=?, nume=?, descriere=?, tara=?, judet=?, localitate=?, adresa=?, capacitate=?, pret_normal=?, pret_weekend=?, pret_sezon=?, detalii_preturi=?, are_mancare=?, are_suport_media=?, are_sonorizare=?, are_lac=?, family_friendly=?, are_loc_joaca=?, status=? WHERE id=?");
        $stmt->execute([$owner_id,$data['nume'],$data['descriere'],$data['tara'],$data['judet'],$data['localitate'],$data['adresa'],$data['capacitate'],$data['pret_normal'],$data['pret_weekend'],$data['pret_sezon'],$data['detalii_preturi'],$data['are_mancare'],$data['are_suport_media'],$data['are_sonorizare'],$data['are_lac'],$data['family_friendly'],$data['are_loc_joaca'],$data['status'],$id]);
        $sala_id = $id;
    } else {
        $stmt = $pdo->prepare("INSERT INTO sali (owner_id,nume,descriere,tara,judet,localitate,adresa,capacitate,pret_normal,pret_weekend,pret_sezon,detalii_preturi,are_mancare,are_suport_media,are_sonorizare,are_lac,family_friendly,are_loc_joaca,status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$owner_id,$data['nume'],$data['descriere'],$data['tara'],$data['judet'],$data['localitate'],$data['adresa'],$data['capacitate'],$data['pret_normal'],$data['pret_weekend'],$data['pret_sezon'],$data['detalii_preturi'],$data['are_mancare'],$data['are_suport_media'],$data['are_sonorizare'],$data['are_lac'],$data['family_friendly'],$data['are_loc_joaca'],$data['status']]);
        $sala_id = $pdo->lastInsertId();
    }
    $pdo->prepare("DELETE FROM sala_tags WHERE sala_id=?")->execute([$sala_id]);
    $tags = array_filter(array_map('trim', explode(',', $_POST['tags'] ?? '')));
    foreach ($tags as $tagName) {
        $pdo->prepare("INSERT IGNORE INTO tags (nume) VALUES (?)")->execute([$tagName]);
        $tagId = $pdo->lastInsertId();
        if (!$tagId) { $st = $pdo->prepare("SELECT id FROM tags WHERE nume=?"); $st->execute([$tagName]); $tagId=$st->fetchColumn(); }
        $pdo->prepare("INSERT IGNORE INTO sala_tags (sala_id, tag_id) VALUES (?,?)")->execute([$sala_id,$tagId]);
    }
    $_SESSION['flash'] = 'Locatie salvata.';
    redirect('sali_admin.php');
}
$currentTags = $sala ? implode(', ', tags_for_sala($sala['id'])) : '';
?>
<h1><?= $sala ? 'Editare locatie' : 'Adauga locatie' ?></h1>
<div class="card">
<form method="post">
    <?php if ($user['role']==='superadmin'): ?>
    <label>Proprietar/Admin</label><select name="owner_id"><?php foreach($admins as $a): ?><option value="<?= e($a['id']) ?>" <?= ($sala && $sala['owner_id']==$a['id'])?'selected':'' ?>><?= e($a['name']) ?></option><?php endforeach; ?></select>
    <?php endif; ?>
    <div class="form-row">
        <div><label>Nume locatie</label><input name="nume" required value="<?= e($sala['nume'] ?? '') ?>"></div>
        <div><label>Tara</label><input name="tara" value="<?= e($sala['tara'] ?? 'Romania') ?>"></div>
        <div><label>Judet</label><input name="judet" value="<?= e($sala['judet'] ?? '') ?>"></div>
        <div><label>Localitate</label><input name="localitate" value="<?= e($sala['localitate'] ?? '') ?>"></div>
        <div><label>Adresa</label><input name="adresa" value="<?= e($sala['adresa'] ?? '') ?>"></div>
        <div><label>Capacitate</label><input type="number" name="capacitate" required value="<?= e($sala['capacitate'] ?? '') ?>"></div>
        <div><label>Pret normal</label><input type="number" step="0.01" name="pret_normal" required value="<?= e($sala['pret_normal'] ?? '') ?>"></div>
        <div><label>Pret weekend</label><input type="number" step="0.01" name="pret_weekend" value="<?= e($sala['pret_weekend'] ?? '') ?>"></div>
        <div><label>Pret sezon</label><input type="number" step="0.01" name="pret_sezon" value="<?= e($sala['pret_sezon'] ?? '') ?>"></div>
        <div><label>Status</label><select name="status"><option value="activa">activa</option><option value="blocata" <?= ($sala['status'] ?? '')==='blocata'?'selected':'' ?>>blocata</option><option value="inactiva" <?= ($sala['status'] ?? '')==='inactiva'?'selected':'' ?>>inactiva</option></select></div>
    </div>
    <label>Descriere</label><textarea name="descriere"><?= e($sala['descriere'] ?? '') ?></textarea>
    <label>Detalii preturi</label><textarea name="detalii_preturi"><?= e($sala['detalii_preturi'] ?? '') ?></textarea>
    <label>Taguri separate prin virgula</label><input name="tags" value="<?= e($currentTags) ?>" placeholder="nunta, botez, cu lac, suport media">
    <p>
        <?php foreach(['are_mancare'=>'Mancare','are_suport_media'=>'Suport media','are_sonorizare'=>'Sonorizare','are_lac'=>'Lac','family_friendly'=>'Family friendly','are_loc_joaca'=>'Loc de joaca'] as $k=>$v): ?>
        <label><input style="width:auto" type="checkbox" name="<?= e($k) ?>" <?= !empty($sala[$k])?'checked':'' ?>> <?= e($v) ?></label>
        <?php endforeach; ?>
    </p>
    <button>Salveaza locatie</button>
</form>
</div>
<?php require_once 'includes/footer.php'; ?>
