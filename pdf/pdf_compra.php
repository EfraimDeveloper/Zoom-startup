<?php
session_start();
$id_usuario=$_SESSION['id_usuario'];
?>

<?php
include_once("conexao.php");

	$html  = '<table border=1 style=" width:1050px"';	
	$html .= '<thead>';
	
	$html .= '<tr>';
	$html .= '<th>Data de compra</th>';
	$html .= '<th>Kms de compra</th>';
	$html .= '<th>Estado da compra</th>';
	$html .= '<th>Valor da aquisição</th>';
	$html .= '<th>Valor de entrada</th>';
	$html .= '<th>Tipo de aquisição</th>';
	$html .= '<th>Data início</th>';
	$html .= '<th>Data fim</th>';
	$html .= '<th>Valor de prestação</th>';
	$html .= '<th>Data último pagamento</th>';
	$html .= '<th>Data próximo pagamento</th>';
	$html .= '</tr>';
	$html .= '</thead>';
	$html .= '<tbody>';
	
	$result_transacoes = "SELECT * FROM compra where id_usuario='$id_usuario'";
	$resultado_trasacoes = mysqli_query($conexao, $result_transacoes);
	while($row_transacoes = mysqli_fetch_assoc($resultado_trasacoes)){
		$html .= '<tr>';
		$html .= '<td>'.$row_transacoes['Data_comp'] . "</td>";
		$html .= '<td>'.$row_transacoes['Kms_comp'] . "</td>";
		$html .= '<td>'.$row_transacoes['Estado_comp'] . "</td>";
		$html .= '<td>'.$row_transacoes['Valor_aqui'] . "</td>";
		$html .= '<td>'.$row_transacoes['Valor_entrada'] . "</td>";
		$html .= '<td>'.$row_transacoes['Tipo_aqui'] . "</td>";
		$html .= '<td>'.$row_transacoes['Data_in'] . "</td>";
		$html .= '<td>'.$row_transacoes['data_fi'] . "</td>";
		$html .= '<td>'.$row_transacoes['Valor_prest'] . "</td>";
		$html .= '<td>'.$row_transacoes['Data_un'] . "</td>";
		$html .= '<td>'.$row_transacoes['Data_pr'] . "</td>";
		$html .= '</tr>';		
	}

  $html .= '</tbody>';
  $html .= '</table';

	//referenciar o DomPDF com namespace
	use Dompdf\Dompdf;

   //Carregar o Composer
   require './vendor/autoload.php';

	// include autoloader
	// require_once("dompdf/autoload.inc.php");

	//Criando a Instancia
	$dompdf = new DOMPDF();
	
	// Carrega seu HTML
	$dompdf->load_html('
			<h1 style="text-align: center;color: #0d6efd;">Zoom - Relatório de compra de veículo</h1>
			'. $html .'
		');



// Configurar o tamanho e a orientacao do papel
// landscape - Imprimir no formato paisagem
//$dompdf->setPaper('A4', 'landscape');
// portrait - Imprimir no formato retrato
$dompdf->setPaper('A4', 'landscape');


	//Renderizar o html
	$dompdf->render();

	//Exibibir a página
	$dompdf->stream(
		"relatorio_multa.pdf", 
		array(
			"Attachment" => false //Para realizar o download somente alterar para true
		)
	);
?>