<?php
session_start();
?>

<?php
include 'conexao.php';
//verifique se o id foi indicado.

// if(isset($_GET['updateid'])==false){
//     header('Location:index.php');
//     die();
// }
$id=filter_input(INPUT_GET,'updateid',FILTER_VALIDATE_INT);

if($id==false){
    header('Location:index.php');
    die();
}    

// $id=$_GET['updateid'];

$sql="select*from pagamento WHERE id=$id";
$result=mysqli_query($conexao,$sql);
$row=mysqli_fetch_assoc($result);

//vericar se o id indicado existe
if(count($row)==0){
    header('Location:index.php');
    die();
}

$id=$row['id'];
$data=$row['data_p'];
$tipo=$row['tipo'];
$motivo=$row['motivo'];
$valor=$row['valor'];

if(isset($_POST['submit'])){

    $data=$_POST['data'];
    $tipo=$_POST['tipo'];
    $motivo=$_POST['motivo'];
    $valor=$_POST['valor'];

    $sql=("UPDATE pagamento SET id=$id,data_p='$data',tipo='$tipo',motivo='$motivo',
    valor='$valor' WHERE id=$id");

    $result=mysqli_query($conexao,$sql);

    if($result){
  
        header('location:relatorio_pagamento.php');
    }else{

        die(mysqli_erro($conexao));

    }
                                                                                                               
}
   
?>    

<?php
//Aparte de cima da página.
include_once('layout/html_header.php');
include_once('layout/nav.php');
?>

<!-- Formulário edite  -->

<div class="container margin-1 mb-5">

<h3 class=" margin-1 mb-4 display-6 text-muted">Editar pagamento <i class="fa fa-edit"></i></h3>


<form action="" method="post">

<div class="row">
    <div class="col-sm-8">

         <div class="form-group"> 
           <label for="so">Data</label>
            <input type="date" class="form-control" required maxlength="10" id="so" name="data" value="<?php echo $data ;?>">
        </div>

            <div class="form-group">
            <label for="valor-entrada">Tipo de pagamentos</label>
            <input type="text"  class="form-control" id="valor-entrada" maxlength="10" list="dados1" required name="tipo" placeholder="Digite o tipo de pagamento efectuar" value="<?php echo $tipo;?>">
        </div>
           
           <datalist id="dados1">

                <option value="Pagamento das viaturas"></option>
                <option value="Pagamento de garantias"></option>
                <option value="Pagamento de licenças"></option>
                <option value="Pagamento da viaturas"></option>
                <option value="Pagamento de seguros"></option> 
                <option value="Taxa de circulação"></option>

            </datalist>

            <div class="form-group">
            <label for="valor-entrada">Motivo</label>
            <input type="text" class="form-control" id="valor-entrada" maxlength="50"  name="motivo" placeholder="Digite o motivo de pagamento" value="<?php echo $motivo ;?>">
           </div>

        <div class="form-group">
            <label for="valor-aquisicao">Valor</label>
            <input type="number" class="form-control"  maxlength="8" required id="valor-aquisicao" name="valor" placeholder="Digite o valor à pagar" value="<?php echo $valor ;?>">
        </div>


        </div>
     </div> 
    </div>


<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><a href="relatorio_pagamento.php" class="text-light" style="text-decoration: none;"> Fechar</a></button>
<button type="submit" name="submit" class="btn btn-primary">Salvar</button>

</div>
</form>

</div><!-- fim do container -->

 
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