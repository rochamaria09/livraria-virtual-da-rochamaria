<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Catálogo - Livraria Online</title>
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

  <main>
    <h2>Nosso Catálogo</h2>
    <div id="catalog-grid" class="grid"></div>
  </main>

  <footer>
    <p>&copy; 2025 - Livraria Online</p>
  </footer>

  <script>
    const livros = [
      {titulo: "Dom Casmurro", autor: "Machado de Assis", preco: 29.90, img: "https://images.tcdn.com.br/img/img_prod/1323385/dom_casmurro_machado_de_assis_principis_13696_1_673fc4b1b704a1be4b2787ff035d5bfc.jpg"},
      {titulo: "O Pequeno Príncipe", autor: "Antoine de Saint-Exupéry", preco: 19.90, img: "https://m.media-amazon.com/images/I/81TmOZIXvzL._UF1000,1000_QL80_.jpg"},
      {titulo: "1984", autor: "George Orwell", preco: 34.90, img: "https://cdn.awsli.com.br/1304/1304678/produto/85900220/61b06e91a9.jpg"},
      {titulo: "A Revolução dos Bichos", autor: "George Orwell", preco: 24.90, img: "https://m.media-amazon.com/images/I/612QiXA+FyL._UF1000,1000_QL80_.jpg"},
      {titulo: "O Hobbit", autor: "J.R.R. Tolkien", preco: 39.90, img: "https://harpercollins.com.br/cdn/shop/files/9788595086081_1200x1200.jpg?v=1754636796"},
      {titulo: "O Senhor dos Anéis", autor: "J.R.R. Tolkien", preco: 99.90, img: "https://images.dlivros.org/J-R-R-Tolkien/senhor-aneis-sociedade-anel-senhor-aneis-1-tolkien_large.webp"},
      {titulo: "Harry Potter e a Pedra Filosofal", autor: "J.K. Rowling", preco: 49.90, img: "https://m.media-amazon.com/images/I/81iqZ2HHD-L.jpg"},
      {titulo: "A Culpa é das Estrelas", autor: "John Green", preco: 32.90, img: "https://upload.wikimedia.org/wikipedia/pt/a/a9/The_Fault_in_Our_Stars.jpg"},
      {titulo: "O Código Da Vinci", autor: "Dan Brown", preco: 44.90, img: "https://m.media-amazon.com/images/I/71marwX+lyL._UF1000,1000_QL80_.jpg"},
      {titulo: "Orgulho e Preconceito", autor: "Jane Austen", preco: 27.90, img: "https://m.media-amazon.com/images/I/71fj3qrLmFL._UF1000,1000_QL80_.jpg"},
      {titulo: "A Hipótese do Amor", autor: "Ali Hazelwood", preco: 44.90, img: "https://images.dlivros.org/Ali-Hazelwood/hipotese-amor-ali-hazelwood_large.webp"},
      {titulo: "Verity", autor: "Collen Hoover", preco: 27.90, img: "https://m.media-amazon.com/images/I/91SDZ2eUj+L._SY466_.jpg"},
    ];

    const catalogGrid = document.getElementById("catalog-grid");

    // Mostrar livros
    livros.forEach((livro, i) => {
      const card = document.createElement("div");
      card.classList.add("card");
      card.innerHTML = `
        <img src="${livro.img}" alt="${livro.titulo}">
        <p class="title">${livro.titulo}</p>
        <p class="author">${livro.autor}</p>
        <div class="price-row">
          <span class="price">R$ ${livro.preco.toFixed(2)}</span>
          <button class="btn" onclick="adicionarCarrinho(${i})">Adicionar</button>
        </div>
      `;
      catalogGrid.appendChild(card);
    });

    // Adicionar ao carrinho com quantidade
    function adicionarCarrinho(i) {
      let carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];
      const existente = carrinho.find(item => item.titulo === livros[i].titulo);
      if (existente) {
        existente.quantidade += 1;
      } else {
        carrinho.push({...livros[i], quantidade: 1});
      }
      localStorage.setItem("carrinho", JSON.stringify(carrinho));
      atualizarCarrinho();
    }

    // Atualizar contador
    function atualizarCarrinho() {
      const carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];
      const totalItens = carrinho.reduce((soma, item) => soma + item.quantidade, 0);
      document.getElementById("cart-count").textContent = totalItens;
    }

    atualizarCarrinho();
  </script>
</body>
</html>
