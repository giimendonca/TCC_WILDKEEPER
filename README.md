# WildKeeper

**Sistema web para gerenciamento de zoológicos e instituições de conservação animal.**

O WildKeeper centraliza informações da instituição e apoia o acompanhamento de animais, espécies, habitats, funcionários, eventos e rotinas veterinárias. A aplicação foi desenvolvida como projeto de conclusão do curso Técnico em Desenvolvimento de Sistemas.

<details>
<summary><strong>Índice</strong></summary>

- [Sobre o projeto](#sobre-o-projeto)
- [Funcionalidades](#funcionalidades)
- [Tecnologias](#tecnologias)
- [Estrutura do projeto](#estrutura-do-projeto)
- [Instalação e execução local](#instalação-e-execução-local)
- [Configuração da chave de segurança](#configuração-da-chave-de-segurança)
- [Equipe](#equipe)
- [Documentação](#documentação)

</details>

## Sobre o projeto

O sistema oferece um ambiente centralizado para que instituições de conservação animal organizem seus cadastros e acompanhem atividades administrativas e veterinárias. O acesso é realizado por contas de usuário vinculadas a uma instituição, com permissões definidas conforme o cargo.

**Versão:** 1.0.0  
**Situação:** versão de apresentação do projeto.

## Funcionalidades

- Cadastro inicial da instituição e da conta administradora.
- Autenticação, encerramento de sessão e controle de acesso por cargo.
- Dashboard com indicadores, gráficos, próximos eventos e alertas de estoque.
- Cadastro e gerenciamento de funcionários.
- Cadastro e consulta de espécies.
- Cadastro e gerenciamento de habitats.
- Cadastro, consulta e gerenciamento de animais.
- Inclusão e gerenciamento de fotografias dos animais.
- Organização e acompanhamento de eventos.
- Registro de consultas veterinárias e informações clínicas.
- Controle de vacinações e datas de aplicação.
- Cadastro e acompanhamento do estoque de medicamentos.
- Associação de medicamentos às consultas.
- Registro de manutenções e transferências entre habitats.
- Histórico de movimentação dos animais entre habitats.
- Gerenciamento dos dados da instituição e do perfil do usuário.
- Geração de relatório em PDF pelo Dashboard.

## Tecnologias

| Tecnologia | Utilização |
|---|---|
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização e responsividade |
| JavaScript | Interações e comportamentos da interface |
| PHP | Processamento, regras de negócio e autenticação |
| MySQL | Armazenamento dos dados |
| Apache | Servidor web |
| XAMPP | Ambiente local de desenvolvimento |
| Git e GitHub | Versionamento e hospedagem do código |

O projeto utiliza PHP procedural e MySQLi, sem framework PHP.

## Estrutura do projeto

```text
TCC_WILDKEEPER/
├── assets/
│   ├── css/
│   ├── img/
│   └── js/
├── banco/
│   ├── script.sql
│   └── seed.sql
├── docs/
│   ├── diagramas/
│   ├── manuais/
│   ├── testes/
│   └── ...
├── src/
│   ├── index.php
│   ├── auth/
│   ├── dashboard/
│   ├── includes/
│   ├── animais/
│   ├── consultas/
│   ├── eventos/
│   ├── especies/
│   ├── funcionarios/
│   ├── habitats/
│   ├── instituicao/
│   ├── manutencoes/
│   ├── medicamentos/
│   ├── perfil/
│   ├── politicas/
│   ├── setup/
│   └── vacinas/
└── README.md
```

## Instalação e execução local

### Requisitos

- Windows ou ambiente compatível com Apache e PHP.
- XAMPP ou instalação equivalente com Apache, PHP e MySQL.
- PHP com as extensões MySQLi, Fileinfo e Mbstring habilitadas.
- Navegador web atualizado.
- Git, caso o projeto seja obtido por clonagem.

### 1. Obter o projeto

Clone o repositório:

```bash
git clone https://github.com/giimendonca/TCC_WILDKEEPER.git
```

Coloque a pasta do projeto no diretório publicado pelo Apache. No XAMPP para Windows, o caminho de referência é:

```text
C:\xampp\htdocs\TCC_WILDKEEPER
```

Mantenha o nome da pasta `TCC_WILDKEEPER`, pois os caminhos utilizados pela aplicação consideram essa raiz. O repositório também contém `src/alimentacoes/` apenas como diretório vazio de organização; o módulo está descontinuado e não faz parte da aplicação.

### 2. Iniciar os serviços

Abra o painel do XAMPP e inicie os serviços **Apache** e **MySQL**.

### 3. Criar o banco de dados

1. Acesse o phpMyAdmin.
2. Importe o arquivo `banco/script.sql`.
3. O script cria e estrutura o banco `wildkeeper`, incluindo as tabelas e os registros iniciais de referência.
4. Confirme a criação da tabela `login_rate_limits`.

Se o banco já possuir dados, faça backup e avalie as alterações antes de executar scripts SQL. Não execute o script completo de criação sobre uma base em uso sem verificar seus comandos.

### 4. Configurar a conexão

Abra:

`src/includes/conexao.php`

Configure host, usuário, senha e nome do banco conforme o MySQL do ambiente local. O banco utilizado pelo projeto é `wildkeeper`.

Não publique credenciais reais nem as inclua em commits.

### 5. Configurar a chave de segurança do login

O mecanismo de limitação de tentativas de login utiliza a variável de ambiente `WILKEEPER_LOGIN_RATE_LIMIT_KEY`. Ela deve conter uma chave aleatória de 32 bytes, representada por 64 caracteres hexadecimais.

Gere a chave pelo PowerShell:

```powershell
php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
```

Se `php` não estiver disponível no PATH, execute o comando usando o caminho completo do PHP instalado.

No XAMPP, abra o arquivo:

```text
C:\xampp\apache\conf\httpd.conf
```

Adicione a diretiva abaixo, substituindo o texto de exemplo pela chave gerada:

```apache
SetEnv WILDKEEPER_LOGIN_RATE_LIMIT_KEY "COLE_AQUI_SUA_CHAVE_GERADA"
```

Salve o arquivo e reinicie o Apache pelo painel do XAMPP.

**Importante:**
- Não coloque a chave no repositório, em arquivos versionados ou em commits.
- Cada instalação com banco de dados próprio deve utilizar sua própria chave.
- Se diferentes instalações compartilharem o mesmo banco, todas devem utilizar a mesma chave secreta.
- A configuração é feita no Apache local e não exige alterar a pasta `htdocs` ou a URL do projeto.

### 6. Acessar o sistema

Com Apache e MySQL ativos, abra no navegador:

```text
http://localhost/TCC_WILDKEEPER/
```

Na página inicial, utilize **Cadastrar Instituição** para criar a instituição e a primeira conta administradora. Depois do cadastro, entre com o e-mail e a senha definidos.

## Equipe

- **Giovana Mendonça Raimundo**
- **Giovanna Ramos de Oliveira**

Turma 2B - SESI

## Documentação

A documentação complementar está organizada em `docs/`:

| Documento | Conteúdo |
|---|---|
| [Manual do Usuário](docs/manuais/manual-do-usuario.md) | Orientações para utilizar os módulos e funcionalidades |
| [Manual Técnico](docs/manuais/manual-tecnico.md) | Instalação, configuração, arquitetura e segurança |
| [Requisitos do Sistema](docs/requisitos.md) | Requisitos funcionais e não funcionais |
| [Módulos do Sistema](docs/modulos.md) | Descrição dos módulos e do escopo |
| [Guia do Projeto](docs/guia-do-projeto.md) | Organização e padrões de desenvolvimento |
| [Design System](docs/design-system.md) | Identidade visual e padrões de interface |
| [Manual do Projeto](docs/manuais/manual-do-projeto.md) | Visão geral do projeto |
| [Diagramas](docs/diagramas/) | Arquitetura e modelo de dados |
| [Testes](docs/testes/) | Casos de teste e evidências |
| [Atas](docs/atas/) | Registros de reuniões |

---

**WildKeeper | Versão 1.0.0 | 2026**
