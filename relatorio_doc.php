<?php
session_start();
$id_usuario=$_SESSION['id_usuario'];

include_once('layout/html_header.php');
include('layout/nav.php');
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/bootstrap-5.1.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/estilo.css">
    <script src="assets/sweeta lert/sweetalert.min.js"></script>
    <title>Document</title>

</head>

<div class="container-fluid">  

<!-- <button class="btn-primary my-5">
    <a href="index.php" class="text-light"> 
    Adicionar</a></button> -->
<div class="table-responsive">
<h3 class="text-center margin-1 mb-4 display-6 text-muted">Configurar lembrete</h3>

    <table class="table table-xl table-striped   table-borderedless table-hover ">
      <thead class="bg-primary text-light">
          <tr>
          <tr>
             <th scope="col">Bilhete</th>
             <th scope="col">Livrete</th>
             <th scope="col">Carta</th>
             <th scope="col">Seguro</th>
             <th scope="col">Operação</th>
          </tr>
      </thead>
    

       <tbody>


<?php
        include 'conexao.php';
        $sql="select*from documento where id_usuario=$id_usuario";
        $result=mysqli_query($conexao,$sql);

        if($result){

           while($row=mysqli_fetch_assoc($result)){
            $id=$row['id'];
            $bi=$row['Bi'];
            $livrete=$row['Livrete'];
            $carta=$row['Carta'];
            $seguro=$row['Seguro'];

            echo('<tr>
            
             <td>'.$bi.'</th>
             <td>'.$livrete.'</td>
             <td>'.$carta.'</td>
             <td>'.$seguro.'</th>
             
             <td>
             <button class="btn btn-outline-danger btn1"><a  href="eliminar_doc.php? deleteid='.$id.'"  class="text-light "><span class="fa fa-trash text-dark"></span> </a></button>
           
            </td>
             
                </tr>'); 
        
           }
          
        }
        ?>


  
    
       </tbody>
       
</table>


</div>


</body>
</html>


<?php
//alerme de bilhete 

include 'conexao.php';
$sql="select*from documento where id_usuario=$id_usuario";
$result=mysqli_query($conexao,$sql);

if($result){

  while($row=mysqli_fetch_array($result)){

    if($row!=0){

    $bi=$row['Bi'];
    $data_actual= date('Y/m/d');

    $exp=strtotime($bi);

    $hoje=strtotime($data_actual);

    if($hoje>$exp){

    $conta=$hoje-$exp;
    $x=abs(floor($conta/(60*60*24)));

      echo('<div class="alert alert-danger"><small>'.$carta=$row["Bi"].'</small> <strong> Bilhete de identidade está caducado ' .$x. ' : dias </strong></div>');
      echo('<body onload="iniciarTime();"></body>'); 

      }else{

      $conta=$hoje-$exp;
      $x=abs(floor($conta/(60*60*24)));
      echo('<div class="alert alert-info"><small>'.$carta=$row["Bi"].'</small><strong> Bilhete de identidade  não está caducado,falta apenas ' .$x. ' : dias </strong></div>');

    }


  }
}
 }
?>



<?php
//alerme de Livrete

include 'conexao.php';
$sql="select*from documento where id_usuario=$id_usuario";
$result=mysqli_query($conexao,$sql);

if($result){

  while($row=mysqli_fetch_array($result)){

    if($row!=0){

     $livrete=$row['Livrete'];
    $data_actual= date('Y/m/d');

    $exp=strtotime($livrete);

    $hoje=strtotime($data_actual);

    if($hoje>$exp){

    $conta=$hoje-$exp;
    $x=abs(floor($conta/(60*60*24)));

      echo('<div class="alert alert-danger"><small>'.$carta=$row["Livrete"].'</small> <strong> Livrete está caducado ' .$x. ' : dias </strong></div>');
      echo('<body onload="iniciarTime();"></body>'); 

      }else{

      $conta=$hoje-$exp;
      $x=abs(floor($conta/(60*60*24)));
      echo('<div class="alert alert-info"><strong><small>'.$carta=$row["Livrete"].'</small><strong>Livrete  não está caducado,falta apenas ' .$x. ' : dias </strong></div>');

    }

  }
 }
}
?>

<?php
//alerme de Carta

include 'conexao.php';
$sql="select*from documento where id_usuario=$id_usuario";
$result=mysqli_query($conexao,$sql);

if($result){

  while($row=mysqli_fetch_array($result)){

    if($row!=0){

    $carta=$row['Carta'];
    $data_actual= date('Y/m/d');

    $exp=strtotime($carta);

    $hoje=strtotime($data_actual);

    if($hoje>$exp){

    $conta=$hoje-$exp;
    $x=abs(floor($conta/(60*60*24)));

      echo('<div class="alert alert-danger"><small>'.$carta=$row["Carta"].'</small><strong> Carta está caducado ' .$x. ' : dias </strong></div>');
      echo('<body onload="iniciarTime();"></body>'); 

      }else{

      $conta=$hoje-$exp;
      $x=abs(floor($conta/(60*60*24)));
      echo('<div class="alert alert-info"> <small>'.$carta=$row["Carta"].'</small><strong> Carta não está caducado,falta apenas ' .$x. ' : dias </strong></div>');

    }

  }
 }
}
?>

<?php
//alerme de Seguo

include 'conexao.php';
$sql="select*from documento where id_usuario=$id_usuario";
$result=mysqli_query($conexao,$sql);

if($result){

  while($row=mysqli_fetch_array($result)){

    if($row!=0){

      $seguro=$row['Seguro'];
    $data_actual= date('Y/m/d');

    $exp=strtotime($seguro);

    $hoje=strtotime($data_actual);

    if($hoje>$exp){

    $conta=$hoje-$exp;
    $x=abs(floor($conta/(60*60*24)));

      echo('<div class="alert alert-danger"><small>'.$carta=$row["Seguro"].'</small> <strong> Seguro está caducado ' .$x. ' : dias </strong></div>');
      echo('<body onload="iniciarTime();"></body>'); 

      }else{

      $conta=$hoje-$exp;
      $x=abs(floor($conta/(60*60*24)));
      echo('<div class="alert alert-info"> <small>'.$carta=$row["Seguro"].'</small><strong> Seguro não está caducado,falta apenas ' .$x. ' : dias </strong></div>');

    }

  }
 }
}
?>

<script src="assets/js/lembrete.js"></script>



<?php
include('layout/rodape.php');

require('layout/modal_veiculo.php');
require('layout/frota.php');
require('layout/compra.php');
require('layout/documento.php');
require('layout/condutor.php');
require('layout/estacio_2.php');
require('layout/multa.php');
require('layout/financiamento.php');
require('layout/reembolsos.php');
require('layout/pagamento.php');
require('layout/receita.php');
include_once('layout/html_footer.php');
?>









