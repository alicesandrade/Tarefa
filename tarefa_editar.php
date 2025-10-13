<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefa :: Editar</title>
    <?php
    include "referencias.php";
    ?>
</head>

<body>
    <?php 
    //codigo para realizar busca no banco de dados
    //1º passo: capturar os dados de entrada 

    $id = $_POST["txtId"];
    
    //variaveis que vão receber
    //os dados retornados do banco de dados 
    
    $descricao = "";
    $data_entrega = "";
    $prioridade = "";
    $responsavel = "";

    //2º preparar a instrução sql - select 
    $sql = "SELECT * FROM tarefa    WHERE id = ?";

    //3º preparar onde será executado o comando sql
    $comando = $conexão->prepare($sql);

    //4º relacionar os parametros do comando sql 
    $comando->bind_param("i", $id);

    //5º executar o comando 
    $comando->execute();

    //os codigos abaixo são feitos apenas
    //quando ouver retorno de banco do
    //banco de dados (select)

    //6º capturar os dados vindos do comando select 
    $resultado = $comando->get_result();

    if ($resultado->num_rows == 0)
    {
        echo "<h1>Tarefa inexistente!</h1>";
    }
    else
    {
        //resultado pode ter varias linhas com dados
        //para pegar UMA linha com um conjunto 
        //de valores usamos o fetch_assoc()
        $valores = $resultado->fecth_assoc();
        $descricao = $valores["descricao"];
        $responsavel = $valores["resonpavel"];
        $data_entrega = $valores["data_entrega"];
        $prioridade = $valores["prioridade"];

        echo $descricao;
        echo $responsavel;
        echo $data_entrega;
        echo $prioridade;
    }
    ?>
    <form method="post">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <h2>Tarefa :: Editar</h2>
                <div class="form-group">
                    <label>Id</label>
                    <input type="text" class="form-control" required="" placeholder="Id da tarefa" name="txtId">
                </div>

                <div class="form-group">
                    <label>Descrição</label>
                    <input type="text" class="form-control" required="" placeholder="Descricao da tarefa" name="txtDescricao">
                </div>

                <div class="form-group">
                    <label>Data</label>
                    <input type="date" class="form-control" required="" name="txtData">
                </div>

                <div class="form-group">
                    <label>Prioridade</label>
                    <select name="txtPrioridade" class="form-control">
                        <option value="Alta">Alta</option>
                        <option value="Média">Média</option>
                        <option value="Baixa">Baixa</option>
                    </select>
                </div>


                <div class="form-group">
                    <label>Responsável</label>
                    <input type="text" class="form-control" placeholder="Responsável pela tarefa" name="txtResponsavel">
                </div>


                <br>
                <div class="form-group">

                    <button type="submit" class="btn btn-primary" name="btEditar">
                        Editar
                    </button>

                    <button type="submit" class="btn btn-warning" name="btExcluir">
                        Excluir
                    </button>


                    <a href="index.php">
                        <button type="button" class="btn btn-danger" name="btVoltar">
                            Voltar
                        </button>
                    </a>

                </div>

            </div>
        </div>
    </div>
    </form>

</body>

</html>