<?php
session_start();

include_once("conexao.php");

if(!isset($_SESSION["email"])){    
    header('location:login.php?erro=1');
    exit();
      
    }

$id_usuario=$_SESSION['id_usuario'];

$nome=$_POST['nome'];
$veiculo=$_POST['veiculo'];
$marca=$_POST['marca'];
$modelo=$_POST['modelo'];
$matricula=$_POST['matricula'];
$ano=$_POST['ano'];
$chassi=$_POST['chassi'];
$doc=$_POST['doc'];
$tipo_comb=$_POST['tipo_comb'];
$cap_dep=$_POST['cap_dep'];
$unidade=$_POST['unidade'];
$obs=$_POST['obs'];

$sql=("insert into veiculo(veiculo,id_usuario,Nome,Marca,Modelo,Matricula,Ano,Chassi,Documento,Tipo_comb,cap_dep,Unidade,Obs)values('$veiculo',$id_usuario,'$nome','$marca','$modelo','$matricula','$ano','$chassi','$doc','$tipo_comb','$cap_dep','$unidade','$obs')");

$salvar=mysqli_query($conexao,$sql);

if($salvar){

$_SESSION['viatura_suc']=true;

header('location:relatorio_veiculo.php');


}else{

die(mysqli_erro($conexao));

}
mysqli_close($conexao);
