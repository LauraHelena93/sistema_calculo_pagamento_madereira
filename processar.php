<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado da Compra</title>
    <!-- Adiciona o W3.CSS para estilizar o painel -->
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <style>
        body {
            margin-top: 100px;
            margin-left: 300px;
            margin-right: 300px;
            border-radius: 15px;      /* Deixa os cantos arredondados */
            padding: 40px;
            background-image: url('img/madeira.jpg'); /* coloca imagem no fundo */
            background-size: cover; /* faz a imagem cobrir toda a tela */
            background-repeat: no-repeat; /* evita que a imagem se repita */
        }
       
    </style>
</head>
<body>
    <div class="container w3-center w3-card-4 w3-padding-64 w3-white w3-text-brown w3-xlarge">
        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nome = $_POST['nome'] ?? 'Cliente'; // Obtém o nome do cliente, ou usa 'Cliente' como padrão
            $valorCompra = $_POST['valor_compra'] ?? 0; // Obtém o valor da compra, ou usa 0 como padrão
            $formaPagamento = $_POST['cmbPag'] ?? ''; // Obtém a forma de pagamento selecionada

            $desconto = 0;
            $descricaoPagamento = "";

            // Calcula o desconto com base na forma de pagamento
            if ($formaPagamento == "cartaoCredito") {
                $desconto = 0; // 0% de desconto para cartão
                $descricaoPagamento = "cartão de crédito";
            } elseif ($formaPagamento == "boleto") {
                $desconto = $valorCompra * 0.08; // 8% para boleto
                $descricaoPagamento = "boleto";
            } elseif ($formaPagamento == "deposito") {
                $desconto = $valorCompra * 0.1; // 10% para depósito
                $descricaoPagamento = "depósito";
            } else {
                echo "<p>Forma de pagamento inválida.</p>";
                exit;
            }

            // Calcula o valor final após o desconto
            $valorFinal = $valorCompra - $desconto;
            
            // Exibindo os resultados formatados
            echo "<p><strong>Olá $nome!</strong></p>";
            echo "<p>Sua compra de R$ " . number_format($valorCompra, 2, ',', '.') . " foi realizada com $descricaoPagamento.</p>";
            
            if ($desconto > 0) {
                echo "<p>Seu desconto é de R$ " . number_format($desconto, 2, ',', '.') . "</p>";
            } else {
                echo "<p>Não há desconto.</p>";
            }
            
            echo "<p><strong>Total a pagar: R$ " . number_format($valorFinal, 2, ',', '.') . "</strong></p>"; // Formata o valor final com duas casas decimais e vírgula como separador decimal

             // Botão Voltar centralizado e abaixo
            echo '<div class="w3-margin-top">';
            echo '<a href="index.html" class="w3-button w3-brown w3-large">Voltar</a>';
            echo '</div>';

        } else {
            echo "<p>Método de requisição inválido.</p>";
            echo '<div class="w3-margin-top">';
            echo '<a href="index.html" class="w3-button w3-brown w3-large">Voltar</a>'; 
            echo '</div>';
           
        }
        ?>
           
    </div>
</body>
</html>