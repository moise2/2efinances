    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5" style="height: 200px;">
        <div class="container py-5">
            <h1 class="display-6 text-white mb-3 animated slideInDown" >@yield('page-titre')</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a class="text-white" href="{{ route('accueil') }}">Accueil</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">@yield('page-titre')</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->