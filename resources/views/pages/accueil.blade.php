@extends('layouts.app')
@section('title','2ef - Accueil')

@section('content')

    <!-- slide Start -->



    <div class="container-fluid p-0 pb-5">
        <div class="owl-carousel header-carousel position-relative mb-5">
        @foreach($slides as $slide)
            <div class="owl-carousel-item position-relative">
                <img class="img-fluid" src="{{ asset('storage/' . $slide->image_url) }}" alt="">
                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(6, 3, 21, .5);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-10 col-lg-8">
                                <h5 class="text-white text-uppercase mb-3 animated slideInDown">{{ $slide->petit_text }}</h5>
                                <h1 class="display-3 text-white animated slideInDown mb-4">{{ $slide->title }}</h1>
                                <p class="fs-5 fw-medium text-white mb-4 pb-2"> {{ $slide->contenu }}</p>
                                @if($slide->boutton)
                                    <a href="#" class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">{{ $slide->boutton }}</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        @endforeach
        </div>
    </div>

    <!-- slide End -->
     


    <!-- à propos de 2efinances Start -->
    <div class="container-xxl py-5">
        <div class="container about py-5 px-lg-0">
            <div class="row g-5 mx-lg-0">
                <div class="col-lg-6 about-text wow fadeInUp" style="padding-right:12px ;" data-wow-delay="0.3s">
                    <h6 class="text-secondary text-uppercase mb-3">Pourquoi 2E-FINANCES</h6>
                    <h1 class="mb-5"> LE CABINET LE PLUS PROCHE DES PME & OSC</h1>
                    <p class="mb-5" style="font-size: 20px; color: black; text-align: justify;" >Fondé en décembre 2019 par son associé-gérant après une longue expérience de plus de vingt ans à la tête d’une autre structure dédiée aux conseils en management, le cabinet est le fruit d’une restructuration des activités de la société de conseils GESURI.
                    En effet 2E - FINANCES bénéficie dès sa création du transfert du portefeuille des prestations d’expertise comptable et d’audit, de la part de GESURI.</p>
                    <div class="row g-4 mb-5">
                        <div class="col-sm-4 wow fadeIn" data-wow-delay="0.5s">
                            <i class="fa fa-globe fa-3x text-primary mb-3"></i>
                            <h5>EXPERTISE</h5>
                            <p class="m-0">l'alliance de l'expérience et du savoir-faire, au service de solutions précises et efficaces.</p>
                        </div>
                        <div class="col-sm-4 wow fadeIn" data-wow-delay="0.7s">
                            <i class="fa fa-shipping-fast fa-3x text-primary mb-3"></i>
                            <h5>EVALUATION</h5>
                            <p class="m-0" >Évaluez aujourd'hui, excellez demain. Des solutions sur-mesure pour booster votre performance !</p>
                        </div>
                        <div class="col-sm-4 wow fadeIn" data-wow-delay="0.7s">
                            <i class="fa fa-shipping-fast fa-3x text-primary mb-3"></i>
                            <h5>FINANCES</h5>
                            <p class="m-0" >Maîtrisez vos finances, optimisez vos ressources. Parce que chaque décision compte.</p>
                        </div>
                    </div>
                    <!-- <a href="" class="btn btn-primary py-3 px-5">Explore More</a> -->
                </div>
                <div class="col-lg-6 ps-lg-0 wow fadeInLeft" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute img-fluid w-100 h-100" src="img/about.jpg" style="object-fit: cover;" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- à propos de 2efinances End -->

    <!-- NOTRE SAVOIR FAIRE -->
    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container py-5">
                <div class="text-center">
                    <h1 class="mb-0">NOTRE SAVOIR FAIRE</h1>
                    <p class="mb-5" style="font-size: 20px; color: black; text-align: justify;"><span style="font-weight: bold;">  Après plus de 25 ans d’expériences </span> de son promoteur, le cabinet dispose aujourd’hui de tous les ressorts pour vous apporter un service de qualité et de haute valeur ajoutée.Dans cette optique, nous nous entourons des meilleures compétences prêtes à vous accompagner.</p>

                </div>
                <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.1s">
                    <div class="testimonial-item p-6 my-5">
                        <i class="fa fa-quote-right fa-3x text-light position-absolute top-0 end-0 mt-n3 me-4"></i>
                        <div class="d-flex align-items-end mb-4">
                            <img class="img-fluid flex-shrink-0" src="img/testimonial-1.jpg" style="width: 80px; height: 80px;">
                            <div class="ms-4">
                                <h5 class="mb-1">Ponctualité</h5>
                            </div>
                        </div>
                        <p class="mb-0"  >Nous nous engageons à respecter votre temps</p><br>
                        <p></p>
                    </div>
                    <div class="testimonial-item p-6 my-5">
                        <i class="fa fa-quote-right fa-3x text-light position-absolute top-0 end-0 mt-n3 me-4"></i>
                        <div class="d-flex align-items-end mb-4">
                            <img class="img-fluid flex-shrink-0" src="img/testimonial-2.jpg" style="width: 80px; height: 80px;">
                            <div class="ms-4">
                                <h5 class="mb-1">Qualité</h5>
                            </div>
                        </div>
                        <p class="mb-0" style="font-size: 20px; color: black; text-align: justify;" >Nous nous engageons à fournir un service de qualite</p><br>
                        <p></p>
                    </div>
                    <div class="testimonial-item p-6 my-5">
                        <i class="fa fa-quote-right fa-3x text-light position-absolute top-0 end-0 mt-n3 me-4"></i>
                        <div class="d-flex align-items-end mb-4">
                            <img class="img-fluid flex-shrink-0" src="img/testimonial-3.jpg" style="width: 80px; height: 80px;">
                            <div class="ms-4">
                                <h5 class="mb-1">Confiance</h5>
                            </div>
                        </div>
                        <p class="mb-0" style="font-size: 20px; color: black; text-align: justify;">Nous n'embauchons que des professionnels en qui vous pouvez avoir confiance</p><br>
                        <p></p>
                    </div>


                    <div class="testimonial-item p-6 my-5">
                        <i class="fa fa-quote-right fa-3x text-light position-absolute top-0 end-0 mt-n3 me-4"></i>
                        <div class="d-flex align-items-end mb-4">
                            <img class="img-fluid flex-shrink-0" src="img/testimonial-1.jpg" style="width: 80px; height: 80px;">
                            <div class="ms-4">
                                <h5 class="mb-1">Ponctualité</h5>
                            </div>
                        </div>
                        <p class="mb-0" >Nous nous engageons à respecter votre temps</p><br>
                        <p></p>
                    </div>
                    <div class="testimonial-item p-6 my-5">
                        <i class="fa fa-quote-right fa-3x text-light position-absolute top-0 end-0 mt-n3 me-4"></i>
                        <div class="d-flex align-items-end mb-4">
                            <img class="img-fluid flex-shrink-0" src="img/testimonial-2.jpg" style="width: 80px; height: 80px;">
                            <div class="ms-4">
                                <h5 class="mb-1">Qualité</h5>
                            </div>
                        </div>
                        <p class="mb-0" style="font-size: 20px; color: black; text-align: justify;">Nous nous engageons à fournir un service de qualite</p><br>
                        <p></p>
                    </div>
                    <div class="testimonial-item p-6 my-5">
                        <i class="fa fa-quote-right fa-3x text-light position-absolute top-0 end-0 mt-n3 me-4"></i>
                        <div class="d-flex align-items-end mb-4">
                            <img class="img-fluid flex-shrink-0" src="img/testimonial-3.jpg" style="width: 80px; height: 80px;">
                            <div class="ms-4">
                                <h5 class="mb-1">Confiance</h5>
                            </div>
                        </div>
                        <p class="mb-0" style="font-size: 20px; color: black; text-align: justify;">Nous n'embauchons que des professionnels en qui vous pouvez avoir confiance</p><br>
                        <p></p>
                    </div>
                </div>
            </div>
        </div>
    <!-- NOTRE SAVOIR FAIRE End -->

    <!-- Notre Savoir Faire -->
    <!-- <div class="container-xxl py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-12 wow fadeInUp" data-wow-delay="0.1s"> -->
                    <!-- <h6 class="text-secondary text-uppercase mb-3">Some Facts</h6> -->
                    <!-- <h1 class="mb-5">Notre Savoir Faire</h1>
                    <p class="mb-5"><span style="font-weight: bold;">  Après plus de 25 ans d’expériences </span> de son promoteur, le cabinet dispose aujourd’hui de tous les ressorts pour vous apporter un service de qualité et de haute valeur ajoutée.Dans cette optique, nous nous entourons des meilleures compétences prêtes à vous accompagner.</p>
                    <div class="d-flex align-items-center"> -->
                        <!-- <i class="fa fa-headphones fa-2x flex-shrink-0 bg-primary p-3 text-white"></i> -->

                    <!-- </div>
                </div>
                <div class="col-lg-12">
                    <div class="row g-4 align-items-center">
                        <div class="col-sm-4">
                            <div class="bg-primary p-4 wow fadeIn" data-wow-delay="0.5s">
                                    <i class="fa fa-hands-helping fa-2x text-white mb-3"></i> -->
                                    <!-- <h2 class="text-white mb-2" data-toggle="counter-up">1234</h2> -->
                                    <!-- <p class="text-white mb-0">Nous nous engageons à respecter votre temps</p><br>
                                     <p class="text-white mb-0"></p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="bg-success p-4 wow fadeIn" data-wow-delay="0.7s">
                                <i class="fa fa-star fa-2x text-white mb-3"></i> -->
                                <!-- <h2 class="text-white mb-2" data-toggle="counter-up">1234</h2> -->
                                <!-- <p class="text-white mb-0">Nous nous engageons à fournir un service de qualite</p>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="bg-info p-4 wow fadeIn" data-wow-delay="0.5s">
                                    <i class="fa fa-briefcase fa-2x text-white mb-3"></i> -->
                                    <!-- <h2 class="text-white mb-2" data-toggle="counter-up">1234</h2> -->
                                    <!-- <p class="text-white mb-0">Nous n'embauchons que des professionnels en qui vous pouvez avoir confiance</p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div> -->
    <!-- Notre Savoir Faire End -->



    <!-- Notre expertise -->
    <div class="container-fluid overflow-hidden py-5 px-lg-0">
        <div class="container feature py-5 px-lg-0">
            <div class="row g-5 mx-lg-0">
                <div class="col-lg-8 feature-text wow fadeInUp" data-wow-delay="0.1s">
                    <!-- <h6 class="text-secondary text-uppercase mb-3">Notre Savoir Faire</h6> -->
                    <h1 class="mb-5">NOS EXPERTS</h1>
                    <div class="d-flex mb-5 wow fadeInUp" data-wow-delay="0.3s">
                        <i class="fa fa-globe text-primary fa-3x flex-shrink-0"></i>
                        <div class="ms-4">
                            <h5>ASSOCIÉ-GÉRANT</h5>
                            <p class="mb-0" style="font-size: 20px; color: black; text-align: justify;">Expert-comptable diplômé, associé-gérant, titulaire d’un master en management et d’un DESS en aménagement du territoire et gestion des collectivités, membre de l’ordre national des experts comptables et des comptables agréés (ONECCA-TOGO); + 25 ans d’expérience.</p>
                            <p class="mb-0" style="font-size: 20px; color: black; text-align: justify;">A assuré de 2002 à 2013 le service d’appui local aux partenaires de EED (Allemagne) au Bénin, Togo et Côte d’Ivoire; de 2014 à 2019 le service de consultation et d’appuis aux partenaires de PPLM (Allemagne) au Bénin et au Togo; Depuis 2020 nous disposons d’un mandat de Consultant en gestion financière chargé d’accompagner tous les partenaires et projets financés par PPLM (Allemagne) au Togo; A conduit plusieurs missions d’audit organisationnel et financier au Togo et hors du Togo; Premier responsable des missions d’audit et commissariat aux comptes.</p>
                        </div>
                    </div>
                    <div class="d-flex mb-5 wow fadeIn" data-wow-delay="0.5s">
                        <i class="fa fa-shipping-fast text-primary fa-3x flex-shrink-0"></i>
                        <div class="ms-4">
                            <h5>CHEF DEPARTEMENT SUIVI COMPTABLE, FISCAL ET SOCIAL</h5>
                            <p class="mb-0" style="font-size: 20px; color: black; text-align: justify;">Inspecteur des impôts diplômé + 30 ans d’expérience.A gravi tous les échelons du métier et a fini sa carrière publique en qualité de Chef division verifications à la Direction des grandes entreprises de l’OTR; Formateur à l’école nationale d’administrateur.</p>
                        </div>
                    </div>
                    <div class="d-flex mb-0 wow fadeInUp" data-wow-delay="0.7s">
                        <i class="fa fa-headphones text-primary fa-3x flex-shrink-0"></i>
                        <div class="ms-2">
                            <h5>CHEF DEPARTEMENT AUDIT ET COMMISSARIAT AU COMPTE</h5>
                            <p class="mb-0" style="font-size: 20px; color: black; text-align: justify;">Auditeur senior, Master en Audit et contrôle de gestion + 12 ans d’expérience;Dispose d’une experience variée au Bénin et au Togo, dans la microfinance, dans les projets et dans les entreprises.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 pe-lg-5 wow fadeInRight" data-wow-delay="0.1s" style="min-height: 400px;">
                    <div class="position-relative h-100">
                        <img class="position-absolute img-fluid w-100 h-100" src="img/2efinances.png" style="object-fit: cover;" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Notre expertise End -->



    <!-- message Start -->
    <div class="container-xxl py-5">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-5 wow fadeInUp" data-wow-delay="0.1s">
                    <h6 class="text-secondary text-uppercase mb-3">PRENDRE UN RENDEZ-VOUS !</h6>
                    <h1 class="mb-5">FAITES UNE DEMANDE DE RANDEZ-VOUS !</h1>
                    <p class="mb-5" style="font-size: 20px; color: black; text-align: justify;">N'hésitez pas à faire une demande, et nous serons plus qu'heureux de vous répondre dans les plus brefs délais. Votre satisfaction est notre priorité, et nous nous engageons à vous fournir une réponse rapide et professionnelle.</p>
                </div>
                <div class="col-lg-7 text-center"> 
                    <a href="{{ route('contact') }}" class="btn-contact">Contactez-nous</a>
                    <div class="d-flex align-items-center justify-content-center mt-4">
                        <i class="fa fa-headphones fa-2x flex-shrink-0 bg-primary p-3 text-white rounded-circle"></i>
                        <div class="ps-4 text-start">
                            <h6 class="mb-1">Appelez pour toute question !</h6>
                            <h3 class="text-primary m-0">+(228) 22257299 / 22257699</h3>
                        </div>
                    </div>
                </div>

                <style>
                            .btn-contact {
                                display: inline-block;
                                padding: 18px 60px; /* Bouton plus large */
                                font-size: 18px;
                                font-weight: bold;
                                color: #fff; /* Texte blanc élégant */
                                background: linear-gradient(45deg, #ff4b2b, #ff416c);
                                border: none;
                                border-radius: 50px;
                                text-transform: uppercase;
                                text-decoration: none;
                                transition: all 0.3s ease-in-out;
                                box-shadow: 0 4px 15px rgba(255, 65, 108, 0.3);
                                position: relative;
                                overflow: hidden;
                            }

                            .btn-contact:hover {
                                background: linear-gradient(45deg, #ff416c, #ff4b2b);
                                box-shadow: 0 6px 20px rgba(255, 65, 108, 0.5);
                                transform: translateY(-3px);
                            }

                            .btn-contact::after {
                                content: "";
                                position: absolute;
                                width: 300%;
                                height: 300%;
                                background: rgba(255, 255, 255, 0.2);
                                top: 50%;
                                left: 50%;
                                transform: translate(-50%, -50%) rotate(45deg);
                                transition: all 0.6s ease-in-out;
                                opacity: 0;
                            }

                            .btn-contact:hover::after {
                                width: 120%;
                                height: 120%;
                                opacity: 1;
                            }

                            .fa-headphones {
                                border-radius: 50%;
                            }
                </style>

            </div>
        </div>
    </div>
    <!-- Message End -->


 





@endsection