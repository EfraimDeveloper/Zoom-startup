
<?php
 session_start();

//verificar a sessão de conteúdos.

if(!isset($_SESSION["email"])){    
header('location:login.php?erro=1');
exit();

}

// if(!isset($_SESSION["nome"])){
// 	header('location:login.php?erro=1');
// 	exit();
// }

//echo($_SESSION["nome"]);


include('layout/html_header.php');
require('layout/nav.php');

//require('layout/Erro.php');

$pag="conteudo";

if(isset($_GET['p'])){

    $pag=$_GET['p'];
}

switch ($pag) {
    case 'inicio':
include('conteudo.php');
        break;
    
    case 'p_comb':
include('posto.php');
        break;
    
    case 'p_est':
 include('estacionamento.php');
            break;            


    case 'hotel':
include('hotel.php');
            break;


            case 'meu':
include('meus.php');
            break;

            case'rest':
include('restaurante.php');
            break;

            case'grafico':
include('graficos.php');
            break;
            
     case'ver':
include('versao.html');
          break;




     case'atracao':
include('atracoes.php');
          break;

     case'farma':
include('farmacia.php');
          break;

     case'banco':
include('banco.php');
          break;


     case'museu':
include('museu.php');
          break;


     case'transp_p':
include('transporte_publico.php');
          break;


     case'hospital':
include('hospital.php');
          break;
          
          
          
  case'apoio':
include('apoio.php');
          break;
          


    default:
    include('conteudo.php');
        break;
}


require('layout/rodape.php');
//todas páginas web que vai ser chamado pelo cliente.
require('layout/modal_veiculo.php');
require('layout/frota.php');
require('layout/compra.php');
require('layout/documento.php');
require('layout/condutor.php');
require('layout/estacio_2.php');
require('layout/multa.php');
require('layout/financiamento.php');
require('layout/reembolsos.php');
require('layout/pagamento.php');
require('layout/receita.php');



include('layout/html_footer.php');
?>


<?php
include('lembrete.php');
?>

<!-- Actualizar lembrete -->
<!-- <script src="assets/sweeta lert/sweetalert.min.js"></script>
<script src="assets/js/lembrete.js"></script> -->

<!-- enquanto existe dados iferior faça... farei isso -->
<!-- <body onload="iniciarTime();">
</body> -->






