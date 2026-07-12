

        function showtime(){
            var time=new Date();
            var hour=time.getHours();
            var minute=time.getMinutes();
            var second=time.getSeconds();

            if(hour>10) hour=="0"+hour;
            if(minute>10) minute=="0"+minute;
            if(second>10) second=="0"+second;

            for(x=0;x<=60;x=x+15){

            if(second==x){
              // alert('por favor! Verifique o seu bilhete de identidade.');
              swal({
              title: "Lembrete!",
              text: "por favor! Verifique os seus documentos importantes.!",
              icon: "info",
              });

               var tempo=hour+":"+minute+":"+second

              document.getElementById("timer").innerHTML=tempo;

   }
            }
        
            
        }

        function iniciarTime(){
            setInterval(showtime,1000);
        }
