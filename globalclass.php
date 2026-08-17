<!-- global variable inside the class -->
<?php
//outside
$univ = "Mapua University";

class University
{
    public $univ;
    public $course;

    function call_global_variable()
    {
        global $univ;
        echo $univ;
    }

    function set_details($course)
    {
        $this->course = $course;
    }

    function get_details()
    {
        echo "Class Property Value: {$this->course}<br>";
    }
}

$student = new University();
$student->set_details("Computer Science");
$student->get_details();
echo "Global Variable Accessed Inside Method: ";
$student->call_global_variable();
?>