@php
    $form = $object_name ?? 'form';
@endphp
<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table table-bordered no-more-tables table-head-border">
                <thead>
                <tr>
                    <th style="width: 60px">STT</th>
                    <th style="width: 25%">Nhóm</th>
                    <th style="width: 20%">Thành tiền</th>
                    <th style="width: 20%">Thuế VAT</th>
                    <th>Thành tiền sau thuế</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td class="text-center">I</td>
                    <td><strong>Hàng hóa</strong></td>
                    <td class="text-right"><% {{ $form }}.total_product_cost | number %></td>
                    <td class="text-right"><% {{ $form }}.total_product_vat | number %></td>
                    <td class="text-right"><% {{ $form }}.total_product_after_vat | number %></td>
                </tr>
                <tr>
                    <td class="text-center">II</td>
                    <td><strong>Dịch vụ đi kèm</strong></td>
                    <td class="text-right"><% {{ $form }}.total_revenue_cost | number %></td>
                    <td class="text-right"><% {{ $form }}.total_revenue_vat | number %></td>
                    <td class="text-right"><% {{ $form }}.total_revenue_after_vat | number %></td>
                </tr>
                <tr ng-if="form.quotation_type != 3">
                    <td class="text-center">III</td>
                    <td><strong>Chi phí</strong></td>
                    <td class="text-right"><% {{ $form }}.total_other_cost | number %></td>
                    <td class="text-right"><% {{ $form }}.total_other_vat | number %></td>
                    <td class="text-right"><% {{ $form }}.total_other_after_vat | number %></td>
                </tr>

                <tr class="align-middle" ng-if="!{{ $form }}.isShow">
                    <td class="text-center align-middle" ng-if="form.quotation_type == 3">III</td>
                    <td class="text-center align-middle" ng-if="form.quotation_type != 3">IV</td>
                    <td class="align-middle"><strong>Vận chuyển</strong></td>
                    <td class="text-right ">
                        <div class="input-group mb-0">
                            <input type="text" class="form-control text-right"
                                   ng-model="form.delivery_cost" ng-class="{'is-invalid': hasErr && errors['delivery_cost']}" ng-change="changeDeliveryCost()">
                            <span class="input-group-addon tip"
                                  data-toggle="tooltip" title=""
                                  data-original-title="Dự tính chi phí vận chuyển"
                                  ng-click="showModalCalculateDeliveryCost()">
                                <i class="fa fa-calculator"></i>
                            </span>
                        </div>
                        <span class="invalid-feedback d-block" role="alert"
                              ng-if="hasErr && errors['delivery_cost']">
                            <strong><% errors['delivery_cost'][0] %></strong>
                        </span>
                    </td>
                    <td class="text-right">
                        <input-group-percent percent="{{ $form }}.delivery_vat_percent"
                                             value="{{ $form }}._delivery_cost"
                                             disabled="{{ $form }}.mode == 'show'"
                                             amount="{{ $form }}.delivery_vat"></input-group-percent>
                        <span class="invalid-feedback d-block" role="alert">
                            <strong><% errors['delivery_vat_percent'][0] %></strong>
                        </span>
                    </td>
                    <td class="text-right align-middle"><% {{ $form }}.delivery_after_vat | number %></td>
                </tr>
                <tr ng-if="{{ $form }}.isShow">
                    <td class="text-center" ng-if="form.quotation_type == 3">III</td>
                    <td class="text-center" ng-if="form.quotation_type != 3">IV</td>
                    <td><strong>Vận chuyển</strong></td>
                    <td class="text-right"><% {{ $form }}.delivery_cost | my_number %></td>
                    <td class="text-right"><% {{ $form }}.delivery_vat | number %></td>
                    <td class="text-right"><% {{ $form }}.delivery_after_vat | number %></td>
                </tr>

                <tr class="text-bold">
                    <td colspan="2" class="text-center"><b>Tổng cộng</b></td>
                    <td class="text-right"><% {{ $form }}.total_cost | number %></td>
                    <td class="text-right"><% {{ $form }}.total_vat | number %></td>
                    <td class="text-right"><% {{ $form }}.total_after_vat | number %></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
