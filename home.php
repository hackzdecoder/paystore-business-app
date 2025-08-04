<?php

class HomeRedirect {

    public function home_redirect(){

        $link = 3;

        switch ($link) {

            case 1:
                
                $link = "https://paystorecenter.com";

                break;

            case 2:
                
                $link = "https://paystorecenter.com/paystore-staging";

                break;

            case 3:
                
                $link = "../paystore-staging";

                break;
            
            default:

                return false;
                    
                break;

        }

        echo $link;

    }

}

$redirect = new HomeRedirect();

?>