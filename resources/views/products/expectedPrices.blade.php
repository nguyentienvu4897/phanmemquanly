@extends('layouts.app')

@section('css')
@endsection
@section('title')
Giá hiệu lực hôm nay
@endsection

@section('breadcrumb')

@endsection

@section('content')
<div ng-controller="ProductList">
	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-block">
					<div class="button-tool text-right">
						<a href="{{ route('product.manualUpdatePrices') }}" class="btn btn-info">
							<i class="fa fa-cogs"></i> Cập nhật
						</a>
					</div>
					<div class="table-responsive mb-2">
						<table class="table table-hover table-condensed table-bordered table-head-border">
							<thead>
								<tr>
									<th>STT</th>
									<th>Tên hàng hóa</th>
									<th>Mã hàng hóa</th>
									<th>Đơn vị</th>
									<th>Loại giá</th>
									<th>Hệ số mới</th>
									<th>Giá mới</th>
									<th>Định mức đàm phán giá mới</th>
									<th>Trạng thái</th>
								</tr>
							</thead>
							<tbody>
								@foreach($prices as $index => $p)
								<tr>
									<td class="text-center">{{ $index + 1}}</td>
									<td>{{ $p->unit_price->product_unit->product->name }}</td>
									<td>{{ $p->unit_price->product_unit->product->code }}</td>
									<td>{{ $p->unit_price->product_unit->unit->name }}</td>
									<td>{{ $p->unit_price->price_type->name }}</td>
									<td class="text-center">{{ formatCurrency($p->coefficient) }}</td>
									<td class="text-right">{{ formatCurrency($p->price) }}</td>
									<td class="text-center">{{ formatCurrency($p->sale_max_percent) }}</td>
									<td>
										@if ($p->status == 2)
										<b class="text-danger">Chưa cập nhật</b>
										@else
										<b class="text-success">Đã cập nhật</b>
										@endIf
									</td>
								</tr>
								@endforeach
								@if (!count($prices))
								<tr>
									<td colspan="9">
										Không có dữ liệu
									</td>
								</tr>
								@endIf
							</tbody>
						</table>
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
<script>
	app.controller('ProductList', function ($scope) {

    });
</script>
@include('partials.confirm')
@endsection