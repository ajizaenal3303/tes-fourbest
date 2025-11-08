$(document).ready(function () {
    $("#bookingTable").DataTable({
        responsive: true,
        autoWidth: false,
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

    $(".edit").click(function () {
        const id = $(this).data("id");
        const url = $(this).data("url");
        const updateUrl = $(this).data("update-url");
        $("#formEditBooking").attr("action", updateUrl);

        $.get(url, function (data) {
            $("#edit_status").val(data.status);

            $("#editBookingModal").modal("show");
        }).fail(function () {
            Swal.fire("Error", "Gagal memuat data", "error");
        });
    });

    $("#formEditBooking").submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: $(this).attr("action"),
            type: "POST",
            data: $(this).serialize(),
            success: function (response) {
                showToast("success", response.message);

                $("#editBookingModal").modal("hide");
                setTimeout(() => location.reload(), 1000);
            },
            error: function (xhr) {
                showToast(
                    "error",
                    xhr.responseJSON.message || "Terjadi kesalahan"
                );
            },
        });
    });
});
