# UIC • Documentação sistêmica

## 1. Aplicação e arquitetura

**Problema:** a secretaria precisa saber quem participa de cada missão, qual é o planeta anfitrião e em que situação está o cadete. Se cada ficha repetisse os dados do planeta, uma mudança de destino exigiria corrigir muitos cadastros. O site apresenta a universidade e relaciona as duas fichas pelo identificador do planeta.

| Arquivo ou pasta | Responsabilidade |
|---|---|
| index.php e sobre.php | Página inicial, slogan, cursos, diferenciais, história, missão, valores e estrutura. |
| includes/cabecalho.php e includes/rodape.php | Identidade visual, menu, mensagens de confirmação e rodapé compartilhados. |
| includes/funcoes.php | Sessão, escape HTML, token CSRF, catálogo permitido de cursos e situações, leitura do ID, validação e consulta dos planetas. |
| config/conexao.php | Lê as opções locais e abre a conexão PDO com utf8mb4, preparo nativo, exceções e leitura associativa. |
| config/local.exemplo.php | Modelo para configurar outra porta ou conta. A instalação pode ter um local.php privado. |
| cadetes/ e planetas/ | Em cada pasta, listar.php consulta e pagina; cadastrar.php valida e insere; editar.php carrega por ID e atualiza; excluir.php confirma e remove; formulario.php reúne os campos compartilhados entre cadastro e edição. |
| assets/css/style.css e assets/img/ | Estilos, ilustração da estação e sala de aula orbital. |
| database/schema.sql | Criação das tabelas, restrições e carga inicial. |
| README.md e docs/ | Instalação, documentação e capturas dos testes. |

**CRUDs.** Na ficha do planeta, a secretaria informa nome, sistema, classe, capacidade e descrição. Na ficha do cadete, seleciona um planeta existente, curso e situação e informa nome e e-mail. A edição usa GET para carregar a ficha pelo ID. O formulário envia as alterações por POST, o PHP valida e executa UPDATE pelo mesmo ID. A exclusão apresenta o nome em uma página de confirmação. O DELETE só ocorre após o POST com token válido.

**Validação e segurança.** O servidor verifica comprimentos, e-mail válido, capacidade inteira de 1 a 1.000.000, opções de curso e status e existência do planeta. Uma mensagem explica o campo a corrigir. O token CSRF é comparado com o da sessão. Dados exibidos em HTML passam por htmlspecialchars, inclusive na listagem e no formulário de edição.

**Persistência.** config/conexao.php cria new PDO com o host, a porta, o banco e o charset. O SQL parametrizado usa prepare(), bindValue() e execute(). fetch() carrega uma ficha, fetchColumn() obtém a contagem e fetchAll() lê a página. O banco também verifica a unicidade e a relação entre cadete e planeta.

**Localização de registros.** O formulário GET de cadetes envia pesquisa, planeta, ordem e página. LIKE procura partes do nome ou do e-mail. A listagem de planetas busca por nome, sistema ou classe. A aplicação escolhe ORDER BY de uma lista fixa, usa o ID para desempatar e reaplica as condições no COUNT e no SELECT. São cinco registros por página. LIMIT e OFFSET são inteiros associados: na página 2, LIMIT 5 OFFSET 5. Os links preservam busca, filtro e ordenação.

### Fluxograma do formulário ao banco

```mermaid
flowchart TD
    A[Formulário HTML] --> H{Método HTTP}
    H -->|GET| G[Ler pesquisa, filtro, ordem e página]
    G --> Q[Preparar SELECT e parâmetros de paginação]
    H -->|POST| V{Token e dados válidos?}
    V -->|Não| E[Exibir o erro]
    V -->|Sim| P[Preparar INSERT, UPDATE ou DELETE]
    P --> X[PDO associa os valores e executa]
    Q --> X
    X --> B[(MySQL)]
    B -->|Escrita confirmada| R[Redirecionar para a listagem]
    B -->|Restrição violada| E
    B -->|Consulta| L[Renderizar os registros com escape HTML]
```

## 2. Modelagem

```mermaid
erDiagram
    PLANETAS ||--o{ CADETES : hospeda
    PLANETAS {
        int id PK
        varchar nome
        varchar sistema
        varchar classe
        int capacidade_visitantes
        varchar descricao
        timestamp criado_em
        timestamp atualizado_em
    }
    CADETES {
        int id PK
        varchar nome
        varchar email UK
        varchar curso
        varchar status
        int planeta_id FK
        timestamp criado_em
        timestamp atualizado_em
    }
```

| Tabela | Campo | Tipo | Descrição |
|---|---|---|---|
| planetas | id | INT UNSIGNED | PK automática do destino. |
| planetas | nome | VARCHAR(100) | Nome do planeta. O par nome e sistema é único. |
| planetas | sistema | VARCHAR(100) | Sistema ou galáxia de localização. |
| planetas | classe | VARCHAR(80) | Classificação gastronômica do destino. |
| planetas | capacidade_visitantes | INT UNSIGNED | Capacidade declarada de visitantes. O cadastro valida o limite. |
| planetas | descricao | VARCHAR(500), aceita NULL | Observações sobre o destino. |
| planetas | criado_em / atualizado_em | TIMESTAMP, um campo para cada data | Criação e última alteração automáticas. |
| cadetes | id | INT UNSIGNED | PK automática do cadete. |
| cadetes | nome | VARCHAR(100) | Nome do cadete. |
| cadetes | email | VARCHAR(150), UNIQUE | Contato único da tripulação. |
| cadetes | curso | VARCHAR(100) | Curso do catálogo fixo da UIC. |
| cadetes | status | VARCHAR(30) | Ativo, Em missão ou Em intercâmbio. |
| cadetes | planeta_id | INT UNSIGNED, FK | Referência obrigatória a planetas.id. |
| cadetes | criado_em / atualizado_em | TIMESTAMP, um campo para cada data | Criação e última alteração automáticas. |

**Por que duas tabelas?** Cada planeta pode receber zero ou muitos cadetes. Cada cadete tem exatamente um planeta anfitrião. Guardar os dados do planeta em uma única ficha evita repetição.

**Como evitar inconsistências?** A FK exige destino existente. UNIQUE protege o e-mail e a combinação nome/sistema do planeta. O PHP valida os demais campos.

**O que acontece ao excluir?** ON DELETE RESTRICT bloqueia planetas com cadetes. Para remover um destino, primeiro transfira ou remova os vínculos. Ao excluir um cadete, o planeta continua cadastrado. ON UPDATE CASCADE acompanha uma eventual mudança da chave do planeta.

**Como melhorar?** Criar um catálogo de cursos em tabela própria e substituir o nome de curso na ficha por uma FK. Uma mudança de nome seria feita em um só lugar.

## 3. Cinco regras da universidade

| Regra e justificativa | Onde e como se aplica | Como verificar |
|---|---|---|
| Cada cadete precisa de destino, para que a secretaria consiga localizá-lo nas missões. | cadetes.planeta_id, planetas.id e planetaExiste() em includes/funcoes.php. O servidor verifica o ID e o banco exige a FK. | Enviar um planeta inexistente no cadastro de cadete e conferir a recusa. |
| Um e-mail identifica um único cadete para contato pela tripulação. | cadetes.email tem chave única em database/schema.sql. O CRUD exibe mensagem quando o endereço já existe. | Tentar cadastrar dois cadetes com o mesmo e-mail. |
| O curso e a situação devem pertencer ao catálogo da UIC para que as fichas usem as mesmas categorias. | cadetes.curso e cadetes.status. validarDadosCadete() aceita apenas os valores de cursosDisponiveis() e statusDisponiveis(). | Enviar uma situação fora do catálogo e conferir que a alteração é recusada. |
| Um planeta em uso permanece no roteiro. Removê-lo deixaria cadetes sem destino. | FK com ON DELETE RESTRICT em database/schema.sql. planetas/excluir.php explica o bloqueio. | Tentar excluir um planeta com cadetes e consultar o registro depois. |
| Cada planeta informa uma capacidade de recepção de 1 a 1.000.000 de visitantes. Uma capacidade nula ou negativa inviabiliza o planejamento das visitas. | planetas.capacidade_visitantes e validarDadosPlaneta() em includes/funcoes.php. A entrada deve ser um inteiro no intervalo. | Enviar zero ou texto no formulário de planeta. |

## 4. Testes e auditoria

Execução em 27/11/2026 no Chrome com PHP e MariaDB do XAMPP, em uma instância isolada. Cinco cadetes auxiliares permitiram testar duas páginas com o mesmo filtro.

| Teste | Esperado | Obtido | Evidência |
|---|---|---|---|
| Cadastro de planeta | Aceitar Atlas Orbital com capacidade 42. | A consulta retornou um planeta com 42 visitantes. | [Captura](evidencias/01-planeta.png) |
| Cadastro de cadete | Registrar Tripulação Atlas 01 em Astrobrasa, com destino Atlas Orbital. | A busca pelo e-mail encontrou o cadete ativo no planeta escolhido. | [Captura](evidencias/02-cadete.png) |
| Edição | Alterar Ativo para Em missão pelo mesmo ID. | A ficha abriu como Ativo. Após salvar, a consulta exibiu Em missão e o link manteve o ID. | [Captura](evidencias/03-edicao.png) |
| Exclusão | Confirmar o nome, excluir o cadete 01 e preservar os outros cinco. | A busca pelo e-mail do 01 retornou zero. Os demais cinco continuaram no planeta. | [Captura](evidencias/04-exclusao.png) |
| Pesquisa e paginação | Buscar um trecho de e-mail, filtrar por Atlas Orbital e manter ordem Z–A na segunda página. | Seis resultados. A primeira página começou no 06 e exibiu cinco linhas. A segunda mostrou só o 01, com pesquisa, planeta e ordem preservados na URL. | [Captura](evidencias/05-paginacao.png) |
| Dados inválidos | Rejeitar sem-arroba como e-mail. | O PHP exibiu “Informe um e-mail válido.” A busca por Sonda Inválida retornou zero registros. | [Captura](evidencias/06-invalido.png) |

**Desafio de auditoria.** Uma exclusão de planeta sem a FK poderia deixar o cadete com um ID inexistente. A listagem com INNER JOIN deixaria de mostrar esse cadete. A solução aplicada exige a FK com RESTRICT e trata o erro no PHP. No teste complementar, a exclusão de Atlas Orbital foi recusada enquanto havia cadetes. Após remover os vínculos, a edição de capacidade para 43 e a exclusão do planeta funcionaram.

## 5. Análise crítica

1. **Funcionalidade mais complexa.** Combinar pesquisa, filtro por planeta, ordenação e paginação. A contagem e a consulta de linhas precisam usar os mesmos parâmetros para que a última página esteja correta.
2. **Maior risco de inconsistência.** Perder o vínculo entre cadete e planeta durante uma exclusão. A validação favorece mensagens claras e a FK protege mesmo que duas operações ocorram perto uma da outra.
3. **Por que PDO e prepared statements?** Os valores são enviados separadamente da instrução SQL e podem ser associados com tipos. A ordenação é escolhida de uma lista fixa de expressões do sistema.
4. **Mudança de arquitetura.** Centralizar a construção dos filtros e as consultas em um repositório por entidade, para reaproveitar a mesma condição onde a listagem e a contagem precisam concordar.
5. **Nova funcionalidade.** Registrar o histórico das expedições. Uma tabela missoes guardaria destino e datas. Uma tabela participacoes ligaria cadetes e missões, permitindo várias viagens por cadete.
