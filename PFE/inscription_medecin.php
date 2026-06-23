<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Professionnel de Santé - DocTaza</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #70ABEE;
            --secondary: #4A90E2;
            --text: #2C3E50;
            --text-light: #7F8C8D;
            --white: #FFFFFF;
            --background: #F8FAFC;
            --success: #2ECC71;
            --gradient-primary: linear-gradient(135deg, rgba(112, 171, 238, 0.9) 0%, rgba(74, 144, 226, 0.9) 100%);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            color: var(--text);
            background: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRjCiBg94oOHXljeKfmxJfG-FnOSKI3ffX7w8hWM1mdxs7Km70dmqd-7KI&s') center/cover fixed;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.4);
            z-index: -1;
        }

        .container {
            display: grid;
            grid-template-columns: 3fr 1fr;
            gap: 4rem;
            max-width: 1200px;
            margin: 5rem auto 2rem;
            min-height: calc(100vh - 7rem);
            align-items: start;
        }

        nav {
            background: rgba(255, 255, 255, 0.1);
            padding: 0.6rem 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: var(--transition);
        }

        nav.scrolled {
            background: rgba(255, 255, 255, 0.85);
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
        }

        .home-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
            color: var(--text);
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
        }

        .home-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .home-btn i {
            font-size: 1.1rem;
        }

        .logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.2rem;
            text-decoration: none;
        }

        .logo img {
            width: 98px;
            height: auto;
        }

        .logo div {
            font-size: 0.7rem;
            font-weight: 700;
            color: white;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
            font-family: cursive;
            margin-top: -8px;
        }

        .signup-container {
            background: rgba(255, 255, 255, 0.85);
            padding: 0.2rem;
            border-radius: 24px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            height: 100%;
            position: relative;
            overflow-y: auto;
            max-height: 85vh;
            scrollbar-width: thin;
            scrollbar-color: var(--primary) rgba(0, 0, 0, 0.1);
        }

        .signup-container::-webkit-scrollbar {
            width: 8px;
        }

        .signup-container::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 4px;
            margin: 4px;
        }

        .signup-container::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 4px;
            border: 2px solid rgba(255, 255, 255, 0.95);
        }

        .signup-container::-webkit-scrollbar-thumb:hover {
            background: var(--secondary);
        }

        .progress-steps {
            display: flex;
            justify-content: center;
            gap: 80px;
            margin: 0 auto;
            padding: 0 1rem;
            margin-left: -40px;
            margin-bottom: 35px;
            margin-top: 20px;
        }

        .progress-steps::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--gray-light);
            transform: translateY(-50%);
            z-index: -1;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }

        .step-number {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: var(--white);
            border: 2px solid var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--primary);
        }

        .step.active .step-number {
            background: var(--primary);
            color: var(--white);
        }

        .step-label {
            font-size: 0.7rem;
            color: var(--text-light);
            font-weight: 500;
        }

        .step.active .step-label {
            color: var(--primary);
        }

        .form-container {
            max-width: 700px;
            margin: 0 auto;
        }

        .form-title {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .form-title h2 {
            font-size: 1.6rem;
            color: var(--text);
            margin-bottom: 0.2rem;
        }

        .form-title p {
            color: var(--text-light);
            font-size: 0.8rem;
            transition: opacity 0.3s ease;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: var(--text);
            font-weight: 500;
        }
       

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 2px solid #E0E0E0;
            border-radius: 12px;
            font-size: 0.9rem;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.9);
            height: 38px;
            
        }

        .form-group textarea {
            height: 80px;
            resize: none;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(112, 171, 238, 0.2);
        }

        .form-group input[readonly] {
            background: rgba(0, 0, 0, 0.05);
            cursor: not-allowed;
        }

        .password-input {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--text-light);
            transition: var(--transition);
        }

        .toggle-password:hover {
            color: var(--primary);
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .btn {
            background: var(--gradient-primary);
            color: var(--white);
            border: none;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn-group .btn {
            flex: 1;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(47, 167, 236, 0.3);
        }

        .info-section {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(10px);
            padding: 2rem;
            border-radius: 28px;
            box-shadow: var(--box-shadow);
            position: sticky;
            top: 100px;
            height: 100%;
            width: 300px;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            max-height: 85vh;
            scrollbar-width: thin;
            scrollbar-color: var(--primary) rgba(0, 0, 0, 0.1);
        }

        .info-section::-webkit-scrollbar {
            width: 8px;
        }

        .info-section::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.05);
            border-radius: 4px;
            margin: 4px;
        }

        .info-section::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 4px;
            border: 2px solid rgba(255, 255, 255, 0.95);
        }

        .info-section::-webkit-scrollbar-thumb:hover {
            background: var(--secondary);
        }

        .info-section h3 {
            color: var(--text-dark);
            font-size: 1.2rem;
            margin-bottom: 1rem;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .benefits-list {
            list-style: none;
        }

        .benefits-list li {
            display: flex;
            align-items: flex-start;
            gap: 1.2rem;
            margin-bottom: 1.4rem;
            font-size: 0.9rem;
            color: var(--text);
            text-shadow: 0 1px 1px rgba(255, 255, 255, 0.5);
        }

        .benefits-list li::before {
            content: '✓';
            color: var(--success);
            font-weight: bold;
        }

        @media (max-width: 968px) {
            .container {
                flex-direction: column;
            }

            .info-section {
                position: static;
                width: 100%;
                max-width: 600px;
                margin: 0 auto;
            }
        }

        @media (max-width: 576px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .step-label {
                display: none;
            }
        }

        .form-steps {
            position: relative;
            overflow: hidden;
        }

        .form-step {
            display: none;
            opacity: 0;
            transform: translateX(100px);
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .form-step.active {
            display: block;
            opacity: 1;
            transform: translateX(0);
        }

        .btn-container {
            display: flex;
            justify-content: flex-end;
            margin-top: 1.5rem;
            margin-bottom: 1rem;
            visibility: hidden;
            transform: translateY(20px);
            transition: visibility 0.3s ease, transform 0.3s ease;
            gap: 0.8rem;
        }

        .btn-container.visible {
            visibility: visible;
            transform: translateY(0);
        }

        .btn-next {
            background: var(--gradient-primary);
            color: var(--white);
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            min-width: 120px;
            justify-content: center;
        }

        .btn-next:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(47, 167, 236, 0.3);
        }

        .btn-next i {
            font-size: 0.9rem;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 1.5rem 0;
            font-size: 0.85rem;
            color: var(--text);
        }

        .checkbox-container input[type="checkbox"] {
            width: 16px;
            height: 16px;
            margin: 0;
            cursor: pointer;
        }

        .checkbox-container label {
            margin: 0;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group select {
            width: 100%;
            padding: 0.7rem 1.2rem;
            border: 2px solid #E0E0E0;
            border-radius: 12px;
            font-size: 0.9rem;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.9);
            height: 44px;
            appearance: none;
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1em;
            padding-right: 2.5rem;
            color: var(--text);
            cursor: pointer;
        }

        .form-group select:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(112, 171, 238, 0.2);
        }

        .form-group select option {
            padding: 0.8rem;
            font-size: 0.9rem;
            color: var(--text);
            background: white;
        }

        .form-group select:invalid {
            color: var(--text-light);
        }

        .form-group select:valid {
            color: var(--text);
        }

        .success-message {
            display: none;
            text-align: center;
            padding: 2rem;
            background: rgba(46, 204, 113, 0.1);
            border-radius: 12px;
            margin-top: 2rem;
        }

        .success-message.visible {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        #id-proof, #license{
            padding: 6px 2px 6px 6px;
        }
       
    </style>
</head>
<body>
    <nav>
        <div class="nav-container">
            <a href="accueil.html" class="home-btn">
                <i class="fas fa-arrow-left"></i>
                Retour à l'accueil
            </a>
            <a href="accueil.html" class="logo">
                <img src="logo1.png" alt="DocTaza">
                <div>TAZA</div>
            </a>
        </div>
    </nav>

    <div class="container">
        <main class="signup-container">
            <div class="progress-steps">
                <div class="step active">
                    <div class="step-number">1</div>
                    <div class="step-label">Informations personnelles</div>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-label">Informations professionnelles</div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-label">Validation</div>
                </div>
            </div>

            <div class="form-container">
                <div class="form-title">
                    <h2>Créez votre compte professionnel</h2>
                    <p>Commencez par renseigner vos informations personnelles</p>
                </div>

                <div class="form-steps">
                    <!-- Étape 1: Informations personnelles -->
                    <div id="step1-form" class="form-step active">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstname">Prénom</label>
                                <input type="text" id="firstname" name="firstname" required>
                            </div>
                            <div class="form-group">
                                <label for="lastname">Nom</label>
                                <input type="text" id="lastname" name="lastname" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email professionnel</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Téléphone</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="password">Mot de passe</label>
                            <div class="password-input">
                                <input type="password" id="password" name="password" required>
                                <i class="fas fa-eye toggle-password"></i>
                            </div>
                        </div>

                        <div class="btn-container">
                            <button type="button" class="btn-next" onclick="nextStep()">Continuer <i class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>

                    <!-- Étape 2: Informations professionnelles -->
                    <div id="step2-form" class="form-step">
                        <div class="form-group">
                            <label for="specialty">Spécialité</label>
                            <select id="specialty" name="specialty" required>
                                <option value="" disabled selected>Sélectionnez votre spécialité</option>
                                <option value="generaliste">Médecin Généraliste</option>
                                <option value="cardiologue">Cardiologue</option>
                                <option value="dermatologue">Dermatologue</option>
                                <option value="pediatre">Pédiatre</option>
                                <option value="dentiste">Dentiste</option>
                                <option value="gynecologue">Gynécologue</option>
                                <option value="ophtalmologue">Ophtalmologue</option>
                                <option value="psychiatre">Psychiatre</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="experience">Années d'expérience</label>
                            <input type="number" id="experience" name="experience" min="0" required>
                        </div>

                        <div class="form-group">
                            <label for="address">Adresse du cabinet</label>
                            <textarea id="address" name="address" rows="3" required></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">Ville</label>
                                <input type="text" id="city" name="city" value="Taza" readonly>
                            </div>
                            <div class="form-group">
                                <label for="zip">Code postal</label>
                                <input type="text" id="zip" name="zip" required>
                            </div>
                        </div>

                        <div class="btn-container">
                            <button type="button" class="btn-next" onclick="prevStep()"><i class="fas fa-arrow-left"></i> Retour</button>
                            <button type="button" class="btn-next" onclick="nextStep()">Continuer <i class="fas fa-arrow-right"></i></button>
                        </div>
                    </div>

                    <!-- Étape 3: Validation -->
                    <div id="step3-form" class="form-step">
                        <div class="form-group">
                            <label for="license">Licence professionnelle</label>
                            <input type="file" id="license" name="license" accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>

                        <div class="form-group">
                            <label for="id-proof">Pièce d'identité</label>
                            <input type="file" id="id-proof" name="id-proof" accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>

                        <div class="checkbox-container">
                            <label>
                                <input type="checkbox" required>
                                J'accepte les conditions d'utilisation et la politique de confidentialité
                            </label>
                        </div>

                        <div class="btn-container">
                            <button type="button" class="btn-next" onclick="prevStep()"><i class="fas fa-arrow-left"></i> Retour</button>
                            <button type="button" class="btn-next" onclick="submitForm()">Soumettre <i class="fas fa-check"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <aside class="info-section">
            <h3>Pourquoi rejoindre DocTaza ?</h3>
            <ul class="benefits-list">
                <li>Gérez facilement vos rendez-vous et votre agenda en ligne</li>
                <li>Augmentez votre visibilité auprès des patients de Taza</li>
                <li>Réduisez les rendez-vous manqués grâce aux rappels automatiques</li>
                <li>Accédez à vos consultations depuis n'importe où</li>
                <li>Bénéficiez d'un support dédié 7j/7</li>
                <li>Développez votre activité médicale</li>
            </ul>
        </aside>
    </div>

    <script>
        let currentStep = 1;
        const totalSteps = 3;

        // Gestion de la navigation fixe
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 50) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        function updateFormTitle() {
            const titleParagraph = document.querySelector('.form-title p');
            switch(currentStep) {
                case 1:
                    titleParagraph.textContent = "Commencez par renseigner vos informations personnelles";
                    break;
                case 2:
                    titleParagraph.textContent = "Renseignez maintenant vos informations professionnelles";
                    break;
                case 3:
                    titleParagraph.textContent = "Finalisez votre inscription en validant vos documents";
                    break;
            }
        }

        function checkStepCompletion() {
            const currentForm = document.querySelector(`#step${currentStep}-form`);
            const inputs = currentForm.querySelectorAll('input[required], select[required], textarea[required]');
            const btnContainer = currentForm.querySelector('.btn-container');
            let allFilled = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    allFilled = false;
                }
            });

            if (allFilled) {
                btnContainer.classList.add('visible');
            } else {
                btnContainer.classList.remove('visible');
            }
        }

        function updateSteps() {
            document.querySelectorAll('.step').forEach((step, index) => {
                if (index + 1 === currentStep) {
                    step.classList.add('active');
                } else if (index + 1 < currentStep) {
                    step.classList.add('completed');
                    step.classList.remove('active');
                } else {
                    step.classList.remove('active', 'completed');
                }
            });

            const formSteps = document.querySelectorAll('.form-step');
            formSteps.forEach((form, index) => {
                if (index + 1 === currentStep) {
                    form.classList.add('active');
                    setTimeout(() => {
                        form.style.opacity = '1';
                        form.style.transform = 'translateX(0)';
                    }, 50);

                    checkStepCompletion();
                } else {
                    form.style.opacity = '0';
                    form.style.transform = index + 1 < currentStep ? 'translateX(-100px)' : 'translateX(100px)';
                    setTimeout(() => {
                        form.classList.remove('active');
                    }, 500);
                }
            });

            updateFormTitle();
        }

        function validateStep(stepNumber) {
            const currentForm = document.querySelector(`#step${stepNumber}-form`);
            const inputs = currentForm.querySelectorAll('input[required], select[required], textarea[required]');
            let isValid = true;

            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('error');
                    const label = input.previousElementSibling;
                    if (label && label.tagName === 'LABEL') {
                        label.classList.add('error');
                    }
                } else {
                    input.classList.remove('error');
                    const label = input.previousElementSibling;
                    if (label && label.tagName === 'LABEL') {
                        label.classList.remove('error');
                    }
                }
            });

            return isValid;
        }

        function nextStep() {
            if (currentStep < totalSteps && validateStep(currentStep)) {
                currentStep++;
                updateSteps();
            }
        }

        function prevStep() {
            if (currentStep > 1) {
                currentStep--;
                updateSteps();
            }
        }

        function submitForm() {
            if (validateStep(currentStep)) {
                const formContainer = document.querySelector('.form-container');
                const successMessage = document.createElement('div');
                successMessage.className = 'success-message visible';
                successMessage.innerHTML = `
                    <i class="fas fa-check-circle" style="font-size: 3rem; color: var(--success); margin-bottom: 1rem;"></i>
                    <h3>Demande envoyée avec succès!</h3>
                    <p>Nous avons bien reçu votre demande d'inscription. Notre équipe l'examinera et vous contactera dans les plus brefs délais.</p>
                `;
                formContainer.innerHTML = '';
                formContainer.appendChild(successMessage);
            }
        }

        // Validation en temps réel pour tous les champs
        document.querySelectorAll('input[required], select[required], textarea[required]').forEach(input => {
            input.addEventListener('input', function() {
                if (this.value.trim()) {
                    this.classList.remove('error');
                    const label = this.previousElementSibling;
                    if (label && label.tagName === 'LABEL') {
                        label.classList.remove('error');
                    }
                }
                checkStepCompletion();
            });
        });

        // Toggle password visibility
        document.querySelector('.toggle-password').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // File upload preview avec validation de taille
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('change', function(e) {
                const file = e.target.files[0];
                const maxSize = 5 * 1024 * 1024; // 5MB
                const label = this.nextElementSibling.querySelector('span');
                
                if (file) {
                    if (file.size > maxSize) {
                        label.textContent = 'Fichier trop volumineux (max 5MB)';
                        label.classList.add('error');
                        this.value = '';
                    } else {
                        label.textContent = file.name;
                        label.classList.remove('error');
                    }
                } else {
                    label.textContent = 'Cliquez pour télécharger';
                }
            });
        });

        // Initialisation
        updateSteps();
        checkStepCompletion();
    </script>
</body>
</html>
