<?php
session_start();

$erro_nome=isset($_GET['erro_nome'])?   $_GET['erro_nome']:0;
$erro_email=isset($_GET['erro_email'])? $_GET['erro_email']:0;

$erro=isset($_GET['erro'])? $_GET['erro']:0;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoom</title>

    <link rel="stylesheet" href="assets/bootstrap-5.1.3/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/animação/animate.css">
    <link rel="stylesheet" href="assets/css/login.css">
    <script src="assets/js/validar.js"></script>
    <script src="assets/jquery/jquery2.js"></script>

        
    <link rel="shortcut icon" href="assets/imagem/car.jpg" type="image/x-icon">

    <script>
      $(document).ready(function(){

        $('#btn-entrar').click(function(){

          var campo_fazio=false;

          if($('#email_entrda').val()==''){

          $('#email_entrda').css({'border-color':'#A94442'});

           campo_fazio=true;

          }else{

            $('#email_entrda').css({'border-color':'#ccc'});
          }

          if($('#senha_entrda').val()==''){

          $('#senha_entrda').css({'border-color':'#A94442'});
           campo_fazio=true;

          }else{

            $('#senha_entrada').css({'border-color':'#ccc'});
          }

          if(campo_fazio)return false;
          
        });
        



      });
    </script>


</head>

<body>
    <div class="container-fluid ">
      
    <div class="row">

       <div class="col-sm-8">
       <h3 class="branco">Criar conta</h3>

             <form method="post" action="cadastro.php" name="meu_form" onsubmit="return validar()">

                      <div class="form-group">
                      <label for="nome" class="branco">Nome</label>
                      <input type="text"class="form-control" name="nome" id="nome" maxlength="50" required  placeholder="Digite o seu nome">

                      <?php if($erro_nome){
                       echo('<p class="alert alert-danger mt-3"> Usuário já existe, cria um outro o usuário.</p>');
                      } ?>

                      </div>

                      <div class="form-group">
                      <label for="email" class="branco">Email</label>
                      <input type="email"class="form-control" name="email" maxlength="50" id="email" required placeholder="Digite o seu email">

                      <?php if($erro_email){
                       echo('<p class="alert alert-danger mt-3">Este Email  já  foi usado para criar conta.</p>');
                      } ?>
                      </div>


                      <div class="form-group">
                      <label for="senha" class="branco">Senha</label>
                      <input type="password"class="form-control" name="senha" maxlength="8" id="senha" pattern=".{4,8}" title="Senha inválida" required placeholder="Digite o sua senha">
                      </div>


                      <div class="form-group">
                      <label for="senha" class="branco" class="control-label">Confirmar a senha </label>
                      <input type="password"class="form-control" name="senha_conf" maxlength="8" id="senha" pattern=".{4,8}" title="Senha inválida" required placeholder="Digite o sua senha">
                      </div>


                          
                      <div class="form-group">

                        <label for="data1" class="branco">Data de nascimento</label>
                        <input type="date" class="form-control" required id="data1" name="data">
                        
                       </div> 

                      <div class="checkbox">
                        <label class="branco">
                          <input type="checkbox" name="aceito" required> Aceito os termos de serviço.
                        </label>
                      </div>

                      <div class="radio">

                        <legend class="branco">Personalizar</legend>
                        <label for="sx" class="branco control-check-label">
                            <input type="radio"  name="sexo" id="sx" class="form-check-input" value="M" requrired> particular
                        </label>

                        <!-- <label for="sx1" class="branco">
                            <input type="radio" name="sexo" id="sx1" value="F" required>Femenino
                        </label> -->
                        <br>
                        <label for="sx2" class="branco control-check-label ">
                            <input type="radio" name="sexo" id="sx2" class="form-check-input" value="E" required> Empresa
                        </label>

                        </div>

                        <?php
                          if(isset( $_SESSION['verdade'])):
                        ?>

                          <div class="alert alert-success">A zoom deseja-lhe uma boa sorte! A sua conta foi criada com sucesso.</div>
                    
                          <?php
                          endif;
                          unset( $_SESSION['verdade']);
                          ?>

                        <?php
                          if(isset($_SESSION['erro_2'])):
                        ?>

                          <div class="alert alert-danger">Erro ao informar a senha por favor! Verifique a sua senha.</div>
                    
                          <?php
                          endif;
                          unset($_SESSION['erro_2']);
                          ?>

                      <button type="submit" class=" btn btn-primary mt-3 mb-3 btn-custo">Registar-te</button>
              </form> 
      
       </div>

        <div class="col-sm-4 mt-4">
          <h3 class="branco">Iniciar sessão</h3>

          <form method="post" action="process.php">

          <div class="form-group">
          <input type="email" name="email" id="email_entrda"  class="form-control" maxlength="50" required  placeholder="Digite o seu email">
          </div>

          <br>

          <div class="form-group">
          <input type="password"   id="senha_entrda" name="senha" pattern=".{4,8}" title="Senha inválida" maxlength="8" required class="form-control" placeholder="Digite o sua senha">
          </div>

          <?php 
        //   if($erro==1){
        //     echo('<p class="alert alert-danger mt-3">Preenche os campos obrigatório.</p>');
        //  }
         ?> 



          <?php
        
          if(isset($_SESSION['erro'])):
          ?>
          <p style="color:red;"></p>
          <div class="alert alert-danger">Verifique Email ou senha inválidos</div>
          <?php

          endif;
          unset($_SESSION['erro']);
          ?>
                <button type="submit" id="btn-entrar" class="btn btn-primary mt-5">Entrar</button>
          </form>     

                </div>

                <h1 class="texto-zoom fonte animated infinite zoomInLeft">Zoom</h1>

                <h5>Tenha todos os registros do seu carro na palma da mão</h5>
               

              </div>

    </div>

    <script src="bootstrap/js/jquery-2.2.4.min.js"></script> 
    <script src="bootstrap/js/popup.min.js"></script> 
    <script src="bootstrap/js/bootstrap.min.js"></script>

</body>

</html>