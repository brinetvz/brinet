<?php
$mensaje_navidad = "🎅 ¡Feliz Navidad 🎄";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Navidad</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: url('https://png.pngtree.com/thumb_back/fh260/background/20241112/pngtree-christmas-greetings-background-with-blank-room-image_16562583.jpg');
            background-size: cover;
            background-attachment: fixed;
            color: white;
            text-align: center;
        }
        .navbar {
            width: 100%;
            background-color: rgba(0,0,0,0.7);
            padding: 15px 0;
            position: fixed;
            top: 0;
        }
        .navbar a {
            color: #fff;
            text-decoration: none;
            padding: 14px 20px;
            font-weight: bold;
        }
        .navbar a:hover {
            background-color: #ff0000;
        }
        .contenido {
            padding-top: 120px;
        }
        .caja {
            background: rgba(0,0,0,0.6);
            padding: 30px;
            display: inline-block;
            border-radius: 15px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="index.html">Inicio</a>
        <a href="mensaje.php">Mensaje</a>
        <a href="https://youtu.be/Ynh5vslwwrM?si=TaBRZDy2HyMMVVN_" target="_blank">🎥 como eliminar datos</a>
    </div>

    <div class="contenido">
        <div class="caja">
            <h1>🎄 Mensaje Especial 🎄</h1>
            <p><?php echo $mensaje_navidad; ?></p>
        </div>
    </div>

</body>
</html>
