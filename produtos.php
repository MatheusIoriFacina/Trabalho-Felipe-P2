<?php 
require_once 'auth.php';
require_once 'database.php';

$db = Database::getInstance();

$action = $_GET['action'] ?? 'list';
$msg = $_GET['msg'] ?? '';
$message = '';

if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = floatval($_POST['preco'] ?? 0);

    if ($nome === '' || $descricao === '') {
        $message = 'Nome e descrição são obrigatórios.';
    } elseif ($preco <= 0) {
        $message = 'O preço deve ser maior que zero.';
    } else {
        $res = $db->create('produtos', [
            'nome' => $nome,
            'descricao' => $descricao,
            'preco' => $preco
        ]);

        header('Location: produtos.php?msg=' . urlencode($res['message']));
        exit;
    }
}

if ($action === 'edit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = floatval($_POST['preco'] ?? 0);

    if ($nome === '' || $descricao === '') {
        $message = 'Nome e descrição são obrigatórios.';
    } elseif ($preco <= 0) {
        $message = 'O preço deve ser maior que zero.';
    } else {
        $res = $db->update('produtos', [
            'nome' => $nome,
            'descricao' => $descricao,
            'preco' => $preco
        ], ['id' => $id]);

        header('Location: produtos.php?msg=' . urlencode($res['message']));
        exit;
    }
}

if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $res = $db->delete('produtos', ['id' => $id]);
    header('Location: produtos.php?msg=' . urlencode($res['message']));
    exit;
}
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Avanti Palestra - Produtos</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .header p {
            font-weight: 500;
        }
        .header a {
            color: var(--vermelho-detalhe);
            text-decoration: none;
            font-weight: bold;
        }
        .header a:hover {
            text-decoration: underline;
        }
        .form-container {
            background: #f9f9f9;
            border-radius: 12px;
            padding: 25px;
            text-align: left;
            box-shadow: 0 3px 10px var(--sombra-suave);
            margin-top: 20px;
        }
        .form-container label {
            color: var(--verde-principal);
            font-weight: 600;
        }
        .form-container input,
        .form-container textarea {
            margin-top: 8px;
        }
        .actions {
            margin-top: 20px;
            text-align: center;
        }
        .message {
            margin-bottom: 20px;
        }
        .btn {
            margin: 3px;
        }
    </style>
</head>

<body>
<div class="container">
    <?php include 'header.php'; ?>

    <div class="header">
        <p>Olá, <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong></p>
        <a href="logout.php">Sair</a>
    </div>

    <h1>Gerenciamento de Produtos</h1>

    <?php if ($msg): ?>
        <div class="message success"><?= htmlspecialchars($msg) ?></div>
    <?php elseif ($message): ?>
        <div class="message error-message"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php
    if ($action === 'list') {
        $res = $db->read('produtos', [], null, null);
        $produtos = $res['data'] ?? [];
        ?>
        <div class="actions">
            <a href="?action=create_form" class="btn">+ Novo Produto</a>
            <a href="dashboard.php" class="btn btn-danger">⬅ Voltar</a>
        </div>

        <table>
            <tr>
                <th>Nome</th>
                <th>Descrição</th>
                <th>Preço (R$)</th>
                <th>Ações</th>
            </tr>

            <?php if (!empty($produtos)): ?>
                <?php foreach ($produtos as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['nome']) ?></td>
                        <td><?= htmlspecialchars($p['descricao']) ?></td>
                        <td><?= number_format($p['preco'], 2, ',', '.') ?></td>
                        <td>
                            <a href="?action=edit_form&id=<?= $p['id'] ?>" class="btn">Editar</a>
                            <form method="post" action="?action=delete" style="display:inline" onsubmit="return confirm('Quer excluir o produto memo? :(');">
                                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                <button type="submit" class="btn btn-danger">Excluir</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4">Nenhum produto cadastrado.</td></tr>
            <?php endif; ?>
        </table>
        <?php
    }

    if ($action === 'create_form') {
        ?>
        <div class="form-container">
            <h2>Novo Produto</h2>
            <form method="POST" action="?action=create">
                <div class="form-group">
                    <label>Nome:</label>
                    <input type="text" name="nome" required>
                </div>

                <div class="form-group">
                    <label>Descrição:</label>
                    <textarea name="descricao" rows="3" required></textarea>
                </div>

                <div class="form-group">
                    <label>Preço:</label>
                    <input type="number" name="preco" step="0.01" min="0.01" required>
                </div>

                <div class="actions">
                    <button type="submit" class="btn">Salvar</button>
                    <a href="produtos.php" class="btn btn-danger">Cancelar</a>
                </div>
            </form>
        </div>
        <?php
    }

    if ($action === 'edit_form') {
        $id = intval($_GET['id'] ?? 0);
        $res = $db->read('produtos', ['id' => $id]);
        $p = $res['data'][0] ?? null;

        if (!$p) {
            echo '<p>Produto não encontrado.</p>';
        } else {
            ?>
            <div class="form-container">
                <h2>Editar Produto</h2>
                <form method="POST" action="?action=edit">
                    <input type="hidden" name="id" value="<?= $p['id'] ?>">

                    <div class="form-group">
                        <label>Nome:</label>
                        <input type="text" name="nome" value="<?= htmlspecialchars($p['nome']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Descrição:</label>
                        <textarea name="descricao" rows="3" required><?= htmlspecialchars($p['descricao']) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Preço:</label>
                        <input type="number" name="preco" step="0.01" min="0.01" value="<?= htmlspecialchars($p['preco']) ?>" required>
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn">Salvar Alterações</button>
                        <a href="produtos.php" class="btn btn-danger">Cancelar</a>
                    </div>
                </form>
            </div>
            <?php
        }
    }
    ?>
</div>
</body>
</html>
