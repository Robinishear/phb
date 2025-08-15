// Script 1
        $(document).ready(function() {
        $('#district').change(function() {
            var district = $(this).val(); // Get selected district
            if (district) {
                $.ajax({
                    url: '', // Same page for fetching thanas
                    type: 'GET',
                    data: { district: district }, // Send selected district to PHP script
                    success: function(response) {
                        $('#thana').html(response); // Populate thana dropdown
                    }
                });
            } else {
                $('#thana').html('<option value="">Select Thana</option>'); // Default option if district is empty
            }
        });
    });

// Script 2
    document.getElementById('written').addEventListener('input', calculateTotal);
    document.getElementById('practical').addEventListener('input', calculateTotal);
    document.getElementById('viva').addEventListener('input', calculateTotal);

    function calculateTotal() {
        const written = parseInt(document.getElementById('written').value) || 0;
        const practical = parseInt(document.getElementById('practical').value) || 0;
        const viva = parseInt(document.getElementById('viva').value) || 0;
        const total = written + practical + viva;
        document.getElementById('total').value = total;
    }


    // Course Scripts
$(document).ready(function() {
    $('#search_course').select2({
        placeholder: 'Search course...',
        minimumInputLength: 1,
        ajax: {
            url: 'search-course.php',
            type: 'POST',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    search: params.term // ইউজার যা লিখছে
                };
            },
            processResults: function (data) {
                return {
                    results: data
                };
            },
            cache: true
        }
    });
});

