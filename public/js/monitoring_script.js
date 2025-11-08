$(document).ready(function () {
    setTimeout(function () {
        location.reload();
    }, 60000);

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

    $(".btn-selesai").click(function () {
        const id = $(this).data("id");
        $.ajax({
            url: `/monitoring/${id}/selesai`,
            type: "POST",
            data: {
                _token: $('meta[name="csrf-token"]').attr("content"),
                _method: "PUT",
            },
            success: function (response) {
                console.log(response);
                showToast("success", response.message);
                setTimeout(() => location.reload(), 1000);
            },
            error: function (xhr) {
                showToast(
                    "error",
                    xhr.responseJSON?.message || "Terjadi kesalahan"
                );
            },
        });
    });
});
