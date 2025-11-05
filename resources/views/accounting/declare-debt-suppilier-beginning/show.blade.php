@extends('layouts.app')

@section('css')
<style>
  .part-header {
    border-bottom: 1px solid #ccc;
  }

  .part-header .part-name {
    font-size: 1.2em;
    font-weight: bold;
  }
</style>
@endsection

@section('title')
 CHI TIẾT KHAI BÁO CÔNG NỢ ĐẦU KỲ NHÀ CUNG CẤP
@endsection


@section('content')
<div ng-controller="Dept" ng-cloak class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-block p-0">
        <div class="part-body">
          <div class="row d-flex align-items-center p-3 flex-wrap">
            <div class="col-md-6 d-flex">
              <div>
                    <b>Nhà cung cấp </b><span class="text-danger">(*)</span><span class="right"></span> : <% object.customer.code %> - <% object.customer.fullname%>
              </div>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-block p-0">
        <div>
          <div class="row">
            <div class="col-md-12">
            <table class="table table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>STT</th>
                                    <th>Số hợp đồng mua</th>
                                    <th style="width: 200px">Tài khoản</th>
                                    <th>Loại tiền <span class="text-danger">(*)</span></th>
                                    <th>Tỷ giá</th>
                                    <th style="width: 250px">Công nợ</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>1</td>
                                    <td><span ng-bind-html="trustAsHtml(object.deptable_link)"></span></td>
                                    <td>
                                        <% object.account.identify_number %> - <% object.account.name %>
                                    </td>
                                    <td>
                                        <% object.currency.name %>
                                    </td>
                                    <td>
                                        <% object.exchange_rate %>
                                    </td>
                                    <td>
                                        <div class="input-group mb-0">
                                            <div class="btn-group" role="group" style="margin-top: 1px">
                                                <button id="btnGroupDrop1" type="button"
                                                        class="btn btn-secondary dropdown-toggle" data-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="false" disabled>
                                                    <% object.type_dept == 1 ? 'Dư nợ' : 'Dư có' %>
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="btnGroupDrop1">
                                                    <a class="dropdown-item" href="#" ng-click="object.type_dept = 1">Dư
                                                        nợ</a>
                                                    <a class="dropdown-item" href="#" ng-click="object.type_dept = 2">Dư
                                                        có</a>
                                                </div>
                                            </div>
                                            <input class="form-control" type="text" style="width: 250px"
                                                   ng-model="object.dept_value" disabled>
                                        </div>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@section('script')
<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<script>
   app.controller('Dept', function ($scope, $http, $sce) {
        $scope.object = @json($object);

        $scope.trustAsHtml = function (html) {
            return $sce.trustAsHtml(html);
        }
    })
</script>
@endsection
