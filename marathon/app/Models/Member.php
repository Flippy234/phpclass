<?php

namespace App\Models;

use CodeIgniter\Model;

class Member extends Model
{

    public function user_login($email, $passwd)
    {
        $db = db_connect();
        $sql = "Select memberPassword, memberKey, roleID, memberID from memberLogin where memberemail = ? and roleID = 2";
        $query = $db->query($sql,[$email]);
        $row = $query->getFirstRow();

        if($row!=null){
            $DBPass = $row->memberPassword;
            $MemberKey = $row->memberKey;
            $passwd = md5($passwd . $MemberKey);

            if($passwd==$DBPass){
                return true;
            }else{
                return false;
            }

        }else{
            return false;
        }
    }

    public function create_user($email, $passwd, $fullName, $roleID = 2)
    {
        $db = db_connect();
        $sql = "SELECT memberID from MemberLogin where memberemail = ? and roleID = 2";
        $query = $db->query($sql, [$email]);
        $row = $query->getFirstRow();

        if ($row != null) {
            return false;
        }

        $memberKey = sprintf('%04X%04X%04X%04X%04X%04X%04X%04X', mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(16384, 20479), mt_rand(32768, 49151), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535));
        $passwd = md5($passwd . $memberKey);

        $sql = "Insert into memberLogin (memberEmail, memberPassword, memberName, memberKey, roleID) VALUES (?, ?, ?, ?, ?)";
        $db->query($sql, [$email, $passwd, $fullName, $memberKey, $roleID,]);
        if ($db->affectedRows() > 0) {
            return true;
        } else {
            return false;
        }
    }
}


