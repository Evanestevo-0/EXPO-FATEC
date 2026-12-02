<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thriven</title>
    <!-- Caminho absoluto direto do servidor para o CSS funcionar em qualquer pasta -->
    <link rel="stylesheet" href="/Tonitrus/Chikage.css">
</head>
<body>

    <div class="header">
        <div class="logo">
            <!-- Vai sempre para http://localhost/Tonitrus/EldenSworld.php -->
            <a href="/Tonitrus/EldenSworld.php"><h1>Thriven</h1></a>
        </div>
        <div class="search">
            <!-- SOLUÇÃO DEFINITIVA: O navegador vai disparar a busca sempre em http://localhost/Tonitrus/search.php -->
            <form action="/Tonitrus/search.php" method="GET" class="search">
                <input type="text" name="q" placeholder="busca" value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>" required>
            </form>
        </div>
        <div class="perfil">
            <h1>perfil</h1>
        </div>
    </div>

    <div class="resultados">
        <?php
        ini_set('display_errors', 1);
        error_reporting(E_ALL);

        function removerAcentos($string) {
            return preg_replace(
                ['/[áàâãä]/u', '/[éèêë]/u', '/[íìîï]/u', '/[óòôõö]/u', '/[úùûü]/u', '/[ç]/u'],
                ['a', 'e', 'i', 'o', 'u', 'c'],
                $string
            );
        }

        if (isset($_GET['q'])) {
            $termoOriginal = $_GET['q']; 
            $termo = trim(strtolower($termoOriginal));
            $termoSemAcento = removerAcentos($termo);

            $paginas = [
                'ornamental' => 'EldenSworld2.php',
                'decoracao'  => 'EldenSworld2.php',
            ];

            if (array_key_exists($termoSemAcento, $paginas)) {
                $arquivoDestino = $paginas[$termoSemAcento];
                
                echo "<h2>Resultado para: \"" . htmlspecialchars($termoOriginal) . "\"</h2>";
                echo "<br>";
                echo "<p>Clique no link para acessar:</p>";
                echo "<br>";
                
                // Link absoluto para a subpasta categorias do seu projeto
                echo "<a href='/Tonitrus/categorias/" . $arquivoDestino . "'>" . ucfirst($termo) . "</a>";
            } else {
                echo "<h2>Página não encontrada</h2>";
                echo "<br>";
                echo "<p>Nenhum resultado foi encontrado para: <strong>" . htmlspecialchars($termoOriginal) . "</strong></p>";
                echo "<br>";
                echo "<a href='/Tonitrus/EldenSworld.php'>voltar para pagina inicial</a>";
            }
        } else {
            echo "<p>Digite uma palavra-chave acima para buscar</p>";
        }
        ?>
    </div>

    <!-- Caminho absoluto direto do servidor para o JS funcionar em qualquer pasta -->
    <script src="/Tonitrus/JOJO.js"></script>
</body>
</html>
