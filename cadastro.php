<?php
session_start();
include_once('conexao.php');

$nome=$_POST['nome'];
$email=$_POST['email'];
$senha=md5($_POST['senha']);
$data=$_POST['data'];
$aceito=$_POST['aceito'];
$sexo=$_POST['sexo'];
$senha_conf=md5($_POST['senha_conf']);

if($senha!=$senha_conf){
      $_SESSION['erro_2']=true;
      header('location:index.php');
      return false;
}

if(empty($nome)|| empty($email)|| empty($senha) || empty($data)|| empty($aceito)|| empty($sexo)){
header('location:login.php');
exit();
}

//usuario
$nome_existe=false;
$email_existe=false;

$sql=("SELECT* FROM cadastro where Nome='{$nome}'");
$result=mysqli_query($conexao,$sql);

if($result){

$dados=mysqli_fetch_array($result);

if(isset($dados['Nome'])){
      $nome_existe=true;
}

}else{
      echo("Erro ao tentar encontrar o usuário no banco de dados");
}

//email

$sql=("SELECT * FROM cadastro where Email='{$email}'");
$result=mysqli_query($conexao,$sql);

if($result){
      
$dados=mysqli_fetch_array($result);
if(isset($dados['Nome'])){
      $email_existe=true;
}

}else{
      echo("Erro ao tentar encontrar o email no banco de dados");
}


if($nome_existe || $email_existe){

      $retorno="";

if($nome_existe){
$retorno.="erro_nome=1&";
      
}

if($email_existe){
$retorno.="erro_email=1&";
}

header('location:login.php?'.$retorno);
die();

}


$sql=("insert into cadastro(Nome,Email,Senha,DATA,Aceito,Sexo)values('$nome','$email','$senha','$data','$aceito','$sexo')");
$salvar=mysqli_query($conexao,$sql);

if($salvar){

      $_SESSION['verdade']=true;
      header('location:login.php');

}else{

die(mysqli_erro($conexao));

}
mysqli_close($conexao);



?>
