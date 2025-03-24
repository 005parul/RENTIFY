window.onload = function () {
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            document.getElementById("location-text").innerHTML = "Geolocation is not supported by this browser.";
        }
    }

    function showPosition(position) {
        let latitude = position.coords.latitude;
        let longitude = position.coords.longitude;

        // Display raw coordinates
        document.getElementById("location-text").innerHTML = `📍 Coordinates: ${latitude}, ${longitude}`;

        // Reverse Geocoding - Convert coordinates to a location name
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${latitude}&lon=${longitude}`)
            .then(response => response.json())
            .then(data => {
                let locationName = data.display_name;
                document.getElementById("location-text").innerHTML = `📍 Location: ${locationName}`;
            })
            .catch(error => {
                console.error("Error fetching location name:", error);
                document.getElementById("location-text").innerHTML = "❌ Error retrieving location name.";
            });
    }

    function showError(error) {
        switch (error.code) {
            case error.PERMISSION_DENIED:
                document.getElementById("location-text").innerHTML = "❌ User denied location access.";
                break;
            case error.POSITION_UNAVAILABLE:
                document.getElementById("location-text").innerHTML = "❌ Location information unavailable.";
                break;
            case error.TIMEOUT:
                document.getElementById("location-text").innerHTML = "❌ Location request timed out.";
                break;
            case error.UNKNOWN_ERROR:
                document.getElementById("location-text").innerHTML = "❌ An unknown error occurred.";
                break;
        }
    }

    // Attach event listener to button
    document.querySelector(".geo-btn").addEventListener("click", getLocation);
};
