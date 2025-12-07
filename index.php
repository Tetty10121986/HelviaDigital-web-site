<?php
// Configuration du site - MODIFIABLES
$siteDomain = "helviadigital.com";
$phone1 = "00160049723";
$phone2 = "0152887284";
$assistantEmail = "assistante.direction@helviadigital.com";
$fromEmail = "site@helviadigital.com";  // adresse utilisée dans le header From: du mail (l’utilisateur devra la créer dans son hébergement)
$whatsappNumberInternational = "22500160049723"; // À MODIFIER par l’utilisateur avec son vrai numéro
$prospectsFile = "prospects.csv";

// Traitement du formulaire
$formSuccess = false;
$formError = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim(strip_tags($_POST['nom'] ?? ''));
    $entreprise = trim(strip_tags($_POST['entreprise'] ?? ''));
    $email = trim(strip_tags($_POST['email'] ?? ''));
    $telephone = trim(strip_tags($_POST['telephone'] ?? ''));
    $service = trim(strip_tags($_POST['service'] ?? ''));
    $langue = trim(strip_tags($_POST['langue'] ?? ''));
    $message = trim(strip_tags($_POST['message'] ?? ''));

    // Validation basique
    if (!empty($nom) && !empty($email) && !empty($message)) {
        // Construction du message
        $subject = "Nouveau prospect HelviaDigital";
        $emailBody = "Nouveau prospect:\n\n";
        $emailBody .= "Nom: $nom\n";
        $emailBody .= "Entreprise: $entreprise\n";
        $emailBody .= "Email: $email\n";
        $emailBody .= "Téléphone: $telephone\n";
        $emailBody .= "Service demandé: $service\n";
        $emailBody .= "Langue: $langue\n";
        $emailBody .= "Message:\n$message\n";

        // Envoi de l'email
        $headers = "From: $fromEmail\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        if (mail($assistantEmail, $subject, $emailBody, $headers)) {
            // Enregistrement dans le CSV
            $data = [
                date('Y-m-d H:i:s'),
                $nom,
                $entreprise,
                $email,
                $telephone,
                $service,
                $langue,
                $message
            ];
            
            $file = fopen($prospectsFile, 'a');
            if (!$file) {
                $formError = true;
            } else {
                // Écriture de l'entête si le fichier est nouveau
                if (filesize($prospectsFile) == 0) {
                    fputcsv($file, ['date', 'nom', 'entreprise', 'email', 'telephone', 'service', 'langue', 'message'], ';');
                }
                fputcsv($file, $data, ';');
                fclose($file);
                
                $formSuccess = true;
            }
        } else {
            $formError = true;
        }
    } else {
        $formError = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelviaDigital - Votre partenaire digital, de A à Z</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css">
    <style>
        :root {
            --primary: #1E40AF;
            --secondary: #8B5CF6;
            --neutral: #F9FAFB;
            --text: #4B5563;
            --white: #ffffff;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            background-color: var(--neutral);
            line-height: 1.6;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Header */
        header {
            background-color: var(--white);
            box-shadow: var(--shadow);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }
        
        .logo {
            display: flex;
            align-items: center;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        .logo img {
            height: 40px;
            margin-right: 10px;
        }
        
        nav ul {
            display: flex;
            list-style: none;
        }
        
        nav li {
            margin-left: 20px;
        }
        
        nav a {
            text-decoration: none;
            color: var(--text);
            font-weight: 500;
            transition: color 0.3s;
        }
        
        nav a:hover {
            color: var(--primary);
        }
        
        .lang-switch {
            margin-left: 20px;
        }
        
        .quote-btn {
            background-color: var(--primary);
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
        }
        
        .quote-btn:hover {
            background-color: #153e8a;
        }
        
        /* Main content spacing */
        main {
            margin-top: 80px;
        }
        
        section {
            padding: 80px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
            font-size: 2rem;
            color: var(--primary);
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 120px 0;
            text-align: center;
        }
        
        .hero h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .hero ul {
            list-style: none;
            max-width: 600px;
            margin: 30px auto;
            text-align: left;
        }
        
        .hero li {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }
        
        .hero li i {
            margin-right: 10px;
            color: var(--secondary);
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 10px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background-color: var(--white);
            color: var(--primary);
        }
        
        .btn-primary:hover {
            background-color: #f0f0f0;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: transparent;
            color: white;
            border: 2px solid white;
        }
        
        .btn-secondary:hover {
            background-color: white;
            color: var(--primary);
        }
        
        /* Services Section */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .service-card {
            background: var(--white);
            padding: 30px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            transition: transform 0.3s;
        }
        
        .service-card:hover {
            transform: translateY(-5px);
        }
        
        .service-card h3 {
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .service-card p {
            margin-bottom: 15px;
        }
        
        .service-clients {
            font-style: italic;
            color: #6b7280;
            font-size: 0.9rem;
        }
        
        .other-services {
            margin-top: 40px;
            text-align: center;
        }
        
        /* Pricing Section */
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .pricing-card {
            background: var(--white);
            padding: 30px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .pricing-card:hover {
            transform: translateY(-5px);
        }
        
        .pricing-card h3 {
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .price {
            font-size: 2rem;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 20px;
        }
        
        .pricing-card ul {
            list-style: none;
            margin-bottom: 20px;
        }
        
        .pricing-card li {
            margin-bottom: 10px;
            padding: 5px 0;
        }
        
        .pricing-btn {
            background-color: var(--primary);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
        }
        
        .pricing-btn:hover {
            background-color: #153e8a;
        }
        
        /* Process Section */
        .process-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .process-item {
            background: var(--white);
            padding: 25px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            text-align: center;
        }
        
        .process-item i {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .process-item h3 {
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        /* Team Section */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .team-role {
            background: var(--white);
            padding: 25px;
            border-radius: 10px;
            box-shadow: var(--shadow);
        }
        
        .team-role h3 {
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .team-role ul {
            padding-left: 20px;
        }
        
        .team-role li {
            margin-bottom: 8px;
        }
        
        /* Contact Section */
        .contact-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }
        
        .contact-info {
            margin: 30px 0;
        }
        
        .contact-info a {
            color: var(--primary);
            text-decoration: none;
            margin: 0 10px;
        }
        
        .contact-form {
            background: var(--white);
            padding: 40px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            text-align: left;
            margin-top: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
        }
        
        .form-group textarea {
            height: 100px;
            resize: vertical;
        }
        
        .form-btn {
            background-color: var(--primary);
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
        }
        
        .form-btn:hover {
            background-color: #153e8a;
        }
        
        .form-message {
            margin-top: 20px;
            padding: 10px;
            border-radius: 5px;
        }
        
        .form-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .form-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Footer */
        footer {
            background-color: var(--primary);
            color: white;
            padding: 60px 0 20px;
        }
        
        .footer-content {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .footer-links {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        
        .footer-links a {
            color: white;
            text-decoration: none;
            margin: 0 15px;
            transition: opacity 0.3s;
        }
        
        .footer-links a:hover {
            opacity: 0.8;
        }
        
        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 0.9rem;
            color: rgba(255,255,255,0.7);
        }
        
        /* WhatsApp Button */
        .whatsapp-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #25D366;
            color: white;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: var(--shadow);
            z-index: 1000;
            text-decoration: none;
        }
        
        .whatsapp-btn:hover {
            background-color: #128C7E;
        }
        
        /* Language toggle */
        .lang-toggle {
            background-color: var(--secondary);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 500;
        }
        
        .lang-toggle:hover {
            background-color: #7c3aed;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                padding: 10px 0;
            }
            
            nav ul {
                margin-top: 10px;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            nav li {
                margin: 5px;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            section {
                padding: 60px 0;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
        }
        
        @media (max-width: 480px) {
            .hero {
                padding: 80px 0;
            }
            
            .hero h1 {
                font-size: 1.8rem;
            }
            
            .btn {
                display: block;
                margin: 10px auto;
                width: 80%;
                max-width: 250px;
            }
            
            .contact-form {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="logo.png" alt="HelviaDigital" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                    <span class="logo-text">HelviaDigital</span>
                </div>
                <nav>
                    <ul>
                        <li><a href="#services" class="lang-fr">Services</a><a href="#services" class="lang-en" style="display:none;">Services</a></li>
                        <li><a href="#packs" class="lang-fr">Packs</a><a href="#packs" class="lang-en" style="display:none;">Pricing</a></li>
                        <li><a href="#process" class="lang-fr">Méthode</a><a href="#process" class="lang-en" style="display:none;">Process</a></li>
                        <li><a href="#team" class="lang-fr">Équipe</a><a href="#team" class="lang-en" style="display:none;">Team</a></li>
                        <li><a href="#contact" class="lang-fr">Contact</a><a href="#contact" class="lang-en" style="display:none;">Contact</a></li>
                    </ul>
                </nav>
                <div class="lang-switch">
                    <button class="lang-toggle" onclick="toggleLanguage()">FR | EN</button>
                </div>
                <a href="#contact" class="quote-btn lang-fr">Demander un devis</a>
                <a href="#contact" class="quote-btn lang-en" style="display:none;">Get a quote</a>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero Section -->
        <section class="hero">
            <div class="container">
                <h1 class="lang-fr">HelviaDigital – Votre partenaire digital, de A à Z.</h1>
                <h1 class="lang-en" style="display:none;">HelviaDigital – Your digital partner, from A to Z.</h1>
                <p class="lang-fr">Hébergement web, emails professionnels, licences Microsoft et assistance IT pour PME, startups et commerçants.</p>
                <p class="lang-en" style="display:none;">Web hosting, professional emails, Microsoft licenses and IT support for SMEs, startups and merchants.</p>
                <ul>
                    <li><i class="ri-check-line"></i> <span class="lang-fr">Réponse sous 24h ouvrées</span><span class="lang-en" style="display:none;">Response within 24 business hours</span></li>
                    <li><i class="ri-check-line"></i> <span class="lang-fr">Forfaits clairs, sans surprise</span><span class="lang-en" style="display:none;">Clear packages, no surprises</span></li>
                    <li><i class="ri-check-line"></i> <span class="lang-fr">Support à distance et sur site</span><span class="lang-en" style="display:none;">Remote and on-site support</span></li>
                </ul>
                <a href="#contact" class="btn btn-primary lang-fr">Demander un devis gratuit</a>
                <a href="#contact" class="btn btn-primary lang-en" style="display:none;">Get a free quote</a>
                <a href="tel:<?php echo $phone1; ?>" class="btn btn-secondary lang-fr">Parler à un expert</a>
                <a href="tel:<?php echo $phone1; ?>" class="btn btn-secondary lang-en" style="display:none;">Talk to an expert</a>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services">
            <div class="container">
                <h2 class="section-title lang-fr">Nos solutions pour les PME, startups et commerçants</h2>
                <h2 class="section-title lang-en" style="display:none;">Our solutions for SMEs, startups and merchants</h2>
                <div class="services-grid">
                    <div class="service-card">
                        <h3 class="lang-fr">Assistance & Dépannage IT / Réseau</h3>
                        <h3 class="lang-en" style="display:none;">IT / Network Assistance & Repair</h3>
                        <p class="lang-fr">Support à distance ou sur site pour vos ordinateurs, imprimantes, Wi‑Fi et petits serveurs. Nous traitons les pannes, virus, lenteurs, problèmes réseau et assurons la sécurité de base de vos postes.</p>
                        <p class="lang-en" style="display:none;">Remote or on-site support for your computers, printers, Wi-Fi and small servers. We handle breakdowns, viruses, slowdowns, network issues and ensure basic security of your workstations.</p>
                        <p class="service-clients lang-fr">Clients : TPE/PME, cabinets, écoles, particuliers professionnels.</p>
                        <p class="service-clients lang-en" style="display:none;">Clients: SMEs, offices, schools, professional individuals.</p>
                    </div>
                    
                    <div class="service-card">
                        <h3 class="lang-fr">Licences Microsoft & autres logiciels</h3>
                        <h3 class="lang-en" style="display:none;">Microsoft licenses & other software</h3>
                        <p class="lang-fr">Fourniture et installation de licences officielles : Microsoft Windows, Office / Microsoft 365 et autres logiciels professionnels, via revendeur agréé. Nous gérons l’activation correcte, les mises à jour et la conformité de votre parc.</p>
                        <p class="lang-en" style="display:none;">Supply and installation of official licenses: Microsoft Windows, Office / Microsoft 365 and other professional software, through authorized reseller. We manage correct activation, updates and compliance of your fleet.</p>
                        <p class="service-clients lang-fr">Clients : Écoles, PME, indépendants, professions libérales.</p>
                        <p class="service-clients lang-en" style="display:none;">Clients: Schools, SMEs, independents, liberal professions.</p>
                    </div>
                    
                    <div class="service-card">
                        <h3 class="lang-fr">Hébergement web & emails professionnels</h3>
                        <h3 class="lang-en" style="display:none;">Web hosting & professional emails</h3>
                        <p class="lang-fr">Hébergement sécurisé pour votre site WordPress et création d’adresses email professionnelles (ex. contact@helviadigital.com). Configuration sur ordinateurs et smartphones, sauvegardes de base et surveillance.</p>
                        <p class="lang-en" style="display:none;">Secure hosting for your WordPress site and creation of professional email addresses (e.g. contact@helviadigital.com). Configuration on computers and smartphones, basic backups and monitoring.</p>
                        <p class="service-clients lang-fr">Clients : PME, startups, commerçants, cabinets.</p>
                        <p class="service-clients lang-en" style="display:none;">Clients: SMEs, startups, merchants, offices.</p>
                    </div>
                    
                    <div class="service-card">
                        <h3 class="lang-fr">Community Manager & service commercial en ligne</h3>
                        <h3 class="lang-en" style="display:none;">Community Manager & online sales service</h3>
                        <p class="lang-fr">Animation de vos réseaux sociaux et développement commercial : création de contenus simples, réponses aux messages, téléprospection légère, suivi et relance de leads, mise à jour d’un CRM (HubSpot gratuit ou Google Sheet).</p>
                        <p class="lang-en" style="display:none;">Social media management and business development: simple content creation, message responses, light telemarketing, lead follow-up and CRM updates (free HubSpot or Google Sheet).</p>
                        <p class="service-clients lang-fr">Clients : Entreprises B2B et B2C qui veulent plus de clients sans recruter une équipe interne complète.</p>
                        <p class="service-clients lang-en" style="display:none;">Clients: B2B and B2C companies who want more customers without hiring a complete internal team.</p>
                    </div>
                </div>
                
                <div class="other-services">
                    <h3 class="lang-fr">Autres services</h3>
                    <h3 class="lang-en" style="display:none;">Other services</h3>
                    <p class="lang-fr">Webmastering : mises à jour WordPress, sécurité, petites modifications de contenu.</p>
                    <p class="lang-en" style="display:none;">Webmastering: WordPress updates, security, small content changes.</p>
                    <p class="lang-fr">Suivi GPS (Traccar) pour flotte de véhicules – service prévu pour une phase ultérieure.</p>
                    <p class="lang-en" style="display:none;">GPS tracking (Traccar) for vehicle fleet – service planned for a later phase.</p>
                </div>
            </div>
        </section>

        <!-- Pricing Section -->
        <section id="packs">
            <div class="container">
                <h2 class="section-title lang-fr">Packs & tarifs mensuels</h2>
                <h2 class="section-title lang-en" style="display:none;">Monthly packages & pricing</h2>
                <div class="pricing-grid">
                    <div class="pricing-card">
                        <h3 class="lang-fr">Pack Start Pro</h3>
                        <h3 class="lang-en" style="display:none;">Start Pro Package</h3>
                        <div class="price">20 000 XOF</div>
                        <ul>
                            <li class="lang-fr">Indépendants, petits commerçants, micro‑entreprises.</li>
                            <li class="lang-en" style="display:none;">Independents, small merchants, micro-enterprises.</li>
                            <li class="lang-fr">Hébergement pour 1 site vitrine WordPress</li>
                            <li class="lang-en" style="display:none;">Hosting for 1 WordPress showcase website</li>
                            <li class="lang-fr">3 adresses email professionnelles</li>
                            <li class="lang-en" style="display:none;">3 professional email addresses</li>
                            <li class="lang-fr">1 h de support IT à distance / mois</li>
                            <li class="lang-en" style="display:none;">1 hour of remote IT support / month</li>
                            <li class="lang-fr">Sauvegardes et monitoring simple</li>
                            <li class="lang-en" style="display:none;">Simple backups and monitoring</li>
                        </ul>
                        <button class="pricing-btn lang-fr">Demander ce pack</button>
                        <button class="pricing-btn lang-en" style="display:none;">Request this package</button>
                    </div>
                    
                    <div class="pricing-card">
                        <h3 class="lang-fr">Pack PME Connectée</h3>
                        <h3 class="lang-en" style="display:none;">Connected SME Package</h3>
                        <div class="price">35 000 XOF</div>
                        <ul>
                            <li class="lang-fr">PME de 3 à 15 personnes.</li>
                            <li class="lang-en" style="display:none;">SMEs of 3 to 15 people.</li>
                            <li class="lang-fr">1 site web hébergé</li>
                            <li class="lang-en" style="display:none;">1 hosted website</li>
                            <li class="lang-fr">Jusqu’à 5 adresses email professionnelles</li>
                            <li class="lang-en" style="display:none;">Up to 5 professional email addresses</li>
                            <li class="lang-fr">3 h de support IT à distance / mois</li>
                            <li class="lang-en" style="display:none;">3 hours of remote IT support / month</li>
                            <li class="lang-fr">Priorité sur la file de support</li>
                            <li class="lang-en" style="display:none;">Priority on support queue</li>
                            <li class="lang-fr">Remise sur interventions sur site</li>
                            <li class="lang-en" style="display:none;">Discount on on-site interventions</li>
                        </ul>
                        <button class="pricing-btn lang-fr">Demander ce pack</button>
                        <button class="pricing-btn lang-en" style="display:none;">Request this package</button>
                    </div>
                    
                    <div class="pricing-card">
                        <h3 class="lang-fr">Pack Bureau Microsoft</h3>
                        <h3 class="lang-en" style="display:none;">Microsoft Office Package</h3>
                        <div class="price">55 000 XOF</div>
                        <ul>
                            <li class="lang-fr">Pour les PME qui utilisent intensément la suite Office.</li>
                            <li class="lang-en" style="display:none;">For SMEs who intensively use the Office suite.</li>
                            <li class="lang-fr">Tout le Pack PME Connectée</li>
                            <li class="lang-en" style="display:none;">All Connected SME Package</li>
                            <li class="lang-fr">3 licences Microsoft 365 Business (ou équivalent)</li>
                            <li class="lang-en" style="display:none;">3 Microsoft 365 Business licenses (or equivalent)</li>
                            <li class="lang-fr">Installation & configuration sur PC et mobiles</li>
                            <li class="lang-en" style="display:none;">Installation & configuration on PCs and mobiles</li>
                            <li class="lang-fr">1 h de support IT à distance supplémentaire (4 h / mois)</li>
                            <li class="lang-en" style="display:none;">1 additional hour of remote IT support (4 h / month)</li>
                        </ul>
                        <button class="pricing-btn lang-fr">Demander ce pack</button>
                        <button class="pricing-btn lang-en" style="display:none;">Request this package</button>
                    </div>
                    
                    <div class="pricing-card">
                        <h3 class="lang-fr">Pack Croissance Digitale</h3>
                        <h3 class="lang-en" style="display:none;">Digital Growth Package</h3>
                        <div class="price">95 000 XOF</div>
                        <ul>
                            <li class="lang-fr">Pour les PME qui veulent déléguer la technique ET accélérer leur communication / prospection.</li>
                            <li class="lang-en" style="display:none;">For SMEs who want to delegate technology AND accelerate their communication / prospecting.</li>
                            <li class="lang-fr">Tout le Pack Bureau Microsoft</li>
                            <li class="lang-en" style="display:none;">All Microsoft Office Package</li>
                            <li class="lang-fr">Community management : 2 à 3 publications / semaine sur 1 réseau social + réponses simples aux messages</li>
                            <li class="lang-en" style="display:none;">Community management: 2 to 3 publications / week on 1 social network + simple message responses</li>
                            <li class="lang-fr">Service commercial en ligne : qualification et suivi de leads, 1 à 2 sessions de relance / semaine</li>
                            <li class="lang-en" style="display:none;">Online sales service: lead qualification and follow-up, 1 to 2 follow-up sessions / week</li>
                        </ul>
                        <button class="pricing-btn lang-fr">Demander ce pack</button>
                        <button class="pricing-btn lang-en" style="display:none;">Request this package</button>
                    </div>
                    
                    <div class="pricing-card">
                        <h3 class="lang-fr">Pack 100 % Personnalisé</h3>
                        <h3 class="lang-en" style="display:none;">100% Custom Package</h3>
                        <div class="price lang-fr">Sur devis</div>
                        <div class="price lang-en" style="display:none;">On request</div>
                        <ul>
                            <li class="lang-fr">Le client choisit nombre de postes, emails, licences, heures de support, community management, prospection, etc.</li>
                            <li class="lang-en" style="display:none;">The client chooses number of workstations, emails, licenses, support hours, community management, prospecting, etc.</li>
                            <li class="lang-fr">À partir de 75 000 XOF / mois après audit gratuit.</li>
                            <li class="lang-en" style="display:none;">Starting from 75,000 XOF / month after free audit.</li>
                        </ul>
                        <button class="pricing-btn lang-fr">Demander ce pack</button>
                        <button class="pricing-btn lang-en" style="display:none;">Request this package</button>
                    </div>
                    
                    <div class="pricing-card">
                        <h3 class="lang-fr">Dépannage ponctuel (sans engagement)</h3>
                        <h3 class="lang-en" style="display:none;">One-time repair (no commitment)</h3>
                        <div class="price lang-fr">Voir détails</div>
                        <div class="price lang-en" style="display:none;">See details</div>
                        <ul>
                            <li class="lang-fr">À distance : 15 000 XOF / heure entamée</li>
                            <li class="lang-en" style="display:none;">Remote: 15,000 XOF / started hour</li>
                            <li class="lang-fr">Sur site (zone locale) : 25 000 XOF jusqu’à 2 h, puis 10 000 XOF / h supplémentaire</li>
                            <li class="lang-en" style="display:none;">On-site (local area): 25,000 XOF up to 2 h, then 10,000 XOF / additional hour</li>
                        </ul>
                        <p class="lang-fr">Idéal pour une urgence unique. Si vous souscrivez ensuite à un pack mensuel, une partie peut être déduite de la première facture.</p>
                        <p class="lang-en" style="display:none;">Ideal for a single emergency. If you then subscribe to a monthly package, part can be deducted from the first invoice.</p>
                        <button class="pricing-btn lang-fr">Demander ce pack</button>
                        <button class="pricing-btn lang-en" style="display:none;">Request this package</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Process Section -->
        <section id="process">
            <div class="container">
                <h2 class="section-title lang-fr">Notre méthode : un système de contrôle à distance</h2>
                <h2 class="section-title lang-en" style="display:none;">Our method: a remote control system</h2>
                <div class="process-grid">
                    <div class="process-item">
                        <i class="ri-shield-check-line"></i>
                        <h3 class="lang-fr">Offres standardisées</h3>
                        <h3 class="lang-en" style="display:none;">Standardized offers</h3>
                        <p class="lang-fr">Liste de services autonomes avec prix, durée, livrables (ex. "Dépannage standard = 15 000 XOF, max 1 h").</p>
                        <p class="lang-en" style="display:none;">List of autonomous services with prices, duration, deliverables (e.g. "Standard repair = 15,000 XOF, max 1 h").</p>
                    </div>
                    
                    <div class="process-item">
                        <i class="ri-user-line"></i>
                        <h3 class="lang-fr">Seuil de décision</h3>
                        <h3 class="lang-en" style="display:none;">Decision threshold</h3>
                        <p class="lang-fr">L’Assistant(e) local(e) peut valider seul(e) jusqu’à 25 000 XOF ; au‑delà, accord du DG.</p>
                        <p class="lang-en" style="display:none;">The local Assistant can validate alone up to 25,000 XOF; beyond that, DG approval.</p>
                    </div>
                    
                    <div class="process-item">
                        <i class="ri-file-chart-line"></i>
                        <h3 class="lang-fr">Rapport quotidien</h3>
                        <h3 class="lang-en" style="display:none;">Daily report</h3>
                        <p class="lang-fr">Résumé via WhatsApp ou Google Form (clients servis, problèmes, paiements).</p>
                        <p class="lang-en" style="display:none;">Summary via WhatsApp or Google Form (served customers, problems, payments).</p>
                    </div>
                    
                    <div class="process-item">
                        <i class="ri-lock-line"></i>
                        <h3 class="lang-fr">Accès aux outils mais pas aux finances</h3>
                        <h3 class="lang-en" style="display:none;">Access to tools but not finances</h3>
                        <p class="lang-fr">CRM (HubSpot ou Google Sheet), calendrier partagé, dossier de procédures (Google Drive), jamais les comptes bancaires.</p>
                        <p class="lang-en" style="display:none;">CRM (HubSpot or Google Sheet), shared calendar, procedures folder (Google Drive), never bank accounts.</p>
                    </div>
                    
                    <div class="process-item">
                        <i class="ri-refresh-line"></i>
                        <h3 class="lang-fr">Audit qualité</h3>
                        <h3 class="lang-en" style="display:none;">Quality audit</h3>
                        <p class="lang-fr">Rappel aléatoire d’1 client sur 5 pour vérifier la satisfaction.</p>
                        <p class="lang-en" style="display:none;">Random callback of 1 customer out of 5 to check satisfaction.</p>
                    </div>
                    
                    <div class="process-item">
                        <i class="ri-check-double-line"></i>
                        <h3 class="lang-fr">Résultat</h3>
                        <h3 class="lang-en" style="display:none;">Result</h3>
                        <p class="lang-fr">L’agence fonctionne 5 j/7 même en cas d’absence, tout en gardant le contrôle stratégique.</p>
                        <p class="lang-en" style="display:none;">The agency operates 5 days/week even in case of absence, while maintaining strategic control.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Team Section -->
        <section id="team">
            <div class="container">
                <h2 class="section-title lang-fr">L’équipe HelviaDigital</h2>
                <h2 class="section-title lang-en" style="display:none;">The HelviaDigital Team</h2>
                <div class="team-grid">
                    <div class="team-role">
                        <h3 class="lang-fr">Responsables</h3>
                        <h3 class="lang-en" style="display:none;">Leaders</h3>
                        <ul>
                            <li class="lang-fr">DG (Directeur Général) – vision, stratégie, relation client clé.</li>
                            <li class="lang-en" style="display:none;">CEO (Chief Executive Officer) – vision, strategy, key customer relationship.</li>
                            <li class="lang-fr">DT (Directeur Technique) – architecture technique, qualité des interventions.</li>
                            <li class="lang-en" style="display:none;">CTO (Chief Technical Officer) – technical architecture, quality of interventions.</li>
                            <li class="lang-fr">Assistant(e) Locale / Assistant(e) de direction – coordination quotidienne, suivi des dossiers.</li>
                            <li class="lang-en" style="display:none;">Local Assistant / Office Assistant – daily coordination, file follow-up.</li>
                        </ul>
                    </div>
                    
                    <div class="team-role">
                        <h3 class="lang-fr">Techniciens & opérationnel</h3>
                        <h3 class="lang-en" style="display:none;">Technicians & operations</h3>
                        <ul>
                            <li class="lang-fr">Dépannage & Assistance IT – résolution de pannes, installation, sécurité.</li>
                            <li class="lang-en" style="display:none;">Repair & IT Assistance – breakdown resolution, installation, security.</li>
                            <li class="lang-fr">Technicien GPS – configuration et suivi Traccar (service activé ultérieurement).</li>
                            <li class="lang-en" style="display:none;">GPS Technician – Traccar configuration and monitoring (service activated later).</li>
                            <li class="lang-fr">Webmaster – gestion et mises à jour du site web.</li>
                            <li class="lang-en" style="display:none;">Webmaster – website management and updates.</li>
                            <li class="lang-fr">Assistant(e) Commercial(e) Virtuel(le) – téléprospection, gestion de leads, CRM.</li>
                            <li class="lang-en" style="display:none;">Virtual Sales Assistant – telemarketing, lead management, CRM.</li>
                            <li class="lang-fr">Community Manager – animation des réseaux sociaux.</li>
                            <li class="lang-en" style="display:none;">Community Manager – social media management.</li>
                            <li class="lang-fr">Support Client – réponses rapides, suivi des tickets.</li>
                            <li class="lang-en" style="display:none;">Customer Support – quick responses, ticket follow-up.</li>
                            <li class="lang-fr">Assistant(e) Commercial(e) pour HelviaDigital – développement commercial de l’agence.</li>
                            <li class="lang-en" style="display:none;">Sales Assistant for HelviaDigital – business development of the agency.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact">
            <div class="container">
                <h2 class="section-title lang-fr">Parlons de votre projet digital</h2>
                <h2 class="section-title lang-en" style="display:none;">Let's talk about your digital project</h2>
                <div class="contact-content">
                    <p class="lang-fr">Décrivez votre besoin en 2 minutes, nous vous répondons sous 24h ouvrées avec une première analyse.</p>
                    <p class="lang-en" style="display:none;">Describe your need in 2 minutes, we respond within 24 business hours with a first analysis.</p>
                    
                    <div class="contact-info">
                        <p class="lang-fr">Téléphone : <a href="tel:<?php echo $phone1; ?>"><?php echo $phone1; ?></a> / <a href="tel:<?php echo $phone2; ?>"><?php echo $phone2; ?></a></p>
                        <p class="lang-en" style="display:none;">Phone: <a href="tel:<?php echo $phone1; ?>"><?php echo $phone1; ?></a> / <a href="tel:<?php echo $phone2; ?>"><?php echo $phone2; ?></a></p>
                        <p class="lang-fr">Email : <a href="mailto:contact@helviadigital.com">contact@helviadigital.com</a></p>
                        <p class="lang-en" style="display:none;">Email: <a href="mailto:contact@helviadigital.com">contact@helviadigital.com</a></p>
                        <p class="lang-fr">WhatsApp : <a href="https://wa.me/<?php echo $whatsappNumberInternational; ?>" target="_blank">Envoyer un message</a></p>
                        <p class="lang-en" style="display:none;">WhatsApp: <a href="https://wa.me/<?php echo $whatsappNumberInternational; ?>" target="_blank">Send a message</a></p>
                    </div>
                    
                    <div class="contact-form">
                        <?php if ($formSuccess): ?>
                            <div class="form-message form-success">
                                <p class="lang-fr">Merci ! Votre message a été envoyé avec succès.</p>
                                <p class="lang-en" style="display:none;">Thank you! Your message has been sent successfully.</p>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($formError): ?>
                            <div class="form-message form-error">
                                <p class="lang-fr">Erreur lors de l'envoi. Veuillez vérifier les champs et réessayer.</p>
                                <p class="lang-en" style="display:none;">Error sending. Please check fields and try again.</p>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="form-group">
                                <label for="nom" class="lang-fr">Nom / Prénom</label>
                                <label for="nom" class="lang-en" style="display:none;">First Name / Last Name</label>
                                <input type="text" id="nom" name="nom" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="entreprise" class="lang-fr">Entreprise</label>
                                <label for="entreprise" class="lang-en" style="display:none;">Company</label>
                                <input type="text" id="entreprise" name="entreprise">
                            </div>
                            
                            <div class="form-group">
                                <label for="email" class="lang-fr">Email</label>
                                <label for="email" class="lang-en" style="display:none;">Email</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="telephone" class="lang-fr">Téléphone</label>
                                <label for="telephone" class="lang-en" style="display:none;">Phone</label>
                                <input type="tel" id="telephone" name="telephone">
                            </div>
                            
                            <div class="form-group">
                                <label for="service" class="lang-fr">Service demandé</label>
                                <label for="service" class="lang-en" style="display:none;">Service requested</label>
                                <select id="service" name="service">
                                    <option value="" class="lang-fr">Sélectionnez un service</option>
                                    <option value="" class="lang-en" style="display:none;">Select a service</option>
                                    <option value="Hébergement & emails" class="lang-fr">Hébergement & emails</option>
                                    <option value="Hébergement & emails" class="lang-en" style="display:none;">Hosting & emails</option>
                                    <option value="Assistance IT" class="lang-fr">Assistance IT</option>
                                    <option value="Assistance IT" class="lang-en" style="display:none;">IT Assistance</option>
                                    <option value="Licences Microsoft" class="lang-fr">Licences Microsoft</option>
                                    <option value="Licences Microsoft" class="lang-en" style="display:none;">Microsoft Licenses</option>
                                    <option value="Community management & commercial en ligne" class="lang-fr">Community management & commercial en ligne</option>
                                    <option value="Community management & commercial en ligne" class="lang-en" style="display:none;">Community management & online sales</option>
                                    <option value="Autres" class="lang-fr">Autres</option>
                                    <option value="Autres" class="lang-en" style="display:none;">Others</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="langue" class="lang-fr">Langue préférée</label>
                                <label for="langue" class="lang-en" style="display:none;">Preferred language</label>
                                <select id="langue" name="langue">
                                    <option value="FR" class="lang-fr">Français</option>
                                    <option value="FR" class="lang-en" style="display:none;">French</option>
                                    <option value="EN" class="lang-fr">Anglais</option>
                                    <option value="EN" class="lang-en" style="display:none;">English</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label for="message" class="lang-fr">Message</label>
                                <label for="message" class="lang-en" style="display:none;">Message</label>
                                <textarea id="message" name="message" required></textarea>
                            </div>
                            
                            <button type="submit" class="form-btn lang-fr">Envoyer le message</button>
                            <button type="submit" class="form-btn lang-en" style="display:none;">Send message</button>
                        </form>
                        
                        <p class="lang-fr" style="margin-top: 20px; font-size: 0.9rem;">Vos informations sont enregistrées dans notre base de données clients/prospects afin de mieux suivre votre demande. Vous pouvez demander leur suppression à tout moment.</p>
                        <p class="lang-en" style="display:none; margin-top: 20px; font-size: 0.9rem;">Your information is stored in our customer/prospect database to better track your request. You can request deletion at any time.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <h3 class="lang-fr">HelviaDigital – Votre partenaire digital, de A à Z.</h3>
                <h3 class="lang-en" style="display:none;">HelviaDigital – Your digital partner, from A to Z.</h3>
                <p>contact@helviadigital.com | support@helviadigital.com</p>
                <p><a href="mailto:<?php echo $assistantEmail; ?>"><?php echo $assistantEmail; ?></a></p>
            </div>
            
            <div class="footer-links">
                <a href="#services" class="lang-fr">Services</a>
                <a href="#services" class="lang-en" style="display:none;">Services</a>
                <a href="#packs" class="lang-fr">Packs</a>
                <a href="#packs" class="lang-en" style="display:none;">Pricing</a>
                <a href="#process" class="lang-fr">Méthode</a>
                <a href="#process" class="lang-en" style="display:none;">Process</a>
                <a href="#team" class="lang-fr">Équipe</a>
                <a href="#team" class="lang-en" style="display:none;">Team</a>
                <a href="#contact" class="lang-fr">Contact</a>
                <a href="#contact" class="lang-en" style="display:none;">Contact</a>
            </div>
            
            <div class="copyright">
                <p class="lang-fr">© <?php echo date('Y'); ?> HelviaDigital – Tous droits réservés.</p>
                <p class="lang-en" style="display:none;">© <?php echo date('Y'); ?> HelviaDigital – All rights reserved.</p>
            </div>
        </div>
    </footer>

    <a href="https://wa.me/<?php echo $whatsappNumberInternational; ?>" class="whatsapp-btn" target="_blank">
        <i class="ri-whatsapp-line"></i>
    </a>

    <script>
        // Language toggle functionality
        function toggleLanguage() {
            const langElements = document.querySelectorAll('.lang-fr, .lang-en');
            const quoteButtons = document.querySelectorAll('.quote-btn');
            
            langElements.forEach(element => {
                if (element.classList.contains('lang-fr')) {
                    element.style.display = element.style.display === 'none' ? 'inline' : 'none';
                } else if (element.classList.contains('lang-en')) {
                    element.style.display = element.style.display === 'none' ? 'inline' : 'none';
                }
            });
            
            quoteButtons.forEach(button => {
                if (button.classList.contains('lang-fr')) {
                    button.style.display = button.style.display === 'none' ? 'inline-block' : 'none';
                } else if (button.classList.contains('lang-en')) {
                    button.style.display = button.style.display === 'none' ? 'inline-block' : 'none';
                }
            });
        }
        
        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>
</html>