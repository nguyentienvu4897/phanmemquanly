@extends('layouts.app')
@section('title')
    Chỉnh sửa xuất xứ
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('createOrigin') }}
@endsection
@section('content')
    <form method="POST" action="{{ route('pi-origins.originUpdate', $origin->id) }}" id="form_traditional_validation"
          name="form_traditional_validation" role="form" autocomplete="off" class="validate">
        @method('PUT')
        @csrf
        <div class="row">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <h4>Nhập thông tin</h4>
                        <div class="tools">
                            <a href="javascript:;" class="collapse"></a>
                        </div>
                    </div>
                    <div class="card-block">
                        <div class="form-group">
                            <label class="form-label">Xuất xứ</label> <span class="help">VD: "Nhật Bản"</span>
                            <input class="form-control @error('name') is-invalid @enderror" id="form1Amount" name="name" type="text"
                                   value="{{ old('name', isset($origin->name) ? $origin->name : null)  }}">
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
                    </div>
                    <div class="card-block">
                        <br>
                        <div class="form-group">
                            <label class="form-label">Vị trí</label>
                            <input type="number" name="position" class="form-control" value="{{ old('position', isset($origin->position) ? $origin->position : null) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Trạng thái</label>
                            <select name="sltStatus" class="select2 form-control" data-init-plugin="select2" required>
                                <option value="1" @if($origin->status == 1) selected @endif>Đang hoạt động</option>
                                <option value="0" @if($origin->status == 0) selected @endif>Đang khóa</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <div class="text-right">
            <button type="submit" class="btn btn-success btn-cons"><i class="icon-ok"></i><i class="fa fa-save"></i> Lưu
            </button>
            <button type="button" class="btn btn-danger btn-cons">Hủy</button>
        </div>
    </form>

@endsection
