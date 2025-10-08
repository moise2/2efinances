@extends('layouts.app')
@section('title','2ef - Contact')
@section('page-titre', 'Contact')

@section('content')

        @include('components.fileariane')

        <div class="container-fluid overflow-hidden py-5 px-lg-0 bg-light">
    <div class="container contact-page py-5 px-lg-0">
        <div class="row g-5 mx-lg-0">
            <!-- Formulaire de contact -->
            <div class="col-md-6 contact-form wow fadeIn" data-wow-delay="0.1s">
                <h6 class="text-secondary text-uppercase">Prenez contact</h6>
                <h1 class="mb-4 text-dark">Contactez-nous pour toute question</h1>
                <p class="mb-4 text-muted">Si vous avez des questions, n'hésitez pas à nous contacter.</p>
                <div class="bg-white shadow-lg rounded-lg p-4">
                    @if(session('success'))
                        <p class="alert alert-success">{{ session('success') }}</p>
                    @endif
                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <!-- Nom -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control border-radius-10" name="name" id="name" placeholder="Votre Nom" required>
                                    <label for="name">Votre Nom</label>
                                </div>
                            </div>
                            <!-- Email -->
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control border-radius-10" name="email" id="email" placeholder="Votre Email" required>
                                    <label for="email">Votre Email</label>
                                </div>
                            </div>
                            <!-- Sujet -->
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control border-radius-10" name="subject" id="subject" placeholder="Sujet" required>
                                    <label for="subject">Sujet</label>
                                </div>
                            </div>
                            <!-- Message -->
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control border-radius-10" name="message" id="message" placeholder="Laissez votre message ici" style="height: 100px" required></textarea>
                                    <label for="message">Message</label>
                                </div>
                            </div>
                            <!-- Bouton envoyer -->
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3 border-radius-10" type="submit">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Carte Google Maps -->
            <div class="col-md-6 pe-lg-0 wow fadeInRight" data-wow-delay="0.1s">
                <div class="position-relative h-100">
                    <iframe class="position-absolute w-100 h-100 rounded-lg" style="object-fit: cover; border: none;"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3001156.4288297426!2d-78.01371936852176!3d42.72876761954724!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4ccc4bf0f123a5a9%3A0xddcfc6c1de189567!2sNew%20York%2C%20USA!5e0!3m2!1sen!2sbd!4v1603794290143!5m2!1sen!2sbd"
                        frameborder="0" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
                </div>
            </div>
        </div>
    </div>
</div>



        @endsection