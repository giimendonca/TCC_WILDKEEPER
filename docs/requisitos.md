# Requisitos do Sistema | WildKeeper

**Versão:** 1.0.0  
**Situação:** requisitos funcionais e não funcionais implementados na versão documentada.

Este documento apresenta os requisitos que orientaram o desenvolvimento do WildKeeper e correspondem às funcionalidades disponibilizadas na versão 1.0.0. A validação funcional está registrada em `docs/testes/casos-de-teste.md`, com 46 casos documentados, sendo 45 aprovados e 1 pendente.

## 1. Requisitos funcionais

### 1.1 Autenticação e controle de acesso

- **RF01:** O sistema deve permitir que usuários autenticados acessem o ambiente interno. **(Implementado)**
- **RF02:** O sistema deve permitir o encerramento seguro da sessão por meio do logout. **(Implementado)**
- **RF03:** O sistema deve restringir funcionalidades conforme o nível de acesso associado ao cargo do usuário. **(Implementado)**
- **RF04:** O sistema deve impedir a autenticação de contas inativas. **(Implementado)**
- **RF05:** O sistema deve limitar tentativas consecutivas de autenticação por combinação de e-mail e endereço IP e também por endereço IP. **(Implementado)**
- **RF06:** O sistema deve apresentar mensagens genéricas de falha de autenticação, sem revelar se o e-mail informado está cadastrado. **(Implementado)**

### 1.2 Instituição e usuários

- **RF07:** O sistema deve permitir o cadastro inicial de uma instituição e de seu usuário administrador. **(Implementado)**
- **RF08:** O sistema deve validar os campos dos formulários e impedir duplicidade de identificadores definidos como únicos. **(Implementado)**
- **RF09:** O sistema deve permitir consultar e atualizar os dados da instituição vinculada ao usuário autenticado. **(Implementado)**
- **RF10:** O sistema deve permitir cadastrar e consultar funcionários vinculados à instituição. **(Implementado)**
- **RF11:** O sistema deve permitir pesquisar e filtrar funcionários por nome, cargo e situação funcional. **(Implementado)**
- **RF12:** O sistema deve permitir ao usuário consultar e atualizar os dados pessoais permitidos em seu perfil. **(Implementado)**

### 1.3 Cadastros de conservação

- **RF13:** O sistema deve permitir cadastrar e consultar espécies, incluindo classificação e características. **(Implementado)**
- **RF14:** O sistema deve permitir cadastrar, consultar e atualizar habitats vinculados à instituição. **(Implementado)**
- **RF15:** O sistema deve permitir cadastrar, consultar e atualizar animais vinculados à instituição, à espécie e ao habitat. **(Implementado)**
- **RF16:** O sistema deve apresentar informações detalhadas dos animais cadastrados. **(Implementado)**
- **RF17:** O sistema deve permitir associar, visualizar, adicionar e excluir fotografias dos animais, respeitando os limites definidos. **(Implementado)**
- **RF18:** O sistema deve registrar e permitir consultar o histórico de transferências e alterações de habitat dos animais. **(Implementado)**

### 1.4 Eventos e atividades

- **RF19:** O sistema deve permitir cadastrar eventos com tipo, período, funcionário responsável e situação. **(Implementado)**
- **RF20:** O sistema deve permitir consultar, pesquisar e filtrar eventos. **(Implementado)**
- **RF21:** O sistema deve associar eventos de consulta e vacinação aos animais correspondentes. **(Implementado)**
- **RF22:** O sistema deve associar eventos de manutenção aos habitats correspondentes. **(Implementado)**
- **RF23:** O sistema deve registrar transferências relacionando o animal e o habitat de destino. **(Implementado)**
- **RF24:** O sistema deve disponibilizar as situações de evento Agendado, Em andamento, Concluído e Cancelado. **(Implementado)**

### 1.5 Saúde e medicamentos

- **RF25:** O sistema deve permitir registrar consultas veterinárias e suas informações clínicas. **(Implementado)**
- **RF26:** O sistema deve permitir associar medicamentos a uma consulta, registrando dosagem e observações. **(Implementado)**
- **RF27:** O sistema deve permitir cadastrar, consultar e atualizar medicamentos vinculados à instituição. **(Implementado)**
- **RF28:** O sistema deve apresentar informações de fabricante, lote, vencimento e quantidade em estoque dos medicamentos. **(Implementado)**
- **RF29:** O sistema deve permitir registrar vacinações, incluindo vacina aplicada, data de aplicação e próxima aplicação, quando aplicável. **(Implementado)**
- **RF30:** O sistema deve permitir registrar e consultar manutenções de habitats associadas a eventos. **(Implementado)**

### 1.6 Dashboard e relatórios

- **RF31:** O sistema deve apresentar indicadores gerais e quantitativos da instituição autenticada. **(Implementado)**
- **RF32:** O sistema deve apresentar informações resumidas sobre eventos, saúde dos animais e situação do estoque de medicamentos, incluindo as quantidades sem estoque e com estoque baixo em um card consolidado no Dashboard. **(Implementado)**
- **RF33:** O sistema deve disponibilizar a geração de relatório em formato PDF a partir do Dashboard. **(Implementado)**

## 2. Requisitos não funcionais

- **RNF01:** O sistema deve utilizar HTML5, CSS3, JavaScript, PHP e MySQL. **(Implementado)**
- **RNF02:** A interface deve adaptar sua apresentação a diferentes tamanhos de tela. **(Implementado)**
- **RNF03:** A aplicação deve ser acessível por navegadores web modernos. **(Implementado)**
- **RNF04:** As senhas devem ser armazenadas por meio de função apropriada de hash, nunca em texto puro. **(Implementado)**
- **RNF05:** Os dados recebidos devem ser validados no servidor, mesmo quando houver validação complementar no navegador. **(Implementado)**
- **RNF06:** As consultas SQL que recebem dados externos devem utilizar parâmetros preparados. **(Implementado)**
- **RNF07:** O banco de dados deve preservar a integridade dos relacionamentos por meio de chaves e restrições. **(Implementado)**
- **RNF08:** Os dados apresentados nas páginas devem ser tratados para impedir interpretação indevida de conteúdo HTML. **(Implementado)**
- **RNF09:** As operações devem apresentar mensagens compreensíveis de sucesso ou falha, sem expor informações internas sensíveis ao usuário. **(Implementado)**
- **RNF10:** As funcionalidades internas devem respeitar autenticação, autorização por cargo e isolamento dos dados por instituição. **(Implementado)**
- **RNF11:** As operações de escrita protegidas contra CSRF devem validar um token associado à sessão e rejeitar tokens ausentes ou inválidos. **(Implementado)**
- **RNF12:** O processo de autenticação deve limitar tentativas consecutivas e informar adequadamente o período de bloqueio. **(Implementado)**
- **RNF13:** O código-fonte deve manter organização por módulos e arquivos compartilhados, conforme a estrutura documentada do projeto. **(Implementado)**
- **RNF14:** O envio de fotografias deve validar o formato real do arquivo, limitar o tamanho e a quantidade de imagens por animal. **(Implementado)**
- **RNF15:** A interface deve oferecer recursos de navegação responsiva e identificação visual das ações disponíveis. **(Implementado)**

## 3. Funcionalidades fora do escopo da versão 1.0.0

- **Alimentação de animais:** módulo descontinuado durante o desenvolvimento e não incluído na estrutura atual do banco de dados.
- **Configurações gerais independentes:** as informações institucionais são administradas pela área Minha Instituição.
- **Relatórios como módulo independente:** a versão disponibiliza a geração de relatório PDF pelo Dashboard, sem uma área autônoma de relatórios.

## 4. Rastreabilidade e validação

A implementação dos requisitos é documentada e validada pelos seguintes artefatos:

| Documento | Finalidade |
|---|---|
| `docs/modulos.md` | Descrição dos módulos e do escopo funcional |
| `docs/manuais/manual-do-usuario.md` | Orientações de utilização das funcionalidades |
| `docs/manuais/manual-tecnico.md` | Tecnologias, instalação, arquitetura e segurança |
| `docs/diagramas/arquitetura.md` | Representação da arquitetura da aplicação |
| `docs/diagramas/modelo-de-dados.md` | Entidades, tabelas e relacionamentos |
| `docs/testes/casos-de-teste.md` | Casos de teste funcionais e de segurança |

A versão documentada possui **46 casos de teste**: 45 aprovados, 1 pendente e nenhum reprovado. O caso pendente (CT-046) verifica a apresentação consolidada dos alertas de estoque no Dashboard e deve ser executado na versão de apresentação.

---

**WildKeeper | Requisitos do Sistema | Versão 1.0.0 | 2026**
