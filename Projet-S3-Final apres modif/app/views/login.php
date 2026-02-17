<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - BNGRC</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
        }
        
        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        
        .login-logo {
            font-size: 60px;
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .login-title {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .login-subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }
        
        .form-group input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }
        
        .form-group input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
            margin-bottom: 15px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #f0f0f0;
            color: #666;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .divider {
            margin: 25px 0;
            display: flex;
            align-items: center;
            color: #999;
            font-size: 14px;
        }
        
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e0e0e0;
        }
        
        .divider span {
            padding: 0 15px;
        }
        
        .error-message {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid #fcc;
        }
        
        .toggle-mode {
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }
        
        .toggle-mode a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        
        .toggle-mode a:hover {
            text-decoration: underline;
        }
        
        .mode-new-account {
            display: block;
        }
        
        .mode-existing-account {
            display: none;
        }
        
        .mode-new-account.hidden {
            display: none;
        }
        
        .mode-existing-account.show {
            display: block;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-logo">
            <i class="fas fa-hands-helping"></i>
        </div>
        <h1 class="login-title">BNGRC</h1>
        <p class="login-subtitle">Gestion des Dons pour Sinistrés</p>
        
        <?php if (!empty($error)): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <!-- Mode nouveau compte -->
        <div class="mode-new-account" id="modeNewAccount">
            <form action="/login" method="POST">
                <div class="form-group">
                    <label for="nom">Votre nom</label>
                    <input type="text" id="nom" name="nom" placeholder="Entrez votre nom" required>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Créer un compte
                </button>
            </form>
            
            <div class="toggle-mode">
                <p>Déjà un compte? <a href="#" onclick="toggleMode(); return false;">Cliquez ici</a></p>
            </div>
        </div>
        
        <!-- Mode compte existant -->
        <div class="mode-existing-account" id="modeExistingAccount">
            <form action="/login" method="POST">
                <input type="hidden" name="existing_user" value="1">
                <div class="form-group">
                    <label for="nom_existing">Votre nom</label>
                    <input type="text" id="nom_existing" name="nom" placeholder="Entrez votre nom" required>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </button>
            </form>
            
            <div class="toggle-mode">
                <p>Pas encore de compte? <a href="#" onclick="toggleMode(); return false;">Créer un compte</a></p>
            </div>
        </div>
    </div>
    
    <script>
        function toggleMode() {
            const newAccountDiv = document.getElementById('modeNewAccount');
            const existingAccountDiv = document.getElementById('modeExistingAccount');
            
            if (newAccountDiv.classList.contains('hidden')) {
                newAccountDiv.classList.remove('hidden');
                existingAccountDiv.classList.remove('show');
            } else {
                newAccountDiv.classList.add('hidden');
                existingAccountDiv.classList.add('show');
            }
        }
    </script>
</body>
</html>
