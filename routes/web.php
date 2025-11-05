<?php

Auth::routes();
Route::get('/', 'HomeController@index')->middleware('auth');

Route::get('dang-xuat','Auth\LoginController@logout')->name('logout');

Route::post('dang-nhap','Auth\LoginController@postLogin')->name('dangnhap');

Route::group(['prefix' => 'admin/location'], function () {
    Route::get('/getLocationDetails', 'Common\LocationController@getLocationDetails')->name('getLocationDetails');
    Route::get('/nations/{id}/provinces', 'Common\LocationController@getProvinces')->name('nationGetProvinces');
    Route::get('/provinces/{id}/districts', 'Common\LocationController@getDistricts')->name('provinceGetDistricts');
    Route::get('/districts/{id}/wards', 'Common\LocationController@getWards')->name('districtGetWards');
    Route::get('/wards/{id}/hamlets', 'Common\LocationController@getHamlets')->name('wardGetHamlets');
});

Route::group(['prefix' => 'hrm'], function () {
        Route::get('wr_import_results/{id}/apiShow', 'Customercare\WrImportResultsController@apiShow');
        Route::get('wr_assign_tasks/{id}/apiShow', 'Customercare\WrAssignTasksController@apiShow');
        Route::post('wr_import_results', 'Customercare\WrImportResultsController@apiStore');
        Route::post('wr_import_results/{id}', 'Customercare\WrImportResultsController@apiUpdate');
});

Route::group(['prefix' => 'admin', 'middleware' => 'userLogin'], function () {
    Route::get('/{id}/update-data','HomeController@updateData');
    Route::get('/repair-data','HomeController@RepairDataWarehouse');
    Route::get('/test-mail','HomeController@testMail');
    Route::get('/{id}/remove-quotation','HomeController@removeQuotation');
    Route::get('/home', 'HomeController@index')->name('home');
    Route::get('/topSale', 'HomeController@getTopSale')->name('getTopSale');
    Route::get('/topProduct', 'HomeController@getTopProduct')->name('getTopProduct');
    Route::get('/saleByYear', 'HomeController@saleByYear')->name('saleByYear');
    Route::get('/approveList', 'HomeController@approveList')->name('approveList');
    Route::get('refresh-csrf', 'HomeController@refreshCsrf')->name('csrf.refresh');
    Route::get('/select-company/{id}', 'HomeController@selectCompany')->name('selectCompany');

    Route::get('logs', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index']);

    Route::group(['prefix' => 'run_support_accounting'], function() {
        Route::get('form','RunSupportAccountingController@form')->name('run_support_accounting.form');
        Route::post('run','RunSupportAccountingController@run')->name('run_support_accounting.run');
    });
    Route::group(['prefix' => 'systems'], function() {
        Route::get('list-bill-accounting','SystemController@listBillAccounting')->name('system.listBillAccounting');
        Route::get('list-bill-searchData','SystemController@listBillSearchData')->name('system.listBillSearchData');
    });

    // Quản lý mật khẩu cá nhân
    Route::group(['prefix' => 'profile'], function() {
        Route::get('update-pass','Auth\ResetPasswordController@changePass')->name('changePass');
        Route::post('update-pass','Auth\ResetPasswordController@updatePass')->name('updatePass');
        Route::get('changeProfileInfo','Common\EmployeesController@changeProfileInfo')->name('changeProfileInfo');
        Route::post('updateProfileInfo','Common\EmployeesController@updateProfileInfo')->name('updateProfileInfo');
    });

    Route::group(['prefix' => 'groups'], function() {
        Route::get('/', 'Sale\GroupsController@index')->name('groupIndex')->middleware('checkPermission:Xem nhóm');
        Route::get('/create', 'Sale\GroupsController@create')->name('groupCreate')->middleware('checkPermission:Thêm nhóm');
		    Route::post('/', 'Sale\GroupsController@store')->name('groupStore')->middleware('checkPermission:Thêm nhóm');
		    Route::post('/fast','Sale\GroupsController@fastStore')->name('groupFastStore')->middleware('checkPermission:Thêm nhóm');
        Route::get('/{id}/edit', 'Sale\GroupsController@edit')->name('groupEdit')->middleware('checkPermission:Sửa nhóm');
        Route::put('/{id}', 'Sale\GroupsController@update')->name('groupUpdate')->middleware('checkPermission:Sửa nhóm');
        Route::get('/{id}/delete', 'Sale\GroupsController@delete')->name('groupDelete')->middleware('checkPermission:Xóa nhóm');
        Route::get('/searchData', 'Sale\GroupsController@searchData')->name('groups.searchData')->middleware('checkPermission:Xem nhóm');
        Route::get('/exportExcel', 'Sale\GroupsController@exportExcel')->name('groups.exportExcel')->middleware('checkPermission:Xem nhóm');
        Route::get('/exportCSV', 'Sale\GroupsController@exportCSV')->name('groups.exportCSV')->middleware('checkPermission:Xem nhóm');
        Route::get('/exportPDF', 'Sale\GroupsController@exportPDF')->name('groups.exportPDF')->middleware('checkPermission:Xem nhóm');
        Route::post('/importExcel', 'Sale\GroupsController@importExcel')->name('groups.importExcel')->middleware('checkPermission:Thêm nhóm');
    });

    // pi-groups
    Route::group(['prefix' => 'pi-groups'], function() {
        Route::get('/', 'Sale\ProductInfo\GroupsController@index')->name('pi-groups.groupIndex')->middleware('checkPermission:Xem nhóm');
        Route::get('/create', 'Sale\ProductInfo\GroupsController@create')->name('pi-groups.groupCreate')->middleware('checkPermission:Thêm nhóm');
        Route::post('/', 'Sale\ProductInfo\GroupsController@store')->name('pi-groups.groupStore')->middleware('checkPermission:Thêm nhóm');
        Route::post('/fast','Sale\ProductInfo\GroupsController@fastStore')->name('pi-groups.groupFastStore')->middleware('checkPermission:Thêm nhóm');
        Route::get('/{id}/edit', 'Sale\ProductInfo\GroupsController@edit')->name('pi-groups.groupEdit')->middleware('checkPermission:Sửa nhóm');
        Route::put('/{id}', 'Sale\ProductInfo\GroupsController@update')->name('pi-groups.groupUpdate')->middleware('checkPermission:Sửa nhóm');
        Route::get('/{id}/delete', 'Sale\ProductInfo\GroupsController@delete')->name('pi-groups.groupDelete')->middleware('checkPermission:Xóa nhóm');
        Route::get('/searchData', 'Sale\ProductInfo\GroupsController@searchData')->name('pi-groups.searchData')->middleware('checkPermission:Xem nhóm');
        Route::get('/exportExcel', 'Sale\ProductInfo\GroupsController@exportExcel')->name('pi-groups.exportExcel')->middleware('checkPermission:Xem nhóm');
        Route::get('/exportCSV', 'Sale\ProductInfo\GroupsController@exportCSV')->name('pi-groups.exportCSV')->middleware('checkPermission:Xem nhóm');
        Route::get('/exportPDF', 'Sale\ProductInfo\GroupsController@exportPDF')->name('pi-groups.exportPDF')->middleware('checkPermission:Xem nhóm');
        Route::post('/importExcel', 'Sale\ProductInfo\GroupsController@importExcel')->name('pi-groups.importExcel')->middleware('checkPermission:Thêm nhóm');
    });

    //    Route phần quản lý xuất xứ hàng hóa
    Route::group(['prefix' => 'origins'], function() {
        Route::get('/', 'Sale\OriginsController@index')->name('originIndex')->middleware('checkPermission:Xem xuất xứ');
        Route::get('/getAll','Sale\OriginsController@getAll')->name('originGetAll')->middleware('checkPermission:Xem xuất xứ');
        Route::get('/create', 'Sale\OriginsController@create')->name('originCreate')->middleware('checkPermission:Thêm xuất xứ');
		Route::post('/', 'Sale\OriginsController@store')->name('originStore')->middleware('checkPermission:Thêm xuất xứ');
		Route::post('/fast','Sale\OriginsController@fastStore')->name('originFastStore')->middleware('checkPermission:Thêm xuất xứ');
        Route::get('/{id}/edit', 'Sale\OriginsController@edit')->name('originEdit')->middleware('checkPermission:Sửa xuất xứ');
        Route::put('/{id}', 'Sale\OriginsController@update')->name('originUpdate')->middleware('checkPermission:Sửa xuất xứ');
        Route::get('/{id}/delete', 'Sale\OriginsController@delete')->name('originDelete')->middleware('checkPermission:Xóa xuất xứ');
        Route::get('/searchData', 'Sale\OriginsController@searchData')->name('origins.searchData')->middleware('checkPermission:Xem xuất xứ');
        Route::get('/exportExcel', 'Sale\OriginsController@exportExcel')->name('origins.exportExcel')->middleware('checkPermission:Xem xuất xứ');
        Route::get('/exportCSV', 'Sale\OriginsController@exportCSV')->name('origins.exportCSV')->middleware('checkPermission:Xem xuất xứ');
        Route::get('/exportPDF', 'Sale\OriginsController@exportPDF')->name('origins.exportPDF')->middleware('checkPermission:Xem xuất xứ');
    });

    //  pi origin
    Route::group(['prefix' => 'pi-origins'], function() {
        Route::get('/', 'Sale\ProductInfo\OriginsController@index')->name('pi-origins.originIndex')->middleware('checkPermission:Xem xuất xứ');
        Route::get('/getAll','Sale\ProductInfo\OriginsController@getAll')->name('pi-origins.originGetAll')->middleware('checkPermission:Xem xuất xứ');
        Route::get('/create', 'Sale\ProductInfo\OriginsController@create')->name('pi-origins.originCreate')->middleware('checkPermission:Thêm xuất xứ');
        Route::post('/', 'Sale\ProductInfo\OriginsController@store')->name('pi-origins.originStore')->middleware('checkPermission:Thêm xuất xứ');
        Route::post('/fast','Sale\ProductInfo\OriginsController@fastStore')->name('pi-origins.originFastStore')->middleware('checkPermission:Thêm xuất xứ');
        Route::get('/{id}/edit', 'Sale\ProductInfo\OriginsController@edit')->name('pi-origins.originEdit')->middleware('checkPermission:Sửa xuất xứ');
        Route::put('/{id}', 'Sale\ProductInfo\OriginsController@update')->name('pi-origins.originUpdate')->middleware('checkPermission:Sửa xuất xứ');
        Route::get('/{id}/delete', 'Sale\ProductInfo\OriginsController@delete')->name('pi-origins.originDelete')->middleware('checkPermission:Xóa xuất xứ');
        Route::get('/searchData', 'Sale\ProductInfo\OriginsController@searchData')->name('pi-origins.searchData')->middleware('checkPermission:Xem xuất xứ');
        Route::get('/exportExcel', 'Sale\ProductInfo\OriginsController@exportExcel')->name('pi-origins.exportExcel')->middleware('checkPermission:Xem xuất xứ');
        Route::get('/exportCSV', 'Sale\ProductInfo\OriginsController@exportCSV')->name('pi-origins.exportCSV')->middleware('checkPermission:Xem xuất xứ');
        Route::get('/exportPDF', 'Sale\ProductInfo\OriginsController@exportPDF')->name('pi-origins.exportPDF')->middleware('checkPermission:Xem xuất xứ');
    });

    //    Route phần quản lý hãng sản xuất hàng hóa
    Route::group(['prefix' => 'manufactures'], function() {
        Route::get('/', 'Sale\ManufacturesController@index')->name('manufacIndex')->middleware('checkPermission:Xem hãng sản xuất');
        Route::get('/getAll','Sale\ManufacturesController@getAll')->name('manufactureGetAll')->middleware('checkPermission:Xem hãng sản xuất');
        Route::get('/create', 'Sale\ManufacturesController@create')->name('manufacCreate')->middleware('checkPermission:Thêm hãng sản xuất');
		Route::post('/', 'Sale\ManufacturesController@store')->name('manufacStore')->middleware('checkPermission:Thêm hãng sản xuất');
		Route::post('/fast','Sale\ManufacturesController@fastStore')->name('manufacFastStore')->middleware('checkPermission:Thêm hãng sản xuất');
        Route::get('/{id}/edit', 'Sale\ManufacturesController@edit')->name('manufacEdit')->middleware('checkPermission:Sửa hãng sản xuất');
        Route::post('/{id}/update', 'Sale\ManufacturesController@update')->name('manufacUpdate')->middleware('checkPermission:Sửa hãng sản xuất');
        Route::get('/{id}/delete', 'Sale\ManufacturesController@delete')->name('manufacDelete')->middleware('checkPermission:Xóa hãng sản xuất');
        Route::get('/searchData', 'Sale\ManufacturesController@searchData')->name('manufactures.searchData')->middleware('checkPermission:Xem hãng sản xuất');
        Route::get('/exportExcel', 'Sale\ManufacturesController@exportExcel')->name('manufactures.exportExcel')->middleware('checkPermission:Xem hãng sản xuất');
        Route::get('/exportCSV', 'Sale\ManufacturesController@exportCSV')->name('manufactures.exportCSV')->middleware('checkPermission:Xem hãng sản xuất');
        Route::get('/exportPDF', 'Sale\ManufacturesController@exportPDF')->name('manufactures.exportPDF')->middleware('checkPermission:Xem hãng sản xuất');
        Route::post('/importExcel', 'Sale\ManufacturesController@importExcel')->name('manufactures.importExcel')->middleware('checkPermission:Thêm hãng sản xuất');
        Route::get('/{id}/getBuyer','Sale\ManufacturesController@getBuyer')->name('Manufacture.getBuyer');
		Route::get('/{id}/getDeputy','Sale\ManufacturesController@getDeputy')->name('Manufacture.getDeputy');

		Route::get('/{id}/kpiOrder','Sale\ManufacturesController@kpiOrder')->name('Manufacture.kpiOrder');
		Route::get('/{id}/kpiOrder/searchData','Sale\ManufacturesController@kpiOrderSearchData')->name('Manufacture.kpiOrder.searchData');
		Route::post('{id}/kpiOrder/update','Sale\ManufacturesController@kpiOrderUpdate')->name('Manufacture.kpiOrder.update');

        Route::get('/{id}/kpiSale','Sale\ManufacturesController@kpiSale')->name('Manufacture.kpiSale');
		Route::get('/{id}/kpiSale/searchData','Sale\ManufacturesController@kpiSaleSearchData')->name('Manufacture.kpiSale.searchData');
		Route::post('{id}/kpiSale/update','Sale\ManufacturesController@kpiSaleUpdate')->name('Manufacture.kpiSale.update');

        Route::get('/{id}/configEmployee','Sale\ManufacturesController@configEmployee')->name('Manufacture.configEmployee');
		Route::get('/{id}/configEmployee/searchData','Sale\ManufacturesController@configEmployeeSearchData')->name('Manufacture.configEmployee.searchData');
		Route::post('{id}/configEmployee/update','Sale\ManufacturesController@configEmployeeUpdate')->name('Manufacture.configEmployee.update');
    });

    //  pi - manufacture
    Route::group(['prefix' => 'pi-manufactures'], function() {
        Route::get('/', 'Sale\ProductInfo\ManufactureController@index')->name('pi-manufactures.index')->middleware('checkPermission:Xem hãng sản xuất');
        Route::get('/getAll','Sale\ProductInfo\ManufactureController@getAll')->name('pi-manufactures.getAll')->middleware('checkPermission:Xem hãng sản xuất');
        Route::get('/create', 'Sale\ProductInfo\ManufactureController@create')->name('pi-manufactures.create')->middleware('checkPermission:Thêm hãng sản xuất');
        Route::post('/', 'Sale\ProductInfo\ManufactureController@store')->name('pi-manufactures.store')->middleware('checkPermission:Thêm hãng sản xuất');
        Route::post('/fast','Sale\ProductInfo\ManufactureController@fastStore')->name('pi-manufactures.fastStore')->middleware('checkPermission:Thêm hãng sản xuất');
        Route::get('/{id}/edit', 'Sale\ProductInfo\ManufactureController@edit')->name('pi-manufactures.edit')->middleware('checkPermission:Sửa hãng sản xuất');
        Route::post('/{id}/update', 'Sale\ProductInfo\ManufactureController@update')->name('pi-manufactures.update')->middleware('checkPermission:Sửa hãng sản xuất');
        Route::get('/{id}/delete', 'Sale\ProductInfo\ManufactureController@delete')->name('pi-manufactures.delete')->middleware('checkPermission:Xóa hãng sản xuất');
        Route::get('/searchData', 'Sale\ProductInfo\ManufactureController@searchData')->name('pi-manufactures.searchData')->middleware('checkPermission:Xem hãng sản xuất');
        Route::get('/exportExcel', 'Sale\ProductInfo\ManufactureController@exportExcel')->name('pi-manufactures.exportExcel')->middleware('checkPermission:Xem hãng sản xuất');
        Route::get('/exportCSV', 'Sale\ProductInfo\ManufactureController@exportCSV')->name('pi-manufactures.exportCSV')->middleware('checkPermission:Xem hãng sản xuất');
        Route::get('/exportPDF', 'Sale\ProductInfo\ManufactureController@exportPDF')->name('pi-manufactures.exportPDF')->middleware('checkPermission:Xem hãng sản xuất');
        Route::post('/importExcel', 'Sale\ProductInfo\ManufactureController@importExcel')->name('pi-manufactures.importExcel')->middleware('checkPermission:Thêm hãng sản xuất');
        Route::get('/{id}/getBuyer','Sale\ProductInfo\ManufactureController@getBuyer')->name('pi-manufactures.getBuyer');
        Route::get('/{id}/getDeputy','Sale\ProductInfo\ManufactureController@getDeputy')->name('pi-manufactures.getDeputy');
    });

    // Quản lý danh mục hàng hóa
    Route::group(['prefix' => 'categories'], function () {
		Route::get('/', 'Common\CategoriesController@index')->name('categoryIndex')->middleware('checkPermission:Xem danh mục');
		Route::get('/create', 'Common\CategoriesController@create')->name('categoryCreate')->middleware('checkPermission:Thêm danh mục');
		Route::post('/', 'Common\CategoriesController@store')->name('categoryStore')->middleware('checkPermission:Thêm danh mục');
		Route::get('/{id}/edit', 'Common\CategoriesController@edit')->name('categoryEdit')->middleware('checkPermission:Sửa danh mục');
		Route::put('/{id}', 'Common\CategoriesController@update')->name('categoryUpdate')->middleware('checkPermission:Sửa danh mục');
		Route::get('/{id}/delete', 'Common\CategoriesController@delete')->name('categoryDelete')->middleware('checkPermission:Xóa danh mục');
        Route::get('/searchData', 'Common\CategoriesController@searchData')->name('categories.searchData')->middleware('checkPermission:Xem danh mục');
        Route::get('/getChildren', 'Common\CategoriesController@getChildren')->name('categories.getChildren')->middleware('checkPermission:Xem danh mục');
		Route::get('/exportExcel', 'Common\CategoriesController@exportExcel')->name('categories.exportExcel')->middleware('checkPermission:Xem danh mục');
		Route::get('/exportCSV', 'Common\CategoriesController@exportCSV')->name('categories.exportCSV')->middleware('checkPermission:Xem danh mục');
        Route::get('/exportPDF', 'Common\CategoriesController@exportPDF')->name('categories.exportPDF')->middleware('checkPermission:Xem danh mục');
        Route::post('/importExcel', 'Common\CategoriesController@importExcel')->name('categories.importExcel')->middleware('checkPermission:Thêm danh mục');
        Route::get('/search', 'Common\CategoriesController@search')->name('categories.search')->middleware('checkPermission:Xem danh mục');
	});

    // Quản lý thương hiệu
    Route::group(['prefix' => 'brands'], function () {
        Route::get('/', 'Sale\BrandsController@index')->name('brandList')->middleware('checkPermission:Xem thương hiệu');
        Route::get('/getAll','Sale\BrandsController@getAll')->name('brandGetAll')->middleware('checkPermission:Xem thương hiệu');
        Route::get('/create','Sale\BrandsController@create')->name('brandCreate')->middleware('checkPermission:Thêm thương hiệu');
		Route::post('/','Sale\BrandsController@store')->name('brandStore')->middleware('checkPermission:Thêm thương hiệu');
		Route::post('/fast','Sale\BrandsController@fastStore')->name('brandFastStore')->middleware('checkPermission:Thêm thương hiệu');
        Route::get('/{id}/edit','Sale\BrandsController@edit')->name('brandEdit')->middleware('checkPermission:Sửa thương hiệu');
        Route::put('/{id}', 'Sale\BrandsController@update')->name('brandUpdate')->middleware('checkPermission:Sửa thương hiệu');
        Route::get('/delete/{id}', 'Sale\BrandsController@delete')->name('brandDelete')->middleware('checkPermission:Xóa thương hiệu');
        Route::get('/searchData', 'Sale\BrandsController@searchData')->name('brands.searchData')->middleware('checkPermission:Xem thương hiệu');
        Route::get('/exportExcel', 'Sale\BrandsController@exportExcel')->name('brands.exportExcel')->middleware('checkPermission:Xem thương hiệu');
        Route::get('/exportCSV', 'Sale\BrandsController@exportCSV')->name('brands.exportCSV')->middleware('checkPermission:Xem thương hiệu');
        Route::get('/exportPDF', 'Sale\BrandsController@exportPDF')->name('brands.exportPDF')->middleware('checkPermission:Xem thương hiệu');
        Route::post('/importExcel', 'Sale\BrandsController@importExcel')->name('brands.importExcel')->middleware('checkPermission:Thêm thương hiệu');
    });

    // pi brands
    Route::group(['prefix' => 'pi-brands'], function () {
        Route::get('/', 'Sale\ProductInfo\BrandsController@index')->name('pi-brands.brandList')->middleware('checkPermission:Xem thương hiệu');
        Route::get('/getAll','Sale\ProductInfo\BrandsController@getAll')->name('pi-brands.brandGetAll')->middleware('checkPermission:Xem thương hiệu');
        Route::get('/create','Sale\ProductInfo\BrandsController@create')->name('pi-brands.brandCreate')->middleware('checkPermission:Thêm thương hiệu');
        Route::post('/','Sale\ProductInfo\BrandsController@store')->name('pi-brands.brandStore')->middleware('checkPermission:Thêm thương hiệu');
        Route::post('/fast','Sale\ProductInfo\BrandsController@fastStore')->name('pi-brands.brandFastStore')->middleware('checkPermission:Thêm thương hiệu');
        Route::get('/{id}/edit','Sale\ProductInfo\BrandsController@edit')->name('pi-brands.brandEdit')->middleware('checkPermission:Sửa thương hiệu');
        Route::put('/{id}', 'Sale\ProductInfo\BrandsController@update')->name('pi-brands.brandUpdate')->middleware('checkPermission:Sửa thương hiệu');
        Route::get('/delete/{id}', 'Sale\ProductInfo\BrandsController@delete')->name('pi-brands.brandDelete')->middleware('checkPermission:Xóa thương hiệu');
        Route::get('/searchData', 'Sale\ProductInfo\BrandsController@searchData')->name('pi-brands.searchData')->middleware('checkPermission:Xem thương hiệu');
        Route::get('/exportExcel', 'Sale\ProductInfo\BrandsController@exportExcel')->name('pi-brands.exportExcel')->middleware('checkPermission:Xem thương hiệu');
        Route::get('/exportCSV', 'Sale\ProductInfo\BrandsController@exportCSV')->name('pi-brands.exportCSV')->middleware('checkPermission:Xem thương hiệu');
        Route::get('/exportPDF', 'Sale\ProductInfo\BrandsController@exportPDF')->name('pi-brands.exportPDF')->middleware('checkPermission:Xem thương hiệu');
        Route::post('/importExcel', 'Sale\ProductInfo\BrandsController@importExcel')->name('pi-brands.importExcel')->middleware('checkPermission:Thêm thương hiệu');
    });

    //    Route phần quản lý đơn vị hàng hóa
    Route::group(['prefix' => 'units'], function() {
        Route::get('/', 'Sale\UnitsController@index')->name('unitIndex')->middleware('checkPermission:Xem đơn vị');
        Route::get('/create', 'Sale\UnitsController@create')->name('unitCreate')->middleware('checkPermission:Thêm đơn vị');
		Route::post('/', 'Sale\UnitsController@store')->name('unitStore')->middleware('checkPermission:Thêm đơn vị');
		Route::post('/fast','Sale\UnitsController@fastStore')->name('unitFastStore')->middleware('checkPermission:Thêm đơn vị');
        Route::get('/{id}/edit', 'Sale\UnitsController@edit')->name('unitEdit')->middleware('checkPermission:Sửa đơn vị');
        Route::put('/{id}', 'Sale\UnitsController@update')->name('unitUpdate')->middleware('checkPermission:Sửa đơn vị');
        Route::get('/{id}/delete', 'Sale\UnitsController@delete')->name('unitDelete')->middleware('checkPermission:Xóa đơn vị');
        Route::get('/searchData', 'Sale\UnitsController@searchData')->name('units.searchData')->middleware('checkPermission:Xem đơn vị');
        Route::get('/exportExcel', 'Sale\UnitsController@exportExcel')->name('units.exportExcel')->middleware('checkPermission:Xem đơn vị');
        Route::get('/exportCSV', 'Sale\UnitsController@exportCSV')->name('units.exportCSV')->middleware('checkPermission:Xem đơn vị');
        Route::get('/exportPDF', 'Sale\UnitsController@exportPDF')->name('units.exportPDF')->middleware('checkPermission:Xem đơn vị');
        Route::post('/importExcel', 'Sale\UnitsController@importExcel')->name('units.importExcel')->middleware('checkPermission:Thêm đơn vị');
        Route::post('/{id}/updateEnglishName', 'Sale\UnitsController@updateEnglishName')->name('unit.updateEnglishName')->middleware('checkPermission:Tổng hợp đặt hàng');
    });

    // pi - units
    Route::group(['prefix' => 'pi-units'], function() {
        Route::get('/', 'Sale\ProductInfo\UnitsController@index')->name('pi-units.unitIndex')->middleware('checkPermission:Xem đơn vị');
        Route::get('/create', 'Sale\ProductInfo\UnitsController@create')->name('pi-units.unitCreate')->middleware('checkPermission:Thêm đơn vị');
        Route::post('/', 'Sale\ProductInfo\UnitsController@store')->name('pi-units.unitStore')->middleware('checkPermission:Thêm đơn vị');
        Route::post('/fast','Sale\ProductInfo\UnitsController@fastStore')->name('pi-units.unitFastStore')->middleware('checkPermission:Thêm đơn vị');
        Route::get('/{id}/edit', 'Sale\ProductInfo\UnitsController@edit')->name('pi-units.unitEdit')->middleware('checkPermission:Sửa đơn vị');
        Route::put('/{id}', 'Sale\ProductInfo\UnitsController@update')->name('pi-units.unitUpdate')->middleware('checkPermission:Sửa đơn vị');
        Route::get('/{id}/delete', 'Sale\ProductInfo\UnitsController@delete')->name('pi-units.unitDelete')->middleware('checkPermission:Xóa đơn vị');
        Route::get('/searchData', 'Sale\ProductInfo\UnitsController@searchData')->name('pi-units.searchData')->middleware('checkPermission:Xem đơn vị');
        Route::get('/exportExcel', 'Sale\ProductInfo\UnitsController@exportExcel')->name('pi-units.exportExcel')->middleware('checkPermission:Xem đơn vị');
        Route::get('/exportCSV', 'Sale\ProductInfo\UnitsController@exportCSV')->name('pi-units.exportCSV')->middleware('checkPermission:Xem đơn vị');
        Route::get('/exportPDF', 'Sale\ProductInfo\UnitsController@exportPDF')->name('pi-units.exportPDF')->middleware('checkPermission:Xem đơn vị');
        Route::post('/importExcel', 'Sale\ProductInfo\UnitsController@importExcel')->name('pi-units.importExcel')->middleware('checkPermission:Thêm đơn vị');
        Route::post('/{id}/updateEnglishName', 'Sale\ProductInfo\UnitsController@updateEnglishName')->name('pi-units.updateEnglishName')->middleware('checkPermission:Tổng hợp đặt hàng');
    });

    // Quản lý thuộc tính
    Route::group(['prefix' => 'attributes'], function () {
		Route::get('/', 'Sale\AttributesController@index')->name('attributeIndex')->middleware('checkPermission:Xem thuộc tính');
		Route::get('/create', 'Sale\AttributesController@create')->name('attributeCreate')->middleware('checkPermission:Thêm thuộc tính');
		Route::post('/', 'Sale\AttributesController@store')->name('attributeStore')->middleware('checkPermission:Thêm thuộc tính');
		Route::get('/{id}/edit', 'Sale\AttributesController@edit')->name('attributeEdit')->middleware('checkPermission:Sửa thuộc tính');
		Route::put('/{id}', 'Sale\AttributesController@update')->name('attributeUpdate')->middleware('checkPermission:Sửa thuộc tính');
		Route::get('/byGroup/{groupId}', 'Sale\AttributesController@getByGroupId')->name('attributeGetByGroup');
		Route::get('/{id}/delete', 'Sale\AttributesController@delete')->name('attributeDelete')->middleware('checkPermission:Xóa thuộc tính');
		Route::get('/searchData', 'Sale\AttributesController@searchData')->name('attributes.searchData')->middleware('checkPermission:Xem thuộc tính');
		Route::get('/exportExcel', 'Sale\AttributesController@exportExcel')->name('attributes.exportExcel')->middleware('checkPermission:Xem thuộc tính');
		Route::get('/exportCSV', 'Sale\AttributesController@exportCSV')->name('attributes.exportCSV')->middleware('checkPermission:Xem thuộc tính');
        Route::get('/exportPDF', 'Sale\AttributesController@exportPDF')->name('attributes.exportPDF')->middleware('checkPermission:Xem thuộc tính');
        Route::post('/importExcel', 'Sale\AttributesController@importExcel')->name('attributes.importExcel')->middleware('checkPermission:Thêm thuộc tính');
    });

    // pi attributes
    Route::group(['prefix' => 'pi-attributes'], function () {
        Route::get('/', 'Sale\ProductInfo\AttributesController@index')->name('pi-attributes.attributeIndex')->middleware('checkPermission:Xem thuộc tính');
        Route::get('/create', 'Sale\ProductInfo\AttributesController@create')->name('pi-attributes.attributeCreate')->middleware('checkPermission:Thêm thuộc tính');
        Route::post('/', 'Sale\ProductInfo\AttributesController@store')->name('pi-attributes.attributeStore')->middleware('checkPermission:Thêm thuộc tính');
        Route::get('/{id}/edit', 'Sale\ProductInfo\AttributesController@edit')->name('pi-attributes.attributeEdit')->middleware('checkPermission:Sửa thuộc tính');
        Route::put('/{id}', 'Sale\ProductInfo\AttributesController@update')->name('pi-attributes.attributeUpdate')->middleware('checkPermission:Sửa thuộc tính');
        Route::get('/byGroup/{groupId}', 'Sale\ProductInfo\AttributesController@getByGroupId')->name('pi-attributes.attributeGetByGroup');
        Route::get('/{id}/delete', 'Sale\ProductInfo\AttributesController@delete')->name('pi-attributes.attributeDelete')->middleware('checkPermission:Xóa thuộc tính');
        Route::get('/searchData', 'Sale\ProductInfo\AttributesController@searchData')->name('pi-attributes.searchData')->middleware('checkPermission:Xem thuộc tính');
        Route::get('/exportExcel', 'Sale\ProductInfo\AttributesController@exportExcel')->name('pi-attributes.exportExcel')->middleware('checkPermission:Xem thuộc tính');
        Route::get('/exportCSV', 'Sale\ProductInfo\AttributesController@exportCSV')->name('pi-attributes.exportCSV')->middleware('checkPermission:Xem thuộc tính');
        Route::get('/exportPDF', 'Sale\ProductInfo\AttributesController@exportPDF')->name('pi-attributes.exportPDF')->middleware('checkPermission:Xem thuộc tính');
        Route::post('/importExcel', 'Sale\ProductInfo\AttributesController@importExcel')->name('pi-attributes.importExcel')->middleware('checkPermission:Thêm thuộc tính');
    });

    //    Route phần quản lý đơn vị Thuộc tính
    Route::group(['prefix' => 'uniteches'], function() {
        Route::get('/', 'Sale\UnitechsController@index')->name('unitechesIndex')->middleware('checkPermission:Xem đơn vị thuộc tính');
        Route::get('/create', 'Sale\UnitechsController@create')->name('unitechCreate')->middleware('checkPermission:Thêm đơn vị thuộc tính');
        Route::post('/', 'Sale\UnitechsController@store')->name('unitechStore')->middleware('checkPermission:Thêm đơn vị thuộc tính');
        Route::get('/{id}/edit', 'Sale\UnitechsController@edit')->name('unitechEdit')->middleware('checkPermission:Sửa đơn vị thuộc tính');
        Route::put('/{id}', 'Sale\UnitechsController@update')->name('unitechUpdate')->middleware('checkPermission:Sửa đơn vị thuộc tính');
        Route::get('/{id}/delete', 'Sale\UnitechsController@delete')->name('unitechDelete')->middleware('checkPermission:Xóa đơn vị thuộc tính');
        Route::get('/searchData', 'Sale\UnitechsController@searchData')->name('uniteches.searchData')->middleware('checkPermission:Xem đơn vị thuộc tính');
        Route::get('/exportExcel', 'Sale\UnitechsController@exportExcel')->name('uniteches.exportExcel')->middleware('checkPermission:Xem đơn vị thuộc tính');
        Route::get('/exportCSV', 'Sale\UnitechsController@exportCSV')->name('uniteches.exportCSV')->middleware('checkPermission:Xem đơn vị thuộc tính');
        Route::get('/exportPDF', 'Sale\UnitechsController@exportPDF')->name('uniteches.exportPDF')->middleware('checkPermission:Xem đơn vị thuộc tính');
    });


     //   Danh mục mã màu
     Route::group(['prefix' => 'code-color'], function() {
        Route::get('/', 'Common\CodeColorController@index')->name('codeColorIndex')->middleware('checkPermission:Xem danh sách mã màu');
        Route::get('/create', 'Common\CodeColorController@create')->name('codeColorCreate')->middleware('checkPermission:Thêm mã màu');
        Route::post('/', 'Common\CodeColorController@store')->name('codeColorStore')->middleware('checkPermission:Thêm mã màu');
        Route::get('/{id}/edit', 'Common\CodeColorController@edit')->name('codeColorEdit')->middleware('checkPermission:Sửa mã màu');
        Route::put('/{id}', 'Common\CodeColorController@update')->name('codeColorUpdate')->middleware('checkPermission:Sửa mã màu');
        Route::get('/{id}/delete', 'Common\CodeColorController@delete')->name('codeColorDelete')->middleware('checkPermission:Xóa mã màu');
        Route::get('/searchData', 'Common\CodeColorController@searchData')->name('codeColor.searchData')->middleware('checkPermission:Xem danh sách mã màu');
        Route::get('/exportExcel', 'Common\CodeColorController@exportExcel')->name('codeColor.exportExcel')->middleware('checkPermission:Xem danh sách mã màu');
        Route::get('/exportList', 'Common\CodeColorController@exportList')->name('codeColor.exportList')->middleware('checkPermission:Xem danh sách mã màu');
        Route::get('/printList', 'Common\CodeColorController@printList')->name('codeColor.printList')->middleware('checkPermission:Xem danh sách mã màu');
    });

    // pi uniteches
    Route::group(['prefix' => 'pi-uniteches'], function() {
        Route::get('/', 'Sale\ProductInfo\UnitechsController@index')->name('pi-uniteches.unitechesIndex')->middleware('checkPermission:Xem đơn vị thuộc tính');
        Route::get('/create', 'Sale\ProductInfo\UnitechsController@create')->name('pi-uniteches.unitechCreate')->middleware('checkPermission:Thêm đơn vị thuộc tính');
        Route::post('/', 'Sale\ProductInfo\UnitechsController@store')->name('pi-uniteches.unitechStore')->middleware('checkPermission:Thêm đơn vị thuộc tính');
        Route::get('/{id}/edit', 'Sale\ProductInfo\UnitechsController@edit')->name('pi-uniteches.unitechEdit')->middleware('checkPermission:Sửa đơn vị thuộc tính');
        Route::put('/{id}', 'Sale\ProductInfo\UnitechsController@update')->name('pi-uniteches.unitechUpdate')->middleware('checkPermission:Sửa đơn vị thuộc tính');
        Route::get('/{id}/delete', 'Sale\ProductInfo\UnitechsController@delete')->name('pi-uniteches.unitechDelete')->middleware('checkPermission:Xóa đơn vị thuộc tính');
        Route::get('/searchData', 'Sale\ProductInfo\UnitechsController@searchData')->name('pi-uniteches.searchData')->middleware('checkPermission:Xem đơn vị thuộc tính');
        Route::get('/exportExcel', 'Sale\ProductInfo\UnitechsController@exportExcel')->name('pi-uniteches.exportExcel')->middleware('checkPermission:Xem đơn vị thuộc tính');
        Route::get('/exportCSV', 'Sale\ProductInfo\UnitechsController@exportCSV')->name('pi-uniteches.exportCSV')->middleware('checkPermission:Xem đơn vị thuộc tính');
        Route::get('/exportPDF', 'Sale\ProductInfo\UnitechsController@exportPDF')->name('pi-uniteches.exportPDF')->middleware('checkPermission:Xem đơn vị thuộc tính');
    });

	// Route Quản lý phòng ban
	Route::group(['prefix' => 'departments', 'middleware' => 'checkPermission:Quản lý phòng ban'], function() {
        Route::get('/', 'Common\DepartmentsController@index')->name('departmentIndex');
        Route::post('/', 'Common\DepartmentsController@store')->name('departmentStore');
        Route::put('/{id}', 'Common\DepartmentsController@update')->name('departmentUpdate');
        Route::get('/{id}/delete', 'Common\DepartmentsController@delete')->name('departmentDelete');
        Route::get('/{id}/regulations', 'Common\DepartmentsController@regulations')->name('departmentRegulations');
        Route::get('/{id}/regulations/{regulationId}/histories', 'Common\DepartmentsController@historyChangeRegulation')->name('historyChangeRegulation');
        Route::post('/{id}/regulations', 'Common\DepartmentsController@storeRegulation')->name('departmentStoreRegulation');
        Route::put('/{id}/regulations/{regulationId}', 'Common\DepartmentsController@updateRegulation')->name('departmentUpdateRegulation');
        Route::get('/{id}/regulations/{regulationId}/delete', 'Common\DepartmentsController@deleteRegulation')->name('departmentDeleteRegulation');
        Route::put('/{id}/conditionQuarterBonus', 'Common\DepartmentsController@conditionQuarterBonus')->name('department.conditionQuarterBonus');
        Route::put('/{id}/saveRiskFund', 'Common\DepartmentsController@saveRiskFund')->name('department.saveRiskFund');
        Route::get('/{id}/conditionQuarterBonus/{tmpId}/histories', 'Common\DepartmentsController@conditionQuarterBonusHistory')->name('department.conditionQuarterBonus.histories');
        Route::get('/searchData', 'Common\DepartmentsController@searchData')->name('departments.searchData');
        Route::get('/exportExcel', 'Common\DepartmentsController@exportExcel')->name('departments.exportExcel');
		Route::get('/exportCSV', 'Common\DepartmentsController@exportCSV')->name('departments.exportCSV');
        Route::get('/exportPDF', 'Common\DepartmentsController@exportPDF')->name('departments.exportPDF');
        Route::get('/add-group-to-department', 'Common\DepartmentsController@addGroupToDepartment')->name('departments.addGroupToDepartment');
    });
	//Route Quản lý Bộ phận
    Route::group(['prefix' => 'parts', 'middleware' => 'checkPermission:Quản lý bộ phận'], function() {
        Route::get('/', 'Common\PartsController@index')->name('partsIndex');
        Route::post('/', 'Common\PartsController@store')->name('partStore');
        Route::put('/{id}', 'Common\PartsController@update')->name('partUpdate');
        Route::get('/{id}/delete', 'Common\PartsController@delete')->name('partDelete');
        Route::get('/{id}/regulations', 'Common\PartsController@regulations')->name('partRegulations');
        Route::post('/{id}/regulations', 'Common\PartsController@storeRegulation')->name('partStoreRegulation');
        Route::put('/{id}/regulations/{regulationId}', 'Common\PartsController@updateRegulation')->name('partUpdateRegulation');
        Route::get('/{id}/regulations/{regulationId}/delete', 'Common\PartsController@deleteRegulation')->name('partDeleteRegulation');
        Route::put('/{id}/conditionQuarterBonus', 'Common\PartsController@conditionQuarterBonus')->name('part.conditionQuarterBonus');
        Route::get('/searchData', 'Common\PartsController@searchData')->name('parts.searchData');
        Route::get('/exportExcel', 'Common\PartsController@exportExcel')->name('parts.exportExcel');
		Route::get('/exportCSV', 'Common\PartsController@exportCSV')->name('parts.exportCSV');
        Route::get('/exportPDF', 'Common\PartsController@exportPDF')->name('parts.exportPDF');
    });

	//Route Quản lý Tổ
    Route::group(['prefix' => 'teams', 'middleware' => 'checkPermission:Quản lý tổ'], function() {
        Route::get('/', 'Common\TeamController@index')->name('teamsIndex');
        Route::post('/', 'Common\TeamController@store')->name('teamStore');
        Route::put('/{id}', 'Common\TeamController@update')->name('teamUpdate');
        Route::get('/{id}/delete', 'Common\TeamController@delete')->name('teamDelete');
        Route::get('/searchData', 'Common\TeamController@searchData')->name('teams.searchData');
        Route::get('/exportExcel', 'Common\TeamController@exportExcel')->name('teams.exportExcel');
		Route::get('/exportCSV', 'Common\TeamController@exportCSV')->name('teams.exportCSV');
        Route::get('/exportPDF', 'Common\TeamController@exportPDF')->name('teams.exportPDF');
    });
    // Route quản lý Chức vụ nhân viên
    Route::group(['prefix' => 'employee_positions'], function() {
        Route::get('/', 'Common\EmployeePositionsController@index')->name('employeePositions.index');
        Route::post('/', 'Common\EmployeePositionsController@store')->name('employeePositions.store');
        Route::put('/{id}', 'Common\EmployeePositionsController@update')->name('employeePositions.update');
        Route::get('/{id}/delete', 'Common\EmployeePositionsController@delete')->name('employeePositions.delete');
        Route::get('/searchData', 'Common\EmployeePositionsController@searchData')->name('employeePositions.searchData');
    });

    //Route Quản lý Chuyên Ngành
    Route::group(['prefix' => 'majors', 'middleware' => 'checkPermission:Quản lý chuyên ngành'], function() {
        Route::get('/', 'Common\MajorController@index')->name('majorsIndex');
        Route::post('/', 'Common\MajorController@store')->name('majorStore');
        Route::put('/{id}', 'Common\MajorController@update')->name('majorUpdate');
        Route::get('/{id}/delete', 'Common\MajorController@delete')->name('majorDelete');
        Route::get('/searchData', 'Common\MajorController@searchData')->name('majors.searchData');
        Route::get('/exportExcel', 'Common\MajorController@exportExcel')->name('majors.exportExcel');
		Route::get('/exportCSV', 'Common\MajorController@exportCSV')->name('majors.exportCSV');
        Route::get('/exportPDF', 'Common\MajorController@exportPDF')->name('majors.exportPDF');
    });

    // Route Quản lý nhóm khách hàng
	Route::group(['prefix' => 'customer_groups', 'middleware' => 'checkPermission:Nhóm khách hàng'], function() {
        Route::get('/', 'Sale\CustomerGroupsController@index')->name('customerGroupIndex');
        Route::post('/', 'Sale\CustomerGroupsController@store')->name('customerGroupStore');
        Route::put('/{id}', 'Sale\CustomerGroupsController@update')->name('customerGroupUpdate');
        Route::get('/{id}/delete', 'Sale\CustomerGroupsController@delete')->name('customerGroupDelete');
        Route::get('/searchData', 'Sale\CustomerGroupsController@searchData')->name('customerGroups.searchData');
        Route::get('/exportExcel', 'Sale\CustomerGroupsController@exportExcel')->name('customerGroup.exportExcel');
		Route::get('/exportCSV', 'Sale\CustomerGroupsController@exportCSV')->name('customerGroup.exportCSV');
        Route::get('/exportPDF', 'Sale\CustomerGroupsController@exportPDF')->name('customerGroup.exportPDF');
    });

    // Quản lý công ty
    Route::group(['prefix' => 'companies'], function () {
        Route::get('/', 'Common\CompaniesController@index')->name('company.list')->middleware('checkPermission:Xem công ty');
        Route::get('/create','Common\CompaniesController@create')->name('company.create')->middleware('checkPermission:Thêm công ty');
		Route::post('/','Common\CompaniesController@store')->name('company.store')->middleware('checkPermission:Thêm công ty');
        Route::post('store-config-settlement-period', 'Common\CompaniesController@storeConfigSettlementPeriod')->name('company.storeConfigSettlementPeriod');
        Route::get('/{id}/edit','Common\CompaniesController@edit')->name('company.edit')->middleware('checkPermission:Sửa công ty');
        Route::post('/{id}', 'Common\CompaniesController@update')->name('company.update')->middleware('checkPermission:Sửa công ty');
        Route::get('/delete/{id}', 'Common\CompaniesController@delete')->name('company.delete')->middleware('checkPermission:Xóa công ty');
        Route::get('/searchData', 'Common\CompaniesController@searchData')->name('company.searchData')->middleware('checkPermission:Xem công ty');
        Route::get('{id}/config-settlement-period', 'Common\CompaniesController@configSettlementPeriod')->name('company.configSettlementPeriod');
        Route::get('{id}/regulations', 'Common\CompaniesController@getRegulations')->name('company.getRegulations');
        Route::get('/{id}/regulations/histories', 'Common\CompaniesController@historyChangeRegulation')->name('company.historyChangeRegulation');
        Route::post('{id}/regulations', 'Common\CompaniesController@postRegulations')->name('company.postRegulations');

        // lấy cấu hình thời gian chăm sóc khách theo cty
        Route::get('/{id}/getCustomerCareInterval','Common\CompaniesController@getCustomerCareInterval')->name('company.getCustomerCareInterval');
    });

    // Quản lý hàng hóa
    Route::group(['prefix' => 'products'], function() {
        Route::get('/create', 'ProductsController@create')->name('productCreate')->middleware('checkPermission:Thêm hàng hóa');
        Route::post('/', 'ProductsController@store')->name('productStore')->middleware('checkPermission:Thêm hàng hóa');
        Route::post('/storeService', 'ProductsController@storeService')->name('productStoreService')->middleware('checkPermission:Thêm báo giá');
        Route::post('/addEquipment', 'ProductsController@addEquipment')->name('productAddEquipment')->middleware('checkPermission:Thêm báo giá');
        Route::get('/{id}/edit', 'ProductsController@edit')->name('productEdit')->middleware('checkPermission:Sửa hàng hóa', 'checkDueConfigs');
        Route::get('/{id}/show', 'ProductsController@show')->name('productShow')->middleware('checkPermission:Sửa hàng hóa');
        Route::get('/{id}/copy', 'ProductsController@copy')->name('product.copy')->middleware('checkPermission:Thêm hàng hóa');
        Route::post('/{id}/update', 'ProductsController@update')->name('productUpdate')->middleware('checkPermission:Sửa hàng hóa', 'checkDueConfigs');
        Route::get('/{id}/delete', 'ProductsController@delete')->name('productDelete')->middleware('checkPermission:Xóa hàng hóa');
        Route::get('/{id}/history', 'ProductsController@history')->name('productHistory')->middleware('checkPermission:Xem hàng hóa');
		Route::get('/', 'ProductsController@index')->name('proList')->middleware('checkPermission:Xem hàng hóa');
		Route::get('/barcode', 'ProductsController@barcode')->name('proBarcode');
		Route::get('/searchData', 'ProductsController@searchData')->name('products.searchData')->middleware('checkPermission:Xem hàng hóa');
        Route::get('/importLogLink', 'ProductsController@importLogLink')->name('products.importLogLink');
        Route::get('/exportExcel', 'ProductsController@exportExcel')->name('products.exportExcel')->middleware('checkPermission:Xuất dữ liệu hàng hóa');
		Route::get('/exportCSV', 'ProductsController@exportCSV')->name('products.exportCSV')->middleware('checkPermission:Xuất dữ liệu hàng hóa');
        Route::get('/exportPDF', 'ProductsController@exportPDF')->name('products.exportPDF')->middleware('checkPermission:Xuất dữ liệu hàng hóa');
        Route::post('/importExcel', 'ProductsController@importExcel')->name('products.importExcel')->middleware('checkPermission:Thêm hàng hóa');
        Route::post('/importExcelInstallWork', 'ProductsController@importExcelInstallWork')->name('products.importExcelInstallWork')->middleware('checkPermission:Thêm hàng hóa');
        Route::get('/editPrices', 'ProductsController@editPrices')->name('products.editPrices')->middleware('checkPermission:Cập nhật nhanh giá hàng hóa');
        Route::get('/priceUpdating', 'ProductsController@priceUpdating')->name('product.priceUpdating');
        Route::get('/getProductsAndPrices', 'ProductsController@getProductsAndPrices')->name('products.getProductsAndPrices');
        Route::post('/{id}/updatePrice', 'ProductsController@updatePrice')->name('products.updatePrice')->middleware('checkPermission:Cập nhật nhanh giá hàng hóa');
        Route::get('/deleted', 'ProductsController@deleted')->name('products.deleted')->middleware('checkPermission:Sửa hàng hóa');
        Route::get('/{id}/restore', 'ProductsController@restore')->name('products.restore')->middleware('checkPermission:Sửa hàng hóa');
        Route::get('/{id}/getData', 'ProductsController@getData')->name('product.getData');
		Route::get('/{id}/getDataForPriceAsking', 'ProductsController@getDataForPriceAsking')->name('product.getDataForPriceAsking');
        Route::get('/{id}/getDataForInventory', 'ProductsController@getDataForInventory')->name('product.getDataForInventory');
        Route::get('/{id}/getDataForAccountingInventory', 'ProductsController@getDataForAccountingInventory')->name('product.getDataForAccountingInventory');
        Route::post('/getListDataForAccountingInventory', 'ProductsController@getListDataForAccountingInventory')->name('product.getListDataForAccountingInventory');
        Route::post('/{id}/updateEnglishName', 'ProductsController@updateEnglishName')->name('product.updateEnglishName')->middleware('checkPermission:Tổng hợp đặt hàng');
        Route::post('/getPriceOfProducts', 'ProductsController@getPriceOfProducts')->name('product.getPriceOfProducts');
        Route::post('/{id}/updateHSCode', 'ProductsController@updateHSCode')->name('product.updateHSCode')->middleware('checkPermission:Mua hàng');
        Route::get('/{id}/getDataForJoin', 'ProductsController@getDataForJoin')->name('product.getDataForJoin');
        Route::get('/{id}/getRecipe', 'ProductsController@getRecipe')->name('product.getRecipe');
        Route::get('/expectedPrices', 'ProductsController@expectedPrices')->name('product.expectedPrices')->middleware('checkPermission:Quản lý giá');
        Route::get('/manualUpdatePrices', 'ProductsController@manualUpdatePrices')->name('product.manualUpdatePrices')->middleware('checkPermission:Quản lý giá');
        Route::get('/{id}/getAccessories', 'ProductsController@getAccessories')->name('product.getAccessories');
        Route::get('/{id}/validateLanguage', 'ProductsController@validateLanguage')->name('product.validateLanguage');
        Route::get('/longStock', 'ProductsController@longStock')->name('product.longStock');
        Route::post('/{id}/deleteFile', 'ProductsController@deleteFile')->name('product.deleteFile')->middleware('checkPermission:Sửa hàng hóa');
		Route::get('/getListForReport', 'ProductsController@getListForReport')->name('product.getListForReport');
		Route::post('/checkNeedVat', 'ProductsController@checkNeedVat')->name('product.checkNeedVat');
        Route::get('/searchProductsByKeyword', 'ProductsController@searchProductsByKeyword')->name('product.searchProductsByKeyword');

        Route::get('/change', 'ProductsController@change')->name('product.change');
        Route::get('/update-products', 'ProductsController@updateListProducts')->name('product.updateListProducts');
        Route::post('/start-update-products', 'ProductsController@startUpdateListProducts')->name('product.startUpdateListProducts');

        Route::get('/view-import', 'ProductsController@viewImport')->name('product.viewImport');
        Route::post('/view-import/import-vat-10', 'ProductsController@updateVatProduct')->name('product.updateVat10percent');
        Route::post('/view-import/import-beta-product', 'ProductsController@updateVatBetaProduct')->name('product.updateVatBetaProduct');

        Route::get('/viewImportProductExtend', 'ProductsController@viewImportProductExtend')->name('product.viewImportProductExtend');
        Route::post('/view-import-product-extend', 'ProductsController@importProductExtend')->name('product.importProductExtend');
        Route::get('/getCustomerPrepickByEmployee', 'ProductsController@getCustomerPrepickByEmployee')->name('product.getCustomerPrepickByEmployee');

        Route::get('/importExcelZitecProduct', 'ProductsController@importExcelZitecProduct')->name('products.importExcelZitecProduct')->middleware('checkPermission:Thêm hàng hóa');
        Route::get('/exportExcelNorm', 'ProductsController@exportExcelNorm')->name('products.exportExcelNorm')->middleware('checkPermission:Xuất dữ liệu hàng hóa');
        Route::get('/exportProduct', 'ProductsController@exportProduct')->name('products.exportProduct');



    });

    // quản lý hàng hóa khai sẵn thông tin cơ bản
    Route::group(['prefix' => 'product-infos'], function() {
        Route::get('/create', 'ProductInfoController@create')->name('product-info.create')->middleware('checkPermission:Thêm hàng hóa');
        Route::post('/', 'ProductInfoController@store')->name('product-info.store')->middleware('checkPermission:Thêm hàng hóa');
        Route::get('/{id}/edit', 'ProductInfoController@edit')->name('product-info.edit')->middleware('checkPermission:Sửa hàng hóa');
        Route::get('/{id}/show', 'ProductInfoController@show')->name('product-info.show')->middleware('checkPermission:Xem hàng hóa');
        Route::post('/{id}/update', 'ProductInfoController@update')->name('product-info.update')->middleware('checkPermission:Sửa hàng hóa');
        Route::get('/{id}/delete', 'ProductInfoController@delete')->name('product-info.delete')->middleware('checkPermission:Xóa hàng hóa');
        Route::get('/', 'ProductInfoController@index')->name('product-info.index')->middleware('checkPermission:Xem hàng hóa');
        Route::get('/searchData', 'ProductInfoController@searchData')->name('product-info.searchData')->middleware('checkPermission:Xem hàng hóa');
        Route::get('/searchData2', 'ProductInfoController@searchData2')->name('product-info.searchData2')->middleware('checkPermission:Xem hàng hóa');
        Route::get('/{id}/getData', 'ProductInfoController@getData')->name('product-info.get-data');

        Route::get('/{id}/syncInfo', 'ProductInfoController@syncInfo')->name('product-info.syncInfo');

    });

    // hàng hóa 2
    Route::group(['prefix' => 'product2'], function() {
        Route::get('/create', 'Product2Controller@create')->name('product2.create')->middleware('checkPermission:Thêm hàng hóa');
        Route::post('/store1', 'Product2Controller@store1')->name('product2.store')->middleware('checkPermission:Thêm hàng hóa');
        Route::get('/{id}/edit', 'Product2Controller@edit')->name('product2.edit')->middleware('checkPermission:Sửa hàng hóa');
        Route::get('/{id}/show', 'Product2Controller@show')->name('product2.show')->middleware('checkPermission:Sửa hàng hóa');
        Route::post('/{id}/update', 'Product2Controller@update')->name('product2.update')->middleware('checkPermission:Sửa hàng hóa');
        Route::post('/{id}/update2', 'Product2Controller@update2')->name('product2.update2')->middleware('checkPermission:Sửa hàng hóa');
        Route::post('/{id}/update3', 'Product2Controller@update3')->name('product2.update3')->middleware('checkPermission:Sửa hàng hóa');
        Route::get('/{id}/delete', 'Product2Controller@delete')->name('productDelete')->middleware('checkPermission:Xóa hàng hóa');
        Route::get('/', 'Product2Controller@index')->name('product2.index')->middleware('checkPermission:Xem hàng hóa');
        Route::get('/searchData', 'Product2Controller@searchData')->name('product2.searchData')->middleware('checkPermission:Xem hàng hóa');

        Route::post('/syncInfo', 'Product2Controller@syncProductInfo')->name('product2.syncProductInfo');
        Route::post('/syncCategoryInfo', 'Product2Controller@syncProductCategoryInfo')->name('product2.syncProductCategoryInfo');
    });

    Route::group(['prefix' => 'sync-category-info'], function() {
        Route::get('/', 'SyncCategoryInfoController@index')->name('sync-category-info.index');
        Route::get('/searchData', 'SyncCategoryInfoController@searchData')->name('sync-category-info.searchData');
        Route::post('/sync', 'SyncCategoryInfoController@sync')->name('sync-category-info.sync');
    });

    Route::group(['prefix' => 'sync-products-info'], function() {
        Route::get('/', 'SyncProductController@index')->name('sync-product-info.index');
        Route::post('/syncInfo', 'SyncProductController@syncProductInfo')->name('sync-product-info.syncProductInfo');
        Route::post('/syncCategoryInfo', 'SyncProductController@syncProductCategoryInfo')->name('sync-product-info.syncProductCategoryInfo');
    });

    // Quản lý hàng tạm
    Route::group(['prefix' => 'tmp_products'], function() {
        Route::post('/', 'Sale\TmpProductsController@store')->name('tmpProductStore')->middleware('checkPermission:Thêm báo giá');
        Route::get('/', 'Sale\TmpProductsController@index')->name('tmpProductIndex')->middleware('checkPermission:Duyệt hàng tạm');
        Route::get('/{id}/edit', 'Sale\TmpProductsController@edit')->name('tmpProductEdit')->middleware('checkPermission:Duyệt hàng tạm', 'checkDueConfigs');
        Route::put('/{id}/reject', 'Sale\TmpProductsController@reject')->name('tmpProductReject')->middleware('checkPermission:Duyệt hàng tạm', 'checkDueConfigs');
        Route::get('/{id}/show', 'Sale\TmpProductsController@show')->name('tmpProductShow')->middleware('checkPermission:Duyệt hàng tạm');
        Route::get('/{id}/delete', 'Sale\TmpProductsController@delete')->name('tmpProductDelete')->middleware('checkPermission:Duyệt hàng tạm');
        Route::post('/{id}/approve', 'Sale\TmpProductsController@approve')->name('tmpProductApprove')->middleware('checkPermission:Duyệt hàng tạm', 'checkDueConfigs');
		Route::get('/searchData', 'Sale\TmpProductsController@searchData')->name('tmpProduct.searchData');
		Route::get('/exportExcel', 'Sale\TmpProductsController@exportExcel')->name('tmpProduct.exportExcel');
		Route::get('/exportCSV', 'Sale\TmpProductsController@exportCSV')->name('tmpProduct.exportCSV');
		Route::get('/exportPDF', 'Sale\TmpProductsController@exportPDF')->name('tmpProduct.exportPDF');
    });

    // Quản lý hàng tạm của tài khoản tạo ra
    Route::group(['prefix' => 'my_tmp_products'], function() {
        Route::get('/', 'Sale\MyTmpProductsController@index')->name('myTmpProductIndex');
        Route::get('/{id}/show', 'Sale\MyTmpProductsController@show')->name('myTmpProductShow');
		Route::get('/searchData', 'Sale\MyTmpProductsController@searchData')->name('myTmpProduct.searchData');
    });

    Route::group(['prefix' => 'tech'], function() {

        Route::group(['prefix' => 'install_requests'], function() {
            Route::get('/create', 'Tech\InstallRequestController@create')->name('InstallRequest.create');
            Route::get('/{id}/edit', 'Tech\InstallRequestController@edit')->name('InstallRequest.edit');
            Route::get('/{id}/show', 'Tech\InstallRequestController@show')->name('InstallRequest.show');
            Route::get('/{id}/cancel', 'Tech\InstallRequestController@cancel')->name('InstallRequest.cancel');
            Route::get('/', 'Tech\InstallRequestController@index')->name('InstallRequest.index');
            Route::get('/forApprover', 'Tech\InstallRequestController@forApprover')->name('InstallRequest.forApprover');
            Route::get('/all', 'Tech\InstallRequestController@all')->name('InstallRequest.all');
            Route::get('/searchData', 'Tech\InstallRequestController@searchData')->name('InstallRequest.searchData');
            Route::post('/', 'Tech\InstallRequestController@store')->name('InstallRequest.store');
            Route::post('/{id}/update', 'Tech\InstallRequestController@update')->name('InstallRequest.update');
            Route::get('/{id}/print', 'Tech\InstallRequestController@print')->name('InstallRequest.print');
            Route::get('/{id}/getDataForInstallPlan', 'Tech\InstallRequestController@getDataForInstallPlan')->name('InstallRequest.getDataForInstallPlan');
        });

        Route::group(['prefix' => 'install_plans'], function() {
            Route::get('/create', 'Tech\InstallPlanController@create')->name('InstallPlan.create');
            Route::get('/{id}/edit', 'Tech\InstallPlanController@edit')->name('InstallPlan.edit');
            Route::get('/{id}/show', 'Tech\InstallPlanController@show')->name('InstallPlan.show');
            Route::get('/', 'Tech\InstallPlanController@index')->name('InstallPlan.index');
            Route::get('/forTech', 'Tech\InstallPlanController@forTech')->name('InstallPlan.forTech');
            Route::get('/all', 'Tech\InstallPlanController@all')->name('InstallPlan.all');
            Route::get('/searchData', 'Tech\InstallPlanController@searchData')->name('InstallPlan.searchData');
            Route::post('/', 'Tech\InstallPlanController@store')->name('InstallPlan.store');
            Route::post('/{id}/update', 'Tech\InstallPlanController@update')->name('InstallPlan.update');
            Route::post('/{id}/updateEmployees', 'Tech\InstallPlanController@updateEmployees')->name('InstallPlan.updateEmployees');
            Route::get('/{id}/print', 'Tech\InstallPlanController@print')->name('InstallPlan.print');
            Route::get('/{id}/getDataForSummary', 'Tech\InstallPlanController@getDataForSummary')->name('InstallPlan.getDataForSummary');
        });

        Route::group(['prefix' => 'checksheet', 'middleware' => 'checkPermission:Quản lý checksheet'], function() {
            Route::get('/create', 'Tech\ChecksheetController@create')->name('Checksheet.create');
            Route::get('/{id}/edit', 'Tech\ChecksheetController@edit')->name('Checksheet.edit');
            Route::get('/', 'Tech\ChecksheetController@index')->name('Checksheet.index');
            Route::get('/searchData', 'Tech\ChecksheetController@searchData')->name('Checksheet.searchData');
            Route::post('/', 'Tech\ChecksheetController@store')->name('Checksheet.store');
            Route::post('/{id}/update', 'Tech\ChecksheetController@update')->name('Checksheet.update');
            Route::get('/{id}/delete', 'Tech\ChecksheetController@delete')->name('Checksheet.delete');
        });

        Route::group(['prefix' => 'job_types', 'middleware' => 'checkPermission:Quản lý kiểu công việc'], function() {
            Route::get('/', 'Tech\JobTypeController@index')->name('JobType.index');
            Route::get('/searchData', 'Tech\JobTypeController@searchData')->name('JobType.searchData');
            Route::post('/', 'Tech\JobTypeController@store')->name('JobType.store');
            Route::post('/{id}/update', 'Tech\JobTypeController@update')->name('JobType.update');
            Route::get('/{id}/delete', 'Tech\JobTypeController@delete')->name('JobType.delete');
            Route::get('/{id}/history', 'Tech\JobTypeController@history')->name('JobType.history');
        });

        Route::group(['prefix' => 'job_norms', 'middleware' => 'checkPermission:Quản lý định mức công'], function() {
            Route::get('/', 'Tech\JobNormController@index')->name('JobNorm.index');
            Route::get('/{id}/history', 'Tech\JobNormController@history')->name('JobNorm.history');
            Route::get('/searchData', 'Tech\JobNormController@searchData')->name('JobNorm.searchData');
            Route::post('/', 'Tech\JobNormController@store')->name('JobNorm.store');
            Route::post('/{id}/update', 'Tech\JobNormController@update')->name('JobNorm.update');
        });

        Route::group(['prefix' => 'moving_norms'], function() {
            Route::get('/create', 'Tech\MovingNormController@create')->name('MovingNorm.create')->middleware('checkPermission:Quản lý định mức công');
            Route::get('/getDetail', 'Tech\MovingNormController@getDetail')->name('MovingNorm.getDetail');
			Route::get('/getData', 'Tech\MovingNormController@getData')->name('MovingNorm.getData');
            Route::get('/{id}/edit', 'Tech\MovingNormController@edit')->name('MovingNorm.edit')->middleware('checkPermission:Quản lý định mức công');
            Route::get('/', 'Tech\MovingNormController@index')->name('MovingNorm.index')->middleware('checkPermission:Quản lý định mức công');
            Route::get('/searchData', 'Tech\MovingNormController@searchData')->name('MovingNorm.searchData')->middleware('checkPermission:Quản lý định mức công');
            Route::post('/', 'Tech\MovingNormController@store')->name('MovingNorm.store')->middleware('checkPermission:Quản lý định mức công');
            Route::post('/{id}/update', 'Tech\MovingNormController@update')->name('MovingNorm.update')->middleware('checkPermission:Quản lý định mức công');
        });

        Route::group(['prefix' => 'install_summaries', 'middleware' => 'checkPermission:Quản lý lắp đặt'], function() {
            Route::get('/create', 'Tech\InstallSummaryController@create')->name('InstallSummary.create');
            Route::get('/{id}/edit', 'Tech\InstallSummaryController@edit')->name('InstallSummary.edit');
            Route::get('/{id}/show', 'Tech\InstallSummaryController@show')->name('InstallSummary.show');
            Route::get('/', 'Tech\InstallSummaryController@index')->name('InstallSummary.index');
            Route::get('/searchData', 'Tech\InstallSummaryController@searchData')->name('InstallSummary.searchData');
            Route::post('/', 'Tech\InstallSummaryController@store')->name('InstallSummary.store');
            Route::post('/{id}/update', 'Tech\InstallSummaryController@update')->name('InstallSummary.update');
            Route::post('/{id}/updateEmployees', 'Tech\InstallSummaryController@updateEmployees')->name('InstallSummary.updateEmployees');
			Route::get('/{id}/getDataForAdvance', 'Tech\InstallSummaryController@getDataForAdvance')->name('InstallSummary.getDataForAdvance');
			Route::get('/{id}/getDataForPaymentRequest', 'Tech\InstallSummaryController@getDataForPaymentRequest')->name('InstallSummary.getDataForPaymentRequest');
        });

		Route::group(['prefix' => 'install_payment_requests'], function() {
            Route::get('/create', 'Tech\InstallPaymentRequestController@create')->name('InstallPaymentRequest.create');
            Route::get('/{id}/edit', 'Tech\InstallPaymentRequestController@edit')->name('InstallPaymentRequest.edit');
            Route::get('/{id}/show', 'Tech\InstallPaymentRequestController@show')->name('InstallPaymentRequest.show');
            Route::get('/', 'Tech\InstallPaymentRequestController@index')->name('InstallPaymentRequest.index');
            Route::get('/searchData', 'Tech\InstallPaymentRequestController@searchData')->name('InstallPaymentRequest.searchData');
            Route::post('/', 'Tech\InstallPaymentRequestController@store')->name('InstallPaymentRequest.store');
            Route::post('/{id}/update', 'Tech\InstallPaymentRequestController@update')->name('InstallPaymentRequest.update');
        });

		Route::group(['prefix' => 'install_estimates'], function() {
            Route::get('/create', 'Tech\InstallEstimateController@create')->name('InstallEstimate.create');
            Route::get('/{id}/edit', 'Tech\InstallEstimateController@edit')->name('InstallEstimate.edit');
			Route::get('/{id}/delete', 'Tech\InstallEstimateController@delete')->name('InstallEstimate.delete');
            Route::get('/{id}/show', 'Tech\InstallEstimateController@show')->name('InstallEstimate.show');
            Route::get('/', 'Tech\InstallEstimateController@index')->name('InstallEstimate.index');
            Route::get('/searchData', 'Tech\InstallEstimateController@searchData')->name('InstallEstimate.searchData');
            Route::post('/', 'Tech\InstallEstimateController@store')->name('InstallEstimate.store');
            Route::post('/{id}/update', 'Tech\InstallEstimateController@update')->name('InstallEstimate.update');
			Route::post('/{id}/approve', 'Tech\InstallEstimateController@approve')->name('InstallEstimate.approve');
			Route::post('/{id}/reject', 'Tech\InstallEstimateController@reject')->name('InstallEstimate.reject');
        });

		Route::group(['prefix' => 'install_advances'], function() {
            Route::get('/create', 'Tech\InstallAdvanceController@create')->name('InstallAdvance.create');
            Route::get('/{id}/edit', 'Tech\InstallAdvanceController@edit')->name('InstallAdvance.edit');
            Route::get('/{id}/show', 'Tech\InstallAdvanceController@show')->name('InstallAdvance.show');
            Route::get('/', 'Tech\InstallAdvanceController@index')->name('InstallAdvance.index');
            Route::get('/searchData', 'Tech\InstallAdvanceController@searchData')->name('InstallAdvance.searchData');
            Route::post('/', 'Tech\InstallAdvanceController@store')->name('InstallAdvance.store');
            Route::post('/{id}/update', 'Tech\InstallAdvanceController@update')->name('InstallAdvance.update');
            Route::post('/{id}/approve', 'Tech\InstallAdvanceController@approve')->name('InstallAdvance.approve');
			Route::post('/{id}/reject', 'Tech\InstallAdvanceController@reject')->name('InstallAdvance.reject');
			Route::get('/{id}/delete', 'Tech\InstallAdvanceController@delete')->name('InstallAdvance.delete');
        });
    });

    Route::group(['prefix' => 'common'], function() {

        Route::group(['prefix' => 'attachment_types', 'middleware' => 'checkPermission:Quản lý danh mục đính kèm'], function() {
            Route::get('/', 'Common\AttachmentTypeController@index')->name('AttachmentType.index');
            Route::get('/searchData', 'Common\AttachmentTypeController@searchData')->name('AttachmentType.searchData');
            Route::post('/', 'Common\AttachmentTypeController@store')->name('AttachmentType.store');
            Route::post('/{id}/update', 'Common\AttachmentTypeController@update')->name('AttachmentType.update');
            Route::get('/{id}/delete', 'Common\AttachmentTypeController@delete')->name('AttachmentType.delete');
        });

        Route::group(['prefix' => 'transport_types', 'middleware' => 'checkPermission:Quản lý danh mục phương tiện'], function() {
            Route::get('/', 'Common\TransportTypeController@index')->name('TransportType.index');
            Route::get('/searchData', 'Common\TransportTypeController@searchData')->name('TransportType.searchData');
            Route::post('/', 'Common\TransportTypeController@store')->name('TransportType.store');
            Route::post('/{id}/update', 'Common\TransportTypeController@update')->name('TransportType.update');
            Route::get('/{id}/delete', 'Common\TransportTypeController@delete')->name('TransportType.delete');
        });

    });

    Route::group(['prefix' => 'warehouse'], function() {

        Route::group(['prefix' => 'delivery_payment_requests'], function () {
            Route::get('/', 'Warehouse\DeliveryPaymentRequestController@index')->name('deliveryPaymentRequest.index')->middleware('checkPermission:Đề nghị thanh toán CPVC');
            Route::get('/create', 'Warehouse\DeliveryPaymentRequestController@create')->name('deliveryPaymentRequest.create')->middleware('checkPermission:Đề nghị thanh toán CPVC');
            Route::post('/', 'Warehouse\DeliveryPaymentRequestController@store')->name('deliveryPaymentRequest.store')->middleware('checkPermission:Đề nghị thanh toán CPVC');
            Route::get('/{id}/show', 'Warehouse\DeliveryPaymentRequestController@show')->name('deliveryPaymentRequest.show');
            Route::get('/{id}/approveForm', 'Warehouse\DeliveryPaymentRequestController@approveForm')->name('deliveryPaymentRequest.approveForm');
            Route::post('/{id}/approve', 'Warehouse\DeliveryPaymentRequestController@approve')->name('deliveryPaymentRequest.approve');
            Route::get('/forAccounting', 'Warehouse\DeliveryPaymentRequestController@forAccounting')->name('deliveryPaymentRequest.forAccounting');
            Route::get('/searchData', 'Warehouse\DeliveryPaymentRequestController@searchData')->name('deliveryPaymentRequest.searchData');
            Route::get('/getDetails', 'Warehouse\DeliveryPaymentRequestController@getDetails')->name('deliveryPaymentRequest.getDetails');
            Route::get('/{id}/print', 'Warehouse\DeliveryPaymentRequestController@print')->name('deliveryPaymentRequest.print');
            Route::post('/{id}/reject', 'Warehouse\DeliveryPaymentRequestController@reject')->name('deliveryPaymentRequest.reject');

        });

        Route::group(['prefix' => 'employee_delivery_payments'], function () {
            Route::get('/', 'Warehouse\EmployeeDeliveryPaymentController@index')->name('employeeDeliveryPayment.index')->middleware('checkPermission:Đề nghị thanh toán CPVC');
            Route::get('/all', 'Warehouse\EmployeeDeliveryPaymentController@all')->name('employeeDeliveryPayment.all')->middleware('checkPermission:Đề nghị thanh toán CPVC');
            Route::get('/create', 'Warehouse\EmployeeDeliveryPaymentController@create')->name('employeeDeliveryPayment.create')->middleware('checkPermission:Đề nghị thanh toán CPVC');
            Route::post('/', 'Warehouse\EmployeeDeliveryPaymentController@store')->name('employeeDeliveryPayment.store')->middleware('checkPermission:Đề nghị thanh toán CPVC');
            Route::get('/{id}/show', 'Warehouse\EmployeeDeliveryPaymentController@show')->name('employeeDeliveryPayment.show');
            Route::get('/{id}/approveForm', 'Warehouse\EmployeeDeliveryPaymentController@approveForm')->name('employeeDeliveryPayment.approveForm');
            Route::post('/{id}/approve', 'Warehouse\EmployeeDeliveryPaymentController@approve')->name('employeeDeliveryPayment.approve');
            Route::get('/forAccounting', 'Warehouse\EmployeeDeliveryPaymentController@forAccounting')->name('employeeDeliveryPayment.forAccounting');
            Route::get('/searchData', 'Warehouse\EmployeeDeliveryPaymentController@searchData')->name('employeeDeliveryPayment.searchData');
            Route::get('/getDetails', 'Warehouse\EmployeeDeliveryPaymentController@getDetails')->name('employeeDeliveryPayment.getDetails');
            Route::get('/{id}/print', 'Warehouse\EmployeeDeliveryPaymentController@print')->name('employeeDeliveryPayment.print');
        });

        Route::group(['prefix' => 'warehouse_groups', 'middleware' => 'checkPermission:Quản lý kho'], function () {
            Route::get('/', 'Warehouse\WarehouseGroupsController@index')->name('warehouseGroup.index');
            Route::post('/', 'Warehouse\WarehouseGroupsController@store')->name('warehouseGroup.store');
            Route::put('/{id}', 'Warehouse\WarehouseGroupsController@update')->name('warehouseGroup.update');
            Route::get('/{id}/delete', 'Warehouse\WarehouseGroupsController@delete')->name('warehouseGroup.delete');
            Route::get('/searchData', 'Warehouse\WarehouseGroupsController@searchData')->name('warehouseGroup.searchData');
        });

        Route::group(['prefix' => 'packages', 'middleware' => 'checkPermission:Quản lý kho'], function () {
            Route::get('/', 'Warehouse\PackageController@index')->name('package.index');
            Route::post('/', 'Warehouse\PackageController@store')->name('package.store');
            Route::post('/{id}', 'Warehouse\PackageController@update')->name('package.update');
            Route::get('/{id}/delete', 'Warehouse\PackageController@delete')->name('package.delete');
            Route::get('/searchData', 'Warehouse\PackageController@searchData')->name('package.searchData');
        });

        Route::group(['prefix' => 'warehouses', 'middleware' => 'checkPermission:Quản lý kho'], function() {
            Route::get('/create', 'Warehouse\WarehousesController@create')->name('warehouse.create');
            Route::get('/{id}/edit', 'Warehouse\WarehousesController@edit')->name('warehouse.edit');
            Route::get('/', 'Warehouse\WarehousesController@index')->name('warehouse.index');
            Route::get('/searchData', 'Warehouse\WarehousesController@searchData')->name('warehouse.searchData');
            Route::post('/', 'Warehouse\WarehousesController@store')->name('warehouse.store');
            Route::post('/{id}', 'Warehouse\WarehousesController@update')->name('warehouse.update');
            Route::get('/{id}/delete', 'Warehouse\WarehousesController@delete')->name('warehouse.delete');
            Route::get('/forActivities', 'Warehouse\WarehousesController@forActivities')->name('warehouse.forActivities');
            Route::get('/{id}/activities', 'Warehouse\WarehousesController@activities')->name('warehouse.activities');
        });

        Route::group(['prefix' => 'accounting_warehouses', 'middleware' => 'checkPermission:Quản lý kho'], function() {
            Route::get('/create', 'Warehouse\AccountingWarehousesController@create')->name('accounting_warehouses.create');
            Route::get('/{id}/edit', 'Warehouse\AccountingWarehousesController@edit')->name('accounting_warehouses.edit');
            Route::get('/', 'Warehouse\AccountingWarehousesController@index')->name('accounting_warehouses.index');
            Route::get('/searchData', 'Warehouse\AccountingWarehousesController@searchData')->name('accounting_warehouses.searchData');
            Route::post('/', 'Warehouse\AccountingWarehousesController@store')->name('accounting_warehouses.store');
            Route::post('/{id}', 'Warehouse\AccountingWarehousesController@update')->name('accounting_warehouses.update');
            Route::get('/{id}/delete', 'Warehouse\AccountingWarehousesController@delete')->name('accounting_warehouses.delete');
            Route::get('/forActivities', 'Warehouse\AccountingWarehousesController@forActivities')->name('accounting_warehouses.forActivities');
            Route::get('/{id}/activities', 'Warehouse\AccountingWarehousesController@activities')->name('accounting_warehouses.activities');
        });

        Route::group(['prefix' => 'warehouse_infos'], function() {
            Route::post('/stockOfProducts', 'Warehouse\WarehouseInfosController@stockOfProducts')->name('warehouseInfo.stockOfProducts');
            Route::post('/accountingStockOfProduct', 'Warehouse\WarehouseInfosController@accountingStockOfProduct')->name('warehouseInfo.accountingStockOfProduct');
            Route::post('/joinStockOfProducts', 'Warehouse\WarehouseInfosController@joinStockOfProducts')->name('warehouseInfo.joinStockOfProducts');
            Route::post('/joinStockOfProductsByCompany', 'Warehouse\WarehouseInfosController@joinStockOfProductsByCompany')->name('warehouseInfo.joinStockOfProductsByCompany');
            Route::post('/lotStockOfProducts', 'Warehouse\WarehouseInfosController@lotStockOfProducts')->name('warehouseInfo.lotStockOfProducts');
            Route::get('/getLotsInPosition', 'Warehouse\WarehouseInfosController@getLotsInPosition')->name('warehouseInfo.getLotsInPosition');
            Route::get('/getPrepickDetails', 'Warehouse\WarehouseInfosController@getPrepickDetails')->name('warehouseInfo.getPrepickDetails');
            Route::get('/getPrepickEmployeeDetails', 'Warehouse\WarehouseInfosController@getPrepickEmployeeDetails')->name('warehouseInfo.getPrepickEmployeeDetails');
            Route::get('/getHistoryPrepickDetails', 'Warehouse\WarehouseInfosController@getHistoryPrepickDetails')->name('warehouseInfo.getHistoryPrepickDetails');
            Route::get('/searchProductPosition', 'Warehouse\WarehouseInfosController@searchProductPosition')->name('warehouseInfo.searchProductPosition');
            Route::get('/prepickIndex', 'Warehouse\WarehouseInfosController@prepickIndex')->name('warehouseInfo.prepickIndex');
            Route::get('/prepickEmployee', 'Warehouse\WarehouseInfosController@prepickEmployee')->name('warehouseInfo.prepickEmployee');
            Route::get('/expiringPrepick', 'Warehouse\WarehouseInfosController@expiringPrepick')->name('warehouseInfo.expiringPrepick');
            Route::get('/accountingExpiringPrepick', 'Warehouse\WarehouseInfosController@accountingExpiringPrepick')->name('warehouseInfo.accountingExpiringPrepick');
            Route::get('/prepickSearchData', 'Warehouse\WarehouseInfosController@prepickSearchData')->name('warehouseInfo.prepickSearchData');
            Route::get('/prepickEmployeeSearchData', 'Warehouse\WarehouseInfosController@prepickEmployeeSearchData')->name('warehouseInfo.prepickEmployeeSearchData');
            Route::get('/prepickDetailSearchData', 'Warehouse\WarehouseInfosController@prepickDetailSearchData')->name('warehouseInfo.prepickDetailSearchData');
            Route::get('/borrowIndex', 'Warehouse\WarehouseInfosController@borrowIndex')->name('warehouseInfo.borrowIndex');
            Route::get('/expiringBorrow', 'Warehouse\WarehouseInfosController@expiringBorrow')->name('warehouseInfo.expiringBorrow');
            Route::get('/accountingExpiringBorrow', 'Warehouse\WarehouseInfosController@accountingExpiringBorrow')->name('warehouseInfo.accountingExpiringBorrow');
            Route::get('/accountingExpiredBorrow', 'Warehouse\WarehouseInfosController@accountingExpiredBorrow')->name('warehouseInfo.accountingExpiredBorrow');
            Route::get('/borrowSearchData', 'Warehouse\WarehouseInfosController@borrowSearchData')->name('warehouseInfo.borrowSearchData');
            Route::get('/activities', 'Warehouse\WarehouseInfosController@activities')->name('warehouseInfo.activities');
			Route::get('/arrivedNotifies', 'Warehouse\WarehouseInfosController@arrivedNotifies')->name('warehouseInfo.arrivedNotifies');
            Route::get('/checkAndAutoFillPositionLot', 'Warehouse\WarehouseInfosController@checkAndAutoFillPositionLot')->name('warehouseInfo.checkAndAutoFillPositionLot');

            Route::get('/borrowIndex/exportBorrowIndex', 'Warehouse\WarehouseInfosController@exportBorrowIndex')->name('warehouseInfo.borrowIndex.exportBorrowIndex');
            Route::get('/borrowIndex/printBorrowIndex', 'Warehouse\WarehouseInfosController@printBorrowIndex')->name('warehouseInfo.borrowIndex.printBorrowIndex');

            Route::get('/prepickIndex/exportPrepickIndex', 'Warehouse\WarehouseInfosController@exportPrepickIndex')->name('warehouseInfo.prepickIndex.exportPrepickIndex');
            Route::get('/prepickIndex/printPrepickIndex', 'Warehouse\WarehouseInfosController@printPrepickIndex')->name('warehouseInfo.prepickIndex.printPrepickIndex');

            Route::post('/getQtyPositionProducts', 'Warehouse\WarehouseInfosController@getQtyPositionProducts')->name('warehouseInfo.getQtyPositionProducts');

            Route::get('/product_import_direct_details', 'Warehouse\WarehouseInfosController@productImportDirectDetails')->name('warehouseInfo.productImportDirectDetails');
            Route::get('/product_import_direct_details/searchData', 'Warehouse\WarehouseInfosController@productImportDirectDetailSearchData')->name('warehouseInfo.productImportDirectDetailSearchData');
            Route::get('/product_import_direct_details/print', 'Warehouse\WarehouseInfosController@productImportDirectDetailsPrint')->name('warehouseInfo.productImportDirectDetailsPrint');
            Route::get('/product_import_direct_details/export', 'Warehouse\WarehouseInfosController@productImportDirectDetailsExport')->name('warehouseInfo.productImportDirectDetailsExport');
        });

        Route::group(['prefix' => 'houses', 'middleware' => 'checkPermission:Quản lý kho'], function() {
            Route::get('/create', 'Warehouse\HousesController@create')->name('house.create');
            Route::get('/{id}/edit', 'Warehouse\HousesController@edit')->name('house.edit');
            Route::get('/', 'Warehouse\HousesController@index')->name('house.index');
            Route::get('/searchData', 'Warehouse\HousesController@searchData')->name('house.searchData');
            Route::post('/', 'Warehouse\HousesController@store')->name('house.store');
            Route::post('/{id}', 'Warehouse\HousesController@update')->name('house.update');
            Route::get('/{id}/delete', 'Warehouse\HousesController@delete')->name('house.delete');
        });

        Route::group(['prefix' => 'rows', 'middleware' => 'checkPermission:Quản lý kho'], function() {
            Route::get('/create', 'Warehouse\RowsController@create')->name('row.create');
            Route::get('/{id}/edit', 'Warehouse\RowsController@edit')->name('row.edit');
            Route::get('/', 'Warehouse\RowsController@index')->name('row.index');
            Route::get('/searchData', 'Warehouse\RowsController@searchData')->name('row.searchData');
            Route::post('/', 'Warehouse\RowsController@store')->name('row.store');
            Route::post('/{id}', 'Warehouse\RowsController@update')->name('row.update');
            Route::get('/{id}/delete', 'Warehouse\RowsController@delete')->name('row.delete');
        });

        Route::group(['prefix' => 'spaces', 'middleware' => 'checkPermission:Quản lý kho'], function() {
            Route::get('/create', 'Warehouse\SpacesController@create')->name('space.create');
            Route::get('/{id}/edit', 'Warehouse\SpacesController@edit')->name('space.edit');
            Route::get('/', 'Warehouse\SpacesController@index')->name('space.index');
            Route::get('/searchData', 'Warehouse\SpacesController@searchData')->name('space.searchData');
            Route::post('/', 'Warehouse\SpacesController@store')->name('space.store');
            Route::post('/{id}', 'Warehouse\SpacesController@update')->name('space.update');
            Route::get('/{id}/delete', 'Warehouse\SpacesController@delete')->name('space.delete');
        });

        Route::group(['prefix' => 'positions', 'middleware' => 'checkPermission:Quản lý kho'], function() {
            Route::get('/create', 'Warehouse\PositionsController@create')->name('position.create');
            Route::get('/{id}/edit', 'Warehouse\PositionsController@edit')->name('position.edit');
            Route::get('/', 'Warehouse\PositionsController@index')->name('position.index');
            Route::get('/searchData', 'Warehouse\PositionsController@searchData')->name('position.searchData');
            Route::post('/', 'Warehouse\PositionsController@store')->name('position.store');
            Route::post('/{id}', 'Warehouse\PositionsController@update')->name('position.update');
            Route::get('/{id}/delete', 'Warehouse\PositionsController@delete')->name('position.delete');
        });

        // Quản lý yêu cầu chuyển hàng nhập thẳng
        Route::group(['prefix' => 'product_import_direct_transfer_requests'], function() {
            Route::get('/create', 'Warehouse\ProductImportDirectTransferController@create')->name('productImportDirectTransfers.create');
            Route::get('/{id}/edit', 'Warehouse\ProductImportDirectTransferController@edit')->name('productImportDirectTransfers.edit');
            Route::get('/{id}/show', 'Warehouse\ProductImportDirectTransferController@show')->name('productImportDirectTransfers.show');
            Route::get('/{id}/delete', 'Warehouse\ProductImportDirectTransferController@delete')->name('productImportDirectTransfers.delete');
            Route::post('/{id}/update', 'Warehouse\ProductImportDirectTransferController@update')->name('productImportDirectTransfers.update');
            Route::post('/{id}/approve', 'Warehouse\ProductImportDirectTransferController@approve')->name('productImportDirectTransfers.approve');
            Route::get('/{id}/print', 'Warehouse\ProductImportDirectTransferController@print')->name('productImportDirectTransfers.print');
            Route::get('/', 'Warehouse\ProductImportDirectTransferController@index')->name('productImportDirectTransfers.index');
            Route::post('/', 'Warehouse\ProductImportDirectTransferController@store')->name('productImportDirectTransfers.store');
            Route::get('/getEmployeeProductImportDirect', 'Warehouse\ProductImportDirectTransferController@getEmployeeProductImportDirect')->name('productImportDirectTransfers.getEmployeeProductImportDirect');
            Route::get('/searchData', 'Warehouse\ProductImportDirectTransferController@searchData')->name('productImportDirectTransfers.searchData');
            Route::get('/printList', 'Warehouse\ProductImportDirectTransferController@printList')->name('productImportDirectTransfers.printList');
            Route::get('/exportList', 'Warehouse\ProductImportDirectTransferController@exportList')->name('productImportDirectTransfers.exportList');
        });

        // Quản lý yêu cầu chuyển hàng
        Route::group(['prefix' => 'product_transfer_requests'], function() {
            Route::get('/create', 'Warehouse\ProductTransferRequestsController@create')->name('productTransferRequest.create');
            Route::get('/{id}/edit', 'Warehouse\ProductTransferRequestsController@edit')->name('productTransferRequest.edit');
            Route::get('/{id}/show', 'Warehouse\ProductTransferRequestsController@show')->name('productTransferRequest.show');
            Route::get('/', 'Warehouse\ProductTransferRequestsController@index')->name('productTransferRequest.index');
            Route::get('/all', 'Warehouse\ProductTransferRequestsController@all')->name('productTransferRequest.all');
            Route::get('/forAccounting', 'Warehouse\ProductTransferRequestsController@forAccounting')->name('productTransferRequest.forAccounting');
            Route::get('/searchData', 'Warehouse\ProductTransferRequestsController@searchData')->name('productTransferRequest.searchData');
            Route::post('/', 'Warehouse\ProductTransferRequestsController@store')->name('productTransferRequest.store');
            Route::post('/{id}', 'Warehouse\ProductTransferRequestsController@update')->name('productTransferRequest.update');
            Route::post('/{id}/reject', 'Warehouse\ProductTransferRequestsController@reject')->name('productTransferRequest.reject');
            Route::get('/{id}/getDataForProductExportRequest', 'Warehouse\ProductTransferRequestsController@getDataForProductExportRequest')->name('productTransferRequest.getDataForProductExportRequest');
            Route::get('/{id}/print', 'Warehouse\ProductTransferRequestsController@print')->name('productTransferRequest.print');
            Route::get('/{id}/delete', 'Warehouse\ProductTransferRequestsController@delete')->name('productTransferRequest.delete');
            Route::post('/{id}/deleteFile', 'Warehouse\ProductTransferRequestsController@deleteFile')->name('productTransferRequest.deleteFile');
        });

        // Quản lý yêu cầu xuất hàng
        Route::group(['prefix' => 'product_export_requests'], function() {
            Route::get('{id}/getDataForDeliveryRequest', 'Warehouse\ProductExportRequestsController@getDataForDeliveryRequest')->name('productExportRequest.getDataForDeliveryRequest');
            Route::post('/{id}/manager-approve', 'Warehouse\ProductExportRequestsController@managerApprove')->name('productExportRequest.managerApprove');
            Route::post('/{id}/switch-board-of-manager', 'Warehouse\ProductExportRequestsController@switchBoardOfManager')->name('productExportRequest.switchBoardOfManager');
            Route::get('/for-manager', 'Warehouse\ProductExportRequestsController@forManager')->name('productExportRequest.forManager');
            Route::get('/create', 'Warehouse\ProductExportRequestsController@create')->name('productExportRequest.create');
            Route::get('/{id}/edit', 'Warehouse\ProductExportRequestsController@edit')->name('productExportRequest.edit');
            Route::get('/{id}/show', 'Warehouse\ProductExportRequestsController@show')->name('productExportRequest.show');
            Route::get('/all', 'Warehouse\ProductExportRequestsController@all')->name('productExportRequest.all');
            Route::get('/', 'Warehouse\ProductExportRequestsController@index')->name('productExportRequest.index');
            Route::get('/forAccounting', 'Warehouse\ProductExportRequestsController@forAccounting')->name('productExportRequest.forAccounting');
            Route::get('/searchData', 'Warehouse\ProductExportRequestsController@searchData')->name('productExportRequest.searchData');
            Route::post('/', 'Warehouse\ProductExportRequestsController@store')->name('productExportRequest.store')->middleware('checkDueConfigs');
            Route::post('/{id}', 'Warehouse\ProductExportRequestsController@update')->name('productExportRequest.update')->middleware('checkDueConfigs');
            Route::get('/{id}/getDataForWarehouseExportRequest', 'Warehouse\ProductExportRequestsController@getDataForWarehouseExportRequest')->name('productExportRequest.getDataForWarehouseExportRequest');
            Route::get('/{id}/getDataForBorrowReturn', 'Warehouse\ProductExportRequestsController@getDataForBorrowReturn')->name('productExportRequest.getDataForBorrowReturn');
            Route::get('/{id}/getDataForBorrowExtend', 'Warehouse\ProductExportRequestsController@getDataForBorrowExtend')->name('productExportRequest.getDataForBorrowExtend');
            Route::get('/{id}/getDataForSaleReturn', 'Warehouse\ProductExportRequestsController@getDataForSaleReturn')->name('productExportRequest.getDataForSaleReturn');
            Route::get('/{id}/getDataForOther', 'Warehouse\ProductExportRequestsController@getDataForOther')->name('productExportRequest.getDataForOther');
            Route::get('/{id}/getDataForBorrowSell', 'Warehouse\ProductExportRequestsController@getDataForBorrowSell')->name('productExportRequest.getDataForBorrowSell');
            Route::get('/{id}/getDataForBorrowExport', 'Warehouse\ProductExportRequestsController@getDataForBorrowExport')->name('productExportRequest.getDataForBorrowExport');
            Route::get('/{id}/getDataForInstallRequest', 'Warehouse\ProductExportRequestsController@getDataForInstallRequest')->name('productExportRequest.getDataForInstallRequest');
            Route::get('/{id}/print', 'Warehouse\ProductExportRequestsController@print')->name('productExportRequest.print');
            Route::get('/{id}/printMove', 'Warehouse\ProductExportRequestsController@printMove')->name('productExportRequest.printMove');
            Route::get('/{id}/exportListProduct', 'Warehouse\ProductExportRequestsController@exportListProduct')->name('productExportRequest.exportListProduct');
            Route::get('/{id}/print-acceptance-delivery-report', 'Warehouse\ProductExportRequestsController@printAcceptanceDeliveryReport')->name('productExportRequest.printAcceptanceDeliveryReport');
            Route::get('/{id}/cancel', 'Warehouse\ProductExportRequestsController@cancel')->name('productExportRequest.cancel');
            Route::post('/{id}/deny', 'Warehouse\ProductExportRequestsController@deny')->name('productExportRequest.deny');
            Route::get('/{id}/getApproveInfo', 'Warehouse\ProductExportRequestsController@getApproveInfo')->name('productExportRequest.getApproveInfo');
            Route::post('/{id}/deleteFile', 'Warehouse\ProductExportRequestsController@deleteFile')->name('productExportRequest.deleteFile');
            Route::get('/{id}/getDataForBillIncomeRequestDetailDetail', 'Warehouse\ProductExportRequestsController@getDataForBillIncomeRequestDetailDetail');
            Route::get('/{id}/getDataForBillPaymentRequestDetailDetail', 'Warehouse\ProductExportRequestsController@getDataForBillPaymentRequestDetailDetail');
            Route::get('/{id}/getDataForBillIncomeRequest', 'Warehouse\ProductExportRequestsController@getDataForBillIncomeRequest');
            Route::get('/{id}/getForAssignTask', 'Warehouse\ProductExportRequestsController@getForAssignTask');
            Route::get('/{id}/getDataForProductExport', 'Warehouse\ProductExportRequestsController@getDataForProductExport');

            Route::get('/reportProductExportRequest', 'Warehouse\ProductExportRequestsController@reportProductExportRequest')->name('productExportRequest.reportProductExportRequest');
            Route::get('/searchDataReportProductExportRequest', 'Warehouse\ProductExportRequestsController@searchDataReportProductExportRequest')->name('productExportRequest.searchDataReportProductExportRequest');
            Route::get('/sumDataReportProductExportRequest', 'Warehouse\ProductExportRequestsController@sumDataReportProductExportRequest')->name('productExportRequest.sumDataReportProductExportRequest');
            Route::get('/sumDataDetailReportProductExportRequest', 'Warehouse\ProductExportRequestsController@sumDataDetailReportProductExportRequest')->name('productExportRequest.sumDataDetailReportProductExportRequest');

            Route::get('/print-report-product-export-request', 'Warehouse\ProductExportRequestsController@printReportProductExportRequest')->name('productExportRequest.reportProductExportRequest.print');
            Route::get('/export-report-product-export-request', 'Warehouse\ProductExportRequestsController@exportReportProductExportRequest')->name('productExportRequest.reportProductExportRequest.export');

        });

        // Quản lý yêu cầu xuất ghép
        Route::group(['prefix' => 'join_export_requests'], function() {
            Route::get('/create', 'Warehouse\JoinExportRequestsController@create')->name('joinExportRequest.create');
            Route::get('/{id}/edit', 'Warehouse\JoinExportRequestsController@edit')->name('joinExportRequest.edit');
            Route::get('/{id}/show', 'Warehouse\JoinExportRequestsController@show')->name('joinExportRequest.show');
            Route::get('/', 'Warehouse\JoinExportRequestsController@index')->name('joinExportRequest.index');
            Route::get('/all', 'Warehouse\JoinExportRequestsController@all')->name('joinExportRequest.all');
            Route::get('/forAccounting', 'Warehouse\JoinExportRequestsController@forAccounting')->name('joinExportRequest.forAccounting');
            Route::get('/searchData', 'Warehouse\JoinExportRequestsController@searchData')->name('joinExportRequest.searchData');
            Route::post('/', 'Warehouse\JoinExportRequestsController@store')->name('joinExportRequest.store');
            Route::post('/{id}', 'Warehouse\JoinExportRequestsController@update')->name('joinExportRequest.update');
            Route::get('/{id}/getDataForWarehouseExportRequest', 'Warehouse\JoinExportRequestsController@getDataForWarehouseExportRequest')->name('joinExportRequest.getDataForWarehouseExportRequest');
            Route::get('/{id}/print', 'Warehouse\JoinExportRequestsController@print')->name('joinExportRequest.print');
            Route::get('/{id}/cancel', 'Warehouse\JoinExportRequestsController@cancel')->name('joinExportRequest.cancel');
            Route::post('/{id}/deny', 'Warehouse\JoinExportRequestsController@deny')->name('joinExportRequest.deny');
            Route::get('/{id}/getApproveInfo', 'Warehouse\JoinExportRequestsController@getApproveInfo')->name('joinExportRequest.getApproveInfo');
        });

        Route::group(['prefix' => 'split_export_requests'], function() {
            Route::get('/create', 'Warehouse\SplitExportRequestController@create')->name('splitExportRequest.create');
            Route::get('/{id}/edit', 'Warehouse\SplitExportRequestController@edit')->name('splitExportRequest.edit');
            Route::get('/{id}/show', 'Warehouse\SplitExportRequestController@show')->name('splitExportRequest.show');
            Route::get('/', 'Warehouse\SplitExportRequestController@index')->name('splitExportRequest.index');
            Route::get('/all', 'Warehouse\SplitExportRequestController@all')->name('splitExportRequest.all');
            Route::get('/forAccounting', 'Warehouse\SplitExportRequestController@forAccounting')->name('splitExportRequest.forAccounting');
            Route::get('/searchData', 'Warehouse\SplitExportRequestController@searchData')->name('splitExportRequest.searchData');
            Route::post('/', 'Warehouse\SplitExportRequestController@store')->name('splitExportRequest.store');
            Route::post('/{id}', 'Warehouse\SplitExportRequestController@update')->name('splitExportRequest.update');
            Route::get('/{id}/getDataForWarehouseExportRequest', 'Warehouse\SplitExportRequestController@getDataForWarehouseExportRequest')->name('splitExportRequest.getDataForWarehouseExportRequest');
            Route::get('/{id}/print', 'Warehouse\SplitExportRequestController@print')->name('splitExportRequest.print');
            Route::get('/{id}/cancel', 'Warehouse\SplitExportRequestController@cancel')->name('splitExportRequest.cancel');
            Route::post('/{id}/deny', 'Warehouse\SplitExportRequestController@deny')->name('splitExportRequest.deny');
            Route::get('/{id}/getApproveInfo', 'Warehouse\SplitExportRequestController@getApproveInfo')->name('splitExportRequest.getApproveInfo');
        });

        // Quản lý yêu cầu xuất giữ
        Route::group(['prefix' => 'product_prepick_requests'], function() {
            Route::get('/create', 'Warehouse\ProductPrepickRequestsController@create')->name('productPrepickRequest.create')->middleware('checkDueConfigs');
            Route::get('/{id}/edit', 'Warehouse\ProductPrepickRequestsController@edit')->name('productPrepickRequest.edit');
            Route::get('/{id}/show', 'Warehouse\ProductPrepickRequestsController@show')->name('productPrepickRequest.show');
            Route::get('/', 'Warehouse\ProductPrepickRequestsController@index')->name('productPrepickRequest.index');
            Route::get('/forAccounting', 'Warehouse\ProductPrepickRequestsController@forAccounting')->name('productPrepickRequest.forAccounting');
            Route::get('/all', 'Warehouse\ProductPrepickRequestsController@all')->name('productPrepickRequest.all');
            Route::get('/searchData', 'Warehouse\ProductPrepickRequestsController@searchData')->name('productPrepickRequest.searchData');
            Route::post('/', 'Warehouse\ProductPrepickRequestsController@store')->name('productPrepickRequest.store')->middleware('checkDueConfigs');
            Route::post('/{id}', 'Warehouse\ProductPrepickRequestsController@update')->name('productPrepickRequest.update')->middleware('checkDueConfigs');
            Route::get('/{id}/getDataForWarehousePrepickRequest', 'Warehouse\ProductPrepickRequestsController@getDataForWarehousePrepickRequest')->name('productPrepickRequest.getDataForWarehousePrepickRequest');
            Route::get('/{id}/print', 'Warehouse\ProductPrepickRequestsController@print')->name('productPrepickRequest.print');
            Route::post('/{id}/approve', 'Warehouse\ProductPrepickRequestsController@approve')->name('productPrepickRequest.approve');
            Route::post('/{id}/deny', 'Warehouse\ProductPrepickRequestsController@deny')->name('productPrepickRequest.deny');
            Route::get('/{id}/getApproveInfo', 'Warehouse\ProductPrepickRequestsController@getApproveInfo')->name('productPrepickRequest.getApproveInfo');
            Route::get('/{id}/delete', 'Warehouse\ProductPrepickRequestsController@delete')->name('productPrepickRequest.delete');
            Route::post('/{id}/deleteFile', 'Warehouse\ProductPrepickRequestsController@deleteFile')->name('productPrepickRequest.deleteFile');
            Route::get('/printList', 'Warehouse\ProductPrepickRequestsController@printList')->name('productPrepickRequest.printList');
            Route::get('/exportList', 'Warehouse\ProductPrepickRequestsController@exportList')->name('productPrepickRequest.exportList');
        });

        Route::group(['prefix' => 'borrow_sell_requests'], function() {
            Route::get('/create', 'Warehouse\BorrowSellRequestsController@create')->name('borrowSellRequest.create');
            // Route::get('/{id}/edit', 'Warehouse\BorrowSellRequestsController@edit')->name('borrowSellRequest.edit');
            Route::get('/{id}/manager-approve', 'Warehouse\BorrowSellRequestsController@managerApprove')->name('borrowSellRequest.managerApprove');
            Route::get('/{id}/switch-board-of-manager', 'Warehouse\BorrowSellRequestsController@switchBoardOfManager')->name('borrowSellRequest.switchBoardOfManager');
            Route::get('/{id}/show', 'Warehouse\BorrowSellRequestsController@show')->name('borrowSellRequest.show');
            Route::get('/', 'Warehouse\BorrowSellRequestsController@index')->name('borrowSellRequest.index');
            Route::get('/forAccounting', 'Warehouse\BorrowSellRequestsController@forAccounting')->name('borrowSellRequest.forAccounting');
            Route::get('/searchData', 'Warehouse\BorrowSellRequestsController@searchData')->name('borrowSellRequest.searchData');
            Route::post('/', 'Warehouse\BorrowSellRequestsController@store')->name('borrowSellRequest.store');
            // Route::post('/{id}', 'Warehouse\BorrowSellRequestsController@update')->name('borrowSellRequest.update');
            Route::get('/{id}/getDataForBorrowSell', 'Warehouse\BorrowSellRequestsController@getDataForBorrowSell')->name('borrowSellRequest.getDataForBorrowSell');
            Route::get('/{id}/getDataForReturn', 'Warehouse\BorrowSellRequestsController@getDataForReturn')->name('borrowSellRequest.getDataForReturn');
            Route::get('/{id}/print', 'Warehouse\BorrowSellRequestsController@print')->name('borrowSellRequest.print');
            Route::post('/{id}/deny', 'Warehouse\BorrowSellRequestsController@deny')->name('borrowSellRequest.deny');
            Route::get('/{id}/getApproveInfo', 'Warehouse\BorrowSellRequestsController@getApproveInfo')->name('borrowSellRequest.getApproveInfo');
        });

        Route::group(['prefix' => 'borrow_sells', 'middleware' => 'checkPermission:Kế toán kho'], function() {
            Route::get('/create', 'Warehouse\BorrowSellsController@create')->name('borrowSell.create');
            // Route::get('/{id}/edit', 'Warehouse\BorrowSellsController@edit')->name('borrowSell.edit');
            Route::get('/{id}/show', 'Warehouse\BorrowSellsController@show')->name('borrowSell.show');
            Route::get('/', 'Warehouse\BorrowSellsController@index')->name('borrowSell.index');
            Route::get('/searchData', 'Warehouse\BorrowSellsController@searchData')->name('borrowSell.searchData');
            Route::post('/', 'Warehouse\BorrowSellsController@store')->name('borrowSell.store');
            // Route::post('/{id}', 'Warehouse\BorrowSellsController@update')->name('borrowSell.update');
            Route::get('/{id}/print', 'Warehouse\BorrowSellsController@print')->name('borrowSell.print');
        });

        Route::group(['prefix' => 'borrow_export_requests'], function() {
            Route::get('/create', 'Warehouse\BorrowExportRequestController@create')->name('borrowExportRequest.create');
            // Route::get('/{id}/edit', 'Warehouse\BorrowExportRequestController@edit')->name('borrowExportRequest.edit');
            Route::get('/{id}/show', 'Warehouse\BorrowExportRequestController@show')->name('borrowExportRequest.show');
            Route::get('/', 'Warehouse\BorrowExportRequestController@index')->name('borrowExportRequest.index');
            Route::get('/forAccounting', 'Warehouse\BorrowExportRequestController@forAccounting')->name('borrowExportRequest.forAccounting');
            Route::get('/searchData', 'Warehouse\BorrowExportRequestController@searchData')->name('borrowExportRequest.searchData');
            Route::post('/', 'Warehouse\BorrowExportRequestController@store')->name('borrowExportRequest.store');
            // Route::post('/{id}', 'Warehouse\BorrowExportRequestController@update')->name('borrowExportRequest.update');
            Route::get('/{id}/getDataForBorrowExport', 'Warehouse\BorrowExportRequestController@getDataForBorrowExport')->name('borrowExportRequest.getDataForBorrowExport');
            Route::get('/{id}/getDataForReturn', 'Warehouse\BorrowExportRequestController@getDataForReturn')->name('borrowExportRequest.getDataForReturn');
            Route::get('/{id}/print', 'Warehouse\BorrowExportRequestController@print')->name('borrowExportRequest.print');
            Route::post('/{id}/deny', 'Warehouse\BorrowExportRequestController@deny')->name('borrowExportRequest.deny');
        });

        Route::group(['prefix' => 'borrow_exports', 'middleware' => 'checkPermission:Kế toán kho'], function() {
            Route::get('/create', 'Warehouse\BorrowExportController@create')->name('borrowExport.create');
            // Route::get('/{id}/edit', 'Warehouse\BorrowExportController@edit')->name('borrowExport.edit');
            Route::get('/{id}/show', 'Warehouse\BorrowExportController@show')->name('borrowExport.show');
            Route::get('/', 'Warehouse\BorrowExportController@index')->name('borrowExport.index');
            Route::get('/searchData', 'Warehouse\BorrowExportController@searchData')->name('borrowExport.searchData');
            Route::post('/', 'Warehouse\BorrowExportController@store')->name('borrowExport.store');
            // Route::post('/{id}', 'Warehouse\BorrowExportController@update')->name('borrowExport.update');
            Route::get('/{id}/print', 'Warehouse\BorrowExportController@print')->name('borrowExport.print');
        });

        // Quản lý đề nghị xuất kho
        Route::group(['prefix' => 'warehouse_export_requests'], function() {
            Route::get('/create', 'Warehouse\WarehouseExportRequestsController@create')->name('warehouseExportRequest.create');
            Route::get('/{id}/edit', 'Warehouse\WarehouseExportRequestsController@edit')->name('warehouseExportRequest.edit');
            Route::get('/{id}/show', 'Warehouse\WarehouseExportRequestsController@show')->name('warehouseExportRequest.show');
            Route::get('/', 'Warehouse\WarehouseExportRequestsController@index')->name('warehouseExportRequest.index');
            Route::get('/forWarehouse', 'Warehouse\WarehouseExportRequestsController@forWarehouse')->name('warehouseExportRequest.forWarehouse');
            // Route::get('/all', 'Warehouse\WarehouseExportRequestsController@all')->name('warehouseExportRequest.all');
            Route::get('/searchData', 'Warehouse\WarehouseExportRequestsController@searchData')->name('warehouseExportRequest.searchData');
            Route::post('/', 'Warehouse\WarehouseExportRequestsController@store')->name('warehouseExportRequest.store');
            Route::post('/{id}', 'Warehouse\WarehouseExportRequestsController@update')->name('warehouseExportRequest.update');
            Route::get('/{id}/getDataForWarehouseExport', 'Warehouse\WarehouseExportRequestsController@getDataForWarehouseExport')->name('warehouseExportRequest.getDataForWarehouseExport');
            Route::get('/{id}/print', 'Warehouse\WarehouseExportRequestsController@print')->name('warehouseExportRequest.print');
            Route::get('/{id}/printMove', 'Warehouse\WarehouseExportRequestsController@printMove')->name('warehouseExportRequest.printMove');
            Route::post('/{id}/deny', 'Warehouse\WarehouseExportRequestsController@deny')->name('warehouseExportRequest.deny');
            Route::get('/{id}/cancel', 'Warehouse\WarehouseExportRequestsController@cancel')->name('warehouseExportRequest.cancel');
        });

        // Quản lý đề nghị xuất giữ
        Route::group(['prefix' => 'warehouse_prepick_requests'], function() {
            Route::get('/create', 'Warehouse\WarehousePrepickRequestsController@create')->name('warehousePrepickRequest.create');
            Route::get('/{id}/edit', 'Warehouse\WarehousePrepickRequestsController@edit')->name('warehousePrepickRequest.edit');
            Route::get('/{id}/show', 'Warehouse\WarehousePrepickRequestsController@show')->name('warehousePrepickRequest.show');
            Route::get('/', 'Warehouse\WarehousePrepickRequestsController@index')->name('warehousePrepickRequest.index');
            Route::get('/all', 'Warehouse\WarehousePrepickRequestsController@all')->name('warehousePrepickRequest.all');
            Route::get('/searchData', 'Warehouse\WarehousePrepickRequestsController@searchData')->name('warehousePrepickRequest.searchData');
            Route::post('/approve', 'Warehouse\WarehousePrepickRequestsController@approve')->name('warehousePrepickRequest.approve');
            Route::post('/', 'Warehouse\WarehousePrepickRequestsController@store')->name('warehousePrepickRequest.store');
            Route::post('/{id}', 'Warehouse\WarehousePrepickRequestsController@update')->name('warehousePrepickRequest.update');
            Route::get('/{id}/print', 'Warehouse\WarehousePrepickRequestsController@print')->name('warehousePrepickRequest.print');
            Route::get('/{id}/delete', 'Warehouse\WarehousePrepickRequestsController@delete')->name('warehousePrepickRequest.delete');
            Route::post('/{id}/deleteFile', 'Warehouse\WarehousePrepickRequestsController@deleteFile')->name('warehousePrepickRequest.deleteFile');
            Route::get('/printList', 'Warehouse\WarehousePrepickRequestsController@printList')->name('warehousePrepickRequest.printList');
            Route::get('/exportList', 'Warehouse\WarehousePrepickRequestsController@exportList')->name('warehousePrepickRequest.exportList');
        });

        // Quản lý xuất giữ
        // Route::group(['prefix' => 'warehouse_prepicks'], function() {
        //     Route::get('/create', 'Warehouse\WarehousePrepicksController@create')->name('warehousePrepick.create')->middleware('checkPermission:Thủ kho');
        //     Route::get('/{id}/edit', 'Warehouse\WarehousePrepicksController@edit')->name('warehousePrepick.edit');
        //     Route::get('/{id}/show', 'Warehouse\WarehousePrepicksController@show')->name('warehousePrepick.show');
        //     Route::get('/', 'Warehouse\WarehousePrepicksController@index')->name('warehousePrepick.index');
        //     Route::get('/forWarehouse', 'Warehouse\WarehousePrepicksController@forAccounting')->name('warehousePrepick.forWarehouse');
        //     Route::get('/searchData', 'Warehouse\WarehousePrepicksController@searchData')->name('warehousePrepick.searchData');
        //     Route::post('/', 'Warehouse\WarehousePrepicksController@store')->name('warehousePrepick.store')->middleware('checkPermission:Thủ kho');
        //     Route::post('/{id}', 'Warehouse\WarehousePrepicksController@update')->name('warehousePrepick.update');
        //     Route::get('/{id}/print', 'Warehouse\WarehousePrepicksController@print')->name('warehousePrepick.print');
        // });

        // Quản lý xuất kho
        Route::group(['prefix' => 'warehouse_exports'], function() {
            Route::get('/create', 'Warehouse\WarehouseExportsController@create')->name('warehouseExport.create');
            Route::get('/{id}/edit', 'Warehouse\WarehouseExportsController@edit')->name('warehouseExport.edit');
            Route::get('/{id}/show', 'Warehouse\WarehouseExportsController@show')->name('warehouseExport.show');
            Route::get('/all', 'Warehouse\WarehouseExportsController@all')->name('warehouseExport.all')->middleware('checkPermission:Xem tất cả phiếu xuất nhập kho');
            Route::get('/', 'Warehouse\WarehouseExportsController@index')->name('warehouseExport.index');
            Route::get('/searchData', 'Warehouse\WarehouseExportsController@searchData')->name('warehouseExport.searchData');
            Route::post('/', 'Warehouse\WarehouseExportsController@store')->name('warehouseExport.store');
            Route::get('/{id}/getDataForShow', 'Warehouse\WarehouseExportsController@getDataForShow')->name('warehouseExport.getDataForShow');
            Route::get('/{id}/getDataForBillPaymentRequest', 'Warehouse\WarehouseExportsController@getDataForBillPaymentRequest');
            Route::post('/{id}', 'Warehouse\WarehouseExportsController@update')->name('warehouseExport.update');
            Route::get('/{id}/print', 'Warehouse\WarehouseExportsController@print')->name('warehouseExport.print');
            Route::get('/{id}/getDataForProductExport', 'Warehouse\WarehouseExportsController@getDataForProductExport')->name('warehouseExport.getDataForProductExport');
            Route::get('/{id}/getDataForHandoverRecord', 'Warehouse\WarehouseExportsController@getDataForHandoverRecord')->name('warehouseExport.getDataForHandoverRecord');
            Route::get('/{id}/getDataForShow', 'Warehouse\WarehouseExportsController@getDataForShow')->name('warehouseExport.getDataForShow');
            Route::get('/{id}/getDataForReImport', 'Warehouse\WarehouseExportsController@getDataForReImport')->name('warehouseExport.getDataForReImport');
            Route::get('/{id}/pick', 'Warehouse\WarehouseExportsController@pick')->name('warehouseExport.pick');
            Route::get('/{id}/cancel', 'Warehouse\WarehouseExportsController@cancel')->name('warehouseExport.cancel');
            Route::get('/{id}/printPick', 'Warehouse\WarehouseExportsController@printPick')->name('warehouseExport.printPick');
            Route::post('/{id}/deleteFile', 'Warehouse\WarehouseExportsController@deleteFile')->name('warehouseExport.deleteFile');
            Route::post('/{id}/deny', 'Warehouse\WarehouseExportsController@deny')->name('warehouseExport.deny');
            Route::get('/{id}/reExport', 'Warehouse\WarehouseExportsController@reExport')->name('warehouseExport.reExport');
            Route::post('/{id}/reExportStore', 'Warehouse\WarehouseExportsController@reExportStore')->name('warehouseExport.reExportStore');
            Route::post('/{id}/printExpect', 'Warehouse\WarehouseExportsController@printExpect')->name('warehouseExport.printExpect');
            Route::get('/{id}/print-acceptance-delivery-report', 'Warehouse\WarehouseExportsController@printAcceptanceDeliveryReport')->name('warehouseExport.printAcceptanceDeliveryReport');
            Route::get('/{id}/print-acceptance-report', 'Warehouse\WarehouseExportsController@printAcceptanceReport')->name('warehouseExport.printAcceptanceReport');
            Route::get('/{id}/employees-install-plan', 'Warehouse\WarehouseExportsController@getEmployeesInstallPlan')->name('warehouseExport.getEmployeesInstallPlan');
			Route::get('/{id}/printDeliveryReport', 'Warehouse\WarehouseExportsController@printDeliveryReport')->name('warehouseExport.printDeliveryReport');
			Route::get('/{id}/printEquipmentReport', 'Warehouse\WarehouseExportsController@printEquipmentReport')->name('warehouseExport.printEquipmentReport');
            Route::get('/{id}/printPreliminaryHandoverReport', 'Warehouse\WarehouseExportsController@printPreliminaryHandoverReport')->name('warehouseExport.printPreliminaryHandoverReport');
        });

        Route::group(['prefix' => 'warehouse_reimports'], function() {
            Route::get('/create', 'Warehouse\WarehouseReImportsController@create')->name('warehouseReImport.create');
            Route::get('/{id}/show', 'Warehouse\WarehouseReImportsController@show')->name('warehouseReImport.show');
            Route::get('/all', 'Warehouse\WarehouseReImportsController@all')->name('warehouseReImport.all');
            Route::get('/', 'Warehouse\WarehouseReImportsController@index')->name('warehouseReImport.index');
            Route::get('/searchData', 'Warehouse\WarehouseReImportsController@searchData')->name('warehouseReImport.searchData');
            Route::post('/', 'Warehouse\WarehouseReImportsController@store')->name('warehouseReImport.store');
            Route::get('/{id}/print', 'Warehouse\WarehouseReImportsController@print')->name('warehouseReImport.print');
        });

        Route::group(['prefix' => 'product_exports'], function() {
            Route::get('/create', 'Warehouse\ProductExportsController@create')->name('productExport.create');
            Route::get('/{id}/edit', 'Warehouse\ProductExportsController@edit')->name('productExport.edit');
            Route::get('/{id}/getDataForShow', 'Warehouse\ProductExportsController@getDataForShow')->name('productExport.getDataForShow');
            Route::get('/{id}/show', 'Warehouse\ProductExportsController@show')->name('productExport.show');
            Route::get('/all', 'Warehouse\ProductExportsController@all')->name('productExport.all');
            Route::get('/forAccounting', 'Warehouse\ProductExportsController@forAccounting')->name('productExport.forAccounting');
            Route::get('/', 'Warehouse\ProductExportsController@index')->name('productExport.index');
            Route::get('/searchData', 'Warehouse\ProductExportsController@searchData')->name('productExport.searchData');
            Route::post('/', 'Warehouse\ProductExportsController@store')->name('productExport.store');
            Route::post('/{id}', 'Warehouse\ProductExportsController@update')->name('productExport.update');
            Route::get('/{id}/print', 'Warehouse\ProductExportsController@print')->name('productExport.print');
            Route::get('/{id}/getDataForBillIncomeReport', 'Warehouse\ProductExportsController@getDataForBillIncomeReport')->name('productExport.getDataForBillIncomeReport');
        });

        Route::group(['prefix' => 'warehouse_transfers'], function() {
            Route::get('/create', 'Warehouse\WarehouseTransfersController@create')->name('warehouseTransfer.create');
            Route::get('/{id}/show', 'Warehouse\WarehouseTransfersController@show')->name('warehouseTransfer.show');
            Route::get('/', 'Warehouse\WarehouseTransfersController@index')->name('warehouseTransfer.index');
            Route::get('/all', 'Warehouse\WarehouseTransfersController@all')->name('warehouseTransfer.all');
            Route::get('/forAccounting', 'Warehouse\WarehouseTransfersController@forAccounting')->name('warehouseTransfer.forAccounting');
            Route::get('/searchData', 'Warehouse\WarehouseTransfersController@searchData')->name('warehouseTransfer.searchData');
            Route::post('/', 'Warehouse\WarehouseTransfersController@store')->name('warehouseTransfer.store');
            Route::get('/{id}/print', 'Warehouse\WarehouseTransfersController@print')->name('warehouseTransfer.print');
            Route::get('/{id}/getDataForProductTransfer', 'Warehouse\WarehouseTransfersController@getDataForProductTransfer')->name('warehouseTransfer.getDataForProductTransfer');
        });

        Route::group(['prefix' => 'product_transfers'], function() {
            Route::get('/', 'Warehouse\ProductTransfersController@index')->name('productTransfer.index');
            Route::get('/searchData', 'Warehouse\ProductTransfersController@searchData')->name('productTransfer.searchData');
            Route::get('/create', 'Warehouse\ProductTransfersController@create')->name('productTransfer.create');
            Route::get('/{id}/edit', 'Warehouse\ProductTransfersController@edit')->name('productTransfer.edit');
            Route::get('/{id}/show', 'Warehouse\ProductTransfersController@show')->name('productTransfer.show');
            Route::post('/', 'Warehouse\ProductTransfersController@store')->name('productTransfer.store');
            Route::post('/{id}/update', 'Warehouse\ProductTransfersController@update')->name('productTransfer.update');
            Route::get('/{id}/print', 'Warehouse\ProductTransfersController@print')->name('productTransfer.print');
            Route::get('/{id}/export', 'Warehouse\ProductTransfersController@export')->name('productTransfer.export');
            Route::get('/printList', 'Warehouse\ProductTransfersController@printList')->name('productTransfer.printList');
            Route::get('/exportList', 'Warehouse\ProductTransfersController@exportList')->name('productTransfer.exportList');
            Route::get('/{id}/getDataProduct', 'Warehouse\ProductTransfersController@getDataProduct')->name('productTransfer.getDataProduct');
            Route::get('/{id}/delete', 'Warehouse\ProductTransfersController@delete')->name('productTransfer.delete');
            Route::post('/stockOfProducts', 'Warehouse\ProductTransfersController@stockOfProducts')->name('productTransfer.stockOfProducts');
        });

        Route::group(['prefix' => 'position_transfers'], function() {
            Route::get('/create', 'Warehouse\PositionTransfersController@create')->name('positionTransfer.create')->middleware('checkPermission:Điều chuyển vị trí');
            Route::get('/{id}/show', 'Warehouse\PositionTransfersController@show')->name('positionTransfer.show');
            Route::get('/{id}/edit', 'Warehouse\PositionTransfersController@edit')->name('positionTransfer.edit');
            Route::get('/{id}/delete', 'Warehouse\PositionTransfersController@delete')->name('positionTransfer.delete');
            Route::get('/', 'Warehouse\PositionTransfersController@index')->name('positionTransfer.index');
            Route::get('/all', 'Warehouse\PositionTransfersController@all')->name('positionTransfer.all');
            Route::get('/searchData', 'Warehouse\PositionTransfersController@searchData')->name('positionTransfer.searchData');
            Route::post('/', 'Warehouse\PositionTransfersController@store')->name('positionTransfer.store');
            Route::post('/{id}/update', 'Warehouse\PositionTransfersController@update')->name('positionTransfer.update');
            Route::get('/{id}/print', 'Warehouse\PositionTransfersController@print')->name('positionTransfer.print');
            Route::post('/printExpect', 'Warehouse\PositionTransfersController@printExpect')->name('positionTransfer.printExpect');
            Route::get('/inventoryExport', 'Warehouse\PositionTransfersController@inventoryExport')->name('positionTransfer.inventoryExport');
            Route::get('/inventoryImport', 'Warehouse\PositionTransfersController@inventoryImport')->name('positionTransfer.inventoryImport');
            Route::post('/inventoryExportStore', 'Warehouse\PositionTransfersController@inventoryExportStore')->name('positionTransfer.inventoryExportStore');
            Route::post('/inventoryImportStore', 'Warehouse\PositionTransfersController@inventoryImportStore')->name('positionTransfer.inventoryImportStore');
            Route::get('/selfInventoryExport', 'Warehouse\PositionTransfersController@selfInventoryExport')->name('positionTransfer.selfInventoryExport');
            Route::post('/selfInventoryExportStore', 'Warehouse\PositionTransfersController@selfInventoryExportStore')->name('positionTransfer.selfInventoryExportStore');
            Route::get('/selfInventoryImport', 'Warehouse\PositionTransfersController@selfInventoryImport')->name('positionTransfer.selfInventoryImport');
            Route::post('/selfInventoryImportStore', 'Warehouse\PositionTransfersController@selfInventoryImportStore')->name('positionTransfer.selfInventoryImportStore');
            Route::post('/{id}/deleteFile', 'Warehouse\PositionTransfersController@deleteFile')->name('positionTransfer.deleteFile');
        });

        // Route::group(['prefix' => 'prepick_transfers'], function() {
        //     Route::get('/create', 'Warehouse\PrepickTransfersController@create')->name('prepickTransfer.create');
        //     Route::get('/{id}/show', 'Warehouse\PrepickTransfersController@show')->name('prepickTransfer.show');
        //     Route::get('/', 'Warehouse\PrepickTransfersController@index')->name('prepickTransfer.index');
        //     Route::get('/forAccounting', 'Warehouse\PrepickTransfersController@forAccounting')->name('prepickTransfer.forAccounting');
        //     Route::get('/searchData', 'Warehouse\PrepickTransfersController@searchData')->name('prepickTransfer.searchData');
        //     Route::post('/', 'Warehouse\PrepickTransfersController@store')->name('prepickTransfer.store');
        //     Route::get('/{id}/deny', 'Warehouse\PrepickTransfersController@deny')->name('prepickTransfer.deny');
        //     Route::get('/{id}/approve', 'Warehouse\PrepickTransfersController@approve')->name('prepickTransfer.approve');
        // });

		Route::group(['prefix' => 'prepick_transfer2'], function() {
            Route::get('/create', 'Warehouse\PrepickTransfer2Controller@create')->name('PrepickTransfer2.create')->middleware('checkDueConfigs');
            Route::get('/{id}/show', 'Warehouse\PrepickTransfer2Controller@show')->name('PrepickTransfer2.show');
            Route::get('/{id}/edit', 'Warehouse\PrepickTransfer2Controller@edit')->name('PrepickTransfer2.edit');
            Route::get('/', 'Warehouse\PrepickTransfer2Controller@index')->name('PrepickTransfer2.index');
            Route::get('/searchData', 'Warehouse\PrepickTransfer2Controller@searchData')->name('PrepickTransfer2.searchData');
            Route::post('/checkSwitchApprove', 'Warehouse\PrepickTransfer2Controller@checkSwitchApprove')->name('PrepickTransfer2.checkSwitchApprove');

            Route::post('/', 'Warehouse\PrepickTransfer2Controller@store')->name('PrepickTransfer2.store')->middleware('checkDueConfigs');
            Route::post('/{id}/update', 'Warehouse\PrepickTransfer2Controller@update')->name('PrepickTransfer2.update')->middleware('checkDueConfigs');
            Route::post('/{id}/approve', 'Warehouse\PrepickTransfer2Controller@approve')->name('PrepickTransfer2.approve');
            Route::post('/{id}/deleteFile', 'Warehouse\PrepickTransfer2Controller@deleteFile')->name('PrepickTransfer2.deleteFile');
            Route::get('/{id}/delete', 'Warehouse\PrepickTransfer2Controller@delete')->name('PrepickTransfer2.delete');
            Route::get('/printList', 'Warehouse\PrepickTransfer2Controller@printList')->name('PrepickTransfer2.printList');
            Route::get('/exportList', 'Warehouse\PrepickTransfer2Controller@exportList')->name('PrepickTransfer2.exportList');
            Route::get('/{id}/print', 'Warehouse\PrepickTransfer2Controller@print')->name('PrepickTransfer2.print');
        });

        // Quản lý yêu cầu nhập hàng
        Route::group(['prefix' => 'product_import_requests'], function() {
            Route::get('/create', 'Warehouse\ProductImportRequestsController@create')->name('productImportRequest.create')->middleware('checkDueConfigs');
            Route::get('/all', 'Warehouse\ProductImportRequestsController@all')->name('productImportRequest.all');
            Route::get('/{id}/edit', 'Warehouse\ProductImportRequestsController@edit')->name('productImportRequest.edit');
            Route::get('/{id}/show', 'Warehouse\ProductImportRequestsController@show')->name('productImportRequest.show');
            Route::get('/', 'Warehouse\ProductImportRequestsController@index')->name('productImportRequest.index');
            Route::get('/forAccounting', 'Warehouse\ProductImportRequestsController@forAccounting')->name('productImportRequest.forAccounting')->middleware('checkPermission:Kế toán kho');
            Route::get('/forManager', 'Warehouse\ProductImportRequestsController@forManager')->name('productImportRequest.forManager');
            Route::get('/searchData', 'Warehouse\ProductImportRequestsController@searchData')->name('productImportRequest.searchData');
            Route::post('/', 'Warehouse\ProductImportRequestsController@store')->name('productImportRequest.store')->middleware('checkDueConfigs');
            Route::post('/{id}', 'Warehouse\ProductImportRequestsController@update')->name('productImportRequest.update')->middleware('checkDueConfigs');
            Route::get('/{id}/getDataForWarehouseImportRequest', 'Warehouse\ProductImportRequestsController@getDataForWarehouseImportRequest')->name('productImportRequest.getDataForWarehouseImportRequest');
            Route::get('/{id}/getDataForSupplierReturn', 'Warehouse\ProductImportRequestsController@getDataForSupplierReturn')->name('productImportRequest.getDataForSupplierReturn');
            Route::get('/{id}/print', 'Warehouse\ProductImportRequestsController@print')->name('productImportRequest.print');
            Route::get('/{id}/cancel', 'Warehouse\ProductImportRequestsController@cancel')->name('productImportRequest.cancel');
            Route::post('/{id}/deny', 'Warehouse\ProductImportRequestsController@deny')->name('productImportRequest.deny');
            Route::post('/{id}/deleteFile', 'Warehouse\ProductImportRequestsController@deleteFile')->name('productImportRequest.deleteFile');
            Route::get('/{id}/history', 'Warehouse\ProductImportRequestsController@history')->name('productImportRequest.history');
            Route::post('/{id}/controlBoardApprove', 'Warehouse\ProductImportRequestsController@controlBoardApprove')->name('productImportRequest.controlBoardApprove');
            Route::post('/{id}/boardOfManagerApprove', 'Warehouse\ProductImportRequestsController@boardOfManagerApprove')->name('productImportRequest.boardOfManagerApprove');
            Route::post('/{id}/switchBoardManager', 'Warehouse\ProductImportRequestsController@switchBoardManager')->name('productImportRequest.switchBoardManager');
            Route::post('/{id}/boardOfManagerReject', 'Warehouse\ProductImportRequestsController@boardOfManagerReject')->name('productImportRequest.boardOfManagerReject');
            Route::post('/{id}/controlBoardManagerReject', 'Warehouse\ProductImportRequestsController@controlBoardManagerReject')->name('productImportRequest.controlBoardManagerReject');
            Route::get('/{id}/getDataForProductImport', 'Warehouse\ProductImportRequestsController@getDataForProductImport')->name('productImportRequest.getDataForProductImport');
        });

        // Quản lý đề nghị nhập kho
        Route::group(['prefix' => 'warehouse_import_requests'], function() {
            Route::get('/create', 'Warehouse\WarehouseImportRequestsController@create')->name('warehouseImportRequest.create');
            Route::get('/all', 'Warehouse\WarehouseImportRequestsController@all')->name('warehouseImportRequest.all');
            Route::get('/{id}/edit', 'Warehouse\WarehouseImportRequestsController@edit')->name('warehouseImportRequest.edit');
            Route::get('/{id}/show', 'Warehouse\WarehouseImportRequestsController@show')->name('warehouseImportRequest.show');
            Route::get('/', 'Warehouse\WarehouseImportRequestsController@index')->name('warehouseImportRequest.index');
            Route::get('/forWarehouse', 'Warehouse\WarehouseImportRequestsController@forWarehouse')->name('warehouseImportRequest.forWarehouse');
            Route::get('/searchData', 'Warehouse\WarehouseImportRequestsController@searchData')->name('warehouseImportRequest.searchData');
            Route::post('/', 'Warehouse\WarehouseImportRequestsController@store')->name('warehouseImportRequest.store');
            Route::post('/{id}', 'Warehouse\WarehouseImportRequestsController@update')->name('warehouseImportRequest.update');
            Route::get('/{id}/getDataForWarehouseImport', 'Warehouse\WarehouseImportRequestsController@getDataForWarehouseImport')->name('warehouseImportRequest.getDataForWarehouseImport');
            Route::get('/{id}/print', 'Warehouse\WarehouseImportRequestsController@print')->name('warehouseImportRequest.print');
            Route::post('/{id}/deny', 'Warehouse\WarehouseImportRequestsController@deny')->name('warehouseImportRequest.deny');
            Route::get('/{id}/cancel', 'Warehouse\WarehouseImportRequestsController@cancel')->name('warehouseImportRequest.cancel');
            Route::get('/{id}/history', 'Warehouse\WarehouseImportRequestsController@history')->name('warehouseImportRequest.history');
        });

        // Quản lý nhập kho
        Route::group(['prefix' => 'warehouse_imports'], function() {
            Route::get('/create', 'Warehouse\WarehouseImportsController@create')->name('warehouseImport.create');
            Route::get('/all', 'Warehouse\WarehouseImportsController@all')->name('warehouseImport.all');
            Route::get('/{id}/edit', 'Warehouse\WarehouseImportsController@edit')->name('warehouseImport.edit');
            Route::get('/{id}/show', 'Warehouse\WarehouseImportsController@show')->name('warehouseImport.show');
            Route::get('/{id}/barcode', 'Warehouse\WarehouseImportsController@barcode')->name('warehouseImport.barcode');
            // Route::get('/{id}/getDataForShow', 'Warehouse\WarehouseImportsController@getDataForShow')->name('warehouseImport.getDataForShow');
            Route::get('/{id}/getDataForBillPaymentRequest', 'Warehouse\WarehouseImportsController@getDataForBillPaymentRequest');
            // Route::get('/all', 'Warehouse\WarehouseImportsController@all')->name('warehouseImport.all')->middleware('checkPermission:Xem tất cả phiếu xuất nhập kho');
            Route::get('/{product_id}/warehouse_import_lots', 'Warehouse\WarehouseImportsController@getWareHouseImportLot')->name('warehouseImport.lot');
            Route::get('/', 'Warehouse\WarehouseImportsController@index')->name('warehouseImport.index');
            Route::get('/forAccounting', 'Warehouse\WarehouseImportsController@forAccounting')->name('warehouseImport.forAccounting')->middleware('checkPermission:Kế toán kho');;
            Route::get('/searchData', 'Warehouse\WarehouseImportsController@searchData')->name('warehouseImport.searchData');
            Route::get('/searchDataDiscrepancy', 'Warehouse\WarehouseImportsController@searchDataDiscrepancy')->name('warehouseImport.searchDataDiscrepancy');
            Route::post('/', 'Warehouse\WarehouseImportsController@store')->name('warehouseImport.store');
            Route::post('/{id}', 'Warehouse\WarehouseImportsController@update')->name('warehouseImport.update');
            Route::get('/{id}/getDataForProductImport', 'Warehouse\WarehouseImportsController@getDataForProductImport')->name('warehouseImport.getDataForProductImport');
            Route::get('/{id}/getDataForReExport', 'Warehouse\WarehouseImportsController@getDataForReExport')->name('warehouseExport.getDataForReExport');
            Route::get('/{id}/getDataForShow', 'Warehouse\WarehouseImportsController@getDataForShow')->name('warehouseImport.getDataForShow');
            Route::get('/{id}/print', 'Warehouse\WarehouseImportsController@print')->name('warehouseImport.print');

            Route::post('/{id}/previewPrint', 'Warehouse\WarehouseImportsController@previewPrint')->name('warehouseImport.preview.print');
            Route::get('renderView', 'Warehouse\WarehouseImportsController@renderView')->name('warehouseImport.renderView');

            Route::get('/{id}/cancel', 'Warehouse\WarehouseImportsController@cancel')->name('warehouseImport.cancel');
            Route::get('/{id}/arrange', 'Warehouse\WarehouseImportsController@arrange')->name('warehouseImport.arrange');
            Route::get('/{id}/printArrange', 'Warehouse\WarehouseImportsController@printArrange')->name('warehouseImport.printArrange');
            Route::post('/{id}/deny', 'Warehouse\WarehouseImportsController@deny')->name('warehouseImport.deny');
            Route::get('/{id}/reImport', 'Warehouse\WarehouseImportsController@reImport')->name('warehouseImport.reImport');
            Route::post('/{id}/reImportStore', 'Warehouse\WarehouseImportsController@reImportStore')->name('warehouseImport.reImportStore');
            Route::post('/{id}/deleteFile', 'Warehouse\WarehouseImportsController@deleteFile')->name('warehouseImport.deleteFile');

            Route::get('/discrepancy', 'Warehouse\WarehouseImportsController@discrepancy')->name('warehouseImport.discrepancy');
            Route::get('/discrepancy/printList', 'Warehouse\WarehouseImportsController@discrepancyPrintList')->name('warehouseImport.discrepancyPrintList');
            Route::get('/discrepancy/exportList', 'Warehouse\WarehouseImportsController@discrepancyExportList')->name('warehouseImport.discrepancyExportList');
            Route::get('/{id}/getInformationDiscrepancy', 'Warehouse\WarehouseImportsController@getInformationDiscrepancy')->name('warehouseImport.getInformationDiscrepancy');
            Route::group(['prefix' => 'excShortage'], function() {
                Route::get('/', 'Warehouse\WarehouseImportsController@excShortageIndex')->name('warehouseImport.excShortage.index');
                Route::get('/create', 'Warehouse\WarehouseImportsController@excShortageCreate')->name('warehouseImport.excShortage.create');
                Route::post('/excShortageStore', 'Warehouse\WarehouseImportsController@excShortageStore')->name('warehouseImport.excShortage.store');
                Route::get('/{id}/show', 'Warehouse\WarehouseImportsController@excShortageShow')->name('warehouseImport.excShortage.show');
                Route::get('/searchData', 'Warehouse\WarehouseImportsController@excShortageSearchData')->name('warehouseImport.excShortage.searchData');
                Route::get('/{id}/edit', 'Warehouse\WarehouseImportsController@excShortageEdit')->name('warehouseImport.excShortage.edit');
                Route::post('/{id}/update', 'Warehouse\WarehouseImportsController@excShortageUpdate')->name('warehouseImport.excShortage.update');
                Route::get('/{id}/delete', 'Warehouse\WarehouseImportsController@excShortageDelete')->name('warehouseImport.excShortage.delete');
                Route::get('/forApprove', 'Warehouse\WarehouseImportsController@excShortageForApprove')->name('warehouseImport.excShortage.forApprove');
                Route::post('/{id}/deleteFile', 'Warehouse\WarehouseImportsController@excShortageDeleteFile')->name('warehouseImport.excShortage.deleteFile');
                Route::post('/{id}/approve', 'Warehouse\WarehouseImportsController@excShortageApprove')->name('warehouseImport.excShortage.approve');
                Route::get('/printList', 'Warehouse\WarehouseImportsController@excShortagePrintList')->name('warehouseImport.excShortage.printList');
                Route::get('/exportList', 'Warehouse\WarehouseImportsController@excShortageExportList')->name('warehouseImport.excShortage.exportList');

            });
        });

        Route::group(['prefix' => 'warehouse_reexports'], function() {
            Route::get('/create', 'Warehouse\WarehouseReExportsController@create')->name('warehouseReExport.create');
            Route::get('/{id}/show', 'Warehouse\WarehouseReExportsController@show')->name('warehouseReExport.show');
            Route::get('/', 'Warehouse\WarehouseReExportsController@index')->name('warehouseReExport.index');
            Route::get('/all', 'Warehouse\WarehouseReExportsController@all')->name('warehouseReExport.all');
            Route::get('/searchData', 'Warehouse\WarehouseReExportsController@searchData')->name('warehouseReExport.searchData');
            Route::post('/', 'Warehouse\WarehouseReExportsController@store')->name('warehouseReExport.store');
            Route::get('/{id}/print', 'Warehouse\WarehouseReExportsController@print')->name('warehouseReExport.print');
        });

        // Quản lý nhập hàng
        Route::group(['prefix' => 'product_imports'], function() {
            Route::get('/create', 'Warehouse\ProductImportsController@create')->name('productImport.create');
            Route::get('/all', 'Warehouse\ProductImportsController@all')->name('productImport.all');
            Route::get('/forAccounting', 'Warehouse\ProductImportsController@forAccounting')->name('productImport.forAccounting');
            Route::get('/{id}/edit', 'Warehouse\ProductImportsController@edit')->name('productImport.edit');
            Route::get('/{id}/getDataForShow', 'Warehouse\ProductImportsController@getDataForShow')->name('productImport.getDataForShow');
            Route::get('/{id}/show', 'Warehouse\ProductImportsController@show')->name('productImport.show');
            Route::get('/', 'Warehouse\ProductImportsController@index')->name('productImport.index');
            Route::get('/searchData', 'Warehouse\ProductImportsController@searchData')->name('productImport.searchData');
            Route::post('/', 'Warehouse\ProductImportsController@store')->name('productImport.store');
            Route::post('/{id}', 'Warehouse\ProductImportsController@update')->name('productImport.update');
            Route::get('/{id}/print', 'Warehouse\ProductImportsController@print')->name('productImport.print');
        });

        // Phân bổ hàng điều chuyển
        Route::group(['prefix' => 'transfer_product_allocations'], function() {
            Route::get('/', 'Warehouse\TransferProductAllocationsController@index')->name('transferProductAllocation.index');
            Route::get('/searchData', 'Warehouse\TransferProductAllocationsController@searchData')->name('transferProductAllocation.searchData');
            Route::get('/create', 'Warehouse\TransferProductAllocationsController@create')->name('transferProductAllocation.create');
            Route::get('/{id}/edit', 'Warehouse\TransferProductAllocationsController@edit')->name('transferProductAllocation.edit');
            Route::get('/{id}/show', 'Warehouse\TransferProductAllocationsController@show')->name('transferProductAllocation.show');
            Route::put('/{id}', 'Warehouse\TransferProductAllocationsController@update')->name('transferProductAllocation.update');
            Route::post('/store', 'Warehouse\TransferProductAllocationsController@store')->name('transferProductAllocation.store');
        });

        //Báo cáo kho
        Route::group(['prefix' => 'warehouse_reports'], function() {
            Route::get('/warehouseReport', 'Warehouse\WarehouseReportsController@warehouseReport')->name('warehouseReport.warehouseReport')->middleware('checkPermission:Thủ kho');
            Route::get('/warehouseReportSearchData', 'Warehouse\WarehouseReportsController@warehouseReportSearchData')->name('warehouseReport.warehouseReportSearchData')->middleware('checkPermission:Thủ kho');
            Route::get('/exportWarehouseReportExcel', 'Warehouse\WarehouseReportsController@exportWarehouseReportExcel')->name('warehouseReport.exportWarehouseReportExcel');
            Route::get('/printWarehouseReport', 'Warehouse\WarehouseReportsController@printWarehouseReport')->name('warehouseReport.printWarehouseReport')->middleware('checkPermission:Thủ kho');
            Route::get('/changeSummaryReport', 'Warehouse\WarehouseReportsController@changeSummaryReport')->name('warehouseReport.changeSummaryReport');
            Route::get('/changeSummaryReportSearchData', 'Warehouse\WarehouseReportsController@changeSummaryReportSearchData')->name('warehouseReport.changeSummaryReportSearchData');
            Route::get('/stockCard', 'Warehouse\WarehouseReportsController@stockCard')->name('warehouseReport.stockCard')->middleware('checkPermission:Thủ kho');
            Route::get('/stockCardSearchData', 'Warehouse\WarehouseReportsController@stockCardSearchData')->name('warehouseReport.stockCardSearchData')->middleware('checkPermission:Thủ kho');
            Route::get('/multiWarehouseReport', 'Warehouse\WarehouseReportsController@multiWarehouseReport')->name('warehouseReport.multiWarehouseReport')->middleware('checkPermission:Thủ kho');
            Route::get('/multiWarehouseReport/sale', 'Warehouse\WarehouseReportsController@multiWarehouseReportForSale')->name('warehouseReport.multiWarehouseReportForSale');
            Route::get('/warehouseReportDetailSearchData', 'Warehouse\WarehouseReportsController@warehouseReportDetailSearchData')->name('warehouseReport.warehouseReportDetailSearchData');

            Route::get('/warehouseReportGeneralSearchData', 'Warehouse\WarehouseReportsController@warehouseReportGeneralSearchData')->name('warehouseReport.warehouseReportGeneralSearchData');

            Route::get('/warehouseReportLocationSearchData', 'Warehouse\WarehouseReportsController@warehouseReportLocationSearchData')->name('warehouseReport.warehouseReportLocationSearchData');

            Route::get('/multiWarehouseReportSearchData', 'Warehouse\WarehouseReportsController@multiWarehouseReportSearchData')->name('warehouseReport.multiWarehouseReportSearchData');
            Route::get('/exportMultiWarehouseReport', 'Warehouse\WarehouseReportsController@exportMultiWarehouseReport')->name('warehouseReport.exportMultiWarehouseReport');
            Route::get('/printMultiWarehouseReport', 'Warehouse\WarehouseReportsController@printMultiWarehouseReport')->name('warehouseReport.printMultiWarehouseReport')->middleware('checkPermission:Thủ kho');
            Route::get('/printStockCardDetailReport', 'Warehouse\WarehouseReportsController@printStockCardDetailReport')->name('warehouseReport.printStockCardDetailReport');
            Route::get('/exportStockCardDetailReport', 'Warehouse\WarehouseReportsController@exportStockCardDetailReport')->name('warehouseReport.exportStockCardDetailReport');
            Route::get('/stockOfProductReport', 'Warehouse\WarehouseReportsController@stockOfProductReport')->name('warehouseReport.stockOfProductReport')->middleware('checkPermission:Thủ kho');
            Route::get('/stockOfProductReportSearchData', 'Warehouse\WarehouseReportsController@stockOfProductReportSearchData')->name('warehouseReport.stockOfProductReportSearchData')->middleware('checkPermission:Thủ kho');
            Route::get('/inventoryByLocationReport', 'Warehouse\WarehouseReportsController@inventoryByLocationReport')->name('warehouseReport.inventoryByLocationReport')->middleware('checkPermission:Thủ kho');

            Route::get('/inventoryByLocationReport/export', 'Warehouse\WarehouseReportsController@exportInventoryByLocationReport')->name('warehouseReport.inventoryByLocationReport.export');
            Route::get('/inventoryByLocationReport/print', 'Warehouse\WarehouseReportsController@printInventoryByLocationReport')->name('warehouseReport.inventoryByLocationReport.print');

            Route::get('/inventoryByLocationReportSearchData', 'Warehouse\WarehouseReportsController@inventoryByLocationReportSearchData')->name('warehouseReport.inventoryByLocationReportSearchData')->middleware('checkPermission:Thủ kho');
            Route::get('/accountingStockCard', 'Warehouse\WarehouseReportsController@accountingStockCard')->name('warehouseReport.accountingStockCard')->middleware('checkPermission:Kế toán kho');
            Route::get('/accountingStockCardSearchData', 'Warehouse\WarehouseReportsController@accountingStockCardSearchData')->name('warehouseReport.accountingStockCardSearchData')->middleware('checkPermission:Kế toán kho');
            Route::get('/saleReport', 'Warehouse\WarehouseReportsController@saleReport')->name('warehouseReport.saleReport')->middleware('checkPermission:Kế toán kho');
            Route::get('/saleReportSearchData', 'Warehouse\WarehouseReportsController@saleReportSearchData')->name('warehouseReport.saleReportSearchData')->middleware('checkPermission:Kế toán kho');
            Route::get('/exportSaleReportExcel', 'Warehouse\WarehouseReportsController@exportSaleReportExcel')->name('warehouseReport.exportSaleReportExcel')->middleware('checkPermission:Kế toán kho');
            Route::get('/saleReportSearchDetails', 'Warehouse\WarehouseReportsController@saleReportSearchDetails')->name('warehouseReport.saleReportSearchDetails')->middleware('checkPermission:Kế toán kho');
            Route::get('/orderImportReport', 'Warehouse\WarehouseReportsController@orderImportReport')->name('warehouseReport.orderImportReport')->middleware('checkPermission:Kế toán kho');
            Route::get('/orderImportReportSearchData', 'Warehouse\WarehouseReportsController@orderImportReportSearchData')->name('warehouseReport.orderImportReportSearchData')->middleware('checkPermission:Kế toán kho');
            Route::get('/accountingWarehouseReport', 'Warehouse\WarehouseReportsController@accountingWarehouseReport')->name('warehouseReport.accountingWarehouseReport')->middleware('checkPermission:Kế toán kho');
            Route::get('/accountingWarehouseReportSearchData', 'Warehouse\WarehouseReportsController@accountingWarehouseReportSearchData')->name('warehouseReport.accountingWarehouseReportSearchData')->middleware('checkPermission:Kế toán kho');
            Route::get('/accountingWarehouseProductReport', 'Warehouse\WarehouseReportsController@accountingWarehouseProductReport')->name('warehouseReport.accountingWarehouseProductReport');
            Route::get('/accountingWarehouseProductReportSearchData', 'Warehouse\WarehouseReportsController@accountingWarehouseProductReportSearchData')->name('warehouseReport.accountingWarehouseProductReportSearchData');
            Route::get('/accountingWarehouseProductReportExport', 'Warehouse\WarehouseReportsController@accountingWarehouseProductReportExport')->name('warehouseReport.accountingWarehouseProductReportExport');
            Route::get('/accountingWarehouseProductReportPrint', 'Warehouse\WarehouseReportsController@accountingWarehouseProductReportPrint')->name('warehouseReport.accountingWarehouseProductReportPrint');

            Route::get('/exportAccountingWarehouseReportExcel', 'Warehouse\WarehouseReportsController@exportAccountingWarehouseReportExcel')->name('warehouseReport.exportAccountingWarehouseReportExcel');
            Route::get('/printAccountingWarehouseReport', 'Warehouse\WarehouseReportsController@printAccountingWarehouseReport')->name('warehouseReport.printAccountingWarehouseReport')->middleware('checkPermission:Kế toán kho');
            Route::get('/accountingMultiWarehouseReport', 'Warehouse\WarehouseReportsController@accountingMultiWarehouseReport')->name('warehouseReport.accountingMultiWarehouseReport');
            Route::get('/accountingMultiWarehouseReportSearchData', 'Warehouse\WarehouseReportsController@accountingMultiWarehouseReportSearchData')->name('warehouseReport.accountingMultiWarehouseReportSearchData');
            Route::get('/exportAccountingMultiWarehouseReportExcel', 'Warehouse\WarehouseReportsController@exportAccountingMultiWarehouseReportExcel')->name('warehouseReport.exportAccountingMultiWarehouseReportExcel');
            Route::get('/printAccountingMultiWarehouseReport', 'Warehouse\WarehouseReportsController@printAccountingMultiWarehouseReport')->name('warehouseReport.printAccountingMultiWarehouseReport')->middleware('checkPermission:Kế toán kho');
            Route::get('/accountingChangeSummaryReport', 'Warehouse\WarehouseReportsController@accountingChangeSummaryReport')->name('warehouseReport.accountingChangeSummaryReport');
            Route::get('/accountingChangeSummaryReportSearchData', 'Warehouse\WarehouseReportsController@accountingChangeSummaryReportSearchData')->name('warehouseReport.accountingChangeSummaryReportSearchData');
            Route::get('/longStockReport', 'Warehouse\WarehouseReportsController@longStockReport')->name('warehouseReport.longStockReport');
            Route::get('/longStockReportSearchData', 'Warehouse\WarehouseReportsController@longStockReportSearchData')->name('warehouseReport.longStockReportSearchData');
            Route::get('/longStockReportPrint', 'Warehouse\WarehouseReportsController@longStockReportPrint')->name('warehouseReport.longStockReportPrint')->middleware('checkPermission:Kế toán kho');
            Route::get('/selfInventoryReport', 'Warehouse\WarehouseReportsController@selfInventoryReport')->name('warehouseReport.selfInventoryReport');


            Route::get('/directExport', 'Warehouse\WarehouseReportsController@directExport')->name('warehouseReport.directExport');
            Route::get('/directExportSearchData', 'Warehouse\WarehouseReportsController@directExportSearchData')->name('warehouseReport.directExportSearchData');

            Route::get('/liquidationReport', 'Warehouse\WarehouseReportsController@liquidationReport')->name('warehouseReport.liquidationReport');
            Route::get('/liquidationReportSearchData', 'Warehouse\WarehouseReportsController@liquidationReportSearchData')->name('warehouseReport.liquidationReportSearchData');
            Route::get('/liquidationReport/export', 'Warehouse\WarehouseReportsController@exportLiquidationReport')->name('warehouseReport.liquidationReport.export');
            Route::get('/liquidationReport/print', 'Warehouse\WarehouseReportsController@printLiquidationReport')->name('warehouseReport.liquidationReport.print');

            Route::get('/exportAction', 'Warehouse\WarehouseReportsController@exportAction')->name('warehouseReport.exportAction');
            Route::get('/exportActionSearchData', 'Warehouse\WarehouseReportsController@exportActionSearchData')->name('warehouseReport.exportActionSearchData');
            Route::get('/importAction', 'Warehouse\WarehouseReportsController@importAction')->name('warehouseReport.importAction');
            Route::get('/importActionSearchData', 'Warehouse\WarehouseReportsController@importActionSearchData')->name('warehouseReport.importActionSearchData');

			Route::get('/arrivingReport', 'Warehouse\WarehouseReportsController@arrivingReport')->name('warehouseReport.arrivingReport');
			Route::get('/arrivingReport/export', 'Warehouse\WarehouseReportsController@arrivingReportExport')->name('warehouseReport.arrivingReport.export');

			Route::post('/getEmployeeOrder', 'Warehouse\WarehouseReportsController@getEmployeeOrder')->name('warehouseReport.getEmployeeOrder');
			Route::post('/getStockOrder', 'Warehouse\WarehouseReportsController@getStockOrder')->name('warehouseReport.getStockOrder');
			Route::get('/getEmployeeOrderDetails', 'Warehouse\WarehouseReportsController@getEmployeeOrderDetails')->name('warehouseReport.getEmployeeOrderDetails');
			Route::get('/getStockOrderDetails', 'Warehouse\WarehouseReportsController@getStockOrderDetails')->name('warehouseReport.getStockOrderDetails');

			Route::post('/getInlandEmployeeOrder', 'Warehouse\WarehouseReportsController@getInlandEmployeeOrder')->name('warehouseReport.getInlandEmployeeOrder');
			Route::post('/getInlandStockOrder', 'Warehouse\WarehouseReportsController@getInlandStockOrder')->name('warehouseReport.getInlandStockOrder');
			Route::get('/getInlandEmployeeOrderDetails', 'Warehouse\WarehouseReportsController@getInlandEmployeeOrderDetails')->name('warehouseReport.getInlandEmployeeOrderDetails');
			Route::get('/getInlandStockOrderDetails', 'Warehouse\WarehouseReportsController@getInlandStockOrderDetails')->name('warehouseReport.getInlandStockOrderDetails');

			Route::post('/getOtherEmployeeOrder', 'Warehouse\WarehouseReportsController@getOtherEmployeeOrder')->name('warehouseReport.getOtherEmployeeOrder');
			Route::get('/getOtherEmployeeOrderDetails', 'Warehouse\WarehouseReportsController@getOtherEmployeeOrderDetails')->name('warehouseReport.getOtherEmployeeOrderDetails');

            Route::get('/accountingStockCard/export', 'Warehouse\WarehouseReportsController@exportAccountingStockCard')->name('warehouseReport.accountingStockCard.export');
            Route::get('/accountingStockCard/print', 'Warehouse\WarehouseReportsController@printAccountingStockCard')->name('warehouseReport.accountingStockCard.print');

            Route::get('/accountingChangeSummaryReport/print', 'Warehouse\WarehouseReportsController@printAccountingChangeSummaryReport')->name('warehouseReport.accountingChangeSummaryReport.print');
            Route::get('/accountingChangeSummaryReport/export', 'Warehouse\WarehouseReportsController@exportAccountingChangeSummaryReport')->name('warehouseReport.accountingChangeSummaryReport.export');
            Route::get('/changeSummaryReport/print', 'Warehouse\WarehouseReportsController@printChangeSummaryReport')->name('warehouseReport.changeSummaryReport.print');
            Route::get('/changeSummaryReport/export', 'Warehouse\WarehouseReportsController@exportChangeSummaryReport')->name('warehouseReport.changeSummaryReport.export');

            Route::get('/stockCard/print', 'Warehouse\WarehouseReportsController@printStockCard')->name('warehouseReport.stockCard.printStockCard');
            Route::get('/stockCard/export', 'Warehouse\WarehouseReportsController@exportStockCard')->name('warehouseReport.stockCard.exportStockCard');

            Route::get('/stockCardDetail', 'Warehouse\WarehouseReportsController@stockCardDetail')->name('warehouseReport.stockCardDetail');

            Route::get('/stockGeneralProduct', 'Warehouse\WarehouseReportsController@stockGeneralProduct')->name('warehouseReport.stockGeneralProduct');
            Route::get('/exportStockGeneralProduct', 'Warehouse\WarehouseReportsController@exportStockGeneralProduct')->name('warehouseReport.exportStockGeneralProduct');
            Route::get('/printStockGeneralProduct', 'Warehouse\WarehouseReportsController@printStockGeneralProduct')->name('warehouseReport.printStockGeneralProduct');

            Route::get('/stockWareshouseProduct', 'Warehouse\WarehouseReportsController@stockWareshouseProduct')->name('warehouseReport.stockWareshouseProduct');

            Route::get('/stockWareshouseProductSearchData', 'Warehouse\WarehouseReportsController@stockWareshouseProductSearchData')->name('warehouseReport.stockWareshouseProductSearchData');
            Route::get('/stockWareshouseProductExport', 'Warehouse\WarehouseReportsController@stockWareshouseProductExport')->name('warehouseReport.stockWareshouseProductExport');
            Route::get('/stockWareshouseProductPrint', 'Warehouse\WarehouseReportsController@stockWareshouseProductPrint')->name('warehouseReport.stockWareshouseProductPrint');

            Route::get('/stockLocationProduct', 'Warehouse\WarehouseReportsController@stockLocationProduct')->name('warehouseReport.stockLocationProduct');
            Route::get('/stockLocationProductExport', 'Warehouse\WarehouseReportsController@stockLocationProductExport')->name('warehouseReport.stockLocationProductExport');
            Route::get('/stockLocationProductPrint', 'Warehouse\WarehouseReportsController@stockLocationProductPrint')->name('warehouseReport.stockLocationProductPrint');

            Route::get('/holdDetail', 'Warehouse\WarehouseReportsController@holdDetail')->name('warehouseReport.holdDetail');
            Route::get('/holdDetailSearchData', 'Warehouse\WarehouseReportsController@holdDetailSearchData')->name('warehouseReport.holdDetailSearchData');
            Route::get('/holdDetailLogSearchData', 'Warehouse\WarehouseReportsController@holdDetailLogSearchData')->name('warehouseReport.holdDetailLogSearchData');
            Route::get('/holdDetailPrint', 'Warehouse\WarehouseReportsController@holdDetailPrint')->name('warehouseReport.holdDetailPrint');
            Route::get('/holdDetailExport', 'Warehouse\WarehouseReportsController@holdDetailExport')->name('warehouseReport.holdDetailExport');
            Route::get('/holdDetailPrintLog', 'Warehouse\WarehouseReportsController@holdDetailPrintLog')->name('warehouseReport.holdDetailPrintLog');

            Route::get('/stockCompanies', 'Warehouse\WarehouseReportsController@stockCompanies')->name('warehouseReport.stockCompanies');
            Route::post('/stockCompaniesSearchData', 'Warehouse\WarehouseReportsController@stockCompaniesSearchData')->name('warehouseReport.stockCompaniesSearchData');
            Route::get('/stockCompaniesExport', 'Warehouse\WarehouseReportsController@stockCompaniesExport')->name('warehouseReport.stockCompaniesExport');
            Route::get('/selfInventoryReport', 'Warehouse\WarehouseReportsController@selfInventoryReport')->name('warehouseReport.selfInventoryReport');
            Route::get('/selfInventoryReportSearchData', 'Warehouse\WarehouseReportsController@selfInventoryReportSearchData')->name('warehouseReport.selfInventoryReportSearchData');
            Route::get('/selfInventoryReportPrint', 'Warehouse\WarehouseReportsController@selfInventoryReportPrint')->name('warehouseReport.selfInventoryReportPrint');
            Route::get('/selfInventoryReportExport', 'Warehouse\WarehouseReportsController@selfInventoryReportExport')->name('warehouseReport.selfInventoryReportExport');
        });

        Route::group(['prefix' => 'beginning_stocks', 'middleware' => 'checkPermission:Thủ kho'], function() {
            Route::get('/create', 'Warehouse\BeginningStocksController@create')->name('beginningStock.create');
            Route::get('/', 'Warehouse\BeginningStocksController@index')->name('beginningStock.index');
            Route::get('/searchData', 'Warehouse\BeginningStocksController@searchData')->name('beginningStock.searchData');
            Route::post('/', 'Warehouse\BeginningStocksController@store')->name('beginningStock.store');
            Route::get('/{id}/edit', 'Warehouse\BeginningStocksController@edit')->name('beginningStock.edit');
            Route::post('/{id}/update', 'Warehouse\BeginningStocksController@update')->name('beginningStock.update');
            Route::get('/{id}/delete', 'Warehouse\BeginningStocksController@delete')->name('beginningStock.delete');
            Route::post('/importExcel', 'Warehouse\BeginningStocksController@importExcel')->name('beginningStock.importExcel');
            Route::get('/exportExcel', 'Warehouse\BeginningStocksController@exportExcel')->name('beginningStock.exportExcel');
        });

        Route::group(['prefix' => 'beginning_accounting_stocks', 'middleware' => 'checkPermission:Kế toán kho'], function() {
            Route::get('/create', 'Warehouse\BeginningAccountingStocksController@create')->name('beginningAccountingStock.create');
            Route::get('/', 'Warehouse\BeginningAccountingStocksController@index')->name('beginningAccountingStock.index');
            Route::get('/searchData', 'Warehouse\BeginningAccountingStocksController@searchData')->name('beginningAccountingStock.searchData');
            Route::post('/', 'Warehouse\BeginningAccountingStocksController@store')->name('beginningAccountingStock.store');
            Route::get('/{id}/edit', 'Warehouse\BeginningAccountingStocksController@edit')->name('beginningAccountingStock.edit');
            Route::post('/{id}/update', 'Warehouse\BeginningAccountingStocksController@update')->name('beginningAccountingStock.update');
            Route::get('/{id}/delete', 'Warehouse\BeginningAccountingStocksController@delete')->name('beginningAccountingStock.delete');
            Route::post('/importExcel', 'Warehouse\BeginningAccountingStocksController@importExcel')->name('beginningAccountingStock.importExcel');
            Route::get('/exportExcel', 'Warehouse\BeginningAccountingStocksController@exportExcel')->name('beginningAccountingStock.exportExcel');
        });

        Route::group(['prefix' => 'accounting_inventories'], function() {
            Route::get('/create', 'Warehouse\AccountingInventoriesController@create')->name('accountingInventory.create');
            Route::get('{id}/show', 'Warehouse\AccountingInventoriesController@show')->name('accountingInventory.show');
            Route::get('/', 'Warehouse\AccountingInventoriesController@index')->name('accountingInventory.index');
            Route::get('/searchData', 'Warehouse\AccountingInventoriesController@searchData')->name('accountingInventory.searchData');
            Route::post('/', 'Warehouse\AccountingInventoriesController@store')->name('accountingInventory.store');
            Route::get('/{id}/edit', 'Warehouse\AccountingInventoriesController@edit')->name('accountingInventory.edit');
            Route::post('/{id}/update', 'Warehouse\AccountingInventoriesController@update')->name('accountingInventory.update');
            Route::get('/{id}/delete', 'Warehouse\AccountingInventoriesController@delete')->name('accountingInventory.delete');
            Route::get('/{id}/updateResult', 'Warehouse\AccountingInventoriesController@updateResult')->name('accountingInventory.updateResult');
            Route::post('/{id}/storeResult', 'Warehouse\AccountingInventoriesController@storeResult')->name('accountingInventory.storeResult');
            Route::get('/{id}/approveResult', 'Warehouse\AccountingInventoriesController@approveResult')->name('accountingInventory.approveResult');
            Route::post('/{id}/storeApproveResult', 'Warehouse\AccountingInventoriesController@storeApproveResult')->name('accountingInventory.storeApproveResult');
        });

        // Quản lý yêu cầu hủy hàng giữ
        Route::group(['prefix' => 'prepick_cancel_requests'], function() {
            Route::get('/create', 'Warehouse\PrepickCancelRequestsController@create')->name('prepickCancelRequest.create');
            Route::get('/{id}/edit', 'Warehouse\PrepickCancelRequestsController@edit')->name('prepickCancelRequest.edit');
            Route::get('/{id}/show', 'Warehouse\PrepickCancelRequestsController@show')->name('prepickCancelRequest.show');
            Route::get('/', 'Warehouse\PrepickCancelRequestsController@index')->name('prepickCancelRequest.index');
            Route::get('/forAccounting', 'Warehouse\PrepickCancelRequestsController@forAccounting')->name('prepickCancelRequest.forAccounting')->middleware('checkPermission:Quản lý giữ hàng');
            Route::get('/searchData', 'Warehouse\PrepickCancelRequestsController@searchData')->name('prepickCancelRequest.searchData');
            Route::post('/', 'Warehouse\PrepickCancelRequestsController@store')->name('prepickCancelRequest.store');
            Route::post('/{id}', 'Warehouse\PrepickCancelRequestsController@update')->name('prepickCancelRequest.update');
            Route::get('/{id}/getDataForPrepickCancel', 'Warehouse\PrepickCancelRequestsController@getDataForPrepickCancel')->name('prepickCancelRequest.getDataForPrepickCancel');
            Route::get('/{id}/print', 'Warehouse\PrepickCancelRequestsController@print')->name('prepickCancelRequest.print');
            Route::get('/{id}/delete', 'Warehouse\PrepickCancelRequestsController@delete')->name('prepickCancelRequest.delete');
            Route::post('/{id}/deny', 'Warehouse\PrepickCancelRequestsController@deny')->name('prepickCancelRequest.deny');
            Route::get('/{id}/getApproveInfo', 'Warehouse\PrepickCancelRequestsController@getApproveInfo')->name('prepickCancelRequest.getApproveInfo');
            Route::get('/searchProduct', 'Warehouse\PrepickCancelRequestsController@searchProduct')->name('prepickCancelRequest.searchProduct');
        });

        // Quản lý hủy hàng giữ
        Route::group(['prefix' => 'prepick_cancels'], function() {
            Route::get('/create', 'Warehouse\PrepickCancelsController@create')->name('prepickCancel.create');
            Route::get('/{id}/show', 'Warehouse\PrepickCancelsController@show')->name('prepickCancel.show');
            Route::get('/', 'Warehouse\PrepickCancelsController@index')->name('prepickCancel.index');
            Route::get('/searchData', 'Warehouse\PrepickCancelsController@searchData')->name('prepickCancel.searchData');
            Route::post('/', 'Warehouse\PrepickCancelsController@store')->name('prepickCancel.store');
            Route::get('/{id}/print', 'Warehouse\PrepickCancelsController@print')->name('prepickCancel.print');
        });

        // Quản lý hủy hàng giữ cho kế toán
        Route::group(['prefix' => 'accounting_prepick_cancels', 'middleware' => 'checkPermission:Quản lý giữ hàng'], function() {
            Route::get('/create', 'Warehouse\AccountingPrepickCancelController@create')->name('accountingPrepickCancel.create');
            Route::get('/{id}/show', 'Warehouse\AccountingPrepickCancelController@show')->name('accountingPrepickCancel.show');
            Route::get('/', 'Warehouse\AccountingPrepickCancelController@index')->name('accountingPrepickCancel.index');
            Route::get('/searchData', 'Warehouse\AccountingPrepickCancelController@searchData')->name('accountingPrepickCancel.searchData');
            Route::post('/', 'Warehouse\AccountingPrepickCancelController@store')->name('accountingPrepickCancel.store');
            Route::get('/{id}/print', 'Warehouse\AccountingPrepickCancelController@print')->name('accountingPrepickCancel.print');
        });

        Route::group(['prefix' => 'inventories'], function() {
            Route::get('/create', 'Warehouse\InventoriesController@create')->name('inventory.create');
            Route::get('/', 'Warehouse\InventoriesController@index')->name('inventory.index');
            Route::get('/all', 'Warehouse\InventoriesController@all')->name('inventory.all');
            Route::get('/searchData', 'Warehouse\InventoriesController@searchData')->name('inventory.searchData');
            Route::post('/', 'Warehouse\InventoriesController@store')->name('inventory.store');
            Route::get('/{id}/show', 'Warehouse\InventoriesController@show')->name('inventory.show');
            Route::get('/{id}/print', 'Warehouse\InventoriesController@print')->name('inventory.print');
            Route::get('/{id}/export', 'Warehouse\InventoriesController@export')->name('inventory.export');
            Route::get('/{id}/edit', 'Warehouse\InventoriesController@edit')->name('inventory.edit');
            Route::get('/{id}/delete', 'Warehouse\InventoriesController@delete')->name('inventory.delete');
            Route::post('/{id}', 'Warehouse\InventoriesController@update')->name('inventory.update');
            Route::get('/{id}/updateResult', 'Warehouse\InventoriesController@updateResult')->name('inventory.updateResult');
            Route::post('/{id}/storeResult', 'Warehouse\InventoriesController@storeResult')->name('inventory.storeResult');
            Route::post('/{id}/complete', 'Warehouse\InventoriesController@complete')->name('inventory.complete');
            Route::post('/{id}/stockApprove', 'Warehouse\InventoriesController@stockApprove')->name('inventory.stockApprove');

            Route::post('/{id}/updateResult/import', 'Warehouse\InventoriesController@importExcel')->name('inventory.importExcel');

        });

        Route::group(['prefix' => 'self_inventories'], function() {
            Route::get('/mark', 'Warehouse\SelfInventoriesController@mark')->name('self_inventory.mark');
            Route::get('/create', 'Warehouse\SelfInventoriesController@create')->name('self_inventory.create');
            Route::get('/', 'Warehouse\SelfInventoriesController@index')->name('self_inventory.index');
            Route::get('/all', 'Warehouse\SelfInventoriesController@all')->name('self_inventory.all');
            Route::get('/searchData', 'Warehouse\SelfInventoriesController@searchData')->name('self_inventory.searchData');
            Route::post('/', 'Warehouse\SelfInventoriesController@store')->name('self_inventory.store');
            Route::get('/{id}/show', 'Warehouse\SelfInventoriesController@show')->name('self_inventory.show');
            Route::get('/{id}/print', 'Warehouse\SelfInventoriesController@print')->name('self_inventory.print');
            Route::get('/{id}/export', 'Warehouse\SelfInventoriesController@export')->name('self_inventory.export');
            Route::get('/printList', 'Warehouse\SelfInventoriesController@printList')->name('self_inventory.printList');
            Route::get('/exportList', 'Warehouse\SelfInventoriesController@exportList')->name('self_inventory.exportList');
            Route::get('/{id}/edit', 'Warehouse\SelfInventoriesController@edit')->name('self_inventory.edit');
            Route::get('/{id}/delete', 'Warehouse\SelfInventoriesController@delete')->name('self_inventory.delete');
            Route::post('/{id}', 'Warehouse\SelfInventoriesController@update')->name('self_inventory.update');
            Route::get('/{id}/updateResult', 'Warehouse\SelfInventoriesController@updateResult')->name('self_inventory.updateResult');
            Route::post('/{id}/storeResult', 'Warehouse\SelfInventoriesController@storeResult')->name('self_inventory.storeResult');
            Route::post('/{id}/approve', 'Warehouse\SelfInventoriesController@approve')->name('self_inventory.approve');
            Route::post('/{id}/unApprove', 'Warehouse\SelfInventoriesController@unApprove')->name('self_inventory.unApprove');
            Route::post('/{id}/stockApprove', 'Warehouse\SelfInventoriesController@stockApprove')->name('self_inventory.stockApprove');
            Route::get('/{id}/getDataForPositionTransfer', 'Warehouse\SelfInventoriesController@getDataForPositionTransfer')->name('self_inventory.getDataForPositionTransfer');
            Route::get('/{id}/getDataForSelfInventory', 'Warehouse\SelfInventoriesController@getDataForSelfInventory')->name('self_inventory.getDataForSelfInventory');
            Route::get('/{id}/getForWarehouseInventoryImport', 'Warehouse\SelfInventoriesController@getForWarehouseInventoryImport')->name('self_inventory.getForWarehouseInventoryImport');
            Route::get('/{id}/getForWarehouseInventoryExport', 'Warehouse\SelfInventoriesController@getForWarehouseInventoryExport')->name('self_inventory.getForWarehouseInventoryExport');
            Route::get('/{id}/getWarehouseIdsInventory', 'Warehouse\SelfInventoriesController@getWarehouseIdsInventory')->name('self_inventory.getWarehouseIdsInventory');
            Route::get('/getDataForSelfInventoryRequest', 'Warehouse\SelfInventoriesController@getDataForSelfInventoryRequest')->name('self_inventory.getDataForSelfInventoryRequest');
        });

        Route::group(['prefix' => 'self_inventory_requests'], function() {
            Route::get('/create', 'Warehouse\SelfInventoryRequestController@create')->name('selfInventoryRequest.create');
            Route::get('/', 'Warehouse\SelfInventoryRequestController@index')->name('selfInventoryRequest.index');
            Route::get('/all', 'Warehouse\SelfInventoryRequestController@all')->name('selfInventoryRequest.all');
            Route::get('/searchData', 'Warehouse\SelfInventoryRequestController@searchData')->name('selfInventoryRequest.searchData');
            Route::post('/', 'Warehouse\SelfInventoryRequestController@store')->name('selfInventoryRequest.store');
            Route::get('/{id}/show', 'Warehouse\SelfInventoryRequestController@show')->name('selfInventoryRequest.show');
            Route::get('/{id}/print', 'Warehouse\SelfInventoryRequestController@print')->name('selfInventoryRequest.print');
            Route::get('/printList', 'Warehouse\SelfInventoryRequestController@printList')->name('selfInventoryRequest.printList');
            Route::get('/{id}/export', 'Warehouse\SelfInventoryRequestController@export')->name('selfInventoryRequest.export');
            Route::get('/exportList', 'Warehouse\SelfInventoryRequestController@exportList')->name('selfInventoryRequest.exportList');
            Route::get('/{id}/edit', 'Warehouse\SelfInventoryRequestController@edit')->name('selfInventoryRequest.edit');
            Route::get('/{id}/delete', 'Warehouse\SelfInventoryRequestController@delete')->name('selfInventoryRequest.delete');
            Route::post('/{id}', 'Warehouse\SelfInventoryRequestController@update')->name('selfInventoryRequest.update');
            Route::get('/{id}/updateResult', 'Warehouse\SelfInventoryRequestController@updateResult')->name('selfInventoryRequest.updateResult');
            Route::post('/{id}/storeResult', 'Warehouse\SelfInventoryRequestController@storeResult')->name('selfInventoryRequest.storeResult');
            Route::post('/{id}/approve', 'Warehouse\SelfInventoryRequestController@approve')->name('selfInventoryRequest.approve');
            Route::post('/{id}/stockApprove', 'Warehouse\SelfInventoryRequestController@stockApprove')->name('selfInventoryRequest.stockApprove');
            Route::get('/{id}/getDataForPositionTransfer', 'Warehouse\SelfInventoryRequestController@getDataForPositionTransfer')->name('selfInventoryRequest.getDataForPositionTransfer');
            Route::get('/{id}/getDataForSelfInventory', 'Warehouse\SelfInventoryRequestController@getDataForSelfInventory')->name('selfInventoryRequest.getDataForSelfInventory');
        });

        Route::group(['prefix' => 'self_inventory_request_alls'], function() {
            Route::get('/create', 'Warehouse\SelfInventoryRequestAllController@create')->name('selfInventoryRequestAll.create');
            Route::get('/', 'Warehouse\SelfInventoryRequestAllController@index')->name('selfInventoryRequestAll.index');
            Route::get('/searchData', 'Warehouse\SelfInventoryRequestAllController@searchData')->name('selfInventoryRequestAll.searchData');
            Route::post('/', 'Warehouse\SelfInventoryRequestAllController@store')->name('selfInventoryRequestAll.store');
            Route::get('/{id}/show', 'Warehouse\SelfInventoryRequestAllController@show')->name('selfInventoryRequestAll.show');
            Route::get('/{id}/print', 'Warehouse\SelfInventoryRequestAllController@print')->name('selfInventoryRequestAll.print');
            Route::get('/printList', 'Warehouse\SelfInventoryRequestAllController@printList')->name('selfInventoryRequestAll.printList');
            Route::get('/exportList', 'Warehouse\SelfInventoryRequestAllController@exportList')->name('selfInventoryRequestAll.exportList');
            Route::get('/{id}/edit', 'Warehouse\SelfInventoryRequestAllController@edit')->name('selfInventoryRequestAll.edit');
            Route::get('/{id}/delete', 'Warehouse\SelfInventoryRequestAllController@delete')->name('selfInventoryRequestAll.delete');
            Route::post('/{id}', 'Warehouse\SelfInventoryRequestAllController@update')->name('selfInventoryRequestAll.update');
            Route::get('/{id}/getDataForSelfInventory', 'Warehouse\SelfInventoryRequestAllController@getDataForSelfInventory')->name('selfInventoryRequestAll.getDataForSelfInventory');
        });

        Route::group(['prefix' => 'position_inventories'], function() {
            Route::get('/create', 'Warehouse\PositionInventoriesController@create')->name('positionInventory.create');
            Route::get('/', 'Warehouse\PositionInventoriesController@index')->name('positionInventory.index');
            Route::get('/all', 'Warehouse\PositionInventoriesController@all')->name('positionInventory.all');
            Route::get('/searchData', 'Warehouse\PositionInventoriesController@searchData')->name('positionInventory.searchData');
            Route::post('/', 'Warehouse\PositionInventoriesController@store')->name('positionInventory.store');
            Route::get('/{id}/show', 'Warehouse\PositionInventoriesController@show')->name('positionInventory.show');
            Route::get('/{id}/edit', 'Warehouse\PositionInventoriesController@edit')->name('positionInventory.edit');
            Route::get('/{id}/delete', 'Warehouse\PositionInventoriesController@delete')->name('positionInventory.delete');
            Route::get('/{id}/print', 'Warehouse\PositionInventoriesController@print')->name('positionInventory.print');
            Route::get('/printList', 'Warehouse\PositionInventoriesController@printList')->name('positionInventory.printList');
            Route::get('/{id}/export', 'Warehouse\PositionInventoriesController@export')->name('positionInventory.export');
            Route::get('/exportList', 'Warehouse\PositionInventoriesController@exportList')->name('positionInventory.exportList');
            Route::post('/getListPosition', 'Warehouse\PositionInventoriesController@getListPosition')->name('positionInventory.getListPosition');
            Route::get('/{id}/cancel', 'Warehouse\PositionInventoriesController@cancel')->name('positionInventory.cancel');
            Route::post('/{id}', 'Warehouse\PositionInventoriesController@update')->name('positionInventory.update');
            Route::get('/{id}/updateResult', 'Warehouse\PositionInventoriesController@updateResult')->name('positionInventory.updateResult');
            Route::post('/{id}/storeResult', 'Warehouse\PositionInventoriesController@storeResult')->name('positionInventory.storeResult');
            Route::post('/{id}/complete', 'Warehouse\PositionInventoriesController@complete')->name('positionInventory.complete');
            Route::post('/{id}/stockApprove', 'Warehouse\PositionInventoriesController@stockApprove')->name('positionInventory.stockApprove');
            Route::get('/{id}/getDataForInventory', 'Warehouse\PositionInventoriesController@getDataForInventory')->name('positionInventory.getDataForInventory');

            Route::post('/{id}/updateResult/import', 'Warehouse\PositionInventoriesController@importExcel')->name('positionInventory.importExcel');
            Route::get('/space/searchByKeyword', 'Warehouse\SpacesController@searchSpacesByKeyword')->name('space.searchByKeyword');
            Route::get('/position/searchByKeyword', 'Warehouse\PositionsController@searchPositionsByKeyword')->name('position.searchByKeyword');
            Route::get('/row/searchByKeyword', 'Warehouse\RowsController@searchRowsByKeyword')->name('row.searchByKeyword');
            Route::get('/house/searchByKeyword', 'Warehouse\HousesController@searchHouseByKeyword')->name('house.searchByKeyword');
        });

        Route::group(['prefix' => 'position_inventory_results'], function() {
            Route::get('/create', 'Warehouse\PositionInventoryResultsController@create')->name('positionInventoryResult.create');
            Route::get('/', 'Warehouse\PositionInventoryResultsController@index')->name('positionInventoryResult.index');
            Route::get('/all', 'Warehouse\PositionInventoryResultsController@all')->name('positionInventoryResult.all');
            Route::get('/searchData', 'Warehouse\PositionInventoryResultsController@searchData')->name('positionInventoryResult.searchData');
            Route::post('/', 'Warehouse\PositionInventoryResultsController@store')->name('positionInventoryResult.store');
            Route::get('/{id}/show', 'Warehouse\PositionInventoryResultsController@show')->name('positionInventoryResult.show');
            Route::get('/{id}/edit', 'Warehouse\PositionInventoryResultsController@edit')->name('positionInventoryResult.edit');
            Route::get('/{id}/delete', 'Warehouse\PositionInventoryResultsController@delete')->name('positionInventoryResult.delete');
            Route::get('/{id}/print', 'Warehouse\PositionInventoryResultsController@print')->name('positionInventoryResult.print');
            Route::get('/printList', 'Warehouse\PositionInventoryResultsController@printList')->name('positionInventoryResult.printList');
            Route::get('/{id}/export', 'Warehouse\PositionInventoryResultsController@export')->name('positionInventoryResult.export');
            Route::get('/exportList', 'Warehouse\PositionInventoryResultsController@exportList')->name('positionInventoryResult.exportList');
            Route::post('/getListPosition', 'Warehouse\PositionInventoryResultsController@getListPosition')->name('positionInventoryResult.getListPosition');
            Route::get('/{id}/cancel', 'Warehouse\PositionInventoryResultsController@cancel')->name('positionInventoryResult.cancel');
            Route::post('/{id}', 'Warehouse\PositionInventoryResultsController@update')->name('positionInventoryResult.update');
            Route::post('/{id}/updateResult', 'Warehouse\PositionInventoryResultsController@updateResult')->name('positionInventoryResult.updateResult');
            Route::post('/{id}/approve', 'Warehouse\PositionInventoryResultsController@approve')->name('positionInventoryResult.approve');
            Route::post('/{id}/unApprove', 'Warehouse\PositionInventoryResultsController@unApprove')->name('positionInventoryResult.unApprove');
            Route::post('/{id}/complete', 'Warehouse\PositionInventoryResultsController@complete')->name('positionInventoryResult.complete');
            Route::post('/{id}/stockApprove', 'Warehouse\PositionInventoryResultsController@stockApprove')->name('positionInventoryResult.stockApprove');
            Route::post('/{id}/updateInventoryAll', 'Warehouse\PositionInventoryResultsController@updateInventoryAll')->name('positionInventoryResult.updateInventoryAll');

            Route::post('/{id}/updateResult/import', 'Warehouse\PositionInventoryResultsController@importExcel')->name('positionInventoryResult.importExcel');
            Route::get('/space/searchByKeyword', 'Warehouse\SpacesController@searchSpacesByKeyword')->name('space.searchByKeyword');
            Route::get('/position/searchByKeyword', 'Warehouse\PositionsController@searchPositionsByKeyword')->name('position.searchByKeyword');
            Route::get('/row/searchByKeyword', 'Warehouse\RowsController@searchRowsByKeyword')->name('row.searchByKeyword');
            Route::get('/house/searchByKeyword', 'Warehouse\HousesController@searchHouseByKeyword')->name('house.searchByKeyword');
            Route::get('/{id}/getDataForPositionTransfer', 'Warehouse\PositionInventoryResultsController@getDataForPositionTransfer')->name('positionInventoryResult.getDataForPositionTransfer');
        });

        Route::group(['prefix' => 'warehouse_inventory_exports'], function() {
            Route::get('/create', 'Warehouse\WarehouseInventoryExportsController@create')->name('warehouseInventoryExport.create');
            Route::get('/{id}/show', 'Warehouse\WarehouseInventoryExportsController@show')->name('warehouseInventoryExport.show');
            Route::get('/', 'Warehouse\WarehouseInventoryExportsController@index')->name('warehouseInventoryExport.index');
            Route::get('/all', 'Warehouse\WarehouseInventoryExportsController@all')->name('warehouseInventoryExport.all');
            Route::get('/forApprover', 'Warehouse\WarehouseInventoryExportsController@forApprover')->name('warehouseInventoryExport.forApprover');
            Route::get('/searchData', 'Warehouse\WarehouseInventoryExportsController@searchData')->name('warehouseInventoryExport.searchData');
            Route::post('/', 'Warehouse\WarehouseInventoryExportsController@store')->name('warehouseInventoryExport.store');
            Route::get('/{id}/print', 'Warehouse\WarehouseInventoryExportsController@print')->name('warehouseInventoryExport.print');
            Route::get('/printList', 'Warehouse\WarehouseInventoryExportsController@printList')->name('warehouseInventoryExport.printList');
            Route::get('/exportList', 'Warehouse\WarehouseInventoryExportsController@exportList')->name('warehouseInventoryExport.exportList');
            Route::get('/{id}/edit', 'Warehouse\WarehouseInventoryExportsController@edit')->name('warehouseInventoryExport.edit');
            Route::get('/{id}/delete', 'Warehouse\WarehouseInventoryExportsController@delete')->name('warehouseInventoryExport.delete');
            Route::post('/{id}', 'Warehouse\WarehouseInventoryExportsController@update')->name('warehouseInventoryExport.update');
            Route::get('/{id}/getForInventoryExport', 'Warehouse\WarehouseInventoryExportsController@getForInventoryExport')->name('warehouseInventoryExport.getForInventoryExport');
        });

        Route::group(['prefix' => 'inventory_exports'], function() {
            Route::get('/create', 'Warehouse\InventoryExportsController@create')->name('inventoryExport.create');
            Route::get('/{id}/show', 'Warehouse\InventoryExportsController@show')->name('inventoryExport.show');
            Route::get('/', 'Warehouse\InventoryExportsController@index')->name('inventoryExport.index');
            Route::get('/forApprover', 'Warehouse\InventoryExportsController@forApprover')->name('inventoryExport.forApprover');
            Route::get('/searchData', 'Warehouse\InventoryExportsController@searchData')->name('inventoryExport.searchData');
            Route::post('/', 'Warehouse\InventoryExportsController@store')->name('inventoryExport.store');
            Route::get('/{id}/print', 'Warehouse\InventoryExportsController@print')->name('inventoryExport.print');
            Route::get('/printList', 'Warehouse\InventoryExportsController@printList')->name('inventoryExport.printList');
            Route::get('/exportList', 'Warehouse\InventoryExportsController@exportList')->name('inventoryExport.exportList');
            Route::get('/{id}/edit', 'Warehouse\InventoryExportsController@edit')->name('inventoryExport.edit');
            Route::get('/{id}/delete', 'Warehouse\InventoryExportsController@delete')->name('inventoryExport.delete');
            Route::post('/{id}', 'Warehouse\InventoryExportsController@update')->name('inventoryExport.update');
            Route::post('/{id}/approve', 'Warehouse\InventoryExportsController@approve')->name('inventoryExport.approve');
        });

        Route::group(['prefix' => 'warehouse_inventory_imports'], function() {
            Route::get('/create', 'Warehouse\WarehouseInventoryImportsController@create')->name('warehouseInventoryImport.create');
            Route::get('/{id}/show', 'Warehouse\WarehouseInventoryImportsController@show')->name('warehouseInventoryImport.show');
            Route::get('/', 'Warehouse\WarehouseInventoryImportsController@index')->name('warehouseInventoryImport.index');
            Route::get('/all', 'Warehouse\WarehouseInventoryImportsController@all')->name('warehouseInventoryImport.all');
            Route::get('/forApprover', 'Warehouse\WarehouseInventoryImportsController@forApprover')->name('warehouseInventoryImport.forApprover');
            Route::get('/searchData', 'Warehouse\WarehouseInventoryImportsController@searchData')->name('warehouseInventoryImport.searchData');
            Route::post('/', 'Warehouse\WarehouseInventoryImportsController@store')->name('warehouseInventoryImport.store');
            Route::get('/printList', 'Warehouse\WarehouseInventoryImportsController@printList')->name('warehouseInventoryImport.printList');
            Route::get('/exportList', 'Warehouse\WarehouseInventoryImportsController@exportList')->name('warehouseInventoryImport.exportList');
            Route::get('/{id}/print', 'Warehouse\WarehouseInventoryImportsController@print')->name('warehouseInventoryImport.print');
            Route::get('/{id}/edit', 'Warehouse\WarehouseInventoryImportsController@edit')->name('warehouseInventoryImport.edit');
            Route::get('/{id}/delete', 'Warehouse\WarehouseInventoryImportsController@delete')->name('warehouseInventoryImport.delete');
            Route::post('/{id}', 'Warehouse\WarehouseInventoryImportsController@update')->name('warehouseInventoryImport.update');
            Route::get('/{id}/getForInventoryImport', 'Warehouse\WarehouseInventoryImportsController@getForInventoryImport')->name('warehouseInventoryImport.getForInventoryImport');
        });


        Route::group(['prefix' => 'inventory_imports'], function() {
            Route::get('/create', 'Warehouse\InventoryImportsController@create')->name('inventoryImport.create');
            Route::get('/{id}/show', 'Warehouse\InventoryImportsController@show')->name('inventoryImport.show');
            Route::get('/', 'Warehouse\InventoryImportsController@index')->name('inventoryImport.index');
            Route::get('/all', 'Warehouse\InventoryImportsController@all')->name('inventoryImport.all');
            Route::get('/forApprover', 'Warehouse\InventoryImportsController@forApprover')->name('inventoryImport.forApprover');
            Route::get('/searchData', 'Warehouse\InventoryImportsController@searchData')->name('inventoryImport.searchData');
            Route::post('/', 'Warehouse\InventoryImportsController@store')->name('inventoryImport.store');
            Route::get('/{id}/print', 'Warehouse\InventoryImportsController@print')->name('inventoryImport.print');
            Route::get('/printList', 'Warehouse\InventoryImportsController@printList')->name('inventoryImport.printList');
            Route::get('/exportList', 'Warehouse\InventoryImportsController@exportList')->name('inventoryImport.exportList');
            Route::get('/{id}/edit', 'Warehouse\InventoryImportsController@edit')->name('inventoryImport.edit');
            Route::get('/{id}/delete', 'Warehouse\InventoryImportsController@delete')->name('inventoryImport.delete');
            Route::post('/{id}', 'Warehouse\InventoryImportsController@update')->name('inventoryImport.update');
            Route::post('/{id}/approve', 'Warehouse\InventoryImportsController@approve')->name('inventoryImport.approve');
        });

        Route::group(['prefix' => 'inventory_audit_reports'], function() {
            Route::get('/create', 'Warehouse\InventoryAuditReportsController@create')->name('inventoryAuditReport.create');
            Route::get('/{id}/show', 'Warehouse\InventoryAuditReportsController@show')->name('inventoryAuditReport.show');
            Route::get('/', 'Warehouse\InventoryAuditReportsController@index')->name('inventoryAuditReport.index');
            Route::get('/all', 'Warehouse\InventoryAuditReportsController@all')->name('inventoryAuditReport.all');
            Route::get('/forApprover', 'Warehouse\InventoryAuditReportsController@forApprover')->name('inventoryAuditReport.forApprover');
            Route::get('/searchData', 'Warehouse\InventoryAuditReportsController@searchData')->name('inventoryAuditReport.searchData');
            Route::post('/', 'Warehouse\InventoryAuditReportsController@store')->name('inventoryAuditReport.store');
            Route::get('/printList', 'Warehouse\InventoryAuditReportsController@printList')->name('inventoryAuditReport.printList');
            Route::get('/exportList', 'Warehouse\InventoryAuditReportsController@exportList')->name('inventoryAuditReport.exportList');
            Route::get('/{id}/print', 'Warehouse\InventoryAuditReportsController@print')->name('inventoryAuditReport.print');
            Route::get('/{id}/export', 'Warehouse\InventoryAuditReportsController@export')->name('inventoryAuditReport.export');
            Route::get('/{id}/edit', 'Warehouse\InventoryAuditReportsController@edit')->name('inventoryAuditReport.edit');
            Route::get('/{id}/delete', 'Warehouse\InventoryAuditReportsController@delete')->name('inventoryAuditReport.delete');
            Route::post('/{id}', 'Warehouse\InventoryAuditReportsController@update')->name('inventoryAuditReport.update');
            Route::get('/getData', 'Warehouse\InventoryAuditReportsController@getData')->name('inventoryAuditReport.getData');
            Route::post('/{id}/approve', 'Warehouse\InventoryAuditReportsController@approve')->name('inventoryAuditReport.approve');
        });

        Route::group(['prefix' => 'prepick_extend_requests'], function() {
            Route::get('/create', 'Warehouse\PrepickExtendRequestController@create')->name('prepickExtendRequest.create')->middleware('checkDueConfigs');
            Route::get('/{id}/edit', 'Warehouse\PrepickExtendRequestController@edit')->name('prepickExtendRequest.edit');
            Route::get('/', 'Warehouse\PrepickExtendRequestController@index')->name('prepickExtendRequest.index');
            Route::get('/forAccounting', 'Warehouse\PrepickExtendRequestController@forAccounting')->name('prepickExtendRequest.forAccounting')->middleware('checkPermission:Kế toán kho');
            Route::get('/searchData', 'Warehouse\PrepickExtendRequestController@searchData')->name('prepickExtendRequest.searchData');
            Route::post('/', 'Warehouse\PrepickExtendRequestController@store')->name('prepickExtendRequest.store')->middleware('checkDueConfigs');
            Route::post('/{id}', 'Warehouse\PrepickExtendRequestController@update')->name('prepickExtendRequest.update')->middleware('checkDueConfigs');
            Route::get('/{id}/delete', 'Warehouse\PrepickExtendRequestController@delete')->name('prepickExtendRequest.delete');
            Route::get('/getDataToCreate', 'Warehouse\PrepickExtendRequestController@getDataToCreate')->name('prepickExtendRequest.getDataToCreate');
            Route::get('/{id}/show', 'Warehouse\PrepickExtendRequestController@show')->name('prepickExtendRequest.show');
            Route::post('/{id}/deny', 'Warehouse\PrepickExtendRequestController@deny')->name('prepickExtendRequest.deny');
            Route::post('/{id}/approve', 'Warehouse\PrepickExtendRequestController@approve')->name('prepickExtendRequest.approve');
            Route::post('/{id}/deleteFile', 'Warehouse\PrepickExtendRequestController@deleteFile')->name('prepickExtendRequest.deleteFile');
            Route::get('/{id}/print', 'Warehouse\PrepickExtendRequestController@print')->name('prepickExtendRequest.print');
            Route::get('/{id}/export', 'Warehouse\PrepickExtendRequestController@export')->name('prepickExtendRequest.export');
            Route::get('/printList', 'Warehouse\PrepickExtendRequestController@printList')->name('prepickExtendRequest.printList');
            Route::get('/exportList', 'Warehouse\PrepickExtendRequestController@exportList')->name('prepickExtendRequest.exportList');
        });

        Route::group(['prefix' => 'borrow_extend_requests'], function() {
            Route::get('/create', 'Warehouse\BorrowExtendRequestController@create')->name('borrowExtendRequest.create');
            Route::get('/', 'Warehouse\BorrowExtendRequestController@index')->name('borrowExtendRequest.index');
            Route::get('/forAccounting', 'Warehouse\BorrowExtendRequestController@forAccounting')->name('borrowExtendRequest.forAccounting');
            Route::get('/searchData', 'Warehouse\BorrowExtendRequestController@searchData')->name('borrowExtendRequest.searchData');
            Route::post('/', 'Warehouse\BorrowExtendRequestController@store')->name('borrowExtendRequest.store');
            Route::get('/{id}/show', 'Warehouse\BorrowExtendRequestController@show')->name('borrowExtendRequest.show');
            Route::post('/{id}/deny', 'Warehouse\BorrowExtendRequestController@deny')->name('borrowExtendRequest.deny');
            Route::post('/{id}/approve', 'Warehouse\BorrowExtendRequestController@approve')->name('borrowExtendRequest.approve');
        });

        Route::group(['prefix' => 'delivery_trips', 'middleware' => 'checkPermission:Thủ kho'], function () {
            Route::get('/', 'Warehouse\DeliveryTripController@index')->name('deliveryTrip.index');
            Route::get('/all', 'Warehouse\DeliveryTripController@all')->name('deliveryTrip.all');
            Route::post('/', 'Warehouse\DeliveryTripController@store')->name('deliveryTrip.store');
            Route::post('/{id}', 'Warehouse\DeliveryTripController@update')->name('deliveryTrip.update');
            Route::get('/{id}/delete', 'Warehouse\DeliveryTripController@delete')->name('deliveryTrip.delete');
            Route::get('/searchData', 'Warehouse\DeliveryTripController@searchData')->name('deliveryTrip.searchData');
            Route::get('/{id}/approveForm', 'Warehouse\DeliveryTripController@approveForm')->name('deliveryTrip.approveForm');
            Route::post('/{id}/approve', 'Warehouse\DeliveryTripController@approve')->name('deliveryTrip.approve');
            Route::get('/{id}/getRoadInfo', 'Warehouse\DeliveryTripController@getRoadInfo')->name('deliveryTrip.getRoadInfo');
            Route::get('/{id}/show', 'Warehouse\DeliveryTripController@show')->name('deliveryTrip.show');
            Route::get('/{id}/getRoads', 'Warehouse\DeliveryTripController@getRoads')->name('deliveryTrip.getRoads');
            Route::post('/{id}/accounting', 'Warehouse\DeliveryTripController@accounting')->name('deliveryTrip.accounting');
            Route::get('/{id}/getData', 'Warehouse\DeliveryTripController@getData')->name('deliveryTrip.getData');
            Route::get('/{id}/print', 'Warehouse\DeliveryTripController@print')->name('deliveryTrip.print');
            Route::get('/{id}/export', 'Warehouse\DeliveryTripController@export')->name('deliveryTrip.export');
            Route::get('/print-list', 'Warehouse\DeliveryTripController@printList')->name('deliveryTrip.printList');
            Route::get('/export-list', 'Warehouse\DeliveryTripController@exportList')->name('deliveryTrip.exportList');

            Route::get('/updateCompanyPay', 'Warehouse\DeliveryTripController@updateCompanyPay')->name('deliveryTrip.updateCompanyPay');
            Route::post('/{id}/denyApprove', 'Warehouse\DeliveryTripController@denyApprove')->name('deliveryTrip.denyApprove');
        });

        Route::group(['prefix' => 'delivery_trip_accounting'], function () {
            Route::get('', 'Warehouse\DeliveryTripAccountingController@index')->name('delivery-trip-accounting.index');
            Route::get('/searchData', 'Warehouse\DeliveryTripAccountingController@searchData')->name('delivery-trip-accounting.searchData');
            Route::get('/create', 'Warehouse\DeliveryTripAccountingController@create')->name('delivery-trip-accounting.create');
            Route::get('/printList', 'Warehouse\DeliveryTripAccountingController@printList')->name('delivery-trip-accounting.printList');
            Route::get('/exportList', 'Warehouse\DeliveryTripAccountingController@exportList')->name('delivery-trip-accounting.exportList');

            Route::get('updateAccountDeliveryAccounting', 'Warehouse\DeliveryTripAccountingController@updateAccountDeliveryAccounting')->name('updateAccountDeliveryAccounting');

            Route::get('/{id}', 'Warehouse\DeliveryTripAccountingController@show')->name('delivery-trip-accounting.show');


            Route::get('/{id}/hachtoan', 'Warehouse\DeliveryTripAccountingController@hachtoan')->name('delivery-trip-accounting.hachtoan');
            Route::post('/{id}/submitHachtoan', 'Warehouse\DeliveryTripAccountingController@submitHachtoan')->name('delivery-trip-accounting.submitHachtoan');




            Route::get('/{id}/edit', 'Warehouse\DeliveryTripAccountingController@edit')->name('delivery-trip-accounting.edit');
            Route::get('/{id}/delete', 'Warehouse\DeliveryTripAccountingController@delete')->name('delivery-trip-accounting.delete');
            Route::post('', 'Warehouse\DeliveryTripAccountingController@store')->name('delivery-trip-accounting.store');
            Route::post('{id}', 'Warehouse\DeliveryTripAccountingController@update')->name('delivery-trip-accounting.update');
            Route::get('/{id}/print', 'Warehouse\DeliveryTripAccountingController@print')->name('delivery-trip-accounting.print');
            Route::get('/{id}/export', 'Warehouse\DeliveryTripAccountingController@export')->name('delivery-trip-accounting.export');


        });

        Route::group(['prefix' => 'other_delivery_trip_accounting'], function () {
            Route::get('', 'Warehouse\OtherDeliveryTripAccountingController@index')->name('other-delivery-trip-accounting.index');
            Route::get('/searchData', 'Warehouse\OtherDeliveryTripAccountingController@searchData')->name('other-delivery-trip-accounting.searchData');
            Route::get('/create', 'Warehouse\OtherDeliveryTripAccountingController@create')->name('other-delivery-trip-accounting.create');
            Route::get('/printList', 'Warehouse\OtherDeliveryTripAccountingController@printList')->name('other-delivery-trip-accounting.printList');
            Route::get('/exportList', 'Warehouse\OtherDeliveryTripAccountingController@exportList')->name('other-delivery-trip-accounting.exportList');
            Route::get('/{id}', 'Warehouse\OtherDeliveryTripAccountingController@show')->name('other-delivery-trip-accounting.show');
            Route::get('/{id}/edit', 'Warehouse\OtherDeliveryTripAccountingController@edit')->name('other-delivery-trip-accounting.edit');
            Route::get('/{id}/delete', 'Warehouse\OtherDeliveryTripAccountingController@delete')->name('other-delivery-trip-accounting.delete');
            Route::post('', 'Warehouse\OtherDeliveryTripAccountingController@store')->name('other-delivery-trip-accounting.store');
            Route::put('{id}', 'Warehouse\OtherDeliveryTripAccountingController@update')->name('other-delivery-trip-accounting.update');
            Route::get('/{id}/print', 'Warehouse\OtherDeliveryTripAccountingController@print')->name('other-delivery-trip-accounting.print');
            Route::get('/{id}/export', 'Warehouse\OtherDeliveryTripAccountingController@export')->name('other-delivery-trip-accounting.export');
        });

        Route::group(['prefix' => 'handover_records'], function() {
            Route::get('/', 'Warehouse\HandoverRecordsController@index')->name('handoverRecords.index');
            Route::get('/searchData', 'Warehouse\HandoverRecordsController@searchData')->name('handoverRecords.searchData');
            Route::get('/create', 'Warehouse\HandoverRecordsController@create')->name('handoverRecords.create');
            Route::post('/store', 'Warehouse\HandoverRecordsController@store')->name('handoverRecords.store');
            Route::get('{id}/show', 'Warehouse\HandoverRecordsController@show')->name('handoverRecords.show');
            Route::get('{id}/edit', 'Warehouse\HandoverRecordsController@edit')->name('handoverRecords.edit');
            Route::post('{id}/update', 'Warehouse\HandoverRecordsController@update')->name('handoverRecords.update');
            Route::get('{id}/delete', 'Warehouse\HandoverRecordsController@delete')->name('handoverRecords.delete');
            Route::put('{id}/approve', 'Warehouse\HandoverRecordsController@approve')->name('handoverRecords.approve');
        });
    });

    // giao việc
    Route::group(['prefix' => 'assigns'], function() {
        Route::group(['prefix' => 'assign_business'], function() {
            Route::get('', 'Assign\AssignBusinessController@index')->name('assign-business.index');
            Route::get('/searchData', 'Assign\AssignBusinessController@searchData')->name('assign-business.searchData');
            Route::get('/{id}/show', 'Assign\AssignBusinessController@show')->name('assign-business.show');
            Route::get('{id}/getData/', 'Assign\AssignBusinessController@getData')->name('assign-business.get-data');
        });

        Route::group(['prefix' => 'payment_profile'], function() {
            Route::get('', 'Assign\PaymentProfileController@index')->name('payment-profile.index');
            Route::get('/searchData', 'Assign\PaymentProfileController@searchData')->name('payment-profile.searchData');
            Route::get('create', 'Assign\PaymentProfileController@create')->name('payment-profile.create');
            Route::post('', 'Assign\PaymentProfileController@store')->name('payment-profile.store');
            Route::get('{id}/edit', 'Assign\PaymentProfileController@edit')->name('payment-profile.edit');
            Route::get('{id}/show', 'Assign\PaymentProfileController@show')->name('payment-profile.show');
            Route::get('{id}/approved', 'Assign\PaymentProfileController@approved')->name('payment-profile.approved');
            Route::post('{id}', 'Assign\PaymentProfileController@update')->name('payment-profile.update');
            Route::post('{id}/submitApproved', 'Assign\PaymentProfileController@submitApproved')->name('payment-profile.submitApproved');
        });
    });

    // Mua hàng
    Route::group(['prefix' => 'orders'], function() {

        Route::group(['prefix' => 'reports'], function() {
            Route::get('/order_product', 'Order\OrderReportController@orderProduct')->name('orderReport.order_product');
            Route::get('/orderProductSearch', 'Order\OrderReportController@orderProductSearch')->name('orderReport.order_product.searchData');
            Route::get('/getLogExpectedTime', 'Order\OrderReportController@getLogExpectedTime')->name('orderReport.order_product.getLogExpectedTime');

            Route::get('/order_supplier', 'Order\OrderReportController@orderSupplier')->name('orderReport.order_supplier');
            Route::get('/orderSupplierSearch', 'Order\OrderReportController@orderSupplierSearch')->name('orderReport.order_supplier.searchData');
            Route::get('/warning_product_delivery', 'Order\OrderReportController@warningProductDelivery')->name('orderReport.warningProductDelivery');
            Route::get('/warningProductDeliverySearch', 'Order\OrderReportController@warningProductDeliverySearch')->name('orderReport.warningProductDeliverySearch');
            Route::get('/warning_product_delivery/print', 'Order\OrderReportController@printWarningProductDelivery')->name('orderReport.printWarningProductDelivery');
            Route::get('/warning_product_delivery/export', 'Order\OrderReportController@exportWarningProductDelivery')->name('orderReport.exportWarningProductDelivery');

            Route::get('/importProductSale', 'Order\OrderReportController@importProductSale')->name('orderReport.importProductSale');
            Route::get('/importProductSaleSearch', 'Order\OrderReportController@importProductSaleSearch')->name('orderReport.importProductSaleSearch');
            Route::get('/importProductSale/print', 'Order\OrderReportController@printImportProductSale')->name('orderReport.printImportProductSale');
            Route::get('/importProductSale/export', 'Order\OrderReportController@exportImportProductSale')->name('orderReport.exportImportProductSale');

            Route::get('/orderProductSale', 'Order\OrderReportController@orderProductSale')->name('orderReport.orderProductSale');
            Route::get('/orderProductSaleSearch', 'Order\OrderReportController@orderProductSaleSearch')->name('orderReport.orderProductSaleSearch');
            Route::get('/orderProductSale/print', 'Order\OrderReportController@printOrderProductSale')->name('orderReport.printOrderProductSale');
            Route::get('/orderProductSale/export', 'Order\OrderReportController@exportOrderProductSale')->name('orderReport.exportOrderProductSale');

            Route::get('/changeImportPrice', 'Order\OrderReportController@changeImportPrice')->name('orderReport.changeImportPrice');
            Route::get('/changeImportPriceSearch', 'Order\OrderReportController@changeImportPriceSearch')->name('orderReport.changeImportPriceSearch');
            Route::get('/changeImportPrice/print', 'Order\OrderReportController@printChangeImportPrice')->name('orderReport.printChangeImportPrice');
            Route::get('/changeImportPrice/export', 'Order\OrderReportController@exportChangeImportPrice')->name('orderReport.exportChangeImportPrice');

            Route::get('/costImport', 'Order\OrderReportController@costImport')->name('orderReport.costImport');
            Route::get('/costImportSearch', 'Order\OrderReportController@costImportSearch')->name('orderReport.costImportSearch');
            Route::get('/costImport/print', 'Order\OrderReportController@printCostImport')->name('orderReport.printCostImport');
            Route::get('/costImport/export', 'Order\OrderReportController@exportCostImport')->name('orderReport.exportCostImport');

            Route::get('/productConfirmWarranty', 'Order\OrderReportController@productConfirmWarranty')->name('orderReport.productConfirmWarranty');
            Route::get('/productConfirmWarrantySearch', 'Order\OrderReportController@productConfirmWarrantySearch')->name('orderReport.productConfirmWarrantySearch');
            Route::get('/productConfirmWarranty/print', 'Order\OrderReportController@printProductConfirmWarranty')->name('orderReport.printProductConfirmWarranty');
            Route::get('/productConfirmWarranty/export', 'Order\OrderReportController@exportProductConfirmWarranty')->name('orderReport.exportProductConfirmWarranty');

            Route::get('/fastDelivery', 'Order\OrderReportController@fastDelivery')->name('orderReport.fastDelivery');
            Route::get('/fastDeliverySearch', 'Order\OrderReportController@fastDeliverySearch')->name('orderReport.fastDeliverySearch');
            Route::post('/updateFastDeliveryCustomer', 'Order\OrderReportController@updateFastDeliveryCustomer')->name('orderReport.updateFastDeliveryCustomer');


            Route::get('/productByManufacture', 'Order\OrderReportController@productByManufacture')->name('orderReport.productByManufacture');
            Route::get('/productByManufactureSearchData', 'Order\OrderReportController@productByManufactureSearchData')->name('orderReport.productByManufactureSearchData');
            Route::get('/printReportProductByManufacture', 'Order\OrderReportController@printReportProductByManufacture')->name('orderReport.printReportProductByManufacture');
            Route::get('/exportReportProductByManufacture', 'Order\OrderReportController@exportReportProductByManufacture')->name('orderReport.exportReportProductByManufacture');

            // Báo cáo tiến độ nhân viên
            Route::get('/orderReportProcess', 'Order\OrderReportController@orderReportProcess')->name('orderReport.orderReportProcess');
            Route::post('/orderReportProcessSearchData', 'Order\OrderReportController@orderReportProcessSearchData')->name('orderReport.orderReportProcessSearchData');
            Route::get('/printReportOrderReportProcess', 'Order\OrderReportController@printReportOrderReportProcess')->name('orderReport.printReportOrderReportProcess');
            Route::get('/exportReportOrderReportProcess', 'Order\OrderReportController@exportReportOrderReportProcess')->name('orderReport.exportReportOrderReportProcess');
            Route::post('/getTotalPI', 'Order\OrderReportController@getTotalPI')->name('orderReport.getTotalPI');
            Route::post('/getTotalContract', 'Order\OrderReportController@getTotalContract')->name('orderReport.getTotalContract');

        });

		Route::group(['prefix' => 'shipping_conditions', 'middleware' => 'checkPermission:Quản lý điều kiện giao hàng'], function() {
            Route::get('/', 'Order\ShippingConditionController@index')->name('ShippingCondition.index');
            Route::post('/', 'Order\ShippingConditionController@store')->name('ShippingCondition.store');
            Route::put('/{id}', 'Order\ShippingConditionController@update')->name('ShippingCondition.update');
            Route::get('/{id}/lock', 'Order\ShippingConditionController@lock')->name('ShippingCondition.lock');
			Route::get('/{id}/unlock', 'Order\ShippingConditionController@unlock')->name('ShippingCondition.unlock');
            Route::get('/searchData', 'Order\ShippingConditionController@searchData')->name('ShippingCondition.searchData');
        });

        Route::group(['prefix' => 'import_export_types', 'middleware' => 'checkPermission:Quản lý danh sách loại hình XNK'], function () {
            Route::get('/', 'Order\ImportExportTypeController@index')->name('ImportExportType.index');
            Route::get('/searchData', 'Order\ImportExportTypeController@searchData')->name('ImportExportType.searchData');
            Route::post('/store', 'Order\ImportExportTypeController@store')->name('ImportExportType.store');
            Route::post('/edit', 'Order\ImportExportTypeController@edit')->name('ImportExportType.edit');
            Route::get('/{id}/delete', 'Order\ImportExportTypeController@delete')->name('ImportExportType.delete');
            Route::get('/print', 'Order\ImportExportTypeController@printList')->name('ImportExportType.printList');
            Route::get('/export', 'Order\ImportExportTypeController@exportList')->name('ImportExportType.exportList');
        });

        Route::group(['prefix' => 'revenue_collection_agency'], function () {
            Route::get('/', 'Order\RevenueCollectionAgencyController@index')->name('RevenueCollectionAgency.index')->middleware('checkPermission:Quản lý đơn vị thu ngân sách');
            Route::get('/searchData', 'Order\RevenueCollectionAgencyController@searchData')->name('RevenueCollectionAgency.searchData')->middleware('checkPermission:Quản lý đơn vị thu ngân sách');
            Route::post('/store', 'Order\RevenueCollectionAgencyController@store')->name('RevenueCollectionAgency.store')->middleware('checkPermission:Quản lý đơn vị thu ngân sách');
            Route::post('/edit', 'Order\RevenueCollectionAgencyController@edit')->name('RevenueCollectionAgency.edit')->middleware('checkPermission:Quản lý đơn vị thu ngân sách');
            Route::get('/{id}/delete', 'Order\RevenueCollectionAgencyController@delete')->name('RevenueCollectionAgency.delete')->middleware('checkPermission:Quản lý đơn vị thu ngân sách');
            Route::get('/print', 'Order\RevenueCollectionAgencyController@printList')->name('RevenueCollectionAgency.printList')->middleware('checkPermission:Quản lý đơn vị thu ngân sách');
            Route::get('/export', 'Order\RevenueCollectionAgencyController@exportList')->name('RevenueCollectionAgency.exportList')->middleware('checkPermission:Quản lý đơn vị thu ngân sách');
            Route::get('/getTreasury', 'Order\RevenueCollectionAgencyController@getTreasury')->name('RevenueCollectionAgency.getTreasury');
        });

        Route::group(['prefix' => 'revenue_collection_categories', 'middleware' => 'checkPermission:Quản lý danh mục thu nộp ngân sách'], function () {
            Route::get('/', 'Order\RevenueCollectionCategoryController@index')->name('RevenueCollectionCategory.index');
            Route::get('/searchData', 'Order\RevenueCollectionCategoryController@searchData')->name('RevenueCollectionCategory.searchData');
            Route::post('/store', 'Order\RevenueCollectionCategoryController@store')->name('RevenueCollectionCategory.store');
            Route::post('/edit', 'Order\RevenueCollectionCategoryController@edit')->name('RevenueCollectionCategory.edit');
            Route::get('/{id}/delete', 'Order\RevenueCollectionCategoryController@delete')->name('RevenueCollectionCategory.delete');
            Route::get('/print', 'Order\RevenueCollectionCategoryController@printList')->name('RevenueCollectionCategory.printList');
            Route::get('/export', 'Order\RevenueCollectionCategoryController@exportList')->name('RevenueCollectionCategory.exportList');
        });

        Route::group(['prefix' => 'delivery_specifications', 'middleware' => 'checkPermission:Quản lý quy cách vận chuyển'], function () {
            Route::get('/', 'Order\DeliverySpecificationController@index')->name('DeliverySpecification.index');
            Route::get('/searchData', 'Order\DeliverySpecificationController@searchData')->name('DeliverySpecification.searchData');
            Route::post('/store', 'Order\DeliverySpecificationController@store')->name('DeliverySpecification.store');
            Route::post('/edit', 'Order\DeliverySpecificationController@edit')->name('DeliverySpecification.edit');
            Route::get('/{id}/delete', 'Order\DeliverySpecificationController@delete')->name('DeliverySpecification.delete');
            Route::get('/print', 'Order\DeliverySpecificationController@printList')->name('DeliverySpecification.printList');
            Route::get('/export', 'Order\DeliverySpecificationController@exportList')->name('DeliverySpecification.exportList');
        });

		Route::group(['prefix' => 'ports', 'middleware' => 'checkPermission:Quản lý danh mục cảng'], function() {
            Route::get('/', 'Order\PortController@index')->name('Port.index');
            Route::post('/', 'Order\PortController@store')->name('Port.store');
            Route::put('/{id}', 'Order\PortController@update')->name('Port.update');
            Route::get('/{id}/lock', 'Order\PortController@lock')->name('Port.lock');
			Route::get('/{id}/unlock', 'Order\PortController@unlock')->name('Port.unlock');
            Route::get('/searchData', 'Order\PortController@searchData')->name('Port.searchData');
        });

		Route::group(['prefix' => 'delivery_cost_asking_requests'], function() {
            Route::get('/', 'Order\DeliveryCostAskingRequestController@index')->name('DeliveryCostAskingRequest.index');
            Route::get('/create', 'Order\DeliveryCostAskingRequestController@create')->name('DeliveryCostAskingRequest.create');
            Route::get('/{id}/edit', 'Order\DeliveryCostAskingRequestController@edit')->name('DeliveryCostAskingRequest.edit');
            Route::get('/{id}/delete', 'Order\DeliveryCostAskingRequestController@delete')->name('DeliveryCostAskingRequest.delete');
            Route::get('/{id}/show', 'Order\DeliveryCostAskingRequestController@show')->name('DeliveryCostAskingRequest.show');
			Route::get('/{id}/print', 'Order\DeliveryCostAskingRequestController@print')->name('DeliveryCostAskingRequest.print');
            Route::post('/{id}/update', 'Order\DeliveryCostAskingRequestController@update')->name('DeliveryCostAskingRequest.update');
            Route::post('/store', 'Order\DeliveryCostAskingRequestController@store')->name('DeliveryCostAskingRequest.store');
            Route::post('/{id}/reply', 'Order\DeliveryCostAskingRequestController@reply')->name('DeliveryCostAskingRequest.reply');
            Route::get('/searchData', 'Order\DeliveryCostAskingRequestController@searchData')->name('DeliveryCostAskingRequest.searchData');
        });

		Route::group(['prefix' => 'price_asking_requests'], function() {
            Route::get('/', 'Order\PriceAskingRequestController@index')->name('PriceAskingRequest.index');
            Route::get('/create', 'Order\PriceAskingRequestController@create')->name('PriceAskingRequest.create');
            Route::get('/{id}/edit', 'Order\PriceAskingRequestController@edit')->name('PriceAskingRequest.edit');
            Route::get('/{id}/delete', 'Order\PriceAskingRequestController@delete')->name('PriceAskingRequest.delete');
            Route::get('/{id}/show', 'Order\PriceAskingRequestController@show')->name('PriceAskingRequest.show');
			Route::get('/{id}/print', 'Order\PriceAskingRequestController@print')->name('PriceAskingRequest.print');
            Route::post('/{id}/update', 'Order\PriceAskingRequestController@update')->name('PriceAskingRequest.update');
            Route::post('/store', 'Order\PriceAskingRequestController@store')->name('PriceAskingRequest.store');
            Route::post('/{id}/approve', 'Order\PriceAskingRequestController@approve')->name('PriceAskingRequest.approve');
			Route::post('/{id}/reject', 'Order\PriceAskingRequestController@reject')->name('PriceAskingRequest.reject');
            Route::get('/searchData', 'Order\PriceAskingRequestController@searchData')->name('PriceAskingRequest.searchData');
            Route::get('/{id}/getDataForPriceCalculate', 'Order\PriceAskingRequestController@getDataForPriceCalculate')->name('PriceAskingRequest.getDataForPriceCalculate');
        });

		Route::group(['prefix' => 'price_calculate_requests'], function() {
            Route::get('/', 'Order\PriceCalculateRequestController@index')->name('PriceCalculateRequest.index');
            Route::get('/create', 'Order\PriceCalculateRequestController@create')->name('PriceCalculateRequest.create');
            Route::get('/{id}/edit', 'Order\PriceCalculateRequestController@edit')->name('PriceCalculateRequest.edit');
            Route::get('/{id}/delete', 'Order\PriceCalculateRequestController@delete')->name('PriceCalculateRequest.delete');
            Route::get('/{id}/show', 'Order\PriceCalculateRequestController@show')->name('PriceCalculateRequest.show');
			Route::get('/{id}/print', 'Order\PriceCalculateRequestController@print')->name('PriceCalculateRequest.print');
            Route::post('/{id}/update', 'Order\PriceCalculateRequestController@update')->name('PriceCalculateRequest.update');
            Route::post('/store', 'Order\PriceCalculateRequestController@store')->name('PriceCalculateRequest.store');
			Route::post('/{id}/reject', 'Order\PriceCalculateRequestController@reject')->name('PriceCalculateRequest.reject');
            Route::get('/searchData', 'Order\PriceCalculateRequestController@searchData')->name('PriceCalculateRequest.searchData');
            Route::get('/{id}/getDataForPriceCalculate', 'Order\PriceCalculateRequestController@getDataForPriceCalculate')->name('PriceCalculateRequest.getDataForPriceCalculate');
        });

		Route::group(['prefix' => 'price_calculates'], function() {
            Route::get('/', 'Order\PriceCalculateController@index')->name('PriceCalculate.index');
            Route::get('/create', 'Order\PriceCalculateController@create')->name('PriceCalculate.create');
            Route::get('/{id}/edit', 'Order\PriceCalculateController@edit')->name('PriceCalculate.edit');
            Route::get('/{id}/delete', 'Order\PriceCalculateController@delete')->name('PriceCalculate.delete');
            Route::get('/{id}/show', 'Order\PriceCalculateController@show')->name('PriceCalculate.show');
			Route::get('/{id}/print', 'Order\PriceCalculateController@print')->name('PriceCalculate.print');
            Route::post('/{id}/update', 'Order\PriceCalculateController@update')->name('PriceCalculate.update');
            Route::post('/store', 'Order\PriceCalculateController@store')->name('PriceCalculate.store');
            Route::get('/searchData', 'Order\PriceCalculateController@searchData')->name('PriceCalculate.searchData');
        });

		Route::group(['prefix' => 'price_calculate_results'], function() {
            Route::get('/', 'Order\PriceCalculateResultController@index')->name('PriceCalculateResult.index');
            Route::get('/{id}/show', 'Order\PriceCalculateResultController@show')->name('PriceCalculateResult.show');
			Route::get('/{id}/print', 'Order\PriceCalculateResultController@print')->name('PriceCalculateResult.print');
            Route::get('/searchData', 'Order\PriceCalculateResultController@searchData')->name('PriceCalculateResult.searchData');
        });

        Route::group(['prefix' => 'order_notifications'], function() {
            Route::get('/', 'Order\OrderNotificationsController@index')->name('orderNotification.index');
            Route::get('/forCreator', 'Order\OrderNotificationsController@forCreator')->name('orderNotification.forCreator')->middleware('checkPermission:Tổng hợp đặt hàng');
            Route::get('/create', 'Order\OrderNotificationsController@create')->name('orderNotification.create')->middleware('checkPermission:Tổng hợp đặt hàng');
            Route::post('/store', 'Order\OrderNotificationsController@store')->name('orderNotification.store')->middleware('checkPermission:Tổng hợp đặt hàng');
            Route::get('/searchData', 'Order\OrderNotificationsController@searchData')->name('orderNotification.searchData');
            Route::get('/{id}/edit', 'Order\OrderNotificationsController@edit')->name('orderNotification.edit');
            Route::get('/{id}/show', 'Order\OrderNotificationsController@show')->name('orderNotification.show');
            Route::post('/{id}/update', 'Order\OrderNotificationsController@update')->name('orderNotification.update');
            Route::get('/{id}/summary', 'Order\OrderNotificationsController@summary')->name('orderNotification.summary');
            Route::post('/{id}/summaryStore', 'Order\OrderNotificationsController@summaryStore')->name('orderNotification.summaryStore');
        });

        Route::group(['prefix' => 'order_requests'], function() {
            Route::get('/', 'Order\OrderRequestsController@index')->name('orderRequest.index');
            Route::get('/forDepartmentApprover', 'Order\OrderRequestsController@forDepartmentApprover')->name('orderRequest.forDepartmentApprover')->middleware('checkPermission:Duyệt yêu cầu đặt hàng');
            Route::get('/forApprover', 'Order\OrderRequestsController@forApprover')->name('orderRequest.forApprover')->middleware('checkPermission:Tổng hợp đặt hàng');
            Route::get('/create', 'Order\OrderRequestsController@create')->name('orderRequest.create');
            Route::get('/{id}/edit', 'Order\OrderRequestsController@edit')->name('orderRequest.edit');
            Route::get('/{id}/delete', 'Order\OrderRequestsController@delete')->name('orderRequest.delete');
            Route::get('/{id}/show', 'Order\OrderRequestsController@show')->name('orderRequest.show');
            Route::put('/{id}', 'Order\OrderRequestsController@update')->name('orderRequest.update');
            // Route::post('/store', 'Order\OrderRequestsController@store')->name('orderRequest.store');
            Route::post('/{id}/approve', 'Order\OrderRequestsController@approve')->name('orderRequest.approve');
            Route::post('/{id}/departmentApprove', 'Order\OrderRequestsController@departmentApprove')->name('orderRequest.departmentApprove');
            Route::get('/searchData', 'Order\OrderRequestsController@searchData')->name('orderRequest.searchData');
            Route::post('/{id}/updateApproverComment', 'Order\OrderRequestsController@updateApproverComment')->name('orderRequest.updateApproverComment');
        });

        Route::group(['prefix' => 'order_summaries'], function() {
            Route::get('/', 'Order\OrderSummariesController@index')->name('orderSummary.index')->middleware('checkPermission:Tổng hợp đặt hàng');
            Route::get('/forFirstApprover', 'Order\OrderSummariesController@forFirstApprover')->name('orderSummary.forFirstApprover')->middleware('checkPermission:Duyệt đơn hàng theo hãng');
            Route::get('/forApprover', 'Order\OrderSummariesController@forApprover')->name('orderSummary.forApprover')->middleware('checkPermission:Mua hàng');
            Route::get('/ofDepartment', 'Order\OrderSummariesController@ofDepartment')->name('orderSummary.ofDepartment')->middleware('checkPermission:Xem đơn hàng theo hãng của phòng');
            Route::get('/{id}/show', 'Order\OrderSummariesController@show')->name('orderSummary.show');
            Route::get('/{id}/edit', 'Order\OrderSummariesController@edit')->name('orderSummary.edit');
            Route::post('/{id}/update', 'Order\OrderSummariesController@update')->name('orderSummary.update');
            Route::get('/{id}/exportQuotation', 'Order\OrderSummariesController@exportQuotation')->name('orderSummary.exportQuotation');
            Route::get('/{id}/printQuotation', 'Order\OrderSummariesController@printQuotation')->name('orderSummary.printQuotation');
            Route::get('/searchData', 'Order\OrderSummariesController@searchData')->name('orderSummary.searchData');
            Route::get('/{id}/validateLanguage', 'Order\OrderSummariesController@validateLanguage')->name('orderSummary.validateLanguage');
            Route::post('/{id}/approve', 'Order\OrderSummariesController@approve')->name('orderSummary.approve');
            Route::post('/{id}/reject', 'Order\OrderSummariesController@reject')->name('orderSummary.reject');
            Route::get('/{id}/adjust', 'Order\OrderSummariesController@adjust')->name('orderSummary.adjust');
            Route::post('/{id}/adjustStore', 'Order\OrderSummariesController@adjustStore')->name('orderSummary.adjustStore');
            Route::get('/{id}/annex', 'Order\OrderSummariesController@annex')->name('orderSummary.annex');
            Route::post('/{id}/annexStore', 'Order\OrderSummariesController@annexStore')->name('orderSummary.annexStore');
        });

        Route::group(['prefix' => 'summary_annexs'], function() {
            Route::get('/', 'Order\SummaryAnnexsController@index')->name('summaryAnnex.index')->middleware('checkPermission:Tổng hợp đặt hàng');
            Route::get('/forFirstApprover', 'Order\SummaryAnnexsController@forFirstApprover')->name('summaryAnnex.forFirstApprover')->middleware('checkPermission:Duyệt đơn hỏi hàng - PO');
            Route::get('/forApprover', 'Order\SummaryAnnexsController@forApprover')->name('summaryAnnex.forApprover')->middleware('checkPermission:Mua hàng');
            Route::get('/{id}/show', 'Order\SummaryAnnexsController@show')->name('summaryAnnex.show');
            Route::get('/{id}/edit', 'Order\SummaryAnnexsController@edit')->name('summaryAnnex.edit');
            Route::get('/{id}/annexContract', 'Order\SummaryAnnexsController@annexContract')->name('summaryAnnex.annexContract');
            Route::post('/{id}/annexContractStore', 'Order\SummaryAnnexsController@annexContractStore')->name('summaryAnnex.annexContractStore');
            Route::post('/{id}/update', 'Order\SummaryAnnexsController@update')->name('summaryAnnex.update');
            Route::get('/searchData', 'Order\SummaryAnnexsController@searchData')->name('summaryAnnex.searchData');
            Route::post('/{id}/approve', 'Order\SummaryAnnexsController@approve')->name('summaryAnnex.approve');
        });

        Route::group(['prefix' => 'buy_requests'], function() {
            Route::get('/', 'Order\BuyRequestsController@index')->name('buyRequest.index')->middleware('checkPermission:Mua hàng');
            Route::get('/forApprover', 'Order\BuyRequestsController@forApprover')->name('buyRequest.forApprover')->middleware('checkPermission:Duyệt đề xuất đặt hàng');
            Route::get('/searchData', 'Order\BuyRequestsController@searchData')->name('buyRequest.searchData');
            Route::get('/create', 'Order\BuyRequestsController@create')->name('buyRequest.create')->middleware('checkPermission:Mua hàng');
            Route::get('/{id}/edit', 'Order\BuyRequestsController@edit')->name('buyRequest.edit');
            Route::get('/{id}/delete', 'Order\BuyRequestsController@delete')->name('buyRequest.delete');
            Route::get('/{id}/show', 'Order\BuyRequestsController@show')->name('buyRequest.show');
            Route::post('/{id}/update', 'Order\BuyRequestsController@update')->name('buyRequest.update');
            Route::post('/store', 'Order\BuyRequestsController@store')->name('buyRequest.store')->middleware('checkPermission:Mua hàng');
            Route::post('/{id}/approve', 'Order\BuyRequestsController@approve')->name('buyRequest.approve');
            Route::post('/{id}/updateDocuments', 'Order\BuyRequestsController@updateDocuments')->name('buyRequest.updateDocuments');
            Route::get('/{id}/print', 'Order\BuyRequestsController@print')->name('buyRequest.print');
            Route::get('/syncPreviousPrices', 'Order\BuyRequestsController@syncPreviousPrices')->name('buyRequest.syncPreviousPrices')->middleware('checkPermission:Mua hàng');
            Route::post('/{id}/deleteFile', 'Order\BuyRequestsController@deleteFile')->name('buyRequest.deleteFile');
        });

        Route::group(['prefix' => 'buy_contracts'], function() {
            Route::get('/', 'Order\BuyContractsController@index')->name('buyContract.index')->middleware('checkPermission:Mua hàng');
            Route::get('/forApprover', 'Order\BuyContractsController@forApprover')->name('buyContract.forApprover')->middleware('checkPermission:Duyệt hợp đồng đặt hàng');
            Route::get('/searchData', 'Order\BuyContractsController@searchData')->name('buyContract.searchData');
            Route::get('/showPreviousPrice', 'Order\BuyContractsController@showPreviousPrice')->name('buyContract.showPreviousPrice');
            Route::get('/create', 'Order\BuyContractsController@create')->name('buyContract.create')->middleware('checkPermission:Mua hàng');
            Route::get('/{id}/edit', 'Order\BuyContractsController@edit')->name('buyContract.edit');
            // Route::get('/{id}/delete', 'Order\BuyContractsController@delete')->name('buyContract.delete');
            Route::get('/{id}/show', 'Order\BuyContractsController@show')->name('buyContract.show');
            Route::put('/{id}', 'Order\BuyContractsController@update')->name('buyContract.update');
            Route::post('/store', 'Order\BuyContractsController@store')->name('buyContract.store')->middleware('checkPermission:Mua hàng');
            Route::post('/{id}/approve', 'Order\BuyContractsController@approve')->name('buyContract.approve');
            Route::get('/{id}/print', 'Order\BuyContractsController@print')->name('buyContract.print');
            Route::get('/{id}/printExtraContent', 'Order\BuyContractsController@printExtraContent')->name('buyContract.printExtraContent');
        });

        Route::group(['prefix' => 'buy_contract_annexs'], function() {
            Route::get('/', 'Order\BuyContractAnnexsController@index')->name('buyContractAnnex.index')->middleware('checkPermission:Mua hàng');
            Route::get('/forApprover', 'Order\BuyContractAnnexsController@forApprover')->name('buyContractAnnex.forApprover')->middleware('checkPermission:Duyệt hợp đồng đặt hàng');
            Route::get('/searchData', 'Order\BuyContractAnnexsController@searchData')->name('buyContractAnnex.searchData');
            Route::get('/{id}/edit', 'Order\BuyContractAnnexsController@edit')->name('buyContractAnnex.edit');
            Route::get('/{id}/show', 'Order\BuyContractAnnexsController@show')->name('buyContractAnnex.show');
            Route::put('/{id}', 'Order\BuyContractAnnexsController@update')->name('buyContractAnnex.update');
            Route::post('/{id}/approve', 'Order\BuyContractAnnexsController@approve')->name('buyContractAnnex.approve');
            Route::get('/{id}/print', 'Order\BuyContractAnnexsController@print')->name('buyContractAnnex.print');
        });

        Route::group(['prefix' => 'product_arrived_notifies'], function() {
            Route::get('/', 'Order\ProductArrivedNotifiesController@index')->name('productArrivedNotify.index');
            Route::get('/all', 'Order\ProductArrivedNotifiesController@all')->name('productArrivedNotify.all');
            Route::get('/forWarehouse', 'Order\ProductArrivedNotifiesController@forWarehouse')->name('productArrivedNotify.forWarehouse');
            Route::get('/searchData', 'Order\ProductArrivedNotifiesController@searchData')->name('productArrivedNotify.searchData');
            Route::get('/create', 'Order\ProductArrivedNotifiesController@create')->name('productArrivedNotify.create');
            // Route::get('/{id}/edit', 'Order\ProductArrivedNotifiesController@edit')->name('productArrivedNotify.edit');
            Route::get('/{id}/getDataForProductImportRequest', 'Order\ProductArrivedNotifiesController@getDataForProductImportRequest')->name('productArrivedNotify.getDataForProductImportRequest');
            Route::get('/{id}/getDataForProductImport', 'Order\ProductArrivedNotifiesController@getDataForProductImport')->name('productArrivedNotify.getDataForProductImport');
            Route::get('/{id}/show', 'Order\ProductArrivedNotifiesController@show')->name('productArrivedNotify.show');
            Route::get('/{id}/print', 'Order\ProductArrivedNotifiesController@print')->name('productArrivedNotify.print');
            Route::get('/{id}/export', 'Order\ProductArrivedNotifiesController@export')->name('productArrivedNotify.export');
            // Route::put('/{id}', 'Order\ProductArrivedNotifiesController@update')->name('productArrivedNotify.update');
            Route::post('/store', 'Order\ProductArrivedNotifiesController@store')->name('productArrivedNotify.store');
            // Route::post('/{id}/approve', 'Order\ProductArrivedNotifiesController@approve')->name('productArrivedNotify.approve');
        });

        Route::group(['prefix' => 'product_allocations'], function() {
            Route::get('/', 'Order\ProductAllocationsController@index')->name('productAllocation.index');
            Route::get('/all', 'Order\ProductAllocationsController@all')->name('productAllocation.all');
            // Route::get('/forAccounting', 'Order\ProductAllocationsController@forAccounting')->name('productAllocation.forAccounting');
            Route::get('/searchData', 'Order\ProductAllocationsController@searchData')->name('productAllocation.searchData');
            Route::get('/create', 'Order\ProductAllocationsController@create')->name('productAllocation.create');
            Route::get('/{id}/edit', 'Order\ProductAllocationsController@edit')->name('productAllocation.edit');
            Route::get('/{id}/show', 'Order\ProductAllocationsController@show')->name('productAllocation.show');
            Route::put('/{id}', 'Order\ProductAllocationsController@update')->name('productAllocation.update');
            Route::post('/store', 'Order\ProductAllocationsController@store')->name('productAllocation.store');
            // Route::post('/{id}/approve', 'Order\ProductAllocationsController@approve')->name('productAllocation.approve');
        });

        Route::group(['prefix' => 'inland_product_allocations'], function() {
            Route::get('/', 'Order\InlandProductAllocationsController@index')->name('inlandProductAllocation.index');
            Route::get('/all', 'Order\InlandProductAllocationsController@all')->name('inlandProductAllocation.all');
            Route::get('/searchData', 'Order\InlandProductAllocationsController@searchData')->name('inlandProductAllocation.searchData');
            Route::get('/create', 'Order\InlandProductAllocationsController@create')->name('inlandProductAllocation.create');
            Route::get('/{id}/edit', 'Order\InlandProductAllocationsController@edit')->name('inlandProductAllocation.edit');
            Route::get('/{id}/show', 'Order\InlandProductAllocationsController@show')->name('inlandProductAllocation.show');
            Route::put('/{id}', 'Order\InlandProductAllocationsController@update')->name('inlandProductAllocation.update');
            Route::post('/store', 'Order\InlandProductAllocationsController@store')->name('inlandProductAllocation.store');
        });

        Route::group(['prefix' => 'inland_order_requests'], function() {
            Route::get('/', 'Order\InlandOrderRequestsController@index')->name('inlandOrderRequest.index');
            Route::get('/forDepartmentApprover', 'Order\InlandOrderRequestsController@forDepartmentApprover')->name('inlandOrderRequest.forDepartmentApprover');
            Route::get('/forApprover', 'Order\InlandOrderRequestsController@forApprover')->name('inlandOrderRequest.forApprover');
            Route::get('/forBuyer', 'Order\InlandOrderRequestsController@forBuyer')->name('inlandOrderRequest.forBuyer');
            Route::get('/reportForBuyer', 'Order\InlandOrderRequestsController@reportForBuyer')->name('inlandOrderRequest.reportForBuyer');
            Route::get('/reportForBuyerSearchData', 'Order\InlandOrderRequestsController@reportForBuyerSearchData')->name('inlandOrderRequest.reportForBuyerSearchData');
            Route::get('/printReportForBuyer', 'Order\InlandOrderRequestsController@printReportForBuyer')->name('inlandOrderRequest.printReportForBuyer');
            Route::get('/exportReportForBuyer', 'Order\InlandOrderRequestsController@exportReportForBuyer')->name('inlandOrderRequest.exportReportForBuyer');

            Route::get('/reportForBuyerRequest', 'Order\InlandOrderRequestsController@reportForBuyerRequest')->name('inlandOrderRequest.reportForBuyerRequest');
            Route::get('/reportForBuyerRequestSearchData', 'Order\InlandOrderRequestsController@reportForBuyerRequestSearchData')->name('inlandOrderRequest.reportForBuyerRequestSearchData');
            Route::get('/printReportForBuyerRequest', 'Order\InlandOrderRequestsController@printReportForBuyerRequest')->name('inlandOrderRequest.printReportForBuyerRequest');
            Route::get('/exportReportForBuyerRequest', 'Order\InlandOrderRequestsController@exportReportForBuyerRequest')->name('inlandOrderRequest.exportReportForBuyerRequest');

            Route::get('/create', 'Order\InlandOrderRequestsController@create')->name('inlandOrderRequest.create');
            Route::get('/{id}/edit', 'Order\InlandOrderRequestsController@edit')->name('inlandOrderRequest.edit');
            Route::get('/{id}/delete', 'Order\InlandOrderRequestsController@delete')->name('inlandOrderRequest.delete');
            Route::get('/{id}/show', 'Order\InlandOrderRequestsController@show')->name('inlandOrderRequest.show');
            Route::get('/{id}/preApprove', 'Order\InlandOrderRequestsController@preApprove')->name('inlandOrderRequest.preApprove');
            Route::get('/{id}/backApprove', 'Order\InlandOrderRequestsController@backApprove')->name('inlandOrderRequest.backApprove');
            Route::post('/{id}/update', 'Order\InlandOrderRequestsController@update')->name('inlandOrderRequest.update');
            Route::post('/store', 'Order\InlandOrderRequestsController@store')->name('inlandOrderRequest.store');
            Route::post('/{id}/approve', 'Order\InlandOrderRequestsController@approve')->name('inlandOrderRequest.approve');
            Route::post('/{id}/backApprove', 'Order\InlandOrderRequestsController@backApproveSm')->name('inlandOrderRequest.backApproveSm');
            Route::post('/{id}/reject', 'Order\InlandOrderRequestsController@reject')->name('inlandOrderRequest.reject');
            Route::post('/{id}/departmentApprove', 'Order\InlandOrderRequestsController@departmentApprove')->name('inlandOrderRequest.departmentApprove');
            Route::get('/searchData', 'Order\InlandOrderRequestsController@searchData')->name('inlandOrderRequest.searchData');
            Route::get('/searchForInlandContract', 'Order\InlandOrderRequestsController@searchForInlandContract')->name('inlandOrderRequest.searchForInlandContract');
            Route::get('/getDataForInlandContract', 'Order\InlandOrderRequestsController@getDataForInlandContract')->name('inlandOrderRequest.getDataForInlandContract');
            Route::get('/{id}/print', 'Order\InlandOrderRequestsController@print')->name('inlandOrderRequest.print');
            Route::post('/{id}/deleteFile', 'Order\InlandOrderRequestsController@deleteFile')->name('inlandOrderRequest.deleteFile');
            Route::get('/exportExcelList', 'Order\InlandOrderRequestsController@export')->name('inlandOrderRequest.export');
            Route::get('/{id}/cancel', 'Order\InlandOrderRequestsController@cancel')->name('inlandOrderRequest.cancel');
        });

        Route::group(['prefix' => 'inland_buy_contracts'], function() {
            Route::get('/', 'Order\InlandBuyContractsController@index')->name('inlandBuyContract.index');
            Route::get('/forApprover', 'Order\InlandBuyContractsController@forApprover')->name('inlandBuyContract.forApprover')->middleware('checkPermission:Duyệt hợp đồng đặt hàng ngoài');
            Route::get('/searchData', 'Order\InlandBuyContractsController@searchData')->name('inlandBuyContract.searchData');
            Route::get('/showPreviousPrice', 'Order\InlandBuyContractsController@showPreviousPrice')->name('inlandBuyContract.showPreviousPrice');
            Route::get('/create', 'Order\InlandBuyContractsController@create')->name('inlandBuyContract.create');
            Route::get('/{id}/edit', 'Order\InlandBuyContractsController@edit')->name('inlandBuyContract.edit');
            Route::get('/{id}/show', 'Order\InlandBuyContractsController@show')->name('inlandBuyContract.show');
            Route::put('/{id}', 'Order\InlandBuyContractsController@update')->name('inlandBuyContract.update');
            Route::post('/store', 'Order\InlandBuyContractsController@store')->name('inlandBuyContract.store');
            Route::post('/{id}/approve', 'Order\InlandBuyContractsController@approve')->name('inlandBuyContract.approve');
            Route::get('/{id}/print', 'Order\InlandBuyContractsController@print')->name('inlandBuyContract.print');
            Route::get('/{id}/printExtraContent', 'Order\InlandBuyContractsController@printExtraContent')->name('inlandBuyContract.printExtraContent');
            Route::get('/{id}/getDataForBillPaymentRequest', 'Order\InlandBuyContractsController@getDataForBillPaymentRequest');
            Route::get('/exportExcelList', 'Order\InlandBuyContractsController@export')->name('inlandBuyContract.export');
            Route::get('/{id}/cancel', 'Order\InlandBuyContractsController@cancel')->name('inlandBuyContract.cancel');
            Route::get('/{id}/getDataForProductArrived', 'Order\InlandBuyContractsController@getDataForProductArrived')->name('inlandBuyContract.getDataForProductArrived');
        });

        Route::group(['prefix' => 'order_notification2'], function() {
            Route::get('/', 'Order\OrderNotification2Controller@index')->name('orderNotification2.index');
            Route::get('/forCreator', 'Order\OrderNotification2Controller@forCreator')->name('orderNotification2.forCreator')->middleware('checkPermission:Tổng hợp đặt hàng nhập khẩu');
            Route::get('/create', 'Order\OrderNotification2Controller@create')->name('orderNotification2.create')->middleware('checkPermission:Tổng hợp đặt hàng nhập khẩu');
            Route::post('/store', 'Order\OrderNotification2Controller@store')->name('orderNotification2.store')->middleware('checkPermission:Tổng hợp đặt hàng nhập khẩu');
            Route::get('/searchData', 'Order\OrderNotification2Controller@searchData')->name('orderNotification2.searchData');
            Route::get('/{id}/edit', 'Order\OrderNotification2Controller@edit')->name('orderNotification2.edit');
            Route::get('/{id}/delete', 'Order\OrderNotification2Controller@delete')->name('orderNotification2.delete');
            Route::get('/{id}/show', 'Order\OrderNotification2Controller@show')->name('orderNotification2.show');
            Route::get('/{id}/getDataForSummary', 'Order\OrderNotification2Controller@getDataForSummary')->name('orderNotification2.getDataForSummary');
            Route::post('/{id}/update', 'Order\OrderNotification2Controller@update')->name('orderNotification2.update');
            Route::get('/{id}/summary', 'Order\OrderNotification2Controller@summary')->name('orderNotification2.summary');
            Route::post('/{id}/summaryStore', 'Order\OrderNotification2Controller@summaryStore')->name('orderNotification2.summaryStore');
        });

        Route::group(['prefix' => 'order_request2'], function() {
            Route::get('/', 'Order\OrderRequest2Controller@index')->name('orderRequest2.index');
            Route::get('/all', 'Order\OrderRequest2Controller@all')->name('orderRequest2.all');
            Route::get('/forDepartmentApprover', 'Order\OrderRequest2Controller@forDepartmentApprover')->name('orderRequest2.forDepartmentApprover');
            Route::get('/forApprover', 'Order\OrderRequest2Controller@forApprover')->name('orderRequest2.forApprover')->middleware('checkPermission:Tổng hợp đặt hàng nhập khẩu');
            Route::get('/create', 'Order\OrderRequest2Controller@create')->name('orderRequest2.create');
            Route::get('/{id}/edit', 'Order\OrderRequest2Controller@edit')->name('orderRequest2.edit');
            Route::get('/{id}/delete', 'Order\OrderRequest2Controller@delete')->name('orderRequest2.delete');
            Route::get('/{id}/show', 'Order\OrderRequest2Controller@show')->name('orderRequest2.show');
            Route::put('/{id}', 'Order\OrderRequest2Controller@update')->name('orderRequest2.update');
            Route::post('/store', 'Order\OrderRequest2Controller@store')->name('orderRequest2.store');
            Route::post('/{id}/approve', 'Order\OrderRequest2Controller@approve')->name('orderRequest2.approve');
            Route::post('/{id}/departmentApprove', 'Order\OrderRequest2Controller@departmentApprove')->name('orderRequest2.departmentApprove');
            Route::get('/searchData', 'Order\OrderRequest2Controller@searchData')->name('orderRequest2.searchData');
            Route::post('/{id}/updateApproverComment', 'Order\OrderRequest2Controller@updateApproverComment')->name('orderRequest2.updateApproverComment');
            Route::get('/{id}/copy', 'Order\OrderRequest2Controller@copy')->name('orderRequest2.copy');
            Route::get('/{id}/print', 'Order\OrderRequest2Controller@print')->name('orderRequest2.print');
            Route::put('/{detail_id}/cancelDetail', 'Order\OrderRequest2Controller@cancelDetail')->name('orderRequest2.cancelDetail');
            Route::put('/{detail}/cancel', 'Order\OrderRequest2Controller@cancel')->name('orderRequest2.cancel');
        });

        Route::group(['prefix' => 'root_order_request'], function() {
            Route::get('/', 'Order\RootOrderRequestController@index')->name('rootOrderRequest.index');
            Route::get('/forApprover', 'Order\RootOrderRequestController@forApprover')->name('rootOrderRequest.forApprover');
            Route::get('/create', 'Order\RootOrderRequestController@create')->name('rootOrderRequest.create');
            Route::get('/{id}/edit', 'Order\RootOrderRequestController@edit')->name('rootOrderRequest.edit');
            Route::get('/{id}/delete', 'Order\RootOrderRequestController@delete')->name('rootOrderRequest.delete');
            Route::get('/{id}/show', 'Order\RootOrderRequestController@show')->name('rootOrderRequest.show');
            Route::put('/{id}', 'Order\RootOrderRequestController@update')->name('rootOrderRequest.update');
            Route::post('/store', 'Order\RootOrderRequestController@store')->name('rootOrderRequest.store');
            Route::post('/{id}/approve', 'Order\RootOrderRequestController@approve')->name('rootOrderRequest.approve');
            Route::post('/{id}/departmentApprove', 'Order\RootOrderRequestController@departmentApprove')->name('rootOrderRequest.departmentApprove')->middleware('checkPermission:Trưởng phòng duyệt yêu cầu đặt hàng');
            Route::get('/searchData', 'Order\RootOrderRequestController@searchData')->name('rootOrderRequest.searchData');
            Route::post('/{id}/updateApproverComment', 'Order\RootOrderRequestController@updateApproverComment')->name('rootOrderRequest.updateApproverComment');
            Route::get('/getListOrderCompany', 'Order\RootOrderRequestController@getListOrderCompany')->name('rootOrderRequest.getListOrderCompany');
            Route::get('/{id}/print', 'Order\RootOrderRequestController@print')->name('rootOrderRequest.print');
            Route::get('/{id}/export', 'Order\RootOrderRequestController@export')->name('rootOrderRequest.export');
            Route::get('/print/list', 'Order\RootOrderRequestController@printList')->name('rootOrderRequest.printList');
            Route::get('/export/list', 'Order\RootOrderRequestController@exportList')->name('rootOrderRequest.exportList');

        });

        Route::group(['prefix' => 'firm_warranty_requests'], function() {
            Route::get('/', 'Order\FirmWarrantyRequestController@index')->name('firmWarrantyRequest.index');
            Route::get('/create', 'Order\FirmWarrantyRequestController@create')->name('firmWarrantyRequest.create');
            Route::get('/{id}/edit', 'Order\FirmWarrantyRequestController@edit')->name('firmWarrantyRequest.edit');
            Route::get('/{id}/delete', 'Order\FirmWarrantyRequestController@delete')->name('firmWarrantyRequest.delete');
            Route::get('/{id}/show', 'Order\FirmWarrantyRequestController@show')->name('firmWarrantyRequest.show');
            Route::post('/store', 'Order\FirmWarrantyRequestController@store')->name('firmWarrantyRequest.store');
            Route::post('/checkData', 'Order\FirmWarrantyRequestController@checkData')->name('firmWarrantyRequest.checkData');
            Route::post('/{id}', 'Order\FirmWarrantyRequestController@update')->name('firmWarrantyRequest.update');
            Route::post('/{id}/approve', 'Order\FirmWarrantyRequestController@approve')->name('firmWarrantyRequest.approve');
            Route::post('/{id}/unApprove', 'Order\FirmWarrantyRequestController@unApprove')->name('firmWarrantyRequest.unApprove');
            Route::get('/searchData', 'Order\FirmWarrantyRequestController@searchData')->name('firmWarrantyRequest.searchData');
            Route::get('/printList', 'Order\FirmWarrantyRequestController@printList')->name('firmWarrantyRequest.printList');
            Route::get('/exportList', 'Order\FirmWarrantyRequestController@exportList')->name('firmWarrantyRequest.exportList');
            Route::get('/{id}/print', 'Order\FirmWarrantyRequestController@print')->name('firmWarrantyRequest.print');
            Route::get('/{id}/export', 'Order\FirmWarrantyRequestController@export')->name('firmWarrantyRequest.export');
            Route::get('/{id}/getForFirmWarranty', 'Order\FirmWarrantyRequestController@getForFirmWarranty')->name('firmWarrantyRequest.getForFirmWarranty');

        });

        Route::group(['prefix' => 'firm_warrantys'], function() {
            Route::get('/', 'Order\FirmWarrantyController@index')->name('firmWarranty.index');
            Route::get('/create', 'Order\FirmWarrantyController@create')->name('firmWarranty.create');
            Route::get('/{id}/edit', 'Order\FirmWarrantyController@edit')->name('firmWarranty.edit');
            Route::get('/{id}/delete', 'Order\FirmWarrantyController@delete')->name('firmWarranty.delete');
            Route::get('/{id}/show', 'Order\FirmWarrantyController@show')->name('firmWarranty.show');
            Route::post('/store', 'Order\FirmWarrantyController@store')->name('firmWarranty.store');
            Route::post('/{id}', 'Order\FirmWarrantyController@update')->name('firmWarranty.update');
            Route::post('/{id}/approve', 'Order\FirmWarrantyController@approve')->name('firmWarranty.approve');
            Route::get('/searchData', 'Order\FirmWarrantyController@searchData')->name('firmWarranty.searchData');
            Route::get('/printList', 'Order\FirmWarrantyController@printList')->name('firmWarranty.printList');
            Route::get('/exportList', 'Order\FirmWarrantyController@exportList')->name('firmWarranty.exportList');
            Route::get('/{id}/print', 'Order\FirmWarrantyController@print')->name('firmWarranty.print');
            Route::get('/{id}/print-en', 'Order\FirmWarrantyController@printEn')->name('firmWarranty.printEn');
            Route::get('/{id}/export', 'Order\FirmWarrantyController@export')->name('firmWarranty.export');
            Route::get('/{id}/getForFirmWarrantyConfirm', 'Order\FirmWarrantyController@getForFirmWarrantyConfirm')->name('firmWarranty.getForFirmWarrantyConfirm');

        });

        Route::group(['prefix' => 'firm_warranty_confirms'], function() {
            Route::get('/', 'Order\FirmWarrantyConfirmController@index')->name('firmWarrantyConfirm.index');
            Route::get('/create', 'Order\FirmWarrantyConfirmController@create')->name('firmWarrantyConfirm.create');
            Route::get('/{id}/edit', 'Order\FirmWarrantyConfirmController@edit')->name('firmWarrantyConfirm.edit');
            Route::get('/{id}/delete', 'Order\FirmWarrantyConfirmController@delete')->name('firmWarrantyConfirm.delete');
            Route::get('/{id}/show', 'Order\FirmWarrantyConfirmController@show')->name('firmWarrantyConfirm.show');
            Route::post('/store', 'Order\FirmWarrantyConfirmController@store')->name('firmWarrantyConfirm.store');
            Route::post('/{id}', 'Order\FirmWarrantyConfirmController@update')->name('firmWarrantyConfirm.update');
            Route::post('/{id}/approve', 'Order\FirmWarrantyConfirmController@approve')->name('firmWarrantyConfirm.approve');
            Route::get('/{id}/reject', 'Order\FirmWarrantyConfirmController@reject')->name('firmWarrantyConfirm.reject');
            Route::get('/{id}/rejectItem', 'Order\FirmWarrantyConfirmController@rejectItem')->name('firmWarrantyConfirm.rejectItem');
            Route::get('/{id}/rejectCost', 'Order\FirmWarrantyConfirmController@rejectCost')->name('firmWarrantyConfirm.rejectCost');
            Route::get('/searchData', 'Order\FirmWarrantyConfirmController@searchData')->name('firmWarrantyConfirm.searchData');
            Route::get('/{id}/print', 'Order\FirmWarrantyConfirmController@print')->name('firmWarrantyConfirm.print');
            Route::get('/{id}/export', 'Order\FirmWarrantyConfirmController@export')->name('firmWarrantyConfirm.export');
            Route::get('/getDataForContract', 'Order\FirmWarrantyConfirmController@getDataForContract')->name('firmWarrantyConfirm.getDataForContract');
            Route::get('/{id}/getDataAdditionAccountingRequest', 'Order\FirmWarrantyConfirmController@getDataAdditionAccountingRequest')->name('firmWarrantyConfirm.getDataAdditionAccountingRequest');
            Route::get('/summaryReturnWarranty', 'Order\FirmWarrantyConfirmController@summaryReturnWarranty')->name('firmWarrantyConfirm.summaryReturnWarranty');
            Route::get('/summaryReturnWarrantySearchData', 'Order\FirmWarrantyConfirmController@summaryReturnWarrantySearchData')->name('firmWarrantyConfirm.summaryReturnWarrantySearchData');

        });

        Route::group(['prefix' => 'order_summary2'], function() {
            Route::get('/', 'Order\OrderSummary2Controller@index')->name('orderSummary2.index');
            Route::get('/{id}/show', 'Order\OrderSummary2Controller@show')->name('orderSummary2.show');
            Route::get('/{id}/edit', 'Order\OrderSummary2Controller@edit')->name('orderSummary2.edit');
            Route::post('/{id}/update', 'Order\OrderSummary2Controller@update')->name('orderSummary2.update');
            Route::get('/{id}/exportQuotation', 'Order\OrderSummary2Controller@exportQuotation')->name('orderSummary2.exportQuotation');
            Route::get('/{id}/printQuotation', 'Order\OrderSummary2Controller@printQuotation')->name('orderSummary2.printQuotation');
            Route::get('/searchData', 'Order\OrderSummary2Controller@searchData')->name('orderSummary2.searchData');
            Route::get('/{id}/validateLanguage', 'Order\OrderSummary2Controller@validateLanguage')->name('orderSummary2.validateLanguage');
            Route::post('/{id}/approve', 'Order\OrderSummary2Controller@approve')->name('orderSummary2.approve')->middleware('checkPermission:Duyệt đơn hỏi hàng - PO nhập khẩu');;
            Route::post('/{id}/reject', 'Order\OrderSummary2Controller@reject')->name('orderSummary2.reject');
            Route::get('/ofSupplier', 'Order\OrderSummary2Controller@ofSupplier')->name('orderSummary2.ofSupplier')->middleware('checkPermission:Tổng hợp đặt hàng nhập khẩu');
            Route::get('/getBySupplier', 'Order\OrderSummary2Controller@getBySupplier')->name('orderSummary2.getBySupplier')->middleware('checkPermission:Tổng hợp đặt hàng nhập khẩu');
            Route::get('/getForContract', 'Order\OrderSummary2Controller@getForContract')->name('orderSummary2.getForContract');
            Route::get('/getSummaryToMove', 'Order\OrderSummary2Controller@getSummaryToMove')->name('orderSummary2.getSummaryToMove')->middleware('checkPermission:Tổng hợp đặt hàng nhập khẩu');
            Route::get('/{id}/moveDetailTo', 'Order\OrderSummary2Controller@moveDetailTo')->name('orderSummary2.moveDetailTo')->middleware('checkPermission:Tổng hợp đặt hàng nhập khẩu');
			Route::get('/{id}/histories', 'Order\OrderSummary2Controller@histories')->name('orderSummary2.histories')->middleware('checkPermission:Tổng hợp đặt hàng nhập khẩu');
            Route::post('/cancelDetail', 'Order\OrderSummary2Controller@cancelDetail')->name('orderSummary2.cancelDetail')->middleware('checkPermission:Tổng hợp đặt hàng nhập khẩu');
            Route::post('/updatePromotionContractQty', 'Order\OrderSummary2Controller@updatePromotionContractQty')->name('orderSummary2.updatePromotionContractQty');
            Route::post('/updatePromotionArrivedQty', 'Order\OrderSummary2Controller@updatePromotionArrivedQty')->name('orderSummary2.updatePromotionArrivedQty');
            Route::get('/{id}/getData', 'Order\OrderSummary2Controller@getData')->name('orderSummary2.getData');
            Route::get('/syncPreviousPrices', 'Order\OrderSummary2Controller@syncPreviousPrices')->name('orderSummary2.syncPreviousPrices');
            Route::get('/getPreviousStockQty', 'Order\OrderSummary2Controller@getPreviousStockQty')->name('orderSummary2.getPreviousStockQty');
            Route::get('/stockOrderReport', 'Order\OrderSummary2Controller@stockOrderReport')->name('orderSummary2.stockOrderReport');
            Route::get('/stockOrderReportSearchData', 'Order\OrderSummary2Controller@stockOrderReportSearchData')->name('orderSummary2.stockOrderReportSearchData');
            Route::get('/getDetailToReceiveStock', 'Order\OrderSummary2Controller@getDetailToReceiveStock')->name('orderSummary2.getDetailToReceiveStock');
            Route::put('/{detail_id}/cancelDetailBeforeCreateContract', 'Order\OrderSummary2Controller@cancelDetailBeforeCreateContract')->name('orderSummary2.cancelDetailBeforeCreateContract');
            Route::put('/{detail}/cancel', 'Order\OrderSummary2Controller@cancel')->name('orderSummary2.cancel');
            Route::get('/{id}/getDataSummary2ForPI', 'Order\OrderSummary2Controller@getDataSummary2ForPI')->name('orderSummary2.getDataSummary2ForPI');
            Route::get('/{id}/delete', 'Order\OrderSummary2Controller@delete')->name('orderSummary2.delete');
            Route::post('{id}/cancelApprove', 'Order\OrderSummary2Controller@cancelApprove')->name('orderSummary2.cancelApprove')->middleware('checkPermission:Duyệt đơn hỏi hàng - PO nhập khẩu');
        });

        Route::group(['prefix' => 'order-summary-infos'], function() {
            Route::get('/', 'Order\OrderSummaryInfoController@index')->name('orderSummaryInfo.index');
            Route::get('/searchData', 'Order\OrderSummaryInfoController@searchData')->name('orderSummaryInfo.searchData');
            Route::get('/getData', 'Order\OrderSummaryInfoController@getData')->name('orderSummaryInfo.getData');
            Route::post('/{id}/upload-file', 'Order\OrderSummaryInfoController@uploadFile')->name('orderSummaryInfo.uploadFile');
        });

        Route::group(['prefix' => 'purchase_invoice'], function() {
            Route::get('/', 'Order\PurchaseInvoiceController@index')->name('purchaseInvoice.index');
            Route::get('/{id}/show', 'Order\PurchaseInvoiceController@show')->name('purchaseInvoice.show');
            Route::get('/create', 'Order\PurchaseInvoiceController@create')->name('purchaseInvoice.create');
            Route::post('/store', 'Order\PurchaseInvoiceController@store')->name('purchaseInvoice.store');
            Route::get('/{id}/edit', 'Order\PurchaseInvoiceController@edit')->name('purchaseInvoice.edit');
            Route::get('/{id}/delete', 'Order\PurchaseInvoiceController@delete')->name('purchaseInvoice.delete');
            Route::post('/{id}/update', 'Order\PurchaseInvoiceController@update')->name('purchaseInvoice.update');
            Route::post('/{id}/update-file', 'Order\PurchaseInvoiceController@updateFile')->name('purchaseInvoice.updateFile');
            Route::get('/searchData', 'Order\PurchaseInvoiceController@searchData')->name('purchaseInvoice.searchData');
            Route::post('/{id}/approve', 'Order\PurchaseInvoiceController@approve')->name('purchaseInvoice.approve');
            Route::post('/{id}/reject', 'Order\PurchaseInvoiceController@reject')->name('purchaseInvoice.reject');
            Route::get('/forApprove', 'Order\PurchaseInvoiceController@forApprove')->name('purchaseInvoice.forApprove');
            Route::post('/{id}/deleteFile', 'Order\PurchaseInvoiceController@deleteFile')->name('purchaseInvoice.deleteFile');
            Route::get('/ofSupplier', 'Order\PurchaseInvoiceController@ofSupplier')->name('purchaseInvoice.ofSupplier')->middleware('checkPermission:Tổng hợp đặt hàng nhập khẩu');
            Route::get('/getBySupplier', 'Order\PurchaseInvoiceController@getBySupplier')->name('purchaseInvoice.getBySupplier')->middleware('checkPermission:Tổng hợp đặt hàng nhập khẩu');
            Route::get('/getForContract', 'Order\PurchaseInvoiceController@getForContract')->name('purchaseInvoice.getForContract')->middleware('checkPermission:Tổng hợp đặt hàng nhập khẩu');
            Route::get('/getPromotionForContract', 'Order\PurchaseInvoiceController@getPromotionForContract')->name('purchaseInvoice.getPromotionForContract');
            Route::get('/priceOfProducts', 'Order\PurchaseInvoiceController@priceOfProducts')->name('purchaseInvoice.priceOfProducts');
        });


        Route::group(['prefix' => 'inland_purchase_invoice'], function() {
            Route::get('/', 'Order\InlandPurchaseInvoiceController@index')->name('inlandPurchaseInvoice.index');
            Route::get('/{id}/show', 'Order\InlandPurchaseInvoiceController@show')->name('inlandPurchaseInvoice.show');
            Route::get('/create', 'Order\InlandPurchaseInvoiceController@create')->name('inlandPurchaseInvoice.create');
            Route::post('/store', 'Order\InlandPurchaseInvoiceController@store')->name('inlandPurchaseInvoice.store');
            Route::get('/{id}/print', 'Order\InlandPurchaseInvoiceController@print')->name('inlandPurchaseInvoice.print');
            Route::get('/{id}/edit', 'Order\InlandPurchaseInvoiceController@edit')->name('inlandPurchaseInvoice.edit');
            Route::get('/{id}/delete', 'Order\InlandPurchaseInvoiceController@delete')->name('inlandPurchaseInvoice.delete');
            Route::post('/{id}/update', 'Order\InlandPurchaseInvoiceController@update')->name('inlandPurchaseInvoice.update');
            Route::post('/{id}/update-file', 'Order\InlandPurchaseInvoiceController@updateFile')->name('inlandPurchaseInvoice.updateFile');
            Route::get('/searchData', 'Order\InlandPurchaseInvoiceController@searchData')->name('inlandPurchaseInvoice.searchData');
            Route::post('/{id}/approve', 'Order\InlandPurchaseInvoiceController@approve')->name('inlandPurchaseInvoice.approve');
            Route::post('/{id}/reject', 'Order\InlandPurchaseInvoiceController@reject')->name('inlandPurchaseInvoice.reject');
            Route::get('/forApprove', 'Order\InlandPurchaseInvoiceController@forApprove')->name('inlandPurchaseInvoice.forApprove');
            Route::post('/{id}/deleteFile', 'Order\InlandPurchaseInvoiceController@deleteFile')->name('inlandPurchaseInvoice.deleteFile');
            Route::get('/ofSupplier', 'Order\InlandPurchaseInvoiceController@ofSupplier')->name('inlandPurchaseInvoice.ofSupplier')->middleware('checkPermission:Tổng hợp đặt hàng trong nước');
            Route::get('/getBySupplier', 'Order\InlandPurchaseInvoiceController@getBySupplier')->name('inlandPurchaseInvoice.getBySupplier')->middleware('checkPermission:Tổng hợp đặt hàng trong nước');
            Route::get('/getForContract', 'Order\InlandPurchaseInvoiceController@getForContract')->name('inlandPurchaseInvoice.getForContract')->middleware('checkPermission:Tổng hợp đặt hàng trong nước');
            Route::get('/priceOfProducts', 'Order\InlandPurchaseInvoiceController@priceOfProducts')->name('inlandPurchaseInvoice.priceOfProducts');
        });

        Route::group(['prefix' => 'buy_contract2'], function() {
            Route::get('/create', 'Order\BuyContract2Controller@create')->name('buyContract2.create')->middleware('checkPermission:Lập hợp đồng mua hàng nhập khẩu');
            Route::get('/', 'Order\BuyContract2Controller@index')->name('buyContract2.index');
            Route::get('/searchData', 'Order\BuyContract2Controller@searchData')->name('buyContract2.searchData');
            Route::get('/showPreviousPrice', 'Order\BuyContract2Controller@showPreviousPrice')->name('buyContract2.showPreviousPrice');
            Route::get('/{id}/edit', 'Order\BuyContract2Controller@edit')->name('buyContract2.edit');
            Route::get('/{id}/show', 'Order\BuyContract2Controller@show')->name('buyContract2.show');
            Route::post('/{id}/update', 'Order\BuyContract2Controller@update')->name('buyContract2.update');
            Route::post('/{id}/update-file', 'Order\BuyContract2Controller@updateFile')->name('buyContract2.updateFile');
            Route::post('/store', 'Order\BuyContract2Controller@store')->name('buyContract2.store')->middleware('checkPermission:Lập hợp đồng mua hàng nhập khẩu');
            Route::post('/{id}/approve', 'Order\BuyContract2Controller@approve')->name('buyContract2.approve');
            Route::post('/{id}/cancel', 'Order\BuyContract2Controller@cancel')->name('buyContract2.cancel');
            Route::get('/{id}/print', 'Order\BuyContract2Controller@print')->name('buyContract2.print');
            Route::get('/{id}/printExtraContent', 'Order\BuyContract2Controller@printExtraContent')->name('buyContract2.printExtraContent');
            Route::get('/{id}/getData', 'Order\BuyContract2Controller@getData')->name('buyContract2.getData');
            Route::get('/{id}/getDataForInvoice', 'Order\BuyContract2Controller@getDataForInvoice')->name('buyContract2.getDataForInvoice');
            Route::get('/{id}/getDataInforForInvoice', 'Order\BuyContract2Controller@getDataInforForInvoice')->name('buyContract2.getDataInforForInvoice');
            Route::get('/getContracts', 'Order\BuyContract2Controller@getContracts')->name('buyContract2.getContracts');
            Route::post('/chooseDetailToReceiveStock', 'Order\BuyContract2Controller@chooseDetailToReceiveStock')->name('buyContract2.chooseDetailToReceiveStock');
            Route::post('/{id}/deleteFile', 'Order\BuyContract2Controller@deleteFile')->name('buyContract2.deleteFile');
            Route::get('/{id}/delete', 'Order\BuyContract2Controller@delete')->name('buyContract2.delete');
            Route::get('/{id}/getDataForBillPaymentRequest', 'Order\BuyContract2Controller@getDataForBillPaymentRequest')->name('buyContract2.getDataForBillPaymentRequest');
            Route::get('/{id}/product/{product_id}/getDataProduct', 'Order\BuyContract2Controller@getDataProduct')->name('buyContract2.getDataProduct');
            Route::post('/reOrder', 'Order\BuyContract2Controller@reOrder')->name('buyContract2.reOrder');
            Route::get('/getDataForImportRecord/{id}', 'Order\BuyContract2Controller@getDataForImportRecord')->name('buyContract2.getDataForImportRecord');
        });


        Route::group(['prefix' => 'import-records'], function() {
            Route::get('/', 'Order\ImportRecordController@index')->name('import-record.index');
            Route::get('/create', 'Order\ImportRecordController@create')->name('import-record.create');
            Route::get('/searchData', 'Order\ImportRecordController@searchData')->name('import-record.searchData');
            Route::get('/{id}/edit', 'Order\ImportRecordController@edit')->name('import-record.edit');
            Route::get('/{id}/show', 'Order\ImportRecordController@show')->name('import-record.show');
            Route::post('/', 'Order\ImportRecordController@store')->name('import-record.store');
            Route::post('/{id}/update', 'Order\ImportRecordController@update')->name('import-record.update');
            Route::get('/{id}/delete', 'Order\ImportRecordController@delete')->name('import-record.delete');
            Route::post('/{id}/deleteFile', 'Order\ImportRecordController@deleteFile')->name('import-record.deleteFile');
            Route::get('/exportWord', 'Order\ImportRecordController@exportWord')->name('import-record.exportWord');
            Route::get('/renderExportWord', 'Order\ImportRecordController@renderExportWord')->name('import-record.renderExportWord');

        });


        Route::group(['prefix' => 'inland_buy_contract_new'], function() {
            Route::get('/create', 'Order\InlandBuyContractNewController@create')->name('inlandBuyContractNew.create')->middleware('checkPermission:Lập hợp đồng mua hàng trong nước');
            Route::get('/', 'Order\InlandBuyContractNewController@index')->name('inlandBuyContractNew.index');
            Route::get('/searchData', 'Order\InlandBuyContractNewController@searchData')->name('inlandBuyContractNew.searchData');
            Route::get('/showPreviousPrice', 'Order\InlandBuyContractNewController@showPreviousPrice')->name('inlandBuyContractNew.showPreviousPrice');
            Route::get('/{id}/edit', 'Order\InlandBuyContractNewController@edit')->name('inlandBuyContractNew.edit');
            Route::get('/{id}/show', 'Order\InlandBuyContractNewController@show')->name('inlandBuyContractNew.show');
            Route::post('/{id}/update', 'Order\InlandBuyContractNewController@update')->name('inlandBuyContractNew.update');
            Route::post('/{id}/update-file', 'Order\InlandBuyContractNewController@updateFile')->name('inlandBuyContractNew.updateFile');
            Route::get('/{id}/delete', 'Order\InlandBuyContractNewController@delete')->name('inlandBuyContractNew.delete');
            Route::post('/store', 'Order\InlandBuyContractNewController@store')->name('inlandBuyContractNew.store')->middleware('checkPermission:Lập hợp đồng mua hàng trong nước');
            Route::post('/{id}/approve', 'Order\InlandBuyContractNewController@approve')->name('inlandBuyContractNew.approve');
            Route::post('/{id}/cancel', 'Order\InlandBuyContractNewController@cancel')->name('inlandBuyContractNew.cancel');
            Route::get('/{id}/print', 'Order\InlandBuyContractNewController@print')->name('inlandBuyContractNew.print');
            Route::get('/{id}/printExtraContent', 'Order\InlandBuyContractNewController@printExtraContent')->name('inlandBuyContractNew.printExtraContent');
            Route::get('/{id}/getData', 'Order\InlandBuyContractNewController@getData')->name('inlandBuyContractNew.getData');
            Route::get('/{id}/getDataForProductArrived', 'Order\InlandBuyContractNewController@getDataForProductArrived')->name('inlandBuyContractNew.getDataForProductArrived');
            Route::get('/getContracts', 'Order\InlandBuyContractNewController@getContracts')->name('inlandBuyContractNew.getContracts');
            Route::post('/chooseDetailToReceiveStock', 'Order\InlandBuyContractNewController@chooseDetailToReceiveStock')->name('inlandBuyContractNew.chooseDetailToReceiveStock');
            Route::post('/{id}/deleteFile', 'Order\InlandBuyContractNewController@deleteFile')->name('inlandBuyContractNew.deleteFile');
            Route::get('/{id}/getDataForBillPaymentRequest', 'Order\InlandBuyContractNewController@getDataForBillPaymentRequest')->name('inlandBuyContractNew.getDataForBillPaymentRequest');
            Route::get('/{id}/product/{product_id}/getDataProduct', 'Order\InlandBuyContractNewController@getDataProduct')->name('inlandBuyContractNew.getDataProduct');
            Route::post('/reOrder', 'Order\InlandBuyContractNewController@reOrder')->name('inlandBuyContractNew.reOrder');
        });

        Route::group(['prefix' => 'buy_contract_annex2'], function() {
            Route::get('/', 'Order\BuyContractAnnex2Controller@index')->name('buyContractAnnex2.index');
            Route::get('/forApprover', 'Order\BuyContractAnnex2Controller@index')->name('buyContractAnnex2.forApprover');
            Route::get('/{id}/show', 'Order\BuyContractAnnex2Controller@show')->name('buyContractAnnex2.show');
            Route::get('/create', 'Order\BuyContractAnnex2Controller@create')->name('buyContractAnnex2.create')->middleware('checkPermission:Lập phụ lục hợp đồng mua hàng nhập khẩu');
            Route::post('/store', 'Order\BuyContractAnnex2Controller@store')->name('buyContractAnnex2.store')->middleware('checkPermission:Lập phụ lục hợp đồng mua hàng nhập khẩu');
            Route::get('/{id}/edit', 'Order\BuyContractAnnex2Controller@edit')->name('buyContractAnnex2.edit');
            Route::post('/{id}/update', 'Order\BuyContractAnnex2Controller@update')->name('buyContractAnnex2.update');
            Route::get('/searchData', 'Order\BuyContractAnnex2Controller@searchData')->name('buyContractAnnex2.searchData');
            Route::post('/{id}/approve', 'Order\BuyContractAnnex2Controller@approve')->name('buyContractAnnex2.approve');
            Route::get('/{id}/delete', 'Order\BuyContractAnnex2Controller@delete')->name('buyContractAnnex2.delete');

        });

        Route::group(['prefix' => 'product_arrived_notify2'], function() {
            Route::get('/', 'Order\ProductArrivedNotify2Controller@index')->name('productArrivedNotify2.index');
            Route::get('/searchData', 'Order\ProductArrivedNotify2Controller@searchData')->name('productArrivedNotify2.searchData');
            Route::get('/create', 'Order\ProductArrivedNotify2Controller@create')->name('productArrivedNotify2.create')->middleware('checkPermission:Lập phiếu báo hàng về mua hàng nhập khẩu');
            Route::get('/{id}/getDataForImport', 'Order\ProductArrivedNotify2Controller@getDataForImport')->name('productArrivedNotify2.getDataForImport');
            Route::get('/{id}/show', 'Order\ProductArrivedNotify2Controller@show')->name('productArrivedNotify2.show');
            Route::get('{id}/delete', 'Order\ProductArrivedNotify2Controller@delete')->name('productArrivedNotify2.delete');
            Route::post('/store', 'Order\ProductArrivedNotify2Controller@store')->name('productArrivedNotify2.store')->middleware('checkPermission:Lập phiếu báo hàng về mua hàng nhập khẩu');
            Route::get('/{id}/print', 'Order\ProductArrivedNotify2Controller@print')->name('productArrivedNotify2.print');
            Route::get('/{id}/export', 'Order\ProductArrivedNotify2Controller@export')->name('productArrivedNotify2.export');
        });

        Route::group(['prefix' => 'invoice2'], function() {
            Route::get('/', 'Order\Invoice2Controller@index')->name('invoice2.index');
            Route::get('/searchData', 'Order\Invoice2Controller@searchData')->name('invoice2.searchData');
            Route::get('/create', 'Order\Invoice2Controller@create')->name('invoice2.create');
            Route::get('/{id}/edit', 'Order\Invoice2Controller@edit')->name('invoice2.edit');
            Route::get('/{id}/delete', 'Order\Invoice2Controller@delete')->name('invoice2.delete');
            Route::get('/{id}/show', 'Order\Invoice2Controller@show')->name('invoice2.show');
            Route::get('/{id}/getDataForArrivedNotify2', 'Order\Invoice2Controller@getDataForArrivedNotify2')->name('invoice2.getDataForArrivedNotify2');
            Route::get('/{id}/getDataForArrivedNotify3', 'Order\Invoice2Controller@getDataForArrivedNotify3')->name('invoice2.getDataForArrivedNotify3');
            Route::get('/{id}/getDataForImport', 'Order\Invoice2Controller@getDataForImport')->name('invoice2.getDataForImport');
            Route::get('/{id}/getForCustomDeclaration', 'Order\Invoice2Controller@getForCustomDeclaration')->name('invoice2.getForCustomDeclaration');
            Route::post('/{id}/update', 'Order\Invoice2Controller@update')->name('invoice2.update');
            Route::post('/store', 'Order\Invoice2Controller@store')->name('invoice2.store');
            Route::get('/{id}/print', 'Order\Invoice2Controller@print')->name('invoice2.print');
            Route::get('/{id}/export', 'Order\Invoice2Controller@export')->name('invoice2.export');
            Route::post('/{id}/deleteFile', 'Order\Invoice2Controller@deleteFile')->name('invoice2.deleteFile');
        });

        Route::group(['prefix' => 'custom_declarations'], function() {
            Route::get('/', 'Warehouse\CustomDeclarationController@index')->name('customDeclaration.index');
            Route::get('/searchData', 'Warehouse\CustomDeclarationController@searchData')->name('customDeclaration.searchData');
            Route::get('/create', 'Warehouse\CustomDeclarationController@create')->name('customDeclaration.create');
            Route::get('/{id}/getDataCopy', 'Warehouse\CustomDeclarationController@getDataCopy')->name('customDeclaration.getDataCopy');
            Route::get('/{id}/edit', 'Warehouse\CustomDeclarationController@edit')->name('customDeclaration.edit');
            Route::get('/{id}/delete', 'Warehouse\CustomDeclarationController@delete')->name('customDeclaration.delete');
            Route::get('/{id}/show', 'Warehouse\CustomDeclarationController@show')->name('customDeclaration.show');
            Route::post('/{id}/update', 'Warehouse\CustomDeclarationController@update')->name('customDeclaration.update');
            Route::post('/store', 'Warehouse\CustomDeclarationController@store')->name('customDeclaration.store');
            Route::get('/{id}/print', 'Warehouse\CustomDeclarationController@print')->name('customDeclaration.print');
            Route::get('/{id}/printTranslation', 'Warehouse\CustomDeclarationController@printTranslation')->name('customDeclaration.printTranslation');
            Route::get('/{id}/exportTranslation', 'Warehouse\CustomDeclarationController@exportTranslation')->name('customDeclaration.exportTranslation');
            Route::get('/printList', 'Warehouse\CustomDeclarationController@printList')->name('customDeclaration.printList');
            Route::get('/exportList', 'Warehouse\CustomDeclarationController@exportList')->name('customDeclaration.exportList');
            Route::post('/{id}/deleteFile', 'Warehouse\CustomDeclarationController@deleteFile')->name('customDeclaration.deleteFile');
            Route::post('/{id}/approve', 'Warehouse\CustomDeclarationController@approve')->name('customDeclaration.approve');
            Route::post('/{id}/reject', 'Warehouse\CustomDeclarationController@reject')->name('customDeclaration.reject');
            Route::post('/{id}/cancel', 'Warehouse\CustomDeclarationController@cancel')->name('customDeclaration.cancel');
            Route::post('/{id}/returnTax', 'Warehouse\CustomDeclarationController@returnTax')->name('customDeclaration.returnTax');
            Route::get('/{number}/showByNumber', 'Warehouse\CustomDeclarationController@showByNumber')->name('customDeclaration.showByNumber');
        });

        Route::group(['prefix' => 'inland_product_arrived_news'], function() {
            Route::get('/', 'Order\InlandProductArrivedNewController@index')->name('inlandProductArrivedNew.index');
            Route::get('/searchData', 'Order\InlandProductArrivedNewController@searchData')->name('inlandProductArrivedNew.searchData');
            Route::get('/create', 'Order\InlandProductArrivedNewController@create')->name('inlandProductArrivedNew.create')->middleware('checkPermission:Lập phiếu báo hàng về mua hàng trong nước');;
            Route::get('/{id}/show', 'Order\InlandProductArrivedNewController@show')->name('inlandProductArrivedNew.show');
            Route::post('/store', 'Order\InlandProductArrivedNewController@store')->name('inlandProductArrivedNew.store')->middleware('checkPermission:Lập phiếu báo hàng về mua hàng trong nước');
            Route::get('/{id}/print', 'Order\InlandProductArrivedNewController@print')->name('inlandProductArrivedNew.print');
            Route::get('/{id}/export', 'Order\InlandProductArrivedNewController@export')->name('inlandProductArrivedNew.export');
            Route::post('/{id}/deleteFile', 'Order\InlandProductArrivedNewController@deleteFile')->name('inlandProductArrivedNew.deleteFile');
            Route::get('/{id}/getDataForImport', 'Order\InlandProductArrivedNewController@getDataForImport')->name('inlandProductArrivedNew.getDataForImport');
        });

        Route::group(['prefix' => 'order_import_requests'], function() {
            Route::get('/', 'Warehouse\OrderImportRequestController@index')->name('orderImportRequest.index');
            Route::get('/searchData', 'Warehouse\OrderImportRequestController@searchData')->name('orderImportRequest.searchData');
            Route::get('/create', 'Warehouse\OrderImportRequestController@create')->name('orderImportRequest.create');
            Route::get('/{id}/show', 'Warehouse\OrderImportRequestController@show')->name('orderImportRequest.show');
            Route::post('/store', 'Warehouse\OrderImportRequestController@store')->name('orderImportRequest.store');
            Route::get('/{id}/edit', 'Warehouse\OrderImportRequestController@edit')->name('orderImportRequest.edit');
            Route::post('/{id}/update', 'Warehouse\OrderImportRequestController@update')->name('orderImportRequest.update');
            Route::post('/{id}/deleteFile', 'Warehouse\OrderImportRequestController@deleteFile')->name('orderImportRequest.deleteFile');
            Route::post('/{id}/approve', 'Warehouse\OrderImportRequestController@approve')->name('orderImportRequest.approve');
            Route::post('/{id}/reject', 'Warehouse\OrderImportRequestController@reject')->name('orderImportRequest.reject');
            Route::get('/{id}/delete', 'Warehouse\OrderImportRequestController@delete')->name('orderImportRequest.delete');

        });

        Route::group(['prefix' => 'inland_order_notification2'], function() {
            Route::get('/', 'Order\InlandOrderNotification2Controller@index')->name('inlandOrderNotification2.index');
            Route::get('/forCreator', 'Order\InlandOrderNotification2Controller@forCreator')->name('inlandOrderNotification2.forCreator')->middleware('checkPermission:Tổng hợp đặt hàng');
            Route::get('/create', 'Order\InlandOrderNotification2Controller@create')->name('inlandOrderNotification2.create')->middleware('checkPermission:Tổng hợp đặt hàng');
            Route::post('/store', 'Order\InlandOrderNotification2Controller@store')->name('inlandOrderNotification2.store')->middleware('checkPermission:Tổng hợp đặt hàng');
            Route::get('/searchData', 'Order\InlandOrderNotification2Controller@searchData')->name('inlandOrderNotification2.searchData');
            Route::get('/{id}/edit', 'Order\InlandOrderNotification2Controller@edit')->name('inlandOrderNotification2.edit');
            Route::get('/{id}/show', 'Order\InlandOrderNotification2Controller@show')->name('inlandOrderNotification2.show');
            Route::post('/{id}/update', 'Order\InlandOrderNotification2Controller@update')->name('inlandOrderNotification2.update');
            Route::get('/{id}/summary', 'Order\InlandOrderNotification2Controller@summary')->name('inlandOrderNotification2.summary');
            Route::post('/{id}/summaryStore', 'Order\InlandOrderNotification2Controller@summaryStore')->name('inlandOrderNotification2.summaryStore');
        });

        Route::group(['prefix' => 'inland_order_notification_new'], function() {
            Route::get('/', 'Order\InlandOrderNotificationNewController@index')->name('inlandOrderNotificationNew.index');
            Route::get('/forCreator', 'Order\InlandOrderNotificationNewController@forCreator')->name('inlandOrderNotificationNew.forCreator')->middleware('checkPermission:Tổng hợp đặt hàng trong nước');
            Route::get('/create', 'Order\InlandOrderNotificationNewController@create')->name('inlandOrderNotificationNew.create')->middleware('checkPermission:Tổng hợp đặt hàng trong nước');
            Route::post('/store', 'Order\InlandOrderNotificationNewController@store')->name('inlandOrderNotificationNew.store')->middleware('checkPermission:Tổng hợp đặt hàng trong nước');
            Route::get('/searchData', 'Order\InlandOrderNotificationNewController@searchData')->name('inlandOrderNotificationNew.searchData');
            Route::get('/{id}/edit', 'Order\InlandOrderNotificationNewController@edit')->name('inlandOrderNotificationNew.edit');
            Route::get('/{id}/delete', 'Order\InlandOrderNotificationNewController@delete')->name('inlandOrderNotificationNew.delete');
            Route::get('/{id}/show', 'Order\InlandOrderNotificationNewController@show')->name('inlandOrderNotificationNew.show');
            Route::post('/{id}/update', 'Order\InlandOrderNotificationNewController@update')->name('inlandOrderNotificationNew.update');
            Route::get('/{id}/summary', 'Order\InlandOrderNotificationNewController@summary')->name('inlandOrderNotificationNew.summary');
            Route::post('/{id}/summaryStore', 'Order\InlandOrderNotificationNewController@summaryStore')->name('inlandOrderNotificationNew.summaryStore');
            Route::get('/{id}/getDataForSummary', 'Order\InlandOrderNotificationNewController@getDataForSummary')->name('inlandOrderNotificationNew.getDataForSummary');
        });

        Route::group(['prefix' => 'inland_order_request2'], function() {
            Route::get('/', 'Order\InlandOrderRequest2Controller@index')->name('inlandOrderRequest2.index');
            Route::get('/forDepartmentApprover', 'Order\InlandOrderRequest2Controller@forDepartmentApprover')->name('inlandOrderRequest2.forDepartmentApprover')->middleware('checkPermission:Duyệt yêu cầu đặt hàng');
            Route::get('/forApprover', 'Order\InlandOrderRequest2Controller@forApprover')->name('inlandOrderRequest2.forApprover')->middleware('checkPermission:Tổng hợp đặt hàng');
            Route::get('/create', 'Order\InlandOrderRequest2Controller@create')->name('inlandOrderRequest2.create');
            Route::get('/{id}/edit', 'Order\InlandOrderRequest2Controller@edit')->name('inlandOrderRequest2.edit');
            Route::get('/{id}/delete', 'Order\InlandOrderRequest2Controller@delete')->name('inlandOrderRequest2.delete');
            Route::get('/{id}/show', 'Order\InlandOrderRequest2Controller@show')->name('inlandOrderRequest2.show');
            Route::put('/{id}', 'Order\InlandOrderRequest2Controller@update')->name('inlandOrderRequest2.update');
            Route::post('/store', 'Order\InlandOrderRequest2Controller@store')->name('inlandOrderRequest2.store');
            Route::post('/{id}/approve', 'Order\InlandOrderRequest2Controller@approve')->name('inlandOrderRequest2.approve');
            Route::post('/{id}/departmentApprove', 'Order\InlandOrderRequest2Controller@departmentApprove')->name('inlandOrderRequest2.departmentApprove');
            Route::get('/searchData', 'Order\InlandOrderRequest2Controller@searchData')->name('inlandOrderRequest2.searchData');
            Route::post('/{id}/updateApproverComment', 'Order\InlandOrderRequest2Controller@updateApproverComment')->name('inlandOrderRequest2.updateApproverComment');
            Route::get('/{id}/print', 'Order\InlandOrderRequest2Controller@print')->name('inlandOrderRequest2.print');
            Route::put('/{detail_id}/cancelDetail', 'Order\InlandOrderRequest2Controller@cancelDetail')->name('inlandOrderRequest2.cancelDetail');
            Route::put('/{detail}/cancel', 'Order\InlandOrderRequest2Controller@cancel')->name('inlandOrderRequest2.cancel');
        });


        Route::group(['prefix' => 'inland_order_request_new'], function() {
            Route::get('/', 'Order\InlandOrderRequestNewController@index')->name('inlandOrderRequestNew.index');
            Route::get('/forDepartmentApprover', 'Order\InlandOrderRequestNewController@forDepartmentApprover')->name('inlandOrderRequestNew.forDepartmentApprover');
            Route::get('/forApprover', 'Order\InlandOrderRequestNewController@forApprover')->name('inlandOrderRequestNew.forApprover')->middleware('checkPermission:Tổng hợp đặt hàng trong nước');
            Route::get('/create', 'Order\InlandOrderRequestNewController@create')->name('inlandOrderRequestNew.create');
            Route::get('/{id}/edit', 'Order\InlandOrderRequestNewController@edit')->name('inlandOrderRequestNew.edit');
            Route::get('/{id}/delete', 'Order\InlandOrderRequestNewController@delete')->name('inlandOrderRequestNew.delete');
            Route::get('/{id}/show', 'Order\InlandOrderRequestNewController@show')->name('inlandOrderRequestNew.show');
            Route::put('/{id}', 'Order\InlandOrderRequestNewController@update')->name('inlandOrderRequestNew.update');
            Route::post('/store', 'Order\InlandOrderRequestNewController@store')->name('inlandOrderRequestNew.store');
            Route::post('/{id}/approve', 'Order\InlandOrderRequestNewController@approve')->name('inlandOrderRequestNew.approve');
            Route::post('/{id}/departmentApprove', 'Order\InlandOrderRequestNewController@departmentApprove')->name('inlandOrderRequestNew.departmentApprove');
            Route::get('/searchData', 'Order\InlandOrderRequestNewController@searchData')->name('inlandOrderRequestNew.searchData');
            Route::post('/{id}/updateApproverComment', 'Order\InlandOrderRequestNewController@updateApproverComment')->name('inlandOrderRequestNew.updateApproverComment');
            Route::get('/{id}/print', 'Order\InlandOrderRequestNewController@print')->name('inlandOrderRequestNew.print');
            Route::put('/{detail_id}/cancelDetail', 'Order\InlandOrderRequestNewController@cancelDetail')->name('inlandOrderRequestNew.cancelDetail');
            Route::put('/{detail}/cancel', 'Order\InlandOrderRequestNewController@cancel')->name('inlandOrderRequestNew.cancel');
        });

        Route::group(['prefix' => 'inland_order_summary2'], function() {
            Route::get('/', 'Order\InlandOrderSummary2Controller@index')->name('inlandOrderSummary2.index')->middleware('checkPermission:Tổng hợp đặt hàng');
            Route::get('/forFirstApprover', 'Order\InlandOrderSummary2Controller@forFirstApprover')->name('inlandOrderSummary2.forFirstApprover')->middleware('checkPermission:Duyệt đơn hàng theo hãng');
            Route::get('/forApprover', 'Order\InlandOrderSummary2Controller@forApprover')->name('inlandOrderSummary2.forApprover')->middleware('checkPermission:Mua hàng');
            Route::get('/ofDepartment', 'Order\InlandOrderSummary2Controller@ofDepartment')->name('inlandOrderSummary2.ofDepartment')->middleware('checkPermission:Xem đơn hàng theo hãng của phòng');
            Route::get('/{id}/show', 'Order\InlandOrderSummary2Controller@show')->name('inlandOrderSummary2.show');
            Route::get('/{id}/edit', 'Order\InlandOrderSummary2Controller@edit')->name('inlandOrderSummary2.edit');
            Route::post('/{id}/update', 'Order\InlandOrderSummary2Controller@update')->name('inlandOrderSummary2.update');
            Route::get('/{id}/exportQuotation', 'Order\InlandOrderSummary2Controller@exportQuotation')->name('inlandOrderSummary2.exportQuotation');
            Route::get('/{id}/printQuotation', 'Order\InlandOrderSummary2Controller@printQuotation')->name('inlandOrderSummary2.printQuotation');
            Route::get('/searchData', 'Order\InlandOrderSummary2Controller@searchData')->name('inlandOrderSummary2.searchData');
            Route::get('/{id}/validateLanguage', 'Order\InlandOrderSummary2Controller@validateLanguage')->name('inlandOrderSummary2.validateLanguage');
            Route::post('/{id}/firstApprove', 'Order\InlandOrderSummary2Controller@firstApprove')->name('inlandOrderSummary2.firstApprove');
            Route::post('/{id}/reject', 'Order\InlandOrderSummary2Controller@reject')->name('inlandOrderSummary2.reject');
            Route::get('/{id}/getDataForContract', 'Order\InlandOrderSummary2Controller@getDataForContract')->name('inlandOrderSummary2.getDataForContract');
            Route::post('/{id}/useRuleInlandBuyContract', 'Order\InlandOrderSummary2Controller@useRuleInlandBuyContract')->name('inlandOrderSummary2.useRuleInlandBuyContract');
            Route::get('/{id}/getDataForArrive', 'Order\InlandOrderSummary2Controller@getDataForArrive')->name('inlandOrderSummary2.getDataForArrive');
        });

        Route::group(['prefix' => 'inland_order_summary_new'], function() {
            Route::get('/', 'Order\InlandOrderSummaryNewController@index')->name('inlandOrderSummaryNew.index');
            Route::get('/{id}/show', 'Order\InlandOrderSummaryNewController@show')->name('inlandOrderSummaryNew.show');
            Route::get('/{id}/edit', 'Order\InlandOrderSummaryNewController@edit')->name('inlandOrderSummaryNew.edit');
            Route::post('/{id}/update', 'Order\InlandOrderSummaryNewController@update')->name('inlandOrderSummaryNew.update');
            Route::get('/{id}/exportQuotation', 'Order\InlandOrderSummaryNewController@exportQuotation')->name('inlandOrderSummaryNew.exportQuotation');
            Route::get('/{id}/printQuotation', 'Order\InlandOrderSummaryNewController@printQuotation')->name('inlandOrderSummaryNew.printQuotation');
            Route::get('/searchData', 'Order\InlandOrderSummaryNewController@searchData')->name('inlandOrderSummaryNew.searchData');
            Route::get('/{id}/validateLanguage', 'Order\InlandOrderSummaryNewController@validateLanguage')->name('inlandOrderSummaryNew.validateLanguage');
            Route::post('/{id}/firstApprove', 'Order\InlandOrderSummaryNewController@firstApprove')->name('inlandOrderSummaryNew.firstApprove');
            Route::post('/{id}/approve', 'Order\InlandOrderSummaryNewController@approve')->name('inlandOrderSummaryNew.approve');
            Route::post('/{id}/cancelApprove', 'Order\InlandOrderSummaryNewController@cancelApprove')->name('inlandOrderSummaryNew.cancelApprove');
            Route::post('/{id}/reject', 'Order\InlandOrderSummaryNewController@reject')->name('inlandOrderSummaryNew.reject');
            // Route::post('/cancelDetail', 'Order\InlandOrderSummaryNewController@cancelDetail')->name('inlandOrderSummaryNew.cancelDetail')->middleware('checkPermission:Tổng hợp đặt hàng');
            Route::get('/{id}/getData', 'Order\InlandOrderSummaryNewController@getData')->name('inlandOrderSummaryNew.getData');
            // Route::put('/{detail_id}/cancelDetailBeforeCreateContract', 'Order\InlandOrderSummaryNewController@cancelDetailBeforeCreateContract')->name('inlandOrderSummaryNew.cancelDetailBeforeCreateContract');
            Route::put('/{detail}/cancel', 'Order\InlandOrderSummaryNewController@cancel')->name('inlandOrderSummaryNew.cancel');
            Route::get('/{id}/getDataSummary2ForPI', 'Order\InlandOrderSummaryNewController@getDataSummary2ForPI')->name('inlandOrderSummaryNew.getDataSummary2ForPI');

            Route::get('/{id}/delete', 'Order\InlandOrderSummaryNewController@delete')->name('inlandOrderSummaryNew.delete');
        });

        Route::group(['prefix' => 'inland_buy_contract2'], function() {
            Route::get('/create', 'Order\InlandBuyContract2Controller@create')->name('inlandBuyContract2.create')->middleware('checkPermission:Mua hàng');
            Route::get('/', 'Order\InlandBuyContract2Controller@index')->name('inlandBuyContract2.index')->middleware('checkPermission:Mua hàng');
            Route::get('/forApprover', 'Order\InlandBuyContract2Controller@forApprover')->name('inlandBuyContract2.forApprover')->middleware('checkPermission:Duyệt hợp đồng đặt hàng');
            Route::get('/searchData', 'Order\InlandBuyContract2Controller@searchData')->name('inlandBuyContract2.searchData');
            Route::get('/showPreviousPrice', 'Order\InlandBuyContract2Controller@showPreviousPrice')->name('inlandBuyContract2.showPreviousPrice');
            Route::get('/{id}/edit', 'Order\InlandBuyContract2Controller@edit')->name('inlandBuyContract2.edit');
            Route::get('/{id}/show', 'Order\InlandBuyContract2Controller@show')->name('inlandBuyContract2.show');
            Route::post('/{id}/update', 'Order\InlandBuyContract2Controller@update')->name('inlandBuyContract2.update');
            Route::post('/store', 'Order\InlandBuyContract2Controller@store')->name('inlandBuyContract2.store')->middleware('checkPermission:Mua hàng');
            Route::post('/{id}/approve', 'Order\InlandBuyContract2Controller@approve')->name('inlandBuyContract2.approve');
            Route::get('/{id}/print', 'Order\InlandBuyContract2Controller@print')->name('inlandBuyContract2.print');
            Route::get('/{id}/printExtraContent', 'Order\InlandBuyContract2Controller@printExtraContent')->name('inlandBuyContract2.printExtraContent');
            Route::get('/{id}/getData', 'Order\InlandBuyContract2Controller@getData')->name('inlandBuyContract2.getData');
            Route::post('/{id}/deleteFile', 'Order\InlandBuyContract2Controller@deleteFile')->name('inlandBuyContract2.deleteFile');
            Route::get('/{id}/getDataForBillPaymentRequest', 'Order\InlandBuyContract2Controller@getDataForBillPaymentRequest')->name('inlandBuyContract2.getDataForBillPaymentRequest');
        });

        Route::group(['prefix' => 'rule_inland_buy_contracts'], function() {
            Route::get('/create', 'Order\RuleInlandBuyContractController@create')->name('ruleInlandBuyContract.create')->middleware('checkPermission:Lập hợp đồng mua hàng trong nước');
            Route::get('/', 'Order\RuleInlandBuyContractController@index')->name('ruleInlandBuyContract.index');
            Route::get('/forApprover', 'Order\RuleInlandBuyContractController@forApprover')->name('ruleInlandBuyContract.forApprover')->middleware('checkPermission:Duyệt hợp đồng mua hàng trong nước');
            Route::get('/searchData', 'Order\RuleInlandBuyContractController@searchData')->name('ruleInlandBuyContract.searchData');
            Route::get('/showPreviousPrice', 'Order\RuleInlandBuyContractController@showPreviousPrice')->name('ruleInlandBuyContract.showPreviousPrice');
            Route::get('/{id}/edit', 'Order\RuleInlandBuyContractController@edit')->name('ruleInlandBuyContract.edit');
            Route::get('/{id}/show', 'Order\RuleInlandBuyContractController@show')->name('ruleInlandBuyContract.show');
            Route::post('/{id}/update', 'Order\RuleInlandBuyContractController@update')->name('ruleInlandBuyContract.update');
            Route::post('/store', 'Order\RuleInlandBuyContractController@store')->name('ruleInlandBuyContract.store')->middleware('checkPermission:Lập hợp đồng mua hàng trong nước');
            Route::post('/{id}/approve', 'Order\RuleInlandBuyContractController@approve')->name('ruleInlandBuyContract.approve')->middleware('checkPermission:Duyệt hợp đồng mua hàng trong nước');
            Route::get('/{id}/print', 'Order\RuleInlandBuyContractController@print')->name('ruleInlandBuyContract.print');
            Route::post('/{id}/deleteFile', 'Order\RuleInlandBuyContractController@deleteFile')->name('ruleInlandBuyContract.deleteFile');
            Route::get('/checkSupplier', 'Order\RuleInlandBuyContractController@checkSupplier')->name('ruleInlandBuyContract.checkSupplier');
            Route::get('/annex', 'Order\RuleInlandBuyContractController@annex')->name('ruleInlandBuyContract.annex');
            Route::post('/annexStore', 'Order\RuleInlandBuyContractController@annexStore')->name('ruleInlandBuyContract.annexStore');
            Route::get('/{id}/annexEdit', 'Order\RuleInlandBuyContractController@annexEdit')->name('ruleInlandBuyContract.annexEdit');
            Route::post('/{id}/annexUpdate', 'Order\RuleInlandBuyContractController@annexUpdate')->name('ruleInlandBuyContract.annexUpdate');
            Route::get('/{id}/getDataForAnnex', 'Order\RuleInlandBuyContractController@getDataForAnnex')->name('ruleInlandBuyContract.getDataForAnnex');
			Route::get('/{id}/getDataForEdit', 'Order\RuleInlandBuyContractController@getDataForEdit')->name('ruleInlandBuyContract.getDataForEdit');
			Route::get('/{id}/getForPurchaseInvoice', 'Order\RuleInlandBuyContractController@getForPurchaseInvoice')->name('ruleInlandBuyContract.getForPurchaseInvoice');
        });

        Route::group(['prefix' => 'inland_product_arrived_notifies'], function() {
            Route::get('/', 'Order\InlandProductArrivedNotifyController@index')->name('inlandProductArrivedNotify.index');
            Route::get('/forWarehouse', 'Order\InlandProductArrivedNotifyController@forWarehouse')->name('inlandProductArrivedNotify.forWarehouse');
            Route::get('/searchData', 'Order\InlandProductArrivedNotifyController@searchData')->name('inlandProductArrivedNotify.searchData');
            Route::get('/create', 'Order\InlandProductArrivedNotifyController@create')->name('inlandProductArrivedNotify.create');
            Route::get('/{id}/getDataForImport', 'Order\InlandProductArrivedNotifyController@getDataForImport')->name('inlandProductArrivedNotify.getDataForImport');
            Route::get('/{id}/show', 'Order\InlandProductArrivedNotifyController@show')->name('inlandProductArrivedNotify.show');
            Route::post('/store', 'Order\InlandProductArrivedNotifyController@store')->name('inlandProductArrivedNotify.store');
        });

        Route::group(['prefix' => 'rule_inland_product_arrived_notifies'], function() {
            Route::get('/', 'Order\RuleInlandProductArrivedNotifyController@index')->name('ruleInlandProductArrivedNotify.index');
            Route::get('/forWarehouse', 'Order\RuleInlandProductArrivedNotifyController@forWarehouse')->name('ruleInlandProductArrivedNotify.forWarehouse');
            Route::get('/searchData', 'Order\RuleInlandProductArrivedNotifyController@searchData')->name('ruleInlandProductArrivedNotify.searchData');
            Route::get('/create', 'Order\RuleInlandProductArrivedNotifyController@create')->name('ruleInlandProductArrivedNotify.create');
            Route::get('/{id}/getDataForImport', 'Order\RuleInlandProductArrivedNotifyController@getDataForImport')->name('ruleInlandProductArrivedNotify.getDataForImport');
            Route::get('/{id}/show', 'Order\RuleInlandProductArrivedNotifyController@show')->name('ruleInlandProductArrivedNotify.show');
            Route::post('/store', 'Order\RuleInlandProductArrivedNotifyController@store')->name('ruleInlandProductArrivedNotify.store');
        });

        Route::group(['prefix' => 'buy-service-request'], function() {
            Route::get('/', 'Order\BuyServiceRequestController@index')->name('buyServiceRequest.index');
            Route::get('/searchData', 'Order\BuyServiceRequestController@searchData')->name('buyServiceRequest.searchData');
            Route::get('/{id}/show', 'Order\BuyServiceRequestController@show')->name('buyServiceRequest.show');
            Route::get('/create', 'Order\BuyServiceRequestController@create')->name('buyServiceRequest.create');
            Route::get('/{id}/getDataForContract', 'Order\BuyServiceRequestController@getDataForContract')->name('buyServiceRequest.getDataForContract');
            Route::post('/', 'Order\BuyServiceRequestController@store')->name('buyServiceRequest.store');
            Route::get('/{id}/edit', 'Order\BuyServiceRequestController@edit')->name('buyServiceRequest.edit');
            Route::post('/{id}', 'Order\BuyServiceRequestController@update')->name('buyServiceRequest.update');
            Route::post('/{id}/reject', 'Order\BuyServiceRequestController@reject')->name('buyServiceRequest.reject');
            Route::post('/{id}/departmentApprove', 'Order\BuyServiceRequestController@departmentApprove')->name('buyServiceRequest.departmentApprove');
            Route::post('/{id}/ksApprove', 'Order\BuyServiceRequestController@ksApprove')->name('buyServiceRequest.ksApprove');
            Route::post('/{id}/sendKsApproveAgain', 'Order\BuyServiceRequestController@sendKsApproveAgain')->name('buyServiceRequest.sendKsApproveAgain');
            Route::post('/{id}/cancel', 'Order\BuyServiceRequestController@cancel')->name('buyServiceRequest.cancel');
            Route::get('/{id}/delete', 'Order\BuyServiceRequestController@delete')->name('buyServiceRequest.delete');
            Route::post('/{id}/deleteFile', 'Order\BuyServiceRequestController@deleteFile')->name('buyServiceRequest.deleteFile');
            Route::get('/{id}/print', 'Order\BuyServiceRequestController@print')->name('buyServiceRequest.print');
            Route::get('/{id}/export', 'Order\BuyServiceRequestController@export')->name('buyServiceRequest.export');
            Route::get('/printList', 'Order\BuyServiceRequestController@printList')->name('buyServiceRequest.printList');
            Route::get('/exportList', 'Order\BuyServiceRequestController@exportList')->name('buyServiceRequest.exportList');
        });

        Route::group(['prefix' => 'buy-service-contract'], function() {
            Route::get('/', 'Order\BuyServiceContractController@index')->name('buyServiceContract.index');
            Route::get('/searchData', 'Order\BuyServiceContractController@searchData')->name('buyServiceContract.searchData');
            Route::get('/{id}/show', 'Order\BuyServiceContractController@show')->name('buyServiceContract.show');
            Route::get('/create', 'Order\BuyServiceContractController@create')->name('buyServiceContract.create');
            Route::get('/{id}/getDataForAccountingRequest', 'Order\BuyServiceContractController@getDataForAccountingRequest')->name('buyServiceContract.getDataForAccountingRequest');
            Route::post('/', 'Order\BuyServiceContractController@store')->name('buyServiceContract.store');
            Route::get('/{id}/edit', 'Order\BuyServiceContractController@edit')->name('buyServiceContract.edit');
            Route::post('/{id}', 'Order\BuyServiceContractController@update')->name('buyServiceContract.update');
            Route::post('/{id}/approve', 'Order\BuyServiceContractController@approve')->name('buyServiceContract.approve');
            Route::get('/{id}/delete', 'Order\BuyServiceContractController@delete')->name('buyServiceContract.delete');
            Route::get('/{id}/getDataForBillPaymentRequest', 'Order\BuyServiceContractController@getDataForBillPaymentRequest')->name('buyServiceContract.getDataForBillPaymentRequest');
        });

        Route::group(['prefix' => 'buy-service-accounting-request'], function() {
            Route::get('/', 'Order\BuyServiceAccountingRequestController@index')->name('buyServiceAccountingRequest.index');
            Route::get('/searchData', 'Order\BuyServiceAccountingRequestController@searchData')->name('buyServiceAccountingRequest.searchData');
            Route::get('/{id}/show', 'Order\BuyServiceAccountingRequestController@show')->name('buyServiceAccountingRequest.show');
            Route::get('/create', 'Order\BuyServiceAccountingRequestController@create')->name('buyServiceAccountingRequest.create');
            Route::get('/{id}/getDataForAccounting', 'Order\BuyServiceAccountingRequestController@getDataForAccounting')->name('buyServiceAccountingRequest.getDataForAccounting');
            Route::post('/', 'Order\BuyServiceAccountingRequestController@store')->name('buyServiceAccountingRequest.store');
            Route::get('/{id}/edit', 'Order\BuyServiceAccountingRequestController@edit')->name('buyServiceAccountingRequest.edit');
            Route::post('/{id}', 'Order\BuyServiceAccountingRequestController@update')->name('buyServiceAccountingRequest.update');
            Route::post('/{id}/reject', 'Order\BuyServiceAccountingRequestController@reject')->name('buyServiceAccountingRequest.reject');
            Route::get('/{id}/print', 'Order\BuyServiceAccountingRequestController@print')->name('buyServiceAccountingRequest.print');
            Route::get('/printList', 'Order\BuyServiceAccountingRequestController@printList')->name('buyServiceAccountingRequest.printList');
            Route::get('/exportList', 'Order\BuyServiceAccountingRequestController@exportList')->name('buyServiceAccountingRequest.exportList');
            Route::get('/{id}/delete', 'Order\BuyServiceAccountingRequestController@delete')->name('buyServiceAccountingRequest.delete');
        });

        Route::group(['prefix' => 'buy-service-accounting'], function() {
            Route::get('/', 'Order\BuyServiceAccountingController@index')->name('buyServiceAccounting.index');
            Route::get('/searchData', 'Order\BuyServiceAccountingController@searchData')->name('buyServiceAccounting.searchData');
            Route::get('/{id}/show', 'Order\BuyServiceAccountingController@show')->name('buyServiceAccounting.show');
            Route::get('/create', 'Order\BuyServiceAccountingController@create')->name('buyServiceAccounting.create');
            Route::post('/', 'Order\BuyServiceAccountingController@store')->name('buyServiceAccounting.store');
            Route::get('/{id}/edit', 'Order\BuyServiceAccountingController@edit')->name('buyServiceAccounting.edit');
            Route::post('/{id}', 'Order\BuyServiceAccountingController@update')->name('buyServiceAccounting.update');
            Route::get('/{id}/delete', 'Order\BuyServiceAccountingController@delete')->name('buyServiceAccounting.delete');
            Route::get('/{id}/print', 'Order\BuyServiceAccountingController@print')->name('buyServiceAccounting.print');
            Route::get('/printList', 'Order\BuyServiceAccountingController@printList')->name('buyServiceAccounting.printList');
            Route::get('/exportList', 'Order\BuyServiceAccountingController@exportList')->name('buyServiceAccounting.exportList');
        });

    });

    Route::group(['prefix' => 'reports'], function() {
        Route::get('/contractDelivery', 'ReportController@contractDelivery')->name('report.contractDelivery');
        Route::get('/{id}/printContractDelivery', 'ReportController@printContractDelivery')->name('report.printContractDelivery');
        Route::get('/printSupplierDelivery', 'ReportController@printSupplierDelivery')->name('report.printSupplierDelivery');
        Route::get('/printEmployeeDelivery', 'ReportController@printEmployeeDelivery')->name('report.printEmployeeDelivery');
        Route::get('/employeeDelivery', 'ReportController@employeeDelivery')->name('report.employeeDelivery');
        Route::get('/employeeDeliverySearchData', 'ReportController@employeeDeliverySearchData')->name('report.employeeDeliverySearchData');
        Route::get('/supplierDelivery', 'ReportController@supplierDelivery')->name('report.supplierDelivery');
        Route::get('/supplierDeliverySearchData', 'ReportController@supplierDeliverySearchData')->name('report.supplierDeliverySearchData');

        Route::get('/transportByDriver', 'ReportController@transportByDriver')->name('report.transportByDriver');
        Route::get('/transportByDriverSearchData', 'ReportController@transportByDriverSearchData')->name('report.transportByDriverSearchData');
        Route::get('/transportByDriverExport', 'ReportController@transportByDriverExport')->name('report.transportByDriverExport');

        Route::get('/detailTransportByDriver', 'ReportController@detailTransportByDriver')->name('report.detailTransportByDriver');
        Route::get('/detailTransportByDriverSearchData', 'ReportController@detailTransportByDriverSearchData')->name('report.detailTransportByDriverSearchData');
        Route::get('/detailTransportByDriverExport', 'ReportController@detailTransportByDriverExport')->name('report.detailTransportByDriverExport');

        Route::get('/detailEffectiveByDriver', 'ReportController@detailEffectiveByDriver')->name('report.detailEffectiveByDriver');
        Route::get('/detailEffectiveByDriverSearchData', 'ReportController@detailEffectiveByDriverSearchData')->name('report.detailEffectiveByDriverSearchData');
        Route::get('/detailEffectiveByDriverExport', 'ReportController@detailEffectiveByDriverExport')->name('report.detailEffectiveByDriverExport');

        // Báo cao chi tiết chuyến xe
        Route::get('/detailTripReport', 'ReportController@detailTripReport')->name('report.detailTripReport');
        Route::get('/detailTripReportSearchData', 'ReportController@detailTripReportSearchData')->name('report.detailTripReportSearchData');
        Route::get('/detailTripReportExport', 'ReportController@detailTripReportExport')->name('report.detailTripReportExport');


        Route::get('/detailEffectiveTransportByDriver', 'ReportController@detailEffectiveTransportByDriver')->name('report.detailEffectiveTransportByDriver');
        Route::get('/detailEffectiveTransportByDriverSearchData', 'ReportController@detailEffectiveTransportByDriverSearchData')->name('report.detailEffectiveTransportByDriverSearchData');
        Route::get('/detailEffectiveTransportByDriverExport', 'ReportController@detailEffectiveTransportByDriverExport')->name('report.detailEffectiveTransportByDriverExport');

        Route::get('/transportByStaff', 'ReportController@transportByStaff')->name('report.transportByStaff');
        Route::get('/transportByStaffSearchData', 'ReportController@transportByStaffSearchData')->name('report.transportByStaffSearchData');
        Route::get('/transportByStaffExport', 'ReportController@transportByStaffExport')->name('report.transportByStaffExport');

		Route::get('/quotationSuccessRate', 'ReportController@quotationSuccessRate')->name('report.quotationSuccessRate');
        Route::get('/quotationSuccessRateSearchData', 'ReportController@quotationSuccessRateSearchData')->name('report.quotationSuccessRateSearchData');
        Route::get('/quotationSuccessRateSearchData', 'ReportController@quotationSuccessRateSearchData')->name('report.quotationSuccessRateSearchData');

        Route::get('/quotationSuccessRate/export', 'ReportController@quotationSuccessRateExport')->name('report.quotationSuccessRateExport');

        Route::get('/quotationCount', 'ReportController@quotationCount')->name('report.quotationCount');
        Route::get('/quotationCountSearchData', 'ReportController@quotationCountSearchData')->name('report.quotationCountSearchData');

		Route::get('/customerCareFrequency', 'ReportController@customerCareFrequency')->name('report.customerCareFrequency');
        Route::get('/customerCareFrequencySearchData', 'ReportController@customerCareFrequencySearchData')->name('report.customerCareFrequencySearchData');

		Route::get('/marketAnalysisLocation', 'ReportController@marketAnalysisLocation')->name('report.marketAnalysisLocation');
        Route::get('/marketAnalysisLocationSearchData', 'ReportController@marketAnalysisLocationSearchData')->name('report.marketAnalysisLocationSearchData');
		Route::get('/marketAnalysisLocationDetail', 'ReportController@marketAnalysisLocationDetail')->name('report.marketAnalysisLocationDetail');

		Route::get('/marketAnalysisProductGroup', 'ReportController@marketAnalysisProductGroup')->name('report.marketAnalysisProductGroup');
        Route::get('/marketAnalysisProductGroupSearchData', 'ReportController@marketAnalysisProductGroupSearchData')->name('report.marketAnalysisProductGroupSearchData');
		Route::get('/marketAnalysisProductGroupDetail', 'ReportController@marketAnalysisProductGroupDetail')->name('report.marketAnalysisProductGroupDetail');

        Route::get('/contract_accounting', 'ReportController@contractAccounting')->name('report.contract_accounting');
        Route::get('/contract_accounting/searchData', 'ReportController@contractAccountingSearchData')->name('report.contract_accounting.searchData');
        Route::get('/contract_accounting/export', 'ReportController@contractAccountingExport')->name('report.contract_accounting.export');

        Route::get('/summary_sale', 'ReportController@summarySale')->name('report.summary_sale');
        Route::get('/summary_sale/searchData', 'ReportController@summarySaleSearchData')->name('report.summary_sale.searchData');
        Route::get('/summary_sale/getReportSaleDetail', 'ReportController@getReportSaleDetail')->name('report.summary_sale.getReportSaleDetail');
        Route::get('/summary_sale/print', 'ReportController@summarySalePrint')->name('report.summarySalePrint');
        Route::get('/summary_sale/export', 'ReportController@summarySaleExport')->name('report.summarySaleExport');

        Route::get('/quotation_count/export', 'ReportController@exportQuotationCount')->name('export.quotation_count');
        Route::get('/quotation_count/print', 'ReportController@printQuotationCount')->name('print.quotation_count');

        Route::get('/revenue-contract', 'ReportController@revenueContract')->name('report.revenue_contract');
        Route::get('/revenue-contract/searchData', 'ReportController@revenueContractSearchData')->name('report.revenue_contract.searchData');

        Route::get('/bonus-business-contract', 'ReportController@bonusBusinessContract')->name('report.bonus_business_contract');
        Route::get('/bonus-business-contract/searchData', 'ReportController@bonusBusinessContractSearchData')->name('report.bonus_business_contract.searchData');

        Route::get('/getDetailByEmployee', 'ReportController@getDetailByEmployee')->name('report.getDetailByEmployee');

        Route::get('/bonus-business-department', 'ReportController@bonusBusinessDepartment')->name('report.bonus_business_department');
        Route::get('/bonus-business-department/searchData', 'ReportController@bonusBusinessDepartmentSearchData')->name('report.bonus_business_department.searchData');

        Route::get('/bonus-business-employee', 'ReportController@bonusBusinessEmployee')->name('report.bonusBusinessEmployee');
        Route::get('/bonus-business-employee/searchData', 'ReportController@bonusBusinessEmployeeSearchData')->name('report.bonusBusinessEmployeeSearchData');
        Route::get('/bonus-business-employee/print', 'ReportController@bonusBusinessEmployeePrint')->name('report.bonusBusinessEmployeePrint');
        Route::get('/bonus-business-employee/export', 'ReportController@bonusBusinessEmployeeExport')->name('report.bonusBusinessEmployeeExport');

        Route::get('/bonus-contract-report', 'ReportController@bonusContractReport')->name('report.bonusContractReport');
        Route::get('/bonus-contract-report/searchData', 'ReportController@bonusContractReportSearchData')->name('report.bonusContractReportSearchData');
        Route::get('/bonus-contract-report/print', 'ReportController@bonusContractReportPrint')->name('report.bonusContractReportPrint');
        Route::get('/bonus-contract-report/export', 'ReportController@bonusContractReportExport')->name('report.bonusContractReportExport');

        Route::get('/commission-month', 'ReportController@commissionMonth')->name('report.commissionMonth');
        Route::get('/commission-month/searchData', 'ReportController@commissionMonthSearchData')->name('report.commissionMonthSearchData');
        Route::get('/commission-month/searchDetailData', 'ReportController@commissionMonthSearchDetailData')->name('report.commissionMonthSearchDetailData');
        Route::get('/commission-month/print', 'ReportController@commissionMonthPrint')->name('report.commissionMonthPrint');
        Route::get('/commission-month/export', 'ReportController@commissionMonthExport')->name('report.commissionMonthExport');

        Route::get('/sale-product', 'ReportController@saleProduct')->name('report.saleProduct');
        Route::get('/sale-product/searchData', 'ReportController@saleProductSearchData')->name('report.saleProductSearchData');
        Route::get('/sale-product/print', 'ReportController@saleProductPrint')->name('report.saleProductPrint');
        Route::get('/sale-product/export', 'ReportController@saleProductExport')->name('report.saleProductExport');

        Route::get('/market-commodity', 'ReportController@marketCommodity')->name('report.marketCommodity');
        Route::get('/market-commodity/searchData', 'ReportController@marketCommoditySearchData')->name('report.marketCommoditySearchData');
        Route::get('/market-commodity/print', 'ReportController@marketCommodityPrint')->name('report.marketCommodityPrint');
        Route::get('/market-commodity/export', 'ReportController@marketCommodityExport')->name('report.marketCommodityExport');

        Route::get('/market-plan-department', 'ReportController@marketPlanDepartment')->name('report.marketPlanDepartment');
        Route::get('/market-plan-department/searchData', 'ReportController@marketPlanDepartmentSearchData')->name('report.marketPlanDepartmentSearchData');
        Route::get('/market-plan-department/print', 'ReportController@marketPlanDepartmentPrint')->name('report.marketPlanDepartmentPrint');
        Route::get('/market-plan-department/export', 'ReportController@marketPlanDepartmentExport')->name('report.marketPlanDepartmentExport');
        Route::get('/{slug}/print-market-plan-detail', 'ReportController@marketPlanDepartmentPrintDetail')->name('report.marketPlanDepartmentPrintDetail');
        Route::get('/{slug}/export-market-plan-detail', 'ReportController@marketPlanDepartmentExportDetail')->name('report.marketPlanDepartmentExportDetail');

        Route::post('/market-plan-department/set-session', 'ReportController@setRequestSession')->name('report.setRequestSession');

        Route::post('/market-plan-department/search-quantity-quotations', 'ReportController@searchQuantityQuotations')->name('report.searchQuantityQuotations');
        Route::post('/market-plan-department/search-quantity-provinces', 'ReportController@searchQuantityProvinces')->name('report.searchQuantityProvinces');
        Route::post('/market-plan-department/search-quantity-customers', 'ReportController@searchQuantityCustomers')->name('report.searchQuantityCustomers');
        Route::post('/market-plan-department/search-quantity-employees', 'ReportController@searchQuantityEmployees')->name('report.searchQuantityEmployees');

        Route::post('/search-quantity-contract-sales', 'ReportController@searchQuantityContractSales')->name('report.searchQuantityContractSales');
        Route::post('/search-quantity-customer-sales', 'ReportController@searchQuantityCustomerSales')->name('report.searchQuantityCustomerSales');
        Route::post('/search-settlement-sales', 'ReportController@searchSettlementSales')->name('report.searchSettlementSales');
        Route::post('/search-province_sales', 'ReportController@searchProvincesSales')->name('report.searchProvincesSales');


        Route::get('/market-area-department', 'ReportController@marketPlanAreaDepartment')->name('report.marketPlanAreaDepartment');
        Route::get('/market-area-department/searchData', 'ReportController@marketPlanAreaDepartmentSearchData')->name('report.marketPlanAreaDepartmentSearchData');
        Route::get('/market-area-department/print', 'ReportController@marketPlanAreaDepartmentPrint')->name('report.marketPlanAreaDepartmentPrint');
        Route::get('/market-area-department/export', 'ReportController@marketPlanAreaDepartmentExport')->name('report.marketPlanAreaDepartmentExport');

        Route::get('/market-area-month', 'ReportController@marketPlanAreaMonth')->name('report.marketPlanAreaMonth');
        Route::get('/market-area-month/searchData', 'ReportController@marketPlanAreaMonthSearchData')->name('report.marketPlanAreaMonthSearchData');
        Route::get('/market-area-month/print', 'ReportController@marketPlanAreaMonthPrint')->name('report.marketPlanAreaMonthPrint');
        Route::get('/market-area-month/export', 'ReportController@marketPlanAreaMonthExport')->name('report.marketPlanAreaMonthExport');

        Route::get('/market-plan-group-customer', 'ReportController@marketPlanGroupCustomers')->name('report.marketPlanGroupCustomers');
        Route::get('/market-plan-group-customer/searchData', 'ReportController@marketPlanGroupCustomersSearchData')->name('report.marketPlanGroupCustomersSearchData');
        Route::get('/market-plan-group-customer/print', 'ReportController@marketPlanGroupCustomersPrint')->name('report.marketPlanGroupCustomersPrint');
        Route::get('/market-plan-group-customer/export', 'ReportController@marketPlanGroupCustomersExport')->name('report.marketPlanGroupCustomersExport');

        Route::get('/market-plan-department-group-customer', 'ReportController@marketPlanDepartmentGroupCustomers')->name('report.marketPlanDepartmentGroupCustomers');
        Route::get('/market-plan-department-group-customer/searchData', 'ReportController@marketPlanDepartmentGroupCustomersSearchData')->name('report.marketPlanDepartmentGroupCustomersSearchData');
        Route::get('/market-plan-department-group-customer/print', 'ReportController@marketPlanDepartmentGroupCustomersPrint')->name('report.marketPlanDepartmentGroupCustomersPrint');
        Route::get('/market-plan-department-group-customer/export', 'ReportController@marketPlanDepartmentGroupCustomersExport')->name('report.marketPlanDepartmentGroupCustomersExport');

        Route::get('/market-plan-detail-department-group-customer', 'ReportController@marketPlanDetailDepartmentGroupCustomers')->name('report.marketPlanDetailDepartmentGroupCustomers');
        Route::get('/market-plan-detail-department-group-customer/searchData', 'ReportController@marketPlanDetailDepartmentGroupCustomersSearchData')->name('report.marketPlanDetailDepartmentGroupCustomersSearchData');
        Route::get('/market-plan-detail-department-group-customer/print', 'ReportController@marketPlanDetailDepartmentGroupCustomersPrint')->name('report.marketPlanDetailDepartmentGroupCustomersPrint');
        Route::get('/market-plan-detail-department-group-customer/export', 'ReportController@marketPlanDetailDepartmentGroupCustomersExport')->name('report.marketPlanDetailDepartmentGroupCustomersExport');

        Route::get('/market-plan-province-time', 'ReportController@marketPlanProvinceTimes')->name('report.marketPlanProvinceTimes');
        Route::get('market-plan-province-time/searchData', 'ReportController@marketPlanProvinceTimesSearchData')->name('report.marketPlanProvinceTimesSearchData');
        Route::get('/market-plan-province-time/print', 'ReportController@marketPlanProvinceTimesPrint')->name('report.marketPlanProvinceTimesPrint');
        Route::get('/market-plan-province-time/export', 'ReportController@marketPlanProvinceTimesExport')->name('report.marketPlanProvinceTimesExport');

        // báo cáo chi tiết kế hoạch pttt của phòng ban theo khách hàng
        Route::get('/market-plan-department-by-customer', 'ReportController@marketPlanDepartmentByCustomer')->name('report.marketPlanDepartmentByCustomer');
        Route::get('/market-plan-department-by-customer-searchData', 'ReportController@marketPlanDepartmentByCustomerSearchData')->name('report.marketPlanDepartmentByCustomerSearchData');
        // Route::get('/market-plan-department-by-customer-searchDetailData', 'ReportController@marketPlanDepartmentByCustomerSearchDetailData')->name('report.marketPlanDepartmentByCustomerSearchDetailData');
        Route::get('/market-plan-department-by-customer/print', 'ReportController@marketPlanDepartmentByCustomerPrint')->name('report.marketPlanDepartmentByCustomerPrint');
        Route::get('/market-plan-department-by-customer/export', 'ReportController@marketPlanDepartmentByCustomerExport')->name('report.marketPlanDepartmentByCustomerExport');

        // báo cáo so sánh kế hoạch pttt theo khu vực
        Route::get('/market-plan-compare-by-province', 'ReportController@marketPlanCompareByProvince')->name('report.marketPlanCompareByProvince');
        Route::get('/market-plan-compare-by-province-searchData', 'ReportController@marketPlanCompareByProvinceSearchData')->name('report.marketPlanCompareByProvinceSearchData');
        Route::get('/market-plan-compare-by-province/print', 'ReportController@marketPlanCompareByProvincePrint')->name('report.marketPlanCompareByProvincePrint');
        Route::get('/market-plan-compare-by-province/export', 'ReportController@marketPlanCompareByProvinceExport')->name('report.marketPlanCompareByProvinceExport');

        // báo cáo so sánh số liệu bán hàng theo thời gian
        Route::get('/compare-contract-by-time', 'ReportController@compareContractByTimes')->name('report.compareContractByTimes');
        Route::get('/compare-contract-by-time/searchData', 'ReportController@compareContractByTimesSearchData')->name('report.compareContractByTimesSearchData');
        Route::get('/compare-contract-by-time/print', 'ReportController@compareContractByTimesPrint')->name('report.compareContractByTimesPrint');
        Route::get('/compare-contract-by-time/export', 'ReportController@compareContractByTimesExport')->name('report.compareContractByTimesExport');

        // báo cáo so sánh số liệu bán hàng theo khu vực
        Route::get('/compare-contract-by-province', 'ReportController@compareContractByProvince')->name('report.compareContractByProvince');
        Route::get('/compare-contract-by-province/searchData', 'ReportController@compareContractByProvinceSearchData')->name('report.compareContractByProvinceSearchData');
        Route::get('/compare-contract-by-province/print', 'ReportController@compareContractByProvincePrint')->name('report.compareContractByProvincePrint');
        Route::get('/compare-contract-by-province/export', 'ReportController@compareContractByProvinceExport')->name('report.compareContractByProvinceExport');

        // báo cáo chi tiết thực hiện kế hoạch của phòng ban theo khách hàng
        Route::get('/plan-department-by-customer', 'ReportController@planDepartmentByCustomer')->name('report.planDepartmentByCustomer');
        Route::get('/plan-department-by-customer-searchData', 'ReportController@planDepartmentByCustomerSearchData')->name('report.planDepartmentByCustomerSearchData');
        Route::get('/plan-department-by-customer/print', 'ReportController@planDepartmentByCustomerPrint')->name('report.planDepartmentByCustomerPrint');
        Route::get('/plan-department-by-customer/export', 'ReportController@planDepartmentByCustomerExport')->name('report.planDepartmentByCustomerExport');

        // Báo cáo thực hiện kế hoạch bán hàng từng khu vực theo nhân viên, phòng ban
        Route::get('/plan-area-by-time', 'ReportController@salePlanAreaByTime')->name('report.salePlanAreaByTime');
        Route::get('/plan-area-by-time-searchData', 'ReportController@salePlanAreaByTimeSearchData')->name('report.salePlanAreaByTimeSearchData');
        Route::get('/plan-area-by-time/print', 'ReportController@salePlanAreaByTimePrint')->name('report.salePlanAreaByTimePrint');
        Route::get('/plan-area-by-time/export', 'ReportController@salePlanAreaByTimeExport')->name('report.salePlanAreaByTimeExport');

        Route::get('/{slug}/print-sale-plan-detail', 'ReportController@salePlanAreaByTimePrintDetail')->name('report.salePlanAreaByTimePrintDetail');
        Route::get('/{slug}/export-sale-plan-detail', 'ReportController@salePlanAreaByTimeExportDetail')->name('report.salePlanAreaByTimeExportDetail');

        Route::get('/sales-department-by-group-customer', 'ReportController@salesDepartmentGroupCustomer')->name('report.salesDepartmentGroupCustomer');
        Route::get('/sales-department-by-group-customer-searchData', 'ReportController@salesDepartmentGroupCustomerSearchData')->name('report.salesDepartmentGroupCustomerSearchData');
        Route::get('/sales-department-by-group-customer/print', 'ReportController@salesDepartmentGroupCustomerPrint')->name('report.salesDepartmentGroupCustomerPrint');
        Route::get('/sales-department-by-group-customer/export', 'ReportController@salesDepartmentGroupCustomerExport')->name('report.salesDepartmentGroupCustomerExport');

        Route::get('/plan-sales-customer-group', 'ReportController@planSalesCustomerGroup')->name('report.planSalesCustomerGroup');
        Route::get('/plan-sales-customer-group-searchData', 'ReportController@planSalesCustomerGroupSearchData')->name('report.planSalesCustomerGroupSearchData');
        Route::get('/plan-sales-customer-group/print', 'ReportController@planSalesCustomerGroupPrint')->name('report.planSalesCustomerGroupPrint');
        Route::get('/plan-sales-customer-group/export', 'ReportController@planSalesCustomerGroupExport')->name('report.planSalesCustomerGroupExport');

        // báo cáo chi tiết thực hiện kế hoạch từng khu vực theo nhân viên, phòng ban
        Route::get('/plan-department-by-province', 'ReportController@planDepartmentByProvince')->name('report.planDepartmentByProvince');
        Route::get('/plan-department-by-province-searchData', 'ReportController@planDepartmentByProvinceSearchData')->name('report.planDepartmentByProvinceSearchData');
        Route::get('/plan-department-by-province/print', 'ReportController@planDepartmentByProvincePrint')->name('report.planDepartmentByProvincePrint');
        Route::get('/plan-department-by-province/export', 'ReportController@planDepartmentByProvinceExport')->name('report.planDepartmentByProvinceExport');

        // báo cáo chi tiết thực hiện kế hoạch của phòng ban theo nhóm khách hàng 5/9/23
        Route::get('/plan-department-by-group-customer', 'ReportController@planDepartmentByGroupCustomer')->name('report.planDepartmentByGroupCustomer');
        Route::get('/plan-department-by-group-customer-searchData', 'ReportController@planDepartmentByGroupCustomerSearchData')->name('report.planDepartmentByGroupCustomerSearchData');
        Route::get('/plan-department-by-group-customer/print', 'ReportController@planDepartmentByGroupCustomerPrint')->name('report.planDepartmentByGroupCustomerPrint');
        Route::get('/plan-department-by-group-customer/export', 'ReportController@planDepartmentByGroupCustomerExport')->name('report.planDepartmentByGroupCustomerExport');

        // báo cáo chi tiết thực hiện kế hoạch theo nhân viên, phòng ban
        Route::get('/plan-department-by-employee', 'ReportController@planDepartmentByEmployee')->name('report.planDepartmentByEmployee');
        Route::get('/plan-department-by-employee-searchData', 'ReportController@planDepartmentByEmployeeSearchData')->name('report.planDepartmentByEmployeeSearchData');
        Route::get('/plan-department-by-employee/print', 'ReportController@planDepartmentByEmployeePrint')->name('report.planDepartmentByEmployeePrint');
        Route::get('/plan-department-by-employee/export', 'ReportController@planDepartmentByEmployeeExport')->name('report.planDepartmentByEmployeeExport');

        Route::post('/search-quotations', 'ReportController@searchQuotations')->name('report.searchQuotations');

        Route::get('/commission-quarter', 'ReportController@commissionQuarter')->name('report.commissionQuarter');
        Route::get('/commission-quarter/searchData', 'ReportController@commissionQuarterSearchData')->name('report.commissionQuarterSearchData');
        Route::get('/commission-quarter/print', 'ReportController@commissionQuarterPrint')->name('report.commissionQuarterPrint');
        Route::get('/commission-quarter/export', 'ReportController@commissionQuarterExport')->name('report.commissionQuarterExport');

        Route::get('/commission-settlement-quarter', 'ReportController@commissionSettlementQuarter')->name('report.commission_settlement_quarter');
        Route::get('/commission-settlement-quarter/searchData', 'ReportController@commissionSettlementQuarterSearchData')->name('report.commission_settlement_quarter.searchData');
        Route::get('/commission-settlement-quarter/commissionSettlementQuarterGetDetail', 'ReportController@commissionSettlementQuarterGetDetail')->name('report.commission_settlement_quarter.commissionSettlementQuarterGetDetail');
        Route::get('/commission-settlement-quarter/print', 'ReportController@commissionSettlementQuarterPrint')->name('report.commission_settlement_quarter.print');
        Route::get('/commission-settlement-quarter/export', 'ReportController@commissionSettlementQuarterExport')->name('report.commission_settlement_quarter.export');

        Route::get('/handle-debt-bad', 'ReportController@handleDebtBad')->name('report.handleDebtBad');
        Route::get('/handle-debt-bad/searchData', 'ReportController@handleDebtBadSearchData')->name('report.handleDebtBad.searchData');
        Route::get('/handle-debt-bad/print', 'ReportController@handleDebtBadPrint')->name('report.handleDebtBad.print');
        Route::get('/handle-debt-bad/export', 'ReportController@handleDebtBadExport')->name('report.handleDebtBad.export');

        Route::get('/handle-debt-overdue', 'ReportController@handleDebtOverDue')->name('report.handleDebtOverDue');
        Route::get('/handle-debt-overdue/searchData', 'ReportController@handleDebtOverDueSearchData')->name('report.handleDebtOverDue.searchData');
        Route::get('/handle-debt-overdue/print', 'ReportController@handleDebtOverDuePrint')->name('report.handleDebtOverDue.print');
        Route::get('/handle-debt-overdue/export', 'ReportController@handleDebtOverDueExport')->name('report.handleDebtOverDue.export');

        Route::get('/warning-debt_due_date', 'ReportController@warningDebtDueDate')->name('report.warningDebtDueDate');
        Route::get('/warning-debt_due_date/searchData', 'ReportController@warningDebtDueDateSearchData')->name('report.warningDebtDueDate.searchData');
        Route::get('/warning-debt_due_date/print', 'ReportController@warningDebtDueDatePrint')->name('report.warningDebtDueDate.print');
        Route::get('/warning-debt_due_date/export', 'ReportController@warningDebtDueDateExport')->name('report.warningDebtDueDate.export');

        Route::get('/commission-settlement-quarter/print-detail', 'ReportController@commissionSettlementQuarterPrintDetail')->name('report.commission_settlement_quarter.printDetail');
        Route::get('/commission-settlement-quarter/export-detail', 'ReportController@exportCommissionSettlementQuarterDetail')->name('report.commission_settlement_quarter.exportDetail');

        Route::get('/commission-month-employee', 'ReportController@commissionMonthEmployee')->name('report.commission_month_employee');
        Route::get('/commission-month-employee/searchData', 'ReportController@commissionMonthEmployeeSearchData')->name('report.commission_month_target_business_department');
        Route::get('/commission-month-employee/detail', 'ReportController@commissionMonthEmployeeDetail')->name('report.commission_month_employee.commissionMonthEmployeeDetail');
        Route::get('/commission-month-employee/printCommissionMonthEmployee', 'ReportController@printCommissionMonthEmployee')->name('report.commission_month_employee.printCommissionMonthEmployee');
        Route::get('/commission-month-employee/exportCommissionMonthEmployee', 'ReportController@exportCommissionMonthEmployee')->name('report.commission_month_employee.exportCommissionMonthEmployee');
        Route::get('/commission-month-employee-detail/printCommissionMonthEmployeeDetail', 'ReportController@printCommissionMonthEmployeeDetail')->name('report.commission_month_employee.printCommissionMonthEmployeeDetail');

        Route::get('/revenue-commission', 'ReportController@revenueCommission')->name('report.revenue_commission');
        Route::get('/revenue-commission/searchData', 'ReportController@revenueCommissionSearchData')->name('report.revenue_commission.searchData');
        Route::get('/revenue-contract-valid', 'ReportController@revenueContractValid')->name('report.revenue_contract_valid');
        Route::get('/revenue-contract-valid/searchData', 'ReportController@revenueContractValidSearchData')->name('report.revenue_contract_valid.searchData');

        Route::get('/revenue-commission/printRevenueCommission', 'ReportController@printRevenueCommission')->name('report.revenue_commission.printRevenueCommission');
        Route::get('/revenue-commission/exportRevenueCommission', 'ReportController@exportRevenueCommission')->name('report.revenue_commission.exportRevenueCommission');

        Route::get('/revenue-contract-valid/printRevenueContractValid', 'ReportController@printRevenueContractValid')->name('report.revenue_contract_valid.printRevenueContractValid');
        Route::get('/revenue-contract-valid/exportRevenueContractValid', 'ReportController@exportRevenueContractValid')->name('report.revenue_contract_valid.exportRevenueContractValid');

        Route::get('/revenue-contract/exportRevenueContract', 'ReportController@exportRevenueContract')->name('report.revenue_contract.exportRevenueContract');
        Route::get('/revenue-contract/printRevenueContract', 'ReportController@printRevenueContract')->name('report.revenue_contract.printRevenueContract');

        Route::get('/analysis-profit-contract', 'ReportController@analysisProfitContract')->name('report.analysisProfitContract');
        Route::get('/analysis-profit-contract/searchData', 'ReportController@analysisProfitContractSearchData')->name('report.analysisProfitContract.searchData');

        Route::get('/monitor_contract_implement', 'ReportController@monitorContractImplement')->name('report.monitorContractImplement');
        Route::get('/monitor_contract_implement/searchData', 'ReportController@monitorContractImplementSearchData')->name('report.monitorContractImplement.searchData');
        Route::get('/monitor_contract_implement/print', 'ReportController@monitorContractImplementPrint')->name('report.monitorContractImplement.print');
        Route::get('/monitor_contract_implement/export', 'ReportController@monitorContractImplementExport')->name('report.monitorContractImplement.export');

        Route::get('/revenue_standard_employee', 'ReportController@revenueStandardEmployee')->name('report.revenueStandardEmployee');
        Route::get('/revenue_standard_employee/searchData', 'ReportController@revenueStandardEmployeeSearchData')->name('report.revenueStandardEmployee.searchData');
        Route::get('/revenue_standard_employee/print', 'ReportController@revenueStandardEmployeePrint')->name('report.revenueStandardEmployee.print');
        Route::get('/revenue_standard_employee/export', 'ReportController@revenueStandardEmployeeExport')->name('report.revenueStandardEmployee.export');

        Route::get('/revenue_standard_contract', 'ReportController@revenueStandardContract')->name('report.revenueStandardContract');
        Route::get('/revenue_standard_contract/searchData', 'ReportController@revenueStandardContractSearchData')->name('report.revenueStandardContract.searchData');
        Route::get('/revenue_standard_contract/print', 'ReportController@revenueStandardContractPrint')->name('report.revenueStandardContract.print');
        Route::get('/revenue_standard_contract/export', 'ReportController@revenueStandardContractExport')->name('report.revenueStandardContract.export');

        // Báo cáo doanh thu theo nhân viên kinh doanh
        Route::get('/by_sales_staff', 'ReportController@bySalesStaff')->name('report.bySalesStaff');
        Route::get('/by_sales_staff/searchData', 'ReportController@bySalesStaffSearchData')->name('report.bySalesStaff.searchData');
        Route::post('/by_sales_staff/search', 'ReportController@bySalesStaffSearch')->name('report.bySalesStaff.search');
        Route::get('/by_sales_staff/print', 'ReportController@bySalesStaffPrint')->name('report.bySalesStaff.print');
        Route::get('/by_sales_staff/export', 'ReportController@bySalesStaffExport')->name('report.bySalesStaff.export');
        Route::get('/by_sales_staff/print_detail', 'ReportController@bySalesStaffPrintDetail')->name('report.bySalesStaff.printDetail');
        Route::get('/by_sales_staff/export_detail', 'ReportController@bySalesStaffExportDetail')->name('report.bySalesStaff.exportDetail');

        // báo cáo làm dịch vụ bảo hành sửa chữa bảo dưỡng
        Route::get('/warranty_repair_service', 'ReportController@warrantyRepairService')->name('report.warrantyRepairService');
        Route::get('/warranty_repair_service/searchData', 'ReportController@warrantyRepairServiceSearchData')->name('report.warrantyRepairService.searchData');
        Route::get('/warranty_repair_service/print', 'ReportController@warrantyRepairServicePrint')->name('report.warrantyRepairService.print');
        Route::get('/warranty_repair_service/export', 'ReportController@warrantyRepairServiceExport')->name('report.warrantyRepairService.export');

        //báo cáo số lượt sữa chữa bảo dưỡng theo 1 khách hàng
        Route::get('/warranty_repair_service_by_customer', 'ReportController@warrantyRepairServiceByCustomer')->name('report.warrantyRepairServiceByCustomer');
        Route::get('/warranty_repair_service_by_customer/searchData', 'ReportController@warrantyRepairServiceByCustomerSearchData')->name('report.warrantyRepairServiceByCustomer.searchData');
        Route::get('/warranty_repair_service_by_customer/print', 'ReportController@warrantyRepairServiceByCustomerPrint')->name('report.warrantyRepairServiceByCustomer.print');
        Route::get('/warranty_repair_service_by_customer/export', 'ReportController@warrantyRepairServiceByCustomerExport')->name('report.warrantyRepairServiceByCustomer.export');


        Route::get('/customer_care_interval', 'ReportController@customerCareInterval')->name('report.customerCareInterval');
        Route::get('/customer_care_interval/searchData', 'ReportController@customerCareIntervalSearchData')->name('report.customerCareIntervalSearchData');
        Route::get('/customer_care_interval/print', 'ReportController@customerCareIntervalPrint')->name('report.customerCareInterval.print');
        Route::get('/customer_care_interval/export', 'ReportController@customerCareIntervalExport')->name('report.customerCareInterval.export');

        Route::get('/customer_care_interval_by_employee', 'ReportController@customerCareIntervalByEmployee')->name('report.customerCareIntervalByEmployee');
        Route::get('/customer_care_interval_by_employee/searchData', 'ReportController@customerCareIntervalByEmployeeSearchData')->name('report.customerCareIntervalByEmployeeSearchData');
        Route::get('/customer_care_interval_by_employee/print', 'ReportController@customerCareIntervalByEmployeePrint')->name('report.customerCareIntervalByEmployee.print');
        Route::get('/customer_care_interval_by_employee/export', 'ReportController@customerCareIntervalByEmployeeExport')->name('report.customerCareIntervalByEmployee.export');

        // Báo cáo chỉ tiêu kinh doanh theo nhân viên
        Route::get('/target-bussines-employee', 'ReportController@targetBussinessEmployee')->name('report.targetBussinessEmployee');
        Route::get('/target-bussines-employee/searchData', 'ReportController@targetBussinessEmployeeSearchData')->name('report.targetBussinessEmployeeSearchData');
        Route::get('/target-bussines-employee/print', 'ReportController@targetBussinessEmployeePrint')->name('report.targetBussinessEmployeePrint');
        Route::get('/target-bussines-employee/export', 'ReportController@targetBussinessEmployeeExport')->name('report.targetBussinessEmployeeExport');

        Route::post('/target-search-customer', 'ReportController@targerSearchCustomer')->name('report.targerSearchCustomer');
        Route::get('/target-bussines/printDetail', 'ReportController@targetBussinessPrintDetail')->name('report.targetBussinessPrintDetail');
        Route::get('/target-bussines/exportDetail', 'ReportController@targetBussinessExportDetail')->name('report.targetBussinessExportDetail');

        // Báo cáo chỉ tiêu kinh doanh theo phòng ban
        Route::get('/target-bussines-department', 'ReportController@targetBussinessDepartment')->name('report.targetBussinessDepartment');
        Route::get('/target-bussines-department/searchData', 'ReportController@targetBussinessDepartmentSearchData')->name('report.targetBussinessDepartmentSearchData');
        Route::get('/target-bussines-department/print', 'ReportController@targetBussinessDepartmentPrint')->name('report.targetBussinessDepartmentPrint');
        Route::get('/target-bussines-department/export', 'ReportController@targetBussinessDepartmentExport')->name('report.targetBussinessDepartmentExport');
    });

    Route::group(['prefix' => 'plan'], function() {
        Route::group(['prefix' => 'sale'], function() {
            Route::group(['prefix' => 'employee'], function() {
                Route::get('/', 'Plan\SaleEmployeePlanController@index')->name('plan_sale_employee.index');
                Route::get('/forApprover', 'Plan\SaleEmployeePlanController@forApprover')->name('plan_sale_employee.forApprover');
                Route::get('/searchData', 'Plan\SaleEmployeePlanController@searchData')->name('plan_sale_employee.searchData');
                Route::get('/create', 'Plan\SaleEmployeePlanController@create')->name('plan_sale_employee.create');
                Route::post('/store', 'Plan\SaleEmployeePlanController@store')->name('plan_sale_employee.store');
                Route::get('/{id}/show', 'Plan\SaleEmployeePlanController@show')->name('plan_sale_employee.show');
                Route::get('/{id}/edit', 'Plan\SaleEmployeePlanController@edit')->name('plan_sale_employee.edit');
                Route::get('/{id}/delete', 'Plan\SaleEmployeePlanController@delete')->name('plan_sale_employee.delete');
                Route::put('/{id}', 'Plan\SaleEmployeePlanController@update')->name('plan_sale_employee.update');
                Route::post('/marketTab', 'Plan\SaleEmployeePlanController@marketTab')->name('plan_sale_employee.marketTab');
                Route::post('/marketTabMonth', 'Plan\SaleEmployeePlanController@marketTabMonth')->name('plan_sale_employee.marketTabMonth');
                Route::post('/{id}/departmentApprove', 'Plan\SaleEmployeePlanController@departmentApprove')->name('plan_sale_employee.departmentApprove')->middleware('checkPermission:Trưởng phòng duyệt kế hoạch bán hàng nhân viên');
                Route::get('/getDataYears', 'Plan\SaleEmployeePlanController@getDataYears')->name('plan_sale_employee.getDataYears');
                Route::get('/printList', 'Plan\SaleEmployeePlanController@printList')->name('plan_sale_employee.printList');
                Route::get('/exportList', 'Plan\SaleEmployeePlanController@exportList')->name('plan_sale_employee.exportList');
                Route::get('{id}/print', 'Plan\SaleEmployeePlanController@print')->name('plan_sale_employee.print');
                Route::post('/{id}/cancelApprove', 'Plan\SaleEmployeePlanController@cancelApprove')->name('plan_sale_employee.cancelApprove');
            });
            Route::group(['prefix' => 'department'], function() {
                Route::get('/', 'Plan\SaleDepartmentPlanController@index')->name('plan_sale_department.index');
                Route::get('/getDataDepartment', 'Plan\SaleDepartmentPlanController@getDataDepartment')->name('plan_sale_department.getDataDepartment');
                Route::get('/forApprover', 'Plan\SaleDepartmentPlanController@forApprover')->name('plan_sale_department.forApprover')->middleware('checkPermission:Duyệt kế hoạch bán hàng phòng');
                Route::get('/searchData', 'Plan\SaleDepartmentPlanController@searchData')->name('plan_sale_department.searchData');
                Route::get('/create', 'Plan\SaleDepartmentPlanController@create')->name('plan_sale_department.create')->middleware('checkPermission:Lập kế hoạch bán hàng phòng');
                Route::post('/store', 'Plan\SaleDepartmentPlanController@store')->name('plan_sale_department.store');
                Route::get('/{id}/show', 'Plan\SaleDepartmentPlanController@show')->name('plan_sale_department.show');
                Route::get('/{id}/edit', 'Plan\SaleDepartmentPlanController@edit')->name('plan_sale_department.edit');
                Route::get('/{id}/delete', 'Plan\SaleDepartmentPlanController@delete')->name('plan_sale_department.delete');
                Route::put('/{id}', 'Plan\SaleDepartmentPlanController@update')->name('plan_sale_department.update');
                Route::post('/{id}/approve', 'Plan\SaleDepartmentPlanController@approve')->name('plan_sale_department.approve');
                Route::post('/marketTab', 'Plan\SaleDepartmentPlanController@marketTab')->name('plan_sale_department.marketTab');
                Route::post('/marketTabMonth', 'Plan\SaleDepartmentPlanController@marketTabMonth')->name('plan_sale_department.marketTabMonth');
                Route::get('/getDataYears', 'Plan\SaleDepartmentPlanController@getDataYears')->name('plan_sale_department.getDataYears');
                Route::get('/printList', 'Plan\SaleDepartmentPlanController@printList')->name('plan_sale_department.printList');
                Route::get('/exportList', 'Plan\SaleDepartmentPlanController@exportList')->name('plan_sale_department.exportList');
                Route::get('{id}/print', 'Plan\SaleDepartmentPlanController@print')->name('plan_sale_department.print');
                Route::post('/{id}/cancelApprove', 'Plan\SaleDepartmentPlanController@cancelApprove')->name('plan_sale_department.cancelApprove');
            });
            Route::group(['prefix' => 'company'], function() {
                Route::get('/', 'Plan\SaleCompanyPlanController@index')->name('plan_sale_company.index');
                Route::get('/getDataCompany', 'Plan\SaleCompanyPlanController@getDataCompany')->name('plan_sale_company.getDataCompany');
                Route::get('/forApprover', 'Plan\SaleCompanyPlanController@forApprover')->name('plan_sale_company.forApprover');
                Route::get('/searchData', 'Plan\SaleCompanyPlanController@searchData')->name('plan_sale_company.searchData');
                Route::get('/create', 'Plan\SaleCompanyPlanController@create')->name('plan_sale_company.create')->middleware('checkPermission:Lập kế hoạch bán hàng công ty');
                Route::post('/store', 'Plan\SaleCompanyPlanController@store')->name('plan_sale_company.store');
                Route::get('/{id}/show', 'Plan\SaleCompanyPlanController@show')->name('plan_sale_company.show');
                Route::get('/{id}/edit', 'Plan\SaleCompanyPlanController@edit')->name('plan_sale_company.edit');
                Route::get('/{id}/delete', 'Plan\SaleCompanyPlanController@delete')->name('plan_sale_company.delete');
                Route::put('/{id}', 'Plan\SaleCompanyPlanController@update')->name('plan_sale_company.update');
                Route::post('/{id}/approve', 'Plan\SaleCompanyPlanController@approve')->name('plan_sale_company.approve');
                Route::post('/marketTab', 'Plan\SaleCompanyPlanController@marketTab')->name('plan_sale_company.marketTab');
                Route::post('/marketTabMonth', 'Plan\SaleCompanyPlanController@marketTabMonth')->name('plan_sale_company.marketTabMonth');
                Route::post('/getPlanDetail', 'Plan\SaleCompanyPlanController@getPlanDetail')->name('plan_sale_company.getPlanDetail');
                Route::post('/storePlanDetail', 'Plan\SaleCompanyPlanController@storePlanDetail')->name('plan_sale_company.storePlanDetail');
                Route::get('/printList', 'Plan\SaleCompanyPlanController@printList')->name('plan_sale_company.printList');
                Route::get('/exportList', 'Plan\SaleCompanyPlanController@exportList')->name('plan_sale_company.exportList');
                Route::get('{id}/print', 'Plan\SaleCompanyPlanController@print')->name('plan_sale_company.print');
                Route::post('/{id}/cancelApprove', 'Plan\SaleCompanyPlanController@cancelApprove')->name('plan_sale_company.cancelApprove');
                Route::get('/getDataCompanyPagination', 'Plan\SaleCompanyPlanController@getDataCompanyPagination')->name('plan_sale_company.getDataCompanyPagination');
            });
        });

        Route::group(['prefix' => 'market'], function() {
            Route::group(['prefix' => 'employee'], function() {
                Route::get('/', 'Plan\MarketEmployeePlanController@index')->name('plan_market_employee.index');
                Route::get('/forApprover', 'Plan\MarketEmployeePlanController@forApprover')->name('plan_market_employee.forApprover');
                Route::get('/searchData', 'Plan\MarketEmployeePlanController@searchData')->name('plan_market_employee.searchData');
                Route::get('/create', 'Plan\MarketEmployeePlanController@create')->name('plan_market_employee.create');
                Route::post('/store', 'Plan\MarketEmployeePlanController@store')->name('plan_market_employee.store');
                Route::get('/{id}/show', 'Plan\MarketEmployeePlanController@show')->name('plan_market_employee.show');
                Route::get('/{id}/edit', 'Plan\MarketEmployeePlanController@edit')->name('plan_market_employee.edit');
                Route::get('/{id}/delete', 'Plan\MarketEmployeePlanController@delete')->name('plan_market_employee.delete');
                Route::put('/{id}', 'Plan\MarketEmployeePlanController@update')->name('plan_market_employee.update');
                Route::post('/{id}/departmentApprove', 'Plan\MarketEmployeePlanController@departmentApprove')->name('plan_market_employee.departmentApprove')->middleware('checkPermission:Trưởng phòng duyệt kế hoạch thị trường nhân viên');
                Route::post('/marketTab', 'Plan\MarketEmployeePlanController@marketTab')->name('plan_market_employee.marketTab');
                Route::post('/marketTabMonth', 'Plan\MarketEmployeePlanController@marketTabMonth')->name('plan_market_employee.marketTabMonth');

                Route::get('/getDataYears', 'Plan\MarketEmployeePlanController@getDataYears')->name('plan_market_employee.getDataYears');
                Route::get('/printList', 'Plan\MarketEmployeePlanController@printList')->name('plan_market_employee.printList');
                Route::get('/exportList', 'Plan\MarketEmployeePlanController@exportList')->name('plan_market_employee.exportList');
                Route::get('{id}/print', 'Plan\MarketEmployeePlanController@print')->name('plan_market_employee.print');

                Route::post('/{id}/cancelApprove', 'Plan\MarketEmployeePlanController@cancelApprove')->name('plan_market_employee.cancelApprove');
            });
            Route::group(['prefix' => 'department'], function() {
                Route::get('/', 'Plan\MarketDepartmentPlanController@index')->name('plan_market_department.index');
                Route::get('/getDataDepartment', 'Plan\MarketDepartmentPlanController@getDataDepartment')->name('plan_market_department.getDataDepartment');
                Route::get('/forApprover', 'Plan\MarketDepartmentPlanController@forApprover')->name('plan_market_department.forApprover');
                Route::get('/searchData', 'Plan\MarketDepartmentPlanController@searchData')->name('plan_market_department.searchData');
                Route::get('/create', 'Plan\MarketDepartmentPlanController@create')->name('plan_market_department.create')->middleware('checkPermission:Lập kế hoạch phát triển thị trường phòng');
                Route::post('/store', 'Plan\MarketDepartmentPlanController@store')->name('plan_market_department.store');
                Route::get('/{id}/show', 'Plan\MarketDepartmentPlanController@show')->name('plan_market_department.show');
                Route::get('/{id}/edit', 'Plan\MarketDepartmentPlanController@edit')->name('plan_market_department.edit');
                Route::get('/{id}/delete', 'Plan\MarketDepartmentPlanController@delete')->name('plan_market_department.delete');
                Route::put('/{id}', 'Plan\MarketDepartmentPlanController@update')->name('plan_market_department.update');
                Route::post('/{id}/approve', 'Plan\MarketDepartmentPlanController@approve')->name('plan_market_department.approve')->middleware('checkPermission:Duyệt kế hoạch phát triển thị trường phòng');
                Route::post('/marketTab', 'Plan\MarketDepartmentPlanController@marketTab')->name('plan_market_department.marketTab');
                Route::get('/getDataYears', 'Plan\MarketDepartmentPlanController@getDataYears')->name('plan_market_department.getDataYears');
                Route::post('/marketTabMonth', 'Plan\MarketDepartmentPlanController@marketTabMonth')->name('plan_market_department.marketTabMonth');
                Route::get('/printList', 'Plan\MarketDepartmentPlanController@printList')->name('plan_market_department.printList');
                Route::get('/exportList', 'Plan\MarketDepartmentPlanController@exportList')->name('plan_market_department.exportList');
                Route::get('{id}/print', 'Plan\MarketDepartmentPlanController@print')->name('plan_market_department.print');
                Route::post('/{id}/cancelApprove', 'Plan\MarketDepartmentPlanController@cancelApprove')->name('plan_market_department.cancelApprove');
            });
            Route::group(['prefix' => 'company'], function() {
                Route::get('/', 'Plan\MarketCompanyPlanController@index')->name('plan_market_company.index');
                Route::get('/getDataCompany', 'Plan\MarketCompanyPlanController@getDataCompany')->name('plan_market_company.getDataCompany');
                Route::get('/forApprover', 'Plan\MarketCompanyPlanController@forApprover')->name('plan_market_company.forApprover');
                Route::get('/searchData', 'Plan\MarketCompanyPlanController@searchData')->name('plan_market_company.searchData');
                Route::get('/create', 'Plan\MarketCompanyPlanController@create')->name('plan_market_company.create')->middleware('checkPermission:Lập kế hoạch phát triển thị trường công ty');
                Route::post('/store', 'Plan\MarketCompanyPlanController@store')->name('plan_market_company.store');
                Route::get('/{id}/show', 'Plan\MarketCompanyPlanController@show')->name('plan_market_company.show');
                Route::get('/{id}/edit', 'Plan\MarketCompanyPlanController@edit')->name('plan_market_company.edit')->middleware('checkPermission:Lập kế hoạch phát triển thị trường công ty');
                Route::get('/{id}/delete', 'Plan\MarketCompanyPlanController@delete')->name('plan_market_company.delete');
                Route::put('/{id}', 'Plan\MarketCompanyPlanController@update')->name('plan_market_company.update');
                Route::post('/{id}/approve', 'Plan\MarketCompanyPlanController@approve')->name('plan_market_company.approve');
                Route::post('/marketTab', 'Plan\MarketCompanyPlanController@marketTab')->name('plan_market_company.marketTab');
                Route::post('/marketTabMonth', 'Plan\MarketCompanyPlanController@marketTabMonth')->name('plan_market_company.marketTabMonth');
                Route::get('/printList', 'Plan\MarketCompanyPlanController@printList')->name('plan_market_company.printList');
                Route::get('/exportList', 'Plan\MarketCompanyPlanController@exportList')->name('plan_market_company.exportList');
                Route::get('{id}/print', 'Plan\MarketCompanyPlanController@print')->name('plan_market_company.print');
                Route::post('/{id}/cancelApprove', 'Plan\MarketCompanyPlanController@cancelApprove')->name('plan_market_company.cancelApprove');

                Route::post('/getPlanDetail', 'Plan\MarketCompanyPlanController@getPlanDetail')->name('plan_market_company.getPlanDetail');
                Route::post('/storePlanDetail', 'Plan\MarketCompanyPlanController@storePlanDetail')->name('plan_market_company.storePlanDetail');
            });
        });
    });

    Route::group(['prefix' => 'sale'], function() {

		Route::group(['prefix' => 'tmp_product_requests'], function() {
            Route::get('/', 'Sale\TmpProductRequestController@index')->name('TmpProductRequest.index');
            Route::get('/create', 'Sale\TmpProductRequestController@create')->name('TmpProductRequest.create');
            Route::get('/{id}/show', 'Sale\TmpProductRequestController@show')->name('TmpProductRequest.show');
            Route::post('/store', 'Sale\TmpProductRequestController@store')->name('TmpProductRequest.store');
            Route::get('/searchData', 'Sale\TmpProductRequestController@searchData')->name('TmpProductRequest.searchData');
			Route::get('/{id}/print', 'Sale\TmpProductRequestController@print')->name('TmpProductRequest.print');
		});

        Route::group(['prefix' => 'manufacture_expect_prices', 'middleware' => 'checkPermission:Cập nhật nhanh giá hàng hóa'], function () {
            Route::get('/', 'Sale\ManufactureExpectPriceController@index')->name('manufactureExpectPrice.index');
            Route::get('/create', 'Sale\ManufactureExpectPriceController@create')->name('manufactureExpectPrice.create');
            Route::post('/', 'Sale\ManufactureExpectPriceController@store')->name('manufactureExpectPrice.store');
            Route::get('/searchData', 'Sale\ManufactureExpectPriceController@searchData')->name('manufactureExpectPrice.searchData');
            Route::get('/{id}/show', 'Sale\ManufactureExpectPriceController@show')->name('manufactureExpectPrice.show');
        });

        Route::group(['prefix' => 'services'], function () {
            Route::get('/', 'Sale\ServiceController@index')->name('service.index');
            Route::get('/create', 'Sale\ServiceController@create')->name('service.create')->middleware('checkPermission:Thêm dịch vụ');
            Route::get('/{id}/edit', 'Sale\ServiceController@edit')->name('service.edit')->middleware('checkPermission:Sửa dịch vụ');
            Route::get('/{id}/print', 'Sale\ServiceController@print')->name('service.print');
            Route::post('/', 'Sale\ServiceController@store')->name('service.store')->middleware('checkPermission:Thêm dịch vụ');
            Route::post('/{id}', 'Sale\ServiceController@update')->name('service.update')->middleware('checkPermission:Sửa dịch vụ');
            Route::get('/{id}/delete', 'Sale\ServiceController@delete')->name('service.delete')->middleware('checkPermission:Xóa dịch vụ');
            Route::get('/{id}/copy', 'Sale\ServiceController@copy')->name('service.copy')->middleware('checkPermission:Thêm dịch vụ');
            Route::get('/searchData', 'Sale\ServiceController@searchData')->name('service.searchData');
            Route::get('/{id}/getData', 'Sale\ServiceController@getData')->name('service.getData');
            Route::get('/export', 'Sale\ServiceController@exportExcel')->name('service.export');

            Route::get('/checkk', 'Sale\ServiceController@checkk')->name('service.checkk');

            Route::post('/ajax/checkUsedServiceLevel', 'Sale\ServiceController@checkUsedServiceLevel')->name('service.check.used.service.level');
        });

        Route::group(['prefix' => 'travel_expenses'], function () {
            Route::get('/', 'Sale\TravelExpenseController@index')->name('TravelExpense.index')->middleware('checkPermission:Cập nhật danh mục chi phí đi lại');
            Route::get('/exportExcel', 'Sale\TravelExpenseController@exportExcel')->name('TravelExpense.exportExcel')->middleware('checkPermission:Cập nhật danh mục chi phí đi lại');
            Route::get('/searchData', 'Sale\TravelExpenseController@searchData')->name('TravelExpense.searchData')->middleware('checkPermission:Cập nhật danh mục chi phí đi lại');
            Route::post('/{id}/update', 'Sale\TravelExpenseController@update')->name('TravelExpense.update')->middleware('checkPermission:Cập nhật danh mục chi phí đi lại');
            Route::post('/calcCost', 'Sale\TravelExpenseController@calcCost')->name('TravelExpense.calcCost');
            Route::post('/importExcel', 'Sale\TravelExpenseController@importExcel')->name('TravelExpense.importExcel');
        });

        Route::group(['prefix' => 'service-config-price'], function () {
            Route::get('/edit', 'Sale\ServiceConfigPriceController@edit')->name('service_config_price.edit');
            Route::put('/update', 'Sale\ServiceConfigPriceController@update')->name('service_config_price.update');
        });

        Route::group(['prefix' => 'note_maintenances'], function () {
            Route::get('/', 'Sale\NoteMaintenanceController@index')->name('note_maintenance.index');
            Route::get('/create', 'Sale\NoteMaintenanceController@create')->name('note_maintenance.create');
            Route::get('/{id}/edit', 'Sale\NoteMaintenanceController@edit')->name('note_maintenance.edit');
            Route::post('/', 'Sale\NoteMaintenanceController@store')->name('note_maintenance.store');
            Route::post('/{id}', 'Sale\NoteMaintenanceController@update')->name('note_maintenance.update');
            Route::get('/{id}/delete', 'Sale\NoteMaintenanceController@delete')->name('note_maintenance.delete');
            Route::get('/searchData', 'Sale\NoteMaintenanceController@searchData')->name('note_maintenance.searchData');
        });

        Route::group(['prefix' => 'levels'], function () {
            Route::get('/', 'Sale\LevelController@index')->name('level.index');
            // Route::get('/create', 'Sale\LevelController@create')->name('level.create');
            // Route::get('/{id}/edit', 'Sale\LevelController@edit')->name('level.edit');
            Route::post('/', 'Sale\LevelController@store')->name('level.store');
            Route::put('/{id}', 'Sale\LevelController@update')->name('level.update');
            Route::get('/{id}/delete', 'Sale\LevelController@delete')->name('level.delete');
            Route::get('/searchData', 'Sale\LevelController@searchData')->name('level.searchData');
        });

        Route::group(['prefix' => 'contract_annexes'], function () {
            Route::get('/', 'Sale\ContractAnnexController@index')->name('ContractAnnex.index');
            Route::get('/all', 'Sale\ContractAnnexController@all')->name('ContractAnnex.all');
            Route::get('/create', 'Sale\ContractAnnexController@create')->name('ContractAnnex.create');
            Route::get('/{id}/edit', 'Sale\ContractAnnexController@edit')->name('ContractAnnex.edit');
			Route::get('/{id}/show', 'Sale\ContractAnnexController@show')->name('ContractAnnex.show');
            Route::post('/', 'Sale\ContractAnnexController@store')->name('ContractAnnex.store');
            Route::post('/{id}', 'Sale\ContractAnnexController@update')->name('ContractAnnex.update');
            Route::get('/{id}/delete', 'Sale\ContractAnnexController@delete')->name('ContractAnnex.delete');
			Route::post('/{id}/approve', 'Sale\ContractAnnexController@approve')->name('ContractAnnex.approve');
            Route::get('/searchData', 'Sale\ContractAnnexController@searchData')->name('ContractAnnex.searchData');
			Route::get('/{id}/print', 'Sale\ContractAnnexController@print')->name('ContractAnnex.print');
        });

        Route::group(['prefix' => 'service_contract_annexes'], function () {
            Route::get('/', 'Sale\ServiceContractAnnexController@index')->name('ServiceContractAnnex.index');
            Route::get('/all', 'Sale\ServiceContractAnnexController@all')->name('ServiceContractAnnex.all');
            Route::get('/create', 'Sale\ServiceContractAnnexController@create')->name('ServiceContractAnnex.create');
            Route::get('/{id}/edit', 'Sale\ServiceContractAnnexController@edit')->name('ServiceContractAnnex.edit');
            Route::get('/{id}/show', 'Sale\ServiceContractAnnexController@show')->name('ServiceContractAnnex.show');
            Route::post('/', 'Sale\ServiceContractAnnexController@store')->name('ServiceContractAnnex.store');
            Route::post('/{id}', 'Sale\ServiceContractAnnexController@update')->name('ServiceContractAnnex.update');
            Route::get('/{id}/delete', 'Sale\ServiceContractAnnexController@delete')->name('ServiceContractAnnex.delete');
            Route::post('/{id}/approve', 'Sale\ServiceContractAnnexController@approve')->name('ServiceContractAnnex.approve');
            Route::get('/searchData', 'Sale\ServiceContractAnnexController@searchData')->name('ServiceContractAnnex.searchData');
            Route::get('/{id}/print', 'Sale\ServiceContractAnnexController@print')->name('ServiceContractAnnex.print');
        });

		Route::group(['prefix' => 'contract_term_annexes'], function () {
            Route::get('/', 'Sale\ContractTermAnnexController@index')->name('ContractTermAnnex.index');
            Route::get('/create', 'Sale\ContractTermAnnexController@create')->name('ContractTermAnnex.create');
            Route::get('/{id}/edit', 'Sale\ContractTermAnnexController@edit')->name('ContractTermAnnex.edit');
			Route::get('/{id}/show', 'Sale\ContractTermAnnexController@show')->name('ContractTermAnnex.show');
            Route::post('/', 'Sale\ContractTermAnnexController@store')->name('ContractTermAnnex.store');
            Route::post('/{id}', 'Sale\ContractTermAnnexController@update')->name('ContractTermAnnex.update');
            Route::get('/{id}/delete', 'Sale\ContractTermAnnexController@delete')->name('ContractTermAnnex.delete');
			Route::get('/{id}/print', 'Sale\ContractTermAnnexController@print')->name('ContractTermAnnex.print');
			Route::post('/{id}/approve', 'Sale\ContractTermAnnexController@approve')->name('ContractTermAnnex.approve');
            Route::get('/searchData', 'Sale\ContractTermAnnexController@searchData')->name('ContractTermAnnex.searchData');
        });

        Route::group(['prefix' => 'rule_contract_annexes'], function () {
            Route::get('/', 'Sale\RuleContractAnnexController@index')->name('RuleContractAnnex.index');
            Route::get('/create', 'Sale\RuleContractAnnexController@create')->name('RuleContractAnnex.create');
            Route::get('/{id}/edit', 'Sale\RuleContractAnnexController@edit')->name('RuleContractAnnex.edit');
            Route::get('/{id}/show', 'Sale\RuleContractAnnexController@show')->name('RuleContractAnnex.show');
            Route::post('/', 'Sale\RuleContractAnnexController@store')->name('RuleContractAnnex.store');
            Route::post('/{id}', 'Sale\RuleContractAnnexController@update')->name('RuleContractAnnex.update');
            Route::get('/{id}/delete', 'Sale\RuleContractAnnexController@delete')->name('RuleContractAnnex.delete');
            Route::post('/{id}/approve', 'Sale\RuleContractAnnexController@approve')->name('RuleContractAnnex.approve');
            Route::post('/{id}/change-approve', 'Sale\RuleContractAnnexController@changeApprover')->name('RuleContractAnnex.changeApprover');
            Route::get('/searchData', 'Sale\RuleContractAnnexController@searchData')->name('RuleContractAnnex.searchData');
            Route::get('/{id}/print', 'Sale\RuleContractAnnexController@print')->name('RuleContractAnnex.print');
        });

        Route::group(['prefix' => 'service_quotations'], function () {
            Route::get('/', 'Sale\ServiceQuotationController@index')->name('serviceQuotation.index');
            Route::get('/ofDepartment', 'Sale\ServiceQuotationController@ofDepartment')->name('serviceQuotation.ofDepartment');
            Route::get('/{id}/show', 'Sale\ServiceQuotationController@show')->name('serviceQuotation.show');
            Route::get('/{id}/getDataForContract', 'Sale\ServiceQuotationController@getDataForContract')->name('serviceQuotation.getDataForContract');
            Route::get('/create', 'Sale\ServiceQuotationController@create')->name('serviceQuotation.create')->middleware('checkPermission:Thêm báo giá');
            Route::post('/', 'Sale\ServiceQuotationController@store')->name('serviceQuotation.store')->middleware('checkPermission:Thêm báo giá');
            Route::get('/{id}/edit', 'Sale\ServiceQuotationController@edit')->name('serviceQuotation.edit');
            Route::get('/{id}/delete', 'Sale\ServiceQuotationController@delete')->name('serviceQuotation.delete');
            Route::put('/{id}', 'Sale\ServiceQuotationController@update')->name('serviceQuotation.update');
            Route::get('/searchData', 'Sale\ServiceQuotationController@searchData')->name('serviceQuotation.searchData');
            Route::get('/{id}/print', 'Sale\ServiceQuotationController@print')->name('serviceQuotation.print');
            Route::get('/{id}/print-template', 'Sale\ServiceQuotationController@printTemplate')->name('serviceQuotation.print-template');
            // Route::post('/{id}/registerCustomer', 'Sale\ServiceQuotationController@registerCustomer')->name('serviceQuotation.registerCustomer')->middleware('checkPermission:Thêm báo giá');
            // Route::get('/{id}/registerCustomerInfo', 'Sale\ServiceQuotationController@registerCustomerInfo')->name('serviceQuotation.registerCustomerInfo')->middleware('checkPermission:Thêm báo giá');
            // Route::get('/{id}/tmpProductChange', 'Sale\ServiceQuotationController@tmpProductChange')->name('serviceQuotation.tmpProductChange');
            // Route::post('/{id}/tmpProductChangeStore', 'Sale\ServiceQuotationController@tmpProductChangeStore')->name('serviceQuotation.tmpProductChangeStore');
            Route::get('/{id}/getDataForEdit', 'Sale\ServiceQuotationController@getDataForEdit')->name('serviceQuotation.getDataForEdit');
        });

        Route::group(['prefix' => 'project_quotations'], function () {
            Route::get('/', 'Sale\ProjectQuotationController@index')->name('ProjectQuotation.index');
            Route::get('/{id}/show', 'Sale\ProjectQuotationController@show')->name('ProjectQuotation.show');
            Route::get('/{id}/getDataForAnalysis', 'Sale\ProjectQuotationController@getDataForAnalysis')->name('ProjectQuotation.getDataForAnalysis');
            Route::get('/{id}/getDataForContract', 'Sale\ProjectQuotationController@getDataForContract')->name('ProjectQuotation.getDataForContract');
			Route::get('/{id}/getDataForCopy', 'Sale\ProjectQuotationController@getDataForCopy')->name('ProjectQuotation.getDataForCopy');
            Route::get('/create', 'Sale\ProjectQuotationController@create')->name('ProjectQuotation.create')->middleware('checkPermission:Thêm báo giá');
            Route::post('/', 'Sale\ProjectQuotationController@store')->name('ProjectQuotation.store')->middleware('checkPermission:Thêm báo giá');
            Route::get('/{id}/edit', 'Sale\ProjectQuotationController@edit')->name('ProjectQuotation.edit');
            Route::get('/{id}/delete', 'Sale\ProjectQuotationController@delete')->name('ProjectQuotation.delete');
            Route::get('/{id}/deleteAjax', 'Sale\ProjectQuotationController@deleteAjax')->name('ProjectQuotation.deleteAjax');
            Route::post('/{id}', 'Sale\ProjectQuotationController@update')->name('ProjectQuotation.update');
            Route::post('/{id}/reject-approve', 'Sale\ProjectQuotationController@rejectApprove')->name('ProjectQuotation.rejectApprove');
            Route::post('/{id}/send-approve-valid', 'Sale\ProjectQuotationController@sendApproveValid')->name('ProjectQuotation.sendApproveValid');
            Route::post('/{id}/approve-valid', 'Sale\ProjectQuotationController@approveValid')->name('ProjectQuotation.approveValid');
            Route::post('/{id}/reject-valid', 'Sale\ProjectQuotationController@rejectValid')->name('ProjectQuotation.rejectValid');
            Route::get('/searchData', 'Sale\ProjectQuotationController@searchData')->name('ProjectQuotation.searchData');
            Route::get('/{id}/print', 'Sale\ProjectQuotationController@print')->name('ProjectQuotation.print');
            Route::get('/{id}/print-synthe', 'Sale\ProjectQuotationController@printSynthe')->name('ProjectQuotation.printSynthe');
            Route::get('/{id}/printExtraContent', 'Sale\ProjectQuotationController@printExtraContent')->name('ProjectQuotation.printExtraContent');
            Route::get('/exportQuotationTemplate', 'Sale\ProjectQuotationController@exportQuotationTemplate')->name('ProjectQuotation.exportQuotationTemplate');
            Route::get('/printQuotationTemplate', 'Sale\ProjectQuotationController@printQuotationTemplate')->name('ProjectQuotation.printQuotationTemplate');
        });

        Route::group(['prefix' => 'firm-quotations'], function () {
            Route::get('/', 'Sale\Firm\FirmQuotationController@index')->name('firmQuotation.index');
            Route::get('/searchData', 'Sale\Firm\FirmQuotationController@searchData')->name('firmQuotation.searchData');
            Route::get('/create', 'Sale\Firm\FirmQuotationController@create')->name('firmQuotation.create')->middleware('checkPermission:Thêm báo giá', 'checkDueConfigs');
            Route::post('/', 'Sale\Firm\FirmQuotationController@store')->name('firmQuotation.store')->middleware('checkPermission:Thêm báo giá', 'checkDueConfigs');
            Route::get('/{id}/show', 'Sale\Firm\FirmQuotationController@show')->name('firmQuotation.show');
            Route::get('/{id}/edit', 'Sale\Firm\FirmQuotationController@edit')->name('firmQuotation.edit');
            Route::get('/{id}/delete', 'Sale\Firm\FirmQuotationController@delete')->name('firmQuotation.delete');
            Route::post('/{id}/deleteFile', 'Sale\Firm\FirmQuotationController@deleteFile')->name('firmQuotation.deleteFile');
            Route::post('/{id}/updateFile', 'Sale\Firm\FirmQuotationController@updateFile')->name('firmQuotation.updateFile');
            Route::post('/{id}', 'Sale\Firm\FirmQuotationController@update')->name('firmQuotation.update')->middleware('checkDueConfigs');
            Route::get('/{id}/print', 'Sale\Firm\FirmQuotationController@print')->name('firmQuotation.print');
            Route::get('/{id}/getDataForCopy', 'Sale\Firm\FirmQuotationController@getDataForCopy')->name('firmQuotation.getDataForCopy');
            Route::get('/{id}/getDataForContract', 'Sale\Firm\FirmQuotationController@getDataForContract')->name('firmQuotation.getDataForContract');
            Route::get('/{id}/print-synthe', 'Sale\Firm\FirmQuotationController@printSynthe')->name('firmQuotation.printSynthe');
            Route::post('/{id}/registerCustomer', 'Sale\Firm\FirmQuotationController@registerCustomer')->name('firmQuotation.registerCustomer')->middleware('checkPermission:Thêm báo giá');
            Route::get('/{id}/registerCustomerInfo', 'Sale\Firm\FirmQuotationController@registerCustomerInfo')->name('firmQuotation.registerCustomerInfo')->middleware('checkPermission:Thêm báo giá');
            Route::get('/{id}/excel', 'Sale\Firm\FirmQuotationController@exportExcel')->name('firmQuotation.exportExcel')->middleware('checkPermission:Xuất Excel báo giá');

        });

        Route::group(['prefix' => 'project_analysis', 'middleware' => 'checkPermission:Tạo phân tích dự án'], function () {
            Route::get('/', 'Sale\ProjectAnalysisController@index')->name('ProjectAnalysis.index');
            Route::get('/{id}/show', 'Sale\ProjectAnalysisController@show')->name('ProjectAnalysis.show');
            Route::get('/{id}/print', 'Sale\ProjectAnalysisController@print')->name('ProjectAnalysis.print');
            Route::get('/create', 'Sale\ProjectAnalysisController@create')->name('ProjectAnalysis.create');
            Route::post('/', 'Sale\ProjectAnalysisController@store')->name('ProjectAnalysis.store');
            Route::get('/{id}/edit', 'Sale\ProjectAnalysisController@edit')->name('ProjectAnalysis.edit');
            Route::get('/{id}/delete', 'Sale\ProjectAnalysisController@delete')->name('ProjectAnalysis.delete');
            Route::post('/{id}', 'Sale\ProjectAnalysisController@update')->name('ProjectAnalysis.update');
            Route::get('/searchData', 'Sale\ProjectAnalysisController@searchData')->name('ProjectAnalysis.searchData');
            Route::get('/{id}/print', 'Sale\ProjectAnalysisController@print')->name('ProjectAnalysis.print');
            Route::post('/{id}/changeValidApprover', 'Sale\ProjectAnalysisController@changeValidApprover')->name('ProjectAnalysis.changeValidApprover');
            Route::post('/{id}/approve', 'Sale\ProjectAnalysisController@approve')->name('ProjectAnalysis.approve');
        });

        Route::group(['prefix' => 'project_contracts'], function () {
            Route::get('/', 'Sale\ProjectContractsController@index')->name('projectContracts.index');
            Route::get('/searchData', 'Sale\ProjectContractsController@searchData')->name('projectContracts.searchData');
            Route::get('/create', 'Sale\ProjectContractsController@create')->name('projectContracts.create');
            Route::post('/', 'Sale\ProjectContractsController@store')->name('projectContracts.store');
            Route::get('/{id}', 'Sale\ProjectContractsController@show')->name('projectContracts.show');
            Route::get('/{id}/edit', 'Sale\ProjectContractsController@edit')->name('projectContracts.edit');
            Route::post('/{id}', 'Sale\ProjectContractsController@update')->name('projectContracts.update');
            Route::get('/{id}/delete', 'Sale\ProjectContractsController@delete')->name('projectContracts.delete');
            Route::get('/{id}/validApprove', 'Sale\ProjectContractsController@validApprove')->name('projectContracts.validApprove');
            Route::post('/{id}/approve', 'Sale\ProjectContractsController@approve')->name('projectContracts.approve');
            Route::get('/{id}/print', 'Sale\ProjectContractsController@print')->name('projectContracts.print');
            Route::get('/{id}/printExtraProduct', 'Sale\ProjectContractsController@printExtraProduct')->name('projectContracts.printExtraProduct');
            Route::get('/{id}/printExtraOther', 'Sale\ProjectContractsController@printExtraOther')->name('projectContracts.printExtraOther');
            Route::get('/{id}/exportExtraProduct', 'Sale\ProjectContractsController@exportExtraProduct')->name('projectContracts.exportExtraProduct');
            Route::get('/{id}/exportExtraOther', 'Sale\ProjectContractsController@exportExtraOther')->name('projectContracts.exportExtraOther');
            Route::get('/{id}/getDataForWarehouseExport', 'Sale\ProjectContractsController@getDataForWarehouseExport')->name('projectContracts.getDataForWarehouseExport');
            Route::get('/{id}/getDataForWarehousePrepick', 'Sale\ProjectContractsController@getDataForWarehousePrepick')->name('projectContracts.getDataForWarehousePrepick');
            Route::get('/{id}/getDataForBillIncomeRequest', 'Sale\ProjectContractsController@getDataForBillIncomeRequest')->name('projectContracts.getDataForBillIncomeRequest');
            Route::get('/{id}/getDataForBillPaymentRequest', 'Sale\ProjectContractsController@getDataForBillPaymentRequest')->name('projectContracts.getDataForBillIncomeRequest');
            Route::get('/{id}/getDataForBillAdjustDeptRequest', 'Sale\ProjectContractsController@getDataForBillAdjustDeptRequest');
            Route::get('/{id}/getDataForBorrowSell', 'Sale\ProjectContractsController@getDataForBorrowSell')->name('projectContracts.getDataForBorrowSell');
            Route::get('/{id}/getDataForServiceExport', 'Sale\ProjectContractsController@getDataForServiceExport')->name('projectContracts.getDataForServiceExport');
        });

        Route::group(['prefix' => 'firm-contracts'], function () {
            Route::get('/', 'Sale\Firm\FirmContractController@index')->name('firmContract.index');
            Route::get('/searchData', 'Sale\Firm\FirmContractController@searchData')->name('firmContract.searchData');
            Route::get('/getExportForAssembly', 'Sale\Firm\FirmContractController@getExportForAssembly')->name('firmContract.getExportForAssembly');
            Route::get('/create', 'Sale\Firm\FirmContractController@create')->name('firmContract.create')->middleware('checkDueConfigs');
            Route::post('/', 'Sale\Firm\FirmContractController@store')->name('firmContract.store')->middleware('checkDueConfigs');
            Route::get('/{id}', 'Sale\Firm\FirmContractController@show')->name('firmContract.show');
            Route::get('/{id}/edit', 'Sale\Firm\FirmContractController@edit')->name('firmContract.edit');
            Route::get('/{id}/close', 'Sale\Firm\FirmContractController@close')->name('firmContract.close');
            Route::post('/{id}/cancelApprove', 'Sale\Firm\FirmContractController@cancelApprove')->name('firmContract.cancelApprove');
            Route::post('/{id}', 'Sale\Firm\FirmContractController@update')->name('firmContract.update')->middleware('checkDueConfigs');
            Route::get('/{id}/delete', 'Sale\Firm\FirmContractController@delete')->name('firmContract.delete');
            Route::post('/{id}/deleteFile', 'Sale\Firm\FirmContractController@deleteFile')->name('firmContract.deleteFile');
            Route::post('/{id}/updateFile', 'Sale\Firm\FirmContractController@updateFile')->name('firmContract.updateFile');
            Route::get('/{id}/support-accounting', 'Sale\Firm\FirmContractController@supportAccounting')->name('firmContract.supportAccounting');
            Route::post('/{id}/approve', 'Sale\Firm\FirmContractController@approve')->name('firmContract.approve');
            Route::get('/{id}/print', 'Sale\Firm\FirmContractController@print')->name('firmContract.print');
            Route::get('/{id}/printExtraProduct', 'Sale\Firm\FirmContractController@printExtraProduct')->name('firmContract.printExtraProduct');
            Route::get('/{id}/printExtraOther', 'Sale\Firm\FirmContractController@printExtraOther')->name('firmContract.printExtraOther');
            Route::get('/{id}/exportExtraProduct', 'Sale\Firm\FirmContractController@exportExtraProduct')->name('firmContract.exportExtraProduct');
            Route::get('/{id}/exportExtraOther', 'Sale\Firm\FirmContractController@exportExtraOther')->name('firmContract.exportExtraOther');
            Route::get('/{id}/getDataForWarehouseExport', 'Sale\Firm\FirmContractController@getDataForWarehouseExport')->name('firmContract.getDataForWarehouseExport');
            Route::get('/{id}/getDataForWarehousePrepick', 'Sale\Firm\FirmContractController@getDataForWarehousePrepick')->name('firmContract.getDataForWarehousePrepick');
            Route::get('/{id}/getDataForBillIncomeRequest', 'Sale\Firm\FirmContractController@getDataForBillIncomeRequest')->name('firmContract.getDataForBillIncomeRequest');
            Route::get('/{id}/getDataForBillPaymentRequest', 'Sale\Firm\FirmContractController@getDataForBillPaymentRequest')->name('firmContract.getDataForBillIncomeRequest');
            Route::get('/{id}/getDataForBillAdjustDeptRequest', 'Sale\Firm\FirmContractController@getDataForBillAdjustDeptRequest');
            Route::get('/{id}/getDataForBorrowSell', 'Sale\Firm\FirmContractController@getDataForBorrowSell')->name('firmContract.getDataForBorrowSell');
            Route::get('/{id}/getDataForServiceExport', 'Sale\Firm\FirmContractController@getDataForServiceExport')->name('firmContract.getDataForServiceExport');
            Route::get('/{id}/getExportSummary', 'Sale\Firm\FirmContractController@getExportSummary')->name('firmContract.getExportSummary');
            Route::get('/{id}/getDataForPrincipleOrder', 'Sale\Firm\FirmContractController@getDataForPrincipleOrder')->name('firmContract.getDataForPrincipleOrder');
            Route::get('/{id}/getDataForFirmContractProduct', 'Sale\Firm\FirmContractController@getDataForFirmContractProduct')->name('firmContract.getDataForFirmContractProduct');
            Route::get('/{id}/paymentManage', 'Sale\Firm\FirmContractController@paymentManage')->name('firmContract.paymentManage');
            Route::get('/{id}/printAccounting', 'Sale\Firm\FirmContractController@printAccounting')->name('firmContract.printAccounting');
            Route::get('/{id}/printShortAccounting', 'Sale\Firm\FirmContractController@printShortAccounting')->name('firmContract.printShortAccounting');
            Route::post('/{id}/updateDocuments', 'Sale\Firm\FirmContractController@updateDocuments')->name('firmContract.updateDocuments');
            Route::get('/{id}/print-acceptance-delivery-report', 'Sale\Firm\FirmContractController@printAcceptanceDeliveryReport')->name('firmContract.printAcceptanceDeliveryReport');
            Route::get('/{id}/getDataAssignOther', 'Sale\Firm\FirmContractController@getDataAssignOther')->name('firmContract.getDataAssignOther');
            Route::post('/{id}/extend', 'Sale\Firm\FirmContractController@extend')->name('firmContract.extend');
            Route::get('/export/exportList', 'Sale\Firm\FirmContractController@exportList')->name('firmContract.exportList');
        });

        Route::group(['prefix' => 'zt-firm-contracts'], function () {
            Route::get('/', 'Sale\Firm\ZtecFirmContractController@index')->name('zt.firmContract.index');
            Route::get('/searchData', 'Sale\Firm\ZtecFirmContractController@searchData')->name('zt.firmContract.searchData');
            Route::get('/getExportForAssembly', 'Sale\Firm\ZtecFirmContractController@getExportForAssembly')->name('zt.firmContract.getExportForAssembly');
            Route::get('/create', 'Sale\Firm\ZtecFirmContractController@create')->name('zt.firmContract.create')->middleware('checkDueConfigs');
            Route::post('/', 'Sale\Firm\ZtecFirmContractController@store')->name('zt.firmContract.store')->middleware('checkDueConfigs');
            Route::get('/{id}', 'Sale\Firm\ZtecFirmContractController@show')->name('zt.firmContract.show');
            Route::get('/{id}/edit', 'Sale\Firm\ZtecFirmContractController@edit')->name('zt.firmContract.edit');
            Route::post('/{id}', 'Sale\Firm\ZtecFirmContractController@update')->name('zt.firmContract.update')->middleware('checkDueConfigs');
            Route::get('/{id}/delete', 'Sale\Firm\ZtecFirmContractController@delete')->name('zt.firmContract.delete');
            Route::post('/{id}/deleteFile', 'Sale\Firm\ZtecFirmContractController@deleteFile')->name('zt.firmContract.deleteFile');
            Route::post('/{id}/updateFile', 'Sale\Firm\ZtecFirmContractController@updateFile')->name('zt.firmContract.updateFile');
            Route::get('/{id}/support-accounting', 'Sale\Firm\ZtecFirmContractController@supportAccounting')->name('zt.firmContract.supportAccounting');
            Route::post('/{id}/approve', 'Sale\Firm\ZtecFirmContractController@approve')->name('zt.firmContract.approve');
            Route::get('/{id}/print', 'Sale\Firm\ZtecFirmContractController@print')->name('zt.firmContract.print');
            Route::get('/{id}/printExtraProduct', 'Sale\Firm\ZtecFirmContractController@printExtraProduct')->name('zt.firmContract.printExtraProduct');
            Route::get('/{id}/printExtraOther', 'Sale\Firm\ZtecFirmContractController@printExtraOther')->name('zt.firmContract.printExtraOther');
            Route::get('/{id}/exportExtraProduct', 'Sale\Firm\ZtecFirmContractController@exportExtraProduct')->name('zt.firmContract.exportExtraProduct');
            Route::get('/{id}/exportExtraOther', 'Sale\Firm\ZtecFirmContractController@exportExtraOther')->name('zt.firmContract.exportExtraOther');
            Route::get('/{id}/getDataForWarehouseExport', 'Sale\Firm\ZtecFirmContractController@getDataForWarehouseExport')->name('zt.firmContract.getDataForWarehouseExport');
            Route::get('/{id}/getDataForWarehousePrepick', 'Sale\Firm\ZtecFirmContractController@getDataForWarehousePrepick')->name('zt.firmContract.getDataForWarehousePrepick');
            Route::get('/{id}/getDataForBillIncomeRequest', 'Sale\Firm\ZtecFirmContractController@getDataForBillIncomeRequest')->name('zt.firmContract.getDataForBillIncomeRequest');
            Route::get('/{id}/getDataForBillPaymentRequest', 'Sale\Firm\ZtecFirmContractController@getDataForBillPaymentRequest')->name('zt.firmContract.getDataForBillIncomeRequest');
            Route::get('/{id}/getDataForBillAdjustDeptRequest', 'Sale\Firm\ZtecFirmContractController@getDataForBillAdjustDeptRequest');
            Route::get('/{id}/getDataForBorrowSell', 'Sale\Firm\ZtecFirmContractController@getDataForBorrowSell')->name('zt.firmContract.getDataForBorrowSell');
            Route::get('/{id}/getDataForServiceExport', 'Sale\Firm\ZtecFirmContractController@getDataForServiceExport')->name('zt.firmContract.getDataForServiceExport');
            Route::get('/{id}/getExportSummary', 'Sale\Firm\ZtecFirmContractController@getExportSummary')->name('zt.firmContract.getExportSummary');
            Route::get('/{id}/getDataForPrincipleOrder', 'Sale\Firm\ZtecFirmContractController@getDataForPrincipleOrder')->name('zt.firmContract.getDataForPrincipleOrder');
            Route::get('/{id}/getDataForFirmContractProduct', 'Sale\Firm\ZtecFirmContractController@getDataForFirmContractProduct')->name('zt.firmContract.getDataForFirmContractProduct');
            Route::get('/{id}/paymentManage', 'Sale\Firm\ZtecFirmContractController@paymentManage')->name('zt.firmContract.paymentManage');
            Route::get('/{id}/printAccounting', 'Sale\Firm\ZtecFirmContractController@printAccounting')->name('zt.firmContract.printAccounting');
            Route::get('/{id}/printShortAccounting', 'Sale\Firm\ZtecFirmContractController@printShortAccounting')->name('zt.firmContract.printShortAccounting');
            Route::post('/{id}/updateDocuments', 'Sale\Firm\ZtecFirmContractController@updateDocuments')->name('zt.firmContract.updateDocuments');
            Route::get('/{id}/print-acceptance-delivery-report', 'Sale\Firm\ZtecFirmContractController@printAcceptanceDeliveryReport')->name('zt.firmContract.printAcceptanceDeliveryReport');
            Route::get('/{id}/getDataAssignOther', 'Sale\Firm\ZtecFirmContractController@getDataAssignOther')->name('zt.firmContract.getDataAssignOther');
            Route::post('/{id}/extend', 'Sale\Firm\ZtecFirmContractController@extend')->name('zt.firmContract.extend');
        });

        Route::group(['prefix' => 'firm-contracts-addition-annexes'], function () {
            Route::get('/', 'Sale\Firm\FirmContractAdditionAnnexesController@index')->name('firmContractAdditionAnnexes.index');
            Route::get('/searchData', 'Sale\Firm\FirmContractAdditionAnnexesController@searchData')->name('firmContractAdditionAnnexes.searchData');
            Route::get('/create', 'Sale\Firm\FirmContractAdditionAnnexesController@create')->name('firmContractAdditionAnnexes.create');
            Route::post('/', 'Sale\Firm\FirmContractAdditionAnnexesController@store')->name('firmContractAdditionAnnexes.store');
            Route::get('/{id}', 'Sale\Firm\FirmContractAdditionAnnexesController@show')->name('firmContractAdditionAnnexes.show');
            Route::get('/{id}/edit', 'Sale\Firm\FirmContractAdditionAnnexesController@edit')->name('firmContractAdditionAnnexes.edit');
            Route::post('/{id}', 'Sale\Firm\FirmContractAdditionAnnexesController@update')->name('firmContractAdditionAnnexes.update');
            Route::get('/{id}/delete', 'Sale\Firm\FirmContractAdditionAnnexesController@delete')->name('firmContractAdditionAnnexes.delete');
            Route::get('/{id}/support-accounting', 'Sale\Firm\FirmContractAdditionAnnexesController@supportAccounting')->name('firmContractAdditionAnnexes.supportAccounting');
            Route::post('/{id}/approve', 'Sale\Firm\FirmContractAdditionAnnexesController@approve')->name('firmContractAdditionAnnexes.approve');
            Route::get('/{id}/print-acceptance-delivery-report', 'Sale\Firm\FirmContractAdditionAnnexesController@printAcceptanceDeliveryReport')->name('firmContractAdditionAnnexes.printAcceptanceDeliveryReport');
            Route::get('/export/exportList', 'Sale\Firm\FirmContractAdditionAnnexesController@exportList')->name('firmContractAdditionAnnexes.exportList');
        });

        Route::group(['prefix' => 'zt-firm-contracts-addition-annexes'], function () {
            Route::get('/', 'Sale\Firm\ZTFirmContractAdditionAnnexesController@index')->name('zt.firmContractAdditionAnnexes.index');
            Route::get('/searchData', 'Sale\Firm\ZTFirmContractAdditionAnnexesController@searchData')->name('zt.firmContractAdditionAnnexes.searchData');
            Route::get('/create', 'Sale\Firm\ZTFirmContractAdditionAnnexesController@create')->name('zt.firmContractAdditionAnnexes.create');
            Route::post('/', 'Sale\Firm\ZTFirmContractAdditionAnnexesController@store')->name('zt.firmContractAdditionAnnexes.store');
            Route::get('/{id}', 'Sale\Firm\ZTFirmContractAdditionAnnexesController@show')->name('zt.firmContractAdditionAnnexes.show');
            Route::get('/{id}/edit', 'Sale\Firm\ZTFirmContractAdditionAnnexesController@edit')->name('zt.firmContractAdditionAnnexes.edit');
            Route::post('/{id}', 'Sale\Firm\ZTFirmContractAdditionAnnexesController@update')->name('zt.firmContractAdditionAnnexes.update');
            Route::get('/{id}/delete', 'Sale\Firm\ZTFirmContractAdditionAnnexesController@delete')->name('zt.firmContractAdditionAnnexes.delete');
            Route::get('/{id}/support-accounting', 'Sale\Firm\ZTFirmContractAdditionAnnexesController@supportAccounting')->name('zt.firmContractAdditionAnnexes.supportAccounting');
            Route::post('/{id}/approve', 'Sale\Firm\ZTFirmContractAdditionAnnexesController@approve')->name('zt.firmContractAdditionAnnexes.approve');
            Route::get('/{id}/print-acceptance-delivery-report', 'Sale\Firm\ZTFirmContractAdditionAnnexesController@printAcceptanceDeliveryReport')->name('zt.firmContractAdditionAnnexes.printAcceptanceDeliveryReport');
        });

        Route::group(['prefix' => 'firm-contracts-annexes'], function () {
            Route::get('/', 'Sale\Firm\FirmContractAnnexesController@index')->name('firmContractAnnexes.index');
            Route::get('/searchData', 'Sale\Firm\FirmContractAnnexesController@searchData')->name('firmContractAnnexes.searchData');
            Route::get('/create', 'Sale\Firm\FirmContractAnnexesController@create')->name('firmContractAnnexes.create');
            Route::post('/', 'Sale\Firm\FirmContractAnnexesController@store')->name('firmContractAnnexes.store');
            Route::get('/{id}', 'Sale\Firm\FirmContractAnnexesController@show')->name('firmContractAnnexes.show');
            Route::get('/{id}/edit', 'Sale\Firm\FirmContractAnnexesController@edit')->name('firmContractAnnexes.edit');
            Route::post('/{id}', 'Sale\Firm\FirmContractAnnexesController@update')->name('firmContractAnnexes.update');
            Route::post('/{id}/approve', 'Sale\Firm\FirmContractAnnexesController@approve')->name('firmContractAnnexes.approve');
            Route::get('/{id}/delete', 'Sale\Firm\FirmContractAnnexesController@delete')->name('firmContractAnnexes.delete');
            Route::get('/export/exportList', 'Sale\Firm\FirmContractAnnexesController@exportList')->name('firmContractAnnexes.exportList');
        });

        Route::group(['prefix' => 'zt-firm-contracts-annexes'], function () {
            Route::get('/', 'Sale\Firm\ZtecFirmContractAnnexesController@index')->name('zt.firmContractAnnexes.index');
            Route::get('/searchData', 'Sale\Firm\ZtecFirmContractAnnexesController@searchData')->name('zt.firmContractAnnexes.searchData');
            Route::get('/create', 'Sale\Firm\ZtecFirmContractAnnexesController@create')->name('zt.firmContractAnnexes.create');
            Route::post('/', 'Sale\Firm\ZtecFirmContractAnnexesController@store')->name('zt.firmContractAnnexes.store');
            Route::get('/{id}', 'Sale\Firm\ZtecFirmContractAnnexesController@show')->name('zt.firmContractAnnexes.show');
            Route::get('/{id}/edit', 'Sale\Firm\ZtecFirmContractAnnexesController@edit')->name('zt.firmContractAnnexes.edit');
            Route::post('/{id}', 'Sale\Firm\ZtecFirmContractAnnexesController@update')->name('zt.firmContractAnnexes.update');
            Route::post('/{id}/approve', 'Sale\Firm\ZtecFirmContractAnnexesController@approve')->name('zt.firmContractAnnexes.approve');
            Route::get('/{id}/delete', 'Sale\Firm\ZtecFirmContractAnnexesController@delete')->name('zt.firmContractAnnexes.delete');
        });

        Route::group(['prefix' => 'principle-contracts'], function () {
            Route::get('/create', 'Sale\Firm\PrincipleContractController@create')->name('principleContract.create');
            Route::post('/', 'Sale\Firm\PrincipleContractController@store')->name('principleContract.store');
            Route::get('/{id}', 'Sale\Firm\PrincipleContractController@show')->name('principleContract.show');
            Route::get('/{id}/edit', 'Sale\Firm\PrincipleContractController@edit')->name('principleContract.edit');
            Route::post('/{id}', 'Sale\Firm\PrincipleContractController@update')->name('principleContract.update');
            Route::get('/{id}/support-accounting', 'Sale\Firm\PrincipleContractController@supportAccounting')->name('principleContract.supportAccounting');
            Route::post('/{id}/approve', 'Sale\Firm\PrincipleContractController@approve')->name('principleContract.approve');
            Route::post('/{id}/deny-approve', 'Sale\Firm\PrincipleContractController@denyApprove')->name('principleContract.denyApprove');
            Route::post('/{id}/deny-extend', 'Sale\Firm\PrincipleContractController@denyExtend')->name('principleContract.denyExtend');
            Route::post('/{id}/approvedExtend', 'Sale\Firm\PrincipleContractController@approvedExtend')->name('principleContract.approvedExtend');
            Route::post('/{id}/deleteFile', 'Sale\Firm\PrincipleContractController@deleteFile')->name('principleContract.deleteFile');
        });

        Route::group(['prefix' => 'zt-principle-contracts'], function () {
            Route::get('/create', 'Sale\Firm\ZtPrincipleContractController@create')->name('zt.principleContract.create');
            Route::post('/', 'Sale\Firm\ZtPrincipleContractController@store')->name('zt.principleContract.store');
            Route::get('/{id}', 'Sale\Firm\ZtPrincipleContractController@show')->name('zt.principleContract.show');
            Route::get('/{id}/edit', 'Sale\Firm\ZtPrincipleContractController@edit')->name('zt.principleContract.edit');
            Route::post('/{id}', 'Sale\Firm\ZtPrincipleContractController@update')->name('zt.principleContract.update');
            Route::get('/{id}/support-accounting', 'Sale\Firm\ZtPrincipleContractController@supportAccounting')->name('zt.principleContract.supportAccounting');
            Route::post('/{id}/approve', 'Sale\Firm\ZtPrincipleContractController@approve')->name('zt.principleContract.approve');
            Route::post('/{id}/deny-approve', 'Sale\Firm\ZtPrincipleContractController@denyApprove')->name('zt.principleContract.denyApprove');
            Route::post('/{id}/deny-extend', 'Sale\Firm\ZtPrincipleContractController@denyExtend')->name('zt.principleContract.denyExtend');
            Route::post('/{id}/approvedExtend', 'Sale\Firm\ZtPrincipleContractController@approvedExtend')->name('zt.principleContract.approvedExtend');
            Route::post('/{id}/deleteFile', 'Sale\Firm\ZtPrincipleContractController@deleteFile')->name('zt.principleContract.deleteFile');
            Route::post('/{id}/updateCollaborators', 'Sale\Firm\ZtPrincipleContractController@updateCollaborators')->name('zt.principleContract.updateCollaborators');
        });

        Route::group(['prefix' => 'principle-orders'], function () {
            Route::get('/create', 'Sale\Firm\PrincipleOrderController@create')->name('principleOrder.create');
            Route::post('/', 'Sale\Firm\PrincipleOrderController@store')->name('principleOrder.store');
            Route::get('/{id}', 'Sale\Firm\PrincipleOrderController@show')->name('principleOrder.show');
            Route::get('/{id}/edit', 'Sale\Firm\PrincipleOrderController@edit')->name('principleOrder.edit');
            Route::post('/{id}', 'Sale\Firm\PrincipleOrderController@update')->name('principleOrder.update');
            Route::get('/{id}/support-accounting', 'Sale\Firm\PrincipleOrderController@supportAccounting')->name('principleOrder.supportAccounting');
        });


        Route::group(['prefix' => 'zt-principle-orders'], function () {
            Route::get('/create', 'Sale\Firm\ZtecPrincipleOrderController@create')->name('zt.principleOrder.create');
            Route::post('/', 'Sale\Firm\ZtecPrincipleOrderController@store')->name('zt.principleOrder.store');
            Route::get('/{id}', 'Sale\Firm\ZtecPrincipleOrderController@show')->name('zt.principleOrder.show');
            Route::get('/{id}/edit', 'Sale\Firm\ZtecPrincipleOrderController@edit')->name('zt.principleOrder.edit');
            Route::post('/{id}', 'Sale\Firm\ZtecPrincipleOrderController@update')->name('zt.principleOrder.update');
            Route::get('/{id}/support-accounting', 'Sale\Firm\ZtecPrincipleOrderController@supportAccounting')->name('zt.principleOrder.supportAccounting');
            Route::get('/{id}/getDataForPrincipleOrder', 'Sale\Firm\ZtecPrincipleOrderController@getDataForPrincipleOrder')->name('zt.principleOrder.getDataForPrincipleOrder');
            Route::post('/{id}/deleteFile', 'Sale\Firm\ZtecPrincipleOrderController@deleteFile')->name('zt.principleOrder.deleteFile');
            Route::get('/{id}/print', 'Sale\Firm\ZtecPrincipleOrderController@print')->name('zt.principleOrder.print');
        });

        // Lập yêu cầu thiết kế
        Route::group(['prefix' => 'zt-design-requirements'], function () {
            Route::get('/', 'Sale\Firm\ZtecDesignRequirementController@index')->name('zt.designRequirement.index');
            Route::get('/searchData', 'Sale\Firm\ZtecDesignRequirementController@searchData')->name('zt.designRequirement.searchData');
            Route::get('/create', 'Sale\Firm\ZtecDesignRequirementController@create')->name('zt.designRequirement.create');
            Route::get('/exportList', 'Sale\Firm\ZtecDesignRequirementController@exportList')->name('zt.designRequirement.exportList');
            Route::get('/printList', 'Sale\Firm\ZtecDesignRequirementController@printList')->name('zt.designRequirement.printList');
            Route::post('/', 'Sale\Firm\ZtecDesignRequirementController@store')->name('zt.designRequirement.store');
            Route::get('/{id}', 'Sale\Firm\ZtecDesignRequirementController@show')->name('zt.designRequirement.show');
            Route::get('/{id}/edit', 'Sale\Firm\ZtecDesignRequirementController@edit')->name('zt.designRequirement.edit');
            Route::post('/{id}', 'Sale\Firm\ZtecDesignRequirementController@update')->name('zt.designRequirement.update');
            Route::get('/{id}/support-accounting', 'Sale\Firm\ZtecDesignRequirementController@supportAccounting')->name('zt.designRequirement.supportAccounting');
            Route::get('/{id}/delete', 'Sale\Firm\ZtecDesignRequirementController@delete')->name('zt.designRequirement.delete');
            Route::post('/{id}/reject', 'Sale\Firm\ZtecDesignRequirementController@reject')->name('zt.designRequirement.reject');
            Route::get('/{id}/confirm', 'Sale\Firm\ZtecDesignRequirementController@confirm')->name('zt.designRequirement.confirm');
            Route::post('/{id}/complete', 'Sale\Firm\ZtecDesignRequirementController@complete')->name('zt.designRequirement.complete');
            // Route::post('/{id}/deny-approve', 'Sale\Firm\ZtecDesignRequirementController@denyApprove')->name('zt.designRequirement.denyApprove');
            // Route::post('/{id}/deny-extend', 'Sale\Firm\ZtecDesignRequirementController@denyExtend')->name('zt.designRequirement.denyExtend');
            // Route::post('/{id}/approvedExtend', 'Sale\Firm\ZtecDesignRequirementController@approvedExtend')->name('zt.designRequirement.approvedExtend');
            Route::post('/{id}/deleteFile', 'Sale\Firm\ZtecDesignRequirementController@deleteFile')->name('zt.designRequirement.deleteFile');
            Route::get('/{id}/getDataForPrincipleOrder', 'Sale\Firm\ZtecDesignRequirementController@getDataForPrincipleOrder')->name('zt.designRequirement.getDataForPrincipleOrder');
        });

        // Lập yêu cầu sản xuất
        Route::group(['prefix' => 'zt-manufacture-requirements'], function () {
            Route::get('/', 'Sale\Firm\ZtecManufactureRequirementController@index')->name('zt.manufactureRequirement.index');
            Route::get('/searchData', 'Sale\Firm\ZtecManufactureRequirementController@searchData')->name('zt.manufactureRequirement.searchData');
            Route::get('/create', 'Sale\Firm\ZtecManufactureRequirementController@create')->name('zt.manufactureRequirement.create');
            Route::get('/exportList', 'Sale\Firm\ZtecManufactureRequirementController@exportList')->name('zt.manufactureRequirement.exportList');
            Route::get('/printList', 'Sale\Firm\ZtecManufactureRequirementController@printList')->name('zt.manufactureRequirement.printList');
            Route::post('/', 'Sale\Firm\ZtecManufactureRequirementController@store')->name('zt.manufactureRequirement.store');
            Route::get('/{id}', 'Sale\Firm\ZtecManufactureRequirementController@show')->name('zt.manufactureRequirement.show');
            Route::get('/{id}/edit', 'Sale\Firm\ZtecManufactureRequirementController@edit')->name('zt.manufactureRequirement.edit');
            Route::post('/{id}', 'Sale\Firm\ZtecManufactureRequirementController@update')->name('zt.manufactureRequirement.update');
            Route::get('/{id}/support-accounting', 'Sale\Firm\ZtecManufactureRequirementController@supportAccounting')->name('zt.manufactureRequirement.supportAccounting');
            Route::get('/{id}/getDataForImport', 'Sale\Firm\ZtecManufactureRequirementController@getDataForImport')->name('zt.manufactureRequirement.getDataForImport');
            Route::get('/{id}/getDataForImport', 'Sale\Firm\ZtecManufactureRequirementController@getDataForImport')->name('zt.manufactureRequirement.getDataForImport');
            Route::get('/{id}/delete', 'Sale\Firm\ZtecManufactureRequirementController@delete')->name('zt.manufactureRequirement.delete');

            Route::post('/{id}/reject', 'Sale\Firm\ZtecManufactureRequirementController@reject')->name('zt.manufactureRequirement.reject');
            Route::get('/{id}/confirm', 'Sale\Firm\ZtecManufactureRequirementController@confirm')->name('zt.manufactureRequirement.confirm');
            Route::post('/{id}/complete', 'Sale\Firm\ZtecManufactureRequirementController@complete')->name('zt.manufactureRequirement.complete');
            // Route::post('/{id}/deny-approve', 'Sale\Firm\ZtecManufactureRequirementController@denyApprove')->name('zt.manufactureRequirement.denyApprove');
            // Route::post('/{id}/deny-extend', 'Sale\Firm\ZtecManufactureRequirementController@denyExtend')->name('zt.manufactureRequirement.denyExtend');
            // Route::post('/{id}/approvedExtend', 'Sale\Firm\ZtecManufactureRequirementController@approvedExtend')->name('zt.manufactureRequirement.approvedExtend');
            Route::post('/{id}/deleteFile', 'Sale\Firm\ZtecManufactureRequirementController@deleteFile')->name('zt.manufactureRequirement.deleteFile');
            Route::get('/{id}/print', 'Sale\Firm\ZtecManufactureRequirementController@print')->name('zt.manufactureRequirement.print');
        });

        Route::group(['prefix' => 'service_contracts'], function () {
            Route::get('/', 'Sale\ServiceContractController@index')->name('serviceContract.index');
            Route::get('/searchData', 'Sale\ServiceContractController@searchData')->name('serviceContract.searchData');
            Route::get('/create', 'Sale\ServiceContractController@create')->name('serviceContract.create')->middleware('checkPermission:Thêm hợp đồng');
            Route::post('/', 'Sale\ServiceContractController@store')->name('serviceContract.store')->middleware('checkPermission:Thêm hợp đồng');
            Route::put('/{id}', 'Sale\ServiceContractController@update')->name('serviceContract.update');
            Route::post('/{id}/accept', 'Sale\ServiceContractController@accept')->name('serviceContract.accept');
            Route::get('/{id}/delete', 'Sale\ServiceContractController@delete')->name('serviceContract.delete');
            Route::get('/{id}/show', 'Sale\ServiceContractController@show')->name('serviceContract.show');
            Route::get('/{id}/edit', 'Sale\ServiceContractController@edit')->name('serviceContract.edit');
            Route::get('/{id}/print', 'Sale\ServiceContractController@print')->name('serviceContract.print');
            Route::get('/{id}/printShortAccounting', 'Sale\ServiceContractController@printShortAccounting')->name('serviceContract.printShortAccounting');
            Route::get('/{id}/printAccounting', 'Sale\ServiceContractController@printAccounting')->name('serviceContract.printAccounting');
            Route::get('/{id}/print-checklist', 'Sale\ServiceContractController@printCheckList')->name('serviceContract.printCheckList');
            Route::get('/{id}/preview', 'Sale\ServiceContractController@preview')->name('serviceContract.preview');
            Route::post('/{id}/changeApprover', 'Sale\ServiceContractController@changeApprover')->name('serviceContract.changeApprover');
            Route::get('/{id}/requestApprove', 'Sale\ServiceContractController@requestApprove')->name('serviceContract.requestApprove');
            Route::get('/{id}/paymentManage', 'Sale\ServiceContractController@paymentManage')->name('serviceContract.paymentManage');
            Route::get('/{id}/quotations', 'Sale\ServiceContractController@getQuotations')->name('serviceContract.getQuotations');
            Route::get('/{id}/getDataForWarehouseExport', 'Sale\ServiceContractController@getDataForWarehouseExport')->name('serviceContract.getDataForWarehouseExport');
            Route::get('/{id}/getDataForWarehousePrepick', 'Sale\ServiceContractController@getDataForWarehousePrepick')->name('serviceContract.getDataForWarehousePrepick');
            Route::get('/{id}/getDataForServiceExport', 'Sale\ServiceContractController@getDataForServiceExport')->name('serviceContract.getDataForServiceExport');
            Route::get('/{id}/printAccounting', 'Sale\ServiceContractController@printAccounting')->name('serviceContract.printAccounting');
            Route::get('/{id}/exportAccounting', 'Sale\ServiceContractController@exportAccounting')->name('serviceContract.exportAccounting');
            Route::post('/{id}/changeValidApprover', 'Sale\ServiceContractController@changeValidApprover')->name('serviceContract.changeValidApprover');
            Route::post('/{id}/validApproveRequest', 'Sale\ServiceContractController@validApproveRequest')->name('serviceContract.validApproveRequest');
            Route::get('/{id}/validApprove', 'Sale\ServiceContractController@validApprove')->name('serviceContract.validApprove');
            Route::post('/{id}/validApproveAccept', 'Sale\ServiceContractController@validApproveAccept')->name('serviceContract.validApproveAccept');
            Route::post('/{id}/validApproveReject', 'Sale\ServiceContractController@validApproveReject')->name('serviceContract.validApproveReject');
            Route::post('/{id}/updateDocuments', 'Sale\ServiceContractController@updateDocuments')->name('serviceContract.updateDocuments');
            Route::get('/{id}/getDataForBillIncomeRequest', 'Sale\ServiceContractController@getDataForBillIncomeRequest')->name('serviceContract.getDataForBillIncomeRequest');
            Route::get('/{id}/getDataForBillPaymentRequest', 'Sale\ServiceContractController@getDataForBillPaymentRequest')->name('serviceContract.getDataForBillIncomeRequest');
            Route::get('/{id}/getDataForBillAdjustDeptRequest', 'Sale\ServiceContractController@getDataForBillAdjustDeptRequest');
            Route::get('/{id}/getDataForBorrowSell', 'Sale\ServiceContractController@getDataForBorrowSell')->name('serviceContract.getDataForBorrowSell');
            Route::get('/{id}/getDataForAdditionAnnex', 'Sale\ServiceContractController@getDataForAdditionAnnex')->name('serviceContract.getDataForAdditionAnnex');
            Route::get('/{id}/getDataForAnnex', 'Sale\ServiceContractController@getDataForAnnex')->name('serviceContract.getDataForAnnex');
            Route::get('/{id}/getExportSummary', 'Sale\ServiceContractController@getExportSummary')->name('serviceContract.getExportSummary');

            Route::get('/{id}/approve', 'Sale\ServiceContractController@approve')->name('serviceContract.approve');
            Route::post('/{id}/changeValidApprover2', 'Sale\ServiceContractController@changeValidApprover2')->name('serviceContract.changeValidApprover2');
            Route::post('/{id}/printExpectAccounting', 'Sale\ServiceContractController@printExpectAccounting')->name('serviceContract.printExpectAccounting');
            Route::post('/{id}/validApproveRequest2', 'Sale\ServiceContractController@validApproveRequest2')->name('serviceContract.validApproveRequest2');

        });

        Route::group(['prefix' => 'service-export-requests'], function () {
            Route::get('/', 'Sale\ServiceExportRequestController@index')->name('serviceExportRequest.index');
            Route::get('/searchData', 'Sale\ServiceExportRequestController@searchData')->name('serviceExportRequest.searchData');
            Route::get('/create', 'Sale\ServiceExportRequestController@create')->name('serviceExportRequest.create');
            Route::post('/', 'Sale\ServiceExportRequestController@store')->name('serviceExportRequest.store');
            Route::get('/{id}/edit', 'Sale\ServiceExportRequestController@edit')->name('serviceExportRequest.edit');
            Route::get('/{id}/show', 'Sale\ServiceExportRequestController@show')->name('serviceExportRequest.show');
            Route::post('/{id}', 'Sale\ServiceExportRequestController@update')->name('serviceExportRequest.update');
            Route::get('/{id}/delete', 'Sale\ServiceExportRequestController@delete')->name('serviceExportRequest.delete');
            Route::post('/{id}/approve', 'Sale\ServiceExportRequestController@approve')->name('serviceExportRequest.approve');
            Route::get('/{id}/getDataForServiceAccounting', 'Sale\ServiceExportRequestController@getDataForServiceAccounting')->name('serviceExportRequest.getDataForServiceAccounting');
        });

        Route::group(['prefix' => 'service-accounting-requests'], function () {
            Route::get('/', 'Sale\ServiceAccountingRequestController@index')->name('serviceAccountingRequest.index');
            Route::get('/searchData', 'Sale\ServiceAccountingRequestController@searchData')->name('serviceAccountingRequest.searchData');
            Route::get('/create', 'Sale\ServiceAccountingRequestController@create')->name('serviceAccountingRequest.create');
            Route::post('/', 'Sale\ServiceAccountingRequestController@store')->name('serviceAccountingRequest.store');
            Route::get('/{id}/edit', 'Sale\ServiceAccountingRequestController@edit')->name('serviceAccountingRequest.edit');
            Route::get('/{id}/show', 'Sale\ServiceAccountingRequestController@show')->name('serviceAccountingRequest.show');
            Route::post('/{id}', 'Sale\ServiceAccountingRequestController@update')->name('serviceAccountingRequest.update');
            Route::get('/{id}/delete', 'Sale\ServiceAccountingRequestController@delete')->name('serviceAccountingRequest.delete');
            Route::post('/{id}/reject', 'Sale\ServiceAccountingRequestController@reject')->name('serviceAccountingRequest.reject');
            Route::get('/{id}/getDataForServiceAccounting', 'Sale\ServiceAccountingRequestController@getDataForServiceAccounting')->name('serviceAccountingRequest.getDataForServiceAccounting');
        });

        Route::group(['prefix' => 'service-accounting'], function () {
            Route::get('/', 'Sale\ServiceAccountingController@index')->name('serviceAccounting.index');
            Route::get('/searchData', 'Sale\ServiceAccountingController@searchData')->name('serviceAccounting.searchData');
            Route::get('/create', 'Sale\ServiceAccountingController@create')->name('serviceAccounting.create');
            Route::post('/', 'Sale\ServiceAccountingController@store')->name('serviceAccounting.store');
            Route::get('/{id}/edit', 'Sale\ServiceAccountingController@edit')->name('serviceAccounting.edit');
            Route::get('/{id}/show', 'Sale\ServiceAccountingController@show')->name('serviceAccounting.show');
            Route::post('/{id}', 'Sale\ServiceAccountingController@update')->name('serviceAccounting.update');
            Route::get('/{id}/delete', 'Sale\ServiceAccountingController@delete')->name('serviceAccounting.delete');
        });

        Route::group(['prefix' => 'combo_categories'], function () {
            Route::get('/', 'Sale\ComboCategoryController@index')->name('comboCategory.index');
            Route::post('/', 'Sale\ComboCategoryController@store')->name('comboCategory.store')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/searchData', 'Sale\ComboCategoryController@searchData')->name('comboCategory.searchData');
            Route::post('/{id}', 'Sale\ComboCategoryController@update')->name('comboCategory.update')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/{id}/delete', 'Sale\ComboCategoryController@delete')->name('comboCategory.delete')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/create', 'Sale\ComboCategoryController@create')->name('comboCategory.create')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/{id}/edit', 'Sale\ComboCategoryController@edit')->name('comboCategory.edit')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/{id}/show', 'Sale\ComboCategoryController@show')->name('comboCategory.show');
            Route::get('/{id}/print', 'Sale\ComboCategoryController@print')->name('comboCategory.print');
            Route::get('/{id}/changeStatus', 'Sale\ComboCategoryController@changeStatus')->name('comboCategory.changeStatus');
            Route::post('/{id}/extend', 'Sale\ComboCategoryController@extend')->name('comboCategory.extend');
        });

        Route::group(['prefix' => 'new_combo_categories'], function () {
            Route::get('/getListDataForUse', 'Sale\NewComboCategoryController@getListDataForUse')->name('newComboCategory.getListDataForUse');
            Route::get('/{id}/getDataForUse', 'Sale\NewComboCategoryController@getDataForUse')->name('newComboCategory.getDataForUse');
            Route::get('/', 'Sale\NewComboCategoryController@index')->name('newComboCategory.index');
            Route::post('/', 'Sale\NewComboCategoryController@store')->name('newComboCategory.store')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/searchData', 'Sale\NewComboCategoryController@searchData')->name('newComboCategory.searchData');
            Route::post('/{id}', 'Sale\NewComboCategoryController@update')->name('newComboCategory.update')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/{id}/delete', 'Sale\NewComboCategoryController@delete')->name('newComboCategory.delete')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/create', 'Sale\NewComboCategoryController@create')->name('newComboCategory.create')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/{id}/edit', 'Sale\NewComboCategoryController@edit')->name('newComboCategory.edit')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/{id}/show', 'Sale\NewComboCategoryController@show')->name('newComboCategory.show');
            Route::get('/{id}/print', 'Sale\NewComboCategoryController@print')->name('newComboCategory.print');
            Route::get('/{id}/changeStatus', 'Sale\NewComboCategoryController@changeStatus')->name('newComboCategory.changeStatus');
            Route::post('/{id}/extend', 'Sale\NewComboCategoryController@extend')->name('newComboCategory.extend');
            Route::get('/{id}/getDataForCopy', 'Sale\NewComboCategoryController@getDataForCopy')->name('newComboCategory.getDataForCopy');
        });

        Route::group(['prefix' => 'promo_campaigns'], function() {
            Route::get('/', 'Sale\PromoCampaignsController@index')->name('promoCampaign.index');
            Route::post('/', 'Sale\PromoCampaignsController@store')->name('promoCampaign.store')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/searchData', 'Sale\PromoCampaignsController@searchData')->name('promoCampaign.searchData');
            Route::post('/checkPromoListProduct', 'Sale\PromoCampaignsController@checkPromoListProduct')->name('promoCampaign.checkPromoListProduct');
            Route::post('/{id}', 'Sale\PromoCampaignsController@update')->name('promoCampaign.update')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/{id}/delete', 'Sale\PromoCampaignsController@delete')->name('promoCampaign.delete')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/create', 'Sale\PromoCampaignsController@create')->name('promoCampaign.create')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/{id}/edit', 'Sale\PromoCampaignsController@edit')->name('promoCampaign.edit')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/{id}/show', 'Sale\PromoCampaignsController@show')->name('promoCampaign.show');
            Route::get('/searchPromoWithProduct', 'Sale\PromoCampaignsController@searchPromoWithProduct')->name('promoCampaign.searchPromoWithProduct');
            Route::get('/{id}/getDataForUse', 'Sale\PromoCampaignsController@getDataForUse')->name('promoCampaign.getDataForUse');
            Route::get('/{id}/print', 'Sale\PromoCampaignsController@print')->name('promoCampaign.print');
        });

        Route::group(['prefix' => 'combo_campaigns'], function() {
            Route::get('/getListDataForUse', 'Sale\ComboCampaignsController@getListDataForUse')->name('comboCampaign.getListDataForUse');
            Route::get('/', 'Sale\ComboCampaignsController@index')->name('comboCampaign.index');
            Route::post('/', 'Sale\ComboCampaignsController@store')->name('comboCampaign.store')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/searchData', 'Sale\ComboCampaignsController@searchData')->name('comboCampaign.searchData');
            Route::post('/{id}', 'Sale\ComboCampaignsController@update')->name('comboCampaign.update')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/{id}/delete', 'Sale\ComboCampaignsController@delete')->name('comboCampaign.delete')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/create', 'Sale\ComboCampaignsController@create')->name('comboCampaign.create')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/{id}/edit', 'Sale\ComboCampaignsController@edit')->name('comboCampaign.edit')->middleware('checkPermission:Quản lý khuyến mại');
            Route::get('/{id}/show', 'Sale\ComboCampaignsController@show')->name('comboCampaign.show');
            Route::post('/checkPromoListProduct', 'Sale\ComboCampaignsController@checkPromoListProduct')->name('comboCampaign.checkPromoListProduct');
            Route::get('/searchPromoWithProduct', 'Sale\ComboCampaignsController@searchPromoWithProduct')->name('comboCampaign.searchPromoWithProduct');
            Route::get('/{id}/getDataForUse', 'Sale\ComboCampaignsController@getDataForUse')->name('comboCampaign.getDataForUse');
            Route::get('/{id}/print', 'Sale\ComboCampaignsController@print')->name('comboCampaign.print');
            Route::get('/{id}/changeStatus', 'Sale\ComboCampaignsController@changeStatus')->name('comboCampaign.changeStatus');
        });

        Route::group(['prefix' => 'models'], function() {
            Route::get('/', 'Sale\ProductModelsController@index')->name('model.index')->middleware('checkPermission:Xem model');
            Route::post('/', 'Sale\ProductModelsController@store')->name('model.store')->middleware('checkPermission:Thêm model');
            Route::get('/searchData', 'Sale\ProductModelsController@searchData')->name('model.searchData')->middleware('checkPermission:Xem model');
            Route::put('/{id}', 'Sale\ProductModelsController@update')->name('model.update')->middleware('checkPermission:Sửa model');
            Route::get('/{id}/delete', 'Sale\ProductModelsController@delete')->name('model.delete')->middleware('checkPermission:Xóa model');
            Route::get('/search', 'Sale\ProductModelsController@search')->name('model.search');
        });

        // pi - models
        Route::group(['prefix' => 'pi-models'], function() {
            Route::get('/', 'Sale\ProductInfo\ProductModelsController@index')->name('pi-model.index')->middleware('checkPermission:Xem model');
            Route::post('/', 'Sale\ProductInfo\ProductModelsController@store')->name('pi-model.store')->middleware('checkPermission:Thêm model');
            Route::get('/searchData', 'Sale\ProductInfo\ProductModelsController@searchData')->name('pi-model.searchData')->middleware('checkPermission:Xem model');
            Route::put('/{id}', 'Sale\ProductInfo\ProductModelsController@update')->name('pi-model.update')->middleware('checkPermission:Sửa model');
            Route::get('/{id}/delete', 'Sale\ProductInfo\ProductModelsController@delete')->name('pi-model.delete')->middleware('checkPermission:Xóa model');
            Route::get('/search', 'Sale\ProductInfo\ProductModelsController@search')->name('pi-model.search');
        });

        Route::group(['prefix' => 'barcodes'], function() {
            Route::get('/', 'Sale\BarcodesController@index')->name('barcode.index')->middleware('checkPermission:Xem code đặt hàng');
            Route::post('/', 'Sale\BarcodesController@store')->name('barcode.store')->middleware('checkPermission:Thêm code đặt hàng');
            Route::get('/searchData', 'Sale\BarcodesController@searchData')->name('barcode.searchData')->middleware('checkPermission:Xem code đặt hàng');
            Route::put('/{id}', 'Sale\BarcodesController@update')->name('barcode.update')->middleware('checkPermission:Sửa code đặt hàng');
            Route::get('/{id}/delete', 'Sale\BarcodesController@delete')->name('barcode.delete')->middleware('checkPermission:Xóa code đặt hàng');
        });

        Route::group(['prefix' => 'pi-barcodes'], function() {
            Route::get('/', 'Sale\ProductInfo\BarcodesController@index')->name('pi-barcodes.index')->middleware('checkPermission:Xem code đặt hàng');
            Route::post('/', 'Sale\ProductInfo\BarcodesController@store')->name('pi-barcodes.store')->middleware('checkPermission:Thêm code đặt hàng');
            Route::get('/searchData', 'Sale\ProductInfo\BarcodesController@searchData')->name('pi-barcodes.searchData')->middleware('checkPermission:Xem code đặt hàng');
            Route::put('/{id}', 'Sale\ProductInfo\BarcodesController@update')->name('pi-barcodes.update')->middleware('checkPermission:Sửa code đặt hàng');
            Route::get('/{id}/delete', 'Sale\ProductInfo\BarcodesController@delete')->name('pi-barcodes.delete')->middleware('checkPermission:Xóa code đặt hàng');
        });

        // Quản lý lĩnh vực hàng hóa
        Route::group(['prefix' => 'scopes'], function() {
            Route::get('/', 'Sale\ScopesController@index')->name('scope.index')->middleware('checkPermission:Xem lĩnh vực');
            Route::post('/', 'Sale\ScopesController@store')->name('scope.store')->middleware('checkPermission:Thêm lĩnh vực');
            Route::put('/{id}', 'Sale\ScopesController@update')->name('scope.update')->middleware('checkPermission:Sửa lĩnh vực');
            Route::get('/{id}/delete', 'Sale\ScopesController@delete')->name('scope.delete')->middleware('checkPermission:Xóa lĩnh vực');
            Route::get('/searchData', 'Sale\ScopesController@searchData')->name('scope.searchData')->middleware('checkPermission:Xem lĩnh vực');
            // Route::get('/exportExcel', 'Sale\ScopesController@exportExcel')->name('scope.exportExcel');
            // Route::get('/exportCSV', 'Sale\ScopesController@exportCSV')->name('scope.exportCSV');
            // Route::get('/exportPDF', 'Sale\ScopesController@exportPDF')->name('scope.exportPDF');
        });

        // Quản lý chương hàng hóa
        Route::group(['prefix' => 'chapters'], function() {
            Route::get('/', 'Sale\ChaptersController@index')->name('chapter.index')->middleware('checkPermission:Xem chương');
            Route::post('/', 'Sale\ChaptersController@store')->name('chapter.store')->middleware('checkPermission:Thêm chương');
            Route::put('/{id}', 'Sale\ChaptersController@update')->name('chapter.update')->middleware('checkPermission:Sửa chương');
            Route::get('/{id}/delete', 'Sale\ChaptersController@delete')->name('chapter.delete')->middleware('checkPermission:Xóa chương');
            Route::get('/searchData', 'Sale\ChaptersController@searchData')->name('chapter.searchData')->middleware('checkPermission:Xem chương');
            // Route::get('/exportExcel', 'Sale\ChaptersController@exportExcel')->name('chapter.exportExcel');
            // Route::get('/exportCSV', 'Sale\ChaptersController@exportCSV')->name('chapter.exportCSV');
            // Route::get('/exportPDF', 'Sale\ChaptersController@exportPDF')->name('chapter.exportPDF');
        });

        // Quản lý nhóm công việc
        Route::group(['prefix' => 'job_groups'], function() {
            Route::get('/', 'Sale\JobGroupsController@index')->name('job_group.index')->middleware('checkPermission:Xem nhóm công việc');
            Route::post('/', 'Sale\JobGroupsController@store')->name('job_group.store')->middleware('checkPermission:Thêm nhóm công việc');
            Route::put('/{id}', 'Sale\JobGroupsController@update')->name('job_group.update')->middleware('checkPermission:Sửa nhóm công việc');
            Route::get('/{id}/delete', 'Sale\JobGroupsController@delete')->name('job_group.delete')->middleware('checkPermission:Xóa nhóm công việc');
            Route::get('/searchData', 'Sale\JobGroupsController@searchData')->name('job_group.searchData')->middleware('checkPermission:Xem nhóm công việc');
            // Route::get('/exportExcel', 'Sale\JobGroupsController@exportExcel')->name('job_group.exportExcel');
            // Route::get('/exportCSV', 'Sale\JobGroupsController@exportCSV')->name('job_group.exportCSV');
            // Route::get('/exportPDF', 'Sale\JobGroupsController@exportPDF')->name('job_group.exportPDF');
        });

        // Quản lý cụm công việc
        Route::group(['prefix' => 'job_clusters'], function() {
            Route::get('/', 'Sale\JobClustersController@index')->name('job_cluster.index')->middleware('checkPermission:Xem cụm công việc');
            Route::post('/', 'Sale\JobClustersController@store')->name('job_cluster.store')->middleware('checkPermission:Thêm cụm công việc');
            Route::put('/{id}', 'Sale\JobClustersController@update')->name('job_cluster.update')->middleware('checkPermission:Sửa cụm công việc');
            Route::get('/{id}/delete', 'Sale\JobClustersController@delete')->name('job_cluster.delete')->middleware('checkPermission:Xóa cụm công việc');
            Route::get('/searchData', 'Sale\JobClustersController@searchData')->name('job_cluster.searchData')->middleware('checkPermission:Xem cụm công việc');
            // Route::get('/exportExcel', 'Sale\JobClustersController@exportExcel')->name('job_cluster.exportExcel');
            // Route::get('/exportCSV', 'Sale\JobClustersController@exportCSV')->name('job_cluster.exportCSV');
            // Route::get('/exportPDF', 'Sale\JobClustersController@exportPDF')->name('job_cluster.exportPDF');
        });

        Route::group(['prefix' => 'price_logs'], function () {
            Route::get('/', 'Sale\PriceLogsController@index')->name('priceLog.index');
            Route::get('/searchData', 'Sale\PriceLogsController@searchData')->name('priceLog.searchData');
        });

        Route::group(['prefix' => 'sale_orders'], function () {
            Route::get('/', 'Sale\SaleOrdersController@index')->name('saleOrder.index');
            Route::get('/create', 'Sale\SaleOrdersController@create')->name('saleOrder.create');
            Route::post('/', 'Sale\SaleOrdersController@store')->name('saleOrder.store');
            Route::get('/{id}/edit', 'Sale\SaleOrdersController@edit')->name('saleOrder.edit');
            Route::get('/{id}/show', 'Sale\SaleOrdersController@show')->name('saleOrder.show');
            Route::put('/{id}', 'Sale\SaleOrdersController@update')->name('saleOrder.update');
            Route::post('/{id}/accept', 'Sale\SaleOrdersController@accept')->name('saleOrder.accept');
            Route::post('/{id}/reject', 'Sale\SaleOrdersController@reject')->name('saleOrder.reject');
            Route::get('/{id}/delete', 'Sale\SaleOrdersController@delete')->name('saleOrder.delete');
            Route::get('/{id}/print', 'Sale\SaleOrdersController@print')->name('saleOrder.print');
            Route::get('/{id}/print-specifications', 'Sale\SaleOrdersController@printSpecifications')->name('saleOrder.printSpecifications');
            Route::get('/{id}/print-acceptance-delivery-report', 'Sale\SaleOrdersController@printAcceptanceDeliveryReport')->name('saleOrder.printAcceptanceDeliveryReport');
            Route::get('/{id}/preview', 'Sale\SaleOrdersController@preview')->name('saleOrder.preview');
            Route::get('/{id}/paymentManage', 'Sale\SaleOrdersController@paymentManage')->name('saleOrder.paymentManage');
            Route::post('/{id}/changeApprover', 'Sale\SaleOrdersController@changeApprover')->name('saleOrder.changeApprover');

            Route::post('/{id}/printExpectAccounting', 'Sale\SaleOrdersController@printExpectAccounting')->name('saleOrder.printExpectAccounting');

            // màn duyệt mới
            Route::get('/{id}/approve', 'Sale\SaleOrdersController@approve')->name('saleOrder.approve');
            Route::post('/{id}/changeApprover2', 'Sale\SaleOrdersController@changeApprover2')->name('saleOrder.changeApprover2');


        });

        Route::group(['prefix' => 'rule_contracts'], function () {
            Route::get('/', 'Sale\RuleContractsController@index')->name('ruleContract.index');
            Route::get('/create', 'Sale\RuleContractsController@create')->name('ruleContract.create');
            Route::post('/', 'Sale\RuleContractsController@store')->name('ruleContract.store');
            Route::get('/{id}/edit', 'Sale\RuleContractsController@edit')->name('ruleContract.edit');
            Route::get('/{id}/show', 'Sale\RuleContractsController@show')->name('ruleContract.show');
            Route::put('/{id}', 'Sale\RuleContractsController@update')->name('ruleContract.update');
            Route::post('/{id}/approve', 'Sale\RuleContractsController@approve')->name('ruleContract.approve');
            Route::post('/{id}/changeApprover', 'Sale\RuleContractsController@changeApprover')->name('ruleContract.changeApprover');

            Route::get('/{id}/delete', 'Sale\RuleContractsController@delete')->name('ruleContract.delete');
            // Route::get('/{id}/print', 'Sale\RuleContractsController@print')->name('ruleContract.print');
            Route::post('/{id}/preview', 'Sale\RuleContractsController@preview')->name('ruleContract.preview');
            Route::post('/previewForCreate', 'Sale\RuleContractsController@previewForCreate')->name('ruleContract.previewForCreate');
            Route::get('/{id}/printExtraContentProduct', 'Sale\RuleContractsController@printExtraContentProduct')->name('ruleContract.printExtraContentProduct');

            Route::get('/{id}/approver', 'Sale\RuleContractsController@approver')->name('ruleContract.approver');
            Route::post('/{id}/changeApprover2', 'Sale\RuleContractsController@changeApprover2')->name('ruleContract.changeApprover2');
            Route::post('/{id}/printExpectAccounting', 'Sale\RuleContractsController@printExpectAccounting')->name('ruleContract.printExpectAccounting');
            Route::get('/{id}/paymentManage', 'Sale\RuleContractsController@paymentManage')->name('ruleContract.paymentManage');

            Route::get('/getContractByCustomer', 'Sale\RuleContractsController@getContractByCustomer')->name('ruleContract.getContractByCustomer');

        });

		Route::group(['prefix' => 'contract_addition_annexes'], function () {
            Route::get('/', 'Sale\ContractAdditionAnnexController@index')->name('ContractAdditionAnnex.index');
            Route::get('/all', 'Sale\ContractAdditionAnnexController@all')->name('ContractAdditionAnnex.all');
            Route::get('/create', 'Sale\ContractAdditionAnnexController@create')->name('ContractAdditionAnnex.create');
            Route::get('/{id}/edit', 'Sale\ContractAdditionAnnexController@edit')->name('ContractAdditionAnnex.edit');
			Route::get('/{id}/show', 'Sale\ContractAdditionAnnexController@show')->name('ContractAdditionAnnex.show');
            Route::post('/', 'Sale\ContractAdditionAnnexController@store')->name('ContractAdditionAnnex.store');
            Route::post('/{id}', 'Sale\ContractAdditionAnnexController@update')->name('ContractAdditionAnnex.update');
            Route::get('/{id}/delete', 'Sale\ContractAdditionAnnexController@delete')->name('ContractAdditionAnnex.delete');
			Route::post('/{id}/approve', 'Sale\ContractAdditionAnnexController@approve')->name('ContractAdditionAnnex.approve');
            Route::get('/searchData', 'Sale\ContractAdditionAnnexController@searchData')->name('ContractAdditionAnnex.searchData');
            Route::get('/{id}/print', 'Sale\ContractAdditionAnnexController@print')->name('ContractAdditionAnnex.print');
            Route::post('/{id}/validApproveRequest', 'Sale\ContractAdditionAnnexController@validApproveRequest')->name('ContractAdditionAnnex.validApproveRequest');
            Route::post('/{id}/changeValidApprover', 'Sale\ContractAdditionAnnexController@changeValidApprover')->name('ContractAdditionAnnex.changeValidApprover');
            Route::get('/{id}/validApprove', 'Sale\ContractAdditionAnnexController@validApprove')->name('ContractAdditionAnnex.validApprove');
            Route::post('/{id}/validApproveAccept', 'Sale\ContractAdditionAnnexController@validApproveAccept')->name('ContractAdditionAnnex.validApproveAccept');
            Route::post('/{id}/validApproveReject', 'Sale\ContractAdditionAnnexController@validApproveReject')->name('ContractAdditionAnnex.validApproveReject');

            // hàm duyệt mới
            Route::get('/{id}/approver', 'Sale\ContractAdditionAnnexController@approver')->name('ContractAdditionAnnex.approver');
            Route::post('/{id}/accept', 'Sale\ContractAdditionAnnexController@accept')->name('ContractAdditionAnnex.accept');
            Route::post('/{id}/changeValidApprover2', 'Sale\ContractAdditionAnnexController@changeValidApprover2')->name('ContractAdditionAnnex.changeValidApprover2');
            Route::post('/{id}/validApproveRequest2', 'Sale\ContractAdditionAnnexController@validApproveRequest2')->name('ContractAdditionAnnex.validApproveRequest2');

            Route::post('/{id}/printExpectAccounting', 'Sale\ContractAdditionAnnexController@printExpectAccounting')->name('ContractAdditionAnnex.printExpectAccounting');
            Route::get('/{id}/paymentManage', 'Sale\ContractAdditionAnnexController@paymentManage')->name('ContractAdditionAnnex.paymentManage');

        });

        Route::group(['prefix' => 'service_contract_addition_annexes'], function () {
            Route::get('/', 'Sale\ServiceContractAdditionAnnexController@index')->name('ServiceContractAdditionAnnex.index');
            Route::get('/all', 'Sale\ServiceContractAdditionAnnexController@all')->name('ServiceContractAdditionAnnex.all');
            Route::get('/create', 'Sale\ServiceContractAdditionAnnexController@create')->name('ServiceContractAdditionAnnex.create');
            Route::get('/{id}/edit', 'Sale\ServiceContractAdditionAnnexController@edit')->name('ServiceContractAdditionAnnex.edit');
            Route::get('/{id}/show', 'Sale\ServiceContractAdditionAnnexController@show')->name('ServiceContractAdditionAnnex.show');
            Route::post('/', 'Sale\ServiceContractAdditionAnnexController@store')->name('ServiceContractAdditionAnnex.store');
            Route::post('/{id}', 'Sale\ServiceContractAdditionAnnexController@update')->name('ServiceContractAdditionAnnex.update');
            Route::get('/{id}/delete', 'Sale\ServiceContractAdditionAnnexController@delete')->name('ServiceContractAdditionAnnex.delete');
            Route::post('/{id}/approve', 'Sale\ServiceContractAdditionAnnexController@approve')->name('ServiceContractAdditionAnnex.approve');
            Route::get('/searchData', 'Sale\ServiceContractAdditionAnnexController@searchData')->name('ServiceContractAdditionAnnex.searchData');
            Route::get('/{id}/print', 'Sale\ServiceContractAdditionAnnexController@print')->name('ServiceContractAdditionAnnex.print');
            Route::post('/{id}/validApproveRequest', 'Sale\ServiceContractAdditionAnnexController@validApproveRequest')->name('ServiceContractAdditionAnnex.validApproveRequest');
            Route::post('/{id}/changeValidApprover', 'Sale\ServiceContractAdditionAnnexController@changeValidApprover')->name('ServiceContractAdditionAnnex.changeValidApprover');
            Route::get('/{id}/validApprove', 'Sale\ServiceContractAdditionAnnexController@validApprove')->name('ServiceContractAdditionAnnex.validApprove');
            Route::post('/{id}/validApproveAccept', 'Sale\ServiceContractAdditionAnnexController@validApproveAccept')->name('ServiceContractAdditionAnnex.validApproveAccept');
            Route::post('/{id}/validApproveReject', 'Sale\ServiceContractAdditionAnnexController@validApproveReject')->name('ServiceContractAdditionAnnex.validApproveReject');

            // màn duyệt mới
            Route::get('/{id}/approver', 'Sale\ServiceContractAdditionAnnexController@approver')->name('ServiceContractAdditionAnnex.approver');
            Route::post('/{id}/accept', 'Sale\ServiceContractAdditionAnnexController@accept')->name('ServiceContractAdditionAnnex.accept');
            Route::post('/{id}/validApproveRequest2', 'Sale\ServiceContractAdditionAnnexController@validApproveRequest2')->name('ServiceContractAdditionAnnex.validApproveRequest2');
            Route::post('/{id}/changeValidApprover2', 'Sale\ServiceContractAdditionAnnexController@changeValidApprover2')->name('ServiceContractAdditionAnnex.changeValidApprover2');
            Route::post('/{id}/printExpectAccounting', 'Sale\ServiceContractAdditionAnnexController@printExpectAccounting')->name('ServiceContractAdditionAnnex.printExpectAccounting');

            Route::get('/{id}/updateDeliveryAfterAnnexDiscount', 'Sale\ServiceContractAdditionAnnexController@updateDeliveryAfterAnnexDiscount')->name('ServiceContractAdditionAnnex.updateDeliveryAfterAnnexDiscount');

        });

        Route::group(['prefix' => 'liquidation_quotations'], function () {
            Route::get('/', 'Sale\LiquidationQuotationController@index')->name('liquidationQuotationIndex');
            Route::get('/{id}/show', 'Sale\LiquidationQuotationController@show')->name('liquidationQuotationShow');
            Route::get('/{id}/showByJson', 'Sale\LiquidationQuotationController@showByJson')->name('liquidationQuotationshowByJson');
            Route::get('/{id}/getDataForContract', 'Sale\LiquidationQuotationController@getDataForContract')->name('liquidationQuotationGetDataForContract');
            Route::get('/{id}/getDataForLiquidationOrder', 'Sale\LiquidationQuotationController@getDataForLiquidationOrder')->name('liquidationQuotation.getDataForLiquidationOrder');
            Route::get('/{id}/getDataForRuleContract', 'Sale\LiquidationQuotationController@getDataForRuleContract')->name('liquidationQuotation.getDataForRuleContract');
            Route::get('/{id}/showData', 'Sale\LiquidationQuotationController@show')->name('liquidationQuotationShowData');
            Route::get('/create', 'Sale\LiquidationQuotationController@create')->name('liquidationQuotationCreate')->middleware('checkPermission:Thêm báo giá');
            Route::post('/searchQuotation', 'Sale\LiquidationQuotationController@searchQuotation')->name('liquidationQuotationSearchQuotation')->middleware('checkPermission:Thêm báo giá');
            Route::post('/', 'Sale\LiquidationQuotationController@store')->name('liquidationQuotationStore')->middleware('checkPermission:Thêm báo giá');
            Route::get('/{id}/edit', 'Sale\LiquidationQuotationController@edit')->name('liquidationQuotationEdit');
            Route::get('/{id}/delete', 'Sale\LiquidationQuotationController@delete')->name('liquidationQuotationDelete');
            Route::put('/{id}', 'Sale\LiquidationQuotationController@update')->name('liquidationQuotationUpdate');
            Route::get('/{id}/print', 'Sale\LiquidationQuotationController@print')->name('liquidationQuotation.print');
            Route::get('/{id}/printExtraContent', 'Sale\LiquidationQuotationController@printExtraContent')->name('liquidationQuotation.printExtraContent');
            Route::get('/{id}/print-merchandise-promote-sale', 'Sale\LiquidationQuotationController@printMerchandisePromoteSale')->name('liquidationQuotation.printMerchandisePromoteSale');
            Route::get('/{id}/view-merchandise-promote-sale', 'Sale\LiquidationQuotationController@viewMerchandisePromoteSale')->name('liquidationQuotation.viewMerchandisePromoteSale');
            Route::get('/{id}/excel', 'Sale\LiquidationQuotationController@exportExcel')->name('liquidationQuotation.exportExcel')->middleware('checkPermission:Xuất Excel báo giá');
            Route::get('/{id}/preview', 'Sale\LiquidationQuotationController@preview')->name('liquidationQuotation.preview');
            Route::get('/exportExcelList', 'Sale\LiquidationQuotationController@exportExcelList')->name('liquidationQuotation.exportExcelList');
            Route::get('/exportPDFList', 'Sale\LiquidationQuotationController@exportPDFList')->name('liquidationQuotation.exportPDFList');
            Route::get('/{id}/exportExtraContentExcel', 'Sale\LiquidationQuotationController@exportExtraContentExcel')->name('liquidationQuotation.exportExtraContentExcel')->middleware('checkPermission:Xuất Excel báo giá');
            Route::post('/{id}/registerCustomer', 'Sale\LiquidationQuotationController@registerCustomer')->name('liquidationQuotation.registerCustomer')->middleware('checkPermission:Thêm báo giá');
            Route::get('/{id}/registerCustomerInfo', 'Sale\LiquidationQuotationController@registerCustomerInfo')->name('liquidationQuotation.registerCustomerInfo')->middleware('checkPermission:Thêm báo giá');
        });

        Route::group(['prefix' => 'liquidation_contracts'], function () {
            Route::get('/', 'Sale\LiquidationContractsController@index')->name('liquidationContractIndex');
            Route::get('/create', 'Sale\LiquidationContractsController@create')->name('liquidationContractCreate')->middleware('checkPermission:Thêm hợp đồng');
            Route::post('/', 'Sale\LiquidationContractsController@store')->name('liquidationContractStore')->middleware('checkPermission:Thêm hợp đồng');
            Route::put('/{id}', 'Sale\LiquidationContractsController@update')->name('liquidationContractUpdate');
            Route::post('/{id}/accept', 'Sale\LiquidationContractsController@accept')->name('liquidationContractAccept');
            Route::get('/{id}/delete', 'Sale\LiquidationContractsController@delete')->name('liquidationContractDelete');
            Route::get('/{id}/show', 'Sale\LiquidationContractsController@show')->name('liquidationContractShow');
            Route::get('/{id}/edit', 'Sale\LiquidationContractsController@edit')->name('liquidationContractEdit');
            // Route::get('/{id}/print', 'Sale\LiquidationContractsController@print')->name('liquidationContract.print');
            Route::get('/{id}/exportDocx', 'Sale\LiquidationContractsController@exportDocx')->name('liquidationContract.exportDocx');
            Route::get('/{id}/preview', 'Sale\LiquidationContractsController@preview')->name('liquidationContract.preview');
            Route::post('/{id}/changeApprover', 'Sale\LiquidationContractsController@changeApprover')->name('liquidationContract.changeApprover');
            Route::get('/exportExcelList', 'Sale\LiquidationContractsController@exportExcelList')->name('liquidationContract.exportExcelList');
            Route::get('/exportPDFList', 'Sale\LiquidationContractsController@exportPDFList')->name('liquidationContract.exportPDFList');
            Route::get('/{id}/exportExtraContentDocx', 'Sale\LiquidationContractsController@exportExtraContentDocx')->name('liquidationContract.exportExtraContentDocx');
            Route::get('/{id}/exportExtraProductExcel', 'Sale\LiquidationContractsController@exportExtraProductExcel')->name('liquidationContract.exportExtraProductExcel');
            Route::get('/{id}/exportExtraContentExcel', 'Sale\LiquidationContractsController@exportExtraContentExcel')->name('liquidationContract.exportExtraContentExcel');
            Route::get('/{id}/exportExtraPromotionExcel', 'Sale\LiquidationContractsController@exportExtraPromotionExcel')->name('liquidationContract.exportExtraPromotionExcel');
            Route::get('/{id}/printExtraContent', 'Sale\LiquidationContractsController@printExtraContent')->name('liquidationContract.printExtraContent');
            Route::get('/{id}/printExtraContentProduct', 'Sale\LiquidationContractsController@printExtraContentProduct')->name('liquidationContract.printExtraContentProduct');
            Route::get('/{id}/printExtraContentPromotion', 'Sale\LiquidationContractsController@printExtraContentPromotion')->name('liquidationContract.printExtraContentPromotion');
            Route::get('/{id}/requestApprove', 'Sale\LiquidationContractsController@requestApprove')->name('liquidationContract.requestApprove');
            Route::get('/{id}/paymentManage', 'Sale\LiquidationContractsController@paymentManage')->name('liquidationContract.paymentManage');
            Route::get('/{id}/quotations', 'Sale\LiquidationContractsController@getQuotations')->name('liquidationContract.getQuotations');
            // Route::post('/{id}/validApprove', 'ContractsController@validApprove')->name('contract.validApprove');
            Route::get('/{id}/printAccounting', 'Sale\LiquidationContractsController@printAccounting')->name('liquidationContract.printAccounting');
            Route::get('/{id}/exportAccounting', 'Sale\LiquidationContractsController@exportAccounting')->name('liquidationContract.exportAccounting');
            Route::post('/{id}/changeValidApprover', 'Sale\LiquidationContractsController@changeValidApprover')->name('liquidationContract.changeValidApprover');
            Route::post('/{id}/validApproveRequest', 'Sale\LiquidationContractsController@validApproveRequest')->name('liquidationContract.validApproveRequest');
            Route::get('/{id}/validApprove', 'Sale\LiquidationContractsController@validApprove')->name('liquidationContract.validApprove');
            Route::post('/{id}/validApproveAccept', 'Sale\LiquidationContractsController@validApproveAccept')->name('liquidationContract.validApproveAccept');
            Route::post('/{id}/validApproveReject', 'Sale\LiquidationContractsController@validApproveReject')->name('liquidationContract.validApproveReject');
            Route::post('/{id}/updateDocuments', 'Sale\LiquidationContractsController@updateDocuments')->name('liquidationContract.updateDocuments');
            Route::get('/{id}/deliveryManage', 'Sale\LiquidationContractsController@deliveryManage')->name('liquidationContract.deliveryManage');
            Route::get('/{id}/print-acceptance-delivery-report', 'Sale\LiquidationContractsController@printAcceptanceDeliveryReport')->name('liquidationContract.printAcceptanceDeliveryReport');

            // màn duyệt mới
            Route::get('/{id}/approve', 'Sale\LiquidationContractsController@approve')->name('liquidationContract.approve');
            Route::post('/{id}/changeValidApprover2', 'Sale\LiquidationContractsController@changeValidApprover2')->name('liquidationContract.changeValidApprover2');
            Route::post('/{id}/printExpectAccounting', 'Sale\LiquidationContractsController@printExpectAccounting')->name('liquidationContract.printExpectAccounting');

        });

        Route::group(['prefix' => 'liquidation_orders'], function () {
            Route::get('/', 'Sale\LiquidationOrdersController@index')->name('liquidationOrder.index');
            Route::get('/create', 'Sale\LiquidationOrdersController@create')->name('liquidationOrder.create');
            Route::post('/', 'Sale\LiquidationOrdersController@store')->name('liquidationOrder.store');
            Route::get('/{id}/edit', 'Sale\LiquidationOrdersController@edit')->name('liquidationOrder.edit');
            Route::get('/{id}/show', 'Sale\LiquidationOrdersController@show')->name('liquidationOrder.show');
            Route::put('/{id}', 'Sale\LiquidationOrdersController@update')->name('liquidationOrder.update');
            Route::post('/{id}/accept', 'Sale\LiquidationOrdersController@accept')->name('liquidationOrder.accept');
            Route::post('/{id}/reject', 'Sale\LiquidationOrdersController@reject')->name('liquidationOrder.reject');
            Route::get('/{id}/delete', 'Sale\LiquidationOrdersController@delete')->name('liquidationOrder.delete');
            Route::get('/{id}/preview', 'Sale\LiquidationOrdersController@preview')->name('liquidationOrder.preview');
            Route::get('/{id}/print', 'Sale\LiquidationOrdersController@print')->name('liquidationOrder.print');
            Route::get('/{id}/paymentManage', 'Sale\LiquidationOrdersController@paymentManage')->name('liquidationOrder.paymentManage');
            Route::post('/{id}/changeApprover', 'Sale\LiquidationOrdersController@changeApprover')->name('liquidationOrder.changeApprover');

            Route::post('/{id}/printExpectAccounting', 'Sale\LiquidationOrdersController@printExpectAccounting')->name('liquidationOrder.printExpectAccounting');
            Route::post('/{id}/changeApprover2', 'Sale\LiquidationOrdersController@changeApprover2')->name('liquidationOrder.changeApprover2');
            Route::get('/{id}/approve', 'Sale\LiquidationOrdersController@approve')->name('liquidationOrder.approve');
        });

        Route::group(['prefix' => 'liquidation_records'], function () {
            Route::get('/', 'Sale\LiquidationRecordsController@index')->name('liquidationRecord.index');
            Route::get('/searchData', 'Sale\LiquidationRecordsController@searchData')->name('liquidationRecord.searchData');
            Route::get('/create', 'Sale\LiquidationRecordsController@create')->name('liquidationRecord.create');
            Route::post('/', 'Sale\LiquidationRecordsController@store')->name('liquidationRecord.store');
            Route::get('/{id}/edit', 'Sale\LiquidationRecordsController@edit')->name('liquidationRecord.edit');
            Route::post('/{id}/update', 'Sale\LiquidationRecordsController@update')->name('liquidationRecord.update');
            Route::get('/{id}/show', 'Sale\LiquidationRecordsController@show')->name('liquidationRecord.show');
            Route::post('/{id}/approve', 'Sale\LiquidationRecordsController@approve')->name('liquidationRecord.approve');
            Route::get('/{id}/approve', 'Sale\LiquidationRecordsController@delete')->name('liquidationRecord.delete');
            Route::get('/{id}/print', 'Sale\LiquidationRecordsController@print')->name('liquidationRecord.print');
            Route::get('/getDataForLiquidationRecord', 'Sale\LiquidationRecordsController@getDataForLiquidationRecord')->name('liquidationRecord.getDataForLiquidationRecord');
        });

        Route::group(['prefix' => 'settlement_contracts'], function () {
            Route::get('/','Sale\SettlementContractsController@index')->name('settlementContract.index');
            Route::get('/create','Sale\SettlementContractsController@create')->name('settlementContract.create');
            Route::get('/getDataForSettlementContract', 'Sale\SettlementContractsController@getDataForSettlementContract')->name('settlementContract.getDataForSettlementContract');
            Route::post('/','Sale\SettlementContractsController@store')->name('settlementContract.store');
            Route::get('/searchData', 'Sale\SettlementContractsController@searchData')->name('settlementContract.searchData');
            Route::get('{id}/show', 'Sale\SettlementContractsController@show')->name('settlementContract.show');
            Route::post('/{id}/changeValidApprover', 'Sale\SettlementContractsController@changeValidApprover')->name('settlementContract.changeValidApprover');
            Route::post('/{id}/approve', 'Sale\SettlementContractsController@approve')->name('settlementContract.approve');
            Route::get('{id}/edit', 'Sale\SettlementContractsController@edit')->name('settlementContract.edit');
            Route::post('{id}/update', 'Sale\SettlementContractsController@update')->name('settlementContract.update');
            Route::get('{id}/delete', 'Sale\SettlementContractsController@delete')->name('settlementContract.delete');
            Route::get('{id}/checkPromotion', 'Sale\SettlementContractsController@checkPromotion')->name('settlementContract.checkPromotion');
            Route::get('/export/exportList', 'Sale\SettlementContractsController@exportList')->name('settlementContract.exportList');
        });

        Route::group(['prefix' => 'monthly_commission_accounting_requests'], function () {
            Route::get('/', 'Sale\MonthlyCommissionAccountingRequestController@index')->name('monthlyCommissionAccountingRequest.index');
            Route::get('/searchData', 'Sale\MonthlyCommissionAccountingRequestController@searchData')->name('monthlyCommissionAccountingRequest.searchData');
            Route::get('/create', 'Sale\MonthlyCommissionAccountingRequestController@create')->name('monthlyCommissionAccountingRequest.create');
            Route::post('/', 'Sale\MonthlyCommissionAccountingRequestController@store')->name('monthlyCommissionAccountingRequest.store');
            Route::get('/{id}/edit', 'Sale\MonthlyCommissionAccountingRequestController@edit')->name('monthlyCommissionAccountingRequest.edit');
            Route::post('/{id}/update', 'Sale\MonthlyCommissionAccountingRequestController@update')->name('monthlyCommissionAccountingRequest.update');
            Route::get('/{id}/show', 'Sale\MonthlyCommissionAccountingRequestController@show')->name('monthlyCommissionAccountingRequest.show');
            Route::put('/{id}/reject', 'Sale\MonthlyCommissionAccountingRequestController@reject')->name('monthlyCommissionAccountingRequest.reject');
            Route::get('{id}/delete', 'Sale\MonthlyCommissionAccountingRequestController@delete')->name('monthlyCommissionAccountingRequest.delete');
            Route::get('{id}/getDataForBillAdjustDept', 'Sale\MonthlyCommissionAccountingRequestController@getDataForBillAdjustDept')->name('monthlyCommissionAccountingRequest.getDataForBillAdjustDept');

            Route::get('{id}/print', 'Sale\MonthlyCommissionAccountingRequestController@print')->name('monthlyCommissionAccountingRequest.print');
        });

        Route::group(['prefix' => 'quotation_templates'], function() {
            Route::group(['prefix' => '', 'middleware' => 'checkPermission:Quản lý báo giá mẫu'], function() {
                Route::get('/create', 'Sale\QuotationTemplateController@create')->name('QuotationTemplate.create');
                Route::get('/{id}/edit', 'Sale\QuotationTemplateController@edit')->name('QuotationTemplate.edit');
                Route::post('/', 'Sale\QuotationTemplateController@store')->name('QuotationTemplate.store');
                Route::post('/{id}/update', 'Sale\QuotationTemplateController@update')->name('QuotationTemplate.update');
                Route::get('/{id}/delete', 'Sale\QuotationTemplateController@delete')->name('QuotationTemplate.delete');
                Route::get('/{id}/deleteAjax', 'Sale\QuotationTemplateController@deleteAjax')->name('QuotationTemplate.deleteAjax');
            });
            Route::get('/{id}/show', 'Sale\QuotationTemplateController@show')->name('QuotationTemplate.show');
            Route::get('/', 'Sale\QuotationTemplateController@index')->name('QuotationTemplate.index');
            Route::get('/searchData', 'Sale\QuotationTemplateController@searchData')->name('QuotationTemplate.searchData');
            Route::get('/{id}/copy', 'Sale\QuotationTemplateController@copy')->name('QuotationTemplate.copy');
            Route::get('/{id}/print', 'Sale\QuotationTemplateController@print')->name('QuotationTemplate.print');
            Route::get('/{id}/getDataForUse', 'Sale\QuotationTemplateController@getDataForUse')->name('QuotationTemplate.getDataForUse');
            Route::get('/exportQuotationTemplate', 'Sale\QuotationTemplateController@exportQuotationTemplate')->name('QuotationTemplate.exportQuotationTemplate');
            Route::get('/printQuotationTemplate', 'Sale\QuotationTemplateController@printQuotationTemplate')->name('QuotationTemplate.printQuotationTemplate');
        });

        Route::group(['prefix' => 'reports'], function() {
            Route::get('contract-details', 'Sale\SaleReportsController@contractDetails')->name('saleReports.contractDetails');
            Route::get('customer-debt-details', 'Sale\SaleReportsController@customerDebtDetails')->name('saleReports.customerDebtDetails');
            Route::get('customer-debt-detailsData', 'Sale\SaleReportsController@customerDebtDetailsData')->name('saleReports.customerDebtDetailsData');
            Route::get('order-progress', 'Sale\SaleReportsController@orderProgress')->name('saleReports.orderProgress');
            Route::get('order-progress-data', 'Sale\SaleReportsController@orderProgressData')->name('saleReports.orderProgressData');
            Route::get('compare-customer-debts', 'Sale\SaleReportsController@compareCustomerDebts')->name('saleReports.compareCustomerDebts');
            Route::get('compare-customer-debts-data', 'Sale\SaleReportsController@compareCustomerDebtsData')->name('saleReports.compareCustomerDebtsData');

            Route::get('customer-debt-detail-by-employee', 'Sale\SaleReportsController@customerDebtDetailByEmployee')->name('saleReports.customerDebtDetailByEmployee');
            Route::get('customer-debt-detail-by-employeeData', 'Sale\SaleReportsController@customerDebtDetailByEmployeeData')->name('saleReports.customerDebtDetailByEmployeeData');

            Route::get('customer-debt-details/export', 'Sale\SaleReportsController@exportCustomerDebtDetails')->name('saleReports.customerDebtDetails.export');
            Route::get('customer-debt-detail-by-employee/export', 'Sale\SaleReportsController@exportCustomerDebtDetailByEmployee')->name('saleReports.customerDebtDetailByEmployee.export');
            Route::get('contract-details/{id}/export', 'Sale\SaleReportsController@exportContractDetails')->name('saleReports.contractDetails.export');
            Route::get('compare-customer-debts/export', 'Sale\SaleReportsController@exportCompareCustomerDebts')->name('saleReports.compareCustomerDebts.export');
            Route::get('compare-customer-debts/print', 'Sale\SaleReportsController@printCompareCustomerDebts')->name('saleReports.compareCustomerDebts.print');


            // Công nợ NCC trong nước
            Route::get('supplier-debt-details', 'Sale\SaleSupplierReportsController@supplierDebtDetails')->name('saleReports.supplierDebtDetails');
            Route::get('supplier-debt-detailsData', 'Sale\SaleSupplierReportsController@supplierDebtDetailsData')->name('saleReports.supplierDebtDetailsData');
            Route::get('supplier-debt-details/export', 'Sale\SaleSupplierReportsController@exporSupplierDebtDetails')->name('saleReports.supplierDebtDetails.export');

             // Công nợ NCC nước ngoài
             Route::get('supplier-debt-nation-details', 'Sale\SaleSupplierReportsController@supplierDebtNationDetails')->name('saleReports.supplierDebtNationDetails');
             Route::get('supplier-debt-nation-detailsData', 'Sale\SaleSupplierReportsController@supplierDebtNationDetailsData')->name('saleReports.supplierDebtNationDetailsData');
             Route::get('supplier-nation-debt-details/export', 'Sale\SaleSupplierReportsController@exporSupplierDebtNationDetails')->name('saleReports.supplierDebtNationDetailsData.export');


            // Bảng đối chiếu công nợ nhà cung cấp trong nước
            Route::get('compare-supplier-debt-details', 'Sale\SaleSupplierReportsController@compareSupplierDebtDetails')->name('saleReports.compareSupplierDebtDetails');
            Route::get('compare-supplier-debt-detailsData', 'Sale\SaleSupplierReportsController@compareSupplierDebtDetailsData')->name('saleReports.compareSupplierDebtDetailsData');
            Route::get('compare-supplier-debt-details/export', 'Sale\SaleSupplierReportsController@exportCompareSupplierDebtDetails')->name('saleReports.compareSupplierDebtDetailsData.export');
            // In bảng đối chiếu
            Route::get('compare-supplier-debt-details/print', 'Sale\SaleSupplierReportsController@printCompareSupplierDebtDetails')->name('saleReports.compareSupplierDebtDetailsData.print');

            // Bảng đổi chiếu công nợ nhà cung cấp nước ngoài
            Route::get('compare-supplier-debt-nation-details', 'Sale\SaleSupplierReportsController@compareSupplierDebtNationDetails')->name('saleReports.compareSupplierDebtNationDetails');
            Route::get('compare-supplier-debt-nation-detailsData', 'Sale\SaleSupplierReportsController@compareSupplierDebtNationDetailsData')->name('saleReports.compareSupplierDebtNationDetailsData');
            Route::get('compare-supplier-debt-nation-details/export', 'Sale\SaleSupplierReportsController@exportCompareSupplierDebtNationDetails')->name('saleReports.compareSupplierDebtNationDetails.export');
             // In bảng đối chiếu
             Route::get('compare-supplier-debt-nation-details/print', 'Sale\SaleSupplierReportsController@printCompareSupplierDebtNationDetails')->name('saleReports.compareSupplierDebtNationDetails.print');

        });

        // quản lý danh mục lỗi thiết bị
        Route::group(['prefix' => 'device-errors'], function () {
            Route::get('/', 'Sale\DeviceErrorController@index')->name('deviceErrors.index');
            Route::get('/create', 'Sale\DeviceErrorController@create')->name('deviceErrors.create')->middleware('checkPermission:Thêm dịch vụ');
            Route::get('/{id}/getListByGroup', 'Sale\DeviceErrorController@getListByGroup')->name('deviceErrors.getListByGroup');
            Route::get('/{id}/edit', 'Sale\DeviceErrorController@edit')->name('deviceErrors.edit')->middleware('checkPermission:Sửa dịch vụ');
            Route::get('/{id}/show', 'Sale\DeviceErrorController@show')->name('deviceErrors.show');
            Route::post('/', 'Sale\DeviceErrorController@store')->name('deviceErrors.store');
            Route::get('/print', 'Sale\DeviceErrorController@printList')->name('deviceErrors.printList');
            Route::get('/export', 'Sale\DeviceErrorController@exportList')->name('deviceErrors.exportList');
            Route::get('/{id}/print', 'Sale\DeviceErrorController@print')->name('deviceErrors.print');
            // Route::get('/{id}/copy', 'Sale\DeviceErrorController@copy')->name('deviceErrors.copy');
            Route::post('/{id}', 'Sale\DeviceErrorController@update')->name('deviceErrors.update');
            Route::get('/{id}/delete', 'Sale\DeviceErrorController@delete')->name('deviceErrors.delete')->middleware('checkPermission:Xóa dịch vụ');
            Route::get('/searchData', 'Sale\DeviceErrorController@searchData')->name('deviceErrors.searchData');
            Route::get('/{id}/getDataForCopy', 'Sale\DeviceErrorController@getDataForCopy')->name('deviceErrors.getDataForCopy');
            Route::get('/{id}/getProducts', 'Sale\DeviceErrorController@getProducts')->name('deviceErrors.getProducts');
            Route::post('/getProductsAjax', 'Sale\DeviceErrorController@getProductsAjax')->name('deviceErrors.getProductsAjax');
        });

        // quản lý nhóm lỗi thiết bị
        Route::group(['prefix' => 'device-error-groups'], function () {
            Route::get('/', 'Sale\DeviceErrorGroupController@index')->name('deviceErrorGroup.index');
            Route::get('/create', 'Sale\DeviceErrorGroupController@create')->name('deviceErrorGroup.create');
            Route::get('/{id}/edit', 'Sale\DeviceErrorGroupController@edit')->name('deviceErrorGroup.edit');
            Route::get('/{id}/show', 'Sale\DeviceErrorGroupController@show')->name('deviceErrorGroup.show');
            Route::post('/', 'Sale\DeviceErrorGroupController@store')->name('deviceErrorGroup.store');
            Route::post('/{id}', 'Sale\DeviceErrorGroupController@update')->name('deviceErrorGroup.update');
            Route::get('/{id}/delete', 'Sale\DeviceErrorGroupController@delete')->name('deviceErrorGroup.delete');
            Route::get('/searchData', 'Sale\DeviceErrorGroupController@searchData')->name('deviceErrorGroup.searchData');
            Route::get('/{id}/getData', 'Sale\DeviceErrorGroupController@getData')->name('deviceErrorGroup.getData');
            Route::get('/{id}/getListByGroup', 'Sale\DeviceErrorGroupController@getListByGroup')->name('deviceErrorGroup.getListByGroup');

        });



        // quản lý danh mục serial thiết bị làm dịch vụ
        Route::group(['prefix' => 'serials'], function () {
            Route::get('/', 'Sale\SerialController@index')->name('serial.index');
            Route::post('/checkExistSerial', 'Sale\SerialController@checkExistSerial')->name('serial.checkExistSerial');
            Route::post('/update', 'Sale\SerialController@update')->name('serial.update');
            Route::get('/{serial_id}/delete', 'Sale\SerialController@delete')->name('serial.delete');
            Route::post('/change', 'Sale\SerialController@change')->name('serial.change');
            Route::get('/searchData', 'Sale\SerialController@searchData')->name('serial.searchData');
            Route::get('/getDataSerial', 'Sale\SerialController@getDataSerial')->name('serial.getDataSerial');
            Route::post('', 'Sale\SerialController@addSerial')->name('serial.addSerial');
            Route::post('addSerialToInvoiceable', 'Sale\SerialController@addSerialToInvoiceable')->name('serial.addSerialToInvoiceable');
        });

        Route::group(['prefix' => 'hand-over-works'], function () {
            Route::get('/', 'Sale\HandOverWorksController@index')->name('handOverWork.index');
            Route::get('/searchData', 'Sale\HandOverWorksController@searchData')->name('handOverWork.searchData');
            Route::get('/create', 'Sale\HandOverWorksController@create')->name('handOverWork.create');
            Route::post('/store', 'Sale\HandOverWorksController@store')->name('handOverWork.store');
            Route::get('/{id}/show', 'Sale\HandOverWorksController@show')->name('handOverWork.show');
            Route::get('/{id}/edit', 'Sale\HandOverWorksController@edit')->name('handOverWork.edit');
            Route::post('{id}/update', 'Sale\HandOverWorksController@update')->name('handOverWork.update');
            Route::post('{id}/approve', 'Sale\HandOverWorksController@approve')->name('handOverWork.approve');
            Route::post('{id}/reject', 'Sale\HandOverWorksController@reject')->name('handOverWork.reject');
            Route::post('{id}/acceptance', 'Sale\HandOverWorksController@acceptance')->name('handOverWork.acceptance');
            Route::get('{id}/delete', 'Sale\HandOverWorksController@delete')->name('handOverWork.delete');

        });

    });

    // Kế toán
    Route::group(['prefix' => 'accounting'], function() {

        // kết chuyển chi phí
        Route::group(['prefix' => 'closing_entries'], function() {
            Route::get('/', 'Accounting\ClosingEntryController@index')->name('closing_entries.index');
            Route::get('{id}/show', 'Accounting\ClosingEntryController@show')->name('closing_entries.show');
            Route::get('/create', 'Accounting\ClosingEntryController@create')->name('closing_entries.create');
            Route::post('/', 'Accounting\ClosingEntryController@store')->name('closing_entries.store');
            Route::put('/{id}', 'Accounting\ClosingEntryController@update')->name('closing_entries.update');
            Route::get('/searchData', 'Accounting\ClosingEntryController@searchData')->name('closing_entries.searchData');
            Route::get('{id}/delete', 'Accounting\ClosingEntryController@delete')->name('closing_entries.delete');
            Route::get('/getSumMoneyByAccount', 'Accounting\ClosingEntryController@getSumMoneyByAccount');
        });

        Route::group(['prefix' => 'bill_commission_settlement_quarters'], function () {
            Route::get('/', 'Accounting\BillCommissionSettlementQuartersController@index')->name('bill_commission_settlement_quarters.index');
            Route::get('/for-accounting', 'Accounting\BillCommissionSettlementQuartersController@forAccounting')->name('bill_commission_settlement_quarters.forAccounting');
            Route::get('/approved', 'Accounting\BillCommissionSettlementQuartersController@approved')->name('bill_commission_settlement_quarters.approved');
            Route::get('/create', 'Accounting\BillCommissionSettlementQuartersController@create')->name('bill_commission_settlement_quarters.create');
            Route::get('{id}/show', 'Accounting\BillCommissionSettlementQuartersController@show')->name('bill_commission_settlement_quarters.show');
            Route::get('/{id}/edit', 'Accounting\BillCommissionSettlementQuartersController@edit')->name('bill_commission_settlement_quarters.edit');
            Route::post('/store', 'Accounting\BillCommissionSettlementQuartersController@store')->name('bill_commission_settlement_quarters.store');
            Route::post('/{id}/update', 'Accounting\BillCommissionSettlementQuartersController@update')->name('bill_commission_settlement_quarters.update');
            Route::get('/{id}/delete', 'Accounting\BillCommissionSettlementQuartersController@delete')->name('bill_commission_settlement_quarters.delete');
            Route::get('/searchData', 'Accounting\BillCommissionSettlementQuartersController@searchData')->name('bill_commission_settlement_quarters.searchData');
            Route::post('/calculate-settlement', 'Accounting\BillCommissionSettlementQuartersController@calculateSettlement')->name('bill_commission_settlement_quarters.calculateSettlement');
            Route::post('/{id}/deny', 'Accounting\BillCommissionSettlementQuartersController@deny')->name('bill_commission_settlement_quarters.deny');
        });

        Route::group(['prefix' => 'bill_bonus_business'], function () {
            Route::get('/', 'Accounting\BillBonusBusinessController@index')->name('bill_bonus_business.index');
            Route::get('/for-accounting', 'Accounting\BillBonusBusinessController@forAccounting')->name('bill_bonus_business.forAccounting');
            Route::get('/approved', 'Accounting\BillBonusBusinessController@approved')->name('bill_bonus_business.approved');
            Route::get('/create', 'Accounting\BillBonusBusinessController@create')->name('bill_bonus_business.create');
            Route::get('{id}/show', 'Accounting\BillBonusBusinessController@show')->name('bill_bonus_business.show');
            Route::get('/{id}/edit', 'Accounting\BillBonusBusinessController@edit')->name('bill_bonus_business.edit');
            Route::post('/store', 'Accounting\BillBonusBusinessController@store')->name('bill_bonus_business.store');
            Route::post('/{id}/update', 'Accounting\BillBonusBusinessController@update')->name('bill_bonus_business.update');
            Route::get('/{id}/delete', 'Accounting\BillBonusBusinessController@delete')->name('bill_bonus_business.delete');
            Route::get('/searchData', 'Accounting\BillBonusBusinessController@searchData')->name('bill_bonus_business.searchData');
            Route::post('/contract-settlement', 'Accounting\BillBonusBusinessController@contractSettlement')->name('bill_bonus_business.contractSettlement');
            Route::post('/{id}/deny', 'Accounting\BillBonusBusinessController@deny')->name('bill_bonus_business.deny');
        });

        Route::group(['prefix' => 'bill_commission_settlement_months'], function () {
            Route::get('/', 'Accounting\BillCommissionSettlementMonthsController@index')->name('bill_commission_settlement_months.index');
            Route::get('/for-accounting', 'Accounting\BillCommissionSettlementMonthsController@forAccounting')->name('bill_commission_settlement_months.forAccounting');
            Route::get('/approved', 'Accounting\BillCommissionSettlementMonthsController@approved')->name('bill_commission_settlement_months.approved');
            Route::get('/create', 'Accounting\BillCommissionSettlementMonthsController@create')->name('bill_commission_settlement_months.create')->middleware('checkPermission:Tạo quyết toán hoa hồng tháng');
            Route::get('{id}/show', 'Accounting\BillCommissionSettlementMonthsController@show')->name('bill_commission_settlement_months.show');
            Route::get('/{id}/edit', 'Accounting\BillCommissionSettlementMonthsController@edit')->name('bill_commission_settlement_months.edit');
            Route::post('/store', 'Accounting\BillCommissionSettlementMonthsController@store')->name('bill_commission_settlement_months.store');
            Route::post('/{id}/update', 'Accounting\BillCommissionSettlementMonthsController@update')->name('bill_commission_settlement_months.update');
            Route::get('/{id}/delete', 'Accounting\BillCommissionSettlementMonthsController@delete')->name('bill_commission_settlement_months.delete');
            Route::get('/searchData', 'Accounting\BillCommissionSettlementMonthsController@searchData')->name('bill_commission_settlement_months.searchData');
            Route::post('/calculate-settlement', 'Accounting\BillCommissionSettlementMonthsController@calculateSettlement')->name('bill_commission_settlement_months.calculateSettlement');
            Route::post('/{id}/deny', 'Accounting\BillCommissionSettlementMonthsController@deny')->name('bill_commission_settlement_months.deny');
            Route::get('/{id}/print', 'Accounting\BillCommissionSettlementMonthsController@print')->name('bill_commission_settlement_months.print');
            Route::get('/{id}/export', 'Accounting\BillCommissionSettlementMonthsController@export')->name('bill_commission_settlement_months.export');

        });

        // vụ việc
        Route::group(['prefix' => 'cost_debts'], function() {
            Route::get('/', 'Accounting\CostDebtsController@index')->name('cost_debts.index');
            Route::post('/', 'Accounting\CostDebtsController@store')->name('cost_debts.store');
            Route::put('/{id}', 'Accounting\CostDebtsController@update')->name('cost_debts.update');
            Route::get('/searchData', 'Accounting\CostDebtsController@searchData')->name('cost_debts.searchData');
            Route::get('{id}/delete', 'Accounting\CostDebtsController@delete')->name('cost_debts.delete');
        });


        Route::group(['prefix' => 'type_accounts'], function() {
            Route::get('/', 'Accounting\TypeAccountsController@index')->name('type_accounts.index');
            Route::post('/', 'Accounting\TypeAccountsController@store')->name('type_accounts.store');
            Route::put('/{id}', 'Accounting\TypeAccountsController@update')->name('type_accounts.update');
            Route::get('/searchData', 'Accounting\TypeAccountsController@searchData')->name('type_accounts.searchData');
            Route::get('{id}/delete', 'Accounting\TypeAccountsController@delete')->name('type_accounts.delete');
            Route::get('/{id}/history', 'Accounting\TypeAccountsController@history')->name('type_accounts.history');
            Route::get('/export', 'Accounting\TypeAccountsController@export')->name('export.list_type_account');
            Route::post('/importExcel', 'Accounting\TypeAccountsController@importExcel')->name('type_accounts.importExcel');
        });

        // vụ việc
        Route::group(['prefix' => 'works'], function() {
            Route::get('/', 'Accounting\WorksController@index')->name('works.index');
            Route::post('/', 'Accounting\WorksController@store')->name('works.store');
            Route::put('/{id}', 'Accounting\WorksController@update')->name('works.update');
            Route::get('/searchData', 'Accounting\WorksController@searchData')->name('works.searchData');
            Route::get('{id}/delete', 'Accounting\WorksController@delete')->name('works.delete');
            Route::get('{id}/checkHasAccounting', 'Accounting\WorksController@checkHasAccounting')->name('works.checkHasAccounting');
        });

        // Phiếu thu
        Route::group(['prefix' => 'receipts'], function() {
            Route::get('/', 'Accounting\ReceiptsController@index')->name('receipt.index');
            Route::post('/', 'Accounting\ReceiptsController@store')->name('receipt.store');
            Route::get('/create', 'Accounting\ReceiptsController@create')->name('receipt.create');
            Route::get('/{id}/show', 'Accounting\ReceiptsController@show')->name('receipt.show');
            Route::get('/searchData', 'Accounting\ReceiptsController@searchData')->name('receipt.searchData');
        });

        // Phiếu đề nghị thanh toán
        Route::group(['prefix' => 'payment_requests'], function() {
            Route::get('/', 'Accounting\PaymentRequestsController@index')->name('paymentRequest.index');
            Route::post('/', 'Accounting\PaymentRequestsController@store')->name('paymentRequest.store');
            Route::get('/{id}/show', 'Accounting\PaymentRequestsController@show')->name('paymentRequest.show');
            Route::get('/searchData', 'Accounting\PaymentRequestsController@searchData')->name('paymentRequest.searchData');
            Route::get('/{id}/print', 'Accounting\PaymentRequestsController@print')->name('paymentRequest.print');
        });

        // Phiếu đề nghị thanh toán hợp đồng dịch vụ
        Route::group(['prefix' => 'service_contract_payment_requests'], function() {
//            Route::get('/', 'Accounting\PaymentRequestsController@index')->name('paymentRequest.index');
            Route::post('/', 'Accounting\ServiceContractPaymentRequestController@store')->name('serviceContractPaymentRequests.store');
            Route::get('/{id}/show', 'Accounting\ServiceContractPaymentRequestController@show')->name('serviceContractPaymentRequests.show');
//            Route::get('/searchData', 'Accounting\PaymentRequestsController@searchData')->name('paymentRequest.searchData');
//            Route::get('/{id}/print', 'Accounting\PaymentRequestsController@print')->name('paymentRequest.print');
        });

        Route::group(['prefix' => 'costs'], function() {
            Route::get('/', 'Accounting\CostsController@index')->name('cost.index')->middleware('checkPermission:Quản lý chi phí');
            Route::post('/', 'Accounting\CostsController@store')->name('cost.store')->middleware('checkPermission:Quản lý chi phí');
            Route::put('/{id}', 'Accounting\CostsController@update')->name('cost.update')->middleware('checkPermission:Quản lý chi phí');
            Route::get('/{id}/delete', 'Accounting\CostsController@delete')->name('cost.delete')->middleware('checkPermission:Quản lý chi phí');
            Route::get('/searchData', 'Accounting\CostsController@searchData')->name('cost.searchData');
            Route::get('/{id}/getData', 'Accounting\CostsController@getData')->name('cost.getData');

        });

        Route::group(['prefix' => 'infos'], function() {
            Route::get('/activities', 'Accounting\AccountingInfosController@activities')->name('accountingInfo.activities');
        });

        Route::group(['prefix' => 'currencies'], function() {
            Route::get('/', 'Accounting\CurrencyController@index')->name('currencies.index');
            Route::post('/', 'Accounting\CurrencyController@store')->name('currencies.store');
            Route::put('/{id}', 'Accounting\CurrencyController@update')->name('currencies.update');
            Route::get('/{id}/delete', 'Accounting\CurrencyController@delete')->name('currencies.delete');
            Route::get('/searchData', 'Accounting\CurrencyController@searchData')->name('currencies.searchData');
        });

        Route::group(['prefix' => 'banks'], function() {
            Route::get('/', 'Accounting\BankController@index')->name('banks.index');
            Route::post('/', 'Accounting\BankController@store')->name('banks.store');
            Route::get('/{id}/edit', 'Accounting\BankController@edit')->name('banks.edit');
            Route::put('/{id}/update', 'Accounting\BankController@update')->name('banks.update');
            Route::get('/{id}/delete', 'Accounting\BankController@delete')->name('banks.delete');
            Route::get('/searchData', 'Accounting\BankController@searchData')->name('banks.searchData');

            Route::get('/branchSearchData', 'Accounting\BankController@branchSearchData')->name('banks.branch.searchData');
            Route::get('/getBranch', 'Accounting\BankController@getBranch')->name('banks.branch.get');
            Route::post('/add-branch', 'Accounting\BankController@addBranch')->name('banks.branch.add');
            Route::put('/edit-branch/{id}', 'Accounting\BankController@editBranch')->name('banks.branch.edit');
            Route::get('/{id}/delete-branch', 'Accounting\BankController@deleteBranch')->name('banks.branch.delete');

        });

        Route::group(['prefix' => 'account-banks'], function() {
            Route::get('/', 'Accounting\AccountBankController@index')->name('account_banks.index');
            Route::get('/searchData', 'Accounting\AccountBankController@searchData')->name('account_banks.searchData');
            Route::post('/', 'Accounting\AccountBankController@store')->name('account_banks.store');
            Route::put('/{id}/update', 'Accounting\AccountBankController@update')->name('account_banks.update');
            Route::get('/{id}/delete', 'Accounting\BankController@delete')->name('banks.delete');

        });

        Route::group(['prefix' => 'source-capitals'], function() {
            Route::get('/', 'Accounting\SourceCapitalController@index')->name('sourceCapitals.index');
            Route::get('/searchData', 'Accounting\SourceCapitalController@searchData')->name('sourceCapitals.searchData');
            Route::post('/', 'Accounting\SourceCapitalController@store')->name('sourceCapitals.store');
            Route::put('/{id}/update', 'Accounting\SourceCapitalController@update')->name('sourceCapitals.update');
            Route::get('/{id}/delete', 'Accounting\SourceCapitalController@delete')->name('sourceCapitals.delete');

        });

        Route::group(['prefix' => 'opening-contracts'], function() {
            Route::get('/', 'Accounting\OpeningContractController@index')->name('openingContracts.index');
            Route::get('/searchData', 'Accounting\OpeningContractController@searchData')->name('openingContracts.searchData');
            Route::get('/create', 'Accounting\OpeningContractController@create')->name('openingContracts.create');
            Route::get('/{id}/show', 'Accounting\OpeningContractController@show')->name('openingContracts.show');
            Route::post('/store', 'Accounting\OpeningContractController@store')->name('openingContracts.store');
            Route::get('/{id}/edit', 'Accounting\OpeningContractController@edit')->name('openingContracts.edit');
            Route::put('/{id}', 'Accounting\OpeningContractController@update')->name('openingContracts.update');
            Route::get('/{id}/getDataForBillIncomeRequest', 'Accounting\OpeningContractController@getDataForBillIncomeRequest')->name('openingContracts.getDataForBillIncomeRequest');
            Route::get('/{id}/getDataForBillPaymentRequest', 'Accounting\OpeningContractController@getDataForBillPaymentRequest')->name('openingContracts.getDataForBillIncomeRequest');
            Route::get('/{id}/delete', 'Accounting\OpeningContractController@delete')->name('openingContracts.delete');
            Route::get('/{id}/getDataForBillAdjustDeptRequest', 'Accounting\OpeningContractController@getDataForBillAdjustDeptRequest');
        });

        Route::group(['prefix' => 'coordinate-contracts'], function() {
            Route::get('/', 'Sale\Firm\CoordinateContractController@index')->name('coordinate.index');
            Route::get('/searchData', 'Sale\Firm\CoordinateContractController@searchData')->name('coordinate.searchData');
            Route::get('/printList', 'Sale\Firm\CoordinateContractController@printList')->name('coordinate.printList');
            Route::get('/exportList', 'Sale\Firm\CoordinateContractController@exportList')->name('coordinate.exportList');
        });

        Route::group(['prefix' => 'customer-dept'], function () {
            Route::get('/', 'Accounting\CustomerDeptController@index')->name('customer-dept');
            Route::get('/searchData', 'Accounting\CustomerDeptController@searchData')->name('customer-dept.searchData');
            Route::post('/', 'Accounting\CustomerDeptController@store')->name('customer-dept.store');
            Route::put('/{id}', 'Accounting\CustomerDeptController@update')->name('customer-dept.update');
            Route::get('/{id}/delete', 'Accounting\CustomerDeptController@delete')->name('customer-dept.delete');
        });

        Route::group(['prefix' => 'declare-debt-beginning', 'middleware' => 'checkPermission:Quản lý công nợ đầu kỳ'], function () {
            Route::get('/', 'Accounting\DeclareDebtBeginningController@index')->name('declareDebtBeginning.index');
            Route::get('/searchData', 'Accounting\DeclareDebtBeginningController@searchData')->name('declareDebtBeginning.searchData');
            Route::post('/', 'Accounting\DeclareDebtBeginningController@store')->name('declareDebtBeginning.store');
            Route::put('/{id}', 'Accounting\DeclareDebtBeginningController@update')->name('declareDebtBeginning.update');
            Route::get('/{id}/delete', 'Accounting\DeclareDebtBeginningController@delete')->name('declareDebtBeginning.delete');
        });

        //Khai báo đầu kỳ công nợ nhà cung cấp
        Route::group(['prefix' => 'declare-debt-supplier-beginning'], function () {
            Route::get('/', 'Accounting\DeclareDebtSupplierBeginningController@index')->name('declareDebtSupplierBeginning.index');
            Route::get('/searchData', 'Accounting\DeclareDebtSupplierBeginningController@searchData')->name('declareDebtSupplierBeginning.searchData');
            Route::get('/{id}/show', 'Accounting\DeclareDebtSupplierBeginningController@show')->name('declareDebtSupplierBeginning.show');
            Route::post('/', 'Accounting\DeclareDebtSupplierBeginningController@store')->name('declareDebtSupplierBeginning.store');
            Route::put('/{id}', 'Accounting\DeclareDebtSupplierBeginningController@update')->name('declareDebtSupplierBeginning.update');
            Route::get('/{id}/delete', 'Accounting\DeclareDebtSupplierBeginningController@delete')->name('declareDebtSupplierBeginning.delete');
        });

        // Danh mục Hợp đồng mua đầu kỳ
        Route::group(['prefix' => 'buy-debt-contract-beginning'], function () {
            Route::get('/', 'Contract\BuyDebtBeginningController@index')->name('buyDebtBeginning.index');
            Route::get('/searchData', 'Contract\BuyDebtBeginningController@searchData')->name('buyDebtBeginning.searchData');
            Route::post('/store', 'Contract\BuyDebtBeginningController@store')->name('buyDebtBeginning.store');
            Route::put('/{id}', 'Contract\BuyDebtBeginningController@update')->name('buyDebtBeginning.update');
            Route::get('/{id}/delete', 'Contract\BuyDebtBeginningController@delete')->name('buyDebtBeginning.delete');
            Route::get('/create', 'Contract\BuyDebtBeginningController@create')->name('buyDebtBeginning.create');
            Route::get('/{id}/show', 'Contract\BuyDebtBeginningController@show')->name('buyDebtBeginning.show');
            Route::get('/{id}/edit', 'Contract\BuyDebtBeginningController@edit')->name('buyDebtBeginning.edit');
            Route::get('/printList', 'Contract\BuyDebtBeginningController@printList')->name('buyDebtBeginning.printList');
            Route::get('/exportList', 'Contract\BuyDebtBeginningController@exportList')->name('buyDebtBeginning.exportList');
            Route::get('/exportList', 'Contract\BuyDebtBeginningController@exportList')->name('buyDebtBeginning.exportList');
            Route::get('/{id}/getDataForBillPaymentRequest', 'Contract\BuyDebtBeginningController@getDataForBillPaymentRequest');
        });

        Route::group(['prefix' => 'declare-limit-debt'], function () {
            Route::get('/', 'Accounting\DeclareLimitDebtController@index')->name('DeclareLimitDebt.index');
            Route::get('/searchData', 'Accounting\DeclareLimitDebtController@searchData')->name('DeclareLimitDebt.searchData');
            Route::post('/{id}/update', 'Accounting\DeclareLimitDebtController@update')->name('DeclareLimitDebt.update');
        });

        Route::group(['prefix' => 'account'], function () {
            Route::get('/', 'Accounting\AccountController@index')->name('account.index');
            Route::get('/create', 'Accounting\AccountController@create')->name('account.create');
            Route::get('/searchData', 'Accounting\AccountController@searchData')->name('account.searchData');
            Route::get('/{id}/edit', 'Accounting\AccountController@edit')->name('account.edit');
            Route::post('/', 'Accounting\AccountController@store')->name('account.store');
            Route::put('/{id}', 'Accounting\AccountController@update')->name('account.update');
            Route::get('/{id}/delete', 'Accounting\AccountController@delete')->name('account.delete');
            Route::get('/{id}/lock', 'Accounting\AccountController@lock')->name('account.lock');
            Route::get('/{id}/unlock', 'Accounting\AccountController@unlock')->name('account.unlock');
            Route::get('/{id}/history', 'Accounting\AccountController@history')->name('account.history');

            Route::get('/print', 'Accounting\AccountController@print')->name('print.list_account_root');
            Route::get('/export', 'Accounting\AccountController@export')->name('export.list_account_root');
            Route::post('/importExcel', 'Accounting\AccountController@importExcel')->name('importExcel.list_account_root');
        });

        Route::group(['prefix' => 'account_details'], function () {
            Route::get('/list-detail-debt-employee', 'Accounting\AccountDetailController@listDetailDebtEmployee')->name('account-detail.listDetailDebtEmployee');
            Route::get('/searchDataDebtEmployee', 'Accounting\AccountDetailController@searchDataDebtEmployee')->name('account-detail.searchDataDebtEmployee');

            Route::get('/balance-debt-employee', 'Accounting\AccountDetailController@balanceDebtEmployee')->name('account-detail.balance-debt-employee');
            Route::get('/searchDataBalanceEmployee', 'Accounting\AccountDetailController@searchDataBalanceEmployee')->name('account-detail.searchDataBalanceEmployee');

            Route::get('/', 'Accounting\AccountDetailController@index')->name('account-detail.index');
            Route::get('/balance-debt', 'Accounting\AccountDetailController@balanceDebt')->name('account-detail.balance-debt');

            Route::get('/searchData', 'Accounting\AccountDetailController@searchData')->name('account-detail.searchData');
            Route::get('/searchDataBalance', 'Accounting\AccountDetailController@searchDataBalance')->name('account-detail.searchDataBalance');

            Route::get('/export', 'Accounting\AccountDetailController@export')->name('account-detail.export');
            Route::get('/print', 'Accounting\AccountDetailController@print')->name('account-detail.print');
            Route::get('/get-invoiceable-detail', 'Accounting\AccountDetailController@getInvoiceableDetail')->name('account-detail.getInvoiceableDetail');

            Route::get('/print/balance-debt', 'Accounting\AccountDetailController@printBalanceDebt')->name('account-detail.print.blancedebt');
            Route::get('/export/balance-debt', 'Accounting\AccountDetailController@exportBalanceDebt')->name('account-detail.export.blancedebt');

            Route::get('/account-detail-book', 'Accounting\AccountDetailController@accountDetailBook')->name('account-detail.account-detail-book');
            Route::get('/searchDataAccountDetailBook', 'Accounting\AccountDetailController@searchDataAccountDetailBook')->name('account-detail.searchDataAccountDetailBook');
            Route::get('/account-detail-book/print', 'Accounting\AccountDetailController@accountDetailBookPrint')->name('account-detail.accountDetailBookPrint');
            Route::get('/account-detail-book/export', 'Accounting\AccountDetailController@accountDetailBookExport')->name('account-detail.accountDetailBookExport');

            Route::get('export/list-detail-debt-employee', 'Accounting\AccountDetailController@exportDebtEmployee')->name('account-detail.listDetailDebtEmployee.export');
            Route::get('print/list-detail-debt-employee', 'Accounting\AccountDetailController@printDebtEmployee')->name('account-detail.listDetailDebtEmployee.print');
        });

        Route::group(['prefix' => 'report_limit_debts'], function () {
            Route::get('/', 'Accounting\ReportLimitDebtController@index')->name('report_limit_debts.index');
            Route::get('/searchDataCustomer', 'Accounting\ReportLimitDebtController@searchDataCustomer')->name('report_limit_debts.searchDataCustomer');
            Route::get('/searchDataEmployee', 'Accounting\ReportLimitDebtController@searchDataEmployee')->name('report_limit_debts.searchDataEmployee');
            Route::get('/getDebtCustomerByEmployee', 'Accounting\ReportLimitDebtController@getDebtCustomerByEmployee')->name('report_limit_debts.getDebtCustomerByEmployee');
            Route::get('/getDebtEmployeeByCustomer', 'Accounting\ReportLimitDebtController@getDebtEmployeeByCustomer')->name('report_limit_debts.getDebtEmployeeByCustomer');
        });

        Route::group(['prefix' => 'indentures'], function() {
            Route::get('/', 'Accounting\IndentureController@index')->name('indenture.index');
            Route::post('/', 'Accounting\IndentureController@store')->name('indenture.store');
            Route::put('/{id}', 'Accounting\IndentureController@update')->name('indenture.update');
            Route::get('/{id}/delete', 'Accounting\IndentureController@delete')->name('indenture.delete');
            Route::get('/searchData', 'Accounting\IndentureController@searchData')->name('indenture.searchData');
        });

        Route::group(['prefix' => 'type-depts'], function() {
            Route::get('/', 'Accounting\TypeDeptController@index')->name('type-dept.index');
            Route::post('/', 'Accounting\TypeDeptController@store')->name('type-dept.store');
            Route::put('/{id}', 'Accounting\TypeDeptController@update')->name('type-dept.update');
            Route::get('/{id}/delete', 'Accounting\TypeDeptController@delete')->name('type-dept.delete');
            Route::get('/searchData', 'Accounting\TypeDeptController@searchData')->name('type-dept.searchData');
        });

        Route::group(['prefix' => 'debt-reminders'], function() {
            Route::get('/', 'Accounting\DebtRemindersController@index')->name('debtReminders.index');
            Route::get('/searchData', 'Accounting\DebtRemindersController@searchData')->name('debtReminders.searchData');
            Route::get('/list', 'Accounting\DebtRemindersController@list')->name('debtReminders.list');
        });
    });


    Route::group(['prefix' => 'product_versions'], function() {
		Route::get('/{id}', 'Common\ProductVersionsController@show')->name('proVersionList')->middleware('checkPermission:Xem hàng hóa');
	});

    Route::group(['prefix' => 'roles', 'middleware' => 'checkPermission:Quản lý chức vụ'], function () {
		Route::get('/create', 'Common\RolesController@create')->name('roleCreate');
		Route::post('/', 'Common\RolesController@store')->name('roleStore');
		Route::get('/{id}/edit', 'Common\RolesController@edit')->name('roleEdit');
        Route::get('/{id}/delete', 'Common\RolesController@delete')->name('roleDelete');
        Route::get('/{id}/copy', 'Common\RolesController@copy')->name('roleCopy');
		Route::put('/{id}', 'Common\RolesController@update')->name('roleUpdate');
        Route::get('/', 'Common\RolesController@index')->name('roleIndex');
        Route::get('/searchData', 'Common\RolesController@searchData')->name('roles.searchData');
        Route::get('/exportExcel', 'Common\RolesController@exportExcel')->name('roles.exportExcel');
		Route::get('/exportCSV', 'Common\RolesController@exportCSV')->name('roles.exportCSV');
        Route::get('/exportPDF', 'Common\RolesController@exportPDF')->name('roles.exportPDF');
	});

    // danh mục chức vụ (mới)
    Route::group(['prefix' => 'roles2', 'middleware' => 'checkPermission:Quản lý chức vụ'], function() {
        Route::get('/', 'Common\Role2Controller@index')->name('roles2.index');
        Route::get('/searchData', 'Common\Role2Controller@searchData')->name('roles2.searchData');
        Route::post('/', 'Common\Role2Controller@store')->name('roles2.store');
        Route::put('/{id}/update', 'Common\Role2Controller@update')->name('roles2.update');
        Route::get('/{id}/delete', 'Common\Role2Controller@delete')->name('roles2.delete');
    });

    // quản lý vị trí làm việc
    Route::group(['prefix' => 'working-positions', 'middleware' => 'checkPermission:Quản lý vị trí công việc'], function() {
        Route::get('/', 'Common\WorkingPositionController@index')->name('workingPositions.index');
        Route::get('/searchData', 'Common\WorkingPositionController@searchData')->name('workingPositions.searchData');
        Route::post('/', 'Common\WorkingPositionController@store')->name('workingPositions.store');
        Route::put('/{id}/update', 'Common\WorkingPositionController@update')->name('workingPositions.update');
        Route::get('/{id}/delete', 'Common\WorkingPositionController@delete')->name('workingPositions.delete');
    });

    // Quản lý tài khoản
	Route::group(['prefix' => 'employees'], function () {
        Route::group(['middleware' => 'checkPermission:Quản lý tài khoản'], function () {
            Route::get('/create', 'Common\EmployeesController@create')->name('employeeCreate');
            Route::post('/', 'Common\EmployeesController@store')->name('employeeStore');
            Route::get('/', 'Common\EmployeesController@index')->name('employeeIndex');
            Route::get('/{id}/edit', 'Common\EmployeesController@edit')->name('employeeEdit');
            Route::get('/{id}/delete', 'Common\EmployeesController@delete')->name('employeeDelete');
            Route::put('/{id}', 'Common\EmployeesController@update')->name('employeeUpdate');
            Route::get('/searchData', 'Common\EmployeesController@searchData')->name('employee.searchData');
            Route::get('/doimatkhau', 'Common\EmployeesController@doimatkhau')->name('employee.doimatkhau');
        });

        Route::get('/searchDataEmployee', 'Common\EmployeesController@searchDataEmployee')->name('employee.searchDataEmployee');
        Route::get('/searchEmployeeByKeyword', 'Common\EmployeesController@searchEmployeeByKeyword')->name('employee.searchEmployeeByKeyword');
        Route::get('/{id}/getDataEmployee', 'Common\EmployeesController@getDataEmployee');
        Route::get('/checkHasPermission', 'Common\EmployeesController@checkHasPermission')->name('employee.checkHasPermission');
    });

    // Quản lý đăng ký khách hàng
	Route::group(['prefix' => 'customer_registers'], function () {
        Route::get('/', 'Sale\CustomerRegistersController@index')->name('customerRegister.index');
        Route::get('/forEmployee', 'Sale\CustomerRegistersController@forEmployee')->name('customerRegister.forEmployee');
        Route::get('/searchData', 'Sale\CustomerRegistersController@searchData')->name('customerRegister.searchData');
        Route::get('/{id}/cancel', 'Sale\CustomerRegistersController@cancel')->name('customerRegister.cancel');
    });

    // Quản lý hồ sơ nhân viên
    Route::group(['prefix' => 'employee_infos'], function () {
		Route::get('/create', 'Common\EmployeeInfosController@create')->name('employeeInfoCreate')->middleware('checkPermission:Thêm hồ sơ');
		Route::post('/', 'Common\EmployeeInfosController@store')->name('employeeInfoStore')->middleware('checkPermission:Thêm hồ sơ');
        Route::get('/', 'Common\EmployeeInfosController@index')->name('employeeInfoIndex')->middleware('checkPermission:Xem hồ sơ');
        Route::get('/{id}/basic', 'Common\EmployeeInfosController@basic')->name('employeeInfoBasic')->middleware('checkPermission:Quản lý tài khoản');
		Route::get('/{id}/show', 'Common\EmployeeInfosController@show')->name('employeeInfoShow');
		Route::get('/{id}/edit', 'Common\EmployeeInfosController@edit')->name('employeeInfoEdit')->middleware('checkPermission:Sửa hồ sơ');
        Route::post('/{id}', 'Common\EmployeeInfosController@update')->name('employeeInfoUpdate')->middleware('checkPermission:Sửa hồ sơ');
		Route::get('/{id}/delete', 'Common\EmployeeInfosController@delete')->name('employeeInfoDelete')->middleware('checkPermission:Xóa hồ sơ');
        Route::get('/searchData', 'Common\EmployeeInfosController@searchData')->name('employeeInfo.searchData')->middleware('checkPermission:Xem hồ sơ');
        Route::post('/importExcel', 'Common\EmployeeInfosController@importExcel')->name('employeeInfo.importExcel')->middleware('checkPermission:Thêm hồ sơ');
        Route::get('/{id}/histories', 'Common\EmployeeInfosController@showHistories')->name('employeeInfo.showHistories')->middleware('checkPermission:Xem hồ sơ');
        Route::get('/{id}/history-statuses', 'Common\EmployeeInfosController@showHistoryStatus')->name('employeeInfo.showHistoryStatus');
        Route::get('/exportExcel', 'Common\EmployeeInfosController@exportExcel')->name('employeeInfo.exportExcel')->middleware('checkPermission:Xem hồ sơ');
		Route::get('/exportCSV', 'Common\EmployeeInfosController@exportCSV')->name('employeeInfo.exportCSV')->middleware('checkPermission:Xem hồ sơ');
        Route::get('/exportPDF', 'Common\EmployeeInfosController@exportPDF')->name('employeeInfo.exportPDF')->middleware('checkPermission:Xem hồ sơ');
        Route::get('/statistics/{departmentId}', 'Common\EmployeeInfosController@statisticsEmployeeByDepartment')->name('employeeInfo.statistics');
    });

    // Quản lý thông tin khách hàng
    Route::group(['prefix' => 'customers'], function () {
        Route::get('/', 'Sale\CustomersController@index')->name('customerIndex')->middleware('checkPermission:Xem khách hàng');
		Route::get('/create', 'Sale\CustomersController@create')->name('customerCreate')->middleware('checkPermission:Thêm khách hàng');
		Route::post('/', 'Sale\CustomersController@store')->name('customerStore')->middleware('checkPermission:Thêm khách hàng');
		Route::get('/{id}/edit', 'Sale\CustomersController@edit')->name('customerEdit')->middleware('checkPermission:Sửa khách hàng');
        Route::get('/searchContact', 'Sale\CustomersController@searchContact')->name('customerSearchContact');
        Route::post('/addContact', 'Sale\CustomersController@addContact')->name('customerAddContact');
        Route::put('/updateContact', 'Sale\CustomersController@updateContact')->name('customerUpdateContact');
        Route::post('/searchContactCustomer', 'Sale\CustomersController@searchContactCustomer')->name('searchContactCustomer');
        Route::post('/delivery', 'Sale\CustomersController@addDelivery')->name('customerAddDelivery');
        Route::put('/delivery/{id}', 'Sale\CustomersController@updateDelivery')->name('customerUpdateDelivery');
        Route::get('/delivery/{id}/delete', 'Sale\CustomersController@deleteDelivery')->name('customerDeleteDelivery');
        Route::put('/{id}', 'Sale\CustomersController@update')->name('customerUpdate');
        Route::post('/customerMediaUpdate/{id}', 'Sale\CustomersController@customerMediaUpdate')->name('customerMediaUpdate')->middleware('checkPermission:Sửa khách hàng');
		Route::get('/{id}/delete', 'Sale\CustomersController@delete')->name('customerDelete')->middleware('checkPermission:Xóa khách hàng');
		Route::get('/{id}/unlock', 'Sale\CustomersController@unlock')->name('customerUnlock')->middleware('checkPermission:Xóa khách hàng');
        Route::get('/searchData', 'Sale\CustomersController@searchData')->name('customers.searchData');
        Route::get('/searchCustomerByKeywords', 'Sale\CustomersController@searchCustomerByKeywords')->name('customers.searchCustomerByKeywords');
        Route::get('/{id}/show', 'Sale\CustomersController@show')->name('customerShow')->middleware('checkPermission:Xem khách hàng');
        Route::get('/{id}/history', 'Sale\CustomerHistoriesController@history')->name('customerHistory')->middleware('checkPermission:Xem lịch sử khách hàng');
        Route::get('/{id}/version', 'Sale\CustomerHistoriesController@version')->name('customerVersion')->middleware('checkPermission:Xem lịch sử khách hàng');
        Route::post('/importExcel', 'Sale\CustomersController@importExcel')->name('customers.importExcel')->middleware('checkPermission:Thêm khách hàng');
        Route::get('/exportExcel', 'Sale\CustomersController@exportExcel')->name('customers.exportExcel')->middleware('checkPermission:Xuất dữ liệu khách hàng');
		Route::get('/exportCSV', 'Sale\CustomersController@exportCSV')->name('customers.exportCSV')->middleware('checkPermission:Xuất dữ liệu khách hàng');
        Route::get('/exportPDF', 'Sale\CustomersController@exportPDF')->name('customers.exportPDF')->middleware('checkPermission:Xuất dữ liệu khách hàng');
        Route::get('/{id}/getDataForSupplier', 'Sale\CustomersController@getDataForSupplier')->name('customers.getDataForSupplier')->middleware('checkPermission:Thêm nhà cung cấp');
        Route::get('/{id}/manager', 'CustomerManagerController@show')->name('customerManager')->middleware('checkPermission:Xem khách hàng');
        Route::post('/{id}/add-external-equipment', 'CustomerManagerController@addExternalEquipment')->name('customerManager.addExternalEquipment')->middleware('checkPermission:Xem khách hàng');
        Route::get('/getListProductOfCustomer', 'CustomerManagerController@getListProductOfCustomer')->name('customerManager.getListProductOfCustomer');
        Route::get('/getListExtendProductsOfCustomer', 'CustomerManagerController@getListExtendProductsOfCustomer')->name('customerManager.getListExtendProductsOfCustomer');
        Route::post('/{id}/add-external-equipment/{externalEquipmentId}', 'CustomerManagerController@updateExternalEquipment')->name('customerManager.updateExternalEquipment')->middleware('checkPermission:Xem khách hàng');
        Route::post('/{id}/update-product-customer', 'CustomerManagerController@updateProductCustomer')->name('customerManager.updateProductCustomer')->middleware('checkPermission:Xem khách hàng');

        Route::post('/{id}/add-old-equipment', 'CustomerManagerController@addOldEquipment')->name('customerManager.addOldEquipment')->middleware('checkPermission:Xem khách hàng');
        Route::post('/{id}/add-old-equipment-customer', 'CustomerManagerController@addOldEquipmentService')->name('customerManager.addOldEquipmentCustomer');
        Route::post('/{id}/add-external-equipment-customer', 'CustomerManagerController@addExternalEquipmentService')->name('customerManager.addExternalEquipmentCustomer');
        Route::post('/{id}/add-old-equipment/{oldEquipmentId}', 'CustomerManagerController@updateOldEquipment')->name('customerManager.updateOldEquipment')->middleware('checkPermission:Xem khách hàng');
        Route::get('/delete-old-equipment/{oldEquipmentId}', 'CustomerManagerController@deleteOldEquipment')->name('customerManager.deleteOldEquipment')->middleware('checkPermission:Xem khách hàng');
        Route::get('/delete-ex-equipment/{exEquipmentId}', 'CustomerManagerController@deleteExternalEquipment')->name('customerManager.deleteExternalEquipment')->middleware('checkPermission:Xem khách hàng');
        Route::get('/{id}/getDataCustomer', 'Sale\CustomersController@getDataCustomer')->name('customer.getDataCustomer');

        Route::get('/customer-demands', 'Sale\CustomerDemandController@index')->name('customerDemands.index');
        Route::get('/customer-demands/searchData', 'Sale\CustomerDemandController@searchData')->name('customerDemands.searchData');
        Route::post('/customer-demands', 'Sale\CustomerDemandController@store')->name('customerDemands.store');
        Route::post('/fastStore/customer-demands', 'Sale\CustomerDemandController@fastStore')->name('customerDemands.fastStore');
        Route::put('/customer-demands/{id}/update', 'Sale\CustomerDemandController@update')->name('customerDemands.update');
        Route::get('/customer-demands/{id}/delete', 'Sale\CustomerDemandController@delete')->name('customerDemands.delete');
        Route::get('/customer-demands/{id}/block', 'Sale\CustomerDemandController@block')->name('customerDemands.block');
        // thêm nhanh số điện thoại
        Route::post('/createPhoneCustomer', 'Sale\CustomersController@createPhoneCustomer')->name('customer.createPhoneCustomer');
        Route::get('/getInfoContact', 'Sale\CustomersController@getInfoContact')->name('customer.getInfoContact');

        Route::post('/submitEditContact', 'Sale\CustomersController@submitEditContact')->name('customer.submitEditContact');
        Route::post('/submitUsageStatus', 'Sale\CustomersController@submitUsageStatus')->name('customer.submitUsageStatus');
        Route::get('/get-detail-external-old', 'Sale\CustomersController@getDetailExternalOld')->name('customer.getDetailExternalOld');
        Route::get('/get-detail-external-equipment', 'Sale\CustomersController@getDetailExternalEquipment')->name('customer.getDetailExternalEquipment');

        Route::post('/{id}/deleteFile', 'Sale\CustomersController@deleteFile')->name('customer.deleteFile');
        Route::get('/{id}/getCustomerAccounts', 'Sale\CustomersController@getCustomerAccounts')->name('customer.getCustomerAccounts');

    });

    // Quản lý thông tin nhà cung cấp
    Route::group(['prefix' => 'suppliers'], function () {
        Route::get('/', 'Sale\SuppliersController@index')->name('suppliers.index')->middleware('checkPermission:Xem nhà cung cấp');
		Route::get('/create', 'Sale\SuppliersController@create')->name('suppliers.create')->middleware('checkPermission:Thêm nhà cung cấp');
		Route::post('/', 'Sale\SuppliersController@store')->name('suppliers.store')->middleware('checkPermission:Thêm nhà cung cấp');
		Route::get('/{id}/edit', 'Sale\SuppliersController@edit')->name('suppliers.edit')->middleware('checkPermission:Sửa nhà cung cấp');
        Route::put('/{id}', 'Sale\SuppliersController@update')->name('suppliers.update')->middleware('checkPermission:Sửa nhà cung cấp');
		Route::get('/{id}/delete', 'Sale\SuppliersController@delete')->name('suppliers.delete')->middleware('checkPermission:Xóa nhà cung cấp');
        Route::get('/searchData', 'Sale\SuppliersController@searchData')->name('suppliers.searchData')->middleware('checkPermission:Xem nhà cung cấp');
        Route::get('/{id}/show', 'Sale\SuppliersController@show')->name('suppliers.show')->middleware('checkPermission:Xem nhà cung cấp');
        Route::get('/{id}/history', 'Sale\SuppliersController@history')->name('suppliers.history')->middleware('checkPermission:Xem lịch sử nhà cung cấp');
        Route::get('/{id}/version', 'Sale\SuppliersController@version')->name('suppliers.version')->middleware('checkPermission:Xem lịch sử nhà cung cấp');
        Route::post('/importExcel', 'Sale\SuppliersController@importExcel')->name('suppliers.importExcel')->middleware('checkPermission:Thêm nhà cung cấp');
        Route::get('/exportExcel', 'Sale\SuppliersController@exportExcel')->name('suppliers.exportExcel')->middleware('checkPermission:Xem nhà cung cấp');
		Route::get('/exportCSV', 'Sale\SuppliersController@exportCSV')->name('suppliers.exportCSV')->middleware('checkPermission:Xem nhà cung cấp');
        Route::get('/exportPDF', 'Sale\SuppliersController@exportPDF')->name('suppliers.exportPDF')->middleware('checkPermission:Xem nhà cung cấp');
        Route::get('/{id}/getData', 'Sale\SuppliersController@getData')->name('suppliers.getData');
        Route::get('/{id}/getDataSupplier', 'Sale\SuppliersController@getDataSupplier')->name('suppliers.getDataSupplier');

        Route::get('/{id}/configEmployee','Sale\SuppliersController@configEmployee')->name('suppliers.configEmployee');
        Route::get('/{id}/configEmployee/searchData','Sale\SuppliersController@configEmployeeSearchData')->name('suppliers.configEmployee.searchData');
        Route::post('{id}/configEmployee/update','Sale\SuppliersController@configEmployeeUpdate')->name('suppliers.configEmployee.update');


        Route::get('getBuyer', 'Sale\SuppliersController@getBuyer')->name('suppliers.getBuyer');
        Route::get('/searchSupplierByKeywords', 'Sale\SuppliersController@searchSuppliersByKeywords')->name('suppliers.searchSupplierByKeywords');
        Route::get('/searchSupplierNationByKeywords', 'Sale\SuppliersController@searchSuppliersNationByKeywords')->name('suppliers.searchSuppliersNationByKeywords');

    });

    Route::group(['prefix' => 'pick_up_address'], function () {
        Route::get('/', 'Common\PickUpAddressController@index')->name('PickUpAddress.index')->middleware('checkPermission:Cập nhật địa chỉ lấy hàng');
        Route::get('/searchData', 'Common\PickUpAddressController@searchData')->name('PickUpAddress.searchData')->middleware('checkPermission:Cập nhật địa chỉ lấy hàng');
        Route::post('/{id}/update', 'Common\PickUpAddressController@update')->name('PickUpAddress.update')->middleware('checkPermission:Cập nhật địa chỉ lấy hàng');
    });

    // Video huong dan
    Route::group(['prefix' => 'tutorials'], function () {
        Route::get('/', 'Common\TutorialsController@index')->name('tutorial.index')->middleware('checkPermission:Quản lý hướng dẫn');
		Route::get('/create', 'Common\TutorialsController@create')->name('tutorial.create')->middleware('checkPermission:Quản lý hướng dẫn');
		Route::post('/', 'Common\TutorialsController@store')->name('tutorial.store')->middleware('checkPermission:Quản lý hướng dẫn');
		Route::get('/{id}/edit', 'Common\TutorialsController@edit')->name('tutorial.edit')->middleware('checkPermission:Quản lý hướng dẫn');
        Route::put('/{id}', 'Common\TutorialsController@update')->name('tutorial.update')->middleware('checkPermission:Quản lý hướng dẫn');
		Route::get('/{id}/delete', 'Common\TutorialsController@delete')->name('tutorial.delete')->middleware('checkPermission:Quản lý hướng dẫn');
        Route::get('/show', 'Common\TutorialsController@show')->name('tutorial.show');
        Route::get('/searchData', 'Common\TutorialsController@searchData')->name('tutorial.searchData')->middleware('checkPermission:Quản lý hướng dẫn');
    });

    // Bài viết huong dan
    Route::group(['prefix' => 'posts'], function () {
        Route::get('/', 'Website\PostController@index')->name('post.index');
		Route::get('/create', 'Website\PostController@create')->name('post.create');
		Route::post('/', 'Website\PostController@store')->name('post.store');
		Route::get('/{id}/edit', 'Website\PostController@edit')->name('post.edit');
        Route::post('/{id}', 'Website\PostController@update')->name('post.update');
		Route::get('/{id}/delete', 'Website\PostController@delete')->name('post.delete');
		Route::get('/getDataPost', 'Website\PostController@getDataPost')->name('post.getDataPost');
        Route::get('/huong-dan-su-dung', 'Website\PostController@showPage')->name('post.showPage');
        Route::get('/thong-bao-cap-nhap-phan-mem', 'Website\PostController@showAllNotify')->name('post.showAllNotify');
        Route::get('bai-viet/{slug}', 'Website\PostController@show')->name('post.show');
        Route::get('/searchData', 'Website\PostController@searchData')->name('post.searchData');
    });

    // Quản lý báo giá
    Route::group(['prefix' => 'quotations'], function () {
        Route::get('/', 'QuotationsController@index')->name('quotationIndex');
        Route::get('/all', 'QuotationsController@all')->name('quotationAll');
        Route::get('/{id}/show', 'QuotationsController@showByJson')->name('quotationShow');
        Route::get('/{id}/getDataForContract', 'QuotationsController@getDataForContract')->name('quotationGetDataForContract');
        Route::get('/{id}/getDataForSaleOrder', 'QuotationsController@getDataForSaleOrder')->name('quotation.getDataForSaleOrder');
        Route::get('/{id}/getDataForRuleContract', 'QuotationsController@getDataForRuleContract')->name('quotation.getDataForRuleContract');
        Route::get('/{id}/showData', 'QuotationsController@show')->name('quotationShowData');
		Route::get('/create', 'QuotationsController@create')->name('quotationCreate')->middleware('checkPermission:Thêm báo giá');
        Route::post('/', 'QuotationsController@store')->name('quotationStore')->middleware('checkPermission:Thêm báo giá');
        Route::get('/{id}/edit', 'QuotationsController@edit')->name('quotationEdit');
        Route::get('/{id}/delete', 'QuotationsController@delete')->name('quotationDelete');
        Route::put('/{id}', 'QuotationsController@update')->name('quotationUpdate');
        Route::get('/searchData', 'QuotationsController@searchData')->name('quotation.searchData');
        Route::get('/{id}/print', 'QuotationsController@print')->name('quotation.print');
        Route::get('/{id}/printExtraContent', 'QuotationsController@printExtraContent')->name('quotation.printExtraContent');
        Route::get('/{id}/print-merchandise', 'QuotationsController@printMerchandise')->name('quotation.printMerchandise');
        Route::get('/{id}/print-specifications', 'QuotationsController@printSpecifications')->name('quotation.printSpecifications');
        Route::get('/{id}/excel', 'QuotationsController@exportExcel')->name('quotation.exportExcel')->middleware('checkPermission:Xuất Excel báo giá');
        Route::get('/{id}/preview', 'QuotationsController@preview')->name('quotation.preview');

        Route::get('/{id}/view-merchandise', 'QuotationsController@viewMerchandise')->name('quotation.viewMerchandise');
        Route::get('/{id}/view-specifications', 'QuotationsController@viewSpecifications')->name('quotation.viewSpecifications');

        Route::get('/exportExcelList', 'QuotationsController@exportExcelList')->name('quotation.exportExcelList');
        Route::get('/exportPDFList', 'QuotationsController@exportPDFList')->name('quotation.exportPDFList');
        Route::get('/{id}/exportExtraContentExcel', 'QuotationsController@exportExtraContentExcel')->name('quotation.exportExtraContentExcel')->middleware('checkPermission:Xuất Excel báo giá');
        Route::post('/{id}/registerCustomer', 'QuotationsController@registerCustomer')->name('quotation.registerCustomer')->middleware('checkPermission:Thêm báo giá');
        Route::get('/{id}/registerCustomerInfo', 'QuotationsController@registerCustomerInfo')->name('quotation.registerCustomerInfo')->middleware('checkPermission:Thêm báo giá');
        Route::get('/{id}/tmpProductChange', 'QuotationsController@tmpProductChange')->name('quotation.tmpProductChange');
        Route::post('/{id}/tmpProductChangeStore', 'QuotationsController@tmpProductChangeStore')->name('quotation.tmpProductChangeStore');
    });

    Route::group(['prefix' => 'quotation_all'], function () {
        // Route::get('/', 'Sale\QuotationAllController@index')->name('quotationAll.index');
        Route::get('/getTemplateOptions', 'Sale\QuotationAllController@getTemplateOptions')->name('quotationAll.getTemplateOptions');
        Route::get('/searchData', 'Sale\QuotationAllController@searchData')->name('quotationAll.searchData');
        Route::get('/create', 'Sale\QuotationAllController@create')->name('quotationAll.create');
        Route::get('/{id}/getVatOptions', 'Sale\QuotationAllController@getVatOptions')->name('quotationAll.getVatOptions');
        Route::get('/getStatistical', 'Sale\QuotationAllController@getStatistical')->name('quotationAll.getStatistical');

    });

    Route::group(['prefix' => 'contracts'], function () {
        Route::get('/', 'ContractsController@index')->name('contractIndex');
		Route::get('/install', 'ContractsController@install')->name('contract.install');
        Route::get('/searchData', 'ContractsController@searchData')->name('contract.searchData');
        Route::get('/create', 'ContractsController@create')->name('contractCreate')->middleware('checkPermission:Thêm hợp đồng');
        Route::post('/', 'ContractsController@store')->name('contractStore')->middleware('checkPermission:Thêm hợp đồng');
        Route::post('/{id}/accept', 'ContractsController@accept')->name('contractAccept');
        Route::get('/{id}/delete', 'ContractsController@delete')->name('contractDelete');
        Route::get('/{id}/show', 'ContractsController@show')->name('contractShow');
        Route::get('/{id}/edit', 'ContractsController@edit')->name('contractEdit');
        Route::get('/{id}/print', 'ContractsController@print')->name('contract.print');
        Route::get('/{id}/printGuarantee', 'ContractsController@printGuarantee')->name('contract.printGuarantee');
        Route::get('/{id}/exportDocx', 'ContractsController@exportDocx')->name('contract.exportDocx');
        Route::get('/{id}/preview', 'ContractsController@preview')->name('contract.preview');
        Route::post('/{id}/changeApprover', 'ContractsController@changeApprover')->name('contract.changeApprover');
        Route::get('/exportExcelList', 'ContractsController@exportExcelList')->name('contract.exportExcelList');
        Route::get('/exportPDFList', 'ContractsController@exportPDFList')->name('contract.exportPDFList');

        Route::get('/listContractWaitingSettlement', 'ContractsController@listContractWaitingSettlement')->name('contract.listContractWaitingSettlement');
        Route::put('/updateListContractWaitingSettlement', 'ContractsController@updateListContractWaitingSettlement')->name('contract.updateListContractWaitingSettlement');
        Route::get('/listContractWaitingSettlementData', 'ContractsController@listContractWaitingSettlementData')->name('contract.listContractWaitingSettlementData');
        Route::get('/listContractEligibleMonthlyAccounting', 'ContractsController@listContractEligibleMonthlyAccounting')->name('contract.listContractEligibleMonthlyAccounting');
        Route::get('/listContractEligibleMonthlyAccountingData', 'ContractsController@listContractEligibleMonthlyAccountingData')->name('contract.listContractEligibleMonthlyAccountingData');

        Route::get('/exportListContractWaitingSettlement', 'ContractsController@exportListContractWaitingSettlement')->name('contract.exportListContractWaitingSettlement');
        Route::get('/printListContractWaitingSettlement', 'ContractsController@printListContractWaitingSettlement')->name('contract.printListContractWaitingSettlement');

        Route::get('/exportListContractEligibleMonthlyAccounting', 'ContractsController@exportListContractEligibleMonthlyAccounting')->name('contract.exportListContractEligibleMonthlyAccounting');
        Route::get('/printListContractEligibleMonthlyAccounting', 'ContractsController@printListContractEligibleMonthlyAccounting')->name('contract.printListContractEligibleMonthlyAccounting');

        Route::put('/{id}', 'ContractsController@update')->name('contractUpdate');

        Route::get('/{id}/exportExtraContentDocx', 'ContractsController@exportExtraContentDocx')->name('contract.exportExtraContentDocx');
        Route::get('/{id}/exportExtraProductExcel', 'ContractsController@exportExtraProductExcel')->name('contract.exportExtraProductExcel');
        Route::get('/{id}/exportExtraContentExcel', 'ContractsController@exportExtraContentExcel')->name('contract.exportExtraContentExcel');
        Route::get('/{id}/exportExtraPromotionExcel', 'ContractsController@exportExtraPromotionExcel')->name('contract.exportExtraPromotionExcel');
        Route::get('/{id}/printExtraContent', 'ContractsController@printExtraContent')->name('contract.printExtraContent');
        Route::get('/{id}/printExtraContentProduct', 'ContractsController@printExtraContentProduct')->name('contract.printExtraContentProduct');
        Route::get('/{id}/printExtraContentPromotion', 'ContractsController@printExtraContentPromotion')->name('contract.printExtraContentPromotion');
        Route::get('/{id}/requestApprove', 'ContractsController@requestApprove')->name('contract.requestApprove');
        Route::get('/{id}/paymentManage', 'ContractsController@paymentManage')->name('contract.paymentManage');
        Route::get('/{id}/quotations', 'ContractsController@getQuotations')->name('contract.getQuotations');
        Route::get('/{id}/getDataForWarehouseExport', 'ContractsController@getDataForWarehouseExport')->name('contract.getDataForWarehouseExport');
        Route::get('/{id}/getDataForBorrowSell', 'ContractsController@getDataForBorrowSell')->name('contract.getDataForBorrowSell');
        Route::get('/{id}/getDataForDeliveryManage', 'ContractsController@getDataForDeliveryManage')->name('contract.getDataForDeliveryManage');
        // Route::post('/{id}/validApprove', 'ContractsController@validApprove')->name('contract.validApprove');
        Route::get('/{id}/printAccounting', 'ContractsController@printAccounting')->name('contract.printAccounting');
		Route::get('/{id}/printShortAccounting', 'ContractsController@printShortAccounting')->name('contract.printShortAccounting');
		Route::post('/{id}/printExpectAccounting', 'ContractsController@printExpectAccounting')->name('contract.printExpectAccounting');
        Route::get('/{id}/exportAccounting', 'ContractsController@exportAccounting')->name('contract.exportAccounting');
        Route::get('/{id}/print-acceptance-delivery-report', 'ContractsController@printAcceptanceDeliveryReport')->name('contract.printAcceptanceDeliveryReport');
        Route::get('/{id}/printSpecifications', 'ContractsController@printSpecifications')->name('contract.printSpecifications');
        Route::post('/{id}/changeValidApprover', 'ContractsController@changeValidApprover')->name('contract.changeValidApprover');
        Route::post('/{id}/validApproveRequest', 'ContractsController@validApproveRequest')->name('contract.validApproveRequest');
        Route::get('/{id}/validApprove', 'ContractsController@validApprove')->name('contract.validApprove');
        Route::post('/{id}/validApproveAccept', 'ContractsController@validApproveAccept')->name('contract.validApproveAccept');
        Route::post('/{id}/validApproveReject', 'ContractsController@validApproveReject')->name('contract.validApproveReject');
        Route::post('/{id}/updateDocuments', 'ContractsController@updateDocuments')->name('contract.updateDocuments');
        Route::get('/{id}/deliveryManage', 'ContractsController@deliveryManage')->name('contract.deliveryManage');
        Route::get('/{id}/getDataForAnnex', 'ContractsController@getDataForAnnex')->name('contract.getDataForAnnex');
		Route::get('/{id}/getDataForAdditionAnnex', 'ContractsController@getDataForAdditionAnnex')->name('contract.getDataForAdditionAnnex');
		Route::get('/{id}/validApproveRequestForm', 'ContractsController@validApproveRequestForm')->name('contract.validApproveRequestForm');
		Route::get('/{id}/getExportSummary', 'ContractsController@getExportSummary')->name('contract.getExportSummary');
		Route::post('/{id}/updatePayments', 'ContractsController@updatePayments')->name('contract.updatePayments');
		Route::get('/{id}/getDataForInstallEstimate', 'ContractsController@getDataForInstallEstimate')->name('contract.getDataForInstallEstimate');
		Route::get('/{id}/getDataForBillIncomeRequest', 'ContractsController@getDataForBillIncomeRequest')->name('contract.getDataForBillIncomeRequest');
		Route::get('/{id}/getDataForBillAdjustDeptRequest', 'ContractsController@getDataForBillAdjustDeptRequest')->name('contract.getDataForBillAdjustDeptRequest');
		Route::get('/{id}/getDataForBillPaymentRequest', 'ContractsController@getDataForBillPaymentRequest')->name('contract.getDataForBillPaymentRequest');
        Route::get('/{id}/getDataForServiceExport', 'ContractsController@getDataForServiceExport')->name('contract.getDataForServiceExport');
        Route::get('/{id}/printScheduleProduct', 'ContractsController@printScheduleProduct')->name('contract.printScheduleProduct');
        Route::get('/{id}/preview-support-accounting', 'ContractsController@previewSupportAccounting')->name('contract.previewSupportAccounting');


        Route::get('/{id}/approve', 'ContractsController@approve')->name('contract.approve');
        Route::post('/{id}/changeApprover2', 'ContractsController@changeApprover2')->name('contract.changeApprover2');
        Route::post('/{id}/validApproveRequest2', 'ContractsController@validApproveRequest2')->name('contract.validApproveRequest2');

        Route::get('/getContractsUnfinished', 'ContractsController@getContractsUnfinished')->name('contract.getContractsUnfinished');
    });

    // Xem hỗ trợ hạch toán
    Route::group(['prefix' => 'support-accounting'], function () {
        Route::get('/', 'Sale\SupportAccountingController@index')->name('supportAccounting.index')->middleware('checkPermission:Xem danh danh sách hỗ trợ hạch toán');
        Route::get('/searchData', 'Sale\SupportAccountingController@searchData')->name('supportAccounting.searchData')->middleware('checkPermission:Xem danh danh sách hỗ trợ hạch toán');
        Route::get('/{id}/preview', 'Sale\SupportAccountingController@preview')->name('supportAccounting.preview');
        Route::get('/{id}/show', 'Sale\SupportAccountingController@show')->name('supportAccounting.show');
    });

    // Search tìm kiếm các modal
    Route::group(['prefix' => 'modal_data'], function () {
        Route::get('/searchProduct', 'Common\SearchController@searchProduct')->name('searchProduct');
        Route::get('/searchProductStockBuyer', 'Common\SearchController@searchProductStockBuyer')->name('searchProductStockBuyer');
        Route::get('/searchEmployee', 'Common\SearchController@searchEmployee')->name('searchEmployee');
        Route::get('/searchAllEmployee', 'Common\SearchController@searchAllEmployee')->name('searchAllEmployee');
        Route::get('/searchCustomer', 'Common\SearchController@searchCustomer')->name('searchCustomer');
        Route::get('/searchObject', 'Common\SearchController@searchObject')->name('searchObject');
        Route::get('/searchContract', 'Common\SearchController@searchContract')->name('searchContract');
        Route::get('/searchFirmContract', 'Common\SearchController@searchFirmContract')->name('searchFirmContract');
        Route::get('/searchAllContract', 'Common\SearchController@searchAllContract')->name('searchAllContract');
        Route::get('/searchContractForPaymentSupplier', 'Common\SearchController@searchContractForPaymentSupplier')->name('searchContractForPaymentSupplier');
        Route::get('/searchContract2', 'Common\SearchController@searchContract2')->name('searchContract2');
        Route::get('/searchContractImport', 'Common\SearchController@searchContractImport')->name('searchContractImport');
        Route::get('/searchProductWithContract', 'Common\SearchController@searchProductWithContract')->name('searchProductWithContract');
        Route::get('/searchCustomerWithContract', 'Common\SearchController@searchCustomerWithContract')->name('searchCustomerWithContract');
        Route::get('/searchProductImportExport', 'Common\SearchController@searchProductImportExport')->name('searchProductImportExport');
        Route::get('/searchProductExportRequest', 'Common\SearchController@searchProductExportRequest')->name('searchProductExportRequest');
        Route::get('/searchAllProductExportRequest', 'Common\SearchController@searchAllProductExportRequest')->name('searchAllProductExportRequest');
        Route::get('/searchAllBillRequest', 'Common\SearchController@searchAllBillRequest')->name('searchAllBillRequest');
        Route::get('/searchCost', 'Common\SearchController@searchCost')->name('searchCost');
        Route::get('/searchProduct2', 'Common\SearchController@searchProduct2')->name('searchProduct2');
        Route::get('/searchDataForUpdateProductScreen', 'Common\SearchController@searchDataForUpdateProductScreen')->name('searchDataForUpdateProductScreen');

        Route::get('/searchWarehouseExportAndImport', 'Common\SearchController@searchWarehouseExportAndImport')->name('searchWarehouseExportAndImport');
        Route::get('/searchProductExportAndImport', 'Common\SearchController@searchProductExportAndImport')->name('searchProductExportAndImport');

        Route::get('/searchBuyContract', 'Common\SearchController@searchBuyContract')->name('searchBuyContract');

        Route::get('/searchSupplier', 'Common\SearchController@searchSupplier')->name('searchSupplier');

        Route::get('/searchWrAssignTask', 'Common\SearchController@searchWrAssignTask')->name('searchWrAssignTask');

    });

    // Quản lý mẫu in
    Route::group(['prefix' => 'report_templates', 'middleware' => 'checkPermission:Quản lý mẫu in'], function () {
		Route::get('/', 'Common\ReportTemplatesController@index')->name('templateIndex');
		Route::get('/{id}/edit', 'Common\ReportTemplatesController@edit')->name('templateEdit');
		Route::put('/{id}', 'Common\ReportTemplatesController@update')->name('templateUpdate');
		Route::get('/searchData', 'Common\ReportTemplatesController@searchData')->name('template.searchData');

		Route::get('/change-pass', 'Common\ReportTemplatesController@changePass');
    });

    // Quản lý mẫu in v2
    Route::group(['prefix' => 'print-templates', 'middleware' => 'checkPermission:Quản lý mẫu in'], function () {
        Route::get('/', 'Common\PrintTemplateController@index')->name('printTemplate.index');
        Route::get('/create', 'Common\PrintTemplateController@create')->name('printTemplate.create');
        Route::post('/', 'Common\PrintTemplateController@store')->name('printTemplate.store');
        Route::get('/{id}/edit', 'Common\PrintTemplateController@edit')->name('printTemplate.edit');
        Route::get('/{id}/delete', 'Common\PrintTemplateController@delete')->name('printTemplate.delete');
        Route::put('/{id}', 'Common\PrintTemplateController@update')->name('printTemplate.update');
        Route::get('/searchData', 'Common\PrintTemplateController@searchData')->name('printTemplate.searchData');
    });

    // Quản lý biến mẫu in
    Route::group(['prefix' => 'print-template-variables', 'middleware' => 'checkPermission:Quản lý mẫu in'], function () {
        Route::get('/get-variables', 'Common\PrintTemplateVariableController@getVariables')->name('print-template-variable.get-variables');
        Route::get('/update-variables/{printTemplateType}', 'Common\PrintTemplateVariableController@update');
    });

    // Quản lý điều khoản báo giá
    Route::group(['prefix' => 'quotation_terms', 'middleware' => 'checkPermission:Quản lý điều khoản báo giá'], function () {
        Route::get('/', 'Common\QuotationTermsController@index')->name('quotationTerms.index');
        Route::get('create', 'Common\QuotationTermsController@create')->name('quotationTerms.create');
        Route::post('/', 'Common\QuotationTermsController@store')->name('quotationTerms.store');
        Route::get('/{id}/edit', 'Common\QuotationTermsController@edit')->name('quotationTerms.edit');
        Route::post('/{id}', 'Common\QuotationTermsController@update')->name('quotationTerms.update');
        Route::get('/{id}/delete', 'Common\QuotationTermsController@delete')->name('quotationTerms.delete');
        Route::get('/searchData', 'Common\QuotationTermsController@searchData')->name('quotationTerms.searchData');
    });

    // Quản lý điều khoản phương thức thanh toán
    Route::group(['prefix' => 'payment_method_terms', 'middleware' => 'checkPermission:Quản lý điều khoản phương thức thanh toán'], function () {
        Route::get('/', 'Common\PaymentMethodTermsController@index')->name('paymentMethodTerms.index');
        Route::get('create', 'Common\PaymentMethodTermsController@create')->name('paymentMethodTerms.create');
        Route::post('/', 'Common\PaymentMethodTermsController@store')->name('paymentMethodTerms.store');
        Route::get('/{id}/edit', 'Common\PaymentMethodTermsController@edit')->name('paymentMethodTerms.edit');
        Route::post('/{id}', 'Common\PaymentMethodTermsController@update')->name('paymentMethodTerms.update');
        Route::get('/{id}/delete', 'Common\PaymentMethodTermsController@delete')->name('paymentMethodTerms.delete');
        Route::get('/searchData', 'Common\PaymentMethodTermsController@searchData')->name('paymentMethodTerms.searchData');
    });

    // Cấu hình hệ thống
    Route::group(['prefix' => 'configs', 'middleware' => 'checkPermission:Cấu hình hệ thống'], function () {
		Route::get('/edit', 'Common\ConfigsController@edit')->name('configs.edit');
		Route::post('/', 'Common\ConfigsController@update')->name('configs.update');
    });

    // Quản lý quốc gia
    Route::group(['prefix' => 'nations'], function () {
        Route::get('/', 'Common\NationsController@index')->name('nationsIndex');
        Route::post('/', 'Common\NationsController@store')->name('nationStore');
        Route::put('/{id}', 'Common\NationsController@update')->name('nationUpdate');
        Route::get('/{id}/delete', 'Common\NationsController@delete')->name('nationDelete');
        Route::get('/searchData', 'Common\NationsController@searchData')->name('nations.searchData');
        Route::post('/import', 'Common\NationsController@import')->name('nations.import');
    });

    // Quản lý tỉnh
    Route::group(['prefix' => 'provinces'], function () {
        Route::get('/', 'Common\ProvincesController@index')->name('provincesIndex');
        Route::post('/', 'Common\ProvincesController@store')->name('provinceStore');
        Route::put('/{id}', 'Common\ProvincesController@update')->name('provinceUpdate');
        Route::get('/{id}/delete', 'Common\ProvincesController@delete')->name('provinceDelete');
        Route::get('/searchData', 'Common\ProvincesController@searchData')->name('provinces.searchData');
        Route::get('/getDataForEdit', 'Common\ProvincesController@getDataForEdit')->name('provinces.getDataForEdit');
    });

    // Quản lý huyện
    Route::group(['prefix' => 'districts'], function () {
        Route::get('/', 'Common\DistrictsController@index')->name('districtsIndex');
        Route::post('/', 'Common\DistrictsController@store')->name('districtStore');
        Route::put('/{id}', 'Common\DistrictsController@update')->name('districtUpdate');
        Route::get('/{id}/delete', 'Common\DistrictsController@delete')->name('districtDelete');
        Route::get('/searchData', 'Common\DistrictsController@searchData')->name('districts.searchData');
    });

     // Quản lý danh mục lái xe
     Route::group(['prefix' => 'drives'], function () {
        Route::get('/', 'Common\DrivesController@index')->name('drives.index');
        Route::post('/', 'Common\DrivesController@store')->name('drives.store');
        Route::put('/{id}', 'Common\DrivesController@update')->name('drives.update');
        Route::get('/{id}/delete', 'Common\DrivesController@delete')->name('drives.delete');
        Route::get('/searchData', 'Common\DrivesController@searchData')->name('drives.searchData');
    });

    Route::group(['prefix' => 'vehicle_categories', 'middleware' => 'checkPermission:Quản lý dòng xe'], function () {
        Route::get('/', 'Common\VehicleCategoryController@index')->name('vehicleCategory.index');
        Route::post('/', 'Common\VehicleCategoryController@store')->name('vehicleCategory.store');
        Route::post('/{id}', 'Common\VehicleCategoryController@update')->name('vehicleCategory.update');
        Route::get('/{id}/delete', 'Common\VehicleCategoryController@delete')->name('vehicleCategory.delete');
        Route::get('/searchData', 'Common\VehicleCategoryController@searchData')->name('vehicleCategory.searchData');
    });

    Route::group(['prefix' => 'fuels', 'middleware' => 'checkPermission:Quản lý loại nhiên liệu'], function () {
        Route::get('/', 'Common\FuelController@index')->name('fuel.index');
        Route::post('/', 'Common\FuelController@store')->name('fuel.store');
        Route::post('/{id}', 'Common\FuelController@update')->name('fuel.update');
        Route::get('/{id}/delete', 'Common\FuelController@delete')->name('fuel.delete');
        Route::get('/searchData', 'Common\FuelController@searchData')->name('fuel.searchData');
    });

    Route::group(['prefix' => 'vehicle_payloads', 'middleware' => 'checkPermission:Quản lý trọng tải xe'], function () {
        Route::get('/', 'Common\VehiclePayloadController@index')->name('vehiclePayload.index');
        Route::post('/', 'Common\VehiclePayloadController@store')->name('vehiclePayload.store');
        Route::post('/{id}', 'Common\VehiclePayloadController@update')->name('vehiclePayload.update');
        Route::get('/{id}/delete', 'Common\VehiclePayloadController@delete')->name('vehiclePayload.delete');
        Route::get('/searchData', 'Common\VehiclePayloadController@searchData')->name('vehiclePayload.searchData');
    });

    Route::group(['prefix' => 'vehicle_life'], function () {
        Route::get('/', 'Common\VehicleLifeController@index')->name('vehicleLife.index');
        Route::post('/', 'Common\VehicleLifeController@store')->name('vehicleLife.store');
        Route::post('/{id}', 'Common\VehicleLifeController@update')->name('vehicleLife.update');
        Route::get('/{id}/delete', 'Common\VehicleLifeController@delete')->name('vehicleLife.delete');
        Route::get('/searchData', 'Common\VehicleLifeController@searchData')->name('vehicleLife.searchData');
    });

    Route::group(['prefix' => 'roads'], function () {
        Route::group(['middleware' => 'checkPermission:Quản lý tuyến đường'], function () {
            Route::get('/', 'Common\RoadController@index')->name('road.index');
            Route::post('/', 'Common\RoadController@store')->name('road.store');
            Route::post('/{id}', 'Common\RoadController@update')->name('road.update');
            Route::get('/{id}/delete', 'Common\RoadController@delete')->name('road.delete');
        });
        Route::get('/getRoadByProvince', 'Common\RoadController@getRoadByProvince')->name('road.getRoadByProvince');
        Route::get('/searchData', 'Common\RoadController@searchData')->name('road.searchData');
        Route::get('/searchRoadByName', 'Common\RoadController@searchRoadByName')->name('road.searchRoadByName');
    });

    Route::group(['prefix' => 'delivery_start_points', 'middleware' => 'checkPermission:Quản lý tuyến đường'], function () {
        Route::get('/', 'Common\DeliveryStartPointController@index')->name('deliveryStartPoint.index');
        Route::post('/', 'Common\DeliveryStartPointController@store')->name('deliveryStartPoint.store');
        Route::put('/{id}', 'Common\DeliveryStartPointController@update')->name('deliveryStartPoint.update');
        Route::get('/{id}/delete', 'Common\DeliveryStartPointController@delete')->name('deliveryStartPoint.delete');
        Route::get('/searchData', 'Common\DeliveryStartPointController@searchData')->name('deliveryStartPoint.searchData');
    });

    // Quản lý danh mục hãng xe
    Route::group(['prefix' => 'vehicle-manufacts'], function () {
        Route::get('/', 'Common\VehicleManufactController@index')->name('vehicleManufact.index');
        Route::post('/', 'Common\VehicleManufactController@store')->name('vehicleManufact.store');
        Route::post('/{id}', 'Common\VehicleManufactController@update')->name('vehicleManufact.update');
        Route::get('/{id}/delete', 'Common\VehicleManufactController@delete')->name('vehicleManufact.delete');
        Route::get('/searchData', 'Common\VehicleManufactController@searchData')->name('vehicleManufact.searchData');
        Route::get('/{id}/brands', 'Common\VehicleManufactController@brands')->name('vehicleManufact.brands');
    });

    // Quản lý danh mục biển số xe
    Route::group(['prefix' => 'license-plates'], function () {
        Route::get('/', 'Common\LicensePlatesController@index')->name('licensePlate.index');
        Route::post('/', 'Common\LicensePlatesController@store')->name('licensePlate.store');
        Route::post('/{id}', 'Common\LicensePlatesController@update')->name('licensePlate.update');
        Route::get('/{id}/delete', 'Common\LicensePlatesController@delete')->name('licensePlate.delete');
        Route::get('/searchData', 'Common\LicensePlatesController@searchData')->name('licensePlate.searchData');
    });

    // Quản lý danh mục Thương hiệu xe
    Route::group(['prefix' => 'vehicle-brands'], function () {
        Route::get('/', 'Common\VehicleBrandController@index')->name('vehicleBrand.index');
        Route::post('/', 'Common\VehicleBrandController@store')->name('vehicleBrand.store');
        Route::post('/{id}', 'Common\VehicleBrandController@update')->name('vehicleBrand.update');
        Route::get('/{id}/delete', 'Common\VehicleBrandController@delete')->name('vehicleBrand.delete');
        Route::get('/searchData', 'Common\VehicleBrandController@searchData')->name('vehicleBrand.searchData');
    });

    // Quản lý danh mục Model xe
    Route::group(['prefix' => 'vehicle-models'], function () {
        Route::get('/', 'Common\VehicleModelController@index')->name('vehicleModel.index');
        Route::post('/', 'Common\VehicleModelController@store')->name('vehicleModel.store');
        Route::post('/{id}', 'Common\VehicleModelController@update')->name('vehicleModel.update');
        Route::get('/{id}/delete', 'Common\VehicleModelController@delete')->name('vehicleModel.delete');
        Route::get('/searchData', 'Common\VehicleModelController@searchData')->name('vehicleModel.searchData');

        Route::get('/view-import', 'Common\VehicleModelController@viewImport')->name('vehicleModel.viewImport');
        Route::post('/view-import/import-brand', 'Common\VehicleModelController@importVehicleBrand')->name('vehicleModel.importVehicleBrand');
        Route::post('/view-import/import-model', 'Common\VehicleModelController@importVehicleModel')->name('vehicleModel.importVehicleModel');
    });

    // Quản lý danh mục xe
    Route::group(['prefix' => 'vehicles'], function () {
        Route::get('/', 'Common\VehiclesController@index')->name('vehicle.index');
        Route::get('/create', 'Common\VehiclesController@create')->name('vehicle.create');
        Route::get('/{id}/edit', 'Common\VehiclesController@edit')->name('vehicle.edit');
        Route::post('/', 'Common\VehiclesController@store')->name('vehicle.store');
        Route::post('/{id}', 'Common\VehiclesController@update')->name('vehicle.update');
        Route::get('/{id}/delete', 'Common\VehiclesController@delete')->name('vehicle.delete');
        Route::get('/searchData', 'Common\VehiclesController@searchData')->name('vehicle.searchData');
        Route::get('/getRoadInfo', 'Common\VehiclesController@getRoadInfo')->name('vehicle.getRoadInfo');
    });

    Route::group(['prefix' => 'delivery_quotations', 'middleware' => 'checkPermission:Quản lý chi phí vận chuyển'], function () {
        Route::get('/', 'Common\DeliveryQuotationController@index')->name('DeliveryQuotation.index');
        Route::get('/create', 'Common\DeliveryQuotationController@create')->name('DeliveryQuotation.create');
        Route::get('/{id}/edit', 'Common\DeliveryQuotationController@edit')->name('DeliveryQuotation.edit');
        Route::get('/{id}/copy', 'Common\DeliveryQuotationController@copy')->name('DeliveryQuotation.copy');
        Route::get('/{id}/show', 'Common\DeliveryQuotationController@show')->name('DeliveryQuotation.show');
        Route::post('/', 'Common\DeliveryQuotationController@store')->name('DeliveryQuotation.store');
        Route::post('/{id}', 'Common\DeliveryQuotationController@update')->name('DeliveryQuotation.update');
        Route::get('/{id}/delete', 'Common\DeliveryQuotationController@delete')->name('DeliveryQuotation.delete');
        Route::get('/searchData', 'Common\DeliveryQuotationController@searchData')->name('DeliveryQuotation.searchData');
        Route::get('{id}/exportExcel', 'Common\DeliveryQuotationController@exportExcel')->name('DeliveryQuotation.exportExcel');
    });

    Route::group(['prefix' => 'delivery_cost_summaries'], function () {
        Route::group(['prefix' => '', 'middleware' => 'checkPermission:Quản lý chi phí vận chuyển'], function () {
            Route::get('/', 'Common\DeliveryCostSummaryController@index')->name('DeliveryCostSummary.index');
            Route::get('/create', 'Common\DeliveryCostSummaryController@create')->name('DeliveryCostSummary.create');
            Route::get('/{id}/edit', 'Common\DeliveryCostSummaryController@edit')->name('DeliveryCostSummary.edit');
            Route::post('/', 'Common\DeliveryCostSummaryController@store')->name('DeliveryCostSummary.store');
            Route::get('checkQuotationImport', 'Common\DeliveryCostSummaryController@checkQuotationImport')->name('DeliveryCostSummary.checkQuotationImport');
            Route::post('quotationImport', 'Common\DeliveryCostSummaryController@quotationImport')->name('DeliveryCostSummary.quotationImport');
            Route::post('updateExtraPrice', 'Common\DeliveryCostSummaryController@updateExtraPrice')->name('DeliveryCostSummary.updateExtraPrice');
            Route::post('updatePayLoadRoads', 'Common\DeliveryCostSummaryController@updatePayLoadRoads')->name('DeliveryCostSummary.updatePayLoadRoads');
            Route::post('/{id}', 'Common\DeliveryCostSummaryController@update')->name('DeliveryCostSummary.update');
            Route::get('/{id}/delete', 'Common\DeliveryCostSummaryController@delete')->name('DeliveryCostSummary.delete');
            Route::post('/{id}/deleteFile', 'Common\DeliveryCostSummaryController@deleteFile')->name('DeliveryCostSummary.deleteFile');
            Route::get('{id}/exportExcel', 'Common\DeliveryCostSummaryController@exportExcel')->name('DeliveryCostSummary.exportExcel');
        });
        Route::post('/{id}/approve', 'Common\DeliveryCostSummaryController@approve')->name('DeliveryCostSummary.approve');
        Route::get('/forApprover', 'Common\DeliveryCostSummaryController@forApprover')->name('DeliveryCostSummary.forApprover');
        Route::get('/{id}/show', 'Common\DeliveryCostSummaryController@show')->name('DeliveryCostSummary.show');
        Route::get('/searchData', 'Common\DeliveryCostSummaryController@searchData')->name('DeliveryCostSummary.searchData');
    });

    Route::group(['prefix' => 'delivery_contracts'], function () {
        Route::group(['prefix' => '', 'middleware' => 'checkPermission:Quản lý chi phí vận chuyển'], function () {
            Route::get('/', 'Common\DeliveryContractController@index')->name('deliveryContract.index');
            Route::get('/create', 'Common\DeliveryContractController@create')->name('deliveryContract.create');
            Route::get('/create2', 'Common\DeliveryContractController@create2')->name('deliveryContract.create2');
            Route::get('/{id}/edit', 'Common\DeliveryContractController@edit')->name('deliveryContract.edit');
            Route::get('/annex', 'Common\DeliveryContractController@annex')->name('deliveryContract.annex');
            Route::get('/{id}/annexEdit', 'Common\DeliveryContractController@annexEdit')->name('deliveryContract.annexEdit');
            Route::get('/{id}/getDataForAnnex', 'Common\DeliveryContractController@getDataForAnnex')->name('deliveryContract.getDataForAnnex');
            Route::post('/annexStore', 'Common\DeliveryContractController@annexStore')->name('deliveryContract.annexStore');
            Route::post('/{id}/annexUpdate', 'Common\DeliveryContractController@annexUpdate')->name('deliveryContract.annexUpdate');
            Route::post('/', 'Common\DeliveryContractController@store')->name('deliveryContract.store');
            Route::post('/{id}', 'Common\DeliveryContractController@update')->name('deliveryContract.update');
            Route::get('/{id}/delete', 'Common\DeliveryContractController@delete')->name('deliveryContract.delete');
            Route::post('/{id}/deleteFile', 'Common\DeliveryContractController@deleteFile')->name('deliveryContract.deleteFile');
            Route::get('/{id}/print', 'Common\DeliveryContractController@print')->name('deliveryContract.print');
			Route::get('/{id}/printList', 'Common\DeliveryContractController@printList')->name('deliveryContract.printList');
			Route::get('/{id}/exportList', 'Common\DeliveryContractController@exportList')->name('deliveryContract.exportList');
            Route::post('/{id}/updateWarehouse', 'Common\DeliveryContractController@updateWarehouse')->name('deliveryContract.updateWarehouse');
            Route::get('/checkCloseContract', 'Common\DeliveryContractController@checkCloseContract')->name('deliveryContract.checkCloseContract');
            Route::post('/{id}/importExcel', 'Common\DeliveryContractController@importExcel')->name('deliveryContract.importExcel');

        });
        Route::get('/calculateDeliveryCost', 'Common\DeliveryContractController@calculateDeliveryCost')->name('deliveryContract.calculateDeliveryCost');
        Route::post('/calculate/shippingCost', 'Common\DeliveryContractController@calculateShippingCost')->name('deliveryContract.calculateShippingCost');
        Route::get('/all', 'Common\DeliveryContractController@all')->name('deliveryContract.all');
        Route::get('/{id}/show', 'Common\DeliveryContractController@show')->name('deliveryContract.show');
        Route::post('/{id}/approve', 'Common\DeliveryContractController@approve')->name('deliveryContract.approve');
        Route::get('/searchData', 'Common\DeliveryContractController@searchData')->name('deliveryContract.searchData');
    });

    Route::group(['prefix' => 'arrange_deliveries'], function () {
        Route::get('/', 'Warehouse\ArrangeGoodController@index')->name('arrangeGood.index');
        Route::get('/searchData', 'Warehouse\ArrangeGoodController@searchData')->name('arrangeGood.searchData');
        Route::post('/store', 'Warehouse\ArrangeGoodController@store')->name('arrangeGood.store');
        Route::post('/edit', 'Warehouse\ArrangeGoodController@edit')->name('arrangeGood.edit');
        Route::get('/{id}/delete', 'Warehouse\ArrangeGoodController@delete')->name('arrangeGood.delete');
        Route::get('reportArrangeGoodBySupplier', 'Warehouse\ArrangeGoodController@reportArrangeGoodBySupplier')->name('arrangeGood.reportArrangeGoodBySupplier');
        Route::get('/reportArrangeGoodBySupplierSearchData', 'Warehouse\ArrangeGoodController@reportArrangeGoodBySupplierSearchData')->name('arrangeGood.reportArrangeGoodBySupplierSearchData');
        Route::get('/print/reportArrangeGoodBySupplier', 'Warehouse\ArrangeGoodController@printReportArrangeGoodBySupplier')->name('arrangeGood.printReportArrangeGoodBySupplier');
        Route::get('/export/exportReportArrangeGoodBySupplier', 'Warehouse\ArrangeGoodController@exportReportArrangeGoodBySupplier')->name('arrangeGood.exportReportArrangeGoodBySupplier');


        Route::get('reportArrangeGoodByEmployee', 'Warehouse\ArrangeGoodController@reportArrangeGoodByEmployee')->name('arrangeGood.reportArrangeGoodByEmployee');
        Route::get('reportArrangeGoodByEmployeeSearchData', 'Warehouse\ArrangeGoodController@reportArrangeGoodByEmployeeSearchData')->name('arrangeGood.reportArrangeGoodByEmployeeSearchData');
        Route::get('/print/reportArrangeGoodByEmployee', 'Warehouse\ArrangeGoodController@printReportArrangeGoodByEmployee')->name('arrangeGood.printReportArrangeGoodByEmployee');
        Route::get('/export/exportReportArrangeGoodByEmployee', 'Warehouse\ArrangeGoodController@exportReportArrangeGoodByEmployee')->name('arrangeGood.exportReportArrangeGoodByEmployee');

        Route::get('reportArrangeGoodByEmployeeDetail', 'Warehouse\ArrangeGoodController@reportArrangeGoodByEmployeeDetail')->name('arrangeGood.reportArrangeGoodByEmployeeDetail');
        Route::get('reportArrangeGoodByEmployeeDetailSearchData', 'Warehouse\ArrangeGoodController@reportArrangeGoodByEmployeeDetailSearchData')->name('arrangeGood.reportArrangeGoodByEmployeeDetailSearchData');
        Route::get('/print/printReportArrangeGoodDetailByEmployee', 'Warehouse\ArrangeGoodController@printReportArrangeGoodDetailByEmployee')->name('arrangeGood.printReportArrangeGoodDetailByEmployee');
        Route::get('/export/exportReportArrangeGoodDetailByEmployee', 'Warehouse\ArrangeGoodController@exportReportArrangeGoodDetailByEmployee')->name('arrangeGood.exportReportArrangeGoodDetailByEmployee');
    });

    Route::group(['prefix' => 'tanphat_deliveries', 'middleware' => 'checkPermission:Quản lý chi phí vận chuyển'], function () {
        Route::get('/', 'Common\TanPhatDeliveryController@index')->name('tanPhatDelivery.index');
        Route::get('/create', 'Common\TanPhatDeliveryController@create')->name('tanPhatDelivery.create');
        Route::get('/{id}/edit', 'Common\TanPhatDeliveryController@edit')->name('tanPhatDelivery.edit');
        Route::get('/{id}/copy', 'Common\TanPhatDeliveryController@copy')->name('tanPhatDelivery.copy');
        Route::get('/{id}/show', 'Common\TanPhatDeliveryController@show')->name('tanPhatDelivery.show');
        Route::post('/', 'Common\TanPhatDeliveryController@store')->name('tanPhatDelivery.store');
        Route::post('/updateVehicle', 'Common\TanPhatDeliveryController@updateVehicle')->name('tanPhatDelivery.updateVehicle');
        Route::post('/{id}', 'Common\TanPhatDeliveryController@update')->name('tanPhatDelivery.update');
        Route::get('/{id}/delete', 'Common\TanPhatDeliveryController@delete')->name('tanPhatDelivery.delete');
        Route::get('/searchData', 'Common\TanPhatDeliveryController@searchData')->name('tanPhatDelivery.searchData');
    });

    Route::group(['prefix' => 'tanphat_other_deliveries', 'middleware' => 'checkPermission:Quản lý chi phí vận chuyển'], function () {
//        Route::get('/', 'Common\TanPhatOtherDeliveryController@index')->name('tanPhatOtherDelivery.index');
//        Route::post('/', 'Common\TanPhatOtherDeliveryController@store')->name('tanPhatOtherDelivery.store');
//        Route::post('/{id}', 'Common\TanPhatOtherDeliveryController@update')->name('tanPhatOtherDelivery.update');
//        Route::get('/{id}/delete', 'Common\TanPhatOtherDeliveryController@delete')->name('tanPhatOtherDelivery.delete');
//        Route::get('/searchData', 'Common\TanPhatOtherDeliveryController@searchData')->name('tanPhatOtherDelivery.searchData');
    });

    Route::group(['prefix' => 'other_delivery_trips', 'middleware' => 'checkPermission:Thủ kho'], function () {
        Route::get('/', 'Common\OtherDeliveryTripController@index')->name('otherDeliveryTrip.index');
        Route::get('/all', 'Common\OtherDeliveryTripController@all')->name('otherDeliveryTrip.all');
        Route::get('/create', 'Common\OtherDeliveryTripController@create')->name('otherDeliveryTrip.create');
        Route::get('/{id}/getData', 'Common\OtherDeliveryTripController@getData')->name('otherDeliveryTrip.getData');
        Route::get('/{id}/edit', 'Common\OtherDeliveryTripController@edit')->name('otherDeliveryTrip.edit');
        Route::post('/', 'Common\OtherDeliveryTripController@store')->name('otherDeliveryTrip.store');
        Route::post('/{id}', 'Common\OtherDeliveryTripController@update')->name('otherDeliveryTrip.update');
        Route::get('/{id}/delete', 'Common\OtherDeliveryTripController@delete')->name('otherDeliveryTrip.delete');
        Route::get('/searchData', 'Common\OtherDeliveryTripController@searchData')->name('otherDeliveryTrip.searchData');
        Route::get('/{id}/show', 'Common\OtherDeliveryTripController@show')->name('otherDeliveryTrip.show');
        Route::get('/getVehicleInfo', 'Common\OtherDeliveryTripController@getVehicleInfo')->name('otherDeliveryTrip.getVehicleInfo');

        Route::get('/getRoadInfo', 'Common\OtherDeliveryTripController@getRoadInfo')->name('otherDeliveryTrip.getRoadInfo');

        Route::get('/{id}/approve', 'Common\OtherDeliveryTripController@approve')->name('otherDeliveryTrip.approve');
        Route::get('/{id}/denyApprove', 'Common\OtherDeliveryTripController@denyApprove')->name('otherDeliveryTrip.denyApprove');
        Route::post('/{id}/submitApprove', 'Common\OtherDeliveryTripController@submitApprove')->name('otherDeliveryTrip.submitApprove');
        Route::get('/{id}/print', 'Common\OtherDeliveryTripController@print')->name('otherDeliveryTrip.print');
        Route::get('/{id}/export', 'Common\OtherDeliveryTripController@export')->name('otherDeliveryTrip.export');

        Route::get('/printList', 'Common\OtherDeliveryTripController@printList')->name('otherDeliveryTrip.printList');
        Route::get('/exportList', 'Common\OtherDeliveryTripController@exportList')->name('otherDeliveryTrip.exportList');
        Route::get('/updateVatDeliveryTrip', 'Common\OtherDeliveryTripController@updateVatDeliveryTrip')->name('otherDeliveryTrip.updateVatDeliveryTrip');
    });

    Route::group(['prefix' => 'other_delivery_payment_requests'], function () {
        Route::get('/', 'Common\OtherDeliveryPaymentRequestController@index')->name('otherDeliveryPaymentRequest.index')->middleware('checkPermission:Đề nghị thanh toán CPVC');
        Route::get('/create', 'Common\OtherDeliveryPaymentRequestController@create')->name('otherDeliveryPaymentRequest.create')->middleware('checkPermission:Đề nghị thanh toán CPVC');
        Route::post('/', 'Common\OtherDeliveryPaymentRequestController@store')->name('otherDeliveryPaymentRequest.store')->middleware('checkPermission:Đề nghị thanh toán CPVC');
        Route::get('/{id}/show', 'Common\OtherDeliveryPaymentRequestController@show')->name('otherDeliveryPaymentRequest.show');
        Route::get('/{id}/approveForm', 'Common\OtherDeliveryPaymentRequestController@approveForm')->name('otherDeliveryPaymentRequest.approveForm');
        Route::post('/{id}/approve', 'Common\OtherDeliveryPaymentRequestController@approve')->name('otherDeliveryPaymentRequest.approve');
        Route::get('/forAccounting', 'Common\OtherDeliveryPaymentRequestController@forAccounting')->name('otherDeliveryPaymentRequest.forAccounting');
        Route::get('/searchData', 'Common\OtherDeliveryPaymentRequestController@searchData')->name('otherDeliveryPaymentRequest.searchData');
        Route::get('/getDetails', 'Common\OtherDeliveryPaymentRequestController@getDetails')->name('otherDeliveryPaymentRequest.getDetails');
        Route::get('/{id}/print', 'Common\OtherDeliveryPaymentRequestController@print')->name('otherDeliveryPaymentRequest.print');
    });

    Route::group(['prefix' => 'price-list-valid-deliveries'], function () {
        Route::get('/getCost', 'Common\PriceListValidDeliveryController@getCost')->name('price-list-valid-delivery.getCost');
        Route::get('/{id}/getData', 'Common\PriceListValidDeliveryController@getData')->name('price-list-valid-delivery.getData');
        Route::get('/getVehiclePayloads/{id}', 'Common\PriceListValidDeliveryController@getVehiclePayload')->name('price-list-valid-delivery.getVehiclePayload');
        Route::get('/{id}/getRoadData', 'Common\PriceListValidDeliveryController@getRoadData')->name('price-list-valid-delivery.getRoadData');
        Route::post('/extendDate', 'Common\PriceListValidDeliveryController@extendDate')->name('price-list-valid-delivery.extendDate');

        Route::group(['prefix' => '', 'middleware' => 'checkPermission:Quản lý chi phí vận chuyển'], function () {
            Route::get('', 'Common\PriceListValidDeliveryController@index')->name('price-list-valid-delivery.index');
            Route::get('/searchData', 'Common\PriceListValidDeliveryController@searchData')->name('price-list-valid-delivery.searchData');
            Route::get('/getExtraPrice', 'Common\PriceListValidDeliveryController@getExtraPrice')->name('price-list-valid-delivery.getExtraPrice');
            Route::get('/{id}', 'Common\PriceListValidDeliveryController@show')->name('price-list-valid-delivery.show');
            Route::get('/{id}/print', 'Common\PriceListValidDeliveryController@print')->name('price-list-valid-delivery.print');
        });
    });

    // Quản lý xã
    Route::group(['prefix' => 'wards'], function () {
        Route::get('/', 'Common\WardsController@index')->name('wardsIndex');
        Route::post('/', 'Common\WardsController@store')->name('wardStore');
        Route::put('/{id}', 'Common\WardsController@update')->name('wardUpdate');
        Route::get('/{id}/delete', 'Common\WardsController@delete')->name('wardDelete');
        Route::get('/searchData', 'Common\WardsController@searchData')->name('wards.searchData');
    });

    // Quản lý thôn
    Route::group(['prefix' => 'hamlets'], function () {
        Route::get('/', 'Common\HamletsController@index')->name('hamletsIndex');
        Route::post('/', 'Common\HamletsController@store')->name('hamletStore');
        Route::put('/{id}', 'Common\HamletsController@update')->name('hamletUpdate');
        Route::get('/{id}/delete', 'Common\HamletsController@delete')->name('hamletDelete');
        Route::get('/searchData', 'Common\HamletsController@searchData')->name('hamlets.searchData');
        Route::get('/{id}/infos', 'Common\HamletsController@getInfos')->name('hamlets.getInfos');
        Route::post('/importExcel', 'Common\HamletsController@importExcel')->name('hamlets.importExcel');
        Route::get('/printList', 'Common\HamletsController@printList')->name('hamlets.printList');
        Route::get('/exportList', 'Common\HamletsController@exportList')->name('hamlets.exportList');
    });

    // Quản lý khu vực
    Route::group(['prefix' => 'areas'], function () {
        Route::get('/', 'Common\AreasController@index')->name('areasIndex');
        Route::post('/', 'Common\AreasController@store')->name('areasStore');
        Route::post('/edit', 'Common\AreasController@edit')->name('areasEdit');
        Route::get('/{id}/delete', 'Common\AreasController@delete')->name('areasDelete');
        Route::get('/searchData', 'Common\AreasController@searchData')->name('areas.searchData');
        Route::get('/{id}/infos', 'Common\AreasController@getInfos')->name('areas.getInfos');
        Route::get('/printList', 'Common\AreasController@printList')->name('areas.printList');
        Route::get('/exportList', 'Common\AreasController@exportList')->name('areas.exportList');
    });

    // Route cho phần báo cáo
    Route::group(['prefix' => 'analytics'], function () {
        Route::get('/', 'Analytic\AnalyticController@index')->name('analytics');
        Route::get('/revenue_by_customer', 'Analytic\AnalyticController@revenueByCustomer')->name('revenueByCustomer');

        // Báo cáo doanh thu theo nhân viên
        Route::group(['prefix' => 'revenue_by_employee'], function () {
            Route::get('/', 'Analytic\AnalyticController@revenueByEmployee')->name('revenueByEmployee');
            Route::get('/searchData', 'Analytic\RevenueByEmployeeController@searchData')->name('revenueByEmployee.searchData');
            Route::get('/exportExcel', 'Analytic\RevenueByEmployeeController@exportExcel')->name('revenueByEmployee.exportExcel');
            Route::get('/exportPDF', 'Analytic\RevenueByEmployeeController@exportPDF')->name('revenueByEmployee.exportPDF');
            Route::get('/summary', 'Analytic\RevenueByEmployeeController@summary')->name('revenueByEmployee.summary');
        });

        // Báo cáo doanh thu theo khách hàng
        Route::group(['prefix' => 'revenue_by_customer'], function () {
            Route::get('/', 'Analytic\AnalyticController@revenueByCustomer')->name('revenueByCustomer');
            Route::get('/searchData', 'Analytic\RevenueByCustomerController@searchData')->name('revenueByCustomer.searchData');
            Route::get('/exportExcel', 'Analytic\RevenueByCustomerController@exportExcel')->name('revenueByCustomer.exportExcel');
            Route::get('/exportPDF', 'Analytic\RevenueByCustomerController@exportPDF')->name('revenueByCustomer.exportPDF');
            Route::get('/summary', 'Analytic\RevenueByCustomerController@summary')->name('revenueByCustomer.summary');
            Route::get('/{customer_id}/employees', 'Analytic\RevenueByCustomerController@getEmployeeOfCustomer')->name('revenueByCustomer.getEmployeeOfCustomer');
        });

        // Báo cáo doanh thu theo sản phẩm
        Route::group(['prefix' => 'revenue_by_product'], function () {
            Route::get('/', 'Analytic\AnalyticController@revenueByProduct')->name('revenueByProduct');
            Route::get('/searchData', 'Analytic\RevenueByProductController@searchData')->name('revenueByProduct.searchData');
            Route::get('/exportExcel', 'Analytic\RevenueByProductController@exportExcel')->name('revenueByProduct.exportExcel');
            Route::get('/exportPDF', 'Analytic\RevenueByProductController@exportPDF')->name('revenueByProduct.exportPDF');
            Route::get('/summary', 'Analytic\RevenueByProductController@summary')->name('revenueByProduct.summary');
        });
    });

    // Thông báo
    Route::group(['prefix' => 'notifications'], function () {
        Route::get('/list', 'Common\NotificationsController@list')->name('notificationList');
		Route::get('/{id}/read', 'Common\NotificationsController@read')->name('notificationRead');
        Route::get('/', 'Common\NotificationsController@index')->name('notificationIndex');
        Route::get('/readAll', 'Common\NotificationsController@readAll')->name('notification.readAll');
    });

    // Upload ảnh
    Route::post('/uploadImg', 'Common\UploadController@uploadImg')->name('uploadImg');
	Route::post('/uploadProductImg', 'Common\UploadController@uploadProductImg')->name('uploadProductImg');
	Route::post('/uploadCustomerImg', 'Common\UploadController@uploadCustomerImg')->name('uploadCustomerImg');
	Route::post('/uploadEmployeeImg', 'Common\UploadController@uploadEmployeeImg')->name('uploadEmployeeImg');
	Route::post('/deleteImg', 'Common\UploadController@deleteImg')->name('deleteImg');
    // Chăm sóc khách hàng

    Route::group(['prefix' => 'customer-care'], function () {
        Route::get('/customer-managers','Customercare\CustomerCareController@show')->name('customerCare');

        // new

        Route::group(['prefix' => 'warranty_repair_requests'], function () {
            Route::get('/','Customercare\WarrantyRepairRequestsController@index')->name('warrantyRepairRequest.index');
            Route::get('/all','Customercare\WarrantyRepairRequestsController@all')->name('warrantyRepairRequest.all');
            Route::get('/create','Customercare\WarrantyRepairRequestsController@create')->name('warrantyRepairRequest.create');
            Route::post('/','Customercare\WarrantyRepairRequestsController@store')->name('warrantyRepairRequest.store');
            Route::get('/searchData', 'Customercare\WarrantyRepairRequestsController@searchData')->name('warrantyRepairRequest.searchData');

            Route::get('print', 'Customercare\WarrantyRepairRequestsController@printList')->name('warrantyRepairRequest.printList');
            Route::get('export', 'Customercare\WarrantyRepairRequestsController@exportList')->name('warrantyRepairRequest.exportList');
            Route::get('{id}/print', 'Customercare\WarrantyRepairRequestsController@print')->name('warrantyRepairRequest.print');
            Route::get('{id}/show', 'Customercare\WarrantyRepairRequestsController@show')->name('warrantyRepairRequest.show');
            Route::get('{id}/edit', 'Customercare\WarrantyRepairRequestsController@edit')->name('warrantyRepairRequest.edit');
            Route::post('{id}/update', 'Customercare\WarrantyRepairRequestsController@update')->name('warrantyRepairRequest.update');
            Route::post('{id}/reject', 'Customercare\WarrantyRepairRequestsController@reject')->name('warrantyRepairRequest.reject');
            Route::get('{id}/delete', 'Customercare\WarrantyRepairRequestsController@delete')->name('warrantyRepairRequest.delete');
            Route::get('{id}/transferDepartmentReception', 'Customercare\WarrantyRepairRequestsController@transferDepartmentReception')->name('warrantyRepairRequest.transferDepartmentReception');
        });

        Route::group(['prefix' => 'warranty_repair_handle_requests'], function () {
            Route::get('/','Customercare\WarrantyRepairHandleRequestsController@index')->name('warrantyRepairHandleRequest.index');
            Route::get('/all','Customercare\WarrantyRepairHandleRequestsController@all')->name('warrantyRepairHandleRequest.all');
            Route::get('/create','Customercare\WarrantyRepairHandleRequestsController@create')->name('warrantyRepairHandleRequest.create');
            Route::post('/','Customercare\WarrantyRepairHandleRequestsController@store')->name('warrantyRepairHandleRequest.store');
            Route::get('/searchData', 'Customercare\WarrantyRepairHandleRequestsController@searchData')->name('warrantyRepairHandleRequest.searchData');
            Route::get('print', 'Customercare\WarrantyRepairHandleRequestsController@printList')->name('warrantyRepairHandleRequest.printList');
            Route::get('export', 'Customercare\WarrantyRepairHandleRequestsController@exportList')->name('warrantyRepairHandleRequest.exportList');
            Route::get('{id}/print', 'Customercare\WarrantyRepairHandleRequestsController@print')->name('warrantyRepairHandleRequest.print');

            Route::get('{id}/show', 'Customercare\WarrantyRepairHandleRequestsController@show')->name('warrantyRepairHandleRequest.show');
            Route::get('{id}/edit', 'Customercare\WarrantyRepairHandleRequestsController@edit')->name('warrantyRepairHandleRequest.edit');
            Route::post('{id}/update', 'Customercare\WarrantyRepairHandleRequestsController@update')->name('warrantyRepairHandleRequest.update');
            Route::post('{id}/reject', 'Customercare\WarrantyRepairHandleRequestsController@reject')->name('warrantyRepairHandleRequest.reject');
            Route::get('{id}/delete', 'Customercare\WarrantyRepairHandleRequestsController@delete')->name('warrantyRepairHandleRequest.delete');
        });


        Route::group(['prefix' => 'warranty_repair_information_requests'], function () {
            Route::get('/','Customercare\WarrantyRepairInformationRequestsController@index')->name('warrantyRepairInformationRequest.index');
            Route::get('/all','Customercare\WarrantyRepairInformationRequestsController@all')->name('warrantyRepairInformationRequest.all');
            Route::get('/create','Customercare\WarrantyRepairInformationRequestsController@create')->name('warrantyRepairInformationRequest.create');
            Route::post('/','Customercare\WarrantyRepairInformationRequestsController@store')->name('warrantyRepairInformationRequest.store');
            Route::get('/searchData', 'Customercare\WarrantyRepairInformationRequestsController@searchData')->name('warrantyRepairInformationRequest.searchData');
            Route::get('/print','Customercare\WarrantyRepairInformationRequestsController@printList')->name('warrantyRepairInformationRequest.printList');
            Route::get('/export','Customercare\WarrantyRepairInformationRequestsController@exportList')->name('warrantyRepairInformationRequest.exportList');
            Route::get('/{id}/print','Customercare\WarrantyRepairInformationRequestsController@print')->name('warrantyRepairInformationRequest.print');

            Route::get('{id}/show', 'Customercare\WarrantyRepairInformationRequestsController@show')->name('warrantyRepairInformationRequest.show');
            Route::get('{id}/edit', 'Customercare\WarrantyRepairInformationRequestsController@edit')->name('warrantyRepairInformationRequest.edit');
            Route::post('{id}/unApprove', 'Customercare\WarrantyRepairInformationRequestsController@unApprove')->name('warrantyRepairInformationRequest.unApprove');
            Route::post('{id}/update', 'Customercare\WarrantyRepairInformationRequestsController@update')->name('warrantyRepairInformationRequest.update');
            Route::get('{id}/delete', 'Customercare\WarrantyRepairInformationRequestsController@delete')->name('warrantyRepairInformationRequest.delete');
            Route::post('/repairProduct','Customercare\WarrantyRepairInformationRequestsController@getRepairProduct')->name('warrantyRepairInformationRequest.repairProduct');
        });


        Route::group(['prefix' => 'warranty_repair_contracts'], function () {
            Route::get('/','Customercare\WarrantyRepairContractsController@index')->name('WarrantyRepairContracts.index');
            Route::get('/all','Customercare\WarrantyRepairContractsController@all')->name('WarrantyRepairContracts.all');
            Route::get('/create','Customercare\WarrantyRepairContractsController@create')->name('WarrantyRepairContracts.create')->middleware('checkDueConfigs');
            Route::post('/','Customercare\WarrantyRepairContractsController@store')->name('WarrantyRepairContracts.store')->middleware('checkDueConfigs');
            Route::get('/searchData', 'Customercare\WarrantyRepairContractsController@searchData')->name('WarrantyRepairContracts.searchData');
            Route::get('/{id}/paymentManage', 'Customercare\WarrantyRepairContractsController@paymentManage')->name('WarrantyRepairContracts.paymentManage');
            Route::get('/{id}/print-accounting', 'Customercare\WarrantyRepairContractsController@printAccounting')->name('WarrantyRepairContracts.printAccounting');
            Route::get('/{id}/print-short-accounting', 'Customercare\WarrantyRepairContractsController@printShortAccounting')->name('contract.printShortAccounting');

            Route::get('{id}/show', 'Customercare\WarrantyRepairContractsController@show')->name('WarrantyRepairContracts.show');
            Route::get('{id}/edit', 'Customercare\WarrantyRepairContractsController@edit')->name('WarrantyRepairContracts.edit');
            Route::get('{id}/choiceReceptionDepartment', 'Customercare\WarrantyRepairContractsController@choiceReceptionDepartment')->name('WarrantyRepairContracts.choiceReceptionDepartment');
            Route::post('{id}/update', 'Customercare\WarrantyRepairContractsController@update')->name('WarrantyRepairContracts.update')->middleware('checkDueConfigs');
            Route::post('{id}/reception', 'Customercare\WarrantyRepairContractsController@reception')->name('WarrantyRepairContracts.reception');
            Route::get('{id}/delete', 'Customercare\WarrantyRepairContractsController@delete')->name('WarrantyRepairContracts.delete');
            Route::post('{id}/deleteFile', 'Customercare\WarrantyRepairContractsController@deleteFile')->name('WarrantyRepairContracts.deleteFile');
            Route::post('{id}/updateFile', 'Customercare\WarrantyRepairContractsController@updateFile')->name('WarrantyRepairContracts.updateFile');
            Route::get('{id}/support-accounting', 'Customercare\WarrantyRepairContractsController@supportAccounting')->name('WarrantyRepairContracts.supportAccounting');
            Route::post('{id}/reject', 'Customercare\WarrantyRepairContractsController@reject')->name('WarrantyRepairContracts.reject');
            Route::post('{id}/backContract', 'Customercare\WarrantyRepairContractsController@backContract')->name('WarrantyRepairContracts.backContract');
            Route::post('{id}/approve', 'Customercare\WarrantyRepairContractsController@approve')->name('WarrantyRepairContracts.approve');
            Route::get('{id}/getDataForWarehouseExport', 'Customercare\WarrantyRepairContractsController@getDataForWarehouseExport')->name('WarrantyRepairContracts.getDataForWarehouseExport');
            Route::get('{id}/getDataForBorrowSell', 'Customercare\WarrantyRepairContractsController@getDataForBorrowSell')->name('WarrantyRepairContracts.getDataForBorrowSell');
            Route::get('{id}/print', 'Customercare\WarrantyRepairContractsController@print')->name('WarrantyRepairContracts.print');
            Route::get('{id}/getForAdditionAnnex', 'Customercare\WarrantyRepairContractsController@getForAdditionAnnex')->name('WarrantyRepairContracts.getForAdditionAnnex');
            Route::get('{id}/getForAnnex', 'Customercare\WarrantyRepairContractsController@getForAnnex')->name('WarrantyRepairContracts.getForAnnex');
            Route::get('{id}/getDataForBillPaymentRequest', 'Customercare\WarrantyRepairContractsController@getDataForBillPaymentRequest')->name('WarrantyRepairContracts.getDataForBillPaymentRequest');
            Route::get('{id}/getDataAssignTask','Customercare\WarrantyRepairContractsController@getDataAssignTask')->name('WarrantyRepairContracts.getDataAssignTask');
            Route::get('/{id}/getDataForWarehousePrepick', 'Customercare\WarrantyRepairContractsController@getDataForWarehousePrepick')->name('WarrantyRepairContracts.getDataForWarehousePrepick');
            Route::get('{id}/finishContract', 'Customercare\WarrantyRepairContractsController@finishContract')->name('WarrantyRepairContracts.finishContract');
            Route::get('{id}/unApproveContract', 'Customercare\WarrantyRepairContractsController@unApproveContract')->name('WarrantyRepairContracts.unApproveContract');
            Route::get('/export/exportList', 'Customercare\WarrantyRepairContractsController@exportList')->name('WarrantyRepairContracts.exportList');
        });

        Route::group(['prefix' => 'warranty_repair_contract_addition_annexs'], function () {
        Route::get('/','Customercare\WarrantyRepairContractAdditionAnnexController@index')->name('WarrantyRepairContractAdditionAnnex.index');
            Route::get('/all','Customercare\WarrantyRepairContractAdditionAnnexController@all')->name('WarrantyRepairContractAdditionAnnex.all');
            Route::get('/create','Customercare\WarrantyRepairContractAdditionAnnexController@create')->name('WarrantyRepairContractAdditionAnnex.create');
            Route::post('/','Customercare\WarrantyRepairContractAdditionAnnexController@store')->name('WarrantyRepairContractAdditionAnnex.store');
            Route::get('/searchData', 'Customercare\WarrantyRepairContractAdditionAnnexController@searchData')->name('WarrantyRepairContractAdditionAnnex.searchData');
            Route::get('/{id}/paymentManage', 'Customercare\WarrantyRepairContractAdditionAnnexController@paymentManage')->name('WarrantyRepairContractAdditionAnnex.paymentManage');
            Route::get('/{id}/print-accounting', 'Customercare\WarrantyRepairContractAdditionAnnexController@printAccounting')->name('WarrantyRepairContractAdditionAnnex.printAccounting');
            Route::get('/{id}/print-short-accounting', 'Customercare\WarrantyRepairContractAdditionAnnexController@printShortAccounting')->name('WarrantyRepairContractAdditionAnnex.printShortAccounting');

            Route::get('{id}/show', 'Customercare\WarrantyRepairContractAdditionAnnexController@show')->name('WarrantyRepairContractAdditionAnnex.show');
            Route::get('{id}/edit', 'Customercare\WarrantyRepairContractAdditionAnnexController@edit')->name('WarrantyRepairContractAdditionAnnex.edit');
            Route::get('{id}/choiceReceptionDepartment', 'Customercare\WarrantyRepairContractAdditionAnnexController@choiceReceptionDepartment')->name('WarrantyRepairContractAdditionAnnex.choiceReceptionDepartment');
            Route::post('{id}/update', 'Customercare\WarrantyRepairContractAdditionAnnexController@update')->name('WarrantyRepairContractAdditionAnnex.update');
            Route::post('{id}/reception', 'Customercare\WarrantyRepairContractAdditionAnnexController@reception')->name('WarrantyRepairContractAdditionAnnex.reception');
            Route::get('{id}/delete', 'Customercare\WarrantyRepairContractAdditionAnnexController@delete')->name('WarrantyRepairContractAdditionAnnex.delete');
            Route::get('{id}/support-accounting', 'Customercare\WarrantyRepairContractAdditionAnnexController@supportAccounting')->name('WarrantyRepairContractAdditionAnnex.supportAccounting');
            Route::post('{id}/reject', 'Customercare\WarrantyRepairContractAdditionAnnexController@reject')->name('WarrantyRepairContractAdditionAnnex.reject');
            Route::post('{id}/backContract', 'Customercare\WarrantyRepairContractAdditionAnnexController@backContract')->name('WarrantyRepairContractAdditionAnnex.backContract');
            Route::post('{id}/approve', 'Customercare\WarrantyRepairContractAdditionAnnexController@approve')->name('WarrantyRepairContractAdditionAnnex.approve');
            Route::get('{id}/getDataForWarehouseExport', 'Customercare\WarrantyRepairContractAdditionAnnexController@getDataForWarehouseExport')->name('WarrantyRepairContractAdditionAnnex.getDataForWarehouseExport');
            Route::get('{id}/getDataForBorrowSell', 'Customercare\WarrantyRepairContractAdditionAnnexController@getDataForBorrowSell')->name('WarrantyRepairContractAdditionAnnex.getDataForBorrowSell');
            Route::get('{id}/print', 'Customercare\WarrantyRepairContractAdditionAnnexController@print')->name('WarrantyRepairContractAdditionAnnex.print');
            Route::get('/export/exportList', 'Customercare\WarrantyRepairContractAdditionAnnexController@exportList')->name('WarrantyRepairContractAdditionAnnex.exportList');

        });

        Route::group(['prefix' => 'warranty_repair_contract_annexs'], function () {
            Route::get('/','Customercare\WarrantyRepairContractAnnexController@index')->name('WarrantyRepairContractAnnex.index');
            Route::get('/all','Customercare\WarrantyRepairContractAnnexController@all')->name('WarrantyRepairContractAnnex.all');
            Route::get('/checkCreate','Customercare\WarrantyRepairContractAnnexController@checkCreate')->name('WarrantyRepairContractAnnex.checkCreate');
            Route::get('/create','Customercare\WarrantyRepairContractAnnexController@create')->name('WarrantyRepairContractAnnex.create');
            Route::post('/','Customercare\WarrantyRepairContractAnnexController@store')->name('WarrantyRepairContractAnnex.store');
            Route::get('/searchData', 'Customercare\WarrantyRepairContractAnnexController@searchData')->name('WarrantyRepairContractAnnex.searchData');
            Route::get('/{id}/paymentManage', 'Customercare\WarrantyRepairContractAnnexController@paymentManage')->name('WarrantyRepairContractAnnex.paymentManage');
            Route::get('/{id}/print-accounting', 'Customercare\WarrantyRepairContractAnnexController@printAccounting')->name('WarrantyRepairContractAnnex.printAccounting');
            Route::get('/{id}/print-short-accounting', 'Customercare\WarrantyRepairContractAnnexController@printShortAccounting')->name('WarrantyRepairContractAnnex.printShortAccounting');

            Route::get('{id}/show', 'Customercare\WarrantyRepairContractAnnexController@show')->name('WarrantyRepairContractAnnex.show');
            Route::get('{id}/edit', 'Customercare\WarrantyRepairContractAnnexController@edit')->name('WarrantyRepairContractAnnex.edit');
            Route::get('{id}/choiceReceptionDepartment', 'Customercare\WarrantyRepairContractAnnexController@choiceReceptionDepartment')->name('WarrantyRepairContractAnnex.choiceReceptionDepartment');
            Route::post('{id}/update', 'Customercare\WarrantyRepairContractAnnexController@update')->name('WarrantyRepairContractAnnex.update');
            Route::post('{id}/reception', 'Customercare\WarrantyRepairContractAnnexController@reception')->name('WarrantyRepairContractAnnex.reception');
            Route::get('{id}/delete', 'Customercare\WarrantyRepairContractAnnexController@delete')->name('WarrantyRepairContractAnnex.delete');
            Route::get('{id}/support-accounting', 'Customercare\WarrantyRepairContractAnnexController@supportAccounting')->name('WarrantyRepairContractAnnex.supportAccounting');
            Route::post('{id}/reject', 'Customercare\WarrantyRepairContractAnnexController@reject')->name('WarrantyRepairContractAnnex.reject');
            Route::post('{id}/backContract', 'Customercare\WarrantyRepairContractAnnexController@backContract')->name('WarrantyRepairContractAnnex.backContract');
            Route::post('{id}/approve', 'Customercare\WarrantyRepairContractAnnexController@approve')->name('WarrantyRepairContractAnnex.approve');
            Route::get('{id}/getDataForWarehouseExport', 'Customercare\WarrantyRepairContractAnnexController@getDataForWarehouseExport')->name('WarrantyRepairContractAnnex.getDataForWarehouseExport');
            Route::get('{id}/getDataForBorrowSell', 'Customercare\WarrantyRepairContractAnnexController@getDataForBorrowSell')->name('WarrantyRepairContractAnnex.getDataForBorrowSell');
            Route::get('{id}/print', 'Customercare\WarrantyRepairContractAnnexController@print')->name('WarrantyRepairContractAnnex.print');
            Route::get('/export/exportList', 'Customercare\WarrantyRepairContractAnnexController@exportList')->name('WarrantyRepairContractAnnex.exportList');

        });

        Route::group(['prefix' => 'wr_warrantys'], function () {
            Route::get('/','Customercare\WrWarrantysController@index')->name('WrWarrantys.index');
            Route::get('/all','Customercare\WrWarrantysController@all')->name('WrWarrantys.all');
            Route::get('/create','Customercare\WrWarrantysController@create')->name('WrWarrantys.create');
            Route::post('/','Customercare\WrWarrantysController@store')->name('WrWarrantys.store');
            Route::get('/searchData', 'Customercare\WrWarrantysController@searchData')->name('WrWarrantys.searchData');

            Route::get('{id}/show', 'Customercare\WrWarrantysController@show')->name('WrWarrantys.show');
            Route::get('{id}/edit', 'Customercare\WrWarrantysController@edit')->name('WrWarrantys.edit');
            Route::post('{id}/update', 'Customercare\WrWarrantysController@update')->name('WrWarrantys.update');
            Route::get('{id}/delete', 'Customercare\WrWarrantysController@delete')->name('WrWarrantys.delete');
            Route::post('{id}/reject', 'Customercare\WrWarrantysController@reject')->name('WrWarrantys.reject');

        });

        Route::group(['prefix' => 'warranty_repair_service_quotations'], function () {
            Route::get('/','Customercare\WarrantyRepairServiceQuotationsController@index')->name('WarrantyRepairServiceQuotations.index');
            Route::get('/all','Customercare\WarrantyRepairServiceQuotationsController@all')->name('WarrantyRepairServiceQuotations.all');
            Route::get('/create','Customercare\WarrantyRepairServiceQuotationsController@create')->name('WarrantyRepairServiceQuotations.create')->middleware('checkDueConfigs');
            Route::post('/','Customercare\WarrantyRepairServiceQuotationsController@store')->name('WarrantyRepairServiceQuotations.store')->middleware('checkDueConfigs');
            Route::get('/searchData', 'Customercare\WarrantyRepairServiceQuotationsController@searchData')->name('WarrantyRepairServiceQuotations.searchData');

            Route::get('{id}/show', 'Customercare\WarrantyRepairServiceQuotationsController@show')->name('WarrantyRepairServiceQuotations.show');
            Route::get('{id}/edit', 'Customercare\WarrantyRepairServiceQuotationsController@edit')->name('WarrantyRepairServiceQuotations.edit');
            Route::post('{id}/update', 'Customercare\WarrantyRepairServiceQuotationsController@update')->name('WarrantyRepairServiceQuotations.update')->middleware('checkDueConfigs');
            Route::get('{id}/delete', 'Customercare\WarrantyRepairServiceQuotationsController@delete')->name('WarrantyRepairServiceQuotations.delete');
            Route::post('{id}/deleteFile', 'Customercare\WarrantyRepairServiceQuotationsController@deleteFile')->name('WarrantyRepairServiceQuotations.deleteFile');
            Route::post('{id}/updateFile', 'Customercare\WarrantyRepairServiceQuotationsController@updateFile')->name('WarrantyRepairServiceQuotations.updateFile');
            Route::get('{id}/print', 'Customercare\WarrantyRepairServiceQuotationsController@print')->name('WarrantyRepairServiceQuotations.print');
            Route::get('/getDataCopy', 'Customercare\WarrantyRepairServiceQuotationsController@getDataCopy')->name('WarrantyRepairServiceQuotations.getDataCopy');
            Route::get('/{id}/getForServiceContract', 'Customercare\WarrantyRepairServiceQuotationsController@getForServiceContract')->name('WarrantyRepairServiceQuotations.getForServiceContract');
        });


        Route::group(['prefix' => 'wr_assign_tasks'], function () {
            Route::get('/','Customercare\WrAssignTasksController@index')->name('WrAssignTasks.index');
            Route::get('/wait','Customercare\WrAssignTasksController@wait')->name('WrAssignTasks.wait');
            Route::get('/checkCreate','Customercare\WrAssignTasksController@checkCreate')->name('WrAssignTasks.checkCreate');
            Route::get('/create','Customercare\WrAssignTasksController@create')->name('WrAssignTasks.create');
            Route::post('/','Customercare\WrAssignTasksController@store')->name('WrAssignTasks.store');
            Route::get('/searchData', 'Customercare\WrAssignTasksController@searchData')->name('WrAssignTasks.searchData');
            Route::get('/searchDataForWait', 'Customercare\WrAssignTasksController@searchDataForWait')->name('WrAssignTasks.searchDataForWait');

            Route::get('{id}/show', 'Customercare\WrAssignTasksController@show')->name('WrAssignTasks.show');
            Route::get('{id}/edit', 'Customercare\WrAssignTasksController@edit')->name('WrAssignTasks.edit');
            Route::post('{id}/update', 'Customercare\WrAssignTasksController@update')->name('WrAssignTasks.update');
            Route::post('/getDataExecutor', 'Customercare\WrAssignTasksController@getDataExecutor')->name('WrAssignTasks.getDataExecutor');
            Route::get('{id}/delete', 'Customercare\WrAssignTasksController@delete')->name('WrAssignTasks.delete');
            Route::get('/printList', 'Customercare\WrAssignTasksController@printList')->name('WrAssignTasks.printList');
            Route::get('/exportList', 'Customercare\WrAssignTasksController@exportList')->name('WrAssignTasks.exportList');
        });

        Route::group(['prefix' => 'wr_import_results'], function () {
            Route::get('/','Customercare\WrImportResultsController@index')->name('WrImportResults.index');
            Route::get('/all','Customercare\WrImportResultsController@all')->name('WrImportResults.all');
            Route::get('/create','Customercare\WrImportResultsController@create')->name('WrImportResults.create');
            Route::post('/','Customercare\WrImportResultsController@store')->name('WrImportResults.store');
            Route::get('/searchData', 'Customercare\WrImportResultsController@searchData')->name('WrImportResults.searchData');

            Route::get('{id}/show', 'Customercare\WrImportResultsController@show')->name('WrImportResults.show');
            Route::get('{id}/edit', 'Customercare\WrImportResultsController@edit')->name('WrImportResults.edit');
            Route::post('{id}/update', 'Customercare\WrImportResultsController@update')->name('WrImportResults.update');
            Route::get('{id}/delete', 'Customercare\WrImportResultsController@delete')->name('WrImportResults.delete');
            Route::post('{id}/deleteFile', 'Customercare\WrImportResultsController@deleteFile')->name('WrImportResults.deleteFile');
            Route::get('{id}/reject', 'Customercare\WrImportResultsController@reject')->name('WrImportResults.reject');
        });

        Route::group(['prefix' => 'wr_approve_results'], function () {
            Route::get('/','Customercare\WrApproveResultsController@index')->name('WrApproveResults.index');
            Route::get('/all','Customercare\WrApproveResultsController@all')->name('WrApproveResults.all');
            Route::get('/create','Customercare\WrApproveResultsController@create')->name('WrApproveResults.create');
            Route::post('/','Customercare\WrApproveResultsController@store')->name('WrApproveResults.store');
            Route::post('{id}/approve','Customercare\WrApproveResultsController@approve')->name('WrApproveResults.approve');
            Route::get('/searchData', 'Customercare\WrApproveResultsController@searchData')->name('WrApproveResults.searchData');

            Route::get('{id}/show', 'Customercare\WrApproveResultsController@show')->name('WrApproveResults.show');
            Route::get('{id}/edit', 'Customercare\WrApproveResultsController@edit')->name('WrApproveResults.edit');
            Route::post('{id}/update', 'Customercare\WrApproveResultsController@update')->name('WrApproveResults.update');
            Route::get('{id}/delete', 'Customercare\WrApproveResultsController@delete')->name('WrApproveResults.delete');
            Route::post('/unApprove', 'Customercare\WrApproveResultsController@unApprove')->name('WrApproveResults.unApprove');
            Route::post('/refuseToAccount', 'Customercare\WrApproveResultsController@refuseToAccount')->name('WrApproveResults.refuseToAccount');
            Route::post('{id}/bksUnApprove', 'Customercare\WrApproveResultsController@bksUnApprove')->name('WrApproveResults.bksUnApprove');
        });

        Route::group(['prefix' => 'wr_accounting_service_requests'], function () {
            Route::get('/','Customercare\WrAccountingServiceRequestsController@index')->name('WrAccountingServiceRequest.index');
            Route::get('/all','Customercare\WrAccountingServiceRequestsController@all')->name('WrAccountingServiceRequest.all');
            Route::get('/create','Customercare\WrAccountingServiceRequestsController@create')->name('WrAccountingServiceRequest.create');
            Route::post('/','Customercare\WrAccountingServiceRequestsController@store')->name('WrAccountingServiceRequest.store');
            Route::post('{id}/approve','Customercare\WrAccountingServiceRequestsController@approve')->name('WrAccountingServiceRequest.approve');
            Route::get('/searchData', 'Customercare\WrAccountingServiceRequestsController@searchData')->name('WrAccountingServiceRequest.searchData');

            Route::get('{id}/show', 'Customercare\WrAccountingServiceRequestsController@show')->name('WrAccountingServiceRequest.show');
            Route::get('{id}/edit', 'Customercare\WrAccountingServiceRequestsController@edit')->name('WrAccountingServiceRequest.edit');
            Route::post('{id}/update', 'Customercare\WrAccountingServiceRequestsController@update')->name('WrAccountingServiceRequest.update');
            Route::get('{id}/delete', 'Customercare\WrAccountingServiceRequestsController@delete')->name('WrAccountingServiceRequest.delete');
            Route::post('{id}/reject', 'Customercare\WrAccountingServiceRequestsController@reject')->name('WrAccountingServiceRequest.reject');
        });

        Route::group(['prefix' => 'wr_accounting_services'], function () {
            Route::get('/','Customercare\WrAccountingServicesController@index')->name('WrAccountingService.index');
            Route::get('/all','Customercare\WrAccountingServicesController@all')->name('WrAccountingService.all');
            Route::get('/create','Customercare\WrAccountingServicesController@create')->name('WrAccountingService.create');
            Route::post('/','Customercare\WrAccountingServicesController@store')->name('WrAccountingService.store');
            Route::post('{id}/approve','Customercare\WrAccountingServicesController@approve')->name('WrAccountingService.approve');
            Route::get('/searchData', 'Customercare\WrAccountingServicesController@searchData')->name('WrAccountingService.searchData');

            Route::get('{id}/show', 'Customercare\WrAccountingServicesController@show')->name('WrAccountingService.show');
            Route::get('{id}/edit', 'Customercare\WrAccountingServicesController@edit')->name('WrAccountingService.edit');
            Route::post('{id}/update', 'Customercare\WrAccountingServicesController@update')->name('WrAccountingService.update');
            Route::get('{id}/delete', 'Customercare\WrAccountingServicesController@delete')->name('WrAccountingService.delete');
        });

        Route::group(['prefix' => 'assembly_requests'], function () {
            Route::get('/','Customercare\AssemblyRequestController@index')->name('assemblyRequest.index');
            Route::get('/all','Customercare\AssemblyRequestController@all')->name('assemblyRequest.all');
            Route::get('/create','Customercare\AssemblyRequestController@create')->name('assemblyRequest.create');
            Route::post('/','Customercare\AssemblyRequestController@store')->name('assemblyRequest.store');
            Route::post('/mark-support-via-mobile','Customercare\AssemblyRequestController@markSupportViaMobile')->name('assemblyRequest.markSupportViaMobile');
            Route::get('/searchData', 'Customercare\AssemblyRequestController@searchData')->name('assemblyRequest.searchData');
            Route::get('/printList', 'Customercare\AssemblyRequestController@printList')->name('assemblyRequest.printList');
            Route::get('/exportList', 'Customercare\AssemblyRequestController@exportList')->name('assemblyRequest.exportList');
            Route::get('{id}/print', 'Customercare\AssemblyRequestController@print')->name('assemblyRequest.print');
            Route::get('{id}/export', 'Customercare\AssemblyRequestController@export')->name('assemblyRequest.export');

            Route::get('{id}/show', 'Customercare\AssemblyRequestController@show')->name('assemblyRequest.show');
            Route::get('{id}/edit', 'Customercare\AssemblyRequestController@edit')->name('assemblyRequest.edit');
            Route::post('{id}/update', 'Customercare\AssemblyRequestController@update')->name('assemblyRequest.update');
            Route::post('{id}/changeDepartmentApprove', 'Customercare\AssemblyRequestController@changeDepartmentApprove')->name('assemblyRequest.changeDepartmentApprove');
            Route::get('{id}/delete', 'Customercare\AssemblyRequestController@delete')->name('assemblyRequest.delete');
            Route::post('{id}/unApprove', 'Customercare\AssemblyRequestController@unApprove')->name('assemblyRequest.unApprove');
            Route::get('{id}/getDataAssignTask', 'Customercare\AssemblyRequestController@getDataAssignTask')->name('assemblyRequest.getDataAssignTask');
        });

        Route::group(['prefix' => 'assign_other_requests'], function () {
            Route::get('/','Customercare\AssignOtherRequestController@index')->name('assignOtherRequest.index');
            Route::get('/all','Customercare\AssignOtherRequestController@all')->name('assignOtherRequest.all');
            Route::get('/create','Customercare\AssignOtherRequestController@create')->name('assignOtherRequest.create');
            Route::post('/','Customercare\AssignOtherRequestController@store')->name('assignOtherRequest.store');
            Route::post('/mark-support-via-mobile','Customercare\AssignOtherRequestController@markSupportViaMobile')->name('assignOtherRequest.markSupportViaMobile');
            Route::get('/searchData', 'Customercare\AssignOtherRequestController@searchData')->name('assignOtherRequest.searchData');

            Route::get('{id}/show', 'Customercare\AssignOtherRequestController@show')->name('assignOtherRequest.show');
            Route::get('{id}/edit', 'Customercare\AssignOtherRequestController@edit')->name('assignOtherRequest.edit');
            Route::post('{id}/update', 'Customercare\AssignOtherRequestController@update')->name('assignOtherRequest.update');
            Route::post('{id}/reject', 'Customercare\AssignOtherRequestController@reject')->name('assignOtherRequest.reject');
            Route::get('{id}/delete', 'Customercare\AssignOtherRequestController@delete')->name('assignOtherRequest.delete');
            Route::put('{id}/approve', 'Customercare\AssignOtherRequestController@approve')->name('assignOtherRequest.approve');
            Route::get('{id}/getDataAssignTask', 'Customercare\AssignOtherRequestController@getDataAssignTask')->name('assignOtherRequest.getDataAssignTask');

        });

        Route::group(['prefix' => 'warranty_requests'], function () {
            Route::get('/','Customercare\WarrantyRequestsController@index')->name('warrantyRequest.index');
            Route::get('/all','Customercare\WarrantyRequestsController@all')->name('warrantyRequest.all');
            Route::get('/create','Customercare\WarrantyRequestsController@create')->name('warrantyRequest.create');
            Route::post('/','Customercare\WarrantyRequestsController@store')->name('warrantyRequest.store');
            Route::post('/mark-support-via-mobile','Customercare\WarrantyRequestsController@markSupportViaMobile')->name('warrantyRequest.markSupportViaMobile');
            Route::get('/searchData', 'Customercare\WarrantyRequestsController@searchData')->name('warrantyRequest.searchData');

            Route::get('{id}/show', 'Customercare\WarrantyRequestsController@show')->name('warrantyRequest.show');
            Route::get('{id}/edit', 'Customercare\WarrantyRequestsController@edit')->name('warrantyRequest.edit');
            Route::post('{id}/update', 'Customercare\WarrantyRequestsController@update')->name('warrantyRequest.update');
            Route::get('{id}/delete', 'Customercare\WarrantyRequestsController@delete')->name('warrantyRequest.delete');
            Route::put('{id}/approve', 'Customercare\WarrantyRequestsController@approve')->name('warrantyRequest.approve');
        });

        Route::group(['prefix' => 'warranty_works'], function () {
            Route::get('/','Customercare\WarrantyWorksController@index')->name('warrantyWork.index');
            Route::get('/all','Customercare\WarrantyWorksController@all')->name('warrantyWork.all');
            Route::get('/create','Customercare\WarrantyWorksController@create')->name('warrantyWork.create');
            Route::post('/','Customercare\WarrantyWorksController@store')->name('warrantyWork.store');
            Route::get('/searchData', 'Customercare\WarrantyWorksController@searchData')->name('warrantyWork.searchData');
            Route::get('/{id}/print', 'Customercare\WarrantyWorksController@print')->name('warrantyWork.print');
            Route::get('{id}/show', 'Customercare\WarrantyWorksController@show')->name('warrantyWork.show');
            Route::get('{id}/edit', 'Customercare\WarrantyWorksController@edit')->name('warrantyWork.edit');
            Route::post('{id}/update', 'Customercare\WarrantyWorksController@update')->name('warrantyWork.update');
            Route::get('{id}/delete', 'Customercare\WarrantyWorksController@delete')->name('warrantyWork.delete');
            Route::put('{id}/approve', 'Customercare\WarrantyWorksController@approve')->name('warrantyWork.approve');
        });

        Route::group(['prefix' => 'warranty_reports'], function () {
            Route::get('/','Customercare\WarrantyReportsController@index')->name('warrantyReport.index');
            Route::get('/all','Customercare\WarrantyReportsController@all')->name('warrantyReport.all');
            Route::get('/create','Customercare\WarrantyReportsController@create')->name('warrantyReport.create');
            Route::post('/','Customercare\WarrantyReportsController@store')->name('warrantyReport.store');
            Route::get('/searchData', 'Customercare\WarrantyReportsController@searchData')->name('warrantyReport.searchData');
            Route::get('/{id}/print', 'Customercare\WarrantyReportsController@print')->name('warrantyReport.print');
            Route::get('{id}/show', 'Customercare\WarrantyReportsController@show')->name('warrantyReport.show');
            Route::get('{id}/edit', 'Customercare\WarrantyReportsController@edit')->name('warrantyReport.edit');
            Route::get('/{id}/getDataForPaymentRequest', 'Customercare\WarrantyReportsController@getDataForPaymentRequest')->name('warrantyReport.getDataForPaymentRequest');
            Route::post('{id}/update', 'Customercare\WarrantyReportsController@update')->name('warrantyReport.update');
            Route::get('{id}/delete', 'Customercare\WarrantyReportsController@delete')->name('warrantyReport.delete');
            Route::put('{id}/approve', 'Customercare\WarrantyReportsController@approve')->name('warrantyReport.approve');
        });

        Route::group(['prefix' => 'warranty_payments'], function () {

            Route::get('/', 'Customercare\WarrantyPaymentsController@index')->name('warranty_payments.index');
            Route::get('/for-approved', 'Customercare\WarrantyPaymentsController@forApproved')->name('warranty_payments.forApproved');
            Route::get('/approved', 'Customercare\WarrantyPaymentsController@approved')->name('warranty_payments.approved');
            Route::get('/create', 'Customercare\WarrantyPaymentsController@create')->name('warranty_payments.create')->middleware('checkPermission:Kế toán thanh toán');
            Route::get('{id}/show', 'Customercare\WarrantyPaymentsController@show')->name('warranty_payments.show');
            Route::get('/{id}/edit', 'Customercare\WarrantyPaymentsController@edit')->name('warranty_payments.edit')->middleware('checkPermission:Kế toán thanh toán');
            Route::post('/store', 'Customercare\WarrantyPaymentsController@store')->name('warranty_payments.store')->middleware('checkPermission:Kế toán thanh toán');
            Route::put('/{id}/update', 'Customercare\WarrantyPaymentsController@update')->name('warranty_payments.update');
            Route::get('/{id}/delete', 'Customercare\WarrantyPaymentsController@delete')->name('warranty_payments.delete');
            Route::get('/searchData', 'Customercare\WarrantyPaymentsController@searchData')->name('warranty_payments.searchData');

            Route::get('/{id}/print', 'Customercare\WarrantyPaymentsController@print')->name('warranty_payments.print');
            Route::get('/{id}/export', 'Customercare\WarrantyPaymentsController@export')->name('warranty_payments.export');
            Route::get('/getDataPaymentEmployee', 'Customercare\WarrantyPaymentsController@getDataPaymentEmployee')->name('warranty_payments.getDataPaymentEmployee');
        });

        Route::group(['prefix' => 'warranty_payment_requests'], function () {
            Route::get('/','Customercare\WarrantyPaymentRequestsController@index')->name('warrantyPaymentRequest.index');
            Route::get('/all','Customercare\WarrantyPaymentRequestsController@all')->name('warrantyPaymentRequest.all');
            Route::get('/create','Customercare\WarrantyPaymentRequestsController@create')->name('warrantyPaymentRequest.create');
            Route::post('/','Customercare\WarrantyPaymentRequestsController@store')->name('warrantyPaymentRequest.store');
            Route::get('/searchData', 'Customercare\WarrantyPaymentRequestsController@searchData')->name('warrantyPaymentRequest.searchData');
            Route::get('/{id}/print', 'Customercare\WarrantyPaymentRequestsController@print')->name('warrantyPaymentRequest.print');
            Route::get('{id}/show', 'Customercare\WarrantyPaymentRequestsController@show')->name('warrantyPaymentRequest.show');
            Route::get('{id}/edit', 'Customercare\WarrantyPaymentRequestsController@edit')->name('warrantyPaymentRequest.edit');
            Route::post('{id}/update', 'Customercare\WarrantyPaymentRequestsController@update')->name('warrantyPaymentRequest.update');
            Route::get('{id}/delete', 'Customercare\WarrantyPaymentRequestsController@delete')->name('warrantyPaymentRequest.delete');
            Route::get('{id}/getData', 'Customercare\WarrantyPaymentRequestsController@getData')->name('warrantyPaymentRequest.getData');
            Route::put('{id}/approve', 'Customercare\WarrantyPaymentRequestsController@approve')->name('warrantyPaymentRequest.approve');
        });

        Route::group(['prefix' => 'handover_acceptance_records'], function () {
            Route::get('/','Customercare\HandoverAcceptanceRecordsController@index')->name('handoverAcceptanceRecord.index');
            Route::get('/searchProductWithContract','Customercare\HandoverAcceptanceRecordsController@searchProductWithContract')->name('handoverAcceptanceRecord.searchProductWithContract');
            Route::get('/create','Customercare\HandoverAcceptanceRecordsController@create')->name('handoverAcceptanceRecord.create')->middleware('checkPermission:Tạo biên bản bàn giao nghiệm thu');
            Route::get('/getDataForHandoverAcceptanceRecord', 'Customercare\HandoverAcceptanceRecordsController@getDataForHandoverAcceptanceRecord')->name('handoverAcceptanceRecord.getDataForHandoverAcceptanceRecord');
            Route::post('/','Customercare\HandoverAcceptanceRecordsController@store')->name('handoverAcceptanceRecord.store');
            Route::get('/searchData', 'Customercare\HandoverAcceptanceRecordsController@searchData')->name('handoverAcceptanceRecord.searchData');
            Route::get('{id}/getData', 'Customercare\HandoverAcceptanceRecordsController@getData')->name('handoverAcceptanceRecord.getData');
            Route::get('{id}/show', 'Customercare\HandoverAcceptanceRecordsController@show')->name('handoverAcceptanceRecord.show');
            Route::get('{id}/edit', 'Customercare\HandoverAcceptanceRecordsController@edit')->name('handoverAcceptanceRecord.edit');
            Route::post('{id}/update', 'Customercare\HandoverAcceptanceRecordsController@update')->name('handoverAcceptanceRecord.update');
            Route::get('{id}/delete', 'Customercare\HandoverAcceptanceRecordsController@delete')->name('handoverAcceptanceRecord.delete');
        });

        // phiếu hoàn thiện hồ sơ
        Route::group(['prefix' => 'bill-assigns'], function () {
            Route::get('/','Customercare\BillAssignController@index')->name('bill-assigns.index');
            Route::get('/all','Customercare\BillAssignController@all')->name('bill-assigns.all');
            Route::get('/create','Customercare\BillAssignController@create')->name('bill-assigns.create');
            Route::post('/','Customercare\BillAssignController@store')->name('bill-assigns.store');
            Route::get('/searchData', 'Customercare\BillAssignController@searchData')->name('bill-assigns.searchData');
            Route::get('/{id}/print', 'Customercare\BillAssignController@print')->name('bill-assigns.print');
            Route::get('{id}/show', 'Customercare\BillAssignController@show')->name('bill-assigns.show');
            Route::get('{id}/edit', 'Customercare\BillAssignController@edit')->name('bill-assigns.edit');
            Route::post('{id}/update', 'Customercare\BillAssignController@update')->name('bill-assigns.update');
            Route::get('{id}/delete', 'Customercare\BillAssignController@delete')->name('bill-assigns.delete');
            Route::post('{id}/close', 'Customercare\BillAssignController@close')->name('bill-assigns.close');
            Route::post('/{id}/deleteFile', 'Customercare\BillAssignController@deleteFile')->name('bill-assigns.deleteFile');
            Route::get('/{employeeId}/getDepartmentEmployee', 'Customercare\BillAssignController@getDepartmentFromEmployee')->name('bill-assigns.getDepartmentEmployee');

        });

        // câu hỏi cskh
        Route::group(['prefix' => 'customer-care-questions'], function () {
            Route::get('/','Customercare\CustomerCareQuestionController@index')->name('customerCareQuestions.index');
            Route::get('/create','Customercare\CustomerCareQuestionController@create')->name('customerCareQuestions.create');
            Route::post('/','Customercare\CustomerCareQuestionController@store')->name('customerCareQuestions.store');
            Route::get('/searchData', 'Customercare\CustomerCareQuestionController@searchData')->name('customerCareQuestions.searchData');
            Route::get('{id}/show', 'Customercare\CustomerCareQuestionController@show')->name('customerCareQuestions.show');
            Route::get('{id}/edit', 'Customercare\CustomerCareQuestionController@edit')->name('customerCareQuestions.edit');
            Route::post('{id}/update', 'Customercare\CustomerCareQuestionController@update')->name('customerCareQuestions.update');
            Route::get('{id}/delete', 'Customercare\CustomerCareQuestionController@delete')->name('customerCareQuestions.delete');
        });

        // câu hỏi cskh
        Route::group(['prefix' => 'customer-care-questions'], function () {
            Route::get('/','Customercare\CustomerCareQuestionController@index')->name('customerCareQuestions.index');
            Route::get('/create','Customercare\CustomerCareQuestionController@create')->name('customerCareQuestions.create');
            Route::post('/','Customercare\CustomerCareQuestionController@store')->name('customerCareQuestions.store');
            Route::get('/searchData', 'Customercare\CustomerCareQuestionController@searchData')->name('customerCareQuestions.searchData');
            Route::get('{id}/show', 'Customercare\CustomerCareQuestionController@show')->name('customerCareQuestions.show');
            Route::get('{id}/edit', 'Customercare\CustomerCareQuestionController@edit')->name('customerCareQuestions.edit');
            Route::post('{id}/update', 'Customercare\CustomerCareQuestionController@update')->name('customerCareQuestions.update');
            Route::get('{id}/delete', 'Customercare\CustomerCareQuestionController@delete')->name('customerCareQuestions.delete');
            Route::get('getQuestionByType', 'Customercare\CustomerCareQuestionController@getQuestionByType')->name('customerCareQuestions.getQuestionByType');
        });

        // phiếu cskh
        Route::group(['prefix' => 'customer-care-bills'], function () {
            Route::get('/','Customercare\CustomerCareBillController@index')->name('customerCareBills.index');
            Route::get('/create','Customercare\CustomerCareBillController@create')->name('customerCareBills.create');
            Route::post('/','Customercare\CustomerCareBillController@store')->name('customerCareBills.store');
            Route::get('/searchData', 'Customercare\CustomerCareBillController@searchData')->name('customerCareBills.searchData');
            Route::get('{id}/show', 'Customercare\CustomerCareBillController@show')->name('customerCareBills.show');
            Route::get('{id}/edit', 'Customercare\CustomerCareBillController@edit')->name('customerCareBills.edit');
            Route::post('{id}/update', 'Customercare\CustomerCareBillController@update')->name('customerCareBills.update');
            Route::get('{id}/delete', 'Customercare\CustomerCareBillController@delete')->name('customerCareBills.delete');
            Route::get('hihihaha', 'Customercare\CustomerCareBillController@hihihaha')->name('customerCareBills.hihihaha');
        });

        // báo cáo
        Route::group(['prefix' => 'reports'], function () {
            Route::get('/get-data-customer-care','Customercare\CustomerCareReportController@getCustomerCareData')->name('customerCareReport.getCustomerCareData');
            Route::get('/report-customer-care','Customercare\CustomerCareReportController@reportCustomerCare')->name('customerCareReport.reportCustomerCare');
            Route::get('/getCustomerCareBillDetail','Customercare\CustomerCareReportController@getCustomerCareBillDetail')->name('customerCareReport.getCustomerCareBillDetail');


            Route::get('/customercare/contracts','Customercare\CustomerCareReportController@getContractsDataCustomerCare')->name('customerCareReport.getContractsDataCustomerCare');
            Route::get('/customercare/contracts/print','Customercare\CustomerCareReportController@getContractsDataCustomerCarePrint')->name('customerCareReport.getContractsDataCustomerCarePrint');
            Route::get('/customercare/contracts/export','Customercare\CustomerCareReportController@getContractsDataCustomerCareExport')->name('customerCareReport.getContractsDataCustomerCareExport');
            Route::get('/customercare/wr-contracts','Customercare\CustomerCareReportController@getWrContractsDataCustomerCare')->name('customerCareReport.getWrContractsDataCustomerCare');
            Route::get('/customercare/wr-contracts/print','Customercare\CustomerCareReportController@getWrContractsDataCustomerCarePrint')->name('customerCareReport.getWrContractsDataCustomerCarePrint');
            Route::get('/customercare/wr-contracts/export','Customercare\CustomerCareReportController@getWrContractsDataCustomerCareExport')->name('customerCareReport.getWrContractsDataCustomerCareExport');
            Route::get('/customercare/quotations','Customercare\CustomerCareReportController@getQuotationDataCustomerCare')->name('customerCareReport.getQuotationDataCustomerCare');
            Route::get('/customercare/quotations/print','Customercare\CustomerCareReportController@getQuotationDataCustomerCarePrint')->name('customerCareReport.getQuotationDataCustomerCarePrint');
            Route::get('/customercare/quotations/export','Customercare\CustomerCareReportController@getQuotationDataCustomerCareExport')->name('customerCareReport.getQuotationDataCustomerCareExport');
            Route::get('/customercare/wr-quotations','Customercare\CustomerCareReportController@getWrQuotationDataCustomerCare')->name('customerCareReport.getWrQuotationDataCustomerCare');
            Route::get('/customercare/wr-quotations/print','Customercare\CustomerCareReportController@getWrQuotationDataCustomerCarePrint')->name('customerCareReport.getWrQuotationDataCustomerCarePrint');
            Route::get('/customercare/wr-quotations/export','Customercare\CustomerCareReportController@getWrQuotationDataCustomerCareExport')->name('customerCareReport.getWrQuotationDataCustomerCareExport');
            Route::get('/customercare/products','Customercare\CustomerCareReportController@getProductDataCustomerCare')->name('customerCareReport.getProductDataCustomerCare');
            Route::get('/customercare/products/print','Customercare\CustomerCareReportController@getProductDataCustomerCarePrint')->name('customerCareReport.getProductDataCustomerCarePrint');
            Route::get('/customercare/products/export','Customercare\CustomerCareReportController@getProductDataCustomerCareExport')->name('customerCareReport.getProductDataCustomerCareExport');

        });
    });

    Route::group(['prefix' => 'delivery_requests'], function () {
        Route::get('/', 'Warehouse\DeliveryRequestController@index')->name('delivery_requests.index');
        Route::get('/for-approve', 'Warehouse\DeliveryRequestController@forApprove')->name('delivery_requests.forApprove');
        Route::post('/{id}/approve', 'Warehouse\DeliveryRequestController@approve')->name('delivery_requests.approve');
        Route::post('/{id}/reject', 'Warehouse\DeliveryRequestController@reject')->name('delivery_requests.reject');
        Route::get('/create', 'Warehouse\DeliveryRequestController@create')->name('delivery_requests.create');

        Route::get('{id}/show', 'Warehouse\DeliveryRequestController@show')->name('delivery_requests.show');
        Route::get('/{id}/edit', 'Warehouse\DeliveryRequestController@edit')->name('delivery_requests.edit');
        Route::post('/store', 'Warehouse\DeliveryRequestController@store')->name('delivery_requests.store');
        Route::put('/{id}/update', 'Warehouse\DeliveryRequestController@update')->name('delivery_requests.update');
        Route::get('/{id}/delete', 'Warehouse\DeliveryRequestController@delete')->name('delivery_requests.delete');
        Route::get('/searchData', 'Warehouse\DeliveryRequestController@searchData')->name('delivery_requests.searchData');
        Route::get('/{id}/getData', 'Warehouse\DeliveryRequestController@getData')->name('delivery_requests.getData');

    });

    Route::group(['prefix' => 'income-expenditure'], function () {
        Route::group(['prefix' => 'bill_profits'], function () {
            Route::get('/', 'IncomeExpenditure\BillProfitsController@index')->name('bill_profits.index');
            Route::get('/for-accounting', 'IncomeExpenditure\BillProfitsController@forAccounting')->name('bill_profits.forAccounting')->middleware('checkPermission:Kế toán thanh toán');
            Route::get('/approved', 'IncomeExpenditure\BillProfitsController@approved')->name('bill_profits.approved');
            Route::get('/create', 'IncomeExpenditure\BillProfitsController@create')->name('bill_profits.create');
            Route::get('{id}/show', 'IncomeExpenditure\BillProfitsController@show')->name('bill_profits.show');
            Route::get('/{id}/edit', 'IncomeExpenditure\BillProfitsController@edit')->name('bill_profits.edit');
            Route::post('/store', 'IncomeExpenditure\BillProfitsController@store')->name('bill_profits.store');
            Route::put('/{id}/update', 'IncomeExpenditure\BillProfitsController@update')->name('bill_profits.update');
            Route::get('/{id}/delete', 'IncomeExpenditure\BillProfitsController@delete')->name('bill_profits.delete');
            Route::get('/searchData', 'IncomeExpenditure\BillProfitsController@searchData')->name('bill_profits.searchData');
            Route::post('/calculate-interest', 'IncomeExpenditure\BillProfitsController@calculateInterest')->name('bill_profits.calculateInterest');

            Route::get('/{id}/print', 'IncomeExpenditure\BillProfitsController@print')->name('bill_profits.print');
            Route::get('/{id}/export', 'IncomeExpenditure\BillProfitsController@export')->name('bill_profits.export');

        });
        Route::group(['prefix' => 'bill_income_requests'], function () {
           Route::get('/', 'IncomeExpenditure\BillIncomeRequestController@index')->name('bill_income_request.index');
           Route::get('/for-accounting', 'IncomeExpenditure\BillIncomeRequestController@forAccounting')->name('bill_income_request.forAccounting')->middleware('checkPermission:Kế toán thanh toán');
           Route::get('/approved', 'IncomeExpenditure\BillIncomeRequestController@approved')->name('bill_income_request.approved');
           Route::get('/create', 'IncomeExpenditure\BillIncomeRequestController@create')->name('bill_income_request.create');
           Route::get('{id}/show', 'IncomeExpenditure\BillIncomeRequestController@show')->name('bill_income_request.show');
           Route::get('/{id}/edit', 'IncomeExpenditure\BillIncomeRequestController@edit')->name('bill_income_request.edit');
           Route::post('/store', 'IncomeExpenditure\BillIncomeRequestController@store')->name('bill_income_request.store');
           Route::put('/{id}/update', 'IncomeExpenditure\BillIncomeRequestController@update')->name('bill_income_request.update');
           Route::get('/{id}/delete', 'IncomeExpenditure\BillIncomeRequestController@delete')->name('bill_income_request.delete');
           Route::get('/searchData', 'IncomeExpenditure\BillIncomeRequestController@searchData')->name('bill_income_request.searchData');
           Route::get('/{id}/getData', 'IncomeExpenditure\BillIncomeRequestController@getData')->name('bill_income_request.getData');

           Route::get('/{id}/print', 'IncomeExpenditure\BillIncomeRequestController@print')->name('bill_income_request.print');
           Route::post('/{id}/change-status', 'IncomeExpenditure\BillIncomeRequestController@changeStatus')->name('bill_income_request.changeStatus');
        });

        Route::group(['prefix' => 'bill_incomes'], function () {
            Route::get('/', 'IncomeExpenditure\BillIncomeController@index')->name('bill_income.index');
            Route::get('/for-approved', 'IncomeExpenditure\BillIncomeController@forApproved')->name('bill_income.forApproved')->middleware('checkPermission:Thủ quỹ duyệt phiếu thu');
            Route::get('/approved', 'IncomeExpenditure\BillIncomeController@approved')->name('bill_income.approved');
            Route::get('/create', 'IncomeExpenditure\BillIncomeController@create')->name('bill_income.create')->middleware('checkPermission:Kế toán thanh toán');
            Route::get('{id}/show', 'IncomeExpenditure\BillIncomeController@show')->name('bill_income.show');
            Route::get('/{id}/edit', 'IncomeExpenditure\BillIncomeController@edit')->name('bill_income.edit')->middleware('checkPermission:Kế toán thanh toán');
            Route::post('/store', 'IncomeExpenditure\BillIncomeController@store')->name('bill_income.store');
            Route::put('/{id}/update', 'IncomeExpenditure\BillIncomeController@update')->name('bill_income.update');
            Route::get('/{id}/delete', 'IncomeExpenditure\BillIncomeController@delete')->name('bill_income.delete');
            Route::get('/searchData', 'IncomeExpenditure\BillIncomeController@searchData')->name('bill_income.searchData');

            Route::get('/{id}/print', 'IncomeExpenditure\BillIncomeController@print')->name('bill_income.print');
            Route::get('/{id}/export', 'IncomeExpenditure\BillIncomeController@export')->name('bill_income.export');
        });

        Route::group(['prefix' => 'bill_income_report'], function () {
            Route::get('/', 'IncomeExpenditure\BillIncomeReportController@index')->name('bill_income_report.index');
            Route::get('/for-accounting', 'IncomeExpenditure\BillIncomeReportController@forAccounting')->name('bill_income_report.forAccounting')->middleware('checkPermission:Quản lý phiếu báo có');
            Route::get('/approved', 'IncomeExpenditure\BillIncomeReportController@approved')->name('bill_income_report.approved')->middleware('checkPermission:Quản lý phiếu báo có');
            Route::get('/create', 'IncomeExpenditure\BillIncomeReportController@create')->name('bill_income_report.create')->middleware('checkPermission:Quản lý phiếu báo có');
            Route::get('{id}/show', 'IncomeExpenditure\BillIncomeReportController@show')->name('bill_income_report.show');
            Route::get('/{id}/edit', 'IncomeExpenditure\BillIncomeReportController@edit')->name('bill_income_report.edit')->middleware('checkPermission:Quản lý phiếu báo có');
            Route::post('/store', 'IncomeExpenditure\BillIncomeReportController@store')->name('bill_income_report.store')->middleware('checkPermission:Quản lý phiếu báo có');
            Route::put('/{id}/update', 'IncomeExpenditure\BillIncomeReportController@update')->name('bill_income_report.update')->middleware('checkPermission:Quản lý phiếu báo có');
            Route::get('/{id}/delete', 'IncomeExpenditure\BillIncomeReportController@delete')->name('bill_income_report.delete')->middleware('checkPermission:Quản lý phiếu báo có');
            Route::get('/searchData', 'IncomeExpenditure\BillIncomeReportController@searchData')->name('bill_income_report.searchData');

            Route::post('/getDataBillIncomeReportDetail', 'IncomeExpenditure\BillIncomeReportController@getDataBillIncomeReportDetail');
            Route::get('/summarize-money', 'IncomeExpenditure\BillIncomeReportController@summarizeMoney')->name('bill_income_report.summarizeMoney');
            Route::get('/searchSummarizeMoneyData', 'IncomeExpenditure\BillIncomeReportController@searchSummarizeMoneyData')->name('bill_income_report.searchSummarizeMoneyData');

        });

        Route::group(['prefix' => 'bill_adjust_dept_requests'], function () {
            Route::get('/', 'IncomeExpenditure\BillAdjustDeptRequestController@index')->name('bill_adjust_dept_request.index');
            Route::get('/for-accounting', 'IncomeExpenditure\BillAdjustDeptRequestController@forAccounting')->name('bill_adjust_dept_request.forAccounting')->middleware('checkPermission:Kế toán thanh toán');
            Route::get('/approved', 'IncomeExpenditure\BillAdjustDeptRequestController@approved')->name('bill_adjust_dept_request.approved');
            Route::get('/create', 'IncomeExpenditure\BillAdjustDeptRequestController@create')->name('bill_adjust_dept_request.create');
            Route::get('/getContractAdjustFrom', 'IncomeExpenditure\BillAdjustDeptRequestController@getContractAdjustFrom')->name('bill_adjust_dept_request.getContractAdjustFrom');

            Route::get('{id}/show', 'IncomeExpenditure\BillAdjustDeptRequestController@show')->name('bill_adjust_dept_request.show');
            Route::get('/{id}/edit', 'IncomeExpenditure\BillAdjustDeptRequestController@edit')->name('bill_adjust_dept_request.edit');
            Route::post('/store', 'IncomeExpenditure\BillAdjustDeptRequestController@store')->name('bill_adjust_dept_request.store');
            Route::put('/{id}/update', 'IncomeExpenditure\BillAdjustDeptRequestController@update')->name('bill_adjust_dept_request.update');
            Route::get('/{id}/delete', 'IncomeExpenditure\BillAdjustDeptRequestController@delete')->name('bill_adjust_dept_request.delete');
            Route::get('/searchData', 'IncomeExpenditure\BillAdjustDeptRequestController@searchData')->name('bill_adjust_dept_request.searchData');
            Route::get('/{id}/getData', 'IncomeExpenditure\BillAdjustDeptRequestController@getData')->name('bill_adjust_dept_request.getData');

            Route::get('/{id}/getDataForBillAdjustDept', 'IncomeExpenditure\BillAdjustDeptRequestController@getDataForBillAdjustDept');
            Route::get('/{id}/print', 'IncomeExpenditure\BillAdjustDeptRequestController@print')->name('bill_adjust_dept_request.print');
            Route::get('/{id}/export', 'IncomeExpenditure\BillAdjustDeptRequestController@export')->name('bill_adjust_dept_request.export');
            Route::post('/{id}/change-status', 'IncomeExpenditure\BillAdjustDeptRequestController@changeStatus')->name('bill_adjust_dept_request.changeStatus');
        });

        Route::group(['prefix' => 'bill_adjust_dept'], function () {
            Route::get('/', 'IncomeExpenditure\BillAdjustDeptController@index')->name('bill_adjust_dept.index');
            Route::get('/for-approved', 'IncomeExpenditure\BillAdjustDeptController@forApproved')->name('bill_adjust_dept.forApproved')->middleware('checkPermission:Thủ quỹ duyệt phiếu thu');
            Route::get('/approved', 'IncomeExpenditure\BillAdjustDeptController@approved')->name('bill_adjust_dept.approved');
            Route::get('/create', 'IncomeExpenditure\BillAdjustDeptController@create')->name('bill_adjust_dept.create')->middleware('checkPermission:Kế toán thanh toán');
            Route::post('/check-adjust-dept', 'IncomeExpenditure\BillAdjustDeptController@checkAdjustDept')->name('bill_adjust_dept.check-adjust-dept');

            Route::get('{id}/show', 'IncomeExpenditure\BillAdjustDeptController@show')->name('bill_adjust_dept.show');
            Route::get('/{id}/edit', 'IncomeExpenditure\BillAdjustDeptController@edit')->name('bill_adjust_dept.edit');
            Route::post('/store', 'IncomeExpenditure\BillAdjustDeptController@store')->name('bill_adjust_dept.store');
            Route::post('/{id}/update', 'IncomeExpenditure\BillAdjustDeptController@update')->name('bill_adjust_dept.update');
            Route::get('/{id}/delete', 'IncomeExpenditure\BillAdjustDeptController@delete')->name('bill_adjust_dept.delete');
            Route::get('/searchData', 'IncomeExpenditure\BillAdjustDeptController@searchData')->name('bill_adjust_dept.searchData');
            Route::get('/{id}/getData', 'IncomeExpenditure\BillAdjustDeptController@getData')->name('bill_adjust_dept.getData');

            Route::get('/{id}/print', 'IncomeExpenditure\BillAdjustDeptController@print')->name('bill_adjust_dept.print');
            Route::get('/{id}/export', 'IncomeExpenditure\BillAdjustDeptController@export')->name('bill_adjust_dept.export');

        });

        Route::group(['prefix' => 'bill_payment_requests'], function () {
            Route::get('/', 'IncomeExpenditure\BillPaymentRequestController@index')->name('bill_payment_request.index');
            Route::get('/for-approved', 'IncomeExpenditure\BillPaymentRequestController@forApproved')->name('bill_payment_request.forApproved');
            Route::get('/approved', 'IncomeExpenditure\BillPaymentRequestController@approved')->name('bill_payment_request.approved');
            Route::get('/create', 'IncomeExpenditure\BillPaymentRequestController@create')->name('bill_payment_request.create');
            Route::get('{id}/show', 'IncomeExpenditure\BillPaymentRequestController@show')->name('bill_payment_request.show');
            Route::get('/{id}/edit', 'IncomeExpenditure\BillPaymentRequestController@edit')->name('bill_payment_request.edit');
            Route::post('/store', 'IncomeExpenditure\BillPaymentRequestController@store')->name('bill_payment_request.store');
            Route::post('/{id}/update', 'IncomeExpenditure\BillPaymentRequestController@update')->name('bill_payment_request.update');
            Route::get('/{id}/delete', 'IncomeExpenditure\BillPaymentRequestController@delete')->name('bill_payment_request.delete');
            Route::post('/{id}/deleteFile', 'IncomeExpenditure\BillPaymentRequestController@deleteFile')->name('bill_payment_request.deleteFile');
            Route::get('/searchData', 'IncomeExpenditure\BillPaymentRequestController@searchData')->name('bill_payment_request.searchData');
            Route::get('/getDeliveryTripAccountingDetails', 'IncomeExpenditure\BillPaymentRequestController@getDeliveryTripAccountingDetails')->name('bill_payment_request.getDeliveryTripAccountingDetails');
            Route::get('/getDeliveryTripDetail', 'IncomeExpenditure\BillPaymentRequestController@getDeliveryTripDetail')->name('bill_payment_request.getDeliveryTripDetail');
            Route::get('/{id}/getData', 'IncomeExpenditure\BillPaymentRequestController@getData')->name('bill_payment_request.getData');

            Route::get('/{id}/print', 'IncomeExpenditure\BillPaymentRequestController@print')->name('bill_payment_request.print');
            Route::get('/{id}/export', 'IncomeExpenditure\BillPaymentRequestController@export')->name('bill_payment_request.export');
            Route::post('/{id}/change-status', 'IncomeExpenditure\BillPaymentRequestController@changeStatus')->name('bill_payment_request.changeStatus');
        });

        Route::group(['prefix' => 'bill_payments'], function () {
            Route::get('/', 'IncomeExpenditure\BillPaymentController@index')->name('bill_payment.index');
            Route::get('/for-approved', 'IncomeExpenditure\BillPaymentController@forApproved')->name('bill_payment.forApproved');
            Route::get('/approved', 'IncomeExpenditure\BillPaymentController@approved')->name('bill_payment.approved');
            Route::get('/create', 'IncomeExpenditure\BillPaymentController@create')->name('bill_payment.create')->middleware('checkPermission:Kế toán thanh toán');
            Route::get('{id}/show', 'IncomeExpenditure\BillPaymentController@show')->name('bill_payment.show');
            Route::get('/{id}/edit', 'IncomeExpenditure\BillPaymentController@edit')->name('bill_payment.edit')->middleware('checkPermission:Kế toán thanh toán');
            Route::post('/store', 'IncomeExpenditure\BillPaymentController@store')->name('bill_payment.store')->middleware('checkPermission:Kế toán thanh toán');
            Route::put('/{id}/update', 'IncomeExpenditure\BillPaymentController@update')->name('bill_payment.update');
            Route::get('/{id}/delete', 'IncomeExpenditure\BillPaymentController@delete')->name('bill_payment.delete');
            Route::get('/searchData', 'IncomeExpenditure\BillPaymentController@searchData')->name('bill_payment.searchData');

            Route::get('/{id}/print', 'IncomeExpenditure\BillPaymentController@print')->name('bill_payment.print');
            Route::get('/{id}/export', 'IncomeExpenditure\BillPaymentController@export')->name('bill_payment.export');
            Route::get('/getDataPaymentEmployee', 'IncomeExpenditure\BillPaymentController@getDataPaymentEmployee')->name('bill_payment.getDataPaymentEmployee');
        });

        Route::group(['prefix' => 'bill_payment_authorizations'], function () {
            Route::get('/', 'IncomeExpenditure\BillPaymentAuthorizationController@index')->name('bill_payment_authorization.index');
            Route::get('/for-approved', 'IncomeExpenditure\BillPaymentAuthorizationController@forApproved')->name('bill_payment_authorization.forApproved')->middleware('checkPermission:Thủ quỹ duyệt phiếu chi');
            Route::get('/approved', 'IncomeExpenditure\BillPaymentAuthorizationController@approved')->name('bill_payment_authorization.approved');
            Route::get('/create', 'IncomeExpenditure\BillPaymentAuthorizationController@create')->name('bill_payment_authorization.create')->middleware('checkPermission:Kế toán thanh toán');
            Route::get('{id}/show', 'IncomeExpenditure\BillPaymentAuthorizationController@show')->name('bill_payment_authorization.show');
            Route::get('/{id}/edit', 'IncomeExpenditure\BillPaymentAuthorizationController@edit')->name('bill_payment_authorization.edit')->middleware('checkPermission:Kế toán thanh toán');
            Route::post('/store', 'IncomeExpenditure\BillPaymentAuthorizationController@store')->name('bill_payment_authorization.store')->middleware('checkPermission:Kế toán thanh toán');
            Route::put('/{id}/update', 'IncomeExpenditure\BillPaymentAuthorizationController@update')->name('bill_payment_authorization.update');
            Route::get('/{id}/delete', 'IncomeExpenditure\BillPaymentAuthorizationController@delete')->name('bill_payment_authorization.delete');
            Route::get('/searchData', 'IncomeExpenditure\BillPaymentAuthorizationController@searchData')->name('bill_payment_authorization.searchData');
        });

        Route::group(['prefix' => 'addition_accounting_requests'], function() {
            Route::get('/create', 'IncomeExpenditure\AdditionAccountingRequestController@create')->name('additionAccountingRequest.create');
            Route::get('/', 'IncomeExpenditure\AdditionAccountingRequestController@index')->name('additionAccountingRequest.index');
            Route::get('/searchData', 'IncomeExpenditure\AdditionAccountingRequestController@searchData')->name('additionAccountingRequest.searchData');
            Route::post('/', 'IncomeExpenditure\AdditionAccountingRequestController@store')->name('additionAccountingRequest.store');
            Route::get('/{id}/show', 'IncomeExpenditure\AdditionAccountingRequestController@show')->name('additionAccountingRequest.show');
            Route::get('/{id}/print', 'IncomeExpenditure\AdditionAccountingRequestController@print')->name('additionAccountingRequest.print');
            Route::get('/printList', 'IncomeExpenditure\AdditionAccountingRequestController@printList')->name('additionAccountingRequest.printList');
            Route::get('/{id}/export', 'IncomeExpenditure\AdditionAccountingRequestController@export')->name('additionAccountingRequest.export');
            Route::get('/exportList', 'IncomeExpenditure\AdditionAccountingRequestController@exportList')->name('additionAccountingRequest.exportList');
            Route::get('/{id}/edit', 'IncomeExpenditure\AdditionAccountingRequestController@edit')->name('additionAccountingRequest.edit');
            Route::get('/{id}/delete', 'IncomeExpenditure\AdditionAccountingRequestController@delete')->name('additionAccountingRequest.delete');
            Route::get('/{id}/deleteCombine', 'IncomeExpenditure\AdditionAccountingRequestController@deleteCombine')->name('additionAccountingRequest.deleteCombine');
            Route::post('/{id}', 'IncomeExpenditure\AdditionAccountingRequestController@update')->name('additionAccountingRequest.update');
            Route::post('/{id}/deleteFile', 'IncomeExpenditure\AdditionAccountingRequestController@deleteFile')->name('additionAccountingRequest.deleteFile');
            Route::get('/{id}/getForBillAdjustDept', 'IncomeExpenditure\AdditionAccountingRequestController@getForBillAdjustDept')->name('additionAccountingRequest.getForBillAdjustDept');
            Route::post('/{id}/reject', 'IncomeExpenditure\AdditionAccountingRequestController@reject')->name('additionAccountingRequest.reject');
        });
    });
    Route::group(['prefix' => 'delivery_international_requests'], function() {
        Route::get('/', 'Warehouse\DeliveryInternationalRequestController@index')->name('delivery_international_requests.index');
        Route::get('/searchData', 'Warehouse\DeliveryInternationalRequestController@searchData')->name('delivery_international_requests.searchData');
        Route::get('/create', 'Warehouse\DeliveryInternationalRequestController@create')->name('delivery_international_requests.create')->middleware('checkPermission:Lập yêu cầu và tổng hợp vận chuyển quốc tế');
        Route::get('/{id}/show', 'Warehouse\DeliveryInternationalRequestController@show')->name('delivery_international_requests.show');
        Route::post('/store', 'Warehouse\DeliveryInternationalRequestController@store')->name('delivery_international_requests.store');
        Route::get('/{id}/delete', 'Warehouse\DeliveryInternationalRequestController@delete')->name('delivery_international_requests.delete');
        Route::get('/{id}/edit', 'Warehouse\DeliveryInternationalRequestController@edit')->name('delivery_international_requests.edit')->middleware('checkPermission:Lập yêu cầu và tổng hợp vận chuyển quốc tế');
        Route::put('/{id}/update', 'Warehouse\DeliveryInternationalRequestController@update')->name('delivery_international_requests.update');
        Route::get('/{id}/print', 'Warehouse\DeliveryInternationalRequestController@print')->name('delivery_international_requests.print');
        Route::get('/{id}/export', 'Warehouse\DeliveryInternationalRequestController@export')->name('delivery_international_requests.export');
        Route::get('/printList', 'Warehouse\DeliveryInternationalRequestController@printList')->name('delivery_international_requests.printList');
        Route::get('/exportList', 'Warehouse\DeliveryInternationalRequestController@exportList')->name('delivery_international_requests.exportList');
    });

    // Tổng hợp vận chuyển quốc tế
    Route::group(['prefix' => 'delivery_international_general'], function() {
        Route::get('/', 'Warehouse\DeliveryInternationalGeneralController@index')->name('delivery_international_general.index');
        Route::get('/forApprove', 'Warehouse\DeliveryInternationalGeneralController@forApprove')->name('delivery_international_general.forApprove');
        Route::get('/forDepartmentApprove', 'Warehouse\DeliveryInternationalGeneralController@forDepartmentApprove')->name('delivery_international_general.forDepartmentApprove');
        Route::get('/searchData', 'Warehouse\DeliveryInternationalGeneralController@searchData')->name('delivery_international_general.searchData');
        Route::get('/create', 'Warehouse\DeliveryInternationalGeneralController@create')->name('delivery_international_general.create')->middleware('checkPermission:Lập yêu cầu và tổng hợp vận chuyển quốc tế');
        Route::get('/{id}/show', 'Warehouse\DeliveryInternationalGeneralController@show')->name('delivery_international_general.show');
        Route::post('/store', 'Warehouse\DeliveryInternationalGeneralController@store')->name('delivery_international_general.store');
        Route::get('/{id}/delete', 'Warehouse\DeliveryInternationalGeneralController@delete')->name('delivery_international_general.delete');
        Route::get('/{id}/edit', 'Warehouse\DeliveryInternationalGeneralController@edit')->name('delivery_international_general.edit')->middleware('checkPermission:Lập yêu cầu và tổng hợp vận chuyển quốc tế');
        Route::post('/{id}/update', 'Warehouse\DeliveryInternationalGeneralController@update')->name('delivery_international_general.update');
        Route::get('/{id}/getDataForCopy', 'Warehouse\DeliveryInternationalGeneralController@getDataForCopy')->name('delivery_international_general.getDataForCopy');
        Route::post('/caculatorTab', 'Warehouse\DeliveryInternationalGeneralController@caculatorTab')->name('delivery_international_general.caculatorTab');
        Route::post('/{id}/deleteFile', 'Warehouse\DeliveryInternationalGeneralController@deleteFile')->name('delivery_international_general.deleteFile');
        Route::post('/{id}/approve', 'Warehouse\DeliveryInternationalGeneralController@approve')->name('delivery_international_general.approve');
        Route::get('/{id}/print', 'Warehouse\DeliveryInternationalGeneralController@print')->name('delivery_international_general.print');
        Route::get('/{id}/export', 'Warehouse\DeliveryInternationalGeneralController@export')->name('delivery_international_general.export');
        Route::get('/printList', 'Warehouse\DeliveryInternationalGeneralController@printList')->name('delivery_international_general.printList');
        Route::get('/exportList', 'Warehouse\DeliveryInternationalGeneralController@exportList')->name('delivery_international_general.exportList');
        Route::post('/getListSupplier', 'Warehouse\DeliveryInternationalGeneralController@getListSupplier')->name('delivery_international_general.getListSupplier');
    });

    // Đơn hàng vận chuyển quốc tế
    Route::group(['prefix' => 'delivery_international_order'], function() {
        Route::get('/', 'Warehouse\DeliveryInternationalOrderController@index')->name('delivery_international_order.index');
        Route::get('/forApprove', 'Warehouse\DeliveryInternationalOrderController@forApprove')->name('delivery_international_order.forApprove');
        Route::get('/searchData', 'Warehouse\DeliveryInternationalOrderController@searchData')->name('delivery_international_order.searchData');
        Route::get('/create', 'Warehouse\DeliveryInternationalOrderController@create')->name('delivery_international_order.create')->middleware('checkPermission:Lập đơn hàng vận chuyển quốc tế');
        Route::get('/{id}/show', 'Warehouse\DeliveryInternationalOrderController@show')->name('delivery_international_order.show');
        Route::post('/store', 'Warehouse\DeliveryInternationalOrderController@store')->name('delivery_international_order.store');
        Route::get('/{id}/delete', 'Warehouse\DeliveryInternationalOrderController@delete')->name('delivery_international_order.delete');
        Route::get('/{id}/edit', 'Warehouse\DeliveryInternationalOrderController@edit')->name('delivery_international_order.edit')->middleware('checkPermission:Lập đơn hàng vận chuyển quốc tế');
        Route::post('/{id}/update', 'Warehouse\DeliveryInternationalOrderController@update')->name('delivery_international_order.update');
        Route::get('/{id}/getDataForCopy', 'Warehouse\DeliveryInternationalOrderController@getDataForCopy')->name('delivery_international_order.getDataForCopy');
        Route::post('/caculatorTab', 'Warehouse\DeliveryInternationalOrderController@caculatorTab')->name('delivery_international_order.caculatorTab');
        Route::post('/{id}/deleteFile', 'Warehouse\DeliveryInternationalOrderController@deleteFile')->name('delivery_international_order.deleteFile');
        Route::post('/{id}/approve', 'Warehouse\DeliveryInternationalOrderController@approve')->name('delivery_international_order.approve');
        Route::get('/{id}/print', 'Warehouse\DeliveryInternationalOrderController@print')->name('delivery_international_order.print');
        Route::get('/{id}/export', 'Warehouse\DeliveryInternationalOrderController@export')->name('delivery_international_order.export');
        Route::get('/printList', 'Warehouse\DeliveryInternationalOrderController@printList')->name('delivery_international_order.printList');
        Route::get('/exportList', 'Warehouse\DeliveryInternationalOrderController@exportList')->name('delivery_international_order.exportList');
    });

    // Giao chỉ tiêu phòng ban
    Route::group(['prefix' => 'target'], function() {
        Route::group(['prefix' => 'company'], function() {
            Route::get('/', 'Target\BusinessTargetCompanyController@index')->name('target_business_company.index');
            Route::get('/forApprover', 'Target\BusinessTargetCompanyController@forApprover')->name('target_business_company.forApprover');
            Route::get('/searchData', 'Target\BusinessTargetCompanyController@searchData')->name('target_business_company.searchData');
            Route::get('/create', 'Target\BusinessTargetCompanyController@create')->name('target_business_company.create')->middleware('checkPermission:Tạo chỉ tiêu kinh doanh theo phòng ban');
            Route::post('/store', 'Target\BusinessTargetCompanyController@store')->name('target_business_company.store');
            Route::get('/{id}/show', 'Target\BusinessTargetCompanyController@show')->name('target_business_company.show');
            Route::get('/{id}/edit', 'Target\BusinessTargetCompanyController@edit')->name('target_business_company.edit');
            Route::get('/{id}/delete', 'Target\BusinessTargetCompanyController@delete')->name('target_business_company.delete');
            Route::put('/{id}', 'Target\BusinessTargetCompanyController@update')->name('target_business_company.update');
            Route::post('/{id}/approve', 'Target\BusinessTargetCompanyController@approve')->name('target_business_company.approve');
            Route::post('/generalTarget', 'Target\BusinessTargetCompanyController@generalTarget')->name('target_business_company.generalTarget');
            Route::post('/marketTabMonth', 'Target\BusinessTargetCompanyController@marketTabMonth')->name('target_business_company.marketTabMonth');

            Route::get('/getDataYears', 'Target\BusinessTargetCompanyController@getDataYears')->name('target_business_company.getDataYears');
            Route::get('/printList', 'Target\BusinessTargetCompanyController@printList')->name('target_business_company.printList');
            Route::get('/exportList', 'Target\BusinessTargetCompanyController@exportList')->name('target_business_company.exportList');
            Route::get('{id}/print', 'Target\BusinessTargetCompanyController@print')->name('target_business_company.print');

            Route::post('/{id}/cancelApprove', 'Target\BusinessTargetCompanyController@cancelApprove')->name('target_business_company.cancelApprove');

            Route::get('/getBeforeYearData', 'Target\BusinessTargetCompanyController@beforeYearData')->name('target_business_company.getBeforeYearData');
        });

        Route::group(['prefix' => 'product'], function() {
            Route::get('/', 'Target\TargetDevelopProductController@index')->name('targetDevelopProduct.index');
            Route::get('/searchData', 'Target\TargetDevelopProductController@searchData')->name('targetDevelopProduct.searchData');
            Route::get('/getDataForManufacture', 'Target\TargetDevelopProductController@getDataForManufacture')->name('targetDevelopProduct.getDataForManufacture');
            Route::get('/create', 'Target\TargetDevelopProductController@create')->name('targetDevelopProduct.create');
            Route::post('/store', 'Target\TargetDevelopProductController@store')->name('targetDevelopProduct.store');
            Route::get('/{id}/show', 'Target\TargetDevelopProductController@show')->name('targetDevelopProduct.show');
            Route::get('/{id}/edit', 'Target\TargetDevelopProductController@edit')->name('targetDevelopProduct.edit');
            Route::post('{id}/update', 'Target\TargetDevelopProductController@update')->name('targetDevelopProduct.update');
            Route::get('/{id}/delete', 'Target\TargetDevelopProductController@delete')->name('targetDevelopProduct.delete');
            Route::post('/{id}/cancel', 'Target\TargetDevelopProductController@cancel')->name('targetDevelopProduct.cancel');
            Route::get('/printList', 'Target\TargetDevelopProductController@printList')->name('targetDevelopProduct.printList');
            Route::get('/exportList', 'Target\TargetDevelopProductController@exportList')->name('targetDevelopProduct.exportList');
            Route::get('{id}/print', 'Target\TargetDevelopProductController@print')->name('targetDevelopProduct.print');
        });

        Route::group(['prefix' => 'reports'], function() {
            Route::get('/target_product', 'Target\TargetReportController@targetProduct')->name('targer.reports.target_product');
            Route::get('/targetProductSearch', 'Target\TargetReportController@targetProductSearch')->name('targer.reports.target_product.searchData');

            Route::get('/perform_target_product', 'Target\TargetReportController@performTargetProduct')->name('targer.reports.perform_target_product');
            Route::get('/performTargetProductSearch', 'Target\TargetReportController@performTargetProductSearch')->name('targer.reports.perform_target_product.searchData');

            Route::get('/printTargetProduct', 'Target\TargetReportController@printTargetProduct')->name('targer.printTargetProduct');
            Route::get('/exportTargetProduct', 'Target\TargetReportController@exportTargetProduct')->name('targer.exportTargetProduct');
        });
    });

    // Giao chỉ tiêu nhân viên
    Route::group(['prefix' => 'target'], function() {
        Route::group(['prefix' => 'department'], function() {
            Route::get('/', 'Target\BusinessTargetDepartmentController@index')->name('target_business_department.index');
            Route::get('/forApprover', 'Target\BusinessTargetDepartmentController@forApprover')->name('target_business_department.forApprover');
            Route::get('/searchData', 'Target\BusinessTargetDepartmentController@searchData')->name('target_business_department.searchData');
            Route::get('/create', 'Target\BusinessTargetDepartmentController@create')->name('target_business_department.create')->middleware('checkPermission:Tạo chỉ tiêu kinh doanh theo nhân viên');
            Route::post('/store', 'Target\BusinessTargetDepartmentController@store')->name('target_business_department.store');
            Route::get('/{id}/show', 'Target\BusinessTargetDepartmentController@show')->name('target_business_department.show');
            Route::get('/{id}/edit', 'Target\BusinessTargetDepartmentController@edit')->name('target_business_department.edit');
            Route::get('/{id}/delete', 'Target\BusinessTargetDepartmentController@delete')->name('target_business_department.delete');
            Route::put('/{id}', 'Target\BusinessTargetDepartmentController@update')->name('target_business_department.update');
            Route::post('/{id}/approve', 'Target\BusinessTargetDepartmentController@approve')->name('target_business_department.approve');
            Route::post('/generalTarget', 'Target\BusinessTargetDepartmentController@generalTarget')->name('target_business_department.generalTarget');
            Route::post('/marketTabMonth', 'Target\BusinessTargetDepartmentController@marketTabMonth')->name('target_business_department.marketTabMonth');

            Route::get('/getDataYears', 'Target\BusinessTargetDepartmentController@getDataYears')->name('target_business_department.getDataYears');
            Route::get('/printList', 'Target\BusinessTargetDepartmentController@printList')->name('target_business_department.printList');
            Route::get('/exportList', 'Target\BusinessTargetDepartmentController@exportList')->name('target_business_department.exportList');
            Route::get('{id}/print', 'Target\BusinessTargetDepartmentController@print')->name('target_business_department.print');

            Route::post('/{id}/cancelApprove', 'Target\BusinessTargetDepartmentController@cancelApprove')->name('target_business_department.cancelApprove');

            Route::get('/getBeforeYearData', 'Target\BusinessTargetDepartmentController@beforeYearData')->name('target_business_department.getBeforeYearData');

            Route::get('/getDataDepartment', 'Target\BusinessTargetDepartmentController@getDataDepartment')->name('target_business_department.getDataDepartment');
        });
    });

    // Phân chia thị trường phòng ban
    Route::group(['prefix' => 'division_market'], function() {
        Route::group(['prefix' => 'department'], function() {
            Route::get('/', 'Division\DivisionMarketDepartmentController@index')->name('division_market_department.index');
            Route::get('/forApprover', 'Division\DivisionMarketDepartmentController@forApprover')->name('division_market_department.forApprover');
            Route::get('/searchData', 'Division\DivisionMarketDepartmentController@searchData')->name('division_market_department.searchData');
            Route::get('/create', 'Division\DivisionMarketDepartmentController@create')->name('division_market_department.create');
            Route::post('/store', 'Division\DivisionMarketDepartmentController@store')->name('division_market_department.store');
            Route::get('/{id}/show', 'Division\DivisionMarketDepartmentController@show')->name('division_market_department.show');
            Route::get('/{id}/edit', 'Division\DivisionMarketDepartmentController@edit')->name('division_market_department.edit');
            Route::get('/{id}/delete', 'Division\DivisionMarketDepartmentController@delete')->name('division_market_department.delete');
            Route::put('/{id}', 'Division\DivisionMarketDepartmentController@update')->name('division_market_department.update');
            Route::get('/printList', 'Division\DivisionMarketDepartmentController@printList')->name('division_market_department.printList');
            Route::get('/exportList', 'Division\DivisionMarketDepartmentController@exportList')->name('division_market_department.exportList');
            Route::get('{id}/print', 'Division\DivisionMarketDepartmentController@print')->name('division_market_department.print');
            Route::get('{id}/excel', 'Division\DivisionMarketDepartmentController@excel')->name('division_market_department.excel');
            Route::get('/{id}/showHistory', 'Division\DivisionMarketDepartmentController@showHistory')->name('division_market_department.showHistory');
        });
    });

    // Phân chia thị trường nhân viên
    Route::group(['prefix' => 'division_market'], function() {
        Route::group(['prefix' => 'employee'], function() {
            Route::get('/', 'Division\DivisionMarketEmployeeController@index')->name('division_market_employee.index');
            Route::get('/forApprover', 'Division\DivisionMarketEmployeeController@forApprover')->name('division_market_employee.forApprover');
            Route::get('/searchData', 'Division\DivisionMarketEmployeeController@searchData')->name('division_market_employee.searchData');
            Route::get('/create', 'Division\DivisionMarketEmployeeController@create')->name('division_market_employee.create');
            Route::post('/store', 'Division\DivisionMarketEmployeeController@store')->name('division_market_employee.store');
            Route::get('/{id}/show', 'Division\DivisionMarketEmployeeController@show')->name('division_market_employee.show');
            Route::get('/{id}/edit', 'Division\DivisionMarketEmployeeController@edit')->name('division_market_employee.edit');
            Route::get('/{id}/delete', 'Division\DivisionMarketEmployeeController@delete')->name('division_market_employee.delete');
            Route::put('/{id}', 'Division\DivisionMarketEmployeeController@update')->name('division_market_employee.update');
            Route::get('/printList', 'Division\DivisionMarketEmployeeController@printList')->name('division_market_employee.printList');
            Route::get('/exportList', 'Division\DivisionMarketEmployeeController@exportList')->name('division_market_employee.exportList');
            Route::get('{id}/print', 'Division\DivisionMarketEmployeeController@print')->name('division_market_employee.print');
            Route::get('{id}/excel', 'Division\DivisionMarketEmployeeController@excel')->name('division_market_employee.excel');
            Route::get('/{id}/showHistory', 'Division\DivisionMarketEmployeeController@showHistory')->name('division_market_employee.showHistory');
            Route::get('/getDataDepartment', 'Division\DivisionMarketEmployeeController@getDataDepartment')->name('division_market_employee.getDataDepartment');
            Route::get('/getDataProvince', 'Division\DivisionMarketEmployeeController@getDataProvince')->name('division_market_employee.getDataProvince');
            Route::post('/{id}/approve', 'Division\DivisionMarketEmployeeController@approve')->name('division_market_employee.approve')->middleware('checkPermission:Duyệt phiếu phân chia thị trường theo nhân viên');
        });
    });

    //  báo cáo phân chia thị trường
    Route::group(['prefix' => 'division_market_report'], function() {
        // Báo cáo phân công phụ trách thương hiệu - hãng sản xuất
        Route::get('/', 'Division\DivisionMarketReportController@index')->name('division_market_report.index');
        Route::get('/search_data', 'Division\DivisionMarketReportController@searchData')->name('division_market_report.searchData');
        Route::get('print', 'Division\DivisionMarketReportController@print')->name('division_market_report.print');
        Route::get('export', 'Division\DivisionMarketReportController@export')->name('division_market_report.export');
    });

    // Xử lý hàng thừa thiếu nhập kho
    Route::group(['prefix' => 'inventory'], function() {
        Route::group(['prefix' => 'discrepancy'], function() {
            Route::get('/', 'Inventory\InventoryDiscrepancyHandlingImportController@index')->name('inventory.discrepancy.index');
            Route::get('/create', 'Inventory\InventoryDiscrepancyHandlingImportController@create')->name('inventory.discrepancy.create')->middleware('checkPermission:Tạo xử lý hàng thiếu nhập kho');
            Route::post('/store', 'Inventory\InventoryDiscrepancyHandlingImportController@store')->name('inventory.discrepancy.store');
            Route::get('/{id}/show', 'Inventory\InventoryDiscrepancyHandlingImportController@show')->name('inventory.discrepancy.show');
            Route::get('/searchData', 'Inventory\InventoryDiscrepancyHandlingImportController@searchData')->name('inventory.discrepancy.searchData');
            Route::get('/{id}/edit', 'Inventory\InventoryDiscrepancyHandlingImportController@edit')->name('inventory.discrepancy.edit');
            Route::post('/{id}/update', 'Inventory\InventoryDiscrepancyHandlingImportController@update')->name('inventory.discrepancy.update');
            Route::get('/{id}/delete', 'Inventory\InventoryDiscrepancyHandlingImportController@delete')->name('inventory.discrepancy.delete');
            Route::get('/forApprove', 'Inventory\InventoryDiscrepancyHandlingImportController@forApprove')->name('inventory.discrepancy.forApprove');
            Route::post('/{id}/deleteFile', 'Inventory\InventoryDiscrepancyHandlingImportController@deleteFile')->name('inventory.discrepancy.deleteFile');
            Route::post('/{id}/approve', 'Inventory\InventoryDiscrepancyHandlingImportController@approve')->name('inventory.discrepancy.approve');
            Route::get('/{id}/getInformationExcShortage', 'Inventory\InventoryDiscrepancyHandlingImportController@getInformationExcShortage')->name('inventory.discrepancy.getInformationExcShortage');

            Route::get('/{id}/getInformationDiscrepancy', 'Inventory\InventoryDiscrepancyHandlingImportController@getInformationDiscrepancy')->name('inventory.discrepancy.getInformationDiscrepancy');

            Route::get('/summaryReturnProduct', 'Inventory\InventoryDiscrepancyHandlingImportController@summaryReturnProduct')->name('inventory.discrepancy.summaryReturnProduct');
            Route::get('/summaryReturnProductSearchData', 'Inventory\InventoryDiscrepancyHandlingImportController@summaryReturnProductSearchData')->name('inventory.discrepancy.summaryReturnProductSearchData');
            Route::get('/getDataForContract', 'Inventory\InventoryDiscrepancyHandlingImportController@getDataForContract')->name('inventory.discrepancy.getDataForContract');
        });
    });


    // phân công phụ trách thương hiệu - hãng sx
    Route::group(['prefix' => 'assign_department_brands'], function() {
        Route::get('/', 'Order\AssignDepartmentBrandController@index')->name('assign-department-brand.index');
        Route::get('/searchData', 'Order\AssignDepartmentBrandController@searchData')->name('assign-department-brand.searchData');
        Route::get('/create', 'Order\AssignDepartmentBrandController@create')->name('assign-department-brand.create');
        Route::post('', 'Order\AssignDepartmentBrandController@store')->name('assign-department-brand.store');
        Route::get('/{id}/show', 'Order\AssignDepartmentBrandController@show')->name('assign-department-brand.show');
        Route::get('/{id}/edit', 'Order\AssignDepartmentBrandController@edit')->name('assign-department-brand.edit');
        Route::get('/{id}/delete', 'Order\AssignDepartmentBrandController@delete')->name('assign-department-brand.delete');
        Route::get('/{id}/approve', 'Order\AssignDepartmentBrandController@approve')->name('assign-department-brand.approve');
        Route::post('/{id}', 'Order\AssignDepartmentBrandController@update')->name('assign-department-brand.update');
        Route::post('/{id}/submitApprove', 'Order\AssignDepartmentBrandController@submitApprove')->name('assign-department-brand.submitApprove');

        Route::get('/reset', 'Order\AssignDepartmentBrandController@reset')->name('assign-department-brand.reset');

    });

    // Phân công phụ trách hãng
    Route::group(['prefix' => 'assign'], function() {
        Route::group(['prefix' => 'employee'], function() {
            Route::get('/', 'Assign\AssignEmployeeController@index')->name('assign.employee.index');
            Route::get('/create', 'Assign\AssignEmployeeController@create')->name('assign.employee.create')->middleware('checkPermission:Tạo phiếu phân công nhân viên phụ trách hãng');
            Route::post('/store', 'Assign\AssignEmployeeController@store')->name('assign.employee.store');
            Route::get('/{id}/show', 'Assign\AssignEmployeeController@show')->name('assign.employee.show');
            Route::get('/searchData', 'Assign\AssignEmployeeController@searchData')->name('assign.employee.searchData');
            Route::get('/{id}/edit', 'Assign\AssignEmployeeController@edit')->name('assign.employee.edit')->middleware('checkPermission:Tạo phiếu phân công nhân viên phụ trách hãng');
            Route::post('/{id}/update', 'Assign\AssignEmployeeController@update')->name('assign.employee.update');
            Route::get('/{id}/delete', 'Assign\AssignEmployeeController@delete')->name('assign.employee.delete');
            Route::post('/{id}/approve', 'Assign\AssignEmployeeController@approve')->name('assign.employee.approve');
            Route::get('/getDataDepartment', 'Assign\AssignEmployeeController@getDataDepartment')->name('assign.employee.getDataDepartment');
        });

        Route::group(['prefix' => 'report'], function() {
            Route::get('/assign_department_brands', 'Order\AssignDepartmentBrandController@reportAssignDepartmentBrands')->name('assign-department-brand.reportAssignDepartmentBrands');
            Route::get('/assign_department_brands_search_data', 'Order\AssignDepartmentBrandController@reportAssignDepartmentBrandsSearchData')->name('assign-department-brand.reportAssignDepartmentBrandsSearchData');
            Route::get('/assign_department_brands/print', 'Order\AssignDepartmentBrandController@reportAssignDepartmentBrandsPrint')->name('assign-department-brand.reportAssignDepartmentBrandsPrint');
            Route::get('/assign_department_brands/export', 'Order\AssignDepartmentBrandController@reportAssignDepartmentBrandsExport')->name('assign-department-brand.reportAssignDepartmentBrandsExport');
            Route::get('/getHistoryAssignDepartmentBrand', 'Order\AssignDepartmentBrandController@getHistoryAssignDepartmentBrand')->name('assign-department-brand.getHistoryAssignDepartmentBrand');


            // Báo cáo phân công phụ trách thương hiệu - hãng sản xuất
            Route::get('/assign_employee_brands', 'Assign\AssignReportEmployeeController@reportAssignEmployeeBrands')->name('assign_employee_brand.reportAssignEmployeeBrands');
            Route::get('/assign_employee_brands_search_data', 'Assign\AssignReportEmployeeController@reportAssignEmployeeBrandsSearchData')->name('assign_employee_brand.reportAssignEmployeeBrandsSearchData');
            Route::get('/assign_employee_brands/print', 'Assign\AssignReportEmployeeController@reportAssignEmployeeBrandsPrint')->name('assign_employee_brand.reportAssignEmployeeBrandsPrint');
            Route::get('/assign_employee_brands/export', 'Assign\AssignReportEmployeeController@reportAssignEmployeeBrandsExport')->name('assign_employee_brand.reportAssignEmployeeBrandsExport');
        });

    });

    // Quản lý tỷ lệ hưởng công khoán
    Route::group(['prefix' => 'benefit_rates'], function() {
        Route::get('/', 'Common\BenefitRateController@index')->name('benefit_rates.index');
        Route::get('/create', 'Common\BenefitRateController@create')->name('benefit_rates.create');
        Route::post('/store', 'Common\BenefitRateController@store')->name('benefit_rates.store');
        Route::get('/searchData', 'Common\BenefitRateController@searchData')->name('benefit_rates.searchData');
        Route::post('/edit', 'Common\BenefitRateController@edit')->name('benefit_rates.edit');
        Route::post('/{id}/update', 'Common\BenefitRateController@update')->name('benefit_rates.update');
        Route::get('/{id}/delete', 'Common\BenefitRateController@delete')->name('benefit_rates.delete');
    });

    // Config chặn quá hạn hàng giữ, hàng mượn, hàng nhập thẳng
    Route::group(['prefix' => 'due_configs', 'middleware' => 'checkPermission:Cấu hình hệ thống'], function() {
        Route::get('/edit', 'Common\DueConfigsController@edit')->name('due_configs.edit');
		Route::post('/', 'Common\DueConfigsController@update')->name('due_configs.update');
    });

    Route::group(['prefix' => 'insurance'], function() {
        // HĐ Nguyên tắc
        Route::group(['prefix' => 'principle-contracts'], function () {
            Route::get('/', 'Insurance\InsurancePrincipleContractController@index')->name('insurance.principleContract.index');
            Route::get('/data', 'Insurance\InsurancePrincipleContractController@list')->name('insurance.principleContract.list');
            Route::get('/searchData', 'Insurance\InsurancePrincipleContractController@searchData')->name('insurance.principleContract.searchData');
            Route::get('/create', 'Insurance\InsurancePrincipleContractController@create')->name('insurance.principleContract.create');
            Route::post('/', 'Insurance\InsurancePrincipleContractController@store')->name('insurance.principleContract.store');
            Route::get('/{id}/show', 'Insurance\InsurancePrincipleContractController@show')->name('insurance.principleContract.show');
            Route::get('/{id}/edit', 'Insurance\InsurancePrincipleContractController@edit')->name('insurance.principleContract.edit');
            Route::post('/{id}', 'Insurance\InsurancePrincipleContractController@update')->name('insurance.principleContract.update');
            Route::get('/{id}/delete', 'Insurance\InsurancePrincipleContractController@delete')->name('insurance.principleContract.delete');
            Route::post('/{id}/deleteFile', 'Insurance\InsurancePrincipleContractController@deleteFile')->name('insurance.principleContract.deleteFile');
        });
        // Yêu cầu bảo hiểm
        Route::group(['prefix' => 'principle-request'], function () {
            Route::get('/', 'Insurance\InsurancePrincipleRequestController@index')->name('insurance.principleRequest.index');
            Route::get('/data', 'Insurance\InsurancePrincipleRequestController@list')->name('insurance.principleRequest.list');
            Route::get('/searchData', 'Insurance\InsurancePrincipleRequestController@searchData')->name('insurance.principleRequest.searchData');
            Route::get('/create', 'Insurance\InsurancePrincipleRequestController@create')->name('insurance.principleRequest.create');
            Route::post('/', 'Insurance\InsurancePrincipleRequestController@store')->name('insurance.principleRequest.store');
            Route::get('/{id}/show', 'Insurance\InsurancePrincipleRequestController@show')->name('insurance.principleRequest.show');
            Route::get('/{id}/edit', 'Insurance\InsurancePrincipleRequestController@edit')->name('insurance.principleRequest.edit');
            Route::post('/{id}', 'Insurance\InsurancePrincipleRequestController@update')->name('insurance.principleRequest.update');
            Route::get('/{id}/delete', 'Insurance\InsurancePrincipleRequestController@delete')->name('insurance.principleRequest.delete');
            Route::post('/{id}/deleteFile', 'Insurance\InsurancePrincipleRequestController@deleteFile')->name('insurance.principleRequest.deleteFile');
            Route::get('{id}/print', 'Insurance\InsurancePrincipleRequestController@print')->name('insurance.principleRequest.print');
            Route::get('/printList', 'Insurance\InsurancePrincipleRequestController@printList')->name('insurance.principleRequest.printList');
            Route::get('/exportList', 'Insurance\InsurancePrincipleRequestController@exportList')->name('insurance.principleRequest.exportList');
        });
        // Đơn bảo hiểm
        Route::group(['prefix' => 'form-insurance'], function () {
            Route::get('/', 'Insurance\InsurancePrincipleFormController@index')->name('insurance.principleForm.index');
            Route::get('/data', 'Insurance\InsurancePrincipleFormController@list')->name('insurance.principleForm.list');
            Route::get('/searchData', 'Insurance\InsurancePrincipleFormController@searchData')->name('insurance.principleForm.searchData');
            Route::get('/getFormSearchData', 'Insurance\InsurancePrincipleFormController@getFormSearchData')->name('insurance.principleForm.getFormSearchData');
            Route::get('/create', 'Insurance\InsurancePrincipleFormController@create')->name('insurance.principleForm.create');
            Route::post('/', 'Insurance\InsurancePrincipleFormController@store')->name('insurance.principleForm.store');
            Route::get('/{id}/show', 'Insurance\InsurancePrincipleFormController@show')->name('insurance.principleForm.show');
            Route::get('/{id}/edit', 'Insurance\InsurancePrincipleFormController@edit')->name('insurance.principleForm.edit');
            Route::post('/{id}', 'Insurance\InsurancePrincipleFormController@update')->name('insurance.principleForm.update');
            Route::get('/{id}/delete', 'Insurance\InsurancePrincipleFormController@delete')->name('insurance.principleForm.delete');
            Route::post('/{id}/deleteFile', 'Insurance\InsurancePrincipleFormController@deleteFile')->name('insurance.principleForm.deleteFile');
            Route::get('/{id}/getDataForPrincipleRequest', 'Insurance\InsurancePrincipleFormController@getDataForPrincipleRequest')->name('insurance.principleForm.getDataForPrincipleRequest');
            Route::get('/{id}/getDataForPrincipleForm', 'Insurance\InsurancePrincipleFormController@getDataForPrincipleForm')->name('insurance.principleForm.getDataForPrincipleForm');
            Route::get('{id}/print', 'Insurance\InsurancePrincipleFormController@print')->name('insurance.principleForm.print');
            Route::get('/printList', 'Insurance\InsurancePrincipleFormController@printList')->name('insurance.principleForm.printList');
            Route::get('/exportList', 'Insurance\InsurancePrincipleFormController@exportList')->name('insurance.principleForm.exportList');
            Route::get('{id}/getDataForBillPaymentRequest', 'Insurance\InsurancePrincipleFormController@getDataForBillPaymentRequest')->name('insurance.principleForm.getDataForBillPaymentRequest');
        });
        // Phiếu báo sau
        Route::group(['prefix' => 'form-after-insurance'], function () {
            Route::get('/', 'Insurance\InsurancePrincipleFormAfterController@index')->name('insurance.principleFormAfter.index');
            Route::get('/data', 'Insurance\InsurancePrincipleFormAfterController@list')->name('insurance.principleFormAfter.list');
            Route::get('/searchData', 'Insurance\InsurancePrincipleFormAfterController@searchData')->name('insurance.principleFormAfter.searchData');
            Route::get('/create', 'Insurance\InsurancePrincipleFormAfterController@create')->name('insurance.principleFormAfter.create');
            Route::post('/', 'Insurance\InsurancePrincipleFormAfterController@store')->name('insurance.principleFormAfter.store');
            Route::get('/{id}/show', 'Insurance\InsurancePrincipleFormAfterController@show')->name('insurance.principleFormAfter.show');
            Route::get('/{id}/edit', 'Insurance\InsurancePrincipleFormAfterController@edit')->name('insurance.principleFormAfter.edit');
            Route::post('/{id}', 'Insurance\InsurancePrincipleFormAfterController@update')->name('insurance.principleFormAfter.update');
            Route::get('/{id}/delete', 'Insurance\InsurancePrincipleFormAfterController@delete')->name('insurance.principleFormAfter.delete');
            Route::post('/{id}/deleteFile', 'Insurance\InsurancePrincipleFormAfterController@deleteFile')->name('insurance.principleFormAfter.deleteFile');
            Route::get('/{id}/getDataForPrincipleRequest', 'Insurance\InsurancePrincipleFormAfterController@getDataForPrincipleRequest')->name('insurance.principleFormAfter.getDataForPrincipleRequest');
            Route::get('{id}/print', 'Insurance\InsurancePrincipleFormAfterController@print')->name('insurance.principleFormAfter.print');
            Route::get('/printList', 'Insurance\InsurancePrincipleFormAfterController@printList')->name('insurance.principleFormAfter.printList');
            Route::get('/exportList', 'Insurance\InsurancePrincipleFormAfterController@exportList')->name('insurance.principleFormAfter.exportList');
        });
        // Phục lục bổ sung
        Route::group(['prefix' => 'additional-insurance'], function () {
            Route::get('/', 'Insurance\InsurancePrincipleAdditionalController@index')->name('insurance.principleAdditional.index');
            Route::get('/data', 'Insurance\InsurancePrincipleAdditionalController@list')->name('insurance.principleAdditional.list');
            Route::get('/searchData', 'Insurance\InsurancePrincipleAdditionalController@searchData')->name('insurance.principleAdditional.searchData');
            Route::get('/create', 'Insurance\InsurancePrincipleAdditionalController@create')->name('insurance.principleAdditional.create');
            Route::post('/', 'Insurance\InsurancePrincipleAdditionalController@store')->name('insurance.principleAdditional.store');
            Route::get('/{id}/show', 'Insurance\InsurancePrincipleAdditionalController@show')->name('insurance.principleAdditional.show');
            Route::get('/{id}/edit', 'Insurance\InsurancePrincipleAdditionalController@edit')->name('insurance.principleAdditional.edit');
            Route::post('/{id}', 'Insurance\InsurancePrincipleAdditionalController@update')->name('insurance.principleAdditional.update');
            Route::get('/{id}/delete', 'Insurance\InsurancePrincipleAdditionalController@delete')->name('insurance.principleAdditional.delete');
            Route::post('/{id}/deleteFile', 'Insurance\InsurancePrincipleAdditionalController@deleteFile')->name('insurance.principleAdditional.deleteFile');
            Route::get('/{id}/getDataForPrincipleAdditional', 'Insurance\InsurancePrincipleAdditionalController@getDataForPrincipleAdditional')->name('insurance.principleAdditional.getDataForPrincipleAdditional');
            Route::get('{id}/print', 'Insurance\InsurancePrincipleAdditionalController@print')->name('insurance.principleAdditional.print');
            Route::get('/printList', 'Insurance\InsurancePrincipleAdditionalController@printList')->name('insurance.principleAdditional.printList');
            Route::get('/exportList', 'Insurance\InsurancePrincipleAdditionalController@exportList')->name('insurance.principleAdditional.exportList');
        });
        // Yêu cầu hạch toán
        Route::group(['prefix' => 'accounting-requests-insurance'], function () {
            Route::get('/', 'Insurance\InsurancePrincipleAccountingRequestController@index')->name('insurance.principleAccountingRequest.index');
            Route::get('/data', 'Insurance\InsurancePrincipleAccountingRequestController@list')->name('insurance.principleAccountingRequest.list');
            Route::get('/searchData', 'Insurance\InsurancePrincipleAccountingRequestController@searchData')->name('insurance.principleAccountingRequest.searchData');
            Route::get('/searchDataAccouting', 'Insurance\InsurancePrincipleAccountingRequestController@searchDataAccouting')->name('insurance.principleAccountingRequest.searchDataAccouting');
            Route::get('/create', 'Insurance\InsurancePrincipleAccountingRequestController@create')->name('insurance.principleAccountingRequest.create');
            Route::post('/', 'Insurance\InsurancePrincipleAccountingRequestController@store')->name('insurance.principleAccountingRequest.store');
            Route::get('/{id}/show', 'Insurance\InsurancePrincipleAccountingRequestController@show')->name('insurance.principleAccountingRequest.show');
            Route::get('/{id}/edit', 'Insurance\InsurancePrincipleAccountingRequestController@edit')->name('insurance.principleAccountingRequest.edit');
            Route::post('/{id}', 'Insurance\InsurancePrincipleAccountingRequestController@update')->name('insurance.principleAccountingRequest.update');
            Route::get('/{id}/delete', 'Insurance\InsurancePrincipleAccountingRequestController@delete')->name('insurance.principleAccountingRequest.delete');
            Route::post('/{id}/deleteFile', 'Insurance\InsurancePrincipleAccountingRequestController@deleteFile')->name('insurance.principleAccountingRequest.deleteFile');
            Route::get('/{id}/getDataForPrincipleAccountingRequest', 'Insurance\InsurancePrincipleAccountingRequestController@getDataForPrincipleAccountingRequest')->name('insurance.principleAccountingRequest.getDataForPrincipleAccountingRequest');
            Route::post('/{id}/reject', 'Insurance\InsurancePrincipleAccountingRequestController@reject')->name('insurance.principleAccountingRequest.reject');
            Route::get('/{id}/getDataForPrincipleAccounting', 'Insurance\InsurancePrincipleAccountingRequestController@getDataForPrincipleAccounting')->name('insurance.principleAccountingRequest.getDataForPrincipleAccounting');
        });
        // Hạch toán
        Route::group(['prefix' => 'accounting-insurance'], function () {
            Route::get('/', 'Insurance\InsurancePrincipleAccountingController@index')->name('insurance.principleAccounting.index');
            Route::get('/data', 'Insurance\InsurancePrincipleAccountingController@list')->name('insurance.principleAccounting.list');
            Route::get('/searchData', 'Insurance\InsurancePrincipleAccountingController@searchData')->name('insurance.principleAccounting.searchData');
            Route::get('/create', 'Insurance\InsurancePrincipleAccountingController@create')->name('insurance.principleAccounting.create');
            Route::post('/', 'Insurance\InsurancePrincipleAccountingController@store')->name('insurance.principleAccounting.store');
            Route::get('/{id}/show', 'Insurance\InsurancePrincipleAccountingController@show')->name('insurance.principleAccounting.show');
            Route::get('/{id}/edit', 'Insurance\InsurancePrincipleAccountingController@edit')->name('insurance.principleAccounting.edit');
            Route::post('/{id}', 'Insurance\InsurancePrincipleAccountingController@update')->name('insurance.principleAccounting.update');
            Route::get('/{id}/delete', 'Insurance\InsurancePrincipleAccountingController@delete')->name('insurance.principleAccounting.delete');
            Route::post('/{id}/deleteFile', 'Insurance\InsurancePrincipleAccountingController@deleteFile')->name('insurance.principleAccounting.deleteFile');
            Route::get('/{id}/getDataForPrincipleAccounting', 'Insurance\InsurancePrincipleAccountingController@getDataForPrincipleAccounting')->name('insurance.principleAccounting.getDataForPrincipleAccounting');
            Route::post('/{id}/reject', 'Insurance\InsurancePrincipleAccountingController@reject')->name('insurance.principleAccounting.reject');
        });
    });

    // Cảnh báo đặt tồn kho
    Route::group(['prefix' => 'warehouse-warning'], function () {
        Route::get('/', 'Common\WarehouseWarningController@index')->name('warehouse_warning.index');
        Route::get('/create', 'Common\WarehouseWarningController@create')->name('warehouse_warning.create');
        Route::post('/store', 'Common\WarehouseWarningController@store')->name('warehouse_warning.store');
        Route::get('/searchData', 'Common\WarehouseWarningController@searchData')->name('warehouse_warning.searchData');
        Route::post('/edit', 'Common\WarehouseWarningController@edit')->name('warehouse_warning.edit');
        Route::post('/{id}/update', 'Common\WarehouseWarningController@update')->name('warehouse_warning.update');
        Route::get('/{id}/delete', 'Common\WarehouseWarningController@delete')->name('warehouse_warning.delete');
        Route::get('/printList', 'Common\WarehouseWarningController@printList')->name('warehouse_warning.printList');
        Route::get('/exportList', 'Common\WarehouseWarningController@exportList')->name('warehouse_warning.exportList');

        Route::group(['prefix' => 'report'], function () {
            Route::get('/', 'Common\WarehouseWarningReportController@index')->name('warehouse_warning_report.index');
            Route::post('/stockCompaniesSearchData', 'Common\WarehouseWarningReportController@searchData')->name('warehouse_warning_report.searchData');
            Route::post('/getWarningWarehouse', 'Common\WarehouseWarningReportController@getWarningWarehouse')->name('warehouse_warning_report.getWarningWarehouse');
        });
    });

    //  báo cáo luân chuyển hàng hoá
    Route::group(['prefix' => 'stock-transfer'], function () {
        Route::group(['prefix' => 'report'], function () {
            Route::get('/', 'Order\StockTransferReportController@index')->name('stock_transfer_report.index');
            Route::get('/searchData', 'Order\StockTransferReportController@searchData')->name('stock_transfer_report.searchData');
            Route::post('/getStockTranfer', 'Order\StockTransferReportController@getStockTranfer')->name('stock_transfer_report.getStockTranfer');
            Route::post('/getEmpStockTranfer', 'Order\StockTransferReportController@getEmpStockTranfer')->name('stock_transfer_report.getEmpStockTranfer');
            Route::post('/getEmpTotalStock', 'Order\StockTransferReportController@getEmpTotalStock')->name('stock_transfer_report.getEmpTotalStock');
            Route::post('/getTotalStock', 'Order\StockTransferReportController@getTotalStock')->name('stock_transfer_report.getTotalStock');
            Route::get('/printList', 'Order\StockTransferReportController@printList')->name('stock_transfer_report.printList');
            Route::get('/exportList', 'Order\StockTransferReportController@exportList')->name('stock_transfer_report.exportList');
            Route::get('/print', 'Order\StockTransferReportController@print')->name('stock_transfer_report.print');
            Route::get('/export', 'Order\StockTransferReportController@export')->name('stock_transfer_report.export');
            Route::get('/printEmp', 'Order\StockTransferReportController@printEmp')->name('stock_transfer_report.printEmp');
            Route::get('/exportEmp', 'Order\StockTransferReportController@exportEmp')->name('stock_transfer_report.exportEmp');

            Route::get('/printEmpTotalStock', 'Order\StockTransferReportController@printEmpTotalStock')->name('stock_transfer_report.printEmpTotalStock');
            Route::get('/exportEmpTotalStock', 'Order\StockTransferReportController@exportEmpTotalStock')->name('stock_transfer_report.exportEmpTotalStock');

            Route::get('/printTotalStock', 'Order\StockTransferReportController@printTotalStock')->name('stock_transfer_report.printTotalStock');
            Route::get('/exportTotalStock', 'Order\StockTransferReportController@exportTotalStock')->name('stock_transfer_report.exportTotalStock');
        });
    });
});
