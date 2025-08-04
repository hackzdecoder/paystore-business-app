$(function () {
    $("#email_us_form").validate({
        rules: {
            your_name: {
                required: true,
            },

            your_email: {
                required: true,
            },

            subject: {
                required: true,
            },

            message: {
                required: true,
            },
        },

        messages: {
            your_name: {
                required: "Required",
            },

            your_email: {
                required: "Required",
            },

            subject: {
                required: "Required",
            },

            message: {
                required: "Required",
            },
        },

        submitHandler: function () {
            $("#submit_mailer").val(1);

            swal({
                title: "Do you want to sent email?",
                icon: "info",
                closeOnClickOutside: false,
                buttons: true,
            }).then((willConfirmed) => {
                if (willConfirmed) {
                    var get_url = "resources/mailer";

                    $.ajax({
                        method: "POST",
                        url: get_url,
                        data: $("#email_us_form").serialize(),
                        dataType: "json",
                        cache: false,

                        beforeSend: function () {
                            $("#send-email-loader").show();

                            $("#send_message").attr("disabled", true);
                        },

                        success: function (response) {
                            if (response.status != 1) {
                                swal({
                                    title: response.title,
                                    icon: response.icon,
                                    text: response.description,
                                    closeOnClickOutside: false,
                                });
                            } else {
                                swal({
                                    title: response.title,
                                    icon: response.icon,
                                    text: response.description,
                                    closeOnClickOutside: false,
                                });
                            }
                        },

                        complete: function () {
                            $("#send-email-loader").hide();

                            $("#send_message").attr("disabled", false);
                        },
                    });
                } else {
                    swal({
                        title: "Process has been cancelled",
                        icon: "error",
                        closeOnClickOutside: false,
                    });
                }
            });
        },
    });

    $(".select-package").bind("click", function (e) {
        e.preventDefault();

        var get_url = "packages";

        var selected_package = $(this).attr("id");

        $.ajax({
            method: "POST",
            url: get_url,
            data: { selected_package: selected_package },
            dataType: "json",
            cache: false,

            success: function (data) {
                function number_format(num) {
                    var digit = num.toString().split(".");

                    digit[0] = digit[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");

                    return digit.join(".");
                }

                $("#package-img").html(
                    '<img src="public/img/accounts/' +
                    data.package_image +
                    '" class="img-fluid"/>'
                );

                function modal() {
                    $("#modal_package_details").modal({
                        backdrop: "static",
                        keyboard: true,
                        show: true,
                    });
                }

                if (
                    data.package_name == "ATM WITHDRAWAL" ||
                    data.package_name == "CREDIT SWIPER"
                ) {
                    $("#txt_offers").html("Service Offers");
                    $("#txt_package_inclusions").html("Package Inclusions");
                    $("#txt_advantages").html("Advantages");

                    $("#service_offer_lists").html(data);
                } else {
                    $("#txt_offers").html("Service Offers");
                    $("#txt_package_inclusions").html("Package Inclusions");
                    $("#txt_advantages").html("Upgrades");
                }

                function package_type() {
                    switch (data.package_type) {
                        case "LT":
                            var package_type = "LIFE TIME";

                            $("#txt_package_name").html(
                                '<strong class="text-capitalize">' +
                                data.package_name +
                                " (" +
                                package_type +
                                ") " +
                                " </strong>"
                            );

                            modal();

                            break;

                        case "3Y":
                            var package_type = "3 YEARS";

                            $("#txt_package_name").html(
                                '<strong class="text-capitalize">' +
                                data.package_name +
                                " (" +
                                package_type +
                                ") " +
                                " </strong>"
                            );

                            modal();

                            break;

                        case "5Y":
                            var package_type = "5 YEARS";

                            $("#txt_package_name").html(
                                '<strong class="text-capitalize">' +
                                data.package_name +
                                " (" +
                                package_type +
                                ") " +
                                " </strong>"
                            );

                            modal();

                            break;

                        default:
                            $("#btn_checkout").attr("disabled", true);

                            swal({
                                title: "This package is not available",
                                icon: "error",
                                closeOnClickOutside: false,
                            });
                    }
                }

                package_type();

                function package_lists() {
                    var pckg_desc = data.service_offers;

                    pckg_desc = pckg_desc.replace(/(.+),$/, "$1");

                    var package_description = pckg_desc.split(",");

                    let lists = "";

                    package_description.forEach(package_desc);

                    $("#lists_package_description").html(lists);

                    function package_desc(value) {
                        lists +=
                            "<li class='nav-link'><i class='bi bi-check'></i>" +
                            value +
                            "</li>";
                    }
                }

                package_lists();

                function inclusion_lists() {
                    var inclusions = data.package_inclusions;

                    inclusions = inclusions.replace(/(.+),$/, "$1");

                    var package_inclusions = inclusions.split(",");

                    let lists = "";

                    package_inclusions.forEach(package_inc);

                    $("#lists_package_inclusions").html(lists);

                    function package_inc(value) {
                        lists +=
                            "<li class='nav-link'><i class='bi bi-check'></i>" +
                            value +
                            "</li>";
                    }
                }

                inclusion_lists();

                function renewal_upgrade_descriptions() {
                    var renewal_upgrade_descriptions =
                        data.renewal_upgrade_descriptions.split("|");

                    let lists = "";

                    renewal_upgrade_descriptions.forEach(renewal_upgrade_desc);

                    $("#renewal_upgrade").html(lists);

                    function renewal_upgrade_desc(value) {
                        lists +=
                            "<li class='nav-link'><i class='bi bi-check'></i>" +
                            value +
                            "</li>";
                    }
                }

                renewal_upgrade_descriptions();

                $("#txt_package_price").html(
                    "<strong>Price : &#8369 " +
                    number_format(parseFloat(data.package_price).toFixed(2)) +
                    "</strong>"
                );

                $("#package_avail").val(data.category_id);

                $("#btn_checkout").attr("disabled", false);
            },
        });
    });

    $("#btn_avail_package").click(function () {
        $("#modal_franchisee_application").modal({
            backdrop: "static",
            keyboard: true,
            show: true,
        });
    });

    $("#request_renewal_upgrade_form").validate({
        rules: {
            email_address: {
                required: true,
            },
        },

        messages: {
            email_address: {
                required: "Required",
            },
        },

        submitHandler: function () {
            $("#submit_mailer").val(2);

            swal({
                title: "Do you want to proceed verification?",
                icon: "info",
                closeOnClickOutside: false,
                buttons: true,
            }).then((willConfirmed) => {
                if (willConfirmed) {
                    var get_url = "resources/mailer";

                    $.ajax({
                        method: "POST",
                        url: get_url,
                        data: $("#request_renewal_upgrade_form").serialize(),
                        dataType: "json",
                        cache: false,

                        beforeSend: function () {
                            $("#send-email-loader").show();

                            $("#submit_email_verification").attr("disabled", true);
                        },

                        success: function (response) {
                            if (response.status != 1) {
                                swal({
                                    title: response.title,
                                    icon: response.icon,
                                    text: response.description,
                                    closeOnClickOutside: false,
                                });
                            } else {
                                swal({
                                    title: response.title,
                                    icon: response.icon,
                                    text: response.description,
                                    closeOnClickOutside: false,
                                });
                            }
                        },

                        complete: function () {
                            $("#send-email-loader").hide();

                            $("#submit_email_verification").attr("disabled", false);
                        },
                    });
                } else {
                    swal({
                        title: "Process has been cancelled",
                        icon: "error",
                        closeOnClickOutside: false,
                    });
                }
            });
        },
    });

    $("#upgrade_to").change(function () {
        var get_url = "packages";

        var package_category_id = $(this).val();

        $.ajax({
            method: "POST",
            url: get_url,
            data: {
                upgrade_package_details: 1,
                package_category_id: package_category_id,
            },
            dataType: "json",
            success: function (data) {

                $("#package_renew_upgrade_price").val(parseFloat(data.package_price).toFixed(2));
                $("#years_of_term").val(data.package_type);

                if (
                    $("#package_availed").val() == "PREMIUM LITE (LT)" ||
                    $("#package_availed").val() == "PREMIUM PRO (LT)"
                ) {
                    var upgrade_package_id =
                        data.package_name + " (" + data.package_type + ")";

                    $("#package_upgrade").val(upgrade_package_id);

                    switch (upgrade_package_id) {
                        case "SILVER PRO (3Y)":
                            $("#amount_to_pay").val(parseFloat(135000).toFixed(2));

                            break;

                        case "SILVER PRO (5Y)":
                            $("#amount_to_pay").val(parseFloat(215000).toFixed(2));

                            break;

                        case "SILVER PRO (LT)":
                            $("#amount_to_pay").val(parseFloat(290000).toFixed(2));

                            break;

                        default:
                            $("#amount_to_pay").val("");

                            break;
                    }
                } else if ($("#package_availed").val() == "SILVER LITE (3Y)") {
                    var upgrade_package_id =
                        data.package_name + " (" + data.package_type + ")";

                    $("#package_upgrade").val(upgrade_package_id);

                    switch (upgrade_package_id) {
                        case "SILVER LITE (5Y)":
                            $("#amount_to_pay").val(parseFloat(100000).toFixed(2));

                            $("#btn_submit_renewal_upgrade").attr("disabled", false);

                            break;

                        case "SILVER LITE (LT)":
                            $("#amount_to_pay").val(parseFloat(230000).toFixed(2));

                            $("#btn_submit_renewal_upgrade").attr("disabled", false);

                            break;

                        case "GOLD (NOT AVAILABLE)":
                            swal({
                                title: "This package is not available",
                                icon: "error",
                                closeOnClickOutside: false,
                            });

                            $("#btn_submit_renewal_upgrade").attr("disabled", true);

                            $("#amount_to_pay").val("");

                            break;

                        default:
                            $("#amount_to_pay").val("");

                            break;
                    }
                } else if ($("#package_availed").val() == "SILVER LITE (5Y)") {
                    var upgrade_package_id =
                        data.package_name + " (" + data.package_type + ")";

                    $("#package_upgrade").val(upgrade_package_id);

                    switch (upgrade_package_id) {
                        case "SILVER LITE (LT)":
                            $("#amount_to_pay").val(parseFloat(230000).toFixed(2));

                            $("#btn_submit_renewal_upgrade").attr("disabled", false);

                            break;

                        case "GOLD (NOT AVAILABLE)":
                            swal({
                                title: "This package is not available",
                                icon: "error",
                                closeOnClickOutside: false,
                            });

                            $("#btn_submit_renewal_upgrade").attr("disabled", true);

                            $("#amount_to_pay").val("");

                            break;

                        default:
                            $("#amount_to_pay").val("");

                            break;
                    }
                } else if ($("#package_availed").val() == "SILVER LITE (LT)") {
                    var upgrade_package_id = data.package_name;

                    $("#package_upgrade").val(upgrade_package_id);

                    switch (upgrade_package_id) {
                        case "GOLD (NOT AVAILABLE)":
                            swal({
                                title: "This package is not available",
                                icon: "error",
                                closeOnClickOutside: false,
                            });

                            $("#btn_submit_renewal_upgrade").attr("disabled", true);

                            $("#amount_to_pay").val("");

                            break;

                        default:
                            $("#amount_to_pay").val("");

                            break;
                    }
                } else if ($("#package_availed").val() == "SILVER PRO (3Y)") {
                    var upgrade_package_id =
                        data.package_name + " (" + data.package_type + ")";

                    $("#package_upgrade").val(upgrade_package_id);

                    switch (upgrade_package_id) {
                        case "SILVER PRO (5Y)":
                            $("#amount_to_pay").val(parseFloat(150000).toFixed(2));

                            $("#btn_submit_renewal_upgrade").attr("disabled", false);

                            break;

                        case "SILVER PRO (LT)":
                            $("#amount_to_pay").val(parseFloat(250000).toFixed(2));

                            $("#btn_submit_renewal_upgrade").attr("disabled", false);

                            break;

                        case "GOLD (NOT AVAILABLE)":
                            swal({
                                title: "This package is not available",
                                icon: "error",
                                closeOnClickOutside: false,
                            });

                            $("#btn_submit_renewal_upgrade").attr("disabled", true);

                            $("#amount_to_pay").val("");

                            break;

                        default:
                            $("#amount_to_pay").val("");

                            break;
                    }
                } else if ($("#package_availed").val() == "SILVER PRO (5Y)") {
                    var upgrade_package_id =
                        data.package_name + " (" + data.package_type + ")";

                    $("#package_upgrade").val(upgrade_package_id);

                    switch (upgrade_package_id) {
                        case "SILVER PRO (LT)":
                            $("#amount_to_pay").val(parseFloat(250000).toFixed(2));

                            $("#btn_submit_renewal_upgrade").attr("disabled", false);

                            break;

                        case "GOLD (NOT AVAILABLE)":
                            swal({
                                title: "This package is not available",
                                icon: "error",
                                closeOnClickOutside: false,
                            });

                            $("#btn_submit_renewal_upgrade").attr("disabled", true);

                            $("#amount_to_pay").val("");

                            break;

                        default:
                            $("#amount_to_pay").val("");

                            break;
                    }
                } else if ($("#package_availed").val() == "SILVER PRO (LT)") {
                    var upgrade_package_id =
                        data.package_name + " (" + data.package_type + ")";

                    $("#package_upgrade").val(upgrade_package_id);

                    switch (upgrade_package_id) {
                        case "GOLD (NOT AVAILABLE)":
                            swal({
                                title: "This package is not available",
                                icon: "error",
                                closeOnClickOutside: false,
                            });

                            $("#btn_submit_renewal_upgrade").attr("disabled", true);

                            $("#amount_to_pay").val("");

                            break;

                        default:
                            $("#amount_to_pay").val("");

                            break;
                    }
                }
            },
        });
    });
});
