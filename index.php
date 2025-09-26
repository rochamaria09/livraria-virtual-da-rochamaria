<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Livraria Online</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>📚 Livraria Online</h1>
    <nav>
      <a href="index.php">Início</a>
      <a href="catalog.php">Catálogo</a>
      <a href="cart.php">Carrinho (<span id="cart-count">0</span>)</a>
    </nav>
  </header>

  <main class="home">
    <div class="hero">
      <h2>Bem-vindo(a) à nossa Livraria Online!</h2>
      <p>Aqui você encontra os melhores livros, de todos os gêneros, com preços acessíveis.</p>
      <p>Confira nosso catálogo e monte seu carrinho de compras. Boa leitura!</p>
      <a href="catalog.php" class="btn hero-btn">Ver Catálogo</a>
    </div>
  </main>

  <footer>
    <p>&copy; 2025 - Livraria Online</p>
  </footer>

  <!-- Script para atualizar contador do carrinho -->
  <script>
    function atualizarCarrinho() {
      const carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];
      document.getElementById("cart-count").textContent = carrinho.length;
    }
    atualizarCarrinho();
  </script>
</body>
</html>