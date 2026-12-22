<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.api') }}&libraries=places"></script>
<script>
    function initAutocomplete() {
        const addressInput = document.querySelector(".address");
        const autocomplete = new google.maps.places.Autocomplete(addressInput, {
            types: ['geocode'],

        });

        // Enable geometry and address components
        autocomplete.setFields(["geometry", "formatted_address", "address_components"]);

        autocomplete.addListener("place_changed", function() {
            const place = autocomplete.getPlace();
            if (!place.geometry) return;

            // Fill formatted address
            document.querySelector(".address").value = place.formatted_address || "";

            // Fill lat/lng
            const latitude = place.geometry.location.lat();
            const longitude = place.geometry.location.lng();
            document.querySelector(".lat").value = latitude || "";
            document.querySelector(".long").value = longitude || "";

            // Extract city from address_components
            let city = "";
            if (place.address_components) {
                for (let i = 0; i < place.address_components.length; i++) {
                    const types = place.address_components[i].types;
                    if (types.includes("locality")) {
                        city = place.address_components[i].long_name;
                        break;
                    }
                }
            }
            const cityField = document.querySelector(".city");
            if (cityField) {
                cityField.value = city;
            }
        });
    }

    window.onload = initAutocomplete;
</script>
