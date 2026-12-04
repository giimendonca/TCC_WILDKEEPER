# Arquitetura do Sistema | WildKeeper

**Versão documentada:** 1.0.0  
**Estilo arquitetural:** aplicação web cliente-servidor, com organização procedural por módulos  
**Persistência:** MySQL  
**Ambiente de referência:** Apache e PHP por meio do XAMPP

## 1. Visão geral

O WildKeeper utiliza uma arquitetura web tradicional. O navegador apresenta a interface e envia requisições HTTP ao Apache. O servidor executa os arquivos PHP, aplica validações e regras de negócio, utiliza componentes compartilhados e acessa o banco MySQL por meio do MySQLi. As respostas são devolvidas ao navegador em HTML, CSS e JavaScript.

A aplicação é organizada por funcionalidades e arquivos compartilhados. **Não é uma implementação MVC estrita**, nem utiliza framework PHP.

## 2. Diagrama de componentes e fluxo

```mermaid
flowchart TD
    U[Usuário] --> N[Navegador]
    N -->|HTTP / HTTPS| A[Apache]
    A --> PHP[Aplicação PHP]
    PHP --> PUB[Páginas públicas]
    PHP --> MOD[Módulos internos]
    MOD --> AUTH[Autenticação e autorização]
    MOD --> INC[Includes compartilhados]
    PUB --> INC
    INC --> DBL[Conexão MySQLi e funções]
    AUTH --> DB[(Banco MySQL: wildkeeper)]
    DBL --> DB
    MOD --> ASSET[Assets: CSS, JavaScript e imagens]
    MOD --> FS[(Arquivos de fotografias)]
    FS --> IMG[assets/img/animais/]
    DB --> DATA[(Dados relacionais)]
```

## 3. Camadas lógicas

| Componente | Responsabilidade | Localização de referência |
|---|---|---|
| Interface | Formulários, listagens, páginas, estilos e interações | `assets/` e páginas PHP |
| Servidor web | Receber requisições e executar PHP | Apache |
| Páginas públicas | Apresentação inicial, login e cadastro inicial | `src/` e `src/auth/` |
| Módulos | Regras e operações de animais, espécies, habitats, eventos e demais áreas | Diretórios funcionais em `src/` |
| Serviços compartilhados | Conexão, funções auxiliares, autenticação, CSRF e rate limiting | `src/includes/` |
| Persistência relacional | Dados, vínculos, integridade e registros de segurança | MySQL, banco `wildkeeper` |
| Arquivos | Fotografias enviadas para os registros dos animais | `assets/img/animais/` |

## 4. Organização dos módulos

Os diretórios funcionais estão organizados por área de negócio, incluindo autenticação, Dashboard, animais, espécies, habitats, eventos, consultas, vacinas, medicamentos, funcionários, instituição e perfil.

O módulo de Eventos centraliza atividades com tipos como Consulta, Vacinação, Manutenção, Transferência e Outro. Os módulos especializados registram os dados complementares relacionados aos eventos.

O módulo de alimentação foi descontinuado e não integra a arquitetura nem o banco atual.

## 5. Fluxo de uma requisição interna

1. O usuário solicita uma página ou envia um formulário pelo navegador.
2. O Apache encaminha a requisição ao arquivo PHP correspondente.
3. A página carrega os componentes compartilhados necessários.
4. Para páginas internas, a autenticação verifica a sessão e a situação da conta. Operações restritas também verificam o nível de acesso.
5. O processamento valida os dados recebidos e, nas operações protegidas, verifica o token CSRF.
6. Quando necessário, o PHP executa consultas preparadas por meio do MySQLi.
7. Os dados são persistidos ou consultados no MySQL. No envio de fotografias, os arquivos também são armazenados no diretório específico.
8. A aplicação devolve uma resposta ou redirecionamento ao navegador.

## 6. Segurança e limites de confiança

- **Autenticação:** sessão PHP e verificação de senha com `password_verify()`.
- **Autorização:** níveis associados aos cargos e verificações no processamento das páginas.
- **Isolamento institucional:** operações com dados institucionais consideram a instituição vinculada ao usuário autenticado.
- **SQL:** consultas preparadas nas operações que recebem dados externos.
- **CSRF:** tokens de sessão nas operações de escrita protegidas que implementam essa validação. O login não utiliza token CSRF.
- **Tentativas de login:** controle por e-mail/IP e por IP, com registros na tabela `login_rate_limits` e identificadores HMAC.
- **Fotografias:** validação do tipo real do arquivo, tamanho e quantidade, além da associação com animal e instituição.

## 7. Persistência e arquivos

O banco `wildkeeper` armazena os dados relacionais e os vínculos entre instituições, usuários, espécies, habitats, animais e eventos. As fotografias são armazenadas no sistema de arquivos; o banco mantém o caminho e os dados associados ao arquivo.

O script de referência para a estrutura do banco é `banco/script.sql`. O modelo relacional está documentado em [Modelo de Dados](modelo-de-dados.md).

## 8. Referências técnicas

- `src/includes/conexao.php`: conexão com MySQL.
- `src/includes/autenticacao.php`: autenticação de páginas internas e verificação de nível.
- `src/includes/csrf.php`: geração e validação de tokens CSRF.
- `src/includes/login_rate_limit.php`: controle de tentativas de login.
- `src/includes/funcoes.php`: funções compartilhadas.
- `banco/script.sql`: estrutura relacional e dados iniciais de referência.
- `docs/diagramas/modelo-de-dados.md`: entidades e relacionamentos.

---

**WildKeeper | Arquitetura do Sistema | Versão 1.0.0 | 2026**
