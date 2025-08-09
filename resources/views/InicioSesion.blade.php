<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">
  
    <title>Inicio de Sesion</title>
    @vite('resources/css/style.css')
</head>

<body>
    <div class="back-image">
       <img src="/images/bk2.png" alt="background image">
    </div>

    <section class="right">
        <br>
        <br>
        <img src="/images/logoV.png" alt="background image" class="imgL">
        <section class="main login">
            <div class="container">
                <p class="title">Iniciar Sesión</p>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="form-group">
                        <div class="input-group">
                            <i class="fas fa-envelope icon"></i> <!-- Ícono para el correo -->
                            <input id="email" type="email" placeholder="Correo" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="input-group">
                            <i class="fas fa-lock icon"></i> <!-- Ícono de candado -->
                            <input id="password" type="password" placeholder="Contraseña" class="form-control" name="password" required autocomplete="current-password">
                            <i class="fas fa-eye-slash toggle-password"></i> <!-- Ícono de ojo -->
                        </div>
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong style="text-align: center; display: block;">{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <a class="recupera" href="{{ url('/urlrecuperar') }}">
                        <br>
                        <p>¿Haz Olvidado tu contraseña?</p>
                    </a>
                    <button type="submit" class="submit">ACCEDER</button>
                </form>
            </div>
        </section>
    </section>
    <section class="left">
        <section class="side login">
            <p class="title">BIENVENIDO A "EL VALLE"</p>
            <p class="message">Los precios que buscas, con la calidad que mereces.</p>
            <img src="/images/imgcarrov.png" alt="" class="tamimg">
        </section>
    </section>
</body>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const togglePassword = document.querySelector(".toggle-password");
    const passwordInput = document.querySelector("#password");

    togglePassword.addEventListener("click", function () {
        // Alternar entre password y text
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            togglePassword.classList.remove("fa-eye-slash");
            togglePassword.classList.add("fa-eye");
        } else {
            passwordInput.type = "password";
            togglePassword.classList.remove("fa-eye");
            togglePassword.classList.add("fa-eye-slash");
        }
    });
});

</script>

</html>