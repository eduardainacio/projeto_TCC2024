<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Configurações de e-mail
    $to = "minloocompany@gmail.com"; // Substitua pelo endereço de e-mail desejado
    $subject = "Nova mensagem do formulário de contato";
    
    // Capturando os dados do formulário
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);
    
    // Formatando a mensagem
    $body = "Nome: $name\nE-mail: $email\n\nMensagem:\n$message";
    
    // Cabeçalhos do e-mail
    $headers = "From: $email";

    // Enviando o e-mail
    if (mail($to, $subject, $body, $headers)) {
        $success = "Sua mensagem foi enviada com sucesso!";
    } else {
        $error = "Ocorreu um erro ao enviar sua mensagem. Por favor, tente novamente.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css"> <!-- Certifique-se de que o caminho está correto -->
    <title>Contato</title>
</head>
<body>
<!-- Header Section -->
<section class="header"> 
<div class=header>
<header class="cabecalho">
                <img class="cabecalho-logo" src="image/minloo_mini.png" alt="logo da minloo company">
                <nav class="cabecalho-menu">
                        <a href="index.html" class="cabecalho-menu-item">Inicio</a>
                        <a href="quemsomos.html" class="cabecalho-menu-item">Sobre nós</a>
                        <a href="servicos.html" class="cabecalho-menu-item">Projetos</a>
                        <a href="contato.php" class="cabecalho-menu-item">Contato</a>
                        <a href="https://www.instagram.com/minloocompany" class="cabecalho-menu-item">
                            <img src="image/instagram.png"></i>
                        </a>
                </nav>
            </header>
    


    <!-- Contact Us Section -->
    <section class="contact">
        <h1>Entre em contato</h1>
        <p>pelo nosso e-mail, número de telefone, endereço ou pelo formulário abaixo!</p>
    </section>


    

         <div class="wave wave1"></div>
         <div class="wave wave2"></div>
         <div class="wave wave3"></div>
         <div class="wave wave4"></div>

    </section>

</div>

<div class="conteudo">
    
    <main>
        <div class="contact-us">

        <?php if (isset($success)): ?>
            <div class="message success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

            <form method="POST" action="">
                 <input type="text" name="name" placeholder="Nome" required>
                 <input type="email" name="email" placeholder="Email" required>
                 <textarea name="message" placeholder="Mensagem" required></textarea>
                <button type="submit">Enviar</button>
            </form>
                
        </div>

        <!-- Seção dos Cards com Informações -->
        <section class="info-cards">
            <div class="card">
                <div class="card-content">
                    <img src="image/phone.png" alt="phone" class="card-icon">
                    <h4>+55 (11)97426-4696</h4>
                </div>
                <p>Entre em contato conosco por meio do nosso telefone!</p>
            </div>
            
            <div class="card">
                <div class="card-content">
                    <img src="image/email.png" alt="email" class="card-icon">
                    <h4>minloocompany</h4>
                </div>
                <p>Entre em contato conosco por meio do nosso e-mail <b>minloocompany@gmail.com</b>! Nos envie uma mensagem.</p>
            </div>
            <div class="card">
                <div class="card-content">
                    <img src="image/pin.png" alt="localização" class="card-icon">
                    <h4>Jardim Pedroso, Mauá - SP</h4>
                </div>
                <p>R. Ribeirão Preto, 75 - Jardim Pedroso, Mauá - SP, 09370-530</p>
            </div>
        </section>

        <div class="map-container">
                <!-- Incorpore um mapa do Google Maps -->
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14616.400681252337!2d-46.4628926!3d-23.6723755!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94ce6ec94dd368cd%3A0x37003ca4a72ae4c1!2sEscola%20T%C3%A9cnica%20Estadual%20de%20Mau%C3%A1!5e0!3m2!1spt-BR!2sbr!4v1728044793532!5m2!1spt-BR!2sbr" style="width: 100%; height: 450px; border: 0;"  allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            
            </div>
        </main>
                </div>
    
        <footer class="rodape">
            <img class="rodape img" src="image/minloo.png">
            <p>© 2024 Minloo Company - Owl Kids</p>
        </footer>
    </body>
    </html>