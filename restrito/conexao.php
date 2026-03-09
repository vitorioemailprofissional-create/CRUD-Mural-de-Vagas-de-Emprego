<?php
    $user = "root";
    $pass = "";
    $db = "vamostrabalhar_bd";
    $server = "localhost";
    $conexao = mysqli_connect($server, $user, $pass, $db);

    if ($conexao){
        //echo "conectado";
    }
    else{
        echo "erro";
    }

    function valida_cpf($cpf) {
                $cpf = preg_replace('/[^0-9]/is', '', $cpf);
            
                if (strlen($cpf) != 11) {
                    return false;
                } else if (preg_match('/(\d)\1{10}/', $cpf)) {
                    return false;
                } 
                
                for ($t = 9; $t < 11; $t++) {
                    $d = 0;
                    for ($c = 0; $c < $t; $c++) {
                        $d += $cpf[$c] * (($t + 1) - $c);
                    }
                    $d = ((10 * $d) % 11) % 10;
                    
                    if ($cpf[$t] != $d) {
                        return false;
                    }  
                }
                return true;
            }
            
            function valida_usuario($cpf, $senha, $senha_confirma) {
            
                if (valida_cpf($cpf) == false || $senha == '' || $senha_confirma == '' || $senha !== $senha_confirma) {
                    return false;
                } else {
                    return true;
                }
            }
            
    function clear($conexao, $texto_puro){
        $texto = mysqli_real_escape_string($conexao, $texto_puro);
        $texto = htmlspecialchars($texto);
        return $texto;
    }
?>
