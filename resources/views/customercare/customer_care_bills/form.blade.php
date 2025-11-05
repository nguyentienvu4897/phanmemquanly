<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h4>Thông tin</h4>
            </div>
            <div class="card-block">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Khách hàng <span class="text-danger">(*)</span></label>
                            <div class="input-group mb-0">
                                <input type="text" class="form-control" placeholder="Khách hàng..."
                                       value="<% form.customer.code %> - <% form.customer.fullname %>" disabled>
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" ng-click="addCustomers()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                            <span class="invalid-feedback d-block" role="alert"
                                  ng-if="errors && errors['customer_id']">
                                    <strong><% errors['customer_id'][0] %></strong>
                                </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Loại chăm sóc</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <select name="type" class="select2 form-control" ng-model="form.customer_care_type"
                                        ng-change="changeCustomerCareType(form.customer_care_type)"
                                >
                                    <option value="">Chọn loại chăm sóc</option>
                                    @foreach(\App\Model\Customers\CustomerCareQuestion::TYPES as $t)
                                        <option value="{{ $t['id'] }}"
                                                ng-selected="form.customer_care_type == {{ $t['id'] }}">{{ $t['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['customer_care_type']">
                                <strong><% errors['customer_care_type'][0] %></strong>
                                </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Bộ câu hỏi</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <select name="type" class="select2 form-control" ng-model="form.customer_care_question_id"
                                        ng-change="changeCustomerCareQuestion(form.customer_care_question_id)"
                                >
                                    <option ng-repeat="customerCareQuestion in customerCareQuestions" ng-value="customerCareQuestion.id"
                                            ng-selected="form.customer_care_question_id == customerCareQuestion.id">
                                        <% customerCareQuestion.name %>
                                    </option>
                                </select>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['customer_care_question_id']">
                                <strong><% errors['customer_care_question_id'][0] %></strong>
                                </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Phản hồi khách hàng</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <select name="type" class="select2 form-control" ng-model="form.customer_feedback"
                                >
                                    @foreach(\App\Model\Customers\CustomerCareBill::FEEDBACKS as $fb)
                                        <option value="{{ $fb['id'] }}"
                                                ng-selected="form.customer_feedback == {{ $fb['id'] }}">{{ $fb['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['customer_feedback']">
                                <strong><% errors['customer_feedback'][0] %></strong>
                                </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Khách hàng đánh giá</label>
                            <span class="text-danger">(*)</span>
                            <div class="input-group mb-0">
                                <input class="form-control" type="number" ng-model="form.customer_rate">
                            </div>
                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['customer_rate']">
                                <strong><% errors['customer_rate'][0] %></strong>
                                </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Ý kiến Khách hàng</label>
                        <textarea class="form-control" rows="2" ng-model="form.customer_idea"></textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Nội dung chăm sóc</label>
                        <table class="table no-more-tables">
                            <thead>
                            <tr>
                                <th>STT</th>
                                <th>Câu hỏi</th>
                                <th>KH trả lời</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr ng-repeat="question in form.questions track by $index">
                                <td><% $index + 1 %></td>
                                <td><% question.content %></td>
                                <td>
                                    <div ng-repeat="detail in question.details ">
                                        <div class="form-group" ng-if="detail.type_answer == 1">
                                            <div class="form-radio mt-2">
                                                <div class="radio radio-inline radio-inverse">
                                                    <label>
                                                        <input type="radio" ng-model="detail.answer" value="1">
                                                        <i class="helper"></i>Có
                                                    </label>
                                                </div>
                                                <div class="radio radio-inline radio-inverse">
                                                    <label>
                                                        <input type="radio" ng-model="detail.answer" value="2">
                                                        <i class="helper"></i>Không
                                                    </label>
                                                </div>
                                            </div>

                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['questions.' + $parent.$index + '.details.' + $index +'.answer']">
                                                <strong><% errors['questions.' + $parent.$index + '.details.' + $index +'.answer'][0] %></strong>
                                            </span>
                                        </div>

                                        <div class="form-group" ng-if="detail.type_answer == 2">
                                            <input class="form-control" type="number" ng-model="detail.answer" >
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['questions.' + $parent.$index + '.details.' + $index +'.answer']">
                                                <strong><% errors['questions.' + $parent.$index + '.details.' + $index +'.answer'][0] %></strong>
                                            </span>
                                        </div>

                                        <div class="form-group" ng-if="detail.type_answer == 3">
                                            <input class="form-control" type="text" ng-model="detail.answer" >
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['questions.' + $parent.$index + '.details.' + $index +'.answer']">
                                                <strong><% errors['questions.' + $parent.$index + '.details.' + $index +'.answer'][0] %></strong>
                                            </span>
                                        </div>

                                    </div>

{{--                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['questions.' + $index + '.answer'] && question.type_answer == 1">--}}
{{--                                            <strong><% errors['questions.' + $index + '.answer'][0] %></strong>--}}
{{--                                    </span>--}}

{{--                                    <div class="input-group mb-0" ng-if="question.type_answer_2 == 1">--}}
{{--                                        <input class="form-control" type="number" ng-model="question.answer">--}}
{{--                                    </div>--}}
{{--                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['questions.' + $index + '.answer'] && question.type_answer == 2">--}}
{{--                                            <strong><% errors['questions.' + $index + '.answer'][0] %></strong>--}}
{{--                                    </span>--}}

{{--                                    <div class="input-group mb-0" ng-if="question.type_answer_3 == 1">--}}
{{--                                        <input class="form-control" type="text" ng-model="question.answer">--}}
{{--                                    </div>--}}
{{--                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors['questions.' + $index + '.answer']  && question.type_answer == 3 ">--}}
{{--                                            <strong><% errors['questions.' + $index + '.answer'][0] %></strong>--}}
{{--                                    </span>--}}
                                </td>

                            </tr>

                            </tbody>
                        </table>
                    </div>



                </div>
            </div>
        </div>
    </div>
    <div class="col-md-12">
        <div class="text-right">
            <button type="button" class="btn btn-primary btn-cons" ng-click="submit()" ng-disabled="loading">
                <i ng-if="!loading" class="fa fa-save"></i>
                <i ng-if="loading" class="fa fa-spin fa-spinner"></i>
                Lưu
            </button>
            <a href="{{ route('warrantyRequest.index') }}" class="btn btn-danger btn-cons">
                <i class="fa fa-remove"></i> Hủy
            </a>
        </div>
    </div>
</div>
<div ng-if="loadingAll" ng-cloak>
    @include('partials.loading')
</div>
@include('partials.modals.searchCustomer')
@include('partials.modals.searchProductWarranty')
