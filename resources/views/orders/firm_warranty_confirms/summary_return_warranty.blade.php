@extends('layouts.app')

@section('css')
    <link rel="stylesheet" href="{{ asset('lib/pagination/pagination.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        .basic-table {
            max-height: calc(100vh - 50px);
            min-height: 400px;
            width: 100%;
            overflow: scroll;
        }
        .basic-table .table {
            border-collapse: collapse;
            border-radius: 0.25em;
            margin-bottom: 0;
        }
        .basic-table th, .basic-table td {
            white-space: nowrap;
            padding: 0.25rem 0.5rem;
        }
        .basic-table thead{
            position: sticky;
            top: 0; /* Don't forget this, required for the stickiness */
            box-shadow: 0 -2px 2px -1px rgba(0, 0, 0, 0.4);
            z-index: 3;
        }
    </style>
@endsection

@section('title')
    Tổng hợp tình trạng trả hàng bảo hành
@endsection

@section('content')
    <div ng-controller="detail">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin chung</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">

                            @include('partials.common.company-department-filter-singer')

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Từ ngày</label>
                                    <input class="form-control date" ng-model="form.date_from">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Đến ngày</label>
                                    <input class="form-control date" ng-model="form.date_to">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Thương hiệu</label>
                                    <select class="form-control select2" ng-model="form.brand_id">
                                        <option value="">Chọn thương hiệu</option>
                                        <option ng-repeat="b in brands" ng-value="b.id" ng-selected="from.brand_id == b.id">
                                            <% b.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Hãng sản xuất</label>
                                    <select class="form-control select2" ng-model="form.manufacture_id">
                                        <option value="">Chọn hãng sản xuất</option>
                                        <option ng-repeat="m in manufactures" ng-value="m.id" ng-selected="from.manufacture_id == m.id">
                                            <% m.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Mã/Tên hàng hóa</label>
                                    <input class="form-control" ng-model="form.product">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Model</label>
                                    <input class="form-control" ng-model="form.model_name">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Nhà cung cấp</label>
                                    <select class="form-control select2" ng-model="form.supplier_id">
                                        <option value="">Chọn nhà cung cấp</option>
                                        <option ng-repeat="s in suppliers" ng-value="s.id">
                                            <% s.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Khách hàng</label>
                                    <select class="form-control select2-customers" ng-model="form.customer_id">
                                        <option value="">Chọn khách hàng</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Phiếu XNBH</label>
                                    <input class="form-control" ng-model="form.firm_warranty_code">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Trạng thái</label>
                                    <select class="form-control" ng-model="form.status_report">
                                        <option value="">Tất cả</option>
                                        <option ng-repeat="s in statuses" ng-value="s.id" ng-selected="form.status_report == s.id">
                                            <% s.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group custom-group">
                                    <label>Người yêu cầu</label>
                                    <select class="form-control select2" ng-model="form.requester">
                                        <option value="">Người yêu cầu</option>
                                        <option ng-repeat="s in employees" ng-value="s.id">
                                            <% s.name %>
                                        </option>
                                    </select>
                                </div>
                            </div>

                        </div>


                        <div class="text-right">
                            <button class="btn btn-info" ng-click="filter()" ng-disabled="loading.search">
                                <i ng-if="!loading.search" class="fa fa-filter"></i>
                                <i class="fa fa-spinner fa-spin" ng-if="loading.search"></i>
                                Lọc
                            </button>
                            <button class="btn btn-success refresh-button" ng-click="onClear()"><i
                                class="fa fa-refresh"></i></button>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-block">
                        <div class="basic-table">
                            <table class="table table-condensed table-bordered table-head-border">
                                <thead class="sticky-thead">
                                <tr>
                                    <th class="space-normal">STT</th>
                                    <th class="space-normal">Phiếu XNBH</th>
                                    <th class="space-normal">Model</th>
                                    <th class="space-normal">Code đặt hàng</th>
                                    <th class="space-normal">Hàng hóa</th>
                                    <th class="space-normal">ĐVT</th>
                                    <th class="space-normal">Khách hàng</th>
                                    <th class="space-normal">SL</th>
                                    <th class="space-normal">Đã lập HĐ</th>
                                    <th class="space-normal">Đang lập HĐ</th>
                                    <th class="space-normal">Chưa lập HĐ</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-if="!loading.search && exportables && exportables.length" ng-repeat="export in exportables">
                                    <td class="text-center v-align-middle"><% (current.page - 1) * per_page + $index + 1 %></td>
                                    <td class="text-left v-align-middle">
                                        <a target="_blank" href="/admin/orders/firm_warranty_confirms/<% export.firm_warranty_confirm_id %>/show"><% export.firm_warranty_confirm_code %></a>
                                    </td>
                                    <td class="text-left v-align-middle"><% export.model_name %></td>
                                    <td class="text-left v-align-middle"><% export.all_barcodes %></td>
                                    <td class="text-left v-align-middle">
                                        <div><b><% export.english_name %></b></div>
                                        <div><b>Tên TV:</b> <% export.product_name %></div>
                                        <div><b>Mã hàng:</b> <% export.product_code %></div>
                                    </td>
                                    <td class="text-right v-align-middle"><% export.unit_name %></td>
                                    <td class="text-left v-align-middle"><% export.customer_name %></td>
                                    <td class="text-right v-align-middle"><% export.root_qty | number:0 %></td>
                                    <td class="text-right v-align-middle"><% export.contracted_qty | number:0 %></td>
                                    <td class="text-right v-align-middle"><% export.contracting_qty | number:0 %></td>
                                    <td class="text-right v-align-middle"><% export.available_qty | number:0 %></td>
                                </tr>
                                <tr ng-if="loading.search">
                                    <td colspan="13"><i class="fa fa-spin fa-spinner"></i> Đang tải dữ liệu</td>
                                </tr>
                                <tr ng-if="!loading.search && (!exportables || !exportables.length)">
                                    <td colspan="13">Chưa có dữ liệu</td>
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
    <script src="{{ asset('lib/pagination/ui-bootstrap.min.js') }}"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script>
        let permissions = @json($permissions);
        angular.module("App").requires.push('ui.bootstrap');
        app.controller('detail', function($scope) {
            @include('partials.common-js.company-department-filter-singer-js')

            $scope.loading = {};
            $scope.brands = @json(\App\Model\Product\Brand::getForSelect());
            $scope.manufactures = @json(\App\Model\Product\Manufacture::getForSelect());
            $scope.employees = EMPLOYEES;
            $scope.suppliers = @json(\App\Model\Sale\Supplier::getForSelect());
            $scope.statuses = [
                {id: 1, name: 'Đã lập hết HĐ'},
                {id: 2, name: 'Chưa lập hết HĐ'},
            ]
            $scope.current = {page: 1};
            $scope.total_items = 0;
            $scope.per_page = 20;
            $scope.form = {
                company_id: '',
                department_id: '',
                customer_id: '',
                firm_warranty_code: '',
                product: '',
                model_name: '',
                supplier_id: '',
                date_from: '',
                date_to: '',
                status_report: 2,
                requester: ''
            };


            $scope.filter = function(page = 1) {
                $scope.current.page = page;
                $scope.loading.search = true;
                $.ajax({
                    type: 'GET',
                    url: "{{ route('firmWarrantyConfirm.summaryReturnWarrantySearchData') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        ...$scope.form,
                        per_page: $scope.per_page,
                        current_page: $scope.current.page,
                    },
                    success: function(response) {
                        if (response.success ) {
                            $scope.exportables = response.data.data;
                            $scope.total = response.total;
                            $scope.total_items = response.data.total;
                            $scope.current.page = response.data.current_page;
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

            $scope.onClear = () => {
                for (const item in $scope.form) {
                    $scope.form[item] = '';
                }
                $scope.errors = {};
                $('.select2').trigger('change');
                $('.select2-customers').trigger('change');
                $scope.$applyAsync();
            }


            $(document).on('click', '.print-button', function(event) {
                let params = $scope.form;
                params.type = $scope.type;
                window.open($(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999", '_blank');
            })

            $(document).on('click', '.export-button', function (event) {
                let params = $scope.form;
                params.type = $scope.type;
                window.location.href = $(this).data('href') + "?" + $.param(params) + "&per_page=999999999999999999";
            })
        })
    </script>
@endsection
