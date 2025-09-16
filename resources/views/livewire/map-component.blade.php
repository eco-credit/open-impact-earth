<div>
    <div id="map"></div>

    <div id="legend" style="display:none;">
        <h5>Legend</h5>
        @foreach ($legend as $key => $value)
            <span class="dot" style="background-color: {{ $value }}"></span> {{ $key }}<br>
        @endforeach
    </div>
    
    <script>
    function calculateRadiusFromArea(areaInHectares) {
        let areaInSquareMeters = areaInHectares * 10000;
        return Math.sqrt(areaInSquareMeters / Math.PI);
    }

    function initMap() {
        let landAreas = @this.landAreas || [];

        let map = new google.maps.Map(document.getElementById('map'), {
            center: {lat: @this.latitude, lng: @this.longitude},
            zoom: @this.zoom,
            mapTypeId: google.maps.MapTypeId.SATELLITE,
            mapTypeControl: false,
            streetViewControl: false
        });

        if (Array.isArray(landAreas) && landAreas.length) {
            landAreas.forEach(landArea => {
                if (typeof landArea.latitude !== 'number' || typeof landArea.longitude !== 'number') {
                    return;
                }
                const landAreaCoordinates = { lat: landArea.latitude, lng: landArea.longitude };

                var cityCircle = new google.maps.Circle({
                    strokeColor: landArea.colour,
                    strokeOpacity: 0.8,
                    strokeWeight: 2,
                    fillColor: landArea.colour,
                    fillOpacity: 0.35,
                    map: map,
                    center: landAreaCoordinates,
                    radius: calculateRadiusFromArea(landArea.value || 0),
                    editable: @this.edit,
                });
                        
                if (!@this.edit) {
                    let marker = new google.maps.Marker({
                        position: landAreaCoordinates,
                        map,
                        title: "",
                    });
                    
                    if (window.location.pathname.includes('land-managers')) {    
                        var infoWindow = new google.maps.InfoWindow({
                            content: `<div class="flex items-centre">
                                        <p>Lat: ${landArea.latitude}</p>
                                        <p>Lat: ${landArea.longitude}</p>
                                        <p>Area: ${(landArea.value || 0).toFixed(2)} hectares </p>
                                         <p><a href="/land-areas/${landArea.id}/edit">Edit</a></p>
                                    </div>`,
                        });
    
                        marker.addListener('click', function () {
                            infoWindow.open(map, marker);
                        });
                    }
                }

                cityCircle.addListener('center_changed', () => {
                    let center = cityCircle.getCenter();
                    let latitude = center.lat();
                    let longitude = center.lng();

                    const latInput = document.getElementById('latitude');
                    const lngInput = document.getElementById('longitude');
                    if (latInput && lngInput) {
                        latInput.value = latitude;
                        lngInput.value = longitude;
                    }
                });

                cityCircle.addListener('radius_changed', () => {
                    let radius = cityCircle.getRadius();
                    let areaInSquareMeters = Math.PI * Math.pow(radius, 2);
                    let areaInHectares = areaInSquareMeters / 10000;

                    const areaInput = document.getElementById('area');
                    if (areaInput) {
                        areaInput.value = areaInHectares.toFixed(2);
                    }
                });
            });
        }

        let legend = document.getElementById('legend');

        if (legend && google.maps && map && google.maps.ControlPosition) {
            map.controls[google.maps.ControlPosition.RIGHT_BOTTOM].push(legend);
            legend.style.display = 'block';
        }
                
    }
    window.addEventListener('load', function(){
        // try initializing after page load; Google script may load async later
        if (window.google && window.google.maps) {
            initMap();
        } else {
            let attempts = 0;
            const interval = setInterval(function(){
                attempts++;
                if (window.google && window.google.maps) {
                    clearInterval(interval);
                    initMap();
                }
                if (attempts > 50) { // ~5s fallback
                    clearInterval(interval);
                }
            }, 100);
        }
    });
    </script>
</div>

