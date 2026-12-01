<?php
$nome = $_POST ['nome'];
$saldo = $_POST ['saldo'];
$gasto = $_POST ['gasto'];
$reserva = $_POST ['reserva'];


$linha = $nome . " | " . $saldo . " | " . $gasto . " | " . $reserva . PHP_EOL;

file_put_contents('orçamento.txt', $linha, FILE_APPEND);
$restante = $saldo - $gasto;

?>

<?php
$linhas = file("orçamento.txt", FILE_IGNORE_NEW_LINES);
?>

<table border="1">
    <tr>
        <th>Nome</th>
        <th>Saldo</th>
        <th>Gasto</th>
        <th>Reserva</th>
        <th>Situação</th>
    </tr>
    <?php

    foreach ($linhas as $linha) {
        $situacao = null;
        $partes = explode(" | ", $linha);

        $situacao = $partes[1] - $partes[2] - $partes[3];

        if ($situacao <= 0) {
            $situacao = "Insuficiente";
            $cor = "#ff0000";

        } elseif ($situacao <= 2000) {
            $situacao = "Dívida Futura";
            $cor = "#ffff00";

        } else {
            $situacao = "Suficiente";
            $cor = "#00ff00";

        }


        ?>
        <tr>
            <td><?= $partes[0] ?></td>
            <td><?= $partes[1] ?></td>
            <td><?= $partes[2] ?></td>
            <td><?= $partes[3] ?></td>
            <td style="color:<?= $cor ?>" ;><?= $situacao ?></td>
        <?php } ?>