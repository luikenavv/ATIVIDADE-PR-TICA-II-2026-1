<?php
session_start();

if (!isset($_SESSION['registered_user'])) {
    $_SESSION['registered_user'] = [
        'nome' => 'Bernardo Sales',
        'username' => 'BeSales',
        'email' => 'bernardo@unipac.com',
        'senha' => 'Senha123',
        'data_nascimento' => '2000-01-01',
        'genero' => 'Masculino',
        'foto' => 'retrato-em-close-up-de-um-homem-fazendo-uma-cara_1048944-16841972.avif'
    ];
}

if (isset($_SESSION['usuario_logado'])) {
    header('Location: feed.php');
    exit;
}

$erro = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '';
    $senha = trim($_POST['senha'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Digite um e-mail válido.';
    } elseif ($email !== $_SESSION['registered_user']['email']) {
        $erro = 'E-mail não encontrado.';
    } elseif ($senha !== $_SESSION['registered_user']['senha']) {
        $erro = 'Senha inválida.';
    } else {
        $_SESSION['usuario_logado'] = $_SESSION['registered_user'];
        if (!isset($_SESSION['posts'])) {
            $_SESSION['posts'] = [
                [
                    'nome' => 'Renato Abrantes',
                    'username' => 'Renatoabrantes',
                    'foto' => 'close-up-de-um-homem-zangado-fazendo-cara-contra-um-fundo-branco_1048944-20408003.avif',
                    'conteudo' => 'Hoje foi um ótimo dia para estudar programação! 💻',
                    'curtidas' => 14,
                    'comentarios' => 3
                ],
                [
                    'nome' => 'Gabriely',
                    'username' => 'Gabriely',
                    'foto' => 'ana paula.jpg',
                    'conteudo' => 'Alguém aí também está criando um mini feed com HTML e CSS?',
                    'curtidas' => 9,
                    'comentarios' => 1
                ]
            ];
        }
        header('Location: feed.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UniPacGram</title>
    <link rel="stylesheet" href="CSS/index.css">
</head>
<body>
    <div class="page-center">
        <div class="auth-card">
            <h1 class="brand-title">UniPacGram</h1>
            <p class="brand-subtitle">Faça login para acessar seu feed.</p>

            <?php if (!empty($_GET['sucesso'])): ?>
                <div class="message success">Cadastro realizado com sucesso. Agora faça seu login.</div>
            <?php endif; ?>

            <?php if ($erro): ?>
                <div class="message error"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" placeholder="Digite seu email" required>
                    <div class="helper-text">Login manual padrão: bernardo@unipac.com</div>
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="Digite sua senha" required>
                    <div class="helper-text">Senha padrão: Senha123</div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-black">Entrar</button>
                    <a href="cadastro.php" class="btn-secondary">Criar conta</a>
                </div>
            </form>

            <p class="auth-footer">Ainda não tem conta? <a href="cadastro.php">Cadastre-se aqui</a>.</p>
        </div>
    </div>
</body>
</html>
