@if (Auth::check())
<script>
    class DatatableSearchModal {
    constructor(id, options = {}) {
        this.id = id;
        this.options = options || {};
        this.save_search = this.options.save_search != null ? this.options.save_search : true;
        this.datatable = this.initDatatable();
        this.is_big_boss = @json(Auth::user()->can('Xem tất cả phiếu')) || options.skip_role || options.is_big_boss;
        this.is_boss = @json(Auth::user()->can('Xem tất cả phiếu của công ty')) || options.skip_role || options.is_boss;
        this.is_manager = @json(Auth::user()->can('Xem tất cả phiếu của phòng ban')) || options.skip_role || options.is_manager;
        this.companies = @json(\App\Model\Common\Company::getForSelect());
        this.departments = @json(\App\Model\Common\Department::getForSelect());
        this.parts = @json(\App\Model\Common\Part::getPartsOfCurrentUser());
        this.members = EMPLOYEES;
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
        localStorage.setItem(id + "-" + window.location.href, JSON.stringify(object))
    }

    restoreSearch(object) {
        let id = this.id;
        Object.keys(object).forEach((key) => {
            if (object[key]) {
                $(`#${id}_wrapper .search-column [data-column=${key}]`).val(object[key]);
                setTimeout(() => {
                    $(`#${id}_wrapper .search-column select[data-column=${key}]`).trigger('change');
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
            let html = `<div class="row search-column mb-2">`;
            if (self.is_boss || self.is_big_boss || self.is_manager) {
                if (options.search_by_info) {
                    let select_class = options.in_modal ? 'select2-dynamic-modal' : 'select2-dynamic';
                    let department_select = document.createElement('select');
                    let departments = self.departments;
                    if (!self.is_big_boss) departments = departments.filter(val => val.company_id == DEFAULT_USER.company_id);
                    department_select.className = "form-control "+select_class;
                    department_select.dataset.column = "department";
                    self.setOptions(department_select, departments, "Phòng ban");
                    if (self.is_big_boss) {
                        let company_select = document.createElement('select');
                        company_select.className = "form-control "+select_class;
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
                        parts_select.className = "form-control "+select_class;
                        parts_select.dataset.column = "part";
                        self.setOptions(parts_select, self.parts, "Bộ phận");
                        html += `<div class="col-md-3 mb-1">${parts_select.outerHTML}</div>`;
                    }
                    if((self.is_manager || self.is_big_boss || self.is_boss) && options.search_members_of_department) {
                        let members_select = document.createElement('select');
                        members_select.className = "form-control "+select_class;
                        members_select.dataset.column = "member";
                        self.setOptions(members_select, self.members, "Thành viên");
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

            let has_column_search = false;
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
                            if (typeof el == 'string') html += '<option value="' + el + '">' + el + '</option>';
                            else html += '<option value="' + el.id + '">' + el.name + '</option>';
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

            if (options.search_by_time || has_column_search || options.create_link || options.print_link || options.export_link || options.create_modal || options.export_pdf_link || (options.option_link && options.option_title)) {
                html += `<div class="col-md-4 mb-1">`;
                if (options.search_by_time || has_column_search) {
                    html += `<button class="btn btn-primary search-button mr-1"><i class="fa fa-search"></i></button>
                    <button class="btn btn-success refresh-button mr-1"><i class="fa fa-refresh"></i></button>`;
                }
                if (options.create_link) {
                    html += `<a class="btn btn-info btn-add mr-1" href="${options.create_link}"><i class="fa fa-plus"></i> ${options.create_title !== undefined ? options.create_title : 'Tạo mới'}</a>`;
                }
                if (options.print_link) {
                    html += `<a class="btn btn-primary print-button mr-1" href="${options.print_link}"> <i class ="fa fa-print"></i> In</a>`;
                }
                if (options.export_link) {
                    html += `<a class="btn btn-primary export-button mr-1" href="${options.export_link}"><i class="fa fa-file-excel-o"></i> Xuất excel</a>`;
                }
                if (options.export_pdf_link) {
                    html += `<a class="btn btn-primary export-button mr-1" href="${options.export_pdf_link}"><i class="fa fa-file-pdf-o"></i> Xuất PDF</a>`;
                }
                if (options.option_link) {
                    html += `<a class="btn btn-primary option-btn mr-1" href="${options.option_link}"><span></span> ${options.option_title}</a>`;
                }
                if (options.create_modal) {
                    html += `<a class="btn btn-info" href="javascript:void(0)" data-toggle="modal" data-target="#${options.create_modal}">
                        <i class="fa fa-plus"></i> Tạo mới
                    </a>`;
                }
                html += `</div>`;
            }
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
