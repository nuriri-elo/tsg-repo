            <script>
            
                var sm = document.getElementById("searchResultsModal");
                var s = document.getElementById("searchResults");
                function fetchRes(){
                  var xml = new XMLHttpRequest();
                    var q = document.getElementById("dbSearch").value;
                  xml.open("GET", "dbsearch.php?query="+q, true);
            
                  xml.onreadystatechange = function(){
                    if(this.readyState==4 && this.status==200) {
                        sm.style.display = "block";
                      s.innerHTML = this.responseText;
                    }
                  };
                    sm.style.display = "block";
                  s.innerHTML = "<h3><i>loading search results...please wait</i></h3>";
                  xml.send();
                }
            
                function checkSinput(){
                    var qf = document.getElementById("dbSearch");
                    if(qf.value === ""){
                        s.style.display = "none";
                    }else{
                       s.style.display = "block";
                    }
                }
            
                // setInterval(checkSinput, 1000);
            </script>
        
        
            <div class="tgt-clear"></div>
            <div class="tgt-clear"></div>
            <!-- Footer -->
            <footer class="w3-container w3-padding-16 w3-light-grey">
            
            </footer>
        
            <!-- End page content -->
        </div>
        
        <script>
            $(document).ready(function() {
                $('#dataTable').DataTable();
            });
        </script>
        
        <script>
            // Get the Sidebar
            var mySidebar = document.getElementById("mySidebar");
            
            // Get the DIV with overlay effect
            var overlayBg = document.getElementById("myOverlay");
            
            // Toggle between showing and hiding the sidebar, and add overlay effect
            function w3_open() {
              if (mySidebar.style.display === 'block') {
                mySidebar.style.display = 'none';
                overlayBg.style.display = "none";
              } else {
                mySidebar.style.display = 'block';
                overlayBg.style.display = "block";
              }
            }
            
            // Close the sidebar with the close button
            function w3_close() {
              mySidebar.style.display = "none";
              overlayBg.style.display = "none";
            }
        </script>
    
    </body>
</html>
