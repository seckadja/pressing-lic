<!DOCTYPE html>
<html>
<body>
    <h2>Bonjour {{ $ticket->client->name }},</h2>
    <p>Votre commande <strong>{{ $ticket->numero }}</strong> est prête, vous pouvez venir la récupérer.</p>
    <p>Vous trouverez votre reçu en pièce jointe.</p>
</body>
</html>
