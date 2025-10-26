<?php
session_start();
//on démarre la session
// $errors = [];
  $errors = array(); // on crée une vérif de champs
  $headers  = 'MIME-Version: 1.0' . "\r\n";
  $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
  $headers .= 'FROM:' . htmlspecialchars($_POST['mail']);
  $to       = 'contact@quable.fr'; // Insérer votre adresse email ICI
  if ( 0 == mb_strlen($_POST['name']) )
    $subject  = 'Demande de demo envoyé par ' . htmlspecialchars($_POST['mail']);
  else
    $subject  = 'Demande de contact envoyé par ' . htmlspecialchars($_POST['name']) .' - ' . htmlspecialchars($_POST['mail']);
  $message_content = '
  <table>
    <tr>
        <td>
            '.htmlspecialchars($_POST['name']).' - '.htmlspecialchars($_POST['email']).'
        </td>
    </tr>
    <tr>
        <td><b>Contenu du message:</b></td>
    </tr>
    <tr>
        <td>'. htmlspecialchars($_POST['message']) .'</td>
    </tr>
  </table>
  ';
    mail($to, $subject, $message_content, $headers);
    header('Location: ./contact.html#merci');
