
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Busca de Vagas</title>
</head>
<body>
    <h1>Faça seu Registo</h1>
    <form action="cadastro_usuario.php" method="post">
        <div>
            <label>CPF</label>
                <input type="text" name="usuario_cpf" required/>
        </div>
        <div>
            <label>Nome Completo</label>
                <input type="text" name="usuario_nome" required/>
        </div>
        <div>
            <label>Email</label>
                <input type="email" name="usuario_email" required/>
        </div>
        <div>
            <label>Telefone</label>
                <input type="text" name="usuario_telefone" required/>
        </div>
        <div>
            <label>Defina uma Senha</label>
                <input type="password" name="usuario_senha" required/>
        </div>
        <div>
            <label>Confirme a Senha</label>
                <input type="password" name="usuario_senha_confirma" required/>
        </div>
        <input type="submit" value="Cadastrar"/>
    </form>
    <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST'){
            include "restrito/conexao.php";

            $cpf = clear($conexao, $_POST["usuario_cpf"]);
            $senha = clear($conexao, $_POST["usuario_senha"]);
            $senha_confirma = clear($conexao, $_POST["usuario_senha_confirma"]);

            if (valida_usuario($cpf, $senha, $senha_confirma)){

                $nome = $_POST["usuario_nome"];
                $email = $_POST["usuario_email"];   
                $telefone = $_POST["usuario_telefone"];
                $senha = md5($_POST["usuario_senha"]);

                $sql = "INSERT INTO usuarios (usuario_cpf, usuario_nome, usuario_email, usuario_telefone, usuario_senha, usuario_admin) 
                VALUES ('$cpf', '$nome', '$email', '$telefone', '$senha', '0')";

                if (mysqli_query($conexao, $sql)){
                    header("location: index.php");
                    exit();
                    echo "Vaga cadastrada com sucesso!";
                }else{
                    echo "Erro ao cadastrar vaga!"; 
                }
            }else{
                echo "erro";
            }
        } 
    ?>
</body>
</html>