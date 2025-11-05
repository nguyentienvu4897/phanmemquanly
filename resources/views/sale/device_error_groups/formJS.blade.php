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
