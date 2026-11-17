category_post();
function category_post(){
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
			document.getElementById('category_posts').innerHTML = obj.responseText;
            pagination();
		}
	}
	obj.open("GET","category_posts_process.php?action=show_category_posts");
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
                    category_post();
                     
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
                    category_post();
                     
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
            category_post();
             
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
