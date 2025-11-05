$scope.loading = {};
$scope.price_types = price_types;

$scope.tabs = {
    'template': getTemplateValidate,
    'thanh_toan': getPaymentValidate,
    'dieu_chinh': getAdjustValidate
}

function getTemplateValidate() {
    return ['template', 'contract_type'];
}

function getPaymentValidate() {
    return ['credit_limit', 'payment_method', 'payment_slow_limit'];
}

function getAdjustValidate() {
    let adjusted_price = $scope.form.products.map((e, i) => 'products.' + i + '.adjusted_price');
    return [...adjusted_price];
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab]().includes(key)) return true;
    }
    return false;
}

$scope.trustAsHtml = function (html) {
    return $sce.trustAsHtml(html);
};

$scope.chooseQuotationModal = new BaseSearchModal({
    title: "Báo giá",
    ajax: {
        url: "{!! route('quotation.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.quotation_type = 1;
            d.status = 1;
            d.type = 'index';
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', title: "Số báo giá"},
        {data: 'customer_id', title: "Khách hàng"},
        {data: 'created_at', title: "Ngày lập"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Số báo giá"},
        {data: 'customer_name', search_type: "text", placeholder: "Khách hàng"},
    ]
}, function(obj) {
    $scope.addQuotationParent(obj);
});

$scope.addQuotationParent = function(quotationData) {
    sendRequest({
        type: 'GET',
        url: `/admin/quotations/${quotationData.id}/getDataForRuleContract`,
        success: function(response) {
            if (response.success) {
                let quotation = response.data;

                if($scope.form.parent_contract) {
                    if(quotation.price_type != $scope.form.parent_contract.price_type) {
                        toastr.warning('Phụ lục phải cùng bảng giá với hợp đồng gốc');
                        return;
                    }
                }

                $scope.form.quotation = quotation;
                $('.select2').trigger('change');
                $('#searchQuotation').modal("hide");
            } else {
                toastr.warning(response.message);
            }
        },
    });
};

@include('partials.modals.searchEmployee_v2', ['permission' => 'Duyệt hợp đồng nguyên tắc', 'callback' => '$scope.form.chooseApprover(obj);this.close();$scope.$applyAsync()']);
