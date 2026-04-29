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
        $color = "blau"; $color1 = "grana"; $color3 = "Blaugrana";
        
        echo "<br><br><br><br><br><br>Los colores del barcelona son $color$color1!";
        echo "<br><br>Los colores del barcelona son " . $color3 ."!";

        echo '

        <header class="header">

            <img src="image/logo.png" alt="" class="header__img">

            <nav class="header__nav">

                <a href="#" class="nav__link--">Cursos</a>
                <a href="#" class="nav__link">Clases</a>
                <a href="#" class="nav__link">Jóvenes</a>
                <a href="#" class="nav__link">Taleres</a>
                <a href="#" class="nav__link">Adultos</a>
                <a href="#" class="nav__link">Nosotros</a>

            </nav>

        </header>
        
        <main class="main">
            
            <section class="main__about">
                
                <img src="" alt="" class="main__about--">
                <img src="" alt="" class="main__about">
                <img src="" alt="" class="main__about">
                <img src="" alt="" class="main__about">
                <img src="" alt="" class="main__about">
                <img src="" alt="" class="main__about">
            
            </section>
        
        </main>

        <footer></footer>
        ';
        
        
    ?>
    
</body>
</html>