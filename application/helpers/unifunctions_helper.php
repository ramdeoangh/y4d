<?php
function is_logged_in()
{
        // Get current CodeIgniter instance
        $CI =& get_instance();
        // We need to use $CI->session instead of $this->session
        $user = $CI->session->userdata('user_id');
        if(!isset($user))
        {
            if(isset($_GET['url']) && $_GET['url']!='')
            {
                    $CI->session->set_userdata('url', $_GET['url']);
            }
            elseif(current_url() != base_url().'auth' && current_url() != base_url().'auth/')
            {
                    $CI->session->set_userdata('url', current_url());
            }
            return false;
        }
        else
        {
        	$CI->load->model('modelbasic');
        	$pwdexpiration=$CI->modelbasic->getValue('user','pwdexpiration',array('user_id'=>$user));
        	if(($pwdexpiration == '' || $pwdexpiration < time()) && $CI->uri->segment('2') != 'updatepassword' && $CI->uri->segment('2') != 'logout')
        	{
        	       redirect('auth/updatepassword','refresh');
        	}
        	return true;
        }
}

function is_having_permission($permissionname)
{
        // Get current CodeIgniter instance
        $CI =& get_instance();
        $CI->load->model('modelbasic');
        $SESSIONUSERID=$CI->session->userdata('user_id');
        $roleArray=getUserRoles();
        if(!empty($roleArray))
        {
                $join_array=array(array('rolepermissions as C','C.role_id=A.role_id'),array('permission as D','D.permission_id=C.permission_id'));
                $where_array="A.status=1 AND D.status=1 AND D.parent=0 AND D.permissionname='".$permissionname."' AND C.value = 1 AND A.role_id IN (".implode(',', $roleArray).")";
                $parentPermissionsDataByRole =  $CI->modelbasic->accessDatabase('role as A','D.permission_id,D.permissionname,C.value', 'join','', $where_array,$join_array)->result_array();
                if(!empty($parentPermissionsDataByRole))
                {
                        return true;
                }
                else
                {
                        return false;
                }
        }
        else
        {
                return false;
        }
}

function is_module_having_permission($permissionname)
{
        // Get current CodeIgniter instance
        $CI =& get_instance();
        $CI->load->model('modelbasic');
        $SESSIONUSERID=$CI->session->userdata('user_id');
        $roleArray=getUserRoles();
        if(!empty($roleArray))
        {
                $join_array=array(array('rolepermissions as C','C.role_id=A.role_id'),array('permission as D','D.permission_id=C.permission_id'));
                $where_array="A.status=1 AND D.status=1 AND D.permissionname='".$permissionname."' AND C.value = 1 AND A.role_id IN (".implode(',', $roleArray).")";
                $parentPermissionsDataByRole =  $CI->modelbasic->accessDatabase('role as A','D.permission_id,D.permissionname,C.value', 'join','', $where_array,$join_array)->result_array();
                if(!empty($parentPermissionsDataByRole))
                {
                        return true;
                }
                else
                {
                        return false;
                }
        }
        else
        {
                return false;
        }
}

function getParentPermissionsData($parentId)
{
    // Get current CodeIgniter instance
    $CI =& get_instance();
    $SESSIONUSERID=$CI->session->userdata('user_id');
    $CI->load->model('modelbasic');

    $roleArray=getUserRoles();
    $parentPermissionsData=array();
    if(!empty($roleArray))
    {
            $join_array=array(array('rolepermissions as C','C.role_id=A.role_id'),array('permission as D','D.permission_id=C.permission_id'));
            $where_array="A.status=1 AND D.status=1 AND D.parent = '".$parentId."' AND C.value = 1 AND A.role_id IN (".implode(',', $roleArray).")";
            $parentPermissionsData =  $CI->modelbasic->accessDatabase('role as A','D.permission_id,D.permissionname,C.value', 'join','', $where_array,$join_array)->result_array();
    }

    $permissionsData=array();
    if(!empty($parentPermissionsData))
    {
        foreach ($parentPermissionsData as $permissionkey => $permissionvalue)
        {
            $permissionsData[$permissionvalue['permissionname']]=$permissionvalue['value'];
        }
    }

    return $permissionsData;
}

if ( ! function_exists('file_upload_absolute_path'))
{
    function file_upload_absolute_path()
    {
        $CI =& get_instance();
        return $CI->config->slash_item('file_upload_absolute_path');
    }
}

if ( ! function_exists('get_role_condition'))
{
    function get_role_condition($client='')
    {
        $CI =& get_instance();
        $condition=array();
        if($CI->session->userdata('type') == 2)
        {
            $client_id=$CI->session->userdata('client_id');
            $condition=array('client_id'=>$client_id);
        }
        elseif($CI->session->userdata('type') == 3)
        {

                $supplier_id=$CI->session->userdata('supplier_id');

                if($client != '')
                {
                    $client_id=$CI->modelbasic->getValue('user','client_id',array('user_id'=>$CI->session->userdata('user_id')));

                    $condition=array('client_id'=>$client_id);
                }
                else
                {
                    $condition=array('supplier_id'=>$supplier_id);
                }
        }
        elseif($CI->session->userdata('type') == 0)
        {
                $supplier_id=$CI->session->userdata('supplier_id');
                $client_id=$CI->session->userdata('client_id');
                if($client_id != '')
                {
                        $client_id=$CI->session->userdata('client_id');
                        $condition=array('client_id'=>$client_id);
                }
                elseif ($supplier_id != '')
                {
                        if($client != '')
                        {
                            $client_id=$CI->modelbasic->getValue('user','client_id',array('user_id'=>$CI->session->userdata('user_id')));
                            $condition=array('client_id'=>$client_id);
                        }
                        else
                        {
                            $condition=array('supplier_id'=>$supplier_id);
                        }
                }
        }
        return $condition;
    }
}


function randomPassword($length,$count, $characters) {

// $length - the length of the generated password
// $count - number of passwords to be generated
// $characters - types of characters to be used in the password

// define variables used within the function
    $symbols = array();
    $passwords = array();
    $used_symbols = '';
    $pass = '';

// an array of different character types
    $symbols["lower_case"] = 'abcdefghijklmnopqrstuvwxyz';
    $symbols["upper_case"] = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $symbols["numbers"] = '1234567890';
    $symbols["special_symbols"] = '_';

    $characters = explode(",",$characters); // get characters types to be used for the passsword
    foreach ($characters as $key=>$value) {
        $used_symbols .= $symbols[$value]; // build a string with all characters
    }
    $symbols_length = strlen($used_symbols) - 1; //strlen starts from 0 so to get number of characters deduct 1

    for ($p = 0; $p < $count; $p++) {
        $pass = '';
        for ($i = 0; $i < $length; $i++) {
            $n = rand(0, $symbols_length); // get a random character from the string with all characters
            $pass .= $used_symbols[$n]; // add the character to the password string
        }
        $passwords[] = $pass;
    }

    return $passwords; // return the generated password
}

if ( ! function_exists('getUserRoles'))
{
        function getUserRoles($userId='')
        {
                $CI =& get_instance();
                $CI->load->model('modelbasic');
                if($userId == '')
                {
                    $userId=$CI->session->userdata('user_id');
                }

                $userGroupRoles =  $CI->modelbasic->accessDatabase('usergroup as A','B.role_id', 'join','', array('A.user_id '=>$userId) , array(array('grouprole as B','B.group_id=A.group_id')))->result_array();

                $userRoles =  $CI->modelbasic->accessDatabase('userrole as A','A.role_id', 'select','', array('A.user_id '=>$userId))->result_array();

                $roleArray=array();
                if(!empty($userGroupRoles))
                {
                    foreach ($userGroupRoles as $role)
                    {
                        if($role['role_id'] != '')
                        {
                                $roleArray[]=$role['role_id'];
                        }
                    }
                }

                if(!empty($userRoles))
                {
                    foreach ($userRoles as $urole)
                    {
                        if($urole['role_id'] != '')
                        {
                                $roleArray[]=$urole['role_id'];
                        }
                    }
                }
                return array_unique($roleArray);
        }
}

if ( ! function_exists('str_putcsv'))
{
    function str_putcsv($data) {
        //$data=array(array('role_id' => 1,'rolename' => 'Admin'),array('role_id' => 2,'rolename' => 'Client IT user'),array('role_id' => 3,'rolename' => 'Supplier IT user'),array('role_id' => 4,'rolename' => 'Project user'),array('role_id' => 5,'rolename' => 'BP user'));
        header('Content-Type: application/excel');
        header('Content-Disposition: attachment; filename="'.time().'.csv"');
            $fh = fopen('php://output', 'w');
            fputcsv($fh, array_keys(current($data)));
            # write out the data
            foreach ( $data as $row ) {
                    fputcsv($fh, $row);
            }
    }
}

if ( ! function_exists('readExcel'))
{
    function readExcel($file)
    {
        require_once(APPPATH.'libraries/PHPExcel.php');
        $objPHPExcel = new PHPExcel();
        $objPHPExcel = PHPExcel_IOFactory::load('uploads/import/'.$file);
        $excelData=$objPHPExcel->getActiveSheet()->toArray();
        /*$newExcelData=array();
            if(!empty($excelData))
            {
                $i=0;
                foreach ($excelData as $key => $value)
                {
                    if($i==0)
                    {
                        $i++;
                        continue;
                    }
                    $newExcelData[$i-1]=array_combine($excelData[0],$value);
                    $i++;
                }
            }*/
        return $excelData;
    }
}

if ( ! function_exists('human_filesize'))
{
    function human_filesize($bytes, $decimals = 2) {
        $size = array('B','kB','MB','GB','TB','PB','EB','ZB','YB');
        $factor = floor((strlen($bytes) - 1) / 3);
        return sprintf("%.{$decimals}f", $bytes / pow(1024, $factor)) .' '.@$size[$factor];
    }
}

if ( ! function_exists('validateDateTime'))
{
    function validateDateTime($dateStr, $format)
    {
        date_default_timezone_set("asia/kolkata");
        $date = DateTime::createFromFormat($format, $dateStr);
        date_default_timezone_set('UTC');
        return $date && ($date->format($format) === $dateStr);
    }
}

if ( ! function_exists('sanitizeInputName'))
{
    function sanitizeInputName($name)
    {
        if (!@preg_match('/\pL/u', 'a'))
        {
            $pattern = '/[^a-zA-Z0-9]/';
        }
        else
        {
            $pattern = '/[^\p{L}\p{N}]/u';
        }
        return lcfirst(preg_replace($pattern, '', (string) $name));
    }
}