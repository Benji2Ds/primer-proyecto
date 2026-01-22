<?php
include("conexion.php");

if (isset($_POST['confirmar_pedido'])) {
    $id_cliente = $_POST['id_usuario']; 
    $fecha = date("Y-m-d H:i:s");

    if (empty($id_cliente) || !isset($_SESSION['carrito'])) {
        header("Location: tienda.php");
        exit;
    }

    try {
        $objPDO->beginTransaction();

        // 1. Calcular total
        $total_compra = 0;
        foreach ($_SESSION['carrito'] as $item) {
            $total_compra += ($item['precio'] * $item['cantidad']);
        }

        // 2. Insertar el pedido
        $sql = "INSERT INTO pedidos (monto, fecha_pedido, usuario_id) VALUES (?, ?, ?)";
        $stmt = $objPDO->prepare($sql);
        $stmt->execute([$total_compra, $fecha, $id_cliente]);
        $pedido_id = $objPDO->lastInsertId();

        // 3. Registrar detalles y DESCONTAR STOCK
        foreach ($_SESSION['carrito'] as $id_producto => $item) {
            // Guardamos el detalle
            $sql_det = "INSERT INTO detalles_pedidos (pedido_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)";
            $stmt_det = $objPDO->prepare($sql_det);
            $stmt_det->execute([$pedido_id, $id_producto, $item['cantidad'], $item['precio']]);

            // ACTUALIZAMOS EL STOCK (Restamos la cantidad vendida)
            $sql_stock = "UPDATE productos SET stock = stock - ? WHERE id_producto = ?";
            $stmt_stock = $objPDO->prepare($sql_stock);
            $stmt_stock->execute([$item['cantidad'], $id_producto]);
        }

        $objPDO->commit();
        
        unset($_SESSION['carrito']);
        echo "<script>alert('¡Venta realizada y stock actualizado!'); window.location='tienda.php';</script>";

    } catch (Exception $e) {
        $objPDO->rollBack();
        echo "Error: " . $e->getMessage();
    }
}
?>