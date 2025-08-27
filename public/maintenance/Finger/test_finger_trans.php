

<?php


    date_default_timezone_set("Asia/Bangkok");

    /*
    $finger_id = $_POST['fingerid'];
    $locker_no = $_POST['locker_no'];
    $emp_code  = $_POST['emp_code'];
    $emp_name  = $_POST['emp_name'];
    */

    $finger_id = "1";
    $locker_no = 1;
    $emp_code  = "C003329";
    $emp_name  = "Wasan Jarujit";


    $ToDate    = date("Y-m-d");
    $TimeNow   = date("Y-m-d H:i");
    $TimeNow2  = date("H:i");
    $ToDate1   = date("d/m/Y");

        
    $serverName   = "192.168.2.55"; 
    $uid          = "sa";   
    $pwd          = "IT@2015+";  
    $databaseName = "vru_payroll_day"; 


    $connectionInfo = array( "UID"=>$uid,                            
                             "PWD"=>$pwd,                            
                             "Database"=>$databaseName,"MultipleActiveResultSets"=>true,"CharacterSet"  => 'UTF-8'); 

    
    $conn = sqlsrv_connect( $serverName, $connectionInfo);  


    $sql = "INSERT INTO test_finger_trans (finger_id,locker_no,emp_code,emp_name,trans_date) VALUES ('$finger_id','$locker_no','$emp_code','$emp_name','$TimeNow')";
    $params = array(1);

   

    
    $stmt = sqlsrv_query( $conn, $sql, $params);
    if( $stmt === false ) {
         die( print_r( sqlsrv_errors(), true));
    }
    
    sqlsrv_free_stmt( $stmt);  
    sqlsrv_close( $conn);

    



    //-------------- Line Notify ---------------------------------


    //$TokenId    = "WNCzmrY5FRCtz4ZYCWo59y0dx8MnJfWh0jenVbyiQBz"; //QC

    $TokenId  = "w132dGqUzYjqEmduEHTHyYlLn2vOH5PU4MJV03ikvNo"; //ManTest
    $mesg     = "เปิดตู้ Locker";

    
    $message = $mesg."\n".'พนักงาน : '.$emp_code."-".$emp_name."\n".'เปิดตู้หมายเลข: '.$locker_no."\n".'วันที่/เวลาเปิด: '.$TimeNow;


    //------------- ส่งเข้า Line Notify

    function send_line_notify($message, $token)
    {
      $ch = curl_init();
      curl_setopt( $ch, CURLOPT_URL, "https://notify-api.line.me/api/notify");
      curl_setopt( $ch, CURLOPT_SSL_VERIFYHOST, 0);
      curl_setopt( $ch, CURLOPT_SSL_VERIFYPEER, 0);
      curl_setopt( $ch, CURLOPT_POST, 1);
      curl_setopt( $ch, CURLOPT_POSTFIELDS, "message=$message");
      curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, 1);
      $headers = array( "Content-type: application/x-www-form-urlencoded", "Authorization: Bearer $token", );
      curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
      curl_setopt( $ch, CURLOPT_RETURNTRANSFER, 1);
      $result = curl_exec( $ch );
      curl_close( $ch );

      return $result;
    }


    send_line_notify($message, $TokenId);




?>



