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

$scope.changeEmployee = function () {
url = "{{ route('bill-assigns.getDepartmentEmployee', ['employeeId' => 'employeeId']) }}";
url = url.replace('employeeId', $scope.form.employee_id);
$.ajax({
type: 'GET',
url: url,
headers: {
'X-CSRF-TOKEN': '{!! csrf_token() !!}'
},
success: function (response) {
if (response.success) {
$scope.form.department_name = response.data.name;
} else {
toastr.warning(response.message);
$scope.errors = response.errors;
}
console.log($scope.form.department_name);
},
error: function (e) {
toastr.error('Đã có lỗi xảy ra');
},
complete: function () {
$scope.$applyAsync();
}
});
{{--return $scope.employees.filter(e => e.department_id == $scope.form.department_id);--}}

}






