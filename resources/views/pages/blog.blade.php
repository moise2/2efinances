@extends('layouts.app')
@section('title','2ef - Blog')
@section('page-titre', 'Blog')

@section('content')

        @include('components.fileariane')

            <!-- Articles Grid Start -->
            <div class="container-xxl py-5">
                <div class="container py-5">
                    <div class="text-center">
                        <h6 class="text-primary text-uppercase fade-in">Nos Articles</h6>
                        <h1 class="mb-5 fade-in" style="text-transform: uppercase;">Découvrez nos derniers articles</h1>
                    </div>
                    <div class="row g-4">
                        @foreach($articles as $article)
                            <div class="col-md-6 col-lg-4">
                                <div class="article-item fade-in">
                                    <div class="article-img">
                                        <img src="{{ asset('storage/' . $article->image) }}" class="img-fluid" alt="{{ $article->titre }}">
                                    </div>
                                    <div class="article-content p-4">
                                        <h4>{{ $article->titre }}</h4>
                                        <p>{!! Str::limit($article->contenu, 100) !!}</p>
                                        <a href="{{ route('article.show', $article->id) }}" class="btn-read-more">
                                            Lire plus <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $articles->links() }}
                    </div>
                </div>
            </div>

<style>
/* Animation au chargement */
.fade-in {
    opacity: 0;
    transform: translateY(30px);
    transition: all 0.8s ease-in-out;
}
.fade-in.appear {
    opacity: 1;
    transform: translateY(0);
}

/* Design des articles */
.article-item {
    background: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.article-item:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

/* Image avec effet */
.article-img img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.3s ease-in-out;
}
.article-item:hover .article-img img {
    transform: scale(1.05);
}

/* Contenu */
.article-content {
    padding: 20px;
}
.article-content h4 {
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 10px;
}
.article-content p {
    color: #555;
    font-size: 14px;
    line-height: 1.6;
}

/* Bouton Lire plus */
.btn-read-more {
    display: inline-flex;
    align-items: center;
    color: #007bff;
    font-weight: bold;
    text-decoration: none;
    transition: all 0.3s ease;
}
.btn-read-more i {
    margin-left: 5px;
    transition: margin-left 0.3s ease;
}
.btn-read-more:hover i {
    margin-left: 10px;
}

/* Responsive */
@media (max-width: 768px) {
    .article-img img {
        height: 200px;
    }
}
</style>

<script>
// Animation au défilement
document.addEventListener("DOMContentLoaded", function () {
    let elements = document.querySelectorAll(".fade-in");
    let observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add("appear");
            }
        });
    }, { threshold: 0.2 });

    elements.forEach(el => observer.observe(el));
});
</script>


            <!-- Articles Grid End -->

        @endsection