<?php
// Reporte de errores
ini_set('display_errors', 1);
error_reporting(E_ALL);
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $instagram = trim($_POST['instagram']);
    $imagen = trim($_POST['imagen']); // Por ahora guardaremos la URL/Ruta como texto
    $fecha = date("Y-m-d"); // Fecha automática del sistema

    // 1. VALIDACIÓN: ¿Email ya existe?
    $check = $objPDO->prepare("SELECT COUNT(*) FROM usuarios WHERE email = :email");
    $check->bindParam(':email', $email);
    $check->execute();
    
    if ($check->fetchColumn() > 0) {
        echo "<script>alert('Error: Este correo ya está registrado.'); window.history.back();</script>";
        exit;
    }

    // 2. INSERTAR
    $sql = "INSERT INTO usuarios (nombre, email, fecha_registro, imagen, instagram) 
            VALUES (:nom, :ema, :fec, :img, :ins)";
    
    $stmt = $objPDO->prepare($sql);
    $stmt->bindParam(':nom', $nombre);
    $stmt->bindParam(':ema', $email);
    $stmt->bindParam(':fec', $fecha);
    $stmt->bindParam(':img', $imagen);
    $stmt->bindParam(':ins', $instagram);

    if ($stmt->execute()) {
        echo "<script>alert('Usuario registrado con éxito'); window.location='usuarios.php';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Usuario</title>
    <style>
        .form-caja { max-width: 400px; margin: 30px auto; padding: 25px; border: 2px solid #E1306C; border-radius: 15px; font-family: Arial; }
        input { width: 100%; padding: 12px; margin-bottom: 12px; border: 1px solid #ccc; border-radius: 8px; box-sizing: border-box; }
        button { background: #E1306C; color: white; border: none; padding: 12px; width: 100%; cursor: pointer; border-radius: 8px; font-weight: bold; }
    </style>
</head>
<body>

    <nav style="background: chocolate; padding: 15px; text-align: center; margin-bottom: 20px;">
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
        <h2 style="color: #E1306C; text-align: center;">Registrar Usuario</h2>
        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre Completo" required>
            <input type="email" name="email" placeholder="Correo Electrónico" required>
            <input type="text" name="instagram" placeholder="Usuario de Instagram (sin @)" required>
            <input type="text" name="imagen" placeholder="URL de la imagen (o ruta)" required>
            <button type="submit">Dar de Alta</button>
        </form>
    </div>

</body>
</html>