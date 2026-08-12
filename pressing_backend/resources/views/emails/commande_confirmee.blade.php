<!DOCTYPE html>
<html>
<body>
    <h2>Bonjour {{ $ticket->client->name }},</h2>
    <p>Votre commande <strong>{{ $ticket->numero }}</strong> a bien été enregistrée.</p>
    <table cellpadding="6" border="1" style="border-collapse: collapse;">
        <thead>
            <tr>
                <th>Service</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ticket->ticketLignes as $ligne)
                <tr>
                    <td>{{ $ligne->service->libelle }}</td>
                    <td>{{ $ligne->quantite }}</td>
                    <td>{{ number_format($ligne->prix_unitaire, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p><strong>Total : {{ number_format($ticket->montantTotal(), 2) }}</strong></p>
    <p>Vous serez notifié dès que votre commande sera prête.</p>
</body>
</html>
