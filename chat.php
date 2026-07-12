<?php
 session_start();
?>

<?php
//Aparte de cima da página.
include_once('layout/html_header.php');
include_once('layout/nav.php');
?>

    <link rel="stylesheet" href="assets/css/estilochat.css">

            <script>

            function nova(){
                setTimeout("window.location='chat.php'",10);
            }

            </script>

<section>
    <div class="container">
    <div style="margin-bottom: 100px;"></div>
      <h1 style="font-size:40px">Chat online Zoom...</h1>

                <div class="superior">
                 
                <?php

        include_once('conexao.php');

        $sql=("select*from chat");
        $result=mysqli_query($conexao,$sql);

        if($result){

        while($valor=mysqli_fetch_array($result)){

        $usuario=$valor['Usuario'];
        $msg=$valor['msg'];
        echo"<br>$usuario:  $msg";
        }
          
        }
            ?>
                </div>

                <div class="campo">

                <form action="envia.php" method="post">

                <div class="form-group">
                    <input type="text" class="form-control form-control-sm mt-3 mb-3" name="usuario" value="<?php echo $_SESSION['email'];?>" placeholder="usuario" >
                </div>

                <div class="form-group">
                    <textarea  class="form-control" cols="30" rows="5"  name="msg" placeholder="Mensagem"></textarea>
                </div>
          
               <button type="submit" onclick="nova();" style="width: 150px;" class="btn btn-outline-primary btn btn-md mb-3 mt-3">Enviar <i class="fa fa-send"></i></button>
                <a href="chat.php" style="width: 150px;" class="btn btn-outline-primary btn-md" ><span class="fa fa-refresh"></span> Actualizar</a>
                </form>
                </div>

                <div style="margin-top: 300px;"></div>
    </section>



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




