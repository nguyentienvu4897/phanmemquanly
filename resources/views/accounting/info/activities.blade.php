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
    Hoạt động kế toán
@endsection

@section('content')
<div ng-controller="Accounting">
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
								<th>Loại</th>
								<th>Mã phiếu</th>
								<th>Người gửi</th>
								<th>Thời gian nhận</th>
								<th>Bắt đầu xử lý</th>
								<th>Thời gian hoàn thành</th>
								<th>Tổng thời gian xử lý</th>
							</tr>
						</thead>
						<tbody>
							@foreach($data as $index => $d)
							<tr id="{{ $d->data_type }}-{{ $d->id }}" class="{{ $d->handled_time ? 'complete' : '' }}">
								<td class="td-index text-center">{{ $index + 1 }}</td>
								<td class="td-type">{{ $d->type_name }}</td>
								<td class="td-code">{{ $d->code }}</td>
								<td class="td-requester">{{ $d->requester }}</td>
								<td class="td-receive text-center">{{ parseDate($d->received_time, 'd/m/Y H:i:s') }}</td>
								<td class="td-approve text-center">{{ parseDate($d->approved_time, 'd/m/Y H:i:s') }}</td>
								<td class="td-handled text-center">{{ parseDate($d->handled_time, 'd/m/Y H:i:s') }}</td>
								<td class="td-process text-center">
								{{ diffInTime($d->received_time, $d->handled_time) }}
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
	app.controller('Accounting', function ($scope) {
		$scope.requests = @json($data);
		socket.on('hoat_dong_ke_toan', function(data) {
			data = JSON.parse(data);
			audio.currentTime = 0;
			audio.play();
			if (data.remove) {
				let exist_index = $scope.requests.findIndex(val => val.id == data.id && val.data_type == data.data_type);
				let exist = $scope.requests.find(val => val.id == data.id && val.data_type == data.data_type);
				$(`#${exist.data_type}-${exist.id}`).remove();
				$scope.requests.splice(exist_index, 1);
				updateIndex();
			} else {
				let exist = $scope.requests.find(val => val.id == data.id && val.data_type == data.data_type);
				if (exist) {
					$(`#${exist.data_type}-${exist.id} .td-type`).text(data.type_name);
					$(`#${exist.data_type}-${exist.id} .td-requester`).text(data.requester);
					$(`#${exist.data_type}-${exist.id} .td-receive`).text(parseDate(data.received_time));
					if (data.approved_time) $(`#${exist.data_type}-${exist.id} .td-approve`).text(parseDate(data.approved_time));
					$(`#${exist.data_type}-${exist.id} .td-handled`).text(parseDate(data.handled_time));
					$(`#${exist.data_type}-${exist.id} .td-process`).text(data.diff);
					$(`#${exist.data_type}-${exist.id}`).addClass('change');
					['received_time', 'approved_time', 'handled_time', 'diff'].forEach(key => {
						if (data[key]) exist[key] = data[key];
					})
					calculateClass(exist);
					setTimeout(() => {
						$(`#${exist.data_type}-${exist.id}`).removeClass('change');
						if (data.handled_time) {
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
							<td class="td-type">${data.type_name}</td>
							<td class="td-code">${data.code}</td>
							<td class="td-requester">${data.requester}</td>
							<td class="td-receive text-center">${parseDate(data.received_time)}</td>
							<td class="td-approve text-center">${parseDate(data.approved_time)}</td>
							<td class="td-handled text-center">${parseDate(data.handled_time)}</td>
							<td class="td-process text-center">${data.diff}</td>
						</tr>`;
					let row = $(html);
					row.hide();
					$('#active-table tbody tr:first-child').before(row);
					row.fadeIn("slow");
					setTimeout(() => {
						$(row).removeClass('change');
						if (data.handled_time) $(row).addClass('complete');
					}, 10000)
					updateIndex();
					$scope.requests.push(data);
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
			if (data.handled_time) return $(`#${data.data_type}-${data.id}`).addClass('complete');;
			let diff = Date.now() - new Date(data.received_time).getTime();
			if (diff > 1200000) return $(`#${data.data_type}-${data.id}`).addClass('p20');
			if (diff > 600000) return $(`#${data.data_type}-${data.id}`).addClass('p10');
		}

		$scope.requests.forEach(data => calculateClass(data));
		setInterval(() => {
			$scope.requests.forEach(data => calculateClass(data));
		}, 60000)

		function calculateSummary() {
		let total = $scope.requests.length;
		let completed = $scope.requests.filter(val => val.handled_time).length;
		$('#total').text(total);
		$('#completed').text(completed);
		$('#not-completed').text(total - completed);
	}

	calculateSummary();

		function parseDate(date) {
			if (!date) return '';
			return moment(date).format('DD/MM/YYYY HH:mm:ss')
		}
    });
</script>
@endsection
