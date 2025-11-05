<script>
    class BusinessTargetCompany {
        constructor(form, options = {mode: 'edit'}) {
			this.no_set = ['created_at'];
            this.mode = options.mode;
            this.scope = options.scope;
            this.active_tab = 0;
            this.active_group = 0;
            this._group_id = [];
            if (form) {
                for (let key in form) {
                    if (!this.no_set.includes(key)) this[key] = form[key];
                }
            }
        }

        get department_group() {
            return this._department_group || [];
        }

        set department_group(value) {
            this._department_group = (value || []).map(val => new BusinessTargetDepartmentGroup(val, this))
        }

        get group_id() {
            return this._group_id || [];
        }

        set group_id(value) {
            this._group_id = [...new Set(value)];
        }

        addDepartmentGroup(groups) {
            let self = this;
            // if (!this._department_group) this._department_group = [];
            let d_groups = this._department_group;
            this._department_group = [];
            // Push lại data khi xoá bớt gía trị group
            if (d_groups && d_groups.length > 0) {
                for (var index in this._group_id) {
                    let issetDepartmentGroup =  d_groups.find(val=>val.department_group_id == this._group_id[index]);
                    if (issetDepartmentGroup) {
                        self._department_group.push(issetDepartmentGroup);
                        self.active_tab = self.department_group.length - 1;
                    }
                }
            }
            //this._department_group = [];
            for (var index in this._group_id) {
                let id = this._group_id[index];
                let departmentGroup =  this._department_group.find(val=>val.department_group_id == this._group_id[index]);
                if (!departmentGroup) {
                    sendRequest({
                        type: 'GET',
                        url: "{{ route('target_business_company.getBeforeYearData') }}",
                        data: {
                            year: this.year,
                            department_group_id: id,
                        },
                        success: function(response) {
                            if (response.success) {
                                let res = response.data;
                                let datas =  groups.find(val=>val.id == id);
                                datas.list_province = res;
                                datas.departmentProvince = [];
                                // Get department
                                self._department_group.push(new BusinessTargetDepartmentGroup(datas, self));
                                self.active_tab = self.department_group.length - 1;
                                self.scope.$applyAsync();
                            } else {
                                toastr.warning('Có lỗi xảy ra');
                            }
                        }
                    });
                }
            }
            return;
        }

        removeDepartmentGroup(index) {
            this._department_group.splice(index, 1);
            if (index > 0) this.active_tab -= 1;
            else this.active_tab = 0;
        }

        get submit_data() {
            return {
                id: this.id,
                year: this.year || '',
                group_id: this.group_id || [],
                department_group: this.department_group.map(val => val.submit_data),
            }
        }
    }
</script>
