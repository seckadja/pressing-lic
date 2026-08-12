<!DOCTYPE html>
<html>
<body>
    <h2>Nouvelle commande reçue</h2>
    <p>Ticket <strong>{{ $ticket->numero }}</strong> déposé par {{ $ticket->client->name }} ({{ $ticket->client->email }}).</p>
    <p>Montant total : {{ number_format($ticket->montantTotal(), 2) }}</p>
</body>
</html>
