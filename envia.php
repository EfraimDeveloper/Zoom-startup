<?php
include_once("conexao.php");

$usuario=$_POST['usuario'];
$msg=$_POST['msg'];

$sql=("insert into chat(Usuario,msg)values('$usuario','$msg')");
$salvar=mysqli_query($conexao,$sql);

if($sql){
    header('location:chat.php');
  
}else{

die(mysqli_erro($conexao));
}

mysqli_close($conexao);






?>
