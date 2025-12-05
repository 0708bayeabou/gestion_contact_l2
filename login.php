<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title> connexion</title>
  <!-- Bootstrap CSS (CDN) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /* Styles personnalisés */
    html, body {
      height: 100%;
      background: linear-gradient(135deg, #f8fafc 0%, #e6eef8 50%, #eef7f1 100%);
      font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
    .login-card {
      border-radius: 1rem;
      box-shadow: 0 10px 30px rgba(16,24,40,0.08);
      overflow: hidden;
    }
    .bg-accent {
      background: linear-gradient(160deg,#4f46e5,#06b6d4);
      color: white;
    }
    .form-control:focus {
      box-shadow: none;
      border-color: #4f46e5;
    }
    .input-group .btn {
      border-top-left-radius: 0;
      border-bottom-left-radius: 0;
    }
    .small-muted { color: #6b7280; }
  </style>
</head>
<body>
  <main class="d-flex align-items-center justify-content-center vh-100">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-sm-10 col-md-8 col-lg-6">
          <div class="card login-card">
            <div class="row g-0">
              <div class="col-md-5 d-none d-md-block bg-accent p-4 d-flex flex-column justify-content-center">
                <div>
                  <h3 class="mb-2">Bienvenue</h3>
                  <p class="small-muted">Connecte-toi pour accéder à ton espace sécurisé.</p>
                </div>
                <div class="mt-auto">
                  <small class="opacity-75">Sécurité & confidentialité</small>
                </div>
              </div>
            <div class="col-md-7 p-4">
                <div class="card-body">
                  <h5 class="card-title mb-3">Connexion</h5>

                <form method="POST" action="userController">
                    <!--  e-mail -->
                    <div class="mb-3">
                      <label for="email" class="form-label"> e-mail</label>
                      <input type="email" class="form-control" id="email" name="email" placeholder="ex: toi@exemple.com" required aria-describedby="emailHelp">
                      <div class="invalid-feedback">Merci de saisir une adresse e-mail valide.</div>
                    </div>

                    <!--  mot de passe -->
                    <div class="mb-3">
                      <label for="password" class="form-label">Mot de passe</label>
                      <div class="input-group">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Mot de passe" required aria-label="Mot de passe">

                        <button class="btn btn-outline-secondary"  type="button" id="togglePassword" aria-pressed="false" aria-label="Afficher/masquer le mot de passe">👁️</button>
                        <div class="invalid-feedback">Le mot de passe est requis.</div>
                      </div>
                      
                    </div>

        

                    <div class="d-grid mb-3">
                      <button class="btn btn-primary" name="btnLogin" type="submit">Se connecter</button>
                    </div>

   
                </form>

                  
                 </div>

                </div>
              </div>
            </div>
          </div> <!-- card -->
        </div>
      </div>
    </div>
  </main>

  <!-- Bootstrap JS (popper + bootstrap) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Toggle visibilité du mot de passe
    const toggleBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    toggleBtn.addEventListener('click', () => {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      const pressed = toggleBtn.getAttribute('aria-pressed') === 'true';
      toggleBtn.setAttribute('aria-pressed', String(!pressed));
      // change simple emoji (tu peux remplacer par une icône)
      toggleBtn.textContent = type === 'password' ? '👁️' : '🙈';
    });

    // Validation Bootstrap custom
    (function () {
      'use strict'
      const form = document.getElementById('loginForm')
      form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
          event.preventDefault()
          event.stopPropagation()
        } else {
          event.preventDefault()
          // Exemple: envoyer les données via fetch (à adapter selon ton backend)
          const data = {
            email: document.getElementById('email').value,
            password: document.getElementById('password').value,
            remember: document.getElementById('remember').checked,
          }
          console.log('Données de connexion (exemple) :', data)
          // afficher un message de succès (remplace par redirection réelle)
          const btn = form.querySelector('button[type=submit]')
          btn.textContent = 'Connexion...'
          btn.disabled = true
          setTimeout(() => { btn.textContent = 'Se connecter'; btn.disabled = false; alert('Connexion simulée — implémente l\'API backend.'); }, 900)
        }
        form.classList.add('was-validated')
      }, false)
    })()
  </script>
</body>
</html>
