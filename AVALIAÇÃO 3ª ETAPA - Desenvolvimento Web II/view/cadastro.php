<?php

session_start();
$old = $_SESSION['old'] ?? [];
$errors = $_SESSION['errors'] ?? [];
$sucesso = $_SESSION['sucesso'] ?? null;
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['sucesso']);
?>
<link rel="stylesheet" href="../assets/css/style.css">

<div class="container">
  <div class="form-box">
    <h2>Criar Conta</h2>

    <?php if (!empty($errors)): ?>
      <div class="erro">
        <?php foreach ($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
      </div>
    <?php endif; ?>

    <?php if ($sucesso): ?>
      <div style="background:#ddffdd;padding:8px;border-radius:5px;margin-bottom:10px;color:#008000;">
        <?= htmlspecialchars($sucesso) ?>
      </div>
    <?php endif; ?>

    <form method="POST" action="../controller/CadastroController.php">
      <input type="text" name="nome" placeholder="Nome completo" value="<?= htmlspecialchars($old['nome'] ?? '') ?>" required>

      <input type="text" name="username" placeholder="Nome de usuário" value="<?= htmlspecialchars($old['username'] ?? '') ?>" required>

      <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required>

      <input type="password" name="senha" placeholder="Senha" required>
      <input type="password" name="confirmar" placeholder="Confirmar senha" required>

      <input type="date" name="data_nascimento" value="<?= htmlspecialchars($old['data_nascimento'] ?? '') ?>" required>

      <select name="genero" required>
        <option value="">Selecione o gênero</option>
        <option value="F" <?= (isset($old['genero']) && $old['genero']=='F') ? 'selected': '' ?>>Feminino</option>
        <option value="M" <?= (isset($old['genero']) && $old['genero']=='M') ? 'selected': '' ?>>Masculino</option>
        <option value="O" <?= (isset($old['genero']) && $old['genero']=='O') ? 'selected': '' ?>>Outro</option>
      </select>

      <button>Cadastrar</button>
    </form>

    <p><a href="../index.php">Já tem conta? Entrar</a></p>
  </div>
</div>
