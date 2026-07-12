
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


$sql="select*from condutor WHERE id=$id";
$result=mysqli_query($conexao,$sql);
$row=mysqli_fetch_assoc($result);

//vericar se o id indicado existe
if(count($row)==0){
    header('Location:index.php');
    die();
}


$nome=$row['nome'];
$morada=$row['morada'];
$codigo=$row['codigo'];
$telefone=$row['telefone'];

if(isset($_POST['submit'])){

    $nome=$_POST['nome'];
    $morada=$_POST['morada'];
    $codigo_po=$_POST['codigo_po'];
    $telefone=$_POST['telefone'];

    $sql=("UPDATE condutor SET id=$id,nome='$nome',morada='$morada',codigo='$codigo_po'WHERE id=$id");

    $result=mysqli_query($conexao,$sql);

    if($result){
  
        header('location:relatorio_condutor.php');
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

<div class="container margin-1">

<h3 class=" margin-1 mb-4 display-6 text-muted">Editar condutor <i class="fa fa-edit"></i></h3>
          
<form action="" method="post">

<div class="row">
    <div class="col-sm-8">


         <div class="form-group">
            <label for="text">Nome completo</label>
            <input type="text" class="form-control" required id="Email" name="nome" max-legth="50" placeholder="Digite o seu  noome completo" value="<?php echo $nome;?>">
        </div>


         <div class="form-group"> 
           <label for="so">Moradia</label>
            <input type="text" class="form-control" maxlength="20" required id="so" name="morada" placeholder="Digite a sua moradia" value="<?php echo $morada;?>">
        </div>

        <div class="form-group">
            <label for="valor-aquisicao">Código postal</label>
            <input type="number" class="form-control"  maxlength="50" required id="" name="codigo_po" placeholder="Digite o seu Código postal"value="<?php echo $codigo; ?>">
        </div>


        <div class="form-group">
            <label for="valor-entrada">Telefone</label>
      <input type="number" class="form-control" id="" maxlength="15" required name="telefone" placeholder="Digite o seu número de telefone" value="<?php echo $telefone;?>">
     

        </div>
 
            
    </div>

</div>


</div>
<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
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