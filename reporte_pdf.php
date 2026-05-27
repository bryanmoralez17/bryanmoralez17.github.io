<?php
// 1. Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "inmobiliario");
$conexion->set_charset("utf8");

if ($conexion->connect_error) {
    die("Error de conexión a la base de datos.");
}

// 2. Obtener los clientes registrados
$resultado = $conexion->query("SELECT * FROM clientes ORDER BY fecha_registro DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Clientes - InmoCapital</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; padding: 30px; color: #333; background-color: #fff; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 3px solid #1a5276; padding-bottom: 15px; }
        .header h1 { color: #1a5276; margin: 0; font-size: 28px; }
        .header p { color: #555; margin: 5px 0 0 0; font-size: 14px; }
        .meta-info { display: flex; justify-content: space-between; margin-bottom: 20px; font-size: 12px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 12px 10px; text-align: left; font-size: 12px; }
        th { background-color: #1a5276; color: white; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }
        tr:nth-child(even) { background-color: #f8fafc; }
        
        /* Estilo del aviso flotante de impresión */
        .print-actions { text-align: center; margin-bottom: 25px; }
        .btn-print { background: #c0392b; color: white; border: none; padding: 12px 24px; font-weight: bold; font-size: 14px; cursor: pointer; border-radius: 4px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: background 0.2s; }
        .btn-print:hover { background: #96281b; }
        
        /* Ocultar botones y cosas innecesarias al generar el PDF */
        @media print { 
            .print-actions { display: none; } 
            body { padding: 0; }
        }
    </style>
</head>
<body>

    <div class="print-actions">
        <button class="btn-print" onclick="window.print()">📥 Generar / Guardar PDF</button>
    </div>

    <div class="header">
        <h1>🏠 InmoCapital — Bienes Raíces</h1>
        <p>Reporte Oficial de Clientes Registrados</p>
    </div>

    <div class="meta-info">
        <div><strong>Generado por:</strong> Sistema Administrativo InmoCapital</div>
        <div><strong>Fecha del Reporte:</strong> <?php echo date("d/m/Y H:i"); ?></div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">ID</th>
                <th style="width: 25%;">Nombre Completo</th>
                <th style="width: 15%;">Teléfono / WhatsApp</th>
                <th style="width: 20%;">Correo Electrónico</th>
                <th style="width: 20%;">Mensaje o Interés</th>
                <th style="width: 15%;">Fecha de Registro</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($resultado && $resultado->num_rows > 0): ?>
                <?php while($row = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><strong><?php echo $row['id_cliente']; ?></strong></td>
                    <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                    <td><?php echo htmlspecialchars($row['telefono']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo htmlspecialchars($row['mensaje']); ?></td>
                    <td><?php echo $row['fecha_registro']; ?></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #777; padding: 20px;">No hay clientes registrados en la base de datos actualmente.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>