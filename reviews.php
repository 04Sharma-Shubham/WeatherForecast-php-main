<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nutzerbewertungen - WeatherCast</title>
    <meta name="description" content="Lesen Sie, was unsere Nutzer über WeatherCast sagen. Echte Bewertungen von Wetterbegeisterten, die sich auf unsere genauen Vorhersagen verlassen.">
    <?php include 'includes/head.php'; ?>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Page Hero -->
    <section class="page-hero">
        <div class="hero-background">
            <img src="https://images.unsplash.com/photo-1504608524841-42fe6f032b4b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="WeatherCast Reviews">
        </div>
        <div class="hero-overlay"></div>
        <div class="page-hero-content">
            <h1 class="page-hero-title">Nutzerbewertungen</h1>
            <p class="page-hero-subtitle">Echte Erfahrungen von Wetterbegeisterten</p>
            <nav class="breadcrumb">
                <a href="index.php">Startseite</a>
                <span>/</span>
                <span>Bewertungen</span>
            </nav>
        </div>
    </section>

    <!-- Reviews Stats -->
    <section class="section reviews-stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">4.9</div>
                    <div class="stat-stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p>Durchschnittliche Bewertung</p>
                </div>
                <div class="stat-item">
                    <div class="stat-number">1000+</div>
                    <p>Zufriedene Nutzer</p>
                </div>
                <div class="stat-item">
                    <div class="stat-number">99%</div>
                    <p>Genauigkeitsrate</p>
                </div>
                <div class="stat-item">
                    <div class="stat-number">200+</div>
                    <p>Erfolgsgeschichten</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section class="section reviews">
        <div class="container">
            <div class="reviews-controls">
                <div class="filter-buttons">
                    <button class="filter-btn active" data-filter="all">Alle Bewertungen</button>
                    <button class="filter-btn" data-filter="accuracy">Genauigkeit</button>
                    <button class="filter-btn" data-filter="reliability">Zuverlässigkeit</button>
                    <button class="filter-btn" data-filter="ease-of-use">Benutzerfreundlichkeit</button>
                </div>
            </div>

            <div class="reviews-grid">
                <div class="review-card" data-category="accuracy">
                    <div class="review-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="review-text">"Die Vorhersagen von WeatherCast sind unglaublich genau! Ich habe meinen Strandurlaub basierend auf ihren Vorhersagen geplant und hatte die ganze Zeit perfektes Wetter. Keine Überraschungen!"</p>
                    <div class="review-info">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=80&q=80" alt="Sarah Johnson">
                        <div>
                            <h4>Sarah Johnson</h4>
                            <span>Nutzer seit 2 Jahren</span>
                        </div>
                    </div>
                    <div class="review-tags">
                        <span class="tag">Genauigkeit</span>
                        <span class="tag">Planung</span>
                    </div>
                </div>

                <div class="review-card" data-category="reliability">
                    <div class="review-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="review-text">"WeatherCast lässt mich nie im Stich! Ob plötzliche Sturmwarnungen oder tägliche Vorhersagen, ich kann mich immer auf ihren zuverlässigen Service verlassen. Es ist meine bevorzugte Wetter-App geworden."</p>
                    <div class="review-info">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Mike Chen">
                        <div>
                            <h4>Mike Chen</h4>
                            <span>Nutzer seit 1 Jahr</span>
                        </div>
                    </div>
                    <div class="review-tags">
                        <span class="tag">Zuverlässigkeit</span>
                        <span class="tag">Warnungen</span>
                    </div>
                </div>

                <div class="review-card" data-category="ease-of-use">
                    <div class="review-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="review-text">"WeatherCast ist so einfach zu bedienen! Die Benutzeroberfläche ist sauber, die Suche ist schnell, und ich kann schnell das Wetter für jeden Ort überprüfen. Perfekt für beschäftigte Menschen wie mich."</p>
                    <div class="review-info">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Emily Davis">
                        <div>
                            <h4>Emily Davis</h4>
                            <span>Nutzer seit 6 Monaten</span>
                        </div>
                    </div>
                    <div class="review-tags">
                        <span class="tag">Benutzerfreundlichkeit</span>
                        <span class="tag">Benutzeroberfläche</span>
                    </div>
                </div>

                <div class="review-card" data-category="accuracy">
                    <div class="review-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="review-text">"Als Pilot sind genaue Wetterinformationen entscheidend für die Flugplanung. Die detaillierten Vorhersagen und Echtzeit-Updates von WeatherCast haben mich nie im Stich gelassen. Sehr empfohlen für die Luftfahrt!"</p>
                    <div class="review-info">
                        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="Lisa Rodriguez">
                        <div>
                            <h4>Lisa Rodriguez</h4>
                            <span>Nutzer seit 1,5 Jahren</span>
                        </div>
                    </div>
                    <div class="review-tags">
                        <span class="tag">Genauigkeit</span>
                        <span class="tag">Luftfahrt</span>
                    </div>
                </div>

                <div class="review-card" data-category="reliability">
                    <div class="review-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="review-text">"Die Warnungen von WeatherCast haben mein Geschäft gerettet! Ich veranstalte Outdoor-Events und ihre schweren Wetterwarnungen geben mir Zeit, Entscheidungen zu treffen. Der Service ist unglaublich zuverlässig."</p>
                    <div class="review-info">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="David Wilson">
                        <div>
                            <h4>David Wilson</h4>
                            <span>Nutzer seit 8 Monaten</span>
                        </div>
                    </div>
                    <div class="review-tags">
                        <span class="tag">Zuverlässigkeit</span>
                        <span class="tag">Geschäft</span>
                    </div>
                </div>

                <div class="review-card" data-category="ease-of-use">
                    <div class="review-rating">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p class="review-text">"Die globale Suchfunktion ist fantastisch! Ich kann das Wetter für jede Stadt weltweit sofort überprüfen. Die App ist intuitiv und funktioniert perfekt auf all meinen Geräten."</p>
                    <div class="review-info">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&q=80" alt="James Brown">
                        <div>
                            <h4>James Brown</h4>
                            <span>Nutzer seit 1 Jahr</span>
                        </div>
                    </div>
                    <div class="review-tags">
                        <span class="tag">Benutzerfreundlichkeit</span>
                        <span class="tag">Global</span>
                    </div>
                </div>
            </div>

            <div class="reviews-pagination">
                <button class="btn btn-secondary" id="load-more">Mehr Bewertungen laden</button>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section cta">
        <div class="container">
            <div class="cta-content">
                <h2>Bereit, WeatherCast zu erleben?</h2>
                <p>Treten Sie Tausenden zufriedenen Nutzern bei und erhalten Sie genaue Wettervorhersagen heute.</p>
                <a href="pricing.php" class="btn btn-primary">Pläne anzeigen</a>
            </div>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/script.js"></script>
    <script>
        // Animate counters
        function animateCounter(element, target, duration = 2000) {
            const start = 0;
            const startTime = performance.now();

            function updateCounter(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);

                // Easing function for smooth animation
                const easeOutQuart = 1 - Math.pow(1 - progress, 4);
                const current = Math.floor(start + (target - start) * easeOutQuart);

                element.textContent = target.toString().includes('+') ? current + '+' :
                                    target.toString().includes('%') ? current + '%' :
                                    target.toString().includes('.') ? current.toFixed(1) : current;

                if (progress < 1) {
                    requestAnimationFrame(updateCounter);
                }
            }

            requestAnimationFrame(updateCounter);
        }

        // Intersection Observer for counter animation
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const statNumbers = entry.target.querySelectorAll('.stat-number');
                    statNumbers.forEach(stat => {
                        const targetText = stat.textContent;
                        const target = parseFloat(targetText.replace(/[^\d.]/g, ''));
                        animateCounter(stat, target);
                    });
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        // Observe the stats section
        const statsSection = document.querySelector('.reviews-stats');
        if (statsSection) {
            observer.observe(statsSection);
        }

        // Review filtering functionality
        const filterBtns = document.querySelectorAll('.filter-btn');
        const reviewCards = document.querySelectorAll('.review-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                filterBtns.forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                btn.classList.add('active');

                const filterValue = btn.dataset.filter;

                reviewCards.forEach(card => {
                    if (filterValue === 'all' || card.dataset.category === filterValue) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });

        // Load more functionality
        let visibleCount = 6;
        const loadMoreBtn = document.getElementById('load-more');

        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', () => {
                const hiddenCards = Array.from(reviewCards).filter(card => card.style.display === 'none' || !card.style.display);

                for (let i = 0; i < 3 && i < hiddenCards.length; i++) {
                    hiddenCards[i].style.display = 'block';
                }

                if (document.querySelectorAll('.review-card[style*="display: none"]').length === 0) {
                    loadMoreBtn.style.display = 'none';
                }
            });
        }

        // Initially hide reviews beyond the first 6
        const reviews = Array.from(reviewCards);
        reviews.forEach((card, index) => {
            if (index >= visibleCount) {
                card.style.display = 'none';
            }
        });
    </script>
</body>
</html>
