<?php

$dates = \Reyhane\helper::get_next_90_days();

$times = ["08:00","10:00","12:00","14:00","16:00","18:00","20:00","22:00"];

$holidays = \Reyhane\HolidaysPostType::get_all_holidays_dates();

$first = true;

?>

<section id="calendar" style="display:none">

    <div class="section-top-bar">

        <h2 class="reyhane-appointment-section-title">

            تاریخ نوبت انتخاب کنید

        </h2>

        <div class="reyhane-appointment-arrow-container">

            <div class="reyhane-appointment-arrow previous-arrow">

                <?php \Reyhane\helper::print_svg(\Reyhane\config::$imgPath . "/svg/appointment-arrow-prev.svg"); ?>

            </div>

            <div class="reyhane-appointment-arrow next-arrow">

                <?php \Reyhane\helper::print_svg(\Reyhane\config::$imgPath . "/svg/appointment-arrow-next.svg"); ?>

            </div>

        </div>

    </div>

    <div class="section-content">

        <div class="reyhane-appointment-dates-container">

            <?php foreach ($dates as $date) {

                $timestamp = $date['timestamp'];

                $jdate = \Morilog\Jalali\Jalalian::forge($timestamp);

                $date_object = new DateTime("@$timestamp");

                if(
                        $jdate->getDayOfWeek() % 2 !== 0  ||
                        $jdate->getDayOfWeek() > 4 ||
                        in_array( $date_object->format('Y-m-d') , $holidays )
                ){

                    continue;

                }

                $extra_class = $first ? ' active ' : '';

                $first = false;

                ?>

                <div class="reyhane-date-item <?php echo $extra_class ?>" data-date="<?php echo $date['formatted_date']; ?>">

                    <span class="reyhane-appointment-date-day-of-week reyhane-date-item-text"><?php echo $jdate->format('l') ?></span>

                    <span class="reyhane-appointment-date-day-of-month reyhane-date-item-text"><?php echo \Reyhane\helper::englishToPersianNumber( $jdate->format('d') ); ?></span>

                    <span class="reyhane-appointment-date-month reyhane-date-item-text"><?php echo $jdate->format('F') ?></span>

                </div>

            <?php } ?>

        </div>


        <div class="reyhane-appointment-times-container">

            <?php foreach ($times as $time) { ?>

                <div class="reyhane-appointment-time-item" data-time="<?php echo $time; ?>">

                    <?php echo \Reyhane\helper::englishToPersianNumber($time) ?>

                </div>

            <?php } ?>

        </div>

        <button class="reyhane-submit-calendar-button">

            <span class="reyhane-submit-calendar-button-title">
                ادامه
            </span>

            <span class="reyhane-submit-calendar-button-icon">

                <?php \Reyhane\helper::print_svg(\Reyhane\config::$imgPath . "/svg/select-service-arrow.svg");  ?>

            </span>

        </button>

    </div>

</section>