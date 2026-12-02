<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thriven</title>
    <link rel= "stylesheet" href= "../Chikage.css">
</head>

<body>
    <div class="header">
        <div class="logo">
            <a href="../EldenSworld.php">
            <h1>Thriven</h1>
            </a>
        </div>
        
        <div class="search">
            <form action="/Tonitrus/search.php" method="GET" class="search">
                <input type="text" name="q" placeholder="busca" required>
            </form>
        </div>
        
        <div class="perfil">
            <h1>perfil</h1>
        </div>
    </div>

    <div class="foto">
        <img src="../PAXTA/images.jpg" alt="planta" class= "minha-imagem">
        <img src="../PAXTA/sla.jpg" alt="planta2" class= "minha-imagem2">
        
    </div>
    <div class="categorias">
        <a href="../EldenSworld.php">
        <h2 class="destacada">Ornamental</h2>
        </a>

        <button id="escuro">Modo Escuro</button>

        <script src="../JOJO.js"></script>

        <h2>Sobre</h2>
    </div>

    <div class="main">
        <div class="painel-pla">
            <a href="categorias/EldenSworld2.php">
                <h2>Zamioculca</h2>
                <img src="../PAXTA/Zamioculca.jpg" alt="Zamioculca" class= "ctgimg">
            </a>
                <div class="desc">
                    <p>A Zamioculca (nome científico Zamioculcas zamiifolia), também conhecida popularmente como planta-Zuzu ou planta da fortuna, é uma das plantas de interior mais resistentes e fáceis de cuidar. Originária da África Oriental, ela se adaptou perfeitamente a ambientes fechados por sua capacidade de sobreviver em condições que matariam a maioria das outras plantas.</p>
                    <div class="especificacoes">
                        <p>Categorias: Ornamental, Suculenta, Sombra Total</p>
                        </div>
</br>
                        <p id="risco_lvl1">risco:baixo</p>
                </div>
        </div>
    </div>
</body>
</html>