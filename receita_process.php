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
    $descricao=$_POST['descricao'];
    $valor=$_POST['valor'];

    $sql="INSERT into receita(id_usuario,data_g,tipo,descricao,valor)values";
    $sql.="($id_usuario,'{$data}','{$tipo}','{$descricao}','{$valor}')";
    $result=mysqli_query($conexao,$sql);
    
    if($result){
    header('location:relatorio_receitas.php');
    }else{
        die(mysqli_erro($conexao));
    }
    mysqli_close($conexao);


}

?>