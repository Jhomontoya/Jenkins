<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Entorno PHP con Docker</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; margin-top: 50px; }
        h1 { color: #0078D4; }
        .info { background: #f0f0f0; padding: 20px; margin: 20px auto; width: 60%; border-radius: 8px; }
    </style>
</head>
<body>
    <h1>¡Hola desde el contenedor PHP!</h1>
    <div class="info">
        <p><strong>Proyecto:</strong> Entorno Docker para Jenkins</p>
        <p><strong>Fecha:</strong> <?php echo date('d/m/Y H:i:s'); ?></p>
        <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
    </div>
</body>
</html>
