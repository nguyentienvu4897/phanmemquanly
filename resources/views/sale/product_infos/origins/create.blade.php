@extends('layouts.app')
@section('title')
    Thêm mới xuất xứ
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('createOrigin') }}
@endsection
@section('content')
    <form method="POST" action="{{ route('pi-origins.originStore') }}" role="form" autocomplete="off" class="validate">
        @csrf
        <div class="row">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <h4>Nhập thông tin</h4>
                    </div>
                    <div class="card-block">
                        <div class="form-group">
                            <label class="form-label">Xuất xứ</label> <span class="help">VD: "Nhật Bản"</span>
                            <input class="form-control @error('name') is-invalid @enderror" name="name" type="text"
                                   value="{{ old('name')  }}">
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
                            <input type="number" name="position" class="form-control" value="{{ old('position',0) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Trạng thái</label>
                            <select name="sltStatus" class="select2 form-control" data-init-plugin="select2" required>
                                <option value="1" selected>Đang hoạt động</option>
                                <option value="0">Đang khóa</option>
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
