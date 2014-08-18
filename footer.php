

      <!-- FOOTER -->
      <footer>
        <div class="f-index">
            <p>Getting to <i><b>Taiwan</b></i> through another whole new level, come and join us!</p>
            
        </div>

        <div class="f-norm">
          <div class="f-formwrap">
            <div class="col-md-offset-2 col-md-8" >
              <h4>Hi!</h4>
              <p>Wanna join us and get more information, contact us here</p>
            </div>
            <div class="col-md-offset-2 col-md-4"  >
              <form>
                <input type="text" name="LastName" value="Your Email">
              </form>
              <form>
                <input type="text" name="LastName" value="Subject">
              </form>
            </div>
            <div class=" col-md-4" >
              <form>
                <input class="comm" value="Comments">
              </form>
            </div>
          </div>
        </div>
      </footer>

    </div><!-- /.container -->


    <!-- Bootstrap core JavaScript
    ================================================== -->
    <!-- Placed at the end of the document so the pages load faster -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="../../assets/js/docs.min.js"></script>

    <script type="text/javascript">
    $( document ).ready(function() {
     
        if(window.location.href.indexOf("index.php") > -1){
           $( "li" ).children("#index").css( "border", "solid white 2px" );
           $(".f-index").css("display","block");
           $(".f-norm").css("display","none");

        }
        else if(window.location.href.indexOf("pic") > -1){
           $( "li" ).children("#pic").css( "border", "solid white 2px" );
           
        }
        else if(window.location.href.indexOf("att") > -1){
           $( "li" ).children("#att").css( "border", "solid white 2px" );
        }
        else if(window.location.href.indexOf("abt") > -1){
           $( "li" ).children("#abt").css( "border", "solid white 2px" );
        }


        
        $(".att-bx").hover(
          function() {
             $(this).next().children(".att-more").css("background-color","#fff").css("color","#BF3C44");
          }, function() {
             $(this).next().children(".att-more").css("background-color","#BF3C44").css("color","#fff");
          }
        );
         $(".info").hover(
          function() {
             $(this).children(".att-more").css("background-color","#fff").css("color","#BF3C44");
          }, function() {
             $(this).children(".att-more").css("background-color","#BF3C44").css("color","#fff");
          }
        );

        
      


   /*  $('.att-bx').hover(function() {
        $( this ).next().css("background-color","#000");
        $( this ).next().css("background-color","#fff");
        // Animation complete.
        });
     */




/*window.onload = bg;
 
 
 
 var bg = function(){
    $("#penis").css("background-color");
    console.log(bg);
  };

 if( bg == "rgb(191, 60, 68)"){
    alert("red");
  }
  else{
    console.log(bg);
  }*/


});
    
    
    </script>


  </body>
</html>
