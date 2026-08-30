# Sistema de Cálculo de Descontos e Pagamento

Este projeto é uma aplicação web simples desenvolvida em **HTML5** e **PHP** para o cálculo de descontos com base na forma de pagamento escolhida pelo usuário. O design da interface utiliza o framework **W3.CSS** para uma apresentação limpa e responsiva.

## 🚀 Funcionalidades

- **Formulário de Entrada (`index.html`)**: Permite ao usuário informar seu nome, o valor da compra e selecionar a forma de pagamento desejada.
- **Processamento Dinâmico em PHP (`processar.php`)**:
  - Validação do método de requisição HTTP (`POST`).
  - Cálculo automático de descontos conforme a modalidade:
    - **Cartão de Crédito**: 0% de desconto.
    - **Boleto Bancário**: 8% de desconto.
    - **Depósito Bancário**: 10% de desconto.
- **Formatação de Moeda**: Utilização da função `number_format` para exibir os valores monetários no padrão brasileiro (`R$ X.XXX,XX`).
- **Navegação Intuitiva**: Botão de retorno estilizado para refazer novos cálculos.

## 🛠️ Tecnologias Utilizadas

- **HTML5**: Estruturação dos elementos de formulário e interface.
- **PHP**: Lógica de backend para processamento de dados e regras de negócio.
- **W3.CSS**: Estilização e componentes visuais (cartões, tipografia, botões).

## 📁 Estrutura de Arquivos

```text
agenda3/
│
├── index.html        # Página principal com o formulário de cadastro
└── processar.php     # Script PHP que processa os dados e exibe o resultado
```

## ⚙️ Como Executar o Projeto
Certifique-se de ter um ambiente de servidor local configurado que suporte PHP (como o XAMPP, WampServer ou similar).

Clone ou copie a pasta do projeto (ex: agenda3) para o diretório raiz do seu servidor local (por exemplo, htdocs no XAMPP).

Inicie o serviço do Apache no seu painel de controle.

Abra o navegador e acesse o endereço:

http://localhost/agenda3/index.html

---

## Atualização do Projeto – Madeira & Cia Ltda

### Atualização da Aplicação em PHP

Nesta atualização do projeto **Madeira & Cia Ltda**, foram implementados os conceitos de **funções** e **estruturas de repetição** em PHP, conforme a atividade da disciplina de Desenvolvimento de Sistemas.

### O que foi atualizado

* Inclusão de funções para organizar os cálculos do orçamento:

  * `calcularSubtotal()`
  * `calcularPercentual()`
  * `calcularDesconto()`
  * `calcularValorFinal()`
* Implementação de um **array de produtos** da madeireira.
* Exibição do resultado do orçamento com subtotal, desconto aplicado e valor final da compra.

### Objetivo da atualização

O objetivo foi tornar o código mais organizado, reutilizável e fácil de manter, aplicando os conceitos estudados em sala sobre funções e estruturas de repetição em PHP.

### Tecnologias utilizadas

* HTML5
* CSS3 / W3.CSS
* PHP


## 👩‍💻 Autora
Desenvolvido por Laura.
[https://www.linkedin.com/in/laura-santosh](https://www.linkedin.com/in/laura-santosh)