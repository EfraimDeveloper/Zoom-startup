
 <?php
	session_start();
	$id_usuario=$_SESSION['id_usuario'];
	include_once('conexao.php');
?>

		<?php
		// Definimos o nome do arquivo que será exportado
		$arquivo = 'Veiculo.xls';
		
		// Criamos uma tabela HTML com o formato da planilha
		$html = '';
		$html .= '<table border="1">';
		$html .= '<tr>';
		$html .= '<td colspan="12">Planilha do veículo </tr>';
		$html .= '</tr>';
		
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
		
		//Selecionar todos os itens da tabela 
		$sql = "SELECT * FROM multa where id_usuario='$id_usuario'";
		$resultado = mysqli_query($conexao,$sql);
		
	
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
