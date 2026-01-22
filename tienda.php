<?php
include("conexion.php"); 

// --- LÓGICA DEL CARRITO ---
if (isset($_POST['btn_añadir'])) {
    $id = $_POST['id_prod'];
    $nom = $_POST['nombre_prod'];
    $pre = $_POST['precio_prod'];
    $cant = $_POST['cantidad_a_comprar'];

    if (!isset($_SESSION['carrito'])) { $_SESSION['carrito'] = array(); }

    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]['cantidad'] += $cant;
    } else {
        $_SESSION['carrito'][$id] = ['nombre' => $nom, 'precio' => $pre, 'cantidad' => $cant];
    }
    echo "<script>alert('¡Agregado: $nom!');</script>";
}

// Consulta de productos
$sql = "SELECT p.*, (SELECT COUNT(*) FROM detalles_pedidos dp WHERE dp.producto_id = p.id_producto) as total_pedidos FROM productos p";
$consulta = $objPDO->prepare($sql);
$consulta->execute();
$productos = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda de Aseo</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f4f4; }
        nav { background: chocolate; padding: 15px; text-align: center; }
        nav a { color: white; margin: 0 10px; text-decoration: none; font-weight: bold; }
        .contenedor { display: flex; gap: 20px; flex-wrap: wrap; justify-content: center; padding: 20px; }
        .producto-card { border: 2px solid chocolate; border-radius: 10px; padding: 15px; width: 230px; text-align: center; background: #fff8f0; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .producto-card h3 { color: #5d2e0a; margin-bottom: 5px; }
        .stock-info { color: #666; font-size: 0.9em; margin-bottom: 10px; }
        .btn-comprar { background: chocolate; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; border-radius: 5px; font-weight: bold; }
        .admin-links { margin-top: 15px; border-top: 1px solid #e0d0c0; padding-top: 10px; display: flex; justify-content: space-around; }
        .link-edit { color: #2980b9; text-decoration: none; font-weight: bold; font-size: 0.9em; }
        .link-del { color: #c0392b; text-decoration: none; font-weight: bold; font-size: 0.9em; }
    </style>
</head>
<body>

<nav>
    <a href="tienda.php">🛒 Ver Productos</a>
    <a href="hacer_pedido.php">📦 Mi Pedido (<?php echo isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0; ?>)</a>
    
    <?php if (isset($_SESSION['admin_id'])): ?>
        <a href="agregar_producto.php">➕ Añadir Producto</a>
        <a href="usuarios.php">👥 Ver Usuarios</a>
        <a href="registrar_usuario.php">🆕 Nuevo Usuario</a>
        <a href="lista_pedidos.php">📋 Historial Pedidos</a> <a href="reporte_clientes.php">📊 Gastos Cliente</a>
        <a href="reporte_ventas.php">💸 Ventas totales</a>
        <a href="logout.php" style="background: rgba(0,0,0,0.2); padding: 5px; border-radius: 5px;">🚪 Salir</a>
    <?php else: ?>
        <a href="login.php" style="opacity: 0.7; font-size: 0.8em;">🔑 Admin</a>
    <?php endif; ?>
</nav>
<div class="contenedor">
    <?php
    $totalP = count($productos);
    // Usamos el ciclo for como me indicaste originalmente
    for ($i = 0; $i < $totalP; $i++) {
        $p = $productos[$i];
    ?>
        <div class="producto-card">
            <h3><?php echo $p['nombre_producto']; ?></h3>
            
            <p>Precio: <strong>$<?php echo number_format($p['precio'], 2, ',', '.'); ?></strong></p>
            
            <p class="stock-info">Stock disponible: <?php echo $p['stock']; ?> u.</p>

            <?php if ($p['stock'] > 0): ?>
                <form method="POST">
                    <input type="hidden" name="id_prod" value="<?php echo $p['id_producto']; ?>">
                    <input type="hidden" name="nombre_prod" value="<?php echo $p['nombre_producto']; ?>">
                    <input type="hidden" name="precio_prod" value="<?php echo $p['precio']; ?>">
                    
                    <label style="font-size: 0.8em;">Cant:</label>
                    <input type="number" name="cantidad_a_comprar" value="1" min="1" max="<?php echo $p['stock']; ?>" style="width: 45px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 3px;">
                    
                    <button type="submit" name="btn_añadir" class="btn-comprar">🛒 Añadir</button>
                </form>
            <?php else: ?>
                <p style="color: #e74c3c; font-weight: bold; border: 1px solid #e74c3c; padding: 5px; border-radius: 5px;">🚫 AGOTADO</p>
            <?php endif; ?>

            <?php 
            // Mostramos los botones de Editar/Borrar SOLO si es Admin
            if (isset($_SESSION['admin_id'])): 
            ?>
                <div class="admin-links">
                    <a href="agregar_producto.php?id=<?php echo $p['id_producto']; ?>" class="link-edit">✏️ Editar</a>
                    
                    <?php if ($p['total_pedidos'] == 0): ?>
                        <a href="agregar_producto.php?id=<?php echo $p['id_producto']; ?>&accion=eliminar" class="link-del" onclick="return confirm('¿Borrar producto?')">🗑️ Borrar</a>
                    <?php else: ?>
                        <span title="No se puede borrar porque tiene ventas" style="color: #ccc; font-size: 0.8em;">🔒 Vendido</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php } ?>
</div>

</body>
</html>