<?php
session_start();

if (!isset($_SESSION['ingresos_gastos'])) {
    $_SESSION['ingresos_gastos'] = [];
}
if (!isset($_SESSION['ahorro'])) {
    $_SESSION['ahorro'] = 0;
}
if (!isset($_SESSION['meta_ahorro'])) {
    $_SESSION['meta_ahorro'] = 0;
}

// Procesar formulario de ahorro
$mensaje_ahorro = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['guardar_ahorro'])) {
    $ahorro_agregar = floatval($_POST['ahorro']);
    if ($ahorro_agregar > $balance) {
        $mensaje_ahorro = 'No puedes agregar más ahorro que el balance disponible ($' . number_format($balance, 2) . ').';
    } else {
        $_SESSION['ahorro'] += $ahorro_agregar;
    }
}

// Procesar retiro de ahorro
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['retirar'])) {
    $retirar = floatval($_POST['retirar_ahorro']);
    if ($retirar <= $_SESSION['ahorro']) {
        $_SESSION['ahorro'] -= $retirar;
    }
}

// Calcular totales
$total_ingresos = 0;
$total_gastos = 0;
$data_por_categoria = [];

foreach ($_SESSION['ingresos_gastos'] as $registro) {
    if ($registro['tipo'] == 'ingreso') {
        $total_ingresos += $registro['monto'];
    } else {
        $total_gastos += $registro['monto'];
    }

    $categoria = $registro['categoria'];
    if (!isset($data_por_categoria[$categoria])) {
        $data_por_categoria[$categoria] = ['ingresos' => 0, 'gastos' => 0];
    }
    if ($registro['tipo'] == 'ingreso') {
        $data_por_categoria[$categoria]['ingresos'] += $registro['monto'];
    } else {
        $data_por_categoria[$categoria]['gastos'] += $registro['monto'];
    }
}

$ahorro = $_SESSION['ahorro'];
$balance = $total_ingresos - $total_gastos - $ahorro;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presupuesto - FinanzaColaborativa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f7fa; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1, h2 { color: #2c3e50; }
        .summary { display: flex; justify-content: space-around; margin-bottom: 20px; }
        .summary div { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); text-align: center; }
        .summary .ingresos { border-left: 5px solid #27ae60; }
        .summary .gastos { border-left: 5px solid #e74c3c; }
        .summary .ahorro { border-left: 5px solid #f39c12; }
        .summary .balance { border-left: 5px solid #3498db; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #f8f9fa; }
        .registro { border: 1px solid #ddd; padding: 10px; margin: 10px 0; background: white; border-radius: 4px; }
        .ingreso { border-left: 5px solid #27ae60; }
        .gasto { border-left: 5px solid #e74c3c; }
        .btn { display: inline-block; padding: 10px 15px; background-color: #3498db; color: white; text-decoration: none; border-radius: 4px; }
        .btn:hover { background-color: #2980b9; }
    </style>

</head>
<body>
        <header>
<?php include_once('./navbar.php')?>
    </header>
    <div class="container">
        <h1>Presupuesto</h1>

        <h2>Resumen General</h2>
        <div class="summary">
            <div class="ingresos">
                <h3>Total Ingresos</h3>
                <p>$<?php echo number_format($total_ingresos, 2); ?></p>
            </div>
            <div class="gastos">
                <h3>Total Gastos</h3>
                <p>$<?php echo number_format($total_gastos, 2); ?></p>
            </div>
            <div class="ahorro">
                <h3>Ahorro</h3>
                <p>Actual: $<?php echo number_format($ahorro, 2); ?></p>
                <p>Meta: $<?php echo number_format($_SESSION['meta_ahorro'], 2); ?></p>
                <p>Falta: $<?php echo number_format(max(0, $_SESSION['meta_ahorro'] - $ahorro), 2); ?></p>
            </div>
            <div class="balance">
                <h3>Balance Neto</h3>
                <p>$<?php echo number_format($balance, 2); ?></p>
            </div>
        </div>

        <h2>Agregar Ahorro</h2>
        <form method="POST" style="margin-bottom: 20px;">
            <label>Cantidad a Agregar al Ahorro:</label>
            <input type="number" name="ahorro" step="0.01" value="" max="<?php echo max(0, $balance); ?>" required>
            <button type="submit" name="guardar_ahorro" style="padding: 10px 15px; background-color: #f39c12; color: white; border: none; cursor: pointer;">Agregar Ahorro</button>
        </form>
        <?php if ($mensaje_ahorro) echo "<p style='color: red;'>$mensaje_ahorro</p>"; ?>

        <h2>Retirar Ahorro</h2>
        <form method="POST" style="margin-bottom: 20px;">
            <label>Cantidad a Retirar del Ahorro:</label>
            <input type="number" name="retirar_ahorro" step="0.01" required>
            <button type="submit" name="retirar" style="padding: 10px 15px; background-color: #e74c3c; color: white; border: none; cursor: pointer;">Retirar Ahorro</button>
        </form>

        <h2>Resumen de Ingresos por Categoría</h2>
        <table>
            <thead>
                <tr>
                    <th>Categoría</th>
                    <th>Ingresos</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data_por_categoria as $categoria => $data): ?>
                    <?php if ($data['ingresos'] > 0): ?>
                        <tr>
                            <td><?php echo $categoria; ?></td>
                            <td>$<?php echo number_format($data['ingresos'], 2); ?></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>Resumen de Gastos por Categoría</h2>
        <table>
            <thead>
                <tr>
                    <th>Categoría</th>
                    <th>Gastos</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data_por_categoria as $categoria => $data): ?>
                    <?php if ($data['gastos'] > 0): ?>
                        <tr>
                            <td><?php echo $categoria; ?></td>
                            <td>$<?php echo number_format($data['gastos'], 2); ?></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2>Ingresos</h2>
        <?php
        $hay_ingresos = false;
        foreach ($_SESSION['ingresos_gastos'] as $registro) {
            if ($registro['tipo'] == 'ingreso') {
                $hay_ingresos = true;
                ?>
                <div class="registro ingreso">
                    <strong>Ingreso:</strong> $<?php echo number_format($registro['monto'], 2); ?><br>
                    <strong>Categoría:</strong> <?php echo $registro['categoria']; ?><br>
                    <strong>Descripción:</strong> <?php echo $registro['descripcion']; ?><br>
                    <strong>Fecha:</strong> <?php echo $registro['fecha']; ?>
                </div>
                <?php
            }
        }
        if (!$hay_ingresos) {
            echo '<p>No hay ingresos registrados.</p>';
        }
        ?>

        <h2>Gastos</h2>
        <?php
        $hay_gastos = false;
        foreach ($_SESSION['ingresos_gastos'] as $registro) {
            if ($registro['tipo'] == 'gasto') {
                $hay_gastos = true;
                ?>
                <div class="registro gasto">
                    <strong>Gasto:</strong> $<?php echo number_format($registro['monto'], 2); ?><br>
                    <strong>Categoría:</strong> <?php echo $registro['categoria']; ?><br>
                    <strong>Descripción:</strong> <?php echo $registro['descripcion']; ?><br>
                    <strong>Fecha:</strong> <?php echo $registro['fecha']; ?>
                </div>
                <?php
            }
        }
        if (!$hay_gastos) {
            echo '<p>No hay gastos registrados.</p>';
        }
        ?>
    </div>
</body>
</html>