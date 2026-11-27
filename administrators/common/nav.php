<?php  
if (empty($_SESSION["user_type"])) {
	header("Location: ?p=signin");
	//exit;
}

$sess_user_type = $_SESSION["user_type"];
$chat_unread_count = 0;
if (in_array((string) $sess_user_type, array('1', '2', '3'), true)) {
	$chat_unread_result = $mysqli->query("SELECT COUNT(*) AS unread_count FROM whatsapp_context WHERE read_unread = '0'");
	if ($chat_unread_result) {
		$chat_unread_row = $chat_unread_result->fetch_assoc();
		$chat_unread_count = (int) $chat_unread_row['unread_count'];
	}
}

?>
<nav class="pcoded-navbar ">
		<div class="navbar-wrapper">
			<div class="navbar-content scroll-div" id="nav_bar">
				
				<!-- <div class="">
					<div class="main-menu-header">
						<img class="img-radius" src="assets/images/user/avatar-4.jpg" alt="User-Profile-Image">
						<div class="user-details">
							<span>Kundan Saha</span>
							<div id="more-details">CEO<i class="fa fa-chevron-down m-l-5"></i></div>
						</div>
					</div>
					<div class="collapse" id="nav-user-link">
						<ul class="list-unstyled">
							<li class="list-group-item"><a href="#!"><i class="feather icon-user m-r-5"></i>View Profile</a></li>
							<li class="list-group-item"><a href="#!"><i class="feather icon-settings m-r-5"></i>Settings</a></li>
							<li class="list-group-item"><a href="#!"><i class="feather icon-log-out m-r-5"></i>Logout</a></li>
						</ul>
					</div>
				</div> -->
				
				<ul class="nav pcoded-inner-navbar " >
					<li class="nav-item <?php if($p == 'dashboard'){ ?> active <?php } ?>">
					    <a href="?p=dashboard" class="nav-link "><span class="pcoded-micon"><i class="feather icon-home"></i></span><span class="pcoded-mtext">Dashboard</span></a>
					</li>

					<li class="nav-item pcoded-menu-caption" id="setup">
						<label>SETUP</label>
					</li>
					<!-- <li class="nav-item <?php if($p == 'branches'){ ?> active <?php } ?>">
					    <a href="?p=branches&gr=setup" class="nav-link "><span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Branches</span></a>
					</li> -->
					<li class="nav-item <?php if($p == 'maid_request'){ ?> active <?php } ?>">
					    <a href="?p=maid_request&gr=setup" class="nav-link "><span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Maid Request List</span></a>
					</li>
					<li class="nav-item <?php if($p == 'services'){ ?> active <?php } ?>">
					    <a href="?p=services&gr=setup" class="nav-link "><span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Services</span></a>
					</li>
					<?php if($sess_user_type == '1' || $sess_user_type == '2' || $sess_user_type == '3'){?>
					<li class="nav-item <?php if($p == 'users'){ ?> active <?php } ?>">
					    <a href="?p=users&gr=setup" class="nav-link "><span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Users</span></a>
					</li>
					<?php } ?>
					<?php if($sess_user_type == '1' || $sess_user_type == '2' || $sess_user_type == '3'){?>
					<li class="nav-item <?php if($p == 'attendance'){ ?> active <?php } ?>">
					    <a href="?p=attendance&gr=setup" class="nav-link "><span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Attendance</span></a>
					</li>
					<?php } ?>
					<li class="nav-item <?php if($p == 'leave'){ ?> active <?php } ?>">
					    <a href="?p=leave&gr=setup" class="nav-link "><span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Leave Request</span></a>
					</li>
					<li class="nav-item <?php if($p == 'assign-maid'){ ?> active <?php } ?>">
					    <a href="?p=assign-maid&gr=setup" class="nav-link "><span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Assign Maid</span></a>
					</li>
					<li class="nav-item pcoded-menu-caption" id="setup">
						<label>QUICK SERVICE</label>
					</li>

					<li class="nav-item pcoded-hasmenu <?php if($p == 'quick-services' || $p == 'service-area' || $p == 'service-rate-chart' || $p == 'schedule-log' || $p == 'customer-support'){ ?> active pcoded-trigger <?php } ?>">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-layout"></i></span><span class="pcoded-mtext">Quick Services</span></a>
						<ul class="pcoded-submenu">
							<li <?php if($p == 'quick-services'){ ?> class="active" <?php } ?>><a href="?p=quick-services&gr=setup">Quick services</a></li>
							<li <?php if($p == 'service-area'){ ?> class="active" <?php } ?>><a href="?p=service-area&gr=setup">Service Area</a></li>
							<li <?php if($p == 'service-rate-chart'){ ?> class="active" <?php } ?>><a href="?p=service-rate-chart&gr=setup">Service Rate Chart</a></li>
							<li <?php if($p == 'schedule-log'){ ?> class="active" <?php } ?>><a href="?p=schedule-log&gr=setup">Schedule Log</a></li>
							<li <?php if($p == 'customer-support'){ ?> class="active" <?php } ?>><a href="?p=customer-support&gr=setup">Customer Support</a></li>
						</li>						
						</ul>
					</li>

					<?php if($sess_user_type == '1' || $sess_user_type == '2' || $sess_user_type == '3'){?>
					<li class="nav-item <?php if($p == 'chat'){ ?> active <?php } ?>">
					    <a href="?p=chat&gr=setup" class="nav-link "><span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Chat</span><span id="chatUnreadBadge" role="status" aria-label="<?=$chat_unread_count?> unread chats" style="display:<?=$chat_unread_count > 0 ? 'inline-block' : 'none'?>; margin-left:8px; padding:2px 6px; border-radius:10px; background:#dc3545; color:#fff; font-size:11px; line-height:1.2;"><?=$chat_unread_count > 99 ? '99+' : $chat_unread_count?></span></a>
					</li>
					<?php } ?>

					<!-- <li class="nav-item pcoded-hasmenu <?php if($p == 'deposit' || $p == 'loan'){ ?> active pcoded-trigger <?php } ?>">
					    <a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-layout"></i></span><span class="pcoded-mtext">Product</span></a>
					    <ul class="pcoded-submenu">
					        <li <?php if($p == 'deposit'){ ?> class="active" <?php } ?> ><a href="?p=deposit&gr=setup">Deposit</a></li>
					        <li <?php if($p == 'loan'){ ?> class="active" <?php } ?> ><a href="?p=loan&gr=setup" >Loan</a></li>
					    </ul>
					</li>

					<li class="nav-item pcoded-hasmenu <?php if($p == 'member' || $p == 'group' || $p == 'staff' || $p == 'member_kyc_form'){ ?> active pcoded-trigger <?php } ?>">
						<a href="#!" class="nav-link "><span class="pcoded-micon"><i class="feather icon-layout"></i></span><span class="pcoded-mtext">Profile</span></a>
						<ul class="pcoded-submenu">
							<li <?php if($p == 'member'){ ?> class="active" <?php } ?>><a href="?p=member&gr=setup">Member</a></li>
							<li <?php if($p == 'group'){ ?> class="active" <?php } ?>><a href="?p=group&gr=setup">Group</a></li>
							<li <?php if($p == 'staff'){ ?> class="active" <?php } ?>><a href="?p=staff&gr=setup">Staff</a></li>
							<li <?php if($p == 'member_kyc_form'){ ?> class="active" <?php } ?>><a href="?p=member_kyc_form&gr=setup">Member KYC Form</a></li>
						</li>						
						</ul>
					</li>

					<li class="nav-item <?php if($p == 'commission_setup'){ ?> active <?php } ?>">
					    <a href="?p=commission_setup&gr=setup" class="nav-link "><span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Commission Setup</span></a>
					</li>

					<li class="nav-item <?php if($p == 'extra_information'){ ?> active <?php } ?>">
					    <a href="?p=extra_information&gr=setup" class="nav-link "><span class="pcoded-micon"><i class="feather icon-file-text"></i></span><span class="pcoded-mtext">Extra Information</span></a>
					</li>-->								

				</ul>				
				
			</div>
		</div>
	</nav>