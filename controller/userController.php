<?php

//connecter un utilisateur
if(isset($_POST['btnLogin']))
{
    $email = $_POST['email'];
    $password = $_POST['password'];

    //validation des donnees
    if((filter_var($email, FILTER_VALIDATE_EMAIL)))
    {
        //email invalide
        $error = "invalid_email";
        header("Location:login?error=$error");
        
    }

    if(strlen($password) <8)
    {
        //mot de passe invalide
        $error = "invalid_password";
        header("Location:login?error=$error");
        
    }
    else
    {
         header("Location:listeContact");
    }

   

}


?>