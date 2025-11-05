@extends('layouts.app')

@section('css')
    <link href="{{ asset('css/theme/select2.min.css') }}" rel="stylesheet" type="text/css" media="screen" />
    <link href="{{ asset('css/theme/bootstrap-multiselect.css') }}" rel="stylesheet" type="text/css" media="screen" />
    <link href="{{ asset('css/theme/multi-select.css') }}" rel="stylesheet" type="text/css" media="screen" />
    <link rel="stylesheet" type="text/css" href="{{ asset('css/theme/style.css') }}">
    <link href="{{ asset('css/pdf.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('title')
    Thêm mẫu in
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

    @include('common.print_templates.PrintTemplate')
    <script>
        app.controller('Template', function ($scope, $http, $sce) {
            $scope.loading = {};
            $scope.form = new PrintTemplate({}, {scope: $scope});
            @include('common.print_templates.formJs')
            // $scope.form.template = {};

            // $scope.form.template._token = CSRF_TOKEN;
            var preview = document.getElementById('preview');
            // $scope.form.template.example = $scope.form.template.example.trim();

            // var example =  $scope.form.template.example ? JSON.parse($scope.form.template.example) : {};

            $scope.submit = function() {
                $scope.loading.submit = true;
                let data = $scope.form.submit_data;
                $.ajax({
                    type: 'POST',
                    url: "{{ route('printTemplate.store') }}",
                    headers: {
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    data: data,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('printTemplate.index') }}"

                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;

                        }
                    },
                    error: function() {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;

                    },
                    complete: function() {
                        $scope.$applyAsync();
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
