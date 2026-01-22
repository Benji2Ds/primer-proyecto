<?php
include("conexion.php");
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
// 1. Filtros de tiempo y tipo de orden
$filtro = isset($_GET['periodo']) ? $_GET['periodo'] : 'semana';
$orden  = isset($_GET['orden']) ? $_GET['orden'] : 'DESC'; // Por defecto los MÁS vendidos (DESC)

// 2. Definir el intervalo SQL
switch ($filtro) {
    case 'mes':   $intervalo = "1 MONTH"; break;
    case 'año':   $intervalo = "1 YEAR"; break;
    case 'todos': $intervalo = "100 YEAR"; break;
    default:      $intervalo = "7 DAY"; break;
}

// 3. Consulta dual: Muestra volumen de ventas por producto
$sql = "SELECT p.nombre_producto, p.precio,
               IFNULL(SUM(dp.cantidad), 0) as total_unidades,
               IFNULL(SUM(dp.cantidad * dp.precio_unitario), 0) as recaudacion_total
        FROM productos p
        LEFT JOIN detalles_pedidos dp ON p.id_producto = dp.producto_id
        LEFT JOIN pedidos ped ON dp.pedido_id = ped.pedido_id
        WHERE (ped.fecha_pedido >= DATE_SUB(NOW(), INTERVAL $intervalo) OR ped.fecha_pedido IS NULL)
        GROUP BY p.id_producto
        ORDER BY total_unidades $orden";

$consulta = $objPDO->prepare($sql);
$consulta->execute();
$productos_repo = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estadísticas de Ventas</title>
    <style>
        body { font-family: Arial; margin: 0; background: #f4f4f4; }
        nav { background: chocolate; padding: 15px; text-align: center; }
        nav a { color: white; margin: 0 15px; text-decoration: none; font-weight: bold; }
        .contenedor { max-width: 900px; margin: 30px auto; background: white; padding: 25px; border-radius: 15px; border: 2px solid chocolate; }
        h2 { color: chocolate; text-align: center; margin-bottom: 10px; }
        
        .filtros-seccion { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; background: #fff8f0; padding: 15px; border-radius: 10px; }
        .filtros a { padding: 8px 12px; text-decoration: none; background: #ddd; color: #333; border-radius: 5px; margin: 0 2px; font-size: 0.85em; }
        .filtros a.activo { background: chocolate; color: white; }
        
        .toggle-orden { display: flex; gap: 10px; }
        .btn-orden { text-decoration: none; padding: 8px 15px; border-radius: 20px; font-size: 0.9em; font-weight: bold; border: 2px solid; }
        .btn-mas { border-color: #27ae60; color: #27ae60; }
        .btn-mas.activo { background: #27ae60; color: white; }
        .btn-menos { border-color: #e67e22; color: #e67e22; }
        .btn-menos.activo { background: #e67e22; color: white; }

        table { width: 100%; border-collapse: collapse; }
        th { background: #5d2e0a; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; }
        .monto { font-weight: bold; color: #2c3e50; }
    </style>
</head>
<body>

<nav>
    <a href="tienda.php">🛒 Ver Productos</a>
        <a href="agregar_producto.php">➕ Añadir Producto</a>
        <a href="usuarios.php">👥 Ver Usuarios</a>
        <a href="registrar_usuario.php">🆕 Nuevo Usuario</a>
        <a href="hacer_pedido.php">📦 Hacer Pedido</a>
        <a href="reporte_clientes.php">📊 Gastos Cliente</a>
        <a href="reporte_ventas.php"> 💸Ventas totales</a>
        <a href="logout.php" style="background: rgba(0,0,0,0.2); padding: 5px 10px; border-radius: 5px;">🚪 Salir</a>
    </nav>

<div class="contenedor">
    <h2>📊 Estadísticas de Movimiento de Productos</h2>

    <div class="filtros-seccion">
        <div class="filtros">
            <a href="?periodo=semana&orden=<?php echo $orden; ?>" class="<?php echo $filtro=='semana'?'activo':''; ?>">Semana</a>
            <a href="?periodo=mes&orden=<?php echo $orden; ?>" class="<?php echo $filtro=='mes'?'activo':''; ?>">Mes</a>
            <a href="?periodo=año&orden=<?php echo $orden; ?>" class="<?php echo $filtro=='año'?'activo':''; ?>">Año</a>
            <a href="?periodo=todos&orden=<?php echo $orden; ?>" class="<?php echo $filtro=='todos'?'activo':''; ?>">Histórico</a>
        </div>

        <div class="toggle-orden">
            <a href="?periodo=<?php echo $filtro; ?>&orden=DESC" class="btn-orden btn-mas <?php echo $orden=='DESC'?'activo':''; ?>">🔥 Más Vendidos</a>
            <a href="?periodo=<?php echo $filtro; ?>&orden=ASC" class="btn-orden btn-menos <?php echo $orden=='ASC'?'activo':''; ?>">❄️ Menos Vendidos</a>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th style="text-align: center;">Unidades Vendidas</th>
                <th style="text-align: right;">Dinero Recaudado</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $count = count($productos_repo);
            for($i=0; $i < $count; $i++) {
                $p = $productos_repo[$i];
                ?>
                <tr>
                    <td><strong><?php echo $p['nombre_producto']; ?></strong></td>
                    <td style="text-align: center;">
                        <span style="font-size: 1.1em;"><?php echo $p['total_unidades']; ?></span>
                    </td>
                    <td style="text-align: right;" class="monto">
                        $<?php echo number_format($p['recaudacion_total'], 2, ',', '.'); ?>
                    </td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>