<script>
    const phoneInput = document.querySelector("#phone");

    const iti = window.intlTelInput(phoneInput, {
        initialCountry: "auto",
        nationalMode: false,
        formatOnDisplay: true,
        separateDialCode: true,
        geoIpLookup: function(callback) {
            fetch("https://ipapi.co/json")
                .then(res => res.json())
                .then(data => callback(data.country_code))
                .catch(() => callback("us"));
        },
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js",
    });

    // On form submit
    document.querySelector("form").addEventListener("submit", function(e) {
        const number = iti.getNumber(); // e.g. +923123456789
        const countryData = iti.getSelectedCountryData(); // has iso2, dialCode, etc.

        document.querySelector("#full_phone").value = number;
        document.querySelector("#country_iso").value = countryData.iso2; // e.g. "pk"
    });
</script>
