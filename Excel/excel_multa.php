
 <?php
	session_start();
	$id_usuario=$_SESSION['id_usuario'];
	include_once('conexao.php');
?>

		<?php
		// Definimos o nome do arquivo que será exportado
		$arquivo = 'multa.xls';
		
		// Criamos uma tabela HTML com o formato da planilha
		$html = '';
		$html .= '<table border="1">';
		$html .= '<tr>';
		$html .= '<td colspan="4">Planilha de multa</tr>';
		$html .= '</tr>';
		
		$html .= '<tr>';
		$html .= '<td><b>Data da multa</b></td>';
		$html .= '<td><b>Matricula</b></td>';
		$html .= '<td><b>Acausa da multa</b></td>';
		$html .= '<td><b>Valor</b></td>';
		$html .= '</tr>';
		
		//Selecionar todos os itens da tabela 
		$sql = "SELECT * FROM multa where id_usuario='$id_usuario'";
		$resultado = mysqli_query($conexao,$sql);
		
		while($row = mysqli_fetch_assoc($resultado)){
			$html .= '<tr>';
			$html .= '<td>'.$row["data_m"].'</td>';
			$html .= '<td>'.$row["matricula"].'</td>';
			$html .= '<td>'.$row["acausa"].'</td>';
			$html .= '<td>'.$row["valor"].'</td>';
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
