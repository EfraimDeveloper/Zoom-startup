<?php
 session_start();
include_once('conexao.php');

$frota=$_POST['frota'];

if(!isset($frota)){
header('location:index.php');

}elseif(empty($frota)){
 header('index.php');
 $_SESSION['frota']=true;
// print("O camp está vázio");
}

 $sql="insert into frotas(Frotas)values('$frota')";
 $resulta=mysqli_query($conexao,$sql);
 if($resulta){
      $_SESSION['frota']=true;
     header('location:index.php');

 }else{
  die( mysqli_erro());
 }
 mysqli_close($conexao);

?>