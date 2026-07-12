<div style="margin-top: 100px;"></div>

<?php
session_start();

if(!isset($_SESSION['id_usuario'])){
    header('location:login.index');
}
 $id_usuario=$_SESSION['id_usuario'];

include('conexao.php');

if($_SERVER['REQUEST_METHOD']=='POST'){

$senha_antigo=md5($_POST['s_ant']);
$senha_recente=md5($_POST['s_rece']);
$senha_conf=md5($_POST['s_conf']);

if(empty($senha_antigo)|| empty($senha_recente)|| empty($senha_conf)){
    $_SESSION['erro']=true;
    header('location:conf_senha.php');
   return;
}

if($senha_recente!=$senha_conf){
     $_SESSION['igual']=true;
    header('location:conf_senha.php');
    exit();
}

$sql="select senha from cadastro where id='$id_usuario'";
$resultant=mysqli_query($conexao,$sql);
$dados=mysqli_fetch_assoc($resultant);

if($dados['senha']==$senha_antigo){
 
$sql=("UPDATE cadastro set senha='$senha_recente' WHERE id='$id_usuario'");
$resultant=mysqli_query($conexao,$sql);
if($resultant){

    $_SESSION['sucesso']=true;
    header('location:conf_senha.php');
    exit();
}else{
    header('location:conf_senha.php');
    exit();
}

}else{
    $_SESSION['erro_1']=true;
    header('location:conf_senha.php');
    exit();
    die(mysqli_erro($conexao));
    
    }
    mysqli_close($conexao);
}

  
?>
<?php

include_once('layout/html_header.php');
include('layout/nav.php');
?>


<div class="container">
<h3 class="text-center margin-1 mb-4 display-6 text-muted">Alteração de senha <i class="fa fa-edit"></i></h3>
<div class="offset-sm-3 col-sm-6 text mb-5">

<form action="conf_senha.php" method="post">

        <div  class="group-from">  
        Senha antiga<input type="password" name="s_ant" maxlength="8" id="senha" pattern=".{4,8}" title="Senha inválida" class="form-control">
        Senha recente<input type="password" name="s_rece" maxlength="8" id="senha" pattern=".{4,8}" title="Senha inválida"  class="form-control">
        Confirmar senha<input type="password" name="s_conf" maxlength="8" id="senha" pattern=".{4,8}" title="Senha inválida" class="form-control">
        </div>
<?php if(isset($_SESSION['erro'])):?>

<div class="alert alert-danger mt-3 mb-3 ">Preenche os dados correctamente!</div>

<?php  unset( $_SESSION['erro']);
 endif;?>


<?php if(isset($_SESSION['igual'])):?>

<div class="alert alert-warning mt-3 mb-3 ">A sua senha não corresponde!</div>

<?php  unset( $_SESSION['igual']);
 endif; ?>

<?php if(isset($_SESSION['sucesso'])):?>

<div class="alert alert-success mt-3 mb-3 ">A sua senha foi alterada com sucesso!</div>

<?php  unset( $_SESSION['sucesso']);
 endif; ?>


<?php if(isset($_SESSION['erro_1'])):?>

<div class="alert alert-danger mt-3 mb-3 ">Encontramos erros na digitação dos dados!</div>

<?php  unset( $_SESSION['erro_1']);
 endif; ?>
        <button class="btn btn-primary mt-3">Alterar</span></button>
</form>

</div>
</div>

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
