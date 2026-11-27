<?php
	include('assets/php/sql_conn.php');	
	
	if(isset($_GET["p"])){
		$p = $_GET["p"];
	}else{
		$p = '';
	}
	
	if(isset($_GET["gr"])){
		$gr = $_GET["gr"];
	}else{
		$gr = '';
	}

	
 
	if(isset($_GET["log"]) && $_GET["log"] == "out"){
		session_destroy();
		header("location:?p=signin");
	}

	switch($p){
		case 'signin':
        $title = "Signin";
		
		if(isset($_SESSION["user_id"]) && $_SESSION["user_id"] != ''){
			header("location:?p=dashboard");
		}else{ 
			include('signin/signin.php');
		}
		break;


		case 'signup':
        $title = "Signup";
		include('signup/signup.php');
		break;
		
		case 'dashboard':
		$title = "Dashboard";
		include('dashboard/dashboard.php');		
		break;

		//SETUP
		
		case 'branches':
			$title = "Branches";
			include('branches/branches.php');		
		break;
		
		case 'maid_request':
			$title = "Maid Request";
			include('setup/maid_request/maid_request.php');		
		break;
		
		case 'services':
			$title = "Services";
			include('setup/services/services.php');		
		break;
		
		case 'users':
			$title = "Users";
			include('users/users.php');		
		break;
		
		case 'attendance':
			$title = "Attendance";
			include('attendance/attendance.php');		
		break;
		
		case 'leave':
			$title = "Leave Request";
			include('leave/leave.php');		
		break;
		
		case 'assign-maid':
			$title = "Assign Maid";
			include('assign_maid/assign_maid.php');		
		break;
		
		case 'quick-services':
			$title = "Quick Services";
			include('quick_services/quick_services.php');		
		break;
		
		case 'service-area':
			$title = "Service Area";
			include('service_area/service_area.php');		
		break;
		
		case 'service-rate-chart':
			$title = "Service Rate Chart";
			include('service_rate_chart/service_rate_chart.php');		
		break;
		
		case 'schedule-log':
			$title = "Schedule Log";
			include('schedule_log/schedule_log.php');		
		break;
		
		case 'customer-support':
			$title = "Customer Support";
			include('customer_support/customer_support.php');		
		break;
		
		case 'chat':
			$title = "Chat";
			include('chat/chat.php');		
		break;
						
		default:
		if(isset($_SESSION["user_id"]) && $_SESSION["user_id"] != ''){
			header("location:?p=dashboard");
		}else{ 
			include('signin/signin.php');
		} 
	}
    

?>
