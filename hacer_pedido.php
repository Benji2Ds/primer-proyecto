<?php
include("conexion.php");

// 1. LÓGICA ELIMINAR
if (isset($_POST['btn_eliminar'])) {
    $id_a_quitar = $_POST['id_prod_quitar'];
    if (isset($_SESSION['carrito'][$id_a_quitar])) {
        unset($_SESSION['carrito'][$id_a_quitar]);
    }
    header("Location: hacer_pedido.php");
    exit;
}

// 2. LÓGICA REGISTRO RÁPIDO
if (isset($_POST['registrar_cliente_nuevo'])) {
    $nuevo_nombre = $_POST['nombre_nuevo'];
    if (!empty($nuevo_nombre)) {
        $stmt = $objPDO->prepare("INSERT INTO usuarios (nombre) VALUES (?)");
        $stmt->execute([$nuevo_nombre]);
        echo "<script>alert('¡Bienvenido/a $nuevo_nombre! Ya puedes seleccionarte en la lista.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resumen de Pedido</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f4f4f4; }
        .resumen-box { max-width: 800px; margin: auto; background: white; padding: 20px; border-radius: 10px; border: 2px solid chocolate; position: relative; }
        
        /* BOTÓN SUPERIOR DERECHA */
        .volver-tienda { 
            position: absolute; 
            top: 20px; 
            right: 20px; 
            color: white; 
            background: chocolate; 
            text-decoration: none; 
            font-weight: bold; 
            padding: 8px 15px; 
            border-radius: 5px;
            font-size: 0.9em;
        }
        .volver-tienda:hover { background: #a0522d; }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: chocolate; color: white; padding: 12px; }
        td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
        .btn-eliminar { background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; }
        
        /* BOTÓN DE FINALIZAR (Ocupa todo el ancho ahora) */
        .btn-finalizar { 
            width: 100%; 
            background: #27ae60; 
            color: white; 
            padding: 15px; 
            border: none; 
            border-radius: 5px; 
            font-weight: bold; 
            cursor: pointer; 
            font-size: 1.1em; 
            margin-top: 25px;
        }
        .btn-finalizar:hover { background: #219150; }
        
        .registro-rapido { background: #fff8f0; padding: 15px; border: 1px dashed chocolate; border-radius: 8px; margin-top: 30px; }
        .input-text { padding: 10px; width: 65%; border: 1px solid #ccc; border-radius: 5px; }
        .btn-reg { padding: 10px; background: #2980b9; color: white; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>

<div class="resumen-box">
    <a href="tienda.php" class="volver-tienda">🛒 Volver a la Tienda</a>

    <h2 style="color: chocolate; text-align: center; margin-bottom: 30px;">📋 Resumen de tu Compra</h2>

    <?php if (!empty($_SESSION['carrito'])): ?>
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cant.</th>
                    <th>Subtotal</th>
                    <th>Quitar</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $granTotal = 0;
                foreach ($_SESSION['carrito'] as $id => $item): 
                    $sub = $item['precio'] * $item['cantidad'];
                    $granTotal += $sub;
                ?>
                <tr>
                    <td><?php echo $item['nombre']; ?></td>
                    <td>$<?php echo number_format($item['precio'], 2, ',', '.'); ?></td>
                    <td><?php echo $item['cantidad']; ?></td>
                    <td>$<?php echo number_format($sub, 2, ',', '.'); ?></td>
                    <td>
                        <form method="POST" style="margin:0;">
                            <input type="hidden" name="id_prod_quitar" value="<?php echo $id; ?>">
                            <button type="submit" name="btn_eliminar" class="btn-eliminar">🗑️</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <tr style="background: #fff8f0; font-size: 1.1em;">
                    <td colspan="3" align="right"><strong>TOTAL A PAGAR:</strong></td>
                    <td colspan="2" style="color: chocolate;"><strong>$<?php echo number_format($granTotal, 2, ',', '.'); ?></strong></td>
                </tr>
            </tbody>
        </table>

        <div class="registro-rapido">
            <h4 style="margin-top: 0; color: #5d2e0a;">¿Eres nuevo? Regístrate aquí:</h4>
            <form method="POST">
                <input type="text" name="nombre_nuevo" class="input-text" placeholder="Tu nombre completo" required>
                <button type="submit" name="registrar_cliente_nuevo" class="btn-reg">Registrarme</button>
            </form>
        </div>

        <form action="finalizar_compra.php" method="POST">
            <h3 style="color: chocolate; margin-top: 25px;">Selecciona tu nombre de la lista:</h3>
            <select name="id_usuario" required style="width: 100%; padding: 12px; border: 1px solid chocolate; border-radius: 5px;">
                <option value="">-- ¿Quién eres? --</option>
                <?php
                $res = $objPDO->prepare("SELECT id, nombre FROM usuarios ORDER BY nombre ASC");
                $res->execute();
                $usuarios = $res->fetchAll();
                $totalU = count($usuarios);
                for($i=0; $i < $totalU; $i++) {
                    echo "<option value='".$usuarios[$i]['id']."'>".$usuarios[$i]['nombre']."</option>";
                }
                ?>
            </select>

            <button type="submit" name="confirmar_pedido" class="btn-finalizar">✅ CONFIRMAR COMPRA</button>
        </form>

    <?php else: ?>
        <div style="text-align:center; padding: 60px 40px;">
            <p style="font-size: 1.2em; color: #666;">Tu carrito está actualmente vacío.</p>
            <p>Puedes volver a la tienda usando el botón de arriba.</p>
        </div>
    <?php endif; ?>
</div>

</body>
</html>