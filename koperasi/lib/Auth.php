<?php
class Auth
{
    private $db;
    public function __construct($db)
    {
        $this->db = $db;
    }
    public function login($username, $password)
    {
        $u = $this->db->escape($username);
        $sql = "SELECT p.*, l.level_name FROM petugas p JOIN level l ON p.id_level=l.id_level WHERE p.username='" . $u . "' LIMIT 1";
        $res = $this->db->query($sql);
        if ($res && $res->num_rows == 1) {
            $row = $res->fetch_assoc();
            // password compare (support plain or md5 legacy)
            if (password_verify($password, $row['password']) || md5($password) == $row['password']) {
                return $row;
            }
        }
        return false;
    }
}
