<?php
session_start();
include_once("conexao.php");


if(empty($_POST['email'])||empty($_POST['senha'])){
    header('location:login.php');
    exit();
}

$email=$_POST['email'];
$senha=md5($_POST['senha']);

$sql=("SELECT * from cadastro where Email='{$email}' and senha='{$senha}'");
$result=mysqli_query($conexao,$sql);

if($result){

     $dados=mysqli_fetch_array($result);

    if(isset($dados['Nome'])){

     $_SESSION["nome"]=$dados['Nome'];
     $_SESSION["email"]=$dados["Email"];
     $_SESSION['id_usuario']=$dados['id']; 
     header('Location:index.php');
     
    }else{
           
    //header('location:login.php?erro=1'); 
    header('location:login.php'); 
       $_SESSION['erro']=true;
    }

} else{
     
    print('Por favor entra em contacto com administrador do sistema- problema técnica');
}

?>