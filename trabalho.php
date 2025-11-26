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
        <H2>consulta bonificação</H2>
        <br>
        <?php 
            $nome=$_POST["nome"];
            $marca=$_POST["marca"];
            $ano=$_POST["ano"];

        echo "Olá cliente $nome, marca: $marca, veja se seu carro é antigo ou não: <br> <br>";

        if ($ano>=2005){
            echo "Seu carro é novo <br>";
        }
        else{
            echo"infelizmente seu carro é velho";
        }
        ?>
        <BR></BR>
        <a href="umc.php">voltar</a>
    </section>
    <br>

    <footer>
        
    </footer>
    </body>
</html>