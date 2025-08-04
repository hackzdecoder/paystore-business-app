$(document).ready(function() {

  $('.select-package-descriptions .select-package-descriptions-container:nth-child(1) .select-package-descriptions-head').addClass('active');
  $('.select-package-descriptions .select-package-descriptions-container:nth-child(1) .select-package-descriptions-content').slideDown();

  $('.select-package-descriptions-head').on('click', function() {

      if($(this).hasClass('active')) {
          
        $(this).siblings('.select-package-descriptions-content').slideUp();
        $(this).removeClass('active');

      } else {

        $('.select-package-descriptions-content').slideUp();
        $('.select-package-descriptions-head').removeClass('active');
        $(this).siblings('.select-package-descriptions-content').slideToggle();
        $(this).toggleClass('active');

      }
      
  });   

});

$(document).ready(function() {

  $('.show-package-descriptions .show-package-descriptions-container:nth-child(1) .show-package-descriptions-head').addClass('active');
  $('.show-package-descriptions .show-package-descriptions-container:nth-child(1) .show-package-descriptions-content').slideDown();

  $('.show-package-descriptions-head').on('click', function() {

      if($(this).hasClass('active')) {
          
        $(this).siblings('.show-package-descriptions-content').slideUp();
        $(this).removeClass('active');

      } else {

        $('.show-package-descriptions-content').slideUp();
        $('.show-package-descriptions-head').removeClass('active');
        $(this).siblings('.show-package-descriptions-content').slideToggle();
        $(this).toggleClass('active');

      }
      
  });   

});

$('#over_the_counter').prop('checked', true);

$('#select_over_counter').val(1);

$('#online-payment-transfers').prop('hidden', true);
$('#bank-transfers').prop('hidden', true);
$('#remittance-transfers').prop('hidden', true);

$('#gcash-reference-no').prop('hidden', true);
$('#paymaya-reference-no').prop('hidden', true);
$('#paypal-reference-no').prop('hidden', true);

$('#metrobank-reference-no').prop('hidden', true);
$('#bdo-reference-no').prop('hidden', true);
$('#bpi-reference-no').prop('hidden', true);

$('#remittance-transfers').prop('hidden', true);
$('#cebuana-control-no').prop('hidden', true);

$('input[name="payment_method"]').click(function(){

  $('#select_over_counter').val(0);
  $('#reference_no').val("");
  $('#over-counter-payment-transfers').prop('hidden', true);
  $('#over-counter-transfers').prop('hidden', true);

    if ($('#online_payment').prop('checked') == true) {

      $('#online-payment-transfers').prop('hidden', false);
      $('#over_the_counter').prop('checked', false);
    
    } else {

      $('#gcash-reference-no').prop('hidden', true);
      $('#paymaya-reference-no').prop('hidden', true);
      $('#paypal-reference-no').prop('hidden', true);

      $('#gcash').prop('checked', false);
      $('#paymaya').prop('checked', false);
      $('#paypal').prop('checked', false);

      $('#gcash_reference_no').val("");
      $('#paymaya_reference_no').val("");
      $('#paypal_reference_no').val("");

      $('#online-payment-transfers').prop('hidden', true);
      $('#over_the_counter').prop('checked', false);

      $('#select_gcash').val(0);
      $('#select_paymaya').val(0);
      $('#select_paypal').val(0);

    }        
    
    if ($('#bank').prop('checked') == true) {

      $('#bank-transfers').prop('hidden', false);
      $('#over_the_counter').prop('checked', false);
    
    } else {

      $('#metrobank-reference-no').prop('hidden', true);
      $('#bdo-reference-no').prop('hidden', true);
      $('#bpi-reference-no').prop('hidden', true);

      $('#metrobank').prop('checked', false);
      $('#bdo').prop('checked', false);
      $('#bpi').prop('checked', false);

      $('#metrobank_reference_no').val("");
      $('#bdo_reference_no').val("");
      $('#bpi_reference_no').val("");

      $('#bank-transfers').prop('hidden', true);
      $('#over_the_counter').prop('checked', false);

      $('#select_metrobank').val(0);
      $('#select_bdo').val(0);
      $('#select_bpi').val(0);

    }
    
    if ($('#remittance').prop('checked') == true) {

      $('#remittance-transfers').prop('hidden', false);
      $('#over_the_counter').prop('checked', false);
    
    } else {

      $('#cebuana-control-no').prop('hidden', true);

      $('#cebuana').prop('checked', false);

      $('#cebuana_control_no').val("");
      
      $('#remittance-transfers').prop('hidden', true);
      $('#over_the_counter').prop('checked', false);

      $('#select_cebuana').val(0);

    }
    
    if($('#online_payment').prop('checked') == false && $('#bank').prop('checked') == false && $('#remittance').prop('checked') == false) { 

      $('#over_the_counter').prop('checked', true);
      $('#select_over_counter').val(1);
      $('#over-counter-payment-transfers').prop('hidden', false);
      $('#over-counter-transfers').prop('hidden', false);

      $('#online-payment-transfers').prop('hidden', true);
      $('#bank-transfers').prop('hidden', true);
      $('#remittance-transfers').prop('hidden', true);

      $('#gcash').prop('checked', false);
      $('#paymaya').prop('checked', false);
      $('#paypal').prop('checked', false);

      $('#metrobank').prop('checked', false);
      $('#bdo').prop('checked', false);
      $('#bpi').prop('checked', false);

      $('#cebuana').prop('checked', false);

      $('#reference_no').val("");

      $('#gcash_reference_no').val("");
      $('#paymaya_reference_no').val("");
      $('#paypal_reference_no').val("");

      $('#metrobank_reference_no').val("");
      $('#bdo_reference_no').val("");
      $('#bpi_reference_no').val("");
      
      $('#cebuana_control_no').val("");

    }

});

$('input[name="online_payment"]').click(function(){

    $('#select_over_counter').val(0);
    $('#reference_no').val("");
    $('#over-counter-transfers').prop('hidden', true);

    if ($('#gcash').prop('checked') == true) {

      $('#select_gcash').val(1);
      $('#gcash-reference-no').prop('hidden', false);
        
    } else {

      $('#select_gcash').val(0);
      $('#gcash-reference-no').prop('hidden', true);
      $('#gcash_reference_no').val("");

    }

    if ($('#paymaya').prop('checked') == true) {

      $('#select_paymaya').val(1);
      $('#paymaya-reference-no').prop('hidden', false);
        
    } else {

      $('#select_paymaya').val(0);
      $('#paymaya-reference-no').prop('hidden', true);
      $('#paymaya_reference_no').val("");

    }

    if ($('#paypal').prop('checked') == true) {

      $('#select_paypal').val(1);
      $('#paypal-reference-no').prop('hidden', false);
        
    } else {

      $('#select_paypal').val(0);
      $('#paypal-reference-no').prop('hidden', true);
      $('#paypal_reference_no').val("");

    }

    if($('#gcash').prop('checked') == false && $('#paymaya').prop('checked') == false && $('#paypal').prop('checked') == false) {

      $('#reference_no').val("");
      $('#over-counter-transfers').prop('hidden', true);
      
      $('#gcash-reference-no').prop('hidden', true);
      $('#paymaya-reference-no').prop('hidden', true);
      $('#paypal-reference-no').prop('hidden', true);

      $('#gcash_reference_no').val("");
      $('#paymaya_reference_no').val("");
      $('#paypal_reference_no').val("");

    }

});

$('input[name="bank_transfers"]').click(function(){

  $('#select_over_counter').val(0);
  $('#reference_no').val("");
  $('#over-counter-transfers').prop('hidden', true);

  if ($('#metrobank').prop('checked') == true) {

    $('#select_metrobank').val(1);
    $('#metrobank-reference-no').prop('hidden', false);
      
  } else {

    $('#select_metrobank').val(0);
    $('#metrobank-reference-no').prop('hidden', true);
    $('#metrobank_reference_no').val("");

  }

  if ($('#bdo').prop('checked') == true) {

    $('#select_bdo').val(1);
    $('#bdo-reference-no').prop('hidden', false);
      
  } else {

    $('#select_bdo').val(0);
    $('#bdo-reference-no').prop('hidden', true);
    $('#bdo_reference_no').val("");

  }

  if ($('#bpi').prop('checked') == true) {

    $('#select_bpi').val(1);
    $('#bpi-reference-no').prop('hidden', false);
      
  } else {

    $('#select_bpi').val(0);
    $('#bpi-reference-no').prop('hidden', true);
    $('#bpi_reference_no').val("");

  }

  if($('#metrobank').prop('checked') == false && $('#bdo').prop('checked') == false && $('#bpi').prop('checked') == false) {

    $('#reference_no').val("");
    $('#over-counter-transfers').prop('hidden', true);
    
    $('#metrobank-reference-no').prop('hidden', true);
    $('#bdo-reference-no').prop('hidden', true);
    $('#bpi-reference-no').prop('hidden', true);

    $('#metrobank_reference_no').val("");
    $('#bdo_reference_no').val("");
    $('#bpi_reference_no').val("");

  }

});

$('input[name="remittance"]').click(function() {

  $('#select_over_counter').val(0);
  $('#reference_no').val("");

  if ($('#cebuana').prop('checked') == true) {

    $('#select_cebuana').val(1);
    $('#cebuana-control-no').prop('hidden', false);
      
  } else {

    $('#select_cebuana').val(0);
    $('#cebuana-control-no').prop('hidden', true);
    $('#cebuana_control_no').val("");

  }

  if ($('#cebuana').prop('checked') == false) {

    $('#reference_no').val("");
    $('#over-counter-transfers').prop('hidden', true);

    $('#cebuana-control-no').prop('hidden', true);
    $('#cebuana_control_no').val("");
    
  }

});

$('#add_gcash_reference_no').prop('hidden', true);
$('#save-reference-no-gcash').prop('hidden', true);

$('#add_paymaya_reference_no').prop('hidden', true);
$('#save-reference-no-paymaya').prop('hidden', true);

$('#add_paypal_reference_no').prop('hidden', true);
$('#save-reference-no-paypal').prop('hidden', true);

$('#add-reference-no-gcash').click(function(){
    
  $('#add_gcash_reference_no').prop('hidden', false);
  $('#save-reference-no-gcash').prop('hidden', false);
  $(this).prop('hidden', true);

});

$('#cancel-reference-no-gcash').click(function(){

  $('#add-reference-no-gcash').prop('hidden', false);
  $('#add_gcash_reference_no').prop('hidden', true);
  $('#save-reference-no-gcash').prop('hidden', true);
  $('#add_gcash_reference_no').val("");
  $('#gcash_reference_no').val("");

});

$('#save-reference-no-gcash').click(function(){

  var gcash_ref_no = $('#gcash_reference_no').val() + $('#add_gcash_reference_no').val() + ", ";

  $('#gcash_reference_no').val(gcash_ref_no);
  $('#add_gcash_reference_no').val("");

  $(this).prop('hidden', true);
  $('#add_gcash_reference_no').prop('hidden', true);
  $('#save-reference-no-gcash').prop('hidden', true);
  $('#add-reference-no-gcash').prop('hidden', false);

});

$('#add-reference-no-paymaya').click(function(){
    
  $('#add_paymaya_reference_no').prop('hidden', false);
  $('#save-reference-no-paymaya').prop('hidden', false);
  $(this).prop('hidden', true);

});

$('#cancel-reference-no-paymaya').click(function(){

  $('#add-reference-no-paymaya').prop('hidden', false);
  $('#add_paymaya_reference_no').prop('hidden', true);
  $('#save-reference-no-paymaya').prop('hidden', true);
  
  $('#add_paymaya_reference_no').val("");
  $('#paymaya_reference_no').val("");

});

$('#save-reference-no-paymaya').click(function(){

    var paymaya_ref_no = $('#paymaya_reference_no').val() + $('#add_paymaya_reference_no').val() + ", ";

    $('#paymaya_reference_no').val(paymaya_ref_no);
    $('#add_paymaya_reference_no').val("");

    $(this).prop('hidden', true);
    $('#add_paymaya_reference_no').prop('hidden', true);
    $('#save-reference-no-paymaya').prop('hidden', true);
    $('#add-reference-no-paymaya').prop('hidden', false);

});

$('#add-reference-no-paypal').click(function(){
    
    $('#add_paypal_reference_no').prop('hidden', false);
    $('#save-reference-no-paypal').prop('hidden', false);
    $(this).prop('hidden', true);

});

$('#cancel-reference-no-paypal').click(function(){

    $('#add-reference-no-paypal').prop('hidden', false);
    $('#add_paypal_reference_no').prop('hidden', true);
    $('#save-reference-no-paypal').prop('hidden', true);
    
    $('#add_paypal_reference_no').val("");
    $('#paypal_reference_no').val("");

});

$('#save-reference-no-paypal').click(function() {

    var paypal_ref_no = $('#paypal_reference_no').val() + $('#add_paypal_reference_no').val() + ", ";
    
    $('#paypal_reference_no').val(paypal_ref_no);
    $('#add_paypal_reference_no').val("");

    $(this).prop('hidden', true);
    $('#add_paypal_reference_no').prop('hidden', true);
    $('#save-reference-no-paypal').prop('hidden', true);
    $('#add-reference-no-paypal').prop('hidden', false);

});

$('#btn_client_application_close').click(function() {

  $('#client_application').val(0);

});

$('#date_of_birth').change(function() {

  var dob = new Date($(this).val());

  var month_diff = Date.now() - dob.getTime();  

  var age_dt = new Date(month_diff);
  
  var year = age_dt.getUTCFullYear();  

  var age = Math.abs(year - 1970);

  $('#age').val(age);

});

$('#form_upgrade_to').prop('hidden', true);

$('input[name="chk_upgrade_renewal"]').click(function(){

  $('#upgrade_to').val("");

  if ($('#renewal_pick').prop('checked') == true) {

    $('#client_application').val(2);

    $('#form_upgrade').prop('hidden', true);

    switch ($('#package_availed').val()) {

      case "SILVER LITE (3Y)":
  
        $('#amount_to_pay').val(parseFloat(75000).toFixed(2));

        $('#years_of_term').val("3Y");
        
        break;
  
      case "SILVER LITE (5Y)":
  
        $('#amount_to_pay').val(parseFloat(100000).toFixed(2));

        $('#years_of_term').val("5Y");
        
        break;
  
      case "SILVER PRO (3Y)":
  
        $('#amount_to_pay').val(parseFloat(80000).toFixed(2));

        $('#years_of_term').val("3Y");
        
        break;
  
      case "SILVER PRO (5Y)":
  
        $('#amount_to_pay').val(parseFloat(150000).toFixed(2));

        $('#years_of_term').val("5Y");
        
        break;
    
      default:
  
        break;
  
    }

  } else if ($('#upgrade_pick').prop('checked') == true) {

    $('#amount_to_pay').val("");

    $('#client_application').val(3);

    $('#form_upgrade').prop('hidden', false);

  }

});

if ($('#package_availed').val() == "PREMIUM LITE (LT)" || $('#package_availed').val() == "PREMIUM PRO (LT)") {

  $('#renewable_package').prop('hidden', true);
  $('#upgradable_package').prop('hidden', false);
  
  $('#renewal_pick').prop('checked', false);
  $('#upgrade_pick').prop('checked', true);

  $('#form_upgrade').prop('hidden', false);

  $('#client_application').val(3);
  
} else {

  $('#renewable_package').prop('hidden', false);
  $('#upgradable_package').prop('hidden', false);

  $('#upgrade_pick').prop('checked', false);
  $('#renewal_pick').prop('checked', true);
  $('#form_upgrade').prop('hidden', true);
  $('#client_application').val(2);
  
  switch ($('#package_availed').val()) {

    case "SILVER LITE (3Y)":

      $('#amount_to_pay').val(parseFloat(75000).toFixed(2));
      
      break;

    case "SILVER LITE (5Y)":

      $('#amount_to_pay').val(parseFloat(100000).toFixed(2));
      
      break;

    case "SILVER PRO (3Y)":

      $('#amount_to_pay').val(parseFloat(80000).toFixed(2));
      
      break;

    case "SILVER PRO (5Y)":

      $('#amount_to_pay').val(parseFloat(150000).toFixed(2));
      
      break;
  
    default:

      break;

  }

}