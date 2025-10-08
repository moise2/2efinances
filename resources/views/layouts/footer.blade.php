    <!-- Footer Start -->

    <div class="container-fluid bg-dark text-light footer pt-5 wow fadeIn" data-wow-delay="0.1s" style="margin-top: 6rem;">
    <div class="container py-5">
        <div class="row g-5">
            <!-- Colonne Contact -->
            <div class="col-lg-4 col-md-6">
                <h4 class="text-light mb-4">Contact</h4>
                <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>Adresse de votre entreprise</p>
                <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+228 22257299 / +228 22257699</p>
                <p class="mb-2"><i class="fa fa-envelope me-3"></i>
                    <a href="mailto:2efinances@2efinances.org" class="text-light">2efinances@2efinances.org</a>
                </p>
            </div>

            <!-- Colonne Navigation en 2 colonnes -->
            <div class="col-lg-4 col-md-6">
                <h4 class="text-light mb-4">Navigation</h4>
                <div class="row">
                    <div class="col-6">
                        <a class="btn btn-link" href="{{ route('accueil') }}">Accueil</a>
                        <a class="btn btn-link" href="{{ route('articles.index') }}">Blog</a>
                        <a class="btn btn-link" href="{{ route('contact') }}">Contact</a>
                    </div>
                    <div class="col-6">
                        <a class="btn btn-link" href="/services">Services</a>
                        <a class="btn btn-link" href="/portfolio">Portfolio</a>
                        <a class="btn btn-link" href="/apropos">À Propos</a>
                    </div>
                </div>
            </div>

            <!-- Colonne Réseaux sociaux -->
            <div class="col-lg-4 col-md-6">
                <h4 class="text-light mb-4">Suivez-nous</h4>
                <div class="d-flex">
                    <a class="btn btn-outline-light btn-social me-2" href="#"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-light btn-social me-2" href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-outline-light btn-social" href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="container text-center mt-4">
        <p class="mb-0">&copy; 2024 <a class="border-bottom" href="{{ route('accueil') }}">2E-FINANCES</a>. Tous droits réservés.</p>
    </div>
</div>


    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-0 back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Libraries JavaScript -->
    <script src="{{ asset('lib/wow/wow.min.js') }}"></script>
    <script src="{{ asset('lib/easing/easing.min.js') }}"></script>
    <script src="{{ asset('lib/waypoints/waypoints.min.js') }}"></script>
    <script src="{{ asset('lib/counterup/counterup.min.js') }}"></script>
    <script src="{{ asset('lib/owlcarousel/owl.carousel.min.js') }}"></script>

    <!-- Template JavaScript -->
    <script src="{{ asset('js/main.js') }}"></script>
