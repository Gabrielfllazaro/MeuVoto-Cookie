# MeuVoto-Cookie — Enquete: Melhor Clube de São Paulo

## Sobre o projeto

O MeuVoto-Cookie é um projeto desenvolvido em PHP que consiste em uma enquete interativa com o objetivo de permitir que o usuário escolha qual considera o melhor clube de futebol de São Paulo.

A votação apresenta quatro opções: Corinthians, Palmeiras, Santos e São Paulo. Após selecionar um clube e confirmar o voto, o usuário é direcionado para uma página de resultado, onde recebe uma mensagem informando se o voto foi registrado ou se já existe uma votação anterior.

O projeto foi desenvolvido com foco na prática de conceitos fundamentais de desenvolvimento web, principalmente PHP, manipulação de formulários, variáveis, estruturas condicionais e utilização de cookies.

## Tecnologias utilizadas

- **PHP:** processamento das informações, lógica de votação e gerenciamento de cookies.
- **HTML5:** estruturação das páginas e criação do formulário de votação.
- **CSS3:** estilização das páginas, organização dos elementos e responsividade.
- **Cookies:** armazenamento temporário da informação de votação no navegador.

## Funcionalidades

- Exibição de uma enquete com quatro clubes paulistas.
- Seleção de apenas uma opção por votação utilizando botões de rádio (`radio`).
- Envio das informações do formulário para processamento em PHP.
- Armazenamento do voto utilizando cookies.
- Verificação se o usuário já realizou uma votação.
- Exibição de mensagens diferentes para cada situação.
- Interface estilizada com CSS e adaptada para dispositivos móveis.

## Estrutura do projeto

```text
MeuVoto-Cookie-main/
│
├── assets/
│   ├── Corinthians.png
│   ├── Palmeiras.png
│   ├── Santos.png
│   └── Sao_Paulo.png
│
├── votacao.php
├── votacao.css
├── result.php
└── result.css
```

### Descrição dos arquivos

**votacao.php**

É a página principal do projeto. Responsável por apresentar a pergunta da enquete, disponibilizar as quatro opções de votação e enviar a escolha do usuário para o arquivo `result.php`.

**result.php**

Responsável pelo processamento da votação. Recebe o clube escolhido através do método GET, verifica a existência de um cookie chamado `voto` e define a mensagem que será apresentada ao usuário.

Caso ainda não exista um cookie, o sistema registra a escolha e cria um cookie com validade de 30 dias. Caso já exista, apresenta uma mensagem informando que o usuário já votou.

**votacao.css**

Arquivo responsável pela identidade visual da página inicial, incluindo cores, posicionamento dos elementos, organização das opções, efeitos de interação e adaptação para telas menores.

**result.css**

Responsável pela estilização da página de resultado, apresentando um cartão centralizado com mensagens de sucesso ou aviso, além de animações e ajustes para dispositivos móveis.

**assets/**

Pasta que contém as imagens dos escudos dos quatro clubes utilizados na enquete.

## Conceitos de programação aplicados

### 1. Envio de dados através de formulários (GET)

No arquivo `votacao.php`, foi utilizado um formulário HTML com o método GET para enviar a opção selecionada pelo usuário ao arquivo `result.php`.

```html
<form action="result.php" method="GET">
```

As opções são identificadas pelo atributo `name="voto"`, permitindo que o PHP receba a escolha através da variável superglobal `$_GET`.

```php
$voto = $_GET['voto'] ?? '';
```

Esse recurso permite a comunicação entre as páginas e o recebimento de informações enviadas pelo usuário.

### 2. Utilização de cookies

Um dos principais conceitos trabalhados no projeto foi a utilização de cookies para armazenar informações no navegador.

A função `setcookie()` é utilizada para registrar o voto e definir sua validade em 30 dias.

```php
setcookie("voto", $voto, time() + (3600 * 24 * 30));
```

O cookie permite que o sistema reconheça se aquele navegador já realizou uma votação anteriormente.

### 3. Estruturas condicionais (if e else)

Foram utilizadas estruturas condicionais para verificar a existência do cookie e determinar qual comportamento o sistema deve executar.

```php
if (!isset($_COOKIE['voto'])) {

    // Registra o voto

} else {

    // Informa que o usuário já votou

}
```

Com isso, o sistema apresenta respostas diferentes dependendo da situação encontrada.

### 4. Operador null coalescing (??)

O operador `??` foi utilizado para atribuir um valor padrão à variável `$voto` caso o parâmetro não esteja disponível.

```php
$voto = $_GET['voto'] ?? '';
```

Esse operador ajuda a evitar problemas ao acessar uma informação que pode não ter sido enviada.

### 5. Função htmlspecialchars()

A função `htmlspecialchars()` foi utilizada para tratar os dados antes de apresentá-los no HTML.

```php
$detalhe = "Seu voto para " . htmlspecialchars($voto) . " foi registrado com sucesso.";
```

Sua finalidade é converter caracteres especiais em entidades HTML, ajudando a evitar que entradas sejam interpretadas como código HTML ou JavaScript.

### 6. Variáveis e manipulação de informações

O projeto utiliza variáveis para armazenar e organizar as informações necessárias durante o processamento.

Alguns exemplos:

- `$voto`: armazena o clube selecionado.
- `$msg`: armazena o título da mensagem apresentada.
- `$detalhe`: contém a descrição do resultado.
- `$status`: identifica se o resultado representa sucesso ou aviso.

Essas variáveis permitem separar a lógica de processamento da apresentação das informações na página.

### 7. Estilização e responsividade com CSS

O CSS foi utilizado para desenvolver uma interface visual organizada e agradável.

Entre os recursos aplicados estão:

- Flexbox para alinhamento e centralização.
- CSS Grid para organização das opções de votação.
- Gradientes e sombras para composição visual.
- Pseudo-classe `:hover` para efeitos de interação.
- `@keyframes` para animações.
- `@media` para adaptar o layout a diferentes tamanhos de tela.

## Como executar o projeto

Para executar o projeto localmente, é necessário ter o PHP instalado.

1. Baixe ou clone este repositório.
2. Abra a pasta do projeto no VS Code ou em outro editor.
3. Abra o terminal na pasta principal.
4. Execute o comando:

```bash
php -S localhost:8000
```

5. Acesse o endereço no navegador:

```text
http://localhost:8000/votacao.php
```

Após isso, a página da enquete estará disponível para utilização.

## Aprendizados

O desenvolvimento deste projeto proporcionou a prática de conceitos importantes para quem está iniciando no desenvolvimento web com PHP.

Entre os principais aprendizados estão:

- Integração entre HTML, CSS e PHP.
- Recebimento e processamento de dados de formulários.
- Utilização de variáveis superglobais.
- Manipulação de cookies.
- Aplicação de estruturas condicionais.
- Organização de arquivos e separação entre lógica e estilização.
- Criação de interfaces responsivas.

## Possíveis melhorias futuras

- Implementar um banco de dados para armazenar os votos.
- Criar um sistema de contagem e exibição dos resultados.
- Desenvolver uma validação mais robusta para evitar votos duplicados.
- Implementar uma área administrativa para visualizar os resultados.

---

**Projeto desenvolvido para fins de estudo e prática de desenvolvimento web com PHP.**
