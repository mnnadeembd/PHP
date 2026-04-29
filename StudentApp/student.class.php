<?php
class Student
{
    public $id;
    public $name;
    public $address;

    public function __construct($_id, $_name, $_address)
    {
        $this->id = $_id;
        $this->name = $_name;
        $this->address = $_address;
    }

    public function save()
    {
        $data = "$this->id, $this->name, $this->address";
        if (file_exists("studentdata.txt") && filesize("studentdata.txt") > 0) {
            $data = PHP_EOL . $data;
        }

        if (file_put_contents("studentdata.txt", $data, FILE_APPEND)) {
            return true;
        } else {
            return false;
        }
    }

    public static function showStudent()
    {
        $html = "";
        if (file_exists("studentdata.txt")) {
            $data = file("studentdata.txt", FILE_SKIP_EMPTY_LINES | FILE_IGNORE_NEW_LINES);
        } else {
            $data = [];
        }

        if (empty($data)) {
            return "<h3 style='color:red;'>Data not found</h3>";
        }

        $html .= "<table class='student-table'>";
        $html .= "<tr><th>ID</th><th>Name</th><th>Address</th><th>Action</th></tr>";

        foreach ($data as $row) {

            $parts = explode(",", trim($row));

            if (count($parts) < 3) {
                continue;
            }

            list($id, $name, $address) = $parts;

            $html .= "<tr>
                    <td>{$id}</td>
                    <td>{$name}</td>
                    <td>{$address}</td>
                    <td>
                        <a href='StudentApp.php?EditId={$id}' class='action-btn'>Edit</a>
                        <a href='StudentApp.php?id={$id}' class='action-btn'>Delete</a>
                    </td>
                  </tr>";
        }

        $html .= "</table>";

        return $html;
    }


    public static function delete($_id)
    {
        $data = file("studentdata.txt");
        $student = "";
        foreach ($data as $key => $value) {
            list($id) = explode(",", $value);
            if ($id != $_id) {
                $student .= $value;
            }
        }
        file_put_contents("studentdata.txt", $student);
        return true;
    }


    public static function search($_id)
    {
        $data = file("studentdata.txt");
        $student = null;
        foreach ($data as $key => $value) {
            list($id, $name, $address) = explode(",", $value);
            if ($id == $_id) {
                $student = ["id" => $id, "name" => $name, "address" => $address];
                break;
            }
        }
        return $student;
    }


    public function update()
    {
        $data = file("studentdata.txt");
        $student = "";
        foreach ($data as $key => $value) {
            list($id) = explode(",", $value);
            if ($this->id == $id) {
                $student .= $this->id . "," . $this->name . "," . $this->address . PHP_EOL;
            } else {
                $student .= $value;
            }
        }
        file_put_contents("studentdata.txt", $student);
        return true;
    }
}
