@extends('layouts.app')
@section('title')
    Thông tin hàng hóa - {{ $product->code }}
@endsection
@section('breadcrumb')
    {{ Breadcrumbs::render('editPro') }}
@endsection
@section('css')
    <link href="{{ asset('lib/dropzone/dropzone.min.css') }}" rel="stylesheet" type="text/css"/>
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
    <style>
        .select2.phanloai ~ .select2-container {
            max-width: calc(100% - 35px)!important;
        }
    </style>
@endsection

@section('content')
    <div ng-cloak id="ProductEdit">
        <div ng-controller="ProductEdit">
            @include('product2.form')
            <hr>
            <div class="text-right">

                <a href="{{ route('product2.index') }}" class="btn btn-danger btn-cons">
                    <i class="fa fa-remove"></i> Hủy
                </a>
            </div>
            @include('partials.sale.barcodes.createBarcode')
        </div>
        @include('partials.sale.createBrandModal')
        @include('partials.sale.createGroupModal')
        @include('partials.sale.createManufactureModal')
        @include('partials.sale.createOriginModal')
        @include('partials.sale.models.createModel')
    </div>

@endsection

@section('script')
    <script src="{{ asset('lib/dropzone/dropzone.min.js') }}" type="text/javascript"></script>
    <script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
    <script src="{{ asset('pages/ckeditor/ckeditor.js') }}"></script>
    <script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    @include('partials.classes.sale.Product')
    <script>
        Dropzone.autoDiscover = false;
        app.controller('ProductEdit', function ($scope, $http) {
            $scope.product = new Product(@json($product));
            $scope.product.suppliers = $scope.product.suppliers.map(val => val.id);
            $scope.product.barcodes = $scope.product.barcodes.map(val => val.id);
            $scope.product.choose_all_manufact = false;
            $scope.product.choose_all_brand = false;
            $scope.product.choose_all_model = false;
            $scope.product.choose_all_life = false;

            $scope.checkpermison = @json($checkPermission);
            $scope.check_continue = true;
            $scope.check_continue_step1 = true;

            $scope.mode = 'edit';
            @include('products.formJs');

            let classify = @json($classify);
            $scope.product.scopes = [...new Set(classify.map(val => val.scope_id))];
            $scope.product.chapters = [...new Set(classify.map(val => val.chapter_id))];
            $scope.product.job_groups = [...new Set(classify.map(val => val.job_group_id))];
            $scope.product.job_clusters = [...new Set(classify.map(val => val.job_cluster_id))];

            $scope.scopes = @json(\App\Model\Product\Scope::getForSelect());
            $scope.chapters = @json(\App\Model\Product\Chapter::getForSelect());
            $scope.job_groups = @json(\App\Model\Product\JobGroup::getForSelect());
            $scope.clusters = @json(\App\Model\Product\JobCluster::getForSelect());

            $scope.toggleScope = function(e) {
                if (!$scope.product.scopes) $scope.product.scopes = [];
                if (e.target.checked) $scope.product.scopes.push(e.target.value);
                else $scope.product.scopes = $scope.product.scopes.filter(val => val != e.target.value);
            }

            $scope.findScope = function(id) {
                return $scope.scopes.find(val => val.id == id) || {};
            }

            $scope.scopeChapters = function(scope) {
                return $scope.chapters.filter(val => val.scope_id == scope);
            }

            $scope.findChapter = function(id) {
                return $scope.chapters.find(val => val.id == id) || {};
            }

            $scope.toggleChapter = function(e) {
                if (!$scope.product.chapters) $scope.product.chapters = [];
                if (e.target.checked) $scope.product.chapters.push(e.target.value);
                else $scope.product.chapters = $scope.product.chapters.filter(val => val != e.target.value);
            }

            $scope.findGroup = function(id) {
                return $scope.job_groups.find(val => val.id == id) || {};
            }

            $scope.toggleGroup = function(e) {
                if (!$scope.product.job_groups) $scope.product.job_groups = [];
                if (e.target.checked) $scope.product.job_groups.push(e.target.value);
                else $scope.product.job_groups = $scope.product.job_groups.filter(val => val != e.target.value);
            }

            $scope.chapterGroups = function(chapter) {
                return $scope.job_groups.filter(val => val.chapter_id == chapter);
            }

            $scope.findCluster = function(id) {
                return $scope.job_clusters.find(val => val.id == id) || {};
            }

            $scope.toggleCluster = function(e) {
                if (!$scope.product.job_clusters) $scope.product.job_clusters = [];
                if (e.target.checked) $scope.product.job_clusters.push(e.target.value);
                else $scope.product.job_clusters = $scope.product.job_clusters.filter(val => val != e.target.value);
            }

            $scope.groupClusters = function(group) {
                return $scope.clusters.filter(val => val.group_id == group);
            }

            $scope.arrayInclude = arrayInclude;

            // tích chọn tất cả hãng xe
            $scope.changeManu = function () {
                if(! $scope.product.choose_all_manufact) {
                    $scope.product.vehicle_manufact_ids = null;
                    $scope.product.vehicle_brand_ids = null;
                    $scope.product.vehicle_model_ids = null;
                    $("#select-vehicle-manus").val('').trigger('change');
                    $("#select-vehicle-brands").val('').trigger('change');
                    $("#select-vehicle-models").val('').trigger('change');
                } else {
                    $scope.product.vehicle_manufact_ids = vehicleManufacts.map(m => m.id);

                    $scope.vehicleBrandsAvaiable = vehicleBrands.filter(v => arrayInclude($scope.product.vehicle_manufact_ids, v.vehicle_manufact_id));
                    // $scope.vehicleModelsAvaiable = vehicleModels.filter(v => !$scope.product.vehicle_manufact_ids?.length || arrayInclude($scope.product.vehicle_manufact_ids, v.vehicle_manufact_id))

                    // $scope.product.vehicle_brand_ids =  vehicleBrands.filter(ve => arrayInclude($scope.product.vehicle_manufact_ids, ve.vehicle_manufact_id)).map(ve => ve.id);
                    // $scope.product.vehicle_model_ids =  vehicleModels.filter(vm => !$scope.product.vehicle_manufact_ids?.length || arrayInclude($scope.product.vehicle_manufact_ids, vm.vehicle_manufact_id)).map(vm => vm.id);

                    $("#select-vehicle-manus").val( $scope.product.vehicle_manufact_ids ).trigger('change');
                    // $("#select-vehicle-brands").val(  $scope.product.vehicle_brand_ids  ).trigger('change');
                    // $("#select-vehicle-models").val(  $scope.product.vehicle_model_ids  ).trigger('change');

                    console.log($scope.product.vehicle_model_ids.length );
                    console.log($scope.product.vehicle_model_ids );

                }
                $scope.$applyAsync();

                // $scope.$apply();
            }

            // tích chọn tất cả loại xe
            $scope.changeBrand = function () {
                if(! $scope.product.choose_all_brand) {
                    $scope.product.vehicle_brand_ids = null;
                    $scope.product.vehicle_model_ids = null;

                    $("#select-vehicle-brands").val('').trigger('change');
                    $("#select-vehicle-models").val('').trigger('change');
                } else {
                    $scope.vehicleBrandsAvaiable = vehicleBrands.filter(v => arrayInclude($scope.product.vehicle_manufact_ids, v.vehicle_manufact_id));


                    $scope.product.vehicle_brand_ids = vehicleBrands.filter(b => arrayInclude($scope.product.vehicle_manufact_ids, b.vehicle_manufact_id)).map(b => b.id);

                    $scope.vehicleModelsAvaiable = vehicleModels.filter(vm => arrayInclude($scope.product.vehicle_brand_ids, vm.vehicle_brand_id))
                    // $scope.product.vehicle_model_ids = vehicleModels.filter(vm => arrayInclude($scope.product.vehicle_brand_ids, vm.vehicle_brand_id)).map(vm => vm.id);

                    $("#select-vehicle-brands").val(  $scope.product.vehicle_brand_ids  ).trigger('change');
                    // $("#select-vehicle-models").val(  $scope.product.vehicle_model_ids  ).trigger('change');

                }

                $scope.$applyAsync();
            }

            // tích chọn tất cả model xe
            $scope.changeModel = function () {
                if(! $scope.product.choose_all_model) {
                    $scope.product.vehicle_model_ids = null;
                    $("#select-vehicle-models").val('').trigger('change');

                    $scope.product.vehicle_models = vehicleModels.filter(vm => arrayInclude($scope.product.vehicle_model_ids, vm.id));

                } else {

                    $scope.vehicleModelsAvaiable = vehicleModels.filter(vm => arrayInclude($scope.product.vehicle_brand_ids, vm.vehicle_brand_id))
                    $scope.product.vehicle_model_ids = vehicleModels.filter(vm => arrayInclude($scope.product.vehicle_brand_ids, vm.vehicle_brand_id)).map(vm => vm.id);

                    $("#select-vehicle-models").val(  $scope.product.vehicle_model_ids  ).trigger('change');


                    $scope.vehicleModels2Avaiable = vehicleModels.filter(vm => arrayInclude($scope.product.vehicle_model_ids, vm.id));
                    $.each($scope.vehicleModelsCurrent, function(key1, value1) {
                        $.each($scope.vehicleModels2Avaiable , function(key2, value2) {
                            if(value1.id == value2.id) {
                                value2.vehicle_life_ids = value1.vehicle_life_ids;
                            }
                        });
                    });
                    $scope.product.vehicle_models = $scope.vehicleModels2Avaiable;
                    $.each($scope.product.vehicle_models , function(key, value) {
                        setTimeout(() => {
                            $("#select-vehicle-life"+value.id).val(value.vehicle_life_ids).select2();
                        }, 1);

                    });
                }

                $scope.$applyAsync();
            }

            // tích chọn tất cả đời xe
            $scope.changeLife = function (model, choose_all_life) {
                if(! choose_all_life) {
                    $scope.product.vehicle_models.find(val => val.id == model.id).vehicle_life_ids = null;
                    $("#select-vehicle-life"+model.id).val(null).select2();
                } else {
                    $scope.product.vehicle_models.find(val => val.id == model.id).vehicle_life_ids = vehicleLifes.map(vli => vli.id);
                    $("#select-vehicle-life"+model.id).val(vehicleLifes.map(vli => vli.id)).select2();
                }

                $scope.$applyAsync();
            }

            $scope.chooseAllLife = function () {
                if(! $scope.product.choose_all_life) {
                    $.each($scope.product.vehicle_models , function(key, value) {
                        value.vehicle_life_ids = null;
                        value.choose_all_life = false;
                    });

                    $.each($scope.product.vehicle_models , function(key, value) {
                        setTimeout(() => {
                            $("#select-vehicle-life"+value.id).val(null).select2();
                        }, 1);
                    });

                } else {
                    $.each($scope.product.vehicle_models , function(key, value) {
                        value.vehicle_life_ids = vehicleLifes.map(vli => vli.id);
                        value.choose_all_life = true;
                    });

                    $.each($scope.product.vehicle_models , function(key, value) {
                        setTimeout(() => {
                            $("#select-vehicle-life"+value.id).val(vehicleLifes.map(vli => vli.id)).select2();
                        }, 1);
                    });
                }

                $scope.$applyAsync();
            }

            // lấy tên model
            $scope.manu_rowspan = [];
            $scope.getRowSpanManu = function (manu_id) {
                $.each($scope.product.vehicle_models , function(key, value) {
                });
            }

            $scope.changeGroup = function(init) {
                if($scope.product.group_id != "") {
                    sendRequest({
                        type: 'GET',
                        url: `/admin/attributes/byGroup/${$scope.product.group_id}`,
                        success: function(response) {
                            if (init) {
                                let tmp = $scope.product.attributes;
                                $scope.product.attributes = response.attributes
                                    console.log($scope.product.attributes)
                                for (let i = 0; i < $scope.product.attributes.length; i ++) {
                                    for (let j = 0; j < tmp.length; j ++) {
                                        if ($scope.product.attributes[i].id == tmp[j].attribute_id) {
                                            $scope.product.attributes[i]['value'] = tmp[j].value;
                                            $scope.product.attributes[i]['unittech_id'] = tmp[j].unittech_id;
                                            $scope.product.attributes[i].require = true;
                                            $scope.product.attributes[i].need_print = !!tmp[j].need_print;
                                        }
                                    }
                                }
                            } else {
                                response.attributes.forEach(val => {
                                    val.require = true;
                                })
                                $scope.product.attributes = response.attributes;
                            }
                        }
                    }, $scope);
                }
            };

            $scope.changeGroup(true);

            $scope.submit1 = function(status) {
                // if ($scope.product.same_price_warning) {
                //     swal({
                //         title: "Bạn chắc chắn để giá vốn bằng giá niêm yết?",
                //         text: "Bạn có chắc chắn muốn thực hiện?",
                //         type: "warning",
                //         showCancelButton: true,
                //         confirmButtonClass: "btn-danger",
                //         confirmButtonText: "Xác nhận",
                //         cancelButtonText: "Hủy",
                //         closeOnConfirm: true,
                //         closeOnCancel: true
                //     }, function (isConfirm) {
                //         if (isConfirm) {
                //             submitData1(status);
                //         }
                //     })
                // } else {
                // }
                submitData1(status);

            }

            function submitData1(status) {
                var url = "{{ route('product2.update', $product->id)}}";

                $scope.$applyAsync();
                let data = $scope.product.submit_data;
                data.status = status;
                console.log(data.vehicle_model_ids);
                data = jsonToFormData(data);
                $scope.product.tech_attachments.forEach((val, index) => {
                    val.addition_attachments.forEach((a, i) => {
                        data.append(`tech_attachments[${index}][attachments][${i}]`, $(`#document${index}-${i}`).get(0).files[0]);
                    })
                });

                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data: data,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('product2.index') }}?type=creating";
                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;
                        }
                    },
                    error: function(error) {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }

                });

            }

            $scope.submit2 = function(status) {
                if ($scope.product.same_price_warning) {
                    swal({
                        title: "Bạn chắc chắn để giá vốn bằng giá niêm yết?",
                        text: "Bạn có chắc chắn muốn thực hiện?",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonClass: "btn-danger",
                        confirmButtonText: "Xác nhận",
                        cancelButtonText: "Hủy",
                        closeOnConfirm: true,
                        closeOnCancel: true
                    }, function (isConfirm) {
                        if (isConfirm) {
                            submitData2(status);
                        }
                    })
                } else {
                    submitData2(status);
                }
            }

            function submitData2(status) {
                var url = "{{ route('product2.update2', $product->id)}}";

                $scope.$applyAsync();
                let data = $scope.product.submit_data;
                data.status = status;
                console.log(data.vehicle_model_ids);
                data = jsonToFormData(data);
                $scope.product.tech_attachments.forEach((val, index) => {
                    val.addition_attachments.forEach((a, i) => {
                        data.append(`tech_attachments[${index}][attachments][${i}]`, $(`#document${index}-${i}`).get(0).files[0]);
                    })
                });

                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data: data,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('product2.index') }}?type=creating";

                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;
                        }
                    },
                    error: function(error) {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }

                });

            }

            $scope.submit3 = function(status) {
                if ($scope.product.same_price_warning) {
                    swal({
                        title: "Bạn chắc chắn để giá vốn bằng giá niêm yết?",
                        text: "Bạn có chắc chắn muốn thực hiện?",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonClass: "btn-danger",
                        confirmButtonText: "Xác nhận",
                        cancelButtonText: "Hủy",
                        closeOnConfirm: true,
                        closeOnCancel: true
                    }, function (isConfirm) {
                        if (isConfirm) {
                            submitData3(status);
                        }
                    })
                } else {
                    submitData3(status);
                }
            }

            function submitData3(status) {
                var url = "{{ route('product2.update3', $product->id)}}";

                $scope.$applyAsync();
                let data = $scope.product.submit_data;
                data.status = status;
                console.log(data.vehicle_model_ids);
                data = jsonToFormData(data);
                $scope.product.tech_attachments.forEach((val, index) => {
                    val.addition_attachments.forEach((a, i) => {
                        data.append(`tech_attachments[${index}][attachments][${i}]`, $(`#document${index}-${i}`).get(0).files[0]);
                    })
                });

                $.ajax({
                    type: 'POST',
                    url: url,
                    headers: {
                        'X-CSRF-TOKEN': '{!! csrf_token() !!}'
                    },
                    data: data,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            window.location.href = "{{ route('proList') }}";

                        } else {
                            $scope.errors = response.errors;
                            toastr.warning(response.message);
                            $scope.loading.submit = false;
                        }
                    },
                    error: function(error) {
                        toastr.error('Đã có lỗi xảy ra');
                        $scope.loading.submit = false;
                    },
                    complete: function() {
                        $scope.$applyAsync();
                    }

                });

            }

            var product_galleries = @json($product->product_galleries) || [];

            $scope.product.galleries = product_galleries.map(function (val) {
                return val.url
            });

        })
    </script>

@endsection
