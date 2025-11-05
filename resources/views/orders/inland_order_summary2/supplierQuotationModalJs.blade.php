app.controller('Order', function($scope, $sce) {
    $scope.form = {
        suppliers: @json($suppliers),
        get contacts() {
            if (!this.suppliers || !this.supplier_id) return [];
            return this.suppliers.find(val => val.id == this.supplier_id).contacts;
        }
    };

    $scope.loading = {};
    $scope.languages = languages;
    $scope.form.lang = 'en';

    $scope.suppliers = @json($suppliers);
    $scope.ruleContracts =  {};

    $scope.changeSupplier = function (form) {
        $scope.form.contract_id = null;
        $.ajax({
            type: 'GET',
            url: "{{route('ruleContract.getContractByCustomer')}}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                supplier_id: $scope.form.supplier_id,
            },
            success: function(response) {
                if (response.success) {
                    $scope.ruleContracts = response.data;
                }
            },
            error: function(err) {
                console.log(err);
            },
            complete: function() {
                $scope.$applyAsync();
            }
        });
    }

    $(document).on('click', '.printQuotation', function() {
        $scope.form.id = $(this).data('id');
        $scope.supplierQuotationModal();
    })

    $scope.supplierQuotationModal = function() {
        $scope.form.supplier_id = '';
        $scope.form.lang = 'en';
        $('#supplierQuotation').modal('show');
        setTimeout(() => {
            $('#supplierQuotation .select2-in-modal').trigger('change');
        })
    }

    $scope.validateLanguage = function(form, action) {
        if (!form.lang) return;
        $scope.loading.validate = true;
        $.ajax({
            type: 'GET',
            url: "/admin/orders/inland_order_summary2/" + $scope.form.id + "/validateLanguage?lang=" + form.lang,
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            success: function(response) {
                if (response.success) {
                    if (response.valid) document.getElementById(action).click();
                    else toastr.warning(response.message);
                }
            },
            error: function(err) {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.validate = false;
                $scope.$applyAsync();
            }
        });
    }
})
