let searchPrepickDetailCustomQuery = {};
$scope.searchPrepickDetailQuery = {
    customer_id: "",
};

$scope.customers = @json(App\Model\Sale\Customer::getForSelect());

var searchPrepickDetailTable;
$scope.searchPrepickDetail = function() {
    $("#searchPrepickDetail").modal('show');
    $scope.searchPrepickDetailQuery = {
        customer_id: "",
    };
    setTimeout(() => {
        $('.select2-in-modal').trigger('change');
    })
    $scope.prepickDetailSearchData();
};

$scope.prepickDetailSearchData = function () {
    if (!searchPrepickDetailTable) {
        searchPrepickDetailTable = $('#search-prepick-detail-table').DataTable({
            processing: true,
            serverSide: true,
            order: [],
			ajax: {
				url: "{!! route('warehouseInfo.prepickDetailSearchData') !!}",
				data: function (d) {
					d.customer_id = $scope.searchPrepickDetailQuery.customer_id;
                    d.employee_id = searchPrepickDetailCustomQuery.employee_id;
                    d.product_id = searchPrepickDetailCustomQuery.product_id;
                    d.type = 'accounting';
				}
			},
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {
                    data: 'customer', orderable: false,
                    render: function(data) {
                        return data.fullname;
                    }
                },
                {
                    data: 'qty',
                    render: function(data) {
                        return Number(data);
                    }
                },
                {
                    data: 'expire_date',
                    render: function(data) {
                        return moment(data, 'YYYY-MM-DD').format('DD/MM/YYYY');
                    }
                },
            ],
        });
    } else searchPrepickDetailTable.draw();
};

$(document).on('click', '#search-prepick-detail-table tr', function (e) {
    e.preventDefault();
    var detail = searchPrepickDetailTable.row( $(this) ).data();
    if (!detail) return;
    $scope.selectPrepickDetail(detail);
});
