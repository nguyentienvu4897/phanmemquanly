{{--<script>--}}
$scope.arrayInclude = arrayInclude;
$scope.tabs = {
    'thong_tin': getInfoValidate,
    'pham_vi': getScopeValidate,
}
$scope.getFileName = getFileName;

function getInfoValidate() {
    return ['name', 'code', 'from_date', 'to_date', 'note', 'status'];
}

function getScopeValidate() {
    return ['scope', 'companies', 'customers', 'customer_groups', 'sellers', 'departments'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.arrayInclude = arrayInclude;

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

$scope.addNewCampaign = function() {
    $scope.form.addNewCampaign()
}

$scope.categories = @json(\App\Model\Sale\ComboCategory::getForSelect());
$scope.currentCampaign = 0;
$scope.searchProductType = 'product';

$scope.addOption = function(o) {
    $scope.current_option = o;
    $scope.searchProductType = 'option';
}

$scope.addComboProduct = function(index) {
    $scope.searchProductType = 'product';
    $scope.currentCampaign = index;
    console.log(index)
}

$scope.addNewGifts = function() {
    $scope.form.addGifts()
    setTimeout(() => {
        $('select.select2').select2();
    })
}

$scope.removeCampaigns = function(index) {
    $scope.form.removeCampaign(index)
}

$scope.removeGift = function(index) {
    $scope.form.removeGift(index)
}

$scope.addProduct = function(product) {
    if ($scope.searchProductType == 'product') {
        if ($scope.form.combo_campaigns[$scope.currentCampaign].checkExist(product.id)) return toastr.warning('Hàng hóa đã được chọn');
    } else {
        if ($scope.current_option.checkExist(product.id)) return toastr.warning('Hàng hóa đã được chọn');
    }
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            if (response.success) {
                if ($scope.searchProductType == 'product') $scope.form.combo_campaigns[$scope.currentCampaign].addProduct(response.data);
                else $scope.current_option.addProduct(response.data);
                toastr.success('Thêm thành công');
            }
        }
    }, $scope);
};

$scope.tabs = {
    'hang_hoa': getProductValidate,
    'chi_tiet': getDetailValidate
}

function getProductValidate() {
    return ['products'];
}

function getDetailValidate() {
    return ['checkpoints'];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.arrayInclude = arrayInclude;

$scope.initComboCategory = function(quotationData) {
    sendRequest({
        type: "GET",
        url: `/admin/sale/new_combo_categories/${quotationData.id}/getDataForCopy`,
        success: function(response) {
            let data = response.data;
            $scope.form = new ComboCategory(data);
            $scope.form.companies = $scope.form.companies.map(val => val.id);
            $scope.form.customer_groups = $scope.form.customer_groups.map(val => val.id);
            $scope.form.departments = $scope.form.departments.map(val => val.id);
            console.log($scope.form);
            $scope.$applyAsync();
        }
    })
}
