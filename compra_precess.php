<?php
session_start();

$id_usuario=$_SESSION['id_usuario'];
if(!isset($_SESSION["email"])){    
    header('location:login.php?erro=1');
    exit();
    
    }



include_once('conexao.php');

if($_SERVER['REQUEST_METHOD']=='POST'){

    $d_compra=$_POST['d_compra'];
    $kms_compra=$_POST['kms_compra'];
    $estado_camp=$_POST['estado_camp'];
    $valor_aqui=$_POST['valor_aqui'];
    $valor_ent=$_POST['valor_ent'];
    $tipo=$_POST['tipo'];
    $data_in=$_POST['data_in'];
    $data_fi=$_POST['data_fi'];
    $valor_prest=$_POST['valor_pr'];
    $data_ul=$_POST['data_ul'];
    $data_pr=$_POST['data_pr'];

    $sql="INSERT INTO compra(id_usuario,Data_comp,kms_comp,Estado_comp,valor_aqui,valor_entrada,Tipo_aqui,data_in,data_fi,valor_prest,Data_un,data_pr)";
    $sql.="values($id_usuario,'$d_compra','$kms_compra','$estado_camp','$valor_aqui','$valor_ent','$tipo','$data_in','$data_fi','$valor_prest','$data_ul','$data_pr')";
    $result=mysqli_query($conexao,$sql);
    if($result){

    $_SESSION['compra_suc']=true;
     header('location:relatorio_compra.php');

    }
    else{
    die(mysqli_erro($conexao));
    }

    mysqli_close();

    }





?>