<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        DB::table('permissions')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');
        Cache::flush('spatie.permission.cache');
        Cache::flush('spatie.role.cache');

        Permission::create(['id' => 1, 'name' => 'Xem nhóm', 'display_name' => 'Xem', 'group' => 'Quản lý nhóm hàng hóa']);
        Permission::create(['id' => 2, 'name' => 'Thêm nhóm', 'display_name' => 'Thêm', 'group' => 'Quản lý nhóm hàng hóa']);
        Permission::create(['id' => 3, 'name' => 'Sửa nhóm', 'display_name' => 'Sửa', 'group' => 'Quản lý nhóm hàng hóa']);
        Permission::create(['id' => 4, 'name' => 'Xóa nhóm', 'display_name' => 'Xóa', 'group' => 'Quản lý nhóm hàng hóa']);

        Permission::create(['id' => 5, 'name' => 'Xem danh mục', 'display_name' => 'Xem', 'group' => 'Quản lý danh mục']);
        Permission::create(['id' => 6, 'name' => 'Thêm danh mục', 'display_name' => 'Thêm', 'group' => 'Quản lý danh mục']);
        Permission::create(['id' => 7, 'name' => 'Sửa danh mục', 'display_name' => 'Sửa', 'group' => 'Quản lý danh mục']);
        Permission::create(['id' => 8, 'name' => 'Xóa danh mục', 'display_name' => 'Xóa', 'group' => 'Quản lý danh mục']);

        Permission::create(['id' => 9, 'name' => 'Xem hãng sản xuất', 'display_name' => 'Xem', 'group' => 'Quản lý hãng sản xuất']);
        Permission::create(['id' => 10, 'name' => 'Thêm hãng sản xuất', 'display_name' => 'Thêm', 'group' => 'Quản lý hãng sản xuất']);
        Permission::create(['id' => 11, 'name' => 'Sửa hãng sản xuất', 'display_name' => 'Sửa', 'group' => 'Quản lý hãng sản xuất']);
        Permission::create(['id' => 12, 'name' => 'Xóa hãng sản xuất', 'display_name' => 'Xóa', 'group' => 'Quản lý hãng sản xuất']);

        Permission::create(['id' => 13, 'name' => 'Xem thương hiệu', 'display_name' => 'Xem', 'group' => 'Quản lý thương hiệu']);
        Permission::create(['id' => 14, 'name' => 'Thêm thương hiệu', 'display_name' => 'Thêm', 'group' => 'Quản lý thương hiệu']);
        Permission::create(['id' => 15, 'name' => 'Sửa thương hiệu', 'display_name' => 'Sửa', 'group' => 'Quản lý thương hiệu']);
        Permission::create(['id' => 16, 'name' => 'Xóa thương hiệu', 'display_name' => 'Xóa', 'group' => 'Quản lý thương hiệu']);

        Permission::create(['id' => 17, 'name' => 'Xem xuất xứ', 'display_name' => 'Xem', 'group' => 'Quản lý xuất xứ']);
        Permission::create(['id' => 18, 'name' => 'Thêm xuất xứ', 'display_name' => 'Thêm', 'group' => 'Quản lý xuất xứ']);
        Permission::create(['id' => 19, 'name' => 'Sửa xuất xứ', 'display_name' => 'Sửa', 'group' => 'Quản lý xuất xứ']);
        Permission::create(['id' => 20, 'name' => 'Xóa xuất xứ', 'display_name' => 'Xóa', 'group' => 'Quản lý xuất xứ']);

        Permission::create(['id' => 21, 'name' => 'Xem đơn vị', 'display_name' => 'Xem', 'group' => 'Quản lý đơn vị']);
        Permission::create(['id' => 22, 'name' => 'Thêm đơn vị', 'display_name' => 'Thêm', 'group' => 'Quản lý đơn vị']);
        Permission::create(['id' => 23, 'name' => 'Sửa đơn vị', 'display_name' => 'Sửa', 'group' => 'Quản lý đơn vị']);
        Permission::create(['id' => 24, 'name' => 'Xóa đơn vị', 'display_name' => 'Xóa', 'group' => 'Quản lý đơn vị']);

        Permission::create(['id' => 25, 'name' => 'Xem thuộc tính', 'display_name' => 'Xem', 'group' => 'Quản lý thuộc tính']);
        Permission::create(['id' => 26, 'name' => 'Thêm thuộc tính', 'display_name' => 'Thêm', 'group' => 'Quản lý thuộc tính']);
        Permission::create(['id' => 27, 'name' => 'Sửa thuộc tính', 'display_name' => 'Sửa', 'group' => 'Quản lý thuộc tính']);
        Permission::create(['id' => 28, 'name' => 'Xóa thuộc tính', 'display_name' => 'Xóa', 'group' => 'Quản lý thuộc tính']);

        Permission::create(['id' => 29, 'name' => 'Xem đơn vị thuộc tính', 'display_name' => 'Xem', 'group' => 'Quản lý đơn vị thuộc tính']);
        Permission::create(['id' => 30, 'name' => 'Thêm đơn vị thuộc tính', 'display_name' => 'Thêm', 'group' => 'Quản lý đơn vị thuộc tính']);
        Permission::create(['id' => 31, 'name' => 'Sửa đơn vị thuộc tính', 'display_name' => 'Sửa', 'group' => 'Quản lý đơn vị thuộc tính']);
        Permission::create(['id' => 32, 'name' => 'Xóa đơn vị thuộc tính', 'display_name' => 'Xóa', 'group' => 'Quản lý đơn vị thuộc tính']);

        // Quản lý hàng hóa
        Permission::create(['id' => 33, 'name' => 'Xem hàng hóa', 'display_name' => 'Xem', 'group' => 'Quản lý hàng hóa']);
        Permission::create(['id' => 34, 'name' => 'Thêm hàng hóa', 'display_name' => 'Thêm', 'group' => 'Quản lý hàng hóa']);
        Permission::create(['id' => 35, 'name' => 'Sửa hàng hóa', 'display_name' => 'Sửa', 'group' => 'Quản lý hàng hóa']);
        Permission::create(['id' => 36, 'name' => 'Xóa hàng hóa', 'display_name' => 'Xóa', 'group' => 'Quản lý hàng hóa']);
        Permission::create(['id' => 37, 'name' => 'Duyệt hàng tạm', 'display_name' => 'Duyệt', 'group' => 'Quản lý hàng hóa']);

        // Quản lý báo giá
        Permission::create(['id' => 38, 'name' => 'Thêm báo giá', 'display_name' => 'Thêm', 'group' => 'Quản lý báo giá']);
        Permission::create(['id' => 39, 'name' => 'Duyệt báo giá', 'display_name' => 'Duyệt', 'group' => 'Quản lý báo giá']);

        // Quản lý hợp đồng
        Permission::create(['id' => 40, 'name' => 'Thêm hợp đồng', 'display_name' => 'Thêm', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 41, 'name' => 'Duyệt hợp đồng', 'display_name' => 'Duyệt', 'group' => 'Quản lý hợp đồng']);

        // Quản lý phiếu đề nghị xuất giữ
        // Permission::create(['id' => 42, 'name' => 'Xem phiếu ĐNXG', 'display_name' => 'Xem phiếu', 'group' => 'Quản lý phiếu đề nghị xuất giữ']);
        // Permission::create(['id' => 43, 'name' => 'Tạo phiếu ĐNXG', 'display_name' => 'Tạo phiếu', 'group' => 'Quản lý phiếu đề nghị xuất giữ']);
        // Permission::create(['id' => 44, 'name' => 'Sửa phiếu ĐNXG', 'display_name' => 'Sửa phiếu', 'group' => 'Quản lý phiếu đề nghị xuất giữ']);
        // Permission::create(['id' => 45, 'name' => 'Hủy phiếu ĐNXG', 'display_name' => 'Hủy phiếu', 'group' => 'Quản lý phiếu đề nghị xuất giữ']);
        // Permission::create(['id' => 46, 'name' => 'Duyệt phiếu ĐNXG', 'display_name' => 'Duyệt', 'group' => 'Quản lý phiếu đề nghị xuất giữ']);

        // Quản lý hồ sơ
        Permission::create(['id' => 47, 'name' => 'Xem hồ sơ', 'display_name' => 'Xem', 'group' => 'Quản lý hồ sơ']);
        Permission::create(['id' => 48, 'name' => 'Thêm hồ sơ', 'display_name' => 'Thêm', 'group' => 'Quản lý hồ sơ']);
        Permission::create(['id' => 49, 'name' => 'Sửa hồ sơ', 'display_name' => 'Sửa', 'group' => 'Quản lý hồ sơ']);
        Permission::create(['id' => 50, 'name' => 'Xóa hồ sơ', 'display_name' => 'Xóa', 'group' => 'Quản lý hồ sơ']);

        Permission::create(['id' => 51, 'name' => 'Quản lý tài khoản', 'group' => 'Nhân sự']);
        Permission::create(['id' => 52, 'name' => 'Quản lý chức vụ', 'group' => 'Nhân sự']);
        Permission::create(['id' => 53, 'name' => 'Quản lý phòng ban', 'group' => 'Nhân sự']);
        Permission::create(['id' => 54, 'name' => 'Quản lý bộ phận', 'group' => 'Nhân sự']);
        Permission::create(['id' => 55, 'name' => 'Quản lý tổ', 'group' => 'Nhân sự']);
        Permission::create(['id' => 56, 'name' => 'Quản lý chuyên ngành', 'group' => 'Nhân sự']);

        // Quản lý thông tin khách hàng
        Permission::create(['id' => 57, 'name' => 'Xem khách hàng', 'display_name' => 'Xem', 'group' => 'Quản lý thông tin khách hàng']);
        Permission::create(['id' => 58, 'name' => 'Thêm khách hàng', 'display_name' => 'Thêm', 'group' => 'Quản lý thông tin khách hàng']);
        Permission::create(['id' => 59, 'name' => 'Sửa khách hàng', 'display_name' => 'Sửa', 'group' => 'Quản lý thông tin khách hàng']);
        Permission::create(['id' => 60, 'name' => 'Xóa khách hàng', 'display_name' => 'Xóa', 'group' => 'Quản lý thông tin khách hàng']);
        Permission::create(['id' => 61, 'name' => 'Nhóm khách hàng', 'group' => 'Quản lý thông tin khách hàng']);

        Permission::create(['id' => 62, 'name' => 'Quản lý mẫu in', 'group' => 'Hệ thống']);

        Permission::create(['id' => 63, 'name' => 'Cập nhật nhanh giá hàng hóa', 'group' => 'Quản lý hàng hóa']);
        Permission::create(['id' => 64, 'name' => 'Cấu hình hệ thống', 'group' => 'Hệ thống']);
        Permission::create(['id' => 65, 'name' => 'Xem lịch sử khách hàng', 'display_name' => 'Xem lịch sử', 'group' => 'Quản lý thông tin khách hàng']);

        // Quản lý thông tin nhà cung cấp
        Permission::create(['id' => 66, 'name' => 'Xem nhà cung cấp', 'display_name' => 'Xem', 'group' => 'Quản lý thông tin nhà cung cấp']);
        Permission::create(['id' => 67, 'name' => 'Thêm nhà cung cấp', 'display_name' => 'Thêm', 'group' => 'Quản lý thông tin nhà cung cấp']);
        Permission::create(['id' => 68, 'name' => 'Sửa nhà cung cấp', 'display_name' => 'Sửa', 'group' => 'Quản lý thông tin nhà cung cấp']);
        Permission::create(['id' => 69, 'name' => 'Xóa nhà cung cấp', 'display_name' => 'Xóa', 'group' => 'Quản lý thông tin nhà cung cấp']);
        Permission::create(['id' => 70, 'name' => 'Xem lịch sử nhà cung cấp', 'display_name' => 'Xem lịch sử', 'group' => 'Quản lý thông tin nhà cung cấp']);

        // Đặt hàng nước ngoài cũ
        Permission::create(['id' => 71, 'name' => 'Tổng hợp đặt hàng', 'display_name' => 'Tổng hợp đặt hàng', 'group' => 'Đặt hàng nước ngoài cũ']);

        Permission::create(['id' => 72, 'name' => 'Xuất Excel báo giá', 'display_name' => 'Xuất Excel', 'group' => 'Quyền xuất Excel danh sách/báo cáo']);
        Permission::create(['id' => 73, 'name' => 'Xuất dữ liệu hàng hóa', 'display_name' => 'Xuất dữ liệu', 'group' => 'Quản lý hàng hóa']);
        Permission::create(['id' => 74, 'name' => 'Xuất dữ liệu khách hàng', 'display_name' => 'Xuất dữ liệu', 'group' => 'Quản lý thông tin khách hàng']);

        Permission::create(['id' => 75, 'name' => 'Xem công ty', 'display_name' => 'Xem', 'group' => 'Quản lý công ty']);
        Permission::create(['id' => 76, 'name' => 'Thêm công ty', 'display_name' => 'Thêm', 'group' => 'Quản lý công ty']);
        Permission::create(['id' => 77, 'name' => 'Sửa công ty', 'display_name' => 'Sửa', 'group' => 'Quản lý công ty']);
        Permission::create(['id' => 78, 'name' => 'Xóa công ty', 'display_name' => 'Xóa', 'group' => 'Quản lý công ty']);

        Permission::create(['id' => 79, 'name' => 'Kế toán', 'display_name' => 'Kế toán', 'group' => 'Kế toán']);
        Permission::create(['id' => 80, 'name' => 'Kế toán kho', 'display_name' => 'Kế toán kho', 'group' => 'Kế toán']);

        Permission::create(['id' => 81, 'name' => 'Thủ kho', 'display_name' => 'Thủ kho', 'group' => 'Kho']);

        Permission::create(['id' => 82, 'name' => 'Xem model', 'display_name' => 'Xem', 'group' => 'Quản lý model']);
        Permission::create(['id' => 83, 'name' => 'Thêm model', 'display_name' => 'Thêm', 'group' => 'Quản lý model']);
        Permission::create(['id' => 84, 'name' => 'Sửa model', 'display_name' => 'Sửa', 'group' => 'Quản lý model']);
        Permission::create(['id' => 85, 'name' => 'Xóa model', 'display_name' => 'Xóa', 'group' => 'Quản lý model']);

        Permission::create(['id' => 86, 'name' => 'Duyệt hiệu lực', 'display_name' => 'Duyệt hiệu lực', 'group' => 'Quản lý hợp đồng']);

        Permission::create(['id' => 87, 'name' => 'Xem code đặt hàng', 'display_name' => 'Xem', 'group' => 'Quản lý code đặt hàng']);
        Permission::create(['id' => 88, 'name' => 'Thêm code đặt hàng', 'display_name' => 'Thêm', 'group' => 'Quản lý code đặt hàng']);
        Permission::create(['id' => 89, 'name' => 'Sửa code đặt hàng', 'display_name' => 'Sửa', 'group' => 'Quản lý code đặt hàng']);
        Permission::create(['id' => 90, 'name' => 'Xóa code đặt hàng', 'display_name' => 'Xóa', 'group' => 'Quản lý code đặt hàng']);

        Permission::create(['id' => 91, 'name' => 'Xem lĩnh vực', 'display_name' => 'Xem', 'group' => 'Quản lý lĩnh vực']);
        Permission::create(['id' => 92, 'name' => 'Thêm lĩnh vực', 'display_name' => 'Thêm', 'group' => 'Quản lý lĩnh vực']);
        Permission::create(['id' => 93, 'name' => 'Sửa lĩnh vực', 'display_name' => 'Sửa', 'group' => 'Quản lý lĩnh vực']);
        Permission::create(['id' => 94, 'name' => 'Xóa lĩnh vực', 'display_name' => 'Xóa', 'group' => 'Quản lý lĩnh vực']);

        Permission::create(['id' => 95, 'name' => 'Xem chương', 'display_name' => 'Xem', 'group' => 'Quản lý chương']);
        Permission::create(['id' => 96, 'name' => 'Thêm chương', 'display_name' => 'Thêm', 'group' => 'Quản lý chương']);
        Permission::create(['id' => 97, 'name' => 'Sửa chương', 'display_name' => 'Sửa', 'group' => 'Quản lý chương']);
        Permission::create(['id' => 98, 'name' => 'Xóa chương', 'display_name' => 'Xóa', 'group' => 'Quản lý chương']);

        Permission::create(['id' => 99, 'name' => 'Xem nhóm công việc', 'display_name' => 'Xem', 'group' => 'Quản lý nhóm công việc']);
        Permission::create(['id' => 100, 'name' => 'Thêm nhóm công việc', 'display_name' => 'Thêm', 'group' => 'Quản lý nhóm công việc']);
        Permission::create(['id' => 101, 'name' => 'Sửa nhóm công việc', 'display_name' => 'Sửa', 'group' => 'Quản lý nhóm công việc']);
        Permission::create(['id' => 102, 'name' => 'Xóa nhóm công việc', 'display_name' => 'Xóa', 'group' => 'Quản lý nhóm công việc']);

        Permission::create(['id' => 103, 'name' => 'Xem cụm công việc', 'display_name' => 'Xem', 'group' => 'Quản lý cụm công việc']);
        Permission::create(['id' => 104, 'name' => 'Thêm cụm công việc', 'display_name' => 'Thêm', 'group' => 'Quản lý cụm công việc']);
        Permission::create(['id' => 105, 'name' => 'Sửa cụm công việc', 'display_name' => 'Sửa', 'group' => 'Quản lý cụm công việc']);
        Permission::create(['id' => 106, 'name' => 'Xóa cụm công việc', 'display_name' => 'Xóa', 'group' => 'Quản lý cụm công việc']);

        Permission::create(['id' => 107, 'name' => 'Quản lý hướng dẫn', 'display_name' => 'Quản lý hướng dẫn', 'group' => 'Hệ thống']);


        Permission::create(['id' => 112, 'name' => 'Xem báo giá bộ phận', 'display_name' => 'Xem báo giá bộ phận', 'group' => 'Quản lý báo giá']);
        Permission::create(['id' => 113, 'name' => 'Xem báo giá phòng', 'display_name' => 'Xem báo giá phòng', 'group' => 'Quản lý báo giá']);
        Permission::create(['id' => 114, 'name' => 'Xem báo giá công ty', 'display_name' => 'Xem báo giá công ty', 'group' => 'Quản lý báo giá']);
        Permission::create(['id' => 115, 'name' => 'Xem tất cả báo giá', 'display_name' => 'Xem tất cả báo giá', 'group' => 'Quản lý báo giá']);

        Permission::create(['id' => 116, 'name' => 'Duyệt yêu cầu đặt hàng', 'display_name' => 'Duyệt yêu cầu đặt hàng', 'group' => 'Đặt hàng nước ngoài cũ']);
        Permission::create(['id' => 117, 'name' => 'Duyệt đơn hàng theo hãng', 'display_name' => 'Duyệt đơn hàng theo hãng', 'group' => 'Đặt hàng nước ngoài cũ']);
        Permission::create(['id' => 118, 'name' => 'Mua hàng', 'display_name' => 'Mua hàng', 'group' => 'Đặt hàng nước ngoài cũ']);
        Permission::create(['id' => 119, 'name' => 'Duyệt đề xuất đặt hàng', 'display_name' => 'Duyệt đề xuất đặt hàng', 'group' => 'Đặt hàng nước ngoài cũ']);
        Permission::create(['id' => 120, 'name' => 'Duyệt hợp đồng đặt hàng', 'display_name' => 'Duyệt hợp đồng đặt hàng', 'group' => 'Đặt hàng nước ngoài cũ']);

        Permission::create(['id' => 121, 'name' => 'Quản lý kho', 'display_name' => 'Quản lý kho', 'group' => 'Kho']);

        Permission::create(['id' => 122, 'name' => 'Duyệt yêu cầu đặt hàng ngoài', 'display_name' => 'Duyệt yêu cầu đặt hàng', 'group' => 'Đặt hàng ngoài']);
        Permission::create(['id' => 123, 'name' => 'Kiểm soát yêu cầu đặt hàng ngoài', 'display_name' => 'Kiểm soát yêu cầu đặt hàng', 'group' => 'Đặt hàng ngoài']);
        Permission::create(['id' => 124, 'name' => 'Duyệt hợp đồng đặt hàng ngoài', 'display_name' => 'Duyệt hợp đồng đặt hàng ngoài', 'group' => 'Đặt hàng ngoài']);
        // Permission::create(['id' => 125, 'name' => 'Lập hợp đồng đặt hàng ngoài', 'display_name' => 'Lập hợp đồng đặt hàng', 'group' => 'Đặt hàng ngoài']);
        // Permission::create(['id' => 126, 'name' => 'Mua hàng ngoài', 'display_name' => 'Mua hàng', 'group' => 'Đặt hàng ngoài']);

        Permission::create(['id' => 127, 'name' => 'Quản lý giá', 'display_name' => 'Quản lý giá', 'group' => 'Quản lý hàng hóa']);

        Permission::create(['id' => 128, 'name' => 'Xem đơn hàng theo hãng của phòng', 'display_name' => 'Xem đơn hàng theo hãng của phòng', 'group' => 'Đặt hàng nước ngoài cũ']);

        Permission::create(['id' => 129, 'name' => 'Quản lý chi phí', 'display_name' => 'Quản lý chi phí', 'group' => 'Kế toán']);

        Permission::create(['id' => 130, 'name' => 'Trưởng phòng kế toán', 'display_name' => 'Trưởng phòng kế toán', 'group' => 'Kế toán']);

        Permission::create(['id' => 132, 'name' => 'Quản lý khuyến mại', 'display_name' => 'Quản lý khuyến mại', 'group' => 'Kinh doanh']);

        Permission::create(['id' => 133, 'name' => 'Xem tất cả phiếu xuất nhập kho', 'display_name' => 'Xem tất cả phiếu xuất nhập kho', 'group' => 'Kho']);

        Permission::create(['id' => 134, 'name' => 'Quản lý dòng xe', 'display_name' => 'Quản lý dòng xe', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 135, 'name' => 'Quản lý trọng tải xe', 'display_name' => 'Quản lý trọng tải xe', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 136, 'name' => 'Quản lý tuyến đường', 'display_name' => 'Quản lý tuyến đường', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 137, 'name' => 'Quản lý HĐ vận chuyển', 'display_name' => 'Quản lý HĐ vận chuyển', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 138, 'name' => 'Quản lý loại nhiên liệu', 'display_name' => 'Quản lý loại nhiên liệu', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 139, 'name' => 'Quản lý chi phí vận chuyển', 'display_name' => 'Quản lý chi phí vận chuyển', 'group' => 'Vận chuyển - bốc xếp']);

        Permission::create(['id' => 140, 'name' => 'Thêm dịch vụ', 'display_name' => 'Thêm', 'group' => 'Quản lý dịch vụ']);
        Permission::create(['id' => 141, 'name' => 'Sửa dịch vụ', 'display_name' => 'Sửa', 'group' => 'Quản lý dịch vụ']);
        Permission::create(['id' => 142, 'name' => 'Xóa dịch vụ', 'display_name' => 'Xóa', 'group' => 'Quản lý dịch vụ']);

        Permission::create(['id' => 143, 'name' => 'Đề nghị thanh toán CPVC', 'display_name' => 'Đề nghị thanh toán CPVC', 'group' => 'Vận chuyển - bốc xếp']);

        Permission::create(['id' => 144, 'name' => 'Kế toán mua hàng', 'display_name' => 'Kế toán mua hàng', 'group' => 'Kế toán']);
        Permission::create(['id' => 145, 'name' => 'Duyệt giá vận chuyển', 'display_name' => 'Duyệt giá vận chuyển', 'group' => 'Vận chuyển - bốc xếp']);

        Permission::create(['id' => 146, 'name' => 'Bàn giao lắp đặt', 'display_name' => 'Bàn giao lắp đặt', 'group' => 'Kho']);

        Permission::create(['id' => 147, 'name' => 'Quản lý lịch lắp đặt', 'display_name' => 'Quản lý lịch lắp đặt', 'group' => 'Bàn giao, lắp đặt']);
        Permission::create(['id' => 148, 'name' => 'Quản lý checksheet', 'display_name' => 'Quản lý checksheet', 'group' => 'Bàn giao, lắp đặt']);
        Permission::create(['id' => 149, 'name' => 'Quản lý kiểu công việc', 'display_name' => 'Quản lý kiểu công việc', 'group' => 'Bàn giao, lắp đặt']);
        Permission::create(['id' => 150, 'name' => 'Quản lý định mức công', 'display_name' => 'Quản lý định mức công', 'group' => 'Bàn giao, lắp đặt']);

        Permission::create(['id' => 151, 'name' => 'Quản lý danh mục đính kèm', 'display_name' => 'Quản lý danh mục đính kèm', 'group' => 'Quản lý hàng hóa']);
        Permission::create(['id' => 152, 'name' => 'Quản lý danh mục phương tiện', 'display_name' => 'Quản lý danh mục phương tiện', 'group' => 'Quản lý danh mục']);

        Permission::create(['id' => 153, 'name' => 'Quản lý lắp đặt', 'display_name' => 'Quản lý lắp đặt', 'group' => 'Bàn giao, lắp đặt']);

        Permission::create(['id' => 154, 'name' => 'Quản lý báo giá mẫu', 'display_name' => 'Quản lý báo giá mẫu', 'group' => 'Quản lý mẫu báo giá']);
        Permission::create(['id' => 155, 'name' => 'Nhân viên bảo hành', 'display_name' => 'Nhân viên bảo hành', 'group' => 'Bàn giao, lắp đặt']);

        Permission::create(['id' => 156, 'name' => 'Quản lý điều kiện giao hàng', 'display_name' => 'Quản lý điều kiện giao hàng', 'group' => 'Đặt hàng']);
        Permission::create(['id' => 157, 'name' => 'Quản lý danh mục cảng', 'display_name' => 'Quản lý danh mục cảng', 'group' => 'Đặt hàng']);

        Permission::create(['id' => 158, 'name' => 'Duyệt đề nghị tạm ứng chi phí lắp đặt', 'display_name' => 'Duyệt đề nghị tạm ứng chi phí lắp đặt', 'group' => 'Kế toán']);
        Permission::create(['id' => 159, 'name' => 'Xem tất cả đơn hàng theo hãng - XNK', 'display_name' => 'Xem tất cả đơn hàng theo hãng - XNK', 'group' => 'Đặt hàng nước ngoài cũ']);

        Permission::create(['id' => 160, 'name' => 'Dự toán chi phí lắp đặt', 'display_name' => 'Dự toán chi phí', 'group' => 'Bàn giao, lắp đặt']);
        Permission::create(['id' => 161, 'name' => 'Kiểm soát chi phí lắp đặt', 'display_name' => 'Kiểm soát chi phí lắp đặt', 'group' => 'Kế toán']);

        Permission::create(['id' => 162, 'name' => 'Duyệt báo giá dự án', 'display_name' => 'Duyệt báo giá dự án', 'group' => 'Báo giá - HĐ dự án']);
        Permission::create(['id' => 163, 'name' => 'Duyệt hiệu lực báo giá dự án', 'display_name' => 'Duyệt hiệu lực báo giá dự án', 'group' => 'Báo giá - HĐ dự án']);
        Permission::create(['id' => 175, 'name' => 'Tạo phân tích dự án', 'display_name' => 'Tạo phân tích dự án', 'group' => 'Báo giá - HĐ dự án']);
        Permission::create(['id' => 176, 'name' => 'Xem giá vốn dự án', 'display_name' => 'Xem giá vốn dự án', 'group' => 'Báo giá - HĐ dự án']);

        // Xem báo cáo
        Permission::create(['id' => 165, 'name' => 'Xem báo cáo tổng hợp báo giá theo tổng công ty', 'display_name' => 'Xem báo cáo tổng hợp báo giá theo tổng công ty', 'group' => 'Quyền truy cập báo cáo']);
        Permission::create(['id' => 166, 'name' => 'Xem báo cáo tổng hợp báo giá theo công ty', 'display_name' => 'Xem báo cáo tổng hợp báo giá theo công ty', 'group' => 'Quyền truy cập báo cáo']);
        Permission::create(['id' => 167, 'name' => 'Xem báo cáo tổng hợp báo giá theo phòng ban', 'display_name' => 'Xem báo cáo tổng hợp báo giá theo phòng ban', 'group' => 'Quyền truy cập báo cáo']);
        Permission::create(['id' => 168, 'name' => 'Xem báo cáo tổng hợp báo giá theo bộ phận', 'display_name' => 'Xem báo cáo tổng hợp báo giá theo bộ phận', 'group' => 'Quyền truy cập báo cáo']);

        Permission::create(['id' => 169, 'name' => 'Quản lý điều khoản báo giá', 'display_name' => 'Quản lý điều khoản báo giá', 'group' => 'Hệ thống']);

        Permission::create(['id' => 170, 'name' => 'Xem tất cả khách hàng', 'display_name' => 'Xem tất cả khách hàng (Tổng giám đốc)', 'group' => 'Quản lý thông tin khách hàng']);
        Permission::create(['id' => 171, 'name' => 'Xem tất cả khách hàng của công ty', 'display_name' => 'Xem tất cả khách hàng của Công ty (Giám đốc)', 'group' => 'Quản lý thông tin khách hàng']);
        Permission::create(['id' => 172, 'name' => 'Xem tất cả khách hàng của phòng ban', 'display_name' => 'Xem tất cả khách hàng của Phòng ban (Trưởng phòng)', 'group' => 'Quản lý thông tin khách hàng']);
        Permission::create(['id' => 173, 'name' => 'Xem tất cả khách hàng của bộ phận', 'display_name' => 'Xem tất cả khách hàng của phòng ban (Trưởng bộ phận)', 'group' => 'Quản lý thông tin khách hàng']);

        Permission::create(['id' => 174, 'name' => 'Quản lý điều khoản phương thức thanh toán', 'display_name' => 'Quản lý điều khoản phương thức thanh toán', 'group' => 'Hệ thống']);

        // đề nghị thu tiền
        Permission::create(['id' => 177, 'name' => 'Kế toán thanh toán', 'display_name' => 'Kế toán thanh toán', 'group' => 'Kế toán']);
        Permission::create(['id' => 178, 'name' => 'Thủ quỹ duyệt phiếu thu', 'display_name' => 'Thủ quỹ duyệt phiếu thu', 'group' => 'Kế toán']);

        Permission::create(['id' => 179, 'name' => 'Xem tất cả phiếu đề nghị thu của tổng công ty', 'display_name' => 'Xem tất cả phiếu đề nghị thu của tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 180, 'name' => 'Xem tất cả phiếu đề nghị thu của công ty', 'display_name' => 'Xem tất cả phiếu đề nghị thu của công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 181, 'name' => 'Xem tất cả phiếu đề nghị thu của phòng ban', 'display_name' => 'Xem tất cả phiếu đề nghị thu của phòng ban', 'group' => 'Kế toán']);
        Permission::create(['id' => 182, 'name' => 'Xem tất cả phiếu đề nghị thu của bộ phận', 'display_name' => 'Xem tất cả phiếu đề nghị thu của bộ phận', 'group' => 'Kế toán']);

        Permission::create(['id' => 183, 'name' => 'Xem tất cả phiếu thu của tổng công ty', 'display_name' => 'Xem tất cả phiếu thu của tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 184, 'name' => 'Xem tất cả phiếu thu của công ty', 'display_name' => 'Xem tất cả phiếu thu của công ty', 'group' => 'Kế toán']);
        //        Permission::create(['id' => 185, 'name' => 'Xem tất cả phiếu thu của phòng ban', 'display_name' => 'Xem tất cả phiếu thu của phòng ban', 'group' => 'Kế toán']);
        //        Permission::create(['id' => 186, 'name' => 'Xem tất cả phiếu thu của bộ phận', 'display_name' => 'Xem tất cả phiếu thu của bộ phận', 'group' => 'Kế toán']);

        Permission::create(['id' => 187, 'name' => 'Xem tất cả phiếu báo có của tổng công ty', 'display_name' => 'Xem tất cả phiếu báo có của tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 188, 'name' => 'Xem tất cả phiếu báo có của công ty', 'display_name' => 'Xem tất cả phiếu báo có của công ty', 'group' => 'Kế toán']);
        //        Permission::create(['id' => 189, 'name' => 'Xem tất cả phiếu báo có của phòng ban', 'display_name' => 'Xem tất cả phiếu báo có của phòng ban', 'group' => 'Kế toán']);
        //        Permission::create(['id' => 190, 'name' => 'Xem tất cả phiếu báo có của bộ phận', 'display_name' => 'Xem tất cả phiếu báo có của bộ phận', 'group' => 'Kế toán']);


        Permission::create(['id' => 191, 'name' => 'Xem tất cả phiếu', 'display_name' => 'Xem tất cả phiếu', 'group' => 'Quyền xem phiếu']);
        Permission::create(['id' => 192, 'name' => 'Xem tất cả phiếu của công ty', 'display_name' => 'Xem tất cả phiếu của công ty', 'group' => 'Quyền xem phiếu']);
        Permission::create(['id' => 193, 'name' => 'Xem tất cả phiếu của phòng ban', 'display_name' => 'Xem tất cả phiếu của phòng ban', 'group' => 'Quyền xem phiếu']);

        // Xem báo cáo tỉ lệ thành công
        Permission::create(['id' => 194, 'name' => 'Xem báo cáo tỉ lệ thành công báo giá theo tổng công ty', 'display_name' => 'Xem báo cáo tỉ lệ thành công báo giá theo tổng công ty', 'group' => 'Quyền truy cập báo cáo']);
        Permission::create(['id' => 195, 'name' => 'Xem báo cáo tỉ lệ thành công báo giá theo công ty', 'display_name' => 'Xem báo cáo tỉ lệ thành công báo giá theo công ty', 'group' => 'Quyền truy cập báo cáo']);
        Permission::create(['id' => 196, 'name' => 'Xem báo cáo tỉ lệ thành công báo giá theo phòng ban', 'display_name' => 'Xem báo cáo tỉ lệ thành công báo giá theo phòng ban', 'group' => 'Quyền truy cập báo cáo']);
        Permission::create(['id' => 197, 'name' => 'Xem báo cáo tỉ lệ thành công báo giá theo bộ phận', 'display_name' => 'Xem báo cáo tỉ lệ thành công báo giá theo bộ phận', 'group' => 'Quyền truy cập báo cáo']);

        // Xem báo cáo chi tiết công nợ khách hàng
        Permission::create(['id' => 198, 'name' => 'Xem báo cáo chi tiết công nợ khách hàng theo tổng công ty', 'display_name' => 'Xem báo cáo chi tiết công nợ khách hàng theo tổng công ty', 'group' => 'Quyền truy cập báo cáo']);
        Permission::create(['id' => 199, 'name' => 'Xem báo cáo chi tiết công nợ khách hàng theo công ty', 'display_name' => 'Xem báo cáo chi tiết công nợ khách hàng theo công ty', 'group' => 'Quyền truy cập báo cáo']);
        Permission::create(['id' => 200, 'name' => 'Xem báo cáo chi tiết công nợ khách hàng theo phòng ban', 'display_name' => 'Xem báo cáo chi tiết công nợ khách hàng theo phòng ban', 'group' => 'Quyền truy cập báo cáo']);
        Permission::create(['id' => 201, 'name' => 'Xem báo cáo chi tiết công nợ khách hàng theo bộ phận', 'display_name' => 'Xem báo cáo chi tiết công nợ khách hàng theo bộ phận', 'group' => 'Quyền truy cập báo cáo']);

        Permission::create(['id' => 202, 'name' => 'Kinh doanh đề nghị thanh toán', 'display_name' => 'Kinh doanh đề nghị thanh toán', 'group' => 'Quyền duyệt luồng phiếu chi']);
        Permission::create(['id' => 203, 'name' => 'Trưởng phòng duyệt đề nghị thanh toán', 'display_name' => 'Trưởng phòng duyệt đề nghi thanh toán', 'group' => 'Quyền duyệt luồng phiếu chi']);
        Permission::create(['id' => 204, 'name' => 'Kế toán công nợ duyệt đề nghị thanh toán', 'display_name' => 'Kế toán công nợ duyệt đề nghị thanh toán', 'group' => 'Quyền duyệt luồng phiếu chi']);
        Permission::create(['id' => 205, 'name' => 'Kế toán trưởng duyệt đề nghi thanh toán', 'display_name' => 'Kế toán trưởng duyệt đề nghị thanh toán', 'group' => 'Quyền duyệt luồng phiếu chi']);
        Permission::create(['id' => 206, 'name' => 'Ban giám đốc duyệt đề nghi thanh toán', 'display_name' => 'Ban giám đốc duyệt đề nghị thanh toán', 'group' => 'Quyền duyệt luồng phiếu chi']);
        Permission::create(['id' => 207, 'name' => 'Thủ quỹ duyệt phiếu chi', 'display_name' => 'Thủ quỹ duyệt phiếu chi', 'group' => 'Quyền duyệt luồng phiếu chi']);


        Permission::create(['id' => 208, 'name' => 'Xem tất cả phiếu yêu cầu điều chỉnh của tổng công ty', 'display_name' => 'Xem tất cả phiếu yêu cầu điều chỉnh của tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 209, 'name' => 'Xem tất cả phiếu yêu cầu điều chỉnh của công ty', 'display_name' => 'Xem tất cả phiếu yêu cầu điều chỉnh của công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 210, 'name' => 'Xem tất cả phiếu yêu cầu điều chỉnh của phòng ban', 'display_name' => 'Xem tất cả phiếu yêu cầu điều chỉnh của phòng ban', 'group' => 'Kế toán']);
        Permission::create(['id' => 211, 'name' => 'Xem tất cả phiếu yêu cầu điều chỉnh của bộ phận', 'display_name' => 'Xem tất cả phiếu yêu cầu điều chỉnh của bộ phận', 'group' => 'Kế toán']);

        Permission::create(['id' => 212, 'name' => 'Xem tất cả phiếu kế toán của tổng công ty', 'display_name' => 'Xem tất cả phiếu kế toán của tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 213, 'name' => 'Xem tất cả phiếu kế toán của công ty', 'display_name' => 'Xem tất cả phiếu kế toán của công ty', 'group' => 'Kế toán']);
        //        Permission::create(['id' => 214, 'name' => 'Xem tất cả phiếu kế toán của phòng ban', 'display_name' => 'Xem tất cả phiếu kế toán của phòng ban', 'group' => 'Kế toán']);
        //        Permission::create(['id' => 215, 'name' => 'Xem tất cả phiếu kế toán của bộ phận', 'display_name' => 'Xem tất cả phiếu kế toán của bộ phận', 'group' => 'Kế toán']);

        Permission::create(['id' => 216, 'name' => 'Xem tất cả phiếu đề nghị thanh toán của tổng công ty', 'display_name' => 'Xem tất cả phiếu đề nghị thanh toán của tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 217, 'name' => 'Xem tất cả phiếu đề nghị thanh toán của công ty', 'display_name' => 'Xem tất cả phiếu đề nghị thanh toán của công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 218, 'name' => 'Xem tất cả phiếu đề nghị thanh toán của phòng ban', 'display_name' => 'Xem tất cả phiếu đề nghị thanh toán của phòng ban', 'group' => 'Kế toán']);
        Permission::create(['id' => 219, 'name' => 'Xem tất cả phiếu đề nghị thanh toán của bộ phận', 'display_name' => 'Xem tất cả phiếu đề nghị thanh toán của bộ phận', 'group' => 'Kế toán']);

        Permission::create(['id' => 220, 'name' => 'Xem tất cả phiếu chi của tổng công ty', 'display_name' => 'Xem tất cả phiếu chi của tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 221, 'name' => 'Xem tất cả phiếu chi của công ty', 'display_name' => 'Xem tất cả phiếu chi của công ty', 'group' => 'Kế toán']);
        //        Permission::create(['id' => 222, 'name' => 'Xem tất cả phiếu chi của phòng ban', 'display_name' => 'Xem tất cả phiếu chi của phòng ban', 'group' => 'Kế toán']);
        //        Permission::create(['id' => 223, 'name' => 'Xem tất cả phiếu chi của bộ phận', 'display_name' => 'Xem tất cả phiếu chi của bộ phận', 'group' => 'Kế toán']);

        // Xem báo cáo
        Permission::create(['id' => 224, 'name' => 'Xem báo cáo đối soát công nợ khách hàng theo tổng công ty', 'display_name' => 'Xem báo cáo đối soát công nợ khách hàng theo tổng công ty', 'group' => 'Quyền truy cập báo cáo']);
        Permission::create(['id' => 225, 'name' => 'Xem báo cáo đối soát công nợ khách hàng theo công ty', 'display_name' => 'Xem báo cáo đối soát công nợ khách hàng theo công ty', 'group' => 'Quyền truy cập báo cáo']);
        Permission::create(['id' => 226, 'name' => 'Xem báo cáo đối soát công nợ khách hàng theo phòng ban', 'display_name' => 'Xem báo cáo đối soát công nợ khách hàng theo phòng ban', 'group' => 'Quyền truy cập báo cáo']);
        Permission::create(['id' => 227, 'name' => 'Xem báo cáo đối soát công nợ khách hàng theo bộ phận', 'display_name' => 'Xem báo cáo đối soát công nợ khách hàng theo bộ phận', 'group' => 'Quyền truy cập báo cáo']);

        // Quản lý thông tin khách hàng
        Permission::create(['id' => 228, 'name' => 'Xem danh sách khách hàng đã đăng ký', 'display_name' => 'Xem danh sách khách hàng đã đăng ký', 'group' => 'Quản lý thông tin khách hàng']);

        Permission::create(['id' => 229, 'name' => 'Xem tất cả phiếu ủy nhiệm chi của tổng công ty', 'display_name' => 'Xem tất cả phiếu ủy nhiệm chi của tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 230, 'name' => 'Xem tất cả phiếu ủy nhiệm chi của công ty', 'display_name' => 'Xem tất cả phiếu ủy nhiệm chi của công ty', 'group' => 'Kế toán']);
        //        Permission::create(['id' => 231, 'name' => 'Xem tất cả phiếu ủy nhiệm chi của phòng ban', 'display_name' => 'Xem tất cả phiếu ủy nhiệm chi của phòng ban', 'group' => 'Kế toán']);
        //        Permission::create(['id' => 232, 'name' => 'Xem tất cả phiếu ủy nhiệm chi của bộ phận', 'display_name' => 'Xem tất cả phiếu ủy nhiệm chi của bộ phận', 'group' => 'Kế toán']);

        Permission::create(['id' => 233, 'name' => 'Duyệt yêu cầu làm dịch vụ', 'display_name' => 'Duyệt yêu cầu làm dịch vụ', 'group' => 'Kế toán']);
        Permission::create(['id' => 234, 'name' => 'Xem yêu cầu làm dịch vụ', 'display_name' => 'Xem yêu cầu làm dịch vụ', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 235, 'name' => 'Hoàn thành yêu cầu làm dịch vụ', 'display_name' => 'Hoàn thành yêu cầu làm dịch vụ', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 236, 'name' => 'Hạch toán yêu cầu làm dịch vụ', 'display_name' => 'Hạch toán yêu cầu làm dịch vụ', 'group' => 'Kế toán']);


        Permission::create(['id' => 237, 'name' => 'Xem tất cả công nợ đầu kỳ', 'display_name' => 'Xem tất cả công nợ đầu kỳ', 'group' => 'Quản lý công nợ đầu kỳ']);
        Permission::create(['id' => 238, 'name' => 'Xem tất cả công nợ đầu kỳ của công ty', 'display_name' => 'Xem tất cả công nợ đầu kỳ của công ty', 'group' => 'Quản lý công nợ đầu kỳ']);
        Permission::create(['id' => 239, 'name' => 'Xem tất cả công nợ đầu kỳ của phòng ban', 'display_name' => 'Xem tất cả công nợ đầu kỳ của phòng ban', 'group' => 'Quản lý công nợ đầu kỳ']);
        Permission::create(['id' => 240, 'name' => 'Xem tất cả công nợ đầu kỳ của bộ phận', 'display_name' => 'Xem tất cả công nợ đầu kỳ của bộ phận', 'group' => 'Quản lý công nợ đầu kỳ']);

        Permission::create(['id' => 241, 'name' => 'Quản lý danh mục tài khoản ngân hàng', 'display_name' => 'Quản lý danh mục tài khoản ngân hàng', 'group' => 'Kế toán']);

        Permission::create(['id' => 242, 'name' => 'Quản lý công nợ đầu kỳ', 'display_name' => 'Quản lý công nợ đầu kỳ', 'group' => 'Kế toán']);
        Permission::create(['id' => 243, 'name' => 'Quản lý phiếu báo có', 'display_name' => 'Quản lý phiếu báo có', 'group' => 'Kế toán']);

        Permission::create(['id' => 244, 'name' => 'Xem báo cáo hàng thúc đẩy bán theo công ty', 'display_name' => 'Xem báo cáo hàng thúc đẩy bán theo công ty', 'group' => 'Quyền truy cập báo cáo']);


        Permission::create(['id' => 245, 'name' => 'Xem sổ chi tiết công nợ phải thu khách hàng', 'display_name' => 'Xem sổ chi tiết công nợ phải thu khách hàng', 'group' => 'Kế toán']);

        Permission::create(['id' => 246, 'name' => 'Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ', 'display_name' => 'Trưởng phòng duyệt xuất hàng vượt hạn mức công nợ', 'group' => 'Quyền duyệt yêu cầu xuất hàng vượt hạn mức']);
        Permission::create(['id' => 247, 'name' => 'Ban giám đốc duyệt xuất hàng vượt hạn mức công nợ', 'display_name' => 'Ban giám đốc duyệt xuất hàng vượt hạn mức công nợ', 'group' => 'Quyền duyệt yêu cầu xuất hàng vượt hạn mức']);

        Permission::create(['id' => 248, 'name' => 'Xem tất cả phiếu tính lãi của tổng công ty', 'display_name' => 'Xem tất cả phiếu tính lãi của tổng công ty', 'group' => 'Quản lý phiếu tính lãi']);
        Permission::create(['id' => 249, 'name' => 'Xem tất cả phiếu tính lãi của công ty', 'display_name' => 'Xem tất cả phiếu tính lãi của công ty', 'group' => 'Quản lý phiếu tính lãi']);
        Permission::create(['id' => 250, 'name' => 'Quản lý khai báo hạn mức công nợ khách hàng', 'display_name' => 'Quản lý khai báo hạn mức công nợ khách hàng', 'group' => 'Quản lý khai báo hạn mức công nợ khách hàng']);
        Permission::create(['id' => 251, 'name' => 'Xem khai báo hạn mức công nợ khách hàng', 'display_name' => 'Xem khai báo hạn mức công nợ khách hàng', 'group' => 'Quản lý khai báo hạn mức công nợ khách hàng']);
        Permission::create(['id' => 252, 'name' => 'Xem tất cả phiếu tính lãi của phòng ban', 'display_name' => 'Xem tất cả phiếu tính lãi của phòng ban', 'group' => 'Quản lý phiếu tính lãi']);
        Permission::create(['id' => 253, 'name' => 'Xem tất cả phiếu tính lãi của bộ phận', 'display_name' => 'Xem tất cả phiếu tính lãi của bộ phận', 'group' => 'Quản lý phiếu tính lãi']);

        Permission::create(['id' => 254, 'name' => 'Xem báo cáo tổng hợp bán hàng của tổng công ty', 'display_name' => 'Xem báo cáo tổng hợp bán hàng của tổng công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 255, 'name' => 'Xem báo cáo tổng hợp bán hàng của công ty', 'display_name' => 'Xem báo cáo tổng hợp bán hàng của công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        //        Permission::create(['id' => 256, 'name' => 'Xem báo cáo tổng hợp bán hàng của phòng ban', 'display_name' => 'Xem báo cáo tổng hợp bán hàng của phòng ban', 'group' => 'Tổng hợp báo cáo bán hàng']);
        //        Permission::create(['id' => 257, 'name' => 'Xem báo cáo tổng hợp bán hàng của bộ phận', 'display_name' => 'Xem báo cáo tổng hợp bán hàng của bộ phận', 'group' => 'Tổng hợp báo cáo bán hàng']);

        Permission::create(['id' => 260, 'name' => 'Tạo quyết toán hoa hồng quý', 'display_name' => 'Tạo quyết toán hoa hồng quý', 'group' => 'Quyết toán hoa hồng quý']);
        Permission::create(['id' => 261, 'name' => 'Duyệt quyết toán hoa hồng quý', 'display_name' => 'Duyệt quyết toán hoa hồng quý', 'group' => 'Quyết toán hoa hồng quý']);

        Permission::create(['id' => 262, 'name' => 'Xuất báo cáo hàng đang về', 'display_name' => 'Xuất báo cáo hàng đang về', 'group' => 'Quyền truy cập báo cáo']);

        Permission::create(['id' => 264, 'name' => 'Quản lý vị trí công việc', 'group' => 'Nhân sự']);

        // Permission::create(['id' => 265, 'name' => 'Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc', 'display_name' => 'Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 266, 'name' => 'Xuất excel báo cáo danh sách khách hàng cần liên hệ chăm sóc', 'display_name' => 'Xuất excel báo cáo danh sách khách hàng cần liên hệ chăm sóc', 'group' => 'Quyền xuất Excel danh sách/báo cáo']);

        Permission::create(['id' => 267, 'name' => 'Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của tổng công ty', 'display_name' => 'Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của tổng công ty', 'group' => 'báo cáo theo dõi chỉ tiêu KD theo thời gian']);
        Permission::create(['id' => 268, 'name' => 'Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của công ty', 'display_name' => 'Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của công ty', 'group' => 'báo cáo theo dõi chỉ tiêu KD theo thời gian']);
        Permission::create(['id' => 269, 'name' => 'Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của phòng ban', 'display_name' => 'Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của phòng ban', 'group' => 'báo cáo theo dõi chỉ tiêu KD theo thời gian']);
        Permission::create(['id' => 270, 'name' => 'Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của bộ phận', 'display_name' => 'Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của bộ phận', 'group' => 'báo cáo theo dõi chỉ tiêu KD theo thời gian']);

        Permission::create(['id' => 271, 'name' => 'Xem báo cáo chi phí bán hàng theo hợp đồng của tổng công ty', 'display_name' => 'Xem báo cáo chi phí bán hàng theo hợp đồng của tổng công ty', 'group' => 'Báo cáo chi phí bán hàng theo hợp đồng']);
        Permission::create(['id' => 272, 'name' => 'Xem báo cáo chi phí bán hàng theo hợp đồng của công ty', 'display_name' => 'Xem báo cáo chi phí bán hàng theo hợp đồng của công ty', 'group' => 'Báo cáo chi phí bán hàng theo hợp đồng']);
        Permission::create(['id' => 273, 'name' => 'Xem báo cáo chi phí bán hàng theo hợp đồng của phòng ban', 'display_name' => 'Xem báo cáo chi phí bán hàng theo hợp đồng của phòng ban', 'group' => 'Báo cáo chi phí bán hàng theo hợp đồng']);
        Permission::create(['id' => 274, 'name' => 'Xem báo cáo chi phí bán hàng theo hợp đồng của bộ phận', 'display_name' => 'Xem báo cáo chi phí bán hàng theo hợp đồng của bộ phận', 'group' => 'Báo cáo chi phí bán hàng theo hợp đồng']);

        Permission::create(['id' => 275, 'name' => 'Xem báo cáo chi phí bán hàng theo nhân viên của tổng công ty', 'display_name' => 'Xem báo cáo chi phí bán hàng theo nhân viên của tổng công ty', 'group' => 'Báo cáo chi phí bán hàng theo nhân viên']);
        Permission::create(['id' => 276, 'name' => 'Xem báo cáo chi phí bán hàng theo nhân viên của công ty', 'display_name' => 'Xem báo cáo chi phí bán hàng theo nhân viên của công ty', 'group' => 'Báo cáo chi phí bán hàng theo nhân viên']);
        Permission::create(['id' => 277, 'name' => 'Xem báo cáo chi phí bán hàng theo nhân viên của phòng ban', 'display_name' => 'Xem báo cáo chi phí bán hàng theo nhân viên của phòng ban', 'group' => 'Báo cáo chi phí bán hàng theo nhân viên']);
        Permission::create(['id' => 278, 'name' => 'Xem báo cáo chi phí bán hàng theo nhân viên của bộ phận', 'display_name' => 'Xem báo cáo chi phí bán hàng theo nhân viên của bộ phận', 'group' => 'Báo cáo chi phí bán hàng theo nhân viên']);

        Permission::create(['id' => 279, 'name' => 'Tạo biên bản bàn giao nghiệm thu', 'display_name' => 'Tạo biên bản bàn giao nghiệm thu', 'group' => 'Chăm sóc khách hàng']);

        Permission::create(['id' => 280, 'name' => 'Xem bảng cân đối phát sinh công nợ tổng công ty', 'display_name' => 'Xem bảng cân đối phát sinh công nợ tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 281, 'name' => 'Xem bảng cân đối phát sinh công nợ công ty', 'display_name' => 'Xem bảng cân đối phát sinh công nợ công ty', 'group' => 'Kế toán']);

        Permission::create(['id' => 286, 'name' => 'Xem báo cáo bán hàng theo mặt hàng của tổng công ty', 'display_name' => 'Xem báo cáo bán hàng theo mặt hàng của tổng công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 287, 'name' => 'Xem báo cáo bán hàng theo mặt hàng của công ty', 'display_name' => 'Xem báo cáo bán hàng theo mặt hàng của công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 288, 'name' => 'Xem báo cáo bán hàng theo mặt hàng của phòng ban', 'display_name' => 'Xem báo cáo bán hàng theo mặt hàng của phòng ban', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 289, 'name' => 'Xem báo cáo bán hàng theo mặt hàng của bộ phận', 'display_name' => 'Xem báo cáo bán hàng theo mặt hàng của bộ phận', 'group' => 'Tổng hợp báo cáo bán hàng']);

        Permission::create(['id' => 290, 'name' => 'Duyệt yêu cầu hạch toán hoa hồng tháng', 'display_name' => 'Duyệt yêu cầu hạch toán hoa hồng tháng', 'group' => 'Kế toán']);

        Permission::create(['id' => 291, 'name' => 'Xem sổ chi tiết công nợ nhân viên của tổng công ty', 'display_name' => 'Xem sổ chi tiết công nợ nhân viên của tổng công ty', 'group' => 'Sổ chi tiết công nợ nhân viên']);
        Permission::create(['id' => 292, 'name' => 'Xem sổ chi tiết công nợ nhân viên của công ty', 'display_name' => 'Xem sổ chi tiết công nợ nhân viên của công ty', 'group' => 'Sổ chi tiết công nợ nhân viên']);

        Permission::create(['id' => 293, 'name' => 'Xem bảng cân đối phát sinh công nợ nhân viên của tổng công ty', 'display_name' => 'Xem bảng cân đối phát sinh công nợ nhân viên của tổng công ty', 'group' => 'Bảng cân đối phát sinh công nợ nhân viên']);
        Permission::create(['id' => 294, 'name' => 'Xem bảng cân đối phát sinh công nợ nhân viên của công ty', 'display_name' => 'Xem bảng cân đối phát sinh công nợ nhân viên của công ty', 'group' => 'Bảng cân đối phát sinh công nợ nhân viên']);


        Permission::create(['id' => 296, 'name' => 'Xuất excel báo cáo sổ chi tiết vật tư', 'display_name' => 'Xuất excel báo cáo sổ chi tiết vật tư', 'group' => 'Quyền xuất Excel danh sách/báo cáo']);
        Permission::create(['id' => 297, 'name' => 'Xuất excel báo cáo tồn kho kế toán', 'display_name' => 'Xuất excel báo cáo tồn kho kế toán', 'group' => 'Quyền xuất Excel danh sách/báo cáo']);
        Permission::create(['id' => 298, 'name' => 'Xuất excel báo cáo tồn theo kho kế toán', 'display_name' => 'Xuất excel báo cáo tồn theo kho kế toán', 'group' => 'Quyền xuất Excel danh sách/báo cáo']);
        Permission::create(['id' => 299, 'name' => 'Xuất excel báo cáo tồn kho', 'display_name' => 'Xuất excel báo cáo tồn kho', 'group' => 'Quyền xuất Excel danh sách/báo cáo']);
        Permission::create(['id' => 300, 'name' => 'Xuất excel báo cáo hàng tồn theo vị trí', 'display_name' => 'Xuất excel báo cáo hàng tồn theo vị trí', 'group' => 'Quyền xuất Excel danh sách/báo cáo']);
        Permission::create(['id' => 301, 'name' => 'Xuất excel báo cáo tồn theo kho', 'display_name' => 'Xuất excel báo cáo tồn theo kho', 'group' => 'Quyền xuất Excel danh sách/báo cáo']);

        Permission::create(['id' => 302, 'name' => 'Xem sổ chi tiết tài khoản của tổng công ty', 'display_name' => 'Xem sổ chi tiết tài khoản của tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 303, 'name' => 'Xem sổ chi tiết tài khoản của công ty', 'display_name' => 'Xem sổ chi tiết tài khoản của công ty', 'group' => 'Kế toán']);

        Permission::create(['id' => 306, 'name' => 'Xem tất cả quyết toán hoa hồng quý của công ty', 'display_name' => 'Xem tất cả quyết toán hoa hồng quý của công ty', 'group' => 'Quyết toán hoa hồng quý']);
        Permission::create(['id' => 307, 'name' => 'Xem tất cả quyết toán hoa hồng quý của phòng ban', 'display_name' => 'Xem tất cả quyết toán hoa hồng quý của phòng ban', 'group' => 'Quyết toán hoa hồng quý']);

        Permission::create(['id' => 308, 'name' => 'Xem báo cáo tổng thu nhập từ bán hàng - tổng công ty', 'display_name' => 'Xem báo cáo tổng thu nhập từ bán hàng - tổng công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 309, 'name' => 'Xem báo cáo tổng thu nhập từ bán hàng - công ty', 'display_name' => 'Xem báo cáo tổng thu nhập từ bán hàng - công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 310, 'name' => 'Xem báo cáo tổng thu nhập từ bán hàng - phòng ban', 'display_name' => 'Xem báo cáo tổng thu nhập từ bán hàng - phòng ban', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 311, 'name' => 'Xem báo cáo tổng thu nhập từ bán hàng - bộ phận', 'display_name' => 'Xem báo cáo tổng thu nhập từ bán hàng - bộ phận', 'group' => 'Tổng hợp báo cáo bán hàng']);

        Permission::create(['id' => 312, 'name' => 'Xem sổ chi tiết công nợ phải thu khách hàng theo tổng công ty', 'display_name' => 'Xem sổ chi tiết công nợ phải thu khách hàng theo tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 313, 'name' => 'Xem sổ chi tiết công nợ phải thu khách hàng theo công ty', 'display_name' => 'Xem sổ chi tiết công nợ phải thu khách hàng theo công ty', 'group' => 'Kế toán']);

        Permission::create(['id' => 315, 'name' => 'Xem tất cả phiếu xuất bán hàng mượn của tổng công ty', 'display_name' => 'Xem tất cả phiếu xuất bán hàng mượn của tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 316, 'name' => 'Xem tất cả phiếu xuất bán hàng mượn của công ty', 'display_name' => 'Xem tất cả phiếu xuất bán hàng mượn của công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 317, 'name' => 'Xem tất cả phiếu xuất bán hàng mượn của phòng ban', 'display_name' => 'Xem tất cả phiếu xuất bán hàng mượn của phòng ban', 'group' => 'Kế toán']);
        Permission::create(['id' => 318, 'name' => 'Xem tất cả phiếu xuất bán hàng mượn của bộ phận', 'display_name' => 'Xem tất cả phiếu xuất bán hàng mượn của bộ phận', 'group' => 'Kế toán']);

        Permission::create(['id' => 319, 'name' => 'Kế toán trưởng duyệt phiếu chi', 'display_name' => 'Kế toán trưởng duyệt phiếu chi', 'group' => 'Quyền duyệt luồng phiếu chi']);

        Permission::create(['id' => 320, 'name' => 'Cập nhật nhanh giá dịch vụ', 'display_name' => 'Cập nhật nhanh giá dịch vụ', 'group' => 'Quản lý dịch vụ']);

        Permission::create(['id' => 321, 'name' => 'Trưởng phòng duyệt yêu cầu đặt hàng', 'display_name' => 'Trưởng phòng duyệt yêu cầu đặt hàng', 'group' => 'Đặt hàng']);

        Permission::create(['id' => 322, 'name' => 'Tạo thông báo hoàn thiện hồ sơ', 'display_name' => 'Tạo thông báo hoàn thiện hồ sơ', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 323, 'name' => 'Xem tất cả thông báo hoàn thiện hồ sơ', 'display_name' => 'Xem tất cả thông báo hoàn thiện hồ sơ', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 324, 'name' => 'Xem thông báo hoàn thiện hồ sơ', 'display_name' => 'Xem thông báo hoàn thiện hồ sơ', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 325, 'name' => 'Xem sổ chi tiết công nợ phải trả nhà cung cấp theo tổng công ty', 'display_name' => 'Xem sổ chi tiết công nợ phải trả nhà cung cấp theo tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 326, 'name' => 'Xem sổ chi tiết công nợ phải trả nhà cung cấp theo công ty', 'display_name' => 'Xem sổ chi tiết công nợ phải trả nhà cung cấp theo công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 327, 'name' => 'Cập nhật danh mục chi phí đi lại', 'display_name' => 'Cập nhật danh mục chi phí đi lại', 'group' => 'Quản lý dịch vụ']);

        // Permission::create(['id' => 328, 'name' => 'Tạo hợp đồng nước ngoài', 'display_name' => 'Tạo hợp đồng nước ngoài', 'group' => 'Đặt hàng nước ngoài cũ']);

        Permission::create(['id' => 329, 'name' => 'Xem yêu cầu làm dịch vụ của tổng công ty', 'display_name' => 'Xem yêu cầu làm dịch vụ của tồng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 330, 'name' => 'Xem yêu cầu làm dịch vụ của công ty', 'display_name' => 'Xem yêu cầu làm dịch vụ của công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 331, 'name' => 'Xem yêu cầu làm dịch vụ của phòng ban', 'display_name' => 'Xem yêu cầu làm dịch vụ của phòng ban', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 332, 'name' => 'Xem yêu cầu làm dịch vụ của bộ phận', 'display_name' => 'Xem yêu cầu làm dịch vụ của bộ phận', 'group' => 'Chăm sóc khách hàng']);

        Permission::create(['id' => 333, 'name' => 'Xem yêu cầu hạch toán làm dịch vụ của tổng công ty', 'display_name' => 'Xem yêu cầu hạch toán làm dịch vụ của tồng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 334, 'name' => 'Xem yêu cầu hạch toán làm dịch vụ của công ty', 'display_name' => 'Xem yêu cầu làm hạch toán dịch vụ của công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 335, 'name' => 'Xem yêu cầu hạch toán làm dịch vụ của phòng ban', 'display_name' => 'Xem yêu cầu hạch toán làm dịch vụ của phòng ban', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 336, 'name' => 'Xem yêu cầu hạch toán làm dịch vụ của bộ phận', 'display_name' => 'Xem yêu cầu hạch toán làm dịch vụ của bộ phận', 'group' => 'Chăm sóc khách hàng']);

        // Permission::create(['id' => 337, 'name' => 'Xem hợp đồng mua hàng nhập khẩu của công ty', 'display_name' => 'Xem hợp đồng mua hàng nhập khẩu của công ty', 'group' => 'Đặt hàng nước ngoài cũ']);
        // Permission::create(['id' => 338, 'name' => 'Xem tất cả hợp đồng mua hàng nhập khẩu', 'display_name' => 'Xem tất cả hợp đồng mua hàng nhập khẩu', 'group' => 'Đặt hàng nước ngoài cũ']);

        Permission::create(['id' => 339, 'name' => 'Ban kiểm soát duyệt giá nhập hàng trả lại', 'display_name' => 'Ban kiểm soát duyệt giá nhập hàng trả lại', 'group' => 'Ban kiểm soát']);
        Permission::create(['id' => 340, 'name' => 'BGD duyệt giá nhập hàng trả lại', 'display_name' => 'BGD duyệt giá nhập hàng trả lại', 'group' => 'Ban kiểm soát']);

        Permission::create(['id' => 341, 'name' => 'Xem báo cáo hoa hồng tháng theo nhân viên của tổng công ty', 'display_name' => 'Xem báo cáo hoa hồng tháng theo nhân viên của tổng công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 342, 'name' => 'Xem báo cáo hoa hồng tháng theo nhân viên của công ty', 'display_name' => 'Xem báo cáo hoa hồng tháng theo nhân viên của công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 343, 'name' => 'Xem báo cáo hoa hồng tháng theo nhân viên của phòng ban', 'display_name' => 'Xem báo cáo hoa hồng tháng theo nhân viên của phòng ban', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 344, 'name' => 'Xem báo cáo hoa hồng tháng theo nhân viên của bộ phận', 'display_name' => 'Xem báo cáo hoa hồng tháng theo nhân viên của bộ phận', 'group' => 'Tổng hợp báo cáo bán hàng']);

        Permission::create(['id' => 345, 'name' => 'Xem báo cáo doanh thu tính hoa hồng của tổng công ty', 'display_name' => 'Xem báo cáo doanh thu tính hoa hồng của tổng công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 346, 'name' => 'Xem báo cáo doanh thu tính hoa hồng của của công ty', 'display_name' => 'Xem báo cáo doanh thu tính hoa hồng của của công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 347, 'name' => 'Xem báo cáo doanh thu tính hoa hồng của phòng ban', 'display_name' => 'Xem báo cáo doanh thu tính hoa hồng của phòng ban', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 348, 'name' => 'Xem báo cáo doanh thu tính hoa hồng của bộ phận', 'display_name' => 'Xem báo cáo doanh thu tính hoa hồng của bộ phận', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 349, 'name' => 'Duyệt chuyến xe khác', 'display_name' => 'Duyệt chuyến xe khác', 'group' => 'Vận chuyển - bốc xếp']);

        Permission::create(['id' => 350, 'name' => 'Xem báo cáo doanh thu hợp đồng hiệu lực của tổng công ty', 'display_name' => 'Xem báo cáo doanh thu hợp đồng hiệu lực của tổng công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 351, 'name' => 'Xem báo cáo doanh thu hợp đồng hiệu lực của công ty', 'display_name' => 'Xem báo cáo doanh thu hợp đồng hiệu lực của công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 352, 'name' => 'Xem báo cáo doanh thu hợp đồng hiệu lực của phòng ban', 'display_name' => 'Xem báo cáo doanh thu hợp đồng hiệu lực của phòng ban', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 353, 'name' => 'Xem báo cáo doanh thu hợp đồng hiệu lực của bộ phận', 'display_name' => 'Xem báo cáo doanh thu hợp đồng hiệu lực của bộ phận', 'group' => 'Tổng hợp báo cáo bán hàng']);

        Permission::create(['id' => 355, 'name' => 'Hạch toán chuyến xe chở hàng', 'display_name' => 'Hạch toán chuyến xe chở hàng', 'group' => 'Vận chuyển - bốc xếp']);

        Permission::create(['id' => 356, 'name' => 'Xem báo cáo phân tích lãi lỗ theo HTHT hợp đồng của tổng công ty', 'display_name' => 'Xem báo cáo phân tích lãi lỗ theo HTHT hợp đồng của tổng công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 357, 'name' => 'Xem báo cáo phân tích lãi lỗ theo HTHT hợp đồng của công ty', 'display_name' => 'Xem báo cáo phân tích lãi lỗ theo HTHT hợp đồng của công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);

        Permission::create(['id' => 358, 'name' => 'Tạo quyết toán hoa hồng tháng', 'display_name' => 'Tạo quyết toán hoa hồng tháng', 'group' => 'Quyết toán hoa hồng tháng']);
        Permission::create(['id' => 359, 'name' => 'Xem tất cả quyết toán hoa hồng tháng của công ty', 'display_name' => 'Xem tất cả quyết toán hoa hồng tháng của công ty', 'group' => 'Quyết toán hoa hồng tháng']);
        Permission::create(['id' => 360, 'name' => 'Xem tất cả quyết toán hoa hồng tháng của phòng ban', 'display_name' => 'Xem tất cả quyết toán hoa hồng tháng của phòng ban', 'group' => 'Quyết toán hoa hồng tháng']);

        Permission::create(['id' => 361, 'name' => 'Xem hợp đồng mua hàng nhập khẩu của công ty', 'display_name' => 'Xem hợp đồng mua hàng nhập khẩu của công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 362, 'name' => 'Xem hợp đồng mua hàng nhập khẩu của tổng công ty', 'display_name' => 'Xem hợp đồng mua hàng nhập khẩu của tổng công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 363, 'name' => 'Xem phiếu yêu cầu đặt hàng nhập khẩu theo tổng công ty', 'display_name' => 'Xem phiếu yêu cầu đặt hàng nhập khẩu trong nước theo tổng công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 364, 'name' => 'Xem phiếu yêu cầu đặt hàng nhập khẩu theo công ty', 'display_name' => 'Xem phiếu yêu cầu đặt hàng nhập khẩu trong nước theo công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 365, 'name' => 'Xem phiếu yêu cầu đặt hàng nhập khẩu theo phòng ban', 'display_name' => 'Xem phiếu yêu cầu đặt hàng nhập khẩu trong nước theo phòng ban', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 366, 'name' => 'Xem tất cả đơn hỏi hàng - PO', 'display_name' => 'Xem tất cả đơn hỏi hàng - PO', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 367, 'name' => 'Xem đơn hỏi hàng - PO của phòng', 'display_name' => 'Xem đơn hỏi hàng - PO của phòng', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 368, 'name' => 'Xem tất cả PI', 'display_name' => 'Xem tất cả PI', 'group' => 'Đặt hàng nước ngoài mới']);

        Permission::create(['id' => 369, 'name' => 'Tổng hợp đặt hàng nhập khẩu', 'display_name' => 'Tổng hợp đặt hàng nhập khẩu', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 370, 'name' => 'Duyệt đơn hỏi hàng - PO nhập khẩu', 'display_name' => 'Duyệt đơn hỏi hàng - PO nhập khẩu', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 371, 'name' => 'Tự Duyệt đơn hỏi hàng - PO nhập khẩu', 'display_name' => 'Tự Duyệt đơn hỏi hàng - PO nhập khẩu', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 372, 'name' => 'Duyệt PI mua hàng nhập khẩu', 'display_name' => 'Duyệt PI mua hàng nhập khẩu', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 373, 'name' => 'Lập hợp đồng mua hàng nhập khẩu', 'display_name' => 'Lập hợp đồng mua hàng nhập khẩu', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 374, 'name' => 'Duyệt hợp đồng mua hàng nhập khẩu', 'display_name' => 'Duyệt hợp đồng mua hàng nhập khẩu', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 375, 'name' => 'Lập phụ lục hợp đồng mua hàng nhập khẩu', 'display_name' => 'Lập phụ lục hợp đồng mua hàng nhập khẩu', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 376, 'name' => 'Duyệt phụ lục hợp đồng mua hàng', 'display_name' => 'Duyệt phụ lục hợp đồng mua hàng', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 377, 'name' => 'Lập phiếu báo hàng về mua hàng nhập khẩu', 'display_name' => 'Lập phiếu báo hàng về mua hàng nhập khẩu', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 378, 'name' => 'Lập Invoice', 'display_name' => 'Lập Invoice', 'group' => 'Đặt hàng nước ngoài mới']);


        Permission::create(['id' => 379, 'name' => 'Xem phiếu yêu cầu đặt hàng trong nước theo tổng công ty', 'display_name' => 'Xem phiếu yêu cầu đặt hàng trong nước theo tổng công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 380, 'name' => 'Xem phiếu yêu cầu đặt hàng trong nước theo công ty', 'display_name' => 'Xem phiếu yêu cầu đặt hàng trong nước theo công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 381, 'name' => 'Xem phiếu yêu cầu đặt hàng trong nước theo phòng ban', 'display_name' => 'Xem phiếu yêu cầu đặt hàng trong nước theo phòng ban', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 382, 'name' => 'Xem tất cả đơn hỏi hàng - PO trong nước', 'display_name' => 'Xem tất cả đơn hỏi hàng - PO trong nước', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 383, 'name' => 'Xem đơn hỏi hàng - PO của phòng trong nước', 'display_name' => 'Xem đơn hỏi hàng - PO của phòng trong nước', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 384, 'name' => 'Xem tất cả PI trong nước', 'display_name' => 'Xem tất cả PI trong nước', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 385, 'name' => 'Xem hợp đồng mua hàng trong nước của công ty', 'display_name' => 'Xem hợp đồng mua hàng trong nước của công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 386, 'name' => 'Xem hợp đồng mua hàng trong nước của tổng công ty', 'display_name' => 'Xem hợp đồng mua hàng trong nước của tổng công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 387, 'name' => 'Tổng hợp đặt hàng trong nước', 'display_name' => 'Tổng hợp đặt hàng trong nước', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 388, 'name' => 'Duyệt đơn hỏi hàng - PO trong nước', 'display_name' => 'Duyệt đơn hỏi hàng - PO trong nước', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 389, 'name' => 'Duyệt PI mua hàng trong nước', 'display_name' => 'Duyệt PI mua hàng trong nước', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 390, 'name' => 'Lập hợp đồng mua hàng trong nước', 'display_name' => 'Lập hợp đồng mua hàng trong nước', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 391, 'name' => 'Duyệt hợp đồng mua hàng trong nước', 'display_name' => 'Duyệt hợp đồng mua hàng trong nước', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 392, 'name' => 'Lập phiếu báo hàng về mua hàng trong nước', 'display_name' => 'Lập phiếu báo hàng về mua hàng trong nước', 'group' => 'Đặt hàng trong nước']);

        Permission::create(['id' => 393, 'name' => 'Cập nhật địa chỉ lấy hàng', 'display_name' => 'Cập nhật địa chỉ lấy hàng', 'group' => 'Quản lý thông tin nhà cung cấp']);
        Permission::create(['id' => 394, 'name' => 'Xem tất cả phiếu báo hàng về trong nước', 'display_name' => 'Xem tất cả phiếu báo hàng về trong nước', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 395, 'name' => 'Xem tất cả phiếu báo hàng về nhập khẩu', 'display_name' => 'Xem tất cả phiếu báo hàng về nhập khẩu', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 396, 'name' => 'Xem tất cả luồng đặt hàng nhập khẩu', 'display_name' => 'Xem tất cả luồng đặt hàng nhập khẩu', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 397, 'name' => 'Xem tất cả luồng đặt hàng trong nước', 'display_name' => 'Xem tất cả luồng đặt hàng trong nước', 'group' => 'Đặt hàng trong nước']);

        Permission::create(['id' => 398, 'name' => 'Xem phiếu yêu cầu đặt hàng theo tổng công ty', 'display_name' => 'Xem phiếu yêu cầu đặt hàng theo tổng công ty', 'group' => 'Đặt hàng']);
        Permission::create(['id' => 399, 'name' => 'Xem phiếu yêu cầu đặt hàng theo công ty', 'display_name' => 'Xem phiếu yêu cầu đặt hàng theo công ty', 'group' => 'Đặt hàng']);
        Permission::create(['id' => 400, 'name' => 'Xem phiếu yêu cầu đặt hàng theo phòng ban', 'display_name' => 'Xem phiếu yêu cầu đặt hàng theo phòng ban', 'group' => 'Đặt hàng']);

        Permission::create(['id' => 401, 'name' => 'Tự Duyệt đơn hỏi hàng - PO trong nước', 'display_name' => 'Tự Duyệt đơn hỏi hàng - PO trong nước', 'group' => 'Đặt hàng trong nước']);

        Permission::create(['id' => 402, 'name' => 'Xem báo giá dịch vụ SC - BH theo tổng công ty', 'display_name' => 'Xem báo giá dịch vụ SC - BH theo tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 403, 'name' => 'Xem báo giá dịch vụ SC - BH theo công ty', 'display_name' => 'Xem báo giá dịch vụ SC - BH theo công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 404, 'name' => 'Xem báo giá dịch vụ SC - BH theo phòng ban', 'display_name' => 'Xem báo giá dịch vụ SC - BH theo phòng ban', 'group' => 'Chăm sóc khách hàng']);

        Permission::create(['id' => 405, 'name' => 'Xem phiếu bảo hành theo tổng công ty', 'display_name' => 'Xem phiếu bảo hành theo tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 406, 'name' => 'Xem phiếu bảo hành theo công ty', 'display_name' => 'Xem phiếu bảo hành theo công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 407, 'name' => 'Xem phiếu bảo hành theo phòng ban', 'display_name' => 'Xem phiếu bảo hành theo phòng ban', 'group' => 'Chăm sóc khách hàng']);

        Permission::create(['id' => 408, 'name' => 'Nhập thông tin chung hàng hóa', 'display_name' => 'Nhập thông tin chung hàng hóa', 'group' => 'Quản lý hàng hóa']);
        Permission::create(['id' => 409, 'name' => 'Nhập thông tin quản lý mua hàng', 'display_name' => 'Nhập thông tin quản lý mua hàng', 'group' => 'Quản lý hàng hóa']);
        Permission::create(['id' => 410, 'name' => 'Nhập thông tin quản lý bán hàng', 'display_name' => 'Nhập thông tin quản lý bán hàng', 'group' => 'Quản lý hàng hóa']);
        Permission::create(['id' => 411, 'name' => 'Nhập thông tin khác', 'display_name' => 'Nhập thông tin khác', 'group' => 'Quản lý hàng hóa']);

        Permission::create(['id' => 412, 'name' => 'Xử lý yêu cầu sửa chữa', 'display_name' => 'Xử lý yêu cầu sửa chữa', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 413, 'name' => 'Tạo phiếu cung cấp thông tin', 'display_name' => 'Tạo phiếu cung cấp thông tin', 'group' => 'Chăm sóc khách hàng']);
        // Permission::create(['id' => 414, 'name' => 'Tạo báo giá dịch vụ SC - BH', 'display_name' => 'Tạo báo giá dịch vụ SC - BH', 'group' => 'Chăm sóc khách hàng']);
        // Permission::create(['id' => 415, 'name' => 'Tạo hợp đồng dịch vụ SC - BH', 'display_name' => 'Tạo hợp đồng dịch vụ SC - BH', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 416, 'name' => 'Tạo phiếu bảo hành', 'display_name' => 'Tạo phiếu bảo hành', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 417, 'name' => 'Tạo phiếu giao việc', 'display_name' => 'Tạo phiếu giao việc', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 418, 'name' => 'Nhập kết quả thực hiện', 'display_name' => 'Nhập kết quả thực hiện', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 419, 'name' => 'Duyệt phiếu nhập kết quả', 'display_name' => 'Duyệt phiếu nhập kết quả', 'group' => 'Chăm sóc khách hàng']);


        Permission::create(['id' => 420, 'name' => 'Xem hợp đồng dịch vụ SC - BH theo tổng công ty', 'display_name' => 'Xem hợp đồng dịch vụ SC - BH theo tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 421, 'name' => 'Xem hợp đồng dịch vụ SC - BH theo công ty', 'display_name' => 'Xem hợp đồng dịch vụ SC - BH theo công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 422, 'name' => 'Xem hợp đồng dịch vụ SC - BH theo phòng ban', 'display_name' => 'Xem hợp đồng dịch vụ SC - BH theo phòng ban', 'group' => 'Chăm sóc khách hàng']);

        Permission::create(['id' => 423, 'name' => 'Xem thống kê dashboard theo tổng công ty', 'display_name' => 'Xem thống kê dashboard theo tổng công ty', 'group' => 'Quyền truy cập báo cáo']);
        Permission::create(['id' => 424, 'name' => 'Xem thống kê dashboard theo công ty', 'display_name' => 'Xem thống kê dashboard theo công ty', 'group' => 'Quyền truy cập báo cáo']);
        Permission::create(['id' => 425, 'name' => 'Xem thống kê dashboard theo phòng ban', 'display_name' => 'Xem thống kê dashboard theo phòng ban', 'group' => 'Quyền truy cập báo cáo']);
        Permission::create(['id' => 426, 'name' => 'Xem thống kê dashboard theo bộ phận', 'display_name' => 'Xem thống kê dashboard theo bộ phận', 'group' => 'Quyền truy cập báo cáo']);



//        Permission::create(['id' => 401, 'name' => 'Xem hồ sơ nhập khẩu tổng công ty', 'display_name' => 'Xem hồ sơ nhập khẩu tổng công ty', 'group' => 'Đặt hàng nước ngoài mới']);
//        Permission::create(['id' => 402, 'name' => 'Xem hồ sơ nhập khẩu của công ty', 'display_name' => 'Xem hồ sơ nhập khẩu của công ty', 'group' => 'Đặt hàng nước ngoài mới']);
//        Permission::create(['id' => 403, 'name' => 'Tạo hồ sơ nhập khẩu', 'display_name' => 'Tạo hồ sơ nhập khẩu', 'group' => 'Đặt hàng nước ngoài mới']);



        // Permission::create(['id' => 427, 'name' => 'Nhập thông tin chung hàng hóa', 'display_name' => 'Nhập thông tin chung hàng hóa', 'group' => 'Quản lý hàng hóa']);
        // Permission::create(['id' => 428, 'name' => 'Nhập thông tin quản lý mua hàng', 'display_name' => 'Nhập thông tin quản lý mua hàng', 'group' => 'Quản lý hàng hóa']);
        // Permission::create(['id' => 429, 'name' => 'Nhập thông tin quản lý bán hàng', 'display_name' => 'Nhập thông tin quản lý bán hàng', 'group' => 'Quản lý hàng hóa']);
        // Permission::create(['id' => 430, 'name' => 'Nhập thông tin khác', 'display_name' => 'Nhập thông tin khác', 'group' => 'Quản lý hàng hóa']);

        // Quản lý giữ hàng
        Permission::create(['id' => 427, 'name' => 'Quản lý giữ hàng', 'display_name' => 'Quản lý giữ hàng', 'group' => 'Quản lý hàng hóa']);
        Permission::create(['id' => 428, 'name' => 'Duyệt yêu cầu điều chuyển hàng giữ', 'display_name' => 'Duyệt yêu cầu điều chuyển hàng giữ', 'group' => 'Quản lý hàng hóa']);

        Permission::create(['id' => 429, 'name' => 'Xem phiếu cung cấp thông tin theo tổng công ty', 'display_name' => 'Xem phiếu cung cấp thông tin theo tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 430, 'name' => 'Xem phiếu cung cấp thông tin theo công ty', 'display_name' => 'Xem phiếu cung cấp thông tin theo công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 431, 'name' => 'Xem phiếu cung cấp thông tin theo phòng ban', 'display_name' => 'Xem phiếu cung cấp thông tin theo phòng ban', 'group' => 'Chăm sóc khách hàng']);

        Permission::create(['id' => 432, 'name' => 'Xem phiếu giao việc theo tổng công ty', 'display_name' => 'Xem phiếu giao việc theo tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 433, 'name' => 'Xem phiếu giao việc theo công ty', 'display_name' => 'Xem phiếu giao việc theo công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 434, 'name' => 'Xem phiếu giao việc theo phòng ban', 'display_name' => 'Xem phiếu giao việc theo phòng ban', 'group' => 'Chăm sóc khách hàng']);

        Permission::create(['id' => 435, 'name' => 'Xem phiếu nhập kết quả theo tổng công ty', 'display_name' => 'Xem phiếu nhập kết quả theo tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 436, 'name' => 'Xem phiếu nhập kết quả theo công ty', 'display_name' => 'Xem phiếu nhập kết quả theo công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 437, 'name' => 'Xem phiếu nhập kết quả theo phòng ban', 'display_name' => 'Xem phiếu nhập kết quả theo phòng ban', 'group' => 'Chăm sóc khách hàng']);

        Permission::create(['id' => 438, 'name' => 'Xem phiếu duyệt kết quả theo tổng công ty', 'display_name' => 'Xem phiếu duyệt kết quả theo tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 439, 'name' => 'Xem phiếu duyệt kết quả theo công ty', 'display_name' => 'Xem phiếu duyệt kết quả theo công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 440, 'name' => 'Xem phiếu duyệt kết quả theo phòng ban', 'display_name' => 'Xem phiếu duyệt kết quả theo phòng ban', 'group' => 'Chăm sóc khách hàng']);

        Permission::create(['id' => 441, 'name' => 'Xem khai báo tồn kho kế toán theo tổng công ty', 'display_name' => 'Xem khai báo tồn kho kế toán theo tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 442, 'name' => 'Xem khai báo tồn kho kế toán theo công ty', 'display_name' => 'Xem khai báo tồn kho kế toán theo công ty', 'group' => 'Kế toán']);

        Permission::create(['id' => 443, 'name' => 'Xem khai báo tồn kho vật lý theo tổng công ty', 'display_name' => 'Xem khai báo tồn kho vật lý theo tổng công ty', 'group' => 'Kho']);
        Permission::create(['id' => 444, 'name' => 'Xem khai báo tồn kho vật lý theo công ty', 'display_name' => 'Xem khai báo tồn kho vật lý theo công ty', 'group' => 'Kho']);

        Permission::create(['id' => 445, 'name' => 'Xem yêu cầu đi kiểm tra sửa chữa - bảo hành theo tổng công ty', 'display_name' => 'Xem yêu cầu đi kiểm tra sửa chữa - bảo hành theo tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 446, 'name' => 'Xem yêu cầu đi kiểm tra sửa chữa - bảo hành theo công ty', 'display_name' => 'Xem yêu cầu đi kiểm tra sửa chữa - bảo hành theo công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 447, 'name' => 'Xem yêu cầu đi kiểm tra sửa chữa - bảo hành theo phòng ban', 'display_name' => 'Xem yêu cầu đi kiểm tra sửa chữa - bảo hành theo phòng ban', 'group' => 'Chăm sóc khách hàng']);

        Permission::create(['id' => 448, 'name' => 'Xem tất cả phiếu yêu cầu xuất bán hàng mượn của tổng công ty', 'display_name' => 'Xem tất cả phiếu yêu cầu xuất bán hàng mượn của tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 449, 'name' => 'Xem tất cả phiếu yêu cầu xuất bán hàng mượn của công ty', 'display_name' => 'Xem tất cả phiếu yêu cầu xuất bán hàng mượn của công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 450, 'name' => 'Xem tất cả phiếu yêu cầu xuất bán hàng mượn của phòng ban', 'display_name' => 'Xem tất cả phiếu yêu cầu xuất bán hàng mượn của phòng ban', 'group' => 'Kế toán']);



        Permission::create(['id' => 451, 'name' => 'Xem báo cáo tồn kho theo tổng công ty', 'display_name' => 'Xem báo cáo tồn kho theo tổng công ty', 'group' => 'Báo cáo kho']);
        Permission::create(['id' => 452, 'name' => 'Xem báo cáo tồn kho theo công ty', 'display_name' => 'Xem báo cáo tồn kho theo công ty', 'group' => 'Báo cáo kho']);
        Permission::create(['id' => 453, 'name' => 'Xem báo cáo tồn kho theo kho', 'display_name' => 'Xem báo cáo tồn kho theo kho', 'group' => 'Báo cáo kho']);
        Permission::create(['id' => 454, 'name' => 'Ban kiểm soát duyệt kết quả giao việc', 'display_name' => 'Ban kiểm soát duyệt kết quả giao việc', 'group' => 'Chăm sóc khách hàng']);

        Permission::create(['id' => 455, 'name' => 'Xem đặt hàng mua ngoài theo phòng ban', 'display_name' => 'Xem theo phòng ban', 'group' => 'Đặt hàng ngoài']);
        Permission::create(['id' => 456, 'name' => 'Xem đặt hàng mua ngoài theo công ty', 'display_name' => 'Xem theo công ty', 'group' => 'Đặt hàng ngoài']);
        Permission::create(['id' => 457, 'name' => 'Xem đặt hàng mua ngoài theo tổng công ty', 'display_name' => 'Xem theo tổng công ty', 'group' => 'Đặt hàng ngoài']);


        Permission::create(['id' => 458, 'name' => 'Xem phiếu hạch toán dịch vụ HDDV theo phòng ban', 'display_name' => 'Xem phiếu hạch toán dịch vụ theo phòng ban', 'group' => 'Kế toán']);
        Permission::create(['id' => 459, 'name' => 'Xem phiếu hạch toán dịch vụ HDDV theo công ty', 'display_name' => 'Xem phiếu hạch toán dịch vụ theo công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 460, 'name' => 'Xem phiếu hạch toán dịch vụ HDDV theo tổng công ty', 'display_name' => 'Xem phiếu hạch toán dịch vụ theo tổng công ty', 'group' => 'Kế toán']);

        // Permission::create(['id' => 462, 'name' => 'Xem phiếu kết quả giao việc chờ hạch toán', 'display_name' => 'Xem phiếu kết quả giao việc chờ hạch toán', 'group' => 'Kế toán']);

        Permission::create(['id' => 462, 'name' => 'Xem đề nghị thanh toán vận chuyển theo phòng ban', 'display_name' => 'Xem đề nghị thanh toán vận chuyển theo phòng ban', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 463, 'name' => 'Xem đề nghị thanh toán vận chuyển theo công ty', 'display_name' => 'Xem đề nghị thanh toán vận chuyển theo công ty', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 464, 'name' => 'Xem đề nghị thanh toán vận chuyển theo tổng công ty', 'display_name' => 'Xem đề nghị thanh toán vận chuyển theo tổng công ty', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 465, 'name' => 'Xem báo cáo tồn kho kế toán theo tổng công ty', 'display_name' => 'Xem theo tổng công ty', 'group' => 'Báo cáo Kế Toán']);
        Permission::create(['id' => 466, 'name' => 'Xem báo cáo tồn kho kế toán theo công ty', 'display_name' => 'Xem theo công ty', 'group' => 'Báo cáo Kế Toán']);

        Permission::create(['id' => 467, 'name' => 'Xem báo cáo duyệt giá hàng mua ngoài theo công ty', 'display_name' => 'Xem báo cáo duyệt giá hàng mua ngoài theo công ty', 'group' => 'Báo cáo duyệt giá']);
        Permission::create(['id' => 468, 'name' => 'Xem báo cáo duyệt giá hàng mua ngoài theo tổng công ty', 'display_name' => 'Xem báo cáo duyệt giá hàng mua ngoài theo tổng công ty', 'group' => 'Báo cáo duyệt giá']);

        Permission::create(['id' => 469, 'name' => 'Tổng kiểm kê kho theo vị trí', 'display_name' => 'Tổng kiểm kê kho theo vị trí', 'group' => 'Kiểm kê kho']);
        Permission::create(['id' => 470, 'name' => 'Tổng kiểm kê kho theo vị trí - tổng công ty', 'display_name' => 'Tổng kiểm kê kho theo vị trí - tổng công ty', 'group' => 'Kiểm kê kho']);
        Permission::create(['id' => 471, 'name' => 'Lập phiếu kiểm kê kho theo vị trí', 'display_name' => 'Lập phiếu kiểm kê kho theo vị trí', 'group' => 'Kiểm kê kho']);

        Permission::create(['id' => 472, 'name' => 'Xem phiếu kiểm kê vị trí - theo công ty', 'display_name' => 'Xem phiếu kiểm kê vị trí - theo công ty', 'group' => 'Kiểm kê kho']);
        Permission::create(['id' => 473, 'name' => 'Xem phiếu kiểm kê vị trí - theo tổng công ty', 'display_name' => 'Xem phiếu kiểm kê vị trí - theo tổng công ty', 'group' => 'Kiểm kê kho']);
        Permission::create(['id' => 474, 'name' => 'Ban kiểm soát duyệt kết quả kiểm kê', 'display_name' => 'Ban kiểm soát duyệt kết quả kiểm kê', 'group' => 'Kiểm kê kho']);
        Permission::create(['id' => 475, 'name' => 'Xử lý phiếu kiểm kê vị trí', 'display_name' => 'Xử lý phiếu kiểm kê vị trí', 'group' => 'Kiểm kê kho']);

        Permission::create(['id' => 476, 'name' => 'Tổng kiểm kê kho theo hàng hóa', 'display_name' => 'Tổng kiểm kê kho theo hàng hóa', 'group' => 'Kiểm kê kho']);
        Permission::create(['id' => 477, 'name' => 'Tổng kiểm kê kho theo hàng hóa - tổng công ty', 'display_name' => 'Tổng kiểm kê kho theo hàng hóa - tổng công ty', 'group' => 'Kiểm kê kho']);

        Permission::create(['id' => 478, 'name' => 'Xem phiếu kiểm kê hàng hóa - theo công ty', 'display_name' => 'Xem phiếu kiểm kê hàng hóa - theo công ty', 'group' => 'Kiểm kê kho']);
        Permission::create(['id' => 479, 'name' => 'Xem phiếu kiểm kê hàng hóa - theo tổng công ty', 'display_name' => 'Xem phiếu kiểm kê hàng hóa - theo tổng công ty', 'group' => 'Kiểm kê kho']);

        Permission::create(['id' => 480, 'name' => 'Lập phiếu kiểm kê kho theo hàng hóa', 'display_name' => 'Lập phiếu kiểm kê kho theo hàng hóa', 'group' => 'Kiểm kê kho']);
        Permission::create(['id' => 481, 'name' => 'Xử lý phiếu kiểm kê hàng hóa', 'display_name' => 'Xử lý phiếu kiểm kê hàng hóa', 'group' => 'Kiểm kê kho']);

        Permission::create(['id' => 482, 'name' => 'Xem phiếu nhập kho điều chỉnh kiểm kê - theo tổng công ty', 'display_name' => 'Xem phiếu nhập kho điều chỉnh kiểm kê - theo tổng công ty', 'group' => 'Kiểm kê kho']);
        Permission::create(['id' => 483, 'name' => 'Xem phiếu nhập kho điều chỉnh kiểm kê - theo công ty', 'display_name' => 'Xem phiếu nhập kho điều chỉnh kiểm kê - theo công ty', 'group' => 'Kiểm kê kho']);

        Permission::create(['id' => 484, 'name' => 'Xem phiếu nhập hàng điều chỉnh kiểm kê - theo tổng công ty', 'display_name' => 'Xem phiếu nhập hàng điều chỉnh kiểm kê - theo tổng công ty', 'group' => 'Kiểm kê kho']);
        Permission::create(['id' => 485, 'name' => 'Xem phiếu nhập hàng điều chỉnh kiểm kê - theo công ty', 'display_name' => 'Xem phiếu nhập hàng điều chỉnh kiểm kê - theo công ty', 'group' => 'Kiểm kê kho']);

        Permission::create(['id' => 486, 'name' => 'Xem phiếu xuất kho điều chỉnh kiểm kê - theo tổng công ty', 'display_name' => 'Xem phiếu xuất kho điều chỉnh kiểm kê - theo tổng công ty', 'group' => 'Kiểm kê kho']);
        Permission::create(['id' => 487, 'name' => 'Xem phiếu xuất kho điều chỉnh kiểm kê - theo công ty', 'display_name' => 'Xem phiếu xuất kho điều chỉnh kiểm kê - theo công ty', 'group' => 'Kiểm kê kho']);

        Permission::create(['id' => 488, 'name' => 'Xem phiếu xuất hàng điều chỉnh kiểm kê - theo tổng công ty', 'display_name' => 'Xem phiếu xuất hàng điều chỉnh kiểm kê - theo tổng công ty', 'group' => 'Kiểm kê kho']);
        Permission::create(['id' => 489, 'name' => 'Xem phiếu xuất hàng điều chỉnh kiểm kê - theo công ty', 'display_name' => 'Xem phiếu xuất hàng điều chỉnh kiểm kê - theo công ty', 'group' => 'Kiểm kê kho']);


        Permission::create(['id' => 492, 'name' => 'Xem báo cáo hàng gửi theo tổng công ty', 'display_name' => 'Xem báo cáo hàng gửi theo tổng công ty', 'group' => 'Báo cáo kho']);
        Permission::create(['id' => 493, 'name' => 'Xem báo cáo hàng gửi theo công ty', 'display_name' => 'Xem báo cáo hàng gửi theo công ty', 'group' => 'Báo cáo kho']);
        Permission::create(['id' => 494, 'name' => 'Xem báo cáo hàng gửi theo phòng ban', 'display_name' => 'Xem báo cáo hàng gửi theo phòng ban', 'group' => 'Báo cáo kho']);

        Permission::create(['id' => 496, 'name' => 'Hạch toán vận chuyển', 'display_name' => 'Hạch toán vận chuyển', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 497, 'name' => 'Xem tất cả phiếu hạch toán vận chuyển theo công ty', 'display_name' => 'Xem tất cả phiếu hạch toán vận chuyển theo công ty', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 498, 'name' => 'Xem tất cả phiếu hạch toán vận chuyển theo tổng công ty', 'display_name' => 'Xem tất cả phiếu hạch toán vận chuyển theo tổng công ty', 'group' => 'Vận chuyển - bốc xếp']);

        Permission::create(['id' => 499, 'name' => 'Xem báo cáo vận chuyển theo công ty', 'display_name' => 'Xem báo cáo vận chuyển theo công ty', 'group' => 'Vận chuyển - bốc xếp']);

        Permission::create(['id' => 500, 'name' => 'Xem báo cáo vận chuyển theo công ty theo tổng công ty', 'display_name' => 'Xem báo cáo vận chuyển theo công ty theo tổng công ty', 'group' => 'Vận chuyển - bốc xếp']);



        Permission::create(['id' => 501, 'name' => 'Quản lý bốc xếp', 'display_name' => 'Quản lý bốc xếp', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 502, 'name' => 'Xem báo cáo bốc xếp theo tổng công ty', 'display_name' => 'Xem báo cáo bốc xếp theo tổng công ty', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 503, 'name' => 'Xem báo cáo bốc xếp theo công ty', 'display_name' => 'Xem báo cáo bốc xếp theo công ty', 'group' => 'Vận chuyển - bốc xếp']);

        Permission::create(['id' => 504, 'name' => 'Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo công ty', 'display_name' => 'Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh - Theo công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 505, 'name' => 'Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo phòng ban', 'display_name' => 'Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh - Theo phòng ban', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 506, 'name' => 'Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh theo tổng công ty', 'display_name' => ' Xem báo cáo chi phí vận chuyển theo nhân viên kinh doanh - Theo tổng công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);

        Permission::create(['id' => 507, 'name' => 'Xuất excel báo cáo theo tồn kho công ty', 'display_name' => 'Xuất excel báo cáo', 'group' => 'Báo cáo kho']);
        Permission::create(['id' => 508, 'name' => 'In báo cáo theo tồn kho công ty', 'display_name' => 'In báo cáo', 'group' => 'Báo cáo kho']);

        Permission::create(['id' => 509, 'name' => 'Xem PL bổ sung hợp đồng dịch vụ SC - BH theo tổng công ty', 'display_name' => 'Xem PL bổ sung hợp đồng dịch vụ SC - BH theo tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 510, 'name' => 'Xem PL bổ sung hợp đồng dịch vụ SC - BH theo công ty', 'display_name' => 'Xem PL bổ sung hợp đồng dịch vụ SC - BH theo công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 511, 'name' => 'Xem PL bổ sung hợp đồng dịch vụ SC - BH theo phòng ban', 'display_name' => 'Xem PL bổ sung hợp đồng dịch vụ SC - BH theo phòng ban', 'group' => 'Chăm sóc khách hàng']);

        Permission::create(['id' => 512, 'name' => 'Xem PL giảm hợp đồng dịch vụ SC - BH theo tổng công ty', 'display_name' => 'Xem PL giảm hợp đồng dịch vụ SC - BH theo tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 513, 'name' => 'Xem PL giảm hợp đồng dịch vụ SC - BH theo công ty', 'display_name' => 'Xem PL giảm hợp đồng dịch vụ SC - BH theo công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 514, 'name' => 'Xem PL giảm hợp đồng dịch vụ SC - BH theo phòng ban', 'display_name' => 'Xem PL giảm hợp đồng dịch vụ SC - BH theo phòng ban', 'group' => 'Chăm sóc khách hàng']);


        Permission::create(['id' => 515, 'name' => 'Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo tổng công ty', 'display_name' => 'Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo tổng công ty', 'group' => 'Báo cáo doanh thu']);
        Permission::create(['id' => 516, 'name' => 'Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo công ty', 'display_name' => 'Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo công ty', 'group' => 'Báo cáo doanh thu']);
        Permission::create(['id' => 517, 'name' => 'Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo phòng ban', 'display_name' => 'Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo phòng ban', 'group' => 'Báo cáo doanh thu']);
        Permission::create(['id' => 518, 'name' => 'Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo bộ phận', 'display_name' => 'Xem báo cáo chi tiết doanh số tiêu chuẩn theo 1 hợp đồng - theo bộ phận', 'group' => 'Báo cáo doanh thu']);

        Permission::create(['id' => 519, 'name' => 'Duyệt biên bản xử lý hàng thừa, thiếu sau kiểm kê', 'display_name' => 'Duyệt biên bản xử lý hàng thừa, thiếu sau kiểm kê', 'group' => 'Kiểm kê kho']);
        Permission::create(['id' => 520, 'name' => 'Xem biên bản xử lý hàng thừa, thiếu sau kiểm kê - theo tổng công ty', 'display_name' => 'Xem biên bản xử lý hàng thừa, thiếu sau kiểm kê - theo tổng công ty', 'group' => 'Kiểm kê kho']);
        Permission::create(['id' => 521, 'name' => 'Xem biên bản xử lý hàng thừa, thiếu sau kiểm kê - theo công ty', 'display_name' => 'Xem biên bản xử lý hàng thừa, thiếu sau kiểm kê - theo công ty', 'group' => 'Kiểm kê kho']);

        Permission::create(['id' => 522, 'name' => 'Xem báo cáo hàng thừa thiếu sau tổng kiểm kê hàng hóa - theo tổng công ty', 'display_name' => 'Xem báo cáo hàng thừa thiếu sau tổng kiểm kê hàng hóa - theo tổng công ty', 'group' => 'Báo cáo kho']);
        Permission::create(['id' => 523, 'name' => 'Xem báo cáo hàng thừa thiếu sau tổng kiểm kê hàng hóa - theo công ty', 'display_name' => 'Xem báo cáo hàng thừa thiếu sau tổng kiểm kê hàng hóa - theo công ty', 'group' => 'Báo cáo kho']);
        Permission::create(['id' => 524, 'name' => 'Xem báo cáo hàng thừa thiếu sau tổng kiểm kê hàng hóa - theo phòng ban', 'display_name' => 'Xem báo cáo hàng thừa thiếu sau tổng kiểm kê hàng hóa - theo phòng ban', 'group' => 'Báo cáo kho']);

        Permission::create(['id' => 530, 'name' => 'Xem báo cáo thưởng theo hợp đồng theo tổng công ty', 'display_name' => 'Xem báo cáo thưởng theo hợp đồng - Theo tổng công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 531, 'name' => 'Xem báo cáo thưởng theo hợp đồng theo công ty', 'display_name' => 'Xem báo cáo thưởng theo hợp đồng - Theo công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 532, 'name' => 'Xem báo cáo thưởng theo hợp đồng theo phòng ban', 'display_name' => 'Xem báo cáo thưởng theo hợp đồng - Theo phòng ban', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 533, 'name' => 'Xem báo cáo thưởng theo hợp đồng theo bộ phận', 'display_name' => 'Xem báo cáo thưởng theo hợp đồng - Theo bộ phận', 'group' => 'Tổng hợp báo cáo bán hàng']);

        Permission::create(['id' => 534, 'name' => 'Xem báo cáo thưởng năng suất tháng của tổng công ty', 'display_name' => 'Xem báo cáo thưởng năng suất tháng của tổng công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 535, 'name' => 'Xem báo cáo thưởng năng suất tháng của công ty', 'display_name' => 'Xem báo cáo thưởng năng suất tháng của công ty', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 536, 'name' => 'Xem báo cáo thưởng năng suất tháng của phòng ban', 'display_name' => 'Xem báo cáo thưởng năng suất tháng của phòng ban', 'group' => 'Tổng hợp báo cáo bán hàng']);
        Permission::create(['id' => 537, 'name' => 'Xem báo cáo thưởng năng suất tháng của bộ phận', 'display_name' => 'Xem báo cáo thưởng năng suất tháng của bộ phận', 'group' => 'Tổng hợp báo cáo bán hàng']);

        Permission::create(['id' => 538, 'name' => 'Xem phiếu xử lý yêu cầu đi kiểm tra sửa chữa - bảo hành theo tổng công ty', 'display_name' => 'Xem phiếu xử lý yêu cầu đi kiểm tra sửa chữa - bảo hành theo tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 539, 'name' => 'Xem phiếu xử lý yêu cầu đi kiểm tra sửa chữa - bảo hành theo công ty', 'display_name' => 'Xem phiếu xử lý yêu cầu đi kiểm tra sửa chữa - bảo hành theo công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 540, 'name' => 'Xem phiếu xử lý yêu cầu đi kiểm tra sửa chữa - bảo hành theo phòng ban', 'display_name' => 'Xem phiếu xử lý yêu cầu đi kiểm tra sửa chữa - bảo hành theo phòng ban', 'group' => 'Chăm sóc khách hàng']);

        Permission::create(['id' => 541, 'name' => 'Điều chuyển vị trí', 'display_name' => 'Điều chuyển vị trí', 'group' => 'Điều chuyển vị trí']);
        Permission::create(['id' => 542, 'name' => 'Xem điều chuyển vị trí theo kho', 'display_name' => 'Xem điều chuyển vị trí theo kho', 'group' => 'Điều chuyển vị trí']);
        Permission::create(['id' => 543, 'name' => 'Xem điều chuyển vị trí theo công ty', 'display_name' => 'Xem điều chuyển vị trí theo công ty', 'group' => 'Điều chuyển vị trí']);
        Permission::create(['id' => 544, 'name' => 'Xem điều chuyển vị trí theo tổng công ty', 'display_name' => 'Xem điều chuyển vị trí theo tổng công ty', 'group' => 'Điều chuyển vị trí']);

        Permission::create(['id' => 545, 'name' => 'Xem hợp đồng nguyên tắc mua hàng theo tổng công ty', 'display_name' => 'Xem hợp đồng nguyên tắc mua hàng theo tổng công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 546, 'name' => 'Xem hợp đồng nguyên tắc mua hàng theo công ty', 'display_name' => 'Xem hợp đồng nguyên tắc mua hàng theo công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 547, 'name' => 'Xem hợp đồng nguyên tắc mua hàng theo phòng ban', 'display_name' => 'Xem hợp đồng nguyên tắc mua hàng theo phòng ban', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 548, 'name' => 'Xem hợp đồng nguyên tắc mua hàng theo bộ phận', 'display_name' => 'Xem hợp đồng nguyên tắc mua hàng theo bộ phận', 'group' => 'Đặt hàng trong nước']);

        Permission::create(['id' => 549, 'name' => 'Xem báo cáo xử lý nợ xấu của tổng công ty', 'display_name' => 'Xem báo cáo xử lý nợ xấu của tổng công ty', 'group' => 'Báo cáo công nợ']);
        Permission::create(['id' => 550, 'name' => 'Xem báo cáo xử lý nợ xấu của công ty', 'display_name' => 'Xem báo cáo xử lý nợ xấu của công ty', 'group' => 'Báo cáo công nợ']);
        Permission::create(['id' => 551, 'name' => 'Xem báo cáo xử lý nợ xấu của phòng ban', 'display_name' => 'Xem báo cáo xử lý nợ xấu của phòng ban', 'group' => 'Báo cáo công nợ']);
        Permission::create(['id' => 552, 'name' => 'Xem báo cáo xử lý nợ xấu của bộ phận', 'display_name' => 'Xem báo cáo xử lý nợ xấu của bộ phận', 'group' => 'Báo cáo công nợ']);

        Permission::create(['id' => 553, 'name' => 'Xem báo cáo xử lý nợ quá hạn của tổng công ty', 'display_name' => 'Xem báo cáo xử lý nợ quá hạn của tổng công ty', 'group' => 'Báo cáo công nợ']);
        Permission::create(['id' => 554, 'name' => 'Xem báo cáo xử lý nợ quá hạn của công ty', 'display_name' => 'Xem báo cáo xử lý nợ quá hạn của công ty', 'group' => 'Báo cáo công nợ']);
        Permission::create(['id' => 555, 'name' => 'Xem báo cáo xử lý nợ quá hạn của phòng ban', 'display_name' => 'Xem báo cáo xử lý nợ quá hạn của phòng ban', 'group' => 'Báo cáo công nợ']);
        Permission::create(['id' => 556, 'name' => 'Xem báo cáo xử lý nợ quá hạn của bộ phận', 'display_name' => 'Xem báo cáo xử lý nợ quá hạn của bộ phận', 'group' => 'Báo cáo công nợ']);

        Permission::create(['id' => 557, 'name' => 'Hạch toán chuyến xe khác', 'display_name' => 'Hạch toán chuyến xe khác', 'group' => 'Vận chuyển - bốc xếp']);

        Permission::create(['id' => 558, 'name' => 'Xem báo cáo thị trường theo hàng hóa theo tổng công ty', 'display_name' => 'Xem theo tổng công ty', 'group' => 'Báo cáo thị trường theo hàng hóa']);
        Permission::create(['id' => 559, 'name' => 'Xem báo cáo thị trường theo hàng hóa theo công ty', 'display_name' => 'Xem theo công ty', 'group' => 'Báo cáo thị trường theo hàng hóa']);
        Permission::create(['id' => 560, 'name' => 'Xem báo cáo thị trường theo hàng hóa theo phòng ban', 'display_name' => 'Xem theo phòng ban', 'group' => 'Báo cáo thị trường theo hàng hóa']);
        Permission::create(['id' => 561, 'name' => 'Xem báo cáo thị trường theo hàng hóa theo bộ phận', 'display_name' => 'Xem theo bộ phận', 'group' => 'Báo cáo thị trường theo hàng hóa']);


        Permission::create(['id' => 562, 'name' => 'Xem cảnh báo thu nợ đến hạn theo tổng công ty', 'display_name' => 'Xem cảnh báo thu nợ đến hạn theo tổng công ty', 'group' => 'Báo cáo công nợ']);
        Permission::create(['id' => 563, 'name' => 'Xem cảnh báo thu nợ đến hạn theo công ty', 'display_name' => 'Xem cảnh báo thu nợ đến hạn theo công ty', 'group' => 'Báo cáo công nợ']);
        Permission::create(['id' => 564, 'name' => 'Xem cảnh báo thu nợ đến hạn theo phòng ban', 'display_name' => 'Xem cảnh báo thu nợ đến hạn theo phòng ban', 'group' => 'Báo cáo công nợ']);
        Permission::create(['id' => 565, 'name' => 'Xem cảnh báo thu nợ đến hạn theo bộ phận', 'display_name' => 'Xem cảnh báo thu nợ đến hạn theo bộ phận', 'group' => 'Báo cáo công nợ']);

        Permission::create(['id' => 566, 'name' => 'Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - tổng công ty', 'display_name' => 'Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - tổng công ty', 'group' => 'Báo cáo công nợ']);
        Permission::create(['id' => 567, 'name' => 'Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - công ty', 'display_name' => 'Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - công ty', 'group' => 'Báo cáo công nợ']);
        Permission::create(['id' => 568, 'name' => 'Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - phòng ban', 'display_name' => 'Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - phòng ban', 'group' => 'Báo cáo công nợ']);
        Permission::create(['id' => 569, 'name' => 'Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - bộ phận', 'display_name' => 'Xem báo cáo tổng hợp công nợ khách hàng theo nhân viên - bộ phận', 'group' => 'Báo cáo công nợ']);

        Permission::create(['id' => 577, 'name' => 'Xem phiếu yêu cầu lắp đặt bàn giao theo tổng công ty', 'display_name' => 'Xem phiếu yêu cầu lắp đặt bàn giao theo tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 578, 'name' => 'Xem phiếu yêu cầu lắp đặt bàn giao theo công ty', 'display_name' => 'Xem phiếu yêu cầu lắp đặt bàn giao theo công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 579, 'name' => 'Xem phiếu yêu cầu lắp đặt bàn giao theo phòng ban', 'display_name' => 'Xem phiếu yêu cầu lắp đặt bàn giao theo phòng ban', 'group' => 'Chăm sóc khách hàng']);

        Permission::create(['id' => 580, 'name' => 'Xem phiếu yêu cầu giao việc khác theo tổng công ty', 'display_name' => 'Xem phiếu yêu cầu giao việc khác theo tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 581, 'name' => 'Xem phiếu yêu cầu giao việc khác theo công ty', 'display_name' => 'Xem phiếu yêu cầu giao việc khác theo công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 582, 'name' => 'Xem phiếu yêu cầu giao việc khác theo phòng ban', 'display_name' => 'Xem phiếu yêu cầu giao việc khác theo phòng ban', 'group' => 'Chăm sóc khách hàng']);

        Permission::create(['id' => 583, 'name' => 'Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban tổng công ty', 'display_name' => 'Xem báo cáo theo tổng công ty', 'group' => 'Báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên, phòng ban']);
        Permission::create(['id' => 584, 'name' => 'Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban công ty', 'display_name' => 'Xem báo cáo theo công ty', 'group' => 'Báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên, phòng ban']);
        Permission::create(['id' => 585, 'name' => 'Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên phòng ban', 'display_name' => 'Xem báo cáo theo phòng ban', 'group' => 'Báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên, phòng ban']);
        Permission::create(['id' => 586, 'name' => 'Xem báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên bộ phận', 'display_name' => 'Xem báo cáo theo bộ phận', 'group' => 'Báo cáo thực hiện kế hoạch phát triển thị trường theo nhân viên, phòng ban']);

        Permission::create(['id' => 587, 'name' => 'Xem báo cáo bán hàng theo hàng hóa - tổng công ty', 'display_name' => 'Xem báo cáo bán hàng theo hàng hóa - tổng công ty', 'group' => 'Báo cáo tổng hợp và so sánh số liệu bán hàng']);
        Permission::create(['id' => 588, 'name' => 'Xem báo cáo bán hàng theo hàng hóa - công ty', 'display_name' => 'Xem báo cáo bán hàng theo hàng hóa - công ty', 'group' => 'Báo cáo tổng hợp và so sánh số liệu bán hàng']);
        Permission::create(['id' => 589, 'name' => 'Xem báo cáo bán hàng theo hàng hóa - phòng ban', 'display_name' => 'Xem báo cáo bán hàng theo hàng hóa - phòng ban', 'group' => 'Báo cáo tổng hợp và so sánh số liệu bán hàng']);
        Permission::create(['id' => 590, 'name' => 'Xem báo cáo bán hàng theo hàng hóa - bộ phận', 'display_name' => 'Xem báo cáo bán hàng theo hàng hóa - bộ phận', 'group' => 'Báo cáo tổng hợp và so sánh số liệu bán hàng']);



        Permission::create(['id' => 593, 'name' => 'Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo tổng công ty', 'display_name' => 'Xem báo cáo theo tổng công ty', 'group' => 'Báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng']);
        Permission::create(['id' => 594, 'name' => 'Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo công ty', 'display_name' => 'Xem báo cáo theo công ty', 'group' => 'Báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng']);
        Permission::create(['id' => 595, 'name' => 'Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo nhân viên phòng ban', 'display_name' => 'Xem báo cáo theo phòng ban', 'group' => 'Báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng']);
        Permission::create(['id' => 596, 'name' => 'Xem báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng theo nhân viên bộ phận', 'display_name' => 'Xem báo cáo theo bộ phận', 'group' => 'Báo cáo làm dịch vụ bảo hành - sửa chữa - bảo dưỡng']);

        Permission::create(['id' => 597, 'name' => 'Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo tổng công ty', 'display_name' => 'Xem báo cáo theo tổng công ty', 'group' => 'Báo cáo số lượt sửa chữa - bảo dưỡng theo khách hàng']);
        Permission::create(['id' => 598, 'name' => 'Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo công ty', 'display_name' => 'Xem báo cáo theo công ty', 'group' => 'Báo cáo số lượt sửa chữa - bảo dưỡng theo khách hàng']);
        Permission::create(['id' => 599, 'name' => 'Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo nhân viên phòng ban', 'display_name' => 'Xem báo cáo theo phòng ban', 'group' => 'Báo cáo số lượt sửa chữa - bảo dưỡng theo khách hàng']);
        Permission::create(['id' => 600, 'name' => 'Xem báo cáo số lượt sửa chữa - bảo dưỡng cho 1 khách hàng theo nhân viên bộ phận', 'display_name' => 'Xem báo cáo theo bộ phận', 'group' => 'Báo cáo số lượt sửa chữa - bảo dưỡng theo khách hàng']);

        Permission::create(['id' => 601, 'name' => 'Xem báo cáo doanh số tiêu chuẩn theo nhân viên - tổng công ty', 'display_name' => 'Xem báo cáo doanh số tiêu chuẩn theo nhân viên - tổng công ty', 'group' => 'Báo cáo doanh thu']);
        Permission::create(['id' => 602, 'name' => 'Xem báo cáo doanh số tiêu chuẩn theo nhân viên - công tyy', 'display_name' => 'Xem báo cáo doanh số tiêu chuẩn theo nhân viên - công ty', 'group' => 'Báo cáo doanh thu']);
        Permission::create(['id' => 603, 'name' => 'Xem báo cáo doanh số tiêu chuẩn theo nhân viên - phòng ban', 'display_name' => 'Xem báo cáo doanh số tiêu chuẩn theo nhân viên - phòng ban', 'group' => 'Báo cáo doanh thu']);
        Permission::create(['id' => 604, 'name' => 'Xem báo cáo doanh số tiêu chuẩn theo nhân viên - bộ phận', 'display_name' => 'Xem báo cáo doanh số tiêu chuẩn theo nhân viên - bộ phận', 'group' => 'Báo cáo doanh thu']);

        Permission::create(['id' => 605, 'name' => 'Xem báo cáo theo dõi thực hiện hợp đồng - tổng công ty', 'display_name' => 'Xem báo cáo theo dõi thực hiện hợp đồng - tổng công ty', 'group' => 'Báo cáo doanh thu']);
        Permission::create(['id' => 606, 'name' => 'Xem báo cáo theo dõi thực hiện hợp đồng - công ty', 'display_name' => 'Xem báo cáo theo dõi thực hiện hợp đồng - công ty', 'group' => 'Báo cáo doanh thu']);
        Permission::create(['id' => 607, 'name' => 'Xem báo cáo theo dõi thực hiện hợp đồng - phòng ban', 'display_name' => 'Xem báo cáo theo dõi thực hiện hợp đồng - phòng ban', 'group' => 'Báo cáo doanh thu']);
        Permission::create(['id' => 608, 'name' => 'Xem báo cáo theo dõi thực hiện hợp đồng - bộ phận', 'display_name' => 'Xem báo cáo theo dõi thực hiện hợp đồng - bộ phận', 'group' => 'Báo cáo doanh thu']);


        Permission::create(['id' => 610, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban tổng công ty', 'display_name' => 'Xem báo cáo theo tổng công ty', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng theo nhân viên, phòng ban']);
        Permission::create(['id' => 611, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban công ty', 'display_name' => 'Xem báo cáo theo công ty', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng theo nhân viên, phòng ban']);
        Permission::create(['id' => 612, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên phòng ban', 'display_name' => 'Xem báo cáo theo phòng ban', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng theo nhân viên, phòng ban']);
        Permission::create(['id' => 613, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng theo nhân viên bộ phận', 'display_name' => 'Xem báo cáo theo bộ phận', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng theo nhân viên, phòng ban']);

        Permission::create(['id' => 614, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên phòng ban tổng công ty', 'display_name' => 'Xem báo cáo theo tổng công ty', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên, phòng ban']);
        Permission::create(['id' => 615, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên phòng ban công ty', 'display_name' => 'Xem báo cáo theo công ty', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên, phòng ban']);
        Permission::create(['id' => 616, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên phòng ban', 'display_name' => 'Xem báo cáo theo phòng ban', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên, phòng ban']);
        Permission::create(['id' => 617, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên bộ phận', 'display_name' => 'Xem báo cáo theo bộ phận', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên, phòng ban']);

        Permission::create(['id' => 618, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban tổng công ty', 'display_name' => 'Xem báo cáo theo tổng công ty', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban']);
        Permission::create(['id' => 619, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết phòng ban công ty', 'display_name' => 'Xem báo cáo theo công ty', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban']);
        Permission::create(['id' => 620, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban', 'display_name' => 'Xem báo cáo theo phòng ban', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban']);
        Permission::create(['id' => 621, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo bộ phận', 'display_name' => 'Xem báo cáo theo bộ phận', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng theo nhóm khách hàng chi tiết theo phòng ban']);

        Permission::create(['id' => 622, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng tổng công ty', 'display_name' => 'Xem báo cáo theo tổng công ty', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng']);
        Permission::create(['id' => 623, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng công ty', 'display_name' => 'Xem báo cáo theo công ty', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng']);
        Permission::create(['id' => 624, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng phòng ban', 'display_name' => 'Xem báo cáo theo phòng ban', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng']);
        Permission::create(['id' => 625, 'name' => 'Xem báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng bộ phận', 'display_name' => 'Xem báo cáo theo bộ phận', 'group' => 'Báo cáo thực hiện kế hoạch bán hàng của phòng ban theo khách hàng']);

        Permission::create(['id' => 627, 'name' => 'Trưởng phòng duyệt kế hoạch bán hàng nhân viên', 'display_name' => 'Trưởng phòng duyệt kế hoạch bán hàng nhân viên', 'group' => 'Kế hoạch bán hàng']);
        Permission::create(['id' => 628, 'name' => 'Lập kế hoạch bán hàng phòng', 'display_name' => 'Lập kế hoạch bán hàng phòng', 'group' => 'Kế hoạch bán hàng']);
        Permission::create(['id' => 629, 'name' => 'Duyệt kế hoạch bán hàng phòng', 'display_name' => 'Duyệt kế hoạch bán hàng phòng', 'group' => 'Kế hoạch bán hàng']);
        Permission::create(['id' => 630, 'name' => 'Lập kế hoạch bán hàng công ty', 'display_name' => 'Lập kế hoạch bán hàng công ty', 'group' => 'Kế hoạch bán hàng']);
        Permission::create(['id' => 631, 'name' => 'Duyệt kế hoạch bán hàng công ty', 'display_name' => 'Duyệt kế hoạch bán hàng công ty', 'group' => 'Kế hoạch bán hàng']);
        Permission::create(['id' => 632, 'name' => 'Xem danh sách kế hoạch bán hàng theo tổng công ty', 'display_name' => 'Xem danh sách lập kế hoạch theo tổng công ty', 'group' => 'Kế hoạch bán hàng']);
        Permission::create(['id' => 633, 'name' => 'Xem danh sách kế hoạch bán hàng theo công ty', 'display_name' => 'Xem danh sách lập kế hoạch theo theo công ty', 'group' => 'Kế hoạch bán hàng']);
        Permission::create(['id' => 634, 'name' => 'Xem danh sách kế hoạch bán hàng theo phòng ban', 'display_name' => 'Xem danh sách lập kế hoạch theo phòng ban', 'group' => 'Kế hoạch bán hàng']);

        Permission::create(['id' => 570, 'name' => 'Trưởng phòng duyệt kế hoạch thị trường nhân viên', 'display_name' => 'Trưởng phòng duyệt yêu cầu lập kế hoạch thị trường của năm', 'group' => 'Kế hoạch phát triển thị trường']);
        Permission::create(['id' => 571, 'name' => 'Lập kế hoạch phát triển thị trường phòng', 'display_name' => 'Lập kế hoạch phát triển thị trường phòng', 'group' => 'Kế hoạch phát triển thị trường']);
        Permission::create(['id' => 575, 'name' => 'Duyệt kế hoạch phát triển thị trường phòng', 'display_name' => 'Duyệt kế hoạch phát triển thị trường phòng', 'group' => 'Kế hoạch phát triển thị trường']);
        Permission::create(['id' => 576, 'name' => 'Lập kế hoạch phát triển thị trường công ty', 'display_name' => 'Lập kế hoạch phát triển thị trường công ty', 'group' => 'Kế hoạch phát triển thị trường']);
        Permission::create(['id' => 635, 'name' => 'Duyệt kế hoạch phát triển thị trường công ty', 'display_name' => 'Duyệt kế hoạch phát triển thị trường công ty', 'group' => 'Kế hoạch phát triển thị trường']);
        Permission::create(['id' => 572, 'name' => 'Xem danh sách lập kế hoạch thị trường theo tổng công ty', 'display_name' => 'Xem danh sách lập kế hoạch thị trường theo tổng công ty', 'group' => 'Kế hoạch phát triển thị trường']);
        Permission::create(['id' => 573, 'name' => 'Xem danh sách lập kế hoạch thị trường theo công ty', 'display_name' => 'Xem danh sách lập kế hoạch thị trường theo công ty', 'group' => 'Kế hoạch phát triển thị trường']);
        Permission::create(['id' => 574, 'name' => 'Xem danh sách lập kế hoạch thị trường theo phòng ban', 'display_name' => 'Xem danh sách lập kế hoạch theo thị trường phòng ban', 'group' => 'Kế hoạch phát triển thị trường']);

        Permission::create(['id' => 626, 'name' => 'Quản lý danh sách loại hình XNK', 'display_name' => 'Quản lý danh sách loại hình XNK', 'group' => 'Đặt hàng']);
        Permission::create(['id' => 636, 'name' => 'Quản lý đơn vị thu ngân sách', 'display_name' => 'Quản lý đơn vị thu ngân sách', 'group' => 'Đặt hàng']);
        Permission::create(['id' => 637, 'name' => 'Quản lý danh mục thu nộp ngân sách', 'display_name' => 'Quản lý danh mục thu nộp ngân sách', 'group' => 'Đặt hàng']);

        Permission::create(['id' => 638, 'name' => 'Ban kiểm soát duyệt giữ hàng', 'display_name' => 'Ban kiểm soát duyệt giữ hàng', 'group' => 'Quản lý hàng hóa']);
        Permission::create(['id' => 639, 'name' => 'Quản lý quy cách vận chuyển', 'display_name' => 'Quản lý quy cách vận chuyển', 'group' => 'Đặt hàng']);

        Permission::create(['id' => 640, 'name' => 'Xem tất cả invoice của tổng công ty', 'display_name' => 'Xem tất cả invoice của tổng công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 641, 'name' => 'Xem tất cả invoice của công ty', 'display_name' => 'Xem tất cả invoice của công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 642, 'name' => 'Xem tất cả invoice của phòng ban', 'display_name' => 'Xem tất cả invoice của phòng ban', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 643, 'name' => 'Xem tất cả invoice của bộ phận', 'display_name' => 'Xem tất cả invoice của bộ phận', 'group' => 'Đặt hàng nước ngoài mới']);

        Permission::create(['id' => 644, 'name' => 'Lập yêu cầu và tổng hợp vận chuyển quốc tế', 'display_name' => 'Lập yêu cầu và tổng hợp vận chuyển quốc tế', 'group' => 'Vận chuyển quốc tế']);
        Permission::create(['id' => 645, 'name' => 'Xem theo tổng công ty', 'display_name' => 'Xem theo tổng công ty', 'group' => 'Vận chuyển quốc tế']);
        Permission::create(['id' => 646, 'name' => 'Xem theo công ty', 'display_name' => 'Xem theo công ty', 'group' => 'Vận chuyển quốc tế']);

        Permission::create(['id' => 647, 'name' => 'Trưởng phòng duyệt giá vận chuyển quốc tế', 'display_name' => 'Trưởng phòng duyệt giá vận chuyển quốc tế', 'group' => 'Vận chuyển quốc tế']);
        Permission::create(['id' => 648, 'name' => 'Ban kiểm soát duyệt giá vận chuyển quốc tế', 'display_name' => 'Ban kiểm soát duyệt giá vận chuyển quốc tế', 'group' => 'Vận chuyển quốc tế']);
        Permission::create(['id' => 649, 'name' => 'Lập đơn hàng vận chuyển quốc tế', 'display_name' => 'Lập đơn hàng vận chuyển quốc tế', 'group' => 'Vận chuyển quốc tế']);

        Permission::create(['id' => 650, 'name' => 'Xem phiếu yêu cầu hãng bảo hành - theo tổng công ty', 'display_name' => 'Xem phiếu yêu cầu hãng bảo hành - theo tổng công ty', 'group' => 'Yêu cầu hãng bảo hành']);
        Permission::create(['id' => 651, 'name' => 'Xem phiếu yêu cầu hãng bảo hành - theo công ty', 'display_name' => 'Xem phiếu yêu cầu hãng bảo hành - theo công ty', 'group' => 'Yêu cầu hãng bảo hành']);
        Permission::create(['id' => 652, 'name' => 'Xem phiếu yêu cầu hãng bảo hành - theo phòng ban', 'display_name' => 'Xem phiếu yêu cầu hãng bảo hành - theo phòng ban', 'group' => 'Yêu cầu hãng bảo hành']);
        Permission::create(['id' => 653, 'name' => 'Xem phiếu yêu cầu hãng bảo hành - theo bộ phận', 'display_name' => 'Xem phiếu yêu cầu hãng bảo hành - theo bộ phận', 'group' => 'Yêu cầu hãng bảo hành']);

        Permission::create(['id' => 654, 'name' => 'Xem thư yêu cầu hãng bảo hành - theo tổng công ty', 'display_name' => 'Xem thư yêu cầu hãng bảo hành - theo tổng công ty', 'group' => 'Yêu cầu hãng bảo hành']);
        Permission::create(['id' => 655, 'name' => 'Xem thư yêu cầu hãng bảo hành - theo công ty', 'display_name' => 'Xem thư yêu cầu hãng bảo hành - theo công ty', 'group' => 'Yêu cầu hãng bảo hành']);
        Permission::create(['id' => 656, 'name' => 'Xem thư yêu cầu hãng bảo hành - theo phòng ban', 'display_name' => 'Xem thư yêu cầu hãng bảo hành - theo phòng ban', 'group' => 'Yêu cầu hãng bảo hành']);
        Permission::create(['id' => 657, 'name' => 'Xem thư yêu cầu hãng bảo hành - theo bộ phận', 'display_name' => 'Xem thư yêu cầu hãng bảo hành - theo bộ phận', 'group' => 'Yêu cầu hãng bảo hành']);

        Permission::create(['id' => 658, 'name' => 'Lập phiếu xác nhận bảo hành', 'display_name' => 'Lập phiếu xác nhận bảo hành', 'group' => 'Lập phiếu xác nhận bảo hành']);
        Permission::create(['id' => 659, 'name' => 'Duyệt phiếu xác nhận bảo hành', 'display_name' => 'Duyệt phiếu xác nhận bảo hành', 'group' => 'Duyệt phiếu xác nhận bảo hành']);

        Permission::create(['id' => 660, 'name' => 'Xem phiếu xác nhận bảo hành - theo tổng công ty', 'display_name' => 'Xem phiếu xác nhận bảo hành - theo tổng công ty', 'group' => 'Yêu cầu hãng bảo hành']);
        Permission::create(['id' => 661, 'name' => 'Xem phiếu xác nhận bảo hành - theo công ty', 'display_name' => 'Xem phiếu xác nhận bảo hành - theo công ty', 'group' => 'Yêu cầu hãng bảo hành']);
        Permission::create(['id' => 662, 'name' => 'Xem phiếu xác nhận bảo hành - theo phòng ban', 'display_name' => 'Xem phiếu xác nhận bảo hành - theo phòng ban', 'group' => 'Yêu cầu hãng bảo hành']);
        Permission::create(['id' => 663, 'name' => 'Xem phiếu xác nhận bảo hành - theo bộ phận', 'display_name' => 'Xem phiếu xác nhận bảo hành - theo bộ phận', 'group' => 'Yêu cầu hãng bảo hành']);

        Permission::create(['id' => 664, 'name' => 'Lập tờ khai hải quan', 'display_name' => 'Lập tờ khai hải quan', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 665, 'name' => 'Duyệt tờ khai hải quan', 'display_name' => 'Duyệt tờ khai hải quan', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 666, 'name' => 'Xem tờ khai khải quan - theo tổng công ty', 'display_name' => 'Xem tờ khai khải quan - theo tổng công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 667, 'name' => 'Xem tờ khai khải quan - theo công ty', 'display_name' => 'Xem tờ khai khải quan - theo công ty', 'group' => 'Đặt hàng nước ngoài mới']);

        Permission::create(['id' => 668, 'name' => 'Xem phiếu yêu cầu hạch toán bổ sung - tổng công ty', 'display_name' => 'Xem phiếu yêu cầu hạch toán bổ sung - tổng công ty', 'group' => 'Yêu cầu hạch toán bổ sung']);
        Permission::create(['id' => 669, 'name' => 'Xem phiếu yêu cầu hạch toán bổ sung - công ty', 'display_name' => 'Xem phiếu yêu cầu hạch toán bổ sung - công ty', 'group' => 'Yêu cầu hạch toán bổ sung']);
        Permission::create(['id' => 670, 'name' => 'Xem phiếu yêu cầu hạch toán bổ sung - phòng ban', 'display_name' => 'Xem phiếu yêu cầu hạch toán bổ sung - phòng ban', 'group' => 'Yêu cầu hạch toán bổ sung']);
        Permission::create(['id' => 671, 'name' => 'Xem phiếu yêu cầu hạch toán bổ sung - bộ phận', 'display_name' => 'Xem phiếu yêu cầu hạch toán bổ sung - bộ phận', 'group' => 'Yêu cầu hạch toán bổ sung']);
        Permission::create(['id' => 672, 'name' => 'Xem cảnh báo hàng cần giao - tổng công ty', 'display_name' => 'Xem cảnh báo hàng cần giao - tổng công ty', 'group' => 'Báo cáo mua hàng']);
        Permission::create(['id' => 673, 'name' => 'Xem cảnh báo hàng cần giao - công ty', 'display_name' => 'Xem cảnh báo hàng cần giao - công ty', 'group' => 'Báo cáo mua hàng']);
        Permission::create(['id' => 674, 'name' => 'Xem báo cáo doanh số nhập mua hàng - tổng công ty', 'display_name' => 'Xem báo cáo doanh số nhập mua hàng - tổng công ty', 'group' => 'Báo cáo mua hàng']);
        Permission::create(['id' => 675, 'name' => 'Xem báo cáo doanh số nhập mua hàng - công ty', 'display_name' => 'Xem báo cáo doanh số nhập mua hàng - công ty', 'group' => 'Báo cáo mua hàng']);

        Permission::create(['id' => 676, 'name' => 'Tạo chỉ tiêu kinh doanh theo phòng ban', 'display_name' => 'Tạo chỉ tiêu kinh doanh theo phòng ban', 'group' => 'Giao chỉ tiêu kinh doanh']);
        Permission::create(['id' => 677, 'name' => 'Duyệt chỉ tiêu kinh doanh theo phòng ban', 'display_name' => 'Duyệt chỉ tiêu kinh doanh theo phòng ban', 'group' => 'Giao chỉ tiêu kinh doanh']);
        Permission::create(['id' => 678, 'name' => 'Tạo chỉ tiêu kinh doanh theo nhân viên', 'display_name' => 'Tạo chỉ tiêu kinh doanh theo nhân viên', 'group' => 'Giao chỉ tiêu kinh doanh']);
        Permission::create(['id' => 679, 'name' => 'Xem chỉ tiêu - theo tổng công ty', 'display_name' => 'Xem chỉ tiêu - theo tổng công ty', 'group' => 'Giao chỉ tiêu kinh doanh']);
        Permission::create(['id' => 680, 'name' => 'Xem chỉ tiêu - theo công ty', 'display_name' => 'Xem chỉ tiêu - theo công ty', 'group' => 'Giao chỉ tiêu kinh doanh']);
        Permission::create(['id' => 681, 'name' => 'Duyệt chỉ tiêu kinh doanh theo nhân viên', 'display_name' => 'Duyệt chỉ tiêu kinh doanh theo nhân viên', 'group' => 'Giao chỉ tiêu kinh doanh']);

        Permission::create(['id' => 682, 'name' => 'Xem phiếu điều chuyển hàng theo - tổng công ty', 'display_name' => 'Xem phiếu điều chuyển hàng theo - tổng công ty', 'group' => 'Quản lý hàng hóa']);
        Permission::create(['id' => 683, 'name' => 'Xem phiếu điều chuyển hàng theo - công ty', 'display_name' => 'Xem phiếu điều chuyển hàng theo - công ty', 'group' => 'Quản lý hàng hóa']);


        Permission::create(['id' => 684, 'name' => 'Xem báo cáo khách hàng theo thời gian chăm sóc theo tổng công ty', 'display_name' => 'Xem báo cáo khách hàng theo thời gian chăm sóc theo tổng công ty', 'group' => 'Báo cáo chăm sóc khách hàng']);
        Permission::create(['id' => 685, 'name' => 'Xem báo cáo khách hàng theo thời gian chăm sóc theo công ty', 'display_name' => 'Xem báo cáo khách hàng theo thời gian chăm sóc theo công ty', 'group' => 'Báo cáo chăm sóc khách hàng']);
        Permission::create(['id' => 686, 'name' => 'Xem báo cáo khách hàng theo thời gian chăm sóc theo phòng ban', 'display_name' => 'Xem báo cáo khách hàng theo thời gian chăm sóc theo phòng ban', 'group' => 'Báo cáo chăm sóc khách hàng']);
        Permission::create(['id' => 687, 'name' => 'Xem báo cáo khách hàng theo thời gian chăm sóc theo bộ phận', 'display_name' => 'Xem báo cáo khách hàng theo thời gian chăm sóc theo bộ phận', 'group' => 'Báo cáo chăm sóc khách hàng']);

        Permission::create(['id' => 688, 'name' => 'Xem báo cáo biến động giá nhập mua - tổng công ty', 'display_name' => 'Xem báo cáo biến động giá nhập mua - tổng công ty', 'group' => 'Báo cáo mua hàng']);
        Permission::create(['id' => 689, 'name' => 'Xem báo cáo biến động giá nhập mua - công ty', 'display_name' => 'Xem báo cáo biến động giá nhập mua - công ty', 'group' => 'Báo cáo mua hàng']);

        Permission::create(['id' => 690, 'name' => 'Xem báo cáo doanh số đặt hàng nhà cung cấp - tổng công ty', 'display_name' => 'Xem báo cáo doanh số đặt hàng nhà cung cấp - tổng công ty', 'group' => 'Báo cáo mua hàng']);
        Permission::create(['id' => 691, 'name' => 'Xem báo cáo doanh số đặt hàng nhà cung cấp - công ty', 'display_name' => 'Xem báo cáo doanh số đặt hàng nhà cung cấp - công ty', 'group' => 'Báo cáo mua hàng']);

        Permission::create(['id' => 692, 'name' => 'Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo tổng công ty', 'display_name' => 'Xem theo tổng công ty', 'group' => 'Báo cáo giao chỉ tiêu kinh doanh theo phòng ban']);
        Permission::create(['id' => 693, 'name' => 'Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo công ty', 'display_name' => 'Xem theo công ty', 'group' => 'Báo cáo giao chỉ tiêu kinh doanh theo phòng ban']);
        Permission::create(['id' => 694, 'name' => 'Báo cáo giao chỉ tiêu kinh doanh theo phòng ban xem theo phòng ban', 'display_name' => 'Xem theo phòng ban', 'group' => 'Báo cáo giao chỉ tiêu kinh doanh theo phòng ban']);
        Permission::create(['id' => 695, 'name' => 'Xem báo cáo chi phí nhập hàng theo hợp đồng - tổng công ty', 'display_name' => 'Xem báo cáo chi phí nhập hàng theo hợp đồng - tổng công ty', 'group' => 'Báo cáo mua hàng']);
        Permission::create(['id' => 696, 'name' => 'Xem báo cáo chi phí nhập hàng theo hợp đồng - công ty', 'display_name' => 'Xem báo cáo chi phí nhập hàng theo hợp đồng - công ty', 'group' => 'Báo cáo mua hàng']);

        Permission::create(['id' => 697, 'name' => 'Xem báo cáo hàng hóa đã xác nhận bảo hành - tổng công ty', 'display_name' => 'Xem báo cáo hàng hóa đã xác nhận bảo hành - tổng công ty', 'group' => 'Báo cáo mua hàng']);
        Permission::create(['id' => 698, 'name' => 'Xem báo cáo hàng hóa đã xác nhận bảo hành - công ty', 'display_name' => 'Xem báo cáo hàng hóa đã xác nhận bảo hành - công ty', 'group' => 'Báo cáo mua hàng']);

        Permission::create(['id' => 699, 'name' => 'Xem xử lý thừa thiếu nhập kho theo tổng công ty', 'display_name' => 'Xem theo tổng công ty', 'group' => 'Xử lý thừa, thiếu nhập kho']);
        Permission::create(['id' => 700, 'name' => 'Xem xử lý thừa thiếu nhập kho theo công ty', 'display_name' => 'Xem theo công ty', 'group' => 'Xử lý thừa, thiếu nhập kho']);
        Permission::create(['id' => 701, 'name' => 'Tạo phiếu báo hàng thừa, thiếu nhập kho', 'display_name' => 'Tạo phiếu báo hàng thừa, thiếu nhập kho', 'group' => 'Xử lý thừa, thiếu nhập kho']);
        Permission::create(['id' => 702, 'name' => 'Duyệt phiếu báo hàng thừa, thiếu nhập kho', 'display_name' => 'Duyệt phiếu báo hàng thừa, thiếu nhập kho', 'group' => 'Xử lý thừa, thiếu nhập kho']);

        Permission::create(['id' => 703, 'name' => 'Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - tổng công ty', 'display_name' => 'Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - tổng công ty', 'group' => 'Báo cáo tồn hàng nhập xuất thẳng theo nhân viên']);
        Permission::create(['id' => 704, 'name' => 'Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - công ty', 'display_name' => 'Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - công ty', 'group' => 'Báo cáo tồn hàng nhập xuất thẳng theo nhân viên']);
        Permission::create(['id' => 705, 'name' => 'Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - phòng ban', 'display_name' => 'Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - phòng ban', 'group' => 'Báo cáo tồn hàng nhập xuất thẳng theo nhân viên']);
        Permission::create(['id' => 706, 'name' => 'Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - bộ phận', 'display_name' => 'Xem báo cáo tồn hàng nhập xuất thẳng theo nhân viên - bộ phận', 'group' => 'Báo cáo tồn hàng nhập xuất thẳng theo nhân viên']);


        Permission::create(['id' => 707, 'name' => 'Xem báo cáo khách hàng theo nhân viên kinh doanh theo tổng công ty', 'display_name' => 'Xem báo cáo khách hàng theo nhân viên kinh doanh theo tổng công ty', 'group' => 'Báo cáo chăm sóc khách hàng']);
        Permission::create(['id' => 708, 'name' => 'Xem báo cáo khách hàng theo nhân viên kinh doanh theo công ty', 'display_name' => 'Xem báo cáo khách hàng theo nhân viên kinh doanh theo công ty', 'group' => 'Báo cáo chăm sóc khách hàng']);
        Permission::create(['id' => 709, 'name' => 'Xem báo cáo khách hàng theo nhân viên kinh doanh theo phòng ban', 'display_name' => 'Xem báo cáo khách hàng theo nhân viên kinh doanh theo phòng ban', 'group' => 'Báo cáo chăm sóc khách hàng']);
        Permission::create(['id' => 710, 'name' => 'Xem báo cáo khách hàng theo nhân viên kinh doanh theo bộ phận', 'display_name' => 'Xem báo cáo khách hàng theo nhân viên kinh doanh theo bộ phận', 'group' => 'Báo cáo chăm sóc khách hàng']);

        Permission::create(['id' => 711, 'name' => 'Xem phiếu chuyển hàng nhập thẳng theo tổng công ty', 'display_name' => 'Xem phiếu chuyển hàng nhập thẳng theo tổng công ty', 'group' => 'Nhập - xuất thẳng']);
        Permission::create(['id' => 712, 'name' => 'Xem phiếu chuyển hàng nhập thẳng theo công ty', 'display_name' => 'Xem phiếu chuyển hàng nhập thẳng theo công ty', 'group' => 'Nhập - xuất thẳng']);
        Permission::create(['id' => 713, 'name' => 'Xem phiếu chuyển hàng nhập thẳng theo phòng ban', 'display_name' => 'Xem phiếu chuyển hàng nhập thẳng theo phòng ban', 'group' => 'Nhập - xuất thẳng']);
        Permission::create(['id' => 714, 'name' => 'Xem phiếu chuyển hàng nhập thẳng theo bộ phận', 'display_name' => 'Xem phiếu chuyển hàng nhập thẳng theo bộ phận', 'group' => 'Nhập - xuất thẳng']);

        Permission::create(['id' => 715, 'name' => 'Tạo xử lý hàng thiếu nhập kho', 'display_name' => 'Tạo xử lý hàng thiếu nhập kho', 'group' => 'Xử lý thừa, thiếu nhập kho']);
        Permission::create(['id' => 716, 'name' => 'Quản lý phiếu xử lý thừa thiếu nhập kho', 'display_name' => 'Quản lý phiếu xử lý thừa, thiếu nhập kho', 'group' => 'Xử lý thừa, thiếu nhập kho']);
        Permission::create(['id' => 717, 'name' => 'Duyệt phiếu xử lý hàng thiếu nhập kho', 'display_name' => 'Duyệt phiếu xử lý hàng thiếu nhập kho', 'group' => 'Xử lý thừa, thiếu nhập kho']);

        Permission::create(['id' => 718, 'name' => 'Xem báo cáo doanh số theo nhân viên kinh doanh theo tổng công ty', 'display_name' => 'Xem báo cáo doanh số theo nhân viên kinh doanh theo tổng công ty', 'group' => 'Báo cáo doanh số theo nhân viên kinh doanh']);
        Permission::create(['id' => 719, 'name' => 'Xem báo cáo doanh số theo nhân viên kinh doanh theo công ty', 'display_name' => 'Xem báo cáo doanh số theo nhân viên kinh doanh theo công ty', 'group' => 'Báo cáo doanh số theo nhân viên kinh doanh']);
        Permission::create(['id' => 720, 'name' => 'Xem báo cáo doanh số theo nhân viên kinh doanh theo phòng ban', 'display_name' => 'Xem báo cáo doanh số theo nhân viên kinh doanh theo phòng ban', 'group' => 'Báo cáo doanh số theo nhân viên kinh doanh']);
        Permission::create(['id' => 721, 'name' => 'Xem báo cáo doanh số theo nhân viên kinh doanh theo bộ phận', 'display_name' => 'Xem báo cáo doanh số theo nhân viên kinh doanh theo bộ phận', 'group' => 'Báo cáo doanh số theo nhân viên kinh doanh']);
        Permission::create(['id' => 722, 'name' => 'Xem báo cáo giao chỉ tiêu phát triển sản phẩm - theo tổng công ty', 'display_name' => 'Xem báo cáo giao chỉ tiêu phát triển sản phẩm - theo tổng công ty', 'group' => 'Giao chỉ tiêu kinh doanh']);
        Permission::create(['id' => 723, 'name' => 'Xem báo cáo giao chỉ tiêu phát triển sản phẩm - theo công ty', 'display_name' => 'Xem báo cáo giao chỉ tiêu phát triển sản phẩm - theo công ty', 'group' => 'Giao chỉ tiêu kinh doanh']);
        Permission::create(['id' => 724, 'name' => 'Xem báo cáo giao chỉ tiêu phát triển sản phẩm - theo phòng ban', 'display_name' => 'Xem báo cáo giao chỉ tiêu phát triển sản phẩm - theo phòng ban', 'group' => 'Giao chỉ tiêu kinh doanh']);

        Permission::create(['id' => 725, 'name' => 'Khai báo thêm công nợ đầu kỳ nhà cung cấp', 'display_name' => 'Thêm công nợ đầu kỳ nhà cung cấp', 'group' => 'Khai báo công nợ đầu kỳ nhà cung cấp']);
        Permission::create(['id' => 726, 'name' => 'Khai báo sửa công nợ đầu kỳ nhà cung cấp', 'display_name' => 'Sửa công nợ đầu kỳ nhà cung cấp', 'group' => 'Khai báo công nợ đầu kỳ nhà cung cấp']);
        Permission::create(['id' => 727, 'name' => 'Khai báo xoá công nợ đầu kỳ nhà cung cấp', 'display_name' => 'Xoá công nợ đầu kỳ nhà cung cấp', 'group' => 'Khai báo công nợ đầu kỳ nhà cung cấp']);
        Permission::create(['id' => 728, 'name' => 'Xem khai báo thêm công nợ đầu kỳ nhà cung cấp của tổng công ty', 'display_name' => 'Xem khai báo thêm công nợ đầu kỳ nhà cung cấp của tổng công ty', 'group' => 'Khai báo công nợ đầu kỳ nhà cung cấp']);
        Permission::create(['id' => 729, 'name' => 'Xem khai báo thêm công nợ đầu kỳ nhà cung cấp của công ty', 'display_name' => 'Xem khai báo thêm công nợ đầu kỳ nhà cung cấp của công ty', 'group' => 'Khai báo công nợ đầu kỳ nhà cung cấp']);

        Permission::create(['id' => 730, 'name' => 'Xem hợp đồng mua đầu kỳ theo tổng công ty', 'display_name' => 'Xem hợp đồng mua đầu kỳ theo tổng công ty', 'group' => 'Danh mục hợp đồng mua đầu kỳ']);
        Permission::create(['id' => 731, 'name' => 'Xem hợp đồng mua đầu kỳ theo công ty', 'display_name' => 'Xem hợp đồng mua đầu kỳ theo công ty', 'group' => 'Danh mục hợp đồng mua đầu kỳ']);

        // Xem báo cáo chi tiết công nợ nhà cung cấp trong nước
        Permission::create(['id' => 732, 'name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo tổng công ty', 'display_name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo tổng công ty', 'group' => 'Báo cáo mua hàng']);
        Permission::create(['id' => 733, 'name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo công ty', 'display_name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo công ty', 'group' => 'Báo cáo mua hàng']);
        Permission::create(['id' => 734, 'name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo phòng ban', 'display_name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo phòng ban', 'group' => 'Báo cáo mua hàng']);
        Permission::create(['id' => 735, 'name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo bộ phận', 'display_name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp trong nước theo bộ phận', 'group' => 'Báo cáo mua hàng']);

        // Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài
        Permission::create(['id' => 736, 'name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo tổng công ty', 'display_name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo tổng công ty', 'group' => 'Báo cáo mua hàng']);
        Permission::create(['id' => 737, 'name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo công ty', 'display_name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo công ty', 'group' => 'Báo cáo mua hàng']);
        Permission::create(['id' => 738, 'name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo phòng ban', 'display_name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo phòng ban', 'group' => 'Báo cáo mua hàng']);
        Permission::create(['id' => 739, 'name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo bộ phận', 'display_name' => 'Xem báo cáo chi tiết công nợ nhà cung cấp nước ngoài theo bộ phận', 'group' => 'Báo cáo mua hàng']);

        // Phân công phụ trách thương hiệu hãng sản xuất
        Permission::create(['id' => 740, 'name' => 'Duyệt phiếu phân công phòng phụ trách thương hiệu hãng sản xuất', 'display_name' => 'Duyệt phiếu phân công phòng phụ trách thương hiệu hãng sản xuất', 'group' => 'Phân công phụ trách hãng']);
        Permission::create(['id' => 741, 'name' => 'Xem phiếu phân công phòng phụ trách theo tổng công ty', 'display_name' => 'Xem phiếu phân công phòng phụ trách theo tổng công ty', 'group' => 'Phân công phụ trách hãng']);
        Permission::create(['id' => 742, 'name' => 'Xem phiếu phân công phòng phụ trách theo công ty', 'display_name' => 'Xem phiếu phân công phòng phụ trách theo công ty', 'group' => 'Phân công phụ trách hãng']);

        // Phân công phụ trách hãng
        Permission::create(['id' => 743, 'name' => 'Tạo phiếu phân công nhân viên phụ trách hãng', 'display_name' => 'Tạo phiếu phân công nhân viên phụ trách hãng', 'group' => 'Phân công phụ trách hãng']);
        Permission::create(['id' => 744, 'name' => 'Xem phiếu phân công nhân viên phụ trách theo tổng công ty', 'display_name' => 'Xem phiếu phân công nhân viên phụ trách theo tổng công ty', 'group' => 'Phân công phụ trách hãng']);
        Permission::create(['id' => 745, 'name' => 'Xem phiếu phân công nhân viên phụ trách theo công ty', 'display_name' => 'Xem phiếu phân công nhân viên phụ trách theo công ty', 'group' => 'Phân công phụ trách hãng']);

        // Báo cáo phân công phụ trách thương hiệu - hãng sản xuất
        Permission::create(['id' => 746, 'name' => 'Xem báo cáo thương hiệu hãng sản xuất theo nhân viên, phòng ban phụ trách theo tổng công ty', 'display_name' => 'Xem theo tổng công ty', 'group' => 'Báo cáo thương hiệu - hãng sản xuất theo nhân viên, phòng ban phụ trách']);
        Permission::create(['id' => 747, 'name' => 'Xem báo cáo thương hiệu hãng sản xuất theo nhân viên, phòng ban phụ trách theo công ty', 'display_name' => 'Xem theo công ty', 'group' => 'Báo cáo thương hiệu - hãng sản xuất theo nhân viên, phòng ban phụ trách']);
        Permission::create(['id' => 751, 'name' => 'Xem báo cáo thương hiệu hãng sản xuất theo nhân viên, phòng ban phụ trách theo phòng ban', 'display_name' => 'Xem theo phòng ban', 'group' => 'Báo cáo thương hiệu - hãng sản xuất theo nhân viên, phòng ban phụ trách']);

        // Báo cáo phân công phòng phụ trách thương hiệu - hãng sản xuất
        Permission::create(['id' => 748, 'name' => 'Xem báo cáo danh sách thương hiệu hãng sản xuất theo tổng công ty', 'display_name' => 'Xem báo cáo danh sách thương hiệu hãng sản xuất theo tổng công ty', 'group' => 'Báo cáo thương hiệu - hãng sản xuất theo nhân viên, phòng ban phụ trách']);
        Permission::create(['id' => 749, 'name' => 'Xem báo cáo danh sách thương hiệu hãng sản xuất theo công ty', 'display_name' => 'Xem báo cáo danh sách thương hiệu hãng sản xuất theo công ty', 'group' => 'Báo cáo thương hiệu - hãng sản xuất theo nhân viên, phòng ban phụ trách']);
        Permission::create(['id' => 750, 'name' => 'Xem báo cáo danh sách thương hiệu hãng sản xuất theo phòng ban', 'display_name' => 'Xem báo cáo danh sách thương hiệu hãng sản xuất theo phòng ban', 'group' => 'Báo cáo thương hiệu - hãng sản xuất theo nhân viên, phòng ban phụ trách']);


        Permission::create(['id' => 752, 'name' => 'Tạo phiếu phân công phòng phụ trách thương hiệu hãng sản xuất', 'display_name' => 'Tạo phiếu phân công phòng phụ trách thương hiệu hãng sản xuất', 'group' => 'Phân công phụ trách hãng']);

        // Xem báo cáo Bảng đối chiếu công nợ nhà cung cấp trong nước
        Permission::create(['id' => 753, 'name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo tổng công ty', 'display_name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo tổng công ty', 'group' => 'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước']);
        Permission::create(['id' => 754, 'name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo công ty', 'display_name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo công ty', 'group' => 'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước']);
        Permission::create(['id' => 755, 'name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo phòng ban', 'display_name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo phòng ban', 'group' => 'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước']);
        Permission::create(['id' => 756, 'name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo bộ phận', 'display_name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo bộ phận', 'group' => 'Bảng đối chiếu công nợ 1 nhà cung cấp trong nước']);

        // Xem báo cáo Bảng đối chiếu công nợ nhà cung cấp nước ngoài
        Permission::create(['id' => 757, 'name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo tổng công ty', 'display_name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo tổng công ty', 'group' => 'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài']);
        Permission::create(['id' => 758, 'name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo công ty', 'display_name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo công ty', 'group' => 'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài']);
        Permission::create(['id' => 759, 'name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo phòng ban', 'display_name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo phòng ban', 'group' => 'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài']);
        Permission::create(['id' => 760, 'name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo bộ phận', 'display_name' => 'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo bộ phận', 'group' => 'Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài']);


        // Xem báo cáo Báo cáo quá trình đặt hàng theo nhân viên
        Permission::create(['id' => 761, 'name' => 'Báo cáo quá trình đặt hàng theo nhân viên theo tổng công ty', 'display_name' => 'Báo cáo quá trình đặt hàng theo nhân viên theo tổng công ty', 'group' => 'Báo cáo quá trình đặt hàng theo nhân viên']);
        Permission::create(['id' => 762, 'name' => 'Báo cáo quá trình đặt hàng theo nhân viên theo công ty', 'display_name' => 'Báo cáo quá trình đặt hàng theo nhân viên theo công ty', 'group' => 'Báo cáo quá trình đặt hàng theo nhân viên']);
        Permission::create(['id' => 763, 'name' => 'Báo cáo quá trình đặt hàng theo nhân viên theo phòng ban', 'display_name' => 'Báo cáo quá trình đặt hàng theo nhân viên theo phòng ban', 'group' => 'Báo cáo quá trình đặt hàng theo nhân viên']);
        Permission::create(['id' => 764, 'name' => 'Báo cáo quá trình đặt hàng theo nhân viên theo bộ phận', 'display_name' => 'Báo cáo quá trình đặt hàng theo nhân viên theo bộ phận', 'group' => 'Báo cáo quá trình đặt hàng theo nhân viên']);
        // Xem HĐ đặt hàng ngoài
        Permission::create(['id' => 765, 'name' => 'Xem hợp đồng mua ngoài theo phòng ban', 'display_name' => 'Xem hợp đồng mua ngoài theo phòng ban', 'group' => 'Đặt hàng ngoài']);
        Permission::create(['id' => 766, 'name' => 'Xem hợp đông mua ngoài theo bộ phận', 'display_name' => 'Xem hợp đông mua ngoài theo bộ phận', 'group' => 'Đặt hàng ngoài']);
        Permission::create(['id' => 767, 'name' => 'Xem hợp đồng mua ngoài theo công ty', 'display_name' => 'Xem hợp đồng mua ngoài theo công ty', 'group' => 'Đặt hàng ngoài']);
        Permission::create(['id' => 768, 'name' => 'Xem hợp đồng mua ngoài theo tổng công ty', 'display_name' => 'Xem hợp đồng mua ngoài theo tổng công ty', 'group' => 'Đặt hàng ngoài']);

        // phiếu công tác, hồ sơ thanh toán
        Permission::create(['id' => 769, 'name' => 'Duyệt hồ sơ thanh toán phiếu công tác', 'display_name' => 'Duyệt hồ sơ thanh toán phiếu công tác', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 770, 'name' => 'Xem hồ sơ thanh toán của tổng công ty', 'display_name' => 'Xem hồ sơ thanh toán của tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 771, 'name' => 'Xem hồ sơ thanh toán của công ty', 'display_name' => 'Xem hồ sơ thanh toán của công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 772, 'name' => 'Xem hồ sơ thanh toán của phòng ban', 'display_name' => 'Xem hồ sơ thanh toán của phòng ban', 'group' => 'Chăm sóc khách hàng']);

        // Xem luông mua nhập khẩu
        Permission::create(['id' => 773, 'name' => 'Xem luồng mua nhập khẩu theo tổng công ty', 'display_name' => 'Xem luồng mua nhập khẩu theo tổng công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 774, 'name' => 'Xem luồng mua nhập khẩu theo công ty', 'display_name' => 'Xem luồng mua nhập khẩu theo công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 775, 'name' => 'Xem luồng mua nhập khẩu theo phòng ban', 'display_name' => 'Xem luồng mua nhập khẩu theo phòng ban', 'group' => 'Đặt hàng nước ngoài mới']);

        // Xem đơn hỏi hàng PO nhập khẩu
        Permission::create(['id' => 776, 'name' => 'Xem Đơn hỏi hàng - PO nhập khẩu theo tổng công ty', 'display_name' => 'Xem Đơn hỏi hàng - PO nhập khẩu theo tổng công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 777, 'name' => 'Xem Đơn hỏi hàng - PO nhập khẩu theo công ty', 'display_name' => 'Xem Đơn hỏi hàng - PO nhập khẩu theo công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 778, 'name' => 'Xem Đơn hỏi hàng - PO nhập khẩu theo phòng ban', 'display_name' => 'Xem Đơn hỏi hàng - PO nhập khẩu theo phòng ban', 'group' => 'Đặt hàng nước ngoài mới']);

        // Xem đơn PI nhập khẩu
        Permission::create(['id' => 779, 'name' => 'Xem PI nhập khẩu theo tổng công ty', 'display_name' => 'Xem PI nhập khẩu theo tổng công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 780, 'name' => 'Xem PI nhập khẩu theo công ty', 'display_name' => 'Xem PI nhập khẩu theo công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 781, 'name' => 'Xem PI nhập khẩu theo phòng ban', 'display_name' => 'Xem PI nhập khẩu theo phòng ban', 'group' => 'Đặt hàng nước ngoài mới']);

        // Xem hợp dồng nhập khẩu
        Permission::create(['id' => 782, 'name' => 'Xem hợp đồng mua hàng nhập khẩu theo tổng công ty', 'display_name' => 'Xem hợp đồng mua hàng nhập khẩu theo tổng công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 783, 'name' => 'Xem hợp đồng mua hàng nhập khẩu theo công ty', 'display_name' => 'Xem hợp đồng mua hàng nhập khẩu theo công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 784, 'name' => 'Xem hợp đồng mua hàng nhập khẩu theo phòng ban', 'display_name' => 'Xem hợp đồng mua hàng nhập khẩu theo phòng ban', 'group' => 'Đặt hàng nước ngoài mới']);

        // Xem phiếu báo hàng về nhập khẩu
        Permission::create(['id' => 785, 'name' => 'Xem phiếu báo hàng về mua nhập khẩu theo tổng công ty', 'display_name' => 'Xem phiếu báo hàng về mua nhập khẩu theo tổng công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 786, 'name' => 'Xem phiếu báo hàng về mua nhập khẩu theo công ty', 'display_name' => 'Xem phiếu báo hàng về mua nhập khẩu theo công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 787, 'name' => 'Xem phiếu báo hàng về mua nhập khẩu theo phòng ban', 'display_name' => 'Xem phiếu báo hàng về mua nhập khẩu theo phòng ban', 'group' => 'Đặt hàng nước ngoài mới']);

        // Xem tờ khai hải quan về nhập khẩu
        Permission::create(['id' => 788, 'name' => 'Xem tờ khai hải quan theo tổng công ty', 'display_name' => 'Xem tờ khai hải quan theo tổng công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 789, 'name' => 'Xem tờ khai hải quan theo công ty', 'display_name' => 'Xem tờ khai hải quan theo công ty', 'group' => 'Đặt hàng nước ngoài mới']);
        Permission::create(['id' => 790, 'name' => 'Xem tờ khai hải quan theo phòng ban', 'display_name' => 'Xem tờ khai hải quan theo phòng ban', 'group' => 'Đặt hàng nước ngoài mới']);

        // Xem luồng mua trong nước
        Permission::create(['id' => 791, 'name' => 'Xem luồng mua trong nước theo tổng công ty', 'display_name' => 'Xem luồng mua trong nước theo tổng công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 792, 'name' => 'Xem luồng mua trong nước theo công ty', 'display_name' => 'Xem luồng mua trong nước theo công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 793, 'name' => 'Xem luồng mua trong nước theo phòng ban', 'display_name' => 'Xem luồng mua trong nước theo phòng ban', 'group' => 'Đặt hàng trong nước']);

        // Xem đơn hỏi hàng PO mua trong nước
        Permission::create(['id' => 794, 'name' => 'Xem Đơn hỏi hàng - PO trong nước theo tổng công ty', 'display_name' => 'Xem Đơn hỏi hàng - PO trong nước theo tổng công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 795, 'name' => 'Xem Đơn hỏi hàng - PO trong nước theo công ty', 'display_name' => 'Xem Đơn hỏi hàng - PO trong nước theo công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 796, 'name' => 'Xem Đơn hỏi hàng - PO trong nước theo phòng ban', 'display_name' => 'Xem Đơn hỏi hàng - PO trong nước theo phòng ban', 'group' => 'Đặt hàng trong nước']);

        // Xem PI mua trong nước
        Permission::create(['id' => 797, 'name' => 'Xem PI trong nước theo tổng công ty', 'display_name' => 'Xem PI trong nước theo tổng công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 798, 'name' => 'Xem PI trong nước theo công ty', 'display_name' => 'Xem PI trong nước theo công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 799, 'name' => 'Xem PI trong nước theo phòng ban', 'display_name' => 'Xem PI trong nước theo phòng ban', 'group' => 'Đặt hàng trong nước']);

        // Xem hợp đồng mua trong nước
        Permission::create(['id' => 800, 'name' => 'Xem hợp đồng mua hàng trong nước theo tổng công ty', 'display_name' => 'Xem hợp đồng mua hàng trong nước theo tổng công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 801, 'name' => 'Xem hợp đồng mua hàng trong nước theo công ty', 'display_name' => 'Xem hợp đồng mua hàng trong nước theo công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 802, 'name' => 'Xem hợp đồng mua hàng trong nước theo phòng ban', 'display_name' => 'Xem hợp đồng mua hàng trong nước theo phòng ban', 'group' => 'Đặt hàng trong nước']);

        // Xem phiếu báo hàng về mua trong nước
        Permission::create(['id' => 803, 'name' => 'Xem phiếu báo hàng về mua trong nước theo tổng công ty', 'display_name' => 'Xem phiếu báo hàng về mua trong nước theo tổng công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 804, 'name' => 'Xem phiếu báo hàng về mua trong nước theo công ty', 'display_name' => 'Xem phiếu báo hàng về mua trong nước theo công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 805, 'name' => 'Xem phiếu báo hàng về mua trong nước theo phòng ban', 'display_name' => 'Xem phiếu báo hàng về mua trong nước theo phòng ban', 'group' => 'Đặt hàng trong nước']);

        // Xem đơn hàng nguyên tắc trong nước
        Permission::create(['id' => 806, 'name' => 'Xem đơn hàng nguyên tắc trong nước theo tổng công ty', 'display_name' => 'Xem đơn hàng nguyên tắc trong nước theo tổng công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 807, 'name' => 'Xem đơn hàng nguyên tắc trong nước theo công ty', 'display_name' => 'Xem đơn hàng nguyên tắc trong nước theo công ty', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 808, 'name' => 'Xem đơn hàng nguyên tắc trong nước theo phòng ban', 'display_name' => 'Xem đơn hàng nguyên tắc trong nước theo phòng ban', 'group' => 'Đặt hàng trong nước']);
        Permission::create(['id' => 809, 'name' => 'Duyệt đơn hàng nguyên tắc mua hàng trong nước', 'display_name' => 'Duyệt đơn hàng nguyên tắc mua hàng trong nước', 'group' => 'Đặt hàng trong nước']);

        // Xem yêu cầu mua dịch vụ
        Permission::create(['id' => 810, 'name' => 'Xem yêu cầu mua dịch vụ - theo tổng công ty', 'display_name' => 'Xem yêu cầu mua dịch vụ - theo tổng công ty', 'group' => 'Mua dịch vụ']);
        Permission::create(['id' => 811, 'name' => 'Xem yêu cầu mua dịch vụ - theo công ty', 'display_name' => 'Xem yêu cầu mua dịch vụ - theo công ty', 'group' => 'Mua dịch vụ']);
        Permission::create(['id' => 812, 'name' => 'Xem yêu cầu mua dịch vụ - theo phòng ban', 'display_name' => 'Xem yêu cầu mua dịch vụ - theo phòng ban', 'group' => 'Mua dịch vụ']);
        Permission::create(['id' => 813, 'name' => 'Ban kiểm soát duyệt giá mua dịch vụ', 'display_name' => 'Ban kiểm soát duyệt giá mua dịch vụ', 'group' => 'Mua dịch vụ']);
        Permission::create(['id' => 814, 'name' => 'Trưởng phòng duyệt yêu cầu mua dịch vụ', 'display_name' => 'Trưởng phòng duyệt yêu cầu mua dịch vụ', 'group' => 'Mua dịch vụ']);
        Permission::create(['id' => 815, 'name' => 'Duyệt hợp đồng mua dịch vụ', 'display_name' => 'Duyệt hợp đồng mua dịch vụ', 'group' => 'Mua dịch vụ']);

        Permission::create(['id' => 816, 'name' => 'Xem hợp đồng mua dịch vụ - theo tổng công ty', 'display_name' => 'Xem hợp đồng mua dịch vụ - theo tổng công ty', 'group' => 'Mua dịch vụ']);
        Permission::create(['id' => 817, 'name' => 'Xem hợp đồng mua dịch vụ - theo công ty', 'display_name' => 'Xem hợp đồng mua dịch vụ - theo công ty', 'group' => 'Mua dịch vụ']);
        Permission::create(['id' => 818, 'name' => 'Xem hợp đồng mua dịch vụ - theo phòng ban', 'display_name' => 'Xem hợp đồng mua dịch vụ - theo phòng ban', 'group' => 'Mua dịch vụ']);
        Permission::create(['id' => 819, 'name' => 'Hạch toán mua dịch vụ', 'display_name' => 'Hạch toán mua dịch vụ', 'group' => 'Mua dịch vụ']);

        Permission::create(['id' => 826, 'name' => 'Xem bảo hiểm theo tổng công ty', 'display_name' => 'Xem bảo hiểm theo tổng công ty', 'group' => 'Bảo hiểm']);
        Permission::create(['id' => 827, 'name' => 'Xem bảo hiểm theo công ty', 'display_name' => 'Xem bảo hiểm theo công ty', 'group' => 'Bảo hiểm']);
        Permission::create(['id' => 828, 'name' => 'Xem bảo hiểm theo phòng ban', 'display_name' => 'Xem bảo hiểm theo phòng ban', 'group' => 'Bảo hiểm']);
        Permission::create(['id' => 829, 'name' => 'Xem bảo hiểm theo bộ phận', 'display_name' => 'Xem bảo hiểm theo bộ phận', 'group' => 'Bảo hiểm']);

        Permission::create(['id' => 830, 'name' => 'Xem yêu cầu hạch toán dịch vụ cần mua của tổng công ty', 'display_name' => 'Xem yêu cầu hạch toán dịch vụ cần mua của tổng công ty', 'group' => 'Yêu cầu hạch toán dịch vụ cần mua']);
        Permission::create(['id' => 831, 'name' => 'Xem yêu cầu hạch toán dịch vụ cần mua của công ty', 'display_name' => 'Xem yêu cầu hạch toán dịch vụ cần mua của công ty', 'group' => 'Yêu cầu hạch toán dịch vụ cần mua']);
        Permission::create(['id' => 832, 'name' => 'Xem yêu cầu hạch toán dịch vụ cần mua của phòng ban', 'display_name' => 'Xem yêu cầu hạch toán dịch vụ cần mua của phòng ban', 'group' => 'Yêu cầu hạch toán dịch vụ cần mua']);
        Permission::create(['id' => 833, 'name' => 'Xem yêu cầu hạch toán dịch vụ cần mua của bộ phận', 'display_name' => 'Xem yêu cầu hạch toán dịch vụ cần mua của bộ phận', 'group' => 'Yêu cầu hạch toán dịch vụ cần mua']);
        Permission::create(['id' => 834, 'name' => 'Duyệt yêu cầu hạch toán dịch vụ cần mua', 'display_name' => 'Duyệt yêu cầu hạch toán dịch vụ cần mua', 'group' => 'Yêu cầu hạch toán dịch vụ cần mua']);
        Permission::create(['id' => 835, 'name' => 'Tạo phiếu hạch toán dịch vụ cần mua', 'display_name' => 'Tạo phiếu hạch toán dịch vụ cần mua', 'group' => 'Yêu cầu hạch toán dịch vụ cần mua']);

        // Quản lý hàng giữ
        Permission::create(['id' => 836, 'name' => 'Trưởng phòng duyệt hàng giữ', 'display_name' => 'Trưởng phòng duyệt hàng giữ', 'group' => 'Quản lý hàng giữ']);
        Permission::create(['id' => 837, 'name' => 'Ban giám đốc duyệt hàng giữ', 'display_name' => 'Ban giám đốc duyệt hàng giữ', 'group' => 'Quản lý hàng giữ']);
        Permission::create(['id' => 838, 'name' => 'Kế toán duyệt hàng giữ', 'display_name' => 'Kế toán duyệt hàng giữ', 'group' => 'Quản lý hàng giữ']);
        Permission::create(['id' => 839, 'name' => 'Xem phiếu hàng giữ theo tổng công ty', 'display_name' => 'Xem phiếu hàng giữ theo tổng công ty', 'group' => 'Quản lý hàng giữ']);
        Permission::create(['id' => 840, 'name' => 'Xem phiếu hàng giữ theo công ty', 'display_name' => 'Xem phiếu hàng giữ theo công ty', 'group' => 'Quản lý hàng giữ']);
        Permission::create(['id' => 841, 'name' => 'Xem phiếu hàng giữ theo phòng ban', 'display_name' => 'Xem phiếu hàng giữ theo phòng ban', 'group' => 'Quản lý hàng giữ']);

        // Quản lý hàng mượn
        Permission::create(['id' => 842, 'name' => 'Trưởng phòng duyệt hàng mượn', 'display_name' => 'Trưởng phòng duyệt hàng mượn', 'group' => 'Quản lý hàng mượn']);

        Permission::create(['id' => 843, 'name' => 'Xem cảnh báo đặt hàng tồn kho theo tổng công ty', 'display_name' => 'Xem cảnh báo đặt hàng tồn kho theo tổng công ty', 'group' => 'Báo cáo mua hàng']);
        Permission::create(['id' => 844, 'name' => 'Xem cảnh báo đặt hàng tồn kho theo công ty', 'display_name' => 'Xem cảnh báo đặt hàng tồn kho theo công ty', 'group' => 'Báo cáo mua hàng']);

        Permission::create(['id' => 845, 'name' => 'Xem tình trạng trả hàng bảo hành - tổng công ty', 'display_name' => 'Xem tình trạng trả hàng bảo hành - tổng công ty', 'group' => 'Báo cáo tình trạng trả hàng bảo hành']);
        Permission::create(['id' => 846, 'name' => 'Xem tình trạng trả hàng bảo hành - công ty', 'display_name' => 'Xem tình trạng trả hàng bảo hành - công ty', 'group' => 'Báo cáo tình trạng trả hàng bảo hành']);

        Permission::create(['id' => 847, 'name' => 'Ban giám đốc duyệt hợp đồng', 'display_name' => 'Ban giám đốc duyệt hợp đồng', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 848, 'name' => 'Xem hợp đồng bộ phận', 'display_name' => 'Xem hợp đồng bộ phận', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 849, 'name' => 'Xem hợp đồng phòng', 'display_name' => 'Xem hợp đồng phòng', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 850, 'name' => 'Xem hợp đồng công ty', 'display_name' => 'Xem hợp đồng công ty', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 851, 'name' => 'Xem tất cả hợp đồng', 'display_name' => 'Xem tất cả hợp đồng', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 852, 'name' => 'Duyệt hợp đồng nguyên tắc', 'display_name' => 'Duyệt hợp đồng nguyên tắc', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 853, 'name' => 'Duyệt biên bản thanh lý hợp đồng', 'display_name' => 'Duyệt biên bản thanh lý hợp đồng', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 854, 'name' => 'Trưởng phòng duyệt quyết toán hợp đồng', 'display_name' => 'Trưởng phòng duyệt quyết toán hợp đồng', 'group' => 'Quản lý quyết toán hợp đồng']);
        // Permission::create(['id' => 855, 'name' => 'Duyệt hiệu lực quyết toán hợp đồng', 'display_name' => 'Duyệt hiệu lực quyết toán hợp đồng', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 856, 'name' => 'Xem danh sách theo tổng công ty', 'display_name' => 'Xem danh sách theo tổng công ty', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 857, 'name' => 'Xem danh sách theo công ty', 'display_name' => 'Xem danh sách theo công ty', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 858, 'name' => 'Xem danh sách theo phòng ban', 'display_name' => 'Xem danh sách theo phòng ban', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 859, 'name' => 'Xem danh sách theo bộ phận', 'display_name' => 'Xem danh sách theo bộ phận', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 860, 'name' => 'Xem danh danh sách hỗ trợ hạch toán', 'display_name' => 'Xem danh danh sách hỗ trợ hạch toán', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 861, 'name' => 'Kế toán duyệt quyết toán hợp đồng', 'display_name' => 'Kế toán duyệt quyết toán hợp đồng', 'group' => 'Quản lý quyết toán hợp đồng']);
        Permission::create(['id' => 862, 'name' => 'Ban giám đốc duyệt quyết toán hợp đồng', 'display_name' => 'Ban giám đốc duyệt quyết toán hợp đồng', 'group' => 'Quản lý quyết toán hợp đồng']);
        Permission::create(['id' => 863, 'name' => 'Cập nhật danh sách chờ quyết toán hợp đồng', 'display_name' => 'Cập nhật danh sách chờ quyết toán hợp đồng', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 864, 'name' => 'Xem đầy đủ hỗ trợ hạch toán', 'display_name' => 'Xem đầy đủ hỗ trợ hạch toán', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 865, 'name' => 'Xem hợp đồng bán đầu kỳ theo tổng công ty', 'display_name' => 'Xem hợp đồng bán đầu kỳ theo tổng công ty', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 866, 'name' => 'Xem hợp đồng bán đầu kỳ theo công ty', 'display_name' => 'Xem hợp đồng bán đầu kỳ theo công ty', 'group' => 'Quản lý hợp đồng']);

        Permission::create(['id' => 867, 'name' => 'Xem chỉ tiêu phát triển sản phẩm - theo tổng công ty', 'display_name' => 'Xem chỉ tiêu phát triển sản phẩm - theo tổng công ty', 'group' => 'Giao chỉ tiêu phát triển sản phẩm']);
        Permission::create(['id' => 868, 'name' => 'Xem chỉ tiêu phát triển sản phẩm - theo công ty', 'display_name' => 'Xem chỉ tiêu phát triển sản phẩm - theo công ty', 'group' => 'Giao chỉ tiêu phát triển sản phẩm']);
        Permission::create(['id' => 869, 'name' => 'Quản lý phiếu giao chỉ tiêu phát triển sản phẩm', 'display_name' => 'Quản lý phiếu giao chỉ tiêu phát triển sản phẩm', 'group' => 'Giao chỉ tiêu phát triển sản phẩm']);

        // Phiếu yêu cầu xuất hàng
        Permission::create(['id' => 870, 'name' => 'Xem yêu cầu xuất hàng theo tổng công ty', 'display_name' => 'Xem yêu cầu xuất hàng theo tổng công ty', 'group' => 'Quản lý yêu cầu xuất hàng']);
        Permission::create(['id' => 871, 'name' => 'Xem yêu cầu xuất hàng theo công ty', 'display_name' => 'Xem yêu cầu xuất hàng theo công ty', 'group' => 'Quản lý yêu cầu xuất hàng']);
        Permission::create(['id' => 872, 'name' => 'Xem yêu cầu xuất hàng theo phòng ban', 'display_name' => 'Xem yêu cầu xuất hàng theo phòng ban', 'group' => 'Quản lý yêu cầu xuất hàng']);
        Permission::create(['id' => 873, 'name' => 'Xem yêu cầu xuất hàng theo bộ phận', 'display_name' => 'Xem yêu cầu xuất hàng theo bộ phận', 'group' => 'Quản lý yêu cầu xuất hàng']);

        // Phiếu yêu cầu nhập hàng
        Permission::create(['id' => 874, 'name' => 'Xem yêu cầu nhập hàng theo tổng công ty', 'display_name' => 'Xem yêu cầu nhập hàng theo tổng công ty', 'group' => 'Quản lý yêu cầu nhập hàng']);
        Permission::create(['id' => 875, 'name' => 'Xem yêu cầu nhập hàng theo công ty', 'display_name' => 'Xem yêu cầu nhập hàng theo công ty', 'group' => 'Quản lý yêu cầu nhập hàng']);
        Permission::create(['id' => 876, 'name' => 'Xem yêu cầu nhập hàng theo phòng ban', 'display_name' => 'Xem yêu cầu nhập hàng theo phòng ban', 'group' => 'Quản lý yêu cầu nhập hàng']);
        Permission::create(['id' => 877, 'name' => 'Xem yêu cầu nhập hàng theo bộ phận', 'display_name' => 'Xem yêu cầu nhập hàng theo bộ phận', 'group' => 'Quản lý yêu cầu nhập hàng']);

        // Phiếu yêu cầu chuyền hàng
        Permission::create(['id' => 878, 'name' => 'Xem yêu cầu chuyển hàng theo tổng công ty', 'display_name' => 'Xem yêu cầu chuyển hàng theo tổng công ty', 'group' => 'Quản lý yêu cầu chuyển hàng']);
        Permission::create(['id' => 879, 'name' => 'Xem yêu cầu chuyển hàng theo công ty', 'display_name' => 'Xem yêu cầu chuyển hàng theo công ty', 'group' => 'Quản lý yêu cầu chuyển hàng']);
        Permission::create(['id' => 880, 'name' => 'Xem yêu cầu chuyển hàng theo phòng ban', 'display_name' => 'Xem yêu cầu chuyển hàng theo phòng ban', 'group' => 'Quản lý yêu cầu chuyển hàng']);
        Permission::create(['id' => 881, 'name' => 'Xem yêu cầu chuyển hàng theo bộ phận', 'display_name' => 'Xem yêu cầu chuyển hàng theo bộ phận', 'group' => 'Quản lý yêu cầu chuyển hàng']);

        // Phiếu yêu cầu xuất tách
        Permission::create(['id' => 882, 'name' => 'Xem yêu cầu xuất tách theo tổng công ty', 'display_name' => 'Xem yêu cầu xuất tách theo tổng công ty', 'group' => 'Quản lý yêu cầu xuất tách']);
        Permission::create(['id' => 883, 'name' => 'Xem yêu cầu xuất tách theo công ty', 'display_name' => 'Xem yêu cầu xuất tách theo công ty', 'group' => 'Quản lý yêu cầu xuất tách']);
        Permission::create(['id' => 884, 'name' => 'Xem yêu cầu xuất tách theo phòng ban', 'display_name' => 'Xem yêu cầu xuất tách theo phòng ban', 'group' => 'Quản lý yêu cầu xuất tách']);
        Permission::create(['id' => 885, 'name' => 'Xem yêu cầu xuất tách theo bộ phận', 'display_name' => 'Xem yêu cầu xuất tách theo bộ phận', 'group' => 'Quản lý yêu cầu xuất tách']);

        // Phiếu yêu cầu xuất ghep
        Permission::create(['id' => 886, 'name' => 'Xem yêu cầu xuất ghép theo tổng công ty', 'display_name' => 'Xem yêu cầu xuất ghép theo tổng công ty', 'group' => 'Quản lý yêu cầu xuất ghép']);
        Permission::create(['id' => 887, 'name' => 'Xem yêu cầu xuất ghép theo công ty', 'display_name' => 'Xem yêu cầu xuất ghép theo công ty', 'group' => 'Quản lý yêu cầu xuất ghép']);
        Permission::create(['id' => 888, 'name' => 'Xem yêu cầu xuất ghép theo phòng ban', 'display_name' => 'Xem yêu cầu xuất ghép theo phòng ban', 'group' => 'Quản lý yêu cầu xuất ghép']);
        Permission::create(['id' => 889, 'name' => 'Xem yêu cầu xuất ghép theo bộ phận', 'display_name' => 'Xem yêu cầu xuất ghép theo bộ phận', 'group' => 'Quản lý yêu cầu xuất ghép']);

        // Quản lý hàng mượn
        Permission::create(['id' => 890, 'name' => 'Xem phiếu hàng mượn theo tổng công ty', 'display_name' => 'Xem phiếu hàng mượn theo tổng công ty', 'group' => 'Quản lý hàng mượn']);
        Permission::create(['id' => 891, 'name' => 'Xem phiếu hàng mượn theo công ty', 'display_name' => 'Xem phiếu hàng mượn theo công ty', 'group' => 'Quản lý hàng mượn']);
        Permission::create(['id' => 892, 'name' => 'Xem phiếu hàng mượn theo phòng ban', 'display_name' => 'Xem phiếu hàng mượn theo phòng ban', 'group' => 'Quản lý hàng mượn']);

        // Quản lý biên bản thanh lý hợp đồng
        Permission::create(['id' => 893, 'name' => 'Xem biên bản thanh lý hợp đồng theo tổng công ty', 'display_name' => 'Xem biên bản thanh lý hợp đồng theo tổng công ty', 'group' => 'Quản lý biên bản thanh lý hợp đồng']);
        Permission::create(['id' => 894, 'name' => 'Xem biên bản thanh lý hợp đồng theo công ty', 'display_name' => 'Xem biên bản thanh lý hợp đồng theo công ty', 'group' => 'Quản lý biên bản thanh lý hợp đồng']);
        Permission::create(['id' => 895, 'name' => 'Xem biên bản thanh lý hợp đồng theo phòng ban', 'display_name' => 'Xem biên bản thanh lý hợp đồng theo phòng ban', 'group' => 'Quản lý biên bản thanh lý hợp đồng']);
        Permission::create(['id' => 896, 'name' => 'Xem biên bản thanh lý hợp đồng theo bộ phận', 'display_name' => 'Xem biên bản thanh lý hợp đồng theo bộ phận', 'group' => 'Quản lý biên bản thanh lý hợp đồng']);

        // Quản lý quyết toán hợp đồng
        Permission::create(['id' => 897, 'name' => 'Xem quyết toán hợp đồng theo tổng công ty', 'display_name' => 'Xem quyết toán hợp đồng theo tổng công ty', 'group' => 'Quản lý quyết toán hợp đồng']);
        Permission::create(['id' => 898, 'name' => 'Xem quyết toán hợp đồng theo công ty', 'display_name' => 'Xem quyết toán hợp đồng theo công ty', 'group' => 'Quản lý quyết toán hợp đồng']);
        Permission::create(['id' => 899, 'name' => 'Xem quyết toán hợp đồng theo phòng ban', 'display_name' => 'Xem quyết toán hợp đồng theo phòng ban', 'group' => 'Quản lý quyết toán hợp đồng']);
        Permission::create(['id' => 900, 'name' => 'Xem quyết toán hợp đồng theo bộ phận', 'display_name' => 'Xem quyết toán hợp đồng theo bộ phận', 'group' => 'Quản lý quyết toán hợp đồng']);

        // Quản lý đề  nghị nhập kho
        Permission::create(['id' => 901, 'name' => 'Xem đề nghị nhập kho theo tổng công ty', 'display_name' => 'Xem đề nghị nhập kho theo tổng công ty', 'group' => 'Quản lý đề nghị nhập kho']);
        Permission::create(['id' => 902, 'name' => 'Xem đề nghị nhập kho theo công ty', 'display_name' => 'Xem đề nghị nhập kho theo công ty', 'group' => 'Quản lý đề nghị nhập kho']);
        Permission::create(['id' => 903, 'name' => 'Xem đề nghị nhập kho theo phòng ban', 'display_name' => 'Xem đề nghị nhập kho theo phòng ban', 'group' => 'Quản lý đề nghị nhập kho']);
        Permission::create(['id' => 904, 'name' => 'Xem đề nghị nhập kho theo bộ phận', 'display_name' => 'Xem đề nghị nhập kho theo bộ phận', 'group' => 'Quản lý đề nghị nhập kho']);

        // Quản lý phiếu nhập kho
        Permission::create(['id' => 905, 'name' => 'Xem phiếu nhập kho theo tổng công ty', 'display_name' => 'Xem phiếu nhập kho theo tổng công ty', 'group' => 'Quản lý phiếu nhập kho']);
        Permission::create(['id' => 906, 'name' => 'Xem phiếu nhập kho theo công ty', 'display_name' => 'Xem phiếu nhập kho theo công ty', 'group' => 'Quản lý phiếu nhập kho']);
        Permission::create(['id' => 907, 'name' => 'Xem phiếu nhập kho theo phòng ban', 'display_name' => 'Xem phiếu nhập kho theo phòng ban', 'group' => 'Quản lý phiếu nhập kho']);

        // Quản lý phiếu nhập hàng
        Permission::create(['id' => 908, 'name' => 'Xem phiếu nhập hàng theo tổng công ty', 'display_name' => 'Xem phiếu nhập hàng theo tổng công ty', 'group' => 'Quản lý phiếu nhập hàng']);
        Permission::create(['id' => 909, 'name' => 'Xem phiếu nhập hàng theo công ty', 'display_name' => 'Xem phiếu nhập hàng theo công ty', 'group' => 'Quản lý phiếu nhập hàng']);
        Permission::create(['id' => 910, 'name' => 'Xem phiếu nhập hàng theo phòng ban', 'display_name' => 'Xem phiếu nhập hàng theo phòng ban', 'group' => 'Quản lý phiếu nhập hàng']);

        // Quản lý đề nghị xuất kho
        Permission::create(['id' => 911, 'name' => 'Xem đề nghị xuất kho theo tổng công ty', 'display_name' => 'Xem đề nghị xuất kho theo tổng công ty', 'group' => 'Quản lý đề nghị xuất kho']);
        Permission::create(['id' => 912, 'name' => 'Xem đề nghị xuất kho theo công ty', 'display_name' => 'Xem đề nghị xuất kho theo công ty', 'group' => 'Quản lý đề nghị xuất kho']);
        Permission::create(['id' => 913, 'name' => 'Xem đề nghị xuất kho theo phòng ban', 'display_name' => 'Xem đề nghị xuất kho theo phòng ban', 'group' => 'Quản lý đề nghị xuất kho']);
        Permission::create(['id' => 914, 'name' => 'Xem đề nghị xuất kho theo bộ phận', 'display_name' => 'Xem đề nghị xuất kho theo bộ phận', 'group' => 'Quản lý đề nghị xuất kho']);

        // Quản lý phiếu xuất kho
        Permission::create(['id' => 915, 'name' => 'Xem phiếu xuất kho theo tổng công ty', 'display_name' => 'Xem phiếu xuất kho theo tổng công ty', 'group' => 'Quản lý phiếu xuất kho']);
        Permission::create(['id' => 916, 'name' => 'Xem phiếu xuất kho theo công ty', 'display_name' => 'Xem phiếu xuất kho theo công ty', 'group' => 'Quản lý phiếu xuất kho']);
        Permission::create(['id' => 917, 'name' => 'Xem phiếu xuất kho theo phòng ban', 'display_name' => 'Xem phiếu xuất kho theo phòng ban', 'group' => 'Quản lý phiếu xuất kho']);

        // Quản lý phiếu xuất hàng
        Permission::create(['id' => 918, 'name' => 'Xem phiếu xuất hàng theo tổng công ty', 'display_name' => 'Xem phiếu xuất hàng theo tổng công ty', 'group' => 'Quản lý phiếu xuất hàng']);
        Permission::create(['id' => 919, 'name' => 'Xem phiếu xuất hàng theo công ty', 'display_name' => 'Xem phiếu xuất hàng theo công ty', 'group' => 'Quản lý phiếu xuất hàng']);
        Permission::create(['id' => 920, 'name' => 'Xem phiếu xuất hàng theo phòng ban', 'display_name' => 'Xem phiếu xuất hàng theo phòng ban', 'group' => 'Quản lý phiếu xuất hàng']);

        // Quản lý hạch toán dịch vụ
        Permission::create(['id' => 921, 'name' => 'Xem hạch toán dịch vụ theo tổng công ty', 'display_name' => 'Xem hạch toán dịch vụ theo tổng công ty', 'group' => 'Quản lý hạch toán dịch vụ']);
        Permission::create(['id' => 922, 'name' => 'Xem hạch toán dịch vụ theo công ty', 'display_name' => 'Xem hạch toán dịch vụ theo công ty', 'group' => 'Quản lý hạch toán dịch vụ']);
        Permission::create(['id' => 923, 'name' => 'Xem hạch toán dịch vụ theo phòng ban', 'display_name' => 'Xem hạch toán dịch vụ theo phòng ban', 'group' => 'Quản lý hạch toán dịch vụ']);

        // Quản lý tổng hợp chi phí nhập khẩu
        Permission::create(['id' => 924, 'name' => 'Xem tổng hợp chi phí nhập khẩu theo tổng công ty', 'display_name' => 'Xem tổng hợp chi phí nhập khẩu theo tổng công ty', 'group' => 'Quản lý tổng hợp chi phí nhập khẩu']);
        Permission::create(['id' => 925, 'name' => 'Xem tổng hợp chi phí nhập khẩu theo công ty', 'display_name' => 'Xem tổng hợp chi phí nhập khẩu theo công ty', 'group' => 'Quản lý tổng hợp chi phí nhập khẩu']);
        Permission::create(['id' => 926, 'name' => 'Xem tổng hợp chi phí nhập khẩu theo phòng ban', 'display_name' => 'Xem tổng hợp chi phí nhập khẩu theo phòng ban', 'group' => 'Quản lý tổng hợp chi phí nhập khẩu']);

        // Quyết toán hoa hồng tháng
        Permission::create(['id' => 927, 'name' => 'Xem tất cả quyết toán hoa hồng tháng của tổng công ty', 'display_name' => 'Xem tất cả quyết toán hoa hồng tháng của tổng công ty', 'group' => 'Quyết toán hoa hồng tháng']);

        // Quyết toán hoa đồng qu
        Permission::create(['id' => 928, 'name' => 'Xem tất cả quyết toán hoa hồng quý của tổng công ty', 'display_name' => 'Xem tất cả quyết toán hoa hồng quý của tổng công ty', 'group' => 'Quyết toán hoa hồng quý']);

        // Quản lý tổng hợp giá vận chuyển
        Permission::create(['id' => 929, 'name' => 'Xem tổng hợp giá vận chuyển đề xuất theo tổng công ty', 'display_name' => 'Xem tổng hợp giá vận chuyển đề xuất theo tổng công ty', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 930, 'name' => 'Xem tổng hợp giá vận chuyển đề xuất theo công ty', 'display_name' => 'Xem tổng hợp giá vận chuyển đề xuất theo công ty', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 931, 'name' => 'Xem tổng hợp giá vận chuyển đề xuất theo phòng ban', 'display_name' => 'Xem tổng hợp giá vận chuyển đề xuất theo phòng ban', 'group' => 'Vận chuyển - bốc xếp']);

        // Quản lý yêu cầu duyệt hàng tạm
        Permission::create(['id' => 932, 'name' => 'Xem yêu cầu duyệt hàng tạm theo tổng công ty', 'display_name' => 'Xem yêu cầu duyệt hàng tạm theo tổng công ty', 'group' => 'Quản lý hàng hóa']);
        Permission::create(['id' => 933, 'name' => 'Xem yêu cầu duyệt hàng tạm theo công ty', 'display_name' => 'Xem yêu cầu duyệt hàng tạm theo công ty', 'group' => 'Quản lý hàng hóa']);
        Permission::create(['id' => 934, 'name' => 'Xem yêu cầu duyệt hàng tạm theo phòng ban', 'display_name' => 'Xem yêu cầu duyệt hàng tạm theo phòng ban', 'group' => 'Quản lý hàng hóa']);

        // Thêm xem hợp đồng bán đầu kỳ theo phòng ban
        Permission::create(['id' => 935, 'name' => 'Xem hợp đồng bán đầu kỳ theo phòng ban', 'display_name' => 'Xem hợp đồng bán đầu kỳ theo phòng ban', 'group' => 'Quản lý hợp đồng']);
        Permission::create(['id' => 936, 'name' => 'Xem hợp đồng bán đầu kỳ theo bộ phận', 'display_name' => 'Xem hợp đồng bán đầu kỳ theo bộ phận', 'group' => 'Quản lý hợp đồng']);

         // Kết chuyển chi phí phải trả
        Permission::create(['id' => 937, 'name' => 'Tạo kết chuyển chi phí phải trả', 'display_name' => 'Tạo kết chuyển chi phí phải trả', 'group' => 'Kết chuyển chi phí phải trả']);
        Permission::create(['id' => 938, 'name' => 'Xem kết chuyển chi phí phải trả theo tổng công ty', 'display_name' => 'Xem kết chuyển chi phí phải trả theo tổng công ty', 'group' => 'Kết chuyển chi phí phải trả']);
        Permission::create(['id' => 939, 'name' => 'Xem kết chuyển chi phí phải trả theo công ty', 'display_name' => 'Xem kết chuyển chi phí phải trả theo công ty', 'group' => 'Kết chuyển chi phí phải trả']);

        // Thêm xem hợp đồng mua đầu kỳ theo phòng ban
        Permission::create(['id' => 940, 'name' => 'Xem hợp đồng mua đầu kỳ theo phòng ban', 'display_name' => 'Xem hợp đồng mua đầu kỳ theo phòng ban', 'group' => 'Danh mục hợp đồng mua đầu kỳ']);
        Permission::create(['id' => 941, 'name' => 'Xem hợp đồng mua đầu kỳ theo bộ phận', 'display_name' => 'Xem hợp đồng mua đầu kỳ theo bộ phận', 'group' => 'Danh mục hợp đồng mua đầu kỳ']);

        // Quản lý quyền biên bản bàn giao nghiệm thu
        Permission::create(['id' => 942, 'name' => 'Xem biên bản bàn giao nghiệm thu theo tổng công ty', 'display_name' => 'Xem biên bản bàn giao nghiệm thu theo tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 943, 'name' => 'Xem biên bản bàn giao nghiệm thu theo công ty', 'display_name' => 'Xem biên bản bàn giao nghiệm thu theo công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 944, 'name' => 'Xem biên bản bàn giao nghiệm thu theo phòng ban', 'display_name' => 'Xem biên bản bàn giao nghiệm thu theo phòng ban', 'group' => 'Chăm sóc khách hàng']);

        // Quản l chuyến xe
        Permission::create(['id' => 945, 'name' => 'Xem chuyến xe theo tổng công ty', 'display_name' => 'Xem chuyến xe theo tổng công ty', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 946, 'name' => 'Xem chuyến xe theo công ty', 'display_name' => 'Xem chuyến xe theo công ty', 'group' => 'Vận chuyển - bốc xếp']);
        Permission::create(['id' => 947, 'name' => 'Xem chuyến xe theo phòng ban', 'display_name' => 'Xem chuyến xe theo phòng ban', 'group' => 'Vận chuyển - bốc xếp']);

        // Thêm xem hạch toán dịch vụ cân mua
        Permission::create(['id' => 948, 'name' => 'Xem hạch toán mua dịch vụ - theo tổng công ty', 'display_name' => 'Xem hạch toán mua dịch vụ - theo tổng công ty', 'group' => 'Yêu cầu hạch toán dịch vụ cần mua']);
        Permission::create(['id' => 949, 'name' => 'Xem hạch toán mua dịch vụ - theo công ty', 'display_name' => 'Xem hạch toán mua dịch vụ - theo công ty', 'group' => 'Yêu cầu hạch toán dịch vụ cần mua']);

        // Thêm quyền xem báo cáo danh sách khách hàng cần liên hệ chăm sóc
        Permission::create(['id' => 950, 'name' => 'Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo tổng công ty', 'display_name' => 'Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo tổng công ty', 'group' => 'Chăm sóc khách hàng']);
        Permission::create(['id' => 951, 'name' => 'Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo công ty', 'display_name' => 'Xem báo cáo danh sách khách hàng cần liên hệ chăm sóc - theo công ty', 'group' => 'Chăm sóc khách hàng']);

        // Quản lý hàng mượn
        Permission::create(['id' => 952, 'name' => 'Ban giám đốc duyệt hàng mượn', 'display_name' => 'Ban giám đốc duyệt hàng mượn', 'group' => 'Quản lý hàng mượn']);

        // Phân chia thị trường theo phòng
        Permission::create(['id' => 953, 'name' => 'Tạo thị trường theo phòng ban', 'display_name' => 'Tạo thị trường theo phòng ban', 'group' => 'Phân chia thị trường theo phòng']);
        Permission::create(['id' => 954, 'name' => 'Xem phân chia thị trường theo tổng công ty', 'display_name' => 'Xem phân chia thị trường theo tổng công ty', 'group' => 'Phân chia thị trường theo phòng']);
        Permission::create(['id' => 955, 'name' => 'Xem phân chia thị trường theo công ty', 'display_name' => 'Xem phân chia thị trường theo công ty', 'group' => 'Phân chia thị trường theo phòng']);

        // Phân chia thị trường theo nhân viên
        Permission::create(['id' => 956, 'name' => 'Tạo thị trường theo nhân viên', 'display_name' => 'Tạo thị trường theo nhân viên', 'group' => 'Phân chia thị trường theo nhân viên']);
        Permission::create(['id' => 957, 'name' => 'Xem phân chia thị trường nhân viên theo tổng công ty', 'display_name' => 'Xem phân chia thị trường nhân viên theo tổng công ty', 'group' => 'Phân chia thị trường theo nhân viên']);
        Permission::create(['id' => 958, 'name' => 'Xem phân chia thị trường nhân viên theo công ty', 'display_name' => 'Xem phân chia thị trường nhân viên theo công ty', 'group' => 'Phân chia thị trường theo nhân viên']);
        Permission::create(['id' => 959, 'name' => 'Xem phân chia thị trường nhân viên theo phòng ban', 'display_name' => 'Xem phân chia thị trường nhân viên theo phòng ban', 'group' => 'Phân chia thị trường theo nhân viên']);

        Permission::create(['id' => 960, 'name' => 'Xem danh sách mã màu', 'display_name' => 'Xem', 'group' => 'Quản lý mã màu']);
        Permission::create(['id' => 961, 'name' => 'Thêm mã màu', 'display_name' => 'Thêm', 'group' => 'Quản lý mã màu']);
        Permission::create(['id' => 962, 'name' => 'Sửa mã màu', 'display_name' => 'Sửa', 'group' => 'Quản lý mã màu']);
        Permission::create(['id' => 963, 'name' => 'Xóa mã màu', 'display_name' => 'Xóa', 'group' => 'Quản lý mã màu']);

        Permission::create(['id' => 964, 'name' => 'Tạo yêu cầu thiết kế', 'display_name' => 'Tạo yêu cầu thiết kế', 'group' => 'Yêu cầu thiết kế']);
        Permission::create(['id' => 965, 'name' => 'Duyệt yêu cầu thiết kế', 'display_name' => 'Duyệt yêu cầu thiết kế', 'group' => 'Yêu cầu thiết kế']);
        Permission::create(['id' => 966, 'name' => 'Xem phiếu yêu cầu thiết kế sản xuất theo tổng công ty', 'display_name' => 'Xem phiếu theo tổng công ty', 'group' => 'Yêu cầu thiết kế']);
        Permission::create(['id' => 967, 'name' => 'Xem phiếu yêu cầu thiết kế sản xuất theo công ty', 'display_name' => 'Xem phiếu theo công ty', 'group' => 'Yêu cầu thiết kế']);
        Permission::create(['id' => 968, 'name' => 'Xem phiếu yêu cầu thiết kế sản xuất theo phòng ban', 'display_name' => 'Xem phiếu theo phòng ban', 'group' => 'Yêu cầu thiết kế']);
        Permission::create(['id' => 969, 'name' => 'Xem phiếu yêu cầu thiết kế sản xuất theo bộ phận', 'display_name' => 'Xem phiếu theo bộ phận', 'group' => 'Yêu cầu thiết kế']);

        Permission::create(['id' => 970, 'name' => 'Tạo yêu cầu sản xuất', 'display_name' => 'Tạo yêu cầu sản xuất', 'group' => 'Yêu cầu sản xuất']);
        Permission::create(['id' => 971, 'name' => 'Xem phiếu yêu cầu sản xuất theo tổng công ty', 'display_name' => 'Xem phiếu theo tổng công ty', 'group' => 'Yêu cầu sản xuất']);
        Permission::create(['id' => 972, 'name' => 'Xem phiếu yêu cầu sản xuất theo công ty', 'display_name' => 'Xem phiếu theo công ty', 'group' => 'Yêu cầu sản xuất']);
        Permission::create(['id' => 973, 'name' => 'Xem phiếu yêu cầu sản xuất theo phòng ban', 'display_name' => 'Xem phiếu theo phòng ban', 'group' => 'Yêu cầu sản xuất']);
        Permission::create(['id' => 974, 'name' => 'Xem phiếu yêu cầu sản xuất theo bộ phận', 'display_name' => 'Xem phiếu theo bộ phận', 'group' => 'Yêu cầu sản xuất']);

        // Tính thưởng theo kết quả kinh doanh
        Permission::create(['id' => 975, 'name' => 'Xem phiếu tính thưởng kinh doanh theo tổng công ty', 'display_name' => 'Xem phiếu tính thưởng kinh doanh theo tổng công ty', 'group' => 'Kế toán']);
        Permission::create(['id' => 976, 'name' => 'Xem phiếu tính thưởng kinh doanh theo công ty', 'display_name' => 'Xem phiếu tính thưởng kinh doanh theo công ty', 'group' => 'Kế toán']);

        Permission::create(['id' => 978, 'name' => 'Xem báo cáo luân chuyển hàng hóa theo tổng công ty', 'display_name' => 'Xem báo cáo luân chuyển hàng hóa theo tổng công ty', 'group' => 'Báo cáo mua hàng']);

        Permission::create(['id' => 979, 'name' => 'Xem báo cáo luân chuyển hàng hóa theo công ty', 'display_name' => 'Xem báo cáo luân chuyển hàng hóa theo công ty', 'group' => 'Báo cáo mua hàng']);

        Permission::create(['id' => 980, 'name' => 'Duyệt phiếu phân chia thị trường theo nhân viên', 'display_name' => 'Duyệt phiếu phân chia thị trường theo nhân viên', 'group' => 'Phân chia thị trường theo nhân viên']);


    }
}
