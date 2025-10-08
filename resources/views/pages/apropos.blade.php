@extends('layouts.app')
@section('title','2ef - A propos')
@section('page-titre', 'À Propos')

@section('content')

        @include('components.fileariane')

        <!-- Mission & Vision Start -->
            <div class="container-fluid py-5 px-lg-0">
                <div class="container py-5 px-lg-0">
                    <div class="row g-4">
                        <!-- Mission -->
                        <div class="col-md-6">
                            <div class="position-relative mission-vision-card">
                                <img class="img-fluid w-100 h-100" src="img/mission.jpeg" alt="Notre Mission">
                                <div class="overlay">
                                    <h2 class="text-white fw-bold title">Notre Mission</h2>
                                    <p class="text-white content">Offrir des solutions financières stratégiques et adaptées, permettant à chacun d’optimiser ses ressources et d’atteindre ses objectifs en toute confiance.</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Vision -->
                        <div class="col-md-6">
                            <div class="position-relative mission-vision-card">
                                <img class="img-fluid w-100 h-100" src="img/vision.jpeg" alt="Notre Vision">
                                <div class="overlay">
                                    <h2 class="text-white fw-bold title">Notre Vision</h2>
                                    <p class="text-white content">Devenir le partenaire de référence en gestion financière, en offrant une approche innovante, accessible et performante pour tous.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <!-- Mission & Vision End -->

            <style>
            /* Styles des cartes Mission & Vision */
            .mission-vision-card {
                height: 350px;
                overflow: hidden;
                border-radius: 10px;
                position: relative;
            }

            /* Image */
            .mission-vision-card img {
                object-fit: cover;
                width: 100%;
                height: 100%;
                transition: transform 0.3s ease-in-out;
            }

            /* Effet de zoom sur l'image */
            .mission-vision-card:hover img {
                transform: scale(1.05);
            }

            /* Dégradé visible en permanence */
            .mission-vision-card .overlay {
                position: absolute;
                bottom: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(to bottom, rgba(0, 55, 140, 0.8), rgba(0, 55, 140, 0.2));
                color: white;
                padding: 30px;
                display: flex;
                flex-direction: column;
                justify-content: flex-end;
            }

            /* Titres plus grands */
            .title {
                font-size: 28px;
                margin-bottom: 10px;
                transition: color 0.3s ease-in-out, transform 0.3s ease-in-out;
            }

            /* Contenu */
            .content {
                font-size: 20px;
                transition: transform 0.3s ease-in-out;
            }

            /* Nouvelle animation au survol */
            .mission-vision-card:hover .title {
                color: #ffcc00; /* Changement de couleur */
                transform: translateY(-5px);
            }

            .mission-vision-card:hover .content {
                transform: translateY(-3px);
            }
            </style>





    <!-- Fact Start -->
<div class="experience-section">
    <div class="container">
        <div class="row align-items-center">
            <!-- Texte et Argumentaire -->
            <div class="col-lg-6 text-content">
                <h6 class="text-secondary text-uppercase mb-3">Notre Expertise</h6>
                <h1 class="mb-4 text-gradient">25 ans d'expérience en gestion financière</h1>
                <p class="mb-4">
                    Depuis 25 ans, <strong>2E-Finances</strong> accompagne les entreprises et les particuliers dans 
                    l’optimisation de leur gestion financière grâce à des stratégies innovantes et adaptées à chaque profil.
                </p>
                <ul class="feature-list">
                    <li><i class="fas fa-check-circle"></i> Plus de <span class="counter" data-target="500" style="margin: 0 10px;">0</span> clients satisfaits</li>
                    <li><i class="fas fa-check-circle"></i> Stratégies d’investissement innovantes</li>
                    <li><i class="fas fa-check-circle"></i> Un accompagnement sur-mesure</li>
                </ul>
            </div>

            <!-- Mise en avant des 25 ans avec une image -->
            <div class="col-lg-6 image-container">
                <div class="image-overlay">
                    <h1 class="animated-number" id="experience-counter">0</h1>
                    <p class="years-text">Ans d'Expérience</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Section avec image de fond */
.experience-section {
    position: relative;
    background: linear-gradient(to bottom, #002F6C, #004F9E);
    color: #fff;
    padding: 80px 0;
    overflow: hidden;
}

/* Texte et puces */
.text-content {
    color: white;
}

.text-gradient {
    background: linear-gradient(to right, #00c3ff, #00f3ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.feature-list {
    list-style: none;
    padding: 0;
}

.feature-list li {
    font-size: 18px;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
}

.feature-list i {
    color: #00f3ff;
    margin-right: 10px;
    font-size: 20px;
}

/* Espacement pour le chiffre 500 */
.counter {
    margin: 0 10px;
    font-weight: bold;
}

/* Icône téléphone */
.contact-info {
    display: flex;
    align-items: center;
    margin-top: 20px;
}

.phone-icon {
    font-size: 30px;
    color: #00f3ff;
    margin-right: 10px;
    background: rgba(0, 195, 255, 0.2);
    padding: 15px;
    border-radius: 50%;
}

/* Bloc image */
.image-container {
    position: relative;
    height: 350px;
    background: url('https://source.unsplash.com/600x400/?business,finance') center/cover;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 20px;
    box-shadow: 0 0 20px rgba(0, 195, 255, 0.3);
}

/* Overlay avec le chiffre animé */
.image-overlay {
    background: rgba(0, 0, 0, 0.75); /* Opacité augmentée */
    padding: 60px; /* Augmentation de la zone sombre */
    text-align: center;
    border-radius: 20px;
}

.animated-number {
    font-size: 90px;
    color: #00c3ff;
    text-shadow: 0 0 10px #00c3ff;
    font-weight: bold;
}

/* Agrandissement du texte "Ans d'Expérience" */
.years-text {
    font-size: 28px;
    font-weight: bold;
    text-transform: uppercase;
    letter-spacing: 2px;
}

/* Animation au survol */
.image-container:hover .image-overlay {
    transform: scale(1.05);
    transition: all 0.3s ease-in-out;
}
</style>

<script>
// Animation du compteur
document.addEventListener("DOMContentLoaded", function() {
    function animateCounter(id, target, speed) {
        let counter = document.getElementById(id);
        let count = 0;
        
        function updateCounter() {
            if (count < target) {
                count++;
                counter.innerText = count;
                setTimeout(updateCounter, speed);
            }
        }

        updateCounter();
    }

    animateCounter("experience-counter", 25, 50);

    // Pour les valeurs des puces
    document.querySelectorAll(".counter").forEach(counter => {
        let target = counter.getAttribute("data-target");
        let count = 0;
        
        function updateCounter() {
            if (count < target) {
                count++;
                counter.innerText = count;
                setTimeout(updateCounter, 20);
            }
        }

        updateCounter();
    });
});
</script>

<!-- Fact End -->

    
<!-- Organigramme Start -->
<div class="container-xxl py-5">
    <div class="container py-5 text-center">
        <!-- Titre de la section -->
        <h6 class="text-secondary text-uppercase mb-4">Organigramme de 2E-FINANCES</h6>
        <h1 class="mb-5">Notre Organigramme</h1>

        <!-- Image avec animation -->
        <div class="wow fadeInUp" data-wow-delay="0.1s">
            <img class="img-fluid" src="img/ORGANIGRAMME_2EF.png" alt="Organigramme 2E-FINANCES" style="max-width: 100%; height: auto;">
        </div>
    </div>
</div>
<!-- Organigramme End -->

<!-- Animation CSS -->
<style>
    /* Animation de l'image */
    .wow {
        visibility: hidden;
    }

    .wow.fadeInUp {
        animation-name: fadeInUp;
        animation-duration: 1s;
        animation-timing-function: ease-out;
        animation-fill-mode: both;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translate3d(0, 20px, 0);
        }
        to {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }
    }
</style>

<!-- WOW.js pour l'animation -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/wow.js/1.1.2/wow.min.js"></script>
<script>
    new WOW().init();
</script>


@endsection