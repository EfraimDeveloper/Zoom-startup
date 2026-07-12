<?php
session_start();
if(!isset($_SESSION['id_usuario'])){
    header('location:login.index');
}
 $id_usuario=$_SESSION['id_usuario'];

include('conexao.php');

if($_SERVER['REQUEST_METHOD']=='POST'){

    $nome=$_POST['nome'];
    $morada=$_POST['morada'];
    $codigo_po=$_POST['codigo_po'];
    $telefone=$_POST['telefone'];

    $sql=("select*from condutor");
    $result=mysqli_query($conexao,$sql);

    while($dados=mysqli_fetch_assoc($result)){

        if($dados['telefone']==$telefone){
            $_SESSION['erro_condu']=true;
            header('location:index.php');
        die();
        }

        if($dados['codigo']==$codigo_po){
            $_SESSION['codigo_condu']=true;
            header('location:index.php');
        die();
        }


    }

    // if(isset($dados['codigo'])==$telefone){
        
    //     $_SESSION["tele_erro"]=true;
    //     header('location:index.php');
    //      die();
    // }

    $sql="INSERT into condutor(id_usuario,nome,morada,codigo,telefone)values($id_usuario,'{$nome}','{$morada}','{$codigo_po}','{$telefone}')";
    $result=mysqli_query($conexao,$sql);
    
    if($result){ 
        $_SESSION['condutor_suc']=true;
      header('location:relatorio_condutor.php');
    }else{
        echo("Já existe este número de telefone ou código postal");
        die(mysqli_erro($conexao));
    }
    mysqli_close($conexao);
}

?>