<footer class="footer">
  <div class="container-fluid clearfix">
    <span class="text-muted d-block text-center text-sm-left d-sm-inline-block">Copyright ©  <a href="http://www.bootstrapdash.com/" target="_blank">Digivity Technology Pvt. Ltd.</a> 2025</span>
    </span>
  </div>
</footer>
@push('plugin-scripts')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
@endpush
@push('custom-scripts')
<script>
  function loadData(dataArray, tableId = '#universalTable') {
    if (!dataArray || dataArray.length === 0) return;

    // Extract column names dynamically from first record keys
    const columns = Object.keys(dataArray[0]).map(key => {
        return { 
            data: key, 
            orderable: key === 'actions' ? false : true, 
            searchable: key === 'actions' ? false : true 
        };
    });

    // Clear skeleton
    $(tableId + ' tbody').empty();

    // Initialize DataTable
    $(tableId).DataTable({
        data: dataArray,
        columns: columns,
        destroy: true, // allows reinitialization
    });
}

</script>

@endpush
@push('custom-scripts')

<script>
$(document).ready(function() {

    setTimeout(function() {

        $('.skeleton-row').fadeOut(300, function() {

            if ($('.skeleton-row:visible').length === 0) {

                // Remove skeleton rows
                $('.skeleton-row').remove();

                // Show real rows
                $('.real-row').fadeIn(200);

                // Initialize DataTable once real rows are visible
                $('#universalTable').DataTable({
                    responsive: true,
                    pageLength: 10,
                    destroy: true
                });
            }

        });

    }, 2000);

});
</script>

@endpush
