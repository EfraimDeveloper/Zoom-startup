<?php
session_start();
$id_usuario=$_SESSION['id_usuario'];

include_once('layout/html_header.php');
include('layout/nav.php');
?>

 <div class="container-fluid">  

 <!-- <button class="btn-primary my-5">
     <a href="index.php" class="text-light"> 
     Adicionar</a></button> -->
<div class="table-responsive">
<h3 class="text-center margin-1 mb-4 display-6 text-muted">Relatório do condutor</h3>

     <table class="table table-xl table-striped   table-borderedless table-hover ">
       <thead class="bg-primary text-light">
           <tr>
           <tr>
             <th scope="col"></th>
             <th scope="col">Nome</th>
             <!-- <th scope="col">Kms</th> -->
             <th scope="col">Morada</th>
             <th scope="col">Código postal</th>
             <th scope="col">Telefone</th>
             <th scope="col">Operações</th>
           </tr>
       </thead>
      

       <tbody>
        
       <?php if(!empty($_SESSION["condutor_suc"])):?>
          <div class="h4 text-success"id="animacao"> Os dados foram guardado com sucesso</div>
      <?php

          endif;
          unset($_SESSION["condutor_suc"]);?>
          <script>
          $('#animacao').delay(3000).fadeOut('slow');

          </script>


        <?php
       include 'conexao.php';
       $sql="select*from condutor where id_usuario=$id_usuario";
       $result=mysqli_query($conexao,$sql);

       if($result){
           // $row=mysqli_fetch_assoc($result);
           // echo $row['nome'];
          while($row=mysqli_fetch_assoc($result)){

           $id=$row['id'];
           $nome=$row['nome'];
           $morada=$row['morada'];
           $codigo=$row['codigo'];
           $telefone=$row['telefone'];
            
           echo('<tr>
            <th scope="row"></th>
            <td>'.$nome.'</th>
            <td>'.$morada.'</td>
            <td>'.$codigo.'</td>
            <td>'.$telefone.'</th>
             
            <td>
            <button class="btn btn-outline-primary btn1"><a href="editar_condutor.php?updateid='.$id.'" class="text-light"><span class="fa fa-edit text-dark"></span></a></button>
            <button class="btn btn-outline-danger btn1"><a  href="eliminar_condutor.php?deleteid='.$id.'" class="text-light "><span class="fa fa-trash text-dark"></span> </a></button>
            </td>
             
        </tr>');
           }
           
        }
        ?>


    
       </tbody>
       
</table>

</div>
<button class="btn btn-primary btn-custom btn-veiculo mb-5 mt-5"><a href="pdf/pdf_condutor.php" target="_bank" class="text-white" style="text-decoration: none;"> <span class="fa fa-file-pdf-o"></span> Pdf</a> </button>
<button class="btn btn-primary btn-custom btn-veiculo mb-5 mt-5"><a href="pdf/pdf_condutor.php" target="_bank" class="text-white" style="text-decoration: none;"> <span class="fa fa-print"></span> Imprimir</a> </button>
<button class="btn btn-primary btn-custom btn-veiculo mb-5 mt-5"> <a href="excel/excel_condutor.php" class="text-white" style="text-decoration: none;"><span class="fa fa-file-excel-o"></span> Exportar</a></button>
</div>


<!-- <div style="margin-top:400px"></div> -->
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