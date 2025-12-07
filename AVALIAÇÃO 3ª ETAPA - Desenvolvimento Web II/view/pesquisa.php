<?php

session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit;
}
require "../config/conexao.php";
require "../model/Seguidores.php";

$meu_id = $_SESSION['id'];
$resultados = $_SESSION['pesquisa'] ?? [];
unset($_SESSION['pesquisa']);
?>
<link rel="stylesheet" href="../assets/css/style.css">

<div class="container">
  <div class="form-box">
    <h2>Pesquisar Usuários</h2>

    <form method="POST" action="../controller/PesquisaController.php">
      <input type="text" name="buscar" placeholder="Digite nome ou username" required>
      <button>Pesquisar</button>
    </form>

    <br>

    <?php if (empty($resultados)): ?>
      <p>Nenhum resultado (faça uma busca acima).</p>
    <?php endif; ?>

    <?php foreach ($resultados as $r): ?>
      <?php if ($r['id'] == $meu_id) continue; ?>
      <div class="postados" style="align-items:center;">
        <?php if (!empty($r['foto'])): ?>
          <img src="data:image/jpeg;base64,<?= base64_encode($r['foto']) ?>">
        <?php else: ?>
          <img src="https://cdn-icons-png.flaticon.com/512/3177/3177440.png">
        <?php endif; ?>

        <div style="margin-left:10px;">
          <strong><?= htmlspecialchars($r['nome']) ?></strong>
          <p>@<?= htmlspecialchars($r['username']) ?></p>
        </div>

        <div style="margin-left:auto;">
          <?php $ja = Seguidores::segue($pdo, $meu_id, $r['id']); ?>
          <?php if ($ja): ?>
            <a href="../controller/seguir.php?id=<?= $r['id'] ?>" style="background:#000;color:#fff;padding:6px 10px;border-radius:5px;text-decoration:none;">Seguindo</a>
          <?php else: ?>
            <a href="../controller/seguir.php?id=<?= $r['id'] ?>" style="background:#ddd;color:#000;padding:6px 10px;border-radius:5px;text-decoration:none;">Seguir</a>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>

    <p><a href="feed.php">Voltar</a></p>
  </div>
</div>
