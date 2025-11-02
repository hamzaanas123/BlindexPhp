<?php

namespace App\Controllers;
use CodeIgniter\Controller;

class LoginApi extends Controller
{
      public function __construct()
    {

        date_default_timezone_set('Asia/Dubai');
    }
    public function check()
    {
        $user = $this->request->getPost('username');
        $pass = $this->request->getPost('password');
        $token = $this->request->getHeaderLine('Access-Token');

        $apiUrl = 'https://staging.tradeblindsdirect.com/api/v1/check_login.php';

        $postData = [
            'username' => $user,
            'password' => $pass
        ];

        $headerData = [
            'Access-Token: ' . $token
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headerData);
        $result = curl_exec($ch);
        curl_close($ch);

        $db = \Config\Database::connect();
        $builder = $db->table('login_data_table');
        $builder->insert([
            'response' => $result,
            'api_date' => date('Y-m-d H:i:s')
        ]);

        return $this->response->setJSON(json_decode($result, true));
    }

}
