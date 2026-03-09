<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Busca de Vagas</title>
</head>
<body>
    <h1>Faça seu Login</h1>
    <form action="index.php" method="post">
        <div>
            <label>Login</label>
                <input type="text" name="usuario_login" placeholder="Digite seu email" required/>
        </div>
        <div>
            <label>Senha</label>
                <input type="password" name="usuario_senha" required/>
        </div>
        <input type="submit" value="Acessar"/>
        <a href="cadastro_usuario.php">Cadastrar</a>
    </form>
    <?php
        include "restrito/conexao.php";

        if ($_SERVER['REQUEST_METHOD'] == 'POST'){
            if(isset($_POST['usuario_login'])){
                $login = mysqli_real_escape_string($conexao, $_POST['usuario_login']);
                $senha = md5(mysqli_real_escape_string($conexao, $_POST['usuario_senha']));

                $sql = "SELECT * FROM usuarios WHERE usuario_email = '$login' AND usuario_senha = '$senha'";
                $resultado = mysqli_query($conexao, $sql);
                $num_registros = mysqli_num_rows($resultado);

                if ($num_registros == 1){
                    $linha = mysqli_fetch_assoc($resultado);
                    session_start();
                    $_SESSION['login'] = $linha['usuario_email'];
                    $_SESSION['admin'] = $linha['usuario_admin'];
                    header("location: restrito/index.php");
                    exit();
                } else{
                    echo "Login Inválido";
                }
            } else{
                    echo "Login Inválido";
            }
        }
    ?>
</body>
</html>