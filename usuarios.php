<?php
include("conexion.php"); // Tu archivo con $objPDO
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
// Consultamos la tabla usuarios
$consulta = $objPDO->prepare("SELECT * FROM usuarios");
$consulta->execute();
$listaUsuarios = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comunidad</title>
    <style>
        .contenedor-redondo { display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
        .usuario-card {
            background: #fff;
            border-radius: 50px 15px 15px 50px; /* Estilo moderno */
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            width: 350px;
            padding: 10px;
        }
        .foto-perfil {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid chocolate;
            margin-right: 15px;
        }
        .info h3 { margin: 0; color: #333; }
        .info p { margin: 5px 0; font-size: 0.9em; color: #666; }
        .insta { color: #E1306C; font-weight: bold; text-decoration: none; }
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
    <h1 style="text-align: center;">Nuestro Equipo / Clientes</h1>

    <div class="contenedor-redondo">
        <?php 
        // Usamos el bucle for que te acomoda
        $total = count($listaUsuarios);
        for ($i = 0; $i < $total; $i++) {
            $u = $listaUsuarios[$i];
            
            // Si no tiene imagen en la BD, usamos una por defecto
            $rutaImagen = !empty($u['imagen']) ? $u['imagen'] : 'images/default-user.png';
        ?>
            <div class="usuario-card">
                <img src="<?php echo $rutaImagen; ?>" class="foto-perfil">
                <div class="info">
                    <h3><?php echo $u['nombre']; ?></h3>
                    <p><?php echo $u['email']; ?></p>
                    <a href=<?php echo $u['instagram']; ?>" class="insta">
                        @<?php echo $u['instagram']; ?>
                    </a>
                </div>
            </div>
        <?php } ?>
    </div>

</body>
</html>