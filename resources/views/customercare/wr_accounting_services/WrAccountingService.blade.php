<script>
    class WrAccountingService extends BaseClass {
        before (form) {
            this.no_set = ['total_service', 'total_cost'];
            this.services = [];
        }

        after (form) {
            if (this.mode == 'create') {
                if (this.type_accounting == 'service') {
                    this.calculateServices();
                }
            }
        }

        calculateServices () {
            let self = this;
            let services = [];
            let total_amount_work = this.product_repairs.reduce((acc, cur) => {
                let product_repair_device_error_ids = cur.product_device_errors.map(device_error => device_error.device_error_id);
                let product_repair_contract = self.wr_service_contract.product_repairs.find(pro => pro.product_id == cur.product_id && (pro.serial ? pro.serial_old == cur.serial_old : true) && pro.type == cur.type && pro.product_device_errors.some(device_error => product_repair_device_error_ids.includes(device_error.device_error_id)));
                return acc + (product_repair_contract ? Number(product_repair_contract.amount_after_discount || 0) : 0);
            }, 0);

            let total_amount_service = this.product_repairs.reduce((acc, cur) => {
                let product_repair_device_error_ids = cur.product_device_errors.map(device_error => device_error.device_error_id);
                let product_repair_contract = self.wr_service_contract.product_repairs.find(pro => pro.product_id == cur.product_id && (cur.serial ? pro.serial_old == cur.serial_old : true) && pro.type == cur.type && pro.product_device_errors.some(device_error => product_repair_device_error_ids.includes(device_error.device_error_id)));
                return acc + cur.services.reduce((acc1, cur1) => {
                    // if (cur1.is_completed) {
                        let service_contract = product_repair_contract.services.find(ser => ser.cost_name == cur1.cost_name);
                        return acc1 + (service_contract ? Number(service_contract.amount_after_discount || 0) : 0);
                    // } else {
                        // return acc1
                    // }
                }, 0);
            }, 0);

            // bảo hành
            let total_amount_work_warranty = this.product_warrantys.reduce((acc, cur) => {
                let product_warranty_device_error_ids = cur.product_device_errors.map(device_error => device_error.device_error_id);
                let product_warranty_contract = self.wr_service_contract.product_warrantys.find(pro => pro.product_id == cur.product_id && (pro.serial ? pro.serial_old == cur.serial_old : true) && pro.type == cur.type && pro.product_device_errors.some(device_error => product_warranty_device_error_ids.includes(device_error.device_error_id)));
                return acc + (product_warranty_contract ? Number(product_warranty_contract.amount_after_discount || 0) : 0);
            }, 0);

            let total_amount_service_warranty = this.product_warrantys.reduce((acc, cur) => {
                let product_warranty_device_error_ids = cur.product_device_errors.map(device_error => device_error.device_error_id);
                let product_warranty_contract = self.wr_service_contract.product_warrantys.find(pro => pro.product_id == cur.product_id && (cur.serial ? pro.serial_old == cur.serial_old : true) && pro.type == cur.type && pro.product_device_errors.some(device_error => product_warranty_device_error_ids.includes(device_error.device_error_id)));
                return acc + cur.services.reduce((acc1, cur1) => {
                    let service_contract = product_warranty_contract.services.find(ser => ser.cost_name == cur1.cost_name);
                    return acc1 + (service_contract ? Number(service_contract.amount_after_discount || 0) : 0);
                }, 0);
            }, 0);
            ///

            this.product_repairs.forEach (product_repair => {
                if (product_repair.is_completed) {
                    let product_repair_device_error_ids = product_repair.product_device_errors.map(device_error => device_error.device_error_id);
                    let product_repair_contract = self.wr_service_contract.product_repairs.find(pro => (pro.serial ? pro.serial_old == product_repair.serial_old : true)
                        && pro.product_id == product_repair.product_id
                        && pro.type == product_repair.type
                        && pro.product_device_errors.some(device_error => product_repair_device_error_ids.includes(device_error.device_error_id)));
                    let rate_work_allocated = total_amount_work ? (Number(product_repair_contract.amount_after_discount || 0) / total_amount_work) : 0;
                    let discount_price = Number(self.wr_service_contract.work_repair_discount || 0) * rate_work_allocated;
                    let exist = services.find(ser => ser.type == 'work');
                    if (exist) {
                        exist.cost_price += Number(product_repair_contract.engineering_work);
                        exist.amount_cost_price += Number(product_repair_contract.engineering_work);
                        exist.price += Number(product_repair_contract.sell_engineering_work);
                        exist.amount += Number(product_repair_contract.sell_engineering_work);
                        exist.price_after_extra += Number(product_repair_contract.price_after_extra);
                        exist.amount_after_extra += Number(product_repair_contract.amount_after_extra);
                        exist.rebate_price += Number(product_repair_contract.amount_after_extra - product_repair_contract.amount_after_discount);
                        exist.price_after_discount += Number(product_repair_contract.price_after_discount);
                        exist.amount_after_discount += Number(product_repair_contract.amount_after_discount);
                        exist.discount_price += Number(discount_price);
                    } else {
                        services.push({
                            service_id: '',
                            service_name: 'Công tháo lắp sửa chữa thiết bị',
                            qty: 1,
                            cost_price: Number(product_repair_contract.engineering_work),
                            amount_cost_price: Number(product_repair_contract.engineering_work),
                            price: Number(product_repair_contract.sell_engineering_work),
                            amount: Number(product_repair_contract.sell_engineering_work),
                            price_extra: Number(product_repair_contract.price_extra),
                            price_after_extra: Number(product_repair_contract.price_after_extra),
                            amount_after_extra: Number(product_repair_contract.amount_after_extra),
                            rebate_price: Number(product_repair_contract.amount_after_extra - product_repair_contract.amount_after_discount),
                            price_after_discount: Number(product_repair_contract.price_after_discount),
                            amount_after_discount: Number(product_repair_contract.amount_after_discount),
                            discount_price: Number(discount_price),
                            type: 'work'
                        });
                    }
                }

                product_repair.services.forEach (service => {
                    if (service.is_completed) {
                        self.wr_service_contract.product_repairs.forEach (pro => {
                            let exist_service_product_repair = services.find(ser => ser.service_name == service.cost_name && ser.type == 'service'
                                    && (ser.service_product_repair_serial_old == pro.serial_old || product_repair.serial_old == ser.service_product_repair_serial_old)
                                    && (ser.service_product_repair_serial == pro.serial || product_repair.serial == ser.service_product_repair_serial)
                                    && (ser.service_product_repair_device_error_id == pro.device_error_id || product_repair.device_error_id == ser.service_product_repair_device_error_id));

                            if (!exist_service_product_repair) {
                                let service_contract = pro.services.find(ser => ser.cost_name == service.cost_name &&
                                    pro.device_error_id == product_repair.device_error_id &&
                                    pro.serial == product_repair.serial &&
                                    pro.serial_old == product_repair.serial_old &&
                                    ser.quantity > 0);

                                if (service_contract) {
                                    let rate_allocated = total_amount_service ? ((service_contract ? Number(service_contract.amount_after_discount) : 0) / total_amount_service) : 0;
                                    let discount_price = Number(self.wr_service_contract.service_repair_discount) * rate_allocated / service.qty;
                                    let exist_service = services.find(ser => ser.service_name == service.cost_name && ser.type == 'service' && ser.price == service.sell_price);

                                    if (exist_service) {
                                        exist_service.qty += service.qty;
                                        exist_service.cost_price += (service_contract ? Number(service_contract.price) : 0);
                                        exist_service.amount_cost_price += (service_contract ? Number(service_contract.price) : 0) * service.qty;
                                        // exist_service.price += (service_contract ? Number(service_contract.sell_price) : 0);
                                        // exist_service.price_extra += (service_contract ? Number(service_contract.price_extra) : 0);
                                        exist_service.amount += (service_contract ? Number(service_contract.sell_price) : 0) * service.qty;
                                        // exist_service.price_after_extra += (service_contract ? Number(service_contract.price_after_extra) : 0);
                                        exist_service.amount_after_extra += (service_contract ? Number(service_contract.price_after_extra) : 0) * service.qty;
                                        // exist_service.price_after_discount += (service_contract ? Number(service_contract.price_after_discount) : 0);
                                        exist_service.amount_after_discount += (service_contract ? Number(service_contract.price_after_discount) : 0) * service.qty;
                                        exist_service.rebate_price += Number(exist_service.amount_after_extra - exist_service.amount_after_discount);
                                        exist_service.discount_price += Number(discount_price);
                                    } else {
                                        services.push({
                                            service_id: service.cost_id,
                                            service_name: service.cost_name,
                                            qty: service.qty,
                                            price: (service_contract ? Number(service_contract.sell_price) : 0),
                                            cost_price: (service_contract ? Number(service_contract.price) : 0),
                                            amount_cost_price: (service_contract ? Number(service_contract.price) : 0) * service.qty,
                                            amount: (service_contract ? Number(service_contract.sell_price) : 0) * service.qty,
                                            price_extra: (service_contract ? Number(service_contract.price_extra) : 0),
                                            price_after_extra: (service_contract ? Number(service_contract.price_after_extra) : 0),
                                            amount_after_extra: (service_contract ? Number(service_contract.price_after_extra) : 0) * service.qty,
                                            price_after_discount: (service_contract ? Number(service_contract.price_after_discount) : 0),
                                            amount_after_discount: (service_contract ? Number(service_contract.price_after_discount) : 0) * service.qty,
                                            rebate_price: Number((service_contract ? Number(service_contract.price_after_extra) : 0) * service.qty - (service_contract ? Number(service_contract.price_after_discount) : 0) * service.qty),
                                            discount_price: Number(discount_price),
                                            type: 'service',
                                            service_product_repair_serial_old: pro.serial_old,
                                            service_product_repair_serial: pro.serial,
                                            service_product_repair_device_error_id: pro.device_error_id,
                                        })
                                    }
                                }
                            }
                        })
                    }
                })

            })

            //// bảo hành
            this.product_warrantys.forEach (product_warranty => {
                if (product_warranty.is_completed) {
                    let product_warranty_device_error_ids = product_warranty.product_device_errors.map(device_error => device_error.device_error_id);
                    let product_warranty_contract = self.wr_service_contract.product_warrantys.find(pro => (pro.serial ? pro.serial_old == product_warranty.serial_old : true)
                        && pro.product_id == product_warranty.product_id
                        && pro.type == product_warranty.type
                        && pro.product_device_errors.some(device_error => product_warranty_device_error_ids.includes(device_error.device_error_id)));

                    let exist = services.find(ser => ser.type == 'work');
                    if (exist) {
                        exist.cost_price += Number(product_warranty_contract.engineering_work);
                        exist.amount_cost_price += Number(product_warranty_contract.engineering_work);
                        exist.price += Number(product_warranty_contract.sell_engineering_work);
                        exist.amount += Number(product_warranty_contract.sell_engineering_work);
                        exist.price_after_extra += Number(product_warranty_contract.price_after_extra);
                        exist.amount_after_extra += Number(product_warranty_contract.amount_after_extra);
                        // exist.rebate_price += Number(product_warranty_contract.amount_after_extra - product_warranty_contract.amount_after_discount);
                       // exist.rebate_price += 0;
                        exist.price_after_discount += Number(product_warranty_contract.price_after_discount);
                        exist.rebate_price += Number(product_warranty_contract.amount_after_discount);
                        exist.amount_after_discount += Number(product_warranty_contract.amount_after_extra - product_warranty_contract.amount_after_discount);
                        exist.discount_price += Number(product_warranty_contract.amount_after_extra) - Number(product_warranty_contract.amount_after_discount);
                    } else {
                        services.push({
                            service_id: '',
                            service_name: 'Công tháo lắp sửa chữa thiết bị',
                            qty: 1,
                            cost_price: Number(product_warranty_contract.engineering_work),
                            amount_cost_price: Number(product_warranty_contract.engineering_work),
                            price: Number(product_warranty_contract.sell_engineering_work),
                            amount: Number(product_warranty_contract.sell_engineering_work),
                            price_extra: Number(product_warranty_contract.price_extra),
                            price_after_extra: Number(product_warranty_contract.price_after_extra),
                            amount_after_extra: Number(product_warranty_contract.amount_after_extra),
                            //rebate_price: 0,
                           // rebate_price: Number(product_warranty_contract.amount_after_extra - product_warranty_contract.amount_after_discount),
                            price_after_discount: Number(product_warranty_contract.price_after_discount),
                            amount_after_discount: Number(product_warranty_contract.amount_after_extra - product_warranty_contract.amount_after_discount),
                            rebate_price: Number(product_warranty_contract.amount_after_discount),
                            discount_price: Number(product_warranty_contract.amount_after_extra) - Number(product_warranty_contract.amount_after_discount),
                            type: 'work'
                        });
                    }
                }
                let product_warranty_device_error_ids = product_warranty.product_device_errors.map(device_error => device_error.device_error_id);
                let product_warranty_contract = self.wr_service_contract.product_warrantys.find(pro => (pro.serial ? pro.serial_old == product_warranty.serial_old : true)
                    && pro.product_id == product_warranty.product_id
                    && pro.type == product_warranty.type
                    && pro.product_device_errors.some(device_error => product_warranty_device_error_ids.includes(device_error.device_error_id)));

                product_warranty.services.forEach (service => {
                    if (service.is_completed) {
                        self.wr_service_contract.product_warrantys.forEach (pro => {
                            let exist_service_product_warranty = services.find(ser => ser.service_name == service.cost_name && ser.type == 'service'
                                        && (ser.service_product_warranty_serial_old == pro.serial_old || product_warranty.serial_old == ser.service_product_warranty_serial_old)
                                        && (ser.service_product_warranty_serial == pro.serial || product_warranty.serial == ser.service_product_warranty_serial)
                                        && (ser.service_product_warranty_device_error_id == pro.device_error_id || product_warranty.device_error_id == ser.service_product_warranty_device_error_id));

                            if (!exist_service_product_warranty) {
                                let service_contract = pro.services.find(ser => ser.cost_name == service.cost_name &&
                                    pro.device_error_id == product_warranty.device_error_id &&
                                    pro.serial == product_warranty.serial &&
                                    pro.serial_old == product_warranty.serial_old &&
                                    ser.quantity > 0);

                                if (service_contract) {
                                    let exist_service = services.find(ser => ser.service_name == service.cost_name && ser.type == 'service' && ser.price == service.sell_price);

                                    if (exist_service) {
                                        exist_service.qty += service.qty;
                                        exist_service.cost_price += Number(service_contract.price);
                                        exist_service.amount_cost_price += Number(service_contract.price) * service.qty;
                                        // exist_service.price += Number(service_contract.sell_price);
                                        // exist_service.price_extra += Number(service_contract.price_extra);
                                        exist_service.amount += Number(service_contract.sell_price) * service.qty;
                                        // exist_service.price_after_extra += Number(service_contract.price_after_extra);
                                        exist_service.amount_after_extra += Number(service_contract.price_after_extra) * service.qty;
                                        // exist_service.price_after_discount += Number(service_contract.price_after_discount);
                                        exist_service.amount_after_discount += Number(service_contract.price_after_discount) * service.qty;
                                        exist_service.rebate_price += Number((service_contract ? Number(service_contract.price_after_extra) : 0) * service.qty - (service_contract ? Number(service_contract.price_after_discount) : 0) * service.qty);
                                        exist_service.discount_price += Number((service_contract ? Number(service_contract.price_after_extra) : 0) * service.qty - (service_contract ? Number(service_contract.price_after_discount) : 0) * service.qty);
                                    } else {
                                        services.push({
                                            service_id: service.cost_id,
                                            service_name: service.cost_name,
                                            qty: service.qty,
                                            cost_price: Number(service_contract.price),
                                            amount_cost_price: Number(service_contract.price) * service.qty,
                                            price: Number(service_contract.sell_price),
                                            amount: Number(service_contract.sell_price) * service.qty,
                                            price_extra: Number(service_contract.price_extra),
                                            price_after_extra: Number(service_contract.price_after_extra),
                                            amount_after_extra: Number(service_contract.price_after_extra) * service.qty,
                                            price_after_discount: Number(service_contract.price_after_discount),
                                            amount_after_discount: Number(service_contract.price_after_discount) * service.qty,
                                            rebate_price: Number((service_contract ? Number(service_contract.price_after_extra) : 0) * service.qty - (service_contract ? Number(service_contract.price_after_discount) : 0) * service.qty),
                                            discount_price: Number((service_contract ? Number(service_contract.price_after_extra) : 0) * service.qty - (service_contract ? Number(service_contract.price_after_discount) : 0) * service.qty),
                                            type: 'service',
                                            service_product_warranty_serial_old: product_warranty.serial_old,
                                            service_product_warranty_serial: product_warranty.serial,
                                            service_product_warranty_device_error_id: product_warranty.device_error_id,
                                        })
                                    }
                                }
                            }
                        })
                    }
                })
            })

            let total_amount_service_work = 0;
            this.extend_products.forEach (extend => {
                let product_extend = self.wr_service_contract.extend_products.find(pro => pro.product_id == extend.product_id && (pro.serial ? pro.serial == extend.serial : true));
                if (product_extend) {
                    extend.services.forEach (service => {
                        let service_extend = product_extend.services.find(ser => ser.service_id == service.service_id && ser.level_id == service.level_id);
                        total_amount_service_work += service_extend ? Number(service_extend.amount_after_discount || 0) : 0;
                    })
                }
            })

            this.extend_products.forEach (extend => {
                let product_extend = self.wr_service_contract.extend_products.find(pro => pro.product_id == extend.product_id && (pro.serial ? pro.serial_old == extend.serial_old : true));
                extend.services.forEach (service => {
                    if (service.is_completed) {
                        let service_extend = product_extend.services.find(ser => ser.service_id == service.service_id && ser.level_id == service.level_id);
                        let rate_work_allocated = total_amount_service_work ? (Number(service_extend.amount_after_discount || 0) / total_amount_service_work) : 0;
                        let discount_price = Number(self.wr_service_contract.work_maintain_discount) * rate_work_allocated;
                        let exist = services.find(ser => ser.type == 'work');
                        if (exist) {
                            exist.cost_price += Number(service_extend.cost_price);
                            exist.amount_cost_price += Number(service_extend.cost_price);
                            exist.price += Number(service_extend.price);
                            exist.amount += Number(service_extend.total_sell_price);
                            exist.price_after_extra += Number(service_extend.price_after_extra);
                            exist.amount_after_extra += Number(service_extend.amount_after_extra);
                            exist.rebate_price += Number(service_extend.amount_after_extra - service_extend.amount_after_discount);
                            exist.price_after_discount += Number(service_extend.price_after_discount);
                            exist.amount_after_discount += Number(service_extend.amount_after_discount);
                            exist.discount_price += Number(discount_price);
                        } else {
                            services.push({
                                service_id: '',
                                service_name: 'Công tháo lắp sửa chữa thiết bị',
                                qty: 1,
                                cost_price: Number(service_extend.cost_price),
                                amount_cost_price: Number(service_extend.cost_price),
                                price: Number(service_extend.price),
                                amount: Number(service_extend.total_sell_price),
                                price_extra: Number(service_extend.price_extra),
                                price_after_extra: Number(service_extend.price_after_extra),
                                amount_after_extra: Number(service_extend.amount_after_extra),
                                rebate_price: Number(service_extend.amount_after_extra - service_extend.amount_after_discount),
                                price_after_discount: Number(service_extend.price_after_discount),
                                amount_after_discount: Number(service_extend.amount_after_discount),
                                discount_price: Number(discount_price),
                                type: 'work'
                            });
                        }
                    }
                })

            })
            this.services = services;

            // console.log(this.services)
            // console.log(this.product_warrantys)
        }

        cost_name (cost_id) {
            const COST_NAMES = {
                1: "Chi phí đi lại (phương tiện đi lại + ăn uống, ...)",
                2: "Chi phí lưu trú",
                3: "Chi phí làm thêm ngoài giờ, ngày nghỉ, lễ",
                4: "Chi phí khác",
                5: "Chi phí vận chuyển"
            }
            return COST_NAMES[cost_id];
        }


        get delivery_costs () {
            return this.costs.filter(val => val.cost_id == 5);
        }

        get other_costs () {
            return this.costs.filter(val => val.cost_id != 5);
        }

        get total_service () {
            // console.log(this.services);
            let price = this.services.reduce((acc, cur) => {
                return acc + Number(cur.price || 0);
            }, 0);
            let amount = this.services.reduce((acc, cur) => {
                return acc + Number(cur.amount || 0);
            }, 0);
            let price_extra = this.services.reduce((acc, cur) => {
                return acc + Number(cur.price_extra || 0);
            }, 0);
            let price_after_extra = this.services.reduce((acc, cur) => {
                return acc + Number(cur.price_after_extra || 0);
            }, 0);
            let amount_after_extra = this.services.reduce((acc, cur) => {
                return acc + Number(cur.amount_after_extra || 0);
            }, 0);

            let vat_cost = amount_after_extra * this.wr_service_contract.vat_percent / 100;

            let rebate_price = this.services.reduce((acc, cur) => {
                return acc + Number(cur.rebate_price || 0);
            }, 0);
            let amount_after_discount = this.services.reduce((acc, cur) => {
                return acc + Number(cur.amount_after_discount || 0);
            }, 0);
            let discount_price = this.services.reduce((acc, cur) => {
                return acc + Number(cur.discount_price || 0);
            }, 0);

            let amount_discount = this.services.reduce((acc, cur) => {
                return acc + (Number(cur.discount_price) * (cur.qty || 0));
            }, 0);

            let cost_price = this.services.reduce((acc, cur) => {
                return acc + Number(cur.cost_price || 0);
            }, 0);

            return {
                price: price,
                amount: amount,
                price_extra: price_extra,
                price_after_extra: price_after_extra,
                amount_after_extra: amount_after_extra,
                rebate_price: rebate_price,
                amount_after_discount: amount_after_discount,
                discount_price: discount_price,
                amount_discount: amount_discount,
                cost_price: cost_price,
                vat_cost: vat_cost,
                amount_after_vat: amount_after_extra + vat_cost
            }
        }

        get total_cost () {
            let price_deli = this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur.price || 0);
            }, 0);
            let price_extra_deli = this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur.price_extra || 0);
            }, 0);
            let price_after_extra_deli= this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur.price_after_extra || 0);
            }, 0);
            let discount_deli = this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur.discount_value || 0);
            }, 0);
            let price_after_discount_deli = this.delivery_costs.reduce((acc, cur) => {
                return acc + Number(cur.price_after_discount || 0);
            }, 0);
            let vat_cost_deli = price_after_extra_deli * this.wr_service_contract.vat_percent / 100;

            let price_other = this.other_costs.reduce((acc, cur) => {
                return acc + Number(cur.price || 0);
            }, 0);
            let price_extra_other = this.other_costs.reduce((acc, cur) => {
                return acc + Number(cur.price_extra || 0);
            }, 0);
            let price_after_extra_other = this.other_costs.reduce((acc, cur) => {
                return acc + Number(cur.price_after_extra || 0);
            }, 0);
            let discount_other = this.other_costs.reduce((acc, cur) => {
                return acc + Number(cur.discount_value || 0);
            }, 0);
            let price_after_discount_other = this.other_costs.reduce((acc, cur) => {
                return acc + Number(cur.price_after_discount || 0);
            }, 0);
            let vat_cost_other = price_after_extra_other * this.wr_service_contract.vat_percent / 100;
            return {
                delivery_cost: {
                    price: price_deli,
                    price_extra: price_extra_deli,
                    price_after_extra: price_after_extra_deli,
                    discount: discount_deli,
                    price_after_discount: price_after_discount_deli,
                    vat_cost: vat_cost_deli,
                    price_after_vat: price_after_extra_deli + vat_cost_deli
                },
                other_cost: {
                    price: price_other,
                    price_extra: price_extra_other,
                    price_after_extra: price_after_extra_other,
                    discount: discount_other,
                    price_after_discount: price_after_discount_other,
                    vat_cost: vat_cost_other,
                    price_after_vat: price_after_extra_other + vat_cost_other
                }
            }
        }


        get submit_data () {
            return {
                wr_accounting_service_request_id: this.wr_accounting_service_request_id,
                wr_service_contract_id: this.wr_service_contract_id,
                wr_service_contract_code: this.wr_service_contract_code,
                wr_approve_result_id: this.wr_approve_result_id,
                wr_approve_result_code: this.wr_approve_result_code,
                customer_id: this.customer_id,
                customer_name: this.customer_name,
                services: this.services,
                costs: this.costs,
                total_service: this.total_service,
                total_cost: this.total_cost
            }
        }


    }
</script>
