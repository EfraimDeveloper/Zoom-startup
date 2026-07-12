<?php
session_start();
$id_usuario=$_SESSION['id_usuario'];

include_once('layout/html_header.php');
include('layout/nav.php');

?>

 <div class="container-fluid" >  

<div class="table-responsive">
<h3 class="text-center margin-1 mb-4 display-6 text-muted">Relatório de compra de veículo</h3>

     <table class="table table-xl table-striped   table-borderedless table-hover ">
       <thead class="bg-primary text-light">
           <tr>
           <tr>
             <th scope="col"></th>
             <th scope="col">Data de compra</th>
             <!-- <th scope="col">Kms</th> -->
             <th scope="col">kms de compra</th>
             <th scope="col">Estado de compra</th>
             <th scope="col">Valor da aquisição</th>

             <th scope="col">Valor de entrada</th>
             <th scope="col">Tipo de aquisição</th>
             <th scope="col">Data início</th>
             <th scope="col">Data fim</th>
             <th scope="col">Valor de prestação</th>
             <th scope="col">Data último pagamento</th>
             <th scope="col">Data próximo pagamento</th>
             <th scope="col">Operação</th>
           
           </tr>
       </thead>
      

       <tbody>
    
     
       <?php if(!empty($_SESSION["compra_suc"])):?>
          <div class="h4 text-success"id="animacao"> Os dados foram guardado com sucesso</div>
        <?php
 
        endif;
          unset($_SESSION["compra_suc"]);?>
          <script>
            $('#animacao').delay(3000).fadeOut('slow');
          </script>




        <?php
       include 'conexao.php';
       $sql="select*from compra where id_usuario=$id_usuario";
       $result=mysqli_query($conexao,$sql);

       if($result){
           // $row=mysqli_fetch_assoc($result);
           // echo $row['nome'];
          while($row=mysqli_fetch_assoc($result)){

           $id=$row['id'];
           $d_compra=$row['Data_comp'];
           $kms_compra=$row['Kms_comp'];
           $estado_camp=$row['Estado_comp'];
           $valor_aqui=$row['Valor_aqui'];
           $valor_ent=$row['Valor_entrada'];
           $tipo=$row['Tipo_aqui'];
           $data_in=$row['Data_in'];
           $data_fi=$row['data_fi'];
           $valor_prest=$row['Valor_prest'];
           $data_ul=$row['Data_un'];
           $data_pr=$row['Data_pr'];
           
           echo('<tr>
            <th scope="row"></th>
            <td>'.$d_compra.'</th>
            <td>'.$kms_compra.'</td>
            <td>'.$estado_camp.'</td>
            <td>'.$valor_aqui.'</th>
            <td>'.$valor_ent.'</td>
            <td>'.$tipo.'</td>
            <td>'.$data_in.'</td>
            <td>'.$data_fi.'</th>
            <td>'.$valor_prest.'</td>
            <td>'.$data_ul.'</td>
            <td>'.$data_pr.'</th>
             
             <td>
            <button class="btn btn-outline-primary btn1"><a href="editar_compra.php?updateid='.$id.'" class="text-light"><span class="fa fa-edit text-dark"></span></a></button>
            <button class="btn btn-outline-danger btn1"><a  href="eliminar_compra.php?deleteid='.$id.'" class="text-light "><span class="fa fa-trash text-dark"></span> </a></button>
            </td>
             
        </tr>');
           }
           
        }
        ?>


    
       </tbody>
       
</table>

</div><button class="btn btn-primary btn-custom btn-veiculo mb-5 mt-5"><a href="pdf/pdf_compra.php" target="_bank" class="text-white" style="text-decoration: none;"> <span class="fa fa-file-pdf-o"></span> Pdf</a> </button>
<button class="btn btn-primary btn-custom btn-veiculo mb-5 mt-5"><a href="pdf/pdf_compra.php" target="_bank" class="text-white" style="text-decoration: none;"> <span class="fa fa-print"></span> Imprimir</a> </button>
<button class="btn btn-primary btn-custom btn-veiculo mb-5 mt-5"> <a href="excel/excel_compra.php" class="text-white" style="text-decoration: none;"><span class="fa fa-file-excel-o"></span> Exportar</a></button>
</div>
<script>


</script>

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