$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    $(document).ajaxError(function (_event, xhr) {
        if (xhr.status === 403) {
            Swal.fire({
                icon: "error",
                title: "Access Denied",
                text: "You do not have sufficient permissions to perform this action!",
                confirmButtonColor: "#3085d6",
            });
        }
    });

    $(document).on("click", ".restricted-action", function (e) {
        e.preventDefault();
        Swal.fire({
            icon: "error",
            title: "Access Denied",
            text: "You do not have sufficient permissions to perform this action!",
            confirmButtonColor: "#3085d6",
        });
    });

    // ✅ Check Admin Password is correct or not
    $("#current_password").keyup(function () {
        var current_password = $("#current_password").val();
        $.ajax({
            type: "post",
            url: "/admin/verify-password",
            data: { current_password: current_password },
            success: function (resp) {
                if (resp == false) {
                    $("#verifyPwd").html(
                        "<font color='red'>Current Password is incorrect</font>",
                    );
                } else if (resp == true) {
                    $("#verifyPwd").html(
                        "<font color='green'>Current Password is correct</font>",
                    );
                }
            },
            error: function () {
                Swal.fire({
                    title: "Request Failed",
                    text: "Unable to verify current password right now.",
                    icon: "error",
                });
            },
        });
    });
    $(document).on("click", "#deleteProfileImage", function () {
        var admin_id = $(this).data("admin-id");
        Swal.fire({
            title: "Remove profile image?",
            text: "You can upload a new image later.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            confirmButtonText: "Yes, remove it",
            cancelButtonText: "Cancel",
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                type: "post",
                url: "delete-profile-image",
                data: { admin_id: admin_id },
                success: function (resp) {
                    if (resp["status"] === true) {
                        Swal.fire({
                            title: "Deleted",
                            text: resp["message"],
                            icon: "success",
                        });
                        $("#profileImageBlock").remove();
                    }
                },
                error: function () {
                    Swal.fire({
                        title: "Delete Failed",
                        text: "Error occurred while deleting the image.",
                        icon: "error",
                    });
                },
            });
        });
    });

    $(document).on("click", ".updateSubadminStatus", function () {
        var $clickedElement = $(this);

        // Use .attr() to prevent jQuery caching issues after DOM replacement
        var status = $clickedElement.attr("data-status");
        var subadmin_id = $clickedElement.data("subadmin_id");

        $.ajax({
            type: "post",
            url: "/admin/update-subadmin-status", // Using absolute path is much safer
            data: { status: status, subadmin_id: subadmin_id },
            success: function (resp) {
                if (resp["status"] == 0) {
                    // Update the attribute for the next click
                    $clickedElement.attr("data-status", "Inactive");

                    $clickedElement.html(`
                <span class="status-icon-wrapper me-2" style="font-size: 1.5rem; color: #adb5bd;">
                    <i class="fas fa-toggle-off"></i>
                </span>
                <span class="badge rounded-pill bg-light text-muted border">Inactive</span>
            `);
                } else if (resp["status"] == 1) {
                    // Update the attribute for the next click
                    $clickedElement.attr("data-status", "Active");

                    $clickedElement.html(`
                <span class="status-icon-wrapper me-2" style="font-size: 1.5rem; color: #3f6ed3; filter: drop-shadow(0 0 5px rgba(63, 110, 211, 0.4));">
                    <i class="fas fa-toggle-on"></i>
                </span>
                <span class="badge rounded-pill" style="background: rgba(63, 110, 211, 0.1); color: #3f6ed3; border: 1px solid #3f6ed3;">Active</span>
            `);
                }
            },
        });
    });

    $(document).on("click", ".updateVendorStatus", function () {
        var $button = $(this);
        var vendorId = $button.data("vendor-id");
        var isActive = Number($button.data("status")) === 1;
        var actionText = isActive ? "Suspend" : "Approve";
        var targetUrl = $button.data("url");

        Swal.fire({
            title: actionText + " vendor?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes",
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                type: "post",
                url: targetUrl || "/admin/vendors/" + vendorId + "/toggle-status",
                success: function () {
                    Swal.fire({
                        icon: "success",
                        title: "Updated",
                        timer: 1200,
                        showConfirmButton: false,
                    }).then(function () {
                        window.location.reload();
                    });
                },
                error: function (xhr) {
                    var details = extractAjaxError(xhr);
                    Swal.fire({
                        icon: "error",
                        title: "Update failed",
                        text: details,
                    });
                },
            });
        });
    });

    function extractAjaxError(xhr) {
        if (!xhr) {
            return "Unexpected request failure.";
        }

        var data = xhr.responseJSON || {};
        if (typeof data.message === "string" && data.message.trim().length > 0) {
            return data.message.trim();
        }

        if (typeof xhr.responseText === "string" && xhr.responseText.trim().length > 0) {
            return xhr.status ? "Request failed (" + xhr.status + ")." : "Request failed.";
        }

        return xhr.status ? "Request failed (" + xhr.status + ")." : "Unexpected request failure.";
    }

    function statusBadgeHtml(status) {
        var normalizedStatus = Number(status);
        var badgeClass = "bg-warning text-dark";
        var label = "Pending";
        if (normalizedStatus === 1) {
            badgeClass = "bg-success";
            label = "Approved";
        } else if (normalizedStatus === 2) {
            badgeClass = "bg-danger";
            label = "Rejected";
        }

        return (
            '<span class="badge ' +
            badgeClass +
            ' product-status-badge">' +
            label +
            "</span>"
        );
    }

    function buildAllProductsRowFromPending($pendingRow, status) {
        var productId = $pendingRow.data("product-row");
        var productName = $pendingRow.data("product-name") || "-";
        var category = $pendingRow.data("product-category") || "-";
        var owner = $pendingRow.data("product-owner") || "-";
        var manager = $pendingRow.data("product-manager") || "-";
        var price = $pendingRow.data("product-price") || "-";
        var editUrl = $pendingRow.data("edit-url");
        var deleteUrl = $pendingRow.data("delete-url");
        var toggleUrl = $pendingRow.data("toggle-url");

        var actionHtml = "";
        if (editUrl) {
            actionHtml +=
                '<a href="' + editUrl + '" class="btn btn-sm btn-success">Edit</a> ';
        }
        if (deleteUrl) {
            actionHtml +=
                '<form action="' +
                deleteUrl +
                '" method="post" class="d-inline">' +
                '<input type="hidden" name="_token" value="' +
                $('meta[name="csrf-token"]').attr("content") +
                '">' +
                '<input type="hidden" name="_method" value="DELETE">' +
                '<button type="submit" class="btn btn-sm btn-danger delete-btn">Delete</button>' +
                "</form>";
        }

        var toggleButtonHtml = "";
        if (toggleUrl) {
            toggleButtonHtml =
                '<button type="button" class="btn btn-sm btn-outline-secondary ms-2 toggleProductApproval" data-url="' +
                toggleUrl +
                '" data-product-id="' +
                productId +
                '" data-status="' +
                Number(status) +
                '">Toggle</button>';
        }

        return (
            '<tr data-all-product-row="' +
            productId +
            '">' +
            "<td>" +
            productName +
            "</td>" +
            "<td>" +
            category +
            "</td>" +
            "<td>" +
            owner +
            "</td>" +
            "<td>" +
            manager +
            "</td>" +
            "<td>" +
            price +
            '</td><td class="product-status-cell">' +
            statusBadgeHtml(status) +
            toggleButtonHtml +
            "</td>" +
            "<td>" +
            actionHtml +
            "</td>" +
            "</tr>"
        );
    }

    function upsertAllProductsRow($pendingRow, status) {
        var productId = $pendingRow.data("product-row");
        var $existing = $('[data-all-product-row="' + productId + '"]');
        if ($existing.length) {
            var $statusCell = $existing.find(".product-status-cell");
            $statusCell.find(".product-status-badge").remove();
            $statusCell.prepend(statusBadgeHtml(status) + " ");
            $statusCell.find(".toggleProductApproval").attr("data-status", Number(status));
            return;
        }

        var rowHtml = buildAllProductsRowFromPending($pendingRow, status);
        $("#allProductsTableBody").prepend(rowHtml);
    }

    $(document).on("click", ".toggleProductApproval", function () {
        var $button = $(this);
        var targetUrl = $button.data("url");
        var currentStatus = Number($button.attr("data-status"));
        var nextLabel = currentStatus === 1 ? "Reject" : "Approve";

        Swal.fire({
            title: nextLabel + " product?",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes",
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                type: "post",
                url: targetUrl,
                success: function (resp) {
                    var status = Number(
                        typeof resp.product_status !== "undefined"
                            ? resp.product_status
                            : 0,
                    );
                    var $row = $button.closest("tr");
                    var $cell = $row.find(".product-status-cell");
                    $cell.find(".product-status-badge").remove();
                    $cell.prepend(statusBadgeHtml(status) + " ");
                    $button.attr("data-status", status);
                },
                error: function (xhr) {
                    var details = extractAjaxError(xhr);
                    Swal.fire({
                        icon: "error",
                        title: "Update failed",
                        text: details,
                    });
                },
            });
        });
    });

    $(document).on("click", ".approve-btn, .reject-btn", function () {
        var $button = $(this);
        var isApprove = $button.hasClass("approve-btn");
        var targetUrl = $button.data("url");
        var productId = $button.data("product-id");

        var swalConfig = isApprove
            ? {
                  title: "Approve product?",
                  icon: "question",
                  showCancelButton: true,
                  confirmButtonText: "Approve",
              }
            : {
                  title: "Reject product?",
                  input: "textarea",
                  inputLabel: "Rejection reason (optional)",
                  inputPlaceholder: "Reason for rejection...",
                  inputAttributes: { maxlength: 1000 },
                  showCancelButton: true,
                  confirmButtonText: "Reject",
                  confirmButtonColor: "#d33",
              };

        Swal.fire(swalConfig).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            var payload = {};
            if (!isApprove) {
                payload.reason = result.value || null;
            }

            $.ajax({
                type: "post",
                url: targetUrl,
                data: payload,
                success: function (resp) {
                    var $pendingRow = $('[data-product-row="' + productId + '"]');
                    var newStatus = Number(
                        typeof resp.product_status !== "undefined"
                            ? resp.product_status
                            : isApprove
                              ? 1
                              : 2,
                    );
                    upsertAllProductsRow($pendingRow, newStatus);
                    $pendingRow.remove();

                    Swal.fire({
                        icon: "success",
                        title: isApprove ? "Approved" : "Rejected",
                        text: resp.message || "Product updated.",
                        timer: 1200,
                        showConfirmButton: false,
                    });
                },
                error: function (xhr) {
                    var details = extractAjaxError(xhr);
                    Swal.fire({
                        icon: "error",
                        title: "Update failed",
                        text: details,
                    });
                },
            });
        });
    });
});
