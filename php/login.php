<?php
include("conexion.php");
session_start();

if (isset($_POST['login'])) {
    $nombre = mysqli_real_escape_string($con, $_POST['nombre']);
    $clave = $_POST['clave'];

    $res = mysqli_query($con, "SELECT * FROM usuarios WHERE nombre='$nombre'");
    $user = mysqli_fetch_assoc($res);

    if ($user && password_verify($clave, $user['clave'])) {
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nombre'] = $user['nombre'];
        header("Location: index.php");
    } else {
        echo "<p style='color: #FF5722; text-align: center;'>❌ Usuario o contraseña incorrectos.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="../index.php">Inicio</a></li>
            <li><a href="registro.php">Registro</a></li>
            <li><a href="login.php">Login</a></li>
        </ul>
    </nav>

    <header>
        <h1>Iniciar Sesión</h1>
    </header>

    <main>
        <div class="section">
            <h2>Acceder</h2>
            <form method="POST">
                <input type="text" name="nombre" placeholder="Usuario" required>
                <input type="password" name="clave" placeholder="Contraseña" required>
                <button name="login">Ingresar</button>
                <p style="text-align: center; margin-top: 15px;">
                    <a href="registro.php">¿No tienes cuenta? Regístrate aquí</a>
                </p>
            </form>
        </div>
    </main>
</body>
</html>