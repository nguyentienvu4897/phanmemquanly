$scope.{{ $variable_name ?? 'searchEmployee' }} = new BaseSearchModal({
    title: "{{ $title ?? 'Người duyệt' }}",
    ajax: {
        url: "{!! route('searchEmployee') !!}",
        data: function (d, context) {
            DatatableSearchModal.mergeSearch(d, context);
            d.type = "{{ $permission ?? 'Duyệt báo giá' }}";
            d.level = "{{ $level ?? '1' }}";
            d.role_by_company_current = typeof role_by_company_current != "undefined" ? role_by_company_current : false
        }
    },
    columns: [
        {data: 'DT_RowIndex', orderable: false, className: "text-center", title: "STT"},
        {data: 'code', title: "Mã"},
        {data: 'name', title: "Tên"},
        {
            data: 'roles',
            orderable: false,
            title: "Chức vụ",
            render: function(data) {
                if (!data) return '';
                return data.map(function(role) { return role.display_name || role.name }).join(', ');
            }
        },
    ],
    search_columns: [
        {
            data: 'role', search_type: "select", placeholder: "Chức vụ",
            column_data: @json(\App\Model\Common\Role::getForSelect()),
        },
        {data: 'keyword', search_type: "text", placeholder: "Mã hoặc họ tên"},
    ]
},
function(obj) {
    {!! $callback ?? '$scope.form.approver = obj; $scope.$applyAsync(); this.close();' !!};
});
