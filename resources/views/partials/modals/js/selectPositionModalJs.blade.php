@include('warehouse.warehouseLevel')
$scope.searchPositionQuery = {};

var searchPositionTable;
$scope.selectPosition = function(obj, product_id, unit_id, warehouse_id, type = null, company_id = null) {
    if (type) searchPositionType = type;
    $("#searchPosition").modal('show');
    $scope.position_obj = obj;
    $scope.searchPositionQuery = {
        product_id, unit_id, warehouse_id, company_id,
        house_id: "",
        row_id: "",
        space_id: "",
        code: ""
    };
    setTimeout(() => {
        $('.select2-in-modal').trigger('change');
    })
    $scope.searchPosition();
};

$scope.searchPosition = function () {
    if (!searchPositionTable) {
        searchPositionTable = $('#select-position-table').DataTable({
            processing: true,
            serverSide: true,
            order: [],
			ajax: {
				url: "{!! route('warehouseInfo.searchProductPosition') !!}",
				data: function (d) {
					d.product_id = $scope.searchPositionQuery.product_id;
                    d.unit_id = $scope.searchPositionQuery.unit_id;
                    d.warehouse_id = $scope.searchPositionQuery.warehouse_id;
                    d.house = $scope.searchPositionQuery.house_id;
                    d.row = $scope.searchPositionQuery.row_id;
                    d.space = $scope.searchPositionQuery.space_id;
                    d.code = $scope.searchPositionQuery.code;
                    d.type = searchPositionType;
                    d.company_id = $scope.searchPositionQuery.company_id;
				}
			},
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'code_select', orderable: false},
                {data: 'house', orderable: false},
                {data: 'row', orderable: false},
                {data: 'space', orderable: false},
                {data: 'qty_text'},
            ],
        });
    } else searchPositionTable.draw();
};

$(document).on('click', '#select-position-table tbody tr a', function (e) {
    e.preventDefault();
    var tr = $(this).closest('tr');
    var position = searchPositionTable.row( tr ).data();
    if (!position) return;
    $scope.choosePosition($scope.position_obj, position);
});
