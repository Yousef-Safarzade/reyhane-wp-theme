<div id="reyhane-confirm-appointment-popup" class="hidden">

    <div class="confirm-appointment-popup-overlay"></div>

    <div class="confirm-appointment-popup-container">

        <span class="confirm-appointment-popup-close-button">

            <?php \Reyhane\helper::print_svg(\Reyhane\config::$imgPath . "/svg/close-responsive-menu.svg"); ?>

        </span>

        <p class="confirm-appointment-popup-message">

            لطفا کد ارسال شده برای شماره <span class="user-phone-number"></span>  را وارد نمایید

        </p>

        <input type="text" class="confirm-appointment-code-input">

        <p class="confirm-appointment-error-message hidden">

            لطفا کد را وارد نمایید

        </p>

        <button class="confirm-appointment-popup-submit-code">

            <span class="doing-ajax-animation">

                <?php \Reyhane\helper::print_svg(\Reyhane\config::$imgPath . "/svg/button-doing-ajax-animation.svg"); ?>

            </span>

            <p class="button-title">

                بررسی کد

            </p>

        </button>

    </div>

</div>
