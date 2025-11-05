@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">
    <style>
        #quotation-list_filter {
            display: none;
        }
        .select2-dropdown {
            z-index: 99999;
        }
    </style>
@endsection

@section('title')
    {{$customer->fullname}}
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('showCustomer') }}
@endsection

@section('content')

    <div ng-controller="CustomerManager">
        <!--profile cover start-->
        <div class="row">
            <div class="col-lg-12">
                <div class="card" wfd-id="109">
                    <div class="card-header" wfd-id="121">
                        <h5 class="card-header-text">Thông tin khách hàng</h5>
                    </div>
                    <div class="card-block" wfd-id="110">
                        <div class="view-info" wfd-id="112">
                            <div class="row" wfd-id="113">
                                <div class="col-lg-12" wfd-id="114">
                                    <div class="general-info" wfd-id="115">
                                        <div class="row" wfd-id="116">
                                            <div class="col-lg-12 col-xl-6" wfd-id="119">
                                                <div class="table-responsive" wfd-id="120">
                                                    <table class="table m-0">
                                                        <tbody>
                                                        <tr>
                                                            <th scope="row">Tên</th>
                                                            <td>{{$customer->fullname}}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Tên viết tắt</th>
                                                            <td>{{$customer->short_name}}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Mã số thuế</th>
                                                            <td>{{$customer->tax_code}}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Đổi tượng</th>
                                                            <td>{{ $customer->customer_type == \App\Model\Sale\Customer::CA_NHAN ? 'Cá nhân' : 'Tổ chức' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Địa chỉ</th>
                                                            <td>{{ $customer->address }}</td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <!-- end of table col-lg-6 -->
                                            <div class="col-lg-12 col-xl-6" wfd-id="117">
                                                <div class="table-responsive" wfd-id="118">
                                                    <table class="table">
                                                        <tbody>
                                                        <tr>
                                                            <th scope="row">Email</th>
                                                            <td><a href="#!">{{$customer->email}}</a></td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Website</th>
                                                            <td><a href="#!">{{$customer->website}}</a></td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Số điện thoại</th>
                                                            <td>{{$customer->mobile}}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Người đại diện</th>
                                                            <td>{{ $deputy ? $deputy->name : '' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row">Chức vụ</th>
                                                            <td>{{ $deputy ? $deputy->role : '' }}</td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <!-- end of table col-lg-6 -->
                                        </div>
                                        <!-- end of row -->
                                    </div>
                                    <!-- end of general info -->
                                </div>
                                <!-- end of col-lg-12 -->
                            </div>
                            <!-- end of row -->
                        </div>
                        <!-- end of view-info -->
                    </div>
                    <!-- end of card-block -->
                </div>
            </div>
        </div>
        <!--profile cover end-->
        <div class="row">
            <div class="col-lg-12">
                <!-- tab header start -->
                <div class="tab-header">
                    <ul class="nav nav-tabs md-tabs tab-timeline nav-customer" role="tablist" id="mytab">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" data-href="quotations" href="#quotations" role="tab">Báo giá</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" data-href="contracts" href="#contracts" role="tab">Hợp đồng</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" data-href="orders" href="#orders" role="tab">Đơn hàng</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" data-href="handover" href="#handover" role="tab">Bàn giao - lắp đặt</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" data-href="reward_points" href="#reward_points" role="tab">Điểm thưởng</a>
                            <div class="slide"></div>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" data-href="products" href="#products" role="tab">Danh sách trang thiết bị</a>
                            <div class="slide"></div>
                        </li>
                    </ul>
                </div>
                <!-- tab header end -->
                <!-- tab content start -->
                <div class="tab-content">

                    <div class="tab-pane active" id="quotations" role="tabpanel">
                        <div class="row">
                            <div class="col-lg-3">
                                <!-- user contact card left side start -->
                                <div class="card">
                                    <div class="card-header contact-user">
                                        <h4>{{ $customer->fullname }}</h4>
                                    </div>
                                    <div class="card-block">
                                        <ul class="list-group list-contacts">
                                            @foreach($quotations_report as $key => $quotation_report)
                                                <li class="list-group-item quotation-item {{ $key == 'product' ? 'active' : '' }}"
                                                    data-total="{{$quotation_report['total']}}"
                                                    data-tab="{{$key}}"
                                                    data-cost="{{ number_format($quotation_report['cost']) }}">
                                                    <a class="nav-link" data-toggle="tab" href="#{{$key}}" role="tab">
                                                        {{ $quotation_report['title'] }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="card-block groups-quotation">
                                        <h4>Thống kê</h4>
                                        <ul class="list-group">
                                            <li class="list-group-item justify-content-between">
                                                Tổng số lượng
                                                <span class="badge badge-primary badge-pill quotation-total">
                                                {{ $quotations_report['product']['total'] }}
                                            </span>
                                            </li>
                                            <li class="list-group-item justify-content-between">
                                                Tổng giá trị
                                                <span class="badge badge-primary badge-pill quotation-cost">
                                                {{ number_format($quotations_report['product']['cost']) }}
                                            </span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-9">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="card quotation-list product-quotation-list">
                                            <div class="card-header">
                                                <h5 class="card-header-text">Báo giá hàng hóa</h5>
                                            </div>
                                            <div class="card-block contact-details">
                                                <div class="data_table_main table-responsive dt-responsive">
                                                    <table
                                                        class="table table-striped table-bordered nowrap dataTable"
                                                        role="grid" aria-describedby="simpletable_info">
                                                        <thead>
                                                        <tr role="row">
                                                            <th>
                                                                STT
                                                            </th>
                                                            <th>
                                                                Ngày lập
                                                            </th>
                                                            <th>
                                                                Số báo giá
                                                            </th>
                                                            <th>
                                                                Tổng thanh toán
                                                            </th>
                                                            <th>
                                                                Người tạo
                                                            </th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($quotations_report['product']['quotations'] as $k => $quotation)
                                                            <tr role="row">
                                                                <td class="sorting_1">{{ $k + 1 }}</td>
                                                                <td>{{ $quotation->created_at->format("d/m/Y - H:i") }}</td>
                                                                <td>
                                                                    <a href="{{ route('quotationShowData', $quotation->id) }}" title="Xem báo gía">{{ $quotation->code }}</a>
                                                                </td>
                                                                <td>{{ formatCurrency($quotation->payed_cost) }}</td>
                                                                <td>{{ $quotation->employee_create ? $quotation->employee_create->fullname : '' }}</td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card quotation-list liquidation-quotation-list d-none ">
                                            <div class="card-header">
                                                <h5 class="card-header-text">Báo giá thanh lý</h5>
                                            </div>
                                            <div class="card-block contact-details">
                                                <div class="data_table_main table-responsive dt-responsive">
                                                    <table
                                                        class="table table-striped table-bordered nowrap dataTable"
                                                        role="grid" aria-describedby="simpletable_info">
                                                        <thead>
                                                        <tr role="row">
                                                            <th>
                                                                STT
                                                            </th>
                                                            <th>
                                                                Ngày lập
                                                            </th>
                                                            <th>
                                                                Số báo giá
                                                            </th>
                                                            <th>
                                                                Tổng thanh toán
                                                            </th>
                                                            <th>
                                                                Người tạo
                                                            </th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($quotations_report['liquidation']['quotations'] as $k => $quotation)
                                                            <tr role="row">
                                                                <td class="sorting_1">{{ $k + 1 }}</td>
                                                                <td>{{ $quotation->created_at->format("d/m/Y - H:i") }}</td>
                                                                <td>
                                                                    <a href="{{ route('liquidationQuotationShowData', $quotation->id) }}" title="Xem báo gía">{{ $quotation->code }}</a>
                                                                </td>
                                                                <td>{{ formatCurrency($quotation->payed_cost) }}</td>
                                                                <td>{{ $quotation->employee_create ? $quotation->employee_create->fullname : '' }}</td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card quotation-list service-quotation-list d-none">
                                            <div class="card-header">
                                                <h5 class="card-header-text">Báo giá dịch vụ</h5>
                                            </div>
                                            <div class="card-block contact-details">
                                                <div class="data_table_main table-responsive dt-responsive">
                                                    <table
                                                        class="table table-striped table-bordered nowrap dataTable"
                                                        role="grid" aria-describedby="simpletable_info">
                                                        <thead>
                                                        <tr role="row">
                                                            <th>
                                                                STT
                                                            </th>
                                                            <th>
                                                                Ngày lập
                                                            </th>
                                                            <th>
                                                                Số báo giá
                                                            </th>
                                                            <th>
                                                                Tổng thanh toán
                                                            </th>
                                                            <th>
                                                                Người tạo
                                                            </th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($quotations_report['service']['quotations'] as $k => $quotation)
                                                            <tr role="row">
                                                                <td class="sorting_1">{{ $k + 1 }}</td>
                                                                <td>{{ $quotation->created_at->format("d/m/Y - H:i") }}</td>
                                                                <td>
                                                                    <a href="{{ route('serviceQuotation.show', $quotation->id) }}" title="Xem báo gía">{{ $quotation->code }}</a>
                                                                </td>
                                                                <td>{{ formatCurrency($quotation->payed_cost) }}</td>
                                                                <td>{{ $quotation->employee_create ? $quotation->employee_create->fullname : '' }}</td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="contracts" role="tabpanel">
                        <div class="row">
                            <div class="col-lg-3">
                                <!-- user contact card left side start -->
                                <div class="card">
                                    <div class="card-header contact-user">
                                        <h4>{{ $customer->fullname }}</h4>
                                    </div>
                                    <div class="card-block">
                                        <ul class="list-group list-contacts">
                                            @foreach($contracts_report as $key => $contract_report)
                                                <li class="list-group-item contract-item {{ $key == 'product' ? 'active' : '' }}"
                                                    data-total="{{$contract_report['total']}}"
                                                    data-tab="{{$key}}"
                                                    data-cost="{{ number_format($contract_report['cost']) }}">
                                                    <a class="nav-link" data-toggle="tab" href="#{{$key}}" role="tab">
                                                        {{ $contract_report['title'] }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="card-block groups-contact">
                                        <h4>Thống kê</h4>
                                        <ul class="list-group">
                                            <li class="list-group-item justify-content-between">
                                                Tổng số lượng
                                                <span class="badge badge-primary badge-pill contract-total">
                                                {{ $contracts_report['product']['total'] }}
                                            </span>
                                            </li>
                                            <li class="list-group-item justify-content-between">
                                                Tổng giá trị
                                                <span class="badge badge-primary badge-pill contract-cost">
                                                {{ number_format($contracts_report['product']['cost']) }}
                                            </span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-9">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <!-- contact data table card start -->
                                        <div class="card contract-list product-contract-list">
                                            <div class="card-header">
                                                <h5 class="card-header-text">Hợp đồng hàng hóa</h5>
                                            </div>
                                            <div class="card-block contact-details">
                                                <div class="data_table_main table-responsive dt-responsive">
                                                    <table
                                                        class="table table-striped table-bordered nowrap dataTable"
                                                        role="grid" aria-describedby="simpletable_info">
                                                        <thead>
                                                        <tr role="row">
                                                            <th>
                                                                STT
                                                            </th>
                                                            <th>
                                                                Ngày lập
                                                            </th>
                                                            <th>
                                                                Số báo hợp đồng
                                                            </th>
                                                            <th>
                                                                Tổng thanh toán
                                                            </th>
                                                            <th>
                                                                Người lập
                                                            </th>
                                                            <th>
                                                                Ngày duyệt hiệu lực
                                                            </th>
                                                            <th>
                                                                Người duyệt hiệu lực
                                                            </th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($contracts_report['product']['contracts'] as $k => $contract)
                                                            <tr role="row">
                                                                <td class="sorting_1">{{ $k + 1 }}</td>
                                                                <td>{{ $contract->created_at->format("d/m/Y - H:i") }}</td>
                                                                <td>
                                                                    <a href="{{ route('contractShow', $contract->id) }}">{{ $contract->code }}</a>
                                                                </td>
                                                                <td>{{ formatCurrency($contract->payed_cost) }}</td>
                                                                <td>{{ $contract->employee_create->fullname }}</td>
                                                                <td>{{ \Carbon\Carbon::parse($contract->valid_date)->format("d/m/Y") }}</td>
                                                                <td>{{ $contract->valid_approver ? $contract->valid_approver->fullname : '' }}</td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card contract-list liquidation-contract-list d-none">
                                            <div class="card-header">
                                                <h5 class="card-header-text">Hợp đồng thanh lý</h5>
                                            </div>
                                            <div class="card-block contact-details">
                                                <div class="data_table_main table-responsive dt-responsive">
                                                    <table
                                                        class="table table-striped table-bordered nowrap dataTable"
                                                        role="grid" aria-describedby="simpletable_info">
                                                        <thead>
                                                        <tr role="row">
                                                            <th>
                                                                STT
                                                            </th>
                                                            <th>
                                                                Ngày lập
                                                            </th>
                                                            <th>
                                                                Số báo hợp đồng
                                                            </th>
                                                            <th>
                                                                Tổng thanh toán
                                                            </th>
                                                            <th>
                                                                Người lập
                                                            </th>
                                                            <th>
                                                                Ngày duyệt hiệu lực
                                                            </th>
                                                            <th>
                                                                Người duyệt hiệu lực
                                                            </th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($contracts_report['liquidation']['contracts'] as $k => $contract)
                                                            <tr role="row">
                                                                <td class="sorting_1">{{ $k + 1 }}</td>
                                                                <td>{{ $contract->created_at->format("d/m/Y - H:i") }}</td>
                                                                <td>
                                                                    <a href="{{ route('liquidationContractShow', $contract->id) }}">{{ $contract->code }}</a>
                                                                </td>
                                                                <td>{{ formatCurrency($contract->payed_cost) }}</td>
                                                                <td>{{ $quotation->employee_create->fullname }}</td>
                                                                <td>{{ \Carbon\Carbon::parse($contract->valid_date)->format("d/m/Y") }}</td>
                                                                <td>{{ $contract->valid_approver ? $contract->valid_approver->fullname : '' }}</td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card contract-list service-contract-list d-none">
                                            <div class="card-header">
                                                <h5 class="card-header-text">Hợp đồng dịch vụ</h5>
                                            </div>
                                            <div class="card-block contact-details">
                                                <div class="data_table_main table-responsive dt-responsive">
                                                    <table
                                                        class="table table-striped table-bordered nowrap dataTable"
                                                        role="grid" aria-describedby="simpletable_info">
                                                        <thead>
                                                        <tr role="row">
                                                            <th>
                                                                STT
                                                            </th>
                                                            <th>
                                                                Ngày lập
                                                            </th>
                                                            <th>
                                                                Số báo hợp đồng
                                                            </th>
                                                            <th>
                                                                Tổng thanh toán
                                                            </th>
                                                            <th>
                                                                Người lập
                                                            </th>
                                                            <th>
                                                                Ngày duyệt hiệu lực
                                                            </th>
                                                            <th>
                                                                Người duyệt hiệu lực
                                                            </th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($contracts_report['service']['contracts'] as $k => $contract)
                                                            <tr role="row">
                                                                <td class="sorting_1">{{ $k + 1 }}</td>
                                                                <td>{{ $contract->created_at->format("d/m/Y - H:i") }}</td>
                                                                <td>
                                                                    <a href="{{ route('serviceContract.show', $contract->id) }}">{{ $contract->code }}</a>
                                                                </td>
                                                                <td>{{ formatCurrency($contract->payed_cost) }}</td>
                                                                <td>{{ $contract->employee_create->info->fullname }}</td>
                                                                <td>{{ \Carbon\Carbon::parse($contract->valid_date)->format("d/m/Y") }}</td>
                                                                <td>{{ $contract->valid_approver ? $contract->valid_approver->fullname : '' }}</td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card contract-list rule-contract-list d-none">
                                            <div class="card-header">
                                                <h5 class="card-header-text">Hợp đồng nguyên tắc</h5>
                                            </div>
                                            <div class="card-block contact-details">
                                                <div class="data_table_main table-responsive dt-responsive">
                                                    <table
                                                        class="table table-striped table-bordered nowrap dataTable"
                                                        role="grid" aria-describedby="simpletable_info">
                                                        <thead>
                                                        <tr role="row">
                                                            <th>
                                                                STT
                                                            </th>
                                                            <th>
                                                                Ngày lập
                                                            </th>
                                                            <th>
                                                                Số báo hợp đồng
                                                            </th>
                                                            <th>
                                                                Tổng thanh toán
                                                            </th>
                                                            <th>
                                                                Người lập
                                                            </th>
                                                            <th>
                                                                Ngày duyệt hiệu lực
                                                            </th>
                                                            <th>
                                                                Người duyệt hiệu lực
                                                            </th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($contracts_report['rule']['contracts'] as $k => $contract)
                                                            <tr role="row">
                                                                <td class="sorting_1">{{ $k + 1 }}</td>
                                                                <td>{{ $contract->created_at->format("d/m/Y - H:i") }}</td>
                                                                <td>
                                                                    <a href="{{ route('ruleContract.show', $contract->id) }}">{{ $contract->code }}</a>
                                                                </td>
                                                                <td>{{ formatCurrency($contract->payed_cost) }}</td>
                                                                <td>{{ $quotation->employee_create->fullname }}</td>
                                                                <td>{{ \Carbon\Carbon::parse($contract->valid_date)->format("d/m/Y") }}</td>
                                                                <td>{{ $contract->valid_approver ? $contract->valid_approver->fullname : '' }}</td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- contact data table card end -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="orders" role="tabpanel">
                        <div class="row">
                            <div class="col-lg-3">
                                <!-- user contact card left side start -->
                                <div class="card">
                                    <div class="card-header contact-user">
                                        <h4>{{ $customer->fullname }}</h4>
                                    </div>
                                    <div class="card-block">
                                        <ul class="list-group list-contacts">
                                            @foreach($orders_report as $key => $order_report)
                                                <li class="list-group-item order-item {{ $key == 'product' ? 'active' : '' }}"
                                                    data-total="{{$order_report['total']}}"
                                                    data-tab="{{$key}}"
                                                    data-cost="{{ number_format($order_report['cost']) }}">
                                                    <a class="nav-link" data-toggle="tab" href="#{{$key}}" role="tab">
                                                        {{ $order_report['title'] }}
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    <div class="card-block groups-contact">
                                        <h4>Thống kê</h4>
                                        <ul class="list-group">
                                            <li class="list-group-item justify-content-between">
                                                Tổng số lượng
                                                <span class="badge badge-primary badge-pill order-total">
                                                {{ $orders_report['product']['total'] }}
                                            </span>
                                            </li>
                                            <li class="list-group-item justify-content-between">
                                                Tổng giá trị
                                                <span class="badge badge-primary badge-pill order-cost">
                                                {{ number_format($orders_report['product']['cost']) }}
                                            </span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-9">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <!-- contact data table card start -->
                                        <div class="card order-list product-order-list">
                                            <div class="card-header">
                                                <h5 class="card-header-text">Đơn hàng</h5>
                                            </div>
                                            <div class="card-block contact-details">
                                                <div class="data_table_main table-responsive dt-responsive">
                                                    <table
                                                        class="table table-striped table-bordered nowrap dataTable"
                                                        role="grid" aria-describedby="simpletable_info">
                                                        <thead>
                                                        <tr role="row">
                                                            <th>
                                                                STT
                                                            </th>
                                                            <th>
                                                                Ngày lập
                                                            </th>
                                                            <th>
                                                                Số báo hợp đồng
                                                            </th>
                                                            <th>
                                                                Tổng thanh toán
                                                            </th>
                                                            <th>
                                                                Người lập
                                                            </th>
                                                            <th>
                                                                Ngày duyệt hiệu lực
                                                            </th>
                                                            <th>
                                                                Người duyệt hiệu lực
                                                            </th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($orders_report['product']['contracts'] as $k => $contract)
                                                            <tr role="row">
                                                                <td class="sorting_1">{{ $k + 1 }}</td>
                                                                <td>{{ $contract->created_at->format("d/m/Y - H:i") }}</td>
                                                                <td>
                                                                    <a href="{{ route('saleOrder.show', $contract->id) }}">{{ $contract->code }}</a>
                                                                </td>
                                                                <td>{{ formatCurrency($contract->payed_cost) }}</td>
                                                                <td>{{ $quotation->employee_create->fullname }}</td>
                                                                <td>{{ \Carbon\Carbon::parse($contract->valid_date)->format("d/m/Y") }}</td>
                                                                <td>{{ $contract->valid_approver ? $contract->valid_approver->fullname : '' }}</td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card order-list liquidation-order-list d-none">
                                            <div class="card-header">
                                                <h5 class="card-header-text">Đơn hàng thanh lý</h5>
                                            </div>
                                            <div class="card-block contact-details">
                                                <div class="data_table_main table-responsive dt-responsive">
                                                    <table
                                                        class="table table-striped table-bordered nowrap dataTable"
                                                        role="grid" aria-describedby="simpletable_info">
                                                        <thead>
                                                        <tr role="row">
                                                            <th>
                                                                STT
                                                            </th>
                                                            <th>
                                                                Ngày lập
                                                            </th>
                                                            <th>
                                                                Số báo hợp đồng
                                                            </th>
                                                            <th>
                                                                Tổng thanh toán
                                                            </th>
                                                            <th>
                                                                Người lập
                                                            </th>
                                                            <th>
                                                                Ngày duyệt hiệu lực
                                                            </th>
                                                            <th>
                                                                Người duyệt hiệu lực
                                                            </th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        @foreach($orders_report['liquidation']['contracts'] as $k => $contract)
                                                            <tr role="row">
                                                                <td class="sorting_1">{{ $k + 1 }}</td>
                                                                <td>{{ $contract->created_at->format("d/m/Y - H:i") }}</td>
                                                                <td>
                                                                    <a href="{{ route('liquidationOrder.show', $contract->id) }}">{{ $contract->code }}</a>
                                                                </td>
                                                                <td>{{ formatCurrency($contract->payed_cost) }}</td>
                                                                <td>{{ $quotation->employee_create->fullname }}</td>
                                                                <td>{{ \Carbon\Carbon::parse($contract->valid_date)->format("d/m/Y") }}</td>
                                                                <td>{{ $contract->valid_approver ? $contract->valid_approver->fullname : '' }}</td>
                                                            </tr>
                                                        @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- contact data table card end -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="handover" role="tabpanel">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="card-header">
                                            <h6 class="card-header-text">chưa có dữ liệu</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="reward_points" role="tabpanel">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="card-header">
                                            <h6 class="card-header-text">chưa có dữ liệu</h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane" id="products" role="tabpanel">
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="card">
                                    <div class="card-header contact-user">
                                        <h4>{{ $customer->fullname }}</h4>
                                    </div>
                                    <div class="card-block">
                                        <ul class="list-group list-contacts">
                                            <li class="list-group-item all-product-item"
                                                data-tab="th">
                                                <a class="nav-link" data-toggle="tab" href="#th" role="tab">
                                                    Tổng hợp trang thiết bị
                                                </a>
                                            </li>
                                            <li class="list-group-item all-product-item"
                                                data-tab="thct">
                                                <a class="nav-link" data-toggle="tab" href="#thct" role="tab">
                                                    Tổng hợp chi tiết trang thiết bị
                                                </a>
                                            </li>
                                            <li class="list-group-item all-product-item"
                                                data-tab="muatp">
                                                <a class="nav-link" data-toggle="tab" href="#muatp" role="tab">
                                                    Danh sách thiết bị mua của Tân Phát
                                                </a>
                                            </li>
                                            <li class="list-group-item all-product-item"
                                                data-tab="tbcu">
                                                <a class="nav-link" data-toggle="tab" href="#tbcu" role="tab">
                                                    Danh sách thiết bị mua của Tân Phát CC
                                                </a>
                                            </li>
                                            <li class="list-group-item all-product-item"
                                                data-tab="tbkctp">
                                                <a class="nav-link" data-toggle="tab" href="#tbkctp" role="tab">
                                                    Danh sách thiết bị mua NCC khác
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-9">
                                <div class="row">
                                    <div class="col-sm-12">

                                        <!-- contact data table card start -->
                                        <div class="card ttb-list th-ttb-list d-none ">
                                            <div class="card-header">
                                                <h4>Tổng hợp trang thiết bị </h4>
                                            </div>
                                            <div class="card-block">
                                                <div class="data_table_main table-responsive dt-responsive">
                                                    <table
                                                        class="table table-striped table-bordered nowrap dataTable"
                                                        role="grid" aria-describedby="simpletable_info">
                                                        <thead>
                                                        <tr role="row">
                                                            <th>
                                                                STT
                                                            </th>

                                                            <th>
                                                                Nhóm hàng hóa
                                                            </th>
                                                            <th>
                                                                Số lượng
                                                            </th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <tr ng-repeat="item in sumData">
                                                            <td><% $index + 1 %></td>
                                                            <td><% item.group_name %></td>
                                                            <td><% item.exported_qtys | number %></td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card ttb-list thct-ttb-list d-none ">
                                            <div class="card-header">
                                                <h4>Tổng hợp chi tiết trang thiết bị</h4>
                                            </div>
                                            <div class="card-block">
                                                {{-- <div class="data_table_main table-responsive dt-responsive">
                                                    <table
                                                        class="table table-striped table-bordered nowrap dataTable"
                                                        role="grid" aria-describedby="simpletable_info">
                                                        <thead>
                                                        <tr role="row">
                                                            <th>
                                                                STT
                                                            </th>

                                                            <th>
                                                               Nhóm hàng hóa
                                                            </th>
                                                            <th>
                                                                Tên hàng hoá
                                                            </th>
                                                            <th>
                                                                Model
                                                            </th>
                                                            <th>
                                                                Thương hiệu
                                                            </th>
                                                            <th>
                                                                Nhà cung cấp
                                                            </th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr ng-repeat="item in sumDataDetail.data">
                                                                <td><% $index + 1 %></td>
                                                                <td><% item.group_name %></td>
                                                                <td><% item.product_name %></td>
                                                                <td><% item.model_name %></td>
                                                                <td><% item.brand_name %></td>
                                                                <td><% item.supplier_name %></td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div> --}}
                                                <div class="row mb-1">
                                                </div>
                                                <table id="table-chitiet-list">

                                                </table>
                                            </div>
                                        </div>
                                        <div class="card ttb-list muatp-ttb-list d-none ">
                                            <div class="card-header">
                                                <h4>Danh sách thiết bị mua của Tân Phát</h4>
                                            </div>
                                            <div class="card-block">
                                                <div class="row mb-1">
                                                </div>
                                                <table id="table-list">

                                                </table>
                                            </div>
                                        </div>
                                        <div class="card ttb-list tbcu-ttb-list d-none ">
                                            <div class="card-header">
                                                <h4>Danh sách thiết bị mua của Tân Phát CC </h4>
                                            </div>
                                            <div class="card-block">
                                                <div class="button-tool pb-2 text-right">
                                                    <button type="button" class="btn btn-info" ng-click="addOldEquipment()"><i class="fa fa-plus"></i> Thêm mới</button>
                                                </div>
                                                <div class="data_table_main table-responsive dt-responsive">
                                                    <table
                                                        class="table table-striped table-bordered nowrap dataTable"
                                                        role="grid" aria-describedby="simpletable_info">
                                                        <thead>
                                                        <tr role="row">
                                                            <th>
                                                                STT
                                                            </th>

                                                            <th>
                                                                Tên hàng hóa
                                                            </th>
                                                            <th>
                                                                Mã hàng hóa
                                                            </th>
                                                            <th>
                                                                Số lượng
                                                            </th>
                                                            <th>
                                                                Ngày xuất hàng
                                                            </th>
                                                            <th>
                                                                Địa điểm sử dụng
                                                            </th>
                                                            <th>
                                                                Hành động
                                                            </th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <tr ng-repeat="oldEquipment in oldEquipments">
                                                            <td><% $index + 1 %></td>
                                                            <td><% oldEquipment.product.name %></td>
                                                            <td><% oldEquipment.product.code %></td>
                                                            <td><% oldEquipment.qty %></td>
                                                            <td><% oldEquipment.product_export_date %></td>
                                                            <td><% oldEquipment.used_place %></td>
                                                            <td>
                                                                <button class="btn btn-info btn-sm" type="button" ng-click="editOldEquipment(oldEquipment)">
                                                                    <i class = "fa fa-pencil"></i>
                                                                </button>
                                                                <button class="btn btn-danger btn-sm" type="button" ng-click="deleteOldEquipment(oldEquipment)">
                                                                    <i class = "fa fa-trash-o"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card ttb-list tbkctp-ttb-list d-none ">
                                            <div class="card-header">
                                                <h4>Danh sách thiết bị mua NCC khác</h4>
                                            </div>
                                            <div class="card-block">
                                                <div class="button-tool pb-2 text-right">
                                                    <button type="button" class="btn btn-info" ng-click="addExternalEquipment()"><i class="fa fa-plus"></i> Thêm mới</button>
                                                </div>
                                                <div class="data_table_main table-responsive dt-responsive">
                                                    <table
                                                        class="table table-striped table-bordered nowrap dataTable"
                                                        role="grid" aria-describedby="simpletable_info">
                                                        <thead>
                                                        <tr role="row">
                                                            <th>
                                                                STT
                                                            </th>
                                                            <th>
                                                                Tên hàng hóa
                                                            </th>
                                                            <th>
                                                                Mã hàng hóa
                                                            </th>
                                                            <th>
                                                                Số lượng
                                                            </th>

                                                            <th>
                                                                Địa điểm sử dụng
                                                            </th>
                                                            <th>
                                                                Thời gian sử dụng
                                                            </th>
                                                            <th>
                                                                Tình trạng thiết bị
                                                            </th>

                                                            <th>
                                                                Nhà cung cấp
                                                            </th>
                                                            <th>
                                                                Hành động
                                                            </th>
                                                        </tr>
                                                        </thead>
                                                        <tbody>
                                                        <tr ng-repeat="externalEquipment in externalEquipments">
                                                            <td><% $index + 1 %></td>
                                                            <td><% externalEquipment.product_no_sale_name || externalEquipment.product.name %></td>
                                                            <td><% externalEquipment.product.code %></td>
                                                            <td><% externalEquipment.qty %></td>
                                                            {{-- <td><% externalEquipment.product.model ? externalEquipment.product.model.name : '' %></td> --}}
                                                            <td><% externalEquipment.used_place %></td>
                                                            <td><% externalEquipment.used_time %></td>
                                                            <td><% getStatus(externalEquipment.status) %></td>
                                                            <td><% externalEquipment.supplier.fullname %></td>
                                                            <td>
                                                                <button class="btn btn-info btn-sm" type="button" ng-click="editExternalEquipment(externalEquipment)">
                                                                    <i class = "fa fa-pencil"></i>
                                                                </button>
                                                                {{--                                                        <button class="btn btn-danger btn-sm" type="button">--}}
                                                                {{--                                                            <i class = "fa fa-trash-o"></i>--}}
                                                                {{--                                                        </button>--}}
                                                            </td>
                                                        </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- contact data table card end -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- tab content end -->
            </div>
        </div>

        <div class="modal fade" id="externalEquipment" role="dialog" aria-labelledby="externalEquipment"
             aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content modal-content-large">
                    <div class="modal-header">
                        <h4 id="searchProductLabel" class="semi-bold">Thêm mới trang thiết bị</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="border-checkbox-group border-checkbox-group-primary">
                            <input class="border-checkbox" type="checkbox" id="product_no_sale" ng-model="form.product_no_sale">
                            <label class="border-checkbox-label m-0" for="print_short">Hàng công ty không bán</label>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Trang thiết bị</label>
                            <span class="text-danger">(*)</span>

                            <input class="form-control" ng-model="form.product_no_sale_name" type="text" ng-if="form.product_no_sale">

                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['product_no_sale_name']">
                                    <strong><% errors['product_no_sale_name'][0] %></strong>
                                 </span>

                            <div class="input-group mb-0" ng-if="! form.product_no_sale">
                                <input type="text" class="form-control" placeholder="Trang thiết bị"
                                       ng-value="selectedProduct.name" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchProduct()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>

                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['product_id']">
                                <strong><% errors['product_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Số lượng</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form.qty" type="number">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['qty']">
                                <strong><% errors['qty'][0] %></strong>
                            </span>
                        </div>

                        <div class="form-group" ng-if="form.product_no_sale">
                            <label class="form-label">Hàng công ty tương đương</label>
                            <span class="text-danger">(*)</span>

                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Hàng công ty tương đương"
                                       ng-value="selectedProductEquivalent.name" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchProductEquivalent()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>

                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['product_equivalent_id']">
                                    <strong><% errors['product_equivalent_id'][0] %></strong>
                                 </span>
                        </div>


                        <div class="form-group">
                            <label class="form-label">Nhà cung cấp</label>
                            <select class="form-control select2" ng-model="form.supplier_id">
                                <option value="">Chọn NCC</option>
                                <option ng-repeat="s in suppliers" value="<% s.id %>" ng-selected="s.id == form.supplier_id">
                                    <% s.fullname %>
                                </option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['supplier_id']">
                                <strong><% errors['supplier_id'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Địa điểm sử dụng</label>
                            <textarea class="form-control" ng-model="form.used_place"></textarea>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['used_place']">
                                <strong><% errors['used_place'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Tình trạng thiết bị</label>
                            <select class="form-control" ng-model="form.status">
                                <option value="">Chọn tình trạng</option>
                                <option value="<% o.value %>" ng-repeat="o in statusOptions"><% o.title %></option>
                            </select>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['status']">
                                <strong><% errors['status'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Thời gian sử dụng</label>
                            <input class="form-control" ng-model="form.used_time" type="number">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['used_time']">
                                <strong><% errors['used_time'][0] %></strong>
                            </span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng</button>
                        <button type="button" class="btn btn-success" ng-click="submitExternalEquipment()" ng-disabled="loadingAll">
                            <i ng-if="!loadingAll" class="fa fa-save"></i>
                            <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                            Lưu lại</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="oldEquipment" role="dialog" aria-labelledby="oldEquipment"
             aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content modal-content-large">
                    <div class="modal-header">
                        <h4 id="searchProductLabel" class="semi-bold">Thêm mới trang thiết bị</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label">Trang thiết bị</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Trang thiết bị"
                                       ng-value="selectedProduct.name" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="searchProduct()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors2 && errors2['product_id']">
                                <strong><% errors2['product_id'][0] %></strong>
                            </span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Ngày xuất hàng</label>
                            <div class="input-group mb-0">
                                <input class="form-control date" type="text" ng-model="form2.product_export_date">
                                <span class="input-group-btn">
                                        <button class="btn btn-default" type="button">
                                            <i class="fa fa-calendar"></i>
                                        </button>
                                    </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors2 && errors2.product_export_date">
                                    <strong><% errors2.product_export_date[0] %></strong>
                                </span>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Số lượng</label>
                            <span class="text-danger">(*)</span>
                            <input class="form-control" ng-model="form2.qty" type="number">
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors2 && errors2['qty']">
                                <strong><% errors2['qty'][0] %></strong>
                            </span>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Địa điểm sử dụng</label>
                            <span class="text-danger">(*)</span>
                            <textarea class="form-control" ng-model="form2.used_place"></textarea>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors2 && errors2['used_place']">
                                <strong><% errors2['used_place'][0] %></strong>
                            </span>
                        </div>


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal"><i class="fa fa-remove"></i>
                            Đóng</button>
                        <button type="button" class="btn btn-success" ng-click="submitOldEquipment()" ng-disabled="loadingAll">
                            <i ng-if="!loadingAll" class="fa fa-save"></i>
                            <i ng-if="loadingAll" class="fa fa-spin fa-spinner"></i>
                            Lưu lại</button>
                    </div>
                </div>
            </div>
        </div>

        @include('partials.modals.searchProduct')
        @include('partials.modals.searchProductEquivalent')
        <div ng-if="loadingAll" ng-cloak>
            @include('partials.loading')
        </div>
    </div>
@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script>
        app.controller('CustomerManager', function($scope, $http, $timeout) {
            $scope.suppliers = @json($suppliers);
            $scope.externalEquipments = @json($externalEquipments);
            $scope.oldEquipments = @json($oldEquipments);
            $scope.sumData = {};
            $scope.selectedProduct = null;
            $scope.selectedProductEquivalent = null;
            $scope.form = {};
            $scope.form2 = {};
            $scope.errors = null;
            $scope.errors2 = null;
            $scope.statusOptions = [
                {title: 'Còn tốt', value: 1},
                {title: 'Cần sửa chữa', value: 2},
                {title: 'Cần đại tu', value: 3},
            ];
            @include('partials.modals.js.searchProductJs')

            $(document).on('click', '.quotation-item', function () {
                $('.quotation-item').removeClass('active')
                $(this).addClass('active')
                $('.quotation-total').text($(this).data('total'));
                $('.quotation-cost').text($(this).data('cost'));

                $('.quotation-list').addClass('d-none');
                $(`.${$(this).data('tab')}-quotation-list`).removeClass('d-none');
            })

            $(document).on('click', '.all-product-item', function () {
                $('.all-product-item').removeClass('active')
                $(this).addClass('active')

                $('.ttb-list').addClass('d-none');
                $(`.${$(this).data('tab')}-ttb-list`).removeClass('d-none');
            })

            $(document).on('click', '.contract-item', function () {
                $('.contract-item').removeClass('active')
                $(this).addClass('active')
                $('.contract-total').text($(this).data('total'));
                $('.contract-cost').text($(this).data('cost'));

                $('.contract-list').addClass('d-none');
                $(`.${$(this).data('tab')}-contract-list`).removeClass('d-none');
            })
            $(document).on('click', '.order-item', function () {
                $('.order-item').removeClass('active')
                $(this).addClass('active')
                $('.order-total').text($(this).data('total'));
                $('.order-cost').text($(this).data('cost'));

                $('.order-list').addClass('d-none');
                $(`.${$(this).data('tab')}-order-list`).removeClass('d-none');
            })
            $(document).on('click', '.nav-customer .nav-link', function () {
                if ($('.tab-pane.active').length === 2) {
                    let href = $(this).data('href');
                    $('.tab-pane').removeClass('active');
                    $(`#${href}`).addClass('active')
                }
            })

            $scope.getStatus = function (status) {
                let s = $scope.statusOptions.find(s => s.value == status);
                if(s) return s.title;
                return '';
            }

            $scope.addExternalEquipment = function () {
                $scope.form = {};
                $scope.selectedProduct = null;
                $scope.selectedProductNoSale = null;
                $('#externalEquipment').modal('show')
            }

            $scope.addOldEquipment = function () {
                $scope.form2 = {};
                $scope.selectedProduct = null;
                $('#oldEquipment').modal('show')
            }

            $scope.editExternalEquipment = function (externalEquipment) {
                console.log(externalEquipment)
                $scope.form = Object.assign({}, externalEquipment);
                $scope.form.product_id = externalEquipment.product_id;
                $scope.selectedProduct = externalEquipment.product;
                $scope.selectedProductEquivalent = externalEquipment.product;
                $scope.form.supplier_id = externalEquipment.supplier?.id;
                if(externalEquipment.product_no_sale_name) $scope.form.product_no_sale = true;
                $scope.$applyAsync();
                $('#externalEquipment').modal('show')
            }

            $scope.editOldEquipment = function (oldEquipment) {
                $scope.form2 = Object.assign({}, oldEquipment);
                $scope.form2.product_id = oldEquipment.product.id;
                $scope.selectedProduct = oldEquipment.product;
                $scope.errors2 = null;
                $scope.$applyAsync();
                $('#oldEquipment').modal('show')
            }

            $scope.addProduct = function (product) {
                $scope.selectedProduct = product;
                $scope.form.product_id = product.id;

                $scope.form2.product_id = product.id;
                $('#searchProduct').modal('hide')
            }

            // $scope.$watch('form.product_no_sale', function () {
            //     if($scope.product_no_sale) {
            //     } else {
            //         $scope.selectedProductEquivalent = null;
            //         $scope.form.product_equivalent_id = null;
            //     }
            // })

            $scope.addProductEquiValent = function (product) {
                $scope.selectedProductEquivalent = product;
                $scope.form.product_id = product.id;
                $('#searchProductEquivalent').modal('hide')
            }


            $scope.submitExternalEquipment = function () {
                $scope.loadingAll = true;
                let url;
                if ($scope.form.id) {
                    url = "{{ route('customerManager.updateExternalEquipment', ['id' => $customer->id, 'externalEquipmentId' => 'externalEquipmentId']) }}";
                    url = url.replace('externalEquipmentId', $scope.form.id);
                } else {
                    url = "{{ route('customerManager.addExternalEquipment', $customer->id) }}";
                }

                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: $scope.form,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $('#externalEquipment').modal('hide')
                            if ($scope.form.id) {
                                let index = $scope.externalEquipments.findIndex(e => e.id === $scope.form.id);
                                $scope.externalEquipments.splice(index, 1, response.data);
                            } else {
                                $scope.externalEquipments.push(response.data);
                            }
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loadingAll = false;
                        $scope.$applyAsync();
                        $('#searchProduct').modal('hide')
                    }
                });
            }

            $scope.searchSumData = {
                group_id: null,
                customer: {{$customer->id}},
                per_page: 10,
                current_page: 1
            }


            $scope.sumData = function () {
                sendRequest({
                    type: 'GET',
                    url: "{{ route('productExportRequest.sumDataReportProductExportRequest') }}",
                    data: $scope.searchSumData,
                    success: function(response) {
                        $scope.sumData = response.data;
                    },
                }, $scope);
            }

            $scope.sumData();

            $scope.submitOldEquipment = function () {
                $scope.loadingAll = true;
                let url;
                if ($scope.form2.id) {
                    url = "{{ route('customerManager.updateOldEquipment', ['id' => $customer->id, 'oldEquipmentId' => 'oldEquipmentId']) }}";
                    url = url.replace('oldEquipmentId', $scope.form2.id);
                } else {
                    url = "{{ route('customerManager.addOldEquipment', $customer->id) }}";
                }

                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: $scope.form2,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            $('#oldEquipment').modal('hide')
                            if ($scope.form2.id) {
                                let index = $scope.oldEquipments.findIndex(e => e.id === $scope.form2.id);
                                $scope.oldEquipments.splice(index, 1, response.data);
                            } else {
                                $scope.oldEquipments.push(response.data);
                                console.log(response.data);
                            }
                        } else {
                            $scope.errors2 = response.errors;
                            toastr.warning(response.message);
                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                    },
                    complete: function() {
                        $scope.loadingAll = false;

                        $scope.$applyAsync();
                        $('#searchProduct').modal('hide')
                    }
                });
            }

            $scope.deleteOldEquipment = function (oldEquipment) {
                swal({
                    title: "Đồng ý xóa ?",
                    text: "Bạn có chắc chắn muốn thực hiện?",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonClass: "btn-danger",
                    confirmButtonText: "Xác nhận",
                    cancelButtonText: "Hủy",
                    closeOnConfirm: true,
                    closeOnCancel: true
                }, function (isConfirm) {
                    if (isConfirm) {
                        url = "{{ route('customerManager.deleteOldEquipment', ['oldEquipmentId' => 'oldEquipmentId']) }}";
                        url = url.replace('oldEquipmentId', oldEquipment.id);
                        sendRequest({
                            type: 'DELETE',
                            url: url,
                            success: function(response) {
                                if (response.success) {
                                    let index = $scope.oldEquipments.findIndex(e => e.id === oldEquipment.id);
                                    $scope.oldEquipments.splice(index, 1);
                                    $scope.$applyAsync();
                                } else {
                                    toastr.warning(response.message);
                                }
                            },
                        });
                    }
                })
            }

            new DATATABLE('table-chitiet-list', {
                ajax: {
                    url: '{!! route('productExportRequest.sumDataDetailReportProductExportRequest') !!}',
                    data: function (d, context) {
                        d.customer = {{$customer->id}};
                        d.exported_qty = true;
                        d.sortByApprovedTime = true;
                        DATATABLE.mergeSearch(d, context);
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'group_name', title: "Nhóm hàng hóa"},
                    {data: 'product_name', title: "Tên hàng hóa"},
                    {data: 'model_name', orderable: false, title: "Model"},
                    {data: 'brand_name', orderable: false, title: "Thương hiệu"},
                    {data: 'supplier_name', title: "Nhà cung cấp"},
                    // {data: 'delivery_place', title: "Địa điểm sử dụng"},
                    // {data: 'customer_contact_name', title: "Người liên hệ"},
                    // {data: 'customer_contact_phone', orderable: false, title: "SĐT người liên hệ"}
                ],
                search_columns: [
                    {data: 'product_name', search_type: "text", placeholder: "Tên hoặc mã hàng hóa"},
                ],
            }).datatable

            new DATATABLE('table-list', {
                ajax: {
                    url: '{!! route('productExportRequest.searchDataReportProductExportRequest') !!}',
                    data: function (d, context) {
                        d.customer = {{$customer->id}};
                        d.exported_qty = true;
                        d.sortByApprovedTime = true;
                        DATATABLE.mergeSearch(d, context);
                    }
                },
                columns: [
                    {data: 'DT_RowIndex', orderable: false, title: "STT"},
                    {data: 'product_name', title: "Tên hàng hóa"},
                    {data: 'product_code', title: "Mã hàng hóa"},
                    {data: 'exported_qty', orderable: false, title: "Số lượng"},
                    {data: 'code', orderable: false, title: "Số PYCXH"},
                    {data: 'approved_time', title: "Ngày xuất hàng"},
                    {data: 'delivery_place', title: "Địa điểm sử dụng"},
                    // {data: 'customer_contact_name', title: "Người liên hệ"},
                    // {data: 'customer_contact_phone', orderable: false, title: "SĐT người liên hệ"}
                ],
                search_columns: [
                    {data: 'code', search_type: "text", placeholder: "Số PYCXH"},
                    {data: 'product_name', search_type: "text", placeholder: "Tên hoặc mã hàng hóa"},
                    {
                        data: 'product_type', search_type: "select", placeholder: "Loại hàng hóa",
                        column_data: PRODUCT_TYPES
                    },
                ],
            }).datatable;
        })
    </script>
    @include('partials.confirm')
@endsection
