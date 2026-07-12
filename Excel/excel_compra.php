
 <?php
	session_start();
	$id_usuario=$_SESSION['id_usuario'];
	include_once('conexao.php');
?>

		<?php
		// Definimos o nome do arquivo que será exportado
		$arquivo = 'Compra.xls';
		
		// Criamos uma tabela HTML com o formato da planilha
		$html = '';
		$html .= '<table border="1">';
		$html .= '<tr>';
		$html .= '<td colspan="11">Planilha da compra </tr>';
		$html .= '</tr>';
		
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
		
		//Selecionar todos os itens da tabela 
		$sql = "SELECT * FROM multa where id_usuario='$id_usuario'";
		$resultado = mysqli_query($conexao,$sql);
		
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
