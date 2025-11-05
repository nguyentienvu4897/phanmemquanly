<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Tân Phát ERP</title>
    <!-- Styles -->
    <meta http-equiv="content-type" content="text/html;charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta content="" name="description">
    <meta content="DNS MEDIA" name="author">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('lib/select2/css/select2.min.css') }}" />
    @yield('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,700;1,300&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('lib/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datepicker/datepicker.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/theme/style.css?v=2023101') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/theme/pcoded-horizontal.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('css/ng-tags-input.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/custom.css') }}?version={{ env('APP_VERSION', '1') }}">
    <script type="text/javascript" src="{{ asset('lib/jquery/js/jquery.min.js') }}"></script>

    {{-- curretn ver angular js 1.3.9 --}}
    <script src="{{ asset('lib/angularjs/angular.js') }}"></script>
    <script src="{{ asset('lib/angularjs/angular-route.js') }}"></script>
    <script src="{{ asset('lib/angularjs/angular-resource.js') }}"></script>
    <script src="{{ asset('lib/angularjs/sortable.js') }}"></script>
    <script src="{{ asset('lib/dnd/dnd.min.js') }}"></script>

    <script>
        let urlSearchCustomer = '{{ route('customers.searchCustomerByKeywords') }}';
    </script>
    <script src="{{ asset('js/angular/app.js') }}?version={{ \Carbon\Carbon::now()->format('YmdHi') }}"></script>
    <script src="{{ asset('js/angular/app.directive.js') }}?version={{ env('APP_VERSION', '1') }}"></script>
    <script src="{{ asset('js/ng-tags-input.min.js') }}"></script>
    <style type="text/css">
        table { page-break-inside:auto }
        tr    { page-break-inside:avoid; page-break-after:auto }
        thead { display:table-header-group }
        tfoot { display:table-footer-group }
    </style>

</head>

@guest

<body class="fix-menu">
    @yield('content')
</body>
@else

<body ng-app="App">
    <!-- Pre-loader start -->
    <div class="theme-loader">
        <div class="ball-scale">
            <div></div>
        </div>
    </div>
    <div class="theme-loader">
        <div class="ball-scale">
            <div></div>
        </div>
    </div>
    <!-- Pre-loader end -->
    <div id="pcoded" class="pcoded">
        <div class="pcoded-container">
            <!-- Menu header start -->

            <!-- Menu header end -->
            <div class="pcoded-main-container">
                <div class="nav-100 d-flex">
                    <div id="main-logo">
                        <a href="{{ route('home') }}">
                            <img class="img-fluid" src="{{ $config->logo }}" alt="Theme-Logo" />
                        </a>
                    </div>
                    @include('layouts.topmenubar')
                    @include('layouts.topheader')
                </div>
                <div class="pcoded-wrapper">
                    <div class="pcoded-content">
                        <div class="pcoded-inner-content">
                            <!-- Main-body start -->
                            <div class="main-body">
                                <div class="page-wrapper">
                                    <!-- Page header start -->
                                    <div class="page-header">
                                        <div class="page-header-title">
                                            <h4>@yield('title')</h4>
                                        </div>
                                        <div class="page-header-breadcrumb">
                                            @yield('breadcrumb')
                                        </div>
                                    </div>
                                    <!-- Page header end -->
                                    <!-- Page body start -->
                                    <div class="page-body">
                                        @yield('content')
                                    </div>
                                    <!-- Page body end -->
                                </div>
                            </div>
                            <!-- Main-body end -->
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    @yield('modal')
    <div class="modal right fade filter-modal" id="filterModal" tabindex="-1" role="dialog" aria-labelledby="filterModal">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title" id="filterModal">Bộ lọc</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button class="btn btn-success search-button"><i class="fa fa-search"></i> Lọc</button>
                    <button class="btn btn-danger refresh-button"><i class="fa fa-close"></i> Xoá bộ lọc</button>
                </div>
            </div>
        </div>
    </div>
    @if(Auth::user())
    @php($companies = Auth::user()->companies)
    @if(count($companies) > 1 && !session()->has('current_company'))
    <div class="modal fade in" id="chooseCompany" tabindex="-1" role="dialog" aria-hidden="true" data-keyboard="false" data-backdrop="static">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="semi-bold">Chọn công ty</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h5>Vui lòng chọn công ty để tiếp tục:</h5>
                        </div>
                        @foreach($companies as $company)
                        <div class="col-md-6 p-10">
                            <div class="company_item d-flex align-items-center text-center">
                                <a href="{{ route('selectCompany', ['id' => $company->id]) }}" class="align-middle">
                                    {{ $company->name }}
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    @endif
</body>

@endguest
<script type="text/javascript" src="{{ asset('lib/jquery-ui/js/jquery-ui.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('lib/popper.js/js/popper.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('lib/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('lib/select2/js/select2.min.js') }}"></script>
<script src="{{ asset('lib/datepicker/datepicker.full.min.js') }}"></script>
{{--
<script type="text/javascript" src="{{ asset('lib/jquery-slimscroll/js/jquery.slimscroll.js') }}"></script> --}}
<script type="text/javascript" src="{{ asset('js/theme/script.js') }}"></script>
<script src="{{ asset('js/theme/pcoded.min.js') }}"></script>
<script src="{{ asset('js/theme/demo-10.js') }}"></script>

{{--<script src="assets/js/demo-10.js"></script>--}}
{{-- <script src="{{ asset('js/theme/jquery.mCustomScrollbar.concat.min.js') }}"></script> --}}
<script type="text/javascript">
    $( document ).ready(function() {
        $( "#pcoded" ).pcodedmenu({
            themelayout: 'horizontal',
            FixedNavbarPosition: false,
            FixedHeaderPosition: false,
        });
        @if(Auth::user())
        @if(count($companies) > 1)
        $('#chooseCompany').modal('show');
        @endif
        @endif
    });
</script>

<link rel="stylesheet" href="{{ asset('css/theme/toastr.min.css') }}">
<script src="{{ asset('js/theme/toastr.min.js') }}"></script>
<script>
    toastr.options.escapeHtml = false;
    toastr.options.timeOut = 2000;
    @if(Session::has('message'))
    toastr.{{Session::get('alert-type', 'info')}}("{{Session::get('message')}}");
    @endif
    @if(Session::has('token'))
    localStorage.setItem('tanphat-token', "{{Session::get('token')}}")
    @endif
    @if(Session::has('logout'))
    localStorage.removeItem('tanphat-token');
    localStorage.removeItem('product-columns');
    localStorage.removeItem('tmp-product-columns');
    @endif
</script>
<script src="{{ URL::asset('lib/socket/socket.io.js') }}"></script>
<script src="https://sp.zalo.me/plugins/sdk.js"></script>
<script>
    const VN_ID = "1";
    // const SOCKET_URL = "{{ env('SOCKET_URL') }}";
    // var token = localStorage.getItem('tanphat-token');
    // var socket = io.connect(SOCKET_URL, {
    //     query: "token=" + token
    // });

    @if (Auth::check())

    const DEFAULT_USER = {
        id: "{{ Auth::user()->id }}",
        fullname: "{{ Auth::user()->fullname }}",
        email: "{{ Auth::user()->email }}",
        telephone: "{{ Auth::user()->info->telephone }}",
        company_id: "{{ Auth::user()->info->company_id }}",
        company_name: "{{ Auth::user()->info->company->name }}",
        department_id: "{{ Auth::user()->info->department_id }}",
        department_name: "{{ Auth::user()->info->department->name }}",
        part_id: "{{ Auth::user()->info->part_id }}",
        part_name: "{{ Auth::user()->info->part->name ?? '' }}",
        manager_department_ids: @json(auth()->user()->manage_departments)
    };
    @endIf
    const APP_VERSION = "{{ env('APP_VERSION', '1') }}";

    if (localStorage.getItem('APP_VERSION') != APP_VERSION) {
        localStorage.removeItem('product-columns');
        localStorage.removeItem('tmp-product-columns');
        localStorage.removeItem('product-columns-deleted');
        localStorage.setItem('APP_VERSION', APP_VERSION);
    }

    var CSRF_TOKEN = "{{ csrf_token() }}";
    function refreshToken() {
        $.ajax({
            type: 'GET',
            url: "{{ route('csrf.refresh') }}",
            headers: {
                'X-CSRF-TOKEN': CSRF_TOKEN
            },
            success: function(response) {
                CSRF_TOKEN = response;
                $('meta[name="csrf-token"]').attr('content', response);
                $.ajaxSetup({
                    headers: { 'X-CSRF-TOKEN': response }
                });
            },
        });
    }
    setInterval(refreshToken, 5 * 60 * 1000);

    var price_types = @json(\App\Model\Product\PriceType::getAll());
    function getNamePrice(price_type) {
        return (price_types.find(val => val.id == price_type) || {}).name;
    }

    const EMPLOYEES = @json(\App\Employee::getAll());
    const CONFIG = @json(\App\Model\Common\Config::getConfig()) || {};
</script>
<script type="text/javascript" src="{{ asset('js/yield-js/moment.min.js') }}"></script>
<script src="{{ asset('js/app.js') }}?version={{ \Carbon\Carbon::now()->format('YmdHi') }}"></script>
<script src="{{ asset('js/constant.js') }}?version={{ \Carbon\Carbon::now()->format('YmdHi') }}"></script>
@include('partials.classes.base.Datatable')
@include('partials.classes.base.DatatableSearchModal')
@include('partials.classes.base.BaseSearchModal')
@include('partials.classes.base.BaseClass')
@include('partials.classes.base.BaseChildClass')
@include('partials.classes.base.File')
@include('partials.classes.base.Image')
@include('partials.classes.base.BaseClassWithFile')
@include('partials.classes.base.BaseChildClassWithFile')
@include('layouts.js.appJs')
@yield('script')

<script>

    $('.timePicker').datetimepicker({
        format: 'd/m/Y H:i',
        // stepHour: 2,
        step: 10,
        // stepSecond: 10,
    });
    $( document ).ready(function() {
        $('.hourPicker').datetimepicker({
            datepicker: false,
            format: 'H:i',
            step: 10,
            // stepSecond: 10,
        });
    })


    const MODEL_AJAX = {
        url: '{{ route("model.search") }}',
        data: function (params) {
            var query = {
            search: params.term
            }
            return query;
        },
        processResults: function (data) {
            return {
                results: [{id: "", text: "Model"}, ...data.data]
            };
        }
    };
    $('select.select2-model').select2({
        ajax: MODEL_AJAX
    });

    const PI_MODEL_AJAX = {
        url: '{{ route("pi-model.search") }}',
        data: function (params) {
            var query = {
                search: params.term
            }
            return query;
        },
        processResults: function (data) {
            return {
                results: [{id: "", text: "Model"}, ...data.data]
            };
        }
    };

    $('select.select2-piModel').select2({
        ajax: PI_MODEL_AJAX
    });

    $(document).on('show.bs.modal', '.modal', function() {
        let modal = $(this).find('.modal-content');
        $(this).find('.select2-model-in-modal').each(function() {
            $(this).select2({
                ajax: MODEL_AJAX,
                dropdownParent: modal
            });
        })

        $(this).find('.select2-customers-in-modal').each(function() {
            $(this).select2({
                ajax: {
                    delay: 350,
                    url: '{{ route('customers.searchCustomerByKeywords') }}',
                    data: function (params) {
                        return {
                            keywords: params.term,
                        };
                    },
                    dataType: 'json',
                    processResults: function (data) {
                        let customers = data.data.map(c => { return  {id: c.id, text: (c.code + ' - ' + c.fullname)}})
                        return {
                            results: customers
                        };
                    }
                },
                allowClear: true,
                dropdownParent: modal,
                placeholder: 'Chọn khách hàng',
            });
        })

        $(this).find('.select2-supplier-in-modal').each(function() {
            $(this).select2({
                ajax: {
                    delay: 350,
                    url: '{{ route('suppliers.searchSupplierByKeywords') }}',
                    data: function (params) {
                        return {
                            keywords: params.term,
                        };
                    },
                    dataType: 'json',
                    processResults: function (data) {
                        let customers = data.data.map(c => { return  {id: c.id, text: (c.code + ' - ' + c.fullname)}})
                        return {
                            results: customers
                        };
                    }
                },
                allowClear: true,
                dropdownParent: modal,
                placeholder: 'Chọn nhà cung cấp',
            });
        })

        $(this).find('.select2-products-in-modal').each(function() {
            $(this).select2({
                ajax: {
                    delay: 350,
                    url: '{{ route('product.searchProductsByKeyword') }}',
                    data: function (params) {
                        return {
                            keywords: params.term
                        };
                    },
                    dataType: 'json',
                    processResults: function (data) {
                        return {
                            results: data.data
                        };
                    }
                },
                dropdownParent: modal
            });
        })

    })

    $(document).ready(function () {
        setTimeout(() => {
            $('.select2-customers').select2({
                placeholder: "Nhập tên, số điện thoại hoặc mã KH để tìm kiếm.",
                allowClear: true,
                ajax: {
                    delay: 350,
                    url: '{{ route('customers.searchCustomerByKeywords') }}',
                    data: function (params) {
                        return {
                            keywords: params.term
                        };
                    },
                    dataType: 'json',
                    processResults: function (data) {
                        let customers = data.data.map(c => {
                            return  {id: c.id, text: (c.code + ' - ' + c.fullname)}
                        })
                        return {
                            results: customers
                        };
                    }
                }
            });



            $('.select2-customers-all').select2({
                placeholder: "Nhập tên, số điện thoại hoặc mã KH/NCC để tìm kiếm.",
                allowClear: true,
                ajax: {
                    delay: 350,
                    url: '{{ route('customers.searchCustomerByKeywords') }}?all=1',
                    data: function (params) {
                        return {
                            keywords: params.term
                        };
                    },
                    dataType: 'json',
                    processResults: function (data) {
                        let customers = data.data.map(c => { return  {id: c.id, text: (c.code + ' - ' + c.fullname)}})
                        return {
                            results: customers
                        };
                    }
                }
            });
            // Auto height for textarea
            let minHeight = this.scrollHeight || 65;
            $('textarea').each(function () {
                this.setAttribute('style', 'height:' + (minHeight) + 'px;overflow-y:hidden;');
            }).on('input', function () {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
        }, 1);

    })


</script>
<!-- END CORE TEMPLATE JS -->

</html>
