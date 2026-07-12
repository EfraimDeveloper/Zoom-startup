  <!-- Modal -->
  <div class="modal fade" id="estacionamento_2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-md modal-xl  modal-lg ">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Estacionamento</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

            <div class="page-header">
               Estacionamento de viatura
            </div>

          <form action="estacionamento_precess.php" method="post">

            <div class="row">
                <div class="col-sm-8">

                     <div class="form-group"> 
                       <label for="so">Número da posicão do veiculo</label>
                        <input type="text" class="form-control" maxlength="10" id="so" name="posicao" placeholder="Digite a posição do seu veiculo no estacionamento">
                    </div>

                        <div class="form-group">
                        <label for="valor-entrada">Matricula</label>
                        <input type="text" class="form-control" id="valor-entrada" maxlength="10" required name="matricula" placeholder="Digite a sua matricula">
                       </div>

                       <div class="form-group"> 
                       <label for="so">Data</label>
                        <input type="date" class="form-control" required maxlength="10" id="so" name="data">
                      </div>

                        <div class="form-group">
                        <label for="valor-entrada">Tempo</label>
                        <input type="time" class="form-control" id="valor-entrada" maxlength="5"  name="tempo" placeholder="Digite o tempo que veículo ficou no estacionamento">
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
