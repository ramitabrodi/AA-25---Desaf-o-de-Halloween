<?php
include("conexion.php");

if (isset($_POST['registrar'])) {
    $nombre = mysqli_real_escape_string($con, $_POST['nombre']);
    $clave = password_hash($_POST['clave'], PASSWORD_DEFAULT);

    mysqli_query($con, "INSERT INTO usuarios (nombre, clave) VALUES ('$nombre', '$clave')");
    echo "<p style='color: #4CAF50; text-align: center;'>✅ Usuario registrado con éxito.</p>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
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
        <h1>Registro de Usuario</h1>
    </header>

    <main>
        <div class="section">
            <h2>Crear Cuenta</h2>
            <form method="POST">
                <input type="text" name="nombre" placeholder="Nombre de usuario" required>
                <input type="password" name="clave" placeholder="Contraseña" required>
                <button name="registrar">Registrarse</button>
                <p style="text-align: center; margin-top: 15px;">
                    <a href="login.php">¿Ya tienes cuenta? Inicia sesión aquí</a>
                </p>
            </form>
        </div>
    </main>
</body>
</html>