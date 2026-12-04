# Modelo de Dados | WildKeeper

**Banco:** `wildkeeper`  
**SGBD:** MySQL  
**Fonte de conferência:** `banco/script.sql`  
**Tabelas identificadas:** 20

Este documento representa as entidades e os principais relacionamentos definidos no script SQL atual. O diagrama é uma visão lógica resumida; tipos, nulabilidade, índices, valores padrão e restrições completas devem ser consultados diretamente em `banco/script.sql`.

## 1. Diagrama entidade-relacionamento

```mermaid
erDiagram
    INSTITUICOES ||--o{ USERS : possui
    CARGOS ||--o{ USERS : define
    INSTITUICOES ||--o{ HABITATS : possui
    INSTITUICOES ||--o{ ANIMAIS : registra
    INSTITUICOES ||--o{ MEDICAMENTOS : possui
    CATEGORIAS ||--o{ ESPECIES : classifica
    CLASSIFICACAO_ALIMENTAR ||--o{ ESPECIES : classifica
    RISCO_EXTINCAO ||--o{ ESPECIES : classifica
    ESPECIES ||--o{ ANIMAIS : identifica
    HABITATS ||--o{ ANIMAIS : abriga
    STATUS_ANIMAIS ||--o{ ANIMAIS : define
    SAUDE_STATUS ||--o{ ANIMAIS : define
    ANIMAIS ||--o{ ANIMAIS_FOTOS : possui
    INSTITUICOES ||--o{ EVENTOS : organiza
    ANIMAIS o|--o{ EVENTOS : relaciona
    HABITATS o|--o{ EVENTOS : relaciona
    USERS ||--o{ EVENTOS : responsavel
    EVENTOS ||--o| CONSULTAS : detalha
    EVENTOS ||--o| VACINAS : detalha
    EVENTOS ||--o| MANUTENCAO_HABITATS : detalha
    CONSULTAS ||--o{ MEDICAMENTOS_CONSULTA : prescreve
    MEDICAMENTOS ||--o{ MEDICAMENTOS_CONSULTA : utilizado
    ANIMAIS ||--o{ HISTORICO_HABITATS : possui
    HABITATS ||--o{ HISTORICO_HABITATS : origem
    HABITATS ||--o{ HISTORICO_HABITATS : destino
    USERS ||--o{ HISTORICO_HABITATS : registra
    EVENTOS ||--o{ HISTORICO_HABITATS : referencia
    INSTITUICOES ||--o{ HISTORICO_HABITATS : delimita

    LOGIN_RATE_LIMITS {
        enum escopo PK
        binary chave PK
        smallint tentativas
        datetime inicio_janela
        datetime bloqueado_ate
        timestamp atualizado_em
    }
    INSTITUICOES {
        int id PK
        varchar nome
        varchar cnpj
        varchar email
        varchar telefone
        varchar website
    }
    CARGOS {
        int id PK
        varchar nome
        int nivel
    }
    USERS {
        int id PK
        int cargo_id FK
        int instituicao_id FK
        varchar email
        varchar senha_hash
        enum status
    }
    CATEGORIAS {
        int id PK
        varchar nome
        char sigla
    }
    CLASSIFICACAO_ALIMENTAR {
        int id PK
        varchar nome
        char sigla
    }
    RISCO_EXTINCAO {
        int id PK
        varchar nome
        char sigla
    }
    ESPECIES {
        int id PK
        int categoria_id FK
        int classificacao_alimentar_id FK
        int risco_extincao_id FK
    }
    HABITATS {
        int id PK
        int instituicao_id FK
        varchar nome
        enum status
    }
    STATUS_ANIMAIS {
        int id PK
        varchar nome
    }
    SAUDE_STATUS {
        int id PK
        varchar nome
    }
    ANIMAIS {
        int id PK
        int especie_id FK
        int habitat_id FK
        int instituicao_id FK
        int status_id FK
        int saude_status_id FK
        varchar microchip
    }
    ANIMAIS_FOTOS {
        int id PK
        int animal_id FK
        int instituicao_id FK
        varchar caminho_arquivo
    }
    EVENTOS {
        int id PK
        int animal_id FK
        int habitat_id FK
        int funcionario_id FK
        int instituicao_id FK
        enum tipo
        enum status
    }
    CONSULTAS {
        int id PK
        int evento_id FK
    }
    VACINAS {
        int id PK
        int evento_id FK
    }
    MANUTENCAO_HABITATS {
        int id PK
        int evento_id FK
    }
    MEDICAMENTOS {
        int id PK
        int instituicao_id FK
    }
    MEDICAMENTOS_CONSULTA {
        int id PK
        int consulta_id FK
        int medicamento_id FK
    }
    HISTORICO_HABITATS {
        int id PK
        int animal_id FK
        int habitat_anterior_id FK
        int habitat_novo_id FK
        int funcionario_id FK
        int evento_id FK
        int instituicao_id FK
    }
```

## 2. Tabelas e responsabilidades

| Grupo | Tabelas | Responsabilidade |
|---|---|---|
| Instituição e acesso | `instituicoes`, `users`, `cargos` | Instituições, contas e níveis de permissão |
| Classificação | `categorias`, `classificacao_alimentar`, `risco_extincao`, `especies` | Dados de espécies e tabelas de referência |
| Habitats e animais | `habitats`, `animais`, `status_animais`, `saude_status` | Cadastro, localização e situações dos animais |
| Fotografias | `animais_fotos` | Metadados e vínculo das fotografias |
| Eventos | `eventos` | Agenda e associação das atividades |
| Rotinas veterinárias | `consultas`, `vacinas`, `medicamentos`, `medicamentos_consulta` | Atendimentos, vacinações e prescrições |
| Manutenções | `manutencao_habitats` | Detalhes das manutenções de habitats |
| Histórico | `historico_habitats` | Movimentações de animais entre habitats |
| Segurança | `login_rate_limits` | Contadores e bloqueios de tentativas de login |

## 3. Relacionamentos e regras relevantes

- Uma instituição pode possuir vários usuários, habitats, animais, medicamentos, eventos e registros de histórico.
- Cada usuário referencia um cargo e uma instituição.
- Uma espécie referencia uma categoria, uma classificação alimentar e um nível de risco de extinção.
- Um animal referencia uma espécie, um habitat, uma instituição, uma situação cadastral e uma situação de saúde.
- Um animal pode possuir várias fotografias. A tabela de fotografias também registra a instituição vinculada.
- Um evento referencia o funcionário responsável e a instituição. As referências a animal e habitat são opcionais na tabela e dependem do tipo do evento.
- O script define uma restrição `CHECK` para exigir as associações compatíveis com o tipo de evento: animal para consulta/vacinação, habitat para manutenção, animal e habitat para transferência; o tipo Outro não exige associação específica.
- As tabelas `consultas`, `vacinas` e `manutencao_habitats` complementam eventos com informações específicas.
- A tabela `consultas` possui unicidade em `evento_id`; a tabela `medicamentos_consulta` possui unicidade no par `consulta_id` e `medicamento_id`.
- O histórico de habitats relaciona animal, habitat anterior, habitat novo, funcionário, evento e instituição.
- A tabela `login_rate_limits` é independente das entidades funcionais e não possui chaves estrangeiras. Sua chave primária é composta por `escopo` e `chave`; o valor de `chave` é binário e armazena o identificador HMAC.

## 4. Integridade e índices

O script utiliza InnoDB e `utf8mb4`. As tabelas relacionais definem chaves primárias e chaves estrangeiras para manter vínculos entre os registros. Também há restrições de unicidade para identificadores como CNPJ, e-mail, CPF, telefone e microchip, além de índices e restrições específicas descritos no SQL.

Os campos opcionais, valores padrão, enums, ações de exclusão e demais detalhes devem ser conferidos no próprio script antes de qualquer alteração estrutural.

## 5. Observações de escopo

- A tabela `alimentacoes` não existe no script atual e o módulo de alimentação foi descontinuado.
- A tabela `login_rate_limits` faz parte do banco, embora não represente um cadastro de negócio.
- As fotografias são armazenadas como arquivos no diretório `assets/img/animais/`; a tabela `animais_fotos` guarda os caminhos e metadados, não o conteúdo binário da imagem.
- Este documento foi conferido com o arquivo `banco/script.sql` da versão documentada. Se o script SQL for alterado, o diagrama e esta descrição também devem ser revisados.


## 6. Conferência com o MySQL Workbench

O arquivo de modelo `.mwb` disponível no repositório é o modelo editável do MySQL Workbench. Na conferência anterior, a versão então analisada foi comparada com `banco/script.sql` e apresentou 20 tabelas, 29 relacionamentos por chave estrangeira e os mesmos vínculos entre colunas relacionados.

**Atenção à versão atual:** o arquivo `banco/diagramaER.mwb` recebeu uma nova atualização no commit `a7c9fb4`, posterior à conferência mencionada. Como essa atualização substituiu o arquivo binário do Workbench e não foi possível inspecionar seu conteúdo nesta revisão, a correspondência dos 20 quadros e 29 relacionamentos deve ser confirmada novamente abrindo a versão atual no MySQL Workbench e comparando-a com `banco/script.sql`. Até essa conferência, os números acima descrevem a versão anteriormente verificada, não uma validação independente do arquivo atualizado.

Para apresentação, exporte a versão atual do diagrama em imagem ou PDF somente depois da conferência e verifique a legibilidade dos nomes e relacionamentos no tamanho utilizado no slide.

---

**WildKeeper | Modelo de Dados | Versão 1.0.0 | 2026**
