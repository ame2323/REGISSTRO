<?php
include("conexion.php");

if(isset($_POST['send'])){

    if(
        strlen($_POST['name']) >= 1 &&
        strlen($_POST['password']) >= 1 &&
        strlen($_POST['email']) >= 1 &&
        strlen($_POST['phone']) >= 1 &&
        strlen($_POST['curso']) >= 1
    ) {
        $name = trim($_POST['name']);
        $password = trim($_POST['password']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);
        $curso = trim($_POST['curso']);
        $fecha = date("d/m/y");
        
        $consulta = "INSERT INTO datos(nombre, contraseña, email, teléfono, curso, fecha)
                     VALUES ('$name','$password', '$email', '$phone', '$curso', '$fecha')";
        
        $resultado = mysqli_query($conex, $consulta);
        
        if($resultado){
            echo '<h3 class="success">Tu registro se ha completado</h3>';
        } else{
            echo '<h3 class="error">Ocurrió un error</h3>';
        } 

    } else{
        echo '<h3 class="error">Llena todos los campos.</h3>';
    }

}
?>
