<?php 
    require 'index.form.php';
?>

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
            <form class="register-box" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <h1>Cadastre-se</h1>
                <p class="subtitle">Assista onde quiser. Cancele quando quiser.</p>

                <div class="input-group">
                    <input type="text" name="name" class="<?php echo (!empty($name_error)) ? 'is-invalid' : ''; ?>" value="<?php echo $name ?>">
                    <label for="fullname">Nome completo</label>
                    <span class="invalid-feedback"><?php echo $name_error; ?></span>
                </div>

                <div class="input-group">
                    <input type="email" name="email" class="<?php echo (!empty($email_error)) ? 'is-invalid' : ''; ?>" value="<?php echo $email ?>">
                    <label for="email">E-mail</label>
                    <span class="invalid-feedback"><?php echo $email_error; ?></span>
                </div>

                <div class="input-group">
                    <input type="password" name="password" class="<?php echo (!empty($password_error)) ? 'is-invalid' : ''; ?>" value="<?php echo $password ?>">
                    <label for="password">Senha</label>
                    <span class="invalid-feedback"><?php echo $password_error; ?></span>
                </div>

                <div class="input-group">
                    <input type="password" id="confirm_password" name="confirm_password" class="<?php echo (!empty($confirm_password_error)) ? 'is-invalid' : ''; ?>" value="<?php echo $confirm_password ?>">
                    <label for="confirm_password">Confirmar senha</label>
                    <span class="invalid-feedback"><?php echo $confirm_password_error; ?></span>
                </div>

                <label class="checkbox-group">
                    <input type="checkbox" name="terms" >
                    <span>Eu concordo com os <a href="#">Termos de Uso</a> e a <a href="#">Política de Privacidade</a>.</span>
                </label>

                <button type="submit" class="register-btn">Continuar</button>

                <p class="login-redirect">Já tem uma conta? <a href="login.php">Entre agora</a>.</p>
            </form>
        </main>
    </div>
</body>
</html>
