    <!-- Navbar Start -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow border-top border-5 border-primary sticky-top p-0">
    <a href="{{ route('accueil') }}" class="navbar-brand bg-primary d-flex align-items-center px-4 px-lg-5">
        <img class="img-fluid" src="img/logo-2efinances.png" style="width: 220px; border-image-width: 20%;" alt="2-efinances">
    </a>
    <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto p-4 p-lg-0">
            <a href="{{ route('accueil') }}" class="nav-item nav-link active">Accueil</a>
            <a href="{{ url('/apropos') }}" class="nav-item nav-link">À propos</a>
            <a href="{{ url('/services') }}" class="nav-item nav-link">Services</a>
            <!-- <div class="nav-item dropdown"> -->
            <a href="{{ url('/portfolio') }}" class="nav-item nav-link">Portfolio</a>
            <!-- </div> -->
            <a href="{{ route('contact') }}" class="nav-item nav-link">Contact</a>
            <a  style="font-weight: bold;" href="{{ route('articles.index') }}" class="nav-item nav-link">Blog</a>
        </div>
        <h4 class="m-0 pe-lg-5 d-none d-lg-block" style="font-weight: 400px; font-size: 25px;">
            <i  class="fa fa-headphones text-primary me-3"></i>+228 22257299 / +228 22257699
        </h4>
    </div>
</nav>

    <!-- Navbar End -->