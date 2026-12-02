<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Cadastre-se | Achadinhos da Josy</title>
</head>

<body class="auth-page">
    <main class="auth-card">

        <header class="auth-header">
            <h1>Criar Conta</h1>
            <p>Preencha os campos abaixo para se cadastrar e ficar por dentro de tudo.</p>
        </header>

        <!-- Exemplo de mensagem de alerta (classes disponíveis: alert-success, alert-error, alert-info) -->
        <?php if ($msg) : ?>
            <div class="alert alert-error" role="alert">
                <?php echo $msg ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="nome">Nome completo</label>
                <input
                    type="text"
                    id="nome"
                    name="nome"
                    placeholder="Digite seu nome completo"
                    required>
            </div>

            <div class="form-group">
                <label for="usuario">Usuário</label>
                <input
                    type="text"
                    id="usuario"
                    name="usuario"
                    placeholder="Escolha um nome de usuário"
                    required>
            </div>

            <div class="form-group">
                <label for="data_nascimento">Data de nascimento</label>
                <input
                    type="date"
                    id="data_nascimento"
                    name="data_nascimento" required>
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input
                    type="password"
                    id="senha"
                    name="senha"
                    placeholder="Crie uma senha"
                    required>
            </div>

            <div class="form-group">
                <label for="confirmar_senha">Confirmar senha</label>
                <input
                    type="password"
                    id="confirmar_senha"
                    name="confirmar_senha"
                    placeholder="Digite a senha novamente"
                    required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Cadastrar</button>
        </form>

        <footer class="auth-footer">
            <p>Já possui conta? <a href="<?php echo base_url('login') ?>">Voltar para o login</a></p>
        </footer>
    </main>
</body>

</html>