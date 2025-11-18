<?php
session_start();
include('db/conexao.php');

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['user'] ?? '';
    $pass = $_POST['pass'] ?? '';

    // Agora usamos os nomes corretos: usuario e senha
    $stmt = $conexao->prepare('SELECT id, usuario, senha FROM usuarios WHERE usuario = ?');
    if (!$stmt) {
        die("Erro na consulta: " . $conexao->error);
    }

    $stmt->bind_param('s', $user);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res && $res->num_rows === 1) {
        $u = $res->fetch_assoc();

        if (password_verify($pass, $u['senha'])) {
            $_SESSION['user'] = $u['usuario'];
            $_SESSION['user_id'] = $u['id'];
            header('Location: admin.php');
            exit;
        } else {
            $msg = '❌ Usuário ou senha incorretos.';
        }
    } else {
        $msg = '❌ Usuário ou senha incorretos.';
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login - Catálogo</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<main class="container">
  <section class="card narrow">
    <h2>Entrar</h2>
    <?php if($msg): ?><p class="erro"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
    <form id="loginForm" method="POST" novalidate>
      <label>Usuário
        <input type="text" name="user" required>
      </label>
      <label>Senha
        <input type="password" name="pass" required>
      </label>
      <div class="actions">
        <button class="btn primary" type="submit">Entrar</button>
        <a href="index.php" class="btn">Voltar</a>
      </div>
    </form>
  </section>
</main>
</body>
</html>


