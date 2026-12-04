# Manual do Usuário | WildKeeper

**Sistema:** WildKeeper  
**Versão:** 1.0.0  
**Público-alvo:** administradores e funcionários de instituições de conservação animal

## 1. Conhecendo o WildKeeper

O WildKeeper é um sistema web desenvolvido para auxiliar a organização das informações de zoológicos e instituições de conservação animal. Ele reúne em um único ambiente os cadastros de animais, espécies, habitats e funcionários, além do acompanhamento de eventos, consultas veterinárias, vacinações, medicamentos e histórico de habitats.

Cada usuário acessa o sistema com sua própria conta. As opções disponíveis variam conforme o cargo e o nível de permissão atribuído.

## 2. Primeiro acesso: cadastrar a instituição

O primeiro cadastro cria a instituição e a conta do administrador responsável.

1. Na página inicial, selecione **Cadastrar Instituição**.
2. Preencha os dados solicitados da instituição, como nome, CNPJ, telefone, e-mail e endereço.
3. Informe os dados do administrador responsável, incluindo nome, CPF, telefone, e-mail, data de nascimento, gênero e senha.
4. Digite a senha novamente para confirmá-la.
5. Leia e marque a declaração de responsabilidade pelo cadastro.
6. Confira os dados e envie o formulário.
7. Após a confirmação, acesse a tela **Entrar** e utilize o e-mail e a senha cadastrados.

O campo de website da instituição é opcional. Os demais campos são preenchidos conforme a indicação de obrigatoriedade apresentada no formulário.

O primeiro usuário é criado com o cargo de Administrador. Depois de entrar no sistema, ele poderá cadastrar os demais funcionários pelo módulo **Funcionários**.

## 3. Entrar e sair do sistema

### Entrar

1. Abra a página de login do WildKeeper.
2. Informe o e-mail cadastrado.
3. Informe sua senha.
4. Selecione **Entrar**.
5. Com os dados corretos e a conta ativa, o sistema abrirá o Dashboard.

Se o acesso não funcionar, confira se o e-mail e a senha foram digitados corretamente e se sua conta está ativa. O sistema limita tentativas consecutivas de login. Ao atingir o limite, o acesso fica temporariamente bloqueado; aguarde o período informado antes de tentar novamente.

### Sair

Selecione **Sair**, no cabeçalho da área interna. O sistema encerra sua sessão e retorna à tela de login. Em computadores compartilhados, sempre saia da conta ao terminar o uso.

## 4. Navegação e tela principal

Após o login, o sistema apresenta o **Dashboard**, que reúne um panorama dos dados da instituição.

No painel são apresentados:

- **Resumo:** quantidades de animais, espécies, habitats, funcionários, consultas e eventos.
- **Eventos por situação:** eventos agendados, em andamento, concluídos e cancelados.
- **Eventos por tipo:** consultas, vacinações, manutenções, transferências e outros eventos.
- **Gráficos:** distribuição dos eventos por situação, tipo e mês, além de informações sobre a saúde dos animais.
- **Próximos eventos:** atividades futuras cadastradas para a instituição.
- **Medicamentos:** um card reúne os alertas de estoque, exibindo separadamente a quantidade de medicamentos sem estoque e com estoque baixo. O card apresenta destaque crítico quando existe algum medicamento sem estoque, destaque de atenção quando há somente estoque baixo e indicação positiva quando não há ocorrências. Utilize o link **Ver Medicamentos** para consultar os registros.
- **Relatório:** acesso à opção de gerar relatório em PDF.

Os números e gráficos são calculados a partir dos registros existentes na instituição. Se ainda não houver dados cadastrados, alguns indicadores poderão aparecer zerados.

### Menu de navegação

O menu fica no cabeçalho da área interna. Em telas menores, utilize o botão de menu para abrir a navegação. O botão **Menu** apresenta os módulos liberados para o seu cargo.

O nome do usuário e o cargo aparecem no cabeçalho. Selecione essas informações para acessar seu perfil.

## 5. Cargos e permissões

O WildKeeper utiliza níveis de acesso. Um cargo com nível maior também atende às exigências de nível inferior.

| Cargo | Nível | Módulos disponíveis no menu |
|---|---:|---|
| Administrador | 100 | Funcionários, Minha Instituição, Consultas, Vacinas, Medicamentos, Habitats, Espécies, Animais e Eventos |
| Veterinário | 60 | Consultas, Vacinas, Medicamentos, Habitats, Espécies, Animais e Eventos |
| Biólogo | 50 | Habitats, Espécies, Animais e Eventos |
| Tratador | 40 | Habitats, Espécies, Animais e Eventos |
| Recepcionista | 20 | Animais e Eventos |

Além da liberação dos módulos, algumas operações exigem permissões específicas. Por isso, um usuário pode conseguir consultar uma listagem, mas não ter autorização para cadastrar ou alterar determinado registro.

Se uma página apresentar a mensagem **Acesso negado**, significa que o cargo da conta não possui o nível necessário para aquela operação. Solicite ao administrador da instituição a orientação sobre as permissões da sua função.

## 6. Perfil do usuário

Para abrir seu perfil, selecione seu nome ou cargo no cabeçalho.

A página apresenta:
- Dados pessoais, como nome, CPF, data de nascimento, gênero, telefone e e-mail.
- Cargo e situação funcional.
- Próximos eventos sob sua responsabilidade.
- Últimos eventos registrados sob sua responsabilidade.

Para atualizar os dados pessoais:

1. Acesse seu perfil.
2. Selecione **Editar informações**.
3. Atualize os campos permitidos.
4. Confira os dados e salve.

O cargo e a situação funcional são informações administrativas e não são alterados pela edição do perfil.

## 7. Animais

Acesse **Menu > Animais**. A listagem permite localizar registros por nome e aplicar filtros de espécie, habitat, situação do animal e situação de saúde.

### Consultar um animal

1. Abra a listagem de Animais.
2. Utilize a pesquisa ou os filtros, se necessário.
3. Na linha do animal desejado, selecione **Ver informações**.
4. Consulte os dados cadastrais, a espécie, o habitat, as informações de saúde, as observações e as fotografias disponíveis.

### Cadastrar um animal

Usuários com nível de acesso compatível podem realizar o cadastro.

1. Na listagem, selecione **Cadastrar Animal**.
2. Preencha os dados solicitados, como nome, sexo, datas, peso, altura, microchip e observações.
3. Selecione a espécie e o habitat correspondentes.
4. Informe a situação do animal e sua situação de saúde.
5. Se desejar, selecione fotografias para incluir no cadastro.
6. Confira as informações e salve.

Observe as unidades indicadas nos campos do formulário, como quilogramas (kg) para peso e centímetros (cm) para altura.

### Editar um animal

Na listagem ou na página de detalhes, utilize a opção **Editar** quando ela estiver disponível para seu nível de acesso. Altere os campos necessários e salve. Confira a página de detalhes após a atualização.

### Gerenciar fotografias

Na página de informações do animal, selecione **Editar Fotos**.

- Cada animal pode ter até cinco fotografias.
- Os formatos aceitos são JPEG, PNG e WebP.
- Cada arquivo pode ter no máximo 5 MB.
- Informe uma descrição para cada fotografia selecionada.
- Para adicionar, selecione os arquivos e envie o formulário.
- Para remover uma imagem, utilize **Excluir foto**.

O limite de cinco imagens considera as fotografias que o animal já possui. Caso o limite tenha sido atingido, remova uma fotografia antes de adicionar outra.

## 8. Espécies

Acesse **Menu > Espécies**. As espécies são utilizadas como referência no cadastro dos animais.

Na listagem, pesquise pelo nome e utilize os filtros disponíveis, como categoria, classificação alimentar e risco de extinção.

- Para consultar, selecione **Ver informações**.
- Para cadastrar, selecione **Cadastrar Espécie**, preencha os dados solicitados e salve.
- Para atualizar, utilize **Editar** no registro correspondente, quando a ação estiver disponível.

Preencha corretamente os nomes popular e científico e as características solicitadas, pois essas informações ajudam na identificação dos animais cadastrados.

## 9. Habitats

Acesse **Menu > Habitats**. O módulo permite cadastrar e acompanhar os ambientes utilizados pela instituição.

A listagem oferece opções de pesquisa e filtros, incluindo nome, bioma, capacidade e situação.

Para cadastrar um habitat:

1. Selecione **Cadastrar Habitat**.
2. Preencha os dados solicitados, como nome, bioma, temperatura, umidade, capacidade e situação.
3. Confira as informações e salve.

Para consultar ou alterar um habitat, utilize as ações disponíveis na listagem. Antes de salvar, confira especialmente a capacidade e as condições ambientais informadas.

## 10. Funcionários

O módulo **Funcionários** é disponibilizado ao Administrador.

Na listagem, é possível pesquisar pelo nome e filtrar por cargo e situação funcional. As situações apresentadas incluem Ativo, Férias, Afastado e Desligado.

### Cadastrar funcionário

1. Acesse **Menu > Funcionários**.
2. Selecione **Cadastrar Funcionário**.
3. Preencha os dados pessoais solicitados.
4. Informe o e-mail e defina o cargo adequado.
5. Confira os dados e salve.

O cargo determina os níveis de acesso da conta. Escolha a função correspondente às responsabilidades do funcionário.

### Consultar e editar

Utilize **Ver informações** para abrir os dados do funcionário e **Editar** para atualizar os campos permitidos. A situação funcional deve refletir a condição atual do vínculo com a instituição. Contas inativas não conseguem entrar no sistema.

## 11. Minha Instituição

A área **Minha Instituição** é disponibilizada ao Administrador.

Nessa página, são apresentados os dados cadastrais e de contato da instituição, o endereço, informações da equipe e resumos dos registros vinculados.

Para atualizar os dados:

1. Acesse **Menu > Minha Instituição**.
2. Selecione **Editar informações**.
3. Atualize os campos desejados.
4. Confira e salve.

O website é opcional e pode permanecer sem preenchimento. As informações institucionais são compartilhadas pelos usuários vinculados à mesma instituição.

## 12. Eventos

Acesse **Menu > Eventos**. Esse módulo organiza as atividades da instituição e serve de base para os registros de consultas, vacinações, manutenções e transferências.

A listagem permite pesquisar e filtrar os eventos conforme os campos disponíveis, incluindo título, tipo e situação.

### Cadastrar um evento

1. Na listagem, selecione a opção de cadastro de evento.
2. Informe o título e a descrição.
3. Escolha o tipo.
4. Informe as datas e os horários de início e fim.
5. Selecione o animal ou habitat relacionado, conforme o tipo do evento.
6. Selecione o funcionário responsável.
7. Defina a situação e salve.

Tipos de evento:

| Tipo | Associação |
|---|---|
| Consulta | Animal |
| Vacinação | Animal |
| Manutenção | Habitat |
| Transferência | Animal e habitat de destino |
| Outro | Não exige associação específica |

As situações disponíveis são **Agendado**, **Em andamento**, **Concluído** e **Cancelado**.

Para consultar ou alterar um evento, utilize as ações disponíveis na listagem. Antes de registrar uma atividade, confira o tipo e os vínculos selecionados.

## 13. Consultas veterinárias

O módulo **Consultas** é disponibilizado a usuários com nível 60 ou superior.

A consulta veterinária começa com um evento do tipo **Consulta**.

1. Acesse **Eventos** e cadastre o evento como Consulta.
2. Selecione o animal, o funcionário responsável e o período.
3. Acesse **Menu > Consultas**.
4. Localize o evento agendado e selecione **Realizar consulta**.
5. Preencha as informações clínicas solicitadas, como diagnóstico, tratamento, observações e data de retorno.
6. Se necessário, associe medicamentos e informe a dosagem e as observações da prescrição.
7. Confira e salve o atendimento.

Após o registro, a consulta pode ser localizada e aberta para visualizar suas informações. Confira se o animal e o evento correspondem ao atendimento realizado.

## 14. Vacinas

O módulo **Vacinas** é disponibilizado a usuários com nível 60 ou superior.

Para registrar uma vacinação:

1. Acesse **Eventos** e cadastre um evento do tipo **Vacinação**.
2. Selecione o animal e o funcionário responsável.
3. Acesse **Menu > Vacinas**.
4. Localize o evento e selecione **Realizar vacinação**.
5. Informe o nome da vacina e a data da aplicação.
6. Informe a próxima aplicação, quando aplicável, e acrescente observações.
7. Confira e salve.

A listagem permite consultar os registros e suas informações, incluindo animal, responsável e datas de aplicação.

## 15. Medicamentos

O módulo **Medicamentos** é disponibilizado a usuários com nível 60 ou superior. Cada instituição administra seu próprio estoque.

A listagem apresenta informações como nome, fabricante, quantidade em estoque, lote e vencimento. Utilize a pesquisa e as opções de ordenação disponíveis para localizar os registros.

### Cadastrar medicamento

1. Acesse **Menu > Medicamentos**.
2. Selecione **Cadastrar Medicamento**.
3. Preencha nome, descrição, fabricante, quantidade, lote e vencimento, conforme os campos do formulário.
4. Confira as informações e salve.

Para consultar ou atualizar um registro, utilize as ações **Visualizar** e **Editar** disponíveis na listagem.

Mantenha as quantidades, os lotes e os vencimentos atualizados para que os indicadores do Dashboard representem o estoque da instituição.

### Associar medicamento a uma consulta

Durante o registro ou a edição de uma consulta veterinária, selecione o medicamento desejado e informe a dosagem e as observações solicitadas. Confira a prescrição antes de salvar.

## 16. Manutenções de habitats

As manutenções são registradas a partir de eventos do tipo **Manutenção** e estão disponíveis pelo acesso correspondente no Dashboard para usuários autorizados.

1. Acesse **Eventos** e cadastre um evento do tipo Manutenção.
2. Selecione o habitat e o funcionário responsável.
3. Informe o período e os demais dados solicitados.
4. Abra a área de Manutenções pelo atalho disponível no Dashboard.
5. Localize o evento e selecione **Realizar manutenção**.
6. Descreva o serviço realizado e salve.

A listagem permite consultar os registros e utilizar os filtros disponíveis. Os dados da manutenção ficam associados ao evento e ao habitat correspondente.

## 17. Transferências e histórico de habitats

A transferência registra a mudança de um animal para outro habitat e mantém o histórico dessa movimentação.

1. Acesse **Eventos** e cadastre um evento do tipo **Transferência**.
2. Selecione o animal que será transferido.
3. Informe o habitat de destino e os demais dados solicitados, como período, responsável e situação.
4. Confira as informações e salve.
5. Consulte os detalhes do animal para verificar o habitat atual e o histórico de movimentações.

O histórico permite acompanhar o habitat anterior, o novo habitat, a data, o motivo, o funcionário responsável e o evento relacionado, conforme os dados registrados.

Confira cuidadosamente o animal e o habitat de destino antes de confirmar a transferência.

## 18. Relatório em PDF

No Dashboard, utilize a opção **Gerar relatório PDF** para acessar a emissão do relatório disponibilizado pelo sistema.

O relatório reúne informações gerenciais da instituição. Confira os dados apresentados antes de utilizá-lo ou compartilhá-lo.

## 19. Dúvidas e solução de problemas

| Situação | O que fazer |
|---|---|
| Não consigo entrar | Confira o e-mail, a senha e se a conta está ativa. Se houve bloqueio por tentativas, aguarde o período informado. |
| Não consigo acessar um módulo | Verifique se o módulo está disponível para seu cargo. Em caso de dúvida, procure o Administrador. |
| Não encontro um registro | Limpe os filtros e faça a pesquisa novamente. Confira também se o registro pertence à instituição correta. |
| Não consigo cadastrar ou editar | Confira os campos obrigatórios, os formatos informados e sua permissão para realizar a operação. |
| Não consigo enviar uma fotografia | Confirme se o arquivo é JPEG, PNG ou WebP, tem até 5 MB e se o animal ainda possui espaço dentro do limite de cinco fotos. |
| Um evento não aparece em Consultas, Vacinas ou Manutenções | Confira se o evento foi cadastrado com o tipo correto e se possui as associações exigidas. |
| Uma alteração não foi aceita | Confira os dados preenchidos e tente novamente. Se a mensagem persistir, informe ao responsável pelo sistema a página, a ação realizada e a mensagem apresentada. |

## 20. Boas práticas de utilização

- Utilize sua própria conta e não compartilhe sua senha.
- Mantenha os dados dos animais, habitats, funcionários e medicamentos atualizados.
- Confira as informações antes de salvar alterações.
- Selecione o tipo correto de evento e seus vínculos correspondentes.
- Registre informações verdadeiras e completas.
- Respeite as permissões do seu cargo.
- Encerre a sessão pelo botão **Sair** ao terminar, especialmente em computadores compartilhados.

---

**WildKeeper | Manual do Usuário | Versão 1.0.0 | 2026**
