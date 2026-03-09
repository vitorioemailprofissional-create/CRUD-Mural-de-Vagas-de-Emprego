<?php include "../validar.php";?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="../style.css">
        <title>Vamos Trabalhar</title>
    </head>
    <body>
        <?php
            include "conexao.php";
            $is_admin = isset($_SESSION['admin']) && $_SESSION['admin'] == 1;
            $pesquisa = $_POST["pesquisa"] ?? '';
            $sql = "SELECT * FROM vagas WHERE vaga_cargo LIKE '%$pesquisa%'
            or vaga_escolaridade LIKE '%$pesquisa%'
            or vaga_curso LIKE '%$pesquisa%'
            or vaga_outros LIKE '%$pesquisa%'
            or vaga_sexo LIKE '%$pesquisa%'
            or vaga_id LIKE '%$pesquisa%'
            order by vaga_abertura desc";
            $resultado = mysqli_query($conexao, $sql);
        ?>
        <h1>Vamos Trabalhar</h1>
        <div>
            <h2>Pesquisar Vagas</h2>
            <form action="index.php" method="post" role="search">
                <input type="search" name="pesquisa">
                <button type="submit">Pesquisar</button>
                <?php
                if ($is_admin){
                    echo "<a href='cadastro_vagas.php'>Cadastrar</a>";
                }
                ?>
            </form>
        </div>
        <div>
            <table>
                <thead>
                    <td>ID</td>
                    <td>ABERTURA</td>
                    <td>FECHAMENTO</td>
                    <td>CARGO</td>
                    <td>QT</td>
                    <td>ESCOLARIDADE</td>
                    <td>EXPERIÊNCIA</td>
                    <td>CURSO</td>
                    <td>HABILITAÇÃO</td>
                    <td>OUTROS</td>
                    <td>SEXO</td>
                <thead>
                <tbody>
                    <?php

                        while ($linha = mysqli_fetch_assoc($resultado)){
                            $id = $linha['vaga_id'];    
                            $abertura = $linha['vaga_abertura'];
                            $fechamento = $linha['vaga_fechamento'];
                            $cargo = $linha['vaga_cargo'];
                            $qt = $linha['vaga_qt'];
                            $escolaridade = $linha['vaga_escolaridade'];
                            $experiencia = $linha['vaga_experiencia'];
                            $curso = $linha['vaga_curso'];
                            $habilitacao = $linha['vaga_habilitacao'];
                            $outros = $linha['vaga_outros'];
                            $sexo = $linha['vaga_sexo'];
                  
                            if ($is_admin){
                                echo 
                                "<tr>
                                    <td>$id</td>
                                    <td>$abertura</td>
                                    <td>$fechamento</td>
                                    <td>$cargo</td> 
                                    <td>$qt</td>
                                    <td>$escolaridade</td>
                                    <td>$experiencia</td>
                                    <td>$curso</td>
                                    <td>$habilitacao</td>
                                    <td>$outros</td>
                                    <td>$sexo</td>
                                    <td><a href='cadastro_vagas_edit.php?id=$id'><button>Editar</button></a></td>
                                    <td><button onclick=\"document.getElementById('confirma').style.display = 'block'; get_dados('$id', '$cargo');\">Excluir</button></td>
                                </tr>";
                            } else{
                                echo 
                                "<tr>
                                    <td>$id</td>
                                    <td>$abertura</td>
                                    <td>$fechamento</td>
                                    <td>$cargo</td> 
                                    <td>$qt</td>
                                    <td>$escolaridade</td>
                                    <td>$experiencia</td>
                                    <td>$curso</td>
                                    <td>$habilitacao</td>
                                    <td>$outros</td>
                                    <td>$sexo</td>
                                </tr>";
                            }
                        }
                    ?>   
                    <div id="confirma" aria-hidden="true" style="display:none;">
                        <form action="excluir_vagas_script.php" method="post">
                            <h3>Excluir Vaga?</h3>
                            <p id="nome_vaga_id">nome da vaga</p>
                            <p id="nome_vaga_cargo">nome do cargo</p>
                            <input type="hidden" id="id_hidden" name="id" value="">
                            <input type="hidden" id="cargo_hidden" name="cargo" value="">
                            <input type="submit" value="Sim"/>
                        </form>
                            <button onclick="document.getElementById('confirma').style.display = 'none';">Não</button>
                    </div>    

                    <script type="text/javascript">
                        function get_dados(id, cargo) {
                            document.getElementById('nome_vaga_id').innerHTML = id;
                            document.getElementById('id_hidden').value = id;
                            document.getElementById('nome_vaga_cargo').innerHTML = cargo;
                            document.getElementById('cargo_hidden').value = cargo;
                        }
                    </script>
                    <a href="../logout.php">Logout</a>
                </tbody>
            </table>
        </div>
    </body>
</html>