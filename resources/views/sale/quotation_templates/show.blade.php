@extends('layouts.app')

@section('css')
<link rel="stylesheet" type="text/css" href="{{ asset('lib/datatables.net-bs4/css/dataTables.bootstrap4.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('pages/data-table/css/buttons.dataTables.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('lib/fancybox/fancybox.min.css') }}" />
<link rel="stylesheet" type="text/css" href="{{ asset('lib/sweetalert/css/sweetalert.css') }}">
@endsection

@section('title')
Báo giá mẫu
@endsection

@section('content')
<div ng-controller="Sale">
    <div id="quotationTemplateShow">
        @include('sale.quotation_templates.form')
    </div>
</div>
@endsection

@section('script')
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('lib/sweetalert/js/sweetalert.min.js') }}"></script>
<script src="{{ asset('pages/advance-elements/moment-with-locales.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('lib/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('lib/fancybox/fancybox.min.js') }}"></script>
@include('partials.classes.sale.QuotationTemplate')
<script>
app.controller('Sale', function($scope) {
    $scope.loading = {};
    $scope.form = new QuotationTemplate(@json($object), {scope: $scope});
    $scope.show = true;
    @include('sale.quotation_templates.formJs');
    $(document).ready(function() {
        $('#quotationTemplateShow').find('input, select:not(.no-disable), textarea, button').prop('disabled', true);
        document.querySelector("#quotationTemplateShow > div.text-right > button").style.display = 'none';
        $('#quotationTemplateShow #addFileBtn').hide();
    })
})
</script>
@endsection
