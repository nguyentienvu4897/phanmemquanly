const PRODUCT_TYPES = [
    {
        id: "product",
        value: "product",
        name: "Máy móc, thiết bị"
    },
    {
        id: "tool_and_device",
        value: "tool_and_device",
        name: "Dụng cụ và thiết bị chuyên dùng"
    },
    {
        id: "tool",
        value: "tool",
        name: "Dụng cụ cầm tay"
    },
    {
        id: "accessories",
        value: "accessories",
        name: "Phụ tùng, phụ kiện cho thiết bị"
    },
    {
        id: "automotive_parts",
        value: "automotive_parts",
        name: "Phụ tùng ô tô"
    },
    {
        id: "supplies",
        value: "supplies",
        name: "Vật tư"
    },
    {
        id: "tire_making_materials",
        value: "tire_making_materials",
        name: "Vật tư làm lốp"
    },
    {
        id: "lubricant",
        value: "lubricant",
        name: "Dầu nhờn"
    },
    {
        id: "cleaning_chemicals",
        value: "cleaning_chemicals",
        name: "Hóa chất làm sạch"
    },
    {
        id: "weld_materials",
        value: "weld_materials",
        name: "Vật tư hàn"
    },
    {
        id: "product_wait_build",
        value: "product_wait_build",
        name: "Chờ sửa chữa, lắp ghép"
    },
    {
        id: "product_tooth_and_accessories",
        value: "product_tooth_and_accessories",
        name: "Răng và phụ kiện"
    },
    {
        id: "product_dental_equipment_and_accessories",
        value: "product_dental_equipment_and_accessories",
        name: "Chỉnh nha và phụ kiện"
    },
    // {
    //     id: "no_sale",
    //     value: "no_sale",
    //     name: "Không bán được"
    // }
];

const WARRANTY_REPAIR_HANDLE_ACTION = [
    {
        id: 1,
        name: 'Tư vấn điện thoại'
    },
    {
        id: 2,
        name: 'Cung cấp thông tin làm báo giá'
    },
    // {
    //     id: 3,
    //     name: 'Giao việc'
    // }
]

const ALL_PRODUCT_TYPES = PRODUCT_TYPES.concat([
    {
        id: "service_product",
        value: "service_product",
        name: "Hàng hoá làm dịch vụ"
    }
])

const SERVICE_PRODUCT_TYPES = [
    {
        id: 'old_product',
        name: 'Trang thiết bị cũ'
    },
    {
        id: 'other_product',
        name: 'Trang thiết bị không của Tân Phát'
    }
]

const cates = [
    // {id: 'hang_nhap_thuong_xuyen', name: 'Nhập thường xuyên'},
    // {id: 'hang_nhap_theo_yeu_cau', name: 'Nhập theo yêu cầu'},
    // {id: 'hang_nhap_mau', name: 'Nhập mẫu'},
    // // {id: 'hang_mua_ngoai', name: 'Hàng mua ngoài'},
    // {id: 'hang_bao_hanh', name: 'Bảo hành, sửa chữa'},
    // {id: 'hang_ban_not_ton_kho', name: 'Hàng tồn kho giảm giá cao thúc đẩy bán'},
    // {id: 'san_pham_ngung_kinh_doanh', name: 'Sản phẩm ngừng kinh doanh'},
    // {id: 'hang_cho_thue', name: 'Hàng cho thuê'},
    // {id: 'hang_trung_bay_thanh_ly', name: 'Hàng trưng bày và cần thanh lý'},
    // {id: 'hang_thanh_ly', name: 'Hàng thanh lý'},
    // {id: 'hang_khong_ban_duoc', name: 'Hàng không bán được'},

    {id: 'hang_trung_bay_thanh_ly', name: 'Hàng trưng bày và cần thanh lý'},
    {id: 'hang_ban_not_ton_kho', name: 'Hàng tồn kho giảm giá cao thúc đẩy bán'},
    {id: 'hang_tieu_chuan', name: 'Hàng tiêu chuẩn'},
    {id: 'hang_nhap_thuong_xuyen', name: 'Nhập thường xuyên'},
    {id: 'hang_nhap_theo_yeu_cau', name: 'Nhập theo yêu cầu'},
    {id: 'hang_du_an_trong_diem', name: 'Hàng dự án trọng điểm'},
    {id: 'hang_nhap_mau', name: 'Nhập mẫu'},
    {id: 'hang_bao_hanh', name: 'Bảo hành, sửa chữa'},
    {id: 'hang_cho_thue', name: 'Hàng cho thuê'},
    {id: 'san_pham_ngung_kinh_doanh', name: 'Sản phẩm ngừng kinh doanh'},



];

const cates_for_sync_product = [
    {id: 'hang_nhap_thuong_xuyen', name: 'Nhập thường xuyên'},
    {id: 'hang_nhap_theo_yeu_cau', name: 'Nhập theo yêu cầu'},
    {id: 'hang_du_an_trong_diem', name: 'Hàng dự án trọng điểm'},
    {id: 'hang_nhap_mau', name: 'Nhập mẫu'},
    {id: 'hang_bao_hanh', name: 'Bảo hành, sửa chữa'},
    {id: 'ban_not_ton_kho', name: 'Bán nốt tồn kho'},
    {id: 'hang_ban_not_ton_kho', name: 'Hàng tồn kho giảm giá cao thúc đẩy bán'},
    {id: 'hang_trung_bay_thanh_ly', name: 'Hàng trưng bày và cần thanh lý'},
    {id: 'san_pham_ngung_kinh_doanh', name: 'Sản phẩm ngừng kinh doanh'},
    {id: 'hang_cho_thue', name: 'Hàng cho thuê'},
    // {id: 'hang_thanh_ly', name: 'Hàng thanh lý'},
    // {id: 'hang_khong_ban_duoc', name: 'Hàng không bán được'},
];

const all_cates = cates.concat([
    {id: 'service_product', name: 'Hàng hoá làm dịch vụ'}
])

const EXPORT_TYPES = [
    // {id: 1, name: "Xuất bán"},
    {id: 14, name: "Xuất bán hàng"},
    {id: 15, name: "Xuất khuyến mại"},
    {id: 3, name: "Xuất mượn"},
    {id: 4, name: "Xuất trả nhà cung cấp"},
    // {id: 5, name: "Xuất điều chuyển cùng thủ kho"},
    {id: 6, name: "Xuất điều chuyển kho nội bộ"},
    {id: 7, name: "Xuất điều chuyển kho chi nhánh"},
    {id: 8, name: "Xuất khuyến mại hợp đồng nguyên tắc"},
    {id: 11, name: "Xuất bán (HĐDV)"},
	{id: 12, name: "Xuất hàng gửi"},
    {id: 2, name: "Xuất KM"},
    {id: 16, name: "Xuất bán bảo hành"},
    {id: 17, name: "Xuất bán SC - BD"},
    {id: 18, name: "Xuất sản xuất"},
    {id: 99, name: "Xuất khác"},
];

const BARCODE_TEMPLATE_TYPES = [
    {id: 1, name: "Máy móc, thiết bị"},
    {id: 2, name: "Dụng cụ cầm tay"},
    {id: 3, name: "Hóa chất, dầu, mỡ"},
    {id: 4, name: "Phụ tùng"}
];

const ALL_EXPORT_TYPES = [
    ...EXPORT_TYPES,
    {id: 9, name: "Xuất ghép"},
    {id: 10, name: "Xuất tách"},
];

const product_export_request_types = EXPORT_TYPES;

const PREPICK_TYPES = [
    {id: 1, name: "Xuất giữ thường"},
    {id: 2, name: "Xuất giữ khuyến mại"},
    {id: 3, name: "Xuất giữ HĐDV"},
    {id: 4, name: "Xuất giữ HĐDA"},
    {id: 5, name: "Xuất giữ HĐ hãng"},
	{id: 99, name: "Xuất giữ khác"}
];

const currencies = ["VNĐ", "USD", "EUR", "AUD", "CAD", "CHF", "CNY", "GBP", "HKD", "JPY", "KRW", "SGD", "THB", "RMB"];
const languages = [
    {id: 'en', name: 'Tiếng Anh'},
    {id: 'vi', name: 'Tiếng Việt'},
    {id: 'song_ngu', name: 'Song Ngữ'},
];

const buyContract2Templates = [
    {id: 'vi', name: 'Hợp đồng mua hàng (tiếng Việt)'},
    {id: 'en', name: 'Hợp đồng mua hàng (tiếng Anh)'},
    {id: 'autorpo_en', name: 'Hợp đồng mua hàng AUTORPO'}
]

const IMPORT_TYPES = [
    {id: 1, name: "Nhập hàng mua nước ngoài"},
    {id: 2, name: "Nhập hàng mua ngoài"},
    {id: 3, name: "Nhập hàng mượn trả lại"},
    {id: 4, name: "Nhập hàng bán trả lại"},
    {id: 9, name: "Nhập hàng bán(khi mượn) trả lại"},
    {id: 11, name: "Nhập hàng mua nước ngoài(mới)"},
    {id: 12, name: "Nhập hàng mua trong nước"},
    {id: 13, name: "Nhập hàng mua trong nước (HĐNT)"},
	{id: 14, name: "Nhập hàng gửi"},
    {id: 15, name: "Nhập hàng mua trong nước (TỰ DO + HÃNG)"},
    {id: 16, name: "Nhập hàng zitec"},
    {id: 99, name: "Nhập hàng khác"},
];

const ALL_IMPORT_TYPES = [
    ...IMPORT_TYPES,
    {id: 5, name: "Nhập điều chuyển cùng thủ kho"},
    {id: 6, name: "Nhập điều chuyển kho nội bộ"},
    {id: 7, name: "Nhập điều chuyển kho chi nhánh"},
    {id: 8, name: "Nhập ghép"},
    {id: 10, name: "Nhập tách"},
    {id: 11, name: "Nhập hàng mua nước ngoài(mới)"},
];

const supplier_types = [
    {id: 1, name: "Cá nhân"},
    {id: 2, name: "Tổ chức"},
    {id: 3, name: "Nước ngoài"}
];

const RULE_CONTRACT_PAYMENT_METHODS = [
    {id: 1, name: 'Thanh toán khi giao hàng'},
    {id: 2, name: 'Thanh toán gối đầu'},
    {id: 3, name: 'Thanh toán ngay'},
    {id: 4, name: 'Thanh toán theo tháng'},
];

const customer_types = [
    {id: 1, name: "Cá nhân"},
    {id: 2, name: "Tổ chức"},
];

const BUY_CONTRACT_PAYMENT_METHODS = ['TT', 'LC', 'DP', 'Cash'];
const INLAND_PAYMENT_METHODS = ['Chuyển khoản', 'Tiền mặt'];

const QUOTATION_TYPES = [
    {id: 1, name: "Thiết bị"},
    {id: 2, name: "Vật tư"}
]

const COST_TYPES = [
    {id: 1, name: "Quốc tế"},
    {id: 2, name: "Nội địa"},
    {id: 3, name: 'Nhà cung cấp quốc tế'},
    {id: 4, name: 'Báo giá dịch vụ'},
    {id: 5, name: 'Bàn giao, lắp đặt'},
    {id: 6, name: 'Dự án'},
	{id: 7, name: 'Bán hàng'},
	{id: 8, name: 'Tính giá hàng hóa'}
]

const KINDS_OF = [
    {id: 1, name: 'Chi phí phải trả'},
    {id: 2, name: 'Chi phí dịch vụ khác'}
]

const BORROW_SELL_TYPES = [
    {id: 1, name: "Hàng bán"},
    {id: 2, name: "Hàng khuyến mãi"},
]

const INVENTORY_OBJECTS = [
    {id: 1, name: "Nhân viên"},
    {id: 2, name: "Công ty"},
]

const PAYER_TYPES =  [
    {id: 1, name: "Nhân viên"},
    {id: 2, name: "Công ty"},
];

const TRANSITION_TYPES = [
    {id: 1, name: "Nhân viên vận chuyển"},
    {id: 2, name: "Công ty vận chuyển"},
    {id: 3, name: "Khách hàng vận chuyển"},
];

const WAREHOUSE_TYPES = [
    {id: 1, name: "Kho thường"},
    {id: 2, name: "Kho nhập xuất thẳng"},
    {id: 3, name: "Kho thanh lý"},
];

const DRIVER_TYPES = [
    {id: 1, name: "Lái xe ngoài"},
    {id: 2, name: "Lái xe Tân Phát"},
];

const CHECKSHEET_DETAIL_TYPES = [
    {id: 1, name: "Nhập tay"},
    {id: 2, name: "Chọn"},
];

const CHECKSHEET_DETAIL_OPTIONS = [
    {id: "OK", name: "OK"},
    {id: "NG", name: "NG"},
    {id: "-", name: "-"},
];

const DAYS = ['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'];
const TIMEKEEPING_VALUES = ['X', 'N/2', 'N'];

const SHIPPING_METHODS = [
    {id: 1, name: "Hàng không"},
    {id: 2, name: "Đường biển"},
	{id: 3, name: "Đường bộ"},
];

const SHIPPING_PAYMENTS = [
    {id: 1, name: "Tiền Mặt"},
    {id: 2, name: "Chuyển Khoản"},
];

const BILL_INCOME_REQUEST_TYPES = [
    {id: 1, name: 'Thu bán hàng'},
    {id: 2, name: 'Thu nhà cung cấp'},
    {id: 3, name: 'Thu khác'}
];

const TYPE_DEPT_FOR_SELECT = [
    {id: 1, name: 'Dư nợ đầu kì'},
    {id: 2, name: 'Dư có đầu kì'},
    {id: 3, name: 'Công nợ xuất hàng cho hợp đồng'},
    {id: 4, name: 'Công nợ trả hàng'},
    {id: 5, name: 'Công nợ thu khách hàng'},
];

const CONTRACT_TYPES = [
    {code: 'ban_hang', name: 'Bán hàng', percent: 0},
    {code: 'dich_vu', name: 'Dịch vụ', percent: 0},
    {code: 'du_an', name: 'Dự án', percent: 0},
    {code: 'nguyen_tac', name: 'Nguyên tắc', percent: 0},
];

const RULE_COMMISSIONS = [
    {
        room_qty: 2,
        delivery_address: 1,
        customer_address: 1,
        department_main_percent: 0,
        department_support_percent_1: 0,
        department_support_percent_2: 0,
    },
    {
        room_qty: 2,
        delivery_address: 1,
        customer_address: 2,
        department_main_percent: 0,
        department_support_percent_1: 0,
        department_support_percent_2: 0
    },
    {
        room_qty: 2,
        delivery_address: 3,
        customer_address: 3,
        department_main_percent: 0,
        department_support_percent_1: 0,
        department_support_percent_2: 0
    },
    {
        room_qty: 3,
        delivery_address: 1,
        customer_address: 1,
        department_main_percent: 0,
        department_support_percent_1: 0,
        department_support_percent_2: 0
    },
    {
        room_qty: 3,
        delivery_address: 1,
        customer_address: 2,
        department_main_percent: 0,
        department_support_percent_1: 0,
        department_support_percent_2: 0
    }
]






