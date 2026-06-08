<?php
$page_title = 'Inregistrare client';
require_once 'includes/header.php';
if ($user) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!$name || !$email || !$password) {
        $error = 'Completeaza nume, email si parola.';
    } else {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, phone, address) VALUES (?, ?, ?, 'client', ?, ?)");
            $stmt->execute([$name, $email, $hash, $phone, $address]);
            $_SESSION['flash'] = 'Cont client creat. Te poti autentifica.';
            redirect('login.php');
        } catch (PDOException $e) {
            $error = 'Emailul exista deja sau datele sunt invalide.';
        }
    }
}
?>
<div class="card">
    <h1>Inregistrare client</h1>
    <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <div class="form-row">
            <div><label>Nume</label><input name="name" required></div>
            <div><label>Email</label><input type="email" name="email" required></div>
            <div><label>Telefon</label><input name="phone"></div>
            <div><label>Parola</label><input type="password" name="password" required></div>
        </div>
        <label>Adresa</label><input name="address">
        <button>Creeaza cont</button>
    </form>
</div>
<?php require_once 'includes/footer.php'; ?>
