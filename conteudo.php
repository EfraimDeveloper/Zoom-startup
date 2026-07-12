<div class="container-fluid">

  <section class=" text-center mt-5 formatar-texto">
  <img src="assets/imagem/car.jpg" alt="" class="img-fluid img-center" style="height: 200px;">
  </section>

 <!-- começo ****#region os conteudos do site começão aqui-->
 <aside>

 <?php if(!empty($_SESSION["erro_condu"])):?>
          <div class="h4 text-danger " id="animacao">Por favor! Este número já existe...</div>
        <?php

        endif;
          unset($_SESSION["erro_condu"]);?>
          <script>
            $('#animacao').delay(3000).fadeOut('slow');
          </script>

 </aside>
 <div class="row">
            <!--Primeira fase-->
            <div class="offset-sm-3 col-sm-6" >
              
                <div class="card"style="width=18rem;">

                      <div class="card-body">
                      <h2 class="card-title">Sobre a zoom</h2>
                      <p>
                          O zoom foi criado com o intuito de ajudar o condutor com os gastos 
                          que envolvem o uso de um veículo no dia a dia ,com a localização de
                            postos de abastecimento de combustível,manutenções,seguros e similares,
                            em deslocações locais e interprovínciais.O aplicativo tem um mapa com
                            informações de postos de abastecimento de combustível mais próximos,
                            lojas de conveniência,oficinas de reparação e manutenção automóvel,
                            pronto-socorro,indicando o endereço e o horário de funcionamento dos
                            locais.
                      </p>
                          <a href="" class="btn btn-primary btn-custom btn-veiculo mb-3" data-bs-toggle="modal" data-bs-target="#exampleModal">Veículo</a>

                                    <button class="btn btn-primary btn-custom mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#manuel" aria-expanded="false" aria-controls="manuel">
                                    Manuel de código de estrada
                                    </button>
                                  
                                   <div style="<!--min-height: 120px;-->"> 
                                    <div class="collapse collapse-horizontal" id="manuel">
                                      <div class="card card-body" style="width: 300px;">

                                          <div class="row">
                                                  <div class="col">
                                                  <h2>Manuel de código de estrada</h2>
                                                      <hr>
                                                      <p><a target="_bank" href="https://sites.google.com/site/aulasdecodigo/sistema-de-circulacao-rodoviario" class="link-nav">Sistema de circula rodoviário</a></p>
                                                      <p><a target="_bank" href="https://www.aprovadetran.com.br/circulacao-e-conduta/normas-gerais-de-circulacao-e-conduta" class="link-nav">Normas gerais de circulação </a></p>
                                                      <p><a target="_bank" href="https://www.portaldotransito.com.br/noticias/voce-sabe-como-calcular-a-distancia-segura-do-veiculo-da-frente-2/" class="link-nav" >Distância de segurança</a></p>
                                                      
                                                      <p><a target="_bank" href="https://www.invicta.pt/pdf/legislacao/SinalizacaoRodoviaria.pdf" class="link-nav">Sinalização de trânsito</a></p>
                                                      <p><a target="_bank" href="https://ecabadiasformacao.wordpress.com/tema-i/regras-gerais-de-transito/" class="link-nav">Regras gerais de trânsito </a></p>
                                                      <p><a target="_bank" href="https://doutormultas.com.br/tipos-infracoes-transito/" class="link-nav" >Conhecimento da infracção</a></p>
                                                  </div>
                                          </div>


                                      </div>
                                    </div>
                                  </div>


                      </div> 
                </div>


          </div>

 


</div>

 <!-- começo ****#region os conteudos do site começão aqui-->
 <div class="row">
            <!--Primeira fase-->
            <div class="offset-sm-3 col-sm-6 mb-5">

                  <div class="card" style="width=18rem;">
                  <div class="card-body">
                  <h2 class="card-title">Monetização</h2>

                  <p class="cart-text">          
                    Todos os prestadores de serviçio pagarão uma subscrição trimestral,semestral ou anual para terem os serviços publicitados na plataforma.
                    Os usuário premium,poderão  ser empresas ou pessoas com mais de um veículo e o aplicativo permitirá fazer uma gestão personalizada dos  veículos,gerando alertas sobre datas relacionadas a manutenção  e caducidade dos  documentos.
                    Para estes,as subscrições poderão ser apenas anuais.
                  </p>

                  <a href="" class="btn btn-primary btn-custom btn-veiculo " data-bs-toggle="modal" data-bs-target="#doc">Documentos</a>
                  </div>
                </div>
                
            

            </div>

  </div>



<!-- sessão  -->

<section class="bg-primary mb-5 p-5 ">



<div class="row"> 


<div class="col-sm-3 text-center  mt-3">
  <div class="card"> 
    <!-- Minha caixa -->
      <span class="animate__animated animate__fadeInUp animate__delay-2s	animate__slower 3s   animate__infinite ">
              <h2> Você no Controle</h2>
                    <div class="formatar-texto">
                      zoom é a ferramenta ideal para você que se preocupa com a 
                        conservação e a gestão de custos do seu veículo.
                                    
                        </div>
              </span> 

    </div>                 


</div>    

    <div class="col-sm-3 text-center mb-3 mt-3">

          <div class="card"> 
          <!-- Minha caixa -->
          <span class="animate__animated animate__fadeInUp animate__delay-2s	animate__slower 3s   animate__infinite ">
          <h4>Controle seus gastos</h4> 
          Registre todos os abastecimentos,despesas,receitas e serviços do seu veículo.
          </span>
          </div>

    </div>


        <div class="col-sm-3  mt-3 text-center ">

                <div class="card"> 
                  <!-- Minha caixa -->
                  <span class="animate__animated animate__fadeInUp animate__delay-2s	animate__slower 3s   animate__infinite ">
                  <h4>Seja avisado </h4>

                  Programe lembretes e não deixaremos você esquecer revisões,manutenções e pagamentos.

                  </span>
                  </div>
        </div>


        <div class="col-sm-3 mt-3 text-center ">
          
                <div class="card"> 
                  <!-- Minha caixa -->
                  <span class="animate__animated animate__fadeInUp animate__delay-2s	animate__slower 3s   animate__infinite ">
                <h4>Descubra</h4>
                  
                  Acompanhe o desempenho do  seu veículo através de relatórios,gráficos e linhas do tempo.    

                  </span>

                  </div>
        </div>

</div> 


</section>


<!-- começo aqui -->
<div>
<div class="accordion" id="accordionExample">
  <div class="accordion-item">
    <h2 class="accordion-header" id="headingOne">
      <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
    Pagar seguros
      </button>
    </h2>
    <div id="collapseOne" class="accordion-collapse collapse  show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
      <div class="accordion-body">
  

        <form action="seguro.php" method="POST">

          <h3 class="text-center">Preencha os dados do seu veículo</h3>
           <div class="row">

          <div class="col-lg-3 col-md-12 col-sm-12 ">
                  <div class="form-group">
                  <label for="Email" class="form-label">Matricula</label>
                  <input type="text" class="form-control" id="Email" maxlength="80" required name="matricula" placeholder="Digite a sua matricula LD 00-00-AA">
                  </div>
          </div>

                 
                          <div class="col-lg-3 col-md-12 col-sm-12 ">

                                <div class="form-group">
                                <label for="so" class="form-label">Marca</label>
                                <input type="text"  class="form-control" list="marca" id="so" name="marca" required placeholder="Digite a sua marca">
                               </div>
                
                           </div>

                            

                        <datalist id="marca" > 
                        
                        <option value="Acura"> </option>
                        <option value="Agrale"> </option>
                        <option value="Alfa Romeo"> </option>
                        <option value="Asia"> </option>
                        <option value="AM Gereral"> </option>
                        <option value="Aston Martin"> </option>
                        <option value="Adly"> </option>
                        <option value="Aprilia"> </option>    
                        <option value="Atala"> </option>
                        <option value="Amazonas"> </option>
                        <option value="Austin"> </option>
                        <option value="Apperson"> </option>
                        <option value="Apperson"> </option>
                        <option value="Ashok"> </option>

                        <option value="Bmw"></option>   
                        <option value="Buggy"> </option>
                        <option value="BRM"> </option>
                        <option value="Bugre"> </option>
                        <option value="Bugatti"> </option>
                        <option value="Bentley"> </option>
                        <option value="Buick"> </option>    
                        <option value="Baker"> </option>
                        <option value="Biddle"> </option>
                        <option value="Bajaj"> </option>
                        <option value="Bitter"> </option>
                        <option value="Borgward"> </option>
                        <option value="Briggs"> </option>
                        <option value="Belsize"> </option>
                        <option value="bertone"> </option>
                        <option value="bianchi"> </option>

                        <option value="Chevrolet"> </option>
                        <option value="Cadillac"> </option>
                        <option value="CBT"> </option>
                        <option value="Chana"> </option>
                        <option value="Changan"> </option>
                        <option value="Chery"> </option>
                        <option value="Chryler"> </option>
                        <option value="citroen"> </option>    
                        <option value="Cross Lander"> </option>
                        <option value="Chinkara"> </option>
                        <option value="Caterham"> </option>
                        <option value="Chater-Lean"> </option>

                        <option value="Daewoo"> </option>
                        <option value="Daihatsu"> </option>
                        <option value="Dodge"> </option>    
                        <option value="De tomaso"> </option>
                        <option value="Ducati"> </option>
                        <option value="Delorean"> </option>
                        <option value="DKW"> </option>
                        
                        <option value="DR motor"> </option>
                        <option value="De La Chapelle"> </option>
                        <option value="Dongfeng"> </option>
                        <option value="DRB"> </option>
                        <option value="Darway"> </option>
                        <option value="Deagon motors"> </option>

                        <option value="Effa"> </option>
                        <option value="Engesa"> </option>    
                        <option value="Envemo"> </option>
                        <option value="Eicher"> </option>
                        <option value="Esther"> </option>
                        <option value="Elfin"> </option>
                        <option value="Eagle"> </option>
                        <option value="Eterniti"> </option>
                        <option value="ERF"> </option>
                        <option value="ERF"> </option>
                        <option value="Elva"> </option>

                        <option value="Ferrari"> </option>
                        <option value="FIAT"> </option>
                        <option value="Fibravan"> </option>    
                        <option value="Ford"> </option>
                        <option value="Foton"> </option>
                        <option value="Fyber"> </option>
                        <option value="Force"> </option>
                        <option value="Ford Ka(Hatch)"></option>
                        
                        <option value="Fornasari"> </option>
                        <option value="Fisker"> </option>
                        <option value="Freightliner"> </option>
                        <option value="Faw"> </option>
                        <option value="FPV"> </option>
                        <option value="Facel"> </option>
                        <option value="Vaga"> </option>
                        <option value="Fioravanti"> </option>    

                        <option value="Geely"> </option>
                        <option value="Gm"> </option>
                        <option value="Great Wall"> </option>
                        <option value="Gurgel"> </option>
                        <option value="GMC"> </option>
                        <option value="Gorhan"> </option>
                        <option value="Gumpert"> </option>
                        <option value="Ginetta"> </option>
                        <option value="Geo"> </option>
                        <option value="GAC"> </option>
                        <option value="Giocattolo"> </option>
                        <option value="Gaz"> </option>    
                        <option value="Genesis"> </option>
                        <option value="Gillet"> </option>
                        <option value="Grinnall"> </option>


                        <option value="Hafei"> </option>
                        <option value="Honda"> </option>
                        <option value="Hyunday"> </option>
                        <option value="Harley-Davidson"> </option>
                        <option value="Husqvarn"> </option>
                        <option value="Hummer"> </option>
                        <option value="Hindustan"> </option>
                        <option value="Hongqi"> </option>
                        <option value="Holden"> </option>    
                        <option value="HSV"> </option>
                        <option value="Hino"> </option>
                        <option value="Harpe"> </option>
                        <option value="Hero Motors"> </option>
                        
                        <option value="Isuzu"> </option>
                        <option value="Iveco"> </option>
                        <option value="ICML Motors"> </option>
                        <option value="Infiniti"> </option>
                        <option value="Isdera"> </option>
                        <option value="Isotta Fraschini"> </option>
                        <option value="Irizar"> </option>
                        <option value="Innoson"> </option>    
                        <option value="Ivema"> </option>

                        <option value="Jeep"> </option>
                        <option value="Jaguar"> </option>
                        <option value="JPX"> </option>
                        <option value="Jinbei"> </option>
                        <option value="JAC"> </option>
                        <option value="James & Browne"> </option>
                        <option value="JOSSE Car"> </option>
                        <option value="Jiefang"> </option>
                        <option value="Jeep Renegade"></option>

                        <option value="Kia"> </option>
                        <option value="Kahena"> </option>
                        <option value="Kasinski"> </option>    
                        <option value="KTM"> </option>
                        <option value="Keinath"> </option>
                        <option value="Koenigsegg"> </option>
                        <option value="Kamaz"> </option>
                        
                        <option value="Kawasaki"> </option>
                        <option value="Karma"> </option>
                        <option value="Kaz"> </option>
                        <option value="Karrier"> </option>
                        <option value="Kantanka"> </option>
                        <option value="Kiira"> </option>


                        <option value="Lada"> </option>
                        <option value="Lamborghini"> </option>    
                        <option value="Lancia"> </option>
                        <option value="Land Rover"> </option>
                        <option value="Lexus"> </option>
                        <option value="Lifan"> </option>
                        <option value="Lotus"> </option>
                        <option value="Lobini"> </option>
                        <option value="Lincoln"> </option>
                        <option value="Laferrrari"> </option>
                        <option value="Ligier"> </option>
                        <option value="Lagonda"> </option>
                        <option value="Lucid"> </option>
                        <option value="Luxgen"> </option> 
                        
                        
                        <option value="Mahindra"> </option>
                        <option value="Maserati"> </option>
                        <option value="Matra"> </option>
                        <option value="Mg"> </option>
                        <option value="Mazda"> </option>
                        <option value="Mclaren"> </option>
                        <option value="Mercedes-Benz"> </option>
                        <option value="Mercury"> </option>
                        <option value="Miuda"> </option>
                        <option value="Mini"> </option>
                        <option value="Mitsubushi"> </option>
                        <option value="Maruti"> </option>    
                        <option value="Mitsuoka"> </option>
                        <option value="Maybanch"> </option>


                        <option value="Nissan"> </option>
                        <option value="Navistar"> </option>
                        <option value="Nota"> </option>
                        <option value="Nami Okhta"> </option>
                        <option value="Noble"> </option>
                        <option value="Nissan kicks"></option>

                        <option value="Opel"> </option>
                        <option value="Oldsmobile"> </option>
                        <option value="Ohta"> </option>
                        <option value="Jidosha"> </option>
                        <option value="Otosan"> </option>    
                        <option value="OAF"> </option>

                        <option value="Peugeot"> </option>
                        <option value="Plymouth"> </option>
                        <option value="Pontiac"> </option>
                        <option value="Porsche"> </option>
                        <option value="Puma"> </option>
                        <option value="Polaris"> </option>
                        <option value="Panoz"> </option>
                        <option value="Premier"> </option>
                        <option value="Pagani"> </option>
                        <option value="Panhard"> </option>
                        <option value="PGO"> </option>    
                        <option value="Pyeonhgwa"> </option>
                        <option value="Proto"> </option>
                        <option value="perodua"> </option>

                        <option value="Qvale"> </option>
                        <option value="Qoros"> </option>
                        <option value=""> </option>

                        <option value="RAm"> </option>
                        <option value="Raly"> </option>
                        <option value="Rover"> </option>
                        <option value="Renault"> </option>
                        <option value="Rolls-Royce"> </option>
                        <option value="Rooters"> </option>    
                        <option value="Rambler"> </option>
                        <option value="Riley"> </option>
                        <option value="Rossion"> </option>
                        <option value="RUF"> </option>
                        <option value="Ronart"> </option>
                        <option value="Rimac"> </option>

                        <option value="Saab"> </option>
                        <option value="Saturn"> </option>
                        <option value="Seat"> </option>
                        <option value="Shineray"> </option>
                        <option value="Smart"> </option>
                        <option value="Ssangyong"> </option>    
                        <option value="Subaru"> </option>
                        <option value="Suzuki"> </option>
                        <option value="Sundadown"> </option>
                        <option value="Sino Truck"> </option>
                        <option value="Scania"> </option>
                        <option value="Scion"> </option>
                        <option value="Saic"> </option>
                        <option value="Spetsteh"> </option>
                        <option value="Skoda"> </option>

                        <option value="TAC"> </option>
                        <option value="Toyota"> </option>
                        <option value="Troller"> </option>    
                        <option value="Trata"> </option>
                        <option value="Triumph"> </option>
                        <option value="Traxxx"> </option>
                        <option value="Tesla"> </option>
                        <option value="Tricon"> </option>
                        <option value="The Turle "> </option>
                        <option value="Tropical"> </option>
                        <option value="Toyota corolla"></option>

                        <option value="UAZ"> </option>
                        <option value="Unimog"> </option>
                        <option value="UEV"> </option>
                        <option value="Ultima"> </option>
                        <option value="Uri"> </option>    
                        <option value="Uro"> </option>

                        <option value="Volvlo"> </option>
                        <option value="Volkswage"> </option>
                        <option value="Venturi"> </option>
                        
                        <option value="Volgar"> </option>
                        <option value="Vauxhall"> </option>
                        <option value="Vector"> </option>
                        <option value="Venuncia"> </option>
                        <option value="Vulcar"> </option>
                        <option value="Vomag"> </option>
                        <option value="Vanaja"> </option>

                        <option value="Wake"> </option>    
                        <option value="Walk"> </option>
                        <option value="Wuyang"> </option>
                        <option value="Wheego"> </option>
                        <option value="Whilleme"> </option>
                        <option value="Wallys"> </option>

                        <option value="Xbasiralsanayei"> </option>
                        <option value="XBenhnam"> </option>

                        <option value="Yamanha"> </option>
                        <option value="Yale"> </option>
                        <option value="Yuna"> </option>
                        <option value="Yugo"> </option>
                        <option value="Yulon"> </option>    
                        <option value="Yarovit"> </option>
                        <option value="Yorkshire"> </option>

                        <option value="Zimmer"> </option>
                        <option value="Zyle Daewoo"> </option>
                        <option value="Zotye"> </option>    
                        <option value="Zill"> </option>
                        <option value="Zastava"> </option>
                        <option value="Zolfe"> </option>
                        <option value="Zenvo"> </option>
                        <option value="Zender"> </option>
                        <option value="Zwicky"> </option>
                    
                    </datalist>


                    <div class="col-lg-3 col-md-12 col-sm-12">


                            <div class="form-group">
                                <label for="Email" class="form-label">Modelo</label>
                                <input type="text" class="form-control" maxlength="50" required id="Email" name="modelo" placeholder="Digite o seu modelo" list="modelo">
                            </div>

                    </div>
                    <datalist id="modelo">

                        <option value="Corona"> </option>
                        <option value="Cresta"> </option>
                        <option value="Corolla"> </option>
                        <option value="Carravelle"> </option>
                        <option value="Clio"> </option>
                        <option value="Captur"> </option>    
                        <option value="CX7"> </option>
                        <option value="CX9"> </option>
                        <option value="Commodore"> </option>
                        <option value="Cayenne"> </option>
                        <option value="Cayman"> </option>
                        <option value="Civic"> </option>
                        <option value="City"> </option>
                        <option value="CR-V"> </option>
                        <option value="CLA"> </option>   
                    
                        <option value="A"> </option>    
                        <option value="B"> </option>
                        <option value="C"> </option>
                        <option value="CLK"> </option>
                        <option value="D"> </option>
                        <option value="E"> </option>
                        <option value="GL"> </option>
                        <option value="M"> </option>
                        <option value="S"> </option>
                        <option value="SLK"> </option>
                        <option value="X"> </option>    
                       
                        <option value="Corsa"> </option>
                        <option value="Cobal"> </option>
                        <option value="Cruze"> </option>
                        <option value="Comodoro"> </option>
                        <option value="Classic"> </option>
                        <option value="Camaro"> </option>
                        <option value="Chevette"> </option>
                        <option value="Captiva"> </option>
                        <option value="Caravan"> </option>
                        <option value="Cooper"> </option>    
                        <option value="C3"> </option>
                        <option value="C30"> </option>
                        <option value="C4"> </option>
                        <option value="C5"> </option>
                        <option value="California"> </option>
                        <option value="Cronoss"> </option>
                        <option value="CrossFox"> </option>
                        <option value="Charger"> </option>
                        <option value="Capri"> </option>
                        <option value="Consult"> </option>    
                        <option value="Contour"> </option>
                        <option value="Corcel"> </option>
                        <option value="Corsair"> </option>
                        <option value="Cortina"> </option>
                        <option value="Cougar"> </option>
                        <option value="Courier"> </option>
                        <option value="Crown Victoria"> </option>
                        <option value="Compass"> </option>
                        <option value="Commander"> </option>
                        <option value="Cerato"> </option>    

                        <option value=""> </option>
                        <option value=""> </option>
                        <option value=""> </option>
                        <option value=""> </option>
                                                    

                    </datalist>  

                  <div class="col-lg-3 col-md-12 col-sm-12">


                             <div class="form-group"> 

                                <label for="so" class="form-label">Seguradora</label>

                                  <div class="input-group">
                                      <!-- <span class="input-group-text" id="icon" arial-describedby="icon"><i class="fa fa-automobile" aria-hidden="true"></i></span> -->
                                      <input type="text" class="form-control"  list="dados" maxlength="20" required id="so" name="seguradora" placeholder="Digite a sua seguradora preferida">
                                  </div>
                    
                          </div>
                                 </div>
                                 
                        <datalist id="dados">

                            <option value="Ensa Seguros"></option>
                            <option value="Senham Seguros"></option>
                            <option value="Fidelidade Angola"></option>
                            <option value="Global Seguros"></option>
                            <option value="Sic Seguros"></option>
                            <option value="Tranquilidade Seguros"></option>
                            <option value="Protteja Seguros"></option>
                            <option value="Confiança Seguros"></option>

                        </datalist>


                        <div class="col-lg-3 col-md-12 col-sm-12">
                             <div class="form-group"> 

                                <label for="so" class="form-label">Nome</label>
                                  <div class="input-group">
                                      <!-- <span class="input-group-text" id="icon" arial-describedby="icon"><i class="fa fa-automobile" aria-hidden="true"></i></span> -->
                                      <input type="text" class="form-control" maxlength="20" required id="so" name="nome" placeholder="Digite o seu nome">
                                  </div>

                               </div>
                        </div>
                                

                        <div class="col-lg-3 col-md-12 col-sm-12">
                        <div class="form-group"> 

                          <label for="so" class="form-label">Telefone</label>
                            <div class="input-group">
                                <!-- <span class="input-group-text" id="icon" arial-describedby="icon"><i class="fa fa-automobile" aria-hidden="true"></i></span> -->
                                <input type="text" class="form-control" maxlength="12" required id="so" name="tel" placeholder="Digite o seu número do telefone">
                            </div>
                            
                          </div>
                          </div>
                          



                        <div class="col-lg-3 col-md-12 col-sm-12 ">
                        <div class="form-group">
                        <label for="Email" class="form-label">Senha</label>
                       

                        <input type="text" class="form-control"  id="Email" maxlength="80" name="senha1" placeholder="Apenas espera">

                
                        </div>
                        </div>


          
                          <div class="col-lg-3 col-md-12 col-sm-12 ">
                          <div class="form-group">
                          <label for="Email" class="form-label">Valor</label>
                          <input type="text" class="form-control " disabled id="Email" maxlength="80" required name="matricula" placeholder="Digite o valor da sua seguradora">
                          </div>
                          </div>

                        </div>


                              <?php
                                if(!empty($_SESSION['sucess_1'])):
                              ?>

                              <p style="color:red;"></p>

                              <div class="alert alert-success">Os seus dados foi enviado com sucesso! Note a sua senha <?php  echo'<h2 style="color:red;">'.$_SESSION["senha_gri"].' </h2>' ?> num papel e guarde como comprovativo.</div>
                              <?php

                              endif;
                              unset($_SESSION['sucess_1']);
                              ?>

                              <?php
                              if(!empty($_SESSION['erro_senha'])):
                              ?>
                                  <div class="alert alert-danger mt-3">Informa uma senha curta por favor! No máximo 4 número.</div>
                              <?php
                              endif;
                              unset($_SESSION['erro_senha']);
                              ?>

                              <?php
                                  $erro_tel=isset($_GET['erro_tel'])? $_GET['erro_tel']:0;
                                  if($erro_tel){
                                    echo '<div class="alert alert-danger mt-3">Informa um número válido por favor! Este número não existe.</div>';
                                  }
                              ?>

                             

                              <button class="btn btn-primary mt-4">Próximo</button>
                        </form>

      </div>
    </div>
  </div>
 
    
  
    
</div>
</div>
<!-- fim -->


<aside class="bg-primary mt-3 mb-3">

<div class="row">

      <div class="col-sm-12 text-center">

                <div class="btn-group mb-5 mt-5">
                <button class="btn btn-md-primary btn-111"  data-bs-toggle="modal" data-bs-target="#condutor">Condutor</button>
                <button id="scrollspyHeading1" class="btn btn-cor2 btn-111" class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne"  id="#scrollspyHeading1">Companhias de seguros</button>
                <button class="btn btn-cor1 btn-111"><a href="relatorio_doc.php" class="text-white" style=" text-decoration:none;" >Configuração lembrete </a> </button>
                </div>

      </div>
</div>

</aside>


<!-- fim do conteiner -->
</div>
