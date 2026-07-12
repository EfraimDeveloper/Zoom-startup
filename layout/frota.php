<?php
//  session_start();
?>

  <!-- Modal -->
  <div class="modal fade" id="frota" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-xl modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Frotas</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

            <div class="page-header">
                <!-- <h3>Dados pessoais</h3> -->
            </div>

          <form action="frota_precess.php" method="post">

            <div class="row">
                <div class="col-sm-8">

                    <div class="form-group">
                        <label for="nome">Descriscão</label>
                        <input type="text" class="form-control "  maxlength="50" id="nome" required name="frota" placeholder="Digite a Descriscão do veiculo">
                     </div> 
                     
                </div>

          
            

            </div>
          
          
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
          <button type="submit" class="btn btn-primary">Salvar</button>

               
                           
                         
                          

        </div>
        </form>


      </div>
    </div>
  </div>

 
