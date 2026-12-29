<?php 
if(!$_SESSION["user_id"]){
    header("location:?p=signin");
}
/*$sess_user_type = $_SESSION["user_type"];

if($sess_user_type > 3){
    header("location:?p=signin");
}*/

$limit = 20;
$current_tab = 'admin';
$sess_user_type = '1';

$ct = '';
if(isset($_GET['ct'])){
    $ct = $_GET['ct'];
}

if($ct == 'admin'){
    $current_tab = 'admin';
    $sess_user_type = '1';
}else if($ct == 'manager'){
    $current_tab = 'manager';
    $sess_user_type = '1';
}else if($ct == 'employee'){
    $current_tab = 'employee';
    $sess_user_type = '1';
}else if($ct == 'client'){
    $current_tab = 'client';
    $sess_user_type = '1';
}else if($ct == 'worker'){
    $current_tab = 'worker';
    $sess_user_type = '1';
}else{}

$where_condition = 'WHERE user_details.user_id > 0';
$user_type_by_tab = array(
    'admin' => 1,
    'manager' => 2,
    'employee' => 3,
    'client' => 4,
    'worker' => 5
);
$where_condition .= ' AND user_details.user_type = '.$user_type_by_tab[$current_tab];

$session_user_type = isset($_SESSION['user_type']) ? (int)$_SESSION['user_type'] : 0;
$session_user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
if($session_user_type == 2 || $session_user_type == 3){
    $where_condition .= ' AND user_details.inserted_by = '.$session_user_id;
}

$search_term = isset($_GET['search']) ? trim((string)$_GET['search']) : '';
$search_condition = '';
if($search_term !== ''){
    $search_value = $mysqli->real_escape_string($search_term);
    $search_condition = " AND (user_details.full_name LIKE '%".$search_value."%' OR user_details.phone_number LIKE '%".$search_value."%')";
}

$count_sql = "SELECT COUNT(*) AS total_users FROM user_details $where_condition $search_condition";
$count_result = $mysqli->query($count_sql);
$total_users = (int)$count_result->fetch_assoc()['total_users'];
$total_pages = max(1, (int)ceil($total_users / $limit));
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$page = min($page, $total_pages);
$offset = ($page - 1) * $limit;

$sql = "SELECT user_details.user_id, user_details.username, user_details.password, user_details.user_type, user_details.added_by, user_details.full_name, user_details.fat_hus_name, user_details.email_id, user_details.phone_number, user_details.alt_phone_number, user_details.m_id, user_details.date_of_birth, user_details.gender, user_details.address, user_details.curr_address, user_details.city_id, user_details.state_id, user_details.country_id, user_details.pincode, user_details.adhar_card, user_details.adhar_card_img, user_details.adhar_card_back_img, user_details.pan_card, user_details.pan_card_img, user_details.voter_id_card, user_details.voter_id_card_img, user_details.voter_id_card_back_img, user_details.user_photo, user_details.wt_id, user_details.work_type_others, user_details.work_exp, user_details.earlier_work_city, user_details.last_emplr_name, user_details.sk_id, user_details.nr_id, user_details.l_id, user_details.work_loc, user_details.st_id, user_details.exp_salary, user_details.available_from, user_details.wf_id, user_details.il_id, user_details.pv_id, user_details.ch_id, user_details.emg_cont_person, user_details.relation, user_details.emg_cont_number, user_details.bank_details, user_details.bank_details_img, user_details.highest_edu, user_details.declaration, user_details.lc_id, user_details.wh_id, user_details.religion, user_details.nationality, user_details.family_bg_info, user_details.inserted_by, user_details.updated_by, user_details.insert_date, user_details.update_date,
    gender_master.gender_name,
    marital_status_master.m_status_name,
    working_hour_master.wh_name,
    states.name AS state_name,
    cities.city AS city_name
    FROM user_details
    LEFT OUTER JOIN gender_master ON user_details.gender = gender_master.g_id
    LEFT OUTER JOIN marital_status_master ON user_details.m_id = marital_status_master.m_id
    LEFT OUTER JOIN working_hour_master ON user_details.wh_id = working_hour_master.wh_id
    LEFT OUTER JOIN states ON user_details.state_id = states.id
    LEFT OUTER JOIN cities ON user_details.city_id = cities.id
    $where_condition
    $search_condition
    ORDER BY user_details.user_id DESC
    LIMIT $limit OFFSET $offset";
$result = $mysqli->query($sql);
$user_rows_html = '';
$serial_number = $offset + 1;

while($row = $result->fetch_assoc()){
    $user_id = (int)$row['user_id'];
    $user_img = $row['user_photo'] == ''
        ? '<div style="display:inline-block;margin:4px;"><img src="users/uploads/no_images.png" width="75" height="56" style="border:1px solid #ddd;border-radius:4px;"></div>'
        : '<div style="display:inline-block;margin:4px;"><img src="users/uploads/'.htmlspecialchars($row['user_photo'], ENT_QUOTES, 'UTF-8').'" width="75" height="56" style="border:1px solid #ddd;border-radius:4px;"></div>';
    $action_button = '<a href="#!" data-toggle="modal" data-target="#exampleModalLong" class="action-icon" onClick="editTabledata('.$user_id.')"> <i class="fa fa-edit"></i></a>';
    $action_button .= '<a href="javascript: void(0);" class="action-icon" onClick="deleteTabledata('.$user_id.')"> <i class="fa fa-trash"></i></a>';

    if($current_tab == 'worker'){
        $action_button .= '<br><a href="javascript: void(0);" class="action-icon" onClick="printTabledataF('.$user_id.')"><i class="fa fa-print"></i></a>';
        $action_button .= '<a href="javascript: void(0);" class="action-icon" onClick="printTabledataB('.$user_id.')"> <i class="fa fa-print"></i></a>';
    }

    if($current_tab == 'client'){
        $action_button .= ' <a href="javascript: void(0);" class="action-icon" onClick="printTabledataC('.$user_id.')"><i class="fa fa-print"></i></a>';
        $action_button .= ' <a href="javascript: void(0);" class="action-icon" onClick="onBillModal('.$user_id.')"><i class="fa fa-money-bill"></i></a>';
    }

    $state_name = htmlspecialchars($row['state_name'] === null ? '' : $row['state_name'], ENT_QUOTES, 'UTF-8');
    $city_name = htmlspecialchars($row['city_name'] === null ? '' : $row['city_name'], ENT_QUOTES, 'UTF-8');
    $lead_conf = '';
    $skills_text = '';

    if($current_tab == 'client'){
        $data = array(
            $serial_number,
            htmlspecialchars($row['full_name'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row['email_id'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row['phone_number'], ENT_QUOTES, 'UTF-8'),
            $state_name,
            $city_name,
            htmlspecialchars($row['pincode'], ENT_QUOTES, 'UTF-8'),
            $lead_conf,
            $user_img,
            $action_button
        );
    }else if($current_tab == 'worker'){
        $data = array(
            $serial_number,
            htmlspecialchars($row['full_name'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row['email_id'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row['phone_number'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row['adhar_card'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row['pan_card'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row['voter_id_card'], ENT_QUOTES, 'UTF-8'),
            $state_name,
            $city_name,
            htmlspecialchars($row['pincode'], ENT_QUOTES, 'UTF-8'),
            $skills_text,
            $lead_conf,
            $user_img,
            $action_button
        );
    }else{
        $data = array(
            $serial_number,
            htmlspecialchars($row['full_name'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row['email_id'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row['phone_number'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row['adhar_card'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row['pan_card'], ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($row['voter_id_card'], ENT_QUOTES, 'UTF-8'),
            $state_name,
            $city_name,
            htmlspecialchars($row['pincode'], ENT_QUOTES, 'UTF-8'),
            $user_img,
            $action_button
        );
    }

    $user_rows_html .= '<tr>';
    foreach($data as $cell){
        $user_rows_html .= '<td>'.$cell.'</td>';
    }
    $user_rows_html .= '</tr>';
    $serial_number++;
}

//echo $user_rows_html;

$pagination_html = '';
if($total_pages > 1){
    $pagination_html .= '<nav aria-label="User list pages"><ul class="pagination justify-content-end">';
    $pagination_url = '?p=users&gr=setup&ct='.urlencode($current_tab).'&search='.urlencode($search_term).'&page=';
    $page_window_start = max(2, $page - 1);
    $page_window_end = min($total_pages - 1, $page + 1);

    $first_disabled = $page == 1 ? ' disabled' : '';
    $pagination_html .= '<li class="page-item'.$first_disabled.'"><a class="page-link" href="'.$pagination_url.'1">First</a></li>';

    $first_active = $page == 1 ? ' active' : '';
    $pagination_html .= '<li class="page-item'.$first_active.'"><a class="page-link" href="'.$pagination_url.'1">1</a></li>';

    if($page_window_start > 2){
        $pagination_html .= '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>';
    }

    for($page_number = $page_window_start; $page_number <= $page_window_end; $page_number++){
        $active_class = $page_number == $page ? ' active' : '';
        $pagination_html .= '<li class="page-item'.$active_class.'"><a class="page-link" href="'.$pagination_url.$page_number.'">'.$page_number.'</a></li>';
    }

    if($page_window_end < $total_pages - 1){
        $pagination_html .= '<li class="page-item disabled"><span class="page-link">&hellip;</span></li>';
    }

    $last_active = $page == $total_pages ? ' active' : '';
    $last_disabled = $page == $total_pages ? ' disabled' : '';
    $pagination_html .= '<li class="page-item'.$last_active.'"><a class="page-link" href="'.$pagination_url.$total_pages.'">'.$total_pages.'</a></li>';
    $pagination_html .= '<li class="page-item'.$last_disabled.'"><a class="page-link" href="'.$pagination_url.$total_pages.'">Last</a></li>';
    $pagination_html .= '</ul></nav>';
}

include('common/head.php');
?>
<script type="text/javascript">   

</script>
<style>
    .tab-content .table-responsive > table {
        min-width: 1700px;
    }

    .tab-content .table-responsive > table th,
    .tab-content .table-responsive > table td {
        word-break: normal;
        vertical-align: middle;
        white-space: nowrap !important;
    }
</style>

<body class="">
	<!-- [ Pre-loader ] start -->
	<div class="loader-bg">
		<div class="loader-track">
			<div class="loader-fill"></div>
		</div>
	</div>
	<!-- [ Pre-loader ] End -->
	<!-- [ navigation menu ] start -->	
	<?php include('common/nav.php'); ?>
	<!-- [ navigation menu ] end -->

	<!-- [ Header ] start -->
	<?php include('common/top_bar.php'); ?>
	<!-- [ Header ] end -->
	
	

<!-- [ Main Content ] start -->
<div class="pcoded-main-container">
    <div class="pcoded-content">
        <!-- [ breadcrumb ] start -->
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10"><?=$title?></h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#!"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#!"><?=$title?></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ breadcrumb ] end -->
        <!-- [ Main Content ] start -->
        <div class="row">
            <!-- [ sample-page ] start -->
             <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h5> <?=$title?> </h5>
                        <div class="card-header-right d-none">
                            <div class="btn-group card-option">
                                <button type="button" class="btn dropdown-toggle btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="feather icon-more-horizontal"></i>
                                </button>
                                <ul class="list-unstyled card-option dropdown-menu dropdown-menu-right">
                                    <li class="dropdown-item full-card"><a href="#!"><span><i class="feather icon-maximize"></i> maximize</span><span style="display:none"><i class="feather icon-minimize"></i> Restore</span></a></li>
                                    <li class="dropdown-item minimize-card"><a href="#!"><span><i class="feather icon-minus"></i> collapse</span><span style="display:none"><i class="feather icon-plus"></i> expand</span></a></li>
                                    <li class="dropdown-item reload-card"><a href="#!"><i class="feather icon-refresh-cw"></i> reload</a></li>
                                    <li class="dropdown-item close-card"><a href="#!"><i class="feather icon-trash"></i> remove</a></li>
                                    <li><a href="#!" data-toggle="modal" data-target="#exampleModalLong" id="addNewBtnOld"><i class="feather icon-file-plus"></i> add new</a> </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-body"> 
                        <button type="button" class="btn btn-primary mb-2 float-right" data-toggle="modal" data-target="#exampleModalLong" id="addNewBtn">Add New</button>

                        <!-- Search panel -->
                        <form method="get" action="">
                            <input type="hidden" name="p" value="users">
                            <input type="hidden" name="gr" value="setup">
                            <input type="hidden" name="ct" value="<?=htmlspecialchars($current_tab, ENT_QUOTES, 'UTF-8')?>">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="search" name="search" value="<?=htmlspecialchars($search_term, ENT_QUOTES, 'UTF-8')?>" placeholder="Search by name or phone...">
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-secondary" id="searchBtn">Search</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <!-- Nav -->
                        <div class="nav-tabs">
                            <input type="hidden" name="sess_user_type" id="sess_user_type" value="<?=$user_type_by_tab[$current_tab]?>">
                            <a href="?p=users&gr=setup&ct=admin">
                                <button class="tab-btn btn btn-primary <?php if($current_tab == 'admin'){?> active <?php } if($sess_user_type > 1){?>d-none<?php } ?>" data-tab="admin">Admin</button>
                            </a>
                            <a href="?p=users&gr=setup&ct=manager">
                                <button class="tab-btn btn btn-secondary <?php if($current_tab == 'manager'){?> active <?php } if($sess_user_type > 2){?>d-none<?php } ?>" data-tab="manager">Manager</button>
                            </a>
                            <a href="?p=users&gr=setup&ct=employee">
                                <button class="tab-btn btn btn-success <?php if($current_tab == 'employee'){?> active <?php } if($sess_user_type > 3){?>d-none<?php } ?>" data-tab="employee">Employee</button>
                            </a>
                            <?php if($sess_user_type == '1' || $sess_user_type == '2' || $sess_user_type == '3' || $sess_user_type == '4' || $sess_user_type == '5'){?>
                            <a href="?p=users&gr=setup&ct=client">
                                <button class="tab-btn btn btn-warning <?php if($current_tab == 'client'){?>active<?php } ?>" data-tab="client">Client</button>
                            </a>
                            <a href="?p=users&gr=setup&ct=worker">
                                <button class="tab-btn btn btn-info <?php if($current_tab == 'worker'){?>active<?php } ?>" data-tab="worker">Worker</button>
                            </a>
                            <?php } ?>
                        </div>

                        <!-- Tab Content -->
                        <div class="tab-content">
                            <div class="tab-pane  <?php if($current_tab == 'admin'){?> active <?php } ?>" id="admin">
                                <h4>Admin List</h4>
                                <div class="table-responsive">
                                    <table id="admin_list" class="table table-striped" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Sl.No.</th>
                                                <th>Admin name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Adhar Card</th>
                                                <th>PAN Card</th>
                                                <th>Voter Card</th>
                                                <th>State</th> 
                                                <th>City</th> 
                                                <th>Pincode</th> 
                                                <th>Profile Photo</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody><?php if($current_tab == 'admin'){ echo $user_rows_html; } ?></tbody>
                                    </table>
                                </div> 
                            </div>

                            <div class="tab-pane <?php if($current_tab == 'manager'){?> active <?php } ?>" id="manager">
                                <h4>Manager List</h4> 
                                <div class="table-responsive">
                                    <table id="manager_list" class="table table-striped" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Sl.No.</th>
                                                <th>Manager name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Adhar Card</th>
                                                <th>PAN Card</th>
                                                <th>Voter Card</th>
                                                <th>State</th> 
                                                <th>City</th> 
                                                <th>Pincode</th> 
                                                <th>Profile Photo</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody><?php if($current_tab == 'manager'){ echo $user_rows_html; } ?></tbody>
                                    </table>
                                </div> 
                            </div>

                            <div class="tab-pane <?php if($current_tab == 'employee'){?> active <?php } ?>" id="employee">
                                <h4>Employee List</h4>
                                <div class="table-responsive">
                                    <table id="employee_list" class="table table-striped" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Sl.No.</th>
                                                <th>Emp. name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Adhar Card</th>
                                                <th>PAN Card</th>
                                                <th>Voter Card</th>
                                                <th>State</th> 
                                                <th>City</th> 
                                                <th>Pincode</th> 
                                                <th>Profile Photo</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody><?php if($current_tab == 'employee'){ echo $user_rows_html; } ?></tbody>
                                    </table>
                                </div>  
                            </div>

                            <!-- 
                            5. Client details:- E-mail,
                            work details, 
                            family members, 
                            Refrence, 
                            shift (6/8/10/24 multiple select), 
                            previous feedback, 
                            which type of property house/flats/villa, 
                            any caste issue/ 
                            Age category. 
                            Ye sara option client details me add karna h . -->
                            <div class="tab-pane <?php if($current_tab == 'client'){?> active <?php } ?>" id="client">
                                <h4>Client List</h4> 
                                <div class="table-responsive">
                                    <table id="client_list" class="table table-striped" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Sl.No.</th>
                                                <th>Client name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <!-- <th>Adhar Card</th>
                                                <th>PAN Card</th>
                                                <th>Voter Card</th> -->
                                                <th>State</th> 
                                                <th>City</th> 
                                                <th>Pincode</th>
                                                <th>Lead/Confirm</th>
                                                <th>Profile Photo</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead> 
                                        <tbody><?php if($current_tab == 'client'){ echo $user_rows_html; } ?></tbody>
                                    </table>
                                </div> 
                            </div>

                            <div class="tab-pane <?php if($current_tab == 'worker'){?> active <?php } ?>" id="worker">
                                <h4>Worker List</h4> 
                                <div class="table-responsive">
                                    <table id="worker_list" class="table table-striped" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Sl.No.</th>
                                                <th>Worker Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Adhar Card</th>
                                                <th>PAN Card</th>
                                                <th>Voter Card</th>
                                                <th>State</th> 
                                                <th>City</th> 
                                                <th>Pincode</th>
                                                <th style="width: 30px;">Skills</th>
                                                <th>Lead/Confirm</th>
                                                <th>Profile Photo</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead> 
                                        <tbody><?php if($current_tab == 'worker'){ echo $user_rows_html; } ?></tbody>
                                    </table>
                                </div> 
                            </div>
                        </div>
                        <?=$pagination_html?>
                    
                    </div>
                </div>
                <!-- End Card -->
            </div> 
            <!-- End col 12 -->

            <!-- Modal start -->
            <div id="exampleModalLong" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
                <div class="modal-dialog modal-xl" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLongTitle">Modal Title</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        </div>
                        <form id="myForm" name="myForm" action="#" method="POST"> 
                            <div class="modal-body">                            
                                <h5>🔹 SECTION 1: Basic Details</h5>
                                <div class="row mb-2">                                    
                                    <div class="col-md-3">
                                        <label for="full_name" class="form-label text-danger">Full Name (as per Aadhaar)*</label>
                                        <input type="text" class="form-control" name="full_name" id="full_name" value="">
                                    </div>                                   
                                    <div class="col-md-3 d-block" id="partOneBoard1">
                                        <label for="fat_hus_name" class="form-label text-danger">Father / Husband Name*</label>
                                        <input type="text" class="form-control" name="fat_hus_name" id="fat_hus_name" value="">
                                    </div>
                                    <div class="col-md-3 d-block" id="partOneBoard2">
                                        <label for="date_of_birth" class="form-label text-danger">Date of Birth*</label>
                                        <input type="date" class="form-control" name="date_of_birth" id="date_of_birth" value="">
                                    </div>
                                    <div class="col-md-3 d-block" id="partOneBoard3">
                                        <label for="gender" class="form-label text-danger">Gender*</label>
                                        <select class="form-control" name="gender" id="gender">
                                            <option value="0">Select</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <!-- Special fields only for Client -->
                                <div class="row mb-2">
                                    <div class="col-md-3">
                                        <label for="phone_number" class="form-label text-danger">Mobile Number (WhatsApp active?)*</label>
                                        <input type="text" class="form-control" name="phone_number" id="phone_number" value="">
                                    </div>
                                    <div class="col-md-3 d-block" id="partOneBoard4">
                                        <label for="alt_phone_number" class="form-label">Alternate Mobile Number</label>
                                        <input type="text" class="form-control" name="alt_phone_number" id="alt_phone_number" value="">
                                    </div>
                                    <div class="col-md-3 d-block" id="partOneBoard5">
                                        <label for="m_id" class="form-label text-danger">Marital Status*</label>
                                        <select class="form-control" name="m_id" id="m_id">
                                            <option value="0">Select</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Special fields only for Client -->
                                <div class="row">
                                    <div class="col-md-3 mt-2 d-none" id="cf_1">
                                        <label for="work_details" class="form-label">Work Details</label>
                                        <input type="text" class="form-control" name="work_details" id="work_details" value="">
                                    </div>
                                    <div class="col-md-3 mt-2 d-none" id="cf_2">
                                        <label for="family_members" class="form-label">Family Members</label>
                                        <input type="text" class="form-control" name="family_members" id="family_members" value="">
                                    </div>                                    
                                    <div class="col-md-3 mt-2 d-none" id="cf_3">
                                        <label for="refrence" class="form-label">Reference</label>
                                        <input type="text" class="form-control" name="refrence" id="refrence" value="">
                                    </div>                                   
                                    <div class="col-md-3 mt-2 d-none" id="cf_4">
                                        <label for="shift" class="form-label">Shift</label>
                                        <input type="text" class="form-control" name="shift" id="shift" value="">
                                    </div>                                   
                                    <div class="col-md-3 mt-2 d-none" id="cf_5">
                                        <label for="prev_feed" class="form-label">Previous Feedback</label>
                                        <input type="text" class="form-control" name="prev_feed" id="prev_feed" value="">
                                    </div>
                                    <div class="col-md-3 mt-2 d-none" id="cf_6">
                                        <label for="property" class="form-label">Property Type</label>
                                        <select class="form-control" name="property" id="property">
                                            <option value="0">Select</option>
                                        </select>
                                    </div>                                  
                                    <div class="col-md-3 mt-2 d-none" id="cf_7">
                                        <label for="caste" class="form-label">Caste</label>
                                        <input type="text" class="form-control" name="caste" id="caste" value="">
                                    </div>                                  
                                    <div class="col-md-3 mt-2 d-none" id="cf_8">
                                        <label for="age_category" class="form-label">Age Category</label>
                                        <input type="text" class="form-control" name="age_category" id="age_category" value="">
                                    </div>
                                </div>
                                <!-- Special fields only for Client -->

                                <a href="javascript: void(0);" id="partTwoSwitch" class="float-right">Section 2 &#8645;</a>
                                <br>
                                <hr>    

                                <h5>🔹 SECTION 2: Address Details</h5>
                                <div class="row mb-2" id="partTwoBoard">
                                    <div class="col-md-6">
                                        <label for="address" class="form-label text-danger">Permanent Address*</label>
                                        <textarea class="form-control" id="address" name="address"></textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="curr_address" class="form-label text-danger">Current Address (where staying now)*</label>
                                        <textarea class="form-control" id="curr_address" name="curr_address"></textarea>
                                    </div>
                                    
                                    <div class="col-md-3">
                                        <label for="country_id" class="form-label text-danger">Country*</label>
                                        <select class="form-control" name="country_id" id="country_id">
                                            <option value="0">Select</option> 
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="state_id" class="form-label text-danger">State*</label>
                                        <select class="form-control" name="state_id" id="state_id">
                                            <option value="0">Select</option> 
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="city_id" class="form-label text-danger">City*</label>
                                        <select class="form-control" name="city_id" id="city_id">
                                            <option value="0">Select</option> 
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label for="pincode" class="form-label text-danger">Pincode*</label>
                                        <input type="text" class="form-control" name="pincode" id="pincode" value="">
                                    </div>
                                </div>
                                <a href="javascript: void(0);" id="partThreeSwitch" class="float-right d-block">Section 3 &#8645;</a>
                                <br>
                                <hr> 

                                <h5 class="d-block" id="partThreeTitle">🔹 SECTION 3: Identity Details</h5>
                                <div class="row mb-2" id="partThreeBoard"> 
                                    <div class="col-md-4 mt-2 d-block" id="partThreeBoard1">
                                        <label for="adhar_card" class="form-label text-danger">Aadhaar Number*</label>
                                        <input type="text" class="form-control" name="adhar_card" id="adhar_card" value="">
                                    </div>
                                    <div class="col-md-4 mt-2 d-block" id="partThreeBoard2">
                                        <label for="adhar_card_img" class="form-label">Aadhaar Card Photo</label>
                                        <input type="file" class="form-control-file" name="adhar_card_img" id="adhar_card_img" value="" oninput="uploadPhoto('adhar_card_img')">
                                        <br>
                                        <div id="preview_adhar_card_img"></div>
                                    </div>
                                    <div class="col-md-4 mt-2 d-block" id="partThreeBoard3">
                                        <label for="adhar_card_back_img" class="form-label">Aadhaar Card (Back Side)</label>
                                        <input type="file" class="form-control-file" name="adhar_card_back_img" id="adhar_card_back_img" value="" oninput="uploadPhoto('adhar_card_back_img')">
                                        <br>
                                        <div id="preview_adhar_card_back_img"></div>
                                    </div>
                                    <div class="col-md-4 mt-2 d-block" id="partThreeBoard4">
                                        <label for="pan_card" class="form-label">PAN Card</label>
                                        <input type="text" class="form-control" name="pan_card" id="pan_card" value="">
                                    </div>
                                    <div class="col-md-4 mt-2 d-block" id="partThreeBoard5">
                                        <label for="pan_card_img" class="form-label">Upload PAN Card Photo</label>
                                        <input type="file" class="form-control-file" name="pan_card_img" id="pan_card_img" value="" oninput="uploadPhoto('pan_card_img')">
                                        <br>
                                        <div id="preview_pan_card_img"></div>
                                    </div>
                                
                                    
                                    <div class="col-md-4  mt-2 d-block" id="partThreeBoard6">
                                        <label for="voter_id_card" class="form-label">Voter ID Number</label>
                                        <input type="text" class="form-control" name="voter_id_card" id="voter_id_card" value="">
                                    </div>
                                    <div class="col-md-4 mt-2 d-block" id="partThreeBoard7">
                                        <label for="voter_id_card_img" class="form-label">Voter ID Card</label>
                                        <input type="file" class="form-control-file" name="voter_id_card_img" id="voter_id_card_img" value="" oninput="uploadPhoto('voter_id_card_img')">
                                        <br>
                                        <div id="preview_voter_id_card_img"></div>
                                    </div>
                                    <div class="col-md-4 mt-2 d-block" id="partThreeBoard8">
                                        <label for="voter_id_card_back_img" class="form-label">Voter ID Card (Back Side)</label>
                                        <input type="file" class="form-control-file" name="voter_id_card_back_img" id="voter_id_card_back_img" value="" oninput="uploadPhoto('voter_id_card_back_img')">
                                        <br>
                                        <div id="preview_voter_id_card_back_img"></div>
                                    </div>
                                    <div class="col-md-4 mt-2 d-block" id="partThreeBoard9">
                                        <label for="user_photo" class="form-label">Live Photo (Clear Face Photo)</label>
                                        <input type="file" class="form-control-file" name="user_photo" id="user_photo" value="" oninput="uploadPhoto('user_photo')">
                                        <br>
                                        <div id="preview_user_photo"></div>
                                    </div>
                                    <div class="col-md-4 mt-2 d-block" id="partThreeBoard10">
                                        <label for="misce_doc" class="form-label">Miscellaneous Documents</label>
                                        <input type="file" class="form-control-file" name="misce_doc[]" id="misce_doc" multiple accept="image/*" oninput="uploadPhoto('misce_doc')">
                                        <br>
                                        <div id="preview_misce_doc"  class="row"></div>
                                    </div>
                                </div>
                                <a href="javascript: void(0);" id="partFourSwitch" class="float-right d-none">Section 4 &#8645;</a>
                                <br>
                                <hr> 

                                <h5 class="d-none" id="partFourTitl">🔹 SECTION 4: Work Details</h5>
                                <div class="row mb-2" id="partFourBoard">
                                    <div class="col-md-3 mb-2 d-none" id="sec_4_1">
                                        <label for="wt_id" class="form-label">Work Type Applying For</label>
                                        <select class="form-control" name="wt_id" id="wt_id" multiple>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2 d-none" id="sec_4_20">
                                        <label for="work_type_others" class="form-label">Work Type (Others)</label>
                                        <input type="text" class="form-control" name="work_type_others" id="work_type_others" value="">
                                    </div>
                                    <div class="col-md-3 mb-2 d-none" id="sec_4_2">
                                        <label for="work_exp" class="form-label">Work Experience (in years)</label>
                                        <input type="text" class="form-control" name="work_exp" id="work_exp" value="">
                                    </div>
                                    <div class="col-md-3 mb-2 d-none" id="sec_4_3">
                                        <label for="earlier_work_city" class="form-label">Earlier Work City</label>
                                        <input type="text" class="form-control" name="earlier_work_city" id="earlier_work_city" value="">
                                    </div>
                                    <div class="col-md-3 mb-2 d-none" id="sec_4_4">
                                        <label for="last_emplr_name" class="form-label">Last Employer Name (if any)</label>
                                        <input type="text" class="form-control" name="last_emplr_name" id="last_emplr_name" value="">
                                    </div>
                                    
                                    <div class="col-md-3 mb-2 d-none" id="sec_4_5">
                                        <label for="sk_id" class="form-label">Skills (Ctrl+Click)</label>
                                        <select class="form-control" name="sk_id" id="sk_id" multiple>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2 d-none" id="sec_4_6">
                                        <label for="l_id" class="form-label">Languages Known (Ctrl+Click)</label>
                                        <select class="form-control" name="l_id" id="l_id" multiple>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2 d-none" id="sec_4_7">
                                        <label for="nr_id" class="form-label">Nurses (Ctrl+Click)</label>
                                        <select class="form-control" name="nr_id" id="nr_id" multiple>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2 d-none" id="sec_4_8">
                                        <label for="work_loc" class="form-label">Preferred Work Location</label>
                                        <input type="text" class="form-control" name="work_loc" id="work_loc" value="">
                                    </div>
                                    <div class="col-md-3 mb-2 d-none" id="sec_4_9">
                                        <label for="st_id" class="form-label">Stay Type</label>
                                        <select class="form-control" name="st_id" id="st_id">
                                            <option value="0">Select</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2 d-none" id="sec_4_10">
                                        <label for="wh_id" class="form-label">Working Hours in a Day</label>
                                        <select class="form-control" name="wh_id" id="wh_id">
                                            <option value="0">Select</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-2 d-none" id="sec_4_11">
                                        <label for="religion" class="form-label">Religion</label>
                                        <input type="text" class="form-control" name="religion" id="religion" value="">
                                    </div>
                                    <div class="col-md-3 mb-2 d-none" id="sec_4_12">
                                        <label for="nationality" class="form-label">Nationality</label>
                                        <input type="text" class="form-control" name="nationality" id="nationality" value="">
                                    </div>
                                    <div class="col-md-12 mb-2 d-none" id="sec_4_13">
                                        <label for="family_bg_info" class="form-label">Family Background with Information</label>
                                        <textarea class="form-control" name="family_bg_info" id="family_bg_info"></textarea>
                                    </div>
                                </div>
                                <a href="javascript: void(0);" id="partFiveSwitch" class="float-right">Section 5 &#8645;</a>
                                <br>
                                <hr> 

                                <h5>🔹 SECTION 5: Salary & Availability</h5>
                                <div class="row mb-2" id="partFiveBoard">
                                    <div class="col-md-3">
                                        <label for="exp_salary" class="form-label">Expected Salary (₹)</label>
                                        <input type="text" class="form-control" name="exp_salary" id="exp_salary" value="">
                                    </div> 

                                    <div id="sec_5_1" class="col-md-3 d-none">
                                        <label for="available_from" class="form-label">Available From (date)</label>
                                        <input type="date" class="form-control" name="available_from" id="available_from" value="">
                                    </div>
                                    <div id="sec_5_2" class="col-md-3 d-none">
                                        <label for="wf_id" class="form-label">Weekly Off Required?</label>
                                        <select class="form-control" name="wf_id" id="wf_id">
                                            <option value="0">Select</option>
                                        </select>
                                    </div> 
                                </div>
                                <a href="javascript: void(0);" id="partSixSwitch" class="float-right d-none">Section 6 &#8645;</a>
                                <br>
                                <hr> 

                                <h5 id="partSixTitl" class="d-none">🔹 SECTION 6: Health & Safety</h5>
                                <div class="row mb-2" id="partSixBoard">
                                    <div class="col-md-3 d-none"  id="partSixBoard1">
                                        <label for="il_id" class="form-label">Any Major Illness?</label>
                                        <select class="form-control" name="il_id" id="il_id">
                                            <option value="0">Select</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 d-none" id="partSixBoard2">
                                        <label for="pv_id" class="form-label">Police Verification Done?</label>
                                        <select class="form-control" name="pv_id" id="pv_id">
                                            <option value="0">Select</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 d-none" id="partSixBoard3">
                                        <label for="ch_id" class="form-label">Any Criminal Case History?</label>
                                        <select class="form-control" name="ch_id" id="ch_id">
                                            <option value="0">Select</option>
                                        </select>
                                    </div>
                                </div>
                                <a href="javascript: void(0);" id="partSevenSwitch" class="float-right d-none">Section 7 &#8645;</a>
                                <br>
                                <hr> 

                                <h5 id="partSevenTitl" class="d-none">🔹 SECTION 7: Emergency Contact</h5>
                                <div class="row mb-2" id="partSevenBoard">
                                    <div class="col-md-3 d-none" id="partSevenBoard1">
                                        <label for="emg_cont_person" class="form-label">Emergency Contact Person Name</label>
                                        <input type="text" class="form-control" name="emg_cont_person" id="emg_cont_person" value="">
                                    </div>
                                    <div class="col-md-3 d-none" id="partSevenBoard2">
                                        <label for="relation" class="form-label">Relation</label>
                                        <input type="text" class="form-control" name="relation" id="relation" value="">
                                    </div>
                                    <div class="col-md-3 d-none" id="partSevenBoard3">
                                        <label for="emg_cont_number" class="form-label">Emergency Contact Number</label>
                                        <input type="text" class="form-control" name="emg_cont_number" id="emg_cont_number" value="">
                                    </div>
                                </div>
                                <a href="javascript: void(0);" id="partEightSwitch" class="float-right d-block">Section 8 &#8645;</a>
                                <br>
                                <hr> 
                                
                                <h5 id="partEightTitl" class="d-block">🔹 SECTION 8: Others</h5>
                                <div class="row mb-2" id="partEightBoard">
                                    <div class="col-md-6 d-block" id="partEightBoard1">
                                        <label for="bank_details" class="form-label">Bank Details</label>
                                        <textarea class="form-control" name="bank_details" id="bank_details"></textarea>
                                    </div>
                                    <div class="col-md-6 d-block" id="partEightBoard2">
                                        <label for="highest_edu" class="form-label">Educational Qualification</label>
                                        <textarea class="form-control" name="highest_edu" id="highest_edu"></textarea>
                                    </div>
                                    
                                    <div class="col-md-3 d-block" id="partEightBoard3">
                                        <label for="bank_details_img" class="form-label">Bank Details Image</label>
                                        <input type="file" class="form-control-file" name="bank_details_img" id="bank_details_img" value="" oninput="uploadPhoto('bank_details_img')">
                                        <br>
                                        <div id="preview_bank_details_img"></div>
                                    </div>
                                    <div class="col-md-3 d-block" id="partEightBoard4">
                                        <label for="email_id" class="form-label">Email</label>
                                        <input type="text" class="form-control" name="email_id" id="email_id" value="">
                                    </div>
                                    <div class="col-md-3 d-block" id="partEightBoard5">
                                        <label for="username" class="form-label">Username</label>
                                        <input type="text" class="form-control" name="username" id="username" value="">
                                    </div>
                                    <div class="col-md-3 d-block" id="partEightBoard6">
                                        <label for="password" class="form-label">Password</label>
                                        <input type="text" class="form-control" name="password" id="password" value="">
                                    </div>
                                    <div class="col-md-3 d-block" id="col_lc_id">
                                        <label for="lc_id" class="form-label">Lead / Confirm</label>
                                        <select class="form-control" name="lc_id" id="lc_id">
                                            <option value="0">Select</option>
                                        </select>
                                    </div>
                                </div>  
                                <a href="javascript: void(0);" id="partTenSwitch" class="float-right">Section 9 &#8645;</a>
                                <br>
                                <hr> 

                                <h5 id="partTenTitl" class="d-block">🔹 SECTION 9: Quick Service</h5>
                                <div class="row mb-2" id="partTenBoard">
                                    <div class="col-md-12">
                                        <input type="checkbox" id="quick_service" name="quick_service" value="" >
                                        <label for="quick_service">I want to provide quick service to Saha Enterprise.</label>
                                    </div> 

                                    <div class="col-md-12" id="quick_service_details" style="display: none;">
                                        <div class="form-row"> 
                                            
                                            <div class="col-md-4 mb-2">
                                                <label for="sa_id" class="form-label text-danger">Service Area*</label>
                                                <select class="form-control" id="sa_id" name="sa_id" required>
                                                    <option value="">Select</option> 
                                                </select>
                                            </div>  
                                            
                                            <div class="col-md-4 mb-2">
                                                <label for="sa_id_child" class="form-label text-danger">Building Name*</label>
                                                <select class="form-control" id="sa_id_child" name="sa_id_child" required>
                                                    <option value="">Select</option> 
                                                </select>
                                            </div>  
                                            
                                            <div class="col-md-4 mb-2">
                                                <label for="qs_id" class="form-label text-danger">Quick Services*</label>
                                                <select class="form-control" id="qs_id" name="qs_id" required>
                                                    <option value="">Select</option> 
                                                </select>
                                            </div>
                                        </div> <!-- End form row -->

                                        <h6>Available Schedule</h6>
                                        <div class="form-row">
                                            <div class="col-md-2"><strong>Active</strong></div>  
                                            <div class="col-md-5"><strong>Days</strong></div>  
                                            <div class="col-md-5"><strong>Lapses</strong></div> 
                                        </div>
                                        <hr>
                                        <div id="schedule_lapses"></div>
                                        
                                        
                                    </div> 
                                </div> 
                                <a href="javascript: void(0);" id="partNineSwitch" class="float-right">Section 10 &#8645;</a>
                                <br>
                                <hr> 

                                <h5>🔹 SECTION 10: Declaration</h5>
                                <div class="row mb-2" id="partNineBoard">
                                    <div class="col-md-12">
                                        <input type="checkbox" id="declaration" name="declaration" value="" >
                                        <label for="declaration">I confirm that all information given is correct. If any information is false, Saha Enterprise can cancel my registration.</label>
                                    </div> 
                                </div>

                            </div>
                            <div class="modal-footer">
                                <input type="hidden" name="serial_number" id="serial_number" value="0">
                                <button type="submit" class="btn btn-primary" id="submitForm">Save</button>                            
                                <button type="button" class="btn btn-dark" id="cancelForm">Clear</button>
                            </div>
                        </form> 
                    </div>
                </div>
            </div>
            <!-- Modal end -->

            

            <!-- Modal Invoice Send start -->
            <div id="invModalLong" class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="invModalLongTitle" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="invoice_ui_title">Monthly Bill of: Client</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="$('#invModalLong').modal('hide')"><span aria-hidden="true">&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <div class="form-row">
                                <div class="col-md-3 mb-2">
                                    <label for="lc_id" class="form-label text-danger">Month - Year*</label>
                                    <input class="form-control form-control-sm" type="month" id="inv_month" name="inv_month">
                                </div>  
                                
                                <div class="col-md-3 mb-2">
                                    <label for="normal_gst" class="form-label text-danger">Bill Type(Normal / GST)*</label>
                                    <select class="form-control form-control-sm" name="normal_gst" id="normal_gst">
                                        <option value="1">Normal</option>
                                        <option value="2">GST</option>
                                    </select>
                                </div> 
                                <div class="col-md-3 mb-2">
                                    <label for="gst_percentage" class="form-label">GST Percentage</label>
                                    <input class="form-control form-control-sm" type="text" id="gst_percentage" name="gst_percentage">
                                </div>  
                                
                                <div class="col-md-3 mb-2">
                                    <label for="terms_condi" class="form-label text-danger">Terms & Conditions*</label>
                                    <select class="form-control form-control-sm" name="terms_condi" id="terms_condi">
                                        <option value="1">T & C (Kolkata)</option>
                                        <option value="2">T & C (Out of State)</option>
                                        <option value="3">T & C (Part Time)</option>
                                    </select>
                                </div>  
                                
                                <div class="col-md-3 mb-2">
                                    <label for="bank_id" class="form-label text-danger">Bank Account*</label>
                                    <select class="form-control form-control-sm" name="bank_id" id="bank_id" required>
                                        <option value="">Select Bank Account</option> 
                                    </select>
                                </div>
                            </div>

                            <div class="form-row" id="invoice_ui_label">
                                <div class="col-md-3 mb-2">
                                    <label for="bill_status">INV ID</label>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label for="bill_status">From Date</label>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label for="bill_status">To Date</label>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <label for="bill_status">Worker</label>
                                </div> 
                                
                            </div>

                            <div class="form-row" id="invoice_ui">
                                <div class="col-md-3 mb-2">
                                    <input class="form-control form-control-sm" type="test" id="inv_id" name="inv_id" placeholder="INV ID" readonly>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <input class="form-control form-control-sm" type="test" id="from_date" name="from_date" placeholder="From Date" readonly>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <input class="form-control form-control-sm" type="test" id="to_date" name="to_date" placeholder="To Date" readonly>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <input class="form-control form-control-sm" type="test" id="worker_id" name="worker_id" placeholder="Worker" readonly>
                                </div> 
                            </div>

                            <!-- Start payment receive section -->
                            <a href="javascript: void(0);" id="paymentSwitch" class="float-right d-block">Payment &#8645;</a>
                            <br>
                            <hr> 
                            <div class="form-row" id="paymentBoard">  
                                <div class="col-md-2 mb-2" id="div_paid_amount1">
                                    <label for="paid_amount" class="text-danger">Amount*</label>
                                    <input type="text" class="form-control form-control-sm" name="paid_amount" id="paid_amount"> 
                                </div>   
                                <div class="col-md-2 mb-2" id="div_paid_date">
                                    <label for="paid_date" class="text-danger">Date*</label>
                                    <input type="date" class="form-control form-control-sm" name="paid_date" id="paid_date"> 
                                </div>  
                                <div class="col-md-2 mb-2" id="div_payment_mode1">       
                                    <label for="payment_mode">Payment Mode</label>                                 
                                    <div class="custom-control custom-switch">
                                        <input type="checkbox" class="custom-control-input" id="payment_mode">
                                        <label class="custom-control-label" for="payment_mode">Cash/UPI</label>
                                    </div>
                                </div> 
                                <div class="col-md-4 mb-2" id="div_transaction_id1">
                                    <label for="transaction_id">Transaction ID</label>
                                    <input type="text" class="form-control form-control-sm" name="transaction_id" id="transaction_id"> 
                                </div>
                                <div class="col-md-2 mt-4" id="div_rcv_btn1">
                                    <label for="rcv_btn">&nbsp;</label>
                                    <button type="button" class="btn btn-primary btn-sm" id="receivePayment">Received</button> 
                                </div>
                            </div>
                            <div class="form-row" id="div_p_history1">
                                <h5>Payment Receive History</h5>
                                <div class="col-md-12">Please choose Month - Year first then payment histry will be available here.</div>
                                <!-- <div class="col-md-12"> Amount: Rs. 1500/- Received by Cash on 02-Apr-2026 </div>
                                <div class="col-md-12"> Amount: Rs. 500/- Received by UPI on 03-Apr-2026 </div> -->
                            </div>
                            <!-- End payment section -->
                        </div>

                        <div class="modal-footer">
                            <div class="float-lg-left" id="footer_text">Total Bill Amount: Rs. 20000.00/- Total due till date: Rs. 5000.00</div>
                            <input type="hidden" name="user_id" id="user_id" value="0">
                            <input type="hidden" name="bill_id" id="bill_id" value="0">
                            <input type="hidden" name="bill_total" id="bill_total" value="0">
                            <input type="hidden" name="total_rcvabl_amount" id="total_rcvabl_amount" value="0">
                            <input type="hidden" name="tax_cgst" id="tax_cgst" value="0"> 
                            <input type="hidden" name="tax_sgst" id="tax_sgst" value="0"> 
                            <input type="hidden" name="bill_total_p" id="bill_total_p" value="0">  
                            
                            <button type="button" class="btn btn-secondary" data-dismiss="modal" onclick="$('#invModalLong').modal('hide')">Close</button>
                            <button type="button" class="btn btn-primary" id="savePrint">Save & Print</button>
                            <!-- <button class="btn  btn-primary d-block" type="button" id="submitForm">
                                <span class="spinner-border spinner-border-sm" role="status" style="display: none;" id="submitForm_spinner"></span>
                                <span class="load-text" style="display: none;" id="submitForm_spinner_text">Loading...</span>
                                <span class="btn-text" id="submitForm_text">Save</span>
                            </button> -->
                        </div>
                    </div>
                </div>
            </div>
            <!-- Modal Invoice Send end -->

            <!-- [ sample-page ] end -->
        </div>
        <!-- [ Main Content ] end -->
    </div>
</div>
<!-- [ Main Content ] end -->
	<?php include('common/footer_1.php'); ?>
    
    <script src="users/function.js?d=<?=date('YmdHis')?>"></script>
    
<script>

    // Select all tab buttons
    /*const buttons = document.querySelectorAll('.tab-btn');
    const panes = document.querySelectorAll('.tab-pane');

    buttons.forEach(button => {
        button.addEventListener('click', function () {

            // Remove active class from all buttons
            buttons.forEach(btn => btn.classList.remove('active'));

            // Hide all tab panes
            panes.forEach(pane => pane.classList.remove('active'));

            // Add active class to clicked button
            this.classList.add('active');

            // Show corresponding tab pane
            const tabId = this.getAttribute('data-tab');
            document.getElementById(tabId).classList.add('active');

            // Active Tab Name
            let activeTab = document.querySelector('.tab-pane.active');
            if (activeTab) {
                console.log(activeTab.id);
                $current_tab = activeTab.id;                
                populateDataTable();
            }

        });
    });*/
</script>