jQuery(document).ready(function(){

    initDatesSlider();

    handleSelectDateEvent();

    handleSelectServiceEvent();

    handleSubmitSelectServiceButtonEvent();

    handleSelectTimeItemEvent();

    handleSubmitDateAndTimeButtonClick();

    handleCancelAppointmentButtonClick();

    checkForAppointmentExpirationTimer();

    handleAppointmentPayButtonClickEvent();

    handleAppointmentConfirmCodeSubmitButtonClickEvent();

    handleCloseAppointmentConfirmCodePopupClickButton();

});




function handleSubmitSelectServiceButtonEvent(){

    if ( $(".reyhane-submit-service-button").length < 0){

        return false;

    }

    $(".reyhane-submit-service-button").on("click", function(){

        if( $(".reyhane-service.selected").length < 1){

            $.toast({
                heading: 'پیام سیستم',
                text: '<p>لطفا سرویس مورد نظر خود را انتخاب کنید</p>',
                showHideTransition: 'fade',
                icon: 'error',
                hideAfter: 3000,
                position : 'bottom-right',
                loaderBg: '#5CC3E5'
            })

        } else {

            localStorage.setItem('selectedServiceID' , $(".reyhane-service.selected").attr('data-service-id') );

            $(".reyhane-appointment-top-bar-item.active-step").removeClass("active-step");

            $(".reyhane-appointment-top-bar-item[data-id='calendar']").addClass("active-step");

            $("#services").fadeOut(function(){

                window.dispatchEvent(new Event('resize'));

                $("#calendar").fadeIn();

            })

        }

    });


}

function handleSelectServiceEvent(){

    if ( $(".reyhane-service").length < 0){

        return false;

    }


    $(".reyhane-service:not(.selected)").on("click", function(){

        $(".reyhane-service.selected").removeClass("selected");

        $(this).addClass("selected");

    })



}

function handleSelectDateEvent(){

    if ( $(".reyhane-date-item").length < 0){

        return false;

    }


    $(".reyhane-date-item:not(.active)").on("click", function(){

        // First we get the selected date value

        let selectedDate = $(this).attr('data-date');

        $(".reyhane-date-item.active").removeClass("active");

        $(this).addClass("active");

        if ( typeof(localizedData.appointments) == "undefined" ){

            return false;

        }

        // Now we check if appointments object ( contains already taken appointments ) have
        // key with that selected value ( it means some appointments already taken in that date )

        if ( Object.hasOwn(localizedData.appointments, selectedDate ) ) {

            // Now that we know there is a taken appointment in that selected date we need to
            // check times of that appointment to disable that time for current user

            $(".reyhane-appointment-time-item").each(function(){

                const time = $(this).attr('data-time');

                if ( localizedData.appointments[selectedDate].includes(time) ) {

                    $(this).addClass('disabled')

                } else {

                    $(this).removeClass('disabled')

                }

            });

        } else {

            // Reset times for that selected date as there is no taken appointment for it

            $(".reyhane-appointment-time-item").each(function(){

                $(this).removeClass('disabled')

            });

        }

    })

}





function initDatesSlider(){

    if($(".reyhane-appointment-dates-container").length < 0){

        return false;

    }

    let $dateSlider = $(".reyhane-appointment-dates-container").flickity({
        pageDots: false,
        cellAlign: 'right',
        rightToLeft: true,
        groupCells: 3

    });

    $(".reyhane-appointment-arrow.next-arrow").on("click", function(){

        $dateSlider.flickity( 'next', false );

    })


    $(".reyhane-appointment-arrow.previous-arrow").on("click", function(){

        $dateSlider.flickity( 'previous', false );

    })

}





function handleSelectTimeItemEvent(){

    if($(".reyhane-appointment-time-item").length < 0){

        return false;

    }

    $(".reyhane-appointment-time-item:not(.selected)").on("click", function(){

        $(".reyhane-appointment-time-item.selected").removeClass('selected');

        $(this).addClass("selected");

    })

}





function handleSubmitDateAndTimeButtonClick(){

    if ( $(".reyhane-submit-calendar-button").length < 0){


        return false;

    }

    let dateValue = '';

    let timeValue = '';

    $(".reyhane-submit-calendar-button").on("click", function(){

        if ( $(".reyhane-date-item.active").length < 1){

            $.toast({
                heading: 'پیام سیستم',
                text: '<p>لطفا تاریخ مورد نظر خود را انتخاب کنید</p>',
                showHideTransition: 'fade',
                icon: 'error',
                hideAfter: 3000,
                position : 'bottom-right',
                loaderBg: '#5CC3E5'
            })

            return false;

        } else {

            dateValue = $(".reyhane-date-item.active").attr('data-date');

        }


        if ( $(".reyhane-appointment-time-item.selected").length < 1){

            $.toast({
                heading: 'پیام سیستم',
                text: '<p>لطفا ساعت مد نظر خود را انتخاب کنید</p>',
                showHideTransition: 'fade',
                icon: 'error',
                hideAfter: 3000,
                position : 'bottom-right',
                loaderBg: '#5CC3E5'
            })

            return false;


        } else {

            timeValue =  $(".reyhane-appointment-time-item.selected").attr('data-time');

        }




        if ( dateValue == '' || timeValue == '' ){

            $.toast({
                heading: 'پیام سیستم',
                text: '<p>لطفا تاریخ و ساعت را به درستی انتخاب کنید</p>',
                showHideTransition: 'fade',
                icon: 'error',
                hideAfter: 3000,
                position : 'bottom-right',
                loaderBg: '#5CC3E5'
            })

            return false;

        }


        const selectedDateAndTime = dateValue + " " + timeValue + ":00";

        const selectedServiceID = localStorage.getItem("selectedServiceID");

        localStorage.setItem('selectedDateAndTime', selectedDateAndTime);

        addAppointmentItemToCart( selectedServiceID, {'starting_date' : selectedDateAndTime});

    })




    function addAppointmentItemToCart(productId,  orderMeta = {}){

        return jQuery.ajax({
            type: 'POST',
            url: localizedData.ajaxUrl,
            data: {
                action      : 'add_appointment_to_cart',
                product_id  : productId,
                quantity    : 1,
                order_meta  : orderMeta,
                user_id     : localizedData.userID,
            },
            success: function (response) {

                if (response.success) {

                    jQuery.each(response.fragments, function (key, value) {

                        jQuery(key).replaceWith(value);

                    });

                    jQuery(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash]);

                    $(document.body).trigger('update_checkout');

                    localStorage.setItem('appointment_id', response.appointment_id);

                    localStorage.setItem('order_id', response.order_id);

                    window.location.reload();

                } else if (response.message) {

                    $.toast({
                        heading: 'پیام سیستم',
                        text: '<p>مشکلی پیش آمده لطفا دوباره تلاش نمایید</p>',
                        showHideTransition: 'fade',
                        icon: 'error',
                        hideAfter: 3000,
                        position : 'bottom-right',
                        loaderBg: '#5CC3E5'
                    })

                }

            }

        });

    };

}



function handleCancelAppointmentButtonClick(){

    if ( $(".appointment-payment-cancel-button").length < 0){

        return false;

    }

    $(".appointment-payment-cancel-button").on("click", function(){

        jQuery.ajax({
            type: 'POST',
            url: localizedData.ajaxUrl,
            data: {
                action          :   'cancel_appointment',
                orderID        :    localStorage.getItem('order_id'),
                appointmentID  :    localStorage.getItem('appointment_id'),
            },
            success: function (response) {

                jQuery(document.body).trigger('wc_fragment_refresh');

                window.location.reload();

            }

        });


    });


}




function checkForAppointmentExpirationTimer(){

    if($(".appointment-expiration-timer").length < 1){

        return false;

    }

    if( typeof( $(".appointment-expiration-timer").attr('data-expiration') ) == 'undefined' ){

        return false;

    }

    const expirationTimer = parseInt( $(".appointment-expiration-timer").attr('data-expiration') );

    const timer = startTimer('.appointment-expiration-timer', expirationTimer , function() {

        window.location.reload();

    });

}




function startTimer(target, duration, callback) {
    const element = typeof target === 'string'
        ? document.querySelector(target)
        : target;

    if (!element) return;

    let remaining = duration;

    function updateTimer() {
        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;

        element.textContent =
            `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;

        if (remaining <= 0) {
            clearInterval(timer);
            if (typeof callback === 'function') {
                callback();
            }
            return;
        }

        remaining--;
    }

    updateTimer();

    const timer = setInterval(updateTimer, 1000);

    return {
        stop: () => clearInterval(timer)
    };

}






function handleAppointmentPayButtonClickEvent(){

    if($(".appointment-payment-pay-button").length < 1){

        return false;

    }


    $(".appointment-payment-pay-button").on("click", function(){

        const phoneNumber = localStorage.getItem('phoneNumber');

        $(this).addClass('doing-ajax');

        sendGenerateAppointmentConfirmCodeRequest(phoneNumber).then(function(response) {

            $(".appointment-payment-pay-button").removeClass('doing-ajax');

            if ( !response.success ){

                $.toast({
                    heading: 'پیام سیستم',
                    text: '<p>' + response.message  +'</p>',
                    showHideTransition: 'fade',
                    icon: 'error',
                    hideAfter: 3000,
                    position : 'bottom-right',
                    loaderBg: '#5CC3E5'
                })

                return false;

            } else {


                $(".user-phone-number").html(phoneNumber);

                show_confirm_appointment_popup();




            }

        });


    });


}





function show_confirm_appointment_popup(){

    $("#reyhane-confirm-appointment-popup").removeClass("hidden");


}



function hide_confirm_appointment_popup(){

    $("#reyhane-confirm-appointment-popup").addClass("hidden");


}


function show_successful_appointment_section(){

    $("#payment").fadeOut(function(){

        $("#finish").fadeIn();

        $(".reyhane-appointment-top-bar-item.active-step").removeClass("active-step");

        $(".reyhane-appointment-top-bar-item[data-id='finish']").addClass("active-step");

    });


}






function sendGenerateAppointmentConfirmCodeRequest(phoneNumber) {

    return jQuery.ajax({
        type: 'POST',
        url: localizedData.ajaxUrl,
        data: {
            action: 'generate_confirm_appointment_code',
            phoneNumber: phoneNumber,
        }
    });

}






function sendValidateConfirmAppointmentCode(code,phoneNumber) {

    return jQuery.ajax({
        type: 'POST',
        url: localizedData.ajaxUrl,
        data: {
            action: 'check_appointment_confirm_code',
            code: code,
            phoneNumber: phoneNumber,
        },
        beforeSend: function() {

            $(".confirm-appointment-popup-submit-code").addClass('doing-ajax');

        }
    });

}





function handleAppointmentConfirmCodeSubmitButtonClickEvent(){

    if ( $(".confirm-appointment-popup-submit-code").length < 1 ){

        return false;

    }


    $(".confirm-appointment-popup-submit-code").on("click", function(){

        const confirmCodeValue = $(".confirm-appointment-code-input").val();

        if ( !confirmCodeValue ){

            $.toast({
                heading: 'پیام سیستم',
                text: '<p>لطفا کد ارسال شده را وارد نمایید</p>',
                showHideTransition: 'fade',
                icon: 'error',
                hideAfter: 3000,
                position : 'bottom-right',
                loaderBg: '#5CC3E5'
            })

            return false;

        }


        const phoneNumber = localStorage.getItem('phoneNumber');

        sendValidateConfirmAppointmentCode(confirmCodeValue,phoneNumber).then(function(response) {

            $(".confirm-appointment-popup-submit-code").removeClass('doing-ajax');

            if ( !response.success ){

                $.toast({
                    heading: 'پیام سیستم',
                    text: '<p>' + response.message  +'</p>',
                    showHideTransition: 'fade',
                    icon: 'error',
                    hideAfter: 3000,
                    position : 'bottom-right',
                    loaderBg: '#5CC3E5'
                })

                return false;

            } else {

                $.toast({
                    heading: 'پیام سیستم',
                    text: '<p>' + response.message  +'</p>',
                    showHideTransition: 'fade',
                    icon: 'success',
                    hideAfter: 3000,
                    position : 'bottom-right',
                    loaderBg: '#5CC3E5'
                })

                hide_confirm_appointment_popup();

                show_successful_appointment_section();

                sendUpdateAppointmentStatusToDraftRequest();

                sendAppointmentTakenSmsToCustomerRequest();

            }

        });


    })



}



function handleCloseAppointmentConfirmCodePopupClickButton(){

    if ( $(".confirm-appointment-popup-close-button").length < 1 ){

        return false;

    }


    $(".confirm-appointment-popup-close-button").on("click", function(){

        hide_confirm_appointment_popup();


    })


}



function sendUpdateAppointmentStatusToDraftRequest(){

    return jQuery.ajax({
        type: 'POST',
        url: localizedData.ajaxUrl,
        data: {
            action          : 'change_appointment_status_to_draft',
            appointmentID   : localStorage.getItem('appointment_id'),
            orderID         : localStorage.getItem('order_id'),
        }
    });

}


function sendAppointmentTakenSmsToCustomerRequest(){

    return jQuery.ajax({
        type: 'POST',
        url: localizedData.ajaxUrl,
        data: {
            action          : 'send_appointment_taken_sms',
            phoneNumber     : localStorage.getItem('phoneNumber'),
            startingDate    : localStorage.getItem('selectedDateAndTime'),
        }
    });


}