
<div class="container-fluid">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand animate__animated animate__bounceIn animate__delay-2s	animate__slower 3ss  animate__infinite " href="index.php?p=inicio">ZOOM</a>
              
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="index.php?p=inicio"><i class="fa fa-home">&nbsp;Início</i></a>
          </li>

        
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-cab" aria-hidden="true"> Viatura</i>
         
            </a>
              <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
             <li><a class="dropdown-item disabled"   data-bs-toggle="modal" data-bs-target="#frota" href="">Frotas</a></li>
              <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#exampleModal" href="">viaturas</a></li>
              <li><a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#compra" href="">Compra</a></li>
              <li><a class="dropdown-item" href="" data-bs-toggle="modal" data-bs-target="#condutor">Condutor</a></li>

              <li><a class="dropdown-item" href="#scrollspyHeading1">Companhias de seguros</a></li>
    
      
              <!-- <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="#">Assistência Técnica </a></li> -->
            </ul>
          </li>


          <!-- <li class="nav-item">
            <a class="nav-link" href="#">Relatório</a>
          </li> -->

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-sticky-note" aria-hidden="true"> Relatório</i> 
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="relatorio_veiculo.php">Relatório do Veículo </a></li>
              <li><a class="dropdown-item disabled" href="relatorio_doc.php">Relatório da documentação</a></li>
              <li><a class="dropdown-item" href="relatorio_compra.php">Relatório de compra</a></li>
              
              <li><a class="dropdown-item" href="relatorio_estacionamento.php" >Relatório estacionamento</a></li>
              <li><a class="dropdown-item" href="relatorio_financiamento.php">Relatório financiamento</a></li>
              <li><a class="dropdown-item" href="relatorio_multa.php">Relatório de  multa</a></li>
              <li><a class="dropdown-item" href="relatorio_pagamento.php">Relatório pagamentos</a></li>
              <li><a class="dropdown-item" href="relatorio_reembolso.php">Relatório reembolsos</a></li>
              <li><a class="dropdown-item" href="relatorio_condutor.php">Relatório do condutor</a></li>
              <li><a class="dropdown-item" href="relatorio_receitas.php">Relatórios das receitas</a></li>
      

                <!-- <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="#">Assistência Técnica </a></li> -->
            </ul>
          </li>


          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-map-marker" aria-hidden="true"> Mapas</i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="index.php?p=meu">Meus Locais </a></li>
              <li><a class="dropdown-item" href="index.php?p=p_comb">Posto de combustível</a></li>
              <li><a class="dropdown-item" href="index.php?p=p_est">Ponto de estacionamento</a></li>
              <li><a class="dropdown-item" href="index.php?p=hotel">Hotéis</a></li>
              <li><a class="dropdown-item" href="index.php?p=rest">Restaurantes</a></li>
              <li><a class="dropdown-item" href="index.php?p=atracao">Atrações</a></li>
              <li><a class="dropdown-item" href="index.php?p=museu">Museus</a></li>
              <li><a class="dropdown-item" href="index.php?p=transp_p">Transporte públicos</a></li>
              <li><a class="dropdown-item" href="index.php?p=farma">Farmácias</a></li>
              <li><a class="dropdown-item" href="index.php?p=banco">Multibancos</a></li>
              <li><a class="dropdown-item" href="index.php?p=hospital">Hospitais</a></li>
             

              <!-- <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="#">Assistência Técnica </a></li> -->
            </ul>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-cart-plus" aria-hidden="true"> </i> Tipos de serviços
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                
            <li><a class="dropdown-item"   href="#" onclick="alerta();">Ar condicionado</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">Bateria</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">Bomba de combustível</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">Buzina</a></li>

              <li><a class="dropdown-item" href="#" onclick="alerta();">Carroçaria/chassis</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">Cintos de segurança</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">Correias</a></li>
              <li><a class="dropdown-item" href="#">Escovas do limpa para brisas</a></li>

              <li><a class="dropdown-item" href="#" onclick="alerta();">Filtro ar</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">filtro do habitáculo</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">filtro de combustível</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">filtro de oléo</a></li>

              <li><a class="dropdown-item" href="#" onclick="alerta();">Inspeção técnica obrigatória</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">Luzes</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">Maxilas dos travões</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">Mão de obra</a></li>
              

              <li><a class="dropdown-item" href="#" onclick="alerta();">pastilhas dos travoões</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">Pneus</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">Pneus-Alinhamento/Calibragem</a></li>

              <li><a class="dropdown-item" href="#" onclick="alerta();">Pneus-Troca</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">Radiador</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">Pressão de dos pneus</a></li>
              <li><a class="dropdown-item" href="#">Reparação do motor</a></li>

              <li><a class="dropdown-item" href="#" onclick="alerta();">Revisão</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">Sistema de embraiagem</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">sistema de aquecimento</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">Sistema de arrefecimento</a></li>

              <li><a class="dropdown-item" href="#" onclick="alerta();">Sistema de direção</a></li>
              <li><a class="dropdown-item" href="#" onclick="alerta();">sitema de escape</a></li>
      

              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="#">Apoio cliente</a></li>
            </ul>
          </li>




          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-money" aria-hidden="true"> Tipos de despesa</i> 
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#estacionamento_2">Estacionamento</a></li>
              <li><a class="dropdown-item" href="#"  href="#"data-bs-toggle="modal" data-bs-target="#financiamento">Financiamento</a></li>
              <li><a class="dropdown-item" href="#"data-bs-toggle="modal" data-bs-target="#multa">Multa</a></li>
              <li><a class="dropdown-item" href="#" href="#"data-bs-toggle="modal" data-bs-target="#pagamento">Pagamentos</a></li>
              <li><a class="dropdown-item" href="#" href="#"data-bs-toggle="modal" data-bs-target="#reembolso">Reembolsos</a></li>
              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#pagamento">Seguro</a></li>
              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#pagamento"> Taxas de circulção</a></li>
      

            </ul>
          </li>
          <!-- <li class="nav-item">
            <a class="nav-link disabled">Disabled</a>
          </li> -->

      
          <!-- <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-dollar" aria-hidden="true">  Tipos de receitas</i>
            </a>
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#estacionamento_2">Estacionamento</a></li>
              <li><a class="dropdown-item" href="#"  href="#"data-bs-toggle="modal" data-bs-target="#financiamento">Financiamento</a></li>
              <li><a class="dropdown-item" href="#"data-bs-toggle="modal" data-bs-target="#multa">Multa</a></li>
              <li><a class="dropdown-item" href="#" href="#"data-bs-toggle="modal" data-bs-target="#pagamento">Pagamentos</a></li>
              <li><a class="dropdown-item" href="#" href="#"data-bs-toggle="modal" data-bs-target="#reembolso">Reembolsos</a></li>
              <li><a class="dropdown-item" href="#">Seguro</a></li>
              <li><a class="dropdown-item" href="#">Taxas de circulção</a></li>
      

            </ul>
          </li> -->

           <li class="nav-item">

            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#receita">
            <i class="fa fa-dollar" aria-hidden="true">&nbsp;Receitas</i>
             </a>
          </li>


          <li class="nav-item">
          <a class="nav-link" href="index.php?p=grafico">
          <i class="fa fa-bar-chart" aria-hidden="true">&nbsp;Gráficos</i>
          </a>
          </li>

          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-gear" aria-hidden="true"> Configuração</i> 
            </a>
            
            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
              <li><a class="dropdown-item" href="sair.php"><i class=" fa fa-close"></i> Terminar sessão...</a></li>
              <li><a class="dropdown-item" href="chat.php"><i class="fa fa-bullseye" aria-hidden="true"></i> Chat online</a></li>
              <li><a class="dropdown-item" href="index.php?p=meu"><i class="fa fa-map-marker" aria-hidden="true"></i> Meus locois</a></li>
              <li><a class="dropdown-item" href="index.php?p=ver"><i class="fa fa-mobile" aria-hidden="true"></i> Versão</a></li>
               
              <li><a class="dropdown-item" href="email.php"><i class="fa fa-envelope-open" aria-hidden="true"></i> Email</a></li>
              <li><a class="dropdown-item" href="relatorio_doc.php"><i class="fa fa-bell-o" aria-hidden="true"></i> Configurar lembrete </a></li>
              <li><a class="dropdown-item " href="relogio.php"><i class="fa fa-clock-o" aria-hidden="true"></i> Alerta</a></li>
              <li><a class="dropdown-item" href="conf_senha.php"><i class="fa fa-key" aria-hidden="true"></i> configuracões de Senha</a></li>
              <li><a class="dropdown-item disabled" href=""><i class="fa fa-lock" aria-hidden="true"></i> Bloquear a sua conta</a></li>
              <li><a class="dropdown-item" href="index.php?p=apoio"><i class="fa fa-phone" aria-hidden="true"></i> Apoio cliente </a></li>

            </ul>
          </li>
    
        </ul>
        <form class="d-flex">

                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item ">
                      <a class="nav-link disabled" href="#" aria-expanded="false" >
                      <i class="fa fa-user" aria-hidden="true">&nbsp;<?php echo $_SESSION['email'];?></i> 
                      </a>
                  </li>
                     
            </ul>
           
        </form> 

      </div>
    </div>
  </nav>

</div>