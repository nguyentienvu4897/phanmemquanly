let column_data;

$(document).ready(function () {
    $.datetimepicker.setLocale('vi');
    $('body').on('focus', ".date", function () {

        $(this).datetimepicker({
            timepicker: false,
            format: 'd/m/Y',
            scrollMonth : false,
            onGenerate: function(time, el){
                if (!el[0].datepicker) el.datetimepicker('show');
                el[0].datepicker = true;
            },
        });
    })

    $('body').on('focus', ".datetime", function () {
        $(this).datetimepicker({
            format: 'H:i d/m/Y',
            scrollMonth : false,
            onGenerate: function(time, el){
                if (!el[0].datepicker) el.datetimepicker('show');
                el[0].datepicker = true;
            },
        });
    })

    $('select.select2').select2();

    $(document).on('focus', 'select.select2-dynamic', function() {
        $(this).select2().select2('open');
    })

    $(document).on('focus', 'select.select2-dynamic-modal', function() {
        let modal = $(this).closest('.modal-content');
        $(this).select2({
            dropdownParent: modal
        }).select2('open');
    })

    $(document).on('show.bs.modal', '.modal', function() {
        let modal = $(this).find('.modal-content');
        $(this).find('.select2-in-modal').each(function() {
            $(this).select2({
                dropdownParent: modal,
            });
        })
    })

	$(document).on('focus', 'select.select2-ajax', function() {
		let self = this;
		let option = {
			ajax: {
				url: $(this).data('url'),
				data: function (params) {
					var query = {
						search: params.term,
						keywords: params.term,
					}
					return query;
				},
				processResults: function (data) {
					return {
						results: [{id: "0", text: $(self).data('placeholder')}, ...data.data]
					};
				},
			},
			placeholder: $(this).data('placeholder'),
			allowClear: true
		}
        $(this).select2(option).select2('open');
    })

    $(document).on('focus', 'select.select2-ajax-modal', function() {
		let self = this;
		let modal = $(this).closest('.modal-content');
		let option = {
			ajax: {
				url: $(this).data('url'),
				data: function (params) {
					var query = {
						search: params.term,
						keywords: params.term,
					}
					return query;
				},
				processResults: function (data) {
					return {
						results: data.data
					};
				}
			},
			dropdownParent: modal,
			placeholder: $(this).data('placeholder'),
			allowClear: true
		}
        $(this).select2(option).select2('open');
    })

    $('body').tooltip({
        selector: '[data-toggle="tooltip"]'
    });

    $(document).on('input', '.telephone-input', function(e) {
        var input = $(this).val();
        var newValue = input.replace(/\D/g, '');
        $(this).val(newValue);
    })

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        }
    });

    $('.modal').on("hidden.bs.modal", function (e) { //fire on closing modal box
        if ($('.modal:visible').length) { // check whether parent modal is opend after child modal close
            $('body').addClass('modal-open'); // if open mean length is 1 then add a bootstrap css class to body of the page
        }
    });

});

$(document).ready(function () {
    function formatNumber(n) {
        // format number 1000000 to 1,234,567
        return n.replace(/\D/g, "").replace(/\B(?=(\d{3})+(?!\d))/g, ",")
    }

    function formatCurrency(input) {
        // get input value
        let input_val = input.val();

        // don't validate empty input
        if (input_val === "") { return; }

        // original length
        let original_len = input_val.length;

        // initial caret position
        let caret_pos = input.prop("selectionStart");


        input_val = formatNumber(input_val);

        // send updated string to input
        input.val(input_val);

        // put caret back in the right position
        let updated_len = input_val.length;
        caret_pos = updated_len - original_len + caret_pos;
        input[0].setSelectionRange(caret_pos, caret_pos);
    }
    $('body').on('keyup', "input[data-type='currency']", function () {
        formatCurrency($(this));
    });

    $(document).on("keydown", ".only-number", (function (e) {
        // Allow: backspace, delete, tab, escape, enter and .
        if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 110, 189, 190]) !== -1 ||
            // Allow: Ctrl/cmd+A
            (e.keyCode === 65 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: Ctrl/cmd+C
            (e.keyCode === 67 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: Ctrl/cmd+V
            (e.keyCode === 86 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: Ctrl/cmd+X
            (e.keyCode === 88 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: home, end, left, right
            (e.keyCode >= 35 && e.keyCode <= 39)) {
            // let it happen, don't do anything
            return;
        }
        // Ensure that it is a number and stop the keypress
        if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
            e.preventDefault();
        }
    }));

    $(document).on("keydown", ".only-number-decimal", (function (e) {
        // Allow: backspace, delete, tab, escape, enter, ., and -
        if (
            $.inArray(e.keyCode, [46, 8, 9, 27, 13, 110, 189, 190]) !== -1 ||
            // Allow: Ctrl/cmd+A
            (e.keyCode === 65 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: Ctrl/cmd+C
            (e.keyCode === 67 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: Ctrl/cmd+V
            (e.keyCode === 86 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: Ctrl/cmd+X
            (e.keyCode === 88 && (e.ctrlKey === true || e.metaKey === true)) ||
            // Allow: home, end, left, right
            (e.keyCode >= 35 && e.keyCode <= 39)
        ) {
            // let it happen, don't do anything
            return;
        }

        // Get the current value and the proposed value after keypress
        var currentValue = $(this).val();
        var proposedValue = currentValue + String.fromCharCode(e.keyCode);

        // Ensure that it is a number with at most 2 decimal places
        if (
            !/^\d*\.?\d{0,2}$/.test(proposedValue) ||
            (proposedValue.indexOf(".") !== -1 && proposedValue.split(".")[1].length > 2)
        ) {
            e.preventDefault();
        }
    }));
});

var formatDateToShow = function(date) {
    if(!date || date == '') return date;
    return moment(date, "YYYY-MM-DD").format("DD/MM/YYYY");
};

var i18nDataTable = {
    "processing": "<div id='loader'>Đang tải dữ liệu!</div>",
    "search": "Tìm kiếm",
    "emptyTable": "Không có dữ liệu",
    "info": "Đang xem _START_ đến _END_ trong tổng số _TOTAL_ mục",
    "infoEmpty": "Đang xem 0 đến 0 trong tổng số 0 mục",
    "infoFiltered": "(lọc từ tổng cộng _MAX_ mục)",
    "infoPostFix": "",
    "thousands": ",",
    "lengthMenu": "Xem _MENU_ mục",
    "loadingRecords": "Loading...",
    "zeroRecords": "Không tìm thấy dữ liệu",
    "paginate": {
        "first": "Đầu tiên",
        "last": "Cuối cùng",
        "next": "Sau",
        "previous": "Trước"
    },
};

function clone(json) {
    return JSON.parse(JSON.stringify(json));
}

// Fix Menu top when scroll page
var topmenu = document.getElementById("top_menu");
if (topmenu) {
    var sticky = topmenu.offsetTop;
    window.onscroll = function() {ScrollPage()};
}

function ScrollPage() {
  if (window.pageYOffset > sticky) {
    topmenu.classList.add("sticky");
  } else {
    topmenu.classList.remove("sticky");
  }
}

function jsonCopy(src) {
    return JSON.parse(JSON.stringify(src));
}

function buildQueryString(params) {
    const queryString = Object.keys(params).filter(key => params[key] && (!(params[key] instanceof Array) || params[key].length > 0)).map(key => {
        if (!(params[key] instanceof Array)) return `${key}=${encodeURIComponent(params[key])}`
        return params[key].filter(v => v).map(v => `${key}=${encodeURIComponent(v)}`).join('&')
    }).join('&')
    return queryString ? `?${queryString}` : ''
}

function parseNumberString(numberString, ignore_decimal = false) {
    if (!numberString && numberString !== 0) return null;
    numberString = numberString.toString().replace(/,/g, '');
    let number =  parseFloat(numberString);
    if (ignore_decimal) {
        number = Math.round(number * Math.pow(10, 0)) / Math.pow(10, 0);
    }
    return number;
};

function numberWithCommas(x) {
    let parts = x.toString().split(".");
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    return parts.join(".");
}

function parseNumberStringForeign(numberString, decimlPlace = 2) {
    let str = numberString.toString();
    const globalRegex = /\.\d\d/g;
    if (globalRegex.test(str)) {
        numberString = this.roundNumber(str, decimlPlace);
    }
    if (!numberString && numberString !== 0) return null;
    return numberString.toString().replace(/,/g, '');
}

function numberToStringForeign(x) {
    let is_minus = false;
    if (x < 0) is_minus = true;
    let result = x.toString().replace(/(?!\.)\D/g, "")
        .replace(/(?<=\..*)\./g, "")
        .replace(/(?<=\.\d\d).*/g, "")
        .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    return is_minus ? ('-'+ result) : result;
}

function parseNumberStringWithDecimal(numberString, decimlPlace = 2) {
    // let str = numberString.toString();
    // const globalRegex = /\.\d\d/g;
    // if (globalRegex.test(str)) {
    //     numberString = roundNumber(str, decimlPlace);
    // }
    // if (!numberString && numberString !== 0) return null;
    // return numberString.toString().replace(/,/g, '');
    return this.parseNumberString(numberString, true)
}

function numberWithDecimal(x) {
    // let is_minus = false;
    // if (x < 0) is_minus = true;
    // let result = x.toString().replace(/(?!\.)\D/g, "")
    //     .replace(/(?<=\..*)\./g, "")
    //     .replace(/(?<=\.\d\d).*/g, "")
    //     .replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    // return is_minus ? ('-'+ result) : result;
    return this.roundNumberToString(x, 0);
}

function roundNumberToString(number, decimlPlace = 1) {
    number = parseNumberString(number);
    if (!number && number !== 0) return null;
    let result = Math.round(number * Math.pow(10, decimlPlace)) / Math.pow(10, decimlPlace);
    return result.toLocaleString('en');
}

function removeZeros(number) {
    return number.toString().replace(/(\.0*|(?<=(\..*))0*)$/, '')
};

function roundNumber(number, decimlPlace = 1) {
    number = parseNumberString(number);
	if (!number && number !== 0) return null;
    return Math.round(number * Math.pow(10, decimlPlace)) / Math.pow(10, decimlPlace);
}

function roundDown(number, decimlPlace = 0) {
    number = parseNumberString(number);
	if (!number && number !== 0) return null;
    return Math.floor(number * Math.pow(10, decimlPlace)) / Math.pow(10, decimlPlace);
}

$(document).on('hidden.bs.modal', '.modal', function() {
    $(this).find('[ng-model]').trigger('change');
})

// function formatOutput (option) {
//     if (option.element && option.element.classList.contains('parent-option')) return $('<b>' + option.text + '</b>');
//     return option.text;
// }

function parseNumber(number) {
    if (number != null) return Number(number);
    return null;
}

function parseJson(json) {
    if (typeof json == 'string') return JSON.parse(json);
    return json;
}

function randomString(length = 6) {
    let result = '';
    let characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    let charactersLength = characters.length;
    for (let i = 0; i < length; i++) {
      result += characters.charAt(Math.floor(Math.random() * charactersLength));
    }
    return result;
}

function reinitSelect2(selector) {
    setTimeout(() => {
        if (selector) {
            let data_select2 = $(selector).data('select2');
            let open = data_select2 ? data_select2.isOpen() : false;
            let modal_content = $(selector).closest('.modal-content');
            if (modal_content && modal_content.length) {
                $(selector).select2({
                    dropdownParent: modal_content
                })
            } else {
                $(selector).select2();
            }
            if (open) $(selector).select2('open');
        }
    })
}

function arrayInclude(arr, e) {
    return arr && !!arr.find(val => val == e);
}

function buildFormData(formData, data, parentKey) {
    if (data && typeof data === 'object' && !(data instanceof Date) && !(data instanceof File)) {
        Object.keys(data).forEach(key => {
            buildFormData(formData, data[key], parentKey ? `${parentKey}[${key}]` : key);
        });
    } else {
        const value = data == null ? '' : data;
        formData.append(parentKey, value);
    }
}

function jsonToFormData(data) {
    const formData = new FormData();

    buildFormData(formData, data);

    return formData;
}

function findType(arr, type) {
    return arr.find(val => val.id == type);
}

function triggerSelect2() {
    setTimeout(() => {
        $('.select2').trigger('change');
        $('.select2-dynamic').trigger('change');
        $('.select2-in-modal').trigger('change');
        $('.select2-dynamic-modal').trigger('change');
		$('.select2-ajax').trigger('change');
		$('.select2-ajax-modal').trigger('change');
		$('.select2-customers-in-modal').trigger('change');
        $('.select2-supplier-in-modal').trigger('change');
        $('.select2-supplier-all').trigger('change');
    })
}

function isUndefined(val) {
    return val != 0 && !val;
}

function mergeSearch(object) {
    $('.search-column [data-column]').each(function() {
        if ($(this).data('column')) {
            let column = $(this).data('column');
            object[column] = $('#' + column).val();
        }
    })
    object.startDate = $('#startDate').val() ? moment($('#startDate').val(), 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
    object.endDate = $('#endDate').val() ? moment($('#endDate').val(), 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
}

function mergeSearchV2(object) {
    $('.search-column [data-column]').each(function() {
        if ($(this).data('column')) {
            let column = $(this).data('column');
            object[column] = $(this).val();
        }
    })
    object.startDate = $('#startDate').val() ? moment($('#startDate').val(), 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
    object.endDate = $('#endDate').val() ? moment($('#endDate').val(), 'DD/MM/YYYY').format('YYYY-MM-DD') : '';
}

function resetSearch() {
    $('.search-column [data-column]').each(function() {
        if ($(this).data('column')) {
            let column = $(this).data('column');
            $('#' + column).val('');
        }
    })
    $('#startDate').val('');
    $('#endDate').val('');
    triggerSelect2();
}

function saveSearch(table) {
    let object = {};
    $('.search-column [data-column]').each(function() {
        if ($(this).data('column')) {
            let column = $(this).data('column');
            object[column] = $('#' + column).val();
        }
    })
    object.page = table.page();
    localStorage.setItem(window.location.href, JSON.stringify(object))
}

function restoreSearch(table, object) {
    Object.keys(object).forEach((key) => {
        $('#' + key).val(object[key]);
    })
    triggerSelect2();
    if (object.page) table.page(object.page);
    setTimeout(() => table.draw('page'));
}

function getSavedSearch() {
    return JSON.parse(localStorage.getItem(window.location.href) || '{}');
}

function initSearchColumn(table_id) {
    $(`#${table_id} .search-column th`).each(function () {
		if ($(this).hasClass("text-search"))
		$(this).html('<input class="form-control px-0 input-text-search" type="text" id="' + $(this).data('column') + '"/>');
		else if ($(this).hasClass("select-search"))
		$(this).html('<select class="form-control px-0 select2-dynamic" data-column="' + $(this).data('column') + '" id="' + $(this).data('column') + '" style="height: calc(1rem + 2px)"></select>');
	});
}

let saved_search = getSavedSearch();
function datatableInitComplete(col = column_data) {
    return function () {
        let table = this.api();
        let table_id = this[0].id;
        this.api().columns().every(function () {
            var select = $(`#${table_id} .search-column th:eq(${this.index()}) select`);
            select.on('change', function() {
                table.draw();
            })
            if (select.length && select.data('column')) {
                select.append('<option value="">Tất cả</option>');
                col[select.data('column')].forEach(function (el) {
                    if (typeof el == 'string') select.append('<option value="' + el + '">' + el + '</option>');
                    else select.append('<option value="' + el.id + '">' + el.name + '</option>');
                });
            }
        });
        $(`#${table_id} .search-column input`).on('keyup change clear', function () {
            table.draw();
        });
        restoreSearch(table, saved_search);
    }
}

function compareProduct(p1, p2) {
    return p1.product_id == p2.product_id && p1.unit_id == p2.unit_id;
}

$(document).on('change', '.image-chooser input[type="file"]', function(e) {
    let fr = new FileReader();
    let target = $(this).closest('.image-chooser').find('img')[0];
    if (!target) return;
    fr.readAsDataURL(this.files[0]);
    fr.onload = function(e) { target.src = this.result };
})

function formatCurrency(number) {
    return Number(number).toLocaleString('en');
}

function convertToRoman(num) {
    let roman = {
      M: 1000,
      CM: 900,
      D: 500,
      CD: 400,
      C: 100,
      XC: 90,
      L: 50,
      XL: 40,
      X: 10,
      IX: 9,
      V: 5,
      IV: 4,
      I: 1
    };
    var str = '';

    for (var i of Object.keys(roman)) {
      var q = Math.floor(num / roman[i]);
      num -= q * roman[i];
      str += i.repeat(q);
    }

    console.log(str);

    return str;
}

function getFileName(path) {
    if (!path) return '';
    return path.split('/').pop();
}

function initDatatable(id, options = {}) {
    initSearchColumn(id);

    let tableElement = $(`#${id}`);

    let datatable = tableElement.DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        order: [],
        language: i18nDataTable,
        initComplete: datatableInitComplete(options.column_data),
        drawCallback: function() {
            saveSearch(this.api());
        },
        ...options
    });

    $(`#${id}_wrapper`).parent().on('click', '.search-button, #search-button', function() {
        datatable.draw();
    })

    $(`#${id}_wrapper`).parent().on('click', '.refresh-button, #refresh-button', function() {
        resetSearch();
        datatable.draw();
    })

    return datatable;
}

function sendRequest(options = {}, scope = null) {
    let loading = $(`
    <div class="loading-area-all d-flex justify-content-center align-items-center">
        <div class="loading-content text-center px-4 py-2">
            <div style="font-size: 3em"><i class="fa fa-spinner fa-spin"></i></div>
            <div style="font-size: 2em">Đang tải dữ liệu</div>
        </div>
    </div>
    `);
    $('body').append(loading);
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        error: function() {
            toastr.error('Đã có lỗi xảy ra');
        },
        complete: function() {
            $(loading).remove();
            if (scope) scope.$applyAsync();
        },
        ...options
    });
}

function sendRequestWithFile(options = {}, before = null) {
    if (before) before();
    $.ajax({
        headers: {
            'X-CSRF-TOKEN': CSRF_TOKEN
        },
        processData: false,
        contentType: false,
        error: function() {
            toastr.error('Đã có lỗi xảy ra');
        },
        ...options
    });
}

function dateGetter(date, input_format = "YYYY-MM-DD", output_format = "DD/MM/YYYY") {
    if (!date) return '';
    return moment(date, input_format).format(output_format);
}

function dateSetter(date, input_format = "DD/MM/YYYY", output_format = "YYYY-MM-DD") {
    if (!date) return null;
    return moment(date, input_format).format(output_format);
}

function getParam(param) {
    let urlParams = new URLSearchParams(window.location.search);
    return urlParams.get(param);
}

function generateId() {
    return randomString(20) + "-" + new Date().getTime();
}

$(document).on('click', '.tabs .nav-link:not(.no-nav)', function() {
    $(this).closest('.tabs').find('> .nav-item .nav-link').not(this).each(function() {
        $(this).removeClass('active');
        $($(this).attr('href')).removeClass('active');
    });
})

function addDays(date, days) {
    date.setDate(date.getDate() + days);
    return date;
}

function getDates(startDate, stopDate) {
    let dateArray = [];
    let currentDate = moment(startDate);
    stopDate = moment(stopDate);
    while (currentDate <= stopDate) {
        dateArray.push(moment(currentDate).format('YYYY-MM-DD'))
        currentDate = moment(currentDate).add(1, 'days');
    }
    return dateArray;
}

function initGetSet(obj) {
	(obj.number || []).forEach(field => {
		Object.defineProperty(obj, field, {
			get() {
				if (obj[`_${field}_negative`]) return '-';
				return obj[`_${field}`] != null ? obj[`_${field}`].toLocaleString('en') : 0;
			},
			set(value) {
				obj[`_${field}_negative`] = /^-$/.test(value);
				obj[`_${field}`] = parseNumberString(value);
			}
		})
	});

	(obj.raw_number || []).forEach(field => {
		Object.defineProperty(obj, field, {
			get() {
				return obj[`_${field}`] || 0;
			},
			set(value) {
				obj[`_${field}`] = Number(value);
			}
		})
	});

	(obj.decimal || []).forEach(field => {
		Object.defineProperty(obj, field, {
			get() {
				if (obj[`_${field}_negative`]) return '-';
				if (obj[`_${field}_dot`]) return obj[`_${field}`] != null ? obj[`_${field}`].toLocaleString('en') + obj[`_${field}_dot`] : '';
				return obj[`_${field}`] != null ? obj[`_${field}`].toLocaleString('en') : '';
			},
			set(value) {
				value = (value || '').toString();
				let match_dot = (value || '').match(/\.0{0,1}$/);
				obj[`_${field}_dot`] = match_dot ? match_dot[0] : null;
				obj[`_${field}_negative`] = /^-$/.test(value);
				obj[`_${field}`] = roundNumber(parseNumberString(value), 2);
			}
		})
	});

	(obj.boolean || []).forEach(field => {
		Object.defineProperty(obj, field, {
			get() {
				return obj[`_${field}`];
			},
			set(value) {
				obj[`_${field}`] = !!Number(value);
			}
		})
	});

}

$(document).on('click', '.btn-prev', function (e) {
    e.preventDefault();
    if(!document.referrer) {
        window.location.href = $(this).attr('href');
    } else {
        window.location.href = document.referrer;
    }

})

$(document).on('click', '.support-account-table .accordion-toggle', function () {
    console.log(1)
    $(this).find('i.fa').toggleClass('fa-angle-double-down fa-angle-double-up ');
})
