<?php

$servidor="localhost";
$usuario="root";
$senha="";
$banco="zoom";

$conexao=mysqli_connect($servidor,$usuario,$senha,$banco);

if(!$conexao){
    print("Falha na conexão");
}


?>