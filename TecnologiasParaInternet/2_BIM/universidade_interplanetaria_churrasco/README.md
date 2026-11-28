# Universidade Interplanetária do Churrasco

Projeto final da disciplina de Desenvolvimento Web e Banco de Dados, **My Crazy University**.

**Integrante:** Ismael.

A UIC é uma universidade fictícia de gastronomia espacial. O site apresenta o campus Estação Picanha I e seus cursos. A secretaria mantém dois cadastros relacionados: os cadetes e os planetas que recebem suas missões. É possível criar, consultar, editar e excluir registros. A consulta de cadetes pesquisa por parte do nome ou do e-mail, filtra pelo planeta e mantém os critérios ao mudar de página.

## Executar no XAMPP

1. Use PHP 8.0 ou posterior com as extensões PDO MySQL e mbstring. A aplicação usa HTML5, CSS3 e MySQL/MariaDB com InnoDB e utf8mb4.
2. Extraia o ZIP em `C:/xampp/htdocs/`. Se baixar o repositório, copie `TecnologiasParaInternet/2_BIM/universidade_interplanetaria_churrasco` para `C:/xampp/htdocs/uic-prova-final/`. O arquivo `index.php` deve estar diretamente nessa pasta.
3. Inicie Apache e MySQL no painel do XAMPP. Importe `database/schema.sql` uma vez, pelo phpMyAdmin da mesma instância, com uma conta autorizada a criar o banco. O script prepara `uic_prova_final`, duas tabelas, sete planetas e dez cadetes. Para uma instalação nova, use um banco vazio com esse nome.
4. Por padrão, a conexão usa 127.0.0.1, porta 3306, usuário root e senha vazia. Para configurar seu ambiente, copie `config/local.exemplo.php` para `config/local.php` e informe o acesso local. No XAMPP desta apresentação, a porta é **3307**. As variáveis DB_HOST, DB_PORT, DB_NAME, DB_USER e DB_PASSWORD também são aceitas e têm prioridade.
5. Abra [a página inicial](http://localhost/uic-prova-final/). O menu dá acesso à instituição, aos cadetes e aos planetas. Se o Apache usar outra porta HTTP, inclua-a no endereço.

## Documentação da entrega

O [documento técnico](docs/DOCUMENTACAO.md) contém a arquitetura, o fluxograma do formulário ao banco, o modelo lógico, o dicionário de dados, as cinco regras, os seis testes com capturas e a análise crítica. As imagens do campus estão em `assets/img/` e as capturas reais dos testes em `docs/evidencias/`. A configuração particular da máquina fica fora do repositório.

[Apresentação da UIC em PowerPoint](docs/Apresentacao-UIC.pptx).
