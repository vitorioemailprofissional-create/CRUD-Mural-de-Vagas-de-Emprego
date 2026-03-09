<?php include "../validar.php";?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Cadastro de Vagas</title>
</head>
<body>
    <h1>Cadastro de Vagas</h1>
    <form action="cadastro_vagas_script.php" method="post">
        <div>
            <label>Data de Abertura da Vaga</label>
            <input type="date" name="vaga_abertura" required>
        </div>
        <div>
            <label>Data de Fechamento da Vaga</label>
            <input type="date" name="vaga_fechamento" required>
        </div>
        <div>
            <label>Cargo</label>
            <input type="text" name="vaga_cargo" required>
        </div>
        <div>
            <label>Quantidade</label>
            <input type="number" name="vaga_qt" required>
        </div>
        <div>
            <label>Escolaridade</label>
            <select name="vaga_escolaridade" required>
                <option value="Ensino Fundamental">Ensino Fundamental</option>
                <option value="Ensino Medio">Ensino Medio</option>
                <option value="Ensino Superior">Ensino Superior</option>        
            </select>
            <input type="radio" name="vaga_status_escolaridade" value="completo">completo</input>
            <input type="radio" name="vaga_status_escolaridade" value="completo ou incompleto">completo ou incompleto</input>
        </div>
        <div>
            <label>Experiência</label>
            <input type="number" name="vaga_experiencia" value="$_POST['vaga_experiencia'] + 'meses'"><span> meses</span>
        </div>
        <div>
            <label>Curso</label>
            <input type="text" name="vaga_curso">
        </div>
        <div>
            <label>Habilitação</label>
            <input type="radio" name="vaga_habilitacao" value="A">A</input>
            <input type="radio" name="vaga_habilitacao" value="B">B</input>
            <input type="radio" name="vaga_habilitacao" value="C">C</input>
            <input type="radio" name="vaga_habilitacao" value="D">D</input>
            <input type="radio" name="vaga_habilitacao" value="E">E</input>
        </div>  
        <div>
            <label>Outros</label>
            <input type="text" name="vaga_outros">
        </div>
        <div>
            <label>Sexo</label>
            <input type="radio" name="vaga_sexo" value="Preferencialmente Feminino">Preferencialmente Feminino</input>
            <input type="radio" name="vaga_sexo" value="Preferencialmente Masculino">Preferencialmente Masculino</input>
            <input type="radio" name="vaga_sexo" value="Ambos os Sexos">Ambos os Sexos</input>
        </div>
        <div>
            <input type="submit" value="Cadastrar">
            <a href="index.php">Voltar</a>
        </div>
    </form>
</body>
</html>