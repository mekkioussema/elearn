<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion - E-Learn</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
  font-family: 'Poppins', sans-serif;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
}
.container {
  background: white;
  border-radius: 24px;
  box-shadow: 0 30px 80px rgba(0,0,0,0.4);
  width: 820px;
  min-height: 520px;
  position: relative;
  overflow: hidden;
  display: flex;
}
.forms-side {
  width: 55%;
  padding: 45px 40px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  background: white;
  z-index: 2;
  transition: transform 0.7s cubic-bezier(0.77,0,0.18,1);
}
.form-box { display: none; }
.form-box.active { display: flex; flex-direction: column; }
h2 { font-size: 1.6rem; font-weight: 700; color: #1a1a2e; margin-bottom: 4px; }
.subtitle { font-size: 0.8rem; color: #999; margin-bottom: 20px; }
.input-group { position: relative; margin-bottom: 12px; }
.input-group input {
  width: 100%;
  border: 1.5px solid #e8e8e8;
  border-radius: 10px;
  padding: 11px 16px;
  font-size: 0.85rem;
  font-family: 'Poppins', sans-serif;
  outline: none;
  transition: border 0.2s;
  background: #fafafa;
}
.input-group input:focus { border-color: #667eea; background: white; }
.btn-submit {
  width: 100%;
  padding: 12px;
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: white;
  border: none;
  border-radius: 10px;
  font-size: 0.85rem;
  font-weight: 600;
  font-family: 'Poppins', sans-serif;
  cursor: pointer;
  transition: opacity 0.2s, transform 0.1s;
  margin-top: 4px;
  letter-spacing: 1px;
  text-transform: uppercase;
}
.btn-submit:hover { opacity: 0.9; transform: translateY(-1px); }
.divider {
  display: flex;
  align-items: center;
  gap: 10px;
  margin: 14px 0;
  color: #ccc;
  font-size: 0.75rem;
}
.divider::before, .divider::after {
  content: '';
  flex: 1;
  height: 1px;
  background: #eee;
}
.social-btn {
  width: 100%;
  padding: 10px;
  border-radius: 10px;
  border: 1.5px solid #e8e8e8;
  background: white;
  font-family: 'Poppins', sans-serif;
  font-size: 0.82rem;
  font-weight: 500;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  margin-bottom: 8px;
  transition: all 0.2s;
  text-decoration: none;
  color: #333;
}
.social-btn:hover { background: #f5f5f5; border-color: #ddd; transform: translateY(-1px); }
.social-btn.google:hover { border-color: #ea4335; }
.social-btn.facebook:hover { border-color: #1877f2; }
.switch-link { margin-top: 14px; text-align: center; font-size: 0.78rem; color: #999; }
.switch-link a { color: #667eea; font-weight: 600; cursor: pointer; text-decoration: none; }
.back-link { text-align: center; margin-top: 6px; font-size: 0.72rem; }
.back-link a { color: #bbb; text-decoration: none; }
.back-link a:hover { color: #667eea; }
.alert-error {
  background: #fff0f0; color: #e53e3e;
  padding: 8px 12px; border-radius: 8px;
  font-size: 0.76rem; margin-bottom: 10px;
  border-left: 3px solid #e53e3e;
}
.alert-success {
  background: #f0fff4; color: #38a169;
  padding: 8px 12px; border-radius: 8px;
  font-size: 0.76rem; margin-bottom: 10px;
  border-left: 3px solid #38a169;
}
.overlay-side {
  width: 45%;
  position: absolute;
  right: 0; top: 0; bottom: 0;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 40px 30px;
  transition: transform 0.7s cubic-bezier(0.77,0,0.18,1);
  z-index: 3;
  color: white;
}
.overlay-side h3 { font-size: 1.7rem; font-weight: 700; margin-bottom: 12px; }
.overlay-side p { font-size: 0.83rem; opacity: 0.85; line-height: 1.7; margin-bottom: 24px; }
.btn-outline {
  padding: 10px 28px;
  border: 2px solid white;
  background: transparent;
  color: white;
  border-radius: 25px;
  font-size: 0.82rem;
  font-weight: 600;
  font-family: 'Poppins', sans-serif;
  cursor: pointer;
  transition: all 0.2s;
  letter-spacing: 1px;
  text-transform: uppercase;
  text-decoration: none;
  display: inline-block;
}
.btn-outline:hover { background: white; color: #667eea; }
.logo { font-size: 2.2rem; margin-bottom: 8px; }
.container.register-mode .overlay-side { transform: translateX(-122%); }
.container.register-mode .forms-side { transform: translateX(82%); }
.overlay-login { display: flex; flex-direction: column; align-items: center; }
.overlay-register { display: none; flex-direction: column; align-items: center; }
.container.register-mode .overlay-login { display: none; }
.container.register-mode .overlay-register { display: flex; }
</style>
</head>
<body>

<div class="container" id="authContainer">

  <!-- FORMS -->
  <div class="forms-side">

    <!-- LOGIN -->
    <div class="form-box active" id="loginForm">
      <h2>Sign In</h2>
      <p class="subtitle">Connectez-vous à votre compte</p>

      @if(session('success'))
        <div class="alert-success">✅ {{ session('success') }}</div>
      @endif
      @if(session('error'))
        <div class="alert-error">❌ {{ session('error') }}</div>
      @endif

      <form method="POST" action="/login">
        @csrf
        <div class="input-group">
          <input type="email" name="email" placeholder="Adresse Email" value="{{ old('email') }}" required>
          @error('email')<p style="color:#e53e3e;font-size:0.72rem;margin-top:3px">{{ $message }}</p>@enderror
        </div>
        <div class="input-group">
          <input type="password" name="password" placeholder="Mot de passe" required>
          @error('password')<p style="color:#e53e3e;font-size:0.72rem;margin-top:3px">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="btn-submit">Se connecter</button>
      </form>

      <div class="divider">ou continuer avec</div>

      <a href="/auth/google" class="social-btn google">
        <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#ea4335" d="M5.26620003,9.76452941 C6.19878754,6.93863203 8.85444915,4.90909091 12,4.90909091 C13.6909091,4.90909091 15.2181818,5.50909091 16.4181818,6.49090909 L19.9090909,3 C17.7818182,1.14545455 15.0545455,0 12,0 C7.27006974,0 3.1977497,2.69829785 1.23999023,6.65002441 L5.26620003,9.76452941 Z"/><path fill="#34a853" d="M16.0407269,18.0125889 C14.9509167,18.7163016 13.5660892,19.0909091 12,19.0909091 C8.86648613,19.0909091 6.21911939,17.076871 5.27698177,14.2678769 L1.23746264,17.3349879 C3.19279051,21.2936293 7.26500293,24 12,24 C14.9328362,24 17.7353462,22.9573905 19.834192,20.9995801 L16.0407269,18.0125889 Z"/><path fill="#4a90e2" d="M19.834192,20.9995801 C22.0291676,18.9520994 23.4545455,15.903663 23.4545455,12 C23.4545455,11.2909091 23.3454545,10.5272727 23.1818182,9.81818182 L12,9.81818182 L12,14.4545455 L18.4363636,14.4545455 C18.1187732,16.013626 17.2662994,17.2212117 16.0407269,18.0125889 L19.834192,20.9995801 Z"/><path fill="#fbbc05" d="M5.27698177,14.2678769 C5.03832634,13.556323 4.90909091,12.7937589 4.90909091,12 C4.90909091,11.2182781 5.03443647,10.4668121 5.26620003,9.76452941 L1.23999023,6.65002441 C0.43658717,8.26043162 0,10.0753848 0,12 C0,13.9195484 0.444780743,15.7301709 1.23746264,17.3349879 L5.27698177,14.2678769 Z"/></svg>
        Continuer avec Google
      </a>

      <a href="/auth/facebook" class="social-btn facebook">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="#1877f2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
        Continuer avec Facebook
      </a>

      <div class="switch-link">
        Pas de compte ? <a onclick="switchToRegister()">S'inscrire</a>
      </div>
      <div class="back-link"><a href="/">← Retour à l'accueil</a></div>
    </div>

    <!-- REGISTER -->
    <div class="form-box" id="registerForm">
      <h2>Create Account</h2>
      <p class="subtitle">Commencez gratuitement</p>

      <form method="POST" action="/register">
        @csrf
        <div class="input-group">
          <input type="text" name="name" placeholder="Nom complet" value="{{ old('name') }}" required>
        </div>
        <div class="input-group">
          <input type="email" name="email" placeholder="Adresse Email" value="{{ old('email') }}" required>
        </div>
        <div class="input-group">
          <input type="password" name="password" placeholder="Mot de passe" required>
        </div>
        <div class="input-group">
          <input type="password" name="password_confirmation" placeholder="Confirmer le mot de passe" required>
        </div>
        <button type="submit" class="btn-submit">Créer mon compte</button>
      </form>

      <div class="divider">ou continuer avec</div>

      <a href="/auth/google" class="social-btn google">
        <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#ea4335" d="M5.26620003,9.76452941 C6.19878754,6.93863203 8.85444915,4.90909091 12,4.90909091 C13.6909091,4.90909091 15.2181818,5.50909091 16.4181818,6.49090909 L19.9090909,3 C17.7818182,1.14545455 15.0545455,0 12,0 C7.27006974,0 3.1977497,2.69829785 1.23999023,6.65002441 L5.26620003,9.76452941 Z"/><path fill="#34a853" d="M16.0407269,18.0125889 C14.9509167,18.7163016 13.5660892,19.0909091 12,19.0909091 C8.86648613,19.0909091 6.21911939,17.076871 5.27698177,14.2678769 L1.23746264,17.3349879 C3.19279051,21.2936293 7.26500293,24 12,24 C14.9328362,24 17.7353462,22.9573905 19.834192,20.9995801 L16.0407269,18.0125889 Z"/><path fill="#4a90e2" d="M19.834192,20.9995801 C22.0291676,18.9520994 23.4545455,15.903663 23.4545455,12 C23.4545455,11.2909091 23.3454545,10.5272727 23.1818182,9.81818182 L12,9.81818182 L12,14.4545455 L18.4363636,14.4545455 C18.1187732,16.013626 17.2662994,17.2212117 16.0407269,18.0125889 L19.834192,20.9995801 Z"/><path fill="#fbbc05" d="M5.27698177,14.2678769 C5.03832634,13.556323 4.90909091,12.7937589 4.90909091,12 C4.90909091,11.2182781 5.03443647,10.4668121 5.26620003,9.76452941 L1.23999023,6.65002441 C0.43658717,8.26043162 0,10.0753848 0,12 C0,13.9195484 0.444780743,15.7301709 1.23746264,17.3349879 L5.27698177,14.2678769 Z"/></svg>
        Continuer avec Google
      </a>

      <a href="/auth/facebook" class="social-btn facebook">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="#1877f2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
        Continuer avec Facebook
      </a>

      <div class="switch-link">
        Déjà inscrit ? <a onclick="switchToLogin()">Se connecter</a>
      </div>
      <div class="back-link"><a href="/">← Retour à l'accueil</a></div>
    </div>

  </div>

  <!-- OVERLAY -->
  <div class="overlay-side">
    <div class="overlay-login">
      <div class="logo">🎓</div>
      <h3>Hello, Friend!</h3>
      <p>Inscrivez-vous avec vos informations personnelles pour accéder à toutes les fonctionnalités.</p>
      <button class="btn-outline" onclick="switchToRegister()">SIGN UP</button>
    </div>
    <div class="overlay-register">
      <div class="logo">🎓</div>
      <h3>Welcome Back!</h3>
      <p>Pour rester connecté, veuillez vous connecter avec vos informations personnelles.</p>
      <button class="btn-outline" onclick="switchToLogin()">SIGN IN</button>
    </div>
  </div>

</div>

<script>
  const container = document.getElementById('authContainer');
  const loginForm = document.getElementById('loginForm');
  const registerForm = document.getElementById('registerForm');

  function switchToRegister() {
    container.classList.add('register-mode');
    loginForm.classList.remove('active');
    registerForm.classList.add('active');
  }

  function switchToLogin() {
    container.classList.remove('register-mode');
    registerForm.classList.remove('active');
    loginForm.classList.add('active');
  }

  if (window.location.pathname === '/register') {
    switchToRegister();
  }
</script>
</body>
</html>