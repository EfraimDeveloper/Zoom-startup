  <!-- Modal -->
  <div class="modal fade" id="exampleModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-md modal-xl  modal-lg ">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Viatura</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">

            <div class="page-header">
                <!-- <h3>Dados pessoais</h3> -->
            </div>

          <form action="process_veiculo.php" method="post" name="form" onsubmit="return viatura()">

            <div class="row">
                <div class="col-sm-12">
                        <!-- disabled -->
                    <div class="form-group"> 
                                <label for="so" class="form-label">Tipo de veículo</label>

                            <div class="input-group">
                                <span class="input-group-text" id="icon" arial-describedby="icon"><i class="fa fa-automobile" aria-hidden="true"></i></span>
                                <input type="text" class="form-control"  list="dados" maxlength="20" required id="so" name="veiculo" placeholder="Digite o seu tipo de veiculo">
                            </div>
                       
                       
                 </div>

                        <datalist id="dados">

                        <option value="Automóvel"></option>
                        <option value="Motociclo"></option>
                            <option value="Ciclomotor"></option>
                            <option value="Quadriciclo"></option>
                            <option value="Tractor"></option>
                            <option value="Especial"></option>
                            <option value="Misto"></option>

                        </datalist>

                    <div class="form-group">
                        
                            <label for="nome" class="control-label"> Proprietário</label>

                            <div class="input-group">
                                <span class="input-group-text" id="pro" describedby="pro"><i class="fa fa-male" aria-hidden="true"></i></span>
                                <input type="text" class="form-control" maxlength="30" required id="nome" name="nome" placeholder="Digite o seu nome">
                                
                            </div>
                    </div>


                <!-- divisão aparte daqui a row começa aqui -->
                    <div class="row">
                         <div class="col-lg-3 col-md-12 col-sm-12 ">

                                <div class="form-group">
                                <label for="so" class="form-label">Marca</label>
                                <input type="text"  class="form-control" list="marca" id="so" name="marca" placeholder="Digite a sua marca">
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
                    
                <div class="col-lg-3 col-md-12 col-sm-12 ">

                       <div class="form-group">
                        <label for="Email" class="form-label">Matricula</label>
                        <input type="text" class="form-control" id="Email" maxlength="80" required name="matricula" placeholder="Digite a sua matricula LD 20-30-EF">
                        </div>
                    

                </div>
                  
                
                <div class="col-lg-3 col-md-12 col-sm-12 ">
                        <div class="form-group">
                            <label for="text" class="form-label">Ano fabrico</label>
                            <input type="text" class="form-control"  maxlength="4" id="senha" pattern=".{4}"  required id="Email" name="ano" placeholder="2022">
                        </div>
                </div>


<!--fim da divisão  row --> </div>
                
                
                            <!-- Uma outra row começa aqui -->

                             <div class="row">

                                <div class="col-lg-3 col-md-12 col-sm-12">

                                    <div class="form-group">
                                    <label for="text" class="form-label">Chassi</label>
                                    <input type="text" class="form-control" maxlength="20" id="Email" name="chassi" placeholder="Chassi opcional">
                                    </div>

                                </div>
                                    
                                <div class="col-lg-3 col-md-12 col-sm-12">
                                        <div class="form-group">
                                            <label for="Email" class="form-label">Documento unico automóvel</label>
                                            <input type="text" class="form-control" id="Email" name="doc" require placeholder="Documento">
                                        </div>

                                </div>


                                <div class="col-lg-3 col-md-12 col-sm-12">

                                    <div class="form-group">
                                        <label for="Email"class="form-label">Tipo de combustível</label>
                                        <input type="text" class="form-control" id="Email" maxlength="20" required name="tipo_comb" placeholder="Liquido">
                                    </div>

                                </div>


                                <div class="col-lg-3 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="Email"class="form-label">Capacidade do depósitos</label>
                                        <input type="number" class="form-control" id="Email" maxlength="8"   name="cap_dep" placeholder="Depósitorio">
                                    </div>
                                </div>

                 
<!--fim da segunda  row  aqui -->  </div>
                    
                

                    <div class="form-group">

                       <label for="qui" class="control-check-label form-text me-2 ">
                            <input type="radio"  id="qui" class="form-check-input" checked  name="unidade" value="Quilómetros(kms)">  Quilómetros(kms)
                       </label>

                        <label for="mi" class="control-check-label  form-text">
                            <input type="radio"id="mi" class="form-check-input" name="unidade" value="Milhas(mi)"> Milhas(mi)
                        </label>

                    </div>

                    <br>

                    <div class="form-group">
                    <fieldset><legend class="form-label">Observação:</legend>

                     <textarea class="form-control" name="obs" id="" cols="30" rows="3" maxlength="50"></textarea>
                   
                       
                    </fieldset>
                    </div>

                    <div class="form-group">
                        <label for="co">Cor da viatura</label>
                        <input type="color" name="" id="co" class="form-control">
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

  



