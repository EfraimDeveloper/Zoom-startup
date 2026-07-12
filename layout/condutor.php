
  <!-- Modal -->
  <div class="modal fade" id="condutor" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-md modal-xl  modal-lg ">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Condutor</h5>
          <button type="button"class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">  

            <div class="page-header">
            <!-- Compra e pagamento de viatura -->
            </div>

          <form action="condutor_precess.php" method="post" id="insert_form">

            <div class="row">
                <div class="col-sm-8">

                     <div class="form-group">
                        <label for="text">Nome completo</label>
                        <input type="text" class="form-control" id="Email" name="nome" id="nome" max-legth="50" placeholder="Digite o seu  noome completo">
                     </div>

                     <div class="form-group"> 
                       <label for="so">Moradia</label>
                        <input type="text" class="form-control" maxlength="20"  id="so" name="morada" id="morada" placeholder="Digite a sua moradia">
                     </div>

                    <div class="form-group">
                        <label for="valor-aquisicao">Código postal</label>
                        <input type="number" class="form-control"  maxlength="50" id="codigo" name="codigo_po" placeholder="Digite o seu Código postal">
                    </div>

                    <div class="form-group">
                        <label for="valor-entrada">Telefone</label>
                        <input type="number" class="form-control" id="tel" maxlength="15"  name="telefone" placeholder="Digite o seu número de telefone">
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



  <script>
		
				$('#insert_form').on('submit', function(event){
					event.preventDefault();
					if($('#nome').val() == ""){
						//Alerta de campo nome vazio
						$("#msg-error").html('<div class="alert alert-danger" role="alert">Necessário prencher o campo nome!</div>');
					}else if($('#moradia').val() == ""){
						//Alerta de campo email vazio
						$("#msg-error").html('<div class="alert alert-danger" role="alert">Necessário prencher o campo e-mail!</div>');						
					}else{
						//Receber os dados do formulário
						var dados = $("#insert_form").serialize();
						$.post("cadastrar.php", dados, function (retorna){
							if(retorna){
								//Alerta de cadastro realizado com sucesso
								$("#msg").html('<div class="alert alert-success" role="alert">Usuário cadastrado com sucesso!</div>');
								
								//Limpar os campo
								$('#insert_form')[0].reset();
								
								//Fechar a janela modal cadastrar
								$('#addUsuarioModal').modal('hide');
								
								//Limpar mensagem de erro
								$("#msg-error").html('');	
								
								listar_usuario(1, 50);
							}else{
								
							}
							
						});
					}
				});
			
		</script>