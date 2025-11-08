$(document).ready(function () {
    $("#gantipassword").submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: "/tambahuser/ganti-password",
            type: "PUT",
            data: $(this).serialize(),
            success: function (response) {
                showToast("success", response.message);
            },
            error: function (xhr) {
                showToast(
                    "error",
                    xhr.responseJSON.message || "Terjadi kesalahan"
                );
            },
        });
    });

    function showToast(icon, message) {
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener("mouseenter", Swal.stopTimer);
                toast.addEventListener("mouseleave", Swal.resumeTimer);
            },
        });

        Toast.fire({
            icon: icon,
            title: message,
        });
    }
});
