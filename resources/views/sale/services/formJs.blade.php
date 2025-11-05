@include('partials.modals.js.searchProductJs')
$scope.units = @json(\ App\Model\Product\Unit::getForSelect());
$scope.note_maintenances = @json(\ App\Model\Sale\NoteMaintenance::getForSelect());
$scope.levelsMaintain = @json(\ App\Model\Sale\Level::getForSelect());
$scope.addProduct = function(product) {
    $scope.form.addProduct(product);
{{--    sendRequest({--}}
{{--        type: 'GET',--}}
{{--        url: `/admin/products/${product.id}/getData`,--}}
{{--        success: function(response) {--}}
{{--            if (response.success) {--}}
{{--                $scope.form.addProduct(response.data);--}}
{{--                toastr.success('Thêm thành công');--}}
{{--            }--}}
{{--        }--}}
{{--    }, $scope);--}}
};

$scope.chooseProductGroup = new BaseSearchModal({
    title: "Nhóm hàng hóa",
    ajax: {
        url: "{!! route('groups.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.status = 1;
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT", width: '50px', class: 'text-center'},
        {data: 'name', title: "Tên nhóm"},
    ],
    search_columns: [
        {data: 'name', search_type: "text", placeholder: "Tên nhóm"},
    ]
}, function(obj) {
    $scope.addProductGroup(obj);
});

$scope.addProductGroup = function (group) {
    $scope.loading.submit = true;
    sendRequest({
        type: "GET",
        url: '{!! route('searchProduct') !!}',
        data: {
            group_id: group.id
        },
        success: function(response) {
            $scope.form.addGroupProducts(group, response.data)
            $scope.loading.submit = false;
            $scope.$applyAsync();
        }
    })
}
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


