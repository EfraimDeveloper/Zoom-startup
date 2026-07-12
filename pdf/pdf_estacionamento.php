<?php
session_start();
$id_usuario=$_SESSION['id_usuario'];
?>

<?php
include_once("conexao.php");

	$html  = '<table border=1 style=" width:700px"';	
	$html .= '<thead>';
	$html .= '<tr>';
	$html .= '<th>Número da posição de viatura</th>';
	$html .= '<th>Matricula</th>';
	$html .= '<th>Data</th>';
	$html .= '<th>Tempo</th>';
	$html .= '<th>Valor à pagar</th>';
	$html .= '</tr>';
	$html .= '</thead>';
	$html .= '<tbody>';
	
	$result_transacoes = "SELECT * FROM estacionamento where id_usuario='$id_usuario'";
	$resultado_trasacoes = mysqli_query($conexao, $result_transacoes);
	while($row_transacoes = mysqli_fetch_assoc($resultado_trasacoes)){
		$html .= '<tr>';
		$html .= '<td>'.$row_transacoes['Posicao'] . "</td>";
		$html .= '<td>'.$row_transacoes['matricula'] . "</td>";
		$html .= '<td>'.$row_transacoes['est_data'] . "</td>";
		$html .= '<td>'.$row_transacoes['tempo'] . "</td>";
		$html .= '<td>'.$row_transacoes['valor'] . "</td></tr>";		
	}
//somos os valores

//table multa
$sql=("SELECT SUM(valor) as valor FROM estacionamento WHERE id_usuario='$id_usuario'");
$result=mysqli_query($conexao,$sql);
$dados_multa=mysqli_fetch_assoc($result);

  $html .= '</tbody>';
  $html .= '<th colspan="4" rowspan="2" style="color: #0d6efd;text-align:center;"></th>';
  $html .= '<th colspan="0" rowspan="0" style="color: #0d6efd;text-align:center;">Preço total: '.$dados_multa['valor'].' kz</th>';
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
			<h1 style="text-align: center;color: #0d6efd;">Zoom - Relatório de estacionamento</h1>
			'. $html .'
		');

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