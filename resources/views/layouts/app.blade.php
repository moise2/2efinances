<!DOCTYPE html>
<html lang="fr">

@include('layouts.header')

<body>

    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->
    @include('layouts.nav')
    

    @yield('content')

<!-- Modal de notification -->
<div id="customNotificationModal" class="custom-modal-overlay">
    <div class="custom-modal-content">
        <span id="customCloseModal" class="custom-close-modal">&times;</span>
        <img id="customModalImage" src="" alt="Notification Image" class="custom-modal-image">
        <h3 id="customModalTitle" class="custom-modal-title"></h3>
        <p id="customModalMessage" class="custom-modal-message"></p>
    </div>
</div>

<!-- Style CSS isolé -->
<style>
.custom-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    display: flex;
    justify-content: center;
    align-items: center;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.4s ease, visibility 0.4s ease;
    z-index: 9999;
}

.custom-modal-content {
    background: white;
    padding: 25px;
    border-radius: 12px;
    max-width: 450px;
    text-align: center;
    box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.4);
    transform: translateY(-50px);
    transition: transform 0.4s ease;
    position: relative;
    z-index: 10000;
}

.custom-modal-overlay.show {
    opacity: 1;
    visibility: visible;
}

.custom-modal-overlay.show .custom-modal-content {
    transform: translateY(0);
}

.custom-modal-image {
    max-width: 100%;
    border-radius: 8px;
    margin-bottom: 15px;
    display: none;
}

.custom-modal-title {
    font-size: 22px;
    font-weight: bold;
    color: #333;
}

.custom-modal-message {
    font-size: 16px;
    color: #555;
}

.custom-close-modal {
    position: absolute;
    top: 10px;
    right: 15px;
    font-size: 24px;
    cursor: pointer;
    color: #ff0000;
    font-weight: bold;
}
</style>

<!-- Script JavaScript -->
<script>
(function () {
    (function () {
    document.addEventListener("DOMContentLoaded", function () {
        function checkAndShowNotification() {
            fetch('/notifications/active')
                .then(response => {
                    if (!response.ok) {
                        throw new Error("Erreur de chargement des notifications");
                    }
                    return response.json();
                })
                .then(notification => {
                    if (notification && isNotificationActive(notification)) {
                        document.getElementById('customModalTitle').innerText = notification.title;
                        document.getElementById('customModalMessage').innerText = notification.message;

                        let imgElement = document.getElementById('customModalImage');
                        if (notification.image_url) {
                            imgElement.src = notification.image_url;
                            imgElement.style.display = "block";
                        } else {
                            imgElement.style.display = "none";
                        }

                        let modal = document.getElementById('customNotificationModal');
                        modal.classList.add("show");

                        // Fermer après 10 secondes
                        setTimeout(() => {
                            modal.classList.remove("show");
                        }, 10000);
                    }
                })
                .catch(error => console.error("Erreur:", error));
        }

        function isNotificationActive(notification) {
            let now = new Date();
            let startDate = new Date(notification.start_date);
            let endDate = new Date(notification.end_date);
            
            return now >= startDate && now <= endDate;
        }

        setTimeout(checkAndShowNotification, 5000);
        setInterval(checkAndShowNotification, 10 * 60 * 1000); // Vérifie toutes les 10 minutes

        document.getElementById("customCloseModal").addEventListener("click", function () {
            document.getElementById("customNotificationModal").classList.remove("show");
        });

        document.getElementById("customNotificationModal").addEventListener("click", function (event) {
            if (event.target === this) {
                this.classList.remove("show");
            }
        });
    });
})();

})();
</script>







    @include('layouts.footer')

</body>