
// Admin Panel Global JS
$(document).ready(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
});

function openModal(title, url = null) {
    $('#modalTitle').text(title);
    $('#modalContent').html('<div class="flex justify-center p-4"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary"></div></div>');
    $('#adminModal').removeClass('hidden');

    if (url) {
        $.get(url, function(data) {
            $('#modalContent').html(data);
        }).fail(function() {
            $('#modalContent').html('<p class="text-red-500">Failed to load content.</p>');
        });
    } else {
        // Clear content for manual insertion if needed
        $('#modalContent').empty();
    }
}

function closeModal() {
    $('#adminModal').addClass('hidden');
}

// Close modal when clicking outside
$(window).click(function(e) {
    if (e.target.id === 'adminModal' || $(e.target).parent().id === 'adminModal') {
        closeModal();
    }
});

// Generic Delete Action via SweetAlert2
function deleteItem(url, tableId = null) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#E10600',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: 'DELETE',
                url: url,
                success: function(response) {
                    Swal.fire(
                        'Deleted!',
                        response.message || 'Item has been deleted.',
                        'success'
                    );
                    if (window.refreshTable) {
                        window.refreshTable();
                    } else if (tableId) {
                        location.reload(); 
                    } else {
                        location.reload();
                    }
                },
                error: function(response) {
                    Swal.fire(
                        'Error!',
                        'Something went wrong.',
                        'error'
                    );
                }
            });
        }
    })
}

// Generic Form Submission logic
$(document).on('click', '#modalSave', function() {
    let form = $('#modalContent').find('form');
    if (form.length > 0) {
        let formData = new FormData(form[0]);
        let actionUrl = form.attr('action');
        
        // Check if there are any tinyMCE instances, trigger save if needed
        // if (typeof tinymce !== 'undefined') tinymce.triggerSave();

        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                closeModal();
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    if (window.refreshTable) {
                        window.refreshTable();
                    } else {
                        location.reload();
                    }
                });
            },
            error: function(xhr) {
                let errors = xhr.responseJSON.errors;
                let errorMessage = 'Validation failed.';
                if (errors) {
                    errorMessage = '';
                    $.each(errors, function(key, value) {
                        errorMessage += value[0] + '\n';
                    });
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMessage
                });
            }
        });
    }
});
