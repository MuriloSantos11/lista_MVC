## 1. O Colapso do Código Espaguete: Explique por que manter consultas SQL, regras de validação e marcação HTML no mesmo arquivo inviabiliza a manutenção e a escalabilidade de um sistema corporativo.

R. Porque o código fica desorganizado e difícil de manter. Qualquer alteração pode afetar outras partes do sistema, dificultando correções e melhorias.

## 2. A Tríade MVC: Qual é a função específica de cada um dos três componentes do padrão MVC (Model, View, Controller)? Qual deles deve conter as regras de negócio?

R. Model cuida dos dados e das regras de negócio, View apresenta as informações ao usuário e Controller controla a comunicação entre os dois.

## 3. O Papel do Composer: Diferencie o papel do arquivo composer.json do arquivo composer.lock. Por que a pasta vendor/ nunca deve ser versionada no Git?

R. O composer.json define as dependências do projeto, enquanto o composer.lock registra as versões exatas instaladas. A pasta vendor/ não deve ser enviada ao Git porque pode ser gerada novamente pelo Composer.

## 4. A Especificação PSR-4: Como o Autoloader PSR-4 consegue localizar o arquivo src/Controllers/ProdutoController.php a partir do namespace App\Controllers\ProdutoController?

R. Ele utiliza o namespace configurado no composer.json para localizar automaticamente a classe dentro da pasta correspondente, sem precisar de require_once manual.

## 5. Front Controller: Qual é a principal vantagem de segurança ao centralizar todas as requisições em public/index.php e isolar os arquivos-fonte do projeto fora da raiz pública da web?

R. Impedir que usuários acessem diretamente arquivos internos, como configurações, credenciais e códigos do sistema, aumentando a segurança da aplicação.

## 6. Roteador HTTP: Como o objeto Roteador diferencia uma requisição GET /produtos de uma requisição POST /produtos?

R. Ele verifica o método HTTP da requisição e procura uma rota cadastrada para aquele método e endereço.

## 7. Injeção de Dados na View: Como a função nativa extract() atua no método renderizar() do Controller para disponibilizar variáveis para as Views?

R. A função extract() transforma os elementos de um array em variáveis PHP, permitindo que a View utilize os dados recebidos pelo Controller.

## 8. Segurança contra XSS nas Views: Por que todas as saídas dinâmicas exibidas em tabelas e formulários devem ser envolvidas com htmlspecialchars()?

R. Porque essa função converte caracteres especiais em entidades HTML, evitando que códigos maliciosos sejam executados na página.

## 9. Single Responsibility no Controller: Por que um Controller nunca deve conter comandos SQL com strings concatenadas ou conexões diretas via new PDO()?

R. Porque sua responsabilidade é controlar as requisições e chamar os Models. As consultas SQL e conexões devem ficar na camada Model, facilitando a organização e a manutenção.

## 10. Transição para o Framework Laravel: Identifique quais conceitos aprendidos neste MVC artesanal são exatamente os mesmos utilizados pelo Laravel 11.

R. Os conceitos de MVC, rotas, Controllers, Models, Views, autoload PSR-4, middlewares, validação e separação de responsabilidades também são utilizados no Laravel 11.