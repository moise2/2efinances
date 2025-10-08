@extends('layouts.app')
@section('title','2ef - Portfolio')
@section('page-titre', 'Portfolio')

@section('content')

        @include('components.fileariane')

            <div class="container py-5">
                <div class="text-center mb-5">
                    <h6 class="text-secondary text-uppercase">Portfolio</h6>
                    <h1 class="mb-0" style="text-transform: uppercase;">Nos Réalisations</h1>
                </div>

                <div class="row">
                    @foreach($portfolios as $portfolio)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card portfolio-card shadow-sm border-0 p-4">
                                @if($portfolio->image)
                                    <div class="d-flex align-items-center mb-3">
                                        <img class="rounded-circle" src="{{ asset('storage/'.$portfolio->image) }}" alt="Portfolio Image" width="60" height="60">
                                        <div class="ms-3">
                                            <h5 class="mb-1">{{ $portfolio->titre }}</h5>
                                        </div>
                                    </div>
                                @else
                                    <h5 class="mb-1">{{ $portfolio->titre }}</h5>
                                @endif
                                <p class="text-muted">{{ $portfolio->contenu }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <style>
                .portfolio-card {
    position: relative;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
    transition: transform 0.3s ease-in-out;
}

.portfolio-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background-color: #007bff; /* Bleu */
}

.portfolio-card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.1);
}

            </style>

        @endsection