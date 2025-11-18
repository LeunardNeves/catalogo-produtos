<?php
session_start();
include('db/conexao.php');
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
if(!isset($_GET['id'])){ header('Location: admin.php'); exit; }
$id = intval($_GET['id']);

// remove imagem do servidor
$stmt = $conexao->prepare('SELECT imagem FROM produtos WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
if($row = $res->fetch_assoc()){
  if($row['imagem']){
    $path = __DIR__ . '/uploads/' . $row['imagem'];
    if(file_exists($path)) unlink($path);
  }
}
$stmt->close();

$stmt2 = $conexao->prepare('DELETE FROM produtos WHERE id = ?');
$stmt2->bind_param('i', $id);
$stmt2->execute();
$stmt2->close();

header('Location: admin.php');
exit;
?>