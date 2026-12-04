# Registro de Bugs e Correções | WildKeeper

**Versão documentada:** 1.0.0  
**Última revisão do registro:** 04/12/2026

Este documento mantém o histórico dos bugs identificados durante o desenvolvimento e registra suas respectivas correções. Ele não substitui os casos de teste funcionais em `docs/testes/casos-de-teste.md`.

## Resumo

- **Bugs registrados:** 3
- **Corrigidos:** 3
- **Bugs em aberto neste registro:** nenhum
- **Observação:** a ausência de bugs em aberto neste histórico significa apenas que os problemas aqui registrados foram corrigidos. Não representa uma garantia de inexistência de falhas não identificadas.

## BUG-001 | Verificação incorreta de existência de registros

**Data do registro:** 06/08/2026  
**Status:** Corrigido

### Problema

A função `registroExiste()` retornava verdadeiro mesmo quando não existiam registros na tabela.

### Causa

A função verificava apenas se o objeto retornado por `get_result()` existia. Como o método retorna um objeto de resultado válido, essa verificação não indicava se havia linhas encontradas.

### Correção

A lógica passou a verificar a quantidade de linhas retornadas:

```php
return $result->num_rows > 0;
```

## BUG-002 | Campo de telefone excedia o tamanho da coluna

**Data do registro:** 06/08/2026  
**Status:** Corrigido

### Problema

O banco retornava o erro `Data too long for column telefone` durante a gravação de um telefone.

### Causa

Havia incompatibilidade entre o formato enviado pela aplicação e o tamanho definido para a coluna.

### Correção

A estrutura do banco foi ajustada e o telefone passou a ser normalizado com `apenasNumeros()` antes da inserção.

## BUG-003 | Condição incorreta na validação do telefone

**Data do registro:** Não informado no registro original  
**Status:** Corrigido

### Problema

A validação do telefone apresentava comportamento incorreto.

### Causa

Foi utilizada a expressão:

```php
strlen($telefone !== 11)
```

em vez de comparar o resultado de `strlen()` com o tamanho esperado.

### Correção

A condição foi corrigida para:

```php
strlen($telefone) !== 11
```

## Acompanhamento

Os três problemas documentados estão marcados como corrigidos. A versão documentada também possui um conjunto de 45 casos de teste aprovados, registrado em `docs/testes/casos-de-teste.md`. Os casos de teste validam funcionalidades e comportamentos do sistema, enquanto este arquivo preserva o histórico dos bugs encontrados e suas correções.

Quando um novo bug for identificado, registrar neste documento: identificador, data, comportamento observado, passos para reprodução, causa (quando conhecida), correção aplicada e status. Não marcar um problema como corrigido antes de validar a solução.

---

**WildKeeper | Registro de Bugs e Correções | 2026**
