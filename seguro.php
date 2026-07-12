<?php
session_start();
if(!isset($_SESSION['id_usuario'])){
    header('location:login.index');
}
 $id_usuario=$_SESSION['id_usuario'];

if($_SERVER['REQUEST_METHOD']=='POST'){

    // include 'conexao.php';
    // $sql="select*from seguro WHERE id=$id_usuario";
    // $result=mysqli_query($conexao,$sql);
    // $row=mysqli_fetch_assoc($result);
    
    // $id=$row['id'];
    
    $matricula=$_POST['matricula'];
    $marca=$_POST['marca'];
    $modelo=$_POST['modelo'];
    $segura=$_POST['seguradora'];
    $nome=$_POST['nome'];
    $tel=$_POST['tel'];
    $senha1=$_POST['senha1'];
    $senha_cript=sha1($senha1);

    if($senha1==0){
        $_SESSION['erro_senha']=true;
        header('location:index.php');
        return false;
    }

    if(empty($matricula)|| empty($marca)|| empty($modelo) || empty($segura) || empty($senha1) || empty($nome)|| empty($tel)){
        
    return false;

    }  

   if(strlen($senha1)>4){
    $_SESSION['erro_senha']=true;
    header('location:index.php');
    return false;
   }

   if(strlen($tel<9)){
    header('location:index.php?erro_tel=1');
    return false;
   }

    include('conexao.php');
    $sql="INSERT into seguro(id_usuario,marca,modelo,seguradora,Nome,telefone,senha)values";
    $sql.="($id_usuario,'{$marca}','{$modelo}','{$segura}','{$nome}','{$tel}','{$senha_cript}')";
    $result=mysqli_query($conexao,$sql);
    
    if($result){

    $_SESSION['sucess_1']=true;
    $_SESSION['senha_gri']=$senha_cript;
    echo($_SESSION['senha_gri']);
    
    header('location:index.php');

    }else{

        die(mysqli_erro($conexao));
    }
    mysqli_close($conexao);



}

?>