<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WeatherCast - Genave Wettervorhersagen</title>
    <meta name="description" content="WeatherCast - Erhalten Sie Echtzeit-Wetterupdates und genaue Vorhersagen für jeden Ort weltweit.">
    <?php include 'includes/head.php'; ?>
     <!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/68df7606ac3c3519538e1921/1j6kea2p3';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <?php include 'includes/weather-api.php'; ?>

    <!-- Hero Section -->
    <?php
    // Default location: New York City
    $latitude = 40.7128;
    $longitude = -74.0060;
    $locationName = 'New York City';

    if (isset($_GET['city']) && !empty($_GET['city'])) {
        $coords = getCoordinates($_GET['city']);
        if ($coords) {
            $latitude = $coords['lat'];
            $longitude = $coords['lon'];
            $locationName = ucwords(strtolower($_GET['city']));
        } else {
            $locationName = "City not found: " . htmlspecialchars($_GET['city']);
        }
    }

    $weatherData = getWeatherData($latitude, $longitude);
    $currentWeather = $weatherData['current_weather'] ?? null;
    $daily = $weatherData['daily'] ?? null;
    ?>
    <section class="hero">
        <div class="hero-background">
            <img src="https://images.unsplash.com/photo-1504608524841-42fe6f032b4b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Weather Sky">
        </div>
        <div class="hero-overlay"></div>
        <div class="hero-content" id="weather-display">
            <div class="container">
                <h1 class="hero-title animate-on-scroll">Willkommen bei WeatherCast</h1>
                <p class="hero-subtitle animate-on-scroll">Genaue Wettervorhersagen und Echtzeit-Updates für jeden Ort</p>
                <?php if ($currentWeather): ?>
                <div class="weather-container animate-on-scroll">
                    <div class="current-weather">
                        <div class="weather-main">
                            <i class="<?php echo getWeatherIcon($currentWeather['weathercode']); ?> weather-icon"></i>
                            <div class="weather-info">
                                <div class="temperature"><?php echo round($currentWeather['temperature']); ?>°C</div>
                                <div class="condition"><?php echo getWeatherDescription($currentWeather['weathercode']); ?></div>
                                <div class="location"><?php echo $locationName; ?></div>
                            </div>
                        </div>
                        <div class="weather-details">
                            <div class="detail">
                                <i class="fas fa-wind"></i>
                                <span><?php echo $currentWeather['windspeed']; ?> km/h</span>
                            </div>
                            <div class="detail">
                                <i class="fas fa-tint"></i>
                                <span><?php echo $weatherData['hourly']['relative_humidity_2m'][0] ?? 'N/A'; ?>%</span>
                            </div>
                        </div>
                    </div>
                    <div class="forecast-section">
                        <h3>5-Tage-Vorhersage</h3>
                        <div class="forecast-grid">
                            <?php for ($i = 0; $i < min(5, count($daily['time'] ?? [])); $i++) { ?>
                            <div class="forecast-card">
                                <div class="forecast-day"><?php echo date('D j M', strtotime($daily['time'][$i])); ?></div>
                                <i class="<?php echo getWeatherIcon($daily['weathercode'][$i]); ?> forecast-icon"></i>
                                <div class="forecast-temps">
                                    <span class="high"><?php echo round($daily['temperature_2m_max'][$i]); ?>°</span>
                                    <span class="low"><?php echo round($daily['temperature_2m_min'][$i]); ?>°</span>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                <div class="hero-search animate-on-scroll">
                    <form method="GET" action="#weather-display">
                        <input type="text" name="city" placeholder="Stadtname eingeben..." required>
                        <button type="submit" class="btn btn-primary">Wetter abrufen</button>
                    </form>
                </div>
                <div class="hero-buttons animate-on-scroll">
                    <a href="#pricing" class="btn btn-primary">Loslegen</a>
                    <a href="#about" class="btn btn-secondary">Mehr erfahren</a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section about">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">Über WeatherCast</h2>
                <p class="section-subtitle animate-on-scroll">Ihre zuverlässige Quelle für genaue Wetterinformationen</p>
            </div>
            <div class="about-content">
                <div class="about-text animate-on-scroll">
                    <h3>Warum WeatherCast wählen?</h3>
                    <p>Wir bieten genaue, Echtzeit-Wettervorhersagen, die von fortschrittlichen meteorologischen Daten unterstützt werden. Unsere Plattform liefert umfassende Wetterinformationen, um Ihnen zu helfen, Ihren Tag mit Zuversicht zu planen.</p>
                    <div class="about-features">
                        <div class="feature-item">
                            <i class="fas fa-cloud-sun"></i>
                            <span>Echtzeit-Wetterupdates</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-map-marked-alt"></i>
                            <span>Weltweite Standortabdeckung</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-chart-line"></i>
                            <span>7-Tage-detaillierte Vorhersagen</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-bell"></i>
                            <span>Wetterwarnungen und Benachrichtigungen</span>
                        </div>
                    </div>
                </div>
                <div class="about-image animate-on-scroll">
                    <img src="https://images.unsplash.com/photo-1504608524841-42fe6f032b4b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="WeatherCast Dashboard">
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="section services">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">Unsere Dienstleistungen</h2>
                <p class="section-subtitle animate-on-scroll">Umfassende Wetterinformationen für jeden Bedarf</p>
            </div>
            <div class="services-grid">
                <div class="service-card animate-on-scroll">
                    <div class="service-icon">
                        <i class="fas fa-cloud-sun"></i>
                    </div>
                    <h3>Aktuelles Wetter</h3>
                    <p>Erhalten Sie Echtzeit-Wetterbedingungen einschließlich Temperatur, Luftfeuchtigkeit und Windgeschwindigkeit.</p>
                </div>
                <div class="service-card animate-on-scroll">
                    <div class="service-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3>7-Tage-Vorhersage</h3>
                    <p>Planen Sie voraus mit detaillierten Wettervorhersagen für die nächste Woche.</p>
                </div>
                <div class="service-card animate-on-scroll">
                    <div class="service-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h3>Weltweite Abdeckung</h3>
                    <p>Greifen Sie auf Wetterdaten für Standorte weltweit mit präzisen Koordinaten zu.</p>
                </div>
                <div class="service-card animate-on-scroll">
                    <div class="service-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h3>Wetterwarnungen</h3>
                    <p>Erhalten Sie Benachrichtigungen über schwere Wetterbedingungen und wichtige Updates.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section class="section reviews">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title animate-on-scroll">Was unsere Nutzer sagen</h2>
                <p class="section-subtitle animate-on-scroll">Echte Erfahrungen von Wetterbegeisterten</p>
            </div>
            <div class="reviews-grid">
                <div class="review-card animate-on-scroll">
                    <div class="review-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="review-text">"WeatherCast ist meine erste Wahl für genaue Vorhersagen. Die Echtzeit-Updates haben mir geholfen, meine Outdoor-Aktivitäten perfekt zu planen. Sehr empfehlenswert!"</p>
                    <div class="review-info">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Sarah Johnson">
                        <div>
                            <h4>Sarah Johnson</h4>
                            <span>Nutzer seit 2 Jahren</span>
                        </div>
                    </div>
                </div>
                <div class="review-card animate-on-scroll">
                    <div class="review-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="review-text">"Die 7-Tage-Vorhersage ist unglaublich detailliert und genau. Ich benutze sie für Reiseplanung und sie hat mich nie im Stich gelassen. Tolle App!"</p>
                    <div class="review-info">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Mike Chen">
                        <div>
                            <h4>Mike Chen</h4>
                            <span>Nutzer seit 1 Jahr</span>
                        </div>
                    </div>
                </div>
                <div class="review-card animate-on-scroll">
                    <div class="review-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="review-text">"Als jemand, der häufig reist, ist WeatherCasts weltweite Abdeckung unschätzbar. Die Warnungen halten mich bei schwerem Wetter sicher."</p>
                    <div class="review-info">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Emily Davis">
                        <div>
                            <h4>Emily Davis</h4>
                            <span>Nutzer seit 6 Monaten</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section cta">
        <div class="container">
            <div class="cta-content animate-on-scroll">
                <h2>Bereit, wetterbereit zu bleiben?</h2>
                <p>Treten Sie WeatherCast heute bei und erhalten Sie genaue Vorhersagen für jeden Ort weltweit.</p>
                <a href="#contact" class="btn btn-primary">Jetzt starten</a>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/script.js"></script>
</body>
</html>
