<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>funciones Basicas y Con Parametros</title>
    <link rel="stylesheet" href="Actividad.css">
</head>

<body>
    <center><h1>funciones basicas</h1></center>
    <ul>
        <li>funcion 1</li>
        <?php 
            function saludar(){
                print("hola");               
            }
            saludar()
        ?>
        <li>funcion 2</li>
           <?php 
            function adios(){
                print("chao");               
            }
            adios()
        ?>
        <li>funcion 3</li>
           <?php 
            function buenos_dias(){
                print("buenos dias ");               
            }
            buenos_dias()
        ?>
    </ul>

   <center> <h2>funciones con parametros</h2></center>

    <ol>
        <li>funcion 1</li>
           <?php 
            function sumar($a,$b){
                print($a+$b);               
            }
            sumar(5,5)
        ?>
        <li>funcion 2</li>
           <?php 
            function restar($a,$b){
                print($a-$b);               
            }
         
            restar(5,15)
            ?>
        <li>funcion 3</li>
              <?php 
            function multiplicar($a,$b){
                print($a*$b);               
            }
         
            multiplicar(5,5)
            ?>
    </ol>
</body>

</html>