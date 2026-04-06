<?php
session_start();

$erros = [];
$dados = [
    'nome' => '',
    'username' => '',
    'email' => '',
    'data_nascimento' => '',
    'genero' => ''
];

function senhaValida(string $senha): bool {
    return preg_match('/^(?=.*[A-Z])(?=.*\d).{6,}$/', $senha) === 1;
}

function dataValida(string $data): bool {
    if (!$data) {
        return false;
    }

    $partes = explode('-', $data);
    if (count($partes) !== 3) {
        return false;
    }

    return checkdate((int)$partes[1], (int)$partes[2], (int)$partes[0]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dados['nome'] = trim($_POST['nome'] ?? '');
    $dados['username'] = trim($_POST['username'] ?? '');
    $dados['email'] = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? '';
    $senha = trim($_POST['senha'] ?? '');
    $confirmacao = trim($_POST['confirmacao_senha'] ?? '');
    $dados['data_nascimento'] = trim($_POST['data_nascimento'] ?? '');
    $dados['genero'] = trim($_POST['genero'] ?? '');

    foreach ($dados as $valor) {
        if ($valor === '') {
            $erros[] = 'Todos os campos devem ser preenchidos.';
            break;
        }
    }

    if (!$dados['email'] || !filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Digite um email válido.';
    }

    if (!senhaValida($senha)) {
        $erros[] = 'A senha deve ter no mínimo 6 caracteres, 1 letra maiúscula e 1 número.';
    }

    if ($senha !== $confirmacao) {
        $erros[] = 'Senha e confirmação de senha devem coincidir.';
    }

    if (!dataValida($dados['data_nascimento'])) {
        $erros[] = 'Digite uma data de nascimento válida.';
    }

    $generosPermitidos = ['Feminino', 'Masculino', 'Outro'];
    if (!in_array($dados['genero'], $generosPermitidos, true)) {
        $erros[] = 'Selecione um gênero válido.';
    }

    if (!$erros) {
        $_SESSION['registered_user'] = [
            'nome' => $dados['nome'],
            'username' => $dados['username'],
            'email' => $dados['email'],
            'senha' => $senha,
            'data_nascimento' => $dados['data_nascimento'],
            'genero' => $dados['genero'],
            'foto' => 'retrato-em-close-up-de-um-homem-fazendo-uma-cara_1048944-16841972.avif'
        ];

        header('Location: index.php?sucesso=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - UniPacGram</title>
    <link rel="stylesheet" href="CSS/cadastro.css">
</head>
<body>
    <div class="page-center">
        <div class="auth-card">
            <h1 class="brand-title">Criar conta</h1>
            <p class="brand-subtitle">Preencha os campos abaixo para se cadastrar.</p>

            <?php if ($erros): ?>
                <div class="message error">
                    <?php foreach ($erros as $erro): ?>
                        <div><?= htmlspecialchars($erro) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nome">Nome completo</label>
                        <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($dados['nome']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="username">Nome de usuário</label>
                        <input type="text" id="username" name="username" value="<?= htmlspecialchars($dados['username']) ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($dados['email']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="data_nascimento">Data de nascimento</label>
                        <input type="date" id="data_nascimento" name="data_nascimento" value="<?= htmlspecialchars($dados['data_nascimento']) ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="senha">Senha</label>
                        <input type="password" id="senha" name="senha" required>
                        <div class="helper-text">Mínimo 6 caracteres, 1 maiúscula e 1 número.</div>
                    </div>

                    <div class="form-group">
                        <label for="confirmacao_senha">Confirmação de senha</label>
                        <input type="password" id="confirmacao_senha" name="confirmacao_senha" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="genero">Gênero</label>
                    <select id="genero" name="genero" required>
                        <option value="">Selecione</option>
                        <?php foreach (['Feminino', 'Masculino', 'Outro'] as $opcao): ?>
                            <option value="<?= $opcao ?>" <?= $dados['genero'] === $opcao ? 'selected' : '' ?>><?= $opcao ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-black">Cadastrar</button>
                    <a href="index.php" class="btn-secondary">Voltar para login</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>