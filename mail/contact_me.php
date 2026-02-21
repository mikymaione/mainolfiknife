<?php
// Check for empty fields
if(empty($_POST['name'])      ||
   empty($_POST['email'])     ||
   empty($_POST['phone'])     ||
   empty($_POST['message'])   ||
   !filter_var($_POST['email'],FILTER_VALIDATE_EMAIL))
   {
   echo "Parametri mancanti!";
   return false;
   }

$name = strip_tags(htmlspecialchars($_POST['name']));
$email_address = strip_tags(htmlspecialchars($_POST['email']));
$phone = strip_tags(htmlspecialchars($_POST['phone']));
$message = strip_tags(htmlspecialchars($_POST['message']));

// --- CONFIGURAZIONE INVIO ---
$to = 'info@mainolfiknife.com'; // L'indirizzo dove riceverai le richieste
$email_subject = "Contatto dal sito Mainolfi Knife: $name";
$email_body = "Hai ricevuto un nuovo messaggio dal modulo di contatto del tuo sito.\n\n".
              "Dettagli:\n\n".
              "Nome: $name\n\n".
              "Email: $email_address\n\n".
              "Telefono: $phone\n\n".
              "Messaggio:\n$message";

// Nota: Molti server richiedono che l'indirizzo "From" appartenga al dominio del sito
$headers = "From: noreply@mainolfiknife.com\n"; 
$headers .= "Reply-To: $email_address";   

// Invio
mail($to,$email_subject,$email_body,$headers);
return true;
?>