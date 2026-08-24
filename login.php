<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="src/styles/style.css">
    <title>Entrar - NewFlix</title>
</head>
<body>
    <div class="netflix-bg">
        <header class="register-header">
            <a href="index.php" class="logo">NEWFLIX</a>
        </header>

        <main class="register-container">
            <form class="register-box" action="login.php" method="post">
                <h1>Entrar</h1>

                <div class="input-group">
                    <input type="email" name="email" value="">
                    <label for="email">E-mail</label>
                    <span class="invalid-feedback"></span>
                </div>

                <div class="input-group">
                    <input type="password" name="password" value="">
                    <label for="password">Senha</label>
                    <span class="invalid-feedback"></span>
                </div>

                <button type="submit" class="register-btn">Entrar</button>

                <div class="login-options">
                    <label class="checkbox-group remember-group">
                        <input type="checkbox" name="remember">
                        <span>Lembre-se de mim</span>
                    </label>
                    <a href="#" class="help-link">Precisa de ajuda?</a>
                </div>

                <p class="login-redirect">Novo por aqui? <a href="index.php">Assine agora</a>.</p>
            </form>
        </main>
    </div>
</body>
</html>
