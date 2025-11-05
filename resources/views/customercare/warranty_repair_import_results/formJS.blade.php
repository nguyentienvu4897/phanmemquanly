{{--<script--}}
$scope.account_companies = @json(\App\Model\Common\CompanyAccount::getForSelect());
$scope.employees = EMPLOYEES;

$scope.calculateHourDifference = (startTime, endTime) => {
  if(!startTime || !endTime) return null;
  const [startHour, startMinute] = startTime.split(':').map(Number);
  const [endHour, endMinute] = endTime.split(':').map(Number);

  if (isNaN(startHour) || isNaN(startMinute) || isNaN(endHour) || isNaN(endMinute)) {
    return null;
  }
  // Create Date objects for the same date, but with the provided hours and minutes
  const startDate = new Date(0, 0, 0, startHour, startMinute);
  const endDate = new Date(0, 0, 0, endHour, endMinute);

  // Calculate the time difference in milliseconds
  let timeDifference = endDate.getTime() - startDate.getTime();

  // If the end time is earlier than the start time (crossing midnight)
  // Add a day to the time difference
  if (timeDifference < 0) {
    timeDifference += 24 * 60 * 60 * 1000; // 24 hours in milliseconds
  }

  // Calculate the difference in hours
  const differenceInHours = timeDifference / (60 * 60 * 1000);

  return differenceInHours.toFixed(1);
}

$scope.calculateHourDifferenceAfterChange = (p) => {
    const time = $scope.calculateHourDifference(p.checkin_actual, p.checkout_actual)
    p.time_actual = time
}

$scope.addProduct = (product) => {
    sendRequest({
        type: 'GET',
        url: `/admin/products/${product.id}/getData`,
        success: function(response) {
            let data = response.data;
            if ($scope.form.type_add_product == 'assembly') {
                let productData = {
                    product_id: data.product_id,
                    product_name: data.name,
                    product_code: data.code,
                    model_id: data.model.id,
                    model_name: data.model.name,
                    unit_id: data.units[0].unit_id,
                    unit_name: data.units[0].name,
                    units: data.units,
                    rate_effort: data.norm || 1
                };
                $scope.form.addAssembly(productData);
            } else if ($scope.form.type_add_product == 'merchandise') {
                let productData = {
                    product_id: data.product_id,
                    product_name: data.name,
                    unit_id: data.units[0].unit_id,
                    unit_name: data.units[0].name,
                };
                $scope.form.addMerchandise(productData);
            }
            toastr.success('Thêm thành công');
        }
    }, $scope);
}


$scope.getFileName = getFileName;
$scope.addition_attachments = [];

$scope.addFile = function(key) {
    if (!$scope.addition_attachments[key]) $scope.addition_attachments[key] = [];
    $scope.addition_attachments[key].push({});
	return $scope.addition_attachments[key][$scope.addition_attachments[key].length - 1];
}

$scope.removeFile = function(key, index) {
    $scope.addition_attachments[key].splice(index, 1);
}

$(document).on('change', '.attachments', function (e) {
    let index = $(this).data('index');
    let key = $(this).data('key');
    let filename = e.target.files[0].name;
    $scope.addition_attachments[key][index].name = filename;
    $scope.$apply();
})

$(document).on('change', '.sw_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.service_warrantys[index].file_name = filename;
    $scope.$applyAsync();
})

$(document).on('change', '.sr_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.service_repairs[index].file_name = filename;
    $scope.$applyAsync();
})

$(document).on('change', '.dcost_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.delivery_costs[index].file_name = filename;
    $scope.$applyAsync();
})

$(document).on('change', '.ocost_attachments', function (e) {
    let index = $(this).data('index');
    let filename = e.target.files[0].name;
    $scope.form.other_costs[index].file_name = filename;
    $scope.$applyAsync();
})

// $scope.stt1 = 'I';
// $scope.stt2 = $scope.form.product_warrantys.length ? 'II' : 'I';
// $scope.stt3 = ($scope.form.product_warrantys.length && $scope.form.product_repairs.length) ?
//      'III' : (($scope.form.product_warrantys.length || $scope.form.product_repairs.length) ? 'II' : 'I');
//
// $scope.stt4 = $scope.stt3 == 'III' ? 'IV' : ($scope.stt3 == 'II');
// $scope.stt5 = $scope.stt4 == 'IV' ? 'V' : 'IV';

@include('partials.modals.js.searchProductJs')
@include('partials.modals.js.searchEmployeeJs')


