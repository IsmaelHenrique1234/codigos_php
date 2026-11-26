# Documentação técnica — Universidade Interplanetária do Churrasco

## 1. Visão geral da aplicação

A Universidade Interplanetária do Churrasco (UIC) é uma instituição fictícia que forma especialistas em gastronomia espacial. O sistema controla os **cadetes churrasqueiros** e os **planetas anfitriões** das missões práticas.

As páginas públicas apresentam a universidade. A área administrativa possui dois CRUDs: cadetes e planetas. A listagem de cadetes atende aos requisitos de pesquisa parcial, filtro, ordenação e paginação.

### Organização dos arquivos

| Área | Responsabilidade |
|---|---|
| `config/conexao.php` | Cria a conexão PDO e configura o tratamento de erros. |
| `includes/funcoes.php` | Reúne escape de HTML, CSRF, mensagens flash, validações e consultas auxiliares. |
| `includes/cabecalho.php` e `rodape.php` | Mantêm o layout comum das páginas. |
| `cadetes/` | CRUD do primeiro recurso do sistema. |
| `planetas/` | CRUD do segundo recurso do sistema. |
| `database/schema.sql` | Cria as tabelas, chaves e registros de demonstração. |

### Funcionamento dos CRUDs

- **Cadetes:** cadastra, lista, edita e exclui cadetes. Todo cadete precisa estar vinculado a um planeta anfitrião.
- **Planetas:** cadastra, lista, edita e exclui os planetas. Um planeta com cadetes vinculados não pode ser excluído.

Os formulários usam `POST`. No cadastro e na edição, o PHP lê os campos, remove espaços excedentes, valida os dados e só então executa `INSERT` ou `UPDATE`. Na exclusão, o usuário recebe uma página de confirmação antes do `DELETE`.

Todas as entradas usadas em SQL passam por `prepare()`, `bindValue()` e `execute()`. As saídas exibidas no HTML usam `htmlspecialchars()` por meio da função `escapar()`.

### Pesquisa, filtros, ordenação e paginação

Em `cadetes/listar.php`, a pesquisa usa `LIKE` para nome ou e-mail. O filtro limita o resultado por planeta anfitrião. As opções de ordenação são definidas por uma lista permitida, evitando que texto externo seja colocado diretamente no `ORDER BY`. A paginação usa `LIMIT` e `OFFSET`, mantendo a pesquisa, o filtro e a ordenação na URL.

### Fluxograma do caminho dos dados

```mermaid
flowchart TD
    formulario[Formulário HTML] --> post[Requisição POST]
    post --> csrf{Token CSRF válido?}
    csrf -- Não --> erro[Exibe mensagem de erro]
    csrf -- Sim --> validacao{Dados válidos?}
    validacao -- Não --> erro
    validacao -- Sim --> pdo[PDO: prepare + bindValue + execute]
    pdo --> mysql[(MySQL)]
    mysql --> redirect[Mensagem flash e redirecionamento]
    redirect --> listagem[Listagem atualizada]
```

## 2. Modelagem do banco de dados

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
    }
    CADETES {
        int id PK
        varchar nome
        varchar email UK
        varchar curso
        varchar status
        int planeta_id FK
    }
```

**Cardinalidade:** um planeta pode hospedar zero ou muitos cadetes; cada cadete precisa estar relacionado a um único planeta.

### Dicionário de dados

| Tabela | Campo | Tipo | Descrição |
|---|---|---|---|
| `planetas` | `id` | INT UNSIGNED, PK | Identificador do planeta. |
| `planetas` | `nome` | VARCHAR(100) | Nome do planeta anfitrião. |
| `planetas` | `sistema` | VARCHAR(100) | Sistema solar ou galáxia. |
| `planetas` | `classe` | VARCHAR(80) | Classificação gastronômica fictícia. |
| `planetas` | `capacidade_visitantes` | INT UNSIGNED | Número máximo de visitantes. |
| `planetas` | `descricao` | VARCHAR(500) | Características do planeta. |
| `cadetes` | `id` | INT UNSIGNED, PK | Identificador do cadete. |
| `cadetes` | `nome` | VARCHAR(100) | Nome do cadete. |
| `cadetes` | `email` | VARCHAR(150), UNIQUE | E-mail único para contato. |
| `cadetes` | `curso` | VARCHAR(100) | Curso do cadete. |
| `cadetes` | `status` | VARCHAR(30) | Situação atual da missão. |
| `cadetes` | `planeta_id` | INT UNSIGNED, FK | Planeta anfitrião do cadete. |

### Decisões da modelagem

1. As tabelas foram separadas porque um planeta pode receber vários cadetes, enquanto os dados de planeta não devem ser repetidos em cada cadastro.
2. A chave estrangeira impede um cadete de apontar para um planeta inexistente; as chaves únicas evitam e-mails repetidos e planetas duplicados no mesmo sistema.
3. Ao tentar excluir um planeta relacionado, o banco usa `ON DELETE RESTRICT` e bloqueia a operação. O sistema explica a ação necessária ao usuário.
4. Em uma evolução futura, poderiam ser criadas tabelas próprias para cursos, professores, turmas e inscrições, eliminando valores de texto repetidos.

## 3. Regras de negócio

| Regra | Justificativa | Aplicação | Como verificar |
|---|---|---|---|
| Todo cadete deve ter um planeta anfitrião válido. | Missões não ocorrem sem destino. | `cadetes`, `planetas`, FK e validação em `funcoes.php`. | Tente salvar sem selecionar um planeta. |
| E-mail de cadete é único. | Evita duplicidade de cadastro e comunicação confusa. | Chave `uk_cadete_email` e tratamento de erro. | Cadastre duas vezes o mesmo e-mail. |
| Curso e status precisam pertencer às listas permitidas. | Mantém relatórios acadêmicos consistentes. | `cursosDisponiveis()` e `statusDisponiveis()`. | Altere manualmente o valor enviado pelo formulário. |
| Planeta com cadetes não pode ser removido. | Preserva a integridade das missões existentes. | FK com `ON DELETE RESTRICT` e `planetas/excluir.php`. | Tente excluir um planeta usado por algum cadete. |
| A capacidade de um planeta deve ser um inteiro positivo. | Não há planeta com capacidade negativa ou vazia. | `validarDadosPlaneta()`. | Envie `0`, texto ou campo vazio. |

## 4. Testes práticos e auditoria

Em 26/11/2026, os seis testes passaram no Chrome, acessando a cópia servida pelo Apache do XAMPP e o MariaDB local na porta 3307. Os cadastros, alterações e exclusões foram feitos pelos formulários do site. A consulta após cada operação verificou o resultado gravado.

| Teste | Resultado esperado | Resultado obtido | Evidência |
|---|---|---|---|
| 1. Cadastro de planeta | Aceitar uma capacidade positiva e permitir localizar o planeta cadastrado. | O site confirmou o cadastro de Atlas Farol ec19b2. A pesquisa retornou o planeta de ID 8 com capacidade para 42 visitantes. | [Planeta na listagem](evidencias/validacao-26nov/01-planeta.png) |
| 2. Cadastro de cadete | Gravar nome, e-mail, curso, status e planeta anfitrião. | A consulta pelo e-mail de teste retornou o cadete de ID 11 no curso Astrobrasa, com status Ativo e vinculado a Atlas Farol ec19b2. | [Cadete e vínculo](evidencias/validacao-26nov/02-cadete.png) |
| 3. Edição | Preencher o formulário com os dados do cadete e salvar o novo status no mesmo registro. | O formulário mostrou Ativo. Após salvar, a consulta pelo mesmo e-mail retornou Em missão e o ID continuou 11. | [Antes](evidencias/validacao-26nov/03a-antes.png) · [Depois](evidencias/validacao-26nov/03b-depois.png) |
| 4. Exclusão | Pedir confirmação e remover apenas o cadete escolhido. | Após confirmar a exclusão do ID 11, a busca pelo e-mail retornou zero registros. A contagem caiu de 16 para 15, e o segundo cadete de teste continuou na lista. | [Confirmação](evidencias/validacao-26nov/04a-confirmacao.png) · [Consulta após excluir](evidencias/validacao-26nov/04b-excluido.png) |
| 5. Pesquisa e paginação | Encontrar e-mails por um trecho e manter busca, planeta e ordem ao avançar. | A busca por `@`, com o planeta de ID 8 e ordem Z–A, encontrou seis cadetes. A página 1 exibiu os nomes terminados em 06 até 02, nessa ordem. A página 2 exibiu apenas o 01. O link preservou `pesquisa=%40&planeta=8&ordem=nome_desc&pagina=2`. | [Página 1](evidencias/validacao-26nov/05a-pagina-1.png) · [Página 2](evidencias/validacao-26nov/05b-pagina-2.png) |
| 6. Dados inválidos | Rejeitar um e-mail inválido e impedir a gravação. | Ao enviar `sem-arroba`, o formulário exibiu “Informe um e-mail válido.” A contagem permaneceu em 15 e a consulta pelo nome de teste retornou zero registros. | [Erro no formulário](evidencias/validacao-26nov/06-email-invalido.png) |

Para exercitar a paginação com o filtro ativo, foram cadastrados cinco cadetes auxiliares no mesmo planeta. Ao final, os registros temporários foram removidos. As contagens voltaram aos valores iniciais de 10 cadetes e 7 planetas.

### Auditoria da pesquisa

Na primeira execução, pesquisar pelo termo `Brasa` nas listagens de cadetes e planetas retornou uma página com o erro PDO `HY093`, embora o servidor HTTP informasse 200. A consulta repetia o mesmo marcador `:pesquisa` em vários campos com a preparação nativa do PDO ativada. A correção atribuiu um marcador diferente a cada coluna e vinculou o mesmo termo a cada um com `bindValue()`. Depois da alteração, a pesquisa de planetas encontrou o cadastro do teste 1 e a de cadetes passou nas verificações dos testes 2 e 5.

## 5. Análise crítica

1. **Funcionalidade mais complexa:** a listagem de cadetes, porque combina pesquisa, filtro, ordenação e paginação sem perder os parâmetros da URL.
2. **Maior risco de inconsistência:** um cadete sem planeta anfitrião. A chave estrangeira e a validação tratam esse risco.
3. **Por que PDO e prepared statements:** separam o comando SQL dos valores informados, reduzem o risco de injeção SQL e deixam os tipos de dados explícitos.
4. **Melhoria arquitetural:** em uma versão maior, seria adequado criar classes ou repositórios para centralizar as consultas ao banco.
5. **Nova funcionalidade:** criar inscrições em missões. Isso exigiria uma tabela `missoes` e uma tabela de associação `inscricoes`, permitindo relacionar vários cadetes a várias missões.
