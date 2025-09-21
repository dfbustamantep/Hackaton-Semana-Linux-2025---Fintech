<?php
session_start();

// Inicializar arrays si no existen
if (!isset($_SESSION['ingresos_gastos'])) {
    $_SESSION['ingresos_gastos'] = [];
}
if (!isset($_SESSION['categorias'])) {
    $_SESSION['categorias'] = ['Comida', 'Transporte', 'Ocio'];
}
if (!isset($_SESSION['meta_ahorro'])) {
    $_SESSION['meta_ahorro'] = 0;
}

// Procesar formulario de ingresos/gastos
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar_registro'])) {
    $tipo = $_POST['tipo'];
    $monto = floatval($_POST['monto']);
    $categoria = $_POST['categoria'];
    $descripcion = $_POST['descripcion'];

    if ($tipo == 'meta') {
        $_SESSION['meta_ahorro'] = $monto;
    } else {
        // Agregar categoría si no existe
        if (!in_array($categoria, $_SESSION['categorias'])) {
            $_SESSION['categorias'][] = $categoria;
        }

        $_SESSION['ingresos_gastos'][] = [
            'tipo' => $tipo,
            'monto' => $monto,
            'categoria' => $categoria,
            'descripcion' => $descripcion,
            'fecha' => date('Y-m-d H:i:s')
        ];
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Ingresos y Gastos</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f7fa; }
        .container { max-width: 1200px; margin: 0 auto; }
        form { margin-bottom: 20px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        input, select, textarea { margin: 5px; padding: 8px; width: 100%; box-sizing: border-box; }
        button { padding: 10px 15px; background-color: #4CAF50; color: white; border: none; cursor: pointer; }
        button:hover { background-color: #45a049; }
        .registro { border: 1px solid #ddd; padding: 10px; margin: 10px 0; background: white; border-radius: 4px; }
        .ingreso { background-color: #d4edda; }
        .gasto { background-color: #f8d7da; }
        .btn { display: inline-block; padding: 10px 15px; background-color: #3498db; color: white; text-decoration: none; border-radius: 4px; }
        .btn:hover { background-color: #2980b9; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@4/dist/tesseract.min.js"></script>
    
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container">
        <h1>Registro de Ingresos y Gastos</h1>

        <!-- Formulario para agregar ingresos/gastos -->
    <h2>Agregar Registro</h2>
    <form method="POST">
        <label>Tipo:</label>
        <select name="tipo" required>
            <option value="ingreso">Ingreso</option>
            <option value="gasto">Gasto</option>
            <option value="meta">Meta de Ahorro</option>
        </select><br>
        <label>Monto:</label>
        <input type="number" name="monto" step="0.01" required><br>
        <label>Categoría:</label>
        <input type="text" name="categoria" required><br>
        <label>Descripción:</label>
        <textarea name="descripcion"></textarea><br>
        <button type="submit" name="agregar_registro">Agregar Registro</button>
    </form>


    <!-- Subir imagen de factura -->
    <!-- <h2>Agregar Factura (OCR)</h2>
    <input type="file" id="imagenFactura" accept="image/*">
    <button onclick="procesarOCR()">Procesar OCR</button>
    <div id="resultadoOCR"></div> -->

    <!-- Mostrar registros -->
    <h2>Registros</h2>
    <?php foreach ($_SESSION['ingresos_gastos'] as $registro): ?>
        <div class="registro <?php echo $registro['tipo']; ?>">
            <strong><?php echo ucfirst($registro['tipo']); ?>:</strong> $<?php echo number_format($registro['monto'], 2); ?><br>
            <strong>Categoría:</strong> <?php echo $registro['categoria']; ?><br>
            <strong>Descripción:</strong> <?php echo $registro['descripcion']; ?><br>
            <strong>Fecha:</strong> <?php echo $registro['fecha']; ?>
        </div>
    <?php endforeach; ?>
    </div>

    <script>
        async function procesarOCR() {
            const fileInput = document.getElementById('imagenFactura');
            const resultadoDiv = document.getElementById('resultadoOCR');

            if (fileInput.files.length === 0) {
                resultadoDiv.innerHTML = 'Por favor, selecciona una imagen.';
                return;
            }

            const file = fileInput.files[0];
            resultadoDiv.innerHTML = 'Procesando...';

            try {
                const { data: { text } } = await Tesseract.recognize(file, 'spa');
                resultadoDiv.innerHTML = '<pre>' + text + '</pre>';
                // Aquí podrías extraer monto y descripción automáticamente
            } catch (error) {
                resultadoDiv.innerHTML = 'Error al procesar la imagen: ' + error.message;
            }
        }
    </script>
</body>
</html>