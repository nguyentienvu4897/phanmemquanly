{{--<script>--}}
$scope.loading = {};
$scope.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
$scope.currencies = currencies;
$scope.nations = @json(\App\Model\Common\Nation::getForSelect());
$scope.ports = @json(App\Model\Order\Port::getForSelect());
$scope.conditions = @json(App\Model\Order\ShippingCondition::getForSelect());
$scope.delivery_specifications = @json(App\Model\Order\DeliverySpecification::getForSelect());
$scope.shipping_methods = SHIPPING_METHODS;

$scope.getFileName = getFileName;
$scope.addition_attachments = [];

$scope.tabs = {
    'tabs': ['tabs'],
    'tong_hop_theo_vat': [],
}

$scope.tabHasError = function(tab) {
    if (!$scope.tabs[tab] || !$scope.errors) return false;
    for (let key in $scope.errors) {
        if ($scope.tabs[tab].includes(key)) return true;
    }
    return false;
}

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

$scope.chooseShippingQuotationModal = new BaseSearchModal({
    title: "Báo giá vận chuyển quốc tế",
    ajax: {
        url: "{!! route('delivery_international_requests.searchData') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
        }
    },
    language: i18nDataTable,
    columns: [
        {data: 'DT_RowIndex', orderable: false, title: "STT"},
        {data: 'code', orderable: false, title: "Số phiếu"},
        {data: 'contractable_link', orderable: false, title: "Hợp đồng"},
        {data: 'invoice_link', orderable: true, title: "Invoice"},
        {data: 'delivery_time', orderable: true, title: "Thời gian giao"},
        {data: 'deadline_quote', orderable: true, title: "Hạn báo giá"},
        {data: 'created_at', orderable: false, title: "Ngày lập"},
        {data: 'created_by', orderable: false, title: "Người lập"},
    ],
    search_columns: [
        {data: 'code', search_type: "text", placeholder: "Số báo giá"},
        {
            data: 'created_by', search_type: "select", placeholder: "Người lập",
            column_data: EMPLOYEES
        },
    ]
}, function(obj) {
    $scope.addQuotationParent(obj);
});

$scope.addQuotationParent = function(quotationData) {
    swal({
        title: "Nếu bạn chọn báo giá này, những  số liệu có trên màn hình sẽ được thay thế bằng báo giá của bạn.",
        text: "Bạn có chắc chắn muốn dùng?",
        type: "warning",
        showCancelButton: true,
        confirmButtonClass: "btn-danger",
        confirmButtonText: "Xác nhận",
        cancelButtonText: "Hủy",
        closeOnConfirm: true
    }, function(isConfirm) {
        if (isConfirm) {
            $scope.chooseQuotation(quotationData);
            $scope.chooseShippingQuotationModal.close();
        }
    })
};

$scope.chooseQuotation = function(quotationData) {
    sendRequest({
        type: "GET",
        url: `/admin/delivery_international_general/${quotationData.id}/getDataForCopy`,
        success: function(response) {
            let quotation = response.data;
            $scope.form = new DeliveryInternationalGeneral(quotation, {scope: $scope});

            // $("#customer-demands").val(quotation.customer_demands).trigger('change');
            // if($scope.form.customer) {
            //     $scope.getListComboCategory($scope.form.customer.id)
            // }

            $scope.$applyAsync();
            // $scope.form.tabs.forEach(tab => $scope.updateStock(tab));
        }
    })
}

