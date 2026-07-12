
 <?php
	session_start();
	$id_usuario=$_SESSION['id_usuario'];
	include_once('conexao.php');
?>

		<?php
		// Definimos o nome do arquivo que será exportado
		$arquivo = 'Reembolso.xls';
		
		// Criamos uma tabela HTML com o formato da planilha
		$html = '';
		$html .= '<table border="1">';
		$html .= '<tr>';
		$html .= '<td colspan="4">Planilha do reembolso </tr>';
		$html .= '</tr>';
		
		$html .= '<tr>';
		$html .= '<th>Data</th>';
		$html .= '<th>Tipo de reembolso</th>';
		$html .= '<th>Motivo</th>';
		$html .= '<th>Valor</th>';
		$html .= '</tr>';
		
		//Selecionar todos os itens da tabela 
		$sql = "SELECT * FROM multa where id_usuario='$id_usuario'";
		$resultado = mysqli_query($conexao,$sql);
		
		$result_transacoes = "SELECT * FROM reembolso where id_usuario='$id_usuario'";
		$resultado_trasacoes = mysqli_query($conexao, $result_transacoes);
		while($row_transacoes = mysqli_fetch_assoc($resultado_trasacoes)){
			$html .= '<tr>';
			$html .= '<td>'.$row_transacoes['data_r'] . "</td>";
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
