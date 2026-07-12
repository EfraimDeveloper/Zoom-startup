<?php
session_start();
if(!isset($_SESSION['id_usuario'])){
    header('location:login.index');
}
 $id_usuario=$_SESSION['id_usuario'];

include('conexao.php');

if($_SERVER['REQUEST_METHOD']=='POST'){

    $data=$_POST['data'];
    $tipo=$_POST['tipo'];
    $motivo=$_POST['motivo'];
    $valor=$_POST['valor'];

    $sql="INSERT into financiamento(id_usuario,data_fi,tipo,motivo,valor)values";
    $sql.="($id_usuario,'{$data}','{$tipo}','{$motivo}','{$valor}')";
    $result=mysqli_query($conexao,$sql);
    
    if($result){
       header('location:relatorio_financiamento.php');
    }else{
        
        die(mysqli_erro($conexao));
    }
    mysqli_close($conexao);
}

?>