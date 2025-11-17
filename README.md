# Concurso de Disfraces - Halloween

Pequeña aplicación PHP + MySQL para registrar, mostrar y votar disfraces.

Requerimientos:
- PHP 7.2+
- MySQL

Instalación rápida:

1. Crear la base de datos y tablas ejecutando `sql/create_tables.sql` en tu servidor MySQL.

2. Ajustar `php/conexion.php` si es necesario (usuario/clave/host).

3. Asegurarse de que las carpetas `fotos/` y `logs/` sean escribibles por PHP.

4. Abrir `index.php` en el navegador.

Seguridad y buenas prácticas implementadas:
- Uso de `password_hash` / `password_verify` para contraseñas.
- CSRF tokens para formularios críticos.
- Prepared statements recomendados y aplicados en pasos importantes.
- Validación básica de uploads (tipo y tamaño).
- Regeneración de `session_id` al iniciar sesión.
- Manejo simple de logs en `logs/error.log`.

Notas:
- En producción usar HTTPS y habilitar `secure` en cookies.
- Revisar y endurecer validaciones según el entorno.
