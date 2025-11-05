<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center" style="padding: 0; padding-left: 10px">
                <div style="width:180px" class="ml-auto mr-2">
                </div>

                <div id="search-product" class="input-group margin-bottom-10 mr-2" style="margin: 0; width:260px; padding: 5px 0 5px 0" ng-if="mode == 'create' ">
                    <span class="input-group-addon text-dark" ng-click="chooseProductInfo.open()"
                                      ng-disabled="isEdit" style="margin: 0">
                                    <i class="fa fa-search"></i>
                    </span>
                    <input type="text" class="form-control" placeholder="Chọn mẫu hàng hóa"
                           value="<% product.name %>" disabled>
                    <span class="input-group-btn" style="margin: 0;">
                        <button class="btn btn-default" type="button" ng-click="removeProduct()">
                            <i class="fa fa-remove"></i>
                        </button>
                    </span>
                </div>
            </div>

            <div class="">
                <ul class="nav nav-tabs  tabs nav-quotation" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" ng-class="{'disabled': !checkpermison.can_step1}" data-toggle="tab" href="#tab1" role="tab" aria-expanded="true">
                            Thông tin chung
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " ng-class="{'disabled': !checkpermison.can_step2}" data-toggle="tab" href="#tab2" role="tab" aria-expanded="false">
                            Quản lý mua hàng
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" ng-class="{'disabled': !checkpermison.can_step3}" data-toggle="tab" href="#tab3"
                           ng-class="{'text-danger': tabHasError('dich_vu_sua_chua')}"
                           role="tab" aria-expanded="true">
                            Quản lý bán hàng
                        </a>
                    </li>
                </ul>
                <style>
                    .tab-custom .nav-tabs .nav-link {
                        border: 1px solid #f1f1f1;
                        border-top-left-radius: .25rem;
                        border-top-right-radius: .25rem;
                        color: #333;
                        background-color: #f0f0f000;
                    }
                </style>
                <div class="tab-content tab-custom">
                    <div class="tab-pane p-0 active" id="tab1">
                      @include('product2.tabs.tab1')
                        <div class="text-right">

                            <button type="button" class="btn btn-success btn-cons" ng-click="submit1(3)" ng-disabled="loading.submit || !check_continue_step1">
                                <i ng-if="!loading.submit" class="fa fa-save"></i>
                                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                                Lưu
                            </button>

                            <button type="button" class="btn btn-success btn-cons" ng-click="submit1(4)" ng-disabled="loading.submit || !check_continue_step1">
                                <i ng-if="!loading.submit" class="fa fa-save"></i>
                                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                                Lưu và gửi
                            </button>
                        </div>
                    </div>

                    <div class="tab-pane p-0" id="tab2">
                        @include('product2.tabs.tab2')
                        <div class="text-right">
                            <button type="button" class="btn btn-success btn-cons" ng-click="submit2(3)" ng-disabled="loading.submit || !check_continue">
                                <i ng-if="!loading.submit" class="fa fa-save"></i>
                                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                                Lưu
                            </button>
                        </div>
                    </div>

                    <div class="tab-pane p-0" id="tab3">
                        @include('product2.tabs.tab3')

                        <div class="text-right">
                            <button type="button" class="btn btn-success btn-cons" ng-click="submit3(1)" ng-disabled="loading.submit || !check_continue">
                                <i ng-if="!loading.submit" class="fa fa-save"></i>
                                <i ng-if="loading.submit" class="fa fa-spin fa-spinner"></i>
                                Lưu
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
