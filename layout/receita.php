
  <!-- Modal -->
  <div class="modal fade" id="receita" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-md modal-xl  modal-lg ">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Todos tipos de receitas</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

            <div class="page-header">
              Ponha todos tipos de ganhos, diário,mensal e anual.
            </div>

          <form action="receita_process.php" method="post">

            <div class="row">
                <div class="col-sm-8">


                     <div class="form-group"> 
                       <label for="so">A data da receita actual</label>
                        <input type="date" class="form-control" required maxlength="10" id="so" name="data">
                    </div>

                        <div class="form-group">
                        <label for="valor-entrada">Tipo de receita</label>
                        <input type="text" list="dados2" class="form-control" id="valor-entrada" maxlength="10" required name="tipo" placeholder="Digite a sua matricula">
                       </div>

                       <datalist id="dados2">

                          <option value="Táxi"></option>
                          <option value="Venda"></option>
                          <option value="Crédito"></option>
                          <option value="Business"></option>
                          </datalist>

                          <div class="form-group">
                            <fieldset><legend class="form-label">Descrição</legend>

                            <textarea class="form-control" name="descricao" id="" cols="30" rows="3" maxlength="50" required></textarea>

                            </fieldset>
                           </div>

                        <div class="form-group">
                            <label for="valor-aquisicao">Valor da receita actual </label>
                            <input type="number" class="form-control"  maxlength="50" required id="valor-aquisicao" name="valor" placeholder="Digite o valor da receita actual">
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