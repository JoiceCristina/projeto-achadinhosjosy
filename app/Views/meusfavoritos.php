<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
    <title>Meus Favoritos | Achadinhos da Josy</title>
</head>

<body class="fav-page">
    <header class="fav-header">
        <a href="<?= base_url('inicio') ?>" class="fav-logo"> Achadinhos da Josy </a>
        <nav>
            <a href="<?= base_url('inicio') ?>">Início</a>
            <a href="<?= base_url('sobre') ?>">Sobre</a>
            <a href="<?= base_url('contatos') ?>">Contatos</a>
            <a href="<?= base_url('logout') ?>">Sair</a>
        </nav>
    </header>

    <main class="fav-container">
        <div class="fav-heading">
            <h1>Meus Favoritos <span>♥</span></h1>
            <p>Seus achadinhos preferidos estão aqui!</p>
        </div>
        <!--Verifica se existe produtos favoritados-->
        <?php if (!empty($produtos)): ?>
            <div class="fav-grid">
                <!--Percorre a lista de favoritos-->
                <?php foreach ($produtos as $produto): ?>

                    <article class="fav-card">
                        <!--Link para ver os detalhes do produto-->
                        <a href="<?= base_url('produto/' . $produto->id) ?>"
                           class="fav-image-link">
                            <?php if (!empty($produto->imagem)): ?>
                                <img
                                    src="<?= base_url('img/' . $produto->imagem) ?>"
                                    alt="<?= esc($produto->nome) ?>">
                            <?php else: ?>

                                <div class="fav-no-image">
                                    Imagem indisponível
                                </div>
                            <?php endif; ?>
                        </a>

                        <!--Informações do produto-->
                        <div class="fav-info">
                            <h3><?= esc($produto->nome) ?></h3>
                            <p class="fav-price">
                                Pix: R$ <?= number_format($produto->preco, 2, ',', '.') ?>
                            </p>

                            <p class="fav-other-price">
                                Outras formas: R$
                                <?= number_format($produto->preco_outros, 2, ',', '.') ?>
                            </p>

                            <a href="<?= base_url('produto/' . $produto->id) ?>" class="fav-details-button">
                                Ver detalhes
                            </a>

                            <!--Botão para remover o produto dos favoritos-->
                            <a href="<?= base_url('favoritos/alternar/' . $produto->id) ?>" class="fav-remove-button" onclick="return confirm('Deseja remover este produto dos favoritos?')"> ♥ Remover dos favoritos </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <!--Mensagem quando não existe favoritos-->
            <div class="fav-empty">
                <span>♡</span>
                <h2>Você ainda não tem favoritos!</h2>
                <p>Explore nossos produtos e salve seus achadinhos preferidos.</p>
                <!--Link para voltar à loja-->
                <a href="<?= base_url('inicio') ?>"> Explorar produtos 
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
