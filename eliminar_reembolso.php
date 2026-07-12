<?php
include 'conexao.php';
if(isset($_GET['deleteid'])){
    $id=$_GET['deleteid'];
    $sql="delete from reembolso where id=$id";
    $result=mysqli_query($conexao,$sql);
    if($result){
        header('location:relatorio_reembolso.php');
    }else{
        die(mysqli_erro($conexao));
    }
}
?>