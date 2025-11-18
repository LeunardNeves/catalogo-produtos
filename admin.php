<?php
session_start();
include('db/conexao.php');
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
// Listagem para admin com ações
$stmt = $conexao->prepare('SELECT id, nome, preco, estoque, imagem FROM produtos ORDER BY id DESC');
$stmt->execute();
$res = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin - Catálogo</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="topbar">
  <div class="container">
    <h1>Área Administrativa</h1>
    <nav>
      <a href="index.php" class="btn">Ver Site</a>
      <a href="logout.php" class="btn">Sair</a>
    </nav>
  </div>
</header>

<main class="container">
  <section class="card">
    <div class="actions">
      <a href="cadastrar.php" class="btn primary">+ Novo Produto</a>
    </div>
    <h2>Gerenciar Produtos</h2>
    <div class="table-wrap">
      <table>
        <thead><tr><th>ID</th><th>Imagem</th><th>Nome</th><th>Preço</th><th>Estoque</th><th>Ações</th></tr></thead>
        <tbody>
        <?php while($p = $res->fetch_assoc()): ?>
          <tr>
            <td><?= $p['id'] ?></td>
            <td><img src="<?= $p['imagem'] ? 'uploads/'.htmlspecialchars($p['imagem']) : 'assets/no-image.png' ?>" alt="" class="mini"></td>
            <td class="left"><?= htmlspecialchars($p['nome']) ?></td>
            <td>R$ <?= number_format($p['preco'],2,',','.') ?></td>
            <td><?= $p['estoque'] ?></td>
            <td>
              <a class="btn small" href="editar.php?id=<?= $p['id'] ?>">Editar</a>
              <a class="btn danger small" href="deletar.php?id=<?= $p['id'] ?>" onclick="return confirm('Excluir produto?')">Excluir</a>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>
</body>
</html>
