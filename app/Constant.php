<?php

namespace App;

class Constant
{
    public CONST SHIPPING_METHODS = [
		1 => "Hàng không",
		2 => "Đường biển",
		3 => "Đường bộ"
	];

	public CONST SHIPPING_PAYMENTS = [
		1 => "Tiền Mặt",
		2 => "Chuyển Khoản",
	];

	public CONST REPORT_TYPES = [
		1 => "Thương hiệu",
		2 => "Tính chất hàng hóa",
		3 => "Hãng sản xuất",
		4 => "Loại hàng hóa",
		5 => "Nhóm hàng hóa",
		6 => "Model"
	];

	public CONST REPORT_TYPE_DETAIL = [
		1 => "Nhân viên",
		2 => "Thị trường",
		3 => "Nhóm khách hàng"
	];

    public CONST REPORT_PRODUCT_TYPES = [
		2 => "Tính chất hàng hóa",
		4 => "Loại hàng hóa",
		5 => "Nhóm hàng hóa",
		6 => "Model"
	];

    public CONST REPORT_PRODUCT_TYPE_DETAIL = [
		1 => "Phòng ban",
		2 => "Hãng sản xuất",
		3 => "Thị trường",
	];
}
