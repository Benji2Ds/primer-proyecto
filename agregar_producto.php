<?php
include("conexion.php");
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
// 1. CAPTURAMOS DATOS PARA EDITAR O ELIMINAR
$id = isset($_GET['id']) ? $_GET['id'] : null;
$accion = isset($_GET['accion']) ? $_GET['accion'] : null;
$producto = null;

// --- LÓGICA DE ELIMINAR (Como querías antes) ---
if ($id && $accion == 'eliminar') {
    $stmt = $objPDO->prepare("DELETE FROM productos WHERE id_producto = ?");
    $stmt->execute([$id]);
    echo "<script>alert('Producto eliminado'); window.location='tienda.php';</script>";
    exit;
}

// --- LÓGICA DE CARGAR DATOS PARA EDITAR ---
if ($id) {
    $stmt = $objPDO->prepare("SELECT * FROM productos WHERE id_producto = ?");
    $stmt->execute([$id]);
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);
}

// --- LÓGICA DE GUARDAR (INSERT O UPDATE) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre_producto'];
    $precio = $_POST['precio'];
    $stock  = $_POST['stock'];
    $id_edit = $_POST['id_edit']; // Viene del campo oculto

    if ($id_edit) {
        // Es un UPDATE
        $sql = "UPDATE productos SET nombre_producto = ?, precio = ?, stock = ? WHERE id_producto = ?";
        $stmt = $objPDO->prepare($sql);
        $stmt->execute([$nombre, $precio, $stock, $id_edit]);
        $msj = "Producto actualizado correctamente";
    } else {
        // Es un INSERT
        $sql = "INSERT INTO productos (nombre_producto, precio, stock) VALUES (?, ?, ?)";
        $stmt = $objPDO->prepare($sql);
        $stmt->execute([$nombre, $precio, $stock]);
        $msj = "Producto registrado con éxito";
    }
    echo "<script>alert('$msj'); window.location='tienda.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Productos</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; margin: 0; }
        nav { background: chocolate; padding: 15px; text-align: center; }
        nav a { color: white; text-decoration: none; font-weight: bold; margin: 0 10px; }
        .form-caja { max-width: 400px; margin: 50px auto; padding: 30px; background: white; border: 2px solid chocolate; border-radius: 15px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #ccc; box-sizing: border-box; }
        button { background: chocolate; color: white; border: none; padding: 15px; width: 100%; cursor: pointer; border-radius: 5px; font-weight: bold; }
        label { font-weight: bold; color: #5d2e0a; }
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

    <div class="form-caja">
        <h2><?php echo $producto ? "✏️ Editar Producto" : "➕ Nuevo Producto"; ?></h2>
        
        <form method="POST">
            <input type="hidden" name="id_edit" value="<?php echo $id; ?>">

            <label>Nombre del Producto:</label>
            <input type="text" name="nombre_producto" value="<?php echo $producto ? $producto['nombre_producto'] : ''; ?>" required>

            <label>Precio:</label>
            <input type="number" step="0.01" name="precio" min="0.01" value="<?php echo $producto ? $producto['precio'] : ''; ?>" required>

            <label>Stock:</label>
            <input type="number" name="stock" min="0" value="<?php echo $producto ? $producto['stock'] : ''; ?>" required>

            <button type="submit">
                <?php echo $producto ? "Guardar Cambios" : "Registrar Producto"; ?>
            </button>
        </form>
    </div>

</body>
</html>