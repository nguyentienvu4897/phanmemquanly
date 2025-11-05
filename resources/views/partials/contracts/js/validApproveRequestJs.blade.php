@include('partials.classes.sale.ContractValidApproveRequest')
<script>
    const searchEmployeeType = 'Duyệt hợp đồng';
    const searchEmployeeLevel = 1;
    const role_by_company_current = true;
    app.controller('ValidDate', function ($scope) {
        $scope.loading = {};
		$(document).on('click', '.valid-date', function() {
            document.getElementById('validApproveRequest').reset();
            $('#validApprove').modal('show');
            let id = $(this).data('id');
			let tr = $(this).closest('tr');
			let obj = datatable.row( tr ).data();
            $scope.form = new ContractValidApproveRequest({id: id, customer_name: obj.customer_name, phone: obj.customer_contact_phone});
			$scope.$applyAsync();
        })
        @include('partials.modals.js.searchEmployeeJs')
        $scope.$on('employeeApprove', function(event, data) {
            $scope.form.approver = data;
            $scope.form.approver_role_id = $scope.form.approver.roles[0].id;
        });

        // submit form gửi duyệt hiệu lực mới (thay bằng gửi -> duyệt hiệu lực luôn)
        $scope.submit = function() {
            if (!$scope.form || !$scope.form.id) return;
            $scope.loading.submit = true;
            $scope.errors = null;
            let data = $scope.form.submit_data;
            data.append('valid_approve_document', $('#valid_approve_document').get(0).files[0]);
            $.ajax({
                type: 'POST',
                url: "/admin/contracts/" + $scope.form.id + "/validApproveRequest2",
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

        // form gửi duyệt hiệu lực cũ
        // $scope.submit = function() {
        //     if (!$scope.form || !$scope.form.id) return;
        //     $scope.loading.submit = true;
        //     $scope.errors = null;
        //     let data = $scope.form.submit_data;
        //     data.append('valid_approve_document', $('#valid_approve_document').get(0).files[0]);
        //     $.ajax({
        //         type: 'POST',
        //         url: "/admin/contracts/" + $scope.form.id + "/validApproveRequest",
        //         headers: {
        //             'X-CSRF-TOKEN': CSRF_TOKEN
        //         },
        //         processData: false,
        //         contentType: false,
        //         data: data,
        //         success: function(response) {
        //             if (response.success) {
        //                 toastr.success(response.message);
        //                 $('#validApprove').modal('hide');
        //             } else {
        //                 toastr.warning(response.message);
        //                 $scope.errors = response.errors;
        //
        //             }
        //         },
        //         error: function(err) {
        //             toastr.error('Đã có lỗi xảy ra');
        //         },
        //         complete: function() {
        //             $scope.loading.submit = false;
        //             $scope.$applyAsync();
        //         }
        //     });
        // }
    });
</script>
