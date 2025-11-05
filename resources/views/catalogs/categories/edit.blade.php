@extends('layouts.app')

@section('title')
Cập nhật danh mục hàng hóa
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('editCategory') }}
@endsection
@section('content')

<form action="{{ route('categoryUpdate', ['id' => $category->id]) }}" method="POST" role="form" autocomplete="off">
	@method('PUT')
	@csrf
	<div class="row">
		<div class="col-md-9">
			<div class="card">
				<div class="card-header">
					<h4>Nhập thông tin</h4>
				</div>
				<div class="card-block">
					<div class="form-group">
						<label class="form-label">Tên danh mục</label>
						<span class="text-danger">(*)</span>
						<span class="help">VD: "Máy nâng"</span>
						<input class="form-control @error('name') is-invalid @enderror" name="name" type="text" value="{{old('name', $category->name)}}">
						@error('name')
						<span class="invalid-feedback d-block" role="alert">
							<strong>{{ $message }}</strong>
						</span>
						@enderror
					</div>
				</div>
			</div>
		</div>
		<div class="col-md-3">
			<div class="card">
				<div class="card-header">
					<h4>Cấu hình</h4>
					<div class="tools">
					</div>
				</div>
				<div class="card-block">
					<div class="form-group">
						<label class="form-label">Danh mục cha</label>
						<select name="parent_id" class="select2 form-control @error('parent_id') is-invalid @enderror">
							<option value="">Chọn danh mục cha</option>
							{!! $categories !!}
						</select>
						@error('parent_id')
						<span class="invalid-feedback d-block" role="alert">
							<strong>{{ $message }}</strong>
						</span>
						@enderror
					</div>
					<div class="form-group">
						<label class="form-label">Vị trí</label>
						<input type="number" name="position" class="form-control @error('position') is-invalid @enderror"
							value="{{old('position', $category->position)}}">
						@error('position')
						<span class="invalid-feedback d-block" role="alert">
							<strong>{{ $message }}</strong>
						</span>
						@enderror
					</div>
					<div class="form-group">
						<label class="form-label">Trạng thái</label>
						<select name="status" class="select2 form-control @error('status') is-invalid @enderror">
							<option value="1" @if($category->status == 1) selected @endif>Đang hoạt động</option>
							<option value="0" @if($category->status == 0) selected @endif>Đang khóa</option>
						</select>
						@error('status')
						<span class="invalid-feedback d-block" role="alert">
							<strong>{{ $message }}</strong>
						</span>
						@enderror
					</div>
				</div>
			</div>
		</div>
	</div>
	<hr>
	<div class="text-right">
		<button type="submit" class="btn btn-success btn-cons"><i class="fa fa-save"></i> Lưu</button>
		<button type="button" class="btn btn-danger btn-cons">Hủy</button>
	</div>
</form>

@endsection

@section('script')
@endsection
