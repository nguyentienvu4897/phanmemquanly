<div ng-controller="CustomerDemandCreate" class="modal fade" id="createCustomerDemand" tabindex="-1" role="dialog" aria-hidden="true">
    <form action="#" method="POST" role="form" id="createCustomerDemandForm">
        @csrf
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Thêm mới nhu cầu khách hàng</h4>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Nhu cầu khách hàng <span class="text-danger">(*)</span></label>
                        <textarea class="text-editor form-control" ng-class="{'is-invalid': errors && errors.name}" rows="10" ng-model="name">
                        </textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong><% errors.name[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" ng-click="submit()" ng-disabled="loading"><i class="fa fa-save"></i>   Thêm mới</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ng-disabled="loading"><i class="fa fa-remove"></i>   Hủy</button>
                </div>
            </div>
        </div>
    </form>
</div>
<script>
    app.controller('CustomerDemandCreate', function ($scope, $http) {

        $scope.submit = function() {
            var url = "{!! route('customerDemands.fastStore') !!}";
            let dataSubmit = {
                _token: "{{ csrf_token() }}",
                name: $scope.name
            };
            $scope.loading = true;
            $.post(url, dataSubmit, function(response) {
                if (response.success) {
                    $('#createCustomerDemand').modal('hide');
                    $('select[name="customer_demand_id"]').append('<option value="' + response.data.id + '">' + response.data.name + '</option>');
                    toastr.success(response.message);
                    $scope.errors = null;
                    document.getElementById("createCustomerDemandForm").reset();
                    $('select[name="customer_demand_id"] option:last').attr("selected", "selected");
                    $('select[name="customer_demand_id"]').trigger('change');
                } else {
                    $scope.errors = response.errors;
                    toastr.warning(response.message);
                }
                $scope.loading = false;
                $scope.$apply();
            });
        }
    })
</script>
