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


$sql="select*from receita WHERE id=$id";
$result=mysqli_query($conexao,$sql);
$row=mysqli_fetch_assoc($result);

//vericar se o id indicado existe
if(count($row)==0){
    header('Location:index.php');
    die();
}

$id=$row['id'];
$data=$row['data_g'];
$tipo=$row['tipo'];
$descricao=$row['descricao'];
$valor=$row['valor'];


if(isset($_POST['submit'])){

    $data=$_POST['data'];
    $tipo=$_POST['tipo'];
    $descricao=$_POST['descricao'];
    $valor=$_POST['valor'];

    $sql=("UPDATE reembolso SET id=$id,data_g='$data',tipo='$tipo',descricao='$descricao',
    valor='$valor' WHERE id=$id");

    $result=mysqli_query($conexao,$sql);

    if($result){
  
        header('location:relatorio_receitas.php');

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

<h3 class=" margin-1 mb-4 display-6 text-muted">Editar receita <i class="fa fa-edit"></i></h3>
<form action="receita_process.php" method="post">

<div class="row">
    <div class="col-sm-8">


         <div class="form-group"> 
           <label for="so">A data da receita actual</label>
            <input type="date" class="form-control" required maxlength="10" id="so" name="data" value="<?php echo $data;?>">
        </div>

            <div class="form-group">
            <label for="valor-entrada">Tipo de receita</label>
            <input type="text" list="dados2" class="form-control" id="valor-entrada" maxlength="10" required name="tipo" placeholder="Digite a sua matricula" value="<?php echo $tipo;?>">
           </div>

           <datalist id="dados2">

              <option value="Táxi"></option>
              <option value="Venda"></option>
              <option value="Crédito"></option>
              <option value="Business"></option>
              </datalist>

              <div class="form-group">
                <fieldset><legend class="form-label">Descrição</legend>

                <textarea class="form-control" name="descricao" id="" cols="30" rows="3" maxlength="50" required><?php echo $descricao;?></textarea>

                </fieldset>
               </div>

            <div class="form-group">
                <label for="valor-aquisicao">Valor da receita actual </label>
                <input type="number" class="form-control"  maxlength="50" required id="valor-aquisicao" name="valor" placeholder="Digite o valor da receita actual" value="<?php echo $valor;?>">
            </div>
  

        
        </div>
     </div> 
    </div>


<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><a href="relatorio_receita.php" class="text-light" style="text-decoration: none;"> Fechar</a></button>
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