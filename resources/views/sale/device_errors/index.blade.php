@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('css/yield-css/daterangepicker.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Danh mục công việc / lỗi thiết bị
@endsection

@section('content')
    <div class="row" ng-controller="DeviceErrors">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-block">
                    <table id="table-list">

                    </table>
                </div>
            </div>
        </div>

        <div class="modal fade" id="productsModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-large">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="semi-bold">Hàng hóa áp dụng</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-bordered no-more-tables table-head-border">
                            <thead>
                            <tr>
                                <th style="width: 60px">STT</th>
                                <th style="min-width: 350px">Tên thiết bị</th>
                                <th >Hãng sản xuất</th>
                                <th >Model</th>
                                <th >Mã</th>
                                <th >Code đặt hàng</th>
                                <th >Nhóm</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="product in products">
                                <td class="text-center">
                                    <% $index + 1 %>
                                </td>
                                <td><% product.name %></td>
                                <td><% product.manufacture.name %></td>
                                <td><% product.model.name %></td>
                                <td><% product.code %></td>
                                <td><% product.order_code.name %></td>
                                <td><% product.group.name %></td>
                            </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fa fa-remove"></i> Đóng</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection

@section('script')
    <script type="text/javascript" src="{{ asset('js/yield-js/daterangepicker.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        let datatable = new DATATABLE('table-list', {
            ajax: {
                url: '{!! route('deviceErrors.searchData') !!}',
                data: function (d, context) {
                    DATATABLE.mergeSearch(d, context);
                }
            },
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: 'STT'},
                {data: 'name', title: 'Tên công việc / Tình trạng lỗi'},
                {data: 'type', orderable: false, title: 'Loại công việc / lỗi thiết bị'},
                {data: 'products', orderable: false, title: 'Áp dụng cho thiết bị'},
                {data: 'recipe_work_norm', title: 'Định mức công'},
                {data: 'engineering_work', orderable: false, title: 'Công kỹ thuật'},
                {data: 'price', title: 'Đơn giá bán'},
                {data: 'updated_by', title: 'Người sửa'},
                {data: 'updated_at', title: 'Ngày sửa'},
                {data: 'status', title: 'Trạng thái'},
                {data: 'action', orderable: false, title: 'Hành động'},
            ],
            search_columns: [
                {data: 'name', search_type: "text", placeholder: "Tên công việc / Tình trạng lỗi"},
                {
                    data: 'group', search_type: 'select', placeholder: "Nhóm hàng hóa",
                    column_data: @json(\App\Model\Product\Group::getForSelect())
                },
                {data: 'product_code', search_type: "text", placeholder: "Tên hoặc mã hàng hóa"},
                {
                    data: 'status', search_type: "select", placeholder: "Trạng thái",
                    column_data: [{id: 1, name: "hoạt động"}, {id: 2, name: "khóa"}]
                },
                {data: 'price_from', search_type: "currency", placeholder: "Đơn giá bán: từ"},
                {data: 'price_to', search_type: "currency", placeholder: "Đơn giá bán: đến"},
                {data: 'recipe_work_norm', search_type: "currency", placeholder: "Định mức công"},
                {
                    data: 'updated_by', search_type: "select-ajax", placeholder: "Người sửa",
                    url: '{{ route("employee.searchEmployeeByKeyword") }}'
                },
                {
                    data: 'created_by', search_type: "select-ajax", placeholder: "Người tạo",
                    url: '{{ route("employee.searchEmployeeByKeyword") }}'
                },
            ],
            @if ($user->can('Thêm dịch vụ'))
                create_link: "{{ route('deviceErrors.create') }}",
            @endif
            print_link: "{{ route('deviceErrors.printList') }}",
            export_link: "{{ route('deviceErrors.exportList') }}"
        }).datatable;

        $('#table-list').on('click', '.close-bill', function () {
            let data = datatable.row($(this).parents('tr')).data();
            swal({
                title: "Xác nhận đóng!",
                text: "Bạn chắc chắn muốn đóng phiếu này?",
                type: "warning",
                showCancelButton: true,
                confirmButtonClass: "btn-danger",
                confirmButtonText: "Xác nhận",
                cancelButtonText: "Hủy",
                closeOnConfirm: false
            }, function(isConfirm) {
                if (isConfirm) {
                    url = "{{ route('bill-assigns.close', ['id' => 'id']) }}";
                    url = url.replace('id', data.id);
                    sendRequest({
                        type: 'POST',
                        url: url,
                        success: function(response) {
                            if (response.success) {
                                toastr.success(response.message);
                                location.reload();
                            } else {
                                toastr.warning(response.message);
                            }
                        },
                    });
                }
            })
        });

        $(document).on('click', '.print-button', function(event) {
            event.preventDefault();
            let data = {};
            mergeSearchV2(data);
            window.open($(this).attr('href') + "?" +  $.param(data), '_blank');
        })

        app.controller('DeviceErrors', function ($scope, $http) {
            $('#table-list').on('click', '.show-detail', function () {
                let id = $(this).data('id');

                url = '{{ route('deviceErrors.getProducts', ['id' => 'deviceErrorId']) }}';
                url = url.replace('deviceErrorId', id);
                console.log(id);
                $.ajax({
                    type: 'GET',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    success: function(response) {
                        $scope.products = response.data.products;
                        $("#productsModal").modal('show');
                    },
                    error: function(e) {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }
                });
            });

            $(document).on('click', '.read-more', function(event) {
                let url = "{{ route('deviceErrors.getProductsAjax')}}";
                let id = $(this).data('id');
                console.log(url, id);
                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: {
                        id: id
                    },
                    success: function(data) {
                        $('.list-product-error-'+id).removeClass('line-2');
                        $('.list-product-error-'+id).parent().find('.read-more').addClass('hidden');
                        $('.list-product-error-'+id).parent().find('.read-collapse').removeClass('hidden');
                        $('.list-product-error-'+id).html(data.html);
                    }
                })
            })

            $(document).on('click', '.read-collapse', function(event) {
                $(this).parent().find('.list-product-error').addClass('line-2');
                $(this).parent().find('.read-more').removeClass('hidden');
                $(this).parent().find('.read-collapse').addClass('hidden');
            })
        })
    </script>
    @include('partials.confirm')
@endsection
