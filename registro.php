<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <form method="post" autocomplete="off">
        <h2>BIENVENIDO</h2>

        <div class="input-group">
            
            <div class="input-container">
                <input type="text" name="name" placeholder="Nombre">
                <i class="fa-solid fa-user"></i>
            </div>

            <div class="input-container">
                <input type="password" name="password" placeholder="Contraseña">
                    <i class="fa-solid fa-lock"></i>
            </div>  
            
            <div class="input-container">
                <input type="email" name="email" placeholder="Correo">
                    <i class="fa-solid fa-envelope"></i>
            </div>

             <div class="input-container">
                <input type="tel" name="phone" placeholder="Teléfono">
                    <i class="fa-solid fa-phone"></i>
            </div>

            <div class="input-container">
                <input type="text" name="curso" placeholder="Curso">
                <i class="fa-solid fa-book"></i>
            </div>
            <input type="submit" name="send" class="btn" value="Enviar">
        </div>
        </form>

        <?php
            include("send.php");
        ?>
</body>
</html>