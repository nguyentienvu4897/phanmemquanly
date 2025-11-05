{{--   <script>--}}
    $scope.costs = @json(\App\Model\Accounting\Cost::getForSelect());
    $scope.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
    $scope.getFileName = getFileName
    $scope.accounts = @json(\App\Model\Common\CompanyAccount::getForSelect());
    {{-- $scope.approvers = @json(\App\Employee::permission('Duyệt hợp đồng mua dịch vụ')); --}}
    $scope.VNProvinces = @json(\App\Model\Common\Province::where('nation_id', 1)->select(['id', 'name'])->get());
    $scope.addition_attachments = [];

    $scope.addFile = function() {
        if (!$scope.addition_attachments) $scope.addition_attachments = [];
        $scope.addition_attachments.push({});
        return $scope.addition_attachments[$scope.addition_attachments.length - 1];
    }

    $scope.removeFile = function(index) {
        $scope.addition_attachments.splice(index, 1);
    }

    $(document).on('change', '.attachments', function (e) {
        let index = $(this).data('index');
        let filename = e.target.files[0].name;
        $scope.addition_attachments[index].name = filename;
        $scope.$apply();
    })

    $(document).on('change', '#attachments-chooser', function(e) {
        Array.from(this.files).forEach(file => {
            let item = $scope.addFile();
            let index = $scope.addition_attachments.length - 1;
            setTimeout(() => {
                let e = document.getElementById(`document${index}`);
                let dataTransfer = new DataTransfer()
                dataTransfer.items.add(file)
                e.files = dataTransfer.files
                $(e).trigger('change');
            })
        });
        $scope.$apply();
    })

    $scope.getSupplier = function() {
        $scope.form.supplier = {};
        $scope.form.deputy_id = '';
        $scope.form.deputy_name = '';
        $scope.form.deputy_role = '';
        $scope.form.account_number = '';
        $scope.form.account_name = '';
        $scope.form.bank_name = '';
        $scope.form.bank_province_id = '';
        $scope.form.branch_province_name = '';
        $scope.form.bank_branch = '';
        if (!$scope.form.supplier_id) return;
        sendRequest({
            type: 'GET',
            url: "/admin/suppliers/" + $scope.form.supplier_id + "/getData",
            success: function(response) {
                if (response.success) {
                    $scope.form.supplier = response.data;
                    $scope.form.supplier_type = $scope.form.supplier.customer_type;
                    $scope.form.supplier_name = $scope.form.supplier.fullname;
                    if ($scope.form.supplier.customer_type == 2) {
                        $scope.form.account_number = $scope.form.supplier.account_number;
                        $scope.form.account_name = $scope.form.supplier.account_name;
                        $scope.form.bank_name = $scope.form.supplier.bank_name;
                        $scope.form.bank_province_id = $scope.form.supplier.bank_province_id;
                        $scope.form.bank_branch = $scope.form.supplier.bank_branch;
                        if ($scope.form.bank_province_id) {
                            let province = $scope.VNProvinces.find(province => $scope.form.bank_province_id == province.id);
                            if (province) {
                                $scope.form.branch_province_name = province.name;
                            }
                        }
                    }
                }
            },
        }, $scope);
    }
    $scope.$on('employeeApprove', function(event, data) {
        $scope.form.approver = data;
        $scope.form.approver_role_id = $scope.form.approver.roles[0].id;
    });

    $scope.selectValidSigner = function(data) {
        $scope.form.signer = data;
        $scope.form.signer_role_id = $scope.form.signer.roles[0].id;
        $scope.$applyAsync();
        $scope.searchEmployee.close();
    }

    {{-- @include('partials.modals.js.searchEmployeeJs') --}}
    @include('partials.modals.searchEmployee_v2', ['permission' => 'Ký hợp đồng', 'callback' => '$scope.selectValidSigner(obj)', 'title' => 'Người ký hợp đồng'])

