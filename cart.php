<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Carrinho - Livraria Online</title>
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
        <h2>Seu Carrinho</h2>
        <div id="cart-list"></div>
        <p id="empty-cart">Seu carrinho está vazio.</p>
        <div id="cart-summary">
            <p>Total: <span id="cart-total"></span></p>
            <button class="btn" onclick="finalizarCompra()">Finalizar Compra</button>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 - Livraria Online</p>
    </footer>

    <script>
        const cartList = document.getElementById("cart-list");
        const emptyCartMsg = document.getElementById("empty-cart");
        const cartSummary = document.getElementById("cart-summary");
        const cartTotal = document.getElementById("cart-total");

        function atualizarCarrinho() {
            let carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];
            // Calcula o número total de itens (somando as quantidades)
            const totalItens = carrinho.reduce((soma, item) => soma + item.quantidade, 0);
            document.getElementById("cart-count").textContent = totalItens;

            cartList.innerHTML = "";
            if (carrinho.length === 0) {
                emptyCartMsg.style.display = "block";
                cartSummary.style.display = "none";
                return;
            }

            emptyCartMsg.style.display = "none";
            // Usa 'flex' para o summary, conforme o CSS
            cartSummary.style.display = "flex"; 

            let total = 0;
            carrinho.forEach((livro, i) => {
                total += livro.preco * livro.quantidade;
                const item = document.createElement("div");
                item.classList.add("cart-item");
                
                // MUDANÇAS AQUI: Estrutura HTML simplificada para o CSS ajustado
                item.innerHTML = `
                    <img src="${livro.img}" alt="${livro.titulo}">
                    <div>
                        <p class="title"><strong>${livro.titulo}</strong></p>
                        <p class="author">${livro.autor}</p>
                        <p>Preço unitário: R$ ${livro.preco.toFixed(2)}</p>
                        <p>
                            Quantidade: 
                            <button class="btn" onclick="alterarQuantidade(${i}, -1)">-</button>
                            ${livro.quantidade}
                            <button class="btn" onclick="alterarQuantidade(${i}, 1)">+</button>
                        </p>
                        <p><strong>Subtotal: R$ ${(livro.preco * livro.quantidade).toFixed(2)}</strong></p>
                        <button class="btn" onclick="removerItem(${i})">Remover</button>
                    </div>
                `;
                cartList.appendChild(item);
            });

            cartTotal.textContent = "R$ " + total.toFixed(2);
        }

        function alterarQuantidade(i, delta) {
            let carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];
            carrinho[i].quantidade += delta;
            // Se a quantidade for menor ou igual a zero, remove o item
            if (carrinho[i].quantidade <= 0) {
                carrinho.splice(i, 1);
            }
            localStorage.setItem("carrinho", JSON.stringify(carrinho));
            atualizarCarrinho();
        }

        function removerItem(i) {
            let carrinho = JSON.parse(localStorage.getItem("carrinho")) || [];
            carrinho.splice(i, 1);
            localStorage.setItem("carrinho", JSON.stringify(carrinho));
            atualizarCarrinho();
        }

        function finalizarCompra() {
            alert("Compra finalizada com sucesso!");
            localStorage.removeItem("carrinho");
            atualizarCarrinho();
        }

        atualizarCarrinho();
    </script>
</body>
</html>