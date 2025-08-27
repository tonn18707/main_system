

<?php


    date_default_timezone_set("Asia/Bangkok");
    
    //$FingerId     = $_POST['fingerid'];
    $FingerId     = "2";


    $serverName   = "192.168.2.55"; 
    $uid          = "sa";   
    $pwd          = "IT@2015+";  
    $databaseName = "vru_payroll_day"; 
 

    $result = array(); 
    $result = "";


    $connectionInfo = array( "UID"=>$uid,                            
                             "PWD"=>$pwd,                            
                             "Database"=>$databaseName,"MultipleActiveResultSets"=>true,"CharacterSet"  => 'UTF-8'); 

    $conn = sqlsrv_connect( $serverName, $connectionInfo);  

    $tsql = "SELECT finger_id,emp_code,emp_name,locker_no FROM test_finger_emp WHERE finger_id = '$FingerId' ";  
    $stmt = sqlsrv_query( $conn, $tsql);  

    while( $row = sqlsrv_fetch_array( $stmt, SQLSRV_FETCH_NUMERIC))  
    {  
       $finger_id  = $row[0];       
       $emp_code   = $row[1];                  
       $emp_name   = $row[2];                  
       $locker_no  = $row[3];       

    }


    $myObj = new \stdClass();        
    $myObj->finger_id    = $finger_id;
    $myObj->emp_code     = $emp_code;
    $myObj->emp_name     = $emp_name;
    $myObj->locker_no    = $locker_no;

    
    $result[] = $myObj;

    echo json_encode($result);


    sqlsrv_free_stmt( $stmt);  
    sqlsrv_close( $conn);

?>
                


