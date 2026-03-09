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
    <?php
        include "conexao.php";

        $id = $_POST['id'];
        $cargo = $_POST["vaga_cargo"];
        $qt = $_POST["vaga_qt"];
        $abertura = $_POST["vaga_abertura"];
        $fechamento = $_POST["vaga_fechamento"];    
        $escolaridade = $_POST["vaga_escolaridade"]. " - " . $_POST["vaga_status_escolaridade"];
        $experiencia = $_POST["vaga_experiencia"]. " meses";
        $curso = $_POST["vaga_curso"];
        $habilitacao = $_POST["vaga_habilitacao"];
        $outros = $_POST["vaga_outros"];
        $sexo = $_POST["vaga_sexo"];

        //$sql = "INSERT INTO vagas (vaga_cargo, vaga_qt, vaga_abertura, vaga_fechamento, vaga_escolaridade, vaga_experiencia, vaga_curso, vaga_habilitacao, vaga_outros, vaga_sexo) 
        //VALUES ('$cargo', '$qt', '$abertura', '$fechamento', '$escolaridade', '$experiencia', '$curso', '$habilitacao', '$outros', '$sexo')";

        $sql = "UPDATE vagas set vaga_cargo = '$cargo', vaga_qt = '$qt', vaga_abertura = '$abertura', vaga_fechamento = '$fechamento', vaga_escolaridade = '$escolaridade', vaga_experiencia = '$experiencia', vaga_curso = '$curso', vaga_habilitacao = '$habilitacao', vaga_outros = '$outros', vaga_sexo = '$sexo' 
        WHERE vaga_id = '$id'";

        if (mysqli_query($conexao, $sql)){
            echo "Vaga cadastrada com sucesso!";
        }
        else{
            echo "Erro ao cadastrar vaga!"; 
        }
    ?>
</body>
</html>