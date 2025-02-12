<?php
    class ContentType{
        

        // Belong to object
        // private $about_us = 1;
        // private $contact_us = 2;
        // private $faq = 3;

        // public function getAboutUs(){
        //     return $this->about_us;
        // }

        // public function getContactUs(){
        //     return $this->contact_us;
        // }

        // public function getFaq(){
        //     return $this->faq;
        // }
        
        //belong to class
        private static $about_us = 1;
        private static $contact_us = 2;
        private static $faq = 3;
        public static function getAboutUs(){
            return self::$about_us;
        }

        public static function getContactUs(){
            return self::$contact_us;
        }

        public static function getFaq(){
            return self::$faq;
        }
    }