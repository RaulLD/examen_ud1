<?php
global $conceptos;
require_once "datos.php";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Albarán</title>
    <style>
        table {
            text-align: center;
            margin: 20px 0;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
        }

    </style>
</head>
<body>
<table border="1">
    <tr>
        <th>Uds</th>
        <th>Referencia</th>
        <th>Concepto</th>
        <th>Precio ud.</th>
        <th>Subtotal</th>
    </tr>
    <?php
    foreach ($conceptos as $concepto) {
        echo "<tr>";
        echo "<td>" . $concepto["unidades"] . "</td>";
        echo "<td>" . $concepto['referencia'] . "</td>";
        echo "<td>" . $concepto['concepto'] . "</td>";
        echo "<td>" . number_format($concepto['precio_unidad'], 2) . " €" . "</td>";
        $subTotal = $concepto['precio_unidad'] * $concepto['unidades'];
        echo "<td>" . number_format($subTotal, 2) . " €" . "</td>";
        echo "</tr>";
        $totalBruto += $subTotal;
        $totalUnidades += $concepto['unidades'];
    }

    if ($totalBruto > 3000) {
        $descuento = $totalBruto * 0.2;
        $mensajeDes = "20";
    }elseif ($totalBruto >= 2000 && $totalBruto < 3000) {
        $descuento = $totalBruto * 0.1;
        $mensajeDes = "20";
    }
    $iva = ($totalBruto - $descuento) * 0.21;
    $totalNeto = $totalBruto - $descuento + $iva;
    echo "<tr>";
    echo "<td>" . $totalUnidades . "</td>";
    echo "<td colspan='3' style='text-align: right'>" . "Bruto:" . "</td>";
    echo "<td>" . number_format($totalBruto, 2) . " €" . "</td>";
    echo "</tr>";
    echo "<tr>";
    echo "<td colspan='4' style='text-align: right'>" . "Descuento ( $mensajeDes % ):" . "</td>";
    echo "<td>" . number_format($descuento, 2) . " €" . "</td>";
    echo "</tr>";
    echo "<tr>";
    echo "<td colspan='4' style='text-align: right'>" . "IVA:" . "</td>";
    echo "<td>" . number_format($iva, 2) . " €" . "</td>";
    echo "</tr>";
    echo "<tr>";
    echo "<td colspan='4' style='text-align: right'>" . "Total:" . "</td>";
    echo "<td>" . number_format($totalNeto, 2) . " €" . "</td>";
    echo "</tr>";
    ?>
</table>

</body>
</html>
