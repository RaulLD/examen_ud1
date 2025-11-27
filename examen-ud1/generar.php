<?php
session_start();
//session_destroy();
global $conceptos;
require_once "datos.php";
if (!isset($_SESSION["ud1_11"])) {
    $albaran = [];
}else{
    $albaran = $_SESSION["ud1_11"];
}
?>
<!DOCTYPE html>
<html>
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
<?php
$mensaje = "";
if (isset($_POST["borrar"])) {
    session_destroy();
    header("Location: " . strtok($_SERVER["REQUEST_URI"], "?"));
    exit();
}

if (isset($_POST["añadir"])){
    $albaran[] = ['ref' => $_POST["ref"], 'concep' => $_POST["concep"], 'unid' => (int)$_POST["unid"], 'pUni' => (float)$_POST["pUni"]];
}

if (isset($_POST["menos"])) {
    $referencia = $_POST["idRef"];
    foreach ($albaran as &$item) {
        if ($item["ref"] === $referencia && $item["unid"] > 1) {
            $item["cantidad"]--;
            break;
        }
    }
    unset($item);
}
?>

<table border="1">
    <tr>
        <th>Uds</th>
        <th>Referencia</th>
        <th>Concepto</th>
        <th>Precio ud.</th>
        <th>Subtotal</th>
        <th></th>
    </tr>

    <?php
    foreach ($albaran as $key => $prod) {
        echo "<tr>";
        echo "<td> <form method='post'>
                    <button type='submit' name='menos'>-</button>
                    " . $prod["unid"] . "
                    <button type='submit' name='mas'>+</button>
                </form></td>";
        echo "<td>" . $prod['ref'] . "</td>";
        echo "<td>" . $prod['concep'] . "</td>";
        echo "<td>" . number_format($prod['pUni'], 2) . " €" . "</td>";
        $subTotal = $prod['pUni'] * $prod['unid'];
        echo "<td>" . number_format($subTotal, 2) . " €" . "</td>";
        echo "<td><form method='post'><a href=''><button type='submit' name='eliminar'>Eliminar</button></a></form></td>";
        echo "</tr>";
        $totalBruto += $subTotal;
        $totalUnidades += $prod['unid'];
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
<p>
    <?php echo $mensaje; ?>
</p>
<p>
    Referencia: <input type="text" name="ref" min="1">
    Concepto: <input type="text" name="concep" min="1">
</p>
<p>
    Unidades: <input type="number" name="unid" min="1">
    Precio Unidad: <input type="number" name="pUni" min="0">
</p>
<p>
    <form method="post">
        <button type="submit" name="añadir">Nuevo concepto</button>
        <button type="submit" name="borrar">Limpiar albarán</button>
    </form>
</p>

</body>
</html>
<?php
$_SESSION["ud1_11"] = $albaran;
?>
