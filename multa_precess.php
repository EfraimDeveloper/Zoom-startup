<?php
session_start();
if(!isset($_SESSION['id_usuario'])){
    header('location:login.index');
}
 $id_usuario=$_SESSION['id_usuario'];

include('conexao.php');

if($_SERVER['REQUEST_METHOD']=='POST'){

    $data=$_POST['data'];
    $matricula=$_POST['matricula'];
    $causa=$_POST['causa'];
    $valor=$_POST['valor'];

    $sql="INSERT into multa(id_usuario,data_m,matricula,acausa,valor)values";
    $sql.="($id_usuario,'{$data}','{$matricula}','{$causa}','{$valor}')";
    
    $result=mysqli_query($conexao,$sql);
    if($result){
     header('location:relatorio_multa.php');
    }else{
       
        die(mysqli_erro($conexao));
    }
    mysqli_close($conexao);

}

?>