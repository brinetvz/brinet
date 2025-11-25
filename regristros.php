<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registros Navideños</title>
    <style>
        body {
            margin: 0;
            font-family: Arial;
            background: url('https://png.pngtree.com/thumb_back/fh260/background/20241112/pngtree-christmas-greetings-background-with-blank-room-image_16562583.jpg') no-repeat center fixed;
            background-size: cover;
            color: white;
            text-align: center;
        }

        .navbar {
            width: 100%;
            background: rgba(0,0,0,0.7);
            padding: 15px 0;
            position: fixed;
            top: 0;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            font-weight: bold;
        }

        .navbar a:hover {
            background-color: #ff0000;
        }

        .contenido {
            padding-top: 130px;
        }

        table {
            width: 80%;
            margin: auto;
            background: rgba(0,0,0,0.6);
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 15px;
            border-bottom: 1px solid #444;
        }

        th {
            background: rgba(255,0,0,0.8);
            font-size: 20px;
        }

        tr:hover {
            background: rgba(255,255,255,0.1);
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="index.html">Inicio</a>
        <a href="mensaje.php">Mensaje</a>
        <a href="formulario.html">Formulario</a>
        <a href="registros.php">Registros</a>
    </div>

    <div class="contenido">
        <h1>🎄 Registros de deseos navideños 🎁</h1>

        <table>
            <tr>
                <th>Nombre</th>
                <th>Mensaje</th>
            </tr>

            <?php
            // LEER ARCHIVO SI EXISTE
            if (file_exists("mensajes.txt")) {
                $lineas = file("mensajes.txt", FILE_IGNORE_NEW_LINES);

                foreach ($lineas as $linea) {
                    list($nombre, $mensaje) = explode("|", $linea);
                    echo "<tr><td>$nombre</td><td>$mensaje</td></tr>";
                }
            } else {
                echo "<tr><td colspan='2'>Aún no hay registros.</td></tr>";
            }
            ?>
        </table>
    </div>

</body>
</html>
