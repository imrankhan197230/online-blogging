add_post();
      function add_post(){
        var obj;
        if(window.XMLHttpRequest)
        {
          obj = new  XMLHttpRequest();
        }
        else
        {
          obj = new ActiveXObject("Microsoft.XMLHTTP")
        }
        obj.onreadystatechange = function(){
          if(obj.readyState == 4 && obj.status == 200)
          {
            document.getElementById("post_blog").innerHTML = obj.responseText;
          }
        }
        obj.open("GET","blog_page_process.php?action=blog_form")
        obj.send();

      }
      /*function post_blog(){
        var post_title = document.getElementById("post_title").value;
        var post_summary = document.getElementById("post_summary").value;
        var post_description = document.getElementById("post_description").value;
        var post_category = document.getElementById("select_category").value;
        var post_image = document.getElementById("post_image");
        var file = post_image.files[0];
        var comment = document.getElementById("comment_box").checked;
        if(comment)
        {
         var obj;
         if(window.XMLHttpRequest)
         {
          obj = new XMLHttpRequest();
         }
         else
         {
          obj = new ActiveXobject("Microsoft.XMLHTTP")
         }
         obj.onreadystatechange = function(){
          if(obj.readyState == 4 && obj.status == 200)
          {
            alert(obj.responseText)
          }
         }
         obj.open("POST","blog_page_process.php")
         obj.setRequestHeader("content-type","application/x-www-form-urlencoded");
         obj.send("action=insert_post_data&post_title="+post_title+"&post_summary="+post_summary+
          "&post_description="+post_description+"&post_category="+post_category+"&post_image="+file);

        }
        else
        {
          alert("no comment")
        }
      }*/
