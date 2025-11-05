    $scope.loading = {};
    $scope.warehouses = @json(\App\Model\Warehouse\Warehouse::getForSelectByStocker());
    $scope.houses = @json(\App\Model\Warehouse\House::getForSelect());
    $scope.rows = @json(\App\Model\Warehouse\Row::getForSelect());
    $scope.spaces = @json(\App\Model\Warehouse\Space::getForSelect());
    $scope.positions = @json(\App\Model\Warehouse\Position::getForSelect());
    $scope.getFileName = getFileName;

    $scope.addition_attachments = [];

    $scope.addFile = function() {
        if (!$scope.addition_attachments) $scope.addition_attachments = [];
        $scope.addition_attachments.push({});
        return $scope.addition_attachments[$scope.addition_attachments.length - 1];
    }

    $scope.removeFile = function(index) {
        $scope.addition_attachments.splice(index, 1);
    }

    $(document).on('change', '.attachments', function (e) {
        let index = $(this).data('index');
        let filename = e.target.files[0].name;
        $scope.addition_attachments[index].name = filename;
        console.log($scope.addition_attachments);
        $scope.$apply();
    })

    $(document).on('change', '#attachments-chooser', function(e) {
        Array.from(this.files).forEach(file => {
            let item = $scope.addFile();
            let index = $scope.addition_attachments.length - 1;
            setTimeout(() => {
                let e = document.getElementById(`document${index}`);
                let dataTransfer = new DataTransfer()
                dataTransfer.items.add(file)
                e.files = dataTransfer.files
                $(e).trigger('change');
            })
        });
        $scope.$apply();
    })

    $scope.tabs = {
        'hang_hoa': getPositionValidate,
        'thanh_vien': getMemberValidate,
    }

    function getPositionValidate() {
        return ['positions'];
    }

    function getMemberValidate() {
        let employee_id = $scope.form.members.map((e, i) => 'members.' + i + '.employee_id');
        let role_id = $scope.form.members.map((e, i) => 'members.' + i + '.role_id');
        return [...employee_id, ...role_id, 'members'];
    }

    $scope.tabHasError = function(tab) {
        if (!$scope.tabs[tab] || !$scope.errors) return false;
        for (let key in $scope.errors) {
            if ($scope.tabs[tab]().includes(key)) return true;
        }
        return false;
    }

    $scope.changeWarehouses = () => {
        $("#pick_all_houses").prop("checked", false);
        $("#pick_all_rows").prop("checked", false);
        $("#pick_all_spaces").prop("checked", false);
        $("#pick_all_position").prop("checked", false);
    }

    $scope.isCheckedAllHouse = (warehouse = '') => {
        let status = true;
        if (warehouse) {
            if (!$scope.warehouseHouses(warehouse).length) status = false;
            $scope.warehouseHouses(warehouse).forEach (function (h) {
                if (!arrayInclude($scope.form.houses, h.id)) {
                    status = false;
                }
            })
            $scope.findWarehouse(warehouse).pick_all_houses = status;
        } else {
            if (!$scope.form.warehouses.length) status = false;
            $scope.form.warehouses.forEach (function (w) {
                if (!$scope.findWarehouse(w).pick_all_houses) {
                    status = false;
                }
            })
        }
        return status;
    }

    $scope.findWarehouse = function(id) {
        return $scope.warehouses.find(val => val.id == id) || {};
    }

    $scope.warehouseHouses = function(warehouse) {
        if (warehouse) {
            return $scope.houses.filter(val => val.warehouse_id == warehouse);
        }
        return $scope.houses.filter(val => arrayInclude($scope.form.warehouses, val.warehouse_id));
    }

    $scope.isCheckedAllRow = (house = '') => {
        let status = true;
        if (house) {
            if (!$scope.houseRows(house).length) status = false;
            $scope.houseRows(house).forEach (function (r) {
                if (!arrayInclude($scope.form.rows, r.id)) {
                    status = false;
                }
            })
            $scope.findHouse(house).pick_all_rows = status;
        } else {
            if (!$scope.form.houses.length) status = false;
            $scope.form.houses.forEach (function (h) {
                if (!$scope.findHouse(h).pick_all_rows) {
                    status = false;
                }
            })
        }
        return status;
    }

    $scope.findHouse = function(id) {
        return $scope.houses.find(val => val.id == id) || {};
    }

    $scope.searchHouse = function() {
        let keyword = $('#search_houses').val();
        console.log(keyword);
        $.ajax({
            type: 'GET',
            url: "{{ route('house.searchByKeyword') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                keywords: keyword
            },
            success: function(response) {
                $scope.houses = response.data;
                console.log($scope.houses);
            },
            error: function(e) {

            },
            complete: function() {

                $scope.$applyAsync();
            }
        });

    }

    $scope.toggleHouse = function(e) {
        if (!$scope.form.houses) $scope.form.houses = [];
        if (e.target.checked) $scope.form.houses.push(e.target.value);
        else $scope.form.houses = $scope.form.houses.filter(val => val != e.target.value);
    }

    $scope.isCheckedAllSpace = (row = '') => {
        let status = true;
        if (row) {
            if (!$scope.rowSpaces(row).length) status = false;
            $scope.rowSpaces(row).forEach (function (s) {
                if (!arrayInclude($scope.form.spaces, s.id)) {
                    status = false;
                }
            })
            $scope.findRow(row).pick_all_spaces = status;
        } else {
            if (!$scope.form.rows.length) status = false;
            $scope.form.rows.forEach (function (r) {
                if (!$scope.findRow(r).pick_all_spaces) {
                    status = false;
                }
            })
        }
        return status;
    }


    $scope.findRow = function(id) {
        return $scope.rows.find(val => val.id == id) || {};
    }

    $scope.toggleRow = function(e) {
        if (!$scope.form.rows) $scope.form.rows = [];
        if (e.target.checked) $scope.form.rows.push(e.target.value);
        else $scope.form.rows = $scope.form.rows.filter(val => val != e.target.value);
    }

    $scope.houseRows = function(house) {
        if (house) {
            return $scope.rows.filter(val => val.house_id == house);
        }
        return $scope.rows.filter(val => arrayInclude($scope.form.houses, val.house_id));
    }

    $scope.searchRows = function() {
        let keyword = $('#search_rows').val();
        console.log(keyword);
        $.ajax({
            type: 'GET',
            url: "{{ route('row.searchByKeyword') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                keywords: keyword
            },
            success: function(response) {
                $scope.rows = response.data;

                let rows = response.data.map(val => val.id);
                Object.keys(rows).forEach(function(key) {
                    $scope.form.rows = $scope.form.rows.filter(val => val == rows[key]);
                });

            },
            error: function(e) {

            },
            complete: function() {

                $scope.$applyAsync();
            }
        });

    }

    $scope.isCheckedAllFreePosition = (warehouse) => {
        let status = true;
        if (!$scope.warehousePositions(warehouse).length) status = false;
        $scope.warehousePositions(warehouse).forEach (function (w) {
            if (!arrayInclude($scope.form.positions, w.id)) {
                status = false;
            }
        })
        $scope.findWarehouse(warehouse).pick_all_position = status;
        return status;
    }

    $scope.isCheckedAllPosition = (space = '') => {
        let status = true;
        if (space) {
            if (!$scope.spacePositions(space).length) status = false;
            $scope.spacePositions(space).forEach (function (p) {
                if (!arrayInclude($scope.form.positions, p.id)) {
                    status = false;
                }
            })
            $scope.findSpace(space).pick_all_position = status;
        } else {
            if (!$scope.form.spaces.length && !$scope.form.warehouses.length) {
                status = false;
            }
            $scope.form.spaces.forEach (function (s) {
                if (!$scope.findSpace(s).pick_all_position) {
                    status = false;
                }
            })
            $scope.form.warehouses.forEach (function (w) {
                if (!$scope.findWarehouse(w).pick_all_position) {
                    status = false;
                }
            })
        }
        return status;
    }

    $scope.findSpace = function(id) {
        return $scope.spaces.find(val => val.id == id) || {};
    }

    $scope.searchSpaces = function() {
        let keyword = $('#search_spaces').val();
        console.log(keyword);
        $.ajax({
            type: 'GET',
            url: "{{ route('space.searchByKeyword') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                keywords: keyword
            },
            success: function(response) {
                $scope.spaces = response.data;


                let spaces = response.data.map(val => val.id);
                Object.keys(spaces).forEach(function(key) {
                    $scope.form.spaces = $scope.form.spaces.filter(val => val == spaces[key]);
                });

            },
            error: function(e) {

            },
            complete: function() {
                $scope.$applyAsync();
            }
        });

    }

    $scope.toggleSpace = function(e) {
        if (!$scope.form.spaces) $scope.form.spaces = [];
        if (e.target.checked) $scope.form.spaces.push(e.target.value);
        else $scope.form.spaces = $scope.form.spaces.filter(val => val != e.target.value);
    }

    $scope.rowSpaces = function(row) {
        if (row) {
            return $scope.spaces.filter(val => val.row_id == row);
        }
        return $scope.spaces.filter(val => arrayInclude($scope.form.rows, val.row_id));
    }

    $scope.togglePosition = function(e) {
        if (!$scope.form.positions) $scope.form.positions = [];
        if (e.target.checked) $scope.form.positions.push(e.target.value);
        else $scope.form.positions = $scope.form.positions.filter(val => val != e.target.value);
    }

    $scope.spacePositions = function(space) {
        if (space) {
            return $scope.positions.filter(val => val.space_id == space);
        }
        return $scope.positions.filter(val => arrayInclude($scope.form.spaces, val.space_id));
    }

    $scope.warehousePositions = function(warehouse) {
        if (warehouse) {
            return $scope.positions.filter(val => val.warehouse_id == warehouse && !val.space_id);
        }
        return $scope.positions.filter(val => !val.space_id && arrayInclude($scope.form.warehouses, val.warehouse_id));
    }

    {{-- $scope.warehousePositions = function(warehouse) {
        if (!$scope.positions) {
            return null;
        }
        return $scope.positions.filter(val => val.warehouse_id == warehouse && !val.space_id);
    } --}}


    $scope.searchPosition = function() {
        let keyword = $('#search_position').val();
        $.ajax({
            type: 'GET',
            url: "{{ route('position.searchByKeyword') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: {
                keywords: keyword
            },
            success: function(response) {
                $scope.positions = response.data;
            },
            error: function(e) {

            },
            complete: function() {

                $scope.$applyAsync();
            }
        });

    }


    $scope.arrayInclude = arrayInclude;


    $scope.pickAllFreePositions = function (w) {
        if ($("#pick_all_free_positions" + w).is(':checked')) {
            let positions = $scope.warehousePositions(w);
            $scope.form.positions.push(...positions.map(val => val.id));
        } else {
            let positions = $scope.warehousePositions(w).map(val => val.id);
            Object.keys(positions).forEach(function (key) {
                $scope.form.positions = $scope.form.positions.filter(val => val != positions[key]);
            });
        }
    }

    $scope.pickAllHouses = function (w = '') {
        if ($("#pick_all_houses" + w).is(':checked')) {
            let houses = $scope.warehouseHouses(w);
            $scope.form.houses.push(...houses.map(val => val.id));
        } else {
            let houses = $scope.warehouseHouses(w).map(val => val.id);
            Object.keys(houses).forEach(function (key) {
                $scope.form.houses = $scope.form.houses.filter(val => val != houses[key]);
            });
        }

        Object.keys($scope.form.houses).forEach(function(el){
            $scope.form.houses[el] = parseInt($scope.form.houses[el])
        })

        $scope.form.houses = $scope.form.houses.filter((item, i, ar) => ar.indexOf(item) === i);
    }

    $scope.pickAllRows = function (h = '') {
        if ($("#pick_all_rows" + h).is(':checked')) {
            let rows = $scope.houseRows(h);
            $scope.form.rows.push(...rows.map(val => val.id));
        } else {
            let rows = $scope.houseRows(h).map(val => val.id);
            Object.keys(rows).forEach(function (key) {
                $scope.form.rows = $scope.form.rows.filter(val => val != rows[key]);
            });
        }

        Object.keys($scope.form.rows).forEach(function(el){
            $scope.form.rows[el] = parseInt($scope.form.rows[el])
        })

        $scope.form.rows = $scope.form.rows.filter((item, i, ar) => ar.indexOf(item) === i);
    }

    $scope.pickAllSpaces = function (r = '') {
        if ($("#pick_all_spaces" + r).is(':checked')) {
            let spaces = $scope.rowSpaces(r);
            $scope.form.spaces.push(...spaces.map(val => val.id));
        } else {
            let spaces = $scope.rowSpaces(r).map(val => val.id);
            Object.keys(spaces).forEach(function (key) {
                $scope.form.spaces = $scope.form.spaces.filter(val => val != spaces[key]);
            });
        }


        Object.keys($scope.form.spaces).forEach(function(el){
            $scope.form.spaces[el] = parseInt($scope.form.spaces[el])
        })

        $scope.form.spaces = $scope.form.spaces.filter((item, i, ar) => ar.indexOf(item) === i);
    }

    $scope.pickAllPosition = function (s = '') {
        if (s) {
            if ($("#pick_all_position" + s).is(':checked')) {
                let spaces2 = $scope.spacePositions(s);
                $scope.form.positions.push(...spaces2.map(val => val.id));
            } else {
                let spaces2 = $scope.spacePositions(s).map(val => val.id);
                Object.keys(spaces2).forEach(function (key) {
                    $scope.form.positions = $scope.form.positions.filter(val => val != spaces2[key]);
                });
            }
        } else {
            if ($("#pick_all_position").is(':checked')) {
                let positions = $scope.warehousePositions();
                $scope.form.positions.push(...positions.map(val => val.id));

                let spaces2 = $scope.spacePositions();
                $scope.form.positions.push(...spaces2.map(val => val.id));
            } else {
                let positions = $scope.warehousePositions().map(val => val.id);
                Object.keys(positions).forEach(function (key) {
                    $scope.form.positions = $scope.form.positions.filter(val => val != positions[key]);
                });

                let spaces2 = $scope.spacePositions().map(val => val.id);
                Object.keys(spaces2).forEach(function (key) {
                    $scope.form.positions = $scope.form.positions.filter(val => val != spaces2[key]);
                });
            }
        }

    }

    $scope.filter = function() {
        if ($scope.form.filter.positions.length == 0) {
            toastr.warning('Chưa chọn đủ thông tin vị trí!');
            return false;
        }
        $scope.form.is_filtered = true;
        $scope.loading.filter = true;
        let data = $scope.form.filter;
        $.ajax({
            type: 'POST',
            url: "{{ route('positionInventory.getListPosition') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            data: JSON.stringify(data),
            contentType: "application/json; charset=utf-8",
            dataType: "json",
            success: function(response) {
                if (response.success) {
                    let items = response.data;
                    items.forEach(val => {
                        val.products = val.stock_positions;
                    })
                    $scope.form.items = items;

                    if ($scope.syncDataEdit) {
                        $scope.form.items.forEach (item => {
                            item.products.forEach ((product, index) => {
                                let itemEdit = $scope.dataEdit.items.find(val => val.position_id == item.position_id);
                                if (itemEdit) {
                                    let productEdit = itemEdit.products.find(val => val.product_id == product.product_id);
                                    if (productEdit && productEdit.qty == product.qty) {
                                        $scope.form.is_filtered = false;
                                        item._products.splice(index, 1, new PositionInventoryItemProduct(productEdit, item));
                                    }
                                }
                            })
                        })
                        $scope.syncDataEdit = false;
                    }
                    toastr.success(response.message);
                } else {
                    toastr.warning(response.message);
                }
            },
            error: function() {
                toastr.error('Đã có lỗi xảy ra');
            },
            complete: function() {
                $scope.loading.filter = false;
                $scope.$applyAsync();
            }
        });
    }


    $scope.searchPositionInventory = new BaseSearchModal({
        title: "Kế hoạch kiểm kê vị trí",
        ajax: {
            url: "{!! route('positionInventory.searchData') !!}",
            data: function (d, context) {
                DatatableSearchModal.mergeSearch(d, context);
                d.type = 'wait-approve';
            }
        },
        language: i18nDataTable,
        columns: [
            {data: 'DT_RowIndex', orderable: false, title: "STT"},
            {data: 'code', title: "Mã phiếu"},
            {data: 'created_by', title: "Người tạo"},
            {data: 'created_at', title: "Ngày tạo"},
        ],
        search_columns: [
            {data: 'code', search_type: "text", placeholder: "Mã phiếu"},
            {
                data: 'created_by', search_type: "select", placeholder: "Người tạo",
                column_data: EMPLOYEES
            },
        ]
    }, function(obj) {
        $scope.getDataForInventory(obj);
        $scope.$applyAsync();
    });

    $scope.getDataForInventory = (obj) => {
        sendRequest({
            type: 'GET',
            url: `/admin/warehouse/position_inventories/${obj.id}/getDataForInventory`,
            success: function(response) {
                if (response.success) {
                    $scope.form = new PositionInventory({...response.data, is_result: true}, {mode: 'create', scope: $scope});
                    $scope.form.parent_id = obj.id;
                    $scope.form.parent_code = obj.code_raw;
                    toastr.success('Thêm thành công');
                }
            }
        }, $scope);
    }

    $scope.clearParent = () => {
        console.log($scope.form);
        $scope.form.parent_code = '';
        $scope.form.parent_id = '';
        $scope.form = new PositionInventory({is_result: true}, {mode: 'create', scope: $scope});
        $scope.$applyAsync();
    }
