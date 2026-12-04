# Registro de Bugs e Correções | WildKeeper

**Versão documentada:** 1.0.0  
**Última revisão:** 04/12/2026

Este registro reúne problemas encontrados durante o desenvolvimento e ajustes realizados na aplicação. Ele complementa os casos de teste, mas não os substitui. Os status diferenciam correções confirmadas de itens cuja validação final precisa ser conferida na versão de apresentação.

## Resumo

- **Registros históricos:** 10
- **Corrigidos e validados:** 6
- **Ajustes aplicados, com validação final pendente:** 3
- **Item que exige conferência funcional:** 1

## BUG-001 | Verificação incorreta de existência de registros

**Data:** 06/08/2026  
**Status:** Corrigido

**Problema:** a função `registroExiste()` retornava verdadeiro mesmo quando não existiam registros na tabela.

**Causa:** a função verificava apenas se o objeto retornado por `get_result()` existia. Esse objeto pode existir mesmo quando a consulta não encontra linhas.

**Correção:** a lógica passou a verificar `$result->num_rows > 0`.

## BUG-002 | Campo de telefone excedia o tamanho da coluna

**Data:** 06/08/2026  
**Status:** Corrigido

**Problema:** o banco retornava o erro `Data too long for column telefone` durante a gravação de um telefone.

**Causa:** incompatibilidade entre o formato enviado pela aplicação e o tamanho definido para a coluna.

**Correção:** ajuste da estrutura do banco e normalização do telefone com `apenasNumeros()` antes da inserção.

## BUG-003 | Condição incorreta na validação do telefone

**Data:** 06/08/2026  
**Status:** Corrigido

**Problema:** a validação do telefone apresentava comportamento incorreto.

**Causa:** foi utilizada a expressão `strlen($telefone !== 11)`, em vez de comparar o resultado de `strlen()` com o tamanho esperado.

**Correção:** condição ajustada para `strlen($telefone) !== 11`.

## BUG-004 | Associação e edição de medicamentos em consultas

**Data do relato:** 24 a 26/11/2026  
**Status:** Corrigido e validado pela responsável pelo projeto

**Problema:** o fluxo de consultas apresentava inconsistências entre a estrutura de medicamentos selecionados, dosagens individuais e recuperação dos dados ao reabrir o registro. Foram identificados trechos que ainda utilizavam o formato antigo de lista simples, além de inconsistências no processamento de edição.

**Correção:** o fluxo foi revisto para trabalhar com os dados dos medicamentos associados à consulta, incluindo suas informações individuais. A responsável pelo projeto confirmou posteriormente que Consultas e Medicamentos estavam funcionando corretamente.

## BUG-005 | Campo website tratado como obrigatório

**Data do relato:** 03/12/2026  
**Status:** Corrigido, com caso de regressão registrado

**Problema:** o campo website da instituição aparecia como obrigatório no formulário, embora a coluna `instituicoes.website` aceite `NULL` e a regra funcional permita deixá-lo vazio.

**Correção:** o formulário e o processamento foram ajustados para respeitar a opcionalidade do campo. O caso CT-043, em `docs/testes/casos-de-teste.md`, registra a verificação de que o website pode permanecer vazio.

## BUG-006 | Menu responsivo apresentava elemento incorreto

**Data do relato:** 03/12/2026  
**Status:** Requer validação final

**Problema:** após uma implementação do menu responsivo, a interface apresentava um quadrado branco e mantinha o cabeçalho convencional, sem exibir o comportamento móvel esperado.

**Tratamento:** foi solicitada uma correção do menu e do cabeçalho. Como o histórico consultado não permite confirmar a validação final em todos os tamanhos de tela, o item permanece marcado para conferência na versão de apresentação.

**Validação necessária:** testar o menu em larguras de desktop, tablet e celular, verificando abertura, fechamento, navegação e ausência de sobreposição.

## BUG-007 | Dropdown ficava atrás do conteúdo do Dashboard

**Data:** 03/12/2026  
**Status:** Corrigido e confirmado pela responsável pelo projeto

**Problema:** o menu dropdown era renderizado atrás do hero ou de outros cards do Dashboard.

**Correção:** ajuste da prioridade de camadas dos elementos para que o menu aparecesse sobre o conteúdo. A correção foi registrada no commit `4615ee6` e a responsável pelo projeto confirmou o resultado.

## BUG-008 | Controle de visualização de senha fora do padrão solicitado

**Data do relato:** 03/12/2026  
**Status:** Ajuste aplicado; validação final não registrada neste histórico

**Problema:** o controle de visualização da senha no login não estava posicionado conforme o comportamento solicitado. O ícone deveria ficar dentro do próprio campo de senha e alternar entre olho aberto e fechado.

**Correção solicitada:** reposicionamento do controle dentro do input e ajuste da alternância visual entre os estados de senha visível e oculta.

**Validação necessária:** testar clique, alternância dos ícones, foco do teclado e funcionamento sem deslocar o conteúdo digitado.

## BUG-009 | Mensagem de sucesso com apresentação visual inadequada

**Data do relato:** 03/12/2026  
**Status:** Ajuste solicitado e aplicado; validação final não registrada neste histórico

**Problema:** a mensagem de sucesso apresentada após uma operação estava visualmente desalinhada com o restante da interface e prejudicava a apresentação do resultado.

**Correção solicitada:** reorganização do componente de feedback para melhorar hierarquia, espaçamento e legibilidade, mantendo a identidade visual do sistema.

**Validação necessária:** conferir mensagens de sucesso em diferentes módulos e tamanhos de tela, verificando que não cubram campos ou botões.

## BUG-010 | Inconsistências visuais em filtros, ações e contêineres de tabelas

**Data do relato:** 03/12/2026  
**Status:** Ajustes de interface aplicados; validação final não registrada neste histórico

**Problema:** filtros quebravam a organização horizontal esperada, botões com finalidades diferentes tinham aparência muito semelhante e os cantos dos contêineres de tabelas apresentavam recortes visuais.

**Correção solicitada:** padronização dos filtros em uma linha quando houver espaço, diferenciação visual entre ações como editar, pesquisar e visualizar, inclusão de ícones quando apropriado e correção do acabamento dos contêineres.

**Validação necessária:** revisar os módulos com tabelas em desktop e celular, conferindo alinhamento dos filtros, distinção das ações e acabamento dos cantos.

## Acompanhamento e critérios de atualização

Os itens com validação final pendente devem ser conferidos na versão que será apresentada. Não considerar um ajuste concluído apenas porque o CSS ou o código foi alterado: validar o comportamento no navegador.

Quando um novo problema for identificado, registrar:
1. Identificador e data.
2. Módulo afetado.
3. Comportamento observado e passos para reprodução.
4. Causa, quando identificada.
5. Correção realizada.
6. Resultado do reteste e status.

Os 46 casos de teste funcionais e de segurança estão registrados em `docs/testes/casos-de-teste.md` (45 aprovados e 1 pendente). Eles cobrem fluxos do sistema, enquanto este documento preserva ocorrências e correções específicas encontradas durante o desenvolvimento.

---

**WildKeeper | Registro de Bugs e Correções | 2026**
