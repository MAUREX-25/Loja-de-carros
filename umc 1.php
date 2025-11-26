<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="style.css">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
    <header>
            <h3>desenvolvimento web</h3>
    <br>
            <h4>programação PHP </h4>
    </header>
    <br>
    <section>
        <h1>formulario</h1>
        <br>

        <div class="formulario"> 
            <FORm action="trabalho.php" method="post" target="">
                <label for="nome">nome</label><br>
                <input type="text" id="nome" name="nome" placeholder="Digite o nome do seu carro">
                <br><br>
                
                
                <label for="marca">marca</label><br>
                <input type="text" id="marca" name="marca" placeholder="Digite a marca do seu carro">
                <br><br>



                <label for= "ano">ano</label><br>
                <input type="number" id="ano" name="ano" placeholder="Digite o ano do seu caro">
                <br><br>
                
                <input type="submit" name="enviar"> <br>

            </FORm>

        </div>

    </section>
    <br>

    <footer>
        
    </footer>
    </body>
</html>