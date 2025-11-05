@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <style>
        #search-header th {
            padding: 4px 6px!important;
        }
        .stick-column {
            left: 0;
            position: sticky;
        }
    </style>
@endsection
@section('title')
    Danh mục địa chỉ lấy hàng
@endsection

@section('breadcrumb')

@endsection
@section('content')
    <div ng-controller="DeclareLimitDebt">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-3 mb-1">
                                <select class="form-control select2" id="supplier_id"  ng-model="search.supplier_id">
                                    <option value="">Chọn nhà cung cấp</option>
                                    <option ng-repeat="s in suppliers" ng-value="s.id">
                                        <% s.fullname %>
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-1">
                                <button class="btn btn-primary search-button mr-1"><i class="fa fa-search" ng-click="filter()"></i></button>
                                <button class="btn btn-success refresh-button mr-1"><i class="fa fa-refresh" ng-click="refresh()"></i></button>
                            </div>
                            <div class="col-md-2 mb-1">
                            </div>
                        </div>
                        <div class="table-responsive mb-2">
                            <table class="table table-hover table-condensed table-bordered table-head-border">
                                <thead class="sticky-thead">
                                <tr>
                                    <th>STT</th>
                                    <th class="td-width-300">Nhà cung cấp</th>
                                    <th>Điều kiện giao hàng <span class="text-danger">(*)</span></th>
                                    <th>Địa điểm giao hàng <span class="text-danger">(*)</span></th>
                                    <th class="td-width-200">Cảng đi <span class="text-danger">(*)</span></th>
                                    <th></th>
                                    <th>Hành động</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="loading.search">
                                    <td colspan="6"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && customers && !customers.length">
                                    <td colspan="6">Chưa có dữ liệu</td>
                                </tr>
                                <tr ng-repeat-start="s in data track by $index">
                                    <td rowspan="<% s.rowSpanPickUpAddress %>" class="v-align-middle"><% $index + 1 %></td>
                                    <td rowspan="<% s.rowSpanPickUpAddress %>" class="v-align-middle td-width-300"><% s.fullname %></td>
                                    <td class="v-align-middle">
                                        <select class="form-control select2-condition<% $index %>0" ng-select2 ng-model="s.pick_up_addresses[0].condition_id">
                                            <option value="">Chọn điều kiện giao</option>
                                            <option ng-repeat="c in conditions" ng-value="c.id" ng-selected="c.id == s.pick_up_addresses[0].condition_id">
                                                <% c.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['pick_up_addresses.' + 0 + '.condition_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="s.pick_up_addresses[0].address"/>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['pick_up_addresses.' + 0 + '.address'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <select class="form-control select2-port<% $index %>0" ng-select2 ng-model="s.pick_up_addresses[0].start_port_id">
                                            <option value="">Chọn cảng đi</option>
                                            <option  ng-repeat="c in ports" ng-value="c.id" ng-selected="c.id == s.pick_up_addresses[0].start_port_id">
                                                <% c.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['pick_up_addresses.' + 0 + '.start_port_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-link text-danger p-0" type="button" ng-click="s.removePickUpAddress(0)">
                                            <i class="fa fa-remove"></i>
                                        </button>
                                    </td>

                                    <td rowspan="<% s.rowSpanPickUpAddress %>" class="text-center v-align-middle">
                                        <button type="button" class="btn btn-link" title="Cập nhật" ng-click="update(s)">
                                            <i ng-if="!loading.submit" class="fa fa-save"></i>
                                            <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-repeat="p in s.pick_up_addresses" ng-if="$index > 0">
                                    <td class="v-align-middle">
                                        <select class="form-control select2-condition<% $parent.$index %><% $index %>" ng-select2 ng-model="p.condition_id">
                                            <option value="">Chọn điều kiện giao</option>
                                            <option ng-repeat="c in conditions" ng-value="c.id" ng-selected="c.id == p.condition_id">
                                                <% c.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['pick_up_addresses.' + $index + '.condition_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <input class="form-control" ng-model="p.address"/>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['pick_up_addresses.' + $index + '.address'][0] %></strong>
                                        </span>
                                    </td>
                                    <td class="v-align-middle">
                                        <select class="form-control select2-port<% $parent.$index %><% $index %>" ng-select2 ng-model="p.start_port_id">
                                            <option value="">Chọn cảng đi</option>
                                            <option  ng-repeat="c in ports" ng-value="c.id" ng-selected="c.id == p.start_port_id">
                                                <% c.name %>
                                            </option>
                                        </select>
                                        <span class="invalid-feedback d-block" role="alert">
                                            <strong><% errors['pick_up_addresses.' + $index + '.start_port_id'][0] %></strong>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-link text-danger p-0" type="button" ng-click="s.removePickUpAddress($index)">
                                            <i class="fa fa-remove"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr ng-repeat-end>
                                    <td colspan="4">
                                        <button class="btn btn-link p-0" ng-click="s.addPickUpAddress()">
                                            <i class="fa fa-plus"></i> Thêm địa chỉ lấy hàng
                                        </button>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-right">
                            <ul uib-pagination ng-change="pageChanged()" total-items="total_items" ng-model="current.page" max-size="10"
                                class="pagination-sm" boundary-links="true" items-per-page="per_page" previous-text="‹" next-text="›" first-text="«" last-text="»">
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>

    @include('partials.classes.sale.Supplier')
    <script>
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('DeclareLimitDebt', function ($scope) {
            $scope.ports = @json(App\Model\Order\Port::getForSelect());
			$scope.conditions = @json(App\Model\Order\ShippingCondition::getForSelect());
			$scope.suppliers = @json(App\Model\Sale\Supplier::getForSelect());
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 15;
            let draw = 0;

            $scope.search = {
                supplier_id: '',
            }
            $scope.order = {};
            $scope.loading = {};
            $scope.errors = {};
            $scope.data = {};

            $scope.refresh = () => {
                $scope.search = {...$scope.search, supplier_id: ''}
                $('#supplier_id').val('').trigger('change');
                $scope.filter(1);
            }

            $scope.filter = function(page = 1) {
                draw++;
                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('PickUpAddress.searchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.search,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                        draw: draw,
                    },
                    success: function(response) {
                        if (response.success) {
                            $scope.data = response.data.data.map(val => new Supplier(val));
                            $scope.data.forEach( function (item, index) {
                                item.pick_up_addresses.forEach (function (pick_up, index1) {
                                    setTimeout(() => {
                                        $(`.select2-condition${index}${index1}`).val(pick_up.condition_id).trigger('change');
                                        $(`.select2-port${index}${index1}`).val(pick_up.start_port_id).trigger('change');
                                    }, 1);
                                })
                            })
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
                            $scope.$applyAsync();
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

            $scope.filter(1);

            $scope.pageChanged = function() {
                $scope.filter($scope.current.page);
            };

            $scope.update = function(supplier) {
                console.log(supplier);
                $scope.loading.submit = true;
                $scope.errors = null;
                $.ajax({
                    type: 'POST',
                    url: `/admin/pick_up_address/${supplier.id}/update`,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: supplier.submit_data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function(err) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loading.submit = false;
                        $scope.$applyAsync();
                    }
                });
            }

        });


    </script>
    @include('partials.confirm')
@endsection
