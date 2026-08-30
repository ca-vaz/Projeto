<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rastreador de Tarefas</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body class="w3-light-grey">

    <div class="w3-container w3-content w3-padding-32" style="max-width: 900px;">
        
        <!-- Cabeçalho -->
        <header class="w3-center w3-margin-bottom">
            <h1 class="w3-text-indigo"><b>Cadastrar Rotina de Atividades</b></h1>
            <p class="w3-text-grey">Preencha as tarefas do dia para processar o relatório.</p>
        </header>

        <!-- Formulário que envia os dados para o PHP -->
        <form action="rastreadorTarefasAction.php" method="POST" class="w3-card-4 w3-white w3-round-large w3-padding-24">
            
            <div class="w3-row-padding">

                <!-- Tarefa 1 -->
                <div class="w3-half w3-margin-bottom">
                    <div class="w3-container w3-border w3-round w3-padding w3-pale-blue">
                        <h4 class="w3-text-indigo"><b>Atividade 01</b></h4>
                        
                        <label class="w3-text-dark-grey">Tarefa</label>
                        <input class="w3-input w3-border w3-round" type="text" name="tarefas[0][titulo]" value="Treino matinal" required>

                        <label class="w3-text-dark-grey">Categoria</label>
                        <select class="w3-select w3-border w3-round" name="tarefas[0][categoria]">
                            <option value="Saúde" selected>Saúde</option>
                            <option value="Estudos">Estudos</option>
                            <option value="Trabalho">Trabalho</option>
                            <option value="Produtividade">Produtividade</option>
                        </select>

                        <label class="w3-text-dark-grey">Duração (min)</label>
                        <input class="w3-input w3-border w3-round" type="number" name="tarefas[0][duracao]" value="60" min="5" max="480" required>

                        <p>
                            <input class="w3-check" type="checkbox" id="chk0" name="tarefas[0][concluida]" value="1" checked>
                            <label for="chk0"> Concluída</label>
                        </p>
                    </div>
                </div>

                <!-- Tarefa 2 -->
                <div class="w3-half w3-margin-bottom">
                    <div class="w3-container w3-border w3-round w3-padding w3-pale-blue">
                        <h4 class="w3-text-indigo"><b>Atividade 02</b></h4>
                        
                        <label class="w3-text-dark-grey">Tarefa</label>
                        <input class="w3-input w3-border w3-round" type="text" name="tarefas[1][titulo]" value="Estudo de PHP" required>

                        <label class="w3-text-dark-grey">Categoria</label>
                        <select class="w3-select w3-border w3-round" name="tarefas[1][categoria]">
                            <option value="Saúde">Saúde</option>
                            <option value="Estudos" selected>Estudos</option>
                            <option value="Trabalho">Trabalho</option>
                            <option value="Produtividade">Produtividade</option>
                        </select>

                        <label class="w3-text-dark-grey">Duração (min)</label>
                        <input class="w3-input w3-border w3-round" type="number" name="tarefas[1][duracao]" value="90" min="5" max="480" required>

                        <p>
                            <input class="w3-check" type="checkbox" id="chk1" name="tarefas[1][concluida]" value="1" checked>
                            <label for="chk1"> Concluída</label>
                        </p>
                    </div>
                </div>

            </div>

            <div class="w3-row-padding">

                <!-- Tarefa 3 -->
                <div class="w3-half w3-margin-bottom">
                    <div class="w3-container w3-border w3-round w3-padding w3-pale-blue">
                        <h4 class="w3-text-indigo"><b>Atividade 03</b></h4>
                        
                        <label class="w3-text-dark-grey">Tarefa</label>
                        <input class="w3-input w3-border w3-round" type="text" name="tarefas[2][titulo]" value="Revisar relatório" required>

                        <label class="w3-text-dark-grey">Categoria</label>
                        <select class="w3-select w3-border w3-round" name="tarefas[2][categoria]">
                            <option value="Saúde">Saúde</option>
                            <option value="Estudos">Estudos</option>
                            <option value="Trabalho" selected>Trabalho</option>
                            <option value="Produtividade">Produtividade</option>
                        </select>

                        <label class="w3-text-dark-grey">Duração (min)</label>
                        <input class="w3-input w3-border w3-round" type="number" name="tarefas[2][duracao]" value="45" min="5" max="480" required>

                        <p>
                            <input class="w3-check" type="checkbox" id="chk2" name="tarefas[2][concluida]" value="1">
                            <label for="chk2"> Concluída</label>
                        </p>
                    </div>
                </div>

                <!-- Tarefa 4 -->
                <div class="w3-half w3-margin-bottom">
                    <div class="w3-container w3-border w3-round w3-padding w3-pale-blue">
                        <h4 class="w3-text-indigo"><b>Atividade 04</b></h4>
                        
                        <label class="w3-text-dark-grey">Tarefa</label>
                        <input class="w3-input w3-border w3-round" type="text" name="tarefas[3][titulo]" value="Organização diária" required>

                        <label class="w3-text-dark-grey">Categoria</label>
                        <select class="w3-select w3-border w3-round" name="tarefas[3][categoria]">
                            <option value="Saúde">Saúde</option>
                            <option value="Estudos">Estudos</option>
                            <option value="Trabalho">Trabalho</option>
                            <option value="Produtividade" selected>Produtividade</option>
                        </select>

                        <label class="w3-text-dark-grey">Duração (min)</label>
                        <input class="w3-input w3-border w3-round" type="number" name="tarefas[3][duracao]" value="25" min="5" max="480" required>

                        <p>
                            <input class="w3-check" type="checkbox" id="chk3" name="tarefas[3][concluida]" value="1">
                            <label for="chk3"> Concluída</label>
                        </p>
                    </div>
                </div>

            </div>

            <!-- Botão de Envio -->
            <div class="w3-container w3-center w3-margin-top">
                <button type="submit" class="w3-button w3-indigo w3-hover-blue w3-round-large w3-padding-large" style="width: 100%; max-width: 400px; font-weight: bold;">
                    Processar Relatório de Tarefas
                </button>
            </div>

        </form>
    </div>

</body>
</html>