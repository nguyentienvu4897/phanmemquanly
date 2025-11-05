@extends('layouts.app')
@section('title')
    Thêm mới Đơn vị thuộc tính
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('createUnitech') }}
@endsection
@section('content')
    <form method="POST" action="{{ route('unitechStore') }}" id="form_traditional_validation"
          name="form_traditional_validation" role="form" autocomplete="off" class="validate">
        @csrf
        <div class="row">
            <div class="col-md-9 col-xs-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Nhập thông tin</h4>
                        <div class="tools">
                            <a href="javascript:;" class="collapse"></a>
                        </div>
                    </div>
                    <div class="card-block">
                        <div class="form-group">
                            <label class="form-label">Tên đơn vị</label> <span class="help">VD: "kg"</span>
                            <input class="form-control @error('name') is-invalid @enderror" id="form1Amount" name="name" type="text"
                                   value="{{ old('name')  }}">
                            @error('name')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Ghi chú</label>
                            <input class="form-control" id="form1Amount" name="note" type="text"
                                   value="{{ old('note')  }}">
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
