<link href="{{ asset('lib/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css"/>
<style>
    .ui-datepicker {
        z-index: 10000 !important;
    }
</style>
<div class="modal fade" id="addNewServiceProduct" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-full">
        <div class="modal-content modal-content-full">
            <div class="modal-header">
                <h4 id="myModalLabel" class="semi-bold">Thêm nhanh hàng hóa</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body" style="max-height: 85vh; overflow: auto">
                <div class="row">
                    <div class="col-md-9">
                        <div class="card">
                            <div class="card-header">
                                <h4>Thông tin hàng hóa</h4>
                            </div>
                            <div class="card-block">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Model <span class="text-danger">(*)</span></label>
                                            <div class="input-group mb-0">
                                                <select ng-model="product.model_id" class="select2-model-in-modal form-control" name="model_id">
                                                    <option value="">Chọn model</option>
                                                </select>
                                                <span class="input-group-btn">
                                                    <button class="btn btn-white" type="button" data-toggle="modal"
                                                            data-target="#createModel">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </span>
                                            </div>
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.model_id">
                                                <strong><% errors.model_id[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Tên hàng hóa <span class="text-danger">(*)</span></label>
                                            <span class="help">VD: "Súng phun sơn"</span>
                                            <input class="form-control" ng-class="{'is-invalid': errors && errors.name}"
                                                type="text" ng-model="product.name">
                                            <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.name">
                                                <strong><% errors.name[0] %></strong>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Ghi chú</label>
                                    <textarea class="form-control" rows="3" ng-class="{'is-invalid': errors && errors.note}" ng-model="product.note"></textarea>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.note">
                                        <strong><% errors.note[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card">
                            <div class="card-header">
                                <h4>Nguồn gốc</h4>
                            </div>
                            <div class="card-block">
                                <div class="form-group">
                                    <label class="form-label">Thương hiệu <span class="text-danger">(*)</span></label>
                                    <div class="input-group mb-0">
                                        <select ng-model="product.brand_id" name="brand_id"
                                            class="select2-in-modal form-control" ng-class="{'is-invalid': errors && errors.brand_id}">
                                            <option value="">Chọn thương hiệu</option>
                                            @foreach (App\Model\Product\Brand::getForSelect() as $brand)
                                                <option value="{{$brand->id}}" ng-selected="product.brand_id == {{$brand->id}}">{{$brand->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.brand_id">
                                        <strong><% errors.brand_id[0] %></strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Xuất xứ <span class="text-danger">(*)</span></label>
                                    <div class="input-group mb-0">
                                        <select ng-model="product.origin_id" name="origin_id"
                                                class="select2-in-modal form-control" ng-class="{'is-invalid': errors && errors.origin_id}">
                                            <option value="">Chọn xuất xứ</option>
                                            @foreach (App\Model\Product\Origin::getForSelect() as $origin)
                                                <option value="{{$origin->id}}" ng-selected="product.origin_id == {{$origin->id}}">{{$origin->name}}</option>
                                            @endforeach
                                        </select>
                                        <!-- <span class="input-group-btn">
                                            <button class="btn btn-white" type="button" data-toggle="modal"
                                                    data-target="#createOrigin">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </span> -->
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.origin_id">
                                        <strong><% errors.origin_id[0] %></strong>
                                    </span>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Hãng sản xuất <span class="text-danger">(*)</span></label>
                                    <div class="input-group mb-0">
                                        <select ng-model="product.manufacture_id" name="manufacture_id" ng-change="changeManufacture(product)"
                                                class="select2-in-modal form-control" ng-class="{'is-invalid': errors && errors.manufacture_id}">
                                            <option value="">Chọn hãng sản xuất</option>
                                            @foreach (App\Model\Product\Manufacture::getForSelect() as $manufacture)
                                                <option value="{{$manufacture->id}}" ng-selected="product.manufacture_id == {{$manufacture->id}}">{{$manufacture->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <span class="invalid-feedback d-block" role="alert" ng-if="errors && errors.manufacture_id">
                                        <strong><% errors.manufacture_id[0] %></strong>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="text-right">
                    <button type="button" class="btn btn-success btn-cons" ng-click="submit()" ng-disabled="loadingTmpProduct">
                        <i ng-if="!loadingTmpProduct" class="fa fa-save"></i>
                        <i ng-if="loadingTmpProduct" class="fa fa-spin fa-spinner"></i>
                        Lưu
                    </button>
                    <button type="button" data-dismiss="modal" class="btn btn-danger btn-cons">
                        <i class="fa fa-remove"></i> Hủy
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@include('partials.sale.barcodes.createBarcode')
<script src="{{ asset('lib/dropzone/dropzone.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
<script>
    Dropzone.autoDiscover = false;
    var table;
</script>
