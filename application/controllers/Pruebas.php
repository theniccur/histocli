<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Pruebas extends CI_Controller {
    
    function __construct() 
    {
		parent::__construct();		
		$this->load->library('session');				
		$this->load->helper('url');
        $this->google_client = new Google_Client();
    
        $user_logged = $this->session->userdata("usuario");
		if (isset($user_logged) and $user_logged!='') {							
		} else {
			redirect("login");
		}
        require_once BASEPATH.'../vendor/autoload.php';

    }
 

    /*-------------------------------------------------------------------*/

    function login()
    {
   
     $google_client = new Google_Client();
   
     $google_client->setClientId(''); //Define your ClientID
   
     $google_client->setClientSecret(''); //Define your Client Secret Key
   
     $google_client->setRedirectUri(''); //Define your Redirect Uri
   
     $google_client->addScope('email');
   
     $google_client->addScope('profile');
   
     if(isset($_GET["code"]))
     {
      $token = $google_client->fetchAccessTokenWithAuthCode($_GET["code"]);
   
      if(!isset($token["error"]))
      {
       $google_client->setAccessToken($token['access_token']);
   
       $this->session->set_userdata('access_token', $token['access_token']);
   
       $google_service = new Google_Service_Oauth2($google_client);
   
       $data = $google_service->userinfo->get();
   
       $current_datetime = date('Y-m-d H:i:s');
   
               //insert data
        $user_data = array(
         'login_oauth_uid' => $data['id'],
         'first_name'  => $data['given_name'],
         'last_name'   => $data['family_name'],
         'email_address'  => $data['email'],
         'profile_picture' => $data['picture'],
         'created_at'  => $current_datetime
        );
   
       $this->session->set_userdata('user_data', $user_data);
      }
     }
     $login_button = '';
     if(!$this->session->userdata('access_token'))
     {
      $login_button = '<a href="'.$google_client->createAuthUrl().'"><img src="'.base_url().'asset/sign-in-with-google.png" /></a>';
      $data['login_button'] = $login_button;
      $this->load->view('google_login', $data);
     }
     else
     {
      $this->load->view('google_login', $data);
     }
    }
   
    function logout()
    {
     $this->session->unset_userdata('access_token');
   
     $this->session->unset_userdata('user_data');
   
     redirect('google_login/login');
    }
 

    /***----------------------------------------------------------------- */

   function crear(){
    
        $event = new Google_Service_Calendar_Event(array(
            'summary' => 'Google I/O 2015',
            'location' => '800 Howard St., San Francisco, CA 94103',
            'description' => 'A chance to hear more about Google\'s developer products.',
            'start' => array(
            'dateTime' => '2022-09-28T09:00:00-07:00',
            'timeZone' => 'America/Los_Angeles',
            ),
            'end' => array(
            'dateTime' => '2022-09-28T17:00:00-07:00',
            'timeZone' => 'America/Los_Angeles',
            ),
            'recurrence' => array(
            'RRULE:FREQ=DAILY;COUNT=2'
            ),
            'attendees' => array(
            array('email' => 'lpage@example.com'),
            array('email' => 'sbrin@example.com'),
            ),
            'reminders' => array(
            'useDefault' => FALSE,
            'overrides' => array(
                array('method' => 'email', 'minutes' => 24 * 60),
                array('method' => 'popup', 'minutes' => 10),
            ),
            ),
        ));
        
        $calendarId = 'primary';

        $timeMin = date("c", strtotime(date('Y-m-d ').' 00:00:00'));
        $timeMax = date("c", strtotime(date('Y-m-d ').' 23:59:59'));
        $optParams = array(
            'maxResults'   => 10,
            'orderBy'      => 'startTime',
            'singleEvents' => true,
            'timeMin'      => $timeMin,
            'timeMax'      => $timeMax,
            'timeZone'     => 'Asia/Kolkata',
        );


        $google_client = new Google_Client();
        $token =  $this->session->userdata('access_token');
 echo '<pre>';
//         //print_r($token);        
        var_dump($this->session->userdata('access_token'));
       exit;	 


        $google_client->setAccessToken($token);
        $google_service = new Google_Service_Oauth2($google_client);

        $results = $google_service->events->listEvents($calendarId, $optParams);

        //$event = $google_service->events->insert($calendarId, $event);
       // printf('Event created: %s\n', $event->htmlLink);
  
   }

    
}
?>
