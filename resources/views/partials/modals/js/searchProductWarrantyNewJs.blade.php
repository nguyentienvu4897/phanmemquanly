$scope.searchProduct = {
    product_name: '',
    contract_code: '',
    serial: '',
}
var searchProductTable;

$scope.resetSearchProduct = function() {
    $scope.searchProduct = {
      product_name: '',
      contract_code: '',
      serial: '',
    }
    $scope.searchProducts();
}
$scope.searchProducts = function () {
  const filters = {
      product_name: $scope.searchProduct.product_name,
      contract_code: $scope.searchProduct.contract_code
  }
  if (!searchProductTable) {
        searchProductTable = $('#search-product-table').DataTable({
          processing: true,
          serverSide: true,
          order: [],
          ajax: {
            url: "{!! route('handoverAcceptanceRecord.searchProductWithContract') !!}",
            data: function (d) {
              d.customer_id = $scope.form.customer_id;
              d.product_name = $scope.searchProduct.product_name;
              d.contract_code = $scope.searchProduct.contract_code;
              d.serial = $scope.searchProduct.serial;
            }
          },
          language: i18nDataTable,
          columns: [
              {data: 'DT_RowIndex', orderable: false, className: "text-center"},
              {data: 'product_name'},
              {data: 'model_name'},
              {data: 'code'},
              {data: 'contract_code'},
              {data: 'serial'},
              {data: 'handover_date'},
              {data: 'guarantee_day'},
              {data: 'guarantee_date_expired'},
          ],
      });
  } else searchProductTable.draw();
}

$('#search-product-table tbody').on('click', 'tr', function () {
    var product = searchProductTable.row( this ).data();
    if (!product) return;
    $scope.chooseProduct(jsonCopy(product));
});