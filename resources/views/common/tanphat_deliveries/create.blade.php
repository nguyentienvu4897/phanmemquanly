@extends('layouts.app')

@section('css')
@endsection

@section('title')
Lập công thức vận chuyển
@endsection

@section('content')
<div ng-controller="Common">
    @include('common.tanphat_deliveries.form')
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading.submit">
            <i ng-if="!loading.submit" class="fa fa-save"></i>
            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <a href="{{ route('tanPhatDelivery.index') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>

    <div class="modal fade" id="roadModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Tuyến đường</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Tên</label>

                        <select class="form-control select2-in-modal" name="road_id" ng-model="road_id">
                            <option value="">Chọn tuyến đường</option>
                            <option ng-repeat="r in form.all_roads track by $index" ng-value="r.id">
                                <% r.name %>
                            </option>
                        </select>


                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" ng-click="submitRoad()"><i class="fa fa-save"></i> Lưu</button>
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i> Hủy
                        </button>
                    </div>

                </div>
                <!-- /.modal-content -->
            </div>
        </div>
    </div>

</div>
@endsection

@section('script')
@include('partials.classes.common.TanPhatDelivery')
<script>
app.controller('Common', function($scope) {
    $scope.loading = {};
    $scope.form = new TanPhatDelivery({});
    $scope.arrayInclude = arrayInclude;
    @include('common.tanphat_deliveries.formJs')
    $scope.submit = function() {
        $scope.loading.submit = true;
        let data = $scope.form.submit_data;
        $.ajax({
            type: 'POST',
            dataType: 'json',
            contentType: 'application/json',
            url: "{{ route('tanPhatDelivery.store') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                    window.location.href = "{{ route('tanPhatDelivery.index') }}";
                } else {
                    $scope.errors = response.errors;

                    const filteredErrors = Object.entries($scope.errors)
                        .filter(([key, value]) => key.includes('payloads.') && value.length > 0)
                        .reduce((acc, [key, value]) => {
                            const [, payloadIndex, field] = key.match(/payloads\.(\d+)\.(.+)/);

                            if (!acc[field]) {
                                acc[field] = 0;
                            }

                            acc.push({ [`payloads.${acc[field]}.${field}`]: value[0] });

                            acc[field]++;

                            return acc;
                        }, []);

                    $scope.errors = { ...$scope.errors, ...Object.assign({}, ...filteredErrors) };

                    toastr.warning(response.message);
                    $scope.loading.submit = false;



                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
                $scope.loading.submit = false;

            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }

    $scope.allRoads = function () {
        let road_available_ids = $scope.form.roads.map(r => r.road_id);
        let roads = $scope.form.all_roads.filter(val => !arrayInclude(road_available_ids, val.id));

        roads.forEach(r => {
            $scope.form.payloads.forEach(p => {
                let road = {
                    road_cost: 0,
                    road_id: r.id,
                    km: r.km
                }
                p.addRoadDefine(road);
            })
            }
        );
    }

})
</script>
@endsection
