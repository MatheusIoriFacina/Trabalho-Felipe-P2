<?php
require_once 'auth.php';
require_once 'database.php';

$db = Database::getInstance()->getConnection();


$stmt = $db->query("SELECT COUNT(*) FROM produtos");
$totalProdutos = $stmt->fetchColumn();



$noticias = [
    "Palmeiras lidera o Brasileirão com 68 pontos!",
    "Com muitos desfalques pela Data FIFA, Palmeiras enfrenta o Santos em plena Vila Belmiro neste sábado!",
    "Flaco López é liberado pela Argentina e pode enfrentar o Santos neste sábado!",
    "Andreas Pereira recebe o terceiro cartão amarelo e está suspenso no jogo contra o Santos!",
    "Vitor Roque é convocado pela seleção brasileira e já se apresenta junto ao elenco!"
];


$noticiaAleatoria = $noticias[array_rand($noticias)];
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Avanti Palestra</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .dashboard-header {
            text-align: center;
            margin-bottom: 25px;
        }

        .report-section {
            margin-top: 30px;
            background: #f1f8f2;
            border: 1px solid var(--verde-claro);
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 3px 10px var(--sombra-suave);
        }

        .report-section h2 {
            color: var(--verde-principal);
            margin-bottom: 15px;
        }

        .report-value {
            font-size: 3.5em;
            font-weight: bold;
            color: var(--verde-claro);
            margin-bottom: 10px;
        }

        .news-section {
            margin-top: 40px;
            padding: 20px;
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 3px 10px var(--sombra-suave);
        }

        .news-section h3 {
            color: var(--verde-principal);
            margin-bottom: 10px;
        }

        .news-content {
            font-size: 1.1em;
            color: var(--cinza-texto);
            font-weight: 500;
        }

        .links {
            margin-top: 25px;
        }

        .divider {
            height: 1px;
            background: #ccc;
            margin: 25px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php include 'header.php'; ?>

        <div class="dashboard-header">
            <h1>Bem-vindo(a), <?= htmlspecialchars($_SESSION['user_name']) ?> 👋</h1>
            <p>Gerencie os produtos e acompanhe as notícias do nosso verdão!</p>
        </div>

        <div class="report-section">
            <h2>Relatório Geral</h2>
            <p class="report-value"><?= $totalProdutos ?></p>
            <p>Itens cadastrados no sistema</p>
        </div>

        <div class="links">
            <a href="produtos.php" class="btn">Gerenciar Produtos</a>
            <a href="logout.php" class="btn btn-danger">Sair</a>
        </div>

        <div class="divider"></div>

        <div class="news-section">
            <h3>📰 Últimas Notícias</h3>
            <p class="news-content"><?= htmlspecialchars($noticiaAleatoria) ?></p>
        </div>
    </div>
</body>
</html>
