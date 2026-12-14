<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($produto->nome) ?> | Achadinhos da Josy</title>
    <link rel="stylesheet" href="<?= base_url('style.css?v=8') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Nunito+Sans:wght@400;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="produto-page">
    <header class="pi-header">
        <div class="pi-header-container">
            <a href="<?= base_url('inicio') ?>" class="pi-logo"> Achadinhos <span>da Josy</span></a>

            <nav class="pi-nav">
                <a href="<?= base_url('inicio') ?>">Início</a>
                <a href="<?= base_url('sobre') ?>">Sobre</a>
                <a href="<?= base_url('contatos') ?>">Contatos</a>
            </nav>

            <div class="pi-user-area">
                <span> Olá, <?= esc(service('session')->get('nome') ?? 'Visitante') ?>!</span>
                <a href="<?= base_url('logout') ?>" class="pi-logout">Sair</a>
            </div>
        </div>
    </header>

    <main class="container">
        <!--Agrupaas informações do produto.-->
        <article class="card">
            <h1><?= esc($produto->nome) ?></h1>
            <?php if (!empty($produto->imagem)) : ?>
                <img
                    src="<?= base_url('img/' . $produto->imagem) ?>"
                    alt="<?= esc($produto->nome) ?>"
                    style="width: 100%; max-width: 550px; max-height: 450px; object-fit: contain; border-radius: 15px; margin: 20px 0;">
            <?php endif; ?>
            <h3>Descrição do produto</h3>
            <p><?= nl2br(esc($produto->descricao)) ?></p>

            <div class="pi-product-prices">
                <strong class="pi-product-price-pix">
                    R$ <?= number_format($produto->preco, 2, ',', '.') ?>
                    <small>no Pix</small>
                </strong>

                <span class="pi-product-price-other">
                    R$ <?= number_format($produto->preco_outros, 2, ',', '.') ?>
                    em outras formas de pagamento
                </span>
            </div>

            <p>
                <strong>Loja:</strong> <?= esc($produto->loja) ?>
            </p>

            <!--Envia o usuário para a loja.-->
            <?php if (!empty($produto->link)) : ?>
                <a href="<?= esc($produto->link) ?>" target="_blank" rel="noopener noreferrer" class="pi-product-button"> Acessar loja</a>
            <?php endif; ?>
            <br><br>
            <a href="<?= base_url('inicio') ?>" class="pi-product-button">Voltar ao início </a>
        </article>

    </main>

    <footer class="pi-footer">
        <p> &copy; <?= date('Y') ?> Achadinhos da Josy. Todos os direitos reservados.</p>
    </footer>
</body>
</html>
