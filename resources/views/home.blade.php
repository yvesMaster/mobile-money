<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobile Money - Transfert d'argent</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            color: white;
            margin-bottom: 30px;
            font-size: 2.5em;
        }
        .card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .card h2 {
            color: #667eea;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            margin-top: 10px;
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .alert {
            padding: 10px;
            border-radius: 8px;
            margin-top: 10px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .balance {
            font-size: 2em;
            font-weight: bold;
            color: #28a745;
            text-align: center;
        }
        .transaction-list {
            list-style: none;
        }
        .transaction-item {
            padding: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
        }
        .debit {
            color: #dc3545;
        }
        .credit {
            color: #28a745;
        }
        .loading {
            text-align: center;
            color: #667eea;
        }
        @media (max-width: 768px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Mobile Money Transfer</h1>
        
        <div class="grid-2">
            <!-- Vérifier solde -->
            <div class="card">
                <h2>Vérifier mon solde</h2>
                <div class="form-group">
                    <label>Numéro de téléphone</label>
                    <input type="tel" id="balance-phone" placeholder="Ex: 771234567">
                </div>
                <div class="form-group">
                    <label>Code PIN</label>
                    <input type="password" id="balance-pin" placeholder="1234" maxlength="4">
                </div>
                <button onclick="checkBalance()">Voir mon solde</button>
                <div id="balance-result"></div>
            </div>

            <!-- Faire un transfert -->
            <div class="card">
                <h2>Faire un transfert</h2>
                <div class="form-group">
                    <label>Mon numéro</label>
                    <input type="tel" id="from-phone" placeholder="Ex: 771234567">
                </div>
                <div class="form-group">
                    <label>Numéro du destinataire</label>
                    <input type="tel" id="to-phone" placeholder="Ex: 772345678">
                </div>
                <div class="form-group">
                    <label>Montant (FC)</label>
                    <input type="number" id="amount" placeholder="Montant à envoyer">
                </div>
                <div class="form-group">
                    <label>Code PIN</label>
                    <input type="password" id="transfer-pin" placeholder="1234" maxlength="4">
                </div>
                <button onclick="makeTransfer()">Envoyer l'argent</button>
                <div id="transfer-result"></div>
            </div>
        </div>

        <!-- Historique -->
        <div class="card">
            <h2>Historique des transactions</h2>
            <div class="form-group">
                <label>Numéro de téléphone</label>
                <input type="tel" id="history-phone" placeholder="Ex: 771234567">
            </div>
            <button onclick="loadHistory()">Voir historique</button>
            <div id="history-result"></div>
        </div>
    </div>

    <script>
        async function checkBalance() {
            const phone = document.getElementById('balance-phone').value;
            const pin = document.getElementById('balance-pin').value;
            const resultDiv = document.getElementById('balance-result');
            
            resultDiv.innerHTML = '<div class="loading">Chargement...</div>';
            
            try {
                const response = await fetch('/balance', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({phone: phone, pin_code: pin})
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    resultDiv.innerHTML = `<div class="alert alert-success">
                        <strong>${data.name}</strong><br>
                        Solde: <span class="balance">${data.balance} ${data.currency}</span>
                    </div>`;
                } else {
                    resultDiv.innerHTML = `<div class="alert alert-error">❌ ${data.error}</div>`;
                }
            } catch (error) {
                resultDiv.innerHTML = '<div class="alert alert-error">Erreur de connexion</div>';
            }
        }
        
        async function makeTransfer() {
            const fromPhone = document.getElementById('from-phone').value;
            const toPhone = document.getElementById('to-phone').value;
            const amount = document.getElementById('amount').value;
            const pin = document.getElementById('transfer-pin').value;
            const resultDiv = document.getElementById('transfer-result');
            
            resultDiv.innerHTML = '<div class="loading">Traitement...</div>';
            
            try {
                const response = await fetch('/transfer', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        from_phone: fromPhone,
                        to_phone: toPhone,
                        amount: amount,
                        pin_code: pin
                    })
                });
                
                const data = await response.json();
                
                if (response.ok) {
                    resultDiv.innerHTML = `<div class="alert alert-success">
                        ✅ ${data.message}<br>
                        Nouveau solde: ${data.new_balance} FC
                    </div>`;
                    document.getElementById('amount').value = '';
                    loadHistory();
                } else {
                    resultDiv.innerHTML = `<div class="alert alert-error">❌ ${data.error}</div>`;
                }
            } catch (error) {
                resultDiv.innerHTML = '<div class="alert alert-error">Erreur de connexion</div>';
            }
        }
        
        async function loadHistory() {
            const phone = document.getElementById('history-phone').value;
            const resultDiv = document.getElementById('history-result');
            
            if (!phone) {
                resultDiv.innerHTML = '<div class="alert alert-error">Entrez un numéro de téléphone</div>';
                return;
            }
            
            resultDiv.innerHTML = '<div class="loading">Chargement...</div>';
            
            try {
                const response = await fetch(`/history/${phone}`);
                const transactions = await response.json();
                
                if (response.ok && transactions.length > 0) {
                    let html = '<ul class="transaction-list">';
                    transactions.forEach(t => {
                        const typeClass = t.type === 'Envoi' ? 'debit' : 'credit';
                        const sign = t.type === 'Envoi' ? '-' : '+';
                        html += `
                            <li class="transaction-item">
                                <span>${t.type}</span>
                                <span>${t.counterparty}</span>
                                <span class="${typeClass}">${sign} ${t.amount} FCFA</span>
                                <span>${t.date}</span>
                            </li>
                        `;
                    });
                    html += '</ul>';
                    resultDiv.innerHTML = html;
                } else {
                    resultDiv.innerHTML = '<div class="alert alert-error">Aucune transaction trouvée</div>';
                }
            } catch (error) {
                resultDiv.innerHTML = '<div class="alert alert-error">Erreur de chargement</div>';
            }
        }
    </script>
</body>
</html>