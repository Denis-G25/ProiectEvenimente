<?php
$page_title = 'Login';
require_once 'includes/header.php';
if ($user) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $found = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($found && password_verify($password, $found['password'])) {
        $_SESSION['user_id'] = $found['id'];
        $_SESSION['flash'] = 'Autentificare reusita.';
        redirect('dashboard.php');
    } else {
        $error = 'Email sau parola gresita.';
    }
}
?>
<div class="card">
    <h1>Login</h1>
    <p>Un singur formular pentru toate rolurile: superadmin, proprietar/admin si client.</p>
    <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <label>Email</label>
        <input type="email" name="email" required placeholder="client@test.ro">
        <label>Parola</label>
        <input type="password" name="password" required placeholder="password">
        <button type="submit">Intra in cont</button>
    </form>
    <p><strong>Demo:</strong> superadmin@test.ro / marius.admin@test.ro / client@test.ro - parola: password</p>
</div>
<?php require_once 'includes/footer.php'; ?>
