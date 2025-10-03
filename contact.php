<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontaktieren Sie uns - WeatherCast</title>
    <meta name="description" content="Nehmen Sie Kontakt mit WeatherCast auf. Kontaktieren Sie uns für Wetterdaten-Anfragen, API-Zugang oder Fragen zu unseren Wetterdiensten.">
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="hero-background">
            <img src="https://images.unsplash.com/photo-1504608524841-42fe6f032b4b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="WeatherCast Contact">
        </div>
        <div class="hero-overlay"></div>
        <div class="page-hero-content">
            <h1 class="page-hero-title">Kontaktieren Sie uns</h1>
            <p class="page-hero-subtitle">Nehmen Sie Kontakt mit unseren Wetterexperten auf</p>
            <nav class="breadcrumb">
                <a href="index.php">Startseite</a>
                <span>/</span>
                <span>Kontakt</span>
            </nav>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="section contact">
        <div class="container">
            <div class="contact-content">
                <div class="contact-info">
                    <h2>Kontakt aufnehmen</h2>
                    <p>Bereit, genaue Wetterdaten zu erhalten? Kontaktieren Sie uns heute, um mehr über unsere Dienstleistungen und API-Zugang zu erfahren.</p>

                    <div class="contact-details">
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h3>E-Mail</h3>
                                <p>info@weathercast.com</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <h3>Öffnungszeiten</h3>
                                <p>Mo-Fr: 9:00 - 18:00 Uhr<br>Sa-So: 10:00 - 16:00 Uhr</p>
                            </div>
                        </div>
                    </div>

                    <div class="social-links">
                        <h3>Folgen Sie uns</h3>
                        <div class="social-icons">
                            <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>

                <div class="contact-form-container">
                    <form class="contact-form" action="#" method="POST">
                        <h3>Senden Sie uns eine Nachricht</h3>
                        <div class="form-group">
                            <input type="text" name="name" placeholder="Ihr Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" placeholder="Ihre E-Mail" required>
                        </div>
                        <div class="form-group">
                            <input type="tel" name="phone" placeholder="Ihre Telefonnummer">
                        </div>
                        <div class="form-group">
                            <select name="subject" required>
                                <option value="">Betreff auswählen</option>
                                <option value="api-access">API-Zugang</option>
                                <option value="data-inquiry">Wetterdaten-Anfrage</option>
                                <option value="partnership">Partnerschaft</option>
                                <option value="support">Technischer Support</option>
                                <option value="general">Allgemeine Anfrage</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <textarea name="message" placeholder="Ihre Nachricht" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Nachricht senden</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/script.js"></script>
</body>
</html>
