<div class="reyhane-appointment-form-top-bar">

    <div class="reyhane-appointment-top-bar-item <?php echo !$args['payment'] ? 'active-step' : '' ?>">

        <div class="reyhane-appointment-top-bar-item-icon" data-id="service">

            <?php \Reyhane\helper::print_svg(\Reyhane\config::$imgPath . "/svg/appointment-step-services.svg"); ?>

        </div>

        <p class="reyhane-appointment-top-bar-item-label">خدمات</p>

    </div>

    <div class="reyhane-appointment-top-bar-separator">

        <?php \Reyhane\helper::print_svg(\Reyhane\config::$imgPath . "/svg/appointment-steps-separator.svg"); ?>

    </div>

    <div class="reyhane-appointment-top-bar-item" data-id="calendar">

        <div class="reyhane-appointment-top-bar-item-icon">

            <?php \Reyhane\helper::print_svg(\Reyhane\config::$imgPath . "/svg/appointment-step-calendar.svg"); ?>

        </div>

        <p class="reyhane-appointment-top-bar-item-label">تاریخ و ساعت</p>

    </div>

    <div class="reyhane-appointment-top-bar-separator">

        <?php \Reyhane\helper::print_svg(\Reyhane\config::$imgPath . "/svg/appointment-steps-separator.svg"); ?>

    </div>

    <div class="reyhane-appointment-top-bar-item <?php echo $args['payment'] ? 'active-step' : '' ?>" data-id="payment">

        <div class="reyhane-appointment-top-bar-item-icon">

            <?php \Reyhane\helper::print_svg(\Reyhane\config::$imgPath . "/svg/appointment-step-payment.svg"); ?>

        </div>

        <p class="reyhane-appointment-top-bar-item-label">پرداخت</p>

    </div>

    <div class="reyhane-appointment-top-bar-separator">

        <?php \Reyhane\helper::print_svg(\Reyhane\config::$imgPath . "/svg/appointment-steps-separator.svg"); ?>

    </div>

    <div class="reyhane-appointment-top-bar-item" data-id="finish">

        <div class="reyhane-appointment-top-bar-item-icon">

            <?php \Reyhane\helper::print_svg(\Reyhane\config::$imgPath . "/svg/appointment-step-finish.svg"); ?>

        </div>

        <p class="reyhane-appointment-top-bar-item-label">ثبت نوبت</p>

    </div>

</div>