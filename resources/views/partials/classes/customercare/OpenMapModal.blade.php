<div ng-controller="OpenMap">
    <div class="modal fade" id="openMapModal" tabindex="-1" role="dialog" aria-labelledby="searchProductLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-large">
        <div class="modal-content modal-content-large">
            <div class="modal-header">

                <h4 id="searchProductLabel" class="semi-bold">Chọn vị trí</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body modal-body-large">
                <div id="map"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" ng-click="chooseProductReplacements();">
                    Chọn</button>

                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i>
                    Đóng</button>
            </div>
        </div>
    </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@goongmaps/goong-js@1.0.9/dist/goong-js.js"></script>
<link href="https://cdn.jsdelivr.net/npm/@goongmaps/goong-js@1.0.9/dist/goong-js.css" rel="stylesheet" />
<!-- Load the `goong-geocoder` plugin. -->
<script src="https://cdn.jsdelivr.net/npm/@goongmaps/goong-geocoder@1.1.1/dist/goong-geocoder.min.js"></script>
<link
    href="https://cdn.jsdelivr.net/npm/@goongmaps/goong-geocoder@1.1.1/dist/goong-geocoder.css"
    rel="stylesheet"
    type="text/css"
/>


<script>
    app.controller('OpenMap', function ($scope) {
    $scope.count = 0;

    $( "#openMapModal" ).on('shown.bs.modal', function(){
        if ($scope.count > 0) {
            return;
        }
        $scope.count ++;
        goongjs.accessToken = 'ZtjOLIXZeBNyYR0okrHZYySuFhnQi8eaMERcnqBX';
        var map = new goongjs.Map({
            container: 'map',
            style: 'https://tiles.goong.io/assets/goong_map_web.json',
            center: [105.84478, 21.02897],
            zoom: 13
        });

        var geocoder =new GoongGeocoder({
            accessToken: 'vVDqThXUBbFCEIX7WFXAQrQAQTUr8aP3cRWxOn1m',
            goongjs: goongjs
        })

        // Add the control to the map.
        $( document ).ready(function() {
            map.addControl(
                geocoder
            );
        });

        geocoder.on('result', function (e) {
            // results.innerText = JSON.stringify(e.result, null, 2);
            console.log(e.result.result.geometry)
            $scope.place = {
                place: e.result.result.formatted_address,
                place_lat: e.result.result.geometry.location.lat,
                place_lng: e.result.result.geometry.location.lng
            }
        });
    });

    $scope.$on('openMap', function(e) {
        console.log('event some')
        setTimeout(() => {
            console.log(1)

        })
    });

    $scope.place = {}

    $scope.chooseProductReplacements = function () {
        $scope.form.addPlace($scope.place);
        $("#openMapModal").modal('hide');
    }

    })
</script>
<!-- Promise polyfill script is required -->
<!-- to use Goong Geocoder in IE 11. -->
<script src="https://cdn.jsdelivr.net/npm/es6-promise@4/dist/es6-promise.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/es6-promise@4/dist/es6-promise.auto.min.js"></script>
<style>
    #map { width: 100%; height: 500px}
</style>
