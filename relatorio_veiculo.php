<?php
session_start();
$id_usuario=$_SESSION['id_usuario'];

// if(!isset($_SESSION["email"])){    
//     header('location:login.php?erro=1');
//     exit();
    
//     }


include_once('layout/html_header.php');
include('layout/nav.php');
?>

<div class="table-responsive">
<h3 class="text-center margin-1 mb-4 display-6 text-muted">Relatório do veículo</h3>

     <table class="table table-xl table-striped   table-borderedless table-hover ">
       <thead class="bg-primary text-light">
           <tr>
             <th scope="col"></th>
             <th scope="col" >Veículo</th>
             <th scope="col" >Nome</th>
             <th scope="col">Marca</th>
             <th scope="col">Modelo</th>
             <th scope="col">Matricula</th>

             <th scope="col">Ano</th>
             <th scope="col">Chassi</th>
             <th scope="col">Documento</th>
             <th scope="col">Tipo de combu...</th>
             <th scope="col">Capacidade de dep...</th>
             <th scope="col">Unidade</th>
             <th scope="col">Obs</th>
             <th scope="col">Operação</th>
           </tr>
           </tr>
       </thead>
      

        <div class="container-fluid">  
        <?php if(!empty($_SESSION["viatura_suc"])):?>
          <div class="h4 text-success " id="animacao"> Os dados foram guardado com sucesso</div>
        <?php

        endif;
          unset($_SESSION["viatura_suc"]);?>
          <script>
            $('#animacao').delay(3000).fadeOut('slow');
          </script>
       <tbody>
    

        <?php
        include 'conexao.php';
        $sql="select*from veiculo where id_usuario=$id_usuario";
        $result=mysqli_query($conexao,$sql);

        if($result){
            // $row=mysqli_fetch_assoc($result);
            // echo $row['nome'];
           while($row=mysqli_fetch_assoc($result)){
            $id=$row['id'];
            $veiculo=$row['veiculo'];
            $nome=$row['Nome'];
            $marca=$row['Marca'];
            $modelo=$row['Modelo'];
            $matricula=$row['Matricula'];
            $ano=$row['Ano'];
            $chassi=$row['Chassi'];
            $doc=$row['Documento'];
            $tipo_comb=$row['Tipo_comb'];
            $capacidade_depo=$row['cap_dep'];
            $unidade=$row['Unidade'];
            $obs=$row['Obs'];
            
            echo('<tr>
             <th scope="row"></th>
             <td>'.$veiculo.'</th>
             <td>'.$nome.'</td>
             <td>'.$marca.'</td>
             <td>'.$modelo.'</th>
             <td>'.$matricula.'</td>
             <td>'.$ano.'</td>
             <td>'.$chassi.'</td>
             <td>'.$doc.'</th>
             <td>'.$tipo_comb.'</td>
             <td>'.$capacidade_depo.'</td>
             <td>'.$unidade.'</th>
             <td>'.$obs.'</td>
             
             <td>
            <button class="btn btn-outline-primary btn1"><a href="editar_veiculo.php?updateid='.$id.'" class="text-light"><span class="fa fa-edit text-dark"></span></a></button>
            <button class="btn btn-outline-danger  btn1"><a href="eliminar_veiculo.php?deleteid='.$id.'" class="text-light "><span class="fa fa-trash text-dark"></span> </a></button>
            </td>
             
        </tr>');
           }
           
        }
        ?>


    
       </tbody>
       
</table>

</div>
<button class="btn btn-primary btn-custom btn-veiculo mb-5 mt-5"><a href="pdf/pdf_veiculo.php" target="_bank" class="text-white" style="text-decoration: none;"> <span class="fa fa-file-pdf-o"></span> Pdf</a> </button>
<button class="btn btn-primary btn-custom btn-veiculo mb-5 mt-5"><a href="pdf/pdf_veiculo.php" target="_bank" class="text-white" style="text-decoration: none;"> <span class="fa fa-print"></span> Imprimir</a> </button>
<button class="btn btn-primary btn-custom btn-veiculo mb-5 mt-5"> <a href="excel/excel_veiculo.php" class="text-white" style="text-decoration: none;"><span class="fa fa-file-excel-o"></span> Exportar</a></button>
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