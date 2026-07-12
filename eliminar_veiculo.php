<?php
include 'conexao.php';

if(isset($_GET['deleteid'])){
    $id=$_GET['deleteid'];
    $sql="delete from veiculo where id=$id";
    $result=mysqli_query($conexao,$sql);
    if($result){
 
        header('location:relatorio_veiculo.php');
    }else{
        die(mysqli_erro($conexao));
    }
}
?>