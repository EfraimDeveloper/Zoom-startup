<?php
// session_start();
$id_usuario=$_SESSION['id_usuario'];
include_once('conexao.php');
//table receita
$sql=("SELECT SUM(valor) as valor FROM receita WHERE id_usuario='$id_usuario'");
$result=mysqli_query($conexao,$sql);
$dados_receitas=mysqli_fetch_assoc($result);

?>

<?php
$id_usuario=$_SESSION['id_usuario'];
include_once('conexao.php');
//table estacionamento
$sql=("SELECT SUM(valor) as valor FROM estacionamento WHERE id_usuario='$id_usuario'");
$result=mysqli_query($conexao,$sql);
$dados_estaci=mysqli_fetch_assoc($result);

?>

<?php

$id_usuario=$_SESSION['id_usuario'];
include_once('conexao.php');
//table financiamento
$sql=("SELECT SUM(valor) as valor FROM financiamento WHERE id_usuario='$id_usuario'");
$result=mysqli_query($conexao,$sql);
$dados_financ=mysqli_fetch_assoc($result);

?>

<?php
$id_usuario=$_SESSION['id_usuario'];
include_once('conexao.php');
//table multa
$sql=("SELECT SUM(valor) as valor FROM multa WHERE id_usuario='$id_usuario'");
$result=mysqli_query($conexao,$sql);
$dados_multa=mysqli_fetch_assoc($result);

?>

<?php
$id_usuario=$_SESSION['id_usuario'];
include_once('conexao.php');
//table pagamento
$sql=("SELECT SUM(valor) as valor FROM pagamento WHERE id_usuario='$id_usuario'");
$result=mysqli_query($conexao,$sql);
$dados_paga=mysqli_fetch_assoc($result);

?>

<?php

$id_usuario=$_SESSION['id_usuario'];
include_once('conexao.php');
//table reembolso
$sql=("SELECT SUM(valor) as valor FROM reembolso  WHERE id_usuario='$id_usuario'");
$result=mysqli_query($conexao,$sql);
$dados_reem=mysqli_fetch_assoc($result);

?>
<div style="margin-bottom:100px"></div>
<h3 class="text-center margin-1 mb-4 display-6 text-muted">Gráficos </h3>
<script src="assets/chart/chart.js"></script>

<canvas id="myChart" ></canvas>

<script>
const ctx = document.getElementById('myChart').getContext('2d');
const myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Receitas', 'Estacionamento', 'Financiamento', 'Multa', 'Pagamento', 'Reembolso'],
        datasets: [{
            label: 'Gráfico',
            data: [<?php echo ($dados_receitas['valor']); ?>,<?php echo $dados_estaci['valor']?> ,
            <?php echo $dados_financ['valor'];?>, <?php echo $dados_multa['valor']?>, <?php echo $dados_paga['valor']?>, 
            <?php  echo $dados_reem['valor'];?>],

            backgroundColor: [
                '#0d6efd',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)'
            ],
            borderColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
    
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>
<div style="margin-bottom:20px"></div>