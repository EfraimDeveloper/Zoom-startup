<?php
session_start();
include_once('conexao.php');

if(!isset($_SESSION['id_usuario'])){
    header('location:login.php');
}

 $id_usuario=$_SESSION['id_usuario'];

$bi=$_POST['bi'];
$livrete=$_POST['livrete'];
$carta=$_POST['carta'];
$seguro=$_POST['seguro'];

$sql=("insert into documento(Bi,id_usuario,Livrete,Carta,Seguro)values('$bi',$id_usuario,'$livrete','$carta','$seguro')");
$result=mysqli_query($conexao,$sql);

if($result>0){
header('location:relatorio_doc.php');
}else{
    echo('Erro');
}

mysqli_close($conexao);