
    
    /*setInterval(function(){
           user_info();
           online_users();
           offline_users();
           approved_requests();
           rejected_requests();
           all_users();
        },1000);*/
            /* Pending Requests */
		
	

        /*function search(){
		var search = document.getElementById('show_search').value;
		var obj;
             if(window.XMLHttpRequest)
             {
                obj = new XMLHttpRequest();
             }
             else
             {
                obj = new ActiveXobject("Microsoft.XMLHTTP");
             }
		obj.onreadystatechange = function() {
			if(obj.readyState == 4 && obj.status == 200)
			{
				document.getElementById('show_pending_users').innerHTML=obj.responseText;
				
			}
		}
		obj.open("GET","display_user_information.php?action=show_search&search="+encodeURIComponent(search));
		obj.send();
	}*/	

        /* Approved Users Start */
       
    /*Rejected Requests*/
  
    /* Rejected Requests End */
    /*Show All USERS */
    all_users();
    function all_users(){

        var obj;
        if(window.XMLHttpRequest)
        {
            obj = new XMLHttpRequest();
        }
        else {
            obj = new ActiveXobject("Microsoft.XMLHTTP");
        }
        obj.onreadystatechange = function(){
            if(obj.readyState == 4 && obj.status == 200)
            {
                document.getElementById("show_allusers").innerHTML = obj.responseText;
            }
        }
        obj.open("GET","display_user_information.php?action=show_allusers");
        obj.send();
    }
    
  
