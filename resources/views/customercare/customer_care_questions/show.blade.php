@extends('layouts.app')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <link rel="stylesheet" type="text/css"
          href="{{ asset('lib/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css') }}">

@endsection

@section('title')
    Chi tiết bộ câu hỏi CSKH
@endsection

@section('content')

    <div ng-controller="CustomerCareQuestion">
        <style>
            .employee-area {
                border: 1px dashed green !important;
                border-radius: 4px;
            }

            .employee-item {
                background-color: #2ecc71 !important;
                color: white;
                border-radius: 4px;
            }
        </style>
        <div class="row">

            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h4>Thông tin</h4>
                    </div>
                    <div class="card-block">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">Tên bộ câu hỏi</label>
                                        <span class="text-danger">(*)</span>
                                        <div class="input-group mb-0">
                                            <input class="form-control" ng-model="form.name" type="text" disabled>
                                        </div>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['name']">
                                <strong><% errors['name'][0] %></strong>
                                </span>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">Loại chăm sóc</label>
                                        <span class="text-danger">(*)</span>
                                        <div class="input-group mb-0">
                                            <select name="type" class="select2 form-control" ng-model="form.type"
                                                    disabled>
                                                <option value="">Chọn loại chăm sóc</option>
                                                @foreach(\App\Model\Customers\CustomerCareQuestion::TYPES as $t)
                                                    <option value="{{ $t['id'] }}"
                                                            ng-selected="form.type == {{ $t['id'] }}">{{ $t['name'] }}</option>
                                                @endforeach
                                            </select>


                                        </div>
                                        <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['type']">
                                <strong><% errors['type'][0] %></strong>
                                </span>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">Ghi chú</label>
                                        <div class="input-group mb-0">
                                            <textarea class="form-control" rows="2" ng-model="form.note" disabled></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label class="form-label">Nôi dung chi tiết</label>
                                        <span class="text-danger">(*)</span>
                                        <div></div>
                                        <div ng-repeat="question in form.questions track by $index">
                                            <div class="mb-2 d-flex align-items-center">
                                                <u>Câu hỏi <% $index + 1 %></u>
                                            </div>
                                            <div class="form-group custom-group mb-4">
                                                <label class="form-label required-label">Nội dung</label>
                                                <input class="form-control " type="text" ng-model="question.content" disabled>

                                                <span class="invalid-feedback d-block" role="alert">
                                        <strong>
                                            <% errors['questions.' + $index + '.content' ][0] %>
                                        </strong>
                                     </span>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <div class="border-checkbox-section">
                                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                                            <input class="border-checkbox" type="checkbox"
                                                                   id="type_1_<% $index %>" ng-model="question.type_answer_1" ng-checked="question.type_answer_1 == 1"
                                                                   ng-disabled="question.type_answer_3 " disabled>
                                                            <label class="border-checkbox-label m-0" for="type_1_<% $index %>">Có/ Không</label>
                                                        </div>

                                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                                            <input class="border-checkbox" type="checkbox"
                                                                   id="type_2_<% $index %>" ng-model="question.type_answer_2" ng-checked="question.type_answer_2 == 1"
                                                                   ng-disabled="question.type_answer_3" disabled>
                                                            <label class="border-checkbox-label m-0" for="type_2_<% $index %>">Chấm điểm</label>

                                                        </div>

                                                        <div class="border-checkbox-group border-checkbox-group-primary">
                                                            <input class="border-checkbox" type="checkbox"
                                                                   id="type_3_<% $index %>" ng-model="question.type_answer_3" ng-checked="question.type_answer_3 == 1"
                                                                   ng-change="changeCheckBoxType3(question)"
                                                                   disabled >
                                                            <label class="border-checkbox-label m-0" for="type_3_<% $index %>">Nhập câu trả lời</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['questions']">
                                <strong><% errors['questions'][0] %></strong>
                                </span>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>



            <div class="col-md-12">
                <div class="text-right">

                    <a href="{{ route('customerCareQuestions.index') }}" class="btn btn-danger btn-cons">
                        <i class="fa fa-remove"></i> Quay lại
                    </a>

                </div>
            </div>
        </div>
        <div ng-if="loadingAll" ng-cloak>
            @include('partials.loading')
        </div>


    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    @include('partials.classes.customercare.CustomerCareQuestion')
    <script>
        app.controller('CustomerCareQuestion', function ($scope, $http, $location, $timeout) {
            $scope.loading = false;
            $scope.form = new CustomerCareQuestion(@json($customerCareQuestion), {mode: 'edit', scope: $scope});
        })
    </script>
@endsection
