<script>
function getBrands(product, success_callback, error_callback) {
    var url = "{{ route('brandGetAll') }}";
    if (product) url = url + '?product=' + product;
    $.ajax({
        url: url,
        type: 'GET',
        success: function(response) {
            if (success_callback) success_callback(response.data);
        },
        error: function(error) {
            if (error_callback) error_callback();
            else toastr.error("Đã có lỗi xảy ra");
        }
    });
}

function getManufactures(product, success_callback, error_callback) {
    var url = "{{ route('manufactureGetAll') }}";
    if (product) url = url + '?product=' + product;
    $.ajax({
        url: url,
        type: 'GET',
        success: function(response) {
            if (success_callback) success_callback(response.data);
        },
        error: function(error) {
            if (error_callback) error_callback();
            else toastr.error("Đã có lỗi xảy ra");
        }
    });
}

function getOrigins(product, success_callback, error_callback) {
    var url = "{{ route('originGetAll') }}";
    if (product) url = url + '?product=' + product;
    $.ajax({
        url: url,
        type: 'GET',
        success: function(response) {
            if (success_callback) success_callback(response.data);
        },
        error: function(error) {
            if (error_callback) error_callback();
            else toastr.error("Đã có lỗi xảy ra");
        }
    });
}
@if (Auth::check())
app.directive('popoverDelivery', function ($compile, $timeout) {
    return {
        restrict: 'A',
        link: function (scope, elem) {
            $timeout(function () {
                var content = `
                <div style="width: ${$(elem).outerWidth() - 28}px; max-height: 500px; overflow-y: auto;">
                    <div class="d-flex align-items-center border-bottom">
                        <b class="mx-3">Chọn địa chỉ</b>
                        <div class="ml-auto">
                            <button class="btn btn-link" ng-click="createDeliveryPlaceModal(form.customer, form);" title="Thêm mới">
                                <i class="fa fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    <div class="p-2" ng-if="!form.customer.delivery_places || !form.customer.delivery_places.length">
                        Chưa có dữ liệu
                    </div>
                    <div class="border-bottom px-3 py-2 cursor-pointer place-hover" ng-class="{'place-active': place.id == form.delivery_place_id}"
                        ng-repeat="place in form.customer.delivery_places" ng-click="form.chooseDeliveryPlace(place)">
                        <div><% place.address %></div>
                        <a href="javascript:void(0)" ng-if="place.created_by == {{Auth::user()->id}}" ng-click="editDeliveryPlaceModal(form.customer, place, form)">
                            <small><i>Sửa địa chỉ</i></small>
                        </a>
                    </div>
                </div>`;
                var element = angular.element(content);
                var compileContent = $compile(element)(scope);
                var options = {
                    content: compileContent,
                    trigger: 'focus',
                    animation: true,
                    placement: 'bottom',
                    html: true,
                    template: '<div class="popover delivery-popover" role="tooltip"><div class="arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>',
                    delay: {
                        hide: 200
                    }
                };

                $(elem).popover(options);
            })
        }
    }
})
@endIf
</script>
