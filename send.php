<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dompdf\Dompdf;

require 'vendor/autoload.php';

$nom = $_POST['nom'];
$telephone = $_POST['telephone'];
$cin = $_POST['cin'];
$type_client = $_POST['type_client'];
$adresse = $_POST['adresse'];
$destination = $_POST['destination'];
$adresse_destination = $_POST['adresse_destination'];
$commentaire = $_POST['commentaire'];
$html = "
<h1>Formulaire Livraison</h1>
<p><strong>Nom :</strong> $nom</p>
<p><strong>Téléphone :</strong> $telephone</p>
<p><strong>CIN :</strong> $cin</p>
<p><strong>Type client :</strong> $type_client</p>
<p><strong>Adresse :</strong> $adresse</p>
<p><strong>Destination :</strong> $destination</p>
<p><strong>Adresse destination :</strong> $adresse_destination</p>
<p><strong>Commentaire :</strong> $commentaire</p>
";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$pdfOutput = $dompdf->output();

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;

    // EMAIL GMAIL
    $mail->Username   = 'YOUR_GMAIL@gmail.com';

    // MOT DE PASSE APPLICATION
    $mail->Password   = 'YOUR_APP_PASSWORD';

    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom('YOUR_GMAIL@gmail.com', 'Site Livraison');

    $mail->addAddress('benalihajer323@gmail.com');

    $mail->Subject = 'Nouvelle Demande Livraison';

    $mail->Body = 'Vous avez reçu une nouvelle demande.';

    $mail->addStringAttachment($pdfOutput, 'formulaire.pdf');
    $mail->send();

    echo "
    <div style='font-family:Arial;text-align:center;margin-top:100px;'>
      <h2>✅ Formulaire envoyé avec succès</h2>
    </div>
    ";

} catch (Exception $e) {
    echo "Erreur : {$mail->ErrorInfo}";
}

?>