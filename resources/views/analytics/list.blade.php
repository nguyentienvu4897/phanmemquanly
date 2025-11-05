@extends('layouts.app')

@section('css')
@endsection

@section('title')
Tất cả báo cáo
@endsection

@section('content')
<div class="row">
	<div class="col-md-12">
		<div class="card">
			<div class="card-header">
				<h4>Báo cáo doanh thu bán hàng</h4>
				<div class="tools">
					<a href="javascript:;" class="collapse"></a>
				</div>
			</div>
			<div class="card-block">
				<div class="row">
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-calendar fa-2x mb-10"></div>
						<div>Doanh thu theo thời gian</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-share-alt fa-2x mb-10"></div>
						<div>Doanh thu theo nguồn bán hàng</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-tags fa-2x mb-10"></div>
						<div>Doanh thu theo sản phẩm bán chạy</div>
					</a>
					<a href="{{ route('revenueByProduct') }}"
						class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-barcode fa-2x mb-10"></div>
						<div>Doanh thu theo hàng hóa</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-file-text-o fa-2x mb-10"></div>
						<div>Doanh thu theo đơn hàng</div>
					</a>
					<a href="{{ route('revenueByCustomer') }}"
						class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-users fa-2x mb-10"></div>
						<div>Doanh thu theo khách hàng</div>
					</a>
					<a href="{{ route('revenueByEmployee') }}"
						class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-user fa-2x mb-10"></div>
						<div>Doanh thu theo nhân viên</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-map-marker fa-2x mb-10"></div>
						<div>Doanh thu theo chi nhánh</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-mail-reply fa-2x mb-10"></div>
						<div>Báo cáo trả hàng theo sản phẩm</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-mail-reply fa-2x mb-10"></div>
						<div>Báo cáo trả hàng theo đơn hàng</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-info fa-2x mb-10"></div>
						<div>Báo cáo bán hàng chi tiết</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-plus fa-2x mb-10"></div>
						<div>Thêm báo cáo bán hàng</div>
					</a>
				</div>
			</div>
		</div>

		<div class="card">
			<div class="card-header">
				<h4>Báo cáo lợi nhuận</h4>
				<div class="tools">
					<a href="javascript:;" class="collapse"></a>
				</div>
			</div>
			<div class="card-block">
				<div class="row">
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-calendar fa-2x mb-10"></div>
						<div>Lợi nhuận theo thời gian</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-file-text-o fa-2x mb-10"></div>
						<div>Lợi nhuận theo đơn hàng</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-users fa-2x mb-10"></div>
						<div>Lợi nhuận theo khách hàng</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-users fa-2x mb-10"></div>
						<div>Lợi nhuận theo nhóm khách hàng</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-user fa-2x mb-10"></div>
						<div>Lợi nhuận theo nhân viên</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-map-marker fa-2x mb-10"></div>
						<div>Lợi nhuận theo chi nhánh</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-barcode fa-2x mb-10"></div>
						<div>Lợi nhuận theo sản phẩm</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-tags fa-2x mb-10"></div>
						<div>Lợi nhuận theo nguồn bán hàng</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-mail-reply fa-2x mb-10"></div>
						<div>Báo cáo bán hàng tổng hợp</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-plus fa-2x mb-10"></div>
						<div>Thêm báo cáo lợi nhuận</div>
					</a>
				</div>
			</div>
		</div>

		<div class="card">
			<div class="card-header">
				<h4>Báo cáo giao hàng</h4>
				<div class="tools">
					<a href="javascript:;" class="collapse"></a>
				</div>
			</div>
			<div class="card-block">
				<div class="row">
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-calendar fa-2x mb-10"></div>
						<div>Báo cáo giao hàng theo thời gian</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-file-text-o fa-2x mb-10"></div>
						<div>Báo cáo giao hàng theo vận đơn</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-users fa-2x mb-10"></div>
						<div>Báo cáo giao hàng theo đối tác vận chuyển</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-map-marker fa-2x mb-10"></div>
						<div>Báo cáo giao hàng theo chi nhánh</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-user fa-2x mb-10"></div>
						<div>Báo cáo giao hàng theo nhân viên</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-share-alt fa-2x mb-10"></div>
						<div>Báo cáo giao hàng theo nguồn</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-bar-chart fa-2x mb-10"></div>
						<div>Báo cáo giao hàng theo kênh bán hàng</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-user fa-2x mb-10"></div>
						<div>Báo cáo giao hàng theo khách hàng</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-plus fa-2x mb-10"></div>
						<div>Thêm báo cáo giao hàng</div>
					</a>
				</div>
			</div>
		</div>

		<div class="card">
			<div class="card-header">
				<h4>Báo cáo thanh toán</h4>
				<div class="tools">
					<a href="javascript:;" class="collapse"></a>
				</div>
			</div>
			<div class="card-block">
				<div class="row">
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-calendar fa-2x mb-10"></div>
						<div>Thanh toán theo thời gian</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-credit-card fa-2x mb-10"></div>
						<div>Thanh toán theo phương thức</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-user fa-2x mb-10"></div>
						<div>Thanh toán theo nhân viên</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-map-marker fa-2x mb-10"></div>
						<div>Thanh toán theo chi nhánh</div>
					</a>
					<a class="col-md-3 col-sm-6 analytic-item p-20 d-flex align-items-center justify-content-center">
						<div class="fa fa-plus fa-2x mb-10"></div>
						<div>Thêm báo cáo thanh toán</div>
					</a>
				</div>
			</div>
		</div>

	</div>
</div>

@endsection

@section('script')

@endsection
