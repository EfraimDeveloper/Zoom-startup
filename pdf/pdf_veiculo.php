<?php
session_start();
$id_usuario=$_SESSION['id_usuario'];
?>

<?php
include_once("conexao.php");

	$html  = '<table border=1 style=" width:1050px"';	
	$html .= '<thead>';
	$html .= '<tr>';
	$html .= '<th>Veículo</th>';
	$html .= '<th>Nome</th>';
	$html .= '<th>Marca</th>';
	$html .= '<th>Modelo</th>';
	$html .= '<th>Matricula</th>';
	$html .= '<th>Ano do fabrico</th>';
	$html .= '<th>Chassi</th>';
	$html .= '<th>Documento</th>';
	$html .= '<th>Tipo de combustível</th>';
	$html .= '<th>Capacidade de depósito</th>';
	$html .= '<th>Unidade</th>';
	$html .= '<th>Observação</th>';
	$html .= '</tr>';
	$html .= '</thead>';
	$html .= '<tbody>';

	$result_transacoes = "SELECT * FROM veiculo where id_usuario='$id_usuario'";
	$resultado_trasacoes = mysqli_query($conexao, $result_transacoes);
	while($row_transacoes = mysqli_fetch_assoc($resultado_trasacoes)){
		$html .= '<tr>';
		$html .= '<td>'.$row_transacoes['veiculo'] . "</td>";
		$html .= '<td>'.$row_transacoes['Nome'] . "</td>";
		$html .= '<td>'.$row_transacoes['Marca'] . "</td>";
		$html .= '<td>'.$row_transacoes['Modelo'] . "</td>";
		$html .= '<td>'.$row_transacoes['Matricula'] . "</td>";
		$html .= '<td>'.$row_transacoes['Ano'] . "</td>";
		$html .= '<td>'.$row_transacoes['Chassi'] . "</td>";
		$html .= '<td>'.$row_transacoes['Documento'] . "</td>";
		$html .= '<td>'.$row_transacoes['Tipo_comb'] . "</td>";
		$html .= '<td>'.$row_transacoes['cap_dep'] . "</td>";
		$html .= '<td>'.$row_transacoes['Unidade'] . "</td>";
		$html .= '<td>'.$row_transacoes['Obs'] . "</td>";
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
			<h1 style="text-align: center;color: #0d6efd;">Zoom - Relatório do veículo</h1>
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