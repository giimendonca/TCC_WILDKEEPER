# Organização do Projeto e Metodologia | WildKeeper

**Metodologia de referência:** Scrum, adaptado à realidade da equipe  
**Projeto:** WildKeeper  
**Período de desenvolvimento:** 2026

## 1. Objetivo do processo

Organizar o desenvolvimento do WildKeeper em entregas incrementais, priorizando funcionalidades essenciais, validação contínua e correção de problemas. O projeto utilizou práticas inspiradas no Scrum, adaptadas ao tamanho da equipe e à disponibilidade de seus integrantes.

O processo não foi uma implementação integral do Scrum formal. Não houve aplicação contínua de todas as cerimônias, papéis ou ciclos com duração fixa. Essa adaptação é registrada para representar o desenvolvimento como ele realmente ocorreu.

## 2. Objetivo do produto

Desenvolver uma aplicação web para apoiar a gestão de zoológicos e instituições de conservação animal, centralizando informações sobre instituições, funcionários, espécies, habitats, animais, eventos e rotinas veterinárias.

O produto deve oferecer:
- Organização dos dados por instituição.
- Acesso controlado por autenticação e nível de permissão.
- Cadastro, consulta, edição e gerenciamento dos registros previstos no escopo.
- Histórico de transferências entre habitats.
- Registro de consultas, vacinação, medicamentos e manutenções.
- Interface acessível e responsiva.
- Proteções básicas de segurança e integridade dos dados.

## 3. Equipe e responsabilidades

O desenvolvimento foi realizado por duas integrantes, com divisão do sistema em módulos. Cada integrante ficou responsável por módulos específicos, atuando tanto no back-end quanto no front-end de suas respectivas partes. As duas também participaram da integração e da validação do sistema como um todo.

- **Giovanna Mendonça:** desenvolvimento back-end e front-end dos módulos sob sua responsabilidade; organização das prioridades e acompanhamento do Product Backlog, atuando como **Product Owner**.
- **Giovanna Ramos:** desenvolvimento back-end e front-end dos módulos sob sua responsabilidade; apoio à organização das atividades e acompanhamento do processo de trabalho, atuando como **Scrum Master**.
- **Orientação:** acompanhamento do professor orientador.

A divisão por módulos permitiu que as duas integrantes desenvolvessem tanto a lógica e o processamento no servidor quanto as interfaces utilizadas pelos usuários. As decisões de integração e os ajustes que afetavam mais de um módulo foram alinhados entre as integrantes.

## 4. Backlog do produto

O backlog foi organizado por grupos de funcionalidades. A ordem representa a sequência lógica e a importância geral das entregas, não uma estimativa formal em pontos ou horas.

| Prioridade | Grupo de trabalho | Entregas principais | Situação na versão documentada |
|---|---|---|---|
| Alta | Estrutura e acesso | Ambiente PHP/MySQL, cadastro inicial, login, logout e permissões | Implementado |
| Alta | Cadastros principais | Instituição, funcionários, espécies, habitats e animais | Implementado |
| Alta | Gestão de eventos | Cadastro, consulta, filtros e associação por tipo | Implementado |
| Alta | Rotinas veterinárias | Consultas, medicamentos e vacinação | Implementado |
| Alta | Histórico e operação | Manutenções e transferências entre habitats | Implementado |
| Alta | Segurança e integridade | Consultas preparadas, hash de senha, CSRF em operações protegidas, rate limiting e isolamento institucional | Implementado conforme escopo documentado |
| Média | Interface e acessibilidade | Padronização visual, responsividade, mensagens, ícones e navegação | Refinado durante o desenvolvimento |
| Média | Documentação e validação | Requisitos, manuais, modelo de dados, arquitetura e casos de teste | Em consolidação para entrega |

Funcionalidades inicialmente consideradas, mas retiradas do escopo atual:
- Módulo de alimentação.
- Módulo independente de relatórios, além do recurso de relatório PDF disponível no Dashboard.
- Módulo independente de configurações gerais.

## 5. Etapas e ciclos de desenvolvimento

### Etapa 0: definição e organização
- Escolha do tema e definição do problema.
- Criação do repositório Git.
- Organização inicial das pastas.
- Definição da identidade visual.
- Levantamento inicial dos requisitos e do escopo.

### Etapa 1: modelagem e planejamento
- Planejamento do banco de dados.
- Definição das entidades e relacionamentos.
- Planejamento das telas e dos módulos.
- Organização dos documentos de referência.

### Etapa 2: estrutura e autenticação
- Configuração do ambiente PHP, Apache e MySQL.
- Implementação do cadastro inicial da instituição e do administrador.
- Implementação do login, logout, sessões e controle de acesso.

### Etapa 3: módulos de gerenciamento
- Desenvolvimento dos cadastros de espécies, habitats, animais e funcionários.
- Implementação de consultas, filtros, visualização e edição.
- Implementação do Dashboard.

### Etapa 4: eventos e rotinas institucionais
- Centralização das atividades no módulo de eventos.
- Integração de consultas veterinárias, vacinas e manutenções.
- Associação de medicamentos às consultas.
- Registro de transferências e histórico de habitats.

### Etapa 5: refinamento, segurança e validação
- Ajustes de interface e navegação.
- Correções de consultas, formulários e regras de associação.
- Implementação de proteções CSRF em operações selecionadas.
- Implementação do rate limiting de login com persistência no MySQL e identificadores HMAC.
- Execução de testes funcionais e de segurança.
- Atualização da documentação e preparação da apresentação.

As etapas representam a evolução do trabalho. Não devem ser interpretadas como Sprints formais com duração fixa, pois o projeto não manteve uma cadência rígida de ciclos.

## 6. Eventos do Scrum e adaptações utilizadas

| Prática do Scrum | Aplicação no projeto |
|---|---|
| Planejamento | Definição das funcionalidades prioritárias e organização das próximas tarefas |
| Daily Scrum | Acompanhamento frequente, geralmente diário e presencial, com conversas sobre o andamento dos módulos, apresentação do que havia sido desenvolvido, identificação do que ainda faltava e alinhamento das próximas tarefas. Embora não seguisse necessariamente uma reunião cronometrada, cumpria a função de sincronização diária da equipe |
| Revisão da Sprint | Validação manual das funcionalidades concluídas e demonstração dos resultados |
| Retrospectiva | Ajustes de processo e correções identificados ao longo do desenvolvimento, sem cerimônia formal recorrente |
| Refinamento do backlog | Revisão do escopo, retirada de funcionalidades e reorganização de prioridades conforme limitações e necessidades |

## 7. Artefatos e acompanhamento

- **Product Backlog:** representado pelos requisitos e grupos de funcionalidades priorizados.
- **Incrementos:** funcionalidades implementadas e integradas progressivamente ao sistema.
- **Histórico de desenvolvimento:** commits e alterações registrados no GitHub.
- **Validação:** casos de teste funcionais e de segurança em `docs/testes/casos-de-teste.md`.
- **Documentação:** requisitos, manuais, arquitetura, modelo de dados, guia do projeto e Design System.

O GitHub foi utilizado como ferramenta de versionamento e evidência da evolução do código. A documentação e os testes complementam o histórico de commits.

## 8. Critérios de conclusão de uma entrega

Uma funcionalidade é considerada pronta para integração quando, conforme sua natureza:

1. Atende ao requisito correspondente.
2. Possui validação dos dados no servidor.
3. Respeita autenticação, permissões e vínculo institucional.
4. Mantém a integridade dos relacionamentos no banco.
5. Apresenta mensagens e navegação compreensíveis.
6. Foi verificada por teste manual ou caso de teste aplicável.
7. Tem sua documentação atualizada quando necessário.

## 9. Encerramento do desenvolvimento

A fase final concentra-se em estabilização, correção de problemas prioritários, testes de regressão, conferência da documentação, preparação do ambiente de demonstração e apresentação do projeto.

---

**WildKeeper | Organização do Projeto e Metodologia | 2026**
