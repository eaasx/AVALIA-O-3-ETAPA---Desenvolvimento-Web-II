<?php

session_start();
if (isset($_SESSION['id'])) {
    header("Location: view/feed.php");
    exit;
}

$old = $_SESSION['old'] ?? [];
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
?>
<link rel="stylesheet" href="assets/css/style.css">

<div class="container">
  <div class="form-box">
    <h2>Login</h2>

    <?php if (!empty($errors['login'])): ?>
      <div class="erro"><?= htmlspecialchars($errors['login']) ?></div>
    <?php endif; ?>

    <form method="POST" action="controller/AuthController.php">
      <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>
      <input type="password" name="senha" placeholder="Senha" required>
      <button>Entrar</button>
    </form>

    <p><a href="view/cadastro.php">Criar conta</a></p>
  </div>
</div>
