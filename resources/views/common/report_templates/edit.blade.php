@extends('layouts.app')

@section('css')
    <link href="{{ asset('css/theme/select2.min.css') }}" rel="stylesheet" type="text/css" media="screen" />
    <link href="{{ asset('css/theme/bootstrap-multiselect.css') }}" rel="stylesheet" type="text/css" media="screen" />
    <link href="{{ asset('css/theme/multi-select.css') }}" rel="stylesheet" type="text/css" media="screen" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/theme/style.css') }}">
    <link href="{{ asset('css/pdf.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('title')
    Cập nhật mẫu in
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('editTemplate') }}
@endsection
@section('content')
<div ng-controller="TemplateEdit">
    <div class="card">
        <div class="card-block">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Mã</label>
                        <span class="text-danger">(*)</span>
                        <span class="help">VD: "BAOGIA"</span>
                        <input class="form-control" type="text" ng-model="template.code" ng-class="{'is-invalid': errors && errors.code}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.code">
                            <strong><% errors.code[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">Tên mẫu in</label>
                        <span class="text-danger">(*)</span>
                        <span class="help">VD: "Báo giá"</span>
                        <input class="form-control" type="text" ng-model="template.name" ng-class="{'is-invalid': errors && errors.name}">
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                            <strong><% errors.name[0] %></strong>
                        </span>
                    </div>
                </div>
            </div>
            <hr>
            <label class="form-label">Chi tiết mẫu in</label> <span class="text-danger">(*)</span>
            <div class="row">
                <div class="col-lg-6">
                    <div class="form-group mb-0">
                        <textarea class="form-control" id="template" rows="10" ng-model="template.template" ck-editor-print ></textarea>
                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.template">
                            <strong><% errors.template[0] %></strong>
                        </span>
                    </div>
                </div>
                <div class="col-lg-6 py-2 border">
                    <div class="w-100 overflow-auto" id="preview" ng-bind-html="preview()">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <hr>
    <div class="text-right">
        <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loading">
            <i ng-if="!loading" class="fa fa-save"></i>
            <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
            Lưu
        </button>
        <a href="{{ route('templateIndex') }}" class="btn btn-danger btn-cons">
            <i class="fa fa-remove"></i> Hủy
        </a>
    </div>
</div>

@endsection
@section('script')
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script>
    app.controller('TemplateEdit', function ($scope, $http, $sce) {

        $scope.template = @json($template);
        console.log( $scope.template.example);
        $scope.template._token = CSRF_TOKEN;
        var preview = document.getElementById('preview');
        console.log( $scope.template.example);
        $scope.template.example = $scope.template.example.trim();


        var example =  $scope.template.example ? JSON.parse($scope.template.example) : {};
        $scope.submit = function() {
            var url = "/admin/report_templates/" + $scope.template.id;
			$scope.loading = true;
			$.ajax({
                url: url,
                type: 'PUT',
                data: $scope.template,
                success: function(response) {
                    if (response.success) {
                        window.location.href = "{{ route('templateIndex') }}"
                        toastr.success(response.message);
                    } else {
                        $scope.errors = response.errors;
                        toastr.warning(response.message);
                    }
                },
                error: function(error) {
                    toastr.error("Đã có lỗi xảy ra!");
                },
                complete: function() {
                    $scope.loading = false;
                    $scope.$apply();
                }
            });
        }

        $scope.trustAsHtml = function(html) {
            return $sce.trustAsHtml(html);
        }

        $scope.preview = function() {
            var result = $scope.template.template;
            for (var k in example) {
                if (example.hasOwnProperty(k)) {
                    var regex = new RegExp("\\\{\\\{" + k + "\\\}\\\}", "g");
                    result = result.replace(regex, example[k] || '');
                }
            }
            return $scope.trustAsHtml(result);
        }

        // $scope.recalculateSize = function() {
        //     var editor = CKEDITOR.instances.template;
        //     if (editor.commands.maximize && editor.commands.maximize.state != 1) {
        //         var height = preview.offsetHeight < 350 ? 350 : preview.offsetHeight;
        //         if (editor && preview) editor.resize(null, height + 16);
        //     }
        // }

        // CKEDITOR.on('instanceLoaded', function (e) {
        //     $scope.recalculateSize();
        //     CKEDITOR.instances.template.on('maximize', function (e) {
        //         $scope.recalculateSize();
        //     });
        // });
    })
</script>
@endsection
