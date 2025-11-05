@extends('layouts.app')

@section('css')
    <link href="{{ asset('css/theme/select2.min.css') }}" rel="stylesheet" type="text/css" media="screen"/>
    <link href="{{ asset('css/theme/bootstrap-multiselect.css') }}" rel="stylesheet" type="text/css" media="screen"/>
    <link href="{{ asset('css/theme/multi-select.css') }}" rel="stylesheet" type="text/css" media="screen"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('css/theme/style.css') }}">
@endsection

@section('title')
    Thêm mới thuộc tính
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('createAttribute') }}
@endsection
@section('content')
    <form method="POST" action="{{ route('pi-attributes.attributeStore') }}" role="form" autocomplete="off">
        @csrf
        <div class="row">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <h4>Nhập thông tin</h4>
                    </div>
                    <div class="card-block">
                        <div class="form-group">
                            <label class="form-label">Tên thuộc tính <span class="text-danger">(*)</span></label> <span
                                class="help">VD: "Chiều cao tối thiểu"</span>
                            <input class="form-control @error('name') is-invalid @enderror"
                                   name="name" type="text"
                                   value="{{ old('name')  }}">
                            @error('name')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nhóm</label>
                            <select class="form-control select2 @error('groups') is-invalid @enderror" name="groups[]"
                                    multiple="multiple">
                                @foreach ($groups as $group)
                                    <option value="{{$group->id}}" {{ in_array($group->id, old('groups', [])) ? 'selected' : '' }}>{{$group->name}}</option>
                                @endforeach
                            </select>
                            @error('groups')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                            @error('groups.*')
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
                            <label class="form-label">Trạng thái <span class="text-danger">(*)</span></label>
                            <select name="status" class="select2 form-control @error('status') is-invalid @enderror"
                                    data-init-plugin="select2" required>
                                <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Đang hoạt động</option>
                                <option value="0" {{ old('status', 1) == 0 ? 'selected' : '' }}>Đang khóa</option>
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
            <button type="submit" class="btn btn-success btn-cons"><i class="icon-ok"></i><i class="fa fa-save"></i> Lưu
            </button>
            <a href="{{ route('pi-attributes.attributeIndex') }}" class="btn btn-danger btn-cons">
				<i class="fa fa-remove"></i> Hủy
			</a>
        </div>
    </form>

@endsection
@section('script')
    <script src="{{ asset('js/theme/select2.full.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/theme/bootstrap-multiselect.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/theme/jquery.multi-select.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/theme/select2-custom.js') }}" type="text/javascript"></script>
@endsection
