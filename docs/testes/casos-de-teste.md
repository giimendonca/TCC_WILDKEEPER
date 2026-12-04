# Casos de Teste

Este documento reúne os casos de teste utilizados para verificar os principais fluxos de cadastro, validação de dados, autenticação e proteção contra requisições indevidas do WildKeeper.

Os resultados registrados refletem a validação dos fluxos documentados na versão atual do sistema.

## 1. Resumo dos testes

| Indicador | Quantidade |
|---|---:|
| Total de casos documentados | 46 |
| Aprovados | 45 |
| Pendentes | 1 |
| Reprovados | 0 |

> **Atenção:** os casos CT-001 a CT-027 mantêm os resultados confirmados anteriormente. Os casos CT-028 a CT-045 também foram registrados como aprovados, conforme confirmação da responsável pelo projeto de que os módulos e operações estão funcionando corretamente. O CT-046 foi acrescentado para validar a apresentação consolidada dos alertas de estoque no Dashboard e permanece pendente de execução.

## 2. Convenções

Cada caso de teste apresenta, quando aplicável:

- **Objetivo:** comportamento que será verificado.
- **Pré-condições:** situação necessária para executar o teste.
- **Dados de teste:** informações utilizadas na execução.
- **Procedimento:** ação realizada.
- **Resultado esperado:** comportamento correto do sistema.
- **Resultado obtido:** comportamento observado.
- **Status:** situação do teste.

### Legenda de status

| Status | Significado |
|---|---|
| ✅ Aprovado | O resultado observado correspondeu ao esperado. |
| ❌ Reprovado | O resultado observado não correspondeu ao esperado. |
| ⏳ Pendente | O teste ainda não foi executado ou não possui resultado confirmado. |

---

## 3. Cadastro de instituição e administrador

### CT-001 - Cadastro de instituição com dados válidos

**Objetivo:** verificar se uma instituição e seu usuário administrador são cadastrados corretamente.

**Pré-condições:**
- Banco de dados disponível.
- Não existir instituição com o mesmo CNPJ, telefone, nome ou e-mail.
- Não existir usuário com o mesmo CPF, telefone ou e-mail.

**Dados de teste:**

Instituição:
- Nome: Zoológico Municipal da Cidade de Bauruzinho
- CNPJ: 11.111.111/0001-11
- Telefone: (11) 11111-1111
- E-mail: zoologicoBauruzinho@email.com
- Website: https://zoologico.bauruzinho.com.br
- CEP: 11111-111
- Rua: Avenida dos Bauruzinhos Mineiros
- Número: 111
- Bairro: Parque dos Bauruzinhos
- Cidade: Bauruzinho
- Estado: SP

Administrador:
- Nome: Maria Clara Caputo Hamburguão
- CPF: 111.111.111-11
- Telefone: (11) 11111-1111
- E-mail: mariaHamburgao@email.com
- Data de nascimento: 01/01/2006
- Gênero: Feminino
- Senha: não divulgada neste documento.

**Resultado esperado:**
- Instituição cadastrada.
- Usuário administrador criado.
- Relacionamento entre usuário e instituição criado corretamente.

**Resultado obtido:** cadastro realizado com sucesso.

**Status:** ✅ Aprovado

### CT-002 - Validação de campos obrigatórios da instituição

**Objetivo:** verificar se o sistema impede o cadastro com campos obrigatórios vazios.

**Resultado esperado:** exibir uma mensagem informando que existem campos obrigatórios não preenchidos e impedir o cadastro.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-003 - CNPJ duplicado

**Objetivo:** verificar se o sistema impede o cadastro de duas instituições com o mesmo CNPJ.

**Resultado esperado:** impedir o cadastro e informar que o CNPJ já está cadastrado.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-004 - Nome da instituição duplicado

**Objetivo:** verificar se o sistema impede o cadastro de duas instituições com o mesmo nome.

**Resultado esperado:** impedir o cadastro e informar que o nome da instituição já está cadastrado.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-005 - E-mail da instituição duplicado

**Objetivo:** verificar se o sistema impede o cadastro de instituições com o mesmo endereço de e-mail.

**Resultado esperado:** impedir o cadastro e informar que o e-mail já está cadastrado.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-006 - Telefone da instituição duplicado

**Objetivo:** verificar se o sistema impede o cadastro de instituições com o mesmo telefone.

**Resultado esperado:** impedir o cadastro e informar que o telefone já está cadastrado.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-007 - CPF duplicado do administrador

**Objetivo:** verificar se o sistema impede o cadastro de dois usuários administradores com o mesmo CPF.

**Resultado esperado:** impedir o cadastro e informar que o CPF já está cadastrado.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-008 - E-mail duplicado do administrador

**Objetivo:** verificar se o sistema impede o cadastro de dois administradores com o mesmo endereço de e-mail.

**Resultado esperado:** impedir o cadastro e informar que o e-mail do usuário já está cadastrado.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-009 - Telefone duplicado do administrador

**Objetivo:** verificar se o sistema impede o cadastro de dois administradores com o mesmo telefone.

**Resultado esperado:** impedir o cadastro e informar que o telefone já está cadastrado.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-010 - CNPJ inválido

**Objetivo:** verificar se o sistema valida o formato e a quantidade de caracteres do CNPJ informado.

**Resultado esperado:** rejeitar o CNPJ inválido e informar que o documento precisa ser corrigido.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-011 - CPF inválido

**Objetivo:** verificar se o sistema valida o formato e a quantidade de caracteres do CPF informado.

**Resultado esperado:** rejeitar o CPF inválido e informar que o documento precisa ser corrigido.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-012 - CEP inválido

**Objetivo:** verificar se o sistema valida o formato e a quantidade de caracteres do CEP informado.

**Resultado esperado:** rejeitar o CEP inválido e informar que o campo precisa ser corrigido.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-013 - Estado inválido

**Objetivo:** verificar se o sistema aceita somente siglas de estado com duas letras.

**Resultado esperado:** rejeitar o valor inválido e informar que o estado precisa ser corrigido.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-014 - Senhas diferentes

**Objetivo:** verificar se o sistema impede o cadastro quando a senha e sua confirmação são diferentes.

**Resultado esperado:** impedir o cadastro e informar que as senhas devem ser iguais.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-015 - E-mail inválido da instituição

**Objetivo:** verificar se o sistema valida o formato do endereço de e-mail da instituição.

**Resultado esperado:** rejeitar o endereço inválido e informar que o e-mail da instituição precisa ser corrigido.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-016 - E-mail inválido do administrador

**Objetivo:** verificar se o sistema valida o formato do endereço de e-mail do administrador.

**Resultado esperado:** rejeitar o endereço inválido e informar que o e-mail do usuário precisa ser corrigido.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

---

## 4. Cadastro de funcionários

### CT-017 - Cadastro de funcionário com dados válidos

**Objetivo:** verificar se um novo funcionário é cadastrado corretamente no sistema.

**Pré-condições:**
- Administrador autenticado.
- Instituição cadastrada.
- Cargo disponível para seleção.
- E-mail, CPF e telefone ainda não cadastrados.

**Dados de teste:**
- Nome: João da Silva
- CPF: 222.222.222-22
- Data de nascimento: 10/05/1995
- Gênero: Masculino
- Telefone: (11) 22222-2222
- E-mail: joao.silva@email.com
- Cargo: Tratador
- Senha e confirmação: não divulgadas neste documento.

**Resultado esperado:**
- Funcionário cadastrado com sucesso.
- Senha armazenada utilizando hash.
- Funcionário associado à instituição do administrador autenticado.
- Funcionário associado ao cargo selecionado.
- Usuário criado com status padrão "Ativo".

**Resultado obtido:** funcionário cadastrado com sucesso.

**Status:** ✅ Aprovado

### CT-018 - Campos obrigatórios do funcionário

**Objetivo:** verificar se o sistema impede o cadastro de um funcionário com campos obrigatórios não preenchidos.

**Resultado esperado:** impedir o cadastro e informar que existem campos obrigatórios não preenchidos.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-019 - CPF duplicado do funcionário

**Objetivo:** verificar se o sistema impede o cadastro de um funcionário utilizando um CPF já cadastrado.

**Resultado esperado:** impedir o cadastro e informar que o CPF já está cadastrado.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-020 - Telefone duplicado do funcionário

**Objetivo:** verificar se o sistema impede o cadastro de um funcionário utilizando um telefone já cadastrado.

**Resultado esperado:** impedir o cadastro e informar que o telefone já está cadastrado.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-021 - E-mail duplicado do funcionário

**Objetivo:** verificar se o sistema impede o cadastro de um funcionário utilizando um endereço de e-mail já cadastrado.

**Resultado esperado:** impedir o cadastro e informar que o e-mail já está cadastrado.

**Resultado obtido:** sistema bloqueou o cadastro.

**Status:** ✅ Aprovado

### CT-022 - E-mail inválido no cadastro de funcionário

**Objetivo:** verificar se o sistema impede o cadastro de funcionário quando o endereço de e-mail possui formato inválido.

**Resultado esperado:** rejeitar o endereço inválido e informar que o e-mail precisa ser corrigido.

**Resultado obtido:** o sistema bloqueou o cadastro com o e-mail inválido, conforme registro de teste existente.

**Status:** ✅ Aprovado

---

## 5. Autenticação e limitação de tentativas de login

### CT-023 - Tentativas inválidas de login

**Objetivo:** verificar se o sistema registra tentativas consecutivas de autenticação inválidas para a mesma combinação de e-mail e endereço IP.

**Resultado esperado:**
- As tentativas devem ser contabilizadas.
- A resposta não deve revelar se a conta informada existe.
- Ao atingir o limite configurado para a combinação, o sistema deve responder com HTTP 429.

**Resultado obtido:** o limite foi atingido na quinta tentativa inválida e o sistema retornou HTTP 429.

**Status:** ✅ Aprovado

### CT-024 - Cabeçalho Retry-After durante o bloqueio

**Objetivo:** verificar se o sistema informa ao cliente por quanto tempo deve aguardar após o bloqueio por excesso de tentativas.

**Resultado esperado:** a resposta HTTP 429 deve incluir o cabeçalho `Retry-After` com o tempo restante do bloqueio em segundos.

**Resultado obtido:** o cabeçalho `Retry-After` foi recebido com o tempo restante do bloqueio.

**Status:** ✅ Aprovado

### CT-025 - Recuperação do login após o bloqueio

**Objetivo:** verificar se a autenticação pode ser realizada normalmente após o encerramento do período de bloqueio.

**Resultado esperado:** após o período de bloqueio de 15 minutos, uma tentativa com credenciais válidas deve ser processada normalmente.

**Resultado obtido:** após aguardar o período de bloqueio, o login foi realizado com sucesso.

**Status:** ✅ Aprovado

---

## 6. Proteção contra CSRF

### CT-026 - Rejeição de requisição sem token CSRF

**Objetivo:** verificar se uma ação protegida rejeita uma requisição POST sem token CSRF.

**Procedimento:** enviar uma requisição para uma ação protegida sem incluir o token CSRF esperado.

**Resultado esperado:**
- O sistema deve responder com HTTP 403.
- A alteração solicitada não deve ser executada.

**Resultado obtido:** o teste manual retornou HTTP 403 para a requisição sem token.

**Status:** ✅ Aprovado

### CT-027 - Rejeição de token CSRF inválido

**Objetivo:** verificar se uma ação protegida rejeita uma requisição que contém um token CSRF incorreto.

**Procedimento:** enviar uma requisição para uma ação protegida informando um token diferente daquele associado à sessão.

**Resultado esperado:**
- O sistema deve responder com HTTP 403.
- A alteração solicitada não deve ser executada.

**Resultado obtido:** o sistema rejeitou o token aleatório informado, conforme teste manual relatado.

**Status:** ✅ Aprovado

---

## 7. Observações sobre a cobertura

Os casos CT-001 a CT-045 abrangem o cadastro inicial, a autenticação, a proteção CSRF e os principais fluxos dos módulos funcionais do WildKeeper. Os testes específicos de eventos contemplam as associações de consultas veterinárias, vacinações e transferências, além do histórico de habitats.

Os casos CT-028 a CT-045 foram incluídos para registrar a validação dos fluxos dos módulos funcionais. Conforme confirmação da responsável pelo projeto, os módulos e operações descritos estão funcionando corretamente na versão atual do sistema.

**Nota:** os dados pessoais apresentados nos exemplos são dados fictícios para teste. Senhas, credenciais reais e segredos de configuração não devem ser registrados neste documento.


---

## 8. Cadastros principais

Os casos desta seção verificam os fluxos de manutenção dos registros. Para cada operação, utilizar dados fictícios e registros de teste que possam ser removidos ao final.

### CT-028 - Gerenciamento de espécies

**Objetivo:** verificar o ciclo de cadastro, listagem, visualização, edição e exclusão de uma espécie.

**Pré-condições:** usuário autenticado com permissão para gerenciar espécies.

**Procedimento:**
1. Cadastrar uma espécie preenchendo os campos disponíveis com dados válidos.
2. Conferir se o registro aparece na listagem.
3. Abrir os detalhes da espécie.
4. Alterar uma informação e salvar.
5. Excluir o registro de teste, caso não esteja associado a animais.

**Resultado esperado:** as operações permitidas devem ser concluídas, os dados devem permanecer consistentes após a edição e o sistema deve impedir uma exclusão que viole relacionamentos existentes.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-029 - Gerenciamento de habitats

**Objetivo:** verificar o ciclo de cadastro, listagem, visualização, edição e exclusão de habitats.

**Pré-condições:** usuário autenticado com permissão para gerenciar habitats.

**Procedimento:**
1. Cadastrar um habitat com informações válidas.
2. Conferir sua exibição na listagem e na tela de detalhes.
3. Editar uma informação do habitat.
4. Salvar e conferir a alteração.
5. Tentar excluir o registro de teste sem vínculos.

**Resultado esperado:** o habitat deve ser cadastrado, consultado e atualizado corretamente. A exclusão deve respeitar os vínculos existentes com animais e registros relacionados.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-030 - Gerenciamento de animais

**Objetivo:** verificar o ciclo de cadastro, listagem, visualização, edição e exclusão de animais.

**Pré-condições:**
- Usuário autenticado com permissão para gerenciar animais.
- Existência de uma espécie e de um habitat disponíveis para associação.

**Procedimento:**
1. Cadastrar um animal com os campos obrigatórios e selecionar uma espécie e um habitat.
2. Conferir se o animal aparece na listagem.
3. Abrir a página de detalhes.
4. Editar uma informação e salvar.
5. Excluir o registro de teste, observando os relacionamentos existentes.

**Resultado esperado:** o animal deve ser salvo com os vínculos corretos, aparecer na listagem e nos detalhes, permitir edição e respeitar as restrições de exclusão do banco de dados.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-031 - Gerenciamento de fotografias dos animais

**Objetivo:** verificar a inclusão e a remoção de fotografias associadas a um animal.

**Pré-condições:** animal cadastrado e usuário com permissão para editar seus dados.

**Procedimento:**
1. Enviar uma imagem em formato JPEG, PNG ou WebP dentro do limite permitido.
2. Conferir se a imagem aparece nos detalhes do animal.
3. Tentar enviar um arquivo com formato não permitido.
4. Tentar enviar um arquivo acima do limite de tamanho.
5. Conferir o comportamento ao atingir o limite de cinco fotografias por animal.
6. Remover uma fotografia, quando a interface disponibilizar essa ação.

**Resultado esperado:** imagens válidas devem ser armazenadas e exibidas. Arquivos inválidos, acima de 5 MB ou além do limite de cinco fotos devem ser rejeitados sem corromper os registros ou arquivos já existentes.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-032 - Gerenciamento de medicamentos

**Objetivo:** verificar o cadastro, a listagem, a pesquisa, a visualização, a edição e a exclusão de medicamentos.

**Pré-condições:** usuário autenticado com permissão para gerenciar medicamentos.

**Procedimento:**
1. Cadastrar um medicamento com nome, fabricante, quantidade, lote e vencimento válidos.
2. Localizar o registro na listagem e utilizar a pesquisa disponível.
3. Abrir os detalhes do medicamento.
4. Alterar uma informação e salvar.
5. Excluir o registro de teste, caso não esteja associado a uma consulta.

**Resultado esperado:** o medicamento deve ser cadastrado e localizado corretamente, as alterações devem ser persistidas e a exclusão deve respeitar os vínculos com consultas veterinárias.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-033 - Edição e consulta de funcionários

**Objetivo:** complementar os testes de cadastro verificando a consulta, a edição e a alteração de situação de um funcionário.

**Pré-condições:** funcionário de teste cadastrado e usuário autenticado com permissão administrativa.

**Procedimento:**
1. Localizar o funcionário na listagem.
2. Abrir seus dados.
3. Alterar uma informação permitida e salvar.
4. Alterar sua situação, quando essa operação estiver disponível.
5. Conferir se os dados atualizados aparecem na listagem e nos detalhes.

**Resultado esperado:** as alterações devem ser salvas e exibidas corretamente, sem modificar dados de outros funcionários.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

---

## 9. Eventos e operações relacionadas

Os eventos possuem tipos e associações diferentes. Por isso, além do cadastro geral, os testes abaixo verificam se cada tipo de evento mantém os vínculos correspondentes.

### CT-034 - Gerenciamento geral de eventos

**Objetivo:** verificar o cadastro, a listagem, a visualização, a edição e a exclusão de eventos.

**Pré-condições:** usuário autenticado com permissão para gerenciar eventos e responsável disponível para seleção.

**Procedimento:**
1. Cadastrar um evento do tipo "Outro", preenchendo título, descrição, período, responsável e situação.
2. Conferir se o evento aparece na listagem.
3. Abrir os detalhes do evento.
4. Alterar uma informação e salvar.
5. Excluir o evento de teste, se não houver registros dependentes.

**Resultado esperado:** o evento deve ser cadastrado, consultado e atualizado corretamente. A exclusão deve respeitar os relacionamentos existentes.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-035 - Pesquisa e filtros de eventos

**Objetivo:** verificar se os filtros disponíveis permitem localizar eventos conforme os critérios informados.

**Pré-condições:** existência de eventos de teste com tipos, períodos e situações diferentes.

**Procedimento:**
1. Pesquisar um evento pelo título ou termo disponível.
2. Aplicar os filtros de tipo, situação ou período, conforme a interface.
3. Conferir os resultados apresentados.
4. Limpar os filtros e verificar o retorno da listagem completa.

**Resultado esperado:** a listagem deve apresentar somente os eventos compatíveis com os critérios selecionados e voltar ao estado inicial após a limpeza dos filtros.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-036 - Associação de consulta veterinária a evento e animal

**Objetivo:** verificar se um evento do tipo "Consulta" pode ser relacionado corretamente ao animal atendido.

**Pré-condições:** animal cadastrado e usuário com permissão para registrar consultas.

**Procedimento:**
1. Criar ou selecionar um evento do tipo "Consulta".
2. Informar o animal correspondente e os demais dados solicitados.
3. Salvar o registro.
4. Consultar o evento e os dados do animal para conferir a associação.

**Resultado esperado:** a consulta deve ficar vinculada ao evento e ao animal selecionado, sem associar o atendimento a outro animal.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-037 - Registro de informações clínicas da consulta

**Objetivo:** verificar o armazenamento e a exibição das informações de um atendimento veterinário.

**Pré-condições:** evento de consulta e animal disponíveis.

**Procedimento:**
1. Registrar diagnóstico, tratamento, observações e data de retorno, conforme os campos disponíveis.
2. Salvar a consulta.
3. Abrir novamente o registro.
4. Conferir se as informações foram mantidas.

**Resultado esperado:** os dados clínicos devem ser salvos e exibidos corretamente após a consulta ser reaberta.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-038 - Associação de medicamentos à consulta

**Objetivo:** verificar se medicamentos podem ser prescritos e associados a uma consulta veterinária.

**Pré-condições:** consulta cadastrada e medicamento disponível no estoque da instituição.

**Procedimento:**
1. Acessar o registro da consulta.
2. Associar um medicamento disponível.
3. Informar dosagem e observações solicitadas.
4. Salvar e consultar novamente a prescrição.

**Resultado esperado:** o medicamento deve aparecer associado à consulta correta, com dosagem e observações preservadas.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-039 - Associação de vacinação a evento e animal

**Objetivo:** verificar se um evento do tipo "Vacinação" fica associado ao animal correto.

**Pré-condições:** animal cadastrado e usuário com permissão para registrar vacinações.

**Procedimento:**
1. Criar ou selecionar um evento do tipo "Vacinação".
2. Selecionar o animal que receberá a vacina.
3. Informar os dados solicitados e salvar.
4. Consultar o evento e conferir a associação.

**Resultado esperado:** o registro de vacinação deve estar vinculado ao evento e ao animal selecionado.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-040 - Registro das datas de vacinação

**Objetivo:** verificar o armazenamento das informações de aplicação e próxima aplicação da vacina.

**Pré-condições:** evento de vacinação disponível.

**Procedimento:**
1. Informar a vacina aplicada e a data de aplicação.
2. Informar a próxima aplicação, quando aplicável, e as observações.
3. Salvar o registro.
4. Consultar novamente os dados da vacinação.

**Resultado esperado:** a vacina, a data de aplicação, a próxima aplicação e as observações devem ser armazenadas e exibidas corretamente.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-041 - Transferência de animal entre habitats

**Objetivo:** verificar se um evento do tipo "Transferência" registra corretamente a mudança de habitat de um animal.

**Pré-condições:**
- Animal cadastrado e vinculado a um habitat de origem.
- Outro habitat disponível na mesma instituição.
- Usuário com permissão para registrar transferências.

**Procedimento:**
1. Criar um evento do tipo "Transferência".
2. Selecionar o animal e informar o novo habitat.
3. Informar os dados solicitados para a transferência.
4. Salvar o registro.
5. Consultar o animal e verificar seu habitat atual.

**Resultado esperado:** o habitat atual do animal deve ser atualizado para o destino informado e a transferência deve ficar associada ao evento correspondente.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-042 - Registro no histórico de habitats

**Objetivo:** verificar se uma transferência gera um registro consultável no histórico de habitats do animal.

**Pré-condições:** transferência realizada conforme o CT-041.

**Procedimento:**
1. Acessar o histórico de habitats do animal.
2. Localizar a transferência realizada.
3. Conferir habitat anterior, novo habitat, data, motivo, funcionário e evento relacionado, conforme os dados registrados.

**Resultado esperado:** o histórico deve apresentar a mudança de habitat com os dados correspondentes, mantendo a sequência das movimentações.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

---

## 10. Perfil, instituição e integridade dos dados

### CT-043 - Atualização dos dados da instituição

**Objetivo:** verificar se o usuário autorizado consegue consultar e atualizar os dados da instituição vinculada à sua conta.

**Pré-condições:** usuário autenticado e instituição cadastrada.

**Procedimento:**
1. Acessar a área "Minha Instituição".
2. Conferir os dados apresentados.
3. Alterar um campo permitido e salvar.
4. Consultar novamente a página.
5. Verificar se o website pode permanecer vazio, pois é um campo opcional.

**Resultado esperado:** os dados devem ser atualizados e persistidos corretamente. O sistema não deve exigir o preenchimento do website.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-044 - Atualização do perfil do usuário

**Objetivo:** verificar se o usuário consegue consultar e atualizar os dados permitidos de seu próprio perfil.

**Pré-condições:** usuário autenticado.

**Procedimento:**
1. Acessar a área de perfil.
2. Conferir os dados apresentados.
3. Alterar uma informação permitida e salvar.
4. Reabrir o perfil e conferir a atualização.

**Resultado esperado:** somente os dados permitidos do usuário autenticado devem ser alterados e a atualização deve permanecer após nova consulta.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-045 - Isolamento de dados entre instituições

**Objetivo:** verificar se os usuários de uma instituição não conseguem consultar ou modificar registros pertencentes a outra instituição.

**Pré-condições:** existência de duas instituições de teste, cada uma com usuário e registros próprios.

**Procedimento:**
1. Acessar o sistema com um usuário da primeira instituição.
2. Consultar listagens e detalhes de registros.
3. Tentar acessar, por meio de URL ou identificador, um registro pertencente à segunda instituição.
4. Repetir a verificação com o usuário da segunda instituição.

**Resultado esperado:** cada usuário deve visualizar e gerenciar somente os registros autorizados de sua instituição. Tentativas de acesso cruzado devem ser bloqueadas.

**Resultado obtido:** funcionalidade verificada e funcionando corretamente, conforme confirmação da responsável pelo projeto.

**Status:** ✅ Aprovado

### CT-046 - Exibição consolidada dos alertas de estoque no Dashboard

**Objetivo:** verificar se o Dashboard apresenta em um único card as quantidades de medicamentos sem estoque e com estoque baixo, com destaque visual conforme a situação encontrada.

**Pré-condições:**
- Usuário autenticado e com acesso ao Dashboard.
- Instituição com medicamentos cadastrados para teste.
- Possibilidade de preparar registros com estoque igual a zero, estoque entre 1 e 5 unidades e estoque acima de 5 unidades.

**Procedimento:**
1. Acessar o Dashboard e conferir os quantitativos exibidos no card **Estoque de Medicamentos**.
2. Preparar registros de teste com estoque igual a zero e conferir se o card apresenta o destaque crítico.
3. Remover a condição de estoque zero e manter ao menos um medicamento com até 5 unidades; conferir o destaque de atenção.
4. Manter todos os medicamentos com mais de 5 unidades; conferir a indicação positiva.
5. Conferir se as duas quantidades são exibidas separadamente e se o link **Ver Medicamentos** abre a listagem correspondente.

**Resultado esperado:** o Dashboard deve apresentar um único card com as contagens corretas. A condição sem estoque deve ter prioridade visual sobre estoque baixo; na ausência das duas situações, o card deve apresentar o estado positivo. O link deve direcionar ao módulo Medicamentos.

**Ponto de atenção identificado na revisão do código:** a função `countMedicamentosEstoque()` utiliza `estoque <= 5`, incluindo medicamentos sem estoque na contagem de estoque baixo. Assim, as duas quantidades podem se sobrepor. Antes de aprovar o teste, confirmar se essa sobreposição é intencional; se as categorias devem ser exclusivas, o cálculo de estoque baixo precisa considerar apenas valores maiores que zero.

**Resultado obtido:** aguardando execução e conferência visual na versão de apresentação.

**Status:** ⏳ Pendente
