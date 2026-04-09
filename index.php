<?php 
include 'Assets/PHP/code-register.php'; 
?>
<?php
session_start();
$login_error = "";

if(isset($_SESSION['login_error'])){
    $login_error = $_SESSION['login_error'];
    unset($_SESSION['login_error']);  // Limpiar para que no aparezca siempre
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login y Register</title>
    <link rel="stylesheet" href="Assets/CSS/login.css">
</head>
<body>
    <div id="react-root"></div> <!-- Aquí React renderizará -->
    <script src="Assets/React/src/Main.jsx"></script> <!-- Archivo compilado de React -->
    <main>
        <div class="contenedor__todo">
            <div class="caja__trasera">
                <div class="caja__trasera-login">
                    <h3>¿Ya tienes una cuenta?</h3>
                    <p>Inicia sesión para entrar en la página</p>
                    <button id="btn__iniciar-sesion">Iniciar Sesión</button>
                </div>
                <div class="caja__trasera-register">
                    <h3>¿Aún no tienes una cuenta?</h3>
                    <p>Regístrate para que puedas iniciar sesión</p>
                    <button id="btn__registrarse">Regístrarse</button>
                </div>
            </div>

            <!--Formulario de Login y registro-->
            <div class="contenedor__login-register">
                <!--Login-->
                <form action="Assets/PHP/code-login.php" method="post" class="formulario__login">
                    <h2>Iniciar Sesión</h2>
                    <input type="text" name="username" placeholder="Usuario o Correo">
                    <input type="password" name="password" placeholder="Contraseña">
                     <span class="msg-error"><?php echo $login_error; ?></span>
                    <button type="submit">Entrar</button>
                </form> 

                <!--Register-->
                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="formulario__register">
                    <h2>Regístrarse</h2>
                    <input type="text" placeholder="Nombre completo" name="name">
                    <span class="msg-error"><?php echo $name_error?></span>
                    <input type="email" placeholder="Correo Electrónico" name="email">
                    <span class="msg-error"><?php echo $email_error?></span>
                    <input type="text" placeholder="Usuario" name="username">
                    <span class="msg-error"><?php echo $username_error?></span>
                    <input type="password" placeholder="Contraseña" name="password">
                    <span class="msg-error"><?php echo $password_error?></span>
                    <button type="submit">Regístrarse</button>
                </form>
            </div>
        </div>
    </main>

    <script src="Assets/JS/login.js"></script>

    <?php
 
        if(
            (isset($name_error) && !empty($name_error)) ||
            (isset($email_error) && !empty($email_error)) ||
            (isset($username_error) && !empty($username_error)) ||
            (isset($password_error) && !empty($password_error))
        ){ 
    ?>
        <script>
           
            window.addEventListener('load', function() {
                var btnRegister = document.getElementById('btn__registrarse');
                if(btnRegister){
                    btnRegister.click();
                }
            });
        </script>
    <?php } ?>

</body> </html>
</body>
</html>
