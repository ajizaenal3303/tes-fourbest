$(document).ready(function () {
    $("#usersTable").DataTable({
        responsive: true,
        autoWidth: false,
    });

    $("#formTambahUsers").on("submit", function (e) {
        e.preventDefault();
        const form = $(this);
        const url = form.data("url");

        $.ajax({
            url: url,
            type: "POST",
            data: $(this).serialize(),
            success: function (response) {
                $("#tambahUsersModal").modal("hide");
                showToast(response.status, response.message);
                setTimeout(() => {
                    location.reload();
                }, 1500);
            },
            error: function (xhr) {
                const errorMsg =
                    xhr.responseJSON?.message || "Terjadi kesalahan";
                showToast("error", errorMsg);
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

    $(".edit").click(function () {
        const id = $(this).data("id");
        const url = $(this).data("url");
        const updateUrl = $(this).data("update-url");
        $("#formEditUsers").attr("action", updateUrl);

        $.get(url, function (data) {
            $("#edit_username").val(data.username);
            $("#edit_name").val(data.name);
            $("#edit_email").val(data.email);
            $("#edit_role").val(data.role);
            if (data.status == 1) {
                $("#status_aktif").prop("checked", true);
            } else {
                $("#status_tidak_aktif").prop("checked", true);
            }

            $("#editUsersModal").modal("show");
        }).fail(function () {
            Swal.fire("Error", "Gagal memuat data", "error");
        });
    });

    $("#formEditUsers").submit(function (e) {
        e.preventDefault();

        $.ajax({
            url: $(this).attr("action"),
            type: "POST",
            data: $(this).serialize(),
            success: function (response) {
                showToast("success", response.message);

                $("#editPasienModal").modal("hide");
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
