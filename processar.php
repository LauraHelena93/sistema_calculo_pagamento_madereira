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
    <div class="container w3-center w3-card-4 w3-padding-64 w3-white w3-text-brown">
        <?php

        // Funções de cálculo reutilizadas do seu projeto original
        function calcularSubtotal($quantidade, $precoProduto) {
            return ($quantidade) *($precoProduto);
        }
        function calcularPercentual($formaPagamento){ // Define o percentual de desconto com base na forma de pagamento
            if($formaPagamento == "deposito") return 10;
            elseif($formaPagamento == "boleto") return 8;
            else return 0;
        }
        function calcularDesconto($subtotal, $percentual){
        return $subtotal * ($percentual / 100);
        }
        function calcularValorFinal($subtotal, $desconto){
        return $subtotal - $desconto;
        }

        

        $produto = [ // Array de produtos com seus preços
            ["nome"=>"Tábua de Pinus", "preco"=>35],
            ["nome"=>"Tábua de Eucalipto", "preco"=>81],
            ["nome"=>"Viga de Pinus", "preco"=>45]
        ];

       
        
        // Verifica se o formulário foi enviado via POST

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $nome = $_POST['nome'] ?? 'Cliente'; // Obtém o nome do cliente, ou usa 'Cliente' como padrão
            $telefone = $_POST['telefone'] ?? 'Não informado'; // Obtém o telefone do cliente, ou usa 'Não informado' como padrão
            $produto = $_POST['produto'] ?? ''; // Obtém o produto selecionado
            $nomeProduto = $_POST['produto'] ?? "" ; // Obtém o nome do produto
            $formaPagamento = $_POST['cmbPag'] ?? ''; // Obtém a forma de pagamento selecionada
            $quantidade = $_POST['quantidade'];
        

           }
           // Define o preço numérico com base no nome do produto selecionado
            if ($nomeProduto == "Tábua de Pinus") {
                $precoProduto = 35;
            } elseif ($nomeProduto == "Viga de Eucalipto") {
                $precoProduto = 81;
            } else {
                $precoProduto = 45; // Caibro de Madeira
            }

            // O subtotal é calculado corretamente aqui
            $subtotal = calcularSubtotal($quantidade, $precoProduto);
            
   
        // Executa as funções matemáticas
        $subtotal = calcularSubtotal($quantidade, $precoProduto);
        $percentual = calcularPercentual($formaPagamento);
        $desconto = calcularDesconto($subtotal, $percentual);
        $valorFinal = calcularValorFinal($subtotal, $desconto);
        $resultadoCalculado = true;
        
        if ($resultadoCalculado): ?>
            
        <div class="w3-panel w3-brown w3-leftbar w3-border-brown w3-padding-16">
            <h3><b>Resultado do Orçamento</b></h3>
            <br>
            <p><b>Cliente:</b> <?php echo htmlspecialchars($nome); ?></p>
            <p><b>Produto:</b> <?php echo $nomeProduto; ?></p>
            <p><b>Quantidade:</b> <?php echo ($quantidade); ?></p>
            <p><b>Subtotal:</b> R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></p>
            <p><b>Desconto aplicado:</b> <?php echo $percentual; ?>% (R$ <?php echo number_format($desconto, 2, ',', '.'); ?>)</p>
            <h4><b>Valor Final:</b> R$ <?php echo number_format($valorFinal, 2, ',', '.'); ?></h4>
        </div>

        <?php endif; ?>
        
    </div>
</body>
</html>