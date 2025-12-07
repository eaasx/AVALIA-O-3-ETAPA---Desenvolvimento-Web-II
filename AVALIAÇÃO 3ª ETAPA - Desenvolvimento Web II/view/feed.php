<?php

session_start();
if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit;
}
require "../config/conexao.php";
require "../model/Usuario.php";
require "../model/Post.php";

$user = Usuario::getById($pdo, $_SESSION['id']);
$posts = Post::listar($pdo, $_SESSION['id']);
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['errors']);
?>
<link rel="stylesheet" href="../assets/css/style.css">

<body class="feed">

<div class="lateral">
  <a href="feed.php" class="botao"><img src="https://cdn-icons-png.flaticon.com/512/25/25694.png"></a>
  <a href="pesquisa.php" class="botao"><img src="https://cdn-icons-png.flaticon.com/512/622/622669.png"></a>
  <a href="perfil.php" class="botao"><img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"></a>
  <a href="../logout.php" class="botao"><img src="https://cdn-icons-png.flaticon.com/512/1828/1828490.png"></a>
</div>

<div class="postagens">

  <div class="perfil">
    <?php if (!empty($user['foto'])): ?>
      <img src="data:image/jpeg;base64,<?= base64_encode($user['foto']) ?>">
    <?php else: ?>
      <img src="https://cdn-icons-png.flaticon.com/512/3177/3177440.png">
    <?php endif; ?>
    <div>
      <strong><?= htmlspecialchars($user['nome']) ?></strong>
      <p>@<?= htmlspecialchars($user['username']) ?></p>
    </div>
  </div>

  <?php if (!empty($errors)): ?>
    <div class="erro">
      <?php foreach ($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
    </div>
  <?php endif; ?>

  <form class="postar" method="POST" action="../controller/PostController.php">
    <textarea name="conteudo" placeholder="No que você está pensando?" required></textarea>
    <button>Postar</button>
  </form>

  <?php foreach ($posts as $p): ?>
    <div class="postados">
      <?php if (!empty($p['foto'])): ?>
        <img src="data:image/jpeg;base64,<?= base64_encode($p['foto']) ?>">
      <?php else: ?>
        <img src="https://cdn-icons-png.flaticon.com/512/3177/3177440.png">
      <?php endif; ?>

      <div>
        <strong><?= htmlspecialchars($p['nome']) ?> (@<?= htmlspecialchars($p['username']) ?>)</strong>
        <p><?= nl2br(htmlspecialchars($p['conteudo'])) ?></p>
        <small><?= htmlspecialchars($p['data_criacao']) ?></small>

        <br>
      
         <a>(<?= $p['curtidas'] ?>)</a> 
         <br>
        <a href="../controller/CurtirController.php?id=<?= $p['id'] ?>">Curtir </a>
      </div>
    </div>
  <?php endforeach; ?>

</div>

</body>
