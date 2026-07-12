<?php
session_start();
$id_usuario=$_SESSION['id_usuario'];
?>
<?php

include_once('layout/html_header.php');

?>

<aside style="margin-top:100px;">


            
    <div class="container text-center">
    <div class="content">

        <div class="row">
            <h1>00:00:00 PM</h1>

              <div class="col-sm-4">
                        <select class="form-control form-control-sm">
                            <option  value="Hour" selected disabled hidden> Horas </option>
                        </select>
               </div>


                <div class="col-sm-4">
                    <select class="form-control form-control-sm">
                        <option  value="Minute" selected disabled hidden> Minutos </option>
                    </select>
                </div>

                <div class="col-sm-4">
                    <select class="form-control form-control-sm">
                        <option value="AM/PM" selected disabled hidden> AM/PM </option>
                    </select>
                </div>

           
            </div>   
            
            <button class="btn btn-primary mt-5 mb-5">Ativar Alarme</button>
 
    </div>
</div>
    </aside>



    <script src="assets/js/main.js"></script>


<?php

include_once('layout/nav.php');
?>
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

