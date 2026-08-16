<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="src/styles/style.css">
    <title>Cadastre-se - NewFlix</title>
</head>
<body>
    <div class="netflix-bg">
        <header class="register-header">
            <a href="index.php" class="logo">NEWFLIX</a>
        </header>

        <main class="register-container">
            <form class="register-box" action="" method="POST">
                <h1>Cadastre-se</h1>
                <p class="subtitle">Assista onde quiser. Cancele quando quiser.</p>

                <div class="input-group">
                    <input type="text" id="fullname" name="fullname" placeholder=" " required>
                    <label for="fullname">Nome completo</label>
                </div>

                <div class="input-group">
                    <input type="email" id="email" name="email" placeholder=" " required>
                    <label for="email">E-mail</label>
                </div>

                <div class="input-group">
                    <input type="password" id="password" name="password" placeholder=" " required>
                    <label for="password">Senha</label>
                </div>

                <div class="input-group">
                    <input type="password" id="confirm_password" name="confirm_password" placeholder=" " required>
                    <label for="confirm_password">Confirmar senha</label>
                </div>

                <label class="checkbox-group">
                    <input type="checkbox" name="terms" required>
                    <span>Eu concordo com os <a href="#">Termos de Uso</a> e a <a href="#">Política de Privacidade</a>.</span>
                </label>

                <button type="submit" class="register-btn">Continuar</button>

                <p class="login-redirect">Já tem uma conta? <a href="#">Entre agora</a>.</p>
            </form>
        </main>
    </div>
</body>
</html>
