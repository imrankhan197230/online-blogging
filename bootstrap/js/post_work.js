
 view_post();
        function view_post(){
          var obj;
          if(window.XMLHttpRequest)
          {
            obj = new XMLHttpRequest();
          }
          else {
            obj = new ActiveXObject("Microsoft.XMLHTTP");
          }
          obj.onreadystatechange = function(){
            if(obj.readyState == 4 && obj.status == 200)
            {
              document.getElementById("view_post").innerHTML = obj.responseText;
            }
          }
          obj.open("GET","index_page_process.php?action=show_post");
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
                    alert(obj.responseText);
                     view_post();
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
                    alert(obj.responseText);
                     view_post();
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
            alert(obj.responseText);
             view_post();
        }
    }
    obj.open("POST","index_page_process.php");
    obj.setRequestHeader("content-type","application/x-www-form-urlencoded")
    obj.send("action=again_follow_blog&blog_id="+blog_id+"&follow_id="+follow_id);
    }
     show_comments();
     function show_comments(){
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
                document.getElementById('show_comments').innerHTML = obj.responseText;
            }
        }
        obj.open("GET","index_page_process.php?action=show_comment");
        obj.send();
     }
     show_user_comments();
     function show_user_comments(){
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
        document.getElementById('show_user_comments').innerHTML = obj.responseText;
            }
        }
        obj.open("GET","index_page_process.php?action=show_user_comments");
        obj.send();
     }

     reset();
     function reset(){
        var comment = document.getElementById("add_comment").value = "";
     }

    function post_comment(post_id){
        var comment = document.getElementById("add_comment").value;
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
                show_comments();
                show_user_comments();
                reset();
            }
        }
        obj.open("POST","index_page_process.php");
        obj.setRequestHeader("content-type","application/x-www-form-urlencoded")
        obj.send("action=add_comment&post_id="+post_id+"&comment="+encodeURIComponent(comment));
    }
   