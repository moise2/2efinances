@extends('layouts.app')
@section('title','2ef - blog')
@section('page-titre', $article->titre)

@section('content')
@include('components.fileariane')

<div id="blog-page" class="container py-5">
    <div class="row">
        <!-- Navigation gauche -->
        <aside class="col-lg-3 col-md-4 mb-5">
            <div class="sidebar shadow-sm border rounded p-3 bg-white">
                <h4 class="text-center text-primary mb-4">Navigation</h4>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item"><a href="{{ route('accueil') }}" class="text-dark">Accueil</a></li>
                    <li class="list-group-item"><a href="{{ url('/apropos') }}" class="text-dark">A propos</a></li>
                    <li class="list-group-item"><a href="{{ url('/services') }}" class="text-dark">Services</a></li>
                    <li class="list-group-item"><a href="{{ url('/portfolio') }}" class="text-dark">Portfolio</a></li>
                    <li class="list-group-item"><a href="{{ route('articles.index') }}" class="text-dark">Blog</a></li>
                    <li class="list-group-item"><a href="{{ route('contact') }}" class="text-dark">Contact</a></li>
                </ul>
            </div>

            <!-- Abonnement -->
            <div class="mt-4 p-3 border rounded shadow-sm bg-white text-center">
                <h5 class="text-secondary mb-4">Recevez nos mises à jour</h5>
                <form action="{{ route('abonne.ajouter') }}" method="POST">
                    @csrf
                    <input type="email" name="email" class="form-control mb-3" placeholder="Votre email" required>
                    <button type="submit" class="btn btn-danger w-100">S'abonner</button>
                </form>
                <footer class="card-footer bg-light text-center mt-4">
                    <button class="btn btn-outline-danger" id="like-btn" data-id="{{ $article->id }}">
                     J'aime (<span id="like-count">{{ $article->likes }}</span>)
                    </button>
                    <div class="mt-3">
                        <h6>Partager :</h6>
                        <a href="#" class="btn btn-outline-primary btn-sm mx-1 share-btn" data-platform="facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="btn btn-outline-primary btn-sm mx-1 share-btn" data-platform="linkedin"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="btn btn-outline-success btn-sm mx-1 share-btn" data-platform="whatsapp"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </footer>
            </div>
        </aside>

        <!-- Contenu principal du blog -->
        <main class="col-lg-9 col-md-8">
            <article class="card shadow-sm border rounded">
                <header class="card-header bg-primary text-white text-center py-4">
                    <h2 class="mb-0" style="color: white;">{{ $article->titre }}</h2>
                    <p class="mb-0">Publié le {{ date('d M Y', strtotime($article->date_publication)) }} par {{ $article->auteur }}</p>
                </header>
                <img src="{{ asset('storage/' . $article->image) }}" alt="Image de l'article" class="img-fluid rounded-top">
                    <div class="card-body">
                       <p class="text-justify">{!! $article->contenu !!}</p>
                    </div>
            </article>

            <!-- Section Commentaires -->
            <section class="mt-5">
                <h4 class="mb-4">Commentaires</h4>
                @foreach($article->commentaires as $commentaire)
                    <div class="comment mb-3 p-3 border rounded bg-white">
                        <p><strong>{{ $commentaire->nom }}</strong> - <small>Publié le {{ date('d M Y', strtotime($commentaire->date_publication)) }}</small></p>
                        <p>{{ $commentaire->contenu }}</p>
                    </div>
                @endforeach

                <form action="{{ route('commentaire.ajouter', $article->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nom" class="form-label">Nom</label>
                        <input type="text" name="nom" id="nom" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="contenu" class="form-label">Commentaire</label>
                        <textarea name="contenu" id="contenu" class="form-control" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Ajouter un commentaire</button>
                </form>
            </section>
        </main>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const likeBtn = document.getElementById("like-btn");
    const likeCount = document.getElementById("like-count");
    const articleId = likeBtn.getAttribute("data-id");
    let liked = localStorage.getItem("liked_" + articleId) === "true";

    function updateLikeUI() {
        likeBtn.classList.toggle("btn-danger", liked);
        likeBtn.classList.toggle("btn-outline-danger", !liked);
    }

    likeBtn.addEventListener("click", function () {
        liked = !liked;
        localStorage.setItem("liked_" + articleId, liked);
        let currentLikes = parseInt(likeCount.textContent);
        likeCount.textContent = liked ? currentLikes + 1 : currentLikes - 1;
        updateLikeUI();
    });
    updateLikeUI();

    document.querySelectorAll(".share-btn").forEach(button => {
        button.addEventListener("click", function (event) {
            event.preventDefault();
            const platform = this.getAttribute("data-platform");
            const url = encodeURIComponent(window.location.href);
            const title = encodeURIComponent(document.title);
            let shareUrl = "";
            
            switch (platform) {
                case "facebook":
                    shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
                    break;
                case "twitter":
                    shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
                    break;
                case "linkedin":
                    shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`;
                    break;
                case "whatsapp":
                    shareUrl = `https://api.whatsapp.com/send?text=${title}%20${url}`;
                    break;
            }
            window.open(shareUrl, "_blank");
        });
    });
});
</script>


@endsection
