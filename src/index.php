<?php
$host = getenv('DB_HOST') ?: 'db';
$db   = getenv('DB_NAME') ?: 'centro_db';
$user = getenv('DB_USER') ?: 'usuario_daw';
$pass = getenv('DB_PASS') ?: 'secreto123';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("<h2 style='color:red;'>Error de conexión con MariaDB:</h2> " . $conn->connect_error);
}

$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$ua = substr($_SERVER['HTTP_USER_AGENT'] ?? 'CLI', 0, 250);

$stmt = $conn->prepare("INSERT INTO visitas (ip_cliente, navegador) VALUES (?, ?)");
$stmt->bind_param("ss", $ip, $ua);
$stmt->execute();

$result = $conn->query("SELECT id, ip_cliente, fecha FROM visitas ORDER BY id DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Despliegue Docker DAW</title>
</head>
<body style="font-family: Arial, sans-serif; margin: 2rem; background: #f8f9fa;">
    <div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
        <h1>Portal Web en Contenedor Docker</h1>
        <p><strong>Alumno/a:</strong> Antonio García López (MV Servidor: 10.10.1.10)</p>
        <p><strong>ID Contenedor (Hostname):</strong> <?= gethostname() ?></p>
        <hr>
        <h3>Últimas 10 visitas registradas en MariaDB:</h3>
        <ul>
            <?php while ($row = $result->fetch_assoc()): ?>
                <li><strong>#<?= $row['id'] ?></strong> | IP: <?= $row['ip_cliente'] ?> | Fecha: <?= $row['fecha'] ?></li>
            <?php endwhile; ?>
        </ul>
    </div>
</body>
</html>
 