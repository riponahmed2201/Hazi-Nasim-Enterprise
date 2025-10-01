<!-- Vendor Javascript (Require in all Page) -->
<script src="{{ asset('assets/js/vendor.js') }}"></script>

<!-- App Javascript (Require in all Page) -->
<script src="{{ asset('assets/js/app.js') }}"></script>

<script>
    // logout.js
    document.addEventListener("DOMContentLoaded", function() {
        const logoutLink = document.getElementById("logout-link");
        const logoutForm = document.getElementById("logout-form");

        if (logoutLink && logoutForm) {
            logoutLink.addEventListener("click", function(event) {
                event.preventDefault();
                logoutForm.submit();
            });
        }
    });
</script>

@stack('scripts')
