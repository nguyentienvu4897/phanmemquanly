$scope.searchRequestQuery = {
    code: "",
};

var searchRequestTable;
$scope.selectRequest = function() {
    $("#searchRequest").modal('show');
    $scope.searchRequestQuery = {
        code: "",
    };
    setTimeout(() => {
        $('.select2-in-modal').trigger('change');
    })
    $scope.searchRequest();
};

$scope.searchRequest = function () {
    if (!searchRequestTable) {
        searchRequestTable = $('#search-request-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
			ajax: {
				url: "{!! route('inlandOrderRequest.searchForInlandContract') !!}",
				data: function (d) {
					d.code = $scope.searchRequestQuery.code;
                    d.buyer_id = $scope.form.created_by || DEFAULT_USER.id;
				}
			},
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false},
                {data: 'code'},
                {data: 'fullname'},
                {data: 'created_at'},
            ],
        });
    } else searchRequestTable.draw();
};

$(document).on('click', '#search-request-table tr a', function (e) {
    e.preventDefault();
    var tr = $(this).closest('tr');
    var request = searchRequestTable.row( tr ).data();
    if (!request) return;
    $scope.chooseRequest(request);
});
