<?php

namespace Reyhane;

use Melipayamak\MelipayamakApi;


class MeliPaymakHelper
{


    private $api;

    private $phone_number;

    private $groupID = '850325';

    public function __construct(){

        $username = ThemeSettings::get_theme_setting('meli_payamak_username');

        $password = ThemeSettings::get_theme_setting('meli_payamak_password');

        $this->phone_number = ThemeSettings::get_theme_setting('meli_payamak_phone_number');

        if ( empty($username) || empty($password) ) {

            echo 'Required username and password missing';

            return false;

        }


        if( empty( $this->phone_number ) ){

            echo 'Required phone number missing';

            return false;

        }



        try{

            $this->api = new MelipayamakApi($username,$password);

        }catch(\Exception $e){

            echo $e->getMessage();

        }

    }





    public function send_confirm_code($phone_number , $code){

        if ( empty($phone_number) || empty($code) ) {

            return false;

        }

        $client = $this->api->sms();

        return $client->sendByBaseNumber($code,$phone_number,'626146');

    }



    public function add_contact($phone_number){

        if(empty($phone_number)){

            return false;

        }

        $client = $this->api->contacts();

        if ( $client->checkMobileExist($phone_number) === '0' ){

            $add_contact_request =  $client->addContact2(
                $this->groupID,
                '',
                '',
                '',
                '',
                $phone_number
            );

            if ( $add_contact_request === '1' ){

                return ['success' => true,'message' => 'Contact added successfully','data'=>''];

            } else {

                return ['success' => false,'message' => 'There was an error adding contact','data'=>''];

            }

        }  else {

            return ['success' => false,'message' => 'contact already exists','data'=>''];

        }

    }




    public function send_appointment_taken_sms_to_customer($phone_number,$appointment_date){

        if ( empty($phone_number) || empty($appointment_date) ) {

            return false;

        }

        $client = $this->api->sms();

        $appointment_date_shamsi = helper::convert_date_to_shamsi($appointment_date);

        return $client->sendByBaseNumber($appointment_date_shamsi,$phone_number,'626739');

    }




    public function send_appointment_confirmed_sms_to_customer($phone_number,$appointment_date){

        if ( empty($phone_number) || empty($appointment_date) ) {

            return false;

        }

        $client = $this->api->sms();

        $appointment_date_shamsi = helper::convert_date_to_shamsi($appointment_date);

        return $client->sendByBaseNumber($appointment_date_shamsi,$phone_number,'631467');

    }





    public function send_appointment_rejected_sms_to_customer($phone_number,$appointment_date){

        if ( empty($phone_number) || empty($appointment_date) ) {

            return false;

        }

        $client = $this->api->sms();

        $appointment_date_shamsi = helper::convert_date_to_shamsi($appointment_date);

        return $client->sendByBaseNumber($appointment_date_shamsi,$phone_number,'631574');

    }


}