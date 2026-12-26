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
        .privacidade p {
            margin-bottom: 0.75rem;
        }
        .privacidade strong {
            font-weight: 700;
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
        <p>Atualizada em 26/12/2026</p>
        <p>A Weagles Tech é operada por <strong><?= htmlspecialchars(WEAGLES_NOME_EMPRESARIAL) ?></strong>, CNPJ <strong><?= htmlspecialchars(WEAGLES_CNPJ) ?></strong>.</p>

        <h2>Formulário de diagnóstico comercial</h2>
        <p>Ao enviar o formulário, você fornece nome, e-mail, telefone e informações sobre o seu negócio. A Weagles Tech registra essas informações no CRM para atender ao pedido de diagnóstico. A equipe pode entrar em contato pelo WhatsApp informado.</p>

        <h2>Sessão e medição de campanhas</h2>
        <p>O site usa um cookie de sessão para manter a navegação. Quando o Pixel da Meta está habilitado, ele recebe eventos de visualização de página e de envio do formulário para medir campanhas. Na página inicial, você pode ver os detalhes e <a href="/privacidade.html">recusar a medição</a>.</p>

        <h2>Integração com marketplaces</h2>
        <p>A Weagles Tech conecta lojas do TikTok Shop, do Mercado Livre e de outros marketplaces ao sistema de gestão do lojista. A conexão só acontece depois que o lojista autoriza.</p>
        <p><strong>Dados que tratamos:</strong> dados da loja, produtos, estoque e pedidos, além de nome, CPF ou CNPJ, endereço de entrega e, quando o marketplace informa, telefone do comprador.</p>
        <p><strong>Para que usamos:</strong> registrar o pedido, controlar o estoque, emitir a nota fiscal, informar o envio e tratar cancelamentos, devoluções e reembolsos. Não vendemos esses dados nem os usamos para publicidade.</p>
        <p><strong>De quem é a decisão:</strong> o lojista é o responsável pelos dados dos seus compradores. A Weagles Tech trata esses dados em nome dele.</p>
        <p><strong>Com quem compartilhamos:</strong> com o próprio lojista, o marketplace de origem, a Secretaria da Fazenda, para a nota fiscal, e os fornecedores de hospedagem e cópia de segurança.</p>

        <h2>Onde os dados ficam e como são protegidos</h2>
        <p>Os servidores da integração ficam nos Estados Unidos, e a equipe acessa do Brasil. Usamos conexão criptografada, acesso restrito e credenciais dos marketplaces criptografadas.</p>

        <h2>Por quanto tempo guardamos</h2>
        <p>Quando uma loja se desconecta, apagamos as chaves de acesso na hora e os demais dados da integração depois de 30 dias. As vendas, os clientes ligados a elas e as notas fiscais continuam no sistema do lojista, que é o responsável por esses dados. Quando o lojista encerra o contrato com a Weagles Tech, os dados são entregues a ele e excluídos, exceto o que a lei obriga a guardar. As cópias de segurança expiram no ciclo normal.</p>

        <h2>Seus direitos</h2>
        <p>Você pode pedir confirmação do tratamento, acesso, correção, exclusão e informações sobre o compartilhamento dos seus dados. Se você comprou em uma loja integrada, também pode falar diretamente com ela.</p>

        <h2>Encarregado de dados</h2>
        <p><?= htmlspecialchars(WEAGLES_ENCARREGADO_NOME) ?>, <a href="mailto:<?= htmlspecialchars(WEAGLES_ENCARREGADO_EMAIL) ?>"><?= htmlspecialchars(WEAGLES_ENCARREGADO_EMAIL) ?></a></p>
        <p><a href="/">Voltar para a página inicial</a></p>
    </main>
</body>
</html>
