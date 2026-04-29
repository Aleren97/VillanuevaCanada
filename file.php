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
    // Activar reporte de errores
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
        
        $color = "blau"; $color1 = "grana"; $color3 = "Blaugrana";

        echo "<br><br><br><br><br><br>Los colores del barcelona son $color$color1!";
        echo "<br><br>Los colores del barcelona son " . $color3 ."!";

        echo '

        <header class="header">

            <img src="image/logo.png" alt="" class="header__img">

            <nav class="header__nav">

                <a class="nav__link" href="#">Cursos</a>
                <a class="nav__link" href="#" >Clases</a>
                <a class="nav__link" href="#" >Jóvenes</a>
                <a class="nav__link" href="#" >Taleres</a>
                <a class="nav__link" href="#" >Adultos</a>
                <a class="nav__link" href="#" >Nosotros</a>

            </nav>

        </header>
        
        <main class="main">
            
            <section class="main__about">
                
                <img class="main__about" src="" alt="">
                <img class="main__about" src="" alt="">
                <img class="main__about" src="" alt="">
                <img class="main__about" src="" alt="">
                <img class="main__about" src="" alt="">
                <img class="main__about" src="" alt="">
            
            </section>
        
        </main>

        <footer></footer>
        ';
        
        
    ?>
    
</body>
</html>