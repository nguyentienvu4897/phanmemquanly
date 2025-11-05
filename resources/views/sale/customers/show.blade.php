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
  {{$customer->fullname}}
@endsection

@section('breadcrumb')
  {{ Breadcrumbs::render('showCustomer') }}
@endsection

@section('content')
<div class="row">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-block p-0">
        <div class="part-header">
          <div class="row d-flex align-items-center p-10">
            <div class="col-md-6 part-name">
              Thông tin cá nhân
            </div>
            <div class="col-md-3">
              @if ($customer->status == 1)
              <span class="label label-success">Hoạt động</span>
              @else
              <span class="label label-danger">Khóa</span>
              @endIf
            </div>
          </div>
        </div>
        <div class="part-body">
          <div class="row d-flex align-items-center p-3 flex-wrap">
            <div class="col-md-4 d-flex">
              <div class="w-50">
                Mã<span class="right">:</span>
              </div>
              <div class="w-50 pl-3">{{ $customer->code }}</div>
            </div>
            <div class="col-md-4 d-flex">
              <div class="w-50">
                Đối tượng<span class="right">:</span>
              </div>
              <div class="w-50 pl-3">{{ $customer->customer_type == 1 ? 'Cá nhân' : 'Tổ chức' }}</div>
            </div>
            <div class="col-md-4 d-flex">
              <div class="w-50">
                Nhóm khách hàng<span class="right">:</span>
              </div>
              <div class="w-50 pl-3">{{ $customer->group->name }}</div>
            </div>
            @if ($customer->customer_type == 1)
            <div class="col-md-4 d-flex">
              <div class="w-50">
                CMT<span class="right">:</span>
              </div>
              <div class="w-50 pl-3">{{ $customer->identity_card_number ? $customer->identity_card_number : '____' }}</div>
            </div>
            <div class="col-md-4 d-flex">
              <div class="w-50">
                Số điện thoại<span class="right">:</span>
              </div>
              <div class="w-50 pl-3">{{ $customer->mobile }}</div>
            </div>
            <div class="col-md-4 d-flex">
              <div class="w-50">
                Email<span class="right">:</span>
              </div>
              <div class="w-50 pl-3">{{ $customer->email ? $customer->email : '____'  }}</div>
            </div>
            @endIf
            @if ($customer->customer_type == 2)
            <div class="col-md-4 d-flex">
              <div class="w-50">
                Mã số thuế<span class="right">:</span>
              </div>
              <div class="w-50 pl-3">{{ $customer->tax_code ? $customer->tax_code : '____' }}</div>
            </div>
            <div class="col-md-4 d-flex">
              <div class="w-50">
                Người đại diện<span class="right">:</span>
              </div>
              <div class="w-50 pl-3">{{ $customer->deputies[0]->name }}</div>
            </div>
            <div class="col-md-4 d-flex">
              <div class="w-50">
                Chức vụ<span class="right">:</span>
              </div>
              <div class="w-50 pl-3">{{ $customer->deputies[0]->role }}</div>
            </div>
            @endIf
            <div class="col-md-4 d-flex">
              <div class="w-50">
                Quốc gia<span class="right">:</span>
              </div>
              <div class="w-50 pl-3">{{ $customer->nation->name }}</div>
            </div>
            <div class="col-md-4 d-flex">
              <div class="w-50">
                Tỉnh<span class="right">:</span>
              </div>
              <div class="w-50 pl-3">{{ $customer->province->name }}</div>
            </div>
            <div class="col-md-4 d-flex">
              <div class="w-50">
                Huyện<span class="right">:</span>
              </div>
              <div class="w-50 pl-3">{{ $customer->district->name }}</div>
            </div>
            <div class="col-md-4 d-flex">
              <div class="w-50">
                Website<span class="right">:</span>
              </div>
              <div class="w-50 pl-3">{{ $customer->website ? $customer->website : '____' }}</div>
            </div>
            <div class="col-md-4 d-flex">
              <div class="w-50">
                Nợ hiện tại<span class="right">:</span>
              </div>
              <div class="w-50 pl-3">____</div>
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
              <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                  <li class="nav-item">
                      <a class="nav-link active" data-toggle="tab" href="#lsgiaodich" role="tab"
                          aria-expanded="true">Hàng hóa</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" data-toggle="tab" href="#tab1GuiGia" role="tab"
                          aria-expanded="false">Chi phí
                          khách hàng</a>
                  </li>
              </ul>
            </div>
          </div>
        </div>
        <div class="part-body">
          <div class="tab-content tab-custom">
            <div class="tab-pane px-10 py-0 active" id="lsgiaodich">
              <table class="table table-bordered table-hover table-head-border">
                <thead>
                  <tr>
                    <th>Số hợp đồng</th>
                    <th>Trạng thái</th>
                    <th>Giá trị</th>
                    <th>Chi nhánh</th>
                    <th>Ngày ghi nhận</th>
                    <th>Cập nhật cuối</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>HD12434</td>
                    <td><span class="text-warning">Đang giao dịch</span></td>
                    <td>1,000,000</td>
                    <td>Chi nhánh mặc định</td>
                    <td>16/02/2020</td>
                    <td>16/02/2020</td>
                  </tr>
                  <tr>
                    <td>HD12434</td>
                    <td><span class="text-warning">Đang giao dịch</span></td>
                    <td>1,000,000</td>
                    <td>Chi nhánh mặc định</td>
                    <td>16/02/2020</td>
                    <td>16/02/2020</td>
                  </tr>
                  <tr>
                    <td>HD12434</td>
                    <td><span class="text-warning">Đang giao dịch</span></td>
                    <td>1,000,000</td>
                    <td>Chi nhánh mặc định</td>
                    <td>16/02/2020</td>
                    <td>16/02/2020</td>
                  </tr>
                  <tr>
                    <td>HD12434</td>
                    <td><span class="text-warning">Đang giao dịch</span></td>
                    <td>1,000,000</td>
                    <td>Chi nhánh mặc định</td>
                    <td>16/02/2020</td>
                    <td>16/02/2020</td>
                  </tr>

                </tbody>
              </table>
            </div>
            <div class="tab-pane px-10 py-0" id="congno">
              <div class="row mb-10">
                <div class="col-md-3">
                  <input type="text" name="daterange" value="01/01/2018 - 01/15/2018" />
                </div>
              </div>
              <table class="table table-bordered table-hover table-head-border">
                <thead>
                  <tr>
                    <th>Số hợp đồng</th>
                    <th>Người tạo</th>
                    <th>Ngày tạo</th>
                    <th>Ngày ghi nhận</th>
                    <th>Ghi chú</th>
                    <th>Giá trị thay đổi</th>
                    <th>Công nợ</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>HD12434</td>
                    <td>Nguyễn Thị B</td>
                    <td>16/02/2020</td>
                    <td>16/02/2020</td>
                    <td>Giao hàng thành công</td>
                    <td>10,000,000</td>
                    <td>11,000,000</td>
                  </tr>
                  <tr>
                    <td>HD12434</td>
                    <td>Nguyễn Thị B</td>
                    <td>16/02/2020</td>
                    <td>16/02/2020</td>
                    <td>Giao hàng thành công</td>
                    <td>10,000,000</td>
                    <td>11,000,000</td>
                  </tr>
                  <tr>
                    <td>HD12434</td>
                    <td>Nguyễn Thị B</td>
                    <td>16/02/2020</td>
                    <td>16/02/2020</td>
                    <td>Giao hàng thành công</td>
                    <td>10,000,000</td>
                    <td>11,000,000</td>
                  </tr>
                  <tr>
                    <td>HD12434</td>
                    <td>Nguyễn Thị B</td>
                    <td>16/02/2020</td>
                    <td>16/02/2020</td>
                    <td>Giao hàng thành công</td>
                    <td>10,000,000</td>
                    <td>11,000,000</td>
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
  $(document).ready(function() {
    $('input[name="daterange"]').daterangepicker();
  })
</script>
@endsection
