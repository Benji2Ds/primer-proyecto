<?php
include("conexion.php");

// SEGURIDAD: Si no existe la sesión de admin, lo mandamos a la tienda
if (!isset($_SESSION['admin_id'])) {
    header("Location: tienda.php");
    exit; // Detenemos la ejecución del resto de la página
}

// Consulta de pedidos (Tu código que ya teníamos)
$sql = "SELECT p.pedido_id, p.monto, p.fecha_pedido, u.nombre 
        FROM pedidos p 
        INNER JOIN usuarios u ON p.usuario_id = u.id 
        ORDER BY p.fecha_pedido DESC";

$consulta = $objPDO->prepare($sql);
$consulta->execute();
$pedidos = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Pedidos - Solo Admin</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        nav { background: chocolate; padding: 15px; text-align: center; margin-bottom: 20px; border-radius: 8px; }
        nav a { color: white; margin: 0 10px; text-decoration: none; font-weight: bold; }
        .tabla-pedidos { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        th { background: chocolate; color: white; padding: 15px; }
        td { padding: 12px; border-bottom: 1px solid #eee; text-align: center; }
        .btn-detalle { background: #2980b9; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>

<nav>
    <a href="tienda.php">🏠 Volver a la Tienda</a>
    <a href="reporte_ventas.php">💸 Ventas Totales</a>
    <a href="reporte_clientes.php">📊 Gastos Cliente</a>
</nav>

<h2 style="text-align: center; color: #5d2e0a;">📋 Historial de Pedidos (Vista Administrador)</h2>

<table class="tabla-pedidos">
    <thead>
        <tr>
            <th>ID Pedido</th>
            <th>Fecha</th>
            <th>Cliente</th>
            <th>Monto</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $totalP = count($pedidos);
        for($i=0; $i < $totalP; $i++) {
            $p = $pedidos[$i];
        ?>
        <tr>
            <td>#<?php echo $p['pedido_id']; ?></td>
            <td><?php echo date("d/m/Y H:i", strtotime($p['fecha_pedido'])); ?></td>
            <td><?php echo $p['nombre']; ?></td>
            <td><strong>$<?php echo number_format($p['monto'], 2, ',', '.'); ?></strong></td>
            <td>
                <a href="detalle_pedido.php?id=<?php echo $p['pedido_id']; ?>" class="btn-detalle">🔍 Ver Detalle</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

</body>
</html>