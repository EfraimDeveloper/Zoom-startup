<?php
session_start();
$id_usuario=$_SESSION['id_usuario'];
?>

<?php
include_once("conexao.php");

	$html  = '<table border=1 style=" width:700px"';	
	$html .= '<thead>';
	$html .= '<tr>';
	$html .= '<th>Nome</th>';
	$html .= '<th>Morada</th>';
	$html .= '<th>Código postal</th>';
	$html .= '<th>Telefone</th>';
	$html .= '</tr>';
	$html .= '</thead>';
	$html .= '<tbody>';
	
	$result_transacoes = "SELECT * FROM condutor where id_usuario='$id_usuario'";
	$resultado_trasacoes = mysqli_query($conexao, $result_transacoes);
	while($row_transacoes = mysqli_fetch_assoc($resultado_trasacoes)){
		$html .= '<tr>';
		$html .= '<td>'.$row_transacoes['nome'] . "</td>";
		$html .= '<td>'.$row_transacoes['morada'] . "</td>";
		$html .= '<td>'.$row_transacoes['codigo'] . "</td>";
		$html .= '<td>'.$row_transacoes['telefone'] . "</td></tr>";		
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
			<h1 style="text-align: center;color: #0d6efd;">Zoom - Relatório do condutor </h1>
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