<?php include "../validar.php";?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Edição de Cadastro de Vagas</title>
</head>
<body>
    <?php
        include "conexao.php";

        $id=$_GET['id'] ?? '';
        $sql = "SELECT * FROM vagas WHERE vaga_id = '$id'";
        $resultado = mysqli_query($conexao, $sql);
        $linha = mysqli_fetch_assoc($resultado);

    ?>
    <h1>Cadastro de Vagas</h1>
    <form action="edit_vagas_script.php" method="post">
        <div>
            <label>Data de Abertura da Vaga</label>
            <input type="date" name="vaga_abertura" value="<?php echo $linha['vaga_abertura']; ?>" required>
        </div>
        <div>
            <label>Data de Fechamento da Vaga</label>
            <input type="date" name="vaga_fechamento" value="<?php echo $linha['vaga_fechamento']; ?>" required>
        </div>
        <div>
            <label>Cargo</label>
            <input type="text" name="vaga_cargo" value="<?php echo $linha['vaga_cargo']; ?>" required>
        </div>
        <div>
            <label>Quantidade</label>
            <input type="number" name="vaga_qt" value="<?php echo $linha['vaga_qt']; ?>" required>
        </div>
        <div>
            <label>Escolaridade</label>
            <select name="vaga_escolaridade" value="<?php echo $linha['vaga_escolaridade']; ?>" required>
                <option value="Ensino Fundamental">Ensino Fundamental</option>
                <option value="Ensino Medio">Ensino Medio</option>
                <option value="Ensino Superior">Ensino Superior</option>        
            </select>
            <?php
                $partes_escolaridade = explode(' - ', $linha['vaga_escolaridade']);
                $status_escolaridade = $partes_escolaridade[1] ?? '';
            ?>
            <input type="radio" name="vaga_status_escolaridade" value="completo"
                <?php echo ($status_escolaridade == 'completo') ? 'checked' : '';?>
                >completo
            </input>
            <input type="radio" name="vaga_status_escolaridade" value="completo ou incompleto"
                <?php echo ($status_escolaridade == 'completo ou incompleto') ? 'checked' : '';?>
                >completo ou incompleto
            </input>        
        </div>
        <div>
            <label>Experiência</label>
            <?php
                $partes_experiencia = explode(' meses', $linha['vaga_experiencia']);
                $num_meses_experiencia = $partes_experiencia[0] ?? '';
            ?>
            <input type="number" name="vaga_experiencia" value="<?php echo $num_meses_experiencia;?>"/><span> meses</span>
        </div>
        <div>
            <label>Curso</label>
            <input type="text" name="vaga_curso" value="<?php echo $linha['vaga_curso']; ?>"/>
        </div>
        <div>
            <label>Habilitação</label>
            <input type="radio" name="vaga_habilitacao" value="A"
                <?php echo ($linha['vaga_habilitacao'] == 'A') ? 'checked' : '';?>    
                >A
            </input>
            <input type="radio" name="vaga_habilitacao" value="B"
                <?php echo ($linha['vaga_habilitacao'] == 'B') ? 'checked' : '';?>    
                >B
            </input>
            <input type="radio" name="vaga_habilitacao" value="C"
                <?php echo ($linha['vaga_habilitacao'] == 'C') ? 'checked' : '';?>    
                >C
            </input>
            <input type="radio" name="vaga_habilitacao" value="D"
                <?php echo ($linha['vaga_habilitacao'] == 'D') ? 'checked' : '';?>    
                >D
            </input>
            <input type="radio" name="vaga_habilitacao" value="E"
                <?php echo ($linha['vaga_habilitacao'] == 'E') ? 'checked' : '';?>    
                >E
            </input>
        </div>  
        <div>
            <label>Outros</label>
            <input type="text" name="vaga_outros" value="<?php echo $linha['vaga_outros']; ?>"/>
        </div>
        <div>
            <label>Sexo</label>
            <input type="radio" name="vaga_sexo" value="Preferencialmente Feminino"
                <?php echo ($linha['vaga_sexo'] == 'Preferencialmente Feminino') ? 'checked' : '';?>
                >Preferencialmente Feminino
            </input>
            <input type="radio" name="vaga_sexo" value="Preferencialmente Masculino"
                <?php echo ($linha['vaga_sexo'] == 'Preferencialmente Masculino') ? 'checked' : '';?>
                >Preferencialmente Masculino
            </input>
            <input type="radio" name="vaga_sexo" value="Ambos os Sexos"
                <?php echo ($linha['vaga_sexo'] == 'Ambos os Sexos') ? 'checked' : '';?>
                >Ambos os Sexos
            </input>
        </div>
        <div>
            <input type="submit" value="Cadastrar">
            <a href="pesquisa_vagas.php">Voltar</a>
            <input type="hidden" name="id" value="<?php echo $linha['vaga_id'];?>">
        </div>
    </form>
</body>
</html>