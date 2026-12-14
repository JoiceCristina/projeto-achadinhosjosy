<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
    <title>Sobre | Achadinhos da Josy</title>
</head>

<body class="sobre-page">
    <main class="sobre-container">
        <a href="<?= base_url('inicio') ?>" class="sobre-brand">
            <span class="sobre-brand-icon">♡</span>
            <span> Achadinhos <small>da Josy</small></span>
        </a>

        <section class="sobre-card">
            <h1>Sobre o Achadinhos da Josy</h1>
            <div class="sobre-foto">
                <img
                    src="<?= base_url('img/foto-josy.jpeg') ?>"
                    alt="Achadinhos da Josy"
                    class="sobre-imagem"
                >
            </div>

            <div class="sobre-secao">
                <h2>Nossa história</h2>
                <p>
                    O Achadinhos da Josy nasceu da ideia de compartilhar
                    descobertas, produtos interessantes e oportunidades
                    que podem fazer a diferença no dia a dia.
                </p>
                <p>
                    Criamos este espaço para reunir indicações e facilitar
                    a busca por produtos que vale a pena conhecer.
                </p>
            </div>

            <div class="sobre-secao">
                <h2>O que fazemos</h2>
                <p>
                    Compartilhamos achadinhos de diferentes categorias,
                    como beleza, moda, casa, tecnologia e acessórios.
                </p>
                <p>
                    Nosso objetivo é apresentar produtos e indicar lojas
                    onde você pode encontrar opções interessantes,
                    tornando suas descobertas mais práticas.
                </p>
            </div>

            <a href="<?= base_url('inicio') ?>" class="sobre-voltar"> ← Voltar para a página inicial </a>
        </section>
    </main>
</body>
</html>
