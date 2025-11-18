<?php
session_start();
include('db/conexao.php');
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }

if(!isset($_GET['id'])){ header('Location: admin.php'); exit; }
$id = intval($_GET['id']);

$stmt = $conexao->prepare('SELECT * FROM produtos WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if($res->num_rows === 0){ header('Location: admin.php'); exit; }
$produto = $res->fetch_assoc();
$stmt->close();

$msg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $nome = $_POST['nome'] ?? '';
  $descricao = $_POST['descricao'] ?? '';
  $preco = floatval($_POST['preco'] ?? 0);
  $estoque = intval($_POST['estoque'] ?? 0);

  // upload opcional
  $imagemNome = $produto['imagem'];
  if(isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK){
    $tmp = $_FILES['imagem']['tmp_name'];
    $orig = basename($_FILES['imagem']['name']);
    $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
    $allow = ['jpg','jpeg','png','webp','gif'];
    if(in_array($ext, $allow)){
      $imagemNome = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
      move_uploaded_file($tmp, __DIR__ . '/uploads/' . $imagemNome);
    } else {
      $msg = 'Tipo de arquivo não permitido.';
    }
  }

  if(!$msg){
    $stmt = $conexao->prepare('UPDATE produtos SET nome=?, descricao=?, preco=?, estoque=?, imagem=? WHERE id=?');
    $stmt->bind_param('ssdisi', $nome, $descricao, $preco, $estoque, $imagemNome, $id);
    if($stmt->execute()){
      $msg = 'Atualizado com sucesso.';
    } else {
      $msg = 'Erro: ' . $stmt->error;
    }
    $stmt->close();
  }
  // refresh produto data
  $stmt2 = $conexao->prepare('SELECT * FROM produtos WHERE id = ?');
  $stmt2->bind_param('i', $id);
  $stmt2->execute();
  $produto = $stmt2->get_result()->fetch_assoc();
  $stmt2->close();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Editar Produto</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container">
  <section class="card narrow">
    <h2>Editar Produto</h2>
    <?php if($msg): ?><p class="sucesso"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
    <form id="productForm" method="POST" enctype="multipart/form-data" novalidate>
      <label>Nome
        <input type="text" name="nome" required value="<?= htmlspecialchars($produto['nome']) ?>">
      </label>
      <label>Descrição
        <textarea name="descricao" rows="3"><?= htmlspecialchars($produto['descricao']) ?></textarea>
      </label>
      <label>Preço (R$)
        <input type="number" name="preco" step="0.01" min="0" required value="<?= htmlspecialchars($produto['preco']) ?>">
      </label>
      <label>Estoque
        <input type="number" name="estoque" min="0" value="<?= htmlspecialchars($produto['estoque']) ?>" required>
      </label>
      <label>Imagem do Produto (substitui)
        <input type="file" name="imagem" accept="image/*">
      </label>
      <?php if($produto['imagem']): ?>
        <p>Imagem atual:</p>
        <img src="uploads/<?= htmlspecialchars($produto['imagem']) ?>" class="preview">
      <?php endif; ?>

      <div class="actions">
        <button class="btn primary" type="submit">Salvar</button>
        <a class="btn" href="admin.php">Voltar</a>
      </div>
    </form>
  </section>
</main>
<script src="js/form-validate.js"></script>
</body>
</html>
