# Universidade Interplanetária do Churrasco

Projeto final **My Crazy University**, desenvolvido em PHP e MySQL. A UIC forma cadetes para missões gastronômicas na galáxia e administra os planetas que recebem essas expedições.

## Tecnologias

- PHP 8+
- MySQL ou MariaDB
- PDO MySQL
- HTML5 e CSS3

## Funcionalidades

- Página inicial e página institucional com identidade visual própria.
- CRUD de **cadetes churrasqueiros**.
- CRUD de **planetas anfitriões**.
- Pesquisa parcial com `LIKE`, filtro por planeta, ordenação e paginação na listagem de cadetes.
- Paginação e pesquisa na listagem de planetas.
- Validação no servidor, mensagens de erro e confirmação antes de excluir.
- Consultas parametrizadas com `prepare()`, `bindValue()` e `execute()`.
- Proteção de saída com `htmlspecialchars()` e token CSRF nos formulários.

## Estrutura

```text
universidade_interplanetaria_churrasco/
├── assets/css/style.css
├── cadetes/                 # CRUD de cadetes
├── planetas/                # CRUD de planetas
├── config/conexao.php       # PDO e configuração do banco
├── database/schema.sql      # tabelas e dados de demonstração
├── docs/DOCUMENTACAO.md     # documentação técnica
├── includes/                # cabeçalho, rodapé e funções
├── index.php
└── sobre.php
```

## Como executar

1. Inicie o Apache e o MySQL pelo XAMPP, WampServer ou ambiente equivalente.
2. Importe `database/schema.sql` pelo phpMyAdmin ou pelo cliente MySQL. O script cria o banco `universidade_interplanetaria_churrasco` e insere dados de demonstração.
3. Confira `config/conexao.php`. Por padrão, o sistema usa `localhost`, porta `3306`, usuário `root` e senha vazia. Ajuste os valores se o seu MySQL usar outras credenciais.
4. Coloque a pasta do projeto dentro do diretório público do servidor (por exemplo, `htdocs`).
5. Abra `http://localhost/universidade_interplanetaria_churrasco/` no navegador.

Também é possível configurar as credenciais por variáveis de ambiente: `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` e `DB_PORT`.

## Integrantes

Preencha aqui os nomes dos integrantes antes da entrega.

## Documentação

Consulte `docs/DOCUMENTACAO.md` para a modelagem, fluxo de dados, regras de negócio e roteiro de testes.
