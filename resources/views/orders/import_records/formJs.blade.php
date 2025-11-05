{{--<script>--}}


    $scope.chooseImportRecord = new BaseSearchModal({
        title: "Hợp đồng nhập khẩu",
        ajax: {
            url: "{!! route('buyContract2.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'for_import_record';
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Số hợp đồng"},
            {data: 'supplier_name', orderable: false, title: "Nhà cung cấp"},
            {data: 'payed_cost', title: "Tổng thanh toán"},
            {data: 'created_by', orderable: false, title: "Người lập"},
            {data: 'created_at', title: "Ngày lập"},
{{--            {data: 'approver', title: "Người duyệt"},--}}
{{--            {data: 'approved_time', title: "Ngày duyệt"},--}}
            {data: 'status', title: "Trạng thái"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
            {
                data: 'supplier_id', search_type: "select", placeholder: "Nhà cung cấp",
                column_data: @json(\App\Model\Sale\Supplier::getForSelect())
            },
            {data: 'product', search_type: "text", placeholder: "Hàng hóa"},
            {
                data: 'status', search_type: "select", placeholder: "Trạng thái",
                column_data: @json(\App\Model\Order\BuyContract2::STATUSES)
            },
            {
                data: 'created_by',
                search_type: "select-ajax",
                placeholder: "Người tạo",
                url: '{{ route("employee.searchEmployeeByKeyword") }}'
            },
            {
                data: 'approver_id',
                search_type: "select-ajax",
                placeholder: "Người duyệt",
                url: '{{ route("employee.searchEmployeeByKeyword") }}'
            },
            {data: 'pi_number', search_type: "text", placeholder: "Số PI"},
            {data: 'order_code', search_type: "text", placeholder: "Yêu cầu đặt hàng"},
        ],
        search_by_time: true,
    }, function (obj) {
        $scope.addBuyContract(obj);
    });

    $scope.addBuyContract = function (data) {
        swal({
            title: "Nếu bạn chọn hợp đồng này, những sản phẩm hiện có trên màn hình sẽ bị thay thế bởi sản phẩm của hợp đồng này.",
            text: "Bạn có chắc chắn muốn dùng?",
            type: "warning",
            showCancelButton: true,
            confirmButtonClass: "btn-danger",
            confirmButtonText: "Xác nhận",
            cancelButtonText: "Hủy",
            closeOnConfirm: true
        }, function (isConfirm) {
            if (isConfirm) {
                $scope.chooseBuyContract(data);
                $scope.chooseImportRecord.close();
            }
        })
    };

    $scope.chooseBuyContract = function (data) {
        sendRequest({
            type: "GET",
            url: `/admin/orders/buy_contract2/getDataForImportRecord/${data.id}`,
            success: function (response) {
                let data = response.data;
                $scope.form = new BuyContract2(data, {mode: 'edit', scope: $scope});
console.log($scope.form.signer)
                $scope.buyContract2 = data;
$scope.$applyAsync();
            }
        })
    }

    $scope.removeParent = function () {
        $scope.buyContract2 = {};
    }


$scope.deleteFile = function(index) {

$scope.form.documents.splice(index, 1);
}
