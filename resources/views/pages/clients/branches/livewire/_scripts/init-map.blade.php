<script>
    async function initMap(action) {
        const mapElement = document.getElementById('map_' + action);
        const latitude = parseFloat(mapElement.getAttribute('data-latitude'));
        const longitude = parseFloat(mapElement.getAttribute('data-longitude'));

        const {Map, InfoWindow} = await google.maps.importLibrary("maps");
        const {Marker} = await google.maps.importLibrary("marker");
        const { Geocoder } = await google.maps.importLibrary("geocoding");

        geocoding = new Geocoder();

        function initializeMap(lat, lng) {
            const hasValidCoordinates = !isNaN(lat) && !isNaN(lng);
            const position = hasValidCoordinates ? {lat, lng} : {lat: 49.8760016, lng: 15.2528883};

            map = new Map(document.getElementById('map_' + action), {
                center: position,
                zoom: hasValidCoordinates ? 18 : 8,
                mapId: "4504f8b37365c3d0",
            });

            if (hasValidCoordinates && !(lat === 0 && lng === 0)) {
                draggableMarker = new Marker({
                    map: map,
                    position: position,
                    draggable: true,
                    title: "Branch Location",
                });

                infoWindow = new InfoWindow();
                infoWindow.setContent(`Initial position: ${lat}, ${lng}`);
                infoWindow.open(map, draggableMarker);
            }

            map.addListener('click', (event) => {
                const clickedLat = event.latLng.lat();
                const clickedLng = event.latLng.lng();
                updatePosition(clickedLat, clickedLng);
                map.setZoom(18);
            });
        }

        initializeMap(latitude, longitude);

        function updatePosition(lat, lng) {
            currentLatitude = lat;
            currentLongitude = lng;

            const inputLatitude = document.querySelector('input[name="latitude"]');
            const inputLongitude = document.querySelector('input[name="longitude"]');

            inputLatitude.value = lat;
            inputLongitude.value = lng;

            if (!draggableMarker) {
                draggableMarker = new Marker({
                    map: map,
                    position: {lat, lng},
                    draggable: true,
                    title: "Selected Location",
                });
            } else {
                draggableMarker.setPosition({lat, lng});
            }

            map.setZoom(20);

            if (!infoWindow) {
                infoWindow = new InfoWindow();
            }
            infoWindow.close();
            infoWindow.setContent(`Pin dropped at: ${lat}, ${lng}`);
            infoWindow.open(map, draggableMarker);
        }

        document.getElementById('searchButton').addEventListener('click', async function() {
            const inputValue = document.getElementById('addressInput').value;
            const geocoder = new google.maps.Geocoder();

            geocoder.geocode({ 'address': inputValue }, function(results, status) {
                if (status == google.maps.GeocoderStatus.OK) {
                    if (results.length > 0) {
                        const firstResult = results[0].geometry.location;
                        map.setCenter(firstResult);
                        map.setZoom(18);
                        updatePosition(firstResult.lat(), firstResult.lng());

                        if (!draggableMarker) {
                            draggableMarker = new google.maps.Marker({
                                map: map,
                                position: firstResult,
                                draggable: true,
                                title: "Selected Location",
                            });
                        } else {
                            draggableMarker.setPosition(firstResult);
                        }
                    } else {
                        console.log('No results found.');
                    }
                } else {
                    console.log('Geocoder failed due to: ' + status);
                }
            });
        });
    }
</script>
