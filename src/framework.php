<?php

Reyhane\config::init();


add_action( 'after_setup_theme', function () {

    \Reyhane\scripts::define_hooks();

});


\Reyhane\ThemeSettings::init();

\Reyhane\supports::define_hooks();

\Reyhane\widgets::define_hooks();

\Reyhane\ServicesPostType::define_hooks();

\Reyhane\TestimonialPostType::define_hooks();

\Reyhane\AppointmentPostType::define_hooks();

\Reyhane\HolidaysPostType::define_hooks();

\Reyhane\ElementorWidgets::define_hooks();

\Reyhane\ThemeSettings::define_hooks();

\Reyhane\helper::define_hooks();

\Reyhane\Authentication::define_hooks();

\Reyhane\Appointments::define_hooks();