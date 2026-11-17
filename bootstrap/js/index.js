
setInterval(function(){
        index_posts();
        },1000);

 slider_posts();
 function slider_posts(){
	var obj;
	if(window.XMLHttpRequest)
	{
		obj = new XMLHttpRequest()
	}
	else {
		obj = new ActiveXObject("Microsoft.XMLHTTP");
	}
	obj.onreadystatechange = function(){
		if(obj.readyState == 4 && obj.status == 200)
		{
			document.getElementById("slider").innerHTML = obj.responseText;
		}
	}
	obj.open("GET","index_page_process.php?action=show_slider_posts");
	obj.send();
}        
index_posts();
function index_posts(){
	var obj;
	if(window.XMLHttpRequest)
	{
		obj = new XMLHttpRequest()
	}
	else {
		obj = new ActiveXObject("Microsoft.XMLHTTP");
	}
	obj.onreadystatechange = function(){
		if(obj.readyState == 4 && obj.status == 200)
		{
			document.getElementById("index_posts").innerHTML = obj.responseText;
		}
	}
	obj.open("GET","index_page_process.php?action=show_index_posts");
	obj.send();
}
post_links();
function post_links(){
	var obj;
	if(window.XMLHttpRequest)
	{
		obj = new XMLHttpRequest();
	}
	else
	{
		obj = new ActiveXObject("Microsoft.XMLHTTP");
	}
	obj.onreadystatechange = function(){
		if(obj.readyState == 4 && obj.status == 200)
		{
			document.getElementById("post_links").innerHTML = obj.responseText
		}
	}
	obj.open("GET","index_page_process.php?action=show_post_links");
	obj.send();
}

 function follow_blog(blog_id){
          var obj;
            if(window.XMLHttpRequest)
            {
                obj = new XMLHttpRequest()
            }
            else
            {
                obj = new ActiveXobject("Microsoft.XMLHTTP");

            }  
            obj.onreadystatechange = function()
            {
                if(obj.readyState == 4 && obj.status == 200)
                {
                    console.log(obj.responseText);
                     
                }
            } 
            obj.open("POST","index_page_process.php");
            obj.setRequestHeader("content-type","application/x-www-form-urlencoded")
            obj.send("action=follow_blog&blog_id="+blog_id);
          
        }

        function unfollow_blog(blog_id,follow_id)
        {
          var obj;
            if(window.XMLHttpRequest)
            {
                obj = new XMLHttpRequest()
            }
            else
            {
                obj = new ActiveXobject("Microsoft.XMLHTTP");

            }  
            obj.onreadystatechange = function()
            {
                if(obj.readyState == 4 && obj.status == 200)
                {
                    console.log(obj.responseText);
                     
                }
            } 
            obj.open("POST","index_page_process.php");
            obj.setRequestHeader("content-type","application/x-www-form-urlencoded")
            obj.send("action=unfollow_blog&blog_id="+blog_id+"&follow_id="+follow_id);
          

        }


function again_follow_blog(blog_id,follow_id)
{
    var obj;
    if(window.XMLHttpRequest)
    {
        obj = new XMLHttpRequest();
    }
    else
    {
        obj = new ActiveXObject("Microsoft.XMLHTTP");
    }
    obj.onreadystatechange = function(){
        if(obj.readyState == 4 && obj.status == 200)
        {
            console.log(obj.responseText);
             
        }
    }
    obj.open("POST","index_page_process.php");
    obj.setRequestHeader("content-type","application/x-www-form-urlencoded")
    obj.send("action=again_follow_blog&blog_id="+blog_id+"&follow_id="+follow_id);
}
function search(){
     var search = document.getElementById("show_search").value;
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
                document.getElementById('search_posts').innerHTML=obj.responseText;
                
              }
            }
            obj.open("GET","index_page_process.php?action=show_search&search="+encodeURIComponent(search));
            obj.send();;
}
show_button();
function show_button(){
    var obj;
    if(window.XMLHttpRequest)
    {
        obj = new XMLHttpRequest()
    }
    else {
        obj = new ActiveXObject("Microsoft.XMLHTTP");
    }
    obj.onreadystatechange = function(){
        if(obj.readyState == 4 && obj.status == 200)
        {
            document.getElementById('show_button').innerHTML = obj.responseText;
        }
    }
    obj.open("GET","index_page_process.php?action=show_button");
    obj.send();
}
function contact_us() {
    var name = document.getElementById("name").value;
    var email = document.getElementById("email").value;
    var message = document.getElementById("message").value;
  
    // Email validation pattern
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (name === "" || email === "" || message === "") {
      document.getElementById("error_name_message").innerHTML = "Please fill in all fields";
      return false;
    } else if (!emailPattern.test(email)) {
      document.getElementById("error_message_email").innerHTML = "Please enter a valid email address";
      return false;
    }
  
    // Disable the submit button and show the loading spinner
    var submitBtn = document.getElementById("submit-btn");
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Submitting...';
  
    var xhr = new XMLHttpRequest();
    xhr.onreadystatechange = function() {
      if (xhr.readyState === 4) {
        if (xhr.status === 200) {
          // Data saved and email sent successfully
          alert(xhr.responseText);
          submitBtn.innerHTML = "Submitted Successfully";
          submitBtn.disabled = false; // Re-enable the submit button
          // Clear form fields
          document.getElementById("name").value = "";
          document.getElementById("email").value = "";
          document.getElementById("message").value = "";
        } else {
          // Error occurred
          alert("Error: " + xhr.status);
          submitBtn.disabled = false; // Re-enable the submit button
          submitBtn.innerHTML = "Submit";
        }
      }
    };
  
    xhr.open("POST", "index_page_process.php");
    xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xhr.send("action=contact_us&name=" + encodeURIComponent(name) + "&email=" + encodeURIComponent(email) + "&message=" + encodeURIComponent(message));
  
    return false;
  }
  