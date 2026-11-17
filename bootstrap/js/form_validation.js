function form_validation()
{
                        /* Registration Form Patterns Start */
    var name                    =   /^[A-Z]{1}[a-z]{2,}$/;
    var email_pattern           =   /^\w+@[a-zA-Z_]+?.[a-zA-Z]{2,3}$/;
    var password_pattern        =   /^(?=.*[!@#$%^&*()[\]{};:'"<>,.?/\\~_+=|-])(?=.*[A-Z])(?=.*[a-z])(?=.*\d).{8,}$/;
    var image_pattern           =   /.(jpg|jpeg|png)$/;
                        /* Registration Form Patterns End */

                        /* Form Validation Start */

    var first_name = document.getElementById("first_name").value;
    if(first_name == "")
    {
        document.getElementById("error_message_first_name").innerHTML="Field is required";
        return false;
    }
    if(name.test(first_name) == false)
    {
        document.getElementById("error_message_first_name").innerHTML = "Field Should be Like Mark";
        return false;
    }
    else
    {
        document.getElementById("error_message_first_name").innerHTML="";
    }

    var last_name = document.getElementById("last_name").value;
    if(last_name == "")
    {
        document.getElementById("error_message_last_name").innerHTML="Field is required";
        return false;
    }
    if(name.test(last_name) == false)
    {
        document.getElementById("error_message_last_name").innerHTML = "Field should be like Wood";
        return false;
    }
    else
    {
        document.getElementById("error_message_last_name").innerHTML = "";
    }

     var email = document.getElementById("email").value;
     if(email == "")
     {
        document.getElementById("error_message_email").innerHTML = "Field is required";
        return false;
     }
     if(email_pattern.test(email) == false)
     {
        document.getElementById("error_message_email").innerHTML = "Email should be like markwood@xyzexample.com";
        return false;
     }
     else
     {
        document.getElementById("error_message_email").innerHTML = "";

     }

    
     var confirm_email = document.getElementById("confirm_email").value;
     if(confirm_email == "")
     {
        document.getElementById("error_message_confirm_email").innerHTML = "Field is required";
        return false;
     }
     if(email_pattern.test(confirm_email) == false)
     {
        document.getElementById("error_message_confirm_email").innerHTML="Email should be like markwood@xyzexample.com";
        return false
    }
    else
    {
         document.getElementById("error_message_confirm_email").innerHTML="";
     }


     var valid_password = document.getElementById('password').value;

     if(valid_password == "")
     {
       document.getElementById('msg_password').innerHTML = "Field is required";
       return false;
     }
     if(password_pattern.test(valid_password) == false)
     {
      document.getElementById("msg_password").innerHTML = "Password should atleast 8 characters and should have One Uppercase, Number,Special Character";
      return false;
     }
     else
     {
      document.getElementById('msg_password').innerHTML="";
     }

     var confirm_password = document.getElementById('confirm_password').value;
     if(confirm_password == "")
     {
      document.getElementById('error_message_confirm_password').innerHTML = "Field is required";
      return false;
     }
     if(password_pattern.test(confirm_password) == false)
     {
      document.getElementById('error_message_confirm_password').innerHTML = "Password should atleast 8 characters and should have One Uppercase, Number,Special Character";
      return false;
     }
     else
     {
      document.getElementById('error_message_confirm_password').innerHTML = "";
     }
     var address = document.getElementById('address').value;
     if(address == "")
     {
      document.getElementById('error_message_address').innerHTML = "Field is required";
      return false;
     }
     else
     {
      document.getElementById('error_message_address').innerHTML = "";
     }
     var date_of_birth = document.getElementById('date_of_birth').value;
     if(date_of_birth == "")
     {
      document.getElementById('error_message_date_of_birth').innerHTML = "Field is required";
      return false;
     }
     else
     {
      document.getElementById('error_message_date_of_birth').innerHTML = "";
     }
     var profile_image = document.getElementById('profile_image').value;
     if(profile_image == "")
     {
      document.getElementById("error_message_profile_image").innerHTML = "Field is required";
      return false;
     }
     if(image_pattern.test(profile_image) == false)
     {
      document.getElementById('error_message_profile_image').innerHTML = "Image should be jpg/png/jpeg";
      return false;
     }
     else
     {
      document.getElementById('error_message_profile_image').innerHTML = "";
     }
     var male = document.getElementById('male')
     var female = document.getElementById('female')
     if(!male.checked && !female.checked)
     {
      document.getElementById('error_message_gender').innerHTML = "Select gender";
      return false;
     }
     else
     {
      document.getElementById('error_message_gender').innerHTML = "";
     }
     var policy = document.getElementById('policy');
     if(!policy.checked)
     {
      document.getElementById('error_message_policy').innerHTML = "Field is required";
      return false;
     }
     else
     {
      document.getElementById('error_message_policy').innerHTML = "";
     }














                        /* Form Validation End */

    


}