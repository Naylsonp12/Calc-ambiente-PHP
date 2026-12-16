# Ambiente de Desenvolvimento PHP — Avaliação ES

Projeto demonstrativo para a atividade **Preparação de ambiente de
desenvolvimento**. Reúne ferramentas para instalar dependências,
padronizar o código, analisar possíveis problemas e impedir commits
quando as verificações falharem.

## 1. Ferramentas utilizadas

| Requisito pedido | Ferramenta escolhida | Alternativas consideradas |
|---|---|---|
| Gerenciador de dependências | **Composer** | Não há concorrente real em PHP moderno; PEAR é legado |
| Formatador / organizador de imports | **PHP-CS-Fixer** | PHP_CodeSniffer + phpcbf |
| Linter (checagem estática) | **PHPStan 2.x**, nível 10 | Psalm |
| Proteção para commits | **Git hook versionado** (`.githooks` + `core.hooksPath`) | GrumPHP, captainhook/captainhook |

## 2. Por que essas escolhas (motivos técnicos)

- **Composer** é o padrão de facto do ecossistema PHP desde 2012-2013;
  praticamente todo pacote moderno (Laravel, Symfony, PHPUnit) depende dele.
  Resolve dependências via SAT solver e gera autoload PSR-4 automaticamente.
- **PHP-CS-Fixer** organiza os `use` (imports) em ordem alfabética, separa
  imports de classe/função/constante e remove imports não utilizados —
  exatamente o papel de "organizador de imports" pedido no trabalho.
- **PHPStan** vai de nível 0 (mais permissivo) a 10 (mais rigoroso); o nível
  10 só existe a partir da versão 2.0 da ferramenta (na linha 1.x o teto é o
  nível 9). Por isso o `composer.json` fixa `phpstan/phpstan: ^2.1` e o
  `phpstan.neon` usa `level: 10` — a checagem mais rigorosa disponível hoje,
  que inclusive cobre tipos `mixed` implícitos (variáveis sem tipo
  declarado), algo que nem o nível 9 cobria. Foi escolhido em vez do Psalm
  porque tem curva de configuração mais simples: basta o `phpstan.neon`,
  sem anotações extras no código.
- A **proteção de commits** usa o mecanismo nativo do Git, mas **versionado**:
  o hook fica em `.githooks/pre-commit` (uma pasta normal do repositório, não
  em `.git/hooks/`, que **não é versionado** e por isso não acompanharia o
  projeto quando outra pessoa clonasse). Cada integrante ativa o hook uma
  vez com `git config core.hooksPath .githooks`, e a partir daí todo commit
  roda `composer check` automaticamente.

## 3. Requisitos

- PHP 8.2 ou superior
- Composer instalado
- Git instalado

```bash
php -v
composer --version
git --version
```

## 4. Instalação

```bash
composer install
```

## 5. Como utilizar

```bash
# Rodar o exemplo
php bin/demo.php
# Soma: 15
# Divisão: 5

# Formatar o código (corrige estilo e imports automaticamente)
composer format

# Só checar, sem alterar arquivos
composer format:check

# Rodar a análise estática (PHPStan)
composer analyse

# Rodar tudo de uma vez (o que o hook também faz)
composer check
```

## 6. Proteção de commits

O hook em `.githooks/pre-commit` precisa ser ativado uma única vez por
pessoa/cópia local:

```bash
git config core.hooksPath .githooks
```

A partir daí, antes de cada commit o Git roda `composer check`:

- Se tudo passar, o commit é permitido.
- Se algo falhar (formatação ou PHPStan), o commit é bloqueado até corrigir.

**Observação importante para a apresentação:** um hook local pode ser
contornado por quem quiser, com `git commit --no-verify`. Por isso ele é uma
proteção de *fluxo de trabalho* da equipe, não uma garantia de segurança do
servidor — para isso, o ideal seria replicar as mesmas checagens em um
pipeline de CI (GitHub Actions, por exemplo).

## 7. Estrutura do projeto

```text
.
├── .githooks/
│   └── pre-commit
├── bin/
│   └── demo.php
├── src/
│   └── Calculadora.php
├── .gitignore
├── .php-cs-fixer.dist.php
├── composer.json
├── phpstan.neon
└── README.md
```

## 8. Roteiro sugerido para a apresentação

1. Mostrar o `composer.json` e explicar que o Composer centraliza
   dependências e comandos do projeto.
2. Rodar `composer install`.
3. Rodar `composer format` e mostrar o PHP-CS-Fixer corrigindo estilo e
   organizando os imports.
4. Rodar `composer analyse` e explicar o que o PHPStan nível 10 verifica
   (inclusive a diferença entre os níveis 1.x e 2.x da ferramenta).
5. Ativar o hook com `git config core.hooksPath .githooks`.
6. Fazer um commit de teste quebrando algo de propósito (ex: remover o
   `declare(strict_types=1);`) e mostrar o commit sendo bloqueado.
7. Corrigir e mostrar o commit passando.
