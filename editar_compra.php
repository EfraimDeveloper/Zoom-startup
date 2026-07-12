<?php
session_start();
?>

<?php
include 'conexao.php';
//verifique se o id foi indicado.
if(isset($_GET['updateid'])==false){
    header('Location:index.php');
    die();
}

$id=filter_input(INPUT_GET,'updateid',FILTER_VALIDATE_INT);

if($id==false){
    header('Location:index.php');
    die();
}    

 $id=$_GET['updateid'];

$sql="select*from compra WHERE id=$id";
$result=mysqli_query($conexao,$sql);
$row=mysqli_fetch_assoc($result);

//vericar se o id indicado existe
if(count($row)==0){
    header('Location:index.php');
    die();
}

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

if(isset($_POST['submit'])){
   
    $d_compra=$_POST['d_compra'];
    $kms_compra=$_POST['kms_compra'];
    $estado_camp=$_POST['estado_camp'];
    $valor_aqui=$_POST['valor_aqui'];
    $valor_ent=$_POST['valor_ent'];
    $tipo=$_POST['tipo'];
    $data_in=$_POST['data_in'];
    $data_fi=$_POST['data_fi'];
    $valor_prest=$_POST['valor_pr'];
    $data_ul=$_POST['data_ul'];
    $data_pr=$_POST['data_pr'];
  
    $sql=("UPDATE compra SET id=$id,Data_comp='$d_compra',Kms_comp='$kms_compra',
    Estado_comp='$estado_camp',valor_aqui='$valor_aqui',Valor_entrada='$valor_ent',
    Tipo_aqui='$tipo',Data_in='$data_in',data_fi='$data_fi',Valor_prest='$valor_prest',
    Data_un='$data_ul',Data_pr='$data_pr'WHERE id=$id");
    $result=mysqli_query($conexao,$sql);
  
    if($result){
           
    header('location:relatorio_compra.php');
            
        exit();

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


<div class="container margin-1">
<h3 class=" margin-1 mb-4 display-6 text-muted ">Editar os dados da compra <i class="fa fa-edit"></i></h3>
<!-- Formulário edite  -->
                     
<form action="" method="post">

    <div class="row">

        <div class="col-sm-8">
                <div class="form-group">
                    <label for="text" class="control-check-buttom">Data de compra</label>
                    <input type="date" class="form-control" required id="Email" name="d_compra" placeholder="2022" value="<?php echo $d_compra; ?>">
                </div>

                <div class="form-group"> 
                <label for="so">kms de compra</label>
                    <input type="number" class="form-control" maxlength="10"  required id="so" name="kms_compra" placeholder="Digite a kilometragem" value="<?php echo $kms_compra; ?>">
                </div>

                <label for="so">Estado de compra</label>
                <select class="form-select" id="so" name="estado_camp"> 
                    <option value=" <?php echo $estado_camp;?>"><?php echo $estado_camp;?></option>
                    <option value="Novo">Novo</option>
                    <option value="Usado">Usado</option>
                </select>


                <div class="form-group">
                    <label for="valor-aquisicao">Valor da aquisição</label>
                    <input type="text" class="form-control"  maxlength="50" required id="valor-aquisicao" name="valor_aqui" placeholder="Digite o seu modelo"value="<?php echo $valor_aqui; ?>">
                </div>


                <div class="form-group">
                    <label for="valor-entrada">Valor de entrada</label>
                    <input type="text" class="form-control" id="valor-entrada" maxlength="10" required name="valor_ent" placeholder="Digite a sua matricula" value="<?php echo $valor_ent; ?>">
                </div>

      
       
                <label for="so">Tipo de aquisição</label>
                <select class="form-select" id="so" name="tipo" onclick="valorcompra()"> 

                        <option value="<?php echo $tipo; ?>"><?php echo $tipo; ?></option>

                    <option value="A pronto">A pronto</option>
                    <option value="Crédito"> Crédito</option>
                    
                    <option value="Leasing">Leasing</option>
                    <option value="Outro">Outro</option>

                </select>

    
                <div class="form-group">
                    <label for="text">Data início</label>
                    <input type="date" class="form-control" required id="Email" name="data_in" placeholder="2022" value="<?php echo $data_in; ?>">
                </div>
                
        
            <div class="form-group">
                <label for="text">Data fim</label>
                <input type="date" class="form-control" required id="Email" name="data_fi" placeholder="2022"value="<?php echo $data_fi; ?>">
            </div>
            
            <div class="form-group">
                <label for="text">Valor de prestação</label>
                <input type="text" class="form-control" maxlength="20" required id="Email" name="valor_pr" placeholder="Digite o valor da prestção"value="<?php echo $valor_prest; ?>">
            </div>

            
            <div class="form-group">
                <label for="text">Data último pagamento</label>
                <input type="date" class="form-control" required id="Email" name="data_ul" placeholder="2022"value="<?php echo $data_ul; ?>">
            </div>


                <div class="form-group">
                    <label for="text">Data próximo pagamento</label>
                    <input type="date"  class="form-control" required id="Email" name="data_pr"value="<?php echo $data_pr; ?>">
                </div> 

                <br>
            <div id="resultado"> Falta </div>
    </div>



<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><a href="relatorio_compra.php" class="text-light" style="text-decoration: none;"> Fechar</a></button>
<button type="submit" name="submit"  class="btn btn-primary">Salvar</button>
</div>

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