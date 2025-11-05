@extends('layouts.app')
@section('title')
    Chỉnh sửa Đơn vị hàng hóa
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('editUnit') }}
@endsection
@section('content')
    <form method="POST" action="{{ route('pi-units.unitUpdate', $unit->id) }}" id="form_traditional_validation"
          name="form_traditional_validation" role="form" autocomplete="off" class="validate">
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
                            <label class="form-label">Tên đơn vị</label> <span class="help">VD: "Chiếc"</span>
                            <input class="form-control @error('name') is-invalid @enderror" name="name" type="text"
                                   value="{{ old('name', isset($unit->name) ? $unit->name : null)  }}">
                            @error('name')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Tên tiếng Anh</label>
                            <input class="form-control @error('english_name') is-invalid @enderror" name="english_name" type="text"
                                   value="{{ old('english_name', isset($unit->english_name) ? $unit->english_name : null)  }}">
                            @error('english_name')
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
                        <div class="form-group">
                            <div class="border-checkbox-section">
                                <div class="border-checkbox-group border-checkbox-group-primary">
                                    <input class="border-checkbox" type="checkbox" id="can_be_base" name="can_be_base" {{ old('can_be_base', $unit->can_be_base ? 'on' : 'off') === 'on' ? 'checked' : ''}}>
                                    <label class="border-checkbox-label m-0" for="can_be_base">Có thể là đơn vị cơ bản</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Vị trí</label>
                            <input type="number" name="position" class="form-control" value="{{ old('position', isset($unit->position) ? $unit->position : null) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Trạng thái</label>
                            <select name="sltStatus" class="select2 form-control" data-init-plugin="select2" required>
                                <option value="1" @if($unit->status == 1) selected @endif>Đang hoạt động</option>
                                <option value="0" @if($unit->status == 0) selected @endif>Đang khóa</option>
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
