<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/styles_login.css" rel="stylesheet" />
    <title>Login - Botica Caja</title>
    
</head>
<body>
    <div class="wrapper login">
        <div class="container">
            <div class="col-left">
                <div class="login-text">
                    <h2>¡Bienvenido!</h2>
                    <p>Sistema de Control de Caja<br>para Boticas</p>
                    
                </div>
            </div>
            <div class="col-right">
                <div class="login-form">
                    <h2>Iniciar Sesión</h2>
                    
                    <?php if (isset($error)): ?>
                        <div class="alert-error">
                            <?= htmlspecialchars($error) ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="index.php?c=login&a=Autenticar" method="POST">
                        <p> 
                            <label>Usuario<span>*</span></label> 
                            <input type="text" name="usuario" placeholder="Ingresa tu usuario" required autofocus> 
                        </p>
                        <p> 
                            <label>Contraseña<span>*</span></label> 
                            <input type="password" name="password" placeholder="Ingresa tu contraseña" required> 
                        </p>
                        <p> 
                            <input type="submit" value="Ingresar"> 
                        </p>
                    </form>
                    <div class="login-footer">
                    
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>