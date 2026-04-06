<?php
session_start();

if (!isset($_SESSION['usuario_logado'])) {
    header('Location: index.php');
    exit;
}

if (!isset($_SESSION['posts'])) {
    $_SESSION['posts'] = [];
}

$erroPost = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['sair'])) {
        session_destroy();
        header('Location: index.php');
        exit;
    }

    $conteudo = trim($_POST['conteudo'] ?? '');

    if ($conteudo === '') {
        $erroPost = 'O campo de post não pode estar vazio.';
    } else {
        array_unshift($_SESSION['posts'], [
            'nome' => $_SESSION['usuario_logado']['nome'],
            'username' => $_SESSION['usuario_logado']['username'],
            'foto' => $_SESSION['usuario_logado']['foto'],
            'conteudo' => $conteudo,
            'curtidas' => 0,
            'comentarios' => 0
        ]);

        header('Location: feed.php');
        exit;
    }
}

$usuario = $_SESSION['usuario_logado'];
$posts = $_SESSION['posts'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feed - UniPacGram</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet" />
</head>
<body>
    <div class="container">
        <nav class="sidebar">
            <a href="feed.php" class="nav-item" title="Início"><span class="material-symbols-outlined icon-fill">home</span></a>
            <a href="index.php" class="nav-item" title="Login"><span class="material-symbols-outlined">login</span></a>
            <a href="cadastro.php" class="nav-item icon-blue" title="Cadastro"><span class="material-symbols-outlined icon-fill">person_add</span></a>
            <a href="#novo-post" class="nav-item" title="Nova Postagem"><span class="material-symbols-outlined">add_circle</span></a>
        </nav>

        <main class="main-content">
            <section class="top-section">
                <div class="profile-header">
                    <div class="profile-info">
                        <img src="<?= htmlspecialchars($usuario['foto']) ?>" alt="Foto de perfil" class="avatar">
                        <div class="user-details">
                            <span class="name"><?= htmlspecialchars($usuario['nome']) ?></span>
                            <span class="username">@<?= htmlspecialchars($usuario['username']) ?></span>
                        </div>
                    </div>
                    <form method="post" action="">
                        <button type="submit" name="sair" value="1" class="btn-black">Sair</button>
                    </form>
                </div>

                <?php if ($erroPost): ?>
                    <div class="message error"><?= htmlspecialchars($erroPost) ?></div>
                <?php endif; ?>

                <form class="post-form" method="post" action="" id="novo-post">
                    <textarea name="conteudo" placeholder="Digite aqui seus pensamentos!" class="post-input"></textarea>
                    <button type="submit" class="btn-black">Postar</button>
                </form>
            </section>

            <section class="feed">
                <?php if (!$posts): ?>
                    <div class="feed-empty">Ainda não há publicações no feed.</div>
                <?php endif; ?>

                <?php foreach ($posts as $index => $post): ?>
                    <div class="post-block">
                        <div class="post-header">
                            <img src="<?= htmlspecialchars($post['foto']) ?>" alt="Foto de <?= htmlspecialchars($post['nome']) ?>" class="avatar-small">
                            <span class="post-name"><?= htmlspecialchars($post['nome']) ?></span>
                            <span class="post-username">@<?= htmlspecialchars($post['username']) ?></span>
                        </div>
                        <span class="post-content"><?= htmlspecialchars($post['conteudo']) ?></span>

                        <div class="post-actions">
                            <button class="action-btn like-btn" type="button" data-post-id="<?= $index ?>">
                                <span class="material-symbols-outlined icon-heart">favorite</span>
                                <strong class="like-count"><?= (int)$post['curtidas'] ?></strong>
                                <span>curtidas</span>
                            </button>
                            <span class="dot">•</span>
                            <button class="action-btn" type="button">
                                <span class="material-symbols-outlined">chat_bubble</span>
                                <span><?= (int)$post['comentarios'] ?> comentários</span>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </section>
        </main>
    </div>

    <script src="JS/script.js"></script>
</body>
</html>
