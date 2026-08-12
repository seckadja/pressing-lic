<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
    </style>
</head>
<body>
    <h1>Reçu - Ticket {{ $ticket->numero }}</h1>
    <p>Client : {{ $ticket->client->name }}</p>
    <p>Date : {{ $ticket->created_at->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Service</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Sous-total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ticket->ticketLignes as $ligne)
                <tr>
                    <td>{{ $ligne->service->libelle }}</td>
                    <td>{{ $ligne->quantite }}</td>
                    <td>{{ number_format($ligne->prix_unitaire, 2) }}</td>
                    <td>{{ number_format($ligne->quantite * $ligne->prix_unitaire, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>Total : {{ number_format($ticket->montantTotal(), 2) }}</h3>
</body>
</html>
