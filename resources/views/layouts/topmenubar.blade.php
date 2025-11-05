<div class="ruby-menu-demo-header">
    <div class="ruby-wrapper">
        <button class="c-hamburger c-hamburger--htx visible-xs">
            <span>toggle menu</span>
        </button>
        <ul class="ruby-menu">
            {{-- Danh mục dùng chung --}}
            <li class="ruby-menu-mega-blog">
                <a href="#">Danh mục</a>
                <div style="height: 650px;" class="">
                    <ul class="ruby-menu-mega-blog-nav">
                        <li class="ruby-active-menu-item">
                            <a href="#">Hàng hóa</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Quản lý hàng hóa</b></h3>
                                        <ul>
                                            <li><a href="{{ route('proList') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục hàng hóa</a></li>
                                            <li><a href="{{ route('tmpProductIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục hàng tạm</a></li>
                                            <li><a href="{{ route('product.updateListProducts') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Cập nhật nhanh hàng hóa</a></li>
                                            <li><a href="{{ route('model.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục model</a></li>
                                            <li><a href="{{ route('barcode.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục code đặt hàng</a></li>
                                            <li><a href="{{ route('unitIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục đơn vị tính</a></li>
                                            <li><a href="{{ route('attributeIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục thuộc tính</a></li>
                                            <li><a href="{{ route('unitechesIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục đơn vị thuộc tính</a></li>
                                            <li><a href="{{ route('groupIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục nhóm hàng hóa</a></li>
                                            <li><a href="{{ route('brandList') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục thương hiệu</a></li>
                                            <li><a href="{{ route('manufacIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục hãng sản xuất</a></li>
                                            <li><a href="{{ route('originIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục xuất xứ</a></li>
                                            <li><a href="{{ route('AttachmentType.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục file đính kèm</a></li>
                                            <li><a href="{{ route('codeColorIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục mã màu</a></li>
                                        </ul>
                                    </div>
                                    <div class="ruby-col-3">
                                        <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Quản lý catalog</b></h3>
                                        <ul>
                                            <li><a href="{{ route('scope.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục lĩnh vực</a></li>
                                            <li><a href="{{ route('chapter.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục chương</a></li>
                                            <li><a href="{{ route('job_group.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục nhóm công việc</a></li>
                                            <li><a href="{{ route('job_cluster.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục cụm công việc</a></li>
                                        </ul>
                                    </div>
                                    <div class="ruby-col-3">
                                        <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Hàng hóa có sẵn</b></h3>
                                        <ul>
                                            <li><a href="{{ route('product-info.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục hàng hóa có sẵn</a></li>
                                            <li><a href="{{ route('pi-model.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục model</a></li>
                                            <li><a href="{{ route('pi-barcodes.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục code đặt hàng</a></li>
                                            <li><a href="{{ route('pi-units.unitIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục đơn vị tính</a></li>
                                            <li><a href="{{ route('pi-attributes.attributeIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục thuộc tính</a></li>
                                            <li><a href="{{ route('pi-uniteches.unitechesIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục đơn vị thuộc tính</a></li>
                                            <li><a href="{{ route('pi-groups.groupIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục nhóm hàng hóa</a></li>
                                            <li><a href="{{ route('pi-brands.brandList') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục thương hiệu</a></li>
                                            <li><a href="{{ route('pi-manufactures.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục hãng sản xuất</a></li>
                                            <li><a href="{{ route('pi-origins.originIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục xuất xứ</a></li>
                                        </ul>
                                    </div>
                                    <div class="ruby-col-3">
                                        <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Đồng bộ hàng hoá</b></h3>
                                        <ul>
                                            <li><a href="{{ route('product-info.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục thông tin hàng hóa chung</a></li>
                                            <li><a href="{{ route('product2.index') }}?type=approver"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách hàng chờ nhập giá</a></li>
                                            <li><a href="{{ route('product2.index') }}?type=creating"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách hàng đang tạo</a></li>
                                            <li><a href="{{ route('sync-category-info.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đồng bộ danh mục hàng hóa</a></li>
                                            <li><a href="{{ route('sync-product-info.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đồng bộ hàng hóa</a></li>
                                        </ul>
                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li class="">
                            <a href="#">Dịch vụ</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('deviceErrors.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục công việc, lỗi thiết bị</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('service.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục gói bảo dưỡng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('level.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Cấp dịch vụ bảo dưỡng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('note_maintenance.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục ghi chú kiểm tra bảo dưỡng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('cost.index') }}?kind_of=2" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục dịch vụ sửa chữa và chi phí khác</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('service_config_price.edit') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Cập nhật nhanh giá dịch vụ</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('serial.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục serial thiết bị làm dịch vụ</b></a></h3>
                                    </div>
                                </div>

                            </div>
                        </li>
                        {{--  Bỏ do chuyển hrm  --}}
                        {{--  <li class="">
                            <a href="#">KTCN</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('Checksheet.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Checksheet Thiết bị</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('JobType.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Kiểu công việc</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('JobNorm.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Định mức công hàng hóa</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('TransportType.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục phương tiện đi lại</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('MovingNorm.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Định mức công đi lại</b></a></h3>
                                    </div>
                                </div>

                            </div>
                        </li>  --}}

                        <li>
                            <a href="#">Kho</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('warehouseGroup.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục nhóm kho</b></a></h3>  --}}
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouse.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục kho vật lý</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('accounting_warehouses.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục kho kế toán</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('house.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục nhà kho</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('row.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục dãy</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('space.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục khoang</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('position.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục vị trí</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('package.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục kiện</b></a></h3>
                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Địa chỉ</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('nationsIndex') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục quốc gia</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('areasIndex') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục khu vực</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('provincesIndex') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục Tỉnh/TP</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('districtsIndex') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục Quận/Huyện</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('wardsIndex') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục Phường/Xã</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('hamletsIndex') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục Đường/Phố</b></a></h3>
                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Khách hàng</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('customerIndex') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục khách hàng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('customerGroupIndex') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục nhóm khách hàng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('customerDemands.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục nhu cầu khách hàng</b></a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Nhà cung cấp</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 550px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('suppliers.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục NCC trong nước</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('suppliers.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục NCC nước ngoài</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('customerGroupIndex') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục nhóm NCC</b></a></h3>

                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Mua hàng</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 550px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('Port.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục cảng đến - Cảng đi</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('ShippingCondition.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục điều kiện giao hàng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('PickUpAddress.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục địa chỉ lấy hàng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('ImportExportType.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh sách loại hình XNK</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('RevenueCollectionAgency.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh sách đơn vị thu ngân sách</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('RevenueCollectionCategory.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục thu nộp ngân sách</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('DeliverySpecification.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục quy cách vận chuyển</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('cost.index') }}?kind_of=1" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục chi phí phải trả</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('buyDebtBeginning.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục hợp đồng mua đầu kỳ</b></a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Xe</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('drives.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục lái xe ngoài</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('vehiclePayload.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục tải trọng xe</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('vehicleManufact.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục Hãng xe</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('vehicleCategory.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục dòng xe</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('vehicleBrand.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục phân loại xe</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('vehicleModel.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục model xe</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('licensePlate.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục biển số xe</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('vehicleLife.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục đời xe</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('vehicle.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục xe</b></a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Vận chuyển - Bốc xếp</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('deliveryStartPoint.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục điểm đầu</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('road.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục tuyến đường</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('fuel.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục nhiên liệu</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('tanPhatDelivery.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Công thức vận chuyển</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{route('arrangeGood.index')}}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh mục giá bốc xếp</b></a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Kế toán</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('account.index') }}" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Danh mục tài khoản</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('type_accounts.index') }}" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Danh mục loại tài khoản</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{route('currencies.index')}}" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Danh mục tiền tệ</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{route('banks.index')}}" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Danh mục ngân hàng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{route('account_banks.index')}}" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Danh mục tài khoản ngân hàng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('works.index') }}" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Danh mục vụ việc</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('cost_debts.index') }}" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Danh mục mã phí</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('sourceCapitals.index') }}" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Danh mục nguồn vốn</b></a></h3>

                                        {{--  Chuyển  --}}
                                        {{--  <h3 class="ruby-list-heading"><a href="{{route('indenture.index')}}" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Danh mục khế ước ngân hàng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="#" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Danh mục bảo lãnh</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="#" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Danh mục tài sản</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="#" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Danh mục CCDC</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('cost.index') }}?kind_of=1" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Danh mục chi phí bán hàng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('openingContracts.index') }}" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Danh mục hợp đồng bán đầu kỳ</b></a></h3>  --}}
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Tổ chức công ty</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('company.list') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục công ty</a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('departmentIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục phòng ban</a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('partsIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục bộ phận</a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('employeeInfoIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách nhân viên</a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                    </ul>
                </div>
                <span class="ruby-dropdown-toggle"></span>
            </li>
            {{-- Khởi tạo chứng từ --}}
            <li class="ruby-menu-mega-blog">
                <a href="#">Khởi tạo</a>
                <div style="height: 500px;" class="">
                    <ul class="ruby-menu-mega-blog-nav">
                        <li class="ruby-active-menu-item">
                            <a href="#">Hàng hóa</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Nhập - xuất hàng</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('productImportRequest.all') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu nhập hàng</a></li>
                                                    {{--  <li><a href="{{ route('productImportRequest.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu nhập hàng đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('productExportRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu xuất hàng</a></li>
                                                    {{--  <li><a href="{{ route('productExportRequest.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu xuất hàng đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('productTransferRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu chuyển hàng</a></li>
                                                    {{--  <li><a href="{{ route('productImportDirectTransfers.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu chuyển hàng nhập thẳng</a></li>  --}}
                                                    <li><a href="{{ route('productImportDirectTransfers.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu chuyển hàng nhập thẳng</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Tách - Ghép hàng hoá</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('splitExportRequest.all') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu xuất tách</a></li>
                                                    {{--  <li><a href="{{ route('splitExportRequest.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu xuất tách đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('joinExportRequest.all') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu xuất ghép</a></li>
                                                    {{--  <li><a href="{{ route('joinExportRequest.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu xuất ghép đã tạo</a></li>  --}}
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i>Giữ hàng</h3>
                                                <ul>
                                                    <li><a href="{{ route('productPrepickRequest.all') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu xuất giữ</a></li>
                                                    <li><a href="{{ route('prepickExtendRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu gia hạn giữ hàng</a></li>
                                                    <li><a href="{{ route('prepickCancelRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu hủy hàng giữ</a></li>
                                                    <li><a href="{{ route('PrepickTransfer2.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu điều chuyển hàng giữ</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i>Mượn hàng</h3>
                                                <ul>
                                                    <li><a href="{{ route('borrowExportRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu xuất hàng mượn</a></li>
                                                    <li><a href="{{ route('borrowSellRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu xuất bán hàng mượn</a></li>
                                                    <li><a href="{{ route('borrowExtendRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu gia hạn hàng mượn</a></li>
                                                    {{--  <li><a href="{{ route('borrowExtendRequest.create') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tạo yêu gia hạn hàng mượn</a></li>  --}}
                                                </ul>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i>Hỏi hàng - đặt hàng - Khiêu nại</h3>
                                                <ul>
                                                    <li><a href="{{ route('TmpProductRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu duyệt hàng tạm</a></li>
                                                    <li><a href="{{ route('PriceAskingRequest.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu hỏi giá</a></li>
                                                    <li><a href="{{ route('DeliveryCostAskingRequest.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu hỏi giá vận chuyển</a></li>
                                                    <li><a href="{{ route('inlandOrderRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu đặt hàng mua ngoài</a></li>
                                                    <li><a href="{{ route('rootOrderRequest.index') }}?_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu đặt hàng</a></li>
                                                    <li><a href="{{ route('firmWarrantyRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu hãng bảo hành</a></li>
                                                    {{--  <li><a href="{{ route('firmWarrantyRequest.index') }}?type=for-approved"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu hãng bảo hành chờ duyệt</a></li>
                                                    <li><a href="{{ route('firmWarrantyRequest.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu hãng bảo hành</a></li>
                                                    <li><a href="{{ route('buyServiceRequest.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu mua dịch vụ</a></li>  --}}
                                                </ul>
                                            </div>

                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i>Vận chuyển - bốc xếp</h3>
                                                <ul>
                                                    <li><a href="{{ route('delivery_requests.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu vận chuyển, bốc xếp</a></li>
                                                </ul>
                                            </div>

                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i>Thiết kế - sản xuất</h3>
                                                <ul>
                                                    <li><a href="{{ route('zt.designRequirement.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu thiết kế</a></li>
                                                    <li><a href="{{ route('zt.manufactureRequirement.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu sản xuất</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                    {{--  <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i>Lắp đặt - BH - SC</h3>
                                                <ul>
                                                    <li><a href="{{ route('warrantyRepairRequest.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu kiểm tra sửa chữa - bảo hành</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Tài liệu</b></h3>
                                                <ul>
                                                    <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu tài liệu</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>  --}}
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li class="">
                            <a href="#">Dịch vụ</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                {{-- <h3 class="ruby-list-heading"><a href="{{route('serviceExportRequest.index')}}?type=all" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu đi làm dịch vụ</b></a></h3> --}}
                                                {{--  <h3 class="ruby-list-heading"><a href="{{route('serviceExportRequest.index')}}" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Yêu cầu đi làm dịch vụ</b></a></h3>  --}}
                                                {{-- <h3 class="ruby-list-heading"><a href="{{route('serviceAccountingRequest.index')}}?type=all"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu hạch toán dịch vụ</b></a></h3> --}}
                                                <h3 class="ruby-list-heading"><a href="{{ route('WrAccountingServiceRequest.index') }}?type=all"><i class="fa fa-angle-right mr-1"></i>Yêu cầu hạch toán dịch vụ - HDDV</a></h3>
                                                <h3 class="ruby-list-heading"><a href="{{route('serviceAccountingRequest.index')}}?type=all"><i class="fa fa-angle-right mr-1"></i>Yêu cầu hạch toán dịch vụ - HĐBH</a></h3>
                                                {{--  <h3 class="ruby-list-heading"><a href="{{route('serviceAccountingRequest.index')}}" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Yêu cầu hạch toán dịch vụ</b></a></h3>  --}}
                                                {{--  <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Mua dịch vụ</b></h3>
                                                <ul>
                                                    <li><a href="{{route('buyServiceAccountingRequest.index')}}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp - Yêu cầu hạch toán mua dịch vụ</a></li>
                                                    <li><a href="{{route('buyServiceAccountingRequest.index')}}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu hạch toán mua dịch vụ</a></li>
                                                </ul>  --}}
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Công nợ - Thu - Chi</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{route('bill_income_request.index')}}?_type=all" ><i class="fa fa-angle-right mr-1"></i><b>Đề nghị thu tiền</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{route('bill_payment_request.index')}}?_type=all" ><i class="fa fa-angle-right mr-1"></i><b>Đề nghị thanh toán</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{route('bill_adjust_dept_request.index')}}?_type=all" ><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu điều chỉnh công nợ</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('additionAccountingRequest.index') }}?type=all" ><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu hạch toán bổ sung</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{route('monthlyCommissionAccountingRequest.index')}}" ><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu hạch toán hoa hồng tháng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="#" ><i class="fa fa-angle-right mr-1"></i><b>Đề nghị cấp bảo lãnh</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('additionAccountingRequest.index') }}" ><i class="fa fa-angle-right mr-1"></i><b>Yêu cầu hạch toán bổ sung</b></a></h3>  --}}

                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Lắp đặt - BH -SC</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('assemblyRequest.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu lắp đặt, bàn giao</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('warrantyRepairRequest.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu sửa chữa - bảo hành</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('assignOtherRequest.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu giao việc khác</b></a></h3>
                                        {{-- <h3 class="ruby-list-heading"><a href="{{ route('assignOtherRequest.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Yêu cầu giao việc khác</b></a></h3> --}}
                                        <h3 class="ruby-list-heading"><a href="{{ route('warrantyReport.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Biên bản xác nhận BH - SC</b></a></h3>
                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Mua dịch vụ</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('buyServiceRequest.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Yêu cầu mua dịch vụ</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('buyServiceAccountingRequest.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Yêu cầu hạch toán mua dịch vụ</b></a></h3>
                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                    </ul>
                </div>
                <span class="ruby-dropdown-toggle"></span>
            </li>
            {{-- Kinh doanh --}}
            <li class="ruby-menu-mega-blog">
                <a href="#">Kinh doanh</a>
                <div style="height: 700px;" class="">
                    <ul class="ruby-menu-mega-blog-nav">
                        <li class="ruby-active-menu-item">
                            <a href="#">Báo giá</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-6">
                                        <div class="ruby-row">

                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Báo giá mẫu</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('QuotationTemplate.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo giá mẫu đơn giản</a></li>
                                                    <li><a href="{{ route('ProjectQuotation.index', ['type' => 'template']) }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo giá mẫu tổng hợp</a></li>
                                                </ul>
                                            </div>

                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><a href="{{ route('firmQuotation.index', ['type' => 'all']) }}"><i class="fa fa-angle-right mr-1"></i>Báo giá vật tư- hàng hóa - thiết bị</a></b></h3>
                                            </div>



                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Báo giá dịch vụ sửa chữa - bảo dưỡng - bảo trì</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('warrantyRepairRequest.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu sửa chữa - bảo hành</a></li>
                                                    <li><a href="{{ route('warrantyRepairInformationRequest.index') }}?permission=waiting_create_quotation"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu cung cấp thông tin làm báo giá</a></li>
                                                    <li><a href="{{ route('WarrantyRepairServiceQuotations.index') }}?permission=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách báo giá</a></li>
                                                    {{--  <li><a href="{{ route('WarrantyRepairServiceQuotations.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo giá đã tạo</a></li>  --}}
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><a href="{{ route('firmQuotation.index') }}?type=all&quotation_type=3"><i class="fa fa-angle-right mr-1"></i>Báo giá hợp đồng nguyên tắc</a></b></h3>
                                            </div>

                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><a href="{{ route('firmQuotation.index', ['type'=>'all', 'quotation_type' => 2]) }}"><i class="fa fa-angle-right mr-1"></i>Báo giá dự án</b></a></h3>
                                                {{-- <ul>
                                                    <li><a href="{{ route('firmQuotation.index', ['quotation_type' => 2]) }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách báo giá</a></li>
                                                </ul> --}}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Đơn hàng - hợp đồng</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 900px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Hợp đồng Vật tư - Hàng Hoá - Thiết bị</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('firmContract.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách HĐ</a></li>
                                                    {{--  <li><a href="{{ route('firmContract.index') }}?type=approved"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách HĐ đã duyệt</a></li>
                                                    <li><a href="{{ route('firmContract.index') }}?type=waiting"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách HĐ chờ duyệt</a></li>
                                                    <li><a href="{{ route('firmContract.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hợp đồng đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('firmContractAdditionAnnexes.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung</a></li>
                                                    {{--  <li><a href="{{ route('firmContractAdditionAnnexes.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('firmContractAnnexes.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm</a></li>
                                                    {{--  <li><a href="{{ route('firmContractAnnexes.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm đã tạo</a></li>  --}}
                                                </ul>
                                            </div>


                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Hợp đồng sửa chữa - bảo dưỡng - bảo trì</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('WarrantyRepairContracts.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách hợp đồng</a></li>
                                                    {{--  <li><a href="{{ route('WarrantyRepairContracts.index') }}?type=for-approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hợp đồng chờ duyệt</a></li>  --}}
                                                    {{--  <li><a href="{{ route('WarrantyRepairContracts.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hợp đồng đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('WarrantyRepairContractAdditionAnnex.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung</a></li>
                                                    {{--  <li><a href="{{ route('WarrantyRepairContractAdditionAnnex.index') }}?type=for-approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung chờ duyệt</a></li>  --}}
                                                    {{--  <li><a href="{{ route('WarrantyRepairContractAdditionAnnex.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('WarrantyRepairContractAnnex.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm</a></li>
                                                    {{--  <li><a href="{{ route('WarrantyRepairContractAnnex.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm đã tạo</a></li>  --}}
                                                    {{--  <li><a href="{{ route('WarrantyRepairContractAnnex.index') }}?type=for-approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm chờ duyệt</a></li>  --}}
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>HĐ Nguyên tắc</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('firmContract.index') }}?type=all&contract_type=7"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách hợp đồng nguyên tắc</a></li>
                                                    {{--  <li><a href="{{ route('firmContract.index') }}?type=approved&contract_type=7"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>HĐNT đã duyệt</a></li>
                                                    <li><a href="{{ route('firmContract.index') }}?type=waiting&contract_type=7"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>HĐNT chờ duyệt</a></li>  --}}
                                                    {{--  <li><a href="{{ route('firmContract.index') }}?contract_type=7"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>HĐNT đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('firmContractAdditionAnnexes.index') }}?type=all&contract_type=9"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung</a></li>
                                                    {{--  <li><a href="{{ route('firmContractAdditionAnnexes.index') }}?contract_type=9"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung đã tạo</a></li>  --}}
                                                </ul>
                                            </div>

                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Đơn hàng nguyên tắc</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('firmContract.index') }}?type=all&contract_type=8"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách đơn hàng nguyên tắc</a></li>
                                                    {{--  <li><a href="{{ route('firmContract.index') }}?type=approved&contract_type=8"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đơn hàng nguyên tắc đã duyệt</a></li>  --}}
                                                    {{--  <li><a href="{{ route('firmContract.index') }}?type=waiting&contract_type=8"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đơn hàng nguyên tắc chờ duyệt</a></li>  --}}
                                                    {{--  <li><a href="{{ route('firmContract.index') }}?contract_type=8"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đơn hàng nguyên tắc đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('firmContractAnnexes.index') }}?type=all&contract_type=10"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm</a></li>
                                                    {{--  <li><a href="{{ route('firmContractAnnexes.index') }}?contract_type=10"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm đã tạo</a></li>  --}}
                                                </ul>
                                            </div>


                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>HĐ Nguyên tắc nha khoa</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('zt.firmContract.index') }}?type=all&contract_type=7"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách hợp đồng nguyên tắc</a></li>
                                                    <li><a href="{{ route('zt.firmContractAdditionAnnexes.index') }}?type=all&contract_type=9"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung</a></li>

                                                </ul>
                                            </div>

                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Đơn hàng nguyên tắc nha khoa</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('zt.firmContract.index') }}?type=all&contract_type=8"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách đơn hàng nguyên tắc</a></li>
                                                    <li><a href="{{ route('zt.firmContractAnnexes.index') }}?type=all&contract_type=10"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm</a></li>

                                                </ul>
                                            </div>
                                        </div>

                                    </div>

                                    <div class="ruby-col-6">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Hợp đồng dự án</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('firmContract.index') }}?type=all&contract_type=4"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách hợp đồng dự án</a></li>
                                                    {{--  <li><a href="{{ route('firmContract.index') }}?type=approved&contract_type=4"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách HĐ đã duyệt</a></li>
                                                    <li><a href="{{ route('firmContract.index') }}?type=waiting&contract_type=4"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách HĐ chờ duyệt</a></li>
                                                    <li><a href="{{ route('firmContract.index') }}?contract_type=4"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hợp đồng đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('firmContractAdditionAnnexes.index') }}?type=all&contract_type=5"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung</a></li>
                                                    {{--  <li><a href="{{ route('firmContractAdditionAnnexes.index') }}?contract_type=5"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('firmContractAnnexes.index') }}?type=all&contract_type=6"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm</a></li>
                                                    {{--  <li><a href="{{ route('firmContractAnnexes.index') }}?contract_type=6"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm đã tạo</a></li>  --}}
                                                </ul>
                                                <h3 class="ruby-list-heading">
                                                    <a href="{{ route('contract.listContractWaitingSettlement') }}" style="color: #212121">
                                                        <i class="fa fa-angle-right mr-1"></i>
                                                        <b>Danh sách hợp đồng chờ quyết toán</b>
                                                    </a>
                                                </h3>
                                                <h3 class="ruby-list-heading">
                                                    <a href="{{ route('contract.listContractEligibleMonthlyAccounting') }}" style="color: #212121">
                                                        <i class="fa fa-angle-right mr-1"></i>
                                                        <b>Danh sách đủ điều kiện hạch toán hoa hồng tháng</b>
                                                    </a>
                                                </h3>

                                                {{-- <h3 class="ruby-list-heading">
                                                    <a href="{{ route('supportAccounting.index') }}}" style="color: #212121">
                                                        <i class="fa fa-angle-right mr-1"></i>
                                                        <b>Danh sách đủ điều kiện hạch toán hoa hồng tháng</b>
                                                    </a>
                                                </h3> --}}
                                                <h3 class="ruby-list-heading">
                                                    <a href="{{ route('liquidationRecord.index') }}?type=all" style="color: #212121">
                                                        <i class="fa fa-angle-right mr-1"></i>
                                                        <b>Biên bản thanh lý hợp đồng</b>
                                                    </a>
                                                </h3>
                                                <h3 class="ruby-list-heading">
                                                    <a href="{{ route('supportAccounting.index') }}" style="color: #212121">
                                                        <i class="fa fa-angle-right mr-1"></i>
                                                        <b>Hỗ trợ hạch toán</b>
                                                    </a>
                                                </h3>
                                                <h3 class="ruby-list-heading">
                                                    <a href="{{ route('settlementContract.index') }}?type=all" style="color: #212121">
                                                        <i class="fa fa-angle-right mr-1"></i>
                                                        <b>Quyết toán hợp đồng</b>
                                                    </a>
                                                </h3>
                                                <h3 class="ruby-list-heading">
                                                    <a href="{{ route('openingContracts.index') }}?type=all" style="color: #212121">
                                                        <i class="fa fa-angle-right mr-1"></i>
                                                        <b>Hợp đồng bán đầu kỳ</b>
                                                    </a>
                                                </h3>
                                                <h3 class="ruby-list-heading">
                                                    <a href="{{ route('coordinate.index') }}?type=all" style="color: #212121">
                                                        <i class="fa fa-angle-right mr-1"></i>
                                                        <b>Danh sách hợp đồng phối hợp thực hiện</b>
                                                    </a>
                                                </h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Tra cứu tồn kho</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        {{--  <!-- <h3 class="ruby-list-heading"><a href="{{ route('warehouseReport.liquidationReport') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Hàng thúc đẩy bán</b></a></h3> -->  --}}
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseReport.longStockReport') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Hàng tồn lâu</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseReport.stockCompanies') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo hàng có thể bán theo công ty</b></a></h3>
                                        {{--  <!-- <h3 class="ruby-list-heading"><a href="{{ route('warehouseReport.arrivingReport') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo hàng đang về</b></a></h3> -->  --}}
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseReport.holdDetail') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo hàng gửi</b></a></h3>
                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Báo cáo thị trường</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('customerRegister.forEmployee') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh sách khách hàng đã đăng ký</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('customerRegister.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh sách đăng ký khách hàng toàn công ty</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('report.marketCommodity') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo thị trường theo hàng hóa</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('report.marketPlanDepartment') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên, phòng ban</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('report.marketPlanAreaDepartment') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo thực hiện kế hoạch phát triển thị trường từng khu vực chi tiết theo nhân viên, phòng ban</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('report.marketPlanAreaMonth') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b> Báo cáo thực hiện kế hoạch thị trường từng khu vực chi tiết theo thời gian</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('report.marketPlanGroupCustomers') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo thực hiện kế hoạch PTTT theo nhóm khách hàng chi tiết theo khách</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('report.marketPlanDepartmentGroupCustomers') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo thực hiện kế hoạch PTTT theo nhóm khách hàng chi tiết theo phòng ban</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('report.marketPlanDetailDepartmentGroupCustomers') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo chi tiết thực hiện kế hoạch PTTT của phòng ban theo nhóm khách</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('report.marketPlanDepartmentByCustomer') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo thực hiện kế hoạch PTTT của phòng ban theo khách hàng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('report.marketPlanProvinceTimes') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo so sánh PTTT theo Tỉnh/TP chi tiết theo thời gian</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('report.marketPlanCompareByProvince') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo so sánh thực hiện kế hoạch PTTT theo thời gian chi tiết theo tỉnh TP</b></a></h3>

                                        <h3 class="ruby-list-heading"><a href="{{ route('division_market_report.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo phân chia thị trường</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('report.quotationCount') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo tổng hợp báo giá</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('report.quotationSuccessRate') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo tỷ lệ thành công của báo giá</b></a></h3>>
                                        <h3 class="ruby-list-heading"><a href="#" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo tần suất CSKH</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="#" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo hiệu quả khách hàng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="#" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo phân tích thị trường</b></a></h3>  --}}

                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Báo cáo CSKH</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('report.customerCareInterval') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo khách hàng theo thời gian chăm sóc</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('report.customerCareIntervalByEmployee') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo khách hàng theo nhân viên kinh doanh</b></a></h3>
                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Báo cáo bán hàng</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 900px;">

                            <div class="ruby-row">
                                    <div class="ruby-col-6">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Báo cáo doanh thu</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('report.revenueStandardEmployee') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo doanh số tiêu chuẩn theo nhân viên</a></li>
                                                    <li><a href="{{ route('report.revenueStandardContract') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng</a></li>
                                                    <li><a href="{{ route('report.monitorContractImplement') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo theo dõi thực hiện hợp đồng</a></li>
                                                    <li><a href="{{ route('report.bySalesStaff') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo doanh số theo nhân viên kinh doanh</a></li>
                                                    {{--  <li><a href="{{ route('report.revenue_contract') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo theo dõi chỉ tiêu KD theo thời gian</a></li>
                                                    <li><a href="{{ route('report.revenue_contract_valid') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo doanh thu hợp đồng hiệu lực</a></li>
                                                    <li><a href="{{ route('report.revenue_commission') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo doanh số tính thưởng năng suất</a></li>
                                                    <li><a href="{{ route('report.revenue_contract_valid') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo doanh thu hợp đồng hiệu lực</a></li>
                                                    <li><a href="{{ route('orderReport.order_product') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo đặt hàng theo hàng hóa</a></li>  --}}
                                                    {{--<li><a href="{{route('report.summary_sale')}}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo bán hàng theo mặt hàng</a></li>--}}
                                                    {{--<li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo doanh thu theo thực thu</a></li>--}}
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Báo cáo thu nhập</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('report.bonusBusinessEmployee') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo thưởng theo nhân viên</a></li>
                                                    <li><a href="{{ route('report.bonusContractReport') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo thưởng theo hợp đồng</a></li>
                                                    <li><a href="{{ route('report.commissionMonth') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo thưởng năng suất tháng</a></li>
                                                    <li><a href="{{ route('report.commissionQuarter') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo thưởng theo quý</a></li>
                                                    <li><a href="{{ route('report.commission_settlement_quarter') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Bảng tổng hợp thu nhập từ bán hàng</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Báo cáo thực hiện kế hoạch bán hàng</b></h3>
                                                <ul>
                                                    <li><a href="{{route('report.planDepartmentByEmployee')}}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo thực hiện kế hoạch bán hàng theo nhân viên, phòng ban</a></li>
                                                    <li><a href="{{route('report.planDepartmentByProvince')}}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo thực hiện kế hoạch bán hàng từng khu vực chi tiết theo nhân viên, phòng ban</a></li>
                                                    <li><a href="{{route('report.salePlanAreaByTime')}}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo thực hiện kế hoạch bán hàng từng khu vực theo thời gian</a></li>
                                                    <li><a href="{{ route('report.planSalesCustomerGroup') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo khách</a></li>
                                                    <li><a href="{{route('report.planDepartmentByGroupCustomer')}}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban</a></li>
                                                    <li><a href="{{ route('report.salesDepartmentGroupCustomer') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo thực hiện kế hoạch bán hàng của phòng ban theo nhóm khách</a></li>
                                                    <li><a href="{{route('report.planDepartmentByCustomer')}}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng</a></li>
                                                </ul>
                                            </div>


                                        </div>
                                    </div>

                                    <div class="ruby-col-6">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Báo cáo tổng hợp và so sánh số liệu bán hàng</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('report.summary_sale') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo bán hàng theo từng mặt hàng</a></li>
                                                    <li><a href="{{ route('report.saleProduct') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo bán hàng theo hàng hóa</a></li>
                                                    <li><a href="{{ route('report.warrantyRepairService') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo làm dịch vụ Bảo hành - Sửa chữa - Bảo dưỡng</a></li>
                                                    <li><a href="{{route('report.compareContractByTimes')}}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo so sánh số liệu bán hàng theo khu vực chi tiết theo thời gian</a></li>
                                                    <li><a href="{{route('report.compareContractByProvince')}}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo so sánh số liệu bán hàng theo thời gian chi tiết theo khu vực</a></li>
                                                    <li><a href="{{route('report.warrantyRepairServiceByCustomer')}}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng</a></li>
                                                    {{-- <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo tiến độ hợp đồng đang thực hiện</a></li> --}}
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Báo cáo Vận chuyển</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('report.transportByStaff') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i> Báo cáo chi phí vận chuyển theo nhân viên kinh doanh</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Báo cáo chỉ tiêu kinh doanh</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('report.targetBussinessDepartment') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i> Báo cáo chỉ tiêu kinh doanh theo phòng ban</a></li>
                                                    <li><a href="{{ route('report.targetBussinessEmployee') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i> Báo cáo chỉ tiêu kinh doanh theo nhân viên</a></li>
                                                    <li><a href="{{ route('targer.reports.target_product') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i> Báo cáo giao chỉ tiêu phát triển sản phẩm</a></li>
                                                    <li><a href="{{ route('targer.reports.perform_target_product') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i> Báo cáo thực hiện chỉ tiêu phát triển sản phẩm</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Báo cáo công nợ</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 900px;">

                                <div class="ruby-row">
                                    <div class="ruby-col-6">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Báo cáo công nợ</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('saleReports.compareCustomerDebts') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Bảng đối chiếu công nợ 1 khách hàng</a></li>
                                                    <li><a href="{{ route('saleReports.customerDebtDetailByEmployee') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo tổng hợp công nợ khách hàng theo nhân viên</a></li>
                                                    <li><a href="{{ route('saleReports.customerDebtDetails') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo chi tiết công nợ KH</a></li>
                                                    <li><a href="{{ route('report.handleDebtOverDue') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo công nợ quá hạn</a></li>
                                                    <li><a href="{{ route('report.warningDebtDueDate') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Cảnh báo thu nợ đến hạn</a></li>
                                                    <li><a href="{{ route('report.handleDebtBad') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo xử lý nợ xấu</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Thông báo</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-12">
                                        <h3 class="ruby-list-heading"><a href="{{ route('product.priceUpdating') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Hàng sắp điều chỉnh tăng giá</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseInfo.arrivedNotifies') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu báo hàng về</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseInfo.prepickIndex') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh sách hàng giữ</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseInfo.expiringPrepick') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Hàng sắp hết hạn giữ</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseInfo.borrowIndex') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh sách hàng mượn</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseInfo.expiringBorrow') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Hàng sắp hết hạn mượn</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('newComboCategory.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Chương trình khuyến mại</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('bill_income_report.summarizeMoney') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Tổng hợp tiền về ngân hàng</b></a></h3>
                                        {{-- <h3 class="ruby-list-heading"><a href="#" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Thông báo công văn đến</b></a></h3> --}}
                                        <h3 class="ruby-list-heading"><a href="{{route('bill-assigns.index')}}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Thông báo hoàn thiện hồ sơ</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{route('warehouseInfo.productImportDirectDetails')}}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh sách hàng xuất nhập thẳng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('assign-department-brand.reportAssignDepartmentBrands') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b> Báo cáo phân công phòng phụ trách thương hiệu - hãng sản xuất</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('orderReport.orderReportProcess') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b> Báo cáo tiến độ đặt hàng theo nhân viên</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('handoverAcceptanceRecord.index') }}?type=for-business-staff" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b> Biên bản bàn giao nghiệm thu theo nhân viên</b></a></h3>
                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Kế hoạch</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Kế hoạch bán hàng</b></h3>
                                        <ul>
                                            <li><a href="{{ route('plan_sale_employee.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch bán hàng của nhân viên</a></li>
                                            <li><a href="{{ route('plan_sale_department.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch bán hàng của Phòng ban</a></li>
                                            <li><a href="{{ route('plan_sale_company.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch bán hàng của Công ty</a></li>

                                        </ul>
                                    </div>
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Kế hoạch phát triển thị trường</b></h3>
                                        <ul>
                                            <li><a href="{{ route('plan_market_employee.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch phát triển thị trường theo nhân viên</a></li>
                                            <li><a href="{{ route('plan_market_department.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch phát triển thị trường theo Phòng ban</a></li>
                                            <li><a href="{{ route('plan_market_company.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch phát triển thị trường theo Công ty</a></li>

                                        </ul>
                                    </div>
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Giao chỉ tiêu kinh doanh</b></h3>
                                        <ul>
                                            <li><a href="{{ route('target_business_company.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu giao chỉ tiêu kinh doanh theo phòng ban</a></li>
                                            <li><a href="{{ route('target_business_department.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu giao chỉ tiêu kinh doanh theo nhân viên</a></li>
                                            <li><a href="{{ route('targetDevelopProduct.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu giao chỉ tiêu phát triển sản phẩm</a></li>

                                        </ul>
                                    </div>
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Phiếu phân chia thị trường</b></h3>
                                        <ul>
                                            <li><a href="{{ route('division_market_department.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu phân chia thị trường theo phòng ban</a></li>
                                            <li><a href="{{ route('division_market_employee.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu phân chia thị trường theo nhân viên</a></li>

                                        </ul>
                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Bàn giao công việc</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        {{-- <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Phiếu bàn giao công việc kinh doanh</b></h3> --}}
                                        <ul>
                                            <li><a href="{{ route('handOverWork.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu bàn giao công việc kinh doanh</a></li>
                                        </ul>
                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                    </ul>
                </div>
                <span class="ruby-dropdown-toggle"></span>
            </li>
            {{-- Kế toán --}}
            <li class="ruby-menu-mega-blog"><a href="#">Kế toán</a>
                <div style="height: 700px" class="">
                    <ul class="ruby-menu-mega-blog-nav">
                        <li class="ruby-active-menu-item"><a href="#">Quản lý giá - CTKM</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i><b>Giá bán</b></h3>
                                        <ul>
                                            <li><a href="{{ route('service_config_price.edit') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Cập nhật nhanh giá dịch vụ</a></li>
                                            <li><a href="{{ route('PriceCalculate.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu tính giá hàng hóa</a></li>
                                            <li><a href="{{ route('products.editPrices') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Cập nhật giá nhanh</a></li>
                                            <li><a href="{{ route('manufactureExpectPrice.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Cập nhật giá theo hãng</a></li>
                                            <li><a href="{{ route('priceLog.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Nhật ký cập nhật giá</a></li>
                                            <li><a href="{{ route('product.expectedPrices') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Trạng thái cập nhật giá</a></li>
                                            <li><a href="{{ route('product.priceUpdating') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hàng sắp điều chỉnh tăng giá</a></li>
                                            <li><a href="{{ route('newComboCategory.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Chương trình khuyến mại</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        {{-- <h3 class="ruby-list-heading"><a href="#" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Giá thành sản xuất</b></a></h3> --}}
                                        {{-- <a href="#"><b><i class="fa fa-angle-right mr-1"></i>Giá thành sản xuất</b></a> --}}
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Khai báo đầu kỳ</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Khai báo đầu kỳ</b></h3>
                                        <ul>

                                            <li><a href="{{ route('beginningAccountingStock.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Khai báo tồn hàng đầu kì</a></li>
                                            <li><a href="{{ route('declareDebtBeginning.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Khai báo đầu kỳ công nợ</a></li>
                                            <li><a href="{{ route('declareDebtSupplierBeginning.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Khai báo đầu kỳ công nợ nhà cung cấp</a></li>
                                        </ul>
                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Kết chuyển cuối kỳ</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <h3 class="ruby-list-heading"><b><a href="{{route('closing_entries.index')}}"><i class="fa fa-angle-right mr-1"></i>Kết chuyển chi phí phải trả</a></b></h3>
                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Quản lý tiền</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i><b>Thanh toán tiền mặt</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('bill_income.index') }}?_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu thu</a></li>
                                                    <li><a href="{{ route('bill_payment.index') }}?_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu chi</a></li>
                                                    <li><a href="{{ route('bill_income_report.index') }}?_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu báo có</a></li>
                                                    <li><a href="{{ route('bill_payment_authorization.index') }}?_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu ủy nhiệm chi</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i><b>Đề nghị</b></h3>
                                                <ul>
                                                    <li><a href="{{route('bill_income_request.index')}}?_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đề nghị thu tiền</a></li>
                                                    <li><a href="{{route('bill_payment_request.index')}}?_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đề nghị thanh toán</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Hàng hoá - Dịch vụ - Vận chuyển</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 570px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Nhập hàng</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('orderImportRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp chi phí nhập khẩu</a></li>
                                                    <li><a href="{{ route('productImportRequest.all') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu nhập hàng</a></li>
                                                    <li><a href="{{ route('warehouseImportRequest.all') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đề nghị nhập kho</a></li>
                                                    <li><a href="{{ route('warehouseImport.all') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu nhập kho</a></li>
                                                    <li><a href="{{ route('productImport.all') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu nhập hàng</a></li>
                                                    <li><a href="{{ route('inventoryImport.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu nhập hàng điều chỉnh kiểm kê</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Xuất hàng</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('productExportRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu xuất hàng</a></li>
                                                    <li><a href="{{ route('warehouseExportRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đề nghị xuất kho</a></li>
                                                    <li><a href="{{ route('warehouseExport.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu xuất kho</a></li>
                                                    <li><a href="{{ route('productExport.all') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu xuất hàng</a></li>
                                                    <li><a href="{{ route('productTransferRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu chuyển hàng</a></li>
                                                    <li><a href="{{ route('inventoryExport.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu xuất hàng điều chỉnh kiểm kê</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Mượn hàng</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('warehouseInfo.borrowIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách hàng mượn</a></li>
                                                    <li><a href="{{ route('warehouseInfo.accountingExpiringBorrow') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hàng sắp hết hạn mượn</a></li>
                                                    @if (auth()->user()->can('Kế toán kho'))
                                                    <li><a href="{{ route('borrowExportRequest.forAccounting') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu xuất hàng mượn</a></li>
                                                    @endif
                                                    <li><a href="{{ route('borrowExport.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu xuất hàng mượn</a></li>
                                                    <li><a href="{{ route('borrowSellRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu xuất bán hàng mượn</a></li>
                                                    <li><a href="{{ route('borrowSell.index') }}?_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu xuất bán hàng mượn</a></li>
                                                    <li><a href="{{ route('borrowExtendRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu gia hạn hàng mượn</a></li>
                                                </ul>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="ruby-col-4">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Giữ hàng</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('warehouseInfo.prepickIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách hàng giữ</a></li>
                                                    <li><a href="{{ route('warehouseInfo.accountingExpiringPrepick') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hàng sắp hết hạn giữ</a></li>
                                                    <li><a href="{{ route('productPrepickRequest.all') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu xuất giữ</a></li>
                                                    <li><a href="{{ route('warehousePrepickRequest.all') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu xuất giữ</a></li>
                                                    <li><a href="{{ route('prepickExtendRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu gia hạn hàng giữ</a></li>
                                                    <li><a href="{{ route('prepickCancelRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu hủy hàng giữ</a></li>
                                                    <li><a href="{{ route('prepickCancel.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu hủy hàng giữ</a></li>
                                                    <li><a href="{{route('accountingPrepickCancel.index')}}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu huỷ hàng giữ kế toán</a></li>
                                                    <li><a href="{{ route('PrepickTransfer2.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu Yêu cầu điều chuyển hàng giữ</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Điều chuyển</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('productTransfer.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu điều chuyển hàng</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Tách - ghép</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('splitExportRequest.all') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu xuất tách</a></li>
                                                    <li><a href="{{ route('joinExportRequest.all') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu xuất ghép</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Báo cáo hàng tồn kho</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('warehouseReport.accountingStockCard') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Sổ chi tiết vật tư</a></li>
                                                    <li><a href="{{ route('warehouseReport.accountingWarehouseProductReport') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo tồn hàng theo mặt hàng</a></li>
                                                    <li><a href="{{ route('warehouseReport.accountingMultiWarehouseReport') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo tồn hàng theo kho</a></li>
                                                    <li><a href="{{ route('warehouseReport.accountingChangeSummaryReport') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp xuất nhập tồn</a></li>
                                                    <li><a href="{{ route('warehouseReport.longStockReport') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hàng tồn lâu</a></li>
                                                    <li><a href="{{route('warehouseInfo.productImportDirectDetails')}}"><i class="fa fa-long-arrow-right mr-1"></i>Báo cáo tồn hàng nhập xuất thẳng</a></li>
                                                </ul>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="ruby-col-4">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Bán Dịch vụ</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('WrAccountingServiceRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu hạch toán dịch vụ - HDDV</a></li>
                                                    <li><a href="{{ route('WrAccountingService.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu hạch toán dịch vụ - HDDV</a></li>
                                                    <li><a href="{{route('serviceAccountingRequest.index')}}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu hạch toán dịch vụ - HĐBH</a></li>
                                                    <li><a href="{{ route('serviceAccounting.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu hạch toán dịch vụ - HĐBH</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Mua dịch vụ</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('buyServiceAccountingRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu hạch toán mua dịch vụ</a></li>
                                                    <li><a href="{{ route('buyServiceAccounting.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hạch toán mua dịch vụ</a></li>
                                                </ul>
                                            </div>

                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Vận chuyển</b></h3>
                                                <ul>
                                                    @if (auth()->user()->can('Hạch toán chuyến xe chở hàng'))
                                                    <li><a href="{{ route('deliveryTrip.index') }}?type=waiting"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Chuyến xe chở hàng chờ hạch toán</a></li>
                                                    @endif
                                                    @if (auth()->user()->can('Hạch toán chuyến xe khác'))
                                                    <li><a href="{{ route('otherDeliveryTrip.index') }}?type=waiting"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Chuyến xe khác chờ hạch toán</a></li>
                                                    @endif
                                                    <li><a href="{{ route('delivery-trip-accounting.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu hạch toán chuyến xe chở hàng</a></li>
                                                    <li><a href="{{ route('other-delivery-trip-accounting.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu hạch toán chuyến xe khác</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li><a href="#">Kế toán bán hàng</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Quyết toán</b></h3>
                                        <ul>
                                            <li><a href="{{route('monthlyCommissionAccountingRequest.index')}}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu hạch toán hoa hồng tháng</a></li>
                                            <li><a href="{{route('settlementContract.index')}}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Quyết toán hợp đồng</a></li>
                                            <li><a href="{{route('bill_commission_settlement_months.index')}}?_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Quyết toán Thưởng năng suất tháng</a></li>
                                            <li><a href="{{route('bill_commission_settlement_quarters.index')}}?_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Quyết toán thưởng năng suất quý</a></li>
                                            <li><a href="{{route('bill_bonus_business.index')}}?_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu tính thưởng kết quả kinh doanh</a></li>
                                        </ul>
                                    </div>
                                    <div class="ruby-col-3">
                                        <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Báo cáo bán hàng</b></h3>
                                        <ul>
                                            <li><a href="{{route('report.summary_sale')}}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo tổng hợp bán hàng</a></li>
                                            <li><a href="{{ route('report.commission_settlement_quarter') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Bảng tổng hợp thu nhập từ bán hàng</a></li>
                                            <li><a href="{{ route('report.analysisProfitContract') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo phân tích lãi/lỗ theo HTHT hợp đồng</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li><a href="#">Kế toán Công nợ</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Khách hàng</b></h3>
                                        <ul>
                                            <li><a href="{{route('account-detail.index')}}?type=customer"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Sổ chi tiết công nợ phải thu khách hàng</a></li>
                                            <li><a href="{{route('account-detail.balance-debt')}}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Bảng cân đối phát sinh công nợ khách hàng</a></li>
                                            <li><a href="{{route('report_limit_debts.index')}}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo hạn mức công nợ khách hàng</a></li>
                                            <li><a href="{{ route('declareDebtBeginning.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Công nợ đầu kỳ theo khách hàng - hợp đồng</a></li>
                                            <li><a href="{{ route('DeclareLimitDebt.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Khai báo hạn mức công nợ KH</a></li>
                                        </ul>
                                    </div>
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Nhà cung cấp</b></h3>
                                        <ul>
                                            <li><a href="{{route('account-detail.index')}}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Sổ chi tiết công nợ phải trả nhà cung cấp</a></li>

                                            <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Bảng cân đối phát sinh công nợ nhà cung cấp</a></li>
                                        </ul>
                                    </div>
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Nhân viên</b></h3>
                                        <ul>
                                            <li><a href="{{ route('account-detail.listDetailDebtEmployee') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Sổ chi tiết công nợ nhân viên</a></li>
                                            <li><a href="{{ route('account-detail.balance-debt-employee') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Bảng cân đối phát sinh công nợ nhân viên</a></li>
                                            <li><a href="{{route('report_limit_debts.index')}}?type=employee"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo hạn mức công nợ nhân viên</a></li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Điều chỉnh công nợ</b></h3>
                                        <ul>
                                            <li><a href="{{route('bill_adjust_dept_request.index')}}?_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu điều chỉnh công nợ</a></li>
                                            <li><a href="{{route('additionAccountingRequest.index')}}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu hạch toán bổ sung</a></li>
                                        </ul>
                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Sổ tổng hợp</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        {{--  <h3 class="ruby-list-heading"><a href="{{route('bill_adjust_dept.index')}}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu kế toán</b></a></h3>  --}}
                                        <h3 class="ruby-list-heading"><a href="{{route('bill_adjust_dept.index')}}?_type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu kế toán</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{route('bill_profits.index')}}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu tính lãi</b></a></h3>  --}}
                                        <h3 class="ruby-list-heading"><a href="{{route('bill_profits.index')}}?_type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu tính lãi</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('account-detail.account-detail-book') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Sổ chi tiết các tài khoản</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="#" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Sổ nhật ký chung</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="#" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo tổng hợp tiền vay</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="#" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Tổng hợp các khê ước đến hạn và quá hạn</b></a></h3>  --}}
                                    </div>
                                </div>
                                {{--  <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo tài chính</b></h3>
                                        <ul>
                                            <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Bảng cân đối phát sinh các tài khoản</a></li>
                                            <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Bảng cân đối kế toán</a></li>
                                            <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo kết quả hoạt động kinh doanh</a></li>
                                            <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo lưu chuyển tiền tệ</a></li>
                                            <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Thuyết minh báo cáo tài chính</a></li>
                                        </ul>
                                    </div>
                                </div>  --}}

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="{{ route('accountingInfo.activities') }}">Hoạt động kế toán</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        {{--  <li>
                            <a href="#">Kết chuyển cuối kỳ</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{route('closing_entries.index')}}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Kết chuyển chi phí phải trả</b></a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>  --}}
                        {{--  <li>
                            <a href="#">Quản lý vận chuyển</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{route('deliveryTrip.index')}}?type=accounting" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Chuyến xe chở hàng</b></a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>  --}}
                        <li>
                            <a href="#">Kiểm kê</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><b>Theo vị trí</b></h3>
                                        <ul>
                                            <li><a href="{{ route('positionInventory.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch kiểm kê theo vị trí</a></li>
                                            <li><a href="{{ route('selfInventoryRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch kiểm kê theo hàng hóa</a></li>
                                            <li><a href="{{ route('selfInventoryRequestAll.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch tổng kiểm kê hàng hóa</a></li>
                                            <li><a href="{{ route('inventoryAuditReport.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Biên bản xử lý hàng thừa, thiếu sau kiểm kê</a></li>
                                            {{--  <li><a href="{{ route('positionInventory.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch kiểm kê theo vị trí</a></li>  --}}
                                            {{--  <li><a href="{{ route('positionInventoryResult.index') }}?type=wait-approve-result"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu kiểm kê theo vị trí chờ duyệt kết quả</a></li>  --}}
                                        </ul>
                                    </div>
                                </div>
                                {{--  <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><b>Theo hàng hóa</b></h3>
                                        <ul>
                                            <li><a href="{{ route('selfInventoryRequestAll.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp - Kế hoạch tổng kiểm kê hàng hóa</a></li>
                                            <li><a href="{{ route('selfInventoryRequestAll.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch tổng kiểm kê hàng hóa</a></li>

                                            <li><a href="{{ route('selfInventoryRequest.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch kiểm kê theo hàng hóa</a></li>
                                            <li><a href="{{ route('self_inventory.index') }}?type=wait-approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu kiểm kê theo hàng hóa chờ duyệt kết quả</a></li>
                                            <li><a href="{{ route('inventoryAuditReport.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Biên bản xử lý hàng thừa, thiếu sau kiểm kê</a></li>
                                        </ul>
                                    </div>
                                </div>  --}}
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                    </ul>
                </div>
                <span class="ruby-dropdown-toggle"></span>
            </li>

            {{-- Kho --}}
            <li class="ruby-menu-mega-blog">
                <a href="#">Kho</a>
                <div style="height: 700px;" class="">
                    <ul class="ruby-menu-mega-blog-nav">
                        <li class="ruby-active-menu-item">
                            <a href="#">Tồn kho đầu kỳ</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{route('beginningStock.index')}}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Khai báo tồn kho đầu kỳ</b></a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Nhập kho</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseImportRequest.all') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu đề nghị nhập kho</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('warehouseImportRequest.forWarehouse') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Đề nghị nhập kho cần duyệt</b></a></h3>  --}}

                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseImport.all') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu nhập kho</b></a></h3>
                                        {{-- <h3 class="ruby-list-heading"><a href="{{ route('warehouseImport.all') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu nhập lại (sai link)</b></a></h3> --}}
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('warehouseImport.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu nhập kho đã tạo</b></a></h3>  --}}

                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseReImport.all') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu nhập lại điều chỉnh sai số liệu</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('warehouseReImport.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu nhập điều chỉnh</b></a></h3>  --}}

                                        {{-- <h3 class="ruby-list-heading"><a href="{{ route('inventoryImport.all') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Tổng hợp Phiếu nhập điều chỉnh kiểm kho</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('inventoryImport.forApprover') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu nhập điều chỉnh kiểm kho</b></a></h3> --}}

                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseInventoryImport.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu nhập kho điều chỉnh kiểm kê</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('warehouseInventoryImport.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Nhập kho điều chỉnh kiểm kê</b></a></h3>  --}}

                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseImport.discrepancy') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu nhập kho chờ báo thừa, thiếu</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseImport.excShortage.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu báo hàng thừa, thiếu nhập kho</b></a></h3>
                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Xuất kho</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseExportRequest.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu đề nghị xuất kho</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('warehouseExportRequest.forWarehouse') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Đề nghị xuất kho cần duyệt</b></a></h3>  --}}

                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseExport.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu xuất kho</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('warehouseExport.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu xuất kho</b></a></h3>  --}}

                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseReExport.all') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu xuất điều chỉnh sai số liệu</b></a></h3>
                                        {{-- <h3 class="ruby-list-heading"><a href="{{ route('inventoryExport.forApprover') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu xuất điều chỉnh kiểm kho</b></a></h3> --}}

                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseInventoryExport.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu xuất kho điều chỉnh kiểm kê</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('warehouseInventoryExport.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Xuất kho điều chỉnh kiểm kê</b></a></h3>  --}}

                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Điều chuyển</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseTransfer.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Điều chuyển kho</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('positionTransfer.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Điều chuyển vị trí</b></a></h3>  --}}
                                        <h3 class="ruby-list-heading"><a href="{{ route('positionTransfer.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu điều chuyển vị trí</b></a></h3>
                                    </div>
                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Kiểm kho</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><b>Theo vị trí</b></a></h3>
                                        <ul>
                                            <li><a href="{{ route('positionInventoryResult.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kiểm kê theo vị trí</a></li>
                                            <li><a href="{{ route('self_inventory.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kiểm kê theo hàng hóa</a></li>
                                            {{--  <li><a href="{{ route('positionInventoryResult.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kiểm kê theo vị trí</a></li>  --}}
                                            {{-- <li><a href="{{ route('positionInventoryResult.index') }}?type=wait-approve-result"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kiểm kê theo vị trí chờ duyệt kết quả</a></li> --}}
                                        </ul>

                                        {{-- <h3 class="ruby-list-heading"><a href="{{ route('accountingInventory.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Kiểm kho kế toán</b></a></h3> --}}
                                    </div>
                                </div>
                                {{--  <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><b>Theo hàng hóa</b></a></h3>
                                        <ul>
                                            <li><a href="{{ route('self_inventory.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hơp - Kiểm kê theo hàng hóa</a></li>
                                            <li><a href="{{ route('self_inventory.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kiểm kê theo hàng hóa</a></li>
                                        </ul>
                                    </div>
                                </div>  --}}

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Báo cáo kho</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseReport.stockCard') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Thẻ kho</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseReport.stockCardDetail') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo tồn kho chi tiết theo mặt hàng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseReport.stockGeneralProduct') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo tồn kho tổng hợp theo mặt hàng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseReport.stockLocationProduct') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo tồn kho theo vị trí</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseReport.stockWareshouseProduct') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo tồn theo kho</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseReport.changeSummaryReport') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Tổng hợp xuất nhập tồn</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseReport.selfInventoryReport') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo hàng thừa thiếu sau tổng kiểm kê hàng hóa</b></a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="{{ route('warehouseInfo.activities') }}">Hoạt động kho</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                            </div>
                        </li>
                        <li>
                            <a href="{{ route('warehouse.forActivities') }}">Theo dõi theo kho</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                            </div>
                        </li>

                        <li>
                            <a href="#">Vận chuyển - Bốc xếp</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 700px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('deliveryTrip.all') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Chuyến xe chở hàng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('otherDeliveryTrip.all') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Chuyến xe khác</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('deliveryContract.all') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Hợp đồng vận chuyển</b></a></h3>  --}}
                                        {{-- <h3 class="ruby-list-heading"><a href="{{ route('deliveryPaymentRequest.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Đề nghị thanh toán CPVC</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('deliveryPaymentRequest.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Tổng hợp đề nghị thanh toán CPVC</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('employeeDeliveryPayment.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Đề nghị thanh toán CPVC theo nhân viên</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('employeeDeliveryPayment.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Tổng hợp đề nghị thanh toán CPVC theo nhân viên</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('otherDeliveryPaymentRequest.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Đề nghị thanh toán CPVC khác</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('otherDeliveryPaymentRequest.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Tổng hợp đề nghị thanh toán CPVC khác</b></a></h3> --}}
                                    </div>
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i>Báo cáo bốc xếp</h3>
                                        <ul>
                                            <li><a href="{{ route('arrangeGood.reportArrangeGoodBySupplier') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo cẩu hàng bốc xếp theo nhà cung cấp</a></li>
                                            <li><a href="{{ route('arrangeGood.reportArrangeGoodByEmployee') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo cẩu hàng bốc xếp theo nhân viên</a></li>
                                            <li><a href="{{ route('arrangeGood.reportArrangeGoodByEmployeeDetail') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo chi tiết cẩu hàng bốc xếp theo nhân viên</a></li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i>Vận chuyển với NCC</h3>
                                        <ul>
                                            <li><a href="{{ route('DeliveryQuotation.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh mục mẫu báo giá vận chuyển</a></li>
                                            <li><a href="{{ route('price-list-valid-delivery.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Bảng giá hiệu lực vận chuyển</a></li>
                                            {{-- <li><a href="{{ route('DeliveryCostSummary.forApprover') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp giá đề xuất cần duyệt</a></li> --}}
                                            <li><a href="{{ route('DeliveryCostSummary.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp giá vận chuyển đề xuất</a></li>
                                            <li><a href="{{ route('deliveryContract.all') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hợp đồng vận chuyển</a></li>
                                            {{--  <li><a href="{{ route('deliveryContract.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hợp đồng vận chuyển đã tạo</a></li>  --}}
                                        </ul>
                                    </div>
                                </div>

                                <div class="ruby-row">
                                    <div class="ruby-col-4">

                                        <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i>Báo cáo vận chuyển</h3>
                                        <ul>
                                            {{-- <li><a href="{{ route('report.contractDelivery') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo vận chuyển theo hợp đồng</a></li>
                                            <li><a href="{{ route('report.employeeDelivery') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo vận chuyển theo nhân viên</a></li>
                                            <li><a href="{{ route('report.supplierDelivery') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo vận chuyển theo NCC</a></li> --}}
                                            <li><a href="{{ route('report.transportByDriver') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo tổng hợp chi phí vận chuyển theo lái xe</a></li>
                                            <li><a href="{{ route('report.detailTransportByDriver') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo chi tiết chi phí vận chuyển theo lái xe</a></li>
                                            <li><a href="{{ route('report.detailEffectiveByDriver') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i> Báo cáo chi tiết hiệu quả gộp theo chuyến xe</a></li>
                                            <li><a href="{{ route('report.detailEffectiveTransportByDriver') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i> Báo cáo hiệu quả gộp xe vận tải</a></li>
                                            <li><a href="{{ route('report.transportByStaff') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i> Báo cáo chi phí vận chuyển theo nhân viên kinh doanh</a></li>
                                            <li><a href="{{ route('report.detailTripReport') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i> Báo cáo chi tiết chuyến xe</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                    </ul>
                </div>
                <span class="ruby-dropdown-toggle"></span>
            </li>

            {{-- Đại diện hãng --}}
            <li class="ruby-menu-mega-blog">
                <a href="#" title="Mua hàng">Mua hàng</a>
                <div style="height: 900px;" class="">
                    <ul class="ruby-menu-mega-blog-nav">
                        <li class="ruby-active-menu-item">
                            <a href="#">Hàng tạm - Hỏi giá</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        @if (auth()->user()->can('Duyệt hàng tạm'))
                                        <h3 class="ruby-list-heading"><a href="{{ route('TmpProductRequest.index') }}?type=approve" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu duyệt hàng tạm</b></a></h3>
                                        @endif
                                        <h3 class="ruby-list-heading"><a href="{{ route('tmpProductIndex') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh sách hàng tạm</b></a></h3>
                                        @if (auth()->user()->can('Tổng hợp đặt hàng'))
                                        <h3 class="ruby-list-heading"><a href="{{ route('PriceAskingRequest.index') }}?type=approve" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu hỏi giá</b></a></h3>
                                        @endif
                                        <h3 class="ruby-list-heading"><a href="#" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu tính giá</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('PriceCalculateRequest.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu tính giá đã tạo</b></a></h3>  --}}
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Tiếp nhận đặt hàng</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('rootOrderRequest.index') }}?_type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu đặt hàng</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('rootOrderRequest.index') }}?_type=for-approved" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Yêu cầu đặt hàng cần duyệt</b></a></h3>  --}}
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Nhập khẩu</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Mua hàng nhập khẩu</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('orderRequest2.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu đặt hàng nhập khẩu</a></li>
                                                    <li><a href="{{ route('orderNotification2.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Luồng mua nhập khẩu</a></li>
                                                    <li><a href="{{ route('orderNotification2.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Luồng mua nhập khẩu cần tổng hợp</a></li>
                                                    <li><a href="{{ route('orderSummary2.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đơn hỏi hàng - PO</a></li>
                                                    <li><a href="{{ route('purchaseInvoice.ofSupplier') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>PI theo NCC</a></li>
                                                    <li><a href="{{ route('purchaseInvoice.index') }}?_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp PI</a></li>
                                                    <li><a href="{{ route('buyContract2.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hợp đồng mua hàng</a></li>
                                                    <li><a href="{{ route('buyContract2.index') }}?type=annex_addition"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung hợp đồng mua hàng</a></li>
                                                    <li><a href="{{ route('buyContractAnnex2.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm hợp đồng mua hàng</a></li>
                                                    <li><a href="{{ route('invoice2.index') }}?_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách Invoice</a></li>
                                                    <li><a href="{{ route('customDeclaration.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách tờ khai hải quan</a></li>
                                                    <li><a href="{{ route('productArrivedNotify2.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách báo hàng về</a></li>
                                                    <li><a href="{{ route('orderImportRequest.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách phiếu tổng hợp chi phí nhập khẩu</a></li>
                                                    {{-- <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu nhập hàng đã tạo</a></li> --}}
                                                </ul>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i>Vận chuyển quốc tế</h3>
                                                <ul>
                                                    <li><a href="{{ route('delivery_international_requests.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách phiếu yêu cầu vận chuyển quốc tế</a></li>
                                                    {{--  <li><a href="{{ route('delivery_international_requests.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu vận chuyển quốc tế đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('delivery_international_general.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp giá vận chuyển quốc tế</a></li>
                                                    {{--  <li><a href="{{ route('delivery_international_general.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp giá vận chuyển quốc tế chờ duyệt</a></li>  --}}
                                                    {{--  <li><a href="{{ route('delivery_international_general.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp giá vận chuyển quốc tế đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('delivery_international_order.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách đơn hàng vận chuyển quốc tế</a></li>
                                                    {{--  <li><a href="{{ route('delivery_international_order.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đơn hàng vận chuyển quốc tế đã tạo</a></li>  --}}
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i>Bảo hiểm</h3>
                                                <ul>
                                                    <li><a href="{{ route('insurance.principleContract.index', ['type' => 'all']) }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>HĐNT mua bảo hiểm</a></li>
                                                    {{--  <li><a href="{{ route('insurance.principleContract.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>HĐNT mua bảo hiểm đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('insurance.principleRequest.index', ['type' => 'all']) }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu bảo hiểm</a></li>
                                                    {{--  <li><a href="{{ route('insurance.principleRequest.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu bảo hiểm đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('insurance.principleForm.index', ['type' => 'all']) }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp đơn bảo hiểm</a></li>
                                                    {{--  <li><a href="{{ route('insurance.principleForm.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đơn bảo hiểm đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('insurance.principleFormAfter.index', ['type' => 'all']) }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp phiếu báo sau</a></li>
                                                    {{--  <li><a href="{{ route('insurance.principleFormAfter.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu báo sau đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('insurance.principleAdditional.index', ['type' => 'all']) }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp phục lục bổ sung</a></li>
                                                    {{--  <li><a href="{{ route('insurance.principleAdditional.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phục lục bổ sung đã tạo</a></li>  --}}
                                                    <li><a href="{{ route('insurance.principleAccountingRequest.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp phiếu yêu cầu hạch toán mua dịch vụ</a></li>

                                                </ul>
                                            </div>

                                            {{--  <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i>Invoice</h3>
                                                <ul>
                                                    <li><a href="{{ route('invoice2.index') }}?_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách Invoice</a></li>
                                                    <li><a href="{{ route('invoice2.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Invoice đã tạo</a></li>
                                                </ul>
                                            </div>  --}}

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Mua trong nước theo hãng</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Luồng đi mua hàng</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('inlandOrderRequestNew.index') }}?type=2"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu đặt hàng trong nước theo hãng</a></li>
                                                    <li><a href="{{ route('inlandOrderNotificationNew.index') }}?type=2&_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Luồng mua trong nước theo hãng</a></li>
                                                    <li><a href="{{ route('inlandOrderSummaryNew.index') }}?type=firm&_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đơn hỏi hàng - PO</a></li>
                                                    <li><a href="{{ route('inlandPurchaseInvoice.index') }}?type=firm&_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách PI</a></li>
                                                    <li><a href="{{ route('inlandPurchaseInvoice.ofSupplier') }}?type=firm"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>PI theo NCC</a></li>
                                                    <li><a href="{{ route('ruleInlandBuyContract.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hợp đồng nguyên tắc</a></li>
                                                    <li><a href="{{ route('inlandBuyContractNew.index') }}?type=rule_contract&_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đơn hàng nguyên tắc</a></li>
                                                    <li><a href="{{ route('inlandBuyContractNew.index') }}?type=firm&_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hợp đồng mua hàng</a></li>
                                                    <li><a href="{{ route('inlandProductArrivedNew.index') }}?type=firm&_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu báo hàng về</a></li>
                                                </ul>
                                            </div>

                                        </div>
                                    </div>

                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Mua trong nước tự do</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Luồng đi mua hàng</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('inlandOrderRequestNew.index') }}?type=1"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu đặt hàng trong nước tự do</a></li>
                                                    <li><a href="{{ route('inlandOrderNotificationNew.index') }}?type=1&_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp luồng mua trong nước tự do</a></li>
                                                    <li><a href="{{ route('inlandOrderSummaryNew.index') }}?type=free&_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách đơn hỏi hàng - PO</a></li>
                                                    <li><a href="{{ route('inlandPurchaseInvoice.ofSupplier') }}?type=free"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách PI theo NCC</a></li>
                                                    <li><a href="{{ route('inlandPurchaseInvoice.index') }}?type=free&_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách PI</a></li>
                                                    <li><a href="{{ route('inlandBuyContractNew.index') }}?type=free&_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp hợp đồng mua hàng</a></li>
                                                    <li><a href="{{ route('inlandProductArrivedNew.index') }}?type=free&_type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách phiếu báo hàng về</a></li>

                                                    {{--  <li><a href="{{ route('inlandOrderNotificationNew.index') }}?type=1"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Luồng mua trong nước tự do cần tổng hợp</a></li>  --}}
                                                </ul>
                                            </div>

                                        </div>
                                    </div>

                                </div>

                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Mua ngoài</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Yêu cầu mua</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('inlandOrderRequest.forBuyer') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách yêu cầu đặt hàng mua ngoài</a></li>
                                                    <li><a href="{{ route('inlandBuyContract.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách hợp đồng mua hàng ngoài</a></li>
                                                    <li><a href="{{ route('productArrivedNotify.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách phiếu báo hàng về</a></li>
                                                    {{--  <li><a href="{{ route('inlandOrderRequest.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu đặt hàng mua ngoài chờ duyệt</a></li>  --}}
                                                    {{--  <li><a href="{{ route('inlandOrderRequest.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu đặt hàng mua ngoài đã tạo</a></li>  --}}
                                                </ul>
                                            </div>
                                            {{--  <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Hợp đồng mua hàng ngoài</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('inlandBuyContract.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách hợp đồng mua hàng ngoài</a></li>
                                                    <li><a href="{{ route('inlandBuyContract.index') }}?type=approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hợp đồng mua hàng ngoài chờ duyệt</a></li>
                                                    <li><a href="{{ route('inlandBuyContract.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hợp đồng mua hàng ngoài đã tạo</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Phụ lục hợp đồng mua</b></h3>
                                                <ul>
                                                    <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách phụ lục bổ sung hợp đồng mua hàng</a></li>
                                                    <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung hợp đồng mua hàng chờ duyệt</a></li>
                                                    <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung hợp đồng mua hàng đã tạo</a></li>
                                                    <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách phụ lục giảm hợp đồng mua hàng</a></li>
                                                    <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm hợp đồng mua hàng chờ duyệt</a></li>
                                                    <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm hợp đồng mua hàng đã tạo</a></li>
                                                </ul>
                                            </div>  --}}
                                        </div>
                                    </div>

                                    {{--  <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><i class="fa fa-angle-right mr-1"></i>Hàng về</h3>
                                                <ul>
                                                    <li><a href="{{ route('productArrivedNotify.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách phiếu báo hàng về</a></li>
                                                    <li><a href="{{ route('productArrivedNotify.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu báo hàng về đã tạo</a></li>
                                                    <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu nhập hàng đã tạo</a></li>
                                                </ul>
                                            </div>

                                        </div>
                                    </div>  --}}
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Mua dịch vụ</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('buyServiceRequest.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu mua dịch vụ</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('buyServiceRequest.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Yêu cầu mua dịch vụ đã tạo</b></a></h3>  --}}
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('buyServiceRequest.index') }}?type=for-approve" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Yêu cầu mua dịch vụ chờ duyệt</b></a></h3>  --}}
                                        <h3 class="ruby-list-heading"><a href="{{ route('buyServiceContract.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Hợp đồng mua dịch vụ</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('buyServiceContract.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Hợp đồng mua dịch vụ đã tạo</b></a></h3>  --}}
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('buyServiceContract.index') }}?type=for-approve" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Hợp đồng mua dịch vụ chờ duyệt</b></a></h3>  --}}
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('buyServiceAccountingRequest.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Yêu cầu hạch toán mua dịch vụ đã tạo</b></a></h3>  --}}
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li>
                            <a href="#">Hãng bảo hành</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('firmWarrantyRequest.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu cầu hãng bảo hành</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('firmWarrantyRequest.index') }}?type=for-approved" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Yêu cầu hãng bảo hành chờ duyệt</b></a></h3>  --}}
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('firmWarrantyRequest.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Yêu cầu hãng bảo hành đã tạo</b></a></h3>  --}}
                                        <h3 class="ruby-list-heading"><a href="{{ route('firmWarranty.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Thư yêu cầu bảo hành</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('firmWarranty.index') }}?type=for-approved" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Thư yêu cầu bảo hành chờ duyệt</b></a></h3>  --}}
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('firmWarranty.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Thư yêu cầu bảo hành</b></a></h3>  --}}
                                        <h3 class="ruby-list-heading"><a href="{{ route('firmWarrantyConfirm.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu xác nhận bảo hành</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('firmWarrantyConfirm.index') }}?type=for-approved" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu xác nhận bảo hành chờ duyệt</b></a></h3>  --}}
                                        {{--  <h3 class="ruby-list-heading"><a href="{{ route('firmWarrantyConfirm.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu xác nhận bảo hành đã tạo</b></a></h3>  --}}
                                        <h3 class="ruby-list-heading"><a href="{{ route('firmWarrantyConfirm.summaryReturnWarranty') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Tổng hợp tình trạng trả hàng bảo hành</b></a></h3>

                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Xử lý hàng thừa - thiếu</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('warehouseImport.excShortage.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu báo hàng thừa thiếu nhập kho</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('inventory.discrepancy.summaryReturnProduct') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Tình trạng trả hàng thiếu nhập kho</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="#" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu báo hàng thừa thiếu nhập kho chờ duyệt</b></a></h3>  --}}
                                        <h3 class="ruby-list-heading"><a href="{{ route('inventory.discrepancy.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu xử lý hàng thiếu nhập kho</b></a></h3>
                                        {{--  <h3 class="ruby-list-heading"><a href="#" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b> Phiếu xử lý hàng thiếu nhập kho đã tạo</b></a></h3>  --}}

                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Phân công nhiệm vụ</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Phân công nhiệm vụ</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('assign-department-brand.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phân công phòng phụ trách thương hiệu - hãng sản xuất</a></li>
                                                    <li><a href="{{ route('assign.employee.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phân công người phụ trách thương hiệu - hãng sản xuất</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Báo cáo</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Báo cáo duyệt giá</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('inlandOrderRequest.reportForBuyerRequest') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo tổng hợp duyệt giá hàng mua ngoài</a></li>
                                                    <li><a href="{{ route('inlandOrderRequest.reportForBuyer') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo chi tiết duyệt giá hàng mua ngoài</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Báo cáo mua hàng</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('orderReport.productConfirmWarranty') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo hàng đã xác nhận bảo hành</a></li>
                                                    <li><a href="{{ route('orderReport.warningProductDelivery') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Cảnh báo hàng cần giao</a></li>
                                                    <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Cảnh báo hợp đồng đến hạn thanh toán</a></li>
                                                    <li><a href="{{ route('orderReport.importProductSale') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo doanh số nhập mua hàng</a></li>
                                                    <li><a href="{{ route('orderReport.orderProductSale') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo doanh số đặt hàng nhà cung cấp</a></li>
                                                    <li><a href="{{ route('orderReport.changeImportPrice') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo biến động giá nhập mua</a></li>
                                                    <li><a href="{{ route('orderReport.costImport') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo chi phí đặt hàng theo hợp đồng</a></li>
                                                    <li><a href="{{ route('orderReport.fastDelivery') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách cần hạch toán chi phí vận chuyển nhanh</a></li>
                                                    <li><a href="{{ route('orderReport.productByManufacture') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo danh sách hàng hóa theo hãng sản xuất</a></li>
                                                    <li><a href="{{ route('orderReport.orderReportProcess') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo tiến độ đặt hàng theo nhân viên</a></li>
                                                    <li><a href="{{ route('warehouse_warning_report.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Cảnh báo đặt hàng tồn kho</a></li>
                                                    <li><a href="{{ route('stock_transfer_report.index') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Báo cáo luân chuyển hàng hoá</a></li>
                                                </ul>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Báo cáo công nợ NCC</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('saleReports.supplierDebtDetails') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i> Báo cáo chi tiết công nợ nhà cung cấp trong nước</a></li>
                                                    <li><a href="{{ route('saleReports.supplierDebtNationDetails') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i> Báo cáo chi tiết công nợ nhà cung cấp nước ngoài</a></li>
                                                    <li><a href="{{ route('saleReports.compareSupplierDebtDetails') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>  Bảng đối chiếu công nợ nhà cung cấp trong nước</a></li>
                                                    <li><a href="{{ route('saleReports.compareSupplierDebtNationDetails') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>  Bảng đối chiếu công nợ nhà cung cấp nước ngoài</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Báo cáo phụ trách thương hiệu - hãng sản xuất</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('assign-department-brand.reportAssignDepartmentBrands') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i> Báo cáo phân công phòng phụ trách thương hiệu - hãng sản xuất</a></li>
                                                    <li><a href="{{ route('assign_employee_brand.reportAssignEmployeeBrands') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i> Báo cáo thương hiệu - hãng sản xuất theo nhân viên, phòng ban phụ trách</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i><a href="{{ route('warehouse_warning.index') }}">Hàng không cảnh báo đặt tồn kho</a></b></h3>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                    </ul>
                </div>
                <span class="ruby-dropdown-toggle"></span>
            </li>
            {{-- CSKH & Hậu mãi --}}
            <li class="ruby-menu-mega-blog">
                <a href="#">CSKH</a>
                <div style="height: 500px;" class="">
                    <ul class="ruby-menu-mega-blog-nav">
                        <li class="ruby-active-menu-item">
                            <a href="#">Kiểm tra bảo hành sửa chữa</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><a href="{{ route('warrantyRepairRequest.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu kiểm tra sửa chữa - bảo hành</b></a></h3>
                                                <h3 class="ruby-list-heading"><a href="{{ route('warrantyRepairHandleRequest.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu xử lý yêu cầu</b></a></h3>
                                                <h3 class="ruby-list-heading"><a href="{{ route('warrantyRepairInformationRequest.index') }}?permission=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu cung cấp thông tin làm báo giá</b></a></h3>
                                                <h3 class="ruby-list-heading"><a href="{{ route('WrWarrantys.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu bảo hành</b></a></h3>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Giao việc</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('WrAssignTasks.wait') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu chờ giao việc</a></li>
                                                    <li><a href="{{ route('WrAssignTasks.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu giao việc</a></li>
                                                    <li><a href="{{ route('WrAssignTasks.index') }}?type=waiting_import_result"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu giao việc được giao</a></li>
                                                    <li><a href="{{ route('WrImportResults.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu nhập kết quả</a></li>
                                                    <li><a href="{{ route('WrApproveResults.index') }}?type=all"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu duyệt kết quả</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li class="">
                            <a href="#">Hồ sơ công việc</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{ route('handoverAcceptanceRecord.index') }}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Biên bản bàn giao nghiệm thu</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{route('bill-assigns.index')}}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Thông báo hoàn thiện hồ sơ</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{route('handoverRecords.index')}}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Biên bản bàn giao sơ bộ</b></a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                        <li class="">
                            <a href="#">Chăm sóc khách hàng</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{route('productExportRequest.reportProductExportRequest')}}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo danh sách khách hàng cần liên hệ chăm sóc</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{route('customerCareQuestions.index')}}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Bộ câu hỏi CSKH</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{route('handoverRecords.index')}}?type=all" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu CSKH</b></a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li class="">
                            <a href="#">Báo cáo</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-4">
                                        <h3 class="ruby-list-heading"><a href="{{route('customerCareReport.reportCustomerCare')}}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Báo cáo chăm sóc khách hàng</b></a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                    </ul>
                </div>
                <span class="ruby-dropdown-toggle"></span>
            </li>

            {{-- Quản trị thông tin --}}
            <li class="ruby-menu-mega-blog">
                <a href="#">QTTT</a>
                <div style="height: 500px;" class="">
                    <ul class="ruby-menu-mega-blog-nav">
                        <li class="ruby-active-menu-item">
                            <a href="#">Cấu hình ERP</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-12">
                                        <h3 class="ruby-list-heading"><a href="{{ route('configs.edit') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Cấu hình hệ thống</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('employeeIndex') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Quản lý tài khoản người dùng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('roleIndex') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Quản lý Chức vụ người dùng</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('run_support_accounting.form') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Chạy lại dữ liệu hỗ trợ hạch toán</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('benefit_rates.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Hệ số công nghệ theo nhóm hàng hóa</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('due_configs.edit') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Cấu hình chặn luồng hàng quá hạn</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('quotationTerms.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Quản lý điều khoản báo giá</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('paymentMethodTerms.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Quản lý điều khoản thanh toán</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('system.listBillAccounting') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Danh sách loại phiếu hạch toán</b></a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li class="">
                            <a href="#">Mẫu in</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-12">
                                        <h3 class="ruby-list-heading"><a href="{{ route('templateIndex') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Quản lý mẫu in</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('printTemplate.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Quản lý mẫu in (mới)</b></a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li class="">
                            <a href="#">Hướng dẫn sử dụng</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-12">
                                        <h3 class="ruby-list-heading"><a href="{{ route('tutorial.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Quản lý video hướng dẫn</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('post.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Quản lý bài viết hướng dẫn</b></a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li class="">
                            <a href="#">Log hệ thống</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-12">
					                    <h3 class="ruby-list-heading"><a href="/admin/logs" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Xem logs chạy lại dữ liệu</b></a></h3>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>

                    </ul>
                </div>
                <span class="ruby-dropdown-toggle"></span>
            </li>

            <li class="ruby-menu-mega-blog">
                <a href="#">Chờ duyệt</a>
                <div style="height: 500px;" class="">
                    <ul class="ruby-menu-mega-blog-nav">
                        <li class="ruby-active-menu-item">
                            <a href="#">Đơn hàng - Hợp đồng</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 560px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            @if (auth()->user()->can('Duyệt hợp đồng'))
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Hơp đồng vật tư - hàng hóa - thiết bị</b></h3>
                                                <ul>
                                                    @if (auth()->user()->can('Duyệt hợp đồng'))
                                                    <li><a href="{{ route('contractIndex') }}?type=waiting"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hợp đồng chờ duyệt</a></li>
                                                    <li><a href="{{ route('contractIndex') }}?type=approved"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung chờ duyệt</a></li>
                                                    <li><a href="{{ route('contractIndex') }}?type=approved"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm chờ duyệt</a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                            @endif
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Hợp đồng sửa chữa - bảo dưỡng - bảo trì</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('WarrantyRepairContracts.index') }}?type=for-approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hợp đồng chờ duyệt</a></li>
                                                    <li><a href="{{ route('WarrantyRepairContractAdditionAnnex.index') }}?type=for-approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung chờ duyệt</a></li>
                                                    <li><a href="{{ route('WarrantyRepairContractAnnex.index') }}?type=for-approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm chờ duyệt</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Hợp đồng nguyên tắc</b></h3>
                                                <ul>
                                                    @if (auth()->user()->can('Duyệt hợp đồng nguyên tắc'))
                                                    <li><a href="{{ route('firmContract.index') }}?type=waiting&contract_type=7"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>HĐNT chờ duyệt</a></li>
                                                    @endif
                                                    <li><a href="{{ route('ruleContract.index') }}?type=2"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Hợp đồng nguyên tắc bán hàng chờ duyệt (chưa có)</a></li>
                                                    <li><a href="{{ route('ruleContract.index') }}?type=1"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung HĐNT bán hàng chờ duyệt (chưa có)</a></li>
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Đơn hàng nguyên tắc</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('firmContract.index') }}?type=waiting&contract_type=8"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đơn hàng nguyên tắc chờ duyệt</a></li>
                                                    <li><a href="{{ route('ruleContract.index') }}?type=1"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm đơn hàng nguyên tắc chờ duyệt (chưa có)</a></li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                    <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Hợp đồng nguyên tắc nha khoa</b></h3>
                                                    <ul>
                                                        @if (auth()->user()->can('Duyệt hợp đồng nguyên tắc'))
                                                        <li><a href="{{ route('zt.firmContract.index') }}?type=waiting&contract_type=7"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>HĐNT nha khoa chờ duyệt</a></li>
                                                        <li><a href="{{ route('zt.firmContractAdditionAnnexes.index') }}?type=waiting&contract_type=10"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung HĐNT Nha khoa chờ duyệt</a></li>
                                                        @endif
                                                    </ul>
                                                </div>
                                                <div class="ruby-col-12">
                                                    <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Đơn hàng nguyên tắc nha khoa</b></h3>
                                                    <ul>
                                                        <li><a href="{{ route('zt.firmContract.index') }}?type=waiting&contract_type=8"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Đơn hàng nguyên tắc nha khoa chờ duyệt</a></li>
                                                        <li><a href="{{ route('zt.firmContractAnnexes.index') }}?type=waiting&contract_type=10"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm đơn hàng nguyên tắc nha khoa chờ duyệt</a></li>
                                                    </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Hợp đồng dự án</b></h3>
                                                <ul>
                                                    <li><a href="{{ route('firmContract.index') }}?type=waiting&contract_type=4"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách HĐ chờ duyệt</a></li>

                                                    <li><a href="{{ route('firmContractAdditionAnnexes.index') }}?type=all&contract_type=5"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục bổ sung hợp đồng dự án chờ duyệt</a></li>
                                                    <li><a href="{{ route('firmContractAnnexes.index') }}?type=all&contract_type=6"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phụ lục giảm hợp đồng dự án chờ duyệt</a></li>
                                                </ul>
                                            </div>
                                            <h3 class="ruby-list-heading"><a href="{{ route('liquidationRecord.index') }}?type=waiting" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Biên bản thanh lý chờ duyệt</b></a></h3>
                                            <h3 class="ruby-list-heading"><a href="{{ route('settlementContract.index') }}?type=waiting" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Quyết toán hợp đồng chờ duyệt</b></a></h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li class="">
                            <a href="#">Công nợ - Thu - Chi</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <div class="ruby-row">
                                            <div class="ruby-col-12">
                                                @if (auth()->user()->can('Kế toán thanh toán'))
                                                <h3 class="ruby-list-heading"><a href="{{ route('bill_income_request.forAccounting') }}" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Phiếu đề nghị thu tiền chờ duyệt</b></a></h3>
                                                @endif
                                                @if (auth()->user()->can('Trưởng phòng duyệt đề nghị thanh toán') || auth()->user()->can('Kế toán công nợ duyệt đề nghị thanh toán') ||
                                                    auth()->user()->can('Kế toán trưởng duyệt đề nghi thanh toán') || auth()->user()->can('Ban giám đốc duyệt đề nghi thanh toán') ||
                                                    auth()->user()->can('Kế toán thanh toán'))
                                                <h3 class="ruby-list-heading"><a href="{{ route('bill_payment_request.forApproved') }}" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Phiếu đề nghị thanh toán chờ duyệt</b></a></h3>
                                                @endif
                                                @if (auth()->user()->can('Kế toán thanh toán'))
                                                <h3 class="ruby-list-heading"><a href="{{route('additionAccountingRequest.index')}}?type=for-approved" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu hạch toán bổ sung chờ duyệt</b></a></h3>
                                                <h3 class="ruby-list-heading"><a href="{{route('bill_adjust_dept_request.forAccounting')}}" style="color: #2957A3"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu điều chỉnh công nợ chờ duyệt</b></a></h3>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li class="">
                            <a href="#">Kế hoạch - Chỉ tiêu</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        @if (auth()->user()->can('Trưởng phòng duyệt kế hoạch bán hàng nhân viên') || auth()->user()->can('Duyệt kế hoạch bán hàng phòng ban') || auth()->user()->can('Duyệt kế hoạch bán hàng công ty'))
                                        <div class="ruby-col-12">
                                            <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Kế hoạch bán hàng</b></h3>
                                            <ul>
                                                @if (auth()->user()->can('Trưởng phòng duyệt kế hoạch bán hàng nhân viên'))
                                                <li><a href="{{ route('plan_sale_employee.forApprover') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch bán hàng của nhân viên chờ duyệt</a></li>
                                                @endif
                                                @if (auth()->user()->can('Duyệt kế hoạch bán hàng phòng ban'))
                                                <li><a href="{{ route('plan_sale_department.forApprover') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch bán hàng của phòng ban chờ duyệt</a></li>
                                                @endif
                                                @if (auth()->user()->can('Duyệt kế hoạch bán hàng công ty'))
                                                <li><a href="{{ route('plan_sale_company.forApprover') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch bán hàng của công ty chờ duyệt</a></li>
                                                @endif
                                            </ul>
                                        </div>
                                        @endif
                                        @if (auth()->user()->can('Trưởng phòng duyệt kế hoạch thị trường nhân viên') || auth()->user()->can('Duyệt kế hoạch phát triển thị trường phòng ban') || auth()->user()->can('Duyệt kế hoạch phát triển thị trường công ty'))
                                        <div class="ruby-col-12">
                                            <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Kế hoạch phát triển thị trường</b></h3>
                                            <ul>
                                                @if (auth()->user()->can('Trưởng phòng duyệt kế hoạch thị trường nhân viên'))
                                                <li><a href="{{ route('plan_market_employee.forApprover') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch phát triển thị trường theo nhân viên chờ duyệt</a></li>
                                                @endif
                                                @if (auth()->user()->can('Duyệt kế hoạch phát triển thị trường phòng'))
                                                <li><a href="{{ route('plan_market_department.forApprover') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch phát triển thị trường theo phòng ban chờ duyệt</a></li>
                                                @endif
                                                @if (auth()->user()->can('Duyệt kế hoạch phát triển thị trường công ty'))
                                                <li><a href="{{ route('plan_market_company.forApprover') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Kế hoạch phát triển thị trường theo công ty chờ duyệt</a></li>
                                                @endif
                                            </ul>
                                        </div>
                                        @endif
                                        @if (auth()->user()->can('Duyệt chỉ tiêu kinh doanh theo phòng ban') || auth()->user()->can('Duyệt chỉ tiêu kinh doanh theo nhân viên'))
                                        <div class="ruby-col-12">
                                            <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Giao chỉ tiêu</b></h3>
                                            <ul>
                                                @if (auth()->user()->can('Duyệt chỉ tiêu kinh doanh theo phòng ban'))
                                                <li><a href="{{ route('target_business_company.forApprover') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu giao chỉ tiêu kinh doanh theo phòng ban chờ duyệt</a></li>
                                                @endif
                                                @if (auth()->user()->can('Duyệt chỉ tiêu kinh doanh theo nhân viên'))
                                                <li><a href="{{ route('target_business_department.forApprover') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu giao chỉ tiêu kinh doanh theo nhân viên chờ duyệt</a></li>
                                                @endif
                                            </ul>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Hàng hóa - dịch vụ - vận chuyển</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                    <div class="ruby-row">
                                        <div class="ruby-col-4">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Nhập hàng</b></h3>
                                                <ul>
                                                    @if (auth()->user()->can('Duyệt hàng tạm'))
                                                    <li><a href="{{ route('TmpProductRequest.index') }}?type=approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Yêu cầu duyệt hàng tạm</a></li>
                                                    <li><a href="{{ route('tmpProductIndex') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách hàng tạm</a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Nhập hàng</b></h3>
                                                <ul>
                                                    @if (auth()->user()->can('Kế toán mua hàng'))
                                                    <li><a href="{{ route('orderImportRequest.index') }}?type=approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Tổng hợp chi phí nhập khẩu cần duyệt</a></li>
                                                    @endif
                                                    @if (auth()->user()->can('Kế toán kho'))
                                                    <li><a href="{{ route('productImportRequest.index') }}?type=for_approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu nhập hàng chờ duyệt</a></li>
                                                    @endif
                                                    @if (auth()->user()->can('Thủ kho'))
                                                    <li><a href="{{ route('warehouseImportRequest.index') }}?type=for-approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu đề nghị nhập kho chờ duyệt</a></li>
                                                    @endif
                                                    @if (auth()->user()->can('Kế toán kho'))
                                                    <li><a href="{{ route('warehouseImport.index') }}?type=for_approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu nhập kho chờ duyệt</a></li>
                                                    <li><a href="{{ route('productTransferRequest.index') }}?type=can_request"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu chuyển hàng chờ duyệt</a></li>
                                                    @endif
                                                    <li><a href="{{ route('productImportDirectTransfers.index') }}?type=waiting_approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu điều chuyển hàng nhập thẳng chờ duyệt</a></li>
                                                    @if (auth()->user()->can('Kế toán kho'))
                                                    <li><a href="{{ route('warehouseInventoryImport.index') }}?type=wait_approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu nhập kho điều chỉnh kiểm kê chờ duyệt</a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                            @if (auth()->user()->can('Kế toán kho') || auth()->user()->can('Thủ kho') || auth()->user()->can('Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ') || auth()->user()->can('Ban giám đốc duyệt xuất hàng vượt hạn mức công nợ') || auth()->user()->can('Trưởng phòng duyệt hàng mượn'))
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Xuất hàng</b></h3>
                                                <ul>
                                                    @if (auth()->user()->can('Kế toán kho') || auth()->user()->can('Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ') || auth()->user()->can('Ban giám đốc duyệt xuất hàng vượt hạn mức công nợ') || auth()->user()->can('Trưởng phòng duyệt hàng mượn'))
                                                    <li><a href="{{ route('productExportRequest.index') }}?type=for_approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu xuất hàng chờ duyệt</a></li>
                                                    @endif
                                                    @if (auth()->user()->can('Thủ kho'))
                                                    <li><a href="{{ route('warehouseExportRequest.index') }}?type=for-approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu đề nghị xuất kho chờ duyệt</a></li>
                                                    @endif
                                                    @if (auth()->user()->can('Kế toán kho'))
                                                    <li><a href="{{ route('warehouseExport.index') }}?type=approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu xuất kho chờ duyệt</a></li>
                                                    @endif
                                                    @if (auth()->user()->can('Kế toán kho'))
                                                    <li><a href="{{ route('warehouseInventoryExport.index') }}?type=wait_approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu xuất kho điều chỉnh kiểm kê chờ duyệt</a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                            @endif

                                        </div>
                                        <div class="ruby-col-4">
                                            @if (auth()->user()->can('Kế toán kho'))
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Hàng mượn</b></h3>
                                                <ul>
                                                    @if (auth()->user()->can('Kế toán kho'))
                                                    <li><a href="{{ route('borrowExportRequest.index') }}?type=for-approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu xuất hàng mượn chờ duyệt</a></li>
                                                    <li><a href="{{ route('borrowSellRequest.index') }}?type=waiting_approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu xuất bán hàng mượn chờ duyệt</a></li>
                                                    <li><a href="{{ route('borrowExtendRequest.index') }}?type=for-approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu gia hạn hàng mượn chờ duyệt</a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                            @endif
                                            @if (auth()->user()->can('Kế toán duyệt hàng giữ') || auth()->user()->can('Ban giám đốc duyệt hàng giữ') || auth()->user()->can('Trưởng phòng duyệt hàng giữ'))
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Hàng giữ</b></h3>
                                                <ul>
                                                    @if (auth()->user()->can('Kế toán duyệt hàng giữ') || auth()->user()->can('Ban giám đốc duyệt hàng giữ') || auth()->user()->can('Trưởng phòng duyệt hàng giữ'))
                                                    <li><a href="{{ route('productPrepickRequest.forAccounting') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu xuất giữ chờ duyệt</a></li>
                                                    <li><a href="{{ route('PrepickTransfer2.index') }}?type=approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu điều chuyển hàng giữ chờ duyệt</a></li>
                                                    <li><a href="{{ route('prepickCancelRequest.forAccounting') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu hủy hàng giữ chờ duyệt</a></li>
                                                    <li><a href="{{ route('prepickExtendRequest.index') }}?type=waiting_approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu gia hạn hàng giữ chờ duyệt</a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                            @endif
                                            @if (auth()->user()->can('Kế toán kho'))
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Tách - ghép</b></h3>
                                                <ul>
                                                    @if (auth()->user()->can('Kế toán kho'))
                                                    <li><a href="{{ route('splitExportRequest.forAccounting') }}"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu xuất tách chờ duyệt</a></li>
                                                    <li><a href="{{ route('joinExportRequest.index') }}?type=for-approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu xuất ghép chờ duyệt</a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                            @endif

                                        </div>
                                        <div class="ruby-col-4">
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Dịch vụ</b></h3>
                                                <ul>
                                                    @if (auth()->user()->can('Duyệt hợp đồng'))
                                                    <li><a href="{{ route('contractIndex') }}?type=waiting"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu hạch toán dịch vụ HĐBH chờ duyệt</a></li>
                                                    @endif
                                                    @if (auth()->user()->can('Kế toán kho'))
                                                    <li><a href="{{ route('WrAccountingServiceRequest.index') }}?type=wait_approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu hạch toán dịch vụ HĐDV chờ duyệt</a></li>
                                                    @endif

                                                    <li><a href="#"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách kết quả giao việc chờ duyệt (chưa có)</a></li>
                                                    @if (auth()->user()->can('Kế toán kho'))
                                                    <li><a href="{{ route('WrApproveResults.index') }}?type=wait_accounting_service"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Danh sách kết quả giao việc chờ hạch toán</a></li>
                                                    @endif
                                                    @if (auth()->user()->can('Hạch toán mua dịch vụ'))
                                                    <li><a href="{{ route('buyServiceAccountingRequest.index') }}?type=for-approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu yêu cầu hạch toán mua dịch vụ chờ duyệt</a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                            @if (auth()->user()->can('Hạch toán chuyến xe chở hàng') || auth()->user()->can('Hạch toán chuyến xe khác'))
                                            <div class="ruby-col-12">
                                                <h3 class="ruby-list-heading"><b><i class="fa fa-angle-right mr-1"></i>Vận chuyển</b></h3>
                                                <ul>
                                                    @if (auth()->user()->can('Hạch toán chuyến xe chở hàng'))
                                                    <li><a href="{{ route('deliveryTrip.index') }}?type=waiting"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Chuyến xe chở hàng chờ hạch toán</a></li>
                                                    @endif
                                                    @if (auth()->user()->can('Hạch toán chuyến xe khác'))
                                                    <li><a href="{{ route('otherDeliveryTrip.index') }}?type=waiting"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Chuyến xe khác chờ hạch toán</a></li>
                                                    @endif
                                                </ul>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Kho</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        <div class="ruby-col-12">
                                            <ul>
                                                @if (auth()->user()->can('Thủ kho'))
                                                <li><a href="{{ route('warehouseImportRequest.index') }}?type=for-approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu đề nghị nhập kho chờ duyệt</a></li>
                                                <li><a href="{{ route('warehouseExportRequest.index') }}?type=for-approve"><i class="fa fa-long-arrow-right mr-1" aria-hidden="true"></i>Phiếu đề nghị xuất kho chờ duyệt</a></li>
                                                @endif
                                            </ul>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                        <li>
                            <a href="#">Mua hàng</a>
                            <div class="ruby-grid ruby-grid-lined" style="height: 500px;">
                                <div class="ruby-row">
                                    <div class="ruby-col-3">
                                        @if (auth()->user()->can('Duyệt hàng tạm'))
                                        <h3 class="ruby-list-heading"><a href="{{ route('rootOrderRequest.index') }}?_type=for-approved" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu đặt hàng chờ duyệt</b></a></h3>
                                        <h3 class="ruby-list-heading"><a href="{{ route('TmpProductRequest.index') }}?type=approve" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu duyệt hàng tạm chờ duyệt</b></a></h3>
                                        @endif
                                        <h3 class="ruby-list-heading"><a href="{{ route('TmpProductRequest.index') }}" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Duyệt hàng tạm</b></a></h3>
                                        @if (auth()->user()->can('Tổng hợp đặt hàng'))
                                        <h3 class="ruby-list-heading"><a href="{{ route('PriceAskingRequest.index') }}?type=approve" style="color: #212121"><i class="fa fa-angle-right mr-1"></i><b>Phiếu yêu cầu hỏi giá chờ duyệt</b></a></h3>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <span class="ruby-dropdown-toggle"></span>
                        </li>
                    </ul>
                </div>
                <span class="ruby-dropdown-toggle"></span>
            </li>
            {{-- More --}}
            <li class="ruby-menu-right" style="position: relative"><a href="#" class="root-link-right">...</a>
                <ul>
                    <li><a href="#">Hướng dẫn</a>
                        <ul>
                            <li><a href="{{ route('tutorial.show') }}">Video hướng dẫn</a></li>
                            <li><a href="{{ route('post.showPage') }}">Bài viết hướng dẫn</a></li>
                        </ul>
                        <span class="ruby-dropdown-toggle"></span>
                    </li>
                </ul>
                <span class="ruby-dropdown-toggle"></span>
            </li>
        </ul>
    </div>
</div>
