
  <!-- Modal -->
  <div class="modal fade" id="doc" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-xl modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Documentos que o condutor deve ser portador</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

            <div class="page-header">
            <h3>Registar apenas data de caducidade</h3>
            </div>

          <form action="doc_precess.php" method="post">

            <div class="row">
                <div class="col-sm-8">

                
                    <div class="form-group">
                        <label for="nome">Bilhete de identidade ou passaporte</label>
                        <input type="date" required class="form-control" maxlength="20"  id="nome" name="bi" placeholder="Digite a  data de Bilhete de identidade ou passaporte">
                        
                    </div>


                    <div class="form-group">
                        <label for="Email">Livrete</label>
                        <input type="date" class="form-control" required maxlength="20"  id="Email" name="livrete" placeholder=" Digite a  data de Livrete">
                    </div>


                    <div class="form-group">
                        <label for="Email">Carta de condução ou licença de condução</label>
                        <input type="date" class="form-control" required maxlength="20"  id="Email" name="carta" placeholder="Digite a  data de Carta de condução ou licença de condução">
                    </div>

                    
                    <div class="form-group">
                        <label for="date">Certificado de seguro</label>
                        <input type="date" class="form-control" required maxlength="20"  id="Email" name="seguro" placeholder="Digite a data de Certificado de seguro">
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
