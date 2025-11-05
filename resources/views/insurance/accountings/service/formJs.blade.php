$scope.products = [];
$scope.loading = {};
$scope.types = @json(\App\Model\Insurance\InsurancePrincipleAccounting::type_for_select());
$scope.accounts = @json(\App\Model\Accounting\Account::getAccountsForSelect());
$scope.works = @json(\App\Model\Accounting\Work::getForSelect());
$scope.cost_debts = @json(\App\Model\Accounting\CostDebt::getForSelect());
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

$scope.parseNumberString = parseNumberString;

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