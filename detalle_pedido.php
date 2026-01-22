<?php
include("conexion.php");

// 1. SEGURIDAD: Solo admin
if (!isset($_SESSION['admin_id'])) {
    header("Location: tienda.php");
    exit;
}

// 2. VALIDACIÓN: Verificar que recibimos un ID de pedido por la URL
if (!isset($_GET['id'])) {
    header("Location: lista_pedidos.php");
    exit;
}

$id_pedido = $_GET['id'];

// 3. CONSULTA: Traer los productos de este pedido específico
// Unimos 'detalles_pedidos' con 'productos' para sacar el nombre
$sql = "SELECT dp.*, p.nombre_producto 
        FROM detalles_pedidos dp
        INNER JOIN productos p ON dp.producto_id = p.id_producto
        WHERE dp.pedido_id = ?";

$consulta = $objPDO->prepare($sql);
$consulta->execute([$id_pedido]);
$detalles = $consulta->fetchAll(PDO::FETCH_ASSOC);

// También traemos info general del pedido (cliente y fecha)
$sql_info = "SELECT p.*, u.nombre 
             FROM pedidos p 
             INNER JOIN usuarios u ON p.usuario_id = u.id 
             WHERE p.pedido_id = ?";
$consulta_info = $objPDO->prepare($sql_info);
$consulta_info->execute([$id_pedido]);
$info_pedido = $consulta_info->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del Pedido #<?php echo $id_pedido; ?></title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 20px; }
        .contenedor-detalle { max-width: 700px; margin: auto; background: white; padding: 25px; border-radius: 10px; border: 2px solid chocolate; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .header-detalle { border-bottom: 2px solid #eee; margin-bottom: 20px; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f9f9f9; text-align: left; padding: 10px; border-bottom: 2px solid chocolate; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        .total-row { font-size: 1.2em; font-weight: bold; color: chocolate; }
        .btn-volver { display: inline-block; margin-top: 20px; color: chocolate; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>

<div class="contenedor-detalle">
    <div class="header-detalle">
        <h2 style="color: chocolate; margin: 0;">Pedido #<?php echo $id_pedido; ?></h2>
        <p><strong>Cliente:</strong> <?php echo $info_pedido['nombre']; ?></p>
        <p><strong>Fecha:</strong> <?php echo date("d/m/Y H:i", strtotime($info_pedido['fecha_pedido'])); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cant.</th>
                <th>Precio Unit.</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $totalCalculado = 0;
            $cantidadItems = count($detalles);
            for($i=0; $i < $cantidadItems; $i++) {
                $d = $detalles[$i];
                $subtotal = $d['cantidad'] * $d['precio_unitario'];
                $totalCalculado += $subtotal;
            ?>
            <tr>
                <td><?php echo $d['nombre_producto']; ?></td>
                <td><?php echo $d['cantidad']; ?></td>
                <td>$<?php echo number_format($d['precio_unitario'], 2, ',', '.'); ?></td>
                <td>$<?php echo number_format($subtotal, 2, ',', '.'); ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <p class="total-row" style="text-align: right; margin-top: 20px;">
        TOTAL DE LA VENTA: $<?php echo number_format($info_pedido['monto'], 2, ',', '.'); ?>
    </p>

    <a href="lista_pedidos.php" class="btn-volver">← Volver al Historial</a>
</div>

</body>
</html>