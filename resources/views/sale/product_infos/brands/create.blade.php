@extends('layouts.app')
@section('title')
    Thêm mới thương hiệu
@endsection

@section('breadcrumb')
    {{ Breadcrumbs::render('createBrand') }}
@endsection

@section('content')
    <form method="POST" action="{{ route('pi-brands.brandStore') }}" id="form_traditional_validation"
          name="form_traditional_validation" role="form" autocomplete="off" class="validate">
        @csrf
        <div class="row">
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <h4>Nhập thông tin</h4>
                    </div>
                    <div class="card-block">
                        <div class="card-block">
                            <div class="form-group">
                                <label class="form-label">Tên thương hiệu <span class="text-danger">(*)</span></label>
                                <span
                                    class="help">VD: "ZHONGXING"</span>
                                <input class="form-control @error('name') is-invalid @enderror" id="form1Amount"
                                       name="name" type="text"
                                       value="{{ old('name')  }}">
                                @error('name')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Mã thương hiệu <span class="text-danger">(*)</span></label>
                                <span class="help">VD: "MNK"</span>
                                <input class="form-control @error('code') is-invalid @enderror" id="form1Amount"
                                       name="code" type="text"
                                       value="{{ old('code')  }}">
                                @error('code')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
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
                            <label class="form-label">Vị trí</label>
                            <input type="number" name="position" class="form-control" value="{{ old('position',0) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Trạng thái <span class="text-danger">(*)</span></label>
                            <select name="sltStatus" class="select2 form-control" data-init-plugin="select2" required>
                                <option value="1" selected>Đang hoạt động</option>
                                <option value="0">Đang khóa</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Công ty</label>
                            <select name="company_id" class="select2 form-control">
                                <option value="">Chọn công ty</option>
                                @foreach(\App\Model\Common\Company::getForSelect() as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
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
