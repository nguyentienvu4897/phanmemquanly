@php
    //$url = $url ?? route('serviceContract.validApproveRequest', 'contractId');
    $url = $url ?? route('serviceContract.validApproveRequest2', 'contractId');
@endphp
<div ng-controller="ValidDate">
    <div class="modal fade" id="validApprove" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 ng-if="!place.id" class="semi-bold">Gửi duyệt hiệu lực</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="validApproveRequest">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">Ngày hiệu lực <span class="text-danger">(*)</span></label>
                                    <div class="input-group mb-0">
                                        <input class="form-control date" type="text" ng-model="form.valid_date" name="valid_date">
                                        <span class="input-group-addon">
                                            <i class="fa fa-calendar"></i>
                                        </span>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['valid_date']">
                                        <strong><% errors['valid_date'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">File đính kèm (PDF)</label>
                                    <span class="text-danger">(*)</span>
                                    <input class="form-control" type="file" accept=".pdf" id="valid_approve_document" name="valid_approve_document">
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['valid_approve_document']">
                                        <strong><% errors['valid_approve_document'][0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-body" ng-if="loading.info">
                    <i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success btn-cons"
                        ng-click="submit()" ng-disabled="loading.submit">
                        <i ng-if="!loading.submit" class="fa fa-save"></i>
                        <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                        Duyệt
                    </button>
                    <a data-dismiss="modal" href="javascript:void()" class="btn btn-danger btn-cons">
                        <i class="fa fa-remove"></i> Hủy
                    </a>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
</div>
<script>
    app.controller('ValidDate', function ($scope) {
        $scope.loading = {};
		$(document).on('click', '.valid-date', function() {
            document.getElementById('validApproveRequest').reset();
            $('#validApprove').modal('show');
            let id = $(this).data('id');
            $scope.form = {id: id};
        })

        $scope.submit = function() {
            if (!$scope.form || !$scope.form.id) return;
            $scope.loading.submit = true;
            $scope.errors = null;
            let data = new FormData();
            data.append('valid_approve_document', $('#valid_approve_document').get(0).files[0]);
            data.append('valid_date', moment($scope.form.valid_date, "DD/MM/YYYY").format("YYYY-MM-DD"));
            const url = '{{ $url }}'.replace('contractId', $scope.form.id)
            $.ajax({
                type: 'POST',
                url,
                headers: {
                    'X-CSRF-TOKEN': CSRF_TOKEN
                },
                processData: false,
                contentType: false,
                data: data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        $('#validApprove').modal('hide');
                    } else {
                        toastr.warning(response.message);
                        $scope.errors = response.errors;
                    }
                },
                error: function(err) {
                    toastr.error('Đã có lỗi xảy ra');
                },
                complete: function() {
                    $scope.loading.submit = false;
                    $scope.$applyAsync();
                }
            });
        }
    });
</script>
