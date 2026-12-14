<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos | Achadinhos da Josy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lobster&family=Nunito+Sans:wght@400;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('style.css?v=7') ?>">
</head>
<body>
<!--Painel que o administrador tem acesso-->
    <header class="app-header">
        <div class="app-header-content">
            <span class="app-brand">Achadinhos da Josy</span>
            <nav class="app-nav">
                <span class="user-greeting"> Olá, <strong>Admin</strong> </span>
                <a href="<?= base_url('inicio') ?>" class="btn btn-outline"> Ver loja </a>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline"> Sair</a>
            </nav>
        </div>
    </header>

    <main class="admin-products-page">
        <header class="admin-products-header">
            <div>
                <span class="admin-eyebrow">PAINEL ADMINISTRATIVO</span>
                <h1>Gerenciar produtos</h1>
                <p>Organize e acompanhe os achadinhos da loja.</p>
            </div>

            <a href="<?= base_url('admin/produtos/cadastrar') ?>" class="admin-add-button"> + Novo produto </a>
        </header>

        <section class="admin-products-card">
            <div class="admin-products-card-header">
                <div>
                    <h2>Produtos cadastrados</h2>
                    <p>Confira os produtos disponíveis no sistema.</p>
                </div>

                <span class="admin-products-count"> <?= count($produtos) ?> produtos </span>
            </div>

            <!--Verifica se existe ou não produto cadastrado-->
            <?php if (empty($produtos)): ?>
                <div class="admin-empty">
                    <h3>Nenhum produto cadastrado</h3>
                    <p>Comece adicionando seu primeiro achadinho!</p>
                    <a href="<?= base_url('admin/produtos/cadastrar') ?>"> Cadastrar produto </a>
                </div>

            <?php else: ?>
                <div class="admin-table-container">
                    <table class="admin-products-table">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Preço no Pix</th>
                                <th>Outras formas</th>
                                <th>Loja</th>
                                <th>Ações</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($produtos as $produto): ?>
                                <tr>
                                    <td>
                                        <div class="admin-product-info">
                                            <!--Exibe a imagem, nome e descrição quando ela estiver cadastrada -->
                                            <?php if (!empty($produto->imagem)): ?>
                                                <img
                                                    src="<?= base_url('img/' . $produto->imagem) ?>"
                                                    alt="<?= esc($produto->nome) ?>">
                                            <?php endif; ?>
                                            <div>
                                                <strong><?= esc($produto->nome) ?></strong>
                                                <small><?= esc($produto->descricao) ?></small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <strong>
                                            R$ <?= number_format($produto->preco, 2, ',', '.') ?>
                                        </strong>
                                    </td>

                                    <td>
                                        R$ <?= number_format($produto->preco_outros, 2, ',', '.') ?>
                                    </td>

                                    <td><?= esc($produto->loja) ?></td>
                                    <td>
                                        <div class="admin-product-actions">
                                            <a href="<?= base_url('admin/produtos/editar/' . $produto->id) ?>" class="admin-edit-button"> Editar </a>

                                            <a href="<?= base_url('admin/produtos/excluir/' . $produto->id) ?>" class="admin-delete-button" onclick="return confirm('Deseja realmente excluir este produto?')"> Excluir</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
