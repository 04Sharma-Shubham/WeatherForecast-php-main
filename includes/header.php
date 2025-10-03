<header class="header">
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <a href="index.php">
                    <i class="fas fa-cloud-sun"></i>
                    <span>WeatherCast</span>
                </a>
            </div>
            <div class="nav-menu">
                <ul class="nav-links">
                    <li><a href="index.php" class="nav-link">Startseite</a></li>
                    <li><a href="why-us.php" class="nav-link">Funktionen</a></li>
                    <li><a href="pricing.php" class="nav-link">Preise</a></li>
                    <li><a href="reviews.php" class="nav-link">Bewertungen</a></li>
                    <li><a href="contact.php" class="nav-link">Kontakt</a></li>
                </ul>
                <a href="#pricing" class="btn btn-primary nav-cta">Loslegen</a>
            </div>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>
</header>

<!-- Loading Screen -->
<div id="loading-screen">
    <div class="loading-content">
        <i class="fas fa-cloud-sun loading-icon"></i>
        <div class="loading-text">WeatherCast</div>
        <div class="loading-spinner"></div>
    </div>
</div>

<!-- Cookie Popup -->
<div id="cookie-overlay" class="cookie-overlay">
    <div class="cookie-popup">
        <div class="cookie-header">
            <button class="cookie-close" id="cookie-close" aria-label="Close cookie popup">
                <i class="fas fa-times"></i>
            </button>
            <h2 class="cookie-title">
                <i class="fas fa-cookie-bite"></i>
                Cookie-Einstellungen
            </h2>
        </div>
        <div class="cookie-content">
            <p class="cookie-text">
                Wir verwenden Cookies, um Ihre Erfahrung auf unserer Website zu verbessern und personalisierte Inhalte anzubieten. 
                Durch die Nutzung unserer Website stimmen Sie der Verwendung von Cookies zu. 
                Weitere Informationen finden Sie in unserer Datenschutzerklärung.
            </p>
            <div class="cookie-buttons">
                <button class="cookie-btn cookie-btn-accept" id="cookie-accept">
                    Akzeptieren
                </button>
                <button class="cookie-btn cookie-btn-reject" id="cookie-reject">
                    Ablehnen
                </button>
            </div>
        </div>
    </div>
</div>
