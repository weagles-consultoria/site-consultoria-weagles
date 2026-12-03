<?php require_once __DIR__ . '/../php/identificacao.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Política de Privacidade | Weagles</title>
    <link rel="icon" type="image/png" href="/image/favicon-weagles.png">
    <link rel="stylesheet" href="/style/reset1.css">
    <link rel="stylesheet" href="/style/home.css">
    <style>
        .privacidade {
            max-width: 700px;
            margin: 0 auto;
            padding: clamp(1.5rem, 6vw, 4rem) 1.25rem;
            line-height: 1.65;
            overflow-wrap: anywhere;
        }
        .privacidade img {
            width: min(10rem, 100%);
            margin-bottom: 1.5rem;
        }
        .privacidade h1 {
            font-size: clamp(1.85rem, 5vw, 2.5rem);
            line-height: 1.2;
            margin: 1.5rem 0 0.75rem;
        }
        .privacidade h2 {
            font-size: 1.2rem;
            margin: 1.5rem 0 0.3rem;
        }
        .privacidade a {
            color: #b9d7ff;
            text-decoration: underline;
            text-underline-offset: 3px;
        }
    </style>
</head>
<body>
    <main class="privacidade">
        <a href="/" aria-label="Página inicial da Weagles">
            <img src="/image/nova-logo-weagles.png" alt="Weagles">
        </a>
        <h1>Política de Privacidade</h1>
        <p>A página de consultoria da Weagles é operada por <strong><?= htmlspecialchars(WEAGLES_NOME_EMPRESARIAL) ?></strong>, CNPJ <strong><?= htmlspecialchars(WEAGLES_CNPJ) ?></strong>.</p>

        <h2>Formulário de diagnóstico comercial</h2>
        <p>Ao enviar o formulário, você fornece nome, e-mail, telefone e informações sobre o seu negócio. A Weagles registra essas informações no CRM para atender ao pedido de diagnóstico. A equipe pode entrar em contato pelo WhatsApp informado.</p>

        <h2>Sessão e medição de campanhas</h2>
        <p>O site usa um cookie de sessão para manter a navegação. Quando o Pixel da Meta está habilitado, ele recebe eventos de visualização de página e de envio do formulário para medir campanhas.</p>

        <h2>Contato sobre privacidade</h2>
        <p>Para pedir informações sobre o tratamento, consultar ou corrigir seus dados, escreva para <a href="mailto:<?= htmlspecialchars(WEAGLES_EMAIL_CONTATO) ?>"><?= htmlspecialchars(WEAGLES_EMAIL_CONTATO) ?></a>.</p>
        <p><a href="/">Voltar para a página inicial</a></p>
    </main>
</body>
</html>
