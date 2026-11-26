<?php
$saldo = $_POST ['saldo'];
$nome = $_POST ['nome'];
$preco = $_POST ['preco'];
$nome2 = $_POST ['nome2'];
$preco2 = $_POST ['preco2'];

$linha = $saldo . " | " . $nome . " | " . $preco . " | " . $nome2 . " | " . $preco2 . PHP_EOL;

file_put_contents('orçamento.txt', $linha, FILE_APPEND);

header('location: tabela.php');
exit;
?>