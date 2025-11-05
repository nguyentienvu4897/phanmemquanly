app
    // filters
    .filter('toDate', function () {
        return function (items) {
            return items ? new Date(items) : null;
        };
    })
    .filter('my_number', function () {
        return function (x) {
            if (!x) return 0;
            x = roundNumber(x, 2);
            return x?.toLocaleString('en');
        };
    })
    .filter('numberDecimal4', function () {
        return function (x) {
            if (!x) return 0;
            return numberWithCommas(roundNumber(x, 4));
        };
    })
    .filter('round_number', function () {
        return function (x) {
            if (!x) return 0;
            x = roundNumber(x, 0);
            return x.toLocaleString('en');
        };
    })
    .filter('makePositive', function() {
        return function(num) {
            return Math.abs(num);
        }
    })
    .filter('numberOrHyphen', function () {
        return function (x) {
            if (x == 0 || !x) return '-';
            x = roundNumber(x, 2);
            return x?.toLocaleString('en');
        };
    })
    .filter('numberOrHyphenNotCommas', function () {
        return function (x) {
            if (x == 0 || !x) return '-';
            x = roundNumber(x, 0);
            return x?.toLocaleString('en');
        };
    })
    .filter('stringOrHyphen', function () {
        return function (x) {
            if (!x) return '___';
            return x;
        };
    })


    // directive
    .directive('format', ['$filter', function ($filter) {
        return {
            require: '?ngModel',
            link: function (scope, elem, attrs, ctrl) {
                if (!ctrl) return;
                elem.bind('input', function (event) {
                    var input = $(this).val();
                    input = input.replace(/[\D\s\._\-]+/g, "");
                    input = input ? parseInt(input, 10) : 0;
                    $(this).val((input === 0 ? "" : input.toLocaleString("en-US")));
                });
            }
        };
    }])
    .directive('ckEditor', function () {
        return {
            require: '?ngModel',
            scope: {
                height: '@'
            },
            link: function (scope, elm, attr, ngModel) {
                var ck = CKEDITOR.replace(elm[0], {
                    allowedContent: {
                        $1: {
                            // Use the ability to specify elements as an object.
                            elements: CKEDITOR.dtd,
                            attributes: true,
                            styles: true,
                            classes: true
                        }
                    },
                    disallowedContent: 'script; *[on*]',
                    height: scope.height || 350,
                    basicEntities: false,
                    enterMode: CKEDITOR.ENTER_DIV,
                    bodyClass: 'document-editor',
                    extraPlugins: 'tableresize,pastefromword,lineheight',
                    line_height: "1;1.2;1.5;2;3;4",
                    toolbar: [
                        {name: 'document', items: ['Source']},
                        {name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll']},
                        {
                            name: 'clipboard',
                            items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                        },
                        {name: 'forms', items: ['Checkbox', 'Radio']},
                        {name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat']},
                        {
                            name: 'paragraph',
                            items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock']
                        },
                        {name: 'insert', items: ['Image', 'Table', 'HorizontalRule', 'SpecialChar', 'PageBreak']},
                        '/',
                        {name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize', 'lineheight']},
                        {name: 'colors', items: ['TextColor', 'BGColor']},
                        {name: 'tools', items: ['Maximize']},
                    ],
                });

                if (!ngModel) return;

                ck.on('instanceReady', function () {
                    ck.setData(ngModel.$viewValue);
                });

                function updateModel() {
                    scope.$apply(function () {
                        ngModel.$setViewValue(ck.getData());
                    });
                }

                ck.on('change', updateModel);
                ck.on('key', updateModel);
                ck.on('dataReady', updateModel);
                ck.on('blur', updateModel);

                ck.on('pasteState', function () {
                    scope.$apply(function () {
                        ngModel.$setViewValue(ck.getData());
                    });
                });

                ngModel.$render = function (value) {
                    ck.setData(ngModel.$viewValue);
                };
            }
        };
    })
    .directive('ckEditorPrint', function () {
        return {
            require: '?ngModel',
            scope: {
                height: '@'
            },
            link: function (scope, elm, attr, ngModel) {
                var ck = CKEDITOR.replace(elm[0], {
                    allowedContent: {
                        $1: {
                            // Use the ability to specify elements as an object.
                            elements: CKEDITOR.dtd,
                            attributes: true,
                            styles: true,
                            classes: true
                        }
                    },
                    disallowedContent: 'script; *[on*]',
                    height: scope.height || 700,
                    basicEntities: false,
                    enterMode: CKEDITOR.ENTER_DIV,
                    bodyClass: 'document-editor',
                    extraPlugins: 'tableresize,pastefromword,lineheight',
                    line_height: "1;1.2;1.5;2;3;4",
                    toolbar: [
                        {name: 'document', items: ['Source']},
                        {name: 'editing', items: ['Find', 'Replace', '-', 'SelectAll']},
                        {
                            name: 'clipboard',
                            items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
                        },
                        {name: 'forms', items: ['Checkbox', 'Radio']},
                        {name: 'basicstyles', items: ['Bold', 'Italic', 'Underline', 'Strike', 'RemoveFormat']},
                        {
                            name: 'paragraph',
                            items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock']
                        },
                        {name: 'insert', items: ['Image', 'Table', 'HorizontalRule', 'SpecialChar', 'PageBreak']},
                        '/',
                        {name: 'styles', items: ['Styles', 'Format', 'Font', 'FontSize', 'lineheight']},
                        {name: 'colors', items: ['TextColor', 'BGColor']},
                        {name: 'tools', items: ['Maximize']},
                    ],
                    contentsCss: ['/css/yield-css/editor.css'],
                });

                if (!ngModel) return;

                ck.on('instanceReady', function () {
                    ck.setData(ngModel.$viewValue);
                });

                function updateModel() {
                    scope.$apply(function () {
                        ngModel.$setViewValue(ck.getData());
                    });
                }

                ck.on('change', updateModel);
                ck.on('key', updateModel);
                ck.on('dataReady', updateModel);
                ck.on('blur', updateModel);

                ck.on('pasteState', function () {
                    scope.$apply(function () {
                        ngModel.$setViewValue(ck.getData());
                    });
                });

                ngModel.$render = function (value) {
                    ck.setData(ngModel.$viewValue);
                };
            }
        };
    })
    .directive("dateForm", function () {
        return {
            restrict: "EA",
            require: "ngModel",
            link: function (scope, element, attrs, ngModel) {
                let options = {
                    timepicker: false,
                    format: "d/m/Y",
                    scrollMonth: false
                }
                if (attrs.maxToday && attrs.maxToday === 'true') {
                    options.maxDate = new Date(new Date().getFullYear(), new Date().getMonth(), new Date().getDate());
                }

                if(attrs.disabled) {
                    options.scrollInput = false;
                }

                $(element).datetimepicker(options);

                $(element).on("change", function () {
                    let val = $(this).val();
                    scope.$apply(function () {
                        //will cause the ng-model to be updated.
                        setTimeout(() => {
                            ngModel.$setViewValue(val);
                        });
                    });
                });

                if (ngModel) {

                    ngModel.$parsers.push(function (value) {
                        return dateSetter(value);
                    });

                    ngModel.$formatters.push(function (value) {
                        return dateGetter(value);
                    });

                }
            }
        };
    })
    .directive('myDatetimepicker', function() {
        return {
          restrict: 'A',
          require: 'ngModel',
          link: function(scope, element, attrs, ngModelCtrl) {
            // Cấu hình datetimepicker
            element.datetimepicker({
                timepicker: false,
                format: "d/m/Y",
                maxDate: new Date(),
                scrollMonth: false
            });

            // Lắng nghe sự kiện khi ngày thay đổi
            element.on('change', function() {
                // Cập nhật giá trị ngày trong ng-model
                scope.$apply(function() {
                ngModelCtrl.$setViewValue(element.val());
                });
            });
          }
        };
      })
      .directive('takePastdate', function() {
        return {
            restrict: 'A',
            require: 'ngModel',
            link: function(scope, element, attrs, ngModelCtrl) {
              // Lấy ngày hiện tại
              let today = new Date();
              today.setDate(today.getDate() - 1);

              // Cấu hình datetimepicker
              element.datetimepicker({
                  timepicker: false,
                  format: "d/m/Y",
                  maxDate: today, // Chặn ngày hiện tại và các ngày trong tương lai
                  scrollMonth: false
              });

              // Lắng nghe sự kiện khi ngày thay đổi
              element.on('change', function() {
                  // Cập nhật giá trị ngày trong ng-model
                  scope.$apply(function() {
                      ngModelCtrl.$setViewValue(element.val());
                  });
              });
            }
          };
      })
      .directive('myCompare', function() {
        return {
            restrict: 'A',
            require: 'ngModel',
            link: function(scope, element, attrs, ngModelCtrl) {
              // Cấu hình datetimepicker
              element.datetimepicker({
                timepicker: false,
                format: "d/m/Y",
                maxDate: new Date(),
                scrollMonth: false
              });

              // Lắng nghe sự kiện khi ngày thay đổi
              element.on('change', function() {
                // Cập nhật giá trị ngày trong ng-model
                scope.$apply(function() {
                  ngModelCtrl.$setViewValue(element.val());
                });

                // // Kiểm tra và ngăn chặn ngày không hợp lệ
                // var fromDate = ngModelCtrl.$name === 'from_date' ? ngModelCtrl.$modelValue : scope.form.from_date;
                // var toDate = ngModelCtrl.$name === 'to_date' ? ngModelCtrl.$modelValue : scope.form.to_date;

                // if (fromDate && toDate && fromDate > toDate) {
                //   if (ngModelCtrl.$name === 'from_date') {
                //     ngModelCtrl.$setViewValue(toDate);
                //     ngModelCtrl.$render();
                //   } else {
                //     ngModelCtrl.$setViewValue(fromDate);
                //     ngModelCtrl.$render();
                //   }
                // }
              });
            }
          };
      })
    .directive("currency", function () {
        return {
            restrict: "A",
            require: "ngModel",
            link: function (scope, element, attr, ngModel) {

                $(element).on("change input keyup", function () {
                    let val = $(this).val();
                    scope.$apply(function () {
                        setTimeout(() => {
                            ngModel.$modelValue = val;
                        });
                    });
                });

                if (ngModel) {

                    ngModel.$parsers.push(function (value) {
                        // console.log(value)
                        return parseNumberString(value);
                    });

                    ngModel.$formatters.push(function (value) {
                        return value != null ? Number(value).toLocaleString('en') : '';
                    });

                }
            }
        };
    })
    .directive("ngSelect2", function ($timeout) {
        return {
            restrict: 'AC',
            require: 'ngModel',
            link: function (scope, element, attrs) {

                $timeout(function () {
                    $(element).select2({allowClear: true, placeholder: 'Chọn'});
                });

                var refreshSelect = function () {
                    if (!element.select2Initialized) return;
                    $timeout(function () {
                        element.val('').trigger('change');
                    });
                };

                scope.$watch(attrs.ngModel, refreshSelect);
            }
        };
    })
    .directive("ngSelect2InModal", function ($timeout) {
        return {
            restrict: 'AC',
            require: 'ngModel',
            link: function (scope, element, attrs) {
                let modal = $(element).closest('.modal-content');
                $timeout(function () {
                    $(element).select2({allowClear: true, placeholder: 'Chọn', dropdownParent: modal});
                });

                var refreshSelect = function () {
                    if (!element.select2Initialized) return;
                    $timeout(function () {
                        element.val('').trigger('change');
                    });
                };

                scope.$watch(attrs.ngModel, refreshSelect);
            }
        };
    })
    .directive("ngSelect2Customer", function ($timeout) {
        return {
            restrict: 'AC',
            require: 'ngModel',
            link: function (scope, element, attrs) {

                $timeout(function () {
                    $(element).select2({
                        placeholder: "Nhập tên, số điện thoại hoặc mã KH để tìm kiếm.",
                        allowClear: true,
                        ajax: {
                            delay: 350,
                            url: urlSearchCustomer,
                            data: function (params) {
                                return {
                                    keywords: params.term
                                };
                            },
                            dataType: 'json',
                            processResults: function (data) {
                                let customers = data.data.map(c => { return  {id: c.id, text: (c.code + ' - ' + c.fullname)}})
                                return {
                                    results: customers
                                };
                            }
                        }
                    });
                });

                var refreshSelect = function () {
                    if (!element.select2Initialized) return;
                    $timeout(function () {
                        element.val('').trigger('change');
                    });
                };

                scope.$watch(attrs.ngModel, refreshSelect);
            }
        };
    })
    .directive("ngTag", function ($timeout) {
        return {
            restrict: 'AC',
            require: 'ngModel',
            link: function (scope, element, attrs, ngModel) {

                $timeout(function () {
                    $(element).select2({
                        tags: true,
                    });
                });
            }
        };
    })
    .directive("ngTaginput", function ($timeout) {
        return {
            restrict: 'AC',
            require: 'ngModel',
            link: function (scope, element, attrs) {

                $timeout(function () {
                    $(element).tagsinput();
                });

            }
        };
    })
    .directive("onlyNumber", function ($timeout) {
        return {
            restrict: 'EA',
            require: 'ngModel',
            link: function (scope, element, attrs, ngModel) {
                function removeTrailingZeros(value) {
                    if (typeof value === "number") {
                        value = value.toString(); // Chuyển số thành chuỗi
                    }
                    if (typeof value === "string" && value.includes(".")) {
                        let parts = String(value).split(".");
                        parts[1] = parts[1].replace(/0+$/, ""); // Loại bỏ số 0 cuối
                        if (!parts[1]) return parts[0]; // Nếu không còn phần thập phân, chỉ giữ phần nguyên
                        return parts.join(".");
                    }
                    return value;
                }
                // Xử lý giá trị ban đầu khi directive được khởi tạo
                $timeout(function () {
                    let initialValue = removeTrailingZeros(ngModel.$modelValue);
                    if (initialValue !== ngModel.$modelValue) {
                        ngModel.$setViewValue(initialValue);
                        ngModel.$render();
                    }
                });
                scope.$watch(attrs.ngModel, function (newValue, oldValue) {
                    if (newValue) {
                        let spiltArray = String(newValue).split("");

                        if (attrs.allowNegative === "false") {
                            if (spiltArray[0] === '-') {
                                newValue = newValue.replace("-", "");
                                ngModel.$setViewValue(removeZeros(newValue));
                                ngModel.$render();
                            }
                        }

                        if (attrs.allowDecimal === "false") {
                            newValue = parseInt(newValue);
                            ngModel.$setViewValue(removeZeros(newValue));
                            ngModel.$render();
                        }

                        if (attrs.allowDecimal !== "false") {
                            if (attrs.decimalUpto) {
                                let n = String(newValue).split(".");
                                if (n[1]) {
                                    let n2 = n[1].slice(0, attrs.decimalUpto);
                                    newValue = [n[0], n2].join(".");
                                    ngModel.$setViewValue(removeZeros(newValue));
                                    ngModel.$render();
                                }
                            }
                        }

                        if (attrs.allowDecimal !== "false") {
                            if (attrs.decimalUpto2) {
                                let n = String(newValue).split(".");
                                if (n[1]) {
                                    let n2 = n[1].slice(0, attrs.decimalUpto2);
                                    newValue = [n[0], n2].join(".");
                                    ngModel.$setViewValue(newValue);
                                    ngModel.$render();
                                }
                            }
                        }

                        if (attrs.maxValue) {
                            newValue = Number(newValue);
                            const maxValue_ = Number(attrs.maxValue);
                            if (newValue > maxValue_) {
                                newValue = maxValue_;
                                ngModel.$setViewValue(removeZeros(newValue));

                                ngModel.$render();
                            }
                        }

                        if (spiltArray.length === 0) return;
                        if (spiltArray.length === 1 && (spiltArray[0] === '-' || spiltArray[0] === '.')) return;
                        if (spiltArray.length === 2 && newValue === '-.') return;

                        /*Check it is number or not.*/
                        if (isNaN(newValue)) {
                            ngModel.$setViewValue(oldValue || '');
                            ngModel.$render();
                        }
                    }
                });
                // Xử lý loại bỏ số 0 không cần thiết khi rời khỏi ô nhập
                element.on("blur", function () {
                    let newValue = removeTrailingZeros(ngModel.$viewValue);
                    if (newValue !== ngModel.$viewValue) {
                        ngModel.$setViewValue(newValue);
                        ngModel.$render();
                    }
                });
            }
        };
    })
    .directive("onlyNumberComas", function ($timeout) {
        return {
            restrict: 'A',
            require: 'ngModel',
            link: function (scope, element, attrs, ngModel) {
                ngModel.$parsers.push(function (value) {
                    // Kiểm tra xem giá trị có phải là chuỗi không
                    if (value == undefined || value == null) {
                        value = '';
                    } else if (typeof value !== 'string') {
                        value = value.toString();
                    }

                    // Chuyển đổi giá trị nhập vào thành số
                    let parsedValue = parseFloat(value.replace(/,/g, '').replace(/[^\d.]/g, ''));

                    if (!isNaN(parsedValue)) {
                        // Kiểm tra sau dấu chấm không có bất kỳ số nào
                        if (value.indexOf('.') !== -1) {
                            let decimalPart = value.split('.')[1];
                            if (decimalPart === undefined ||  decimalPart === '') {
                                return parsedValue;
                            }
                        }
                        // Giới hạn số thập phân
                        parsedValue = parseFloat(parsedValue.toFixed(2));

                        // Định dạng số và cập nhật giá trị trong mô hình
                        let formattedValue = parsedValue.toLocaleString('en');
                        ngModel.$setViewValue(formattedValue);
                        ngModel.$render();

                        return parsedValue;
                    }

                    // Trả về giá trị gốc nếu không phải là số
                    return value;
                });

                // Định dạng giá trị mô hình khi được hiển thị
                ngModel.$formatters.push(function (value) {
                    if (value == undefined || value == null) {
                        value = '';
                    } else if (typeof value !== 'string') {
                        value = value.toString();
                    }
                    return value ? parseFloat(value.replace(/[^\d.]/g, '')).toLocaleString('en') : '';
                });

                // Sự kiện người dùng nhập trên trường input
                element.on('input', function () {
                    $timeout(function () {
                        scope.$apply();
                    });
                });

                // Ngăn chặn sự kiện mặc định xử lý khi người dùng nhấn phím
                element.on('keypress', function (event) {
                    // Nếu ký tự là dấu chấm và dấu chấm đã xuất hiện trong giá trị
                    if (event.key === '.' && element.val().includes('.')) {
                        event.preventDefault();
                    }

                    // Ngăn chặn các ký tự khác không phải là số và dấu chấm
                    if (!/[0-9.]/.test(event.key)) {
                        event.preventDefault();
                    }
                });
            }
        };
    })
    .directive('allowDecimals', function () {
        return {
            restrict: 'A',
            require: 'ngModel',
            link: function (scope, element, attrs, ngModel) {
                element.on('input', function () {
                    let value = element.val();
                    if (!value.match(/^\d*\.?\d*$/)) {
                        ngModel.$setViewValue(ngModel.$modelValue);
                        ngModel.$render();
                    }
                });
            }
        };
    })
    .directive('compile', ['$compile', function ($compile) {
        return function(scope, element, attrs) {
            scope.$watch(
                function(scope) {
                    // watch the 'compile' expression for changes
                    return scope.$eval(attrs.compile);
                },
                function(value) {
                    // when the 'compile' expression changes
                    // assign it into the current DOM
                    element.html(value);

                    // compile the new DOM and link it to the current
                    // scope.
                    // NOTE: we only compile .childNodes so that
                    // we don't get into infinite loop compiling ourselves
                    $compile(element.contents())(scope);
                }
            );
        };
    }])
    .directive('inputGroupPercent', function() {
        return {
            restrict: 'E',
            scope: {
                percent: '=',
                value: '=',
                amount: '=',
                disabled: '=',
                reCalculatePercent: '='
            },
            link: function(scope) {
                scope.initComponent = true;
                if (!scope.amount) scope.amount = 0;
                scope.currentChange = '';
                scope.updatePercent = function () {
                    if (scope.currentChange === 'percent') {
                        if (scope.percent >= 100) scope.percent = 100;
                        scope.amount = Math.round(scope.percent * scope.value / 100)
                    }
                }

                scope.updateAmount = function () {
                    if (scope.currentChange === 'amount' || scope.currentChange === 'percent') {
                        if (scope.amount >= scope.value) scope.amount = scope.value;
                        scope.percent = scope.amount / scope.value * 100;
                    }
                }

                scope.$watch('value', function () {
                    if(!scope.value && (!scope.percent || !scope.amount)) {
                        scope.amount = 0;
                        return;
                    }

                    if (scope.initComponent) {
                        if (!parseFloat(scope.percent) && parseFloat(scope.amount)) {
                            scope.percent = scope.amount / scope.value * 100;
                        } else if (parseFloat(scope.percent) && !parseFloat(scope.amount)) {
                            scope.amount = Math.round(scope.percent * scope.value / 100)
                        }
                    }
                    if (scope.percent && scope.value && !scope.initComponent) {
                        if (scope.reCalculatePercent) {
                            scope.percent =scope.amount / scope.value * 100
                        } else {
                            scope.amount = Math.round(scope.percent * scope.value / 100)
                        }
                    } else {
                        scope.initComponent = false
                    }
                })
            },
            template: `
                <div class="input-group mb-0">
                    <input class="form-control text-right" type="text"
                           only-number decimal-upto="2"
                           ng-change="updatePercent()" ng-model="percent"
                           ng-keypress="currentChange = 'percent'"
                           ng-paste="currentChange = 'percent'; updateAmount()"
                           ng-disabled="disabled">
                    <span class="input-group-addon"> % </span>
                    <input class="form-control text-right" currency type="text"
                            ng-change="updateAmount()" ng-model="amount"
                            ng-keypress="currentChange = 'amount'"
                            ng-paste="currentChange = 'amount'; updateAmount()"
                            ng-disabled="disabled">
                    <span class="help-block"></span>
                </div>
            `
        };
    })
    .directive("select2Employee", function ($timeout) {
        return {
            restrict: 'AC',
            require: 'ngModel',
            scope: {
                departmentId: '=?',
                getByCompany: '='
            },
            link: function (scope, element, attrs) {
                if (angular.isUndefined(scope.getByCompany)) {
                    scope.getByCompany = 1; // Giá trị mặc định
                }
                $timeout(function () {
                    $(element).select2({
                        allowClear: true,
                        placeholder: 'Chọn nhân viên',
                        ajax: {
                            delay: 350,
                            url: `/admin/employees/searchEmployeeByKeyword?get-by-company=${scope.getByCompany}`,
                            data: function (params) {
                                return {
                                    keywords: params.term,
                                    department_id: scope.departmentId,
                                };
                            },
                            dataType: 'json',
                            processResults: function (data) {
                                let customers = data.data.map(c => { return  {id: c.id, text: (c.info.code + ' - ' + c.info.fullname + ' - ' + c.info.department.code)}})
                                return {
                                    results: customers
                                };
                            }
                        }
                    });
                });

                const refreshSelect = function () {
                    if (!element.select2Initialized) return;
                    $timeout(function () {
                        element.trigger('change');
                    });
                };

                scope.$watch(attrs.ngModel, refreshSelect);
            }
        };
    })
    .directive('implementEmployees', function() {
        return {
            restrict: 'E',
            scope: {
                departments: '=',
                department: '=',
                departmentsSupport: '=',
                disabled: '='
            },
            link: function(scope) {
                scope.departmentsAvailable = scope.departments.filter(d => d.id !== scope.department.department_id)
                scope.addEmployee = function () {
                    scope.department.employees.push({contribution_rate: 0})
                }

                scope.getDepartmentsAvailable = function (department_id) {
                    const departmentsAvailable = scope.departments.filter(d => d.id !== scope.department.department_id);
                    const used = scope.departmentsSupport.map(d => d.department_id).filter(d => d != department_id);
                    return departmentsAvailable.filter(val => !arrayInclude(used, val.id));
                }

                scope.removeEmployee = function (idx) {
                    scope.department.employees.splice(idx, 1)
                }

                scope.addSupportEmployee = function (idx) {
                    if (!scope.departmentsSupport[idx].department_id) {
                        toastr.warning('Vui lòng chọn phòng ban hỗ trợ.');
                    } else {
                        scope.departmentsSupport[idx].employees.push({contribution_rate: 0})
                    }
                }

                scope.removeSupportEmployee = function (ds, idx) {
                    ds.employees.splice(idx, 1);
                }

                scope.selectedDepartmentSupport = function (newValue, oldValue, idx) {
                    if (oldValue) {
                        const hasValue = scope.departmentsSupport[idx].employees.some(e => e.employee_id)
                        if (hasValue) {
                            let self = scope;
                            self.departmentsSupport[idx].employees = self.departmentsSupport[idx].employees.map(e => {
                                return {employee_id: null, percent: e.percent}
                            })
                        }
                    }
                }
            },
            template: `
                <div class="row mb-2">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label text-bold-small">Phòng ban thực hiện</label>
                            <select class="form-control" disabled>
                                <option><% department.name || department.department_name %></option>
                            </select>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group mb-0">
                                    <label class="form-label text-bold-small">Nhân viên thực hiện</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="form-label text-bold-small">% hưởng</label>
                                </div>
                            </div>
                            <div class="col-md-1">

                            </div>
                        </div>
                        <div class="row" ng-repeat="employee in department.employees track by $index">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <select class="form-control"
                                        select2-employee
                                        ng-disabled="employee.is_current_user || disabled"
                                        ng-model="employee.employee_id"
                                        department-id="department.department_id"
                                        get-by-company="0">
                                        <option selected>
                                            <% employee.employee_code %> - <% employee.employee_name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 p-0">
                                <div class="form-group">
                                    <input class="form-control" ng-model="employee.contribution_rate" only-number
                                        allow-decimal="false" max-value="100" ng-disabled="disabled">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group" ng-if="!employee.is_current_user && !disabled">
                                    <button class="btn btn-danger btn-sm" ng-click="removeEmployee($index)">
                                        <i class="fa fa-trash-o"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="row" ng-if="!disabled">
                            <div class="col-md-6">
                                <button class="btn btn-primary" type="button" ng-click="addEmployee()">
                                    <i class="fa fa-plus-circle"></i> Thêm nhân viên thực hiện
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4" ng-repeat="ds in departmentsSupport">
                        <div class="form-group custom-group">
                            <label class="form-label text-bold-small">Phòng ban hỗ trợ <% $index + 1 %></label>
                            <select class="form-control select2-<% $index %>" ng-select2
                                ng-disabled="disabled"
                                ng-change="selectedDepartmentSupport(ds.department_id, '{{ds.department_id}}', $index)"
                                ng-model="ds.department_id">
                                <option value="">Chọn phòng hỗ trợ</option>
                                <option ng-repeat="d in getDepartmentsAvailable(ds.department_id)" value="<% d.id %>" ng-selected="d.id == ds.department_id">
                                    <% d.name %>
                                </option>
                            </select>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group mb-0">
                                    <label class="form-label text-bold-small">Nhân viên hỗ trợ</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="form-label text-bold-small">% hưởng</label>
                                </div>
                            </div>
                            <div class="col-md-1">

                            </div>
                        </div>
                        <div class="row" ng-repeat="employee in ds.employees">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <select class="form-control"
                                        select2-employee
                                        ng-model="employee.employee_id"
                                        ng-disabled="disabled"
                                        department-id="ds.department_id"
                                        get-by-company="0">
                                        <option selected>
                                            <% employee.employee_code %> - <% employee.employee_name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 p-0">
                                <div class="form-group">
                                    <input class="form-control" ng-model="employee.contribution_rate"
                                        only-number allow-decimal="false"" max-value="100" ng-disabled="disabled">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group" ng-if="!disabled">
                                    <button class="btn btn-danger btn-sm" ng-click="removeSupportEmployee(ds, $index)">
                                        <i class="fa fa-trash-o"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="row" ng-if="!disabled">
                            <div class="col-md-6">
                                <button class="btn btn-primary" type="button" ng-click="addSupportEmployee($index)">
                                    <i class="fa fa-plus-circle"></i> Thêm nhân viên hỗ trợ
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `
        };
    })
    .directive('ztImplementEmployees', function() {
        return {
            restrict: 'E',
            scope: {
                departments: '=',
                department: '=',
                departmentsSupport: '=',
                disabled: '=',
                errors: '='
            },
            link: function(scope) {
                scope.departmentsAvailable = scope.departments.filter(d => d.id !== scope.department.department_id)
                scope.addEmployee = function () {
                    scope.department.employees.push({contribution_rate: 0})
                }

                scope.getDepartmentsAvailable = function (department_id) {
                    const departmentsAvailable = scope.departments.filter(d => d.id !== scope.department.department_id);
                    const used = scope.departmentsSupport.map(d => d.department_id).filter(d => d != department_id);
                    return departmentsAvailable.filter(val => !arrayInclude(used, val.id));
                }

                scope.removeEmployee = function (idx) {
                    scope.department.employees.splice(idx, 1)
                }

                scope.addSupportEmployee = function (idx) {
                    if (!scope.departmentsSupport[idx].department_id) {
                        toastr.warning('Vui lòng chọn phòng ban hỗ trợ.');
                    } else {
                        scope.departmentsSupport[idx].employees.push({contribution_rate: 0})
                    }
                }

                scope.removeSupportEmployee = function (ds, idx) {
                    ds.employees.splice(idx, 1);
                }

                scope.selectedDepartmentSupport = function (newValue, oldValue, idx) {
                    if (oldValue) {
                        const hasValue = scope.departmentsSupport[idx].employees.some(e => e.id)
                        if (hasValue) {
                            let self = scope;
                            swal({
                                title: "Nếu bạn hủy tất cả báo giá, các thông tin đã nhập sẽ bị hủy!",
                                text: "Bạn có chắc chắn muốn thực hiện?",
                                type: "warning",
                                showCancelButton: true,
                                confirmButtonClass: "btn-danger",
                                confirmButtonText: "Xác nhận",
                                cancelButtonText: "Hủy",
                                closeOnConfirm: true,
                                closeOnCancel: true
                            }, function (isConfirm) {
                                if (!isConfirm) {
                                    self.departmentsSupport[idx].department_id = oldValue;
                                } else {
                                    self.departmentsSupport[idx].employees = self.departmentsSupport[idx].employees.map(e => {
                                        return {id: null, percent: e.percent}
                                    })
                                }

                                $('.select2-'+idx).trigger('change');
                            })
                        }
                    }
                }
            },
            template: `
                <div class="row mb-2">
                    <div class="col-md-4">
                        <div class="form-group custom-group">
                            <label class="form-label text-bold-small">Phòng ban thực hiện</label>
                            <select class="form-control" disabled>
                                <option><% department.name || department.department_name %></option>
                            </select>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group mb-0">
                                    <label class="form-label text-bold-small">Nhân viên thực hiện</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="form-label text-bold-small">% hưởng</label>
                                </div>
                            </div>
                            <div class="col-md-1">

                            </div>
                        </div>
                        <div class="row" ng-repeat="employee in department.employees track by $index">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <select class="form-control"
                                        select2-employee
                                        ng-disabled="employee.is_current_user || disabled"
                                        ng-model="employee.employee_id"
                                        department-id="department.department_id">
                                        <option selected>
                                            <% employee.employee_code %> - <% employee.employee_name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 p-0">
                                <div class="form-group">
                                    <input class="form-control" ng-model="employee.contribution_rate" only-number
                                        allow-decimal="false" max-value="100" ng-disabled="disabled">
                                </div>
                            </div>
                        </div>
                        <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['department_main'][0] %></strong>
                        </span>
                    </div>


                    <div class="col-md-4" ng-repeat="ds in departmentsSupport">
                        <div class="form-group custom-group">
                            <label class="form-label text-bold-small">Phòng ban hỗ trợ <% $index + 1 %></label>
                            <select class="form-control select2-<% $index %>" ng-select2
                                disabled
                                ng-change="selectedDepartmentSupport(ds.department_id, '{{ds.department_id}}', $index)"
                                ng-model="ds.department_id">
                                <option value="">Chọn phòng hỗ trợ</option>
                                <option ng-repeat="d in getDepartmentsAvailable(ds.department_id)" value="<% d.id %>" ng-selected="d.id == ds.department_id">
                                    <% d.name %>
                                </option>
                            </select>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group mb-0">
                                    <label class="form-label text-bold-small">Nhân viên hỗ trợ</label>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label class="form-label text-bold-small">% hưởng</label>
                                </div>
                            </div>
                            <div class="col-md-1">

                            </div>
                        </div>
                        <div class="row" ng-repeat="employee in ds.employees">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <select class="form-control"
                                        select2-employee
                                        ng-model="employee.employee_id"
                                        disabled
                                        department-id="ds.department_id">
                                        <option selected>
                                            <% employee.employee_code %> - <% employee.employee_name %>
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 p-0">
                                <div class="form-group">
                                    <input class="form-control" ng-model="employee.contribution_rate"
                                        only-number allow-decimal="false"" max-value="100" ng-disabled="disabled">
                                </div>
                            </div>
                            <span class="invalid-feedback d-block" role="alert">
                                <strong><% errors['department_support'][0] %></strong>
                             </span>
                        </div>
                    </div>
                </div>
            `
        };
    })
    .directive("select2Road", function ($timeout) {
        return {
            restrict: 'AC',
            require: 'ngModel',
            scope: {
            },
            link: function (scope, element, attrs) {
                $timeout(function () {
                    $(element).select2({
                        allowClear: true,
                        ajax: {
                            delay: 350,
                            url: '/admin/roads/searchRoadByName',
                            data: function (params) {
                                return {
                                    keywords: params.term,
                                };
                            },
                            dataType: 'json',
                            processResults: function (data) {
                                return {
                                    results: [...data.data]
                                };
                            }
                        }
                    });
                });

                const refreshSelect = function () {
                    if (!element.select2Initialized) return;
                    $timeout(function () {
                        element.trigger('change');
                    });
                };

                scope.$watch(attrs.ngModel, refreshSelect);
            }
        };
    })
    .directive('myEnter', function () {
        return function (scope, element, attrs) {
            element.bind("keydown keypress", function (event) {
                if(event.which === 13) {
                    scope.$apply(function (){
                        scope.$eval(attrs.myEnter);
                    });

                    event.preventDefault();
                }
            });
        };
    });
    // .directive('ngMin', function() {
    //     return {
    //         restrict: 'A',
    //         require: 'ngModel',
    //         link: function(scope, elem, attr, ctrl) {
    //             // scope.$watch(attr.ngMin, function() {
    //             //     ctrl.$setViewValue(ctrl.$viewValue);
    //             // });
    //             var minValidator = function(value) {
    //                 var min = attr.ngMin || 0;
    //
    //                 if (parseNumberString(value) < min) {
    //                     ctrl.$setValidity('ngMin', true);
    //                     console.log(min);
    //                     return (min);
    //                 } else {
    //                     ctrl.$setValidity('ngMin', true);
    //                     console.log(value);
    //                     return (value);
    //                 }
    //             };
    //
    //             ctrl.$parsers.push(minValidator);
    //             ctrl.$formatters.push(minValidator);
    //         }
    //     };
    // });
    app.directive('popoverErrorFile', function($timeout, $compile, $rootScope) {
        return {
            restrict: 'A',
            link: function(scope, element, attrs) {
                function initializePopover(content) {
                    if ($(element).data('bs.popover')) {
                        $(element).popover('dispose'); // Hủy bỏ instance popover hiện tại trước khi khởi tạo mới
                    }
                    $(element).popover({
                        placement: 'bottom',
                        container: 'body',
                        html: true,
                        trigger: 'hover',
                        content: function() {
                            return content; // Sử dụng biến content mới nhất
                        }
                    });
                }

                attrs.$observe('errorContent', function(newValue) {
                    var content = '<span class="invalid-feedback d-block" role="alert"><strong>' + newValue + '</strong></span>';
                    initializePopover(content); // Khởi tạo lại popover với nội dung mới
                });

                $timeout(function() {
                    var initialContent = '<span class="invalid-feedback d-block" role="alert"><strong>' + (attrs.errorContent || 'Không hợp lệ') + '</strong></span>';
                    initializePopover(initialContent); // Khởi tạo ban đầu cho popover
                }, 0);
            }
        };
    });

