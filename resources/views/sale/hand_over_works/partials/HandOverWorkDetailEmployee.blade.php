<script>
class HandOverWorkDetailEmployee extends BaseChildClass {
    before(form) {
        this.no_set = [];
    }

    after(form) {
    }

    chooseEmployee = (type, dIndex, eIndex) => {
        let self = this;
        new BaseSearchModal({
            title: "Nhân viên",
            ajax: {
                url: "{!! route('employee.searchDataEmployee') !!}",
                data: function (d, context) {
                    DatatableSearchModal.mergeSearch(d, context);
                }
            },
            language: i18nDataTable,
            columns: [
                {data: 'DT_RowIndex', orderable: false, title: "STT"},
                {data: 'code', title: "Mã nhân viên"},
                {data: 'fullname', title: "Tên nhân viên"},
            ],
            search_columns: [
                {data: 'code', search_type: "text", placeholder: "Mã nhân viên"},
                {data: 'fullname', search_type: "text", placeholder: "Tên nhân viên"},
            ]
        },
        function(obj) {
            self.receiver_id = obj.id;
            self.employee_code = obj.code;
            self.employee_name = obj.fullname;
            self.department_receiver_id = obj.info.department_id;
            self.department_receiver_name = obj.department_name;
            self.autoFill(type, dIndex, eIndex);
            self.parent.parent.scope.$applyAsync();
            toastr.success('Thêm thành công!');
        }).open();
    };

    autoFill (type, dIndex, eIndex) {
        let self = this;
        if (dIndex == 0 && eIndex == 0) {
            self.parent.parent.details.filter(val => val.type == type).forEach(detail => {
                detail.employees.forEach(function (employee) {
                    employee.receiver_id = self.receiver_id;
                    employee.employee_code = self.employee_code;
                    employee.employee_name = self.employee_name;
                    employee.department_receiver_id = self.department_receiver_id;
                    employee.department_receiver_name = self.department_receiver_name;
                })
            });
            // setTimeout(() => {
            //     $('.receiver_id').val(self.receiver_id).trigger('change');
            // }, 1);
        }
    }

    set department_percent (value) {
        value = Number(value);
        if (value > 100) value = 100;
        this._department_percent = Number(value);
    }

    get department_percent () {
        return this._department_percent || '';
    }

    set employee_percent (value) {
        value = Number(value);
        if (value > 100) value = 100;
        this._employee_percent = Number(value);
    }

    get employee_percent () {
        return this._employee_percent || '';
    }

    get submit_data() {
        return {
            receiver_id: this.receiver_id,
            department_receiver_id: this.department_receiver_id,
            department_percent: this.department_percent,
            employee_percent: this.employee_percent
        }
    }



}
</script>
