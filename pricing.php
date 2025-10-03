<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preise - WeatherCast</title>
    <meta name="description" content="Wählen Sie den perfekten Wetterdaten-Plan bei WeatherCast. Flexible Preisoptionen für alle Wetterinformationsbedürfnisse.">
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="hero-background">
            <img src="https://images.unsplash.com/photo-1504608524841-42fe6f032b4b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="WeatherCast Pricing">
        </div>
        <div class="hero-overlay"></div>
        <div class="page-hero-content">
            <h1 class="page-hero-title">Preispläne</h1>
            <p class="page-hero-subtitle">Wählen Sie den perfekten Plan für Ihre Wetterdatenbedürfnisse</p>
            <nav class="breadcrumb">
                <a href="index.php">Startseite</a>
                <span>/</span>
                <span>Preise</span>
            </nav>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="section pricing">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Wählen Sie Ihren Plan</h2>
                <p class="section-subtitle">Flexible Preisoptionen für jeden Wetterdatenbedarf</p>
            </div>

            <div class="pricing-grid">
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3>Kostenlos</h3>
                        <div class="price">
                            <span class="currency">€</span>
                            <span class="amount">0</span>
                            <span class="period">/Monat</span>
                        </div>
                        <p>Perfekt für gelegentliche Nutzer</p>
                    </div>
                    <div class="pricing-features">
                        <ul>
                            <li><i class="fas fa-check"></i> Aktuelles Wetter</li>
                            <li><i class="fas fa-check"></i> 3-Tage-Vorhersage</li>
                            <li><i class="fas fa-check"></i> Grundlegende Warnungen</li>
                            <li><i class="fas fa-times"></i> Historische Daten</li>
                            <li><i class="fas fa-times"></i> API-Zugang</li>
                            <li><i class="fas fa-times"></i> Benutzerdefinierte Standorte</li>
                        </ul>
                    </div>
                    <a href="#contact" class="btn btn-primary">Loslegen</a>
                </div>

                <div class="pricing-card featured">
                    <div class="pricing-badge">Beliebteste</div>
                    <div class="pricing-header">
                        <h3>Basic</h3>
                        <div class="price">
                            <span class="currency">€</span>
                            <span class="amount">9</span>
                            <span class="period">/Monat</span>
                        </div>
                        <p>Beste Wert für regelmäßige Wetterüberprüfung</p>
                    </div>
                    <div class="pricing-features">
                        <ul>
                            <li><i class="fas fa-check"></i> Aktuelles Wetter</li>
                            <li><i class="fas fa-check"></i> 7-Tage-Vorhersage</li>
                            <li><i class="fas fa-check"></i> Wetterwarnungen</li>
                            <li><i class="fas fa-check"></i> Historische Daten</li>
                            <li><i class="fas fa-times"></i> API-Zugang</li>
                            <li><i class="fas fa-times"></i> Benutzerdefinierte Standorte</li>
                        </ul>
                    </div>
                    <a href="#contact" class="btn btn-primary">Loslegen</a>
                </div>

                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3>Pro</h3>
                        <div class="price">
                            <span class="currency">€</span>
                            <span class="amount">29</span>
                            <span class="period">/Monat</span>
                        </div>
                        <p>Ultimative Wettererfahrung</p>
                    </div>
                    <div class="pricing-features">
                        <ul>
                            <li><i class="fas fa-check"></i> Aktuelles Wetter</li>
                            <li><i class="fas fa-check"></i> 7-Tage-Vorhersage</li>
                            <li><i class="fas fa-check"></i> Wetterwarnungen</li>
                            <li><i class="fas fa-check"></i> Historische Daten</li>
                            <li><i class="fas fa-check"></i> API-Zugang</li>
                            <li><i class="fas fa-check"></i> Unbegrenzte Standorte</li>
                        </ul>
                    </div>
                    <a href="#contact" class="btn btn-primary">Loslegen</a>
                </div>
            </div>

            <div class="pricing-note">
                <p>Alle Pläne beinhalten eine 14-tägige kostenlose Testversion. Keine langfristigen Verträge erforderlich. Jederzeit kündbar.</p>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section faq">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Häufig gestellte Fragen</h2>
                <p class="section-subtitle">Alles, was Sie über unsere Mitgliedschaften wissen müssen</p>
            </div>

            <div class="faq-grid">
                <div class="faq-item">
                    <h3>Kann ich mein Abonnement pausieren?</h3>
                    <p>Ja, Sie können Ihr Abonnement bis zu 3 Monate pro Jahr ohne zusätzliche Kosten pausieren.</p>
                </div>
                <div class="faq-item">
                    <h3>Gibt es Einrichtungsgebühren?</h3>
                    <p>Keine Einrichtungsgebühren! Ihre erste Monatszahlung deckt die Aktivierungsgebühr ab.</p>
                </div>
                <div class="faq-item">
                    <h3>Kann ich mein Konto teilen?</h3>
                    <p>Konten sind für individuelle Nutzung. Der Pro-Plan erlaubt Zugriff auf mehrere Geräte.</p>
                </div>
                <div class="faq-item">
                    <h3>Welche Zahlungsmethoden akzeptieren Sie?</h3>
                    <p>Wir akzeptieren Kreditkarten, Debitkarten und digitale Zahlungen. Banküberweisungen verfügbar für Jahrespläne.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section cta">
        <div class="container">
            <div class="cta-content">
                <h2>Bereit, wetterinformiert zu bleiben?</h2>
                <p>Treten Sie WeatherCast heute bei und erhalten Sie genaue Vorhersagen mit unserem zuverlässigen Service.</p>
                <a href="#contact" class="btn btn-primary">Kostenlose Testversion starten</a>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/script.js"></script>
</body>
</html>
