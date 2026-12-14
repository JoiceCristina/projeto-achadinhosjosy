<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
    <title>Achadinhos da Josy</title>
</head>
<body class="pi-page">
    <header class="pi-header">
        <div class="pi-header-content">
            <div class="pi-brand">
                <span class="pi-brand-icon">♡</span>
                <span>Achadinhos <small>da Josy</small></span>
            </div>

            <nav class="pi-nav">
                <a href="<?= base_url('favoritos') ?>">Favoritos ♡</a>
                <a href="<?= base_url('sobre') ?>">Sobre</a>
                <a href="<?= base_url('contatos') ?>">Contatos</a>

                <?php if (session()->get('usuario') === 'admin'): ?>
                    <a href="<?= base_url('admin/produtos') ?>" class="admin-return-button">
                        Painel administrativo
                    </a>
                <?php endif; ?>
            </nav>

            <div class="pi-user">
                <span class="pi-user-icon">♡</span>
                <span>
                    Olá, <strong> <?= esc(service('session')->get('nome') ?? 'Visitante') ?> </strong>
                </span>
                <a href="<?= base_url('logout') ?>" class="pi-logout">Sair</a>
            </div>
        </div>
    </header>

    <main class="pi-main">
        
        <section class="pi-hero">
            <div class="pi-hero-content">
                <span class="pi-hero-tag"> SEU CANTINHO DE OFERTAS FAVORITAS </span>
                <h1> Achadinhos <br> <span>da Josy</span></h1>
                <p>
                    Encontre produtos incríveis, descubra novidades
                    e aproveite ofertas selecionadas com carinho!
                </p>
            </div>

            <div class="pi-hero-visual">
                <div class="pi-hero-circle"></div>
                <div class="pi-hero-bag">
                    <span>♡</span>
                    <strong>Josy</strong>
                </div>

                <span class="pi-hero-star pi-star-one">✦</span>
                <span class="pi-hero-star pi-star-two">✧</span>
                <span class="pi-hero-star pi-star-three">♡</span>
            </div>

            <div class="pi-hero-side-text"> ACHADINHOS SELECIONADOS PARA VOCÊ</div>
        </section>

        <!--Pesquisa por nome e categoria -->
        <section class="pi-section pi-category-section" id="pesquisa-categoria">
            <div class="pi-section-heading">
                <div>
                    <span class="pi-section-label"> ENCONTRE SEU ACHADINHO</span>
                    <h2>O que você está procurando? <span>♡</span></h2>
                    <p>
                        Pesquise pelo nome ou escolha uma categoria
                        para encontrar seus produtos favoritos.
                    </p>
                </div>
            </div>

            <!--Formulário de pesquisa-->
            <form method="GET" action="<?= base_url('inicio') ?>" class="pi-category-form">
                
                <label for="pesquisa"> Nome do produto</label>
                <input type="text" name="pesquisa" id="pesquisa" placeholder="Ex.: hidratante, bolsa, perfume..." value="<?= esc($pesquisa ?? '') ?>">

                <label for="categoria">Categoria</label>
                <select name="categoria" id="categoria">
                    <option value="">Todas as categorias </option>

                    <!--Categorias cadastradas-->
                    <?php if (!empty($categorias)): ?>
                        <?php foreach ($categorias as $categoria): ?>
                            <option
                                value="<?= esc($categoria->id) ?>"<?= !empty($categoriaSelecionada) && $categoriaSelecionada->id == $categoria->id ? 'selected' : '' ?>>
                                <?= esc($categoria->nome) ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>

                <button type="submit" class="pi-category-button"> <span>⌕</span> Pesquisar produtos</button>
            </form>
        </section>

        <!-- Produtos cadastrados -->
        <section class="pi-section pi-products-section" id="produtos">
            <div class="pi-section-heading pi-products-heading">
                <div>
                    <span class="pi-section-label"> ESCOLHIDOS COM CARINHO </span>

                    <!--Altera o título conforme a pesquisa ou categoria selecionada-->
                    <h2>
                        <?php if (!empty($categoriaSelecionada)): ?>
                            <?= esc($categoriaSelecionada->nome) ?>
                        <?php elseif (!empty($pesquisa)): ?>
                            Resultados da pesquisa
                        <?php else: ?>
                            Achadinhos em destaque
                        <?php endif; ?>
                        <span>♡</span>
                    </h2>

                    <!--Exibe uma descrição conforme os filtros selecionados-->
                    <p>
                        <?php if (!empty($pesquisa) && !empty($categoriaSelecionada)): ?>
                            Resultados para "<?= esc($pesquisa) ?>" nesta categoria.
                        <?php elseif (!empty($pesquisa)): ?>
                            Produtos encontrados para "<?= esc($pesquisa) ?>".
                        <?php elseif (!empty($categoriaSelecionada)): ?>
                            Confira os produtos disponíveis nesta categoria.
                        <?php else: ?>
                            Confira alguns produtos que merecem sua atenção.
                        <?php endif; ?>
                    </p>
                </div>
            </div>

            <!--Verifica se existem produtos-->
            <?php if (!empty($produtos)): ?>
                <div class="pi-products-grid">
                    <!-- Percorre os produtos cadastrados -->
                    <?php foreach ($produtos as $produto): ?>
                        <?php
                        // Verifica se o produto está nos favoritos
                        $estaFavoritado = in_array(
                            (int) $produto->id,
                            $favoritos ?? [],
                            true
                        );
                        ?>

                        <!-- Card de cada produto -->
                        <article class="pi-product-card">
                            <!-- Imagem do produto -->
                            <div class="pi-product-image">
                                <span class="pi-product-tag">ACHADINHO </span>
                                <!-- Botão para que adiciona ou remove dos favoritos -->
                                <a
                                    href="<?= base_url('favoritos/alternar/' . $produto->id) ?>"
                                    class="pi-favorite-button <?= $estaFavoritado ? 'is-favorite' : '' ?>"
                                    title="<?= $estaFavoritado ? 'Remover dos favoritos' : 'Adicionar aos favoritos' ?>">
                                    <?= $estaFavoritado ? '♥' : '♡' ?>
                                </a>

                                <!--Exibe a imagem quando estiver cadastrada-->
                                <?php if (!empty($produto->imagem)): ?>
                                    <img src="<?= base_url('img/' . $produto->imagem) ?>" alt="<?= esc($produto->nome) ?>">
                                <?php endif; ?>
                            </div>

    
                            <div class="pi-product-info">
                                <span class="pi-product-category"> <?= esc($produto->loja) ?> </span>
                                <h3> 
                                    <?= esc($produto->nome) ?>
                                </h3>

                                <div class="pi-product-prices">
                                    <!--Preço do pagamento no Pix-->
                                    <strong class="pi-product-price-pix">
                                        R$ <?= number_format($produto->preco, 2, ',', '.') ?>
                                        <small>no Pix</small>
                                    </strong>

                                    <br>

                                    <!--Preço para outras formas de pagamento-->
                                    <span class="pi-product-price-other">
                                        ou R$ <?= number_format($produto->preco_outros, 2, ',', '.') ?>
                                        em outras formas de pagamento
                                    </span>

                                </div>

                                <!-- Link para visualizar tudo do produto -->
                                <a href="<?= base_url('produto/' . $produto->id) ?>" class="pi-product-button"> Ver detalhes → </a>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>

                <!--Mensagem quando nenhum produto é encontrado-->
                <div class="pi-empty-products">
                    <span class="pi-empty-icon">♡</span>
                    <h3>
                        Nenhum produto encontrado!
                    </h3>
                    <p>
                        Não encontramos produtos com os filtros selecionados.
                        Experimente pesquisar outro nome ou escolher outra categoria.
                    </p>
                </div>
            <?php endif; ?>
        </section>

        <footer class="pi-footer">
            <div class="pi-footer-brand">
                Achadinhos <span>da Josy</span>
            </div>
            
            <p>
                Achadinhos selecionados com carinho para você. ♡
            </p> 

            <span> © <?= date('Y') ?> Achadinhos da Josy </span>
        </footer>
    </main>
</body>
</html>
