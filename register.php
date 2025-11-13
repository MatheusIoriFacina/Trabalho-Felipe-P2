<?php
session_start();
require_once 'database.php';

$db = Database::getInstance();

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    if ($nome === '' || $email === '' || $senha === '' || $confirmar === '') {
        $erro = 'Preencha todos os campos.';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'E-mail inválido.';

    } elseif (strlen($senha) < 3) {
        $erro = 'A senha deve ter pelo menos 3 caracteres.';

    } elseif ($senha !== $confirmar) {
        $erro = 'As senhas não coincidem.';

    } else {

        $userCheck = $db->read('users', ['email' => $email]);
        if ($userCheck['count'] > 0) {
            $erro = 'E-mail já cadastrado.';
        } else {

            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $result = $db->create('users', [
                'nome' => $nome,
                'email' => $email,
                'senha' => $hash
            ]);

            
            if ($result['success']) {
                $_SESSION['msg_sucesso'] = 'Cadastro realizado com sucesso! Faça login para continuar.';
                header('Location: login.php');
                exit;
            } else {
                $erro = 'Erro ao cadastrar: ' . $result['message'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="login-container">
        <?php include 'header.php'; ?>
        
        <div class="login-card">
            <h1>Criar Conta</h1>
            <p style="margin-bottom: 25px; color: var(--cinza-texto);">
                Preencha os campos abaixo para se cadastrar
            </p>

            <?php if ($erro): ?>
                <div class="error-message"><?= htmlspecialchars($erro) ?></div>
            <?php endif; ?>

            <form method="POST" autocomplete="off">
                <div class="form-group">
                    <label for="nome">Nome Completo</label>
                    <input type="text" id="nome" name="nome" placeholder="Seu nome" 
                           value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" placeholder="exemplo@email.com" 
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="senha">Senha</label>
                    <input type="password" id="senha" name="senha" placeholder="Mínimo 3 caracteres" required>
                </div>

                <div class="form-group">
                    <label for="confirmar">Confirmar Senha</label>
                    <input type="password" id="confirmar" name="confirmar" placeholder="Repita sua senha" required>
                </div>

                <button type="submit" class="login-button">Cadastrar</button>
            </form>

            <div class="login-footer">
                <p>Já tem uma conta? <a href="login.php">Fazer login</a></p>
            </div>
        </div>
    </div>
</body>
</html>
