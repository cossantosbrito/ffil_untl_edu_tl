<?php
include_once dirname(__FILE__).'/DbConnect.php';

class Student_Graph {
    private $con;

    function __construct(){
        $db = new DbConnect();
        $this->con = $db->connect();
    }

    function viewStudent() {   
        $query = mysqli_query($this->con, "SELECT period, SUM(male) as male, SUM(female) as female FROM t_student GROUP BY period ORDER BY period DESC") or die(mysqli_error($this->con));
        $data = array();
        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }
        return $data;
    }
}

class Alumni_Graph {
    private $con;

    function __construct(){
        $db = new DbConnect();
        $this->con = $db->connect();
    }

    function viewAlumni() {   
        $query = mysqli_query($this->con, "SELECT period, SUM(male) as male, SUM(female) as female FROM t_alumni GROUP BY period ORDER BY period DESC") or die(mysqli_error($this->con));
        $data = array();
        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }
        return $data;
    }
}

class Staff_Graph{
    private $con;

    function __construct(){
        $db = new DbConnect();
        $this->con = $db->connect();
    }

    function viewStaff() {   
        $query = mysqli_query($this->con, "SELECT c.name, COUNT(a.municipality_id) as count FROM t_staff a, t_staff_position b, t_municipality c WHERE b.position_id <> 9 AND a.id = b.staff_id AND c.id = a.municipality_id GROUP BY a.municipality_id;") or die(mysqli_error($this->con));
        $data = array();
        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }
        return $data;
    }

    function viewStaffPositions() {   
        $query = mysqli_query($this->con, "SELECT b.name_pt as position, COUNT(a.position_id) as count_p FROM t_staff_position a, t_position b WHERE a.position_id <> 9 AND b.id=a.position_id  GROUP BY position_id") or die(mysqli_error($this->con));
        $data = array();
        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }
        return $data;
    }
    
    function viewStaffEducationLevels() {   
        $query = mysqli_query($this->con, "
            SELECT 
                b.name_pt AS edu_level, 
                COUNT(a.level_id) AS count_l
            FROM 
                t_staff_academic a
            JOIN 
                t_academic_level b ON b.id = a.level_id
            WHERE 
                a.end_date = (
                    SELECT MAX(end_date)
                    FROM t_staff_academic a2
                    WHERE a2.staff_id = a.staff_id
                )
            GROUP BY 
                b.name_pt;
        ");
        
        if (!$query) {
            error_log("SQL Error: " . mysqli_error($this->con));
            return false;
        }
        
        $data = array();
        while ($row = mysqli_fetch_assoc($query)) {
            $data[] = $row;
        }
        return $data;
    }

}

?>