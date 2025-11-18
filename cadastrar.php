<?php
session_start();
include('db/conexao.php');
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }

$msg = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $nome = $_POST['nome'] ?? '';
  $descricao = $_POST['descricao'] ?? '';
  $preco = floatval($_POST['preco'] ?? 0);
  $estoque = intval($_POST['estoque'] ?? 0);

  // tratamento de upload
  $imagemNome = null;
  if(isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK){
    $tmp = $_FILES['imagem']['tmp_name'];
    $orig = basename($_FILES['imagem']['name']);
    $ext = strtolower(pathinfo($orig, PATHINFO_EXTENSION));
    $allow = ['jpg','jpeg','png','webp','gif'];
    if(in_array($ext, $allow)){
      $imagemNome = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
      $dest = __DIR__ . '/uploads/' . $imagemNome;
      move_uploaded_file($tmp, $dest);
    } else {
      $msg = 'Tipo de arquivo não permitido.';
    }
  }

  if(!$msg){
   $stmt = $conexao->prepare('INSERT INTO produtos (nome, descricao, preco, estoque, imagem) VALUES (?, ?, ?, ?, ?)');
$stmt->bind_param('ssdss', $nome, $descricao, $preco, $estoque, $imagemNome);

    // note: bind types: s (string), d (double), i (int) -- using 'ssdiss' to match columns; PHP will coerce
    if($stmt->execute()){
      $msg = 'Produto cadastrado com sucesso.';
    } else {
      $msg = 'Erro ao salvar: ' . $stmt->error;
    }
    $stmt->close();
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Cadastrar Produto</title>
  <link rel="stylesheet" href="css/style.css">

</head>
<body>
<main class="container">
  <section class="card narrow">
    <h2>Novo Produto</h2>
    <?php if($msg): ?><p class="sucesso"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
    <form id="productForm" method="POST" enctype="multipart/form-data" novalidate>
      <label>Nome
        <input type="text" name="nome" required>
      </label>
      <label>Descrição
        <textarea name="descricao" rows="3"></textarea>
      </label>
      <label>Preço (R$)
        <input type="number" name="preco" step="0.01" min="0" required>
      </label>
      <label>Estoque
        <input type="number" name="estoque" min="0" value="0" required>
      </label>
      <label>Imagem do Produto
        <input type="file" name="imagem" accept="image/*">
      </label>

      <div class="actions">
        <button class="btn primary" type="submit">Salvar</button>
        <a class="btn" href="admin.php">Cancelar</a>
      </div>
    </form>
  </section>
</main>
<script src="js/form-validate.js"></script>
</body>
</html>
