{{--<script>--}}
    $scope.roads_default = @json(\App\Model\Common\Road::getForSelect());
    $scope.transport_type_defaults  = @json(\App\Model\Common\TransportType::getForSelect());
    $scope.vehicles = @json(\App\Model\Common\Vehicle::getForSelect());
    $scope.tpDelivery = @json($tp_delivery);
    $scope.movingNorm  = @json($movingNormRoads);
    $scope.fuels  = @json(\App\Model\Common\Fuel::getForSelect());
    $scope.night_stay = 0;
    $scope.room_stay = 0;
    let road_moving_norm_ids = $scope.movingNorm.map(item => item.road_id)


    @include('partials.modals.js.DeliveryPlace')
    @include('partials.modals.js.searchCustomerJs')

    $scope.jobassign_types = [
        {id: 1, name: 'Phiếu việc cần giao'},
        {id: 2, name: 'Phiếu đề xuất công viêệc'},
    ];

    $scope.getResultStatus = function (status) {
        if(status == 1) return 'Hoàn thành'
        if(status == 2) return 'Hủy'
        if(status == 3) return 'Dừng'
    }

    $scope.changeTimeBusiness = function (form) {
        var startDay = new Date(form._from_time);
        var endDay = new Date(form._to_time);
        var millisBetween = startDay.getTime() - endDay.getTime();
        var days = (millisBetween / (1000 * 3600 * 24));
        // số đêm lưu trú mỗi phòng
        $scope.night_stay = Math.round(Math.abs(days)) - 1;
        $scope.room_stay = Math.round($scope.form.employees.length / 2)

        $scope.form.number_night = $scope.night_stay * $scope.room_stay;
    }

    $scope.choosePlace = function() {
        $("#openMapModal").modal('show');
        $scope.$broadcast('openMap');
        <!-- $scope.resetSearchProduct(); -->
    };

    $scope.business_types = [
        {id: 1, name: 'Phiếu công tác kỹ thuật'},
        {id: 2, name: 'Phiếu công tác khác'},
    ];

    $scope.types_car = [
        {
            id: 1, text: 'Xe ngoài'
        },
        {
            id: 2, text: 'Xe giao khoán KD'
        },
        {
            id: 3, text: 'Xe công ty'
        }
    ];

    $scope.addEmployee = function(employee) {
        let emp = {
            employee_id: employee.id,
            fullname: employee.name,
            is_leader: false,
            isShow: true,
            details: [
                {
                    is_road_enter: false,
                    is_2_way: false,
                    norm_fuel: 0,
                    transportTypes:null,
                    ticket_price: 0,
                    price_fuel: 0,
                    total_price_fuel: 0,
                    approved_ticket_price: 0,
                    cost_trip: 0,
                }
            ]
        }
        $scope.form._employees.push(new PaymentProfileEmployee(emp, $scope.form))
        toastr.success('Thêm thành công');

        $scope.$applyAsync();
    }

    $scope.chooseContract = function(contract) {
        $scope.form.contract_id = contract.id;
        $scope.form.contract_code = contract.code;

        $scope.form.contract_type = 'firm_contract';
        if(contract.contract_type == "Hợp đồng dịch vụ BH - SC") {
            $scope.form.contract_type = 'wr_contract';
        }

        toastr.success('Thêm thành công');

        $scope.searchAllContract.close();
        $scope.$applyAsync();
    }

    $scope.searchEmployee = new BaseSearchModal({
            title: "Chọn nhân viên",
            ajax: {
                url: "{{route('searchEmployee')}}",
                data: function (d, context) {
                    DatatableSearchModal.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Mã"},
                {data: 'name', title: "Tên"},
                {data: 'department_name', title: "Phòng ban"},
            ],
            search_columns: [
                {data: 'keyword', search_type: "text", placeholder: "Mã hoặc họ tên"},
            ],
            in_modal:true
        },
        function(obj) {
            $scope.addEmployee(obj);
        });

    $scope.addition_toll_cost_attachment = [];

    $scope.addFile = function() {
        if (!$scope.addition_toll_cost_attachment) $scope.addition_toll_cost_attachment = [];
        $scope.addition_toll_cost_attachment.push({});
    }

    $scope.removeFile = function(index) {
        $scope.addition_toll_cost_attachment.splice(index, 1);
    }

    $scope.addition_toll_cost_attachment = [];

    $scope.addFile = function() {
        if (!$scope.addition_toll_cost_attachment) $scope.addition_toll_cost_attachment = [];
        $scope.addition_toll_cost_attachment.push({});
    }

    $(document).on('change', '.attachments', function (e) {
        let index = $(this).data('index');
        let filename = e.target.files[0].name;
        $scope.addition_toll_cost_attachment[index].name = filename;
        $scope.$apply();
    })

    $(document).on('change', '.file_cost_stay_attachments', function (e) {
        let filename = e.target.files[0].name;
        $scope.form._file_cost_stay_name = filename;
        $scope.$apply();
    })

    $(document).on('change', '.other_cost_attachments', function (e) {
        let index = $(this).data('index');
        let filename = e.target.files[0].name;
        $scope.form.other_costs[index]._file_name = filename;
        $scope.$apply();
    })

    $scope.setCustomer = function (customer) {
        $scope.form.customer_name = customer.fullname;
        $scope.form.customer_code = customer.code;
        $scope.form.customer_id = customer.id;
    }

    $scope.searchAllContract = new BaseSearchModal({
        title: "Hợp đồng",
        ajax: {
            url: "{{route('searchContract')}}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'handover_record';
                d.customer_id = $scope.form.customer_id;
                if (!d.contract_type) d.contract_type = 1;
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'contract_type', title: "Loại hợp đồng"},
            {data: 'contract_code', title: "Số hợp đồng"},
            {data: 'customer_id', orderable: false, title: "Khách hàng"},
            {data: 'payed_cost', title: "Tổng thanh toán"},
            {data: 'approved_date', title: "Ngày duyệt"},
            {data: 'approver', orderable: false, title: "Người duyệt"},
        ],
        search_columns: [
            {
                data: 'contract_type', search_type: "select", placeholder: "Loại hợp đồng",
                column_data: [
                    {id: 'firm', name: 'Hợp đồng hãng'},
                    {id: 'wr_service_contract', name: 'Hợp đồng dịch vụ'},
                ]
            },
            {data: 'code', search_type: "text", placeholder: "Số hợp đồng"},
        ],
        in_modal: true
    }, function(obj) {
        $scope.chooseContract(obj);
    })

    // 123
    $scope.searchWrAssignTask = new BaseSearchModal({
        title: "Tìm kiếm việc được giao",
        ajax: {
            url: "{{route('searchWrAssignTask')}}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
            }
        },
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Số phiếu giao việc"},
            {data: 'wr_service_contract_code', title: "Số hợp đồng"},
            {data: 'customer', title: "Khách hàng"},
            {data: 'expected_time', title: "Thời gian dự kiến"},
            {data: 'sum_amount_rate_effort', orderable: false, title: "Tổng công định mức"},
            {data: 'status', title: "Trạng thái"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Số phiếu giao việc"},
            {data: 'contract_code', search_type: "text", placeholder: "Số hợp đồng"},
        ],
        in_modal: true
    }, function(obj) {
        $scope.addAssignTask(obj);
    }, {size: 'large'})

    $scope.addAssignTask = function(obj) {

        console.log(obj)
        let emp = {
            employee_id: employee.id,
            fullname: employee.name,
            is_leader: false,
            isShow: true,
            details: [
                {
                    is_road_enter: false,
                    is_2_way: false,
                    norm_fuel: 0,
                    transportTypes:null,
                    ticket_price: 0,
                    price_fuel: 0,
                    total_price_fuel: 0,
                    approved_ticket_price: 0,
                    cost_trip: 0,
                }
            ]
        }
        $scope.form._employees.push(new PaymentProfileEmployee(emp, $scope.form))
        toastr.success('Thêm thành công');

        $scope.$applyAsync();
    }

    /** change thay đổi tuyến đường. cập nhật lại phương tiện và số km **/
    $scope.changeRoad = (detail) => {
        let moving_norm = $scope.movingNorm.find(val => val.road_id == detail.road_id);
        let transport_type_ids = moving_norm.details.map( val => val.transport_type_id);
        detail.transportTypes = $scope.transport_type_defaults.filter(val => transport_type_ids.includes(val.id));
        if(detail.is_2_way) {
            detail.km = parseInt(moving_norm.km) * 2
        } else {
            detail.km = parseInt(moving_norm.km)
        }
    }

    /** change thay đổi loại xe **/
    $scope.changeTypeCar = (detail) => {
        if(detail.type_car == 1 || detail.type_car == 2) {
            detail.license_plate_id = null;
        } else if(detail.type_car == 3) {
            detail.license_plates = null
        }
    }

    /** change thay đổi bsx **/
    $scope.changeLicensePlates = (detail) => {
        detail.norm_fuel = detail.km;
        let vehicle = $scope.vehicles.find(val => val.license_plate_id == detail.license_plate_id);

        if(vehicle) {
            let vehicleTp = $scope.tpDelivery.vehicles.find(val => val.vehicle_category_id == vehicle.vehicle_category_id);
            if(vehicleTp) {
                let payload = vehicleTp.payloads.find(val => val.vehicle_payload_id == vehicle.vehicle_payload_id);
                if(payload) {
                    detail.norm_fuel = detail.km * payload.fuel;
                }
            }

            // lấy đơn giá xăng theo xe
            detail.price_fuel = $scope.fuels.find(val => val.id == vehicle.fuel_id)?.price;
            // tiền xăng

            detail._total_price_fuel = Math.round(detail._price_fuel * detail.norm_fuel * detail.km);

        }
    }

    /** change thay đổi đi 2 chiềuu **/
    $scope.changeTwoWay = (detail) => {
        if(detail.is_2_way) {
            detail.km *= 2;

            if(detail.type_car == 3) {
                detail.norm_fuel *= 2;
            }

            detail._ticket_price *= 2;
        } else {
            detail.km /= 2;
            if(detail.type_car == 3) {
                detail.norm_fuel /= 2;
            }
            detail._ticket_price /= 2;
        }
    }

    /** change thay đổi đi phương tiện **/
    $scope.changeTransportType = (detail) => {
        detail.ticket_price = 0
        let moving_norm = $scope.movingNorm.find(val => val.road_id == detail.road_id);
        if(moving_norm) {
            let transport_type = moving_norm.details.find( val => val.transport_type_id == detail.transport_type_id);
            if(transport_type) {
                detail.ticket_price = (transport_type.ticket_price)
            }
        }
    }


    $scope.$watch('form.business_regulation_cost', function () {
        if($scope.form) $scope.form._business_cost = $scope.form._business_regulation_cost * $scope.form.business_max_day;
    })

    $scope.$watch('form.business_max_day', function () {
        if($scope.form) $scope.form._business_cost = $scope.form._business_regulation_cost * $scope.form.business_max_day;
    })

    $scope.$watch('form.cost_regulation_stay', function () {
        if($scope.form) $scope.form._cost_stay = $scope.form._cost_regulation_stay * $scope.form.number_night;
    })

    $scope.$watch('form.number_night', function () {
        if($scope.form) $scope.form._cost_stay = $scope.form._cost_regulation_stay * $scope.form.number_night;
    })


    $scope.changeCheckbox = (employee) => {
        if(employee.is_leader) {
            let EmployeeNotCheck = $scope.form.employees.filter(val => val.is_leader == false);
            console.log(EmployeeNotCheck)
            EmployeeNotCheck.forEach((emp) => {
                emp.isShow = false
            })
        } else {
            let EmployeeNotCheck = $scope.form.employees.filter(val => (val.is_leader == false || ! val.is_leader) && val.employee_id != employee.employee_id);
            console.log(EmployeeNotCheck)
            EmployeeNotCheck.forEach((emp) => {
                emp.isShow = true
            })

            console.log(2)

        }
    }
