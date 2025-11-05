$(document).ready(function () {


  $(".sortable").sortable({
    connectWith: '.sortable',
    iframeFix: false,
    items: 'div.grid',
    opacity: 0.8,
    helper: 'original',
    revert: true,
    forceHelperSize: true,
    placeholder: 'sortable-box-placeholder round-all',
    forcePlaceholderSize: true,
    tolerance: 'pointer'
  });
});
