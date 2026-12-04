# Requisitos do Sistema | WildKeeper

**Versão:** 1.0.0  
**Situação:** requisitos funcionais e não funcionais implementados na versão documentada.

Este documento apresenta os requisitos que orientaram o desenvolvimento do WildKeeper e correspondem às funcionalidades disponibilizadas na versão 1.0.0. A validação funcional está registrada em `docs/testes/casos-de-teste.md`, com 45 casos aprovados.

## 1. Requisitos funcionais

### 1.1 Autenticação e controle de acesso

- **RF01:** O sistema deve permitir que usuários autenticados acessem o ambiente interno. <badge>Implementado</badge>
- **RF02:** O sistema deve permitir o encerramento seguro da sessão por meio do logout. <badge>Implementado</badge>
- **RF03:** O sistema deve restringir funcionalidades conforme o nível de acesso associado ao cargo do usuário. <badge>Implementado</badge>
- **RF04:** O sistema deve impedir a autenticação de contas inativas. <badge>Implementado</badge>
- **RF05:** O sistema deve limitar tentativas consecutivas de autenticação por combinação de e-mail e endereço IP e também por endereço IP. <badge>Implementado</badge>
- **RF06:** O sistema deve apresentar mensagens genéricas de falha de autenticação, sem revelar se o e-mail informado está cadastrado. <badge>Implementado</badge>

### 1.2 Instituição e usuários

- **RF07:** O sistema deve permitir o cadastro inicial de uma instituição e de seu usuário administrador. <badge>Implementado</badge>
- **RF08:** O sistema deve validar os campos dos formulários e impedir duplicidade de identificadores definidos como únicos. <badge>Implementado</badge>
- **RF09:** O sistema deve permitir consultar e atualizar os dados da instituição vinculada ao usuário autenticado. <badge>Implementado</badge>
- **RF10:** O sistema deve permitir cadastrar e consultar funcionários vinculados à instituição. <badge>Implementado</badge>
- **RF11:** O sistema deve permitir pesquisar e filtrar funcionários por nome, cargo e situação funcional. <badge>Implementado</badge>
- **RF12:** O sistema deve permitir ao usuário consultar e atualizar os dados pessoais permitidos em seu perfil. <badge>Implementado</badge>

### 1.3 Cadastros de conservação

- **RF13:** O sistema deve permitir cadastrar e consultar espécies, incluindo classificação e características. <badge>Implementado</badge>
- **RF14:** O sistema deve permitir cadastrar, consultar e atualizar habitats vinculados à instituição. <badge>Implementado</badge>
- **RF15:** O sistema deve permitir cadastrar, consultar e atualizar animais vinculados à instituição, à espécie e ao habitat. <badge>Implementado</badge>
- **RF16:** O sistema deve apresentar informações detalhadas dos animais cadastrados. <badge>Implementado</badge>
- **RF17:** O sistema deve permitir associar, visualizar, adicionar e excluir fotografias dos animais, respeitando os limites definidos. <badge>Implementado</badge>
- **RF18:** O sistema deve registrar e permitir consultar o histórico de transferências e alterações de habitat dos animais. <badge>Implementado</badge>

### 1.4 Eventos e atividades

- **RF19:** O sistema deve permitir cadastrar eventos com tipo, período, funcionário responsável e situação. <badge>Implementado</badge>
- **RF20:** O sistema deve permitir consultar, pesquisar e filtrar eventos. <badge>Implementado</badge>
- **RF21:** O sistema deve associar eventos de consulta e vacinação aos animais correspondentes. <badge>Implementado</badge>
- **RF22:** O sistema deve associar eventos de manutenção aos habitats correspondentes. <badge>Implementado</badge>
- **RF23:** O sistema deve registrar transferências relacionando o animal e o habitat de destino. <badge>Implementado</badge>
- **RF24:** O sistema deve disponibilizar as situações de evento Agendado, Em andamento, Concluído e Cancelado. <badge>Implementado</badge>

### 1.5 Saúde e medicamentos

- **RF25:** O sistema deve permitir registrar consultas veterinárias e suas informações clínicas. <badge>Implementado</badge>
- **RF26:** O sistema deve permitir associar medicamentos a uma consulta, registrando dosagem e observações. <badge>Implementado</badge>
- **RF27:** O sistema deve permitir cadastrar, consultar e atualizar medicamentos vinculados à instituição. <badge>Implementado</badge>
- **RF28:** O sistema deve apresentar informações de fabricante, lote, vencimento e quantidade em estoque dos medicamentos. <badge>Implementado</badge>
- **RF29:** O sistema deve permitir registrar vacinações, incluindo vacina aplicada, data de aplicação e próxima aplicação, quando aplicável. <badge>Implementado</badge>
- **RF30:** O sistema deve permitir registrar e consultar manutenções de habitats associadas a eventos. <badge>Implementado</badge>

### 1.6 Dashboard e relatórios

- **RF31:** O sistema deve apresentar indicadores gerais e quantitativos da instituição autenticada. <badge>Implementado</badge>
- **RF32:** O sistema deve apresentar informações resumidas sobre eventos, saúde dos animais e situação do estoque de medicamentos. <badge>Implementado</badge>
- **RF33:** O sistema deve disponibilizar a geração de relatório em formato PDF a partir do Dashboard. <badge>Implementado</badge>

## 2. Requisitos não funcionais

- **RNF01:** O sistema deve utilizar HTML5, CSS3, JavaScript, PHP e MySQL. <badge>Implementado</badge>
- **RNF02:** A interface deve adaptar sua apresentação a diferentes tamanhos de tela. <badge>Implementado</badge>
- **RNF03:** A aplicação deve ser acessível por navegadores web modernos. <badge>Implementado</badge>
- **RNF04:** As senhas devem ser armazenadas por meio de função apropriada de hash, nunca em texto puro. <badge>Implementado</badge>
- **RNF05:** Os dados recebidos devem ser validados no servidor, mesmo quando houver validação complementar no navegador. <badge>Implementado</badge>
- **RNF06:** As consultas SQL que recebem dados externos devem utilizar parâmetros preparados. <badge>Implementado</badge>
- **RNF07:** O banco de dados deve preservar a integridade dos relacionamentos por meio de chaves e restrições. <badge>Implementado</badge>
- **RNF08:** Os dados apresentados nas páginas devem ser tratados para impedir interpretação indevida de conteúdo HTML. <badge>Implementado</badge>
- **RNF09:** As operações devem apresentar mensagens compreensíveis de sucesso ou falha, sem expor informações internas sensíveis ao usuário. <badge>Implementado</badge>
- **RNF10:** As funcionalidades internas devem respeitar autenticação, autorização por cargo e isolamento dos dados por instituição. <badge>Implementado</badge>
- **RNF11:** As operações de escrita protegidas contra CSRF devem validar um token associado à sessão e rejeitar tokens ausentes ou inválidos. <badge>Implementado</badge>
- **RNF12:** O processo de autenticação deve limitar tentativas consecutivas e informar adequadamente o período de bloqueio. <badge>Implementado</badge>
- **RNF13:** O código-fonte deve manter organização por módulos e arquivos compartilhados, conforme a estrutura documentada do projeto. <badge>Implementado</badge>
- **RNF14:** O envio de fotografias deve validar o formato real do arquivo, limitar o tamanho e a quantidade de imagens por animal. <badge>Implementado</badge>
- **RNF15:** A interface deve oferecer recursos de navegação responsiva e identificação visual das ações disponíveis. <badge>Implementado</badge>

## 3. Funcionalidades fora do escopo da versão 1.0.0

- **Alimentação de animais:** módulo descontinuado durante o desenvolvimento e não incluído na estrutura atual do banco de dados.
- **Configurações gerais independentes:** as informações institucionais são administradas pela área Minha Instituição.
- **Relatórios como módulo independente:** a versão disponibiliza a geração de relatório PDF pelo Dashboard, sem uma área autônoma de relatórios.

## 4. Rastreabilidade e validação

A implementação dos requisitos é documentada e validada pelos seguintes artefatos:

| Documento | Finalidade |
|---|---|
| `docs/modulos.md` | Descrição dos módulos e do escopo funcional |
| `docs/manual-do-usuario.md` | Orientações de utilização das funcionalidades |
| `docs/manuais/manual-tecnico.md` | Tecnologias, instalação, arquitetura e segurança |
| `docs/diagramas/arquitetura.md` | Representação da arquitetura da aplicação |
| `docs/diagramas/modelo-de-dados.md` | Entidades, tabelas e relacionamentos |
| `docs/testes/casos-de-teste.md` | Casos de teste funcionais e de segurança |

A versão documentada possui **45 casos de teste aprovados**, sem casos pendentes ou reprovados. Os resultados estão registrados em `docs/testes/casos-de-teste.md`.

---

**WildKeeper | Requisitos do Sistema | Versão 1.0.0 | 2026**
