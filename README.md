# 📋 Rastreador de Tarefas e Hábitos Diários

Aplicação web desenvolvida em **PHP**, **HTML5** e **W3.CSS** para demonstrar de forma prática o uso de **funções personalizadas** (com passagem de parâmetros e retorno de valores) e **estruturas de repetição** (`foreach`).

---

## 🎯 Sobre o Projeto

O objetivo do projeto é gerenciar uma rotina diária de atividades, processando métricas de produtividade a partir dos dados inseridos pelo usuário. A aplicação calcula o progresso geral, o tempo total dedicado e as tarefas restantes, renderizando os dados em uma tabela dinâmica.

Este projeto foi desenvolvido como atividade prática para fixação dos conceitos de desenvolvimento de software em PHP.

---

## ⚙️ Funcionalidades

- **Formulário Dinâmico:** Cadastro de tarefas com título, categoria, duração (em minutos) e status de conclusão.
- **Processamento de Métricas:**
  - `normalizarTarefas()`: Higieniza e organiza os dados recebidos via formulário `$_POST`.
  - `calcularProgresso()`: Calcula o percentual de conclusão das tarefas diárias.
  - `somarTempoConcluido()`: Acumula o tempo total investido nas atividades finalizadas (convertido em horas e minutos).
  - `contarPendencias()`: Filtra e contabiliza as tarefas que ainda precisam de atenção.
- **Visualização Responsiva:** Tabela e cards de métricas estilizados com W3.CSS, incluindo barra de progresso dinâmica e badges informativas.

---

## 💻 Tecnologias Utilizadas

- **PHP 8.x** (Lógica de negócios, loops e funções)
- **HTML5** (Estruturação semântica e formulários)
- **W3.CSS** (Framework CSS para estilização e responsividade)

---

## 📁 Estrutura de Arquivos

```text
├── rastreadorTarefas.php                  # Formulário para entrada dos dados das tarefas
├── rastreadorTarefasAction.php # Processamento das funções, loops e exibição do relatório
└── README.md                   # Documentação do projeto