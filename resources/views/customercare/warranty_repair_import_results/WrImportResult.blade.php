@include('customercare.warranty_repair_import_results.WrImportResultProduct')
@include('customercare.warranty_repair_import_results.WrImportResultItem')
@include('customercare.warranty_repair_import_results.WrImportResultService')
@include('customercare.warranty_repair_import_results.WrImportResultCost')
@include('customercare.warranty_repair_import_results.WrImportResultWork')
@include('customercare.warranty_repair_import_results.WrImportResultExecutor')
<script>
    class WrImportResult extends BaseClass {
        before(form) {
            this.no_set = [''];
        }

        after(form) {

        }

        set wr_assign_task_timesheet (value) {
            this._wr_assign_task_timesheet = value || [];
        }

        get wr_assign_task_timesheet () {
            return this._wr_assign_task_timesheet || [];
        }

        set wr_assign_task (value) {
            this._wr_assign_task = value;
            this.wr_assign_task_id = this._wr_assign_task.id;
            this.wr_assign_task_code = this._wr_assign_task.code;
            this.customer_code = this._wr_assign_task?.customer?.code;
            this.customer_name = this._wr_assign_task.customer_name;
            this.wr_service_contract_id = this._wr_assign_task.wr_service_contract_id;
            this.assembly_request_id = this._wr_assign_task.assembly_request_id;
            this.assign_other_request_id = this._wr_assign_task.assign_other_request_id;
            if (this.mode == 'create') {
                this.calculateProductWarranty();
                this.calculateProductRepairs();
                this.calculateProductAssembly();
                this.calculateWorkSupport();
                this.calculateItemWarrantys();
                this.calculateItemRepairs();
                this.calculateItemExtends();
                this.calculateServiceWarrantys();
                this.calculateServiceRepairs();
                this.calculateCosts();
                this.calculateExecutors();
                this.revenue_costs = this._wr_assign_task.revenue_costs;
            }

        }

        get wr_assign_task () {
            return this._wr_assign_task;
        }

        set product_warrantys (value) {
            this._product_warrantys = (value || []).map(val => new WrImportResultProduct(val, this));
        }

        get product_warrantys() {
            return this._product_warrantys || [];
        }

        set product_repairs (value) {
            this._product_repairs = (value || []).map(val => new WrImportResultProduct(val, this));
        }

        get product_repairs() {
            return this._product_repairs || [];
        }

        set product_assembly (value) {
            this._product_assembly = (value || []).map(val => new WrImportResultProduct(val, this));
        }

        get product_assembly() {
            return this._product_assembly || [];
        }

        changeAllAssemblyCompleted() {
            this.product_assembly.forEach(product => {
                product.is_completed = this.assembly_completed;
            })
        }

        setAllAssemblyCompleted() {
            let is_completed = true;
            this.product_assembly.forEach(product => {
                if (!product.is_completed) {
                    is_completed = false;
                    return;
                }
            })
            this.assembly_completed = is_completed;
        }

        set item_warrantys (value) {
            this._item_warrantys = (value || []).map(val => new WrImportResultItem(val, this));
        }

        get item_warrantys () {
            return this._item_warrantys || [];
        }

        set item_repairs (value) {
            this._item_repairs = (value || []).map(val => new WrImportResultItem(val, this));
        }

        get item_repairs () {
            return this._item_repairs || [];
        }

        set item_extends (value) {
            this._item_extends = (value || []).map(val => new WrImportResultItem(val, this));
        }

        get item_extends () {
            return this._item_extends || [];
        }

        set service_warrantys (value) {
            this._service_warrantys = (value || []).map(val => new WrImportResultService(val, this));
        }

        get service_warrantys () {
            return this._service_warrantys || [];
        }

        set service_repairs (value) {
            this._service_repairs = (value || []).map(val => new WrImportResultService(val, this));
        }

        get service_repairs () {
            return this._service_repairs || [];
        }

        set costs (value) {
            this._costs = (value || []).map(val => new WrImportResultCost(val, this));
        }

        get costs () {
            return this._costs || [];
        }

        set revenue_costs (value) {
            this._revenue_costs = (value || []).map(val => new WrImportResultCost(val, this));
        }

        get revenue_costs () {
            return this._revenue_costs || [];
        }

        set works (value) {
            this._works = (value || []).map(val => new WrImportResultWork(val, this));
        }

        get works () {
            return this._works || [];
        }

        set executors (value) {
            this._executors = (value || []).map(val => new WrImportResultExecutor(val, this));
        }

        get executors () {
            return this._executors || [];
        }

        get documents() {
            return this.attachments || [];
        }


        calculateProductWarranty () {
            let product_warrantys = [];
            this.wr_assign_task.product_warrantys.forEach (function (pro) {
                product_warrantys.push({
                    product_id: pro.product_id,
                    product_name: pro.product_name,
                    product_code: pro.product_code,
                    device_error_id: pro.device_error_id,
                    device_error_name: pro.device_error_name,
                    model_id: pro.model_id,
                    model_name: pro.model_name,
                    serial: pro.serial,
                    serial_old: pro.serial_old,
                    serial_id: pro.serial_id,
                    add_serial: pro.add_serial,
                    supplier_id: pro.supplier_id,
                    product_type: pro.type,
                    rate_effort: pro.rate_effort,
                    benefit_rate: pro.benefit_rate,
                    type: 1,
                    product_device_errors: pro.product_device_errors,
                    product_stock_qty: pro.product_stock_qty || 0,
                    serials: pro.serials || []
                });
            })
            this.product_warrantys = product_warrantys;
        }

        calculateProductRepairs () {
            let product_repairs = [];
            this.wr_assign_task.product_repairs.forEach (function (pro) {
                product_repairs.push({
                    product_id: pro.product_id,
                    product_name: pro.product_name,
                    product_no_sale_name: pro.product_no_sale_name,
                    product_code: pro.product_code,
                    device_error_id: pro.device_error_id,
                    device_error_name: pro.device_error_name,
                    model_id: pro.model_id,
                    model_name: pro.model_name,
                    serial: pro.serial,
                    serial_old: pro.serial_old,
                    serial_id: pro.serial_id,
                    add_serial: pro.add_serial,
                    supplier_id: pro.supplier_id,
                    rate_effort: pro.rate_effort,
                    benefit_rate: pro.benefit_rate,
                    type: 2,
                    product_type: pro.type,
                    product_device_errors: pro.product_device_errors,
                    product_stock_qty: pro.product_stock_qty || 0,
                    serials: pro.serials || []
                });
            })
            this.wr_assign_task.extend_products.forEach (function (ex_pro) {
                let rate_effort = ex_pro.services.reduce((acc, cur) => {
                    return acc + (cur.qty ? (cur.rate_effort || 0) : 0);
                }, 0);
                let benefit_coefficient = ex_pro.services.reduce((acc, cur) => {
                    return acc + (cur.qty ? (cur.benefit_coefficient || 0) : 0);
                }, 0);
                product_repairs.push ({
                    product_id: ex_pro.product_id,
                    product_name: ex_pro.product_name,
                    product_code: ex_pro.product.code,
                    model_id: ex_pro.model_id,
                    model_name: ex_pro.model_name,
                    serial_id: ex_pro.serial_id,
                    serial: ex_pro.serial,
                    serial_old: ex_pro.serial_old,
                    product_type: ex_pro.type,
                    rate_effort: rate_effort,
                    benefit_rate: benefit_coefficient,
                    type: 2,
                    product_stock_qty: ex_pro.product_stock_qty || 0,
                    serials: ex_pro.serials || []
                })
            })

            this.product_repairs = product_repairs;
        }

        calculateProductAssembly () {
            let products = [];
            this.wr_assign_task.assembly.forEach (function (pro) {
                let item = {
                    product_id: pro.product_id,
                    product_name: pro.product_name,
                    product_code: pro.product_code,
                    model_id: pro.model_id,
                    model_name: pro.model_name,
                    serial: pro.serial,
                    rate_effort: pro.rate_effort,
                    benefit_rate: pro.benefit_rate,
                    unit_id: pro.unit_id,
                    unit_name: pro.unit_name,
                    type: 3,
                    exportable_id: pro.exportable_id || null,
                    exportable_code: pro.exportable_code || null,
                    exportable_type: pro.exportable_type || null,
                };
                for (let i = 0; i < pro.qty; i++) {
                    products.push(item);
                }
            })
            this.product_assembly = products;
        }

        calculateWorkSupport () {
            let works = [];
            this.wr_assign_task.work_p3.forEach (function (work) {
                works.push({
                    work_name: work.work_name,
                    rate_effort: work.rate_effort,
                });
            })
            this.works = works;
        }

        calculateItemWarrantys () {
            let items = [];
            this.wr_assign_task.product_warrantys.forEach(function (product) {
                product.items.forEach (function (item) {
                    let exist = items.find(val => val.product_id == item.product_id);
                    if (exist) {
                        exist.qty += item.qty;
                    } else {
                        items.push({
                            product_id: item.product_id,
                            product_name: item.product_name,
                            product_code: item.product_code,
                            model_id: item.model_id,
                            model_name: item.model_name,
                            unit_id: item.unit_id,
                            unit_name: item.unit_name,
                            qty: item.qty,
                            type: 1,
                        })
                    }
                })
            })
            this.item_warrantys = items;
        }

        calculateItemRepairs () {
            let items = [];
            this.wr_assign_task.product_repairs.forEach(function (product) {
                product.items.forEach (function (item) {
                    let exist = items.find(val => val.product_id == item.product_id);
                    if (exist) {
                        exist.qty += item.qty;
                    } else {
                        items.push({
                            product_id: item.product_id,
                            product_name: item.product_name,
                            product_code: item.product_code,
                            model_id: item.model_id,
                            model_name: item.model_name,
                            unit_id: item.unit_id,
                            unit_name: item.unit_name,
                            qty: item.qty,
                            type: 2,
                        })
                    }
                })
            });
            this.wr_assign_task.extend_products.forEach (function (product) {
                product.services.forEach(function (service) {
                    service.products.forEach (function (item) {
                        let exist = items.find(val => val.product_id == item.product_id);
                        if (exist) {
                            exist.qty += item.qty;
                        } else {
                            items.push({
                                product_id: item.product_id,
                                product_name: item.product_name || item.product?.name,
                                product_code: item.product_code || item.product?.code,
                                model_id: item.model_id || item.product?.model?.id,
                                model_name: item.model_name || item.product?.model?.name,
                                unit_id: item.unit_id,
                                unit_name: item.unit_name,
                                qty: item.qty,
                                type: 2
                            })
                        }
                    })
                })
            })
            this.item_repairs = items;
        }

        calculateItemExtends () {
            let items = [];
            this.wr_assign_task.merchandises.forEach(function (item) {
                items.push({
                    product_id: item.product_id,
                    product_name: item.product_name,
                    product_code: item.product_code,
                    model_id: item.model_id,
                    model_name: item.model_name,
                    unit_id: item.unit_id,
                    unit_name: item.unit_name,
                    qty: item.qty,
                    type: 3
                })
            })
            this.item_extends = items;
        }

        calculateServiceWarrantys () {
            let services = [];
            this.wr_assign_task.product_warrantys.forEach(function (product) {
                product.services.forEach (function (service) {
                    services.push({
                        service_id: service.cost_id,
                        service_name: service.cost_name,
                        product_id: product.product_id,
                        product_name: product.product_name,
                        product_code: product.product_code,
                        serial: product.serial,
                        serial_old: product.serial_old,
                        qty: service.qty,
                        type: 1
                    })
                })
            })
            this.service_warrantys = services;
        }

        calculateServiceRepairs () {
            let services = [];
            this.wr_assign_task.product_repairs.forEach(function (product) {
                product.services.forEach (function (service) {
                    services.push({
                        service_id: service.cost_id,
                        service_name: service.cost_name,
                        product_id: product.product_id,
                        serial: product.serial,
                        serial_old: product.serial_old,
                        qty: service.qty,
                        type: 2
                    })
                })
            })
            this.service_repairs = services;
        }

        calculateCosts () {
            let costs = [];
            this.wr_assign_task.costs.forEach(function (cost) {
                costs.push({
                    cost_id: cost.cost_id,
                    cost_name: cost.cost_name,
                })
            })
            this.costs = costs;
        }



        calculateExecutors () {
            let executors = [];
            this.wr_assign_task.executors.forEach(function (e) {
                executors.push({
                    employee_id: e.employee_id,
                    employee_name: e.employee_name,
                    employee_code: e.employee_code,
                    rate_effort: e.rate_effort
                })
            })
            this.executors = executors;
        }

        changeSerial = function (product) {
            if(product.add_serial == 1) {
                product.add_serial = 0;
            }
            this.service_repairs.forEach ((service) => {
                if (service.serial_old == product.serial_old) {
                    service.serial = product.serial;
                }
            })

            this.service_warrantys.forEach ((service) => {
                if (service.serial_old == product.serial_old) {
                    service.serial = product.serial;
                }
            })
        }

        get delivery_costs () {
            return this.costs.filter(val => val.cost_id == 5);
        }

        get other_costs () {
            return this.costs.filter(val => val.cost_id != 5);
        }

        get amount_rate_effort_product_warranty () {
            return this.product_warrantys.reduce((acc, cur) => {
                if(cur.is_completed) return acc + (Number(cur.rate_effort || 0));
                return acc;
            }, 0);
        }

        get amount_rate_effort_benefit_product_warranty () {
            return this.product_warrantys.reduce((acc, cur) => {
                if(cur.is_completed) return acc + (Number((cur.rate_effort * cur.benefit_rate) || 0));
                return acc;
            }, 0);
        }

        get amount_rate_effort_product_repair () {
            return this.product_repairs.reduce((acc, cur) => {
                if(cur.is_completed) return acc + (Number(cur.rate_effort || 0));
                return acc;
            }, 0);
        }

        get amount_rate_effort_benefit_product_repair () {
            return this.product_repairs.reduce((acc, cur) => {
                if(cur.is_completed) return acc + (Number((cur.rate_effort * cur.benefit_rate) || 0));
                return acc;
            }, 0);
        }

        get amount_rate_effort_product_assembly () {
            return this.product_assembly.reduce((acc, cur) => {
                if(cur.is_completed) return acc + (Number(cur.rate_effort || 0));
                return acc;
            }, 0);
        }

        get amount_rate_effort_benefit_product_assembly () {
            return this.product_assembly.reduce((acc, cur) => {
                if(cur.is_completed) return acc + (Number((cur.rate_effort * cur.benefit_rate) || 0));
                return acc;
            }, 0);
        }

        get amount_rate_effort_work () {
            return this.works.reduce((acc, cur) => {
                if(cur.is_completed) return acc + (Number(cur.rate_effort || 0));
                return acc;
            }, 0);
        }

        get amount_rate_effort_revenue_cost () {
            return this.revenue_costs.reduce((acc, cur) => {
                if(cur.is_completed) return acc + (Number(cur.rate_effort || 0));
                return acc;
            }, 0);
        }

        get rate_effort_main () {
            return this.amount_rate_effort_product_warranty + this.amount_rate_effort_product_repair + this.amount_rate_effort_product_assembly + this.amount_rate_effort_revenue_cost;
        }

        get rate_effort_support () {
            return this.amount_rate_effort_work;
        }

        get sum_rate_effort_expected () {
            return this.rate_effort_main + this.rate_effort_support;
        }

        get sum_price_service_warranty () {
            return this.service_warrantys.reduce((acc, cur) => {
                return acc + (Number(cur._price || 0))
            }, 0);
        }

        get sum_price_service_repair () {
            return this.service_repairs.reduce((acc, cur) => {
                return acc + (Number(cur._price || 0))
            }, 0);
        }

        get sum_delivery_cost () {
            return this.delivery_costs.reduce((acc, cur) => {
                return acc + (Number(cur._price || 0))
            }, 0);
        }

        get sum_other_cost () {
            return this.other_costs.reduce((acc, cur) => {
                return acc + (Number(cur._price || 0))
            }, 0);
        }

        get total_cost () {
            return this.sum_delivery_cost + this.sum_other_cost;
        }

        get file_name() {
            if (this._file_name) return this._file_name;
            if (!this.attachment) return '';
            return 'File';
        }

        addWorkP3 () {
            if (!this.works) this.works = [];
            this.works.push(new WrImportResultWork({}, this));
            console.log(this.works);
        }

        removeWorkP3 (index) {
            this.works.splice(index, 1);
        }

        get submit_data() {
            return {
                wr_assign_task_id: this.wr_assign_task_id,
                wr_assign_task_code: this.wr_assign_task_code,
                customer_id: this.wr_assign_task.customer_id,
                customer_name: this.wr_assign_task.customer_name,
                customer_code: this.wr_assign_task.customer.code,
                sw_note: this.sw_note,
                sr_note: this.sr_note,
                product_warrantys: this.product_warrantys.map(val => val.submit_data),
                product_repairs: this.product_repairs.map(val => val.submit_data),
                product_assembly: this.product_assembly.map(val => val.submit_data),
                item_warrantys: this.item_warrantys.map(val => val.submit_data),
                item_repairs: this.item_repairs.map(val => val.submit_data),
                item_extends: this.item_extends.map(val => val.submit_data),
                service_warrantys: this.service_warrantys.map(val => val.submit_data),
                service_repairs: this.service_repairs.map(val => val.submit_data),
                costs: this.costs.map(val => val.submit_data),
                revenue_costs: this.revenue_costs.map(val => val.submit_data),
                works: this.works.map(val => val.submit_data),
                executors: this.executors.map(val => val.submit_data),
                wr_assign_task_timesheet: this.wr_assign_task_timesheet,
                approve_comment: this.approve_comment
            }
        }

        needChangeSerial(change_serial_id, product_current) {
            this.product_repairs.forEach(product_repair => {
                if (product_repair.product_id == product_current.product_id &&
                    product_repair.product_code == product_current.product_code &&
                    product_repair.serial_old == product_current.serial_old &&
                    product_repair.product_type == product_current.product_type &&
                    product_repair.product_no_sale_name == product_current.product_no_sale_name &&
                    product_repair.device_error_id == product_current.device_error_id &&
                    product_repair.device_error_name == product_current.device_error_name &&
                    change_serial_id != ''
                ) {
                    product_repair.serial_id = change_serial_id;
                }
            });
        }
    }
</script>
