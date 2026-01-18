window.Alert = {
    success(message, title = 'Success') {
        Swal.fire({
            icon: 'success',
            title: title,
            text: message,
            timer: 2000,
            showConfirmButton: false
        });
    },

    error(message, title = 'Error') {
        Swal.fire({
            icon: 'error',
            title: title,
            text: message
        });
    },

    warning(message, title = 'Warning') {
        Swal.fire({
            icon: 'warning',
            title: title,
            text: message
        });
    },

    confirm(message = 'Are you sure?', callback) {
        Swal.fire({
            title: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#34c38f',
            cancelButtonColor: '#f46a6a',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed && typeof callback === 'function') {
                callback();
            }
        });
    }
};
