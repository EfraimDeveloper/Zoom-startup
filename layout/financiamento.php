
  <!-- Modal -->
  <div class="modal fade" id="financiamento" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-md modal-xl  modal-lg ">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Financiamento</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

            <div class="page-header">
              <!-- Multa feita pelo -->
            </div>

          <form action="financiamento_precess.php" method="post">

            <div class="row">
                <div class="col-sm-8">



                     <div class="form-group"> 
                       <label for="so">Data</label>
                        <input type="date" class="form-control" required maxlength="10" id="so" name="data">
                    </div>

                        <div class="form-group">
                        <label for="valor-entrada">Tipo de financiamento</label>
                        <input type="text" class="form-control" id="valor-entrada" maxlength="30" required name="tipo" placeholder="Digite o tipo de financiamento">
                       </div>

                        <div class="form-group">
                        <label for="valor-entrada">Motivo</label>
                        <input type="text" class="form-control" id="valor-entrada" maxlength="50"  name="motivo" placeholder="Digite o motivo de financiamento">
                       </div>

                    <div class="form-group">
                        <label for="valor-aquisicao">Valor</label>
                        <input type="number" class="form-control"  maxlength="50" required id="valor-aquisicao" name="valor" placeholder="Digite o valor a efectuar">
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