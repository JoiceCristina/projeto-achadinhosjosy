<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= base_url('style.css') ?>">
    <title>Contatos | Achadinhos da Josy</title>
</head>

<body class="contatos-page">
    <main class="contatos-container">
        <a href="<?= base_url('inicio') ?>" class="contatos-brand">
            <span class="contatos-brand-icon">♡</span>
            <span> Achadinhos <small>da Josy</small> </span>
        </a>

        <div class="contatos-card">
            <h1>Entre em contato!</h1>
            <p class="contatos-descricao">
                Acompanhe o Achadinhos da Josy nas redes sociais e encontre seus produtos favoritos!
            </p>

            <div class="contatos-links">
            <!--Link para entrar no grupo-->
                <a href="https://chat.whatsapp.com/CKd3onhouo00fpZiJGjyEW?s=cl&p=i&iam=2" target="_blank" rel="noopener noreferrer" class="contato-item">
                    <span>☏</span>
                    <div>
                        <strong>WhatsApp</strong>
                        <small>Entre no nosso grupo</small>
                    </div>
                    <span class="contato-seta">→</span>
                </a>


                <!--Link para o Instagram-->
                <a href="https://www.instagram.com/josydanttasss/" target="_blank" rel="noopener noreferrer" class="contato-item">
                    <span>◎</span>
                    <div>
                        <strong>Instagram</strong>
                        <small>Acompanhe nossas novidades</small>
                    </div>
                    <span class="contato-seta">→</span>
                </a>

                <!--Link para o Tiktok-->
                <a href="https://www.tiktok.com/@josydanttasss/" target="_blank" rel="noopener noreferrer" class="contato-item">
                    <span>♪</span>
                    <div>
                        <strong>TikTok</strong>
                        <small>Confira nossos conteúdos</small>
                    </div>
                    <span class="contato-seta">→</span>
                </a>

                <!--Link para vitrine Shoppe-->
                <a href="https://collshp.com/josysoares" target="_blank" rel="noopener noreferrer" class="contato-item">
                    <span>🛍</span>
                    <div>
                        <strong>Shopee</strong>
                        <small>Confira nossos achadinhos</small>
                    </div>
                    <span class="contato-seta">→</span>
                </a>
            </div>

            <a href="<?= base_url('inicio') ?>" class="contatos-voltar"> ← Voltar para a página inicial </a>
        </div>
    </main>
</body>
</html>