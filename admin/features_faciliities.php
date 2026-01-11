<?php
require('inc/db_config.php');
require('inc/essentials.php');
adminLogin();
session_regenerate_id(true);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Features&Facilities</title>
    <?php
    require('inc/links.php');
    ?>
</head>

<body class="bg-light">

    <?php
    require('inc/header.php');
    ?>

    <div class="container-fluid" id="main-content">

        <!-- Features section -->
        <div class="row">
            <div class="col-lg-10 ms-auto p-4 overflow-hidden">

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="card-title m-0">Features</h5>
                            <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal"
                                data-bs-target="#feature-s">
                                <i class="bi bi-plus-circle"></i> Add
                            </button>
                        </div>

                        <div class="table-responsive-md" style="height: 300px; overflow-y: scroll;">
                            <table class="table table-hover border">
                                <thead class="sticky-top">
                                    <tr class="bg-dark text-light">
                                        <th scope="col">Id</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="featursData">

                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>

            </div>
        </div>

        <!-- facilities section -->
        <div class="row">
            <div class="col-lg-10 ms-auto p-4 overflow-hidden">

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">

                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="card-title m-0">Facilities</h5>
                            <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal"
                                data-bs-target="#facilities-s">
                                <i class="bi bi-plus-circle"></i> Add
                            </button>
                        </div>

                        <div class="table-responsive-md" style="height: 300px; overflow-y: scroll;">
                            <table class="table table-hover border">
                                <thead class="sticky-top">
                                    <tr class="bg-dark text-light">
                                        <th scope="col">Id</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Image</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Handle</th>
                                    </tr>
                                </thead>
                                <tbody id="facilitiesData">
                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>
            </div>
        </div>

        <!-- features modal -->
        <div class="modal fade" id="feature-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1"
            aria-labelledby="staticBackdropLabel">
            <div class="modal-dialog">
                <form id="feature_s_form">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Features</h5>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="feature_name">Name</label>
                                <input type="text" name="name" id="feature_name" autocomplete="name" class="form-control shadow-none" required>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="reset"
                                id="reset_modal_feature"
                                class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                            <button type="submit"
                                class="btn custom-bg text-white shadow-none">SUBMIT</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- facilities modal -->
        <div class="modal fade" id="facilities-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1"
            aria-labelledby="staticBackdropLabel">
            <div class="modal-dialog">
                <form id="facilities_s_form">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Facilities</h5>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="facilities_name">Name</label>
                                <input type="text" name="name" id="facilities_name" autocomplete="name" class="form-control shadow-none">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="image_inp">About Us</label>
                                <input type="file" name="image" id="image_inp" accept=".svg" autocomplete="image" class="form-control shadow-none">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold" for="description">Description</label>
                                <textarea class="form-control shadow-none" name="description" autocomplete="description" placeholder="Add description" id="description"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button"
                                id="reset_modal_facility"
                                class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                            <!-- onclick event: onclick="document.getElementById('site_title').value = general_data.site_title;
                  site_title.value = general_data.site_title, site_about.value = general_data.site_about 
                  -->
                            <button type="submit"
                                class="btn custom-bg text-white shadow-none">SUBMIT</button>
                            <!-- upd_general(site_title.value,site_about.value) -->
                        </div>
                    </div>
                </form>
            </div>
        </div>


    </div>

    <?php
    require('inc/scripts.php');
    ?>

    <script>
        $(document).ready(function() {

            // Function to load features data
            function loadFeaturesData() {
                $.ajax({
                    type: "POST",
                    url: "ajax/features_facilities_crud.php",
                    data: {
                        action: "features"
                    },
                    dataType: "json",
                    success: function(response) {
                        let rows = '';

                        if (!Array.isArray(response) || response.length === 0) {
                            rows = `<tr>
                                <td colspan="3" class="text-center text-muted">
                                    No features yet
                                </td>
                            </tr>`;
                        } else {
                            $.each(response, function(index, item) {
                                rows += `
                            <tr>
                                <td>${item.id}</td>
                                <td>${item.name}</td>
                                <td>
                                    <button class="btn btn-danger btn-sm deleteBtn" data-id="${item.sr_no}" data-table="features">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>`;
                            });
                        }

                        $('#featursData').html(rows);
                    }
                });
            }

            // Add feature
            $("#feature_s_form").on("submit", function(e) {
                e.preventDefault();

                $.ajax({
                    type: "POST",
                    url: "ajax/features_facilities_crud.php",
                    data: $(this).serialize() + "&add_features=1",
                    success: function(response) {
                        $("#feature-s").modal("hide");
                        $("#feature_s_form")[0].reset();
                        // $(document).trigger("refreshFeatures"); // 🔄 reload via event
                        $(document).trigger("refreshData", ["features"]);
                    }
                });
            });

            // Delete feature
            // $(document).on("click", ".deleteBtn", function(e) {
            //     e.preventDefault();

            //     let id = $(this).data("id");

            //     Swal.fire({
            //         title: 'Are you sure?',
            //         text: "This feature will be deleted permanently!",
            //         icon: 'warning',
            //         showCancelButton: true,
            //         confirmButtonColor: '#d33',
            //         cancelButtonColor: '#6c757d',
            //         confirmButtonText: 'Yes, delete it!'
            //     }).then((result) => {
            //         if (result.isConfirmed) {
            //             $.ajax({
            //                 url: "ajax/features_facilities_crud.php",
            //                 type: "POST",
            //                 data: {
            //                     action: "delete",
            //                     id: id
            //                 },
            //                 success: function(response) {
            //                     if (response.trim() === "success") {
            //                         Swal.fire('Deleted!', 'The feature has been deleted.', 'success');
            //                         $(document).trigger("refreshFeatures"); // 🔄 reload via event
            //                     } else {
            //                         Swal.fire('Error!', 'Unable to delete the feature.', 'error');
            //                     }
            //                 }
            //             });
            //         }
            //     });
            // });

            $(document).on("click", ".deleteBtn", function(e) {
                e.preventDefault();

                let id = $(this).data("id");
                let table = $(this).data("table"); // 👈 dynamic table
                let id_col = $(this).data("idcol") || "sr_no"; // 👈 optional (default sr_no)

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This will be deleted permanently!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "ajax/features_facilities_crud.php",
                            type: "POST",
                            data: {
                                action: "delete",
                                id: id,
                                table: table,
                                id_col: id_col
                            },
                            success: function(response) {
                                if (response.trim() === "success") {
                                    Swal.fire('Deleted!', 'Item has been deleted.', 'success');
                                    $(document).trigger("refreshData", [table]);
                                } else {
                                    Swal.fire('Error!', 'Unable to delete.', 'error');
                                }
                            }
                        });
                    }
                });
            });


            $("#facilities_s_form").on("submit", function(e) {
                e.preventDefault();
                // console.log("hello");
                let data = new FormData(this);
                data.append('add_facility', '');
                $.ajax({
                    url: "ajax/features_facilities_crud.php",
                    type: "POST",
                    data: data,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        console.log(response);
                        $("#facilities-s").modal("hide");
                        $("#facilities_s_form")[0].reset();
                        $(document).trigger("refreshData", ["facilities"]);

                    }

                });
            });

            function loadFacilitiesData() {
                $.ajax({
                    url: 'ajax/features_facilities_crud.php',
                    type: 'POST',
                    data: {
                        action: "facilities"
                    },
                    dataType: "json",
                    success: function(response) {
                        let rows = '';
                        // $path = FACILITIES_IMG_PATH;

                        if (!Array.isArray(response) || response.length === 0) {
                            rows = `<tr>
                                <td colspan="5" class="text-center text-muted">No facilities yet</td>
                            </tr>`;
                        } else {
                            $.each(response, function(index, item) {
                                rows += `
                            <tr class="align-middle">
                                <td>${item.id}</td>
                                <td>${item.name}</td>
                                <td><img src="${item.image}" width="100px"></td>
                                <td width="25%">${item.description}</td>
                                <td>
                                    <button class="btn btn-danger btn-sm deleteBtn" data-id="${item.sr_no}" data-table="facilities">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </td>
                            </tr>`;
                            });
                        }

                        $('#facilitiesData').html(rows);
                    }
                });
            }

            // ✅ Centralized reload listener
            // $(document).on("refreshFeatures", function() {
            //     loadFeaturesData();
            //     loadFacilitiesData();
            // });

            $(document).on("refreshData", function(e, table) {
                if (table === "features") {
                    loadFeaturesData();
                }
                if (table === "facilities") {
                    loadFacilitiesData();
                }
            });

            // Run once on page load
            // $(document).trigger("refreshFeatures");
            $(document).trigger("refreshData", ["features"]);
            $(document).trigger("refreshData", ["facilities"]);

        });
    </script>
</body>

</html>