<?php
session_start();
include('db/conexao.php');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Catálogo de Produtos</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar" role="banner">
  <div class="container">
    <h1>Catálogo de Produtos</h1>
    <nav>
      <?php if(isset($_SESSION['user'])): ?>
        <span class="muted">Olá, <?= htmlspecialchars($_SESSION['user']) ?></span>
        <a href="admin.php" class="btn">Área Admin</a>
        <a href="logout.php" class="btn">Sair</a>
      <?php else: ?>
        <a href="login.php" class="btn">Entrar</a>
      <?php endif; ?>
    </nav>
  </div>
</header>

<main class="container" role="main">
  <section class="card">
    <h2>Produtos</h2>

    <div class="table-wrap">
      <div class="grid-products">
        <?php
        $stmt = $conexao->prepare("SELECT id, nome, descricao, preco, estoque, imagem FROM produtos ORDER BY id DESC");
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows === 0) {
          echo '<p class="muted">Nenhum produto encontrado.</p>';
        } else {
          while ($p = $res->fetch_assoc()) {
            $preco = number_format($p['preco'], 2, ',', '.');
            $img = !empty($p['imagem']) ? 'uploads/' . htmlspecialchars($p['imagem']) : 'assets/no-image.png';

            echo '<article class="product-card">';
            echo '<img src="' . $img . '" alt="' . htmlspecialchars($p['nome']) . '" loading="lazy">';
            echo '<div class="product-body">';
            echo '<h3>' . htmlspecialchars($p['nome']) . '</h3>';
            echo '<p class="desc">' . htmlspecialchars($p['descricao']) . '</p>';
            echo '<p class="price">R$ ' . $preco . '</p>';
            echo '</div>';
            echo '</article>';
          } // fecha while
        } // fecha else
        $stmt->close();
        ?>
      </div>
    </div>
  </section>
</main>

<footer class="footer" role="contentinfo">
  <div class="container"><small>Projeto com login e upload de imagens.</small></div>
</footer>
</body>
</html>
