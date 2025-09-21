<?php
session_start();

if (!isset($_SESSION['ingresos_gastos'])) {
    $_SESSION['ingresos_gastos'] = [];
}
if (!isset($_SESSION['ahorro'])) {
    $_SESSION['ahorro'] = 0;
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

// Preparar datos para gráfico
$gastos_por_categoria = [];
foreach ($data_por_categoria as $categoria => $data) {
    if ($data['gastos'] > 0) {
        $gastos_por_categoria[$categoria] = $data['gastos'];
    }
}

// Análisis
$mensaje_analisis = '';
if ($total_ingresos > 0) {
    $porcentaje_gastos = ($total_gastos / $total_ingresos) * 100;
    if ($porcentaje_gastos > 70) {
        $mensaje_analisis = "Alerta: Tus gastos representan el " . number_format($porcentaje_gastos, 1) . "% de tus ingresos. Considera reducir gastos para mejorar tu ahorro.";
    } elseif ($porcentaje_gastos > 50) {
        $mensaje_analisis = "Advertencia: Tus gastos son el " . number_format($porcentaje_gastos, 1) . "% de tus ingresos. Mantén un equilibrio.";
    } else {
        $mensaje_analisis = "Buen trabajo: Tus gastos son solo el " . number_format($porcentaje_gastos, 1) . "% de tus ingresos.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Análisis - FinanzaColaborativa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f7fa; }
        .container { max-width: 1200px; margin: 0 auto; }
        h1, h2 { color: #2c3e50; }
        .chart-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px;height: 500px;width: 500px; }
        .analisis { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .alert { color: #e74c3c; font-weight: bold; }
        .warning { color: #f39c12; font-weight: bold; }
        .success { color: #27ae60; font-weight: bold; }
        .btn { display: inline-block; padding: 10px 15px; background-color: #3498db; color: white; text-decoration: none; border-radius: 4px; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container">
        <h1>Análisis Financiero</h1>

        <h2>Gráfico de Gastos por Categoría</h2>
        <div class="chart-container">
            <canvas id="gastosChart" style="width: 200px; height: 200px;"></canvas>
        </div>

        <h2>Análisis de Gastos vs Ingresos</h2>
        <div class="analisis">
            <p><strong>Total Ingresos:</strong> $<?php echo number_format($total_ingresos, 2); ?></p>
            <p><strong>Total Gastos:</strong> $<?php echo number_format($total_gastos, 2); ?></p>
            <p><strong>Ahorro:</strong> $<?php echo number_format($ahorro, 2); ?></p>
            <p><strong>Balance Neto:</strong> $<?php echo number_format($balance, 2); ?></p>
            <?php if ($mensaje_analisis): ?>
                <p class="<?php echo strpos($mensaje_analisis, 'Alerta') !== false ? 'alert' : (strpos($mensaje_analisis, 'Advertencia') !== false ? 'warning' : 'success'); ?>">
                    <?php echo $mensaje_analisis; ?>
                </p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('gastosChart').getContext('2d');
        const gastosData = <?php echo json_encode(array_values($gastos_por_categoria)); ?>;
        const categorias = <?php echo json_encode(array_keys($gastos_por_categoria)); ?>;

        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: categorias,
                datasets: [{
                    data: gastosData,
                    backgroundColor: [
                        '#ff6384',
                        '#36a2eb',
                        '#cc65fe',
                        '#ffce56',
                        '#ff9f40',
                        '#4bc0c0'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Distribución de Gastos por Categoría'
                    }
                }
            }
        });
    </script>
</body>
</html>