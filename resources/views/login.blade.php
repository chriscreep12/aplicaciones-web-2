<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="assets/css/estilo.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Quicksand:wght@300..700&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="login-container">
        <form class="login-form">
            <div class="login-header">
                <img id="logoODA" src="assets/img/logoODA.png" alt="Logo ODA a la Moda">
                <h2 class="titulod">ODA a la Moda</h2>
                <h3>Iniciar Sesión</h3>
            </div>
            <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email" id="usuario" name="usuario" required>
            </div>
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="checkbox-group">
                <input type="checkbox" id="remember">
                <label for="remember">Recuérdame</label>
            </div>
            <button type="submit" class="btn">Iniciar sesión</button>
            <div class="forgot-password">
                <a href="#" class="mi-enlace">¿Olvidaste tu contraseña?</a>
            </div>
        </form>
    </div>
</body>

</html>