jQuery(document).ready(function ($) {


  /* update option meta */
  $('#AACB_accountForm').on('submit', function() {

    var accountID = $( "#aacb_accountID" ).val();

    $.ajax({
      url      : ajaxurl,
      type     : 'POST',
      dataType : 'json',
      data : {
        action:'AllAccessible_save_settings',
        opt_name: 'aacb_accountID',
        opt_value: accountID
      },
      beforeSend: function (xhr) {

      },
      success: function (data, textStatus, jqXHR) {

        location.reload();

        if (data.status === 'OK') {
          $('.error').html(data.message);

        } else if (data.status === 'KO') {
          $('.error').html(data.v_error);
        }
      },
      error: function (jqXHR, textStatus, errorThrown) {
        console.log('Something went wrong!');
      }
    });
  });

  // process the form
  $('#AACB_trialForm').on('submit', function(event) {
    alert('submitted');

    $('#aacb-trial-btn').prop('disabled', true);

    // process the form
    $.ajax({
      type        : 'POST', // define the type of HTTP verb we want to use (POST for our form)
      url         : 'https://app.allaccessible.org/api/add-site', // the url where we want to POST
      data : JSON.stringify({
        email: $( "#aacb_email" ).val(),
        url: $( "#aacb_url" ).val(),
        source: 'wordpress'
      }),
      dataType    : 'text',
      encode          : true,
      contentType: 'application/json; charset=utf-8',
      success: function(data){
        if(data.error){
          //show error message here
          data.errors
          $('#aacb-trial-btn').prop('disabled', false);
        }else{
          //handle success part
          data.message

          $.ajax({
            url: ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
              action: 'AllAccessible_save_settings',
              opt_name: 'aacb_accountID',
              opt_value: data
            },
            success: function (data, textStatus, jqXHR) {

              location.reload();

            }
          });

        }
      },
      error: function(jqXHR, textStatus, errorThrown){
        //request error
        $('#aacb-trial-btn').prop('disabled', false);
        console.log('jqXHR:');
        console.log(jqXHR);
        console.log('textStatus:');
        console.log(textStatus);
        console.log('errorThrown:');
        console.log(errorThrown);
      }
    });

    // stop the form from submitting the normal way and refreshing the page
    event.preventDefault();
  });

});