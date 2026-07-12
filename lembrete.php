
<!-- Actualizar lembrete -->
<script src="assets/sweeta lert/sweetalert.min.js"></script>
<script src="assets/js/lembrete.js"></script>

<?php
//alerme de bilhete 
$id_usuario=$_SESSION['id_usuario'];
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

    // echo('<div class="alert alert-danger"><small>'.$carta=$row["Bi"].'</small> <strong> Bilhete de identidade está caducado ' .$x. ' : dias </strong></div>');
      echo('<body onload="iniciarTime();"></body>'); 

      }else{

      $conta=$hoje-$exp;
      $x=abs(floor($conta/(60*60*24)));
    //   echo('<div class="alert alert-info"><small>'.$carta=$row["Bi"].'</small><strong> Bilhete de identidade  não está caducado,falta apenas ' .$x. ' : dias </strong></div>');

    }


  }
}
 }
?>



<?php
//alerme de Livrete

// $carta=$row['Carta'];
// $seguro=$row['Seguro'];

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

    //echo('<div class="alert alert-danger"><small>'.$carta=$row["Livrete"].'</small> <strong> Livrete está caducado ' .$x. ' : dias </strong></div>');
      echo('<body onload="iniciarTime();"></body>'); 

      }else{

      $conta=$hoje-$exp;
      $x=abs(floor($conta/(60*60*24)));
    //   echo('<div class="alert alert-info"><strong><small>'.$carta=$row["Livrete"].'</small><strong>Livrete  não está caducado,falta apenas ' .$x. ' : dias </strong></div>');

    }

  }
 }
}
?>

<?php
//alerme de Carta

// $seguro=$row['Seguro'];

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

    // echo('<div class="alert alert-danger"><small>'.$carta=$row["Carta"].'</small><strong> Carta está caducado ' .$x. ' : dias </strong></div>');
      echo('<body onload="iniciarTime();"></body>'); 

      }else{

      $conta=$hoje-$exp;
      $x=abs(floor($conta/(60*60*24)));
    //   echo('<div class="alert alert-info"> <small>'.$carta=$row["Carta"].'</small><strong> Carta não está caducado,falta apenas ' .$x. ' : dias </strong></div>');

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

    //   echo('<div class="alert alert-danger"><small>'.$carta=$row["Seguro"].'</small> <strong> Seguro está caducado ' .$x. ' : dias </strong></div>');
      echo('<body onload="iniciarTime();"></body>'); 

      }else{

      $conta=$hoje-$exp;
      $x=abs(floor($conta/(60*60*24)));
    //   echo('<div class="alert alert-info"> <small>'.$carta=$row["Seguro"].'</small><strong> Seguro não está caducado,falta apenas ' .$x. ' : dias </strong></div>');

    }

  }
 }
}
?>