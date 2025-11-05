@extends('layouts.app')
@section('title')
    Chỉnh sửa thương hiệu
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('editBrand') }}
@endsection
@section('content')
    <form action="{{ route('pi-brands.brandUpdate', ['id' => $brand->id]) }}" method="POST" role="form" autocomplete="off">
        @method('PUT')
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
                                <label class="form-label">Tên thương hiệu <span class="text-danger">(*)</span></label> <span
                                    class="help">VD: "ZHONGXING"</span>
                                <input class="form-control @error('name') is-invalid @enderror" id="form1Amount"
                                       name="name" type="text"
                                       value="{{ old('name', isset($brand->name) ? $brand->name : null)  }}">
                                @error('name')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label class="form-label">Mã thương hiệu <span class="text-danger">(*)</span></label> <span class="help">VD: "MNK"</span>
                                <input class="form-control @error('code') is-invalid @enderror" id="form1Amount" name="code" type="text"
                                       value="{{ old('code', isset($brand->code) ? $brand->code : null)  }}">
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
                            <input type="number" name="position" class="form-control" value="{{ old('position', isset($brand->position) ? $brand->position : null) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Trạng thái <span class="text-danger">(*)</span></label>
                            <select name="sltStatus" class="select2 form-control" data-init-plugin="select2" required>
                                <option value="1" @if($brand->status == 1) selected @endif>Đang hoạt động</option>
                                <option value="0" @if($brand->status == 0) selected @endif>Đang khóa</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Công ty</label>
                            <select name="company_id" class="select2 form-control">
                                <option value="">Chọn công ty</option>
                                @foreach(\App\Model\Common\Company::getForSelect() as $c)
                                <option value="{{ $c->id }}" {{ old('company_id', $brand->company_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="border-checkbox-section">
                            <div class="border-checkbox-group border-checkbox-group-primary">
                                <input class="border-checkbox" type="checkbox" id="update_products" name="update_products">
                                <label class="border-checkbox-label m-0" for="update_products">Cập nhật sản phẩm</label>
                            </div>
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
