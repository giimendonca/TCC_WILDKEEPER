# Guia do Projeto | WildKeeper

**Versão documentada:** 1.0.0  
**Stack:** PHP procedural, MySQL, HTML5, CSS3 e JavaScript  
**Ambiente de referência:** Apache e MySQL pelo XAMPP

## 1. Objetivo

Este guia reúne convenções e decisões técnicas que devem ser observadas durante a manutenção do WildKeeper. Seu objetivo é manter consistência entre os módulos, reduzir erros de integração e facilitar a continuidade do desenvolvimento.

## 2. Tecnologias e arquitetura

- **HTML5:** estrutura das páginas e formulários.
- **CSS3:** identidade visual, layout e responsividade.
- **JavaScript:** interações da interface e validações auxiliares.
- **PHP:** regras de negócio, validações e processamento das requisições.
- **MySQL:** persistência relacional.
- **MySQLi:** comunicação entre PHP e MySQL.
- **Apache/XAMPP:** ambiente local de execução.
- **Git/GitHub:** versionamento e histórico do projeto.

O projeto utiliza PHP procedural, com páginas organizadas por módulos e arquivos compartilhados em `src/includes/`. Não utiliza framework PHP nem implementa MVC estrito.

## 3. Organização do repositório

- `assets/`: CSS, JavaScript, imagens e outros recursos estáticos.
- `banco/`: script SQL de estrutura e arquivos de dados iniciais.
- `docs/`: requisitos, manuais, diagramas, metodologia, testes e padrões.
- `src/`: páginas públicas, autenticação, Dashboard e módulos funcionais.
- `src/includes/`: conexão, funções, autenticação, CSRF, rate limiting e componentes compartilhados.

Os módulos funcionais ficam em diretórios próprios dentro de `src/`. Antes de criar um novo arquivo compartilhado, verificar se a responsabilidade já existe em `src/includes/`.

## 4. Convenções de nomenclatura

### 4.1 Banco de dados

- Tabelas e colunas em `snake_case`.
- Chave primária normalmente nomeada `id`.
- Chaves estrangeiras no padrão `entidade_id`, como `instituicao_id`, `animal_id` e `evento_id`.
- Utilizar InnoDB e codificação `utf8mb4`.
- Valores numéricos devem ser armazenados sem símbolos de unidade.
- Utilizar chaves estrangeiras e restrições de integridade para representar vínculos reais.
- Campos opcionais devem aceitar `NULL` quando essa for a regra de negócio.

### 4.2 PHP

- Variáveis e funções em `camelCase`.
- Arquivos nomeados de forma descritiva, normalmente em letras minúsculas e separados por underscore.
- Utilizar consultas preparadas para valores externos.
- Validar dados no servidor, mesmo quando houver validação HTML ou JavaScript.
- Tratar falhas sem expor detalhes internos do banco ao usuário.
- Reutilizar funções e includes existentes antes de duplicar lógica.

### 4.3 CSS

- Classes em `kebab-case`, por exemplo `.container-login`, `.card-animal` e `.btn-primary`.
- Variáveis globais de identidade visual centralizadas em `assets/css/reset.css`.
- Estilos específicos devem ficar nas folhas correspondentes aos módulos.
- Evitar duplicar regras globais e acumular sobrescritas conflitantes.
- Conferir responsividade, foco visível e contraste nas alterações de interface.

### 4.4 JavaScript

- Variáveis e funções em `camelCase`.
- IDs e seletores devem ser claros e consistentes.
- Em scripts compartilhados, verificar a existência dos elementos antes de associar eventos.
- Não depender exclusivamente de validações no cliente para proteger operações.

## 5. Organização funcional

O sistema utiliza módulos por área de negócio. A lista funcional atual está em `docs/modulos.md`.

O módulo de Eventos centraliza atividades como consultas, vacinações, manutenções, transferências e outros eventos. Os módulos especializados armazenam os detalhes próprios de cada atividade.

O módulo de alimentação foi descontinuado e não integra o escopo atual nem o script SQL.

## 6. Regras de negócio e integridade

- Os registros operacionais devem respeitar a instituição associada ao usuário autenticado.
- Consultas e alterações devem verificar a autorização no servidor.
- Não confiar em IDs enviados pelo navegador sem conferir o vínculo com a instituição.
- Animais devem manter os vínculos corretos com espécie, habitat, instituição e situações.
- Eventos devem respeitar as associações exigidas por seu tipo.
- Consultas, vacinas e manutenções complementam eventos por meio de seus respectivos registros.
- Transferências devem manter o habitat atual do animal e o histórico de movimentações coerentes.
- Fotografias devem permanecer vinculadas ao animal e à instituição correspondentes.

## 7. Segurança e qualidade

- Armazenar senhas com `password_hash()` e verificá-las com `password_verify()`.
- Utilizar consultas preparadas do MySQLi.
- Escapar dados ao exibi-los em HTML, por exemplo com `htmlspecialchars()`.
- Validar dados no servidor e verificar permissões antes de executar operações.
- Restringir operações conforme autenticação, nível de acesso e instituição.
- Validar tokens CSRF nas operações protegidas que implementam essa proteção.
- Aplicar limitação de tentativas no login.
- Não versionar senhas, chaves secretas, tokens ou configurações privadas.
- Não registrar dados pessoais reais em exemplos ou evidências de teste.

### 7.1 Fotografias dos animais

- Formatos aceitos: JPEG, PNG e WebP.
- Limite de tamanho: 5 MB por arquivo.
- Limite de quantidade: 5 fotografias por animal.
- Validar o tipo MIME real do arquivo com Fileinfo.
- Gerar nomes de arquivo no servidor.
- Conferir o vínculo do animal e da fotografia com a instituição.
- Manter consistência entre os arquivos armazenados e os registros no banco.

### 7.2 Rate limiting do login

O controle de tentativas utiliza a tabela `login_rate_limits` e a variável de ambiente `WILKEEPER_LOGIN_RATE_LIMIT_KEY`. A chave é configurada no Apache do ambiente local e não deve ser incluída no repositório. O procedimento de configuração está no Manual Técnico.

## 8. Unidades de medida

Os valores são armazenados sem símbolos de unidade e apresentados com a unidade correspondente na interface.

| Campo | Unidade |
|---|---|
| `vida_media` | anos |
| `peso_medio` | kg |
| `altura_media` | cm |
| `animais.peso` | kg |
| `animais.altura` | cm |
| `habitats.temperatura` | °C |
| `habitats.umidade` | % |
| `habitats.capacidade` | animais |
| `medicamentos.estoque` | unidades |
| Dosagem de medicamentos | Texto conforme prescrição |

### Regras

- Umidade relativa deve ser expressa em porcentagem, entre 0 e 100.
- Capacidade representa a quantidade máxima de animais no habitat.
- Estoque representa a quantidade disponível em unidades.
- A dosagem é texto para permitir diferentes unidades de prescrição, como mg ou mL.

## 9. Alterações no banco de dados

Antes de modificar a estrutura:

1. Conferir a definição atual em `banco/script.sql`.
2. Identificar as páginas PHP e consultas que utilizam a tabela ou coluna.
3. Verificar chaves estrangeiras, índices, restrições e dados existentes.
4. Fazer backup antes de alterações que possam afetar registros.
5. Atualizar o script SQL de referência.
6. Atualizar `docs/diagramas/modelo-de-dados.md`.
7. Testar cadastro, consulta, edição e exclusão dos módulos afetados.

O script `banco/script.sql` é a referência de criação da estrutura do projeto. Não deve ser tratado como migração incremental universal nem executado indiscriminadamente em bancos com dados.

## 10. Testes e validação

Após alterações, executar os casos aplicáveis de `docs/testes/casos-de-teste.md`. Conforme a área modificada, verificar:

- Login, logout, sessão e níveis de acesso.
- Cadastro, consulta, edição e exclusão.
- Filtros e pesquisas.
- Vínculos entre instituições e registros.
- Associações entre eventos e módulos especializados.
- Tokens CSRF nas operações protegidas.
- Limites e formatos de fotografias.
- Responsividade e mensagens da interface.

Atualizar os casos de teste quando uma nova regra ou funcionalidade for introduzida.

## 11. Padrão de commits

Utilizar, quando possível, prefixos que indiquem a natureza da alteração:

- `feat:` nova funcionalidade.
- `fix:` correção.
- `docs:` documentação.
- `style:` alterações visuais sem mudança de lógica.
- `refactor:` reorganização interna sem mudança de comportamento.
- `chore:` manutenção e configuração.
- `test:` inclusão ou ajuste de testes.

As mensagens devem descrever a alteração de forma objetiva. Não incluir credenciais, chaves secretas ou dados pessoais no conteúdo dos commits.

## 12. Documentos relacionados

- Requisitos: `docs/requisitos.md`
- Módulos: `docs/modulos.md`
- Metodologia: `docs/scrum.md`
- Identidade visual: `docs/design-system.md`
- Arquitetura: `docs/diagramas/arquitetura.md`
- Modelo de dados: `docs/diagramas/modelo-de-dados.md`
- Testes: `docs/testes/`
- Manuais: `docs/manuais/`

---

**WildKeeper | Guia do Projeto | Versão 1.0.0 | 2026**
