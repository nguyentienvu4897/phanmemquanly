@extends('layouts.app')
@section('css')
<link href = "{{ asset('lib/jquery-morris-chart/css/morris.css') }}" rel = "stylesheet" type = "text/css" >
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
            <style>
                div.morris-hover {
                    top: 0 !important;
                }
            </style>
            @endsection @section('title') Trang quản lý tổng quan @endsection
            @section('content')
            <div id="container" ng-controller="DashBoard" class="dash-page">
                <div class="row">
                    <div class="col-md-12">
                        <div class="tab-menu">
                            <ul>
                                <li>
                                    <a href="#" class="tab-a active-a" data-id="tab1">Thông báo - Hướng dẫn sử dụng</a>
                                </li>
                                <li>
                                    <a href="#" class="tab-a" data-id="tab2">Phê duyệt
                                        <span ng-if="total_items" style="color: red">(<% total_items %>)</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="tab-a" data-id="tab3">Thông tin cá nhân</a>
                                </li>
                            </ul>
                        </div>

                        <div class="tab tab-active" data-id="tab1">
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="card">
                                        <div class="card-header d-flex">
                                            <h4>Video hướng dẫn sử dụng</h4>
                                        </div>
                                        <div class="card-block">
                                            <div class="vid-main-wrapper clearfix">

                                                <!-- THE YOUTUBE PLAYER -->
                                                @if (isset($tutorials) && $tutorials->first())
                                                <div class="vid-container">
                                                    <iframe
                                                        id="vid_frame"
                                                        src="https://www.youtube.com/embed/{{ getYoutubeID($tutorials->first()->video) }}?rel=0&showinfo=0&autohide=1"
                                                        frameborder="0"
                                                        width="560"
                                                        height="315"></iframe>
                                                </div>
                                                @endif

                                                <!-- THE PLAYLIST -->
                                                <div class="vid-list-container">
                                                    <ol id="vid-list">
                                                        @foreach($tutorials as $item)
                                                        <li>
                                                            <a
                                                                href="javascript:void();"
                                                                onClick="document.getElementById('vid_frame').src='https://www.youtube.com/embed/{{ getYoutubeID($item->video) }}?autoplay=1&rel=0&showinfo=0&autohide=1'">
                                                                <span class="vid-thumb"><img
                                                                    width="72"
                                                                    src="https://img.youtube.com/vi/{{ getYoutubeID($item->video) }}/default.jpg"/></span>
                                                                <div class="desc">{{ $item->name }}</div>
                                                            </a>
                                                        </li>
                                                        @endforeach
                                                    </ol>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card">
                                        <div class="card-header d-flex">
                                            <img src="{{ asset('images/price_change.png') }}" class="img-fluid rounded-top" style="max-width: 35px; height: auto !important; margin-right: 10px" alt="Thông báo thay đổi giá bán"><h4 style="font-size: 20px; color:red; line-height: 32px; text-transform: uppercase">Thông báo thay đổi giá bán</h4>
                                        </div>
                                        <div class="card-block">
                                            <ul class="list-price-notify">
                                                @if($price_change_notifys->count() > 0)
                                                @foreach($price_change_notifys as $item)
                                                <li style="width: 100%; cursor: pointer; border-bottom: 1px dashed #ddd" class="noti-item">
                                                    <div id="{{ $item->id }}" class="read_noti">
                                                        <img src="{{ asset('images/price_change_icon.png') }}" class="img-fluid rounded-top" style="max-width: 25px; height: auto !important; float:left; margin-right: 10px" alt="Thông báo thay đổi giá bán">
                                                        <div>{{$item->title}}</div>
                                                    </div>
                                                </li>
                                                @endforeach
                                                @else
                                                <li><span>Chưa có dữ liệu ...</span></li>
                                                @endif
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="card">
                                        <div class="card-header d-flex">
                                            <h4>Bài viết hướng dẫn sử dụng</h4>
                                        </div>
                                        <div class="card-block">
                                            <ul class="list-posts">
                                                @foreach($posts as $item)
                                                <li>
                                                    <a href="{{ route('post.show',$item->slug) }}">
                                                        <svg class="article" viewBox="0 0 24 24" width="1em" height="1em">
                                                            <path
                                                                d="M19 5v14H5V5h14m0-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5 14H7v-2h7v2zm3-4H7v-2h10v2zm0-4H7V7h10v2z"></path>
                                                            <path d="M0 0h24v24H0z" fill="none"></path>
                                                        </svg>
                                                        <div>{{$item->title}}</div>
                                                    </a>
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card" style="min-height: 380px">
                                        <div class="card-header d-flex" style="position: relative">
                                            <h4>Thông báo cập nhật chức năng mới</h4>
                                            <div class="read-all-notify"><a href="{{ route('post.showAllNotify') }}" title="Xem tất cả thông báo"><i class="fa fa-angle-right mr-10"></i> Xem tất cả</a></div>
                                        </div>
                                        <div class="card-block">
                                            <ul class="list-posts">
                                                @foreach($notifys as $item)
                                                <li style="width: 100%; cursor: pointer;" class="noti-item">
                                                    <div id="{{ $item->id }}" class="read_noti">
                                                        <i class="fa fa-paper-plane-o" aria-hidden="true"></i>
                                                        <div>{{$item->title}}</div>
                                                    </div>
                                                </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="tab " data-id="tab2">
                            <div class="row">
                                <div class="card-columns">
                                    <div class="card" ng-repeat="group in approve_list track by $index">
                                        <div class="card-header">
                                            <h4>
                                                <% notificationTitles[group[0].group] %>
                                                    (<% countNotification(group) %>)
                                            </h4>
                                        </div>
                                        <div class="card-block">
                                            <div ng-if="loadingApprove">
                                                <i class="fa fa-spinner fa-spin"></i>
                                                Đang tải dữ liệu
                                            </div>
                                            <div class="col-lg-12">
                                                <div class="row" ng-if="!loadingApprove">
                                                    <a
                                                        class="col-md-3 col-sm-6 analytic-item p-3 d-flex align-items-center justify-content-center"
                                                        ng-repeat="item in group"
                                                        href="<% item.link %>"
                                                        ng-if="item.count > 0 && !item.objects">
                                                        <div class="analytic-item-count">
                                                            <% item.count %>
                                                        </div>
                                                        <div>
                                                            <% item.name %>
                                                        </div>
                                                    </a>
                                                    <a
                                                        class="col-md-3 col-sm-6 analytic-item p-3 d-flex align-items-center justify-content-center"
                                                        ng-repeat="item in group"
                                                        href="<% item.link %>"
                                                        ng-if="item.count > 0 && item.objects" ng-click="showDetailItem(item)">
                                                        <div class="analytic-item-count">
                                                            <% item.count %>
                                                        </div>
                                                        <div>
                                                            <% item.name %>
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab " data-id="tab3">
                            <p>Đang phát triển ... !</p>
                        </div>
                    </div>
                </div>
                @include('partials.modals.showPopupProductImportDirect')
                @include('partials.modals.showPopupBorrowProduct')
                @include('partials.modals.showPopupPrepickProduct')
            </div>
            @include('partials.modals.showNotify')
            @endsection
            @section('script')
            <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
            <script
                src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
            <script
                src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
            <script
                src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
            <script src="{{  asset('js/yield-js/highcharts.js') }}"></script>
            <script src="{{ asset('js/dashboard.js') }}"></script>
            <script>
                $(document).ready(function () {
                    $('.tab-a').click(function () {
                        $(".tab").removeClass('tab-active');
                        $(".tab[data-id='" + $(this).attr('data-id') + "']").addClass("tab-active");
                        $(".tab-a").removeClass('active-a');
                        $(this)
                            .parent()
                            .find(".tab-a")
                            .addClass('active-a');
                    });

                });
                $(document).ready(function () {
                    $('.read_noti').click(function () {
                        let id = $(this).attr('id');
                        $.ajax({
                            type: 'GET',
                            url: "{{ route('post.getDataPost') }}",
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            data: {id :id},
                            success: function (response) {
                                $('#show_notify_popup .modal-title').html('<b>' + response.data.title + '</b> - <span style ="font-size: 11px; font-style: italic"> Thông báo lúc: ' + response.data.created_time + ' - Tạo bởi: '+ response.data.created_by_employee + '</span>')
                                $('#show_notify_popup .modal-body').html(response.data.body)
                                $('#show_notify_popup').modal('show')
                            },
                            error: function (e) {
                                toastr.error('Đã có lỗi xảy ra');
                            },
                            complete: function () {
                            }
                        });
                    });

                });
                app.controller('DashBoard', function ($scope, $http) {
                    $scope.companies = @json($companies);
                    $scope.departments = @json($departments);
                    $scope.day_type = "Báo giá";
                    $scope.day_data = {
                        'Báo giá': @json($data ->quotation),
                        'Báo giá hãng': @json($data ->firm_quotation),
                        'Hợp đồng': @json($data ->contract),
                        'Hợp đồng hãng': @json($data ->firm_contract)
                    }
                    $scope.dayCount = function (type, status) {
                        if (type == 'Báo giá') {
                            if (status == 3) {
                                return $scope
                                    .day_data[type]
                                    .filter(val => val == status)
                                    .length + $scope
                                    .day_data['Báo giá hãng']
                                    .filter(val => val == 1)
                                    .length
                            } else if (status == 1) {
                                return $scope
                                    .day_data[type]
                                    .filter(val => val == status)
                                    .length + $scope
                                    .day_data['Báo giá hãng']
                                    .filter(val => val == 2)
                                    .length
                            } else {
                                return $scope
                                    .day_data[type]
                                    .filter(val => val == status)
                                    .length
                            }
                        } else if (type == 'Hợp đồng') {
                            if (status == 3) {
                                return $scope
                                    .day_data[type]
                                    .filter(val => val == status)
                                    .length + $scope
                                    .day_data['Hợp đồng hãng']
                                    .filter(val => val == 1)
                                    .length
                            } else if (status == 2) {
                                return $scope
                                    .day_data[type]
                                    .filter(val => val == status)
                                    .length + $scope
                                    .day_data['Hợp đồng hãng']
                                    .filter(val => val == 2)
                                    .length
                            } else if (status == 1) {
                                return $scope
                                    .day_data[type]
                                    .filter(val => val == status)
                                    .length + $scope
                                    .day_data['Hợp đồng hãng']
                                    .filter(val => val == 3)
                                    .length
                            }
                        }
                    }

                    $scope.chart = {
                        year: new Date().getFullYear()
                    };
                    $scope.years = [
                        2020,
                        2021,
                        2022,
                        2023,
                        2024,
                        2025,
                        2026,
                        2027,
                        2028,
                        2029,
                        2030
                    ];
                    $scope.product = {
                        category: '',
                        sort: 1,
                        time: 'thang'
                    };
                    $scope.products = [];
                    $scope.notificationTitles = @json(\App\Model\Common\Dashboard::GROUPS);
                    $scope.countNotification = function (group) {
                        return group
                            .filter(val => val.count > 0)
                            .length;
                    }

                    $scope.sale = {
                        type: 2,
                        time: 'ngay',
                        sort: 1,
                        company_id: ''
                    }

                    $scope.getSales = function () {
                        $scope.sale.loading = true;
                        $.ajax({
                            type: 'GET',
                            url: "{{ route('getTopSale') }}",
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            data: $scope.sale,
                            success: function (response) {
                                $scope.sales = response.data;
                            },
                            error: function (e) {
                                toastr.error('Đã có lỗi xảy ra');
                            },
                            complete: function () {
                                $scope.sale.loading = false;
                                $scope.$applyAsync();
                            }
                        });
                    }
                    // $scope.getSales();

                    $scope.getProducts = function () {
                        if ($scope.product.sort == 5)
                            return;
                        $scope.product.loading = true;
                        $.ajax({
                            type: 'GET',
                            url: "{{ route('getTopProduct') }}",
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            data: $scope.product,
                            success: function (response) {
                                $scope.products = response.data;
                            },
                            error: function (e) {
                                toastr.error('Đã có lỗi xảy ra');
                            },
                            complete: function () {
                                $scope.product.loading = false;
                                $scope.$applyAsync();
                            }
                        });
                    }
                    // $scope.getProducts();

                    function redrawChart(data) {
                        Highcharts.chart('dashboard-chart', {
                            chart: {
                                type: 'areaspline'
                            },
                            title: {
                                text: 'Biểu đồ thống kê số lượng hợp đồng, báo giá của năm ' + $scope.chart.year
                            },
                            legend: {
                                layout: 'vertical',
                                align: 'left',
                                verticalAlign: 'top',
                                x: 150,
                                y: 100,
                                floating: true,
                                borderWidth: 1,
                                backgroundColor: Highcharts.defaultOptions.legend.backgroundColor || '#FFFFFF'
                            },
                            xAxis: {
                                categories: [
                                    'Quý 1', 'Quý 2', 'Quý 3', 'Quý 4'
                                ],
                                labels: {
                                    style: {
                                        fontSize: '16px'
                                    }
                                }
                            },
                            yAxis: {
                                title: {
                                    text: 'Số lượng'
                                }
                            },
                            plotOptions: {
                                areaspline: {
                                    fillOpacity: 0.5
                                }
                            },
                            series: data
                        });
                    }

                    function processData(data) {
                        var result = [
                            {
                                name: 'Báo giá',
                                data: [0, 0, 0, 0]
                            }, {
                                name: 'Hợp đồng',
                                data: [0, 0, 0, 0]
                            }
                        ];

                        if (data.quotation) {
                            data
                                .quotation
                                .forEach(function (val) {
                                    result[0].data[val.quarter - 1] = val.sl;
                                })
                        }

                        if (data.contract) {
                            data
                                .contract
                                .forEach(function (val) {
                                    result[1].data[val.quarter - 1] = val.sl;
                                })
                        }
                        return result;
                    }

                    $scope.getSaleByYear = function () {
                        $.ajax({
                            type: 'GET',
                            url: "{{ route('saleByYear') }}",
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            data: $scope.chart,
                            success: function (response) {
                                if (response.success)
                                    redrawChart(processData(response.data));
                                }
                            ,
                            error: function (e) {
                                toastr.error('Đã có lỗi xảy ra');
                            }
                        });
                    }

                    // $scope.getSaleByYear();

                    $scope.formatCurrency = function (value) {
                        return Number(value).toLocaleString('en');
                    }

                    $scope.total_items = 0;
                    $scope.getApproveList = function () {
                        $scope.loadingApprove = true;
                        $.ajax({
                            type: 'GET',
                            url: "{{ route('approveList') }}",
                            headers: {
                                'X-CSRF-TOKEN': CSRF_TOKEN
                            },
                            success: function (response) {
                                // $scope.approve_list = (response.data || []).filter(val => val.count);
                                $scope.approve_list = (response.data.data || []);
                                $scope.total_items = response.data.total;
                            },
                            error: function (e) {
                                toastr.error('Đã có lỗi xảy ra');
                            },
                            complete: function () {
                                $scope.loadingApprove = false;
                                $scope.$applyAsync();
                            }
                        });
                    }
                    $scope.getApproveList();

                    $scope.showDetailItem = function(item) {
                        $scope.form_show_detail = item.objects.data;
                        console.log($scope.form_show_detail);
                        if (item.objects.type == 'direct_import_products') {
                            $('#show_product_import_direct_popup').modal('show');
                        } else if(item.objects.type == 'borrow_products') {
                            $('#show_borrow_products_popup').modal('show');
                        } else if(item.objects.type == 'prepick_products') {
                            $('#show_prepick_products_popup').modal('show');
                        }
                    }

                    $scope.debtReminders = [];
                    $.ajax({
                        type: 'GET',
                        url: "{{ route('debtReminders.list') }}",
                        success: function (response) {
                            if (response.success) {
                                $scope.debtReminders = response.data;
                            }
                        },
                        error: function (err) {
                            toastr.error('Đã có lỗi xảy ra');
                        },
                        complete: function () {
                            $scope.$applyAsync();
                        }
                    });

                    $scope.debtRemindersModal = new BaseSearchModal({
                        title: "Hợp đồng cần thu công nợ theo khách hàng",
                        ajax: {
                            url: "{!! route('debtReminders.searchData') !!}",
                            data: function (d, context) {
                                d.customer_id = currentReminder.id;
                            }
                        },
                        language: i18nDataTable,
                        columns: [
                            {
                                data: 'contract_id',
                                title: "Hợp đồng",
                                orderable: false
                            }, {
                                data: 'process_payment',
                                title: "Đợt thanh toán",
                                orderable: false
                            }, {
                                data: 'product_export',
                                title: "Phiếu XH",
                                orderable: false
                            }, {
                                data: 'dept_value',
                                orderable: false,
                                title: "Số tiền"
                            }
                        ]
                    });

                    let currentReminder = {};
                    $scope.showDebtRemindersDetail = function (reminder) {
                        currentReminder = reminder
                        $scope
                            .debtRemindersModal
                            .open();
                    }
                })
                $(document).ready(function () {
                    $('.vid-item').each(function (index) {
                        $(this).on('click', function () {
                            var current_index = index + 1;
                            $('.vid-item .thumb').removeClass('active');
                            $('.vid-item:nth-child(' + current_index + ') .thumb').addClass('active');
                        });
                    });
                });
            </script>
            <style>
                .title {
                    width: 100%;
                    max-width: 854px;
                    margin: 0 auto;
                }

                .caption {
                    width: 100%;
                    max-width: 100%;
                    margin: 0 auto;
                    padding: 20px 0;
                }

                .vid-main-wrapper {
                    width: 100%;
                    max-width: 100%;
                    min-width: 440px;
                    background: #fff;
                    margin: 0 auto;
                    border-radius: 10px;
                    overflow: hidden;
                }

                /*  VIDEO PLAYER CONTAINER
############################### */
                .vid-container {
                    position: relative;
                    padding-bottom: 0;
                    padding-top: 30px;
                    height: 0;
                    width: 70%;
                    float: left;
                }

                .vid-container embed,
                .vid-container iframe,
                .vid-container object {
                    position: absolute;
                    top: 0;
                    left: 0;
                    width: 100%;
                    min-height: auto;
                }

                /*  VIDEOS PLAYLIST
############################### */
                .vid-list-container {
                    width: 30%;
                    height: 315px;
                    overflow: hidden;
                    float: right;
                    background: #e4e6eb;
                }

                .vid-list-container:focus,
                .vid-list-container:hover {
                    overflow-y: auto;
                }

                ol#vid-list {
                    margin: 0;
                    padding: 0;
                }

                ol#vid-list li {
                    list-style: none;
                    border-bottom: 1px solid #f5f5f5;
                    background: #e4e6eb;
                }
                ol#vid-list li a {
                    text-decoration: none;
                    height: 72px;
                    display: block;
                    padding: 10px;
                }

                ol#vid-list li a:hover {
                    background-color: #ccc;
                }

                .vid-thumb {
                    float: left;
                    margin-right: 8px;
                }

                .active-vid {
                    background: #3A3A3A;
                }

                #vid-list .desc {
                    color: #333;
                    font-size: 13px;
                    margin-top: 5px;
                    font-weight: 500;
                }

                @media (max-width: 624px) {
                    body {
                        margin: 15px;
                    }
                    .caption {
                        margin-top: 40px;
                    }
                    .vid-list-container {
                        padding-bottom: 20px;
                    }

                }
            </style>
            @endsection
