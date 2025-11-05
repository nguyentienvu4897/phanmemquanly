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
    <div ng-controller="Template">
        @include('common.print_templates.form')

        <div class="text-right">
            <button type="button" class="btn btn-success btn-cons" ng-click="submit()" >
                {{--                <i ng-if="!loading" class="fa fa-save"></i>--}}
                {{--                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>--}}
                Lưu
            </button>
            <a href="{{ route('templateIndex') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>

@endsection
@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>

    @include('common.print_templates.PrintTemplate')<script>
    app.controller('Template', function ($scope, $http, $sce) {
        $scope.form = new PrintTemplate(@json($template), {scope: $scope});
        console.log($scope.form);
        @include('common.print_templates.formJs')
        var preview = document.getElementById('preview');
        $scope.submit = function() {
            var url = "/admin/print-templates/" + $scope.form.id;
			$scope.loading = true;
			$.ajax({
                url: url,
                type: 'PUT',
                data: $scope.form.submit_data,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        window.location.href = "{{ route('printTemplate.index') }}"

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
            var result = $scope.form.template;
            // for (var k in example) {
            //     if (example.hasOwnProperty(k)) {
            //         var regex = new RegExp("\\\{\\\{" + k + "\\\}\\\}", "g");
            //         result = result.replace(regex, example[k] || '');
            //     }
            // }
            return $scope.trustAsHtml(result);
        }

        $scope.recalculateSize = function() {
            var editor = CKEDITOR.instances.template;
            if (editor.commands.maximize && editor.commands.maximize.state != 1) {
                var height = preview.offsetHeight < 350 ? 350 : preview.offsetHeight;
                if (editor && preview) editor.resize(null, height + 16);
            }
        }

        CKEDITOR.on('instanceLoaded', function (e) {
            $scope.recalculateSize();
            CKEDITOR.instances.template.on('maximize', function (e) {
                $scope.recalculateSize();
            });
        });
    })
</script>
@endsection
