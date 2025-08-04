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

        $('#btn_submit_application').click(function(){

            $.validator.addMethod("primary_id", function (value, element) {
                return this.optional(element) || parseInt(value) > 0;
            });

            // $.validator.addMethod("secondary_id", function (value, element) {
            //     return this.optional(element) || parseInt(value) > 0;
            // });

            $('#franchisee_application_form').validate({

                rules : {
            
                    name_of_franchisee : {    
                        required : true,            
                    },

                    date_of_birth : {
                        required: true,
                    },

                    place_of_birth : { 
                        required : true,
                    },

                    nationality : {
                        required: true,
                    },

                    present_address : {
                        required: true,
                    },

                    permanent_address : {
                        required: true,
                    },

                    zip_code : {
                        required: true,
                    },

                    years_of_residency : {
                        required: true,
                    },

                    email_address: {
                        required: true,
                    },

                    contact_no: {
                        required: true,
                        minlength: 11,
                        maxlength: 11,
                    },

                    primary_id: {
                        primary_id: "0",
                    },

                    // secondary_id: {
                    //     secondary_id: "0",
                    // },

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

                    agent_code: {
                        required: true,
                    },

                    agent_name: {
                        required: true,
                    },
            
                },
            
                messages : {
            
                    name_of_franchisee : {    
                        required : 'Required',            
                    },

                    date_of_birth : {
                        required: "Required",
                    },

                    place_of_birth : { 
                        required: "Required",
                    },

                    nationality : {
                        required: "Required",
                    },

                    present_address: {
                        required: "Required",
                    },

                    permanent_address : {
                        required: "Required",
                    },

                    zip_code : {
                        required: "Required",
                    },

                    years_of_residency : {
                        required: "Required",
                    },

                    contact_no: {
                        required: "Required",
                        minlength: "11 digits is required",
                        maxlength: "11 digits is required",
                    },

                    email_address: {
                        required: "Required",
                    },

                    primary_id: {
                        primary_id: "Required",
                    },

                    // secondary_id: {
                    //     secondary_id: "Required",
                    // },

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

                    agent_code : {
                        required: "Required",
                    },

                    agent_name : {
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

                        $('#client_application').val(1);
            
                        swal({
            
                            title: 'Do you want to submit application?',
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
                                        data : $('#franchisee_application_form').serialize(),
                                        dataType : 'json',
                                        cache: false,
                    
                                        beforeSend: function() {

                                            $('#check-icon').hide();
                    
                                            $('#send-email-loader').show();
                    
                                            $('#btn_submit_application').attr('disabled', true);
                    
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
                                                    data : $('#franchisee_application_form').serialize(),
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
                    
                                            $('#btn_submit_application').attr('disabled', false);
                                            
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
                                        data : $('#franchisee_application_form').serialize(),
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

                                                    location.reload();
                                                    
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