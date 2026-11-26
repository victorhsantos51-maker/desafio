<?php
$linhas = file("orçamento.txt", FILE_IGNORE_NEW_LINES);
?>

<table border="1">
    <tr>
        <th>Saldo</th>
        <th>Nome Produto 1</th>
        <th>Preço Produto 1</th>
        <th>Nome Produto 2</th>
        <th>Preço Produto 2</th>
        <th>resultado</th>
    </tr>
    <?php
    $resultado = 0;

    foreach ($linhas as $linha) {
        $partes = explode(" | ", $linha);
        if ($partes[2] + $partes[3] >= $partes[0]) {
            


     ?>
    <tr>
            <td><?= $partes[0] ?></td>
            <td><?= $partes[1] ?></td>
            <td><?= $partes[2] ?></td>
            <td><?= $partes[3] ?></td>
            <td><?= $partes[4] ?></td>
            <td><?= $resultado ?></td>
        <?php } ?>