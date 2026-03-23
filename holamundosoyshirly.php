<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>hola mundo soy shirly</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background-color: #fbd3ff;
            margin: 0;
        }
        .card {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 { color: #1b1717; }
        img {
            width: 300px; /* Tamaño reducido */
            height: auto;
            border-radius: 20px;
            border: 6px solid #007bff;
            margin-top: 30px;
        }
    </style>
</head>
<body>

    <div class="card">
        <?php
            echo "<h1>Hola mundo, soy shirly estefany barrientos lopez</h1>";
            echo '<img src="imagen.png" alt="Imagen de Shirly">';
        ?>
    </div>

</body>
</html>
