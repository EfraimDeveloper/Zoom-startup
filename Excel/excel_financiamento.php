
 <?php
	session_start();
	$id_usuario=$_SESSION['id_usuario'];
	include_once('conexao.php');
?>

		<?php
		// Definimos o nome do arquivo que será exportado
		$arquivo = 'Financiamento.xls';
		
		// Criamos uma tabela HTML com o formato da planilha
		$html = '';
		$html .= '<table border="4">';
		$html .= '<tr>';
		$html .= '<td colspan="5">Planilha de financiamento </tr>';
		$html .= '</tr>';



		$html .= '<tr>';
		$html .= '<th>Data</th>';
		$html .= '<th>Tipo de financiamento</th>';
		$html .= '<th>Motivo</th>';
		$html .= '<th>Valor</th>';
		$html .= '</tr>';
		
		//Selecionar todos os itens da tabela 
		
	$result_transacoes = "SELECT * FROM financiamento where id_usuario='$id_usuario'";
	$resultado_trasacoes = mysqli_query($conexao, $result_transacoes);
	while($row_transacoes = mysqli_fetch_assoc($resultado_trasacoes)){
		$html .= '<tr>';
		$html .= '<td>'.$row_transacoes['data_fi'] . "</td>";
		$html .= '<td>'.$row_transacoes['tipo'] . "</td>";
		$html .= '<td>'.$row_transacoes['motivo'] . "</td>";
		$html .= '<td>'.$row_transacoes['valor'] . "</td></tr>";		
	}


		// Configurações header para forçar o download
		header ("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
		header ("Last-Modified: " . gmdate("D,d M YH:i:s") . " GMT");
		header ("Cache-Control: no-cache, must-revalidate");
		header ("Pragma: no-cache");
		header ("Content-type: application/x-msexcel");
		header ("Content-Disposition: attachment; filename=\"{$arquivo}\"" );
		header ("Content-Description: PHP Generated Data" );
		// Envia o conteúdo do arquivo
		echo $html;
		exit; 
		?>
