<?php
include("conexion.php");
// Si ya está logueado, lo mandamos a la tienda de una vez
if (isset($_SESSION['admin_id'])) {
    header("Location: tienda.php");
    exit;
}

if ($_POST) {
    $user = $_POST['usuario'];
    $pass = $_POST['password'];

    $stmt = $objPDO->prepare("SELECT * FROM administradores WHERE usuario = ? AND password = ?");
    $stmt->execute([$user, $pass]);
    $admin = $stmt->fetch();

    if ($admin) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nombre'] = $admin['usuario'];
        header("Location: tienda.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Acceso Administrativo</title>
    <style>
        /* Fondo con degradado para que no se vea plano */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #d2691e 0%, #5d2e0a 100%); 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
        }

        .login-card { 
            background: white; 
            padding: 40px; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.3); 
            width: 350px; 
            text-align: center; 
        }

        .login-card h2 { 
            color: #5d2e0a; 
            margin-bottom: 10px;
            font-size: 24px;
        }

        .login-card p {
            color: #888;
            font-size: 14px;
            margin-bottom: 30px;
        }

        /* Estilo de los inputs */
        .input-group { margin-bottom: 20px; text-align: left; }
        .input-group label { display: block; margin-bottom: 5px; color: #5d2e0a; font-weight: bold; font-size: 14px; }
        
        input { 
            width: 100%; 
            padding: 12px; 
            border: 2px solid #eee; 
            border-radius: 8px; 
            box-sizing: border-box; 
            transition: 0.3s;
            outline: none;
        }

        input:focus { border-color: chocolate; }

        /* El botón principal */
        button { 
            width: 100%; 
            padding: 12px; 
            background: chocolate; 
            color: white; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer; 
            font-weight: bold; 
            font-size: 16px;
            transition: background 0.3s;
        }

        button:hover { background: #b35919; }

        .error-msg { 
            background: #fdeaea; 
            color: #e74c3c; 
            padding: 10px; 
            border-radius: 5px; 
            font-size: 13px; 
            margin-bottom: 20px;
        }

        .footer-links { margin-top: 25px; border-top: 1px solid #eee; padding-top: 15px; }
        .footer-links a { color: chocolate; text-decoration: none; font-size: 14px; font-weight: bold; }
    </style>
</head>
<body>

    <div class="login-card">
        <h2>🔒 Panel Control</h2>
        <p>Ingresa tus credenciales de administrador</p>

        <?php if(isset($error)): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Usuario</label>
                <input type="text" name="usuario" placeholder="Ej: admin" required autofocus>
            </div>

            <div class="input-group">
                <label>Contraseña</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit">Iniciar Sesión</button>
        </form>

        <div class="footer-links">
            <a href="tienda.php">← Volver a la Tienda Pública</a>
        </div>
    </div>

</body>
</html>