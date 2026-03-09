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
        $cargo = $_POST['cargo'];

        $sql = "DELETE FROM vagas WHERE vaga_id = '$id'";

        if (mysqli_query($conexao, $sql)){
            echo "Vaga excluída com sucesso!";
        }
        else{
            echo "Erro ao excluir vaga!"; 
        }
    ?>
</body>
</html>