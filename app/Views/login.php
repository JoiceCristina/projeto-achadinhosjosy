<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar | Achadinhos da Josy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Nunito+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('style.css?v=3') ?>">
</head>

<body class="auth-page">
    <main class="login-container">
        <section class="login-presentation">
            <a href="<?= base_url('/') ?>" class="login-brand">
                <span class="login-brand-icon">♡</span>
                <span> Achadinhos <small>da Josy</small></span>
            </a>

            <div class="login-presentation-text">
                <span class="login-tag">SEJA BEM-VINDA!</span>
                <h1> Seus achadinhos <span>favoritos</span> estão aqui!</h1>
                <p>
                    Entre na sua conta e descubra produtos incríveis,
                    novidades e ofertas selecionadas com carinho.
                </p>
            </div>

            <div class="login-decoration">
                <span>♡</span>
                <span>✦</span>
                <span>♡</span>
            </div>

            <div class="login-presentation-footer">
                ACHADINHOS SELECIONADOS COM CARINHO
            </div>
        </section>

        <section class="login-form-area">
            <div class="login-form-content">
                <div class="login-mobile-brand"> <span>♡</span> Achadinhos da Josy</div>
                <header class="login-heading">
                    <span class="login-welcome">QUE BOM TER VOCÊ AQUI!</span>
                    <h2>Bem-vinda de volta!</h2>
                    <p>Informe seus dados para acessar sua conta.</p>
                </header>

                <?php if (isset($msg) && $msg) : ?>
                    <div class="alert alert-error" role="alert">
                        <?= esc($msg) ?>
                    </div>
                <?php endif; ?>

                <!--Formulário de login-->
                <form method="POST">
                    <!--Campos de usuario e senha-->
                    <div class="login-form-group">
                        <label for="usuario">Usuário</label>
                        <input type="text" id="usuario" name="usuario" placeholder="Digite seu usuário" autocomplete="username" required>
                    </div>



                    <div class="login-form-group">
                        <label for="senha">Senha</label>
                        <input type="password" id="senha" name="senha" placeholder="Digite sua senha" autocomplete="current-password" required>
                    </div>

                    <button type="submit" class="login-submit">
                        Entrar na minha conta<span>→</span>
                    </button>
                </form>

                <div class="login-divider">
                    <span></span>
                    <small>AINDA NÃO TEM UMA CONTA?</small>
                    <span></span>
                </div>

                <a href="<?= base_url('cadastrar') ?>" class="login-register"> Criar minha conta </a>
                <p class="login-footer-text"> Feito com carinho para você. <span>♡</span> </p>
            </div>
        </section>
    </main>
</body>
</html>