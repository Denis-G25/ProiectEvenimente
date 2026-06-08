<?php
$page_title = 'Administrare proprietari';
require_once 'includes/header.php';
require_role('superadmin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $company = trim($_POST['company_name']);
    $fiscal = trim($_POST['fiscal_code']);
    $address = trim($_POST['address']);
    if ($id) {
        $stmt = $pdo->prepare("UPDATE users SET name=?, email=?, phone=?, company_name=?, fiscal_code=?, address=? WHERE id=? AND role='admin'");
        $stmt->execute([$name,$email,$phone,$company,$fiscal,$address,$id]);
        $_SESSION['flash'] = 'Proprietar actualizat.';
    } else {
        $hash = password_hash('password', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name,email,password,role,phone,company_name,fiscal_code,address) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->execute([$name,$email,$hash,'admin',$phone,$company,$fiscal,$address]);
        $_SESSION['flash'] = 'Proprietar adaugat. Parola initiala: password';
    }
    redirect('admini.php');
}
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id=? AND role='admin'");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}
$admins = $pdo->query("SELECT * FROM users WHERE role='admin' ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<h1>Superadmin - proprietari/admini</h1>
<div class="card">
    <h2><?= $edit ? 'Editare proprietar' : 'Adauga proprietar' ?></h2>
    <form method="post">
        <input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
        <div class="form-row">
            <div><label>Nume</label><input name="name" required value="<?= e($edit['name'] ?? '') ?>"></div>
            <div><label>Email</label><input type="email" name="email" required value="<?= e($edit['email'] ?? '') ?>"></div>
            <div><label>Telefon</label><input name="phone" value="<?= e($edit['phone'] ?? '') ?>"></div>
            <div><label>Firma</label><input name="company_name" value="<?= e($edit['company_name'] ?? '') ?>"></div>
            <div><label>CUI/Cod fiscal</label><input name="fiscal_code" value="<?= e($edit['fiscal_code'] ?? '') ?>"></div>
            <div><label>Adresa</label><input name="address" value="<?= e($edit['address'] ?? '') ?>"></div>
        </div>
        <button><?= $edit ? 'Salveaza' : 'Adauga' ?></button>
    </form>
</div>
<table>
<tr><th>Nume</th><th>Email</th><th>Firma</th><th>Actiuni</th></tr>
<?php foreach ($admins as $a): ?>
<tr><td><?= e($a['name']) ?></td><td><?= e($a['email']) ?></td><td><?= e($a['company_name']) ?></td><td><a class="btn" href="admini.php?edit=<?= e($a['id']) ?>">Editeaza</a></td></tr>
<?php endforeach; ?>
</table>
<?php require_once 'includes/footer.php'; ?>
