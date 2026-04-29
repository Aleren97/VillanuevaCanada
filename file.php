<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P H P</title>
    <link rel="stylesheet" href="file.css">

</head>
<body>
    
    <?php
        $color = "variable color";
        echo '

        <header class="header">

            <img src="/image/logo.png" alt="" class="header__img">

            <nav class="header__nav">

                <a href="#">Cursos</a>
                <a href="#">Clases</a>
                <a href="#">Jóvenes</a>
                <a href="#">Taleres</a>
                <a href="#">Adultos</a>
                <a href="#">Nosotros</a>

            </nav>

        </header> <br>        
        ';
        echo "<br><br><br><br><br>EL COLOR: $color";
    ?>
    
</body>
</html>