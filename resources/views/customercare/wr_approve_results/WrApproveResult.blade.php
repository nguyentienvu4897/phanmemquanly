@include('customercare.warranty_repair_assign_tasks.WrAssignTask')
@include('customercare.wr_approve_results.WrApproveResultMerchandise')
@include('customercare.wr_approve_results.WrApproveResultExecutor')
@include('customercare.wr_approve_results.WrApproveResultProduct')
@include('customercare.wr_approve_results.WrApproveResultProductItem')
@include('customercare.wr_approve_results.WrApproveResultProductService')
@include('customercare.wr_approve_results.WrApproveResultExtendProduct')
@include('customercare.wr_approve_results.WrApproveResultExtendProductService')
@include('customercare.wr_approve_results.WrApproveResultExtendProductServiceItem')
@include('customercare.wr_approve_results.WrApproveResultP3Work')
@include('customercare.wr_approve_results.WrApproveResultCost')
@include('customercare.wr_approve_results.WrApproveResultRevenueCost')
<script>
    class WrApproveResult extends WrAssignTask {
        before (form) {
            this.no_set = ['sum_amount_rate_effort', 'expected_start_time', 'expected_end_time', 'work_price', 'performent_work', 'work_bond', 'summary'];
        }
        after (form) {
            super.after(form);
            this.work_price = @json(auth()->user()->info->company->work_bond);
        }

        set wr_assign_task_timesheet (value) {
            this._wr_assign_task_timesheet = value || [];
        }

        get wr_assign_task_timesheet () {
            return this._wr_assign_task_timesheet || [];
        }

        can_bks_approve () {
            return (this.costs.filter(val => val.suggest_price).length > 0) || (this.all_services.length > 0)
        }

        set costs (value) {
            this._costs = (value || []).map(val => new WrApproveResultCost(val, this));
        }

        get costs () {
            return this._costs || [];
        }

        set revenue_costs (value) {
            this._revenue_costs = (value || []).map(val => new WrApproveResultRevenueCost(val, this));
        }

        get revenue_costs () {
            return this._revenue_costs || [];
        }

        get delivery_costs () {
            return this.costs.filter(val => val.cost_id == 5);
        }

        get other_costs () {
            return this.costs.filter(val => val.cost_id != 5);
        }

        get summary_costs () {
            let expected_price_deli = this.delivery_costs.reduce((acc, cur) => {
                return acc + (Number(cur.total_price || 0));
            }, 0);

            let real_price_deli = this.delivery_costs.reduce((acc, cur) => {
                return acc + (Number(cur.real_price || 0));
            }, 0);

            let suggest_price_deli = this.delivery_costs.reduce((acc, cur) => {
                return acc + (Number(cur._suggest_price || 0));
            }, 0);

            let expected_price_other = this.other_costs.reduce((acc, cur) => {
                return acc + (Number(cur.total_price || 0));
            }, 0);

            let real_price_other = this.other_costs.reduce((acc, cur) => {
                return acc + (Number(cur.real_price || 0));
            }, 0);

            let suggest_price_other = this.other_costs.reduce((acc, cur) => {
                return acc + (Number(cur._suggest_price || 0));
            }, 0);

            return {
                total: {
                    expected_price: expected_price_deli + expected_price_other,
                    real_price: real_price_deli + real_price_other,
                    suggest_price: suggest_price_deli + suggest_price_other
                },
                delivery_costs: {
                    expected_price: expected_price_deli,
                    real_price: real_price_deli,
                    suggest_price: suggest_price_deli
                },
                other_costs: {
                    expected_price: expected_price_other,
                    real_price: real_price_other,
                    suggest_price: suggest_price_other
                }
            }
        }

        get summary () {
            let amount_rate_effort_warranty = this.product_warrantys.reduce((acc, cur) => {
                return acc + ((cur.qty && cur.is_completed) ? Number(cur.rate_effort || 0) : 0);
            }, 0);
            let amount_rate_effort_warranty_approve = this.product_warrantys.reduce((acc, cur) => {
                return acc + ((cur.qty && cur.is_completed) ? roundNumber(cur.rate_effort_approve, 2) : 0);
            }, 0);
            let amount_rate_effort_warranty_result = this.product_warrantys.reduce((acc, cur) => {
                return acc + ((cur.qty && cur.is_completed) ? roundNumber(cur.rate_effort_result, 2) : 0);
            }, 0);

            let amount_rate_effort_repair = this.product_repairs.reduce((acc, cur) => {
                return acc + ((cur.qty && cur.is_completed) ? Number(cur.rate_effort || 0) : 0);
            }, 0);
            let amount_rate_effort_repair_approve = this.product_repairs.reduce((acc, cur) => {
                return acc + ((cur.qty && cur.is_completed) ? roundNumber(cur.rate_effort_approve, 2) : 0);
            }, 0);
            let amount_rate_effort_repair_result = this.product_repairs.reduce((acc, cur) => {
                return acc + ((cur.qty && cur.is_completed) ? roundNumber(cur.rate_effort_result, 2) : 0);
            }, 0);

            let amount_rate_effort_assembly = this.assembly.reduce((acc, cur) => {
                return acc +  Number(cur.rate_effort || 0) ;
            }, 0);
            let amount_rate_effort_assembly_approve = this.assembly.reduce((acc, cur) => {
                return acc +  roundNumber(cur.rate_effort_approve, 2) ;
            }, 0);
            let amount_rate_effort_assembly_result = this.assembly.reduce((acc, cur) => {
                return acc +  roundNumber(cur.rate_effort_result, 2) ;
            }, 0);

            let amount_rate_effort_revenue_cost = this.revenue_costs.reduce((acc, cur) => {
                return acc +  Number(cur.rate_effort || 0) ;
            }, 0);
            let amount_rate_effort_revenue_cost_approve = this.revenue_costs.reduce((acc, cur) => {
                return acc +  roundNumber(cur.rate_effort_approve, 2) ;
            }, 0);
            let amount_rate_effort_revenue_cost_result = this.revenue_costs.reduce((acc, cur) => {
                return acc +  roundNumber(cur.rate_effort_result, 2) ;
            }, 0);

            let amount_rate_effort_maintain = this.extend_products.reduce((acc, cur) => {
                return acc + cur.services.reduce((acc1, cur1) => {
                    return acc1 + ((cur1.qty && cur1.is_completed) ? Number(cur1.rate_effort || 0) : 0);
                }, 0);
            }, 0);
            let amount_rate_effort_maintain_approve = this.extend_products.reduce((acc, cur) => {
                return acc + cur.services.reduce((acc1, cur1) => {
                    return acc1 + ((cur1.qty && cur1.is_completed) ? Number(cur1.rate_effort_approve || 0) : 0);
                }, 0);
            }, 0);
            let amount_rate_effort_maintain_result = this.extend_products.reduce((acc, cur) => {
                return acc + cur.services.reduce((acc1, cur1) => {
                    return acc1 + ((cur1.qty && cur1.is_completed) ? Number(cur1.rate_effort_result || 0) : 0);
                }, 0);
            }, 0);

            let amount_rate_effort_p3 = this.work_p3.reduce((acc, cur) => {
                return acc + parseFloat(cur._rate_effort || 0);
            }, 0);
            let amount_rate_effort_p3_approve = this.work_p3.reduce((acc, cur) => {
                return acc + parseFloat(cur._rate_effort_approve || 0);
            }, 0);

            return {
                rate_effort: {
                    warranty: amount_rate_effort_warranty,
                    warranty_approve: amount_rate_effort_warranty_approve,
                    warranty_result: amount_rate_effort_warranty_result,

                    repair: amount_rate_effort_repair,
                    repair_approve: amount_rate_effort_repair_approve,
                    repair_result: amount_rate_effort_repair_result,

                    assembly: amount_rate_effort_assembly,
                    assembly_approve: amount_rate_effort_assembly_approve,
                    assembly_result: amount_rate_effort_assembly_result,

                    revenue_cost: amount_rate_effort_revenue_cost,
                    revenue_cost_approve: amount_rate_effort_revenue_cost_approve,
                    revenue_cost_result: amount_rate_effort_revenue_cost_result,

                    maintain: amount_rate_effort_maintain,
                    maintain_approve: amount_rate_effort_maintain_approve,
                    maintain_result: amount_rate_effort_maintain_result,

                    repair_maintain: amount_rate_effort_warranty + amount_rate_effort_repair
                                    + amount_rate_effort_assembly + amount_rate_effort_maintain + amount_rate_effort_revenue_cost,
                    repair_maintain_approve: amount_rate_effort_warranty_approve + amount_rate_effort_repair_approve
                                            + amount_rate_effort_assembly_approve + amount_rate_effort_maintain_approve + amount_rate_effort_revenue_cost_approve,
                    repair_maintain_result: amount_rate_effort_warranty_result + amount_rate_effort_repair_result
                                            + amount_rate_effort_assembly_result + amount_rate_effort_maintain_result + amount_rate_effort_revenue_cost_result,

                    work_p3: amount_rate_effort_p3,
                    work_p3_approve: amount_rate_effort_p3_approve,
                    work_p3_result: amount_rate_effort_p3_approve,

                    total: amount_rate_effort_warranty + amount_rate_effort_repair + amount_rate_effort_assembly
                            + amount_rate_effort_maintain + amount_rate_effort_p3 + amount_rate_effort_revenue_cost,
                    total_approve: amount_rate_effort_warranty_approve + amount_rate_effort_repair_approve + amount_rate_effort_assembly_approve
                            + amount_rate_effort_maintain_approve + amount_rate_effort_p3_approve + amount_rate_effort_revenue_cost_approve,
                    total_result: amount_rate_effort_warranty_result + amount_rate_effort_repair_result + amount_rate_effort_assembly_result
                            + amount_rate_effort_maintain_result + amount_rate_effort_p3_approve + amount_rate_effort_revenue_cost_result
                }
            }
        }

        get documents() {
            return this.attachments || [];
        }

        set work_p3 (value) {
            this._work_p3 = (value || []).map(val => new WrApproveResultP3Work(val, this));
        }

        get work_p3 () {
            return this._work_p3 || [];
        }

        set merchandises(value) {
            this._merchandises = (value || []).map(val => new WrApproveResultMerchandise(val, this));
        }

        get merchandises() {
            return this._merchandises || [];
        }

        set executors(value) {
            this._executors = (value || []).map(val => new WrApproveResultExecutor(val, this));
        }

        get executors() {
            return this._executors || [];
        }

        set product_warrantys(value) {
            this._product_warrantys = (value || []).map(val => new WrApproveResultProduct(val, this));
        }

        get product_warrantys() {
            return this._product_warrantys || [];
        }

        set product_repairs(value) {
            this._product_repairs = (value || []).map(val => new WrApproveResultProduct(val, this));
        }

        get product_repairs() {
            return this._product_repairs || [];
        }

        set extend_products(value) {
            this._extend_products = (value || []).map(val => new WrApproveResultExtendProduct(val, this));
        }

        get extend_products() {
            return this._extend_products || [];
        }



        calculateAllItems () {
            let items = [];
            this.product_warrantys.forEach (function (product) {
                product.items.forEach (function (item) {
                    let product_item = {
                        product_id: item.product_id,
                        product_name: item.product_name,
                        product_code: item.product_code,
                        model_name: item.model_name,
                        unit_name: item.unit_name,
                        warranty_qty: Number(item.qty),
                        delivery_customer_warranty_qty: Number(item.delivery_customer_qty),
                        repair_maintain_qty: 0,
                        delivery_customer_repair_maintain_qty: 0,
                        merchandise_qty: 0,
                        delivery_customer_merchandise_qty: 0,
                        amount_qty: Number(item.qty),
                        amount_delivery_customer_qty: Number(item.delivery_customer_qty)
                    }
                    let exist = items.find(val => val.product_id == item.product_id);
                    if (exist) {
                        exist.warranty_qty += Number(item.qty);
                        exist.delivery_customer_warranty_qty += Number(item.delivery_customer_qty);
                        exist.amount_qty += Number(item.qty);
                        exist.amount_delivery_customer_qty += Number(item.delivery_customer_qty);
                    } else {
                        items.push(product_item);
                    }
                })
            })
            this.product_repairs.forEach (function (product) {
                product.items.forEach (function (item) {
                    let product_item = {
                        product_id: item.product_id,
                        product_name: item.product_name,
                        product_code: item.product_code,
                        model_name: item.model_name,
                        unit_name: item.unit_name,
                        warranty_qty: 0,
                        delivery_customer_warranty_qty: 0,
                        repair_maintain_qty: Number(item.qty),
                        delivery_customer_repair_maintain_qty: Number(item.delivery_customer_qty),
                        merchandise_qty: 0,
                        delivery_customer_merchandise_qty: 0,
                        amount_qty: Number(item.qty),
                        amount_delivery_customer_qty: Number(item.delivery_customer_qty)
                    }
                    let exist = items.find(val => val.product_id == item.product_id);
                    if (exist) {
                        exist.repair_maintain_qty += Number(item.qty);
                        exist.delivery_customer_repair_maintain_qty += Number(item.delivery_customer_qty);
                        exist.amount_qty += Number(item.qty);
                        exist.amount_delivery_customer_qty += Number(item.delivery_customer_qty);
                    } else {
                        items.push(product_item);
                    }
                })
            })

            this.extend_products.forEach (function (product) {
                product.services.forEach (function (service) {
                    service.products.forEach (function (item) {
                        let product_item = {
                            product_id: item.product_id,
                            product_name: item.product_name,
                            product_code: item.product_code,
                            model_name: item.model_name,
                            unit_name: item.unit_name,
                            warranty_qty: 0,
                            delivery_customer_warranty_qty: 0,
                            repair_maintain_qty: Number(item.qty),
                            delivery_customer_repair_maintain_qty: Number(item.delivery_customer_qty),
                            merchandise_qty: 0,
                            delivery_customer_merchandise_qty: 0,
                            amount_qty: Number(item.qty),
                            amount_delivery_customer_qty: Number(item.delivery_customer_qty)
                        }
                        let exist = items.find(val => val.product_id == item.product_id);
                        if (exist) {
                            exist.repair_maintain_qty += Number(item.qty);
                            exist.delivery_customer_repair_maintain_qty += Number(item.delivery_customer_qty);
                            exist.amount_qty += Number(item.qty);
                            exist.amount_delivery_customer_qty += Number(item.delivery_customer_qty);
                        } else {
                            items.push(product_item);
                        }
                    })
                })
            })

            this.merchandises.forEach (function (item) {
                let product_item = {
                    product_id: item.product_id,
                    product_name: item.product_name,
                    product_code: item.product_code,
                    model_name: item.model_name,
                    unit_name: item.unit_name,
                    warranty_qty: 0,
                    delivery_customer_warranty_qty: 0,
                    repair_maintain_qty: 0,
                    delivery_customer_repair_maintain_qty: 0,
                    merchandise_qty: Number(item.qty),
                    delivery_customer_merchandise_qty: Number(item.delivery_customer_qty),
                    amount_qty: Number(item.qty),
                    amount_delivery_customer_qty: Number(item.delivery_customer_qty)
                }
                let exist = items.find(val => val.product_id == item.product_id);
                if (exist) {
                    exist.merchandise_qty += Number(item.qty);
                    exist.delivery_customer_merchandise_qty += Number(item.delivery_customer_qty);
                    exist.amount_qty += Number(item.qty);
                    exist.amount_delivery_customer_qty += Number(item.delivery_customer_qty);
                } else {
                    items.push(product_item);
                }
            })

            this.all_items = items;
        }

        calculateAllServices () {
            let services = [];
            this.product_warrantys.forEach (function (product) {
                product.services.forEach (function (service) {
                    let service_item = {
                        service_id: service.cost_id,
                        service_name: service.cost_name,
                        warranty_qty: Number(service.qty),
                        warranty_qty_complete: service.is_completed ? 1 : 0,
                        repair_maintain_qty: 0,
                        amount_qty: Number(service.qty),
                        amount_qty_complete: service.is_completed ? service.qty : 0,
                        payed_price: Number(service._payed_price),
                        attachment: service.attachment
                    }
                    let exist = services.find(val => val.service_id == service.cost_id);
                    if (exist) {
                        exist.warranty_qty += Number(service.qty);
                        exist.amount_qty += Number(service.qty);
                        exist.amount_qty_complete += service.is_completed ? service.qty : 0;
                        exist.payed_price += Number(service._payed_price);
                    } else {
                        services.push(service_item);
                    }
                })
            })
            this.product_repairs.forEach (function (product) {
                product.services.forEach (function (service) {
                    let service_item = {
                        service_id: service.cost_id,
                        service_name: service.cost_name,
                        repair_maintain_qty: Number(service.qty),
                        repair_maintain_qty_complete: service.is_completed ? Number(service.qty) : 0,
                        warranty_qty: 0,
                        amount_qty: Number(service.qty),
                        amount_qty_complete: service.is_completed ? service.qty : 0,
                        payed_price: Number(service._payed_price),
                        attachment: service.attachment
                    }
                    let exist = services.find(val => val.service_id == service.cost_id);
                    if (exist) {
                        exist.repair_maintain_qty += Number(service.qty);
                        exist.amount_qty += Number(service.qty);
                        exist.amount_qty_complete += service.is_completed ? service.qty : 0;
                        exist.payed_price += Number(service._payed_price);
                    } else {
                        services.push(service_item);
                    }
                })
            })

            this.all_services = services;
        }

        get service_payed_price () {
            return this.all_services.reduce((acc, cur) => {
                return acc + Number(cur.payed_price || 0);
            }, 0);
        }

        get total_real_work_exchange () {
            return this.executors.reduce((acc, cur) => {
                return acc + (cur.real_work_exchange || 0);
            }, 0);
        }

        get performent_work () {
            return this.sum_amount_rate_effort / this.total_real_work_exchange * 100;
        }

        get submit_data () {
            return {
                ...super.submit_data,
                wr_assign_task_id: this.wr_assign_task_id,
                wr_import_result_id: this.wr_import_result_id,
                work_price: this.work_price,
                performent_work: this.performent_work,
                approve_comment: this.approve_comment,
                summary: this.summary
            }
        }


    }
</script>
