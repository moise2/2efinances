@extends('layouts.app')
@section('title','2ef - Services')
@section('page-titre', 'Services')

@section('content')

        @include('components.fileariane')

        <!-- Service Start -->
        <div class="container-xxl py-5">
            <div class="container py-5">
                <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                    <h6 class="text-secondary text-uppercase" >Nos Services</h6>
                    <h1 class="mb-5" style="text-transform: uppercase;">Découvrez Nos Prestations</h1>
                </div>
                <div class="row g-4">
                    @foreach($services as $service)
                        <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="service-item p-4">
                                <div class="overflow-hidden mb-4">
                                    <img class="img-fluid" src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->name }}">
                                </div>
                                <h4 class="mb-3">{{ $service->titre }}</h4>
                                <p>{!! $service->description !!}</p>
                                <a class="btn-slide mt-2" href="#"><i class="fa fa-arrow-right"></i><span>En savoir plus</span></a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <!-- Service End -->




    

        <!-- Début de la section Témoignages -->
        <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container py-5">
                <div class="text-center">
                    <h6 class="text-secondary text-uppercase">Témoignages</h6>
                    <h1 class="mb-0" style="text-transform: uppercase;">Ce que disent nos clients !</h1>
                </div>
                <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
                    <div class="testimonial-item p-4 my-5">
                        <i class="fa fa-quote-right fa-3x text-light position-absolute top-0 end-0 mt-n3 me-4"></i>
                        <div class="mb-4">
                            <h5 class="mb-1">Jean Dupont</h5>
                            <p class="m-0">Entrepreneur</p>
                        </div>
                        <p class="mb-0">Grâce à 2E-Finances, j'ai pu obtenir un financement adapté à mon projet de startup. Une équipe professionnelle, à l'écoute et réactive. Je recommande vivement !</p>
                    </div>
                    <div class="testimonial-item p-4 my-5">
                        <i class="fa fa-quote-right fa-3x text-light position-absolute top-0 end-0 mt-n3 me-4"></i>
                        <div class="mb-4">
                            <h5 class="mb-1">Sophie Martin</h5>
                            <p class="m-0">Investisseuse</p>
                        </div>
                        <p class="mb-0">L'accompagnement sur mesure de 2E-Finances m'a permis d'optimiser mon portefeuille d'investissement. Un service de qualité et des conseils avisés !</p>
                    </div>
                    <div class="testimonial-item p-4 my-5">
                        <i class="fa fa-quote-right fa-3x text-light position-absolute top-0 end-0 mt-n3 me-4"></i>
                        <div class="mb-4">
                            <h5 class="mb-1">David Konaté</h5>
                            <p class="m-0">Commerçant</p>
                        </div>
                        <p class="mb-0">Un service rapide et efficace. J'ai pu bénéficier d'un prêt professionnel en un temps record. Merci à toute l'équipe pour leur accompagnement !</p>
                    </div>
                    <div class="testimonial-item p-4 my-5">
                        <i class="fa fa-quote-right fa-3x text-light position-absolute top-0 end-0 mt-n3 me-4"></i>
                        <div class="mb-4">
                            <h5 class="mb-1">Nadia Lefèvre</h5>
                            <p class="m-0">Consultante financière</p>
                        </div>
                        <p class="mb-0">Les conseils de 2E-Finances m'ont aidée à sécuriser mes investissements et à mieux gérer mes finances. Une référence en matière de conseil financier !</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Fin de la section Témoignages -->



@endsection