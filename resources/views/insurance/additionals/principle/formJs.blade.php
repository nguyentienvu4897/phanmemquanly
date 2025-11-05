$scope.products = [];
$scope.loading = {};
$scope.provinces = @json($provinces);
$scope.parseNumberString = parseNumberString;
$scope.accounts = @json($accounts);
$scope.supplierId = @json($supplierId);
$scope.currency = @json(\App\Model\Accounting\Currency::getForSelect());
$scope.nations = @json(\App\Model\Common\Nation::getForSelect());
$scope.warehouses = @json(\App\Model\Warehouse\Warehouse::getByCompany());
$scope.ports = @json(App\Model\Order\Port::getForSelect());
$scope.price_types = price_types;
$scope.departments = @json(\App\Model\Common\Department::getForSelect());
$scope.getFileName = getFileName;
$scope.addition_attachments = [];

$scope.addFile = function() {
    if (!$scope.addition_attachments) $scope.addition_attachments = [];
    $scope.addition_attachments.push({});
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


$scope.selectValidSigner = function(data) {
    $scope.form.signer = data;
    $scope.form.signer_role_id = $scope.form.signer.roles[0].id;
    $scope.$applyAsync();
    $scope.searchEmployee.close();
}

$scope.trustAsHtml = function (html) {
    return $sce.trustAsHtml(html);
};

$scope.modalDiscountPercent = {};
$scope.open = function (cost) {
    $("#showModalDiscountPercent").modal('show');
    $scope.modalDiscountPercent = cost;
};

$scope.changeSupplier = function() {
    let supplier = $scope.supplierId.find(i => i.id === parseInt($scope.form.supplier_id));
    if (supplier) {
        $scope.form.contract_code = supplier.contract_code;
        $scope.form.customer_mobile = supplier.customer_mobile;
        $scope.form.customer_contact_email = supplier.customer_contact_email;
        $scope.form.tax_code = supplier.tax_code;
        $scope.form.premium_rate = supplier.premium_rate;
        $scope.form.bank_province_id = supplier.bank_province_id;
        $scope.form.bank_branch = supplier.bank_branch;
        $scope.form.account_number = supplier.account_number;
        $scope.form.account_name = supplier.account_name;
        $scope.form.business_address = supplier.business_address;
        $scope.form.customer_contact_name = supplier.customer_contact_name;
        $scope.form.customer_contact_phone = supplier.customer_contact_phone;
        $scope.form.customer_agent_name = supplier.customer_agent_name;
        $scope.form.customer_agent_position = supplier.customer_agent_position;
        $scope.form.contract_signing_date = supplier.contract_signing_date;
        $scope.form.insurance_principle_contract_id = supplier.insurance_principle_contract_id;
        $scope.form.insurance_principle_request_id = supplier.insurance_principle_request_id;
        $scope.form.insurance_principle_request_code = supplier.insurance_principle_request_code;
        $scope.form.insurance_principle_form_id = supplier.insurance_principle_form_id;
        $scope.form.insurance_principle_form_code = supplier.insurance_principle_form_code;
        $scope.form.bank_name = supplier.bank_name;
        setTimeout(() => {
            $('.bank_province_id').trigger('change');
        })
    } else {
        $scope.form = new InsurancePrincipleAdditional({}, {mode: 'edit', scope: $scope});
        setTimeout(() => {
            $('.select2').trigger('change');
            $('.select-currency').trigger('change');
            $('.bank_province_id').trigger('change');
        });
    }
}

$('.select2-supplier-all').select2({
    placeholder: "Chọn nhà cung cấp",
    allowClear: true,
    ajax: {
        delay: 350,
        url: '{{ route('searchSupplier') }}',
        data: function (params) {
            return {
                keywords: params.term
            };
        },
        dataType: 'json',
        processResults: function (data) {
            let customers = data.data.map(c => { return  {id: c.id, text: (c.code + ' - ' + c.fullname)}})
            $scope.form.customer = data.data;
            return {
                results: customers
            };
        }
    }
});

$scope.getFileName = getFileName;