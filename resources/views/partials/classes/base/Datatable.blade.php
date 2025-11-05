@if (Auth::check())
<script>
    class DATATABLE {
    constructor(id, options = {}) {
        this.id = id;
        this.options = options || {};
        this.save_search = this.options.save_search != null ? this.options.save_search : true;
        this.datatable = this.initDatatable();

        this.is_big_boss = @json(Auth::user()->can('Xem tất cả phiếu')) || options.skip_role || options.is_big_boss || options.is_all_company;
        this.is_boss = @json(Auth::user()->can('Xem tất cả phiếu của công ty')) || options.skip_role || options.is_boss || options.is_company;
        this.is_manager = @json(Auth::user()->can('Xem tất cả phiếu của phòng ban')) || options.skip_role || options.is_manager || options.is_department;
        this.companies = @json(\App\Model\Common\Company::getForSelect());
        this.departments = @json(\App\Model\Common\Department::getForSelectAll());
        this.parts = @json(\App\Model\Common\Part::getPartsOfCurrentUser());
        this.members = EMPLOYEES;
        this.warehouses = @json(\App\Model\Warehouse\Warehouse::select(['id', 'name'])->get());
        this.houses = @json(\App\Model\Warehouse\House::select(['id', 'name', 'warehouse_id'])->get());
        this.rows = @json(\App\Model\Warehouse\Row::select(['id', 'name', 'house_id'])->get());
        this.spaces = @json(\App\Model\Warehouse\Space::select(['id', 'name', 'row_id'])->get());
        this.positions = @json(\App\Model\Warehouse\Position::select(['id', 'name', 'space_id'])->get());

        this.nationalities = @json(\App\Model\Common\Nation::getForSelect());
        this.provinces = @json(\App\Model\Common\Province::getForAllSelect());
        this.districts = @json(\App\Model\Common\District::getForSelect());
        this.wards = @json(\App\Model\Common\Ward::getForSelect());
        this.timeOut = null;
    }
    static mergeSearch(object, context) {
        let id = context.nTable.id;
        $(`#${id}_wrapper .search-column [data-column]`).each(function() {
            if ($(this).data('column')) {
                let column = $(this).data('column');
                object[column] = $(this).val();
            }
        })
        object.startDate = $(`#${id}_wrapper .search-column .startDate`).val() ? moment($(`#${id}_wrapper .search-column .startDate`).val(), 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
        object.endDate = $(`#${id}_wrapper .search-column .endDate`).val() ? moment($(`#${id}_wrapper .search-column .endDate`).val(), 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
    }
    resetSearch() {
        let id = this.id;
        $(`#${id}_wrapper .search-column [data-column]`).each(function () {
            $(this).val('');
        })
        $(`#${id}_wrapper .search-column .startDate`).val('');
        $(`#${id}_wrapper .search-column .endDate`).val('');
        // triggerSelect2();
        $(`#${id}_wrapper .select2`).trigger('change');
        $(`#${id}_wrapper .select2-dynamic`).trigger('change');
        $(`#${id}_wrapper .select2-in-modal`).trigger('change');
        $(`#${id}_wrapper .select2-dynamic-modal`).trigger('change');
        $(`#${id}_wrapper .select2-ajax`).trigger('change');
        $(`#${id}_wrapper .select2-ajax-modal`).trigger('change');
    }
    saveSearch() {
        let object = {};
        let id = this.id;
        $(`#${id}_wrapper .search-column [data-column]`).each(function() {

            if ($(this).data('column')) {
                let column = $(this).data('column');
                object[column] = $(this).val();
            }
        })
        object.page = this.datatable.page();
        if (this.options.subject !== undefined) {
            let url = this.options.export_link + "&";
            Object.keys(object).forEach((key) => {
                if (object[key]) {
                    url += key + "=" + object[key] + "&";
                }
            });
            $(`#${this.options.subject}`).attr("href", url);
        }
        localStorage.setItem(id + "-" + window.location.href, JSON.stringify(object))
    }
    restoreSearch(object) {
        let id = this.id;
        Object.keys(object).forEach((key) => {
            if (object[key]) {
                $(`#${id}_wrapper .search-column [data-column=${key}]`).val(object[key]);
                setTimeout(() => {
                    $(`#${id}_wrapper .search-column select[data-column=${key}]`).val(object[key]).trigger('change');
                })
            }
        })
        setTimeout(() => {
            if (object.page) this.datatable.page(object.page).draw('page')
        });
    }
    getSavedSearch() {
        return JSON.parse(localStorage.getItem(this.id + '-' + window.location.href) || '{}');
    }
    datatableInitComplete(self, saved_search) {
        return function () {
            let options = self.options;
            let table = this.api();
            let table_id = this[0].id;
            let html = '';
            let has_column_search = false;

            // if (options.search_by_time || has_column_search || options.create_link || options.print_link || options.export_link || options.create_modal || options.export_pdf_link || (options.option_link && options.option_title)) {
                html += `<div class="row"><div class="col-md-4 mb-1">`;
                html += `<a class="btn btn-primary mr-1" data-toggle="collapse" href="#collapseSearch${self.id}" role="button" aria-expanded="false" aria-controls="collapseSearch${self.id}"><i class="fa fa-sliders"></i> Bộ lọc</a>`;
                if (options.create_link) {
                    html += `<a class="btn btn-info btn-add mr-1" href="${options.create_link}"><i class="fa fa-plus"></i> ${options.create_title !== undefined ? options.create_title : 'Tạo mới'}</a>`;
                }
                if (options.print_link) {
                    html += `<a class="btn btn-primary print-button mr-1" href="${options.print_link}"> <i class ="fa fa-print"></i> In</a>`;
                }
                if (options.print_link_with_params) {
                    html += `<a class="btn btn-primary print-button2 mr-1" href="javascript:void(0)"> <i class ="fa fa-print"></i> In</a>`;
                }
                if (options.export_link) {
                    html += `<a class="btn btn-primary export-button mr-1" id="${options.subject !== undefined ? options.subject : ''}" href="${options.export_link}"><i class="fa fa-file-excel-o"></i> Xuất excel</a>`;
                }
                if (options.export_link_with_params) {
                    html += `<a class="btn btn-primary export-button2 mr-1" href="javascript:void(0)"><i class="fa fa-file-excel-o"></i> Xuất excel</a>`;
                }
                if (options.export_pdf_link) {
                    html += `<a class="btn btn-primary export-button mr-1" href="${options.export_pdf_link}"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>`;
                }
                if (options.import_link_with_params) {
                    html += `<a href="#import-excel" data-toggle="modal" class="btn btn-info"><i class="fa fa-upload"></i> Import excel</a>`;
                }
                if (options.option_link) {
                    html += `<a class="btn btn-primary option-btn mr-1" href="${options.option_link}"><span></span> ${options.option_title}</a>`;
                }
                if (options.create_modal) {
                    html += `<a class="btn btn-info" href="javascript:void(0)" data-toggle="modal" data-target="#${options.create_modal}">
                        <i class="fa fa-plus"></i> Tạo mới
                    </a>`;
                }
                html += `</div></div>`;
            // }
            html += `<div class="row">`;
            html += `<div class="col-md-12">`;
            html += `<div class = "search-wrap collapse" id="collapseSearch${self.id}">`;
            html += `<div class="row search-column mb-2">`;

            if (self.is_boss || self.is_big_boss || self.is_manager) {
                if (options.search_by_info) {
                    let department_select = document.createElement('select');
                    let departments = self.departments;
                    if (!self.is_big_boss) departments = departments.filter(val => val.company_id == DEFAULT_USER.company_id);
                    department_select.className = "form-control select2-dynamic";
                    department_select.dataset.column = "department";
                    self.setOptions(department_select, departments, "Phòng ban");
                    if (self.is_big_boss) {
                        let company_select = document.createElement('select');
                        company_select.className = "form-control select2-dynamic";
                        company_select.dataset.column = "company";
                        self.setOptions(company_select, self.companies, "Công ty");
                        html += `<div class="col-md-3 mb-1">${company_select.outerHTML}</div>`;
                        if (!options.search_only_company)
                            html += `<div class="col-md-3 mb-1">${department_select.outerHTML}</div>`;
                    } else if(self.is_boss) {
                        html += `<div class="col-md-3 mb-1">${department_select.outerHTML}</div>`;
                    } else if(self.is_manager) {
                        self.setOptions(department_select, @json(\Auth::user()->departments), "Phòng ban");
                        html += `<div class="col-md-3 mb-1">${department_select.outerHTML}</div>`;
                        let parts_select = document.createElement('select');
                        parts_select.className = "form-control select2-dynamic";
                        parts_select.dataset.column = "part";
                        self.setOptions(parts_select, self.parts, "Bộ phận");
                        html += `<div class="col-md-3 mb-1">${parts_select.outerHTML}</div>`;
                    }
                    if((self.is_manager || self.is_big_boss || self.is_boss) && options.search_members_of_department) {
                        let members_select = document.createElement('select');
                        members_select.className = "form-control select2-dynamic";
                        members_select.dataset.column = "member";
                        self.setOptions(members_select, self.members, "Nhân viên");
                        html += `<div class="col-md-3 mb-1">${members_select.outerHTML}</div>`;
                    }
                }
            }

            if (options.search_by_time) {
                html += `<div class="col-md-3 mb-1">
                    <input type="text" class="form-control startDate date" placeholder="Từ ngày" id="startDate">
                </div>
                <div class="col-md-3 mb-1">
                    <input type="text" class="form-control endDate date" placeholder="Đến ngày" id="endDate">
                </div>`;
            }

            // select tìm kiếm kho, nhà, dãy, khoang, vị trí
            if (options.search_by_warehouse) {
                let warehouse_select = document.createElement('select');
                let warehouses = self.warehouses;
                warehouse_select.className = "form-control select2-dynamic";
                warehouse_select.dataset.column = "warehouse";
                self.setOptions(warehouse_select, warehouses, "Kho");
                html += `<div class="col-md-3 mb-1">${warehouse_select.outerHTML}</div>`;

                let house_select = document.createElement('select');
                house_select.className = "form-control select2-dynamic";
                house_select.dataset.column = "house";
                self.setOptions(house_select, self.houses, "Nhà kho");
                html += `<div class="col-md-3 mb-1">${house_select.outerHTML}</div>`;

                let row_select = document.createElement('select');
                row_select.className = "form-control select2-dynamic";
                row_select.dataset.column = "row";
                self.setOptions(row_select, self.rows, "Dãy");
                html += `<div class="col-md-3 mb-1">${row_select.outerHTML}</div>`;

                let space_select = document.createElement('select');
                space_select.className = "form-control select2-dynamic";
                space_select.dataset.column = "space";
                self.setOptions(space_select, self.spaces, "Khoang");
                html += `<div class="col-md-3 mb-1">${space_select.outerHTML}</div>`;

                let position_select = document.createElement('select');
                position_select.className = "form-control select2-dynamic";
                position_select.dataset.column = "position";
                self.setOptions(position_select, self.positions, "Vị trí");
                html += `<div class="col-md-3 mb-1">${position_select.outerHTML}</div>`;
            }

            // Select tìm kiếm quốc gia, tỉnh/thành phố
            if (options.search_by_nationality) {
                if (options.search_only_nationality) {
                    let nationality_select = document.createElement('select');
                    nationality_select.className = "form-control select2-dynamic";
                    nationality_select.dataset.column = "nationality";
                    self.setOptions(nationality_select, self.nationalities, "Quốc gia");
                    html += `<div class="col-md-3 mb-1">${nationality_select.outerHTML}</div>`;
                } else {
                    let nationality_select = document.createElement('select');
                    nationality_select.className = "form-control select2-dynamic";
                    nationality_select.dataset.column = "nationality";
                    self.setOptions(nationality_select, self.nationalities, "Quốc gia");
                    html += `<div class="col-md-3 mb-1">${nationality_select.outerHTML}</div>`;

                    if (options.search_only_province) {
                        let province_select = document.createElement('select');
                        province_select.className = "form-control select2-dynamic";
                        province_select.dataset.column = "province";
                        self.setOptions(province_select, self.provinces, "Tỉnh/Thành phố");
                        html += `<div class="col-md-3 mb-1">${province_select.outerHTML}</div>`;
                    } else {
                        let province_select = document.createElement('select');
                        province_select.className = "form-control select2-dynamic";
                        province_select.dataset.column = "province";
                        self.setOptions(province_select, self.provinces, "Tỉnh/Thành phố");
                        html += `<div class="col-md-3 mb-1">${province_select.outerHTML}</div>`;

                        if (options.search_only_district) {
                            let district_select = document.createElement('select');
                            district_select.className = "form-control select2-dynamic";
                            district_select.dataset.column = "district";
                            self.setOptions(district_select, self.districts, "Quận/Huyện");
                            html += `<div class="col-md-3 mb-1">${district_select.outerHTML}</div>`;
                        } else {
                            let district_select = document.createElement('select');
                            district_select.className = "form-control select2-dynamic";
                            district_select.dataset.column = "district";
                            self.setOptions(district_select, self.districts, "Quận/Huyện");
                            html += `<div class="col-md-3 mb-1">${district_select.outerHTML}</div>`;

                            let ward_select = document.createElement('select');
                            ward_select.className = "form-control select2-dynamic";
                            ward_select.dataset.column = "ward";
                            self.setOptions(ward_select, self.wards, "Phường/Xã");
                            html += `<div class="col-md-3 mb-1">${ward_select.outerHTML}</div>`;
                        }

                    }
                }
            }

            // cột tìm kiếm
            (options.search_columns || []).forEach(col => {
                if (col.search_type) {
                    has_column_search = true;
                    if (col.search_type == 'text') {
                        html += `<div class="col-md-3 mb-1">
                            <input type="text" class="form-control" data-column="${col.data}" placeholder="${col.placeholder}">
                        </div>`;
                    } else if (col.search_type == 'select') {
                        let select_class = options.in_modal ? 'select2-dynamic-modal' : 'select2-dynamic';
                        html += `<div class="col-md-3 mb-1">
                            <select class="form-control ${select_class}" data-column="${col.data}">
                                <option value="">${col.placeholder}</option>`;
                        (col.column_data || []).forEach(function (el) {
                            if (typeof el == 'string') {
                                html += '<option value="' + el + '">' + el + '</option>';
                            } else {
                                let selected = el.id === col.default_value ? ' selected' : '';
                                html += '<option value="' + el.id + '"' + selected + '>' + el.name + '</option>';
                            }
                        });
                        html += `</select></div>`;
                    } else if (col.search_type == 'select-multiple') {
                        const selectClass = options.in_modal ? 'select2-in-modal' : 'select2';
                        html += `<div class="col-md-3 mb-1">
                            <select class="form-control ${selectClass}" data-column="${col.data}" data-placeholder="${col.placeholder}" multiple>`;
                        col.column_data?.forEach((el) => {
                            const optionValue = typeof el === 'string' ? el : el.id;
                            const optionText = typeof el === 'string' ? el : el.name;
                            html += `<option value="${optionValue}">${optionText}</option>`;
                        });
                        html += `</select></div>`;
                    } else if (col.search_type == 'select-ajax') {
						let select_class = options.in_modal ? 'select2-ajax-modal' : 'select2-ajax';
                        html += `<div class="col-md-3 mb-1">
                            <select class="form-control ${select_class}" data-column="${col.data}" data-url="${col.url}" data-placeholder="${col.placeholder}">
                                <option value="">${col.placeholder}</option>
                        	</select>
						</div>`;
					} else if (col.search_type == 'date') {
                        html += `<div class="col-md-3 mb-1">
                                <input type="text" class="form-control date" data-column="${col.data}" placeholder="${col.placeholder}">
                            </div>`;
                    } else if (col.search_type == 'currency') {
                        html += `<div class="col-md-3 mb-1">
                                <input type="text" data-type="currency" class="form-control" data-column="${col.data}" placeholder="${col.placeholder}">
                            </div>`;
                    }
                }
            })
            html += "</div>";
            if (options.search_by_time || has_column_search) {
                    html += `<div class="row text-center"><div class="col-md-12"><button class="btn btn-primary search-button mr-1"><i class="fa fa-search"></i></button>
                    <button class="btn btn-success refresh-button mr-1"><i class="fa fa-refresh"></i></button></div></div>`;
            }

            html += "</div><div></div>";

            html += "</div>";
            $(`#${table_id}_wrapper`).prepend(html);
            setTimeout(() => {
                $(`#${table_id}_wrapper [data-column="company"]`).on('change', function() {
                    let department_select = document.querySelector(`#${table_id}_wrapper [data-column="department"]`);
                    if (department_select) {
                        let departments = self.departments;
                        if ($(this).val()) departments = departments.filter(val => val.company_id == $(this).val());
                        self.setOptions(department_select, departments, "Phòng ban");
                    }
                    let members_select = document.querySelector(`#${table_id}_wrapper [data-column="member"]`);
                    if (members_select) {
                        let members = self.members;
                        if ($(this).val()) members = members.filter(val => val.company_id == $(this).val());
                        self.setOptions(members_select, members, "Thành viên");
                    }
                });
                $(`#${table_id}_wrapper [data-column="department"]`).on('change', function() {
                    let members_select = document.querySelector(`#${table_id}_wrapper [data-column="member"]`);
                    if (members_select) {
                        let members = self.members;
                        if ($(this).val()) members = members.filter(val => val.department_id == $(this).val());
                        self.setOptions(members_select, members, "Thành viên");
                    }
                    let parts_select = document.querySelector(`#${table_id}_wrapper [data-column="part"]`);
                    if (parts_select) {
                        let parts = self.parts;
                        if ($(this).val()) parts = parts.filter(val => val.department_id == $(this).val());
                        self.setOptions(parts_select, parts, "Bộ phận");
                    }
                    $("#statistics-employee-input").val($(this).val());
                });

                $(`#${table_id}_wrapper [data-column="warehouse"]`).on('change', function() {
                    let house_select = document.querySelector(`#${table_id}_wrapper [data-column="house"]`);
                    if (house_select) {
                        let houses = self.houses;
                        if($(this).val()) {
                            if ($(this).val()) houses = houses.filter(val => val.warehouse_id == $(this).val());
                            self.setOptions(house_select, houses, "Nhà");
                        } else {
                            self.setOptions(house_select, [], "Nhà");
                        }
                    }
                });

                $(`#${table_id}_wrapper [data-column="house"]`).on('change', function() {
                    let row_select = document.querySelector(`#${table_id}_wrapper [data-column="row"]`);
                    if (row_select) {
                        let rows = self.rows;
                        if($(this).val()) {
                            if ($(this).val()) rows = rows.filter(val => val.house_id == $(this).val());
                            self.setOptions(row_select, rows, "Dãy");
                        }else {
                            self.setOptions(row_select, [], "Dãy");
                        }
                    }
                });

                $(`#${table_id}_wrapper [data-column="row"]`).on('change', function() {
                    let space_select = document.querySelector(`#${table_id}_wrapper [data-column="space"]`);
                    if (space_select) {
                        let spaces = self.spaces;
                        if($(this).val()) {
                            if ($(this).val()) spaces = spaces.filter(val => val.row_id == $(this).val());
                            self.setOptions(space_select, spaces, "Khoang");
                        }else {
                            self.setOptions(space_select, [], "Khoang");
                        }
                    }
                });

                $(`#${table_id}_wrapper [data-column="space"]`).on('change', function() {
                    let position_select = document.querySelector(`#${table_id}_wrapper [data-column="position"]`);
                    if (position_select) {
                        let positions = self.positions;
                        if($(this).val()) {
                            if ($(this).val()) positions = positions.filter(val => val.space_id == $(this).val());
                            self.setOptions(position_select, positions, "Vị trí");
                        }else {
                            self.setOptions(position_select, [], "Vị trí");
                        }
                    }
                });

                $(`#${table_id}_wrapper [data-column="nationality"]`).on('change', function() {
                    let province_select = document.querySelector(`#${table_id}_wrapper [data-column="province"]`);
                    if (province_select) {
                        let provinces = self.provinces;
                        if ($(this).val()) provinces = provinces.filter(val => val.nation_id == $(this).val());
                        self.setOptions(province_select, provinces, "Tỉnh/Thành phố");
                    }
                });

                $(`#${table_id}_wrapper [data-column="province"]`).on('change', function() {
                    let district_select = document.querySelector(`#${table_id}_wrapper [data-column="district"]`);
                    if (district_select) {
                        let districts = self.districts;
                        if ($(this).val()) districts = districts.filter(val => val.province_id == $(this).val());
                        self.setOptions(district_select, districts, "Quận/Huyện");
                    }
                });

                $(`#${table_id}_wrapper [data-column="district"]`).on('change', function() {
                    let ward_select = document.querySelector(`#${table_id}_wrapper [data-column="ward"]`);
                    if (ward_select) {
                        let wards = self.wards;
                        if ($(this).val()) wards = wards.filter(val => val.district_id == $(this).val());
                        self.setOptions(ward_select, wards, "Phường/Xã");
                    }
                });

                $(`#${table_id}_wrapper .search-column select[multiple]`).select2({
                    placeholder: $(this).data('placeholder'),
                });
            })
            $(`#${table_id}_wrapper .search-column`).on('keyup change clear', 'input, select', function () {
                if (this.timeOut) clearTimeout(this.timeOut);
                this.timeOut = setTimeout(() => table.draw(), 500)
                ;
            });

            if (self.save_search) self.restoreSearch(saved_search);
        }
    }
    initDatatable() {
        let self = this;
        let tableElement = $(`#${this.id}`);
        tableElement.addClass('table table-hover table-condensed table-bordered table-head-border');
        let saved_search = this.getSavedSearch();
        let datatable = tableElement.DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            order: [],
            sDom: 'Brtipl',
            language: i18nDataTable,
            columnDefs: [
                { type: 'currency', targets: 0 }
            ],
            initComplete: this.datatableInitComplete(self, saved_search),
            drawCallback: function() {
                if (self.save_search) self.saveSearch();
            },
            ...this.options
        });
        $(`#${this.id}_wrapper`).parent().on('click', '.search-button, #search-button', function() {
            datatable.draw();
        })
        $(`#${this.id}_wrapper`).parent().on('click', '.refresh-button, #refresh-button', function() {
            self.resetSearch();
            datatable.draw();
        })
        return datatable;
    }
    setOptions(select, options, holder) {
        $(select).html('');
        let html = `<option value="">${holder}</option>`;
        options.forEach(o => {
            html += `<option value="${o.id}">${o.name}</option>`;
        })
        $(select).html(html);
        $(select).val('');
        $(select).trigger('change');
    }
}
</script>
@endIf
