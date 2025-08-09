<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <title>Recuperar Contraseña</title>
    @vite('resources/css/stylerecuperar.css')
</head>

<body>
    
    <div class="back-image">
       <img src="/images/bk2.png" alt="background image">
    </div>

    <section class="left">
        <section class="side login">
            <p class="title">RECUPERAR CONTRASEÑA</p>
            <p class="message">Restablece tu contraseña de forma segura</p>
            
            <img src="/images/imgresta.png" alt="" class="tamimg">
        </section>
    </section>
    <section class="right">
      
    <img src="/images/logoV.png" alt="background image" class="imgL">
        <section class="main login">
            <div class="container">
                <p class="title2">Recupera Tu Contraseña</p>
              
                <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <hr style="border: 1px solid  #e6e6e6;">
                <p class="pregunta">Ingresa tu Correo</p>
                <br>
                    <div class="form-control">
                        <input type="email" name="email" placeholder="Introduce tu Correo" required>
                        <i class="fa-solid fa-envelope"></i>
                        @error('email')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                    <hr style="border: 1px solid  #e6e6e6;">
                    <p class="pregunta">Respuesta de la pregunta secreta</p>
                    <p class="pregunta">Segundo apellido materno</p>
                <br>
                    <div class="form-control">
                        <input type="text" name="secret_answer" placeholder="Introduce tu Respuesta" required>
                        <i class="fa-solid fa-message"></i>
                        @error('secret_answer')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                    <hr style="border: 1px solid  #e6e6e6;">
                    <p class="pregunta">Cambia la contraseña</p>
                <br>
                    <div class="form-control">
                        <input type="password" name="new_password" placeholder="Introduce tu Nueva Contraseña" required>
                        <i class="fa-solid fa-key"></i>
                        @error('new_password')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                    
                <button type="submit" class="submit">Actualizar Contraseña</button>
                </form>
            </div>
        </section>

</body>
</html>