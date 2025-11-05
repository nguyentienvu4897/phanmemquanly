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
        $scope.form.tax_code = supplier.tax_code;
        $scope.form.premium_rate = supplier.premium_rate;
        $scope.form.bank_province_id = supplier.bank_province_id;
        $scope.form.bank_branch = supplier.bank_branch;
        $scope.form.account_number = supplier.account_number;
        $scope.form.account_name = supplier.account_name;
        $scope.form.business_address = supplier.business_address;
        $scope.form.customer_contact_name = supplier.customer_contact_name;
        $scope.form.customer_contact_phone = supplier.customer_contact_phone;
        $scope.form.customer_contact_email = supplier.customer_contact_email;
        $scope.form.customer_agent_name = supplier.customer_agent_name;
        $scope.form.customer_agent_position = supplier.customer_agent_position;
        $scope.form.contract_signing_date = supplier.contract_signing_date;
        $scope.form.insurance_principle_contract_id = supplier.insurance_principle_contract_id;
        $scope.form.bank_name = supplier.bank_name;
        $scope.form.insurance_principle_form_id = supplier.insurance_principle_form_id;
        $scope.form.insurance_principle_form_code = supplier.insurance_principle_form_code;
        $scope.form.insurance_principle_request_id = supplier.insurance_principle_request_id;
        $scope.form.insurance_principle_request_code = supplier.insurance_principle_request_code;
        $scope.form.invoice2_id = supplier.invoice2_id;
        $scope.form.buy_contract2_id = supplier.buy_contract2_id;
        $scope.form.buy_contract2_code = supplier.buy_contract2_code;
        $scope.form.invoice2_date = supplier.invoice2_date;
        $scope.form.invoice2_code = supplier.invoice2_code;
        $scope.form.start_port_id = supplier.start_port_id;
        $scope.form.end_port_id = supplier.end_port_id;
        $scope.form.release_address = supplier.release_address;
        $scope.form.weight = supplier.weight;
        $scope.form.waybill_number = supplier.waybill_number;
        $scope.form.product_name = supplier.product_name;
        $scope.form.insurance_number = supplier.insurance_number;
        $scope.form.insurance_number_currency_id = supplier.insurance_number_currency_id;
        $scope.form.package_number = supplier.package_number;
        setTimeout(() => {
            $('.bank_province_id').trigger('change');
            $('.select2').trigger('change');
        })
    } else {
        $scope.form = new InsurancePrincipleFormAfter({}, {mode: 'edit', scope: $scope});
        setTimeout(() => {
            $('.bank_province_id').trigger('change');
            $('.select2').trigger('change');
        })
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