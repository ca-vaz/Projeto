<?php

// 1. FUNÇÕES 

// Limpa e organiza as tarefas vindas do formulário
function normalizarTarefas(array $dados): array {
    $lista = [];
    foreach ($dados as $item) {
        if (!empty($item['titulo'])) {
            $lista[] = [
                'titulo'    => $item['titulo'],
                'categoria' => $item['categoria'],
                'duracao'   => (int)$item['duracao'],
                'concluida' => isset($item['concluida'])
            ];
        }
    }
    return $lista;
}

// Calcula a porcentagem de conclusão
function calcularProgresso(array $tarefas): float {
    $total = count($tarefas);
    if ($total == 0) return 0.0;

    $concluidas = 0;
    foreach ($tarefas as $tarefa) {
        if ($tarefa['concluida']) {
            $concluidas++;
        }
    }
    return round(($concluidas / $total) * 100, 1);
}

// Soma o tempo gasto nas tarefas que foram concluídas
function somarTempoConcluido(array $tarefas): int {
    $minutos = 0;
    foreach ($tarefas as $tarefa) {
        if ($tarefa['concluida']) {
            $minutos += $tarefa['duracao'];
        }
    }
    return $minutos;
}

// Conta quantas tarefas ainda faltam fazer
function contarPendencias(array $tarefas): int {
    $pendentes = 0;
    foreach ($tarefas as $tarefa) {
        if (!$tarefa['concluida']) {
            $pendentes++;
        }
    }
    return $pendentes;
}

// 2. RECEBER OS DADOS E EXECUTAR AS FUNÇÕES

$dadosPost = $_POST['tarefas'];
$listaTarefas = normalizarTarefas($dadosPost);

// Chamando as funções e guardando os resultados
$progresso = calcularProgresso($listaTarefas);
$tempoTotal = somarTempoConcluido($listaTarefas);
$horas = floor($tempoTotal / 60);
$minutos = $tempoTotal % 60;
$totalPendencias = contarPendencias($listaTarefas);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do Rastreador</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body class="w3-light-grey">

<div class="w3-container w3-content w3-padding-32" style="max-width: 900px;">

    <!-- Cabeçalho -->
    <header class="w3-center w3-margin-bottom">
        <h1 class="w3-text-indigo"><b>Resultado do Rastreador de Tarefas</b></h1>
    </header>

    <!-- Cards de Métricas -->
    <div class="w3-row-padding w3-margin-bottom">
        
        <div class="w3-third w3-margin-bottom">
            <div class="w3-card w3-white w3-round w3-padding w3-center">
                <h4 class="w3-text-grey">Progresso Geral</h4>
                <h2 class="w3-text-indigo"><b><?= $progresso ?>%</b></h2>
                <div class="w3-light-grey w3-round">
                    <div class="w3-container w3-indigo w3-round" style="height:10px; width: <?= $progresso ?>%;"></div>
                </div>
            </div>
        </div>

        <div class="w3-third w3-margin-bottom">
            <div class="w3-card w3-white w3-round w3-padding w3-center">
                <h4 class="w3-text-grey">Tempo Dedicado</h4>
                <h2 class="w3-text-indigo"><b><?= $horas ?>h <?= $minutos ?>min</b></h2>
                <p class="w3-small w3-text-grey"><?= $tempoTotal ?> minutos concluídos</p>
            </div>
        </div>

        <div class="w3-third w3-margin-bottom">
            <div class="w3-card w3-white w3-round w3-padding w3-center">
                <h4 class="w3-text-grey">Pendências</h4>
                <h2 class="w3-text-orange"><b><?= $totalPendencias ?></b></h2>
                <p class="w3-small w3-text-grey">Tarefas restantes</p>
            </div>
        </div>

    </div>

    <!-- Tabela de Tarefas -->
    <div class="w3-card-4 w3-white w3-round-large w3-padding">
        <table class="w3-table w3-striped w3-hoverable">
            <thead>
                <tr class="w3-indigo">
                    <th>#</th>
                    <th>Tarefa</th>
                    <th>Categoria</th>
                    <th>Duração</th>
                    <th class="w3-center">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($listaTarefas)): ?>
                    <tr>
                        <td class="w3-center w3-text-grey">Nenhuma tarefa foi enviada.</td>
                    </tr>
                <?php else: ?>
                    <?php 
                    $num = 1;
                    foreach ($listaTarefas as $tarefa): 
                    ?>
                    <tr>
                        <td><b><?= $num ?></b></td>
                        <td><?= ($tarefa['titulo']) ?></td>
                        <td><span class="w3-tag w3-light-grey w3-round"><?= ($tarefa['categoria']) ?></span></td>
                        <td><?= $tarefa['duracao'] ?> min</td>
                        <td class="w3-center">
                            <?php if ($tarefa['concluida']): ?>
                                <span class="w3-tag w3-green w3-round">Concluída</span>
                            <?php else: ?>
                                <span class="w3-tag w3-amber w3-round">Pendente</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php 
                        $num++;
                    endforeach; 
                    ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Botão Voltar -->
    <div class="w3-center w3-margin-top">
        <a href="rastreadorTarefas.php" class="w3-button w3-grey w3-hover-dark-grey w3-round">← Voltar ao Formulário</a>
    </div>

</div>

</body>
</html>