# Manual Técnico | WildKeeper

**Versão do sistema:** 1.0.0  
**Tecnologias:** PHP, MySQL, HTML5, CSS3 e JavaScript  
**Ambiente de referência:** Windows, Apache e MySQL por meio do XAMPP  
**Repositório:** https://github.com/giimendonca/TCC_WILDKEEPER

## 1. Apresentação técnica

O WildKeeper é uma aplicação web voltada ao gerenciamento de zoológicos e instituições de conservação animal. O sistema centraliza informações sobre instituições, funcionários, espécies, habitats, animais, eventos, consultas veterinárias, vacinação e medicamentos.

A aplicação foi desenvolvida com PHP e MySQL no back-end e HTML, CSS e JavaScript no front-end. O PHP utiliza uma organização procedural, com páginas distribuídas por módulos e arquivos compartilhados em `src/includes/`. O projeto não utiliza framework PHP nem implementa uma arquitetura MVC estrita.

O Apache recebe as requisições HTTP, executa os arquivos PHP e entrega as páginas ao navegador. O MySQL armazena os registros do sistema. Os recursos estáticos, como folhas de estilo, scripts JavaScript e imagens, ficam no diretório `assets/`.

## 2. Tecnologias e dependências

| Tecnologia | Responsabilidade |
|---|---|
| PHP | Regras de negócio, validações, autenticação e comunicação com o banco |
| MySQL | Persistência dos dados relacionais |
| MySQLi | Conexão e execução de consultas SQL no PHP |
| HTML5 | Estrutura das páginas e formulários |
| CSS3 | Identidade visual, layout e responsividade |
| JavaScript | Interações da interface e validações auxiliares |
| Apache | Servidor HTTP e interpretação dos arquivos PHP |
| XAMPP | Ambiente local integrado para Apache, PHP e MySQL |
| Git e GitHub | Versionamento e armazenamento do código-fonte |

### 2.1 Requisitos do ambiente

Para executar o projeto localmente, é necessário:

- Sistema operacional compatível com a instalação do XAMPP, utilizando Windows como ambiente de referência.
- Apache com suporte à execução de PHP.
- PHP com as extensões **MySQLi**, **Fileinfo** e **Mbstring** habilitadas.
- MySQL ou MariaDB com suporte ao mecanismo InnoDB e aos recursos SQL utilizados no script do projeto.
- Navegador atualizado.
- Git, caso a obtenção ou atualização do código seja feita por clonagem.

As funções nativas de sessão, geração de valores aleatórios, hash e validação de endereços IP também são utilizadas pelo código PHP.

## 3. Organização do repositório

A estrutura principal está organizada da seguinte forma:

| Diretório/arquivo | Finalidade |
|---|---|
| `assets/` | Arquivos estáticos da aplicação |
| `assets/css/` | Folhas de estilo |
| `assets/js/` | Scripts JavaScript |
| `assets/img/` | Logotipos, imagens institucionais e fotografias dos animais |
| `banco/` | Scripts SQL de estrutura e dados |
| `docs/` | Documentação técnica, funcional e de testes |
| `src/` | Páginas públicas e módulos internos |
| `src/includes/` | Conexão, autenticação, funções e componentes compartilhados |
| `src/auth/` | Login, processamento da autenticação e logout |
| `src/setup/` | Cadastro inicial da instituição e do administrador |

Os módulos funcionais possuem diretórios próprios dentro de `src/`, como `animais/`, `especies/`, `habitats/`, `eventos/`, `consultas/`, `vacinas/`, `medicamentos/`, `manutencoes/`, `funcionarios/`, `instituicao/` e `perfil/`. O diretório `politicas/` reúne páginas públicas relacionadas às políticas do sistema. O diretório `alimentacoes/` permanece apenas como pasta vazia de organização e não representa um módulo ativo.

### 3.1 Arquivos compartilhados relevantes

- `src/includes/conexao.php`: estabelece a conexão MySQLi e define a codificação da conexão como UTF-8.
- `src/includes/funcoes.php`: reúne funções auxiliares de validação, consultas e contagens utilizadas pelas páginas.
- `src/includes/autenticacao.php`: verifica a existência da sessão, consulta a situação do usuário e aplica a verificação de nível de acesso.
- `src/includes/csrf.php`: gera, disponibiliza e valida tokens de proteção contra requisições CSRF.
- `src/includes/login_rate_limit.php`: implementa o controle de tentativas de autenticação.
- `src/includes/dashboard-header.php`: apresenta a navegação interna e o formulário de logout.

## 4. Instalação e configuração local

### 4.1 Preparação do servidor

1. Instale o XAMPP ou um ambiente equivalente com Apache, PHP e MySQL.
2. Inicie os serviços **Apache** e **MySQL** pelo painel de controle do XAMPP.
3. Coloque o repositório na pasta de publicação do Apache, normalmente `C:\\xampp\\htdocs\\TCC_WILDKEEPER`.
4. Preserve o nome da pasta `TCC_WILDKEEPER` no ambiente de referência, pois os caminhos utilizados pela interface apontam para essa raiz.
5. Confirme que o Apache está interpretando arquivos PHP e que o MySQL está em execução.

### 4.2 Configuração da conexão com o banco

A conexão é realizada em `src/includes/conexao.php`, por meio da extensão MySQLi. O arquivo define host, usuário, senha e nome do banco, ativa o modo estrito de relatório de erros do MySQLi e configura a conexão para utilizar `utf8mb4`.

Antes de executar o sistema em outro computador, ajuste os parâmetros de conexão de acordo com o MySQL daquele ambiente. Utilize credenciais próprias e mantenha senhas fora de commits, capturas de tela e documentação pública. Em ambientes compartilhados ou de produção, prefira um usuário de banco com permissões limitadas ao banco utilizado pela aplicação, em vez de uma conta administrativa do MySQL.

O banco utilizado pelo projeto chama-se `wildkeeper`.

### 4.3 Criação da estrutura do banco

1. Abra o phpMyAdmin ou outro cliente MySQL.
2. Importe o arquivo `banco/script.sql`.
3. O script cria o banco `wildkeeper`, seleciona esse banco e define as tabelas, relacionamentos, índices, restrições e registros iniciais de referência.
4. Confirme que a tabela `login_rate_limits` também foi criada.
5. Configure a conexão em `src/includes/conexao.php` com os dados do servidor local.

As tabelas utilizam InnoDB e codificação `utf8mb4`. O script inclui registros de referência para cargos, categorias, classificações alimentares, riscos de extinção e situações utilizadas pelos cadastros.

O arquivo `banco/seed.sql`, quando utilizado para demonstração, deve ser avaliado antes da execução. Não o execute indiscriminadamente em uma base que já contenha registros.

**Cuidados com bancos existentes:** faça backup antes de executar scripts SQL em uma base com dados. O arquivo `banco/script.sql` é a referência de criação da estrutura do projeto e não deve ser tratado como um mecanismo universal de migração incremental. Para atualizar uma instalação existente, compare a estrutura atual com o script e aplique somente as alterações necessárias, preservando os dados.

### 4.4 Configuração do Apache e acesso

O arquivo `.htaccess` na raiz do projeto contém regras de reescrita para permitir que determinadas rotas sem a extensão `.php` sejam encaminhadas ao arquivo PHP correspondente. Para que essas regras funcionem, o módulo `mod_rewrite` do Apache deve estar habilitado e a configuração do servidor deve permitir o uso das regras locais do diretório.

No ambiente de referência, a aplicação é acessada em:

`http://localhost/TCC_WILDKEEPER/`

As páginas públicas ficam na área `src/`, e o acesso ao ambiente interno é realizado pela tela de login em `src/auth/login.php`.

### 4.5 Primeiro cadastro

Na tela pública, acesse **Cadastrar Instituição**. O formulário é dividido em etapas e solicita os dados institucionais, endereço e dados do administrador inicial.

Ao concluir o cadastro, o sistema grava a instituição e o primeiro usuário administrador em uma transação no banco de dados. A senha é armazenada por meio de `password_hash()`, e o usuário recebe o nível de acesso de Administrador. Após o cadastro, o acesso é realizado pela tela de login com o e-mail e a senha informados.

O campo website da instituição é opcional. Quando preenchido, o endereço deve ser uma URL válida.

## 5. Banco de dados e persistência

O banco relacional organiza os dados por entidades e relacionamentos definidos por chaves primárias e estrangeiras. As tabelas operacionais que pertencem a uma instituição possuem associação por `instituicao_id`, permitindo que as consultas e operações sejam delimitadas ao contexto institucional do usuário autenticado.

### 5.1 Principais grupos de tabelas

| Grupo | Tabelas e finalidade |
|---|---|
| Instituição e usuários | `instituicoes`, `users`, `cargos`: dados institucionais, contas e níveis de acesso |
| Classificação de espécies | `categorias`, `classificacao_alimentar`, `risco_extincao`, `especies`: informações taxonômicas e classificatórias utilizadas pelo cadastro |
| Animais e habitats | `animais`, `habitats`, `status_animais`, `saude_status`: registros dos animais, localização e situações |
| Fotografias | `animais_fotos`: caminho do arquivo, descrição e vínculo com animal e instituição |
| Eventos | `eventos`: agenda de atividades, período, responsável, situação e tipo |
| Rotinas veterinárias | `consultas`, `vacinas`, `medicamentos`, `medicamentos_consulta`: atendimentos, vacinação e prescrições |
| Histórico | `historico_habitats`: registro das transferências e mudanças de habitat |
| Segurança | `login_rate_limits`: contadores e bloqueios relacionados às tentativas de login |

O módulo de alimentação foi descontinuado e a tabela `alimentacoes` não integra a estrutura atual do banco.

### 5.2 Eventos e registros relacionados

A tabela `eventos` centraliza atividades da instituição. Os tipos previstos na estrutura atual são **Consulta**, **Vacinação**, **Manutenção**, **Transferência** e **Outro**.

As associações são definidas pelo tipo: consultas e vacinações são relacionadas a animais; manutenções são relacionadas a habitats; transferências relacionam o animal e o habitat de destino. Os detalhes específicos de consultas, vacinas e manutenções são armazenados em tabelas próprias vinculadas ao evento.

O histórico de habitats registra o animal, o habitat anterior, o novo habitat, a data, o motivo, o funcionário responsável, o evento relacionado e a instituição.

### 5.3 Integridade e consultas

As chaves estrangeiras mantêm a integridade entre os registros relacionados. O código utiliza consultas preparadas do MySQLi para operações que recebem valores externos, vinculando os parâmetros antes da execução. As consultas também aplicam filtros institucionais nas operações de dados que pertencem a uma instituição.

O detalhamento das entidades e dos relacionamentos está em `docs/diagramas/modelo-de-dados.md`; a definição completa de tabelas e restrições está em `banco/script.sql`.

### 5.4 Dashboard e alertas de estoque

O Dashboard consulta os registros vinculados à instituição autenticada para montar os indicadores, gráficos, próximos eventos e alertas apresentados na interface. A situação do estoque de medicamentos é resumida em um único card, que exibe as quantidades sem estoque e com estoque baixo. A classe visual do card prioriza a situação crítica quando há medicamentos sem estoque; na ausência dela, considera o estoque baixo; quando nenhuma das duas situações ocorre, apresenta o estado positivo. O card direciona o usuário ao módulo de Medicamentos.

O limite de estoque baixo utilizado pelo Dashboard é de até 5 unidades. **Ponto de atenção:** a função `countMedicamentosEstoque()` utiliza a condição `estoque <= 5`, portanto também inclui itens com estoque zero. Como existe uma contagem separada para itens sem estoque, os números podem se sobrepor. Se a intenção for apresentar categorias mutuamente exclusivas, o cálculo de estoque baixo deve desconsiderar os registros com estoque igual a zero.

## 6. Autenticação, sessões e autorização

### 6.1 Login

O formulário de login envia e-mail e senha por requisição POST para `src/auth/verificar_login.php`. O processamento:

1. Confere se a requisição utiliza o método POST.
2. Normaliza o e-mail recebido e valida os dados para consulta.
3. Verifica a configuração da chave HMAC exigida pelo controle de tentativas.
4. Consulta o usuário e verifica a senha com `password_verify()`.
5. Confirma que a conta está com situação **Ativo**.
6. Em caso de autenticação bem-sucedida, inicia a sessão e regenera o identificador com `session_regenerate_id(true)`.
7. Armazena na sessão os dados necessários à identificação do usuário, cargo, nível de acesso e instituição.
8. Redireciona o usuário ao dashboard.

Quando o e-mail não corresponde a uma conta, o sistema também executa a verificação de senha com um hash fictício válido, reduzindo diferenças evidentes no processamento entre contas existentes e inexistentes. As mensagens de falha de autenticação são genéricas.

### 6.2 Sessão e situação do usuário

As páginas internas utilizam a sessão PHP para identificar o usuário autenticado. O arquivo `src/includes/autenticacao.php` verifica se existe um identificador de usuário na sessão e consulta a situação atual da conta no banco. Contas inexistentes ou que não estejam com situação **Ativo** têm a sessão encerrada e são redirecionadas ao login.

O identificador da sessão é regenerado após o login bem-sucedido. O projeto utiliza as funções nativas de sessão do PHP.

### 6.3 Níveis de acesso

A autorização é baseada no valor numérico do nível associado ao cargo. A função `nivelMinimo()` verifica se o nível armazenado na sessão atende ao nível mínimo exigido por uma funcionalidade, e `requireNivel()` impede a continuação quando o requisito não é atendido.

| Cargo | Nível |
|---|---:|
| Administrador | 100 |
| Veterinário | 60 |
| Biólogo | 50 |
| Tratador | 40 |
| Recepcionista | 20 |

A verificação é cumulativa: um usuário com nível superior atende a uma exigência de nível mínimo inferior. A navegação interna também apresenta os módulos conforme o nível de acesso.

### 6.4 Logout

O encerramento da sessão é realizado por POST. O formulário de logout envia um token CSRF; após a validação, o sistema limpa os dados da sessão, executa `session_destroy()` e redireciona para a tela de login.

## 7. Proteções de segurança implementadas

### 7.1 Hash de senhas

As senhas dos usuários não são armazenadas em texto puro. O cadastro utiliza `password_hash()` com `PASSWORD_DEFAULT`, e a autenticação utiliza `password_verify()` para conferir a senha informada.

### 7.2 Proteção contra CSRF

O arquivo `src/includes/csrf.php` gera um token aleatório associado à sessão. O token é enviado em campos ocultos de formulários protegidos e validado em requisições POST por meio de `hash_equals()`.

Quando o token está ausente ou não corresponde ao valor da sessão, a requisição é interrompida com resposta HTTP 403. A proteção está aplicada às operações de escrita selecionadas, incluindo cadastro inicial, alterações de dados, gerenciamento de fotografias e logout.

O formulário de login não utiliza token CSRF. A validação CSRF descrita nesta seção corresponde às operações que incluem explicitamente o token e exigem sua validação no processamento.

### 7.3 Limitação de tentativas de login

O controle de tentativas é implementado em `src/includes/login_rate_limit.php` e utiliza a tabela `login_rate_limits`.

| Escopo | Limite | Janela |
|---|---:|---:|
| Combinação de e-mail e IP | 5 tentativas | 15 minutos |
| Endereço IP | 20 tentativas | 15 minutos |

Ao atingir o limite, o acesso é bloqueado pelo período de 15 minutos. O processamento informa o tempo restante por meio do cabeçalho HTTP `Retry-After` e apresenta uma mensagem genérica ao usuário.

Os identificadores são calculados com HMAC-SHA-256 usando a chave secreta configurada no ambiente. O banco armazena o resultado binário do HMAC, em vez de armazenar diretamente o e-mail e o endereço IP utilizados como referência. Os registros antigos podem ser removidos gradualmente pelo próprio processamento de tentativas.

### 7.4 Validação de dados e arquivos

Os formulários são processados no servidor, com validações de campos, formatos e relacionamentos. As operações com valores externos utilizam consultas preparadas. Os dados apresentados em páginas são escapados com funções como `htmlspecialchars()`.

O envio de fotografias utiliza validação do tipo MIME real do arquivo por meio de Fileinfo, limite de tamanho e limite de quantidade. A operação de inclusão de fotografias utiliza transação no banco e remove arquivos já gravados quando ocorre falha no processamento.

### 7.5 Isolamento por instituição

Os registros operacionais são consultados e manipulados considerando a instituição associada ao usuário autenticado. As operações de fotografia, por exemplo, verificam o vínculo do animal e das imagens com a instituição antes de permitir alterações. Essa separação evita que o usuário opere registros de outra instituição por meio de identificadores enviados na requisição.

## 8. Gerenciamento de fotografias dos animais

O módulo de fotografias armazena os arquivos em `assets/img/animais/` e registra no banco o caminho, a descrição, o animal e a instituição relacionados.

As regras aplicadas no processamento são:

- Formatos aceitos: JPEG, PNG e WebP.
- Tamanho máximo: 5 MB por arquivo.
- Quantidade máxima: 5 fotografias por animal, considerando as imagens já cadastradas.
- Cada fotografia deve possuir uma descrição de até 255 caracteres.
- Arquivos sem seleção são ignorados, sem serem tratados como falha de envio.
- O tipo do arquivo é verificado pelo conteúdo MIME com Fileinfo.
- O nome armazenado no diretório é gerado aleatoriamente, sem reutilizar o nome original enviado pelo usuário.
- O vínculo entre arquivo, animal e instituição é validado no servidor.

A inclusão das imagens e dos respectivos registros é realizada dentro de uma transação. Se ocorrer uma falha, a transação é desfeita e os arquivos que já haviam sido movidos para o diretório são removidos, evitando registros incompletos.

## 9. Configuração da chave do rate limiting

A autenticação exige a variável de ambiente `WILKEEPER_LOGIN_RATE_LIMIT_KEY`. O valor deve conter uma chave aleatória de 32 bytes representada por 64 caracteres hexadecimais.

No Windows com XAMPP, a geração pode ser realizada no PowerShell:

```powershell
php -r "echo bin2hex(random_bytes(32)), PHP_EOL;"
```

Se o comando `php` não estiver disponível no PATH, utilize o executável PHP instalado no computador.

No arquivo de configuração do Apache, normalmente `C:\\xampp\\apache\\conf\\httpd.conf`, adicione a diretiva abaixo substituindo o texto de exemplo pela chave gerada:

```apache
SetEnv WILKEEPER_LOGIN_RATE_LIMIT_KEY "COLE_AQUI_SUA_CHAVE_GERADA"
```

Em seguida:

1. Salve o arquivo de configuração.
2. Reinicie o Apache pelo painel do XAMPP.
3. Acesse a tela de login e confirme o funcionamento da autenticação.

A chave deve ser mantida em sigilo e não deve ser incluída no código-fonte, em arquivos versionados, no banco de dados ou em commits.

Cada instalação independente, com banco próprio, deve utilizar sua própria chave. Se diferentes instâncias compartilharem o mesmo banco, todas devem utilizar a mesma chave para calcular identificadores HMAC compatíveis.

Essa configuração é realizada no Apache do ambiente local. Ela não exige alteração na pasta `htdocs` nem na URL do projeto. A variável fica disponível aos projetos atendidos por aquela instância do Apache, mas só é utilizada pelos componentes que a consultam.

## 10. Diagnóstico e solução de problemas

| Sintoma | Verificações |
|---|---|
| Página não abre | Confirme se o Apache está ativo, se o projeto está na pasta publicada e se o endereço acessado corresponde à pasta `TCC_WILDKEEPER`. |
| Código PHP aparece como texto ou não é processado | Verifique se o acesso está sendo feito pelo Apache e se o PHP está corretamente integrado ao servidor. |
| Erro de conexão com o banco | Confirme se o MySQL está ativo, se o banco `wildkeeper` existe e se os parâmetros de conexão em `src/includes/conexao.php` correspondem ao ambiente. |
| Erro relacionado a tabela inexistente | Confira a importação de `banco/script.sql` e a existência da tabela necessária. |
| Login informa que não pode ser processado | Confira a variável `WILKEEPER_LOGIN_RATE_LIMIT_KEY`, o formato de 64 caracteres hexadecimais, a reinicialização do Apache e a existência da tabela `login_rate_limits`. |
| Login informa excesso de tentativas | Aguarde o período de bloqueio indicado e confira se o relógio do servidor está correto. |
| Requisição retorna HTTP 403 | Verifique se o formulário enviou o token CSRF correspondente à sessão atual e se a sessão permanece ativa. |
| Fotografias não são enviadas | Confira as extensões Fileinfo e Mbstring, as permissões de escrita no diretório `assets/img/animais/`, o limite de upload do PHP e as regras de formato, tamanho e quantidade do sistema. |
| Recursos visuais não carregam | Verifique os caminhos dos arquivos em `assets/`, a URL base do projeto e o console do navegador. |
| Rotas sem extensão não funcionam | Verifique se `mod_rewrite` está habilitado e se o Apache permite as regras definidas no `.htaccess`. |

Para investigar falhas, consulte os registros de erro do Apache e do PHP e o console do navegador. Mensagens técnicas detalhadas devem permanecer nos registros de diagnóstico, não expostas aos usuários finais. Nunca compartilhe senhas, tokens de sessão ou a chave HMAC durante a investigação.

## 11. Manutenção e versionamento

Para manter a integridade do projeto durante alterações futuras:

1. Faça backup do banco antes de modificar sua estrutura ou executar scripts que alterem dados.
2. Desenvolva e teste alterações em ambiente separado do banco utilizado na demonstração.
3. Utilize consultas preparadas e mantenha validações no servidor.
4. Preserve as verificações de autenticação, nível de acesso, instituição e CSRF nas operações protegidas.
5. Ao alterar o banco, atualize também `banco/script.sql` e `docs/diagramas/modelo-de-dados.md`.
6. Ao alterar funcionalidades, atualize os documentos funcionais e os casos de teste correspondentes.
7. Utilize commits com mensagens descritivas e não versione credenciais, chaves secretas ou dados pessoais reais.
8. Antes de disponibilizar uma nova versão, valide login, permissões, operações dos módulos, isolamento institucional, formulários protegidos e upload de fotografias.

## 12. Documentação técnica relacionada

- `README.md`: apresentação do repositório e configuração local da chave de rate limiting.
- `docs/guia-do-projeto.md`: convenções de desenvolvimento, organização e padrões.
- `docs/modulos.md`: descrição funcional dos módulos.
- `docs/requisitos.md`: requisitos funcionais e não funcionais.
- `docs/diagramas/arquitetura.md`: visão da arquitetura da aplicação.
- `docs/diagramas/modelo-de-dados.md`: visão das entidades e relacionamentos.
- `docs/testes/casos-de-teste.md`: casos de teste funcionais e de segurança.
- `docs/manuais/manual-do-usuario.md`: orientação de uso do sistema.

---

**WildKeeper | Manual Técnico | Versão 1.0.0 | 2026**
