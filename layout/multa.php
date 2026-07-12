
  <!-- Modal -->
  <div class="modal fade" id="multa" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-md modal-xl  modal-lg ">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Multa</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

            <div class="page-header">
              <!-- Multa feita pelo -->
            </div>

          <form action="multa_precess.php" method="post">

            <div class="row">
                <div class="col-sm-8">


                     <div class="form-group"> 
                       <label for="so">A data da multa</label>
                        <input type="date" class="form-control" required maxlength="10" id="so" name="data">
                    </div>

                        <div class="form-group">
                        <label for="valor-entrada">Matricula</label>
                        <input type="text" class="form-control" id="valor-entrada" maxlength="10" required name="matricula" placeholder="Digite a sua matricula">
                       </div>

                        <div class="form-group">
                        <label for="valor-entrada">Acausa da multa</label>
                        <input type="text" class="form-control" id="valor-entrada" maxlength="50"  name="causa" placeholder="Digite acausa da multa">
                       </div>

                    <div class="form-group">
                        <label for="valor-aquisicao">Valor à pagar</label>
                        <input type="number" class="form-control"  maxlength="50" required id="valor-aquisicao" name="valor" placeholder="Digite o valor à pagar para o estacionamento">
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