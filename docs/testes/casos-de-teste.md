# Casos de Teste

Este documento reúne os casos de teste utilizados para verificar os principais fluxos de cadastro, validação de dados, autenticação e proteção contra requisições indevidas do WildKeeper.

Os resultados registrados representam as execuções documentadas até a última revisão. Casos ainda não executados permanecem identificados como **Pendente**, sem serem considerados aprovados por suposição.

## 1. Resumo dos testes

| Indicador | Quantidade |
|---|---:|
| Total de casos documentados | 27 |
| Aprovados | 26 |
| Pendentes | 1 |
| Reprovados | 0 |

> **Atenção:** os casos CT-001 a CT-022 e CT-023 a CT-025 mantêm os resultados registrados anteriormente. O CT-026 foi atualizado para aprovado após o teste manual de envio de requisição sem token CSRF, que retornou HTTP 403. O CT-027 continua pendente de execução.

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

**Resultado obtido:** teste ainda não executado.

**Status:** ⏳ Pendente

---

## 7. Observações e próximos testes

Os casos documentados neste arquivo não representam, isoladamente, a cobertura completa de todas as funcionalidades do WildKeeper. Eles registram os cenários já descritos e os resultados conhecidos até o momento.

Antes da entrega, recomenda-se complementar a validação com testes dos seguintes fluxos, registrando o resultado somente após a execução:

- Cadastro, edição, visualização e exclusão de animais.
- Inclusão, edição e remoção de fotografias de animais.
- Cadastro e edição de espécies.
- Cadastro e edição de habitats.
- Transferência de animais e consulta ao histórico de habitats.
- Cadastro e gerenciamento de eventos.
- Consultas veterinárias e associação de medicamentos.
- Gerenciamento de vacinas e medicamentos.
- Edição dos dados da instituição.
- Edição do perfil do usuário.
- Restrições de acesso conforme o cargo.
- Isolamento dos registros entre instituições diferentes.
- Rejeição de token CSRF inválido (CT-027).

**Nota:** os dados pessoais apresentados nos exemplos são dados fictícios para teste. Senhas, credenciais reais e segredos de configuração não devem ser registrados neste documento.
