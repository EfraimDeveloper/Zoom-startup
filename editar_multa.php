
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


$sql="select*from multa WHERE id=$id";
$result=mysqli_query($conexao,$sql);
$row=mysqli_fetch_assoc($result);

//vericar se o id indicado existe
if(count($row)==0){
    header('Location:index.php');
    die();
}


$id=$row['id'];
$data=$row['data_m'];
$matricula=$row['matricula'];
$causa=$row['acausa'];
$valor=$row['valor'];

if(isset($_POST['submit'])){

    $data=$_POST['data'];
    $matricula=$_POST['matricula'];
    $causa=$_POST['causa'];
    $valor=$_POST['valor'];

    $sql=("UPDATE multa SET id=$id,data_m='$data',matricula='$matricula',acausa='$causa',
     valor='$valor' WHERE id=$id");

    $result=mysqli_query($conexao,$sql);

    if($result){
  
        header('location:relatorio_multa.php');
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

<h3 class=" margin-1 mb-4 display-6 text-muted ">Editar multa <i class="fa fa-edit"></i></h3>

                
          <form action="" method="post">

<div class="row">
    <div class="col-sm-8">


         <div class="form-group"> 
           <label for="so">A data da multa</label>
            <input type="date" class="form-control" required maxlength="10" id="so" name="data" value="<?php echo $data;?>">
        </div>

            <div class="form-group">
            <label for="valor-entrada">Matricula</label>
            <input type="text" class="form-control" id="valor-entrada" maxlength="10" required name="matricula" placeholder="Digite a sua matricula" value="<?php echo $matricula;?>">
           </div>

            <div class="form-group">
            <label for="valor-entrada">Acausa da multa</label>
            <input type="text" class="form-control" id="valor-entrada" maxlength="50"  name="causa" placeholder="Digite acausa da multa" value="<?php echo $causa;?>">
           </div>

        <div class="form-group">
            <label for="valor-aquisicao">Valor à pagar</label>
            <input type="number" class="form-control"  maxlength="50" required id="valor-aquisicao" name="valor" placeholder="Digite o valor à pagar para o estacionamento" value="<?php echo $valor;?>">
        </div>

        
        </div>
     </div> 
    </div>


<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><a href="relatorio_multa.php" class="text-light" style="text-decoration: none;"> Fechar</a></button>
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