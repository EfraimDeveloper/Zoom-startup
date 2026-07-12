<?php
session_start();
if(!isset($_SESSION['id_usuario'])){
    header('location:login.index');
}
 $id_usuario=$_SESSION['id_usuario'];

include('conexao.php');

if($_SERVER['REQUEST_METHOD']=='POST'){

    $posicao=$_POST['posicao'];
    $matricula=$_POST['matricula'];
    $data=$_POST['data'];
    $tempo=$_POST['tempo'];
    $valor=$_POST['valor'];

    $sql="INSERT into estacionamento(id_usuario,Posicao,matricula,est_data,tempo,valor)values";
    $sql.="($id_usuario,'{$posicao}','{$matricula}','{$data}','{$tempo}','{$valor}')";
    
    $result=mysqli_query($conexao,$sql);
    if($result){
     header('location:relatorio_estacionamento.php');
    }else{
       
        die(mysqli_erro($conexao));
    }
    mysqli_close($conexao);


}

?>