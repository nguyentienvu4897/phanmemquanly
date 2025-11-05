@extends('layouts.app')
@section('title')
    Chi tiết hàng hóa tạm
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('showMyTmpProduct') }}
@endsection
@section('css')
    <link href="{{ asset('lib/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css"/>
@endsection

@section('action')
@endsection

@section('content')
    <div ng-cloak>
        <div ng-controller="TmpProductShow">
        <div class="row">
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header">
                            <h4>Thông tin hàng hóa</h4>
                        </div>
                        <div class="card-block">
                            <div class="form-group">
                                <label class="form-label">Tên hàng hóa <span class="text-danger">(*)</span></label>
                                <span class="help">VD: "Súng phun sơn"</span>
                                <input class="form-control"
                                    type="text" ng-model="product.name">
                            </div>
                            <div class="row form-row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <div class="form-radio mt-2">
                                            <div class="radio radio-inline radio-inverse">
                                                <label>
                                                    <input type="radio" ng-model="product.product_type" value="product" >
                                                    <i class="helper"></i>Thiết bị
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-inverse">
                                                <label>
                                                    <input type="radio" ng-model="product.product_type" value="accessories">
                                                    <i class="helper"></i>Phụ kiện
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-inverse">
                                                <label>
                                                    <input type="radio" ng-model="product.product_type" value="supplies">
                                                    <i class="helper"></i>Vật tư
                                                </label>
                                            </div>
                                            <div class="radio radio-inline radio-inverse">
                                                <label>
                                                    <input type="radio" ng-model="product.product_type" value="tool">
                                                    <i class="helper"></i>Dụng cụ
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Model <span class="text-danger">(*)</span></label>
                                        <span class="help">VD: "W400142G"</span>
                                        <input class="form-control" ng-model="product.model" type="text">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Mã hàng hóa</label>
                                        <input class="form-control" ng-model="product.code" type="text">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Code đặt hàng</label>
                                        <input class="form-control"
                                            ng-model="product.barcode" type="text">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label class="form-label">Đơn vị <span class="text-danger">(*)</span></label>
                                        <select ng-model="product.unit_id"
                                                class="select2 form-control">
                                            <option value="">Chọn đơn vị</option>
                                            @foreach ($units as $unit)
                                                <option value="{{$unit->id}}" ng-selected="product.unit_id == {{$unit->id}}">{{$unit->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Bảo hành</label>
                                    <div class="row">
                                        <div class="col-sm-6 p-r-5">
                                            <input class="form-control" ng-model="product.guarantee" type="number">
                                        </div>
                                        <div class="col-sm-6 p-l-5">
                                            <select ng-model="product.guarantee_type" class="select2 form-control">
                                                <option></option>
                                                <option value="ngay" ng-selected="product.guarantee_type == 'ngay'">Ngày</option>
                                                <option value="thang" ng-selected="product.guarantee_type == 'thang'">Tháng</option>
                                                <option value="nam" ng-selected="product.guarantee_type == 'nam'">Năm</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Định mức công lắp đặt</label>
                                    <input class="form-control"
                                        ng-model="product.norm" type="number" step="0.001">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Thông số cơ bản <span class="text-danger">(*)</span></h4>
                            <div class="tools">
                                <a href="javascript:;" class="collapse"></a>
                            </div>
                        </div>
                        <div class="card-block">
                            {{-- Thông số Bắt buộc (thuộc tính sản phẩm) --}}
                            <div class="form-group">
                                <label class="form-label">Nhóm hàng hóa <span class="text-danger">(*)</span></label>
                                <select ng-model="product.group_id" ng-change="changeGroup()"
                                        class="select2 select2remote form-control">
                                    <option value="">Chọn nhóm hàng hóa</option>
                                    @foreach ($groups as $group)
                                        <option value="{{$group->id}}" ng-selected="product.group_id == {{$group->id}}">{{$group->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <label class="form-label" ng-if="product.attribute.length > 0">Thông số cơ bản (Bắt buộc)<span
                                    class="text-danger">(*)</span></label>
                            <table class="table no-more-tables" ng-if="product.attribute.length > 0">
                                <thead>
                                <tr>
                                    <th>Tên</th>
                                    <th>Giá trị</th>
                                    <th>Đơn vị</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="attr in product.attribute track by $index">
                                    <td>
                                        <% attr.name %>
                                    </td>
                                    <td>
                                        <% attr.value %>
                                    </td>
                                    <td>
                                        <% getUnittech(attr.unittech_id) %>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Đặc điểm</h4>
                        </div>
                        <div class="card-block">
                            <div class="form-group">
                                <textarea id="thongsokythuat" class="text-editor form-control" rows="10"
                                    ng-model="product.product_attributes">
                                </textarea>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            <h4>Giá hàng hóa</h4>
                            <div class="tools">
                                <a href="javascript:;" class="collapse"></a>
                            </div>
                        </div>
                        <div class="card-block">
                            <div class="form-group">
                                <label class="form-label">Giá vốn <span class="text-danger">(*)</span></label>
                                <input class="form-control currency-model" data-model="cost_price" ng-model="product.giavon"
                                       pattern="[0-9]+([\.,][0-9]+)*"
                                       type="text">
                            </div>
                            <table class="table no-more-tables">
                                <thead>
                                <tr>
                                    <th>Loại giá</th>
                                    <th>Hệ số</th>
                                    <th>Giá công thức</th>
                                    <th>Giá bán</th>
                                    <th>Định mức đàm phán giá (%)</th>
                                    <th>Ngày hiệu lực   <i class="more-help fa fa-info tip" data-toggle="tooltip" title="" data-original-title="Ngày đơn giá được áp dụng khi lên báo giá, hợp đồng"></i></th>
                                </tr>
                                </thead>
                                <tbody ng-repeat="product_price in product.product_prices track by $index" ng-init="type=$index">
                                <tr ng-repeat="item in product_price track by $index" ng-init="index=$index">
                                    <td><% getNamePrice($parent.$index + 1) %> <span ng-if="$parent.$index == 0 && $index == 0" class="text-danger">(*)</span></td>
                                    <td>
                                        <input class="form-control" pattern="[0-9]+([\.,][0-9]+)*"
                                               ng-model="item.coefficient" type="number" step="0.01"
                                               ng-change="changeHS(item, $parent.$index, $index)">
                                    </td>
                                    <td>
                                        <% item.recipe_price | currency:'':0 %>
                                    </td>
                                    <td>
                                        <div class="input-group mb-0">
                                            <input class="form-control currency-model" pattern="[0-9]+([\.,][0-9]+)*"
                                                   ng-model="item.gia" type="text" format data-model="<% $parent.$index %>.<% $index %>.price">
                                            <span class="input-group-addon" id="basic-addon3">đ</span>
                                        </div>

                                    </td>
                                    <td>
                                        <div class="input-group mb-0">
                                            <input class="form-control" pattern="[0-9]+([\.,][0-9]+)*"
                                                   ng-model="item.sale_max_percent" type="text">
                                            <span class="input-group-addon" id="basic-addon3">%</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group mb-0">
                                            <input class="form-control date-model date" type="text" ng-disabled="item.disable" data-model="<% $parent.$index %>.<% $index %>.launch_date">
                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                        </div>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-header">
                            <h4>Phân loại</h4>
                            <div class="tools">
                                <a href="javascript:;" class="collapse"></a>
                            </div>
                        </div>
                        <div class="card-block">
                            <br>
                            <div class="form-group">
                                <label class="form-label">Thương hiệu <span class="text-danger">(*)</span></label>
                                <select ng-model="product.brand_id"
                                        class="select2 form-control">
                                    <option value="">Chọn thương hiệu</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{$brand->id}}" ng-selected="product.brand_id == {{$brand->id}}">{{$brand->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Hãng sản xuất <span class="text-danger">(*)</span></label>
                                <select ng-model="product.manufacture_id"
                                        class="select2 form-control">
                                    <option value="">Chọn hãng sản xuất</option>
                                    @foreach ($manufactures as $manufacture)
                                        <option value="{{$manufacture->id}}" ng-selected="product.manufacture_id == {{$manufacture->id}}">{{$manufacture->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Xuất xứ <span class="text-danger">(*)</span></label>
                                <select ng-model="product.origin_id"
                                        class="select2 form-control">
                                    <option value="">Chọn xuất xứ</option>
                                    @foreach ($origins as $origin)
                                        <option value="{{$origin->id}}" ng-selected="product.origin_id == {{$origin->id}}">{{$origin->name}}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h4>Ảnh hàng hóa</h4>
                        </div>
                        <div class="card-block">
                            <ul class="nav nav-tabs md-tabs" role="tablist">
                                <li class="nav-item w-50 text-center">
                                    <a class="nav-link active" data-toggle="tab" href="#tab1AnhDaiDien" role="tab">Ảnh
                                        đại diện</a>
                                    <div class="slide w-50"></div>
                                </li>
                                <li class="nav-item w-50 text-center">
                                    <a class="nav-link" data-toggle="tab" href="#tab1AnhMoTa" role="tab">Ảnh mô tả</a>
                                    <div class="slide w-50"></div>
                                </li>
                            </ul>
                            <div class="tab-content tab-custom">
                                <div class="tab-pane p-0 active" id="tab1AnhDaiDien">
                                    <div class="product-avatar">
                                        <img ng-if="product.avatar" ng-src="<% product.avatar %>" class="mt-2 w-100">
                                        <div ng-if="!product.avatar">Chưa có hình ảnh</div>
                                    </div>
                                </div>
                                <div class="tab-pane p-0" id="tab1AnhMoTa">
                                    <div class="mt-2 product-galleries d-flex flex-wrap justify-content-center" ng-if="product.galleries && product.galleries.length"
                                        ui-sortable ng-model="product.galleries">
                                        <div class="position-relative m-1 product-gallery" ng-repeat="img in product.galleries">
                                            <img ng-src="<% img %>" width="100" height="100">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h4>Video</h4>
                        </div>
                        <div class="card-block">
                            <table class="table no-more-tables">
                                <thead>
                                <tr>
                                    <th>Tên</th>
                                    <th>URL</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr ng-repeat="video in product.videos">
                                    <td>
                                        <% video.name %>
                                    </td>
                                    <td>
                                        <% video.url %>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="text-right">
                <a href="{{ route('myTmpProductIndex') }}" class="btn btn-danger btn-cons">
                    Quay lại
                </a>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/dropzone/dropzone.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script>
        app.controller('TmpProductShow', function ($scope, $http) {
            $scope.product = @json($product);
            $scope.product.product_prices = [
                [],
                [],
                [],
                []
            ];
            $scope.product.galleries = @json($productGalleries) || [];
            $scope.product.videos = @json($productVideos) || [];
            $scope.product.cost_price = Number($scope.product.cost_price);
            $scope.product.giavon = $scope.product.cost_price;
            if ($scope.product.norm) $scope.product.norm = Number($scope.product.norm);
            $scope.product.guarantee = Number($scope.product.guarantee);
            $scope.attributes = [];
            $scope.unittechs = [];

            $scope.tmp = <?php echo json_encode($productPrice); ?>;
            $scope.productAttribute = <?php echo json_encode($productAttribute); ?>;

            for(var i = 0; i < $scope.product.product_prices.length; i ++) {
                var type = i + 1;
                var tmp = [];
                for(let j = 0; j < $scope.tmp.length; j ++) {
                    if ($scope.tmp[j].price_type == type) {
                        var price = $scope.tmp[j];
                        var val = {};
                        val.id = price.id;
                        val.coefficient = Number(price.coefficient);
                        val.recipe_price = Number(price.recipe_price);
                        val.price_type = $scope.tmp[j].price_type;
                        val.price = Number(price.price);
                        val.launch_date = price.launch_date;
                        val.sale_max_percent = Number(price.sale_max_percent);
                        val.gia = val.price;
                        val.created_by = price.created_by;
                        tmp.push(val);
                    }
                }

                if(tmp.length > 0) {
                    $scope.product.product_prices[i] = tmp;
                } else {
                    $scope.product.product_prices[i] = [{price_type: type, id: null, created_by: null}]
                }

            }

            $scope.getNamePrice = getNamePrice;

            $scope.changeGroup = function(init = false) {
                if($scope.product.group_id != "") {
                    $http({
                        method: 'GET',
                        datatype:"json",
                        header: {
                            "contentType": 'application/json'
                        },
                        url: `/admin/attributes/byGroup/${$scope.product.group_id}`,
                    }).success(function(data) {
                        let tmps = data.attributes;
                        $scope.unittechs = data.unittechs;
                        $scope.product.attribute = tmps;

                        if (init) {
                            for(let i = 0; i < $scope.product.attribute.length; i ++) {
                                for(let j = 0; j < $scope.productAttribute.length; j ++) {
                                    if($scope.product.attribute[i].id == $scope.productAttribute[j].attribute_id) {
                                        $scope.product.attribute[i]['value'] = $scope.productAttribute[j].value;
                                        $scope.product.attribute[i]['unittech_id'] = $scope.productAttribute[j].unittech_id;
                                        $scope.product.attribute[i].require = true;
                                    }
                                }
                            }
                        } else {
                            $scope.product.attribute.forEach(function(attr) {attr.require = true});
                        }
                    }).error(function(data, status, headers, config) {
                        alert( "failure");
                    });
                }
            };
            $scope.changeGroup(true);

            // lấy giá trị attribute
            $scope.parseNumber = function(input) {
                if (!input) return 0;
                input = input.toString();
                return parseFloat(input.replace(/[\D\s\._\-]+/g, ""));
            };

            $scope.parseNumberString = parseNumberString;

            var product_galleries = @json($product->product_galleries) || [];

            $scope.product.galleries = product_galleries.map(function (val) {
                return val.url
            });

            $scope.getUnittech = function(id) {
                if (!id) return '';
                var unittech = $scope.unittechs.find(function(val) {return val.id == id});
                if (unittech) return unittech.name;
                return '';
            }
        })
    </script>

    <script src="{{ asset('pages/wysiwyg-editor/js/tinymce.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('input, select, textarea').prop('disabled', true);
        });
    </script>
@endsection
