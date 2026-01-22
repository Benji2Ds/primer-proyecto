<?php
include("conexion.php");
// No olvides que session_start() debe estar en conexion.php o aquí arriba si no está allá.
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
// --- CONFIGURACIÓN DE SEGURIDAD ---
$password_maestra = "admin123"; 

// --- LÓGICA PARA REINICIAR HISTORIAL (VACIAR GASTOS) ---
if (isset($_POST['confirmar_eliminacion'])) {
    $id_u = $_POST['id_usuario'];
    $pass = $_POST['password_admin'];

    if ($pass === $password_maestra) {
        try {
            $objPDO->beginTransaction();

            // 1. Borramos los detalles de sus pedidos (los productos)
            $sql1 = "DELETE FROM detalles_pedidos WHERE pedido_id IN (SELECT pedido_id FROM pedidos WHERE usuario_id = ?)";
            $objPDO->prepare($sql1)->execute([$id_u]);

            // 2. Borramos los pedidos como tal (donde está el monto total)
            $sql2 = "DELETE FROM pedidos WHERE usuario_id = ?";
            $objPDO->prepare($sql2)->execute([$id_u]);

            // NO BORRAMOS AL USUARIO. Así sus valores en el reporte volverán a ser 0.

            $objPDO->commit();
            echo "<script>alert('Historial de compras reiniciado. El usuario permanece en el sistema.'); window.location='reporte_clientes.php';</script>";
        } catch (Exception $e) {
            $objPDO->rollBack();
            echo "<script>alert('Error al limpiar historial: " . $e->getMessage() . "');</script>";
        }
    } else {
        echo "<script>alert('Contraseña incorrecta');</script>";
    }
}

// --- CONSULTA PARA EL REPORTE ---
$sql = "SELECT u.id, u.nombre, 
               COUNT(DISTINCT p.pedido_id) as num_pedidos, 
               SUM(dp.cantidad * dp.precio_unitario) as total_gastado,
               GROUP_CONCAT(DISTINCT pr.nombre_producto SEPARATOR ', ') as productos_comprados
        FROM usuarios u
        LEFT JOIN pedidos p ON u.id = p.usuario_id
        LEFT JOIN detalles_pedidos dp ON p.pedido_id = dp.pedido_id
        LEFT JOIN productos pr ON dp.producto_id = pr.id_producto
        GROUP BY u.id
        ORDER BY total_gastado DESC";

$consulta = $objPDO->prepare($sql);
$consulta->execute();
$reporte = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Control - Clientes</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f4f4; }
        nav { background: chocolate; padding: 15px; text-align: center; }
        nav a { color: white; margin: 0 15px; text-decoration: none; font-weight: bold; }
        
        .contenedor { max-width: 1100px; margin: 30px auto; background: white; padding: 25px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border: 2px solid chocolate; }
        h2 { color: chocolate; text-align: center; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; table-layout: fixed; }
        th { background: #5d2e0a; color: white; padding: 12px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #eee; vertical-align: middle; word-wrap: break-word; }
        
        /* Columnas */
        .col-nombre { width: 18%; }
        .col-pedidos { width: 10%; text-align: center; }
        .col-prod { width: 32%; font-size: 0.85em; color: #666; }
        .col-total { width: 15%; text-align: right; font-weight: bold; color: chocolate; }
        .col-accion { width: 25%; }

        .form-borrar { display: flex; gap: 5px; align-items: center; }
        .input-pass { padding: 6px; border: 1px solid #ccc; border-radius: 4px; width: 100px; font-size: 0.8em; }
        .btn-del { background: #e74c3c; color: white; border: none; padding: 7px 10px; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 0.8em; }
        .btn-del:hover { background: #c0392b; }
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
        <a href="lista_pedidos.php">📋 Historial de Pedidos</a>
        <a href="reporte_ventas.php">  💸Ventas totales</a>
        <a href="logout.php" style="background: rgba(0,0,0,0.2); padding: 5px 10px; border-radius: 5px;">🚪 Salir</a>
    </nav>

<div class="contenedor">
    <h2>📊 Gestión y Reporte de Clientes</h2>
    <table>
        <thead>
            <tr>
                <th class="col-nombre">Cliente</th>
                <th class="col-pedidos">Pedidos</th>
                <th class="col-prod">Productos</th>
                <th class="col-total">Total</th>
                <th class="col-accion">Acción Especial</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $cR = count($reporte);
            for($i=0; $i < $cR; $i++) {
                $r = $reporte[$i];
                ?>
                <tr>
                    <td class="col-nombre"><strong><?php echo $r['nombre']; ?></strong></td>
                    <td class="col-pedidos"><?php echo $r['num_pedidos']; ?></td>
                    <td class="col-prod"><?php echo $r['productos_comprados'] ? $r['productos_comprados'] : '---'; ?></td>
                    <td class="col-total">$<?php echo number_format($r['total_gastado'] ?? 0, 2, ',', '.'); ?></td>
                    <td class="col-accion">
                        <form method="POST" class="form-borrar" onsubmit="return confirm('¿Eliminar cliente y todo su historial de ventas?')">
                            <input type="hidden" name="id_usuario" value="<?php echo $r['id']; ?>">
                            <input type="password" name="password_admin" placeholder="Contraseña" class="input-pass" required>
                            <button type="submit" name="confirmar_eliminacion" class="btn-del">🗑️ Borrar</button>
                        </form>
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