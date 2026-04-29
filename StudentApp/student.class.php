<?php
class Student{
    public $id;
    public $name;
    public $address;

    public function __construct($_id, $_name, $_address)
    {
        $this->id = $_id;
        $this->name = $_name;
        $this->address = $_address;
    }

    public function save(){
        $data = "$this->id, $this->name, $this->address";
        if(file_exists("studentdata.txt") && filesize("studentdata.txt") > 0) {
            $data = PHP_EOL . $data;
        }

        if(file_put_contents("studentdata.txt", $data, FILE_APPEND)){
            return true;
        
        } else {
            return false;
        }

    }

    public static function showStudent(){
        $data = file("studentdata.txt", FILE_SKIP_EMPTY_LINES | FILE_IGNORE_NEW_LINES);
        $html = "<table class='student-table'>";
        $html .= "<tr><th>ID</th><th>Name</th><th>Address</th><th>Action</th></tr>";
        foreach ($data as $key => $row){
            list($id,$name,$address) = explode(",", $row);
            $html .="<tr>
                        <td>{$id}</td>
                        <td>{$name}</td>
                        <td>{$address}</td>
                        <td>
                            <button class='action-btn'>Edit</button>
                            <button class='action-btn'><a href='StudentApp.php?id={$id}'>Delete</a></button>
                        </td>
                    </tr>";

        }
        $html .= "</table>";
        return $html;

    }


    public static function delete($_id){
        $data = file("studentdata.txt");
        $student = "";
        foreach($data as $key => $value){
            list($id)= explode(",", $value);
            if($id != $_id){
                $student .= $value;
            }
        }
        file_put_contents("studentdata.txt", $student);
        return true;
    }
}


?>