<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produto | Achadinhos da Josy</title>
    <link rel="stylesheet" href="<?= base_url('style.css?v=6') ?>">
</head>

<body>
<!--Formulário do cadastro de produtos, que só o administrador tem acesso-->
    <header class="app-header">
        <div class="app-header-content">
            <span class="app-brand">Achadinhos da Josy</span>
            <nav class="app-nav">
                <span class="user-greeting">
                    Olá, <strong><?= esc(service('session')->get('nome')) ?></strong>
                </span>
                <a href="<?= base_url('logout') ?>" class="btn btn-outline">
                    Sair
                </a>
            </nav>
        </div>
    </header>

    <main class="app-main">
        <section class="dashboard-card">
            <span class="status-badge">Painel administrativo</span>
            <!--Verificação do produto editado ou cadastrado -->
            <?php if (isset($produto)): ?>
                <h1>Editar produto</h1>
                <p>Atualize as informações do produto cadastrado.</p>
            <?php else: ?>
                <h1>Cadastrar produto</h1>
                <p>Adicione um novo achadinho à sua loja.</p>
            <?php endif; ?>

            <?php if (!empty($msg)): ?>
                <p><?= esc($msg) ?></p>
            <?php endif; ?>

            <!--Formulário para cadastro ou edição -->
            <form
                action="<?= isset($produto)? base_url('admin/produtos/editar/' . $produto->id) : base_url('admin/produtos/cadastrar') ?>"
                method="post"
                enctype="multipart/form-data">
                <?= csrf_field() ?>

            <!--Campos do formulário-->
                <label for="nome">Nome do produto</label>
                <input type="text" id="nome" name="nome" value="<?= isset($produto) ? esc($produto->nome) : '' ?>" required>

                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" rows="4"><?= isset($produto) ? esc($produto->descricao) : '' ?></textarea>

                <label for="categoria_id">Categoria</label>
                <select id="categoria_id" name="categoria_id" required>
                    <option value="">Selecione uma categoria</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option
                            value="<?= esc($categoria->id) ?>"
                            <?= isset($produto) && $produto->categoria_id == $categoria->id ? 'selected' : '' ?>>
                            <?= esc($categoria->nome) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="preco">Preço no Pix (R$)</label>
                <input type="number" id="preco" name="preco" step="0.01" min="0" placeholder="Ex.: 89.90"
                    value="<?= isset($produto) ? esc($produto->preco) : '' ?>" required>

                <label for="preco_outros">Preço em outras formas de pagamento (R$)</label>
                <input type="number" id="preco_outros" name="preco_outros" step="0.01" min="0" placeholder="Ex.: 99.90" value="<?= isset($produto) ? esc($produto->preco_outros) : '' ?>" required>

                <label for="imagem">Imagem do produto</label>
                <input type="file" id="imagem" name="imagem" accept="image/*">
                <?php if (isset($produto) && !empty($produto->imagem)): ?>
                    <p>Imagem atual:</p>
                    <img src="<?= base_url('img/' . $produto->imagem) ?>" alt="<?= esc($produto->nome) ?>" width="120">
                <?php endif; ?>

                <label for="loja">Loja</label>
                <input type="text" id="loja" name="loja" value="<?= isset($produto) ? esc($produto->loja) : '' ?>">

                <label for="link">Link do produto</label>
                <input type="url" id="link" name="link" value="<?= isset($produto) ? esc($produto->link) : '' ?>">

                <button type="submit" class="btn">
                    <?= isset($produto) ? 'Salvar alterações' : 'Cadastrar produto' ?>
                </button>

                <a href="<?= base_url('admin/produtos') ?>" class="btn btn-outline">
                    Voltar
                </a>
            </form>
        </section>
    </main>
</body>
</html>
