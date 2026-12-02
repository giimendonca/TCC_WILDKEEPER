# Manual do Usuário | WildKeeper

## 1. Sobre o sistema

O WildKeeper é um sistema web para organizar informações de uma instituição de conservação animal. Por meio dele, usuários autorizados podem consultar e administrar dados de animais, espécies, habitats, funcionários, eventos, consultas, vacinas e medicamentos.

As opções disponíveis dependem do cargo e do nível de acesso da conta.

## 2. Primeiro acesso: cadastro da instituição

O cadastro inicial é realizado uma única vez para criar a instituição e a primeira conta de administrador.

1. Na página de login, selecione **Cadastrar Instituição**.
2. Preencha os dados da instituição: nome, CNPJ, telefone, e-mail e endereço. O site e os demais campos opcionais devem ser preenchidos quando aplicável.
3. Preencha os dados do administrador: nome, CPF, telefone, e-mail, data de nascimento, gênero e senha.
4. Digite novamente a senha para confirmação.
5. Leia e marque a declaração de responsabilidade pelo cadastro.
6. Confira as informações e envie o formulário.
7. Depois da confirmação do cadastro, volte à tela de login e entre com o e-mail e a senha definidos.

O cadastro inicial cria a instituição e o primeiro usuário administrador. Os demais funcionários são cadastrados posteriormente pelo módulo de Funcionários.

## 3. Como entrar e sair

### Entrar no sistema

1. Abra a página de login do WildKeeper.
2. Informe o e-mail cadastrado.
3. Informe a senha.
4. Selecione **Entrar**.
5. Se os dados estiverem corretos e a conta estiver ativa, o sistema abrirá o Dashboard.

Se não conseguir entrar, confira se o e-mail e a senha foram digitados corretamente. Após várias tentativas inválidas, o acesso poderá ficar temporariamente bloqueado. Aguarde antes de tentar novamente.

### Sair do sistema

Selecione o botão **Sair**, localizado no cabeçalho da área interna. Em computadores compartilhados, sempre encerre a sessão antes de deixar o equipamento.

## 4. Conhecendo a tela principal

Depois do login, o sistema apresenta o **Dashboard**. Nele você encontra:

- **Resumo:** quantidade de animais, espécies, habitats, funcionários, consultas e eventos.
- **Situação dos eventos:** quantidade de eventos agendados, em andamento, concluídos e cancelados.
- **Gráficos:** distribuição de eventos por situação, tipo e mês, além da situação de saúde dos animais.
- **Alertas importantes:** eventos cancelados, atividades previstas para hoje e medicamentos sem estoque ou com estoque baixo.
- **Próximos eventos:** compromissos futuros cadastrados para a instituição.
- **Acesso rápido:** atalhos para áreas liberadas ao seu cargo.

Os indicadores são atualizados com base nos registros existentes na instituição.

## 5. Menu e níveis de acesso

O menu principal fica no cabeçalho. O nome e o cargo do usuário também aparecem nessa área. Selecione seu nome ou cargo para abrir o perfil.

Os cargos cadastrados e seus níveis são:

| Cargo | Nível | Principais áreas liberadas |
|---|---:|---|
| Administrador | 100 | Todas as áreas, incluindo Funcionários e Instituição |
| Veterinário | 60 | Consultas, Vacinas, Medicamentos, Habitats, Espécies, Animais e Eventos |
| Biólogo | 50 | Habitats, Espécies, Animais e Eventos |
| Tratador | 40 | Habitats, Espécies, Animais e Eventos |
| Recepcionista | 20 | Animais e Eventos |

Os níveis são cumulativos: cargos com nível maior também atendem aos requisitos de acesso dos níveis menores. Algumas ações, como cadastrar animais ou gerenciar suas fotos, exigem uma permissão maior do que a necessária apenas para consultar a listagem.

A opção **Manutenção de Habitats** pode ser acessada pelo atalho correspondente no Dashboard para usuários com permissão suficiente. Ela não aparece como uma opção independente no menu principal.

A alimentação de animais não faz parte do escopo atual do sistema. Caso ainda apareça um atalho antigo de Alimentação no Dashboard, ele não corresponde a um módulo disponível.

## 6. Perfil do usuário

Para abrir seu perfil, selecione seu nome ou cargo no cabeçalho.

Na página de perfil é possível consultar:

- Seus próximos eventos.
- Os últimos eventos registrados sob sua responsabilidade.
- Seus dados pessoais, como nome, CPF, data de nascimento, gênero, telefone e e-mail.
- Seu cargo e situação funcional.

Para alterar os dados pessoais, selecione **Editar informações**, atualize os campos permitidos e salve. O cargo e a situação funcional são informações administrativas e não são alterados por essa tela.

## 7. Gerenciamento de animais

Acesse **Menu > Animais**.

A listagem permite pesquisar e filtrar os animais por:

- Nome.
- Espécie.
- Habitat.
- Situação do animal.
- Situação de saúde.

Para consultar um animal, selecione **Ver informações** na linha correspondente. A página de detalhes reúne informações gerais, observações, localização e registros de vacinação disponíveis.

Na seção **Localização**, a página também apresenta o histórico de movimentações do animal, com data, habitat anterior, novo habitat, motivo e funcionário responsável. Quando não houver movimentações registradas, será exibida uma mensagem informativa.

### Transferir um animal entre habitats

A alteração de habitat deve ser registrada por meio de um evento de transferência. Não altere o habitat diretamente na edição do cadastro do animal.

1. Acesse **Menu > Eventos** e selecione o cadastro de um novo evento.
2. Informe um título e uma descrição explicando o motivo da transferência.
3. Selecione o tipo **Transferência**.
4. Informe as datas e horários do evento.
5. Selecione o animal que será movimentado e o habitat de destino.
6. Selecione o funcionário responsável.
7. Se a movimentação já foi realizada, selecione **Concluído** e salve. Se ainda estiver prevista, mantenha **Agendado** ou **Em andamento**.
8. Ao concluir o evento, o sistema atualiza o habitat atual do animal e registra a movimentação no histórico.

Eventos de transferência que ainda estejam agendados ou em andamento não alteram a localização atual do animal. O motivo é obrigatório para concluir uma transferência. Uma transferência concluída não pode ser editada, evitando alterações indevidas no histórico.

Depois da conclusão, abra os detalhes do animal para conferir a nova localização e o registro da movimentação.

### Consultar o histórico geral de habitats

1. No menu principal do sistema, abra **Menu > Histórico de Habitats**.
2. A página apresenta as movimentações registradas para a instituição, da mais recente para a mais antiga.
3. Para localizar movimentações específicas, informe o nome do animal e/ou um período usando as datas inicial e final.
4. Selecione **Pesquisar** para aplicar os filtros ou **Limpar filtros** para voltar à consulta completa.
5. Na coluna **Ações**, selecione **Ver animal** para abrir os detalhes do animal relacionado à movimentação.

O acesso ao histórico geral segue o mesmo nível de permissão utilizado para consultar os animais.

### Cadastrar um animal

Usuários com nível de acesso 40 ou superior podem cadastrar animais.

1. Na página de Animais, selecione **Cadastrar Animal**.
2. Informe o nome, sexo, datas de nascimento e chegada, peso, altura, microchip e observações.
3. Selecione a espécie e o habitat.
4. Defina a situação do animal e a situação de saúde.
5. Se desejar, selecione fotografias para enviar junto ao cadastro.
6. Confira os dados e salve.

Utilize as unidades indicadas no formulário: peso em quilogramas (kg) e altura em centímetros (cm).

### Gerenciar fotografias

Na página de informações do animal, selecione **Editar Fotos**.

- É possível manter até cinco fotografias por animal.
- São aceitos arquivos JPEG, PNG e WebP.
- Cada arquivo deve respeitar o limite de 5 MB.
- Para adicionar imagens, selecione os arquivos e envie o formulário.
- Para remover uma imagem, utilize **Excluir foto**.

As fotografias devem corresponder ao animal cadastrado e possuir uma descrição adequada.

## 8. Espécies

Acesse **Menu > Espécies**. A listagem permite localizar espécies por nome e utilizar filtros de categoria, classificação alimentar e risco de extinção.

Selecione **Ver informações** para consultar os dados da espécie. Quando a ação estiver disponível para seu nível de acesso, utilize **Editar** para alterar o cadastro ou **Cadastrar Espécie** para incluir uma nova espécie.

As informações de espécie são utilizadas como referência nos cadastros de animais.

## 9. Habitats

Acesse **Menu > Habitats**. A listagem permite filtrar os habitats por nome, bioma, capacidade e situação.

Selecione **Ver informações** para consultar os dados do habitat. Usuários com permissão adequada podem cadastrar novos habitats e utilizar as opções de edição disponíveis.

Ao cadastrar ou atualizar um habitat, confira especialmente a capacidade, a temperatura, a umidade e a situação informada.

## 10. Funcionários e instituição

### Funcionários

A área **Menu > Funcionários** é restrita ao Administrador.

Nela é possível consultar os funcionários cadastrados, filtrar por nome, cargo e situação, abrir os detalhes, editar registros e cadastrar novos funcionários.

Ao cadastrar um funcionário, confira os dados pessoais, o e-mail, o cargo e a situação funcional. O cargo define quais áreas do sistema estarão disponíveis para essa conta.

### Minha Instituição

A área **Menu > Minha Instituição** é restrita ao Administrador.

Nela são apresentados os dados principais da instituição, endereço, equipe e resumo dos registros. Utilize **Editar Informações** para atualizar os dados institucionais permitidos.

## 11. Eventos

Acesse **Menu > Eventos**. A listagem permite filtrar os registros por título, tipo e situação. Cada evento apresenta informações como período, animal ou habitat relacionado, funcionário responsável e situação.

### Cadastrar um evento

1. Na página de Eventos, selecione a opção de cadastro de novo evento.
2. Informe o título e a descrição.
3. Escolha o tipo de evento.
4. Informe a data e a hora de início e de fim.
5. Selecione o animal e/ou habitat relacionado, conforme o tipo escolhido.
6. Selecione o funcionário responsável.
7. Defina a situação e salve.

Os tipos de evento disponíveis são:

| Tipo | Associação necessária |
|---|---|
| Consulta | Animal |
| Vacinação | Animal |
| Manutenção | Habitat |
| Transferência | Animal e habitat |
| Outro | Não exige associação específica |

As situações disponíveis são **Agendado**, **Em andamento**, **Concluído** e **Cancelado**.

Os eventos de consulta, vacinação e manutenção podem ser complementados posteriormente com os registros específicos de cada módulo.

## 12. Consultas veterinárias

Acesse **Menu > Consultas**. Essa área exige nível de acesso 60 ou superior.

A listagem permite pesquisar por título, nome do animal, funcionário responsável, data da consulta e data de retorno.

Para registrar uma consulta:

1. Primeiro, cadastre um evento do tipo **Consulta**, escolhendo o animal, o responsável e o período.
2. Na listagem de Consultas, localize o evento agendado.
3. Selecione **Realizar consulta**.
4. Preencha as informações solicitadas, como diagnóstico, tratamento, observações e data de retorno.
5. Se necessário, associe medicamentos e informe a dosagem e as observações da prescrição.
6. Confira e salve o registro.

Depois de registrada, a consulta poderá ser aberta para visualização dos detalhes.

## 13. Vacinas

Acesse **Menu > Vacinas**. Essa área exige nível de acesso 60 ou superior.

Para registrar uma vacinação:

1. Cadastre um evento do tipo **Vacinação**, relacionando-o ao animal e ao funcionário responsável.
2. Abra a área de Vacinas e localize o evento agendado.
3. Selecione **Realizar vacinação**.
4. Informe o nome da vacina, a data da aplicação e, quando houver, a data da próxima aplicação.
5. Acrescente observações, se necessário.
6. Confira e salve.

A listagem permite consultar informações como animal, responsável, vacina aplicada e datas de aplicação.

## 14. Medicamentos

Acesse **Menu > Medicamentos**. Essa área exige nível de acesso 60 ou superior.

A listagem apresenta nome, fabricante, estoque, lote e vencimento. É possível pesquisar pelo nome e ordenar os resultados pelo maior ou menor estoque e pelo vencimento mais próximo ou mais distante.

### Cadastrar medicamento

1. Selecione **Cadastrar medicamento**.
2. Informe nome, descrição, fabricante, quantidade em estoque, lote e vencimento.
3. Confira os dados e salve.

Os medicamentos são vinculados à instituição do usuário. Por isso, cada instituição consulta e administra seu próprio estoque.

Para consultar ou alterar um registro, utilize as opções **Visualizar** e **Editar** na linha do medicamento.

## 15. Manutenções de habitats

A área de Manutenções exige nível de acesso 40 ou superior e pode ser aberta pelo atalho disponível no Dashboard.

Para registrar uma manutenção:

1. Cadastre um evento do tipo **Manutenção**, selecionando o habitat e o funcionário responsável.
2. Abra a área de Manutenções pelo acesso rápido.
3. Localize o evento agendado.
4. Selecione **Realizar manutenção**.
5. Informe a descrição do serviço realizado e salve.

A listagem permite filtrar por título, habitat, funcionário, data e situação. Os registros realizados podem ser consultados e editados conforme as permissões disponíveis.

## 16. Dicas e solução de problemas

- **Não consigo acessar uma área:** confira se seu cargo possui o nível de permissão necessário. Se precisar de acesso, solicite ao administrador da instituição.
- **Não encontro um registro:** verifique se há filtros preenchidos e tente limpar os filtros da listagem.
- **Não consigo entrar:** confira o e-mail, a senha e se a conta está ativa. Se houver bloqueio após várias tentativas, aguarde antes de tentar novamente.
- **Não consigo enviar uma fotografia:** confirme se o formato é JPEG, PNG ou WebP, se o arquivo possui até 5 MB e se o animal ainda tem espaço dentro do limite de cinco fotos.
- **Um evento não aparece em um módulo específico:** confira se o tipo do evento foi cadastrado corretamente e se ele pertence à instituição.
- **Encontrei um erro:** informe ao responsável pelo sistema qual página estava utilizando, qual ação realizou e qual mensagem apareceu.

## 17. Cuidados importantes

- Confira os dados antes de salvar ou editar registros.
- Não compartilhe sua senha com outras pessoas.
- Utilize somente sua própria conta.
- Registre informações verdadeiras e atualizadas.
- Respeite as permissões do seu cargo.
- Encerre a sessão pelo botão **Sair** ao terminar, principalmente em computadores compartilhados.

---

**Documento de referência:** este manual descreve os recursos encontrados no repositório do WildKeeper. A disponibilidade de algumas ações depende do cargo do usuário e da versão instalada do sistema.
