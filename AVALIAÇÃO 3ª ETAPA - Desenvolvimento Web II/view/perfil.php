<?php

session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit;
}
require "../config/conexao.php";
require "../model/Usuario.php";

$user = Usuario::getById($pdo, $_SESSION['id']);
$errors = $_SESSION['errors'] ?? [];
$msg = $_SESSION['msg'] ?? null;
unset($_SESSION['errors'], $_SESSION['msg']);
?>
<link rel="stylesheet" href="../assets/css/style.css">

<div class="container">
  <div class="form-box">
    <h2>Meu Perfil</h2>

    <?php if (!empty($errors)): ?>
      <div class="erro"><?php foreach ($errors as $e) echo htmlspecialchars($e) . "<br>"; ?></div>
    <?php endif; ?>

    <?php if ($msg): ?>
      <div style="background:#ddffdd;padding:8px;border-radius:5px;margin-bottom:10px;color:#008000;">
        <?= htmlspecialchars($msg) ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($user['foto'])): ?>
      <img src="data:image/jpeg;base64,<?= base64_encode($user['foto']) ?>" width="120" style="border-radius:50%;">
    <?php else: ?>
      <img src="https://cdn-icons-png.flaticon.com/512/3177/3177440.png" width="120" style="border-radius:50%;">
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" action="../controller/PerfilController.php">
      <input type="text" name="nome" value="<?= htmlspecialchars($user['nome']) ?>" required>
      <input type="text" name="username" value="<?= htmlspecialchars($user['username']) ?>" required>
      <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
      <p>Trocar foto de perfil:</p>
      <input type="file" name="foto" accept="image/*">
      <button>Salvar</button>
    </form>

    <p><a href="feed.php">Voltar</a></p>
  </div>
</div>
