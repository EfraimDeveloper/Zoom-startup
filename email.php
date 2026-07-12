<?php
session_start();
$id_usuario=$_SESSION['id_usuario'];

include_once('layout/html_header.php');
include('layout/nav.php');
?>

        <style>
            body{
                margin-top:100px;
            }
        </style>


        <div class="container">
        
            <form action="envio_email.php" method="POST">

                    <div class="row">
                        <div class="offset-sm-3 col-sm-6">

                        <div class="from-group">
                        <label for="" class="form-label">Assunto </label>
                        <input type="text" name="Assunto" class="form-control" size="10" placeholder="Digite o assunto">
                    </div>

                        <div class="form-group">
                            <label for="" class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="Digite o seu email">
                        </div>

                            <div class="form-group">
                                <label for="" class="form-label">Mensagem</label>
                                <textarea name="msg" id="" cols="30" rows="10" class="form-control"  placeholder="Digite o que se pretende dizer..."  ></textarea>
                            </div>
                    
                    <input type="submit" name="enviar " class="btn btn-outline-primary mt-3 mb-3">
                        </div>
                    </div>
            </form>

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
