Dropzone.autoDiscover = false;

var dropzone = new Dropzone("#mydropzone", {

    url: 'app/ImageController',
    paramName: "file",
    acceptedFiles: ".png,.jpg,.gif,.bmp,.jpeg",
    parallelUploads: 10,
    autoProcessQueue: false,
    addRemoveLinks : true,

    init: function() {        

        Dropzone = this;

        this.on("addedfile", function(file) {

            var preview = document.getElementsByClassName('dz-preview');
                    
            preview = preview[preview.length - 1];

        });

        $('#btn_submit_renewal_upgrade').click(function(){

            $.validator.addMethod("upgrade_to", function (value, element) {
                return this.optional(element) || parseInt(value) > 0;
            });

            $('#renewal_upgrade_form').validate({

                rules : {

                    online_payment : {
                        required: true,
                    },

                    bank_transfers : {
                        required: true,
                    },

                    remittance : {
                        required: true,
                    },

                    reference_no : {
                        required: true,
                    },

                    gcash_reference_no:{
                        required: true,
                    },

                    paymaya_reference_no: {
                        required: true,
                    },

                    paypal_reference_no:{
                        required: true,
                    },

                    metrobank_reference_no: {
                        required: true,
                    },

                    bdo_reference_no: {
                        required: true,
                    },

                    bpi_reference_no: {
                        required: true,
                    },

                    cebuana_control_no: {
                        required: true,
                    },

                    upgrade_to: {
                        required: true,
                    },
            
                },
            
                messages : {

                    online_payment : {
                        required: "Please select mode of payment",
                    },

                    bank_transfers : {
                        required: "Please select mode of payment",
                    },

                    remittance : {
                        required: "Please select mode of payment",
                    },

                    reference_no : {
                        required: "Required",
                    },

                    gcash_reference_no:{
                        required: "Required",
                    },
                    
                    paymaya_reference_no: {
                        required: "Required",
                    },

                    paypal_reference_no:{
                        required: "Required",
                    },

                    metrobank_reference_no: {
                        required: "Required",
                    },

                    bdo_reference_no: {
                        required: "Required",
                    },

                    bpi_reference_no: {
                        required: "Required",
                    },

                    cebuana_control_no: {
                        required: "Required",
                    },

                    upgrade_to: {
                        required: "Required",
                    },
            
                },
            
                submitHandler : function (){
            
                    var files = Dropzone.files.length;
            
                    if (files == 0) {

                        swal({
    
                            title: 'Please upload proof of payment',
                            icon: "info",
                            text: 'please check the required file upload',
                            closeOnClickOutside: false,
        
                        });
            
                    } else {
            
                        swal({
            
                            title: 'Do you want to submit?',
                            icon: 'info',
                            closeOnClickOutside: false,
                            buttons: true,
                
                        }).then((willConfirmed) => {
                
                            if (willConfirmed) {

                                /*--- Mailer Feeback ---*/
                
                                function enable_mailer(){

                                    var get_url = 'resources/mailer';
                
                                    $.ajax({
                    
                                        method : 'POST',
                                        url : get_url,
                                        data : $('#renewal_upgrade_form').serialize(),
                                        dataType : 'json',
                                        cache: false,
                    
                                        beforeSend: function() {

                                            $('#check-icon').hide();
                    
                                            $('#send-email-loader').show();
                    
                                            $('#btn_submit_renewal_upgrade').attr('disabled', true);
                    
                                        },
                    
                                        success: function(response) {
                    
                                            if (response.status != 1) {
                    
                                                swal({
                    
                                                    title: response.title,
                                                    icon: response.icon,
                                                    text: response.description,
                                                    closeOnClickOutside: false,
                                
                                                });
                                                
                                            } else {

                                                var get_url = 'app/CheckoutController';
                    
                                                $.ajax({
                                                
                                                    method : 'POST',
                                                    url : get_url,
                                                    data : $('#renewal_upgrade_form').serialize(),
                                                    dataType : 'json',
                                                    cache: false,
                                                    success : function (response){

                                                        dropzone.processQueue();

                                                        swal({
                
                                                            title: response.title,
                                                            icon: response.icon,
                                                            text: response.description,
                                                            closeOnClickOutside: false,
                                        
                                                        }).then((willConfirmed) => {

                                                            if (willConfirmed) {
        
                                                                location.reload();
                                                                
                                                            }
        
                                                        });

                                                    },
                                                
                                                });
                    
                                            }
                        
                                        },                    
                    
                                        complete: function() {

                                            $('#check-icon').show();
                    
                                            $('#send-email-loader').hide();
                    
                                            $('#btn_submit_renewal_upgrade').attr('disabled', false);
                                            
                                        }
                    
                                    });

                                }

                                // enable_mailer();

                                /*--- Non Mailer ---*/

                                function non_mailer(){

                                    var get_url = 'app/CheckoutController';
                
                                    $.ajax({
                                    
                                        method : 'POST',
                                        url : get_url,
                                        data : $('#renewal_upgrade_form').serialize(),
                                        dataType : 'json',
                                        cache: false,

                                        beforeSend: function() {

                                            $('#check-icon').hide();
                    
                                            $('#send-email-loader').show();
                    
                                            $('#send_message').attr('disabled', true);
                    
                                        },
                    
                                        success: function(response) {
                    
                                            dropzone.processQueue();

                                            swal({
        
                                                title: response.title,
                                                icon: response.icon,
                                                text: response.description,
                                                closeOnClickOutside: false,
                            
                                            }).then((willConfirmed) => {

                                                if (willConfirmed) {

                                                    window.location.href="index";
                                                    
                                                }

                                            });
                        
                                        },                    
                    
                                        complete: function() {

                                            $('#check-icon').show();
                    
                                            $('#send-email-loader').hide();
                    
                                            $('#send_message').attr('disabled', false);
                                            
                                        }
                                    
                                    });

                                }

                                non_mailer();
                
                            } else {
                
                                swal({
                
                                    title: 'Process has been cancelled',
                                    icon: 'error',
                                    closeOnClickOutside: false,
                
                                });
                
                            }
                            
                        });
            
                    }
            
                },
            
            });

        });

        this.on("sending", function(data, xhr, formData) {
            
            formData.append("_token", $('[name=_token]').val());
            formData.append("client_id", $('#client_id').val());
            formData.append("contract_id", $('#contract_id').val());
            formData.append("client_application", $('#client_application').val());

        });

        this.on("error", function(file, response) {

            swal({
                text: 'An error occurred while uploading. Please try again. ',
                icon: "info",
                confirmButtonText: 'Close',
                closeOnClickOutside: false,
            });

        });

    }

});