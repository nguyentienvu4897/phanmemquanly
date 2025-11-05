@extends('layouts.app')

@section('css')
<style>
	.sticky-thead tr th {
		position: sticky;
		top: 50px;
		z-index: 1;
	}
	@keyframes change {
		0%   {background-color: #8fe88f;}
		10%   {background-color: white;}
		20%  {background-color: #8fe88f;}
		30%   {background-color: white;}
		40%  {background-color: #8fe88f;}
		50%   {background-color: white;}
		60%  {background-color: #8fe88f;}
		70%   {background-color: white;}
		80%  {background-color: #8fe88f;}
		90%   {background-color: white;}
		95% {background-color: #8fe88f;}
		100%   {background-color: white;}
	}

	/* The element to apply the animation to */
	.change {
		transition: all 0.3 ease;
		animation-name: change;
		animation-duration: 10s;
	}

	.p10 {
		background-color: #ffc107;
		color: white;
	}
	.p20 {
		background-color: #dc3545;
		color: white;
	}
	.complete {
		background-color: green;
		color: white;
	}
</style>
@endsection
@section('title')
    Hoạt động nhập/xuất
@endsection

@section('content')
<div>
	<div class="row">
		<div class="col-lg-12">
			<div class="card">
				<div class="card-block">
					<div class="row mb-2 font-weight-bold">
						<div class="col-md-3 offset-md-6 text-right">Tổng số phiếu nhận:</div>
						<div class="col-md-3 text-right" id="total"></div>
						<div class="col-md-3 offset-md-6 text-right">Tổng hoàn thành:</div>
						<div class="col-md-3 text-right text-success" id="completed"></div>
						<div class="col-md-3 offset-md-6 text-right">Tổng chưa xử lý:</div>
						<div class="col-md-3 text-right text-danger" id="not-completed"></div>
					</div>
					<table class="table table-condensed table-bordered table-head-border" id="active-table">
						<thead class="sticky-thead">
							<tr>
								<th>STT</th>
								<th>Phiếu đề nghị</th>
								<th>Loại</th>
								<th>Người yêu cầu</th>
								<th>Hình thức vận chuyển</th>
								<th>Kho</th>
								<th>Thời gian nhận</th>
								<th>Thời gian lấy/xếp hàng</th>
								<th>Thời gian hoàn thành</th>
								<th>Trạng thái</th>
								<th>Tổng thời gian xử lý</th>
							</tr>
						</thead>
						<tbody>
							@foreach($data as $index => $d)
							<tr id="{{ $d->data_type }}-{{ $d->id }}" class="{{ $d->change_stock_time ? 'complete' : '' }}">
								<td class="td-index text-center">{{ $index + 1 }}</td>
								<td class="td-code">{{ $d->code }}</td>
								<td class="td-type">{{ getWarehouseType($d) }}</td>
								<td class="td-requester">{{ $d->requester }}</td>
								<td class="td-transition">{{ getTransitionType($d->transition_type) }}</td>
								<td class="td-warehouse">{{ $d->warehouse->code }} - {{ $d->warehouse->name }}</td>
								<td class="td-receive text-center">{{ parseDate($d->received_time, 'd/m/Y H:i:s') }}</td>
								<td class="td-approve text-center">{{ parseDate($d->approved_time, 'd/m/Y H:i:s') }}</td>
								<td class="td-stock text-center">{{ parseDate($d->change_stock_time, 'd/m/Y H:i:s') }}</td>
								<td class="td-status text-center">
								@if ($d->change_stock_time)
									Đã hoàn thành
								@elseif ($d->approved_time)
									{{ $d->data_type == 'import' ? 'Đang xếp hàng' : 'Đang lấy hàng' }}
								@else
									Đã nhận đề nghị
								@endIf
								</td>
								<td class="td-process text-center">
								{{ diffInTime($d->received_time, $d->change_stock_time) }}
								</td>
							</tr>
							@endforeach
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

@endsection

@section('script')
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script>
	let requests = @json($data);
	socket.on('hoat_dong_kho', function(data) {
		data = JSON.parse(data);
		audio.currentTime = 0;
		audio.play();
		if (data.remove) {
			let exist_index = requests.findIndex(val => val.id == data.id && val.data_type == data.data_type);
			let exist = requests.find(val => val.id == data.id && val.data_type == data.data_type);
			$(`#${exist.data_type}-${exist.id}`).remove();
			requests.splice(exist_index, 1);
			updateIndex();
		} else {
			let exist = requests.find(val => val.id == data.id && val.data_type == data.data_type);
			if (exist) {
				$(`#${exist.data_type}-${exist.id} .td-type`).text(data.type);
				$(`#${exist.data_type}-${exist.id} .td-requester`).text(data.requester);
				$(`#${exist.data_type}-${exist.id} .td-transition`).text(data.transition_type);
				$(`#${exist.data_type}-${exist.id} .td-warehouse`).text(data.warehouse);
				$(`#${exist.data_type}-${exist.id} .td-receive`).text(parseDate(data.received_time));
				$(`#${exist.data_type}-${exist.id} .td-approve`).text(parseDate(data.approved_time));
				$(`#${exist.data_type}-${exist.id} .td-stock`).text(parseDate(data.change_stock_time));
				$(`#${exist.data_type}-${exist.id} .td-status`).text(data.status);
				$(`#${exist.data_type}-${exist.id} .td-process`).text(data.diff);
				$(`#${exist.data_type}-${exist.id}`).addClass('change');
				['received_time', 'approved_time', 'change_stock_time', 'diff'].forEach(key => {
					if (data[key]) exist[key] = data[key];
				})
				setTimeout(() => {
					$(`#${exist.data_type}-${exist.id}`).removeClass('change');
					if (data.change_stock_time) {
						$(`#${exist.data_type}-${exist.id}`).addClass('complete');
						let html = $(`#${exist.data_type}-${exist.id}`)[0].outerHTML;
						$(`#${exist.data_type}-${exist.id}`).remove();
						$('#active-table tbody').append(html);
						updateIndex();
					}
				}, 10000)
			} else {
				let html = `
					<tr id="${data.data_type}-${data.id }" class="change">
						<td class="td-index text-center">1</td>
						<td class="td-code">${data.code}</td>
						<td class="td-type">${data.type}</td>
						<td class="td-requester">${data.requester}</td>
						<td class="td-transition">${data.transition_type}</td>
						<td class="td-warehouse">${data.warehouse}</td>
						<td class="td-receive text-center">${parseDate(data.received_time)}</td>
						<td class="td-approve text-center">${parseDate(data.approved_time)}</td>
						<td class="td-stock text-center">${parseDate(data.change_stock_time)}</td>
						<td class="td-status text-center">${data.status}</td>
						<td class="td-process text-center">${data.diff}</td>
					</tr>`;
				let row = $(html);
				row.hide();
				$('#active-table tbody tr:first-child').before(row);
				row.fadeIn("slow");
				setTimeout(() => {
					$(row).removeClass('change');
					if (data.change_stock_time) $(row).addClass('complete');
				}, 10000)
				updateIndex();
				requests.push(data);
			}
		}
		calculateSummary();
	})

	function updateIndex() {
		setTimeout(() => {
			let trs = $(`#active-table tbody tr`);
			for (let i = 0; i < trs.length; i++) {
				$(trs[i]).find('.td-index').text(i + 1);
			}
		})
	}

	function calculateClass(data) {
		$(`#${data.data_type}-${data.id}`).removeClass('p10 p20');
		if (data.change_stock_time) return $(`#${data.data_type}-${data.id}`).addClass('complete');;
		let diff = Date.now() - new Date(data.received_time).getTime();
		if (diff > 1200000) return $(`#${data.data_type}-${data.id}`).addClass('p20');
		if (diff > 600000) return $(`#${data.data_type}-${data.id}`).addClass('p10');
	}

	requests.forEach(data => calculateClass(data));
	setInterval(() => {
		requests.forEach(data => calculateClass(data));
	}, 60000)

	function calculateSummary() {
		let total = requests.length;
		let completed = requests.filter(val => val.change_stock_time).length;
		$('#total').text(total);
		$('#completed').text(completed);
		$('#not-completed').text(total - completed);
	}

	calculateSummary();

	function parseDate(date) {
		if (!date) return '';
		return moment(date).format('DD/MM/YYYY HH:mm:ss')
	}
</script>
@endsection
