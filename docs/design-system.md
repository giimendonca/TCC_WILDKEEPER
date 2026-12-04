# Design System | WildKeeper

**Versão documentada:** 1.0.0  
**Referências principais:** `assets/css/reset.css` e folhas de estilo específicas em `assets/css/`

Este documento registra a identidade visual e os padrões de interface identificados no código atual. Os valores globais são separados das cores e regras específicas de módulos, para não apresentar toda cor encontrada no projeto como uma variável global.

## 1. Identidade visual

A interface utiliza uma identidade baseada principalmente em tons de verde, associados à conservação ambiental, com azul para ações e destaques secundários. Cinza, branco e grafite dão suporte à leitura e à organização das informações.

### 1.1 Paleta global

Os valores abaixo foram conferidos em `assets/css/reset.css`.

| Nome | Variável CSS | Valor | Uso |
|---|---|---|---|
| Verde principal | `--verde-principal` | `#2E7D32` | Identidade, navegação e ações principais |
| Verde claro | `--verde-claro` | `#81C784` | Destaques e elementos de apoio |
| Azul | `--azul` | `#1565C0` | Ações secundárias e edição |
| Cinza | `--cinza` | `#ECEFF1` | Fundos e superfícies neutras |
| Branco | `--branco` | `#FFFFFF` | Superfícies claras |
| Erro/Sair | `--erro-sair` | `#D32F2F` | Erros e ações destrutivas |
| Sucesso | `--sucesso` | `#388E3C` | Confirmações e estados positivos |
| Texto | `--texto` | `#263238` | Texto principal |

## 2. Tipografia

- **Família principal:** Poppins.
- A inclusão da fonte é centralizada em `src/includes/fonte.php`.
- A tipografia deve priorizar legibilidade e hierarquia entre títulos, subtítulos, rótulos e textos auxiliares.
- Evitar misturar famílias tipográficas sem necessidade.

## 3. Componentes e padrões de interface

### 3.1 Botões e ações

| Tipo de ação | Tratamento visual de referência |
|---|---|
| Primária / salvar / confirmar | Verde principal |
| Secundária / editar | Azul |
| Destrutiva / excluir / sair | Vermelho |
| Consultar / visualizar | Estilo secundário neutro, com ícone identificável |
| Pesquisar / filtrar | Estilo próprio e consistente, sem competir com a ação principal |

Os botões devem apresentar texto ou ícone compreensível, área de interação adequada e estados perceptíveis de foco, hover e desabilitado. A cor não deve ser o único meio de comunicar a finalidade da ação.

### 3.2 Formulários

- Associar cada campo ao seu rótulo.
- Diferenciar visualmente campos obrigatórios e opcionais.
- Apresentar mensagens de validação próximas ao campo relacionado.
- Manter estados de foco visíveis.
- Evitar que mensagens de sucesso, erro ou alerta cubram os controles ou prejudiquem a leitura.
- Campos opcionais no banco e nas regras do sistema não devem ser apresentados como obrigatórios sem uma regra funcional que justifique isso.

### 3.3 Cards, tabelas e filtros

- Utilizar superfícies claras, bordas perceptíveis e hierarquia de informação.
- Manter filtros alinhados e organizados, evitando quebras desnecessárias em telas largas.
- Em telas menores, permitir reorganização dos filtros sem criar rolagem horizontal indevida.
- Manter os cantos das tabelas e seus contêineres visualmente alinhados.
- Diferenciar ações de editar, visualizar e excluir.

### 3.4 Navegação e ícones

- A navegação interna utiliza cabeçalho e componentes compartilhados pelos includes do dashboard.
- Os ícones utilizados nas páginas atualizadas seguem a biblioteca Font Awesome.
- Não documentar Material Symbols como biblioteca padrão do projeto.
- Ícones devem complementar rótulos e não substituir textos importantes quando a ação puder ficar ambígua.

## 4. Cores específicas dos módulos

Algumas folhas de estilo definem paletas próprias para melhorar a identificação visual de categorias e estados. Por exemplo, `assets/css/dashboard.css` contém cores específicas para cards de animais, espécies, habitats, funcionários, consultas e eventos, além de cores para os status e tipos de eventos.

Essas cores são **tokens locais do Dashboard**, não variáveis globais de `reset.css`. Ao criar ou alterar componentes de outros módulos, manter a identidade principal e evitar copiar cores específicas sem necessidade.

## 5. Espaçamento, bordas e sombras

Os estilos específicos já utilizam espaçamentos, bordas arredondadas e sombras para separar grupos de informação. Como esses valores não estão todos centralizados em variáveis globais, a escala abaixo deve ser entendida como orientação de consistência, não como tokens obrigatórios presentes em todas as páginas:

- Espaçamentos de referência: 8, 16, 24, 32 e 48 px.
- Raio de borda de referência: aproximadamente 8 a 16 px, conforme o componente.
- Sombras leves para cards e contêineres, sem prejudicar o contraste.
- Bordas com espessura suficiente para delimitar elementos e melhorar a percepção visual.

## 6. Responsividade

- Utilizar a meta viewport nas páginas.
- Adaptar menus, cabeçalhos, tabelas, filtros, cards e formulários a telas menores.
- Evitar rolagem horizontal da página.
- Priorizar a leitura e a operação dos controles em dispositivos móveis.
- Testar os pontos de quebra nas páginas compartilhadas e nos módulos principais.

## 7. Acessibilidade

- Manter contraste suficiente entre texto e fundo.
- Utilizar textos alternativos em imagens informativas.
- Associar rótulos aos campos de formulário.
- Garantir foco visível para navegação por teclado.
- Não depender exclusivamente de cores para indicar status ou ações.
- Respeitar a preferência por redução de movimento quando houver animações.
- Utilizar textos e ícones com significado claro.

## 8. Fonte da verdade e manutenção

Antes de alterar a identidade visual, conferir:

1. `assets/css/reset.css`: variáveis globais, tipografia base e regras de reset.
2. `assets/css/`: estilos específicos dos módulos.
3. `src/includes/fonte.php`: carregamento da família tipográfica.
4. Os componentes compartilhados em `src/includes/`: cabeçalho, navegação e elementos comuns.

Quando uma cor ou regra for alterada no código, atualizar este documento para manter a documentação alinhada à interface real. Não registrar como padrão global algo que exista apenas em uma página ou módulo.

---

**WildKeeper | Design System | Versão 1.0.0 | 2026**
