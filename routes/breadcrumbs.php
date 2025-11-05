<?php
// Home
Breadcrumbs::for('home', function ($trail) {
    $trail->push('Home', route('home'));
});
// ==============================Products======================================//

// Home > Products
Breadcrumbs::for('products', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách Hàng hóa', route('proList'));
});
// Home > Products > Create
Breadcrumbs::for('createPro', function ($trail) {
    $trail->parent('products');
    $trail->push('Thêm mới Hàng hóa');
});
// Home > Products > Edit
Breadcrumbs::for('editPro', function ($trail) {
    $trail->parent('products');
    $trail->push('Sửa Hàng hóa');
});
// Home > Products > Edit
Breadcrumbs::for('showPro', function ($trail) {
    $trail->parent('products');
    $trail->push('Xem Hàng hóa');
});
// Home > Products > Histories
Breadcrumbs::for('historyPro', function ($trail) {
    $trail->parent('products');
    $trail->push('Lịch sử hàng hóa');
});
Breadcrumbs::for('productDeleted', function ($trail) {
    $trail->parent('products');
    $trail->push('Thùng rác');
});
// ==============================BRAND======================================//

// Home > Brands
Breadcrumbs::for('brands', function ($trail) {
    $trail->parent('home');
    $trail->push('Thương hiệu', route('brandList'));
});
// Home > Brands > Create
Breadcrumbs::for('createBrand', function ($trail) {
    $trail->parent('brands');
    $trail->push('Thêm mới thương hiệu');
});
// Home > Brands > Edit
Breadcrumbs::for('editBrand', function ($trail) {
    $trail->parent('brands');
    $trail->push('Sửa thương hiệu');
});
// ==============================ORIGIN======================================//

// Home > Origins
Breadcrumbs::for('origins', function ($trail) {
    $trail->parent('home');
    $trail->push('Xuất xứ', route('originIndex'));
});
// Home > Origins > Create
Breadcrumbs::for('createOrigin', function ($trail) {
    $trail->parent('origins');
    $trail->push('Thêm mới xuất xứ');
});
// Home > Origins > Edit
Breadcrumbs::for('editOrigin', function ($trail) {
    $trail->parent('origins');
    $trail->push('Sửa xuất xứ');
});

// ==============================MANUFAC======================================//

// Home > MANUFAC
Breadcrumbs::for('manufac', function ($trail) {
    $trail->parent('home');
    $trail->push('Hãng sản xuất', route('manufacIndex'));
});
// Home > MANUFAC > Create
Breadcrumbs::for('createManufac', function ($trail) {
    $trail->parent('manufac');
    $trail->push('Thêm mới Hãng sản xuất');
});
// Home > MANUFAC > Edit
Breadcrumbs::for('editManufac', function ($trail) {
    $trail->parent('manufac');
    $trail->push('Sửa Hãng sản xuất');
});
// ==============================GROUPs======================================//

// Home > Nhóm hàng hóa
Breadcrumbs::for('groups', function ($trail) {
    $trail->parent('home');
    $trail->push('Nhóm hàng hóa', route('groupIndex'));
});
// Home > Nhóm hàng hóa > Create
Breadcrumbs::for('createGroup', function ($trail) {
    $trail->parent('groups');
    $trail->push('Thêm mới nhóm hàng hóa');
});
// Home > Nhóm hàng hóa > Edit
Breadcrumbs::for('editGroup', function ($trail) {
    $trail->parent('groups');
    $trail->push('Sửa nhóm hàng hóa');
});

// ==============================Categories======================================//

// Home > Danh mục hàng hóa
Breadcrumbs::for('categories', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh mục hàng hóa', route('categoryIndex'));
});
// Home > Danh mục hàng hóa > Create
Breadcrumbs::for('createCategory', function ($trail) {
    $trail->parent('categories');
    $trail->push('Thêm mới Danh mục hàng hóa');
});
// Home > Danh mục hàng hóa > Edit
Breadcrumbs::for('editCategory', function ($trail) {
    $trail->parent('categories');
    $trail->push('Sửa Danh mục hàng hóa');
});
// ==============================Attributes======================================//

// Home > Thuộc tính hàng hóa
Breadcrumbs::for('Attributes', function ($trail) {
    $trail->parent('home');
    $trail->push('Thuộc tính hàng hóa', route('attributeIndex'));
});
// Home > Thuộc tính hàng hóa > Create
Breadcrumbs::for('createAttribute', function ($trail) {
    $trail->parent('Attributes');
    $trail->push('Thêm mới thuộc tính hàng hóa');
});
// Home > Thuộc tính hàng hóa > Edit
Breadcrumbs::for('editAttribute', function ($trail) {
    $trail->parent('Attributes');
    $trail->push('Sửa thuộc tính hàng hóa');
});
// ==============================Units======================================//

// Home > Đơn vị
Breadcrumbs::for('Units', function ($trail) {
    $trail->parent('home');
    $trail->push('Đơn vị hàng hóa', route('unitIndex'));
});
// Home > Thuộc tính hàng hóa > Create
Breadcrumbs::for('createUnit', function ($trail) {
    $trail->parent('Units');
    $trail->push('Thêm mới đơn vị hàng hóa');
});
// Home > Thuộc tính hàng hóa > Edit
Breadcrumbs::for('editUnit', function ($trail) {
    $trail->parent('Units');
    $trail->push('Sửa đơn vị hàng hóa');

});

// ==============================Uniteches======================================//

// Home > Đơn vị thuộc tính
Breadcrumbs::for('uniteches', function ($trail) {
    $trail->parent('home');
    $trail->push('Đơn vị thuộc tính', route('unitechesIndex'));
});
// Home > Đơn vị thuộc tính > Create
Breadcrumbs::for('createUnitech', function ($trail) {
    $trail->parent('uniteches');
    $trail->push('Thêm mới đơn vị thuộc tính');
});
// Home > Đơn vị thuộc tính > Edit
Breadcrumbs::for('editUnitech', function ($trail) {
    $trail->parent('uniteches');
    $trail->push('Sửa đơn vị thuộc tính');
});

// ==============================Employee======================================//

// Home > Employee
Breadcrumbs::for('employees', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách người dùng', route('employeeIndex'));
});
// Home > Employee > Create
Breadcrumbs::for('createEmployee', function ($trail) {
    $trail->parent('employees');
    $trail->push('Thêm mới tài khoản người dùng');
});
// Home > Employee > Edit
Breadcrumbs::for('editEmployee', function ($trail) {
    $trail->parent('employees');
    $trail->push('Sửa tài khoản người dùng');
});
// ==============================Roles======================================//

// Home > Roles
Breadcrumbs::for('roles', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách chức vụ', route('roleIndex'));
});
// Home > Role > Create
Breadcrumbs::for('createRole', function ($trail) {
    $trail->parent('roles');
    $trail->push('Thêm mới chức vụ');
});
// Home > Role > Edit
Breadcrumbs::for('editRole', function ($trail) {
    $trail->parent('roles');
    $trail->push('Sửa chức vụ');
});
// ==============================Departments======================================//

// Home > Departments
Breadcrumbs::for('departments', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách phòng ban', route('departmentIndex'));
});
// ==============================Parts======================================//

// Home > Parts
Breadcrumbs::for('parts', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách bộ phận');
});
// ==============================Teams======================================//

// Home > Teams
Breadcrumbs::for('teams', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách tổ');
});
// ==============================Major======================================//

// Home > Major
Breadcrumbs::for('majors', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách chuyên ngành');
});
// ==============================Nations======================================//

// Home > Nations
Breadcrumbs::for('nations', function ($trail) {
    $trail->parent('home');
    $trail->push('Quản lý danh sách quốc gia');
});
// ==============================Provinces======================================//

// Home > Provinces
Breadcrumbs::for('provinces', function ($trail) {
    $trail->parent('home');
    $trail->push('Quản lý danh sách Tỉnh/TP');
});
// ==============================Districts======================================//

// Home > Districts
Breadcrumbs::for('districts', function ($trail) {
    $trail->parent('home');
    $trail->push('Quản lý danh sách Quận/Huyện');
});

// ==============================Wards======================================//

// Home > Wards
Breadcrumbs::for('wards', function ($trail) {
    $trail->parent('home');
    $trail->push('Quản lý danh sách Xã/Phường');
});
// ==============================Hamlets======================================//

// Home > Hamlets
Breadcrumbs::for('hamlets', function ($trail) {
    $trail->parent('home');
    $trail->push('Quản lý danh sách Đường phố/ Thôn/ Xóm/ Tổ');
});
// ==============================Scopes======================================//

// Home > Scopes
Breadcrumbs::for('scopes', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách lĩnh vực', route('scope.index'));
});
// ==============================Chapters======================================//

// Home > Chapters
Breadcrumbs::for('chapters', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách chương', route('chapter.index'));
});
// ==============================Job Groups======================================//

// Home > Job Groups
Breadcrumbs::for('job_groups', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách nhóm công việc', route('job_group.index'));
});
// ==============================Job Clusters======================================//

// Home > Job Clusters
Breadcrumbs::for('job_clusters', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách cụm công việc', route('job_cluster.index'));
});
// ==============================Barcode======================================//

// Home > Barcodes
Breadcrumbs::for('barcodes', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách code đặt hàng', route('barcode.index'));
});
// ==============================Temp Products======================================//

// Home > Temp Products
Breadcrumbs::for('tmp_products', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách Hàng tạm', route('tmpProductIndex'));
});

// Home > Temp Products > Approve
Breadcrumbs::for('approvePro', function ($trail) {
    $trail->parent('tmp_products');
    $trail->push('Duyệt hàng hóa tạm');
});

// ==============================My Temp Products======================================//

// Home > Temp Products
Breadcrumbs::for('my_tmp_products', function ($trail) {
    $trail->parent('home');
    $trail->push('Hàng tạm của tôi', route('myTmpProductIndex'));
});

// Home > Temp Products > Approve
Breadcrumbs::for('showMyTmpProduct', function ($trail) {
    $trail->parent('my_tmp_products');
    $trail->push('Chi tiết hàng tạm');
});


// ==============================EmployeeInfo======================================//

// Home > EmployeeInfo
Breadcrumbs::for('employeeInfos', function ($trail) {
    $trail->parent('home');
    $trail->push('Quản lý hồ sơ nhân viên', route('employeeInfoIndex'));
});
// Home > EmployeeInfo > Create
Breadcrumbs::for('createEmployeeInfo', function ($trail) {
    $trail->parent('employeeInfos');
    $trail->push('Thêm mới hồ sơ nhân viên');
});
// Home > EmployeeInfo > Edit
Breadcrumbs::for('editEmployeeInfo', function ($trail) {
    $trail->parent('employeeInfos');
    $trail->push('Sửa hồ sơ nhân viên');
});
// ==============================EmployeePosition======================================//
// Home > EmployeePosition
Breadcrumbs::for('employee_positions', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách chức vụ');
});

// ==============================Quotations======================================//

// Home > Quotations
Breadcrumbs::for('quotations', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách báo giá', route('quotationIndex'));
});

// ==============================Customer groups======================================//

// Home > Customer groups
Breadcrumbs::for('customer_groups', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách nhóm khách hàng', route('customerGroupIndex'));
});

// ==============================Customers======================================//

// Home > Customers
Breadcrumbs::for('customers', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách khách hàng', route('customerIndex'));
});
// Home > Customers > Create
Breadcrumbs::for('createCustomer', function ($trail) {
    $trail->parent('customers');
    $trail->push('Thêm mới khách hàng');
});
// Home > Customers > Edit
Breadcrumbs::for('editCustomer', function ($trail) {
    $trail->parent('customers');
    $trail->push('Sửa thông tin khách hàng');
});
// Home > Customers > Show
Breadcrumbs::for('showCustomer', function ($trail) {
    $trail->parent('customers');
    $trail->push('Thông tin khách hàng');
});

// ==============================Templates======================================//

// Home > Templates
Breadcrumbs::for('templates', function ($trail) {
    $trail->parent('home');
    $trail->push('Quản lý mẫu in', route('templateIndex'));
});
// Home > Templates > Edit
Breadcrumbs::for('editTemplate', function ($trail) {
    $trail->parent('templates');
    $trail->push('Cập nhật mẫu in');
});

// ==============================Contracts======================================//

// Home > Contracts
Breadcrumbs::for('contracts', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách hợp đồng', route('contractIndex'));
});

Breadcrumbs::for('sale_orders', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách đơn hàng', route('saleOrder.index'));
});

Breadcrumbs::for('rule_contracts', function ($trail) {
    $trail->parent('home');
    $trail->push('Hợp đồng nguyên tắc', route('ruleContract.index'));
});

// ==============================Customer Registers======================================//

// Home > Customer Registers
Breadcrumbs::for('customer_registers', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách đăng ký khách hàng', route('customerRegister.index'));
});

// ==============================Suppliers======================================//

// Home > Suppliers
Breadcrumbs::for('suppliers', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách nhà cung cấp', route('suppliers.index'));
});
// Home > Suppliers > Create
Breadcrumbs::for('createSupplier', function ($trail) {
    $trail->parent('suppliers');
    $trail->push('Thêm mới nhà cung cấp');
});
// Home > Suppliers > Edit
Breadcrumbs::for('editSupplier', function ($trail) {
    $trail->parent('suppliers');
    $trail->push('Sửa thông tin nhà cung cấp');
});
// Home > Suppliers > Show
Breadcrumbs::for('showSupplier', function ($trail) {
    $trail->parent('suppliers');
    $trail->push('Thông tin nhà cung cấp');
});

// ==============================Order Form======================================//

Breadcrumbs::for('order_requests', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách yêu cầu đặt hàng', route('orderRequest.index'));
});

// ==============================Order Notification======================================//

Breadcrumbs::for('order_notifications', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách tổng hợp đặt hàng', route('orderRequest.index'));
});

Breadcrumbs::for('order_notifications.show', function ($trail) {
    $trail->parent('order_notifications');
    $trail->push('Chi tiết luồng');
});

// ==============================Order Summary======================================//

Breadcrumbs::for('order_summaries', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách đơn hàng theo hãng', route('orderSummary.index'));
});

// ==============================Buy Request======================================//

Breadcrumbs::for('buy_requests', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách đề xuất duyệt Proforma Invoice', route('buyRequest.index'));
});

// ==============================Buy Contract======================================//

Breadcrumbs::for('buy_contracts', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách hợp đồng đặt hàng', route('buyContract.index'));
});
// ==============================Product Arrived Notifies======================================//

Breadcrumbs::for('product_arrived_notifies', function ($trail) {
    $trail->parent('home');
    $trail->push('Danh sách phiếu báo hàng về', route('productArrivedNotify.index'));
});
// ==============================COMPANY======================================//

Breadcrumbs::for('companies', function ($trail) {
    $trail->parent('home');
    $trail->push('Công ty', route('company.list'));
});

Breadcrumbs::for('createCompany', function ($trail) {
    $trail->parent('companies');
    $trail->push('Thêm mới công ty');
});

Breadcrumbs::for('editCompany', function ($trail) {
    $trail->parent('companies');
    $trail->push('Sửa công ty');
});
// ==============================Models======================================//
Breadcrumbs::for('models', function ($trail) {
    $trail->parent('home');
    $trail->push('Quản lý danh sách model');
});
// ==============================TUTORIAL======================================//

// Home > Tutorials
Breadcrumbs::for('tutorials', function ($trail) {
    $trail->parent('home');
    $trail->push('Hướng dẫn', route('tutorial.index'));
});
// Home > Tutorials > Create
Breadcrumbs::for('tutorial.create', function ($trail) {
    $trail->parent('tutorials');
    $trail->push('Thêm mới hướng dẫn');
});
// Home > Tutorials > Edit
Breadcrumbs::for('tutorial.edit', function ($trail) {
    $trail->parent('tutorials');
    $trail->push('Sửa hướng dẫn');
});
Breadcrumbs::for('tutorial.show', function ($trail) {
    $trail->parent('home');
    $trail->push('Hướng dẫn');
});
//  ============================ Danh mục lái xe + xe ===========================================//
// Home > drives
Breadcrumbs::for('drives', function ($trail) {
    $trail->parent('home');
    $trail->push('Quản lý danh mục lái xe');
});

// Home > vehicles
Breadcrumbs::for('vehicles', function ($trail) {
    $trail->parent('home');
    $trail->push('Quản lý danh mục xe');
});

//  ============================ Danh mục hãng xe ===========================================//
// Home > vehicle-Manufacts
Breadcrumbs::for('vehicleManufacts', function ($trail) {
    $trail->parent('home');
    $trail->push('Quản lý danh mục hãng xe');
});

//  ============================ Danh mục hãng xe ===========================================//
// Home > vehicle-Brands
Breadcrumbs::for('vehicleBrands', function ($trail) {
    $trail->parent('home');
    $trail->push('Quản lý phân loại xe');
});

//  ============================ Danh mục Model xe ===========================================//
// Home > vehicle-Brands
Breadcrumbs::for('vehicleModels', function ($trail) {
    $trail->parent('home');
    $trail->push('Quản lý danh mục Model xe');
});

//  ============================ Danh mục bien so xe ===========================================//
// Home > licensePlate
Breadcrumbs::for('licensePlate', function ($trail) {
    $trail->parent('home');
    $trail->push('Quản lý danh mục biển số xe');
});
//  ============================ Danh mục bài viết hướng dẫn ===========================================//
// Home > posts
Breadcrumbs::for('posts', function ($trail) {
    $trail->parent('home');
    $trail->push('Quản lý danh mục bài viết hướng dẫn');
});
Breadcrumbs::for('postShowPage', function ($trail) {
    $trail->parent('home');
    $trail->push('Bài viết hướng dẫn sử dụng phần mềm', route('post.showPage'));
});
Breadcrumbs::for('postShow', function ($trail,$post) {
    $trail->parent('postShowPage');
    $trail->push($post->title);
});
