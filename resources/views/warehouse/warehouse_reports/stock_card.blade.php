@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        .classify-section {
            height: 300px;
            max-height: 300px;
            overflow: auto;
            border: 1px solid #ccc;
            padding: 5px;
        }
        #summary {
            background-color: #e0ffd9;
        }
    </style>
@endsection

@section('title')
    Thẻ kho
@endsection

@section('content')
    <div ng-controller="Warehouse">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Bộ lọc</h4>
                        <div class="card-header-right">
                            <i class="fa fa-chevron-up" data-toggle="collapse" href="#filter" aria-expanded="true"></i>
                        </div>
                    </div>
                    <div class="card-block collapse show" id="filter">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="required-label">Hàng hóa</label>
                                    <div class="input-group mb-0">
                                        <input type="text" class="form-control" placeholder="Hàng hóa..."
                                               value="<% form.product.name %>" disabled>
                                        <span class="input-group-btn">
                                        <button class="btn btn-default" type="button" ng-click="searchProduct({type: 'include_deleted'})">
                                            <i class="fa fa-search"></i>
                                        </button>
                                    </span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label class="">Tồn theo công ty</label>
                                    <select class="form-control select2 user_company_id" ng-model="form.company_id" >
                                        <option ng-repeat="c in companies" ng-value="c.id" ng-selected="user_company_id == c.id"><% c.name %></option>
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Kho:</label>
                                    <select class="select2 form-control" multiple ng-model="form.warehouses" id="select-warehouses" ng-change="changeWareHouse()">
                                        <option ng-repeat="e in warehouses" value="<% e.id %>"> <% e.name %></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Công ty thuê kho</label>
                                    <select class="form-control select2" ng-model="form.acc_com_warehouses" multiple>
                                        <option ng-repeat="e in acc_warehouses" value="<% e.id %>" ng-selected="arrayInclude(form.acc_com_warehouses, e.id)"><% e.code %></option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Từ ngày:</label>
                                    <input class="form-control date" ng-model="form.from_date">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label>Đến ngày:</label>
                                    <input class="form-control date" ng-model="form.to_date">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group custom-group">
                                    <label class="required-label">Loại báo cáo:</label>
                                    <select class="form-control select2 type_report" ng-model="form.type_report">
                                        <option value=''>Tất cả</option>
                                        <option value='1'>Không nhặt điều chuyển</option>

                                    </select>
                                </div>
                            </div>


                        </div>

                        <div class="row">
                            <div class="col-md-3">
                                <label>Nhà:</label>
                                <div class="classify-section">
                                    <div ng-repeat="w in form.warehouses">
                                        <div class="border-bottom mb-1"><b><% findWarehouse(w).code %> - <% findWarehouse(w).name %></b></div>
                                        <div class="border-checkbox-section mb-1 ml-2" ng-repeat="h in warehouseHouses(w)">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="house<% $parent.$index %><% $index %>"
                                                       name="houses[]" ng-value="h.id" ng-click="toggleHouse($event)" ng-checked="arrayInclude(form.houses, h.id)">
                                                <label class="border-checkbox-label m-0" for="house<% $parent.$index %><% $index %>"><% h.code %> - <% h.name %></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label>Dãy:</label>
                                <div class="classify-section">
                                    <div ng-repeat="h in form.houses">
                                        <div class="border-bottom mb-1"><b><% findHouse(h).code %> - <% findHouse(h).name %></b></div>
                                        <div class="border-checkbox-section mb-1 ml-2" ng-repeat="r in houseRows(h)">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="row<% $parent.$index %><% $index %>"
                                                       name="rows[]" ng-value="r.id" ng-click="toggleRow($event)" ng-checked="arrayInclude(form.rows, r.id)">
                                                <label class="border-checkbox-label m-0" for="row<% $parent.$index %><% $index %>"><% r.code %> - <% r.name %></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label>Khoang:</label>
                                <div class="classify-section">
                                    <div ng-repeat="r in form.rows">
                                        <div class="border-bottom mb-1"><b><% findRow(r).code %> - <% findRow(r).name %></b></div>
                                        <div class="border-checkbox-section mb-1 ml-2" ng-repeat="s in rowSpaces(r)">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="space<% $parent.$index %><% $index %>"
                                                       name="spaces[]" ng-value="s.id" ng-click="toggleSpace($event)" ng-checked="arrayInclude(form.spaces, s.id)">
                                                <label class="border-checkbox-label m-0" for="space<% $parent.$index %><% $index %>"><% s.code %> - <% s.name %></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <label>Vị trí:</label>
                                <div class="classify-section">
                                    <div class="border-bottom mb-1 text-success" ng-if="form.warehouses && form.warehouses.length"><b>Vị trí tự do</b></div>
                                    <div ng-repeat="w in form.warehouses">
                                        <div class="border-bottom mb-1 ml-2"><b><% findWarehouse(w).code %> - <% findWarehouse(w).name %></b></div>
                                        <div class="border-checkbox-section mb-1 ml-3" ng-repeat="p in warehousePositions(w)">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="free-position<% $parent.$index %><% $index %>"
                                                       name="positions[]" ng-value="p.id" ng-click="togglePosition($event)" ng-checked="arrayInclude(form.positions, p.id)">
                                                <label class="border-checkbox-label m-0" for="free-position<% $parent.$index %><% $index %>"><% p.code %> - <% p.name %></label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="border-bottom mb-1 text-success" ng-if="form.spaces && form.spaces.length"><b>Vị trí thuộc khoang</b></div>
                                    <div ng-repeat="s in form.spaces">
                                        <div class="border-bottom mb-1 ml-2"><b><% findSpace(s).code %> - <% findSpace(s).name %></b></div>
                                        <div class="border-checkbox-section mb-1 ml-3" ng-repeat="p in spacePositions(s)">
                                            <div class="border-checkbox-group border-checkbox-group-primary">
                                                <input class="border-checkbox" type="checkbox" id="position<% $parent.$index %><% $index %>"
                                                       name="positions[]" ng-value="p.id" ng-click="togglePosition($event)" ng-checked="arrayInclude(form.positions, p.id)">
                                                <label class="border-checkbox-label m-0" for="position<% $parent.$index %><% $index %>"><% p.code %> - <% p.name %></label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="text-right">
                            <button class="btn btn-primary" ng-click="filter()" ng-disabled="loading.search || !form.product">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i ng-if="loading.search" class="fa fa-spinner fa-spin"></i>
                                Lọc
                            </button>

                            <button class="btn btn-primary export-button">
                                <i class="fa fa-file-excel-o"></i>
                                Xuất excel
                            </button>


                            <button class="btn btn-primary print-button">
                                <i class ="fa fa-print"></i>
                                In
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h4>Chi tiết</h4>
                    </div>
                    <div class="card-block collapse show" id="filter">
                        <table class="table table-hover table-condensed table-bordered table-head-border">
                            <thead class="sticky-thead">
                            <tr>
                                <th rowspan="2">STT</th>
                                <th rowspan="2">Ngày chứng từ</th>
                                <th rowspan="2">Số chứng từ</th>
                                <th rowspan="2">Diễn giải</th>
                                <th colspan="2">Số lượng</th>
                                <th colspan="3">Chi tiết</th>

                                <th rowspan="2">SL tồn</th>
                                <th rowspan="2">NVKD</th>
                            </tr>
                            <tr>
                                <th>Nhập</th>
                                <th>Xuất</th>
                                <th>Lô</th>
                                <th>Vị trí</th>
                                <th>SL theo vị trí</th>
                            </tr>

                            </thead>
                            <tbody ng-if="!loading.search && product" id="summary">
                            <tr>
                                <td colspan="4" class="text-center v-align-middle">
                                    <b>Đơn vị tính</b>
                                </td>
                                <td colspan="5"></td>
                                <td style="width: 150px">
                                    <select class="form-control select2-dynamic" ng-model="product.unit">
                                        <option ng-repeat="u in product.units" value="<% u.unit_id %>" ng-selected="u.unit_id == product.unit">
                                            <% u.name %> <% u.unit_coefficient != 1 ? '(x' + u.unit_coefficient + ')' : '' %>
                                        </option>
                                    </select>
                                </td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-center v-align-middle">
                                    <b>Tồn đầu kỳ</b>
                                </td>
                                <td colspan="5"></td>
                                <td class="text-center"><b><% product.display_qty_before | numberOrHyphen %></b></td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-center v-align-middle">
                                    <b>Nhập trong kỳ</b>
                                </td>
                                <td class="text-center"><b><% product.display_import_qty | numberOrHyphen %></b></td>
                                <td></td>
                                <td colspan="3"></td>
                                <td colspan="2"></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-center v-align-middle">
                                    <b>Xuất trong kỳ</b>
                                </td>
                                <td></td>
                                <td class="text-center"><b><% product.display_export_qty | numberOrHyphen %></b></td>
                                <td colspan="3"></td>
                                <td colspan="2"></td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-center v-align-middle">
                                    <b>Tồn cuối kỳ</b>
                                </td>
                                <td colspan="5"></td>
                                <td class="text-center"><b><% product.display_qty_after | numberOrHyphen %></b></td>
                                <td></td>
                            </tr>
                            </tbody>
                            <tbody>
                            <tr ng-if="loading.search">
                                <td colspan="12"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading.search && !product">
                                <td colspan="12">Chưa có dữ liệu</td>
                            </tr>
                            <tr ng-if="!loading.search && product" ng-repeat-start="d in product.details">
                                <td class="v-align-middle" rowspan="<% d.rowspan %>"><% $index + 1 %></td>
                                <td class="v-align-middle" rowspan="<% d.rowspan %>"><% d.license_date %></td>
                                <td class="v-align-middle" rowspan="<% d.rowspan %>">
                                    <a target="_blank" href="<% d.license_link %>" ng-if="d.license_link">
                                        <% d.license_code %>
                                    </a>
                                    <span ng-if="!d.license_link"><% d.license_code %></span>
                                </td>
                                <td class="v-align-middle" rowspan="<% d.rowspan %>"><% d.license_note %></td>
                                {{--                                <td class="v-align-middle" rowspan="<% d.rowspan %>"><% d.import_position %></td>--}}
                                {{--                                <td class="v-align-middle" rowspan="<% d.rowspan %>"><% d.export_position %></td>--}}
                                <td class="text-center v-align-middle" rowspan="<% d.rowspan %>" ng-if="d.objectable_type != 'App\\Model\\Warehouse\\PositionTransferDetail'"><% d.total_import | number %></td>
                                <td class="text-center v-align-middle" rowspan="<% d.rowspan %>"  ng-if="d.objectable_type != 'App\\Model\\Warehouse\\PositionTransferDetail'"><% d.total_export ? ((-d.total_export | number)) : '' %></td>

                                <td colspan="3" class="p-0" ng-if="d.objectable_type != 'App\\Model\\Warehouse\\PositionTransferDetail'"></td>
                                <td colspan="5" class="p-0" ng-if="d.objectable_type == 'App\\Model\\Warehouse\\PositionTransferDetail'"></td>

                                <td class="text-center v-align-middle" rowspan="<% d.rowspan %>"><% d.display_qty | number %></td>
                                <td class="v-align-middle" rowspan="<% d.rowspan %>"><% d.requester %></td>
                            </tr>

                            <tr ng-repeat="detail in d.detailLots" ng-if="d.objectable_type == 'App\\Model\\Warehouse\\PositionTransferDetail'">
                                <td class="text-center"><%  $index %2 != 0 ? (detail.change | number) : '' %></td>
                                <td class="text-center"><%  $index %2 == 0 ? (-detail.change | number) : '' %></td>

                                <td><% detail.lot_number %></td>
                                <td><% detail.position_code %></td>
                                <td class="text-center"><% detail.change < 0 ? (-detail.change | number) : (detail.change | number) %></td>
                            </tr>

                            <tr ng-repeat="detail in d.detailLots" ng-if="d.objectable_type != 'App\\Model\\Warehouse\\PositionTransferDetail'">
                                <td><% detail.lot_number %></td>
                                <td><% detail.position_code %></td>
                                <td class="text-center"><% detail.change < 0 ? (-detail.change | number) : (detail.change | number) %></td>
                            </tr>

                            <tr ng-repeat-end>
                            </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @include('partials.modals.searchProduct')

        {{-- modal in --}}
        <div class="modal fade" id="selectTemplatePrint" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">In báo cáo</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Kiểu in</label>
                            <select class="form-control" id="select2-print-template" ng-model="print_type">
                                <option value="">Chọn kiểu</option>
                                <option ng-value="t.id" ng-repeat="t in templateOptions"><% t.name %></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <button type="button" class="btn btn-success btn-cons" ng-click="handlePrint()">
                                <i class="fa fa-print"></i> IN
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>
        {{-- end modal --}}

        <div class="modal fade" id="selectTemplateExport" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Xuất báo cáo</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Kiểu xuất</label>
                            <select class="form-control" id="select2-print-template" ng-model="print_type">
                                <option value="">Chọn kiểu</option>
                                <option ng-value="t.id" ng-repeat="t in templateOptions"><% t.name %></option>
                            </select>
                        </div>

                        <div class="form-group">
                            <button type="button" class="btn btn-success btn-cons" ng-click="handleExport()">
                                <i class="fa fa-print"></i> Xuất
                            </button>
                        </div>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    @include('partials.classes.warehouse.WarehouseReport')
    @include('partials.classes.warehouse.StockCardProductDetail')
    @include('partials.classes.warehouse.StockCardProductDetailLot')
    @include('partials.classes.warehouse.StockCardProduct')
    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('Warehouse', function ($scope) {
            $scope.form = new WarehouseReport({});
            $scope.form.from_date = "{{ $from_date }}";
            $scope.form.to_date = "{{ $to_date }}";
            $scope.user_company_id = [{{\Auth::user()->info->company_id}}];
            $scope.form.company_id = $scope.user_company_id;
            $scope.all_warehouses = @json(App\Model\Warehouse\Warehouse::getWarehousesByCurrentUser());
            let acc_warehouses = @json($acc_warehouses);

            $scope.companies = @json($companies);

            $scope.$watch('form.company_id', function () {
                $scope.warehouses = $scope.all_warehouses.filter(c => c.company_id == $scope.form.company_id);
                //$scope.form.warehouses = $scope.all_warehouses.filter(c => c.company_id == $scope.form.company_id).map(w => w.id);
                $scope.form.warehouses = [];
                setTimeout(function() {
                    $("#select-warehouses").val($scope.form.warehouses).trigger('change');
                }, 0);
            })

            @include('warehouse.warehouse_reports.js')

            $scope.changeWareHouse = function() {
                $scope.acc_warehouses = acc_warehouses.filter(c => arrayInclude($scope.form.warehouses, c.warehouse_id)).filter((item, index, self) =>
                    index === self.findIndex((t) => (
                        t.id === item.id && t.code === item.code
                    ))
                );
                $scope.form.acc_com_warehouses = acc_warehouses.filter(w => arrayInclude($scope.form.warehouses, w.warehouse_id)).map(w => w.id);
                console.log($scope.form.acc_com_warehouses);
            }


            $scope.filter = function() {
                draw++;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('warehouseReport.stockCardSearchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form.submit_data,
                        draw: draw
                    },
                    success: function(response) {
                        if (response.success && response.draw == draw) {
                            if (response.data) {
                                $scope.product = new StockCardProduct(response.data);
                                $scope.product.details = response.details;
                                console.log( $scope.product.details)
                            } else {
                                $scope.product = null;
                            }
                        } else {
                            toastr.warning(response.message);
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.search = false;
                        $scope.$applyAsync();
                    }
                });
            }

            // $scope.filter(1);

            $scope.addProduct = function(product) {
                $scope.form.product = product;
                $('#searchProduct').modal('hide');
            }

            $(document).on('click', '.print-button', function (event) {
                if (!$scope.form.product) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }
                event.preventDefault();
                $('#selectTemplatePrint').modal('show')
            })

            @include('partials.modals.js.searchProductJs')

            $(document).on('click', '.export-button', function (event) {
                if (!$scope.form.product) {
                    toastr.warning('Chưa chọn đủ điều kiện bắt buộc');
                    return;
                }

                event.preventDefault();
                $('#selectTemplateExport').modal('show')
            })

            $scope.templateOptions = [
                {id: 1, name:'Đầy đủ'}, {id: 2, name:'Rút gọn'}
            ]

            $scope.handlePrint = function () {
                if ($scope.print_type) {
                    let url = "{{route('warehouseReport.stockCard.printStockCard')}}"+ "?" + $.param($scope.form.submit_data) +'&product_unit_id='+$scope.product?.unit;

                    url += `&print_type=${$scope.print_type}`;

                    window.open(url, '_blank').focus();
                }
            }

            $scope.handleExport = function () {
                if ($scope.print_type) {
                    let url = "{{route('warehouseReport.stockCard.exportStockCard')}}"+ "?" + $.param($scope.form.submit_data) +'&product_unit_id='+$scope.product?.unit;

                    url += `&print_type=${$scope.print_type}`;

                    window.open(url, '_blank').focus();
                }
            }


        })
    </script>
@endsection
