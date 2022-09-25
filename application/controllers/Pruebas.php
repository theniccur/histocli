<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Pruebas extends CI_Controller {
    
    function __construct() 
    {
		parent::__construct();		
		$this->load->library('session');				
		$this->load->helper('url');
    
        $user_logged = $this->session->userdata("usuario");
		if (isset($user_logged) and $user_logged!='') {							
		} else {
			redirect("login");
		}
        require_once BASEPATH.'../vendor/autoload.php';
        $this->google_client = new Google\Client();

    }
 
    function getApiKey()
{
        $file = base_url(). '.apiKey';
   
        return file_get_contents($file);
            
    
}
    
    /*-------------------------------------------------------------------*/
    public function oauth() {
        $code = $this->input->get('code', true);

        $this->oauthLogin($code);
        redirect('http://localhost/histocli/main');
    }
    public function oauthLogin($code) {
        $login =$this->google_client->authenticate($code);

        if ($login) {
            $token =$this->google_client->getAccessToken();
            $this->session->set_userdata('google_calendar_access_token', $token);
            $this->session->set_userdata('is_authenticate_user', TRUE);

            return true;
        }
    }

    function login()
    {
   
     $this->google_client->setClientId('507452867839-kh32ok72c1d8gj249su9r7t5s1h5qpg5.apps.googleusercontent.com'); //Define your ClientID
   
     $this->google_client->setClientSecret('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'); //Define your Client Secret Key
   
     //$this->google_client->setRedirectUri('http://localhost/histocli/main'); //Define your Redirect Uri
     $this->google_client->setRedirectUri('http://localhost/histocli/pruebas/oauth'); //Define your Redirect Uri

     $this->google_client->addScope('email');
   
     $this->google_client->addScope('profile');
     
   
    //  if(isset($_GET["code"]))
    //  {
    //   $token = $this->google_client->fetchAccessTokenWithAuthCode($_GET["code"]);
   
    //   if(!isset($token["error"]))
    //   {
    //    $this->google_client->setAccessToken($token['access_token']);
   
    //    $this->session->set_userdata('access_token', $token['access_token']);
   
    //    $google_service = new Google\Service\Oauth2($this->google_client);
   
    //    $data = $google_service->userinfo->get();
   
    //    $current_datetime = date('Y-m-d H:i:s');
   
    //            //insert data
    //     $user_data = array(
    //      'login_oauth_uid' => $data['id'],
    //      'first_name'  => $data['given_name'],
    //      'last_name'   => $data['family_name'],
    //      'email_address'  => $data['email'],
    //      'profile_picture' => $data['picture'],
    //      'created_at'  => $current_datetime
    //     );
   
    //    $this->session->set_userdata('user_data', $user_data);
    //   }
    //  }
     $login_button = '';
     $data['login_button'] = $login_button;
     if(!$this->session->userdata('access_token'))
     {
      $login_button = '<a href="'.$this->google_client->createAuthUrl().'"><img src="'.base_url().'asset/sign-in-with-google.png" /></a>';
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
    function calendar(){
        $apiKey = $this->getApiKey();

        $this->google_client->setDeveloperKey($apiKey);        
        $google_service = new Google\Service\Calendar($this->google_client);
       
        $calendarId = '8apa2ir9806bl3bttn4cs3p33c@group.calendar.google.com';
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

        $events = $google_service->events->listEvents($calendarId, $optParams);


    }

    function books(){
        $apiKey = $this->getApiKey();

        $this->google_client->setDeveloperKey($apiKey);
        
        $service = new Google\Service\Books($this->google_client);
        $query = 'Henry David Thoreau';
        $optParams = [
            'filter' => 'free-ebooks',
        ];
        $results = $service->volumes->listVolumes($query, $optParams);
        $this->google_client->setDefer(true);
        $query = 'Henry David Thoreau';
        $optParams = [
            'filter' => 'free-ebooks',
        ];
        $request = $service->volumes->listVolumes($query, $optParams);
        $resultsDeferred = $this->google_client->execute($request);
          
        echo '<pre>';
// //         //print_r($token);        
        var_dump($results);
        exit;	
    }
   function crear(){
    
        $event = new Google\Service\Calendar\Event(array(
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


//  echo '<pre>';
// //         //print_r($token);        
//         var_dump($this->session->userdata('access_token'));
//        exit;	 
       
        $this->google_client->setApplicationName("Calendario_Histocli");
       // $token = $this->google_client->fetchAccessTokenWithAuthCode('507452867839-kh32ok72c1d8gj249su9r7t5s1h5qpg5.apps.googleusercontent.com');
       // $token = $this->google_client->getAccessToken();
	

        //$this->google_client->setAccessToken($token);
        //$google_service = new Google\Service\Oauth2($google_client);
        $google_service = new Google\Service\Calendar($this->google_client);

       // $results = $google_service->events->listEvents($calendarId, $optParams);


        $event = $google_service->events->insert($calendarId, $event);
       // printf('Event created: %s\n', $event->htmlLink);
  
   }

    
}
?>
