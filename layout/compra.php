
  <!-- Modal -->
  <div class="modal fade" id="compra" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-md modal-xl  modal-lg ">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Compra</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

            <div class="page-header">
            Compra e pagamento de viatura
            </div>

          <form action="compra_precess.php" method="post">

            <div class="row">
                <div class="col-sm-8">


                     <div class="form-group">
                        <label for="text">Data de compra</label>
                        <input type="date" class="form-control" required id="Email" name="d_compra" placeholder="2022">
                    </div>


                     <div class="form-group"> 
                       <label for="so">kms de compra</label>
                        <input type="number" class="form-control" maxlength="20" id="so" name="kms_compra" placeholder="Digite o seu tipo de veiculo">
                    </div>

                    
                    <label for="so">Estado de compra</label>
                    <select class="form-select" id="so" name="estado_camp"> 

                        <option value="Novo">Novo</option>
                        <option value="Usado">Usado</option>
                    </select>


                    <div class="form-group">
                        <label for="valor-aquisicao">Valor da aquisição</label>
                        <input type="text" class="form-control"  maxlength="50" required id="valor-aquisicao" name="valor_aqui" placeholder="Digite o seu modelo">
                    </div>


                    <div class="form-group">
                        <label for="valor-entrada">Valor de entrada</label>
                        <input type="text" class="form-control" id="valor-entrada" maxlength="10" required name="valor_ent" placeholder="Digite a sua matricula">
                    </div>

                  
                   
                    <label for="so">Tipo de aquisição</label>
                    <select class="form-select" id="so" name="tipo" onclick="valorcompra()"> 

                        <option value="A pronto">A pronto</option>
                        <option value="Crédito"> Crédito</option>
                        
                        <option value="1">Leasing</option>
                        <option value="2">Outro</option>

                    </select>

                
                    <div class="form-group">
                        <label for="text">Data início</label>
                        <input type="date" class="form-control" required id="Email" name="data_in" placeholder="2022" onclick="valorcompra()">
                    </div>
                    
                    
                    <div class="form-group">
                        <label for="text">Data fim</label>
                        <input type="date" class="form-control"  id="Email" name="data_fi" placeholder="2022" onclick="valorcompra()">
                    </div>
                    
                    <div class="form-group">
                        <label for="text">Valor de prestação</label>
                        <input type="text" class="form-control" maxlength="20"  id="Email" name="valor_pr" placeholder="Digite o valor da prestção" onclick="valorcompra()">
                    </div>

                    
                    <div class="form-group">
                        <label for="text">Data último pagamento</label>
                        <input type="date" class="form-control"  id="Email" name="data_ul" placeholder="2022">
                    </div>


                    <div class="form-group">
                        <label for="text">Data próximo pagamento</label>
                        <input type="date"class="form-control" required id="Email" name="data_pr">
                    </div> 
                            <br>
                        <div id="resultado"> Falta </div>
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
