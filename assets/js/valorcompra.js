
function valorcompra(){

    var parcela1=document.getElementById('valor-aquisicao').value;
    parcela1=parseInt(parcela1);

    var parcela2 =document.getElementById('valor-entrada').value;
    parcela2=parseInt(parcela2);
    var final;
     
    if(parcela1>parcela2){
        final=(parcela1-parcela2);
    document.getElementById("resultado").innerHTML=("Falta:"+final);

    }else if(parcela1<parcela2)
    {
        final=(parcela1-parcela2);
        document.getElementById("resultado").innerHTML=("Falta:"+final);

    }else if(parcela1==parcela2){

        final=(parcela1-parcela2);
        document.getElementById("resultado").innerHTML=("Falta:"+final);

    }
}