<nav class="pcoded-navbar" pcoded-header-position="relative" id="top_menu">
    <div class="pcoded-inner-navbar">
        <ul class="pcoded-item">

            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-mtext"><i class="fa fa-list"></i> Danh mục</span>
                    <span class="pcoded-mcaret"></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="pcoded-hasmenu is-hover">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Hàng hóa</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('proList') }}">
                                    <span class="pcoded-mtext">Danh sách hàng hóa</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('product.priceUpdating') }}">
                                    <span class="pcoded-mtext">Hàng sắp điều chỉnh giá</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('product.longStock') }}">
                                    <span class="pcoded-mtext">Hàng tồn lâu</span>
                                </a>
                            </li>
                            <li class="pcoded-hasmenu is-hover">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Cập nhật giá theo hãng</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    <li>
                                        <a href="{{ route('manufactureExpectPrice.index') }}">
                                            <span class="pcoded-mtext">Danh sách</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('manufactureExpectPrice.create') }}">
                                            <span class="pcoded-mtext">Tạo mới</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="">
                                <a href="{{ route('priceLog.index') }}">
                                    <span class="pcoded-mtext">Nhật ký cập nhật giá</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('product.expectedPrices') }}">
                                    <span class="pcoded-mtext">Trạng thái cập nhật giá</span>
                                </a>
                            </li>
                            <li class="pcoded-hasmenu is-hover">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Phân loại</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    <li>
                                        <a href="{{ route('groupIndex') }}">
                                            <span class="pcoded-mtext">Nhóm hàng hóa</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('categoryIndex') }}">
                                            <span class="pcoded-mtext">Danh mục hàng hóa</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('model.index') }}">
                                            <span class="pcoded-mtext">Model</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('scope.index') }}">
                                            <span class="pcoded-mtext">Lĩnh vực</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('chapter.index') }}">
                                            <span class="pcoded-mtext">Chương</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('job_group.index') }}">
                                            <span class="pcoded-mtext">Nhóm công việc</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('job_cluster.index') }}">
                                            <span class="pcoded-mtext">Cụm công việc</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="pcoded-hasmenu is-hover">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Nguồn gốc</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    <li>
                                        <a href="{{ route('brandList') }}">
                                            <span class="pcoded-mtext">Thương hiệu</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('originIndex') }}">
                                            <span class="pcoded-mtext">Xuất xứ</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('manufacIndex') }}">
                                            <span class="pcoded-mtext">Hãng sản xuất</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('barcode.index') }}">
                                            <span class="pcoded-mtext">Code đặt hàng</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a href="{{ route('unitIndex') }}">
                                    <span class="pcoded-mtext">Đơn vị</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('attributeIndex') }}">
                                    <span class="pcoded-mtext">Thuộc tính</span>
                                </a>
                            </li>

                            <li>
                                <a href="{{ route('unitechesIndex') }}">
                                    <span class="pcoded-mtext">Đơn vị thuộc tính</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('AttachmentType.index') }}">
                                    <span class="pcoded-mtext">Danh mục đính kèm</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Dịch vụ</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('service.index') }}">
                                    <span class="pcoded-mtext">Danh sách dịch vụ</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('service.create') }}">
                                    <span class="pcoded-mtext">Thêm dịch vụ</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Danh mục kho</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('warehouseGroup.index') }}">
                                    <span class="pcoded-mtext">Nhóm kho</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('warehouse.index') }}">
                                    <span class="pcoded-mtext">Kho</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('house.index') }}">
                                    <span class="pcoded-mtext">Nhà</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('row.index') }}">
                                    <span class="pcoded-mtext">Dãy</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('space.index') }}">
                                    <span class="pcoded-mtext">Khoang</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('position.index') }}">
                                    <span class="pcoded-mtext">Vị trí</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('package.index') }}">
                                    <span class="pcoded-mtext">Kiện</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Địa chỉ</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('nationsIndex') }}">
                                    <span class="pcoded-mtext">Danh mục quốc gia</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('provincesIndex') }}">
                                    <span class="pcoded-mtext">Danh mục Tỉnh/Tp</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('districtsIndex') }}">
                                    <span class="pcoded-mtext">Danh mục Quận/Huyện</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('wardsIndex') }}">
                                    <span class="pcoded-mtext">Danh mục Phường/Xã</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('hamletsIndex') }}">
                                    <span class="pcoded-mtext">Danh mục Đường/Phố</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Nhân sự</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('employeeInfoIndex') }}">
                                    <span class="pcoded-mtext">Danh sách nhân viên</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('employeeIndex') }}">
                                    <span class="pcoded-mtext">Danh sách người dùng</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('roleIndex') }}">
                                    <span class="pcoded-mtext">Danh sách chức vụ</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('company.list') }}">
                                    <span class="pcoded-mtext">Quản lý công ty</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('departmentIndex') }}">
                                    <span class="pcoded-mtext">Quản lý phòng ban</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('partsIndex') }}">
                                    <span class="pcoded-mtext">Quản lý Bộ phận</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('teamsIndex') }}">
                                    <span class="pcoded-mtext">Quản lý tổ</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('majorsIndex') }}">
                                    <span class="pcoded-mtext">Quản lý chuyên ngành</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="pcoded-hasmenu is-hover">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Khách hàng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('customerIndex') }}">
                                    <span class="pcoded-mtext">Danh sách khách hàng</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('customerGroupIndex') }}">
                                    <span class="pcoded-mtext">Nhóm khách hàng</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="pcoded-hasmenu is-hover">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Nhà cung cấp</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('suppliers.index') }}">
                                    <span class="pcoded-mtext">Danh sách nhà cung cấp</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Quản lý danh mục xe</span>
                            <span class="pcoded-mcaret"></span>
                        </a>

                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('drives.index') }}">
                                    <span class="pcoded-mtext">Danh mục lái xe ngoài</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('vehicleCategory.index') }}">
                                    <span class="pcoded-mtext">Danh mục dòng xe</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('vehiclePayload.index') }}">
                                    <span class="pcoded-mtext">Danh mục trọng tải xe</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('vehicle.index') }}">
                                    <span class="pcoded-mtext">Danh mục xe</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('vehicleManufact.index') }}">
                                    <span class="pcoded-mtext">Danh mục hãng xe</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('vehicleBrand.index') }}">
                                    <span class="pcoded-mtext">Danh mục phân loại xe</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('vehicleModel.index') }}">
                                    <span class="pcoded-mtext">Danh mục Model xe</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('licensePlate.index') }}">
                                    <span class="pcoded-mtext">Danh mục biển số xe</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Quản lý vận chuyển</span>
                            <span class="pcoded-mcaret"></span>
                        </a>

                        <ul class="pcoded-submenu">
                            <li class="pcoded-hasmenu is-hover">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Vận chuyển với NCC</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    <li class="">
                                        <a href="{{ route('DeliveryQuotation.index') }}">
                                            <span class="pcoded-mtext">Mẫu báo giá</span>
                                        </a>
                                    </li>
                                    <li class="pcoded-hasmenu is-hover">
                                        <a href="javascript:void(0)">
                                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Tổng hợp giá đề xuất</span>
                                            <span class="pcoded-mcaret"></span>
                                        </a>
                                        <ul class="pcoded-submenu">
                                            <li class="">
                                                <a href="{{ route('DeliveryCostSummary.forApprover') }}">
                                                    <span class="pcoded-mtext">Tổng hợp cần duyệt</span>
                                                </a>
                                            </li>
                                            <li class="">
                                                <a href="{{ route('DeliveryCostSummary.index') }}">
                                                    <span class="pcoded-mtext">Tổng hợp đã tạo</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="pcoded-hasmenu is-hover">
                                        <a href="javascript:void(0)">
                                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Hợp đồng vận chuyển</span>
                                            <span class="pcoded-mcaret"></span>
                                        </a>
                                        <ul class="pcoded-submenu">
                                            <li class="">
                                                <a href="{{ route('deliveryContract.all') }}">
                                                    <span class="pcoded-mtext">Danh sách hợp đồng</span>
                                                </a>
                                            </li>
                                            <li class="">
                                                <a href="{{ route('deliveryContract.index') }}">
                                                    <span class="pcoded-mtext">Hợp đồng đã tạo</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>
                            <li class="pcoded-hasmenu is-hover">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Công thức vận chuyển</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    <li class="">
                                        <a href="{{ route('tanPhatDelivery.index') }}">
                                            <span class="pcoded-mtext">Danh sách công thức</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('tanPhatDelivery.create') }}">
                                            <span class="pcoded-mtext">Lập công thức</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="">
                                <a href="{{ route('tanPhatOtherDelivery.index') }}">
                                    <span class="pcoded-mtext">Công thức vận chuyển khác</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('deliveryStartPoint.index') }}">
                                    <span class="pcoded-mtext">Danh mục điểm đầu</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('road.index') }}">
                                    <span class="pcoded-mtext">Danh mục tuyến đường</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('fuel.index') }}">
                                    <span class="pcoded-mtext">Danh mục nhiên liệu</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('TransportType.index') }}">
                                    <span class="pcoded-mtext">Danh mục phương tiện</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>

            </li>

            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-mtext"><i class="fa fa-cart-plus"></i> Kinh Doanh</span>
                    <span class="pcoded-mcaret"></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Báo giá hàng hóa</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('QuotationTemplate.index') }}">
                                    <span class="pcoded-mtext">Danh sách báo giá mẫu</span>
                                </a>
                            </li>
                            @if (Auth::user()->can('Xem tất cả báo giá') || Auth::user()->can('Xem báo giá công ty') || Auth::user()->can('Xem báo giá phòng') || Auth::user()->can('Xem báo giá bộ phận'))
                            <li class="">
                                <a href="{{ route('quotationIndex') }}?type=all">
                                    <span class="pcoded-mtext">Danh sách báo giá</span>
                                </a>
                            </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('quotationIndex') }}">
                                    <span class="pcoded-mtext">Báo giá đã tạo</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('quotationCreate') }}">
                                    <span class="pcoded-mtext">Tạo báo giá</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Báo giá dịch vụ</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Xem tất cả báo giá') || Auth::user()->can('Xem báo giá công ty') || Auth::user()->can('Xem báo giá phòng') || Auth::user()->can('Xem báo giá bộ phận'))
                            <li class="">
                                <a href="{{ route('serviceQuotation.all') }}?status=1">
                                    <span class="pcoded-mtext">Danh sách báo giá</span>
                                </a>
                            </li>
                            @elseif (Auth::user()->can('Thêm báo giá'))
                            <li class="">
                                <a href="{{ route('serviceQuotation.index') }}">
                                    <span class="pcoded-mtext">Danh sách báo giá</span>
                                </a>
                            </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('serviceQuotation.create') }}">
                                    <span class="pcoded-mtext">Tạo báo giá</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Báo giá thanh lý</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('warehouseReport.liquidationReport') }}">
                                    <span class="pcoded-mtext">Danh sách hàng thanh lý</span>
                                </a>
                            </li>
                            @if (Auth::user()->can('Xem tất cả báo giá') || Auth::user()->can('Xem báo giá công ty') || Auth::user()->can('Xem báo giá phòng') || Auth::user()->can('Xem báo giá bộ phận'))
                            <li class="">
                                <a href="{{ route('liquidationQuotationIndex') }}?type=all">
                                    <span class="pcoded-mtext">Danh sách báo giá</span>
                                </a>
                            </li>
                            @elseif (Auth::user()->can('Thêm báo giá'))
                            <li class="">
                                <a href="{{ route('liquidationQuotationIndex') }}">
                                    <span class="pcoded-mtext">Danh sách báo giá</span>
                                </a>
                            </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('liquidationQuotationCreate') }}">
                                    <span class="pcoded-mtext">Tạo báo giá</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Dự án</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Báo giá dự án</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->can('Xem tất cả báo giá') || Auth::user()->can('Xem báo giá công ty') || Auth::user()->can('Xem báo giá phòng') || Auth::user()->can('Xem báo giá bộ phận'))
                                    <li class="">
                                        <a href="{{ route('ProjectQuotation.all') }}">
                                            <span class="pcoded-mtext">Danh sách báo giá</span>
                                        </a>
                                    </li>
                                    @endIf
                                    @if (Auth::user()->can('Duyệt báo giá'))
                                    <li class="">
                                        <a href="{{ route('ProjectQuotation.index', ['type' => 'forApprover']) }}">
                                            <span class="pcoded-mtext">Báo giá cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    @if (Auth::user()->can('Thêm báo giá'))
                                    <li class="">
                                        <a href="{{ route('ProjectQuotation.index') }}">
                                            <span class="pcoded-mtext">Báo giá đã tạo</span>
                                        </a>
                                    </li>
                                    @endIf
                                    <li class="">
                                        <a href="{{ route('ProjectQuotation.create') }}">
                                            <span class="pcoded-mtext">Tạo báo giá</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Phân tích giá</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->canViewMenuAll())
                                    <li class="">
                                        <a href="{{ route('ProjectAnalysis.all') }}">
                                            <span class="pcoded-mtext">Danh sách Phân tích giá</span>
                                        </a>
                                    </li>
                                    @endIf
                                    @if (Auth::user()->can('Duyệt báo giá'))
                                    <li class="">
                                        <a href="{{ route('ProjectAnalysis.forApprover') }}">
                                            <span class="pcoded-mtext">Phân tích giá cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    <li class="">
                                        <a href="{{ route('ProjectAnalysis.index') }}">
                                            <span class="pcoded-mtext">Phân tích giá đã tạo</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('ProjectAnalysis.create') }}">
                                            <span class="pcoded-mtext">Tạo phân tích giá</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Hợp đồng hàng hóa</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Xem tất cả hợp đồng') || Auth::user()->can('Xem hợp đồng công ty') || Auth::user()->can('Xem hợp đồng phòng') || Auth::user()->can('Xem hợp đồng bộ phận'))
                            <li class="">
                                <a href="{{ route('contractIndex') }}?type=all">
                                    <span class="pcoded-mtext">Danh sách hợp đồng</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('contractIndex') }}?type=approved">
                                    <span class="pcoded-mtext">Hợp đồng đã duyệt</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('contractIndex') }}?type=waiting">
                                    <span class="pcoded-mtext">Hợp đồng chờ duyệt</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('contractIndex') }}?type=valid_approved">
                                    <span class="pcoded-mtext">Hợp đồng có hiệu lực</span>
                                </a>
                            </li>
                            @elseif (Auth::user()->can('Thêm hợp đồng'))
                            <li class="">
                                <a href="{{ route('contractIndex') }}">
                                    <span class="pcoded-mtext">Danh sách hợp đồng</span>
                                </a>
                            </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('contractCreate') }}">
                                    <span class="pcoded-mtext">Lập hợp đồng</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Hợp đồng dịch vụ</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Xem tất cả hợp đồng') || Auth::user()->can('Xem hợp đồng công ty') || Auth::user()->can('Xem hợp đồng phòng') || Auth::user()->can('Xem hợp đồng bộ phận'))
                            <li class="">
                                <a href="{{ route('serviceContract.index') }}">
                                    <span class="pcoded-mtext">Danh sách hợp đồng</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('serviceContract.index') }}?type=approved">
                                    <span class="pcoded-mtext">Hợp đồng đã duyệt</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('serviceContract.index') }}?type=waiting">
                                    <span class="pcoded-mtext">Hợp đồng chờ duyệt</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('serviceContract.index') }}?type=valid_approved">
                                    <span class="pcoded-mtext">Hợp đồng có hiệu lực</span>
                                </a>
                            </li>
                            @elseif (Auth::user()->can('Thêm hợp đồng'))
                            <li class="">
                                <a href="{{ route('serviceContract.index') }}">
                                    <span class="pcoded-mtext">Danh sách hợp đồng</span>
                                </a>
                            </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('serviceContract.create') }}">
                                    <span class="pcoded-mtext">Lập hợp đồng</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Hợp đồng thanh lý</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Xem tất cả hợp đồng') || Auth::user()->can('Xem hợp đồng công ty') || Auth::user()->can('Xem hợp đồng phòng') || Auth::user()->can('Xem hợp đồng bộ phận'))
                                <li class="">
                                    <a href="{{ route('liquidationContractIndex') }}?type=all">
                                        <span class="pcoded-mtext">Danh sách hợp đồng</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('liquidationContractIndex') }}?type=approved">
                                        <span class="pcoded-mtext">Hợp đồng đã duyệt</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('liquidationContractIndex') }}?type=waiting">
                                        <span class="pcoded-mtext">Hợp đồng chờ duyệt</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('liquidationContractIndex') }}?type=valid_approved">
                                        <span class="pcoded-mtext">Hợp đồng có hiệu lực</span>
                                    </a>
                                </li>
                            @elseif (Auth::user()->can('Thêm hợp đồng'))
                                <li class="">
                                    <a href="{{ route('liquidationContractIndex') }}">
                                        <span class="pcoded-mtext">Danh sách hợp đồng</span>
                                    </a>
                                </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('liquidationContractCreate') }}">
                                    <span class="pcoded-mtext">Lập hợp đồng</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Hợp đồng nguyên tắc</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Xem tất cả hợp đồng') || Auth::user()->can('Xem hợp đồng công ty') || Auth::user()->can('Xem hợp đồng phòng') || Auth::user()->can('Xem hợp đồng bộ phận'))
                            <li class="">
                                <a href="{{ route('ruleContract.index') }}?type=all">
                                    <span class="pcoded-mtext">Danh sách hợp đồng</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('ruleContract.index') }}?type=approved">
                                    <span class="pcoded-mtext">Hợp đồng đã duyệt</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('ruleContract.index') }}?type=waiting">
                                    <span class="pcoded-mtext">Hợp đồng chờ duyệt</span>
                                </a>
                            </li>
                            @elseif (Auth::user()->can('Thêm hợp đồng'))
                            <li class="">
                                <a href="{{ route('ruleContract.index') }}">
                                    <span class="pcoded-mtext">Danh sách hợp đồng</span>
                                </a>
                            </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('ruleContract.create') }}">
                                    <span class="pcoded-mtext">Tạo hợp đồng</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Đơn hàng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Xem tất cả hợp đồng') || Auth::user()->can('Xem hợp đồng công ty') || Auth::user()->can('Xem hợp đồng phòng') || Auth::user()->can('Xem hợp đồng bộ phận'))
                                <li class="">
                                    <a href="{{ route('saleOrder.index') }}?type=all">
                                        <span class="pcoded-mtext">Danh sách đơn hàng</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('saleOrder.index') }}?type=approved">
                                        <span class="pcoded-mtext">Đơn hàng đã duyệt</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('saleOrder.index') }}?type=waiting">
                                        <span class="pcoded-mtext">Đơn hàng chờ duyệt</span>
                                    </a>
                                </li>
                            @elseif (Auth::user()->can('Thêm hợp đồng'))
                                <li class="">
                                    <a href="{{ route('saleOrder.index') }}">
                                        <span class="pcoded-mtext">Danh sách đơn hàng</span>
                                    </a>
                                </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('saleOrder.create') }}">
                                    <span class="pcoded-mtext">Tạo đơn hàng</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Đơn hàng thanh lý</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Xem tất cả hợp đồng') || Auth::user()->can('Xem hợp đồng công ty') || Auth::user()->can('Xem hợp đồng phòng') || Auth::user()->can('Xem hợp đồng bộ phận'))
                                <li class="">
                                    <a href="{{ route('liquidationOrder.index') }}?type=all">
                                        <span class="pcoded-mtext">Danh sách đơn hàng</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('liquidationOrder.index') }}?type=approved">
                                        <span class="pcoded-mtext">Đơn hàng đã duyệt</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('liquidationOrder.index') }}?type=waiting">
                                        <span class="pcoded-mtext">Đơn hàng chờ duyệt</span>
                                    </a>
                                </li>
                            @elseif (Auth::user()->can('Thêm hợp đồng'))
                                <li class="">
                                    <a href="{{ route('liquidationOrder.index') }}">
                                        <span class="pcoded-mtext">Danh sách đơn hàng</span>
                                    </a>
                                </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('liquidationOrder.create') }}">
                                    <span class="pcoded-mtext">Tạo đơn hàng</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Phụ lục</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
							<li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
								<a href="javascript:void(0)">
									<span class="pcoded-micon"><i class="ti-home"></i></span>
									<span class="pcoded-mtext" data-i18n="nav.dash.main">Phụ lục giảm</span>
									<span class="pcoded-mcaret"></span>
								</a>
								<ul class="pcoded-submenu">
									@if (Auth::user()->can('Xem tất cả hợp đồng') || Auth::user()->can('Xem hợp đồng công ty') || Auth::user()->can('Xem hợp đồng phòng') || Auth::user()->can('Xem hợp đồng bộ phận'))
										<li class="">
											<a href="{{ route('ContractAnnex.index') }}?type=all">
												<span class="pcoded-mtext">Danh sách phụ lục</span>
											</a>
										</li>
										<li class="">
											<a href="{{ route('ContractAnnex.index') }}?type=approved">
												<span class="pcoded-mtext">Phụ lục đã duyệt</span>
											</a>
										</li>
										<li class="">
											<a href="{{ route('ContractAnnex.index') }}?type=waiting">
												<span class="pcoded-mtext">Phụ lục chờ duyệt</span>
											</a>
										</li>
									@elseif (Auth::user()->can('Thêm hợp đồng'))
										<li class="">
											<a href="{{ route('ContractAnnex.index') }}">
												<span class="pcoded-mtext">Danh sách phụ lục</span>
											</a>
										</li>
										<li class="">
											<a href="{{ route('ContractAnnex.create') }}">
												<span class="pcoded-mtext">Tạo phụ lục</span>
											</a>
										</li>
									@endIf
								</ul>
							</li>
							<li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
								<a href="javascript:void(0)">
									<span class="pcoded-micon"><i class="ti-home"></i></span>
									<span class="pcoded-mtext" data-i18n="nav.dash.main">Phụ lục bổ sung</span>
									<span class="pcoded-mcaret"></span>
								</a>
								<ul class="pcoded-submenu">
									@if (Auth::user()->can('Xem tất cả hợp đồng') || Auth::user()->can('Xem hợp đồng công ty') || Auth::user()->can('Xem hợp đồng phòng') || Auth::user()->can('Xem hợp đồng bộ phận'))
										<li class="">
											<a href="{{ route('ContractAdditionAnnex.index') }}?type=all">
												<span class="pcoded-mtext">Danh sách phụ lục</span>
											</a>
										</li>
										<li class="">
											<a href="{{ route('ContractAdditionAnnex.index') }}?type=approved">
												<span class="pcoded-mtext">Phụ lục đã duyệt</span>
											</a>
										</li>
										<li class="">
											<a href="{{ route('ContractAdditionAnnex.index') }}?type=waiting">
												<span class="pcoded-mtext">Phụ lục chờ duyệt</span>
											</a>
										</li>
									@elseif (Auth::user()->can('Thêm hợp đồng'))
										<li class="">
											<a href="{{ route('ContractAdditionAnnex.index') }}">
												<span class="pcoded-mtext">Danh sách phụ lục</span>
											</a>
										</li>
										<li class="">
											<a href="{{ route('ContractAdditionAnnex.create') }}">
												<span class="pcoded-mtext">Tạo phụ lục</span>
											</a>
										</li>
									@endIf
								</ul>
							</li>
							<li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
								<a href="javascript:void(0)">
									<span class="pcoded-micon"><i class="ti-home"></i></span>
									<span class="pcoded-mtext" data-i18n="nav.dash.main">Phụ lục thay đổi điều khoản</span>
									<span class="pcoded-mcaret"></span>
								</a>
								<ul class="pcoded-submenu">
									@if (Auth::user()->can('Xem tất cả hợp đồng') || Auth::user()->can('Xem hợp đồng công ty') || Auth::user()->can('Xem hợp đồng phòng') || Auth::user()->can('Xem hợp đồng bộ phận'))
										<li class="">
											<a href="{{ route('ContractTermAnnex.index') }}?type=all">
												<span class="pcoded-mtext">Danh sách phụ lục</span>
											</a>
										</li>
										<li class="">
											<a href="{{ route('ContractTermAnnex.index') }}?type=approved">
												<span class="pcoded-mtext">Phụ lục đã duyệt</span>
											</a>
										</li>
										<li class="">
											<a href="{{ route('ContractTermAnnex.index') }}?type=waiting">
												<span class="pcoded-mtext">Phụ lục chờ duyệt</span>
											</a>
										</li>
									@elseif (Auth::user()->can('Thêm hợp đồng'))
										<li class="">
											<a href="{{ route('ContractTermAnnex.index') }}">
												<span class="pcoded-mtext">Danh sách phụ lục</span>
											</a>
										</li>
										<li class="">
											<a href="{{ route('ContractTermAnnex.create') }}">
												<span class="pcoded-mtext">Tạo phụ lục</span>
											</a>
										</li>
									@endIf
								</ul>
							</li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Quản lý chứng từ</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('productPrepickRequest.index') }}">
                                    <span class="pcoded-mtext">Phiếu yêu cầu xuất giữ</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('productExportRequest.index') }}">
                                    <span class="pcoded-mtext">Phiếu yêu cầu xuất hàng</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="">
                        <a href="{{ route('customerRegister.index') }}">
                            <span class="pcoded-mtext">Danh sách đăng ký khách hàng</span>
                        </a>
                    </li>
                    <!-- <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Chương trình khuyến mại</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('promoCampaign.index') }}">
                                    <span class="pcoded-mtext">Danh sách chương trình</span>
                                </a>
                            </li>
                            @if (Auth::user()->can('Quản lý khuyến mại'))
                            <li class="">
                                <a href="{{ route('promoCampaign.create') }}">
                                    <span class="pcoded-mtext">Tạo chương trình</span>
                                </a>
                            </li>
                            @endIf
                        </ul>
                    </li> -->
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Quản lý khuyến mại</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('comboCategory.index') }}">
                                    <span class="pcoded-mtext">Chương trình khuyến mại</span>
                                </a>
                            </li>
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Mã khuyến mại</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    <li class="">
                                        <a href="{{ route('comboCampaign.index') }}">
                                            <span class="pcoded-mtext">Danh sách mã</span>
                                        </a>
                                    </li>
                                    @if (Auth::user()->can('Quản lý khuyến mại'))
                                    <li class="">
                                        <a href="{{ route('comboCampaign.create') }}">
                                            <span class="pcoded-mtext">Tạo mã</span>
                                        </a>
                                    </li>
                                    @endIf
                                </ul>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>

            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-mtext"><i class="fa fa-institution"></i> Kho</span>
                    <span class="pcoded-mcaret"></span>
                </a>

                <ul class="pcoded-submenu">

                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Nhập kho</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Yêu cầu nhập hàng</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    <li class="">
                                        <a href="{{ route('productImportRequest.all') }}">
                                            <span class="pcoded-mtext">Danh sách yêu cầu</span>
                                        </a>
                                    </li>
                                    @if (Auth::user()->is_warehouse_accountant || Auth::user()->can('Kế toán kho'))
                                    <li class="">
                                        <a href="{{ route('productImportRequest.forAccounting') }}">
                                            <span class="pcoded-mtext">Yêu cầu cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    <li class="">
                                        <a href="{{ route('productImportRequest.index') }}">
                                            <span class="pcoded-mtext">Yêu cầu đã tạo</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('productImportRequest.create') }}">
                                            <span class="pcoded-mtext">Tạo yêu cầu</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @if (Auth::user()->is_warehouse_accountant || Auth::user()->is_stocker)
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Đề nghị nhập kho</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    <li class="">
                                        <a href="{{ route('warehouseImportRequest.all') }}">
                                            <span class="pcoded-mtext">Danh sách đề nghị</span>
                                        </a>
                                    </li>
                                    @if (Auth::user()->is_stocker)
                                    <li class="">
                                        <a href="{{ route('warehouseImportRequest.forWarehouse') }}">
                                            <span class="pcoded-mtext">Đề nghị cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    @if (Auth::user()->is_warehouse_accountant)
                                    <li class="">
                                        <a href="{{ route('warehouseImportRequest.index') }}">
                                            <span class="pcoded-mtext">Đề nghị đã tạo</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('warehouseImportRequest.create') }}">
                                            <span class="pcoded-mtext">Tạo đề nghị</span>
                                        </a>
                                    </li>
                                    @endIf
                                </ul>
                            </li>
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Phiếu nhập kho</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    <li class="">
                                        <a href="{{ route('warehouseImport.all') }}">
                                            <span class="pcoded-mtext">Danh sách phiếu</span>
                                        </a>
                                    </li>
                                    @if (Auth::user()->is_warehouse_accountant)
                                    <li class="">
                                        <a href="{{ route('warehouseImport.forAccounting') }}">
                                            <span class="pcoded-mtext">Phiếu cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    @if (Auth::user()->is_stocker)
                                    <li class="">
                                        <a href="{{ route('warehouseImport.index') }}">
                                            <span class="pcoded-mtext">Phiếu đã tạo</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('warehouseImport.create') }}">
                                            <span class="pcoded-mtext">Tạo phiếu</span>
                                        </a>
                                    </li>
                                    @endIf
                                </ul>
                            </li>
                            @endIf
                            @if (Auth::user()->is_stocker)
                            @if (Auth::user()->canViewMenuAll())
                            <li class="">
                                <a href="{{ route('warehouseReImport.all') }}">
                                    <span class="pcoded-mtext">Phiếu nhập điều chỉnh</span>
                                </a>
                            </li>
                            @else
                            <li class="">
                                <a href="{{ route('warehouseReImport.index') }}">
                                    <span class="pcoded-mtext">Phiếu nhập điều chỉnh</span>
                                </a>
                            </li>
                            @endif
                            @endIf
                            @if (Auth::user()->canViewMenuAll())
                            <li class="">
                                <a href="{{ route('productImport.all') }}">
                                    <span class="pcoded-mtext">Phiếu nhập hàng</span>
                                </a>
                            </li>
                            @elseif(Auth::user()->is_warehouse_accountant)
                                <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                    <a href="javascript:void(0)">
                                        <span class="pcoded-micon"><i class="ti-home"></i></span>
                                        <span class="pcoded-mtext" data-i18n="nav.dash.main">Phiếu nhập hàng</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                    <ul class="pcoded-submenu">
                                        <li class="">
                                            <a href="{{ route('productImport.index') }}">
                                                <span class="pcoded-mtext">Danh sách phiếu</span>
                                            </a>
                                        </li>
                                        <li class="">
                                            <a href="{{ route('productImport.forAccounting') }}">
                                                <span class="pcoded-mtext">Dành cho kế toán</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @else
                                <li class="">
                                    <a href="{{ route('productImport.index') }}">
                                        <span class="pcoded-mtext">Phiếu nhập hàng</span>
                                    </a>
                                </li>
                            @endif
                            @if (Auth::user()->is_warehouse_accountant || Auth::user()->is_stocker)
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Nhập điều chỉnh kiểm kho</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->canViewMenuAll())
                                        <li class="">
                                            <a href="{{ route('inventoryImport.all') }}">
                                                <span class="pcoded-mtext">Danh sách phiếu</span>
                                            </a>
                                        </li>
                                    @else
                                        <li class="">
                                            <a href="{{ route('inventoryImport.index') }}">
                                                <span class="pcoded-mtext">Danh sách phiếu</span>
                                            </a>
                                        </li>
                                    @endif
                                    <li class="">
                                        <a href="{{ route('inventoryImport.forApprover') }}">
                                            <span class="pcoded-mtext">Phiếu cần duyệt</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Kế toán kho'))
                                @if (Auth::user()->canViewMenuAll())
                                    <li class="">
                                        <a href="{{ route('productAllocation.all') }}">
                                            <span class="pcoded-mtext">Phiếu phân bổ hàng nước ngoài</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('inlandProductAllocation.all') }}">
                                            <span class="pcoded-mtext">Phiếu phân bổ hàng ngoài</span>
                                        </a>
                                    </li>
                                @else
                                    <li class="">
                                        <a href="{{ route('productAllocation.index') }}">
                                            <span class="pcoded-mtext">Phiếu phân bổ hàng nước ngoài</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('inlandProductAllocation.index') }}">
                                            <span class="pcoded-mtext">Phiếu phân bổ hàng ngoài</span>
                                        </a>
                                    </li>
                                @endif
                            @endIf
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Xuất kho</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Yêu cầu xuất hàng</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    <li class="">
                                        <a href="{{ route('productExportRequest.all') }}">
                                            <span class="pcoded-mtext">Danh sách yêu cầu</span>
                                        </a>
                                    </li>
                                    @if (Auth::user()->is_warehouse_accountant || Auth::user()->can('Kế toán kho'))
                                    <li class="">
                                        <a href="{{ route('productExportRequest.forAccounting') }}">
                                            <span class="pcoded-mtext">Yêu cầu cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    <li class="">
                                        <a href="{{ route('productExportRequest.index') }}">
                                            <span class="pcoded-mtext">Yêu cầu đã tạo</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('productExportRequest.create') }}">
                                            <span class="pcoded-mtext">Tạo yêu cầu</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Yêu cầu chuyển hàng</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    <li class="">
                                        <a href="{{ route('productTransferRequest.forAccounting') }}">
                                            <span class="pcoded-mtext">Yêu cầu cần duyệt</span>
                                        </a>
                                    </li>
                                    @if (Auth::user()->canViewMenuAll())
                                        <li class="">
                                            <a href="{{ route('productTransferRequest.all') }}">
                                                <span class="pcoded-mtext">Yêu cầu đã tạo</span>
                                            </a>
                                        </li>
                                    @else
                                    <li class="">
                                        <a href="{{ route('productTransferRequest.index') }}">
                                            <span class="pcoded-mtext">Yêu cầu đã tạo</span>
                                        </a>
                                    </li>
                                    @endif
                                    <li class="">
                                        <a href="{{ route('productTransferRequest.create') }}">
                                            <span class="pcoded-mtext">Tạo yêu cầu</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Phiếu yêu cầu xuất giữ</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    <li class="">
                                        <a href="{{ route('productPrepickRequest.all') }}">
                                            <span class="pcoded-mtext">Danh sách yêu cầu</span>
                                        </a>
                                    </li>
                                    @if (Auth::user()->is_warehouse_accountant)
                                    <li class="">
                                        <a href="{{ route('productPrepickRequest.forAccounting') }}">
                                            <span class="pcoded-mtext">Yêu cầu cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    <li class="">
                                        <a href="{{ route('productPrepickRequest.index') }}">
                                            <span class="pcoded-mtext">Yêu cầu đã tạo</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('productPrepickRequest.create') }}">
                                            <span class="pcoded-mtext">Tạo yêu cầu</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @if ((Auth::user()->is_warehouse_accountant) || Auth::user()->can('Trưởng phòng kế toán'))
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Phiếu xuất giữ</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->is_warehouse_accountant)
                                    <li class="">
                                        <a href="{{ route('warehousePrepickRequest.index') }}">
                                            <span class="pcoded-mtext">Phiếu xuất giữ đã tạo</span>
                                        </a>
                                    </li>
                                    @endIf
                                    @if (Auth::user()->can('Trưởng phòng kế toán'))
                                    <li class="">
                                        <a href="{{ route('warehousePrepickRequest.all') }}">
                                            <span class="pcoded-mtext">Tất cả phiếu xuất giữ</span>
                                        </a>
                                    </li>
                                    @endIf
                                </ul>
                            </li>
                            @endIf

                            @if (Auth::user()->is_stocker || Auth::user()->is_warehouse_accountant)
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Đề nghị xuất kho</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    <li class="">
                                        <a href="{{ route('warehouseExportRequest.all') }}">
                                            <span class="pcoded-mtext">Danh sách đề nghị</span>
                                        </a>
                                    </li>
                                    @if (Auth::user()->is_stocker)
                                    <li class="">
                                        <a href="{{ route('warehouseExportRequest.forWarehouse') }}">
                                            <span class="pcoded-mtext">Đề nghị cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    @if (Auth::user()->is_warehouse_accountant)
                                    <li class="">
                                        <a href="{{ route('warehouseExportRequest.index') }}">
                                            <span class="pcoded-mtext">Đề nghị đã tạo</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('warehouseExportRequest.create') }}">
                                            <span class="pcoded-mtext">Tạo đề nghị</span>
                                        </a>
                                    </li>
                                    @endIf
                                </ul>
                            </li>
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Phiếu xuất kho</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    <li class="">
                                        <a href="{{ route('warehouseExport.all') }}">
                                            <span class="pcoded-mtext">Danh sách phiếu</span>
                                        </a>
                                    </li>
                                    @if (Auth::user()->is_warehouse_accountant)
                                    <li class="">
                                        <a href="{{ route('warehouseExport.forAccounting') }}">
                                            <span class="pcoded-mtext">Phiếu cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    @if (Auth::user()->is_stocker)
                                    <li class="">
                                        <a href="{{ route('warehouseExport.index') }}">
                                            <span class="pcoded-mtext">Phiếu đã tạo</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('warehouseExport.create') }}">
                                            <span class="pcoded-mtext">Tạo phiếu</span>
                                        </a>
                                    </li>
                                    @endIf
                                </ul>
                            </li>
                            @endIf
                            @if (Auth::user()->is_stocker)
                            @if (Auth::user()->canViewMenuAll())
                                    <li class="">
                                        <a href="{{ route('warehouseReExport.all') }}">
                                            <span class="pcoded-mtext">Phiếu xuất điều chỉnh</span>
                                        </a>
                                    </li>
                            @else
                            <li class="">
                                <a href="{{ route('warehouseReExport.index') }}">
                                    <span class="pcoded-mtext">Phiếu xuất điều chỉnh</span>
                                </a>
                            </li>
                            @endif
                            @endIf
                            @if (Auth::user()->canViewMenuAll())
                            <li class="">
                                <a href="{{ route('productExport.all') }}">
                                    <span class="pcoded-mtext">Phiếu xuất hàng</span>
                                </a>
                            </li>
                            @elseif(Auth::user()->is_warehouse_accountant)
                                <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                    <a href="javascript:void(0)">
                                        <span class="pcoded-micon"><i class="ti-home"></i></span>
                                        <span class="pcoded-mtext" data-i18n="nav.dash.main">Phiếu xuất hàng</span>
                                        <span class="pcoded-mcaret"></span>
                                    </a>
                                    <ul class="pcoded-submenu">
                                        <li class="">
                                            <a href="{{ route('productExport.index') }}">
                                                <span class="pcoded-mtext">Danh sách phiếu</span>
                                            </a>
                                        </li>
                                        <li class="">
                                            <a href="{{ route('productExport.forAccounting') }}">
                                                <span class="pcoded-mtext">Dành cho kế toán</span>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                            @else
                            <li class="">
                                <a href="{{ route('productExport.index') }}">
                                    <span class="pcoded-mtext">Phiếu xuất hàng</span>
                                </a>
                            </li>
                            @endif
                            @if (Auth::user()->is_warehouse_accountant || Auth::user()->is_stocker)
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Xuất điều chỉnh kiểm kho</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    <li class="">
                                        <a href="{{ route('inventoryExport.index') }}">
                                            <span class="pcoded-mtext">Danh sách phiếu</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('inventoryExport.forApprover') }}">
                                            <span class="pcoded-mtext">Phiếu cần duyệt</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @endIf
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Xuất ghép</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('joinExportRequest.forAccounting') }}">
                                    <span class="pcoded-mtext">Yêu cầu cần duyệt</span>
                                </a>
                            </li>
                            <li class="">
                                @if (Auth::user()->canViewMenuAll())
                                    <a href="{{ route('joinExportRequest.all') }}">
                                        <span class="pcoded-mtext">Yêu cầu đã tạo</span>
                                    </a>
                                @else
                                <a href="{{ route('joinExportRequest.index') }}">
                                    <span class="pcoded-mtext">Yêu cầu đã tạo</span>
                                </a>
                                @endif
                            </li>
                            <li class="">
                                <a href="{{ route('joinExportRequest.create') }}">
                                    <span class="pcoded-mtext">Tạo yêu cầu</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Xuất tách</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('splitExportRequest.forAccounting') }}">
                                    <span class="pcoded-mtext">Yêu cầu cần duyệt</span>
                                </a>
                            </li>
                            <li class="">
                                @if (Auth::user()->canViewMenuAll())
                                    <a href="{{ route('splitExportRequest.all') }}">
                                        <span class="pcoded-mtext">Yêu cầu đã tạo</span>
                                    </a>
                                @else
                                <a href="{{ route('splitExportRequest.index') }}">
                                    <span class="pcoded-mtext">Yêu cầu đã tạo</span>
                                </a>
                                @endif
                            </li>
                            <li class="">
                                <a href="{{ route('splitExportRequest.create') }}">
                                    <span class="pcoded-mtext">Tạo yêu cầu</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Điều chuyển kho</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Phiếu điều chuyển kho</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->is_warehouse_accountant)
                                    <li class="">
                                        <a href="{{ route('warehouseTransfer.forAccounting') }}">
                                            <span class="pcoded-mtext">Phiếu cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    @if (Auth::user()->canViewMenuAll())
                                            <li class="">
                                                <a href="{{ route('warehouseTransfer.all') }}">
                                                    <span class="pcoded-mtext">Phiếu đã tạo</span>
                                                </a>
                                            </li>
                                    @else
                                    <li class="">
                                        <a href="{{ route('warehouseTransfer.index') }}">
                                            <span class="pcoded-mtext">Phiếu đã tạo</span>
                                        </a>
                                    </li>
                                    @endif
                                </ul>
                            </li>
                            {{-- @if (Auth::user()->is_warehouse_accountant)
                            <li class="">
                                @if (Auth::user()->canViewMenuAll())
                                <a href="{{ route('productTransfer.all') }}">
                                    <span class="pcoded-mtext">Phiếu điều chuyển hàng</span>
                                </a>
                                @else
                                <a href="{{ route('productTransfer.index') }}">
                                    <span class="pcoded-mtext">Phiếu điều chuyển hàng</span>
                                </a>
                                @endif
                            </li>
                            @endIf --}}
                        </ul>
                    </li>
                    @if (Auth::user()->is_stocker)
                    <li class="">
                        @if (Auth::user()->canViewMenuAll())
                            <a href="{{ route('positionTransfer.all') }}">
                                <span class="pcoded-mtext">Điều chuyển vị trí</span>
                            </a>
                        @else
                        <a href="{{ route('positionTransfer.index') }}">
                            <span class="pcoded-mtext">Điều chuyển vị trí</span>
                        </a>
                        @endif
                    </li>
                    @endIf
                    <li class="pcoded-hasmenu is-hover">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Kiểm kho</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li>
                                @if (Auth::user()->canViewMenuAll())
                                <a href="{{ route('inventory.all') }}">
                                    <span class="pcoded-mtext">Theo hàng hóa</span>
                                </a>
                                @else
                                    <a href="{{ route('inventory.index') }}">
                                        <span class="pcoded-mtext">Theo hàng hóa</span>
                                    </a>
                                @endif
                            </li>
                            <li>
                                @if (Auth::user()->canViewMenuAll())
                                    <a href="{{ route('positionInventory.all') }}">
                                        <span class="pcoded-mtext">Theo vị trí</span>
                                    </a>
                                @else
                                <a href="{{ route('positionInventory.index') }}">
                                    <span class="pcoded-mtext">Theo vị trí</span>
                                </a>
                                @endif
                            </li>
                        </ul>
                    </li>
                    @if (Auth::user()->is_stocker)
                    <li class="">
                        <a href="{{ route('warehouseInfo.activities') }}">
                            <span class="pcoded-mtext">Hoạt động kho</span>
                        </a>
                    </li>
                    @endIf
                    <li class="pcoded-hasmenu is-hover">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Vận chuyển</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                @if (Auth::user()->canViewMenuAll())
                                <a href="{{ route('deliveryTrip.all') }}">
                                    <span class="pcoded-mtext">Chuyến xe</span>
                                </a>
                                @endIf
                                <a href="{{ route('deliveryTrip.index') }}">
                                    <span class="pcoded-mtext">Chuyến xe đã tạo</span>
                                </a>
                            </li>
                            <li class="">
                                @if (Auth::user()->canViewMenuAll())
                                <a href="{{ route('otherDeliveryTrip.all') }}">
                                    <span class="pcoded-mtext">Chuyến xe khác</span>
                                </a>
                                @else
                                <a href="{{ route('otherDeliveryTrip.index') }}">
                                    <span class="pcoded-mtext">Chuyến xe khác</span>
                                </a>
                                @endif
                            </li>
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Đề nghị thanh toán CPVC</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->can('Kế toán kho'))
                                    <li class="">
                                        <a href="{{ route('deliveryPaymentRequest.forAccounting') }}">
                                            <span class="pcoded-mtext">Đề nghị cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    <li class="">
                                        <a href="{{ route('deliveryPaymentRequest.index') }}">
                                            <span class="pcoded-mtext">Đề nghị đã tạo</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('deliveryPaymentRequest.create') }}">
                                            <span class="pcoded-mtext">Tạo đề nghị</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">ĐNTT CPVC theo nhân viên</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->can('Kế toán kho'))
                                    <li class="">
                                        <a href="{{ route('employeeDeliveryPayment.forAccounting') }}">
                                            <span class="pcoded-mtext">Đề nghị cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    <li class="">
                                        <a href="{{ route('employeeDeliveryPayment.index') }}">
                                            <span class="pcoded-mtext">Đề nghị đã tạo</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('employeeDeliveryPayment.create') }}">
                                            <span class="pcoded-mtext">Tạo đề nghị</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Vận chuyển khác</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                @if (Auth::user()->canViewMenuAll())
                                <a href="{{ route('otherDeliveryTrip.all') }}">
                                    <span class="pcoded-mtext">Chuyến xe khác</span>
                                </a>
                                @else
                                    <a href="{{ route('otherDeliveryTrip.index') }}">
                                        <span class="pcoded-mtext">Chuyến xe khác</span>
                                    </a>
                                @endif
                            </li>
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Đề nghị thanh toán khác</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->can('Kế toán kho'))
                                    <li class="">
                                        <a href="{{ route('otherDeliveryPaymentRequest.forAccounting') }}">
                                            <span class="pcoded-mtext">Đề nghị cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    <li class="">
                                        <a href="{{ route('otherDeliveryPaymentRequest.index') }}">
                                            <span class="pcoded-mtext">Đề nghị đã tạo</span>
                                        </a>
                                    </li>
                                    <li class="">
                                        <a href="{{ route('otherDeliveryPaymentRequest.create') }}">
                                            <span class="pcoded-mtext">Tạo đề nghị</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="">
                        @if (Auth::user()->canViewMenuAll())
                        <a href="{{ route('productArrivedNotify.all') }}">
                            <span class="pcoded-mtext">Phiếu báo hàng về</span>
                        </a>
                        @else
                            <a href="{{ route('productArrivedNotify.forWarehouse') }}">
                                <span class="pcoded-mtext">Phiếu báo hàng về</span>
                            </a>
                        @endif
                    </li>
{{--                    @if (Auth::user()->can('Bàn giao lắp đặt'))--}}
                    <li class="pcoded-hasmenu is-hover">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Biên bản bàn giao lắp đặt</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li>
                                <a href="{{ route('handoverRecords.index') }}">
                                    <span class="pcoded-mtext">Danh sách biên bản</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('handoverRecords.create') }}">
                                    <span class="pcoded-mtext">Tạo biên bản</span>
                                </a>
                            </li>
                        </ul>
                    </li>
{{--                    @endif--}}
                    <li class="">
                        <a href="{{ route('warehouseReport.multiWarehouseReportForSale') }}">
                            <span class="pcoded-mtext">Tra cứu báo cáo tồn kho</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-mtext"><i class="fa fa-users"></i> CSKH</span>
                    <span class="pcoded-mcaret"></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Bảo hành</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->canViewMenuAll() || Auth::user()->isRole('Chăm sóc khách hàng'))
                                <li>
                                    <a href="{{ route('warrantyRequest.all') }}">
                                        <span class="pcoded-mtext">Phiếu yêu cầu bảo hành </span>
                                    </a>
                                </li>
                            @else
                                <li>
                                    <a href="{{ route('warrantyRequest.index') }}">
                                        <span class="pcoded-mtext">Phiếu yêu cầu bảo hành </span>
                                    </a>
                                </li>
                            @endif
                            <li>
                                <a href="{{ route('warrantyRequest.create') }}">
                                    <span class="pcoded-mtext">Tạo yêu cầu bảo hành </span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li>
                        @if(Auth::user()->canViewMenuAll())
                        <a href="{{ route('warrantyWork.all') }}">
                            <span class="pcoded-mtext">Giao việc bảo hành </span>
                        </a>
                        @else
                            <a href="{{ route('warrantyWork.index') }}">
                                <span class="pcoded-mtext">Việc bảo hành được giao </span>
                            </a>
                        @endif
                    </li>
                    <li>
                        @if(Auth::user()->canViewMenuAll())
                            <a href="{{ route('warrantyReport.all') }}">
                                <span class="pcoded-mtext">Biên bản sửa chữa bảo hành</span>
                            </a>
                        @else
                            <a href="{{ route('warrantyReport.index') }}">
                                <span class="pcoded-mtext">Biên bản sửa chữa bảo hành</span>
                            </a>
                        @endif
                    </li>
                    <li>
                        @if(Auth::user()->canViewMenuAll())
                            <a href="{{ route('warrantyPaymentRequest.all') }}">
                                <span class="pcoded-mtext">Đề nghị thanh toán chi phí BH</span>
                            </a>
                        @else
                            <a href="{{ route('warrantyPaymentRequest.index') }}">
                                <span class="pcoded-mtext">Đề nghị thanh toán chi phí BH</span>
                            </a>
                        @endif
                    </li>
                </ul>
            </li>

            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-mtext"><i class="fa fa-wrench"></i> Kỹ thuật công nghệ</span>
                    <span class="pcoded-mcaret"></span>
                </a>

                <ul class="pcoded-submenu">
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Yêu cầu lắp đặt</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('InstallRequest.forApprover') }}">
                                    <span class="pcoded-mtext">Yêu cầu cần duyệt</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('InstallRequest.index') }}">
                                    <span class="pcoded-mtext">Yêu cầu đã tạo</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('InstallRequest.create') }}">
                                    <span class="pcoded-mtext">Tạo yêu cầu</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Lịch lắp đặt</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('InstallPlan.forTech') }}">
                                    <span class="pcoded-mtext">Danh sách lịch</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('InstallPlan.index') }}">
                                    <span class="pcoded-mtext">Lịch đã tạo</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('InstallPlan.create') }}">
                                    <span class="pcoded-mtext">Tạo lịch</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Tổng hợp thông tin lắp đặt</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('InstallSummary.index') }}">
                                    <span class="pcoded-mtext">Tổng hợp đã tạo</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('InstallSummary.create') }}">
                                    <span class="pcoded-mtext">Tạo tổng hợp</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Danh mục</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('Checksheet.index') }}">
                                    <span class="pcoded-mtext">Checksheet</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('JobType.index') }}">
                                    <span class="pcoded-mtext">Kiểu công việc</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('JobNorm.index') }}">
                                    <span class="pcoded-mtext">Định mức công hàng hóa</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('MovingNorm.index') }}">
                                    <span class="pcoded-mtext">Định mức công đi lại</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>

            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-mtext"><i class="fa fa-cart-plus"></i> Mua trong nước</span>
                    <span class="pcoded-mcaret"></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Yêu cầu đặt hàng trong nước</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Tổng hợp đặt hàng'))
                            <li class="">
                                <a href="{{ route('inlandOrderRequest2.forApprover') }}">
                                    <span class="pcoded-mtext">Đại diện hãng</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Duyệt yêu cầu đặt hàng'))
                            <li class="">
                                <a href="{{ route('inlandOrderRequest2.forDepartmentApprover') }}">
                                    <span class="pcoded-mtext">Trưởng phòng</span>
                                </a>
                            </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('inlandOrderRequest2.index') }}">
                                    <span class="pcoded-mtext">Danh sách yêu cầu</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('inlandOrderRequest2.create') }}">
                                    <span class="pcoded-mtext">Tạo yêu cầu</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Tổng hợp đặt hàng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Tổng hợp đặt hàng'))
                            <li class="">
                                <a href="{{ route('inlandOrderNotification2.create') }}">
                                    <span class="pcoded-mtext">Tạo thông báo</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('inlandOrderNotification2.forCreator') }}">
                                    <span class="pcoded-mtext">Đại diện hãng</span>
                                </a>
                            </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('inlandOrderNotification2.index') }}">
                                    <span class="pcoded-mtext">Danh sách tổng hợp đặt hàng</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @if (Auth::user()->can('Mua hàng') || Auth::user()->can('Duyệt đơn hỏi hàng - PO') || Auth::user()->can('Tổng hợp đặt hàng') || Auth::user()->can('Xem đơn hàng theo hãng của phòng'))
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Đơn hàng theo hãng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Xem đơn hàng theo hãng của phòng'))
                            <li class="">
                                <a href="{{ route('inlandOrderSummary2.ofDepartment') }}">
                                    <span class="pcoded-mtext">Đơn hàng của phòng</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Duyệt đơn hỏi hàng - PO'))
                            <li class="">
                                <a href="{{ route('inlandOrderSummary2.forFirstApprover') }}">
                                    <span class="pcoded-mtext">Duyệt đơn hỏi hàng - PO</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Mua hàng'))
                            <li class="">
                                <a href="{{ route('inlandOrderSummary2.forApprover') }}">
                                    <span class="pcoded-mtext">Phòng mua hàng</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Tổng hợp đặt hàng'))
                            <li class="">
                                <a href="{{ route('inlandOrderSummary2.index') }}">
                                    <span class="pcoded-mtext">Danh sách đơn hàng</span>
                                </a>
                            </li>
                            @endIf
                        </ul>
                    </li>
                    @endIf
                    @if (Auth::user()->can('Mua hàng') || Auth::user()->can('Duyệt hợp đồng đặt hàng'))
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Hợp đồng mua hàng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Duyệt hợp đồng đặt hàng'))
                            <li class="">
                                <a href="{{ route('inlandBuyContract2.forApprover') }}">
                                    <span class="pcoded-mtext">Duyệt hợp đồng</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Mua hàng'))
                            <li class="">
                                <a href="{{ route('inlandBuyContract2.index') }}">
                                    <span class="pcoded-mtext">Danh sách hợp đồng</span>
                                </a>
                            </li>
                            @endIf
                        </ul>
                    </li>
                    @endIf
                    @if (Auth::user()->can('Mua hàng') || Auth::user()->can('Duyệt hợp đồng đặt hàng'))
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">HĐNT mua hàng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Duyệt hợp đồng đặt hàng'))
                            <li class="">
                                <a href="{{ route('ruleInlandBuyContract.forApprover') }}">
                                    <span class="pcoded-mtext">Duyệt hợp đồng</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Mua hàng'))
                            <li class="">
                                <a href="{{ route('ruleInlandBuyContract.index') }}">
                                    <span class="pcoded-mtext">Danh sách hợp đồng</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('ruleInlandBuyContract.create') }}">
                                    <span class="pcoded-mtext">Lập hợp đồng</span>
                                </a>
                            </li>
                            @endIf
                        </ul>
                    </li>
                    @endIf
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Phiếu báo hàng về</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('inlandProductArrivedNotify.index') }}">
                                    <span class="pcoded-mtext">Danh sách phiếu</span>
                                </a>
                            </li>
                            @if (Auth::user()->can('Mua hàng'))
                            <li class="">
                                <a href="{{ route('inlandProductArrivedNotify.create') }}">
                                    <span class="pcoded-mtext">Tạo phiếu</span>
                                </a>
                            </li>
                            @endIf
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Phiếu báo hàng về (HĐNT)</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('ruleInlandProductArrivedNotify.index') }}">
                                    <span class="pcoded-mtext">Danh sách phiếu</span>
                                </a>
                            </li>
                            @if (Auth::user()->can('Mua hàng'))
                            <li class="">
                                <a href="{{ route('ruleInlandProductArrivedNotify.create') }}">
                                    <span class="pcoded-mtext">Tạo phiếu</span>
                                </a>
                            </li>
                            @endIf
                        </ul>
                    </li>
                </ul>
            </li>

            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-mtext"><i class="fa fa-cart-plus"></i> Mua hàng ngoài</span>
                    <span class="pcoded-mcaret"></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Yêu cầu đặt hàng ngoài</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Kiểm soát yêu cầu đặt hàng ngoài'))
                            <li class="">
                                <a href="{{ route('inlandOrderRequest.forApprover') }}">
                                    <span class="pcoded-mtext">Kiểm soát</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Duyệt yêu cầu đặt hàng ngoài'))
                            <li class="">
                                <a href="{{ route('inlandOrderRequest.forDepartmentApprover') }}">
                                    <span class="pcoded-mtext">Trưởng phòng</span>
                                </a>
                            </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('inlandOrderRequest.index') }}">
                                    <span class="pcoded-mtext">Danh sách yêu cầu</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('inlandOrderRequest.forBuyer') }}">
                                    <span class="pcoded-mtext">Danh sách yêu cầu cần đi mua</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('inlandOrderRequest.create') }}">
                                    <span class="pcoded-mtext">Tạo yêu cầu</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Hợp đồng mua hàng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Duyệt hợp đồng đặt hàng ngoài'))
                            <li class="">
                                <a href="{{ route('inlandBuyContract.forApprover') }}">
                                    <span class="pcoded-mtext">Duyệt hợp đồng</span>
                                </a>
                            </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('inlandBuyContract.index') }}">
                                    <span class="pcoded-mtext">Danh sách hợp đồng</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="">
                        <a href="{{ route('productArrivedNotify.index') }}">
                            <span class="pcoded-mtext">Phiếu báo hàng về</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-mtext"><i class="fa fa-cart-plus"></i> Nhập khẩu (cũ)</span>
                    <span class="pcoded-mcaret"></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Yêu cầu đặt hàng nhập khẩu</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Tổng hợp đặt hàng'))
                            <li class="">
                                <a href="{{ route('orderRequest.forApprover') }}">
                                    <span class="pcoded-mtext">Đại diện hãng</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Duyệt yêu cầu đặt hàng'))
                            <li class="">
                                <a href="{{ route('orderRequest.forDepartmentApprover') }}">
                                    <span class="pcoded-mtext">Trưởng phòng</span>
                                </a>
                            </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('orderRequest.index') }}">
                                    <span class="pcoded-mtext">Danh sách yêu cầu</span>
                                </a>
                            </li>
                            <!-- <li class="">
                                <a href="{{ route('orderRequest.create') }}">
                                    <span class="pcoded-mtext">Tạo yêu cầu</span>
                                </a>
                            </li> -->
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Tổng hợp đặt hàng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Tổng hợp đặt hàng'))
                            <li class="">
                                <a href="{{ route('orderNotification.create') }}">
                                    <span class="pcoded-mtext">Tạo thông báo</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('orderNotification.forCreator') }}">
                                    <span class="pcoded-mtext">Đại diện hãng</span>
                                </a>
                            </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('orderNotification.index') }}">
                                    <span class="pcoded-mtext">Danh sách tổng hợp đặt hàng</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @if (Auth::user()->can('Mua hàng') || Auth::user()->can('Duyệt đơn hỏi hàng - PO') || Auth::user()->can('Tổng hợp đặt hàng') || Auth::user()->can('Xem đơn hàng theo hãng của phòng'))
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Đơn hàng theo hãng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Xem đơn hàng theo hãng của phòng'))
                            <li class="">
                                <a href="{{ route('orderSummary.ofDepartment') }}">
                                    <span class="pcoded-mtext">Đơn hàng của phòng</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Duyệt đơn hỏi hàng - PO'))
                            <li class="">
                                <a href="{{ route('orderSummary.forFirstApprover') }}">
                                    <span class="pcoded-mtext">Duyệt đơn hỏi hàng - PO</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Mua hàng'))
                            <li class="">
                                <a href="{{ route('orderSummary.forApprover') }}">
                                    <span class="pcoded-mtext">Xuất nhập khẩu</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Tổng hợp đặt hàng'))
                            <li class="">
                                <a href="{{ route('orderSummary.index') }}">
                                    <span class="pcoded-mtext">Danh sách đơn hàng</span>
                                </a>
                            </li>
                            @endIf
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Phụ lục đơn hàng theo hãng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Mua hàng'))
                            <li class="">
                                <a href="{{ route('summaryAnnex.forApprover') }}">
                                    <span class="pcoded-mtext">Xuất nhập khẩu</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Duyệt đơn hỏi hàng - PO'))
                            <li class="">
                                <a href="{{ route('summaryAnnex.forFirstApprover') }}">
                                    <span class="pcoded-mtext">Duyệt phụ lục</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Tổng hợp đặt hàng'))
                            <li class="">
                                <a href="{{ route('summaryAnnex.index') }}">
                                    <span class="pcoded-mtext">Danh sách phụ lục điều chỉnh</span>
                                </a>
                            </li>
                            @endIf
                        </ul>
                    </li>
                    @endIf
                    @if (Auth::user()->can('Mua hàng') || Auth::user()->can('Duyệt đề xuất đặt hàng'))
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Đề xuất duyệt Proforma Invoice</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Duyệt đề xuất đặt hàng'))
                            <li class="">
                                <a href="{{ route('buyRequest.forApprover') }}">
                                    <span class="pcoded-mtext">Duyệt đề xuất</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Mua hàng'))
                            <li class="">
                                <a href="{{ route('buyRequest.index') }}">
                                    <span class="pcoded-mtext">Danh sách đề xuất</span>
                                </a>
                            </li>
                            @endIf
                        </ul>
                    </li>
                    @endIf
                    @if (Auth::user()->can('Mua hàng') || Auth::user()->can('Duyệt hợp đồng đặt hàng'))
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Hợp đồng mua hàng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Duyệt hợp đồng đặt hàng'))
                            <li class="">
                                <a href="{{ route('buyContract.forApprover') }}">
                                    <span class="pcoded-mtext">Duyệt hợp đồng</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Mua hàng'))
                            <li class="">
                                <a href="{{ route('buyContract.index') }}">
                                    <span class="pcoded-mtext">Danh sách hợp đồng</span>
                                </a>
                            </li>
                            @endIf
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Phụ lục điều chỉnh hợp đồng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Duyệt hợp đồng đặt hàng'))
                            <li class="">
                                <a href="{{ route('buyContract.forApprover') }}">
                                    <span class="pcoded-mtext">Duyệt phụ lục</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Mua hàng'))
                            <li class="">
                                <a href="{{ route('buyContract.index') }}">
                                    <span class="pcoded-mtext">Danh sách phụ lục</span>
                                </a>
                            </li>
                            @endIf
                        </ul>
                    </li>
                    @endIf
                    <li class="">
                        <a href="{{ route('productArrivedNotify.index') }}">
                            <span class="pcoded-mtext">Phiếu báo hàng về</span>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-mtext"><i class="fa fa-cart-plus"></i> Nhập khẩu</span>
                    <span class="pcoded-mcaret"></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Yêu cầu đặt hàng nhập khẩu</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Tổng hợp đặt hàng'))
                            <li class="">
                                <a href="{{ route('orderRequest2.forApprover') }}">
                                    <span class="pcoded-mtext">Đại diện hãng</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Duyệt yêu cầu đặt hàng'))
                            <li class="">
                                <a href="{{ route('orderRequest2.forDepartmentApprover') }}">
                                    <span class="pcoded-mtext">Trưởng phòng</span>
                                </a>
                            </li>
                            @endIf
                            <li class="">
                                @if (Auth::user()->canViewMenuAll())
                                <a href="{{ route('orderRequest2.all') }}">
                                    <span class="pcoded-mtext">Danh sách yêu cầu</span>
                                </a>
                                @else
                                <a href="{{ route('orderRequest2.index') }}">
                                    <span class="pcoded-mtext">Danh sách yêu cầu</span>
                                </a>
                                @endif
                            </li>
                            <li class="">
                                <a href="{{ route('orderRequest2.create') }}">
                                    <span class="pcoded-mtext">Tạo yêu cầu</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Tổng hợp đặt hàng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Tổng hợp đặt hàng'))
                            <li class="">
                                <a href="{{ route('orderNotification2.create') }}">
                                    <span class="pcoded-mtext">Tạo thông báo</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('orderNotification2.forCreator') }}">
                                    <span class="pcoded-mtext">Đại diện hãng</span>
                                </a>
                            </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('orderNotification2.index') }}">
                                    <span class="pcoded-mtext">Danh sách tổng hợp đặt hàng</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @if (Auth::user()->can('Mua hàng') || Auth::user()->can('Duyệt đơn hỏi hàng - PO') || Auth::user()->can('Tổng hợp đặt hàng') || Auth::user()->can('Xem đơn hàng theo hãng của phòng'))
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Đơn hàng theo hãng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Xem đơn hàng theo hãng của phòng'))
                            <li class="">
                                <a href="{{ route('orderSummary2.index', ['type' => 'department']) }}">
                                    <span class="pcoded-mtext">Đơn hàng của phòng</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Duyệt đơn hỏi hàng - PO'))
                            <li class="">
                                <a href="{{ route('orderSummary2.forFirstApprover') }}">
                                    <span class="pcoded-mtext">Duyệt đơn hỏi hàng - PO</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Tổng hợp đặt hàng'))
                            <li class="">
                                <a href="{{ route('orderSummary2.index') }}">
                                    <span class="pcoded-mtext">Danh sách đơn hàng</span>
                                </a>
                            </li>
							<li class="">
                                <a href="{{ route('orderSummary2.ofSupplier') }}">
                                    <span class="pcoded-mtext">Tổng hợp theo NCC</span>
                                </a>
                            </li>
                            @endIf
                        </ul>
                    </li>
                    @endIf
                    @if (Auth::user()->can('Tổng hợp đặt hàng') || Auth::user()->can('Mua hàng') || Auth::user()->can('Duyệt hợp đồng đặt hàng'))
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Hợp đồng mua hàng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Duyệt hợp đồng đặt hàng'))
                            <li class="">
                                <a href="{{ route('buyContract2.index') }}?type=approve">
                                    <span class="pcoded-mtext">Duyệt hợp đồng</span>
                                </a>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Mua hàng'))
                            <li class="">
                                <a href="{{ route('buyContract2.index') }}?type=xnk">
                                    <span class="pcoded-mtext">Xuất nhập khẩu</span>
                                </a>
                            </li>
                            @endIf
							<li class="">
                                <a href="{{ route('buyContract2.index') }}">
                                    <span class="pcoded-mtext">Hợp đồng đã tạo</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endIf
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Phiếu báo hàng về</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('productArrivedNotify2.index') }}">
                                    <span class="pcoded-mtext">Danh sách phiếu</span>
                                </a>
                            </li>
                            @if (Auth::user()->can('Mua hàng'))
                            <li class="">
                                <a href="{{ route('productArrivedNotify2.create') }}">
                                    <span class="pcoded-mtext">Tạo phiếu</span>
                                </a>
                            </li>
                            @endIf
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Tổng hợp chi phí nhập khẩu</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Kế toán mua hàng'))
                            <li class="">
                                <a href="{{ route('orderImportRequest.index') }}?type=approve">
                                    <span class="pcoded-mtext">Duyệt phiếu</span>
                                </a>
                            </li>
                            @endIf
                            <li class="">
                                <a href="{{ route('orderImportRequest.index') }}">
                                    <span class="pcoded-mtext">Danh sách phiếu</span>
                                </a>
                            </li>
                            @if (Auth::user()->can('Mua hàng'))
                            <li class="">
                                <a href="{{ route('orderImportRequest.create') }}">
                                    <span class="pcoded-mtext">Tạo phiếu</span>
                                </a>
                            </li>
                            @endIf
                        </ul>
                    </li>
                    <li class="">
                        <a href="{{ route('orderSummary2.stockOrderReport') }}">
                            <span class="pcoded-mtext">Theo dõi đặt tồn kho</span>
                        </a>
                    </li>
					<li class="">
						<a href="{{ route('ShippingCondition.index') }}">
							<span class="pcoded-mtext">Điều kiện giao hàng</span>
						</a>
					</li>
					<li class="">
						<a href="{{ route('Port.index') }}">
							<span class="pcoded-mtext">Danh mục cảng đi - cảng đến</span>
						</a>
					</li>
                </ul>
            </li>


            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-mtext"><i class="fa fa-money"></i> Kế toán</span>
                    <span class="pcoded-mcaret"></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Quản lý giá</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="#">
                                    <span class="pcoded-mtext">Giá nhập</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="#">
                                    <span class="pcoded-mtext">Giá bán</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Quản lý quỹ</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('paymentRequest.index') }}">
                                    <span class="pcoded-mtext">Phiếu đề nghị thanh toán</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('receipt.index') }}">
                                    <span class="pcoded-mtext">Phiếu thu</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="#">
                                    <span class="pcoded-mtext">Phiếu chi</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="#">
                                    <span class="pcoded-mtext">Giấy báo có</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="#">
                                    <span class="pcoded-mtext">Giấy báo nợ</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Khai báo</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('beginningStock.index') }}">
                                    <span class="pcoded-mtext">Khai báo đầu kỳ tồn kho</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('cost.index') }}">
                                    <span class="pcoded-mtext">Danh mục chi phí</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Mua hàng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="#">
                                    <span class="pcoded-mtext">Phiếu nhập mua hàng</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="#">
                                    <span class="pcoded-mtext">Phiếu nhập hàng bán bị trả lại</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="#">
                                    <span class="pcoded-mtext">Phiếu nhập chi phí mua hàng</span>
                                </a>
                            </li>

                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Bán hàng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="#">
                                    <span class="pcoded-mtext">Phiếu xuất hàng</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="#">
                                    <span class="pcoded-mtext">Phiếu xuất trả lại NCC</span>
                                </a>
                            </li>

                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Quản lý giữ hàng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li>
                                <a href="{{ route('warehouseInfo.prepickIndex') }}">
                                    <span class="pcoded-mtext">Danh sách hàng giữ</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('warehouseInfo.accountingExpiringPrepick') }}">
                                    <span class="pcoded-mtext">Hàng sắp hết hạn giữ</span>
                                </a>
                            </li>
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Điều chuyển hàng giữ</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->is_warehouse_accountant)
                                    <li>
                                        <a href="{{ route('prepickTransfer.forAccounting') }}">
                                            <span class="pcoded-mtext">Yêu cầu cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    <li>
                                        <a href="{{ route('prepickTransfer.index') }}">
                                            <span class="pcoded-mtext">Yêu cầu đã tạo</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('prepickTransfer.create') }}">
                                            <span class="pcoded-mtext">Tạo yêu cầu</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
							<li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Điều chuyển hàng giữ (mới)</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->is_warehouse_accountant)
                                    <li>
                                        <a href="{{ route('PrepickTransfer2.index') }}?type=approve">
                                            <span class="pcoded-mtext">Yêu cầu cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    <li>
                                        <a href="{{ route('PrepickTransfer2.index') }}">
                                            <span class="pcoded-mtext">Yêu cầu đã tạo</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('PrepickTransfer2.create') }}">
                                            <span class="pcoded-mtext">Tạo yêu cầu</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a href="{{ route('prepickExtendRequest.forAccounting') }}">
                                    <span class="pcoded-mtext">Gia hạn hàng giữ</span>
                                </a>
                            </li>
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Yêu cầu hủy hàng giữ</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->is_warehouse_accountant)
                                    <li>
                                        <a href="{{ route('prepickCancelRequest.forAccounting') }}">
                                            <span class="pcoded-mtext">Yêu cầu cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    <li>
                                        <a href="{{ route('prepickCancelRequest.index') }}">
                                            <span class="pcoded-mtext">Yêu cầu đã tạo</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('prepickCancelRequest.create') }}">
                                            <span class="pcoded-mtext">Tạo yêu cầu</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Quản lý hàng mượn</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li>
                                <a href="{{ route('warehouseInfo.borrowIndex') }}">
                                    <span class="pcoded-mtext">Danh sách hàng mượn</span>
                                </a>
                            </li>
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Yêu cầu xuất bán hàng mượn</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->can('Kế toán kho'))
                                    <li>
                                        <a href="{{ route('borrowSellRequest.forAccounting') }}">
                                            <span class="pcoded-mtext">Yêu cầu cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    <li>
                                        <a href="{{ route('borrowSellRequest.index') }}">
                                            <span class="pcoded-mtext">Yêu cầu đã tạo</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('borrowSellRequest.create') }}">
                                            <span class="pcoded-mtext">Tạo yêu cầu</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @if (Auth::user()->can('Kế toán kho'))
                            <li>
                                <a href="{{ route('borrowSell.index') }}">
                                    <span class="pcoded-mtext">Phiếu xuất bán hàng mượn đã tạo</span>
                                </a>
                            </li>
                            @endIf
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Yêu cầu xuất hàng mượn</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->can('Kế toán kho'))
                                    <li>
                                        <a href="{{ route('borrowExportRequest.forAccounting') }}">
                                            <span class="pcoded-mtext">Yêu cầu cần duyệt</span>
                                        </a>
                                    </li>
                                    @endIf
                                    <li>
                                        <a href="{{ route('borrowExportRequest.index') }}">
                                            <span class="pcoded-mtext">Yêu cầu đã tạo</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('borrowExportRequest.create') }}">
                                            <span class="pcoded-mtext">Tạo yêu cầu</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            @if (Auth::user()->can('Kế toán kho'))
                            <li>
                                <a href="{{ route('borrowExport.index') }}">
                                    <span class="pcoded-mtext">Phiếu xuất hàng mượn</span>
                                </a>
                            </li>
                            @endIf
                            <li>
                                <a href="{{ route('warehouseInfo.accountingExpiringBorrow') }}">
                                    <span class="pcoded-mtext">Hàng sắp hết hạn mượn</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('borrowExtendRequest.forAccounting') }}">
                                    <span class="pcoded-mtext">Gia hạn hàng mượn</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="">
                        <a href="{{ route('accountingInfo.activities') }}">
                            <span class="pcoded-mtext">Hoạt động kế toán</span>
                        </a>
                    </li>
                </ul>

            </li>

            {{-- <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-mtext"><i class="fa fa-phone-square"></i> CSKH</span>
                    <span class="pcoded-mcaret"></span>
                </a>
            </li> --}}
            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-mtext"><i class="fa fa-pie-chart"></i> Báo cáo</span>
                    <span class="pcoded-mcaret"></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="">
                        <a href="{{ route('analytics') }}">
                            <span class="pcoded-mtext">Các báo cáo kinh doanh</span>
                        </a>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Báo cáo hoạt động nhập/xuất</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('warehouseReport.exportAction') }}">
                                    <span class="pcoded-mtext">Xuất kho</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('warehouseReport.importAction') }}">
                                    <span class="pcoded-mtext">Nhập kho</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Báo cáo vận chuyển</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('report.contractDelivery') }}">
                                    <span class="pcoded-mtext">Theo hợp đồng</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('report.employeeDelivery') }}">
                                    <span class="pcoded-mtext">Theo nhân viên</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('report.supplierDelivery') }}">
                                    <span class="pcoded-mtext">Theo nhà cung cấp</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @if (Auth::user()->can('Thủ kho'))
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Báo cáo thủ kho</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('warehouseReport.stockCard') }}">
                                    <span class="pcoded-mtext">Thẻ kho</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('warehouseReport.warehouseReport') }}">
                                    <span class="pcoded-mtext">Báo cáo tồn kho theo hàng hóa</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('warehouseReport.multiWarehouseReport') }}">
                                    <span class="pcoded-mtext">Báo cáo tồn theo kho</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('warehouseReport.changeSummaryReport') }}">
                                    <span class="pcoded-mtext">Tổng hợp xuất nhập tồn</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('warehouseReport.inventoryByLocationReport') }}">
                                    <span class="pcoded-mtext">Báo cáo hàng tồn theo vị trí</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endIf
                    @if (Auth::user()->can('Kế toán kho'))
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Báo cáo kế toán kho</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('warehouseReport.accountingStockCard') }}">
                                    <span class="pcoded-mtext">Sổ chi tiết vật tư</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('warehouseReport.saleReport') }}">
                                    <span class="pcoded-mtext">Báo cáo bán hàng</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('warehouseReport.orderImportReport') }}">
                                    <span class="pcoded-mtext">Báo cáo nhập mua hàng</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('warehouseReport.accountingWarehouseReport') }}">
                                    <span class="pcoded-mtext">Báo cáo tồn kho kế toán theo hàng hóa</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('warehouseReport.accountingMultiWarehouseReport') }}">
                                    <span class="pcoded-mtext">Báo cáo tồn theo kho kế toán</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('warehouseReport.accountingChangeSummaryReport') }}">
                                    <span class="pcoded-mtext">Tổng hợp xuất nhập tồn kế toán</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('warehouseReport.longStockReport') }}">
                                    <span class="pcoded-mtext">Hàng tồn lâu</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endIf
                    <li class="">
                        <a href="{{ route('warehouseReport.directExport') }}">
                            <span class="pcoded-mtext">Báo cáo nhập xuất thẳng</span>
                        </a>
                    </li>
                    <li class="">
                        <a href="{{ route('warehouse.forActivities') }}">
                            <span class="pcoded-mtext">Theo dõi hoạt động kho</span>
                        </a>
                    </li>
                </ul>

            </li>

            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-mtext"><i class="fa fa-cog"></i> Cấu hình</span>
                    <span class="pcoded-mcaret"></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="">
                        <a href="{{ route('templateIndex') }}">
                            <span class="pcoded-mtext">Quản lý mẫu in</span>
                        </a>
                    </li>
                    <li class="">
                        <a href="{{ route('tutorial.index') }}">
                            <span class="pcoded-mtext">Quản lý video hướng dẫn</span>
                        </a>
                    </li>
                    <li class="">
                        <a href="{{ route('post.index') }}">
                            <span class="pcoded-mtext">Quản lý bài viết hướng dẫn</span>
                        </a>
                    </li>
                    <li class="">
                        <a href="{{ route('configs.edit') }}">
                            <span class="pcoded-mtext">Cấu hình hệ thống</span>
                        </a>
                    </li>
                </ul>

            </li>

            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-mtext"><i class="fa fa-thumbs-up"></i> Phê duyệt</span>
                    <span class="pcoded-mcaret"></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Hàng hóa</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li>
                                <a href="{{ route('tmpProductIndex') }}">
                                    <span class="pcoded-mtext">Danh sách hàng tạm</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @if (Auth::user()->can('Duyệt hợp đồng'))
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Hợp đồng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('contractIndex') }}?type=approved">
                                    <span class="pcoded-mtext">Hợp đồng đã duyệt</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('contractIndex') }}?type=waiting">
                                    <span class="pcoded-mtext">Hợp đồng chờ duyệt</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('contractIndex') }}?type=valid_approved">
                                    <span class="pcoded-mtext">Hợp đồng đã hiệu lực</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('contractIndex') }}?type=valid_waiting">
                                    <span class="pcoded-mtext">Hợp đồng chờ hiệu lực</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                        <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                            <a href="javascript:void(0)">
                                <span class="pcoded-micon"><i class="ti-home"></i></span>
                                <span class="pcoded-mtext" data-i18n="nav.dash.main">Hợp đồng thanh lý</span>
                                <span class="pcoded-mcaret"></span>
                            </a>
                            <ul class="pcoded-submenu">
                                <li class="">
                                    <a href="{{ route('liquidationContractIndex') }}?type=approved">
                                        <span class="pcoded-mtext">Hợp đồng đã duyệt</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('liquidationContractIndex') }}?type=waiting">
                                        <span class="pcoded-mtext">Hợp đồng chờ duyệt</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('liquidationContractIndex') }}?type=valid_approved">
                                        <span class="pcoded-mtext">Hợp đồng đã hiệu lực</span>
                                    </a>
                                </li>
                                <li class="">
                                    <a href="{{ route('liquidationContractIndex') }}?type=valid_waiting">
                                        <span class="pcoded-mtext">Hợp đồng chờ hiệu lực</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Đơn hàng</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('saleOrder.index') }}?type=approved">
                                    <span class="pcoded-mtext">Đơn hàng đã duyệt</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('saleOrder.index') }}?type=waiting">
                                    <span class="pcoded-mtext">Đơn hàng chờ duyệt</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                        <a href="javascript:void(0)">
                            <span class="pcoded-micon"><i class="ti-home"></i></span>
                            <span class="pcoded-mtext" data-i18n="nav.dash.main">Hợp đồng nguyên tắc</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            <li class="">
                                <a href="{{ route('ruleContract.index') }}?type=approved">
                                    <span class="pcoded-mtext">Hợp đồng nguyên tắc đã duyệt</span>
                                </a>
                            </li>
                            <li class="">
                                <a href="{{ route('ruleContract.index') }}?type=waiting">
                                    <span class="pcoded-mtext">Hợp đồng nguyên tắc chờ duyệt</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                    @endif
                    <li class="pcoded-hasmenu">
                        <a href="javascript:void(0)">
                            <span class="pcoded-mtext"> Mua hàng ngoài</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Kiểm soát yêu cầu đặt hàng ngoài') || Auth::user()->can('Duyệt yêu cầu đặt hàng ngoài'))
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Yêu cầu đặt hàng ngoài</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->can('Kiểm soát yêu cầu đặt hàng ngoài'))
                                    <li class="">
                                        <a href="{{ route('inlandOrderRequest.forApprover') }}">
                                            <span class="pcoded-mtext">Kiểm soát</span>
                                        </a>
                                    </li>
                                    @endIf
                                    @if (Auth::user()->can('Duyệt yêu cầu đặt hàng ngoài'))
                                    <li class="">
                                        <a href="{{ route('inlandOrderRequest.forDepartmentApprover') }}">
                                            <span class="pcoded-mtext">Trưởng phòng</span>
                                        </a>
                                    </li>
                                    @endIf
                                </ul>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Duyệt hợp đồng đặt hàng ngoài'))
                            <li class="">
                                <a href="{{ route('inlandBuyContract.forApprover') }}">
                                    <span class="pcoded-mtext">Duyệt hợp đồng</span>
                                </a>
                            </li>
                            @endIf
                        </ul>
                    </li>

                    <li class="pcoded-hasmenu">
                        <a href="javascript:void(0)">
                            <span class="pcoded-mtext"> Nhập khẩu</span>
                            <span class="pcoded-mcaret"></span>
                        </a>
                        <ul class="pcoded-submenu">
                            @if (Auth::user()->can('Tổng hợp đặt hàng') || Auth::user()->can('Duyệt yêu cầu đặt hàng'))
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Yêu cầu đặt hàng nhập khẩu</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->can('Tổng hợp đặt hàng'))
                                    <li class="">
                                        <a href="{{ route('orderRequest2.forApprover') }}">
                                            <span class="pcoded-mtext">Đại diện hãng</span>
                                        </a>
                                    </li>
                                    @endIf
                                    @if (Auth::user()->can('Duyệt yêu cầu đặt hàng'))
                                    <li class="">
                                        <a href="{{ route('orderRequest2.forDepartmentApprover') }}">
                                            <span class="pcoded-mtext">Trưởng phòng</span>
                                        </a>
                                    </li>
                                    @endIf
                                </ul>
                            </li>
                            @endIf
                            @if (Auth::user()->can('Mua hàng') || Auth::user()->can('Duyệt đơn hỏi hàng - PO'))
                            <li class="pcoded-hasmenu is-hover" subitem-icon="style6" dropdown-icon="style1">
                                <a href="javascript:void(0)">
                                    <span class="pcoded-micon"><i class="ti-home"></i></span>
                                    <span class="pcoded-mtext" data-i18n="nav.dash.main">Đơn hàng theo hãng</span>
                                    <span class="pcoded-mcaret"></span>
                                </a>
                                <ul class="pcoded-submenu">
                                    @if (Auth::user()->can('Duyệt đơn hỏi hàng - PO'))
                                    <li class="">
                                        <a href="{{ route('orderSummary2.forFirstApprover') }}">
                                            <span class="pcoded-mtext">Duyệt đơn hỏi hàng - PO</span>
                                        </a>
                                    </li>
                                    @endIf
                                    @if (Auth::user()->can('Mua hàng'))
                                    <li class="">
                                        <a href="{{ route('orderSummary2.forApprover') }}">
                                            <span class="pcoded-mtext">Xuất nhập khẩu</span>
                                        </a>
                                    </li>
                                    @endIf
                                </ul>
                            </li>
                            @endIf
                        </ul>
                    </li>
                </ul>
            </li>
            {{-- <li class="">
                <a href="{{ route('tutorial.show') }}">
            <span class="pcoded-mtext"><i class="fa fa-book"></i> Hướng dẫn</span>
            </a>
            </li> --}}

            <li class="pcoded-hasmenu">
                <a href="javascript:void(0)">
                    <span class="pcoded-mtext"><i class="fa fa-book"></i> Hướng dẫn</span>
                    <span class="pcoded-mcaret"></span>
                </a>
                <ul class="pcoded-submenu">
                    <li class="">
                        <a href="{{ route('tutorial.show') }}">
                            <span class="pcoded-mtext">Video hướng dẫn</span>
                        </a>
                    </li>
                    <li class="">
                        <a href="{{ route('post.showPage') }}">
                            <span class="pcoded-mtext">Bài viết hướng dẫn</span>
                        </a>
                    </li>
                </ul>

            </li>

        </ul>
    </div>
</nav>
