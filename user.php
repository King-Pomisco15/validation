<?php
class User
{

    private $errors = array();
    // This is the constructor function that will be called when the class is instantiated

    public function signup($POST)
    {
        // $POST is an array of the form data submitted from the form. Note: We are using $POST because $_POST is a superglobal and we are not allowed to use it directly in the class.
        // This function will handle the signup logic, such as validating the input and saving the user
        // We will validate the data here and return an error array if there are any issues
        foreach ($POST as $key => $value) {
            // Validating Username
            if ($key == "username") {
                if (trim($value) == "") {
                    $this->errors[] = "Please enter a valid username";
                }
            }
            // Validating Email
            if ($key == "email") {

                if (trim($value) == "") {
                    $this->errors[] = "Enter an email";
                }
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[] = "Please enter a valid email";
                }
                //Password
                if ($key == "password") {

                    if (trim($value) == "") {
                        $this->errors[] = "Please enter a valid password";
                    }
                    if (strlen($value) < 4) {
                        $this->errors[] = "Password must be at least 6 characters long";
                    }
                }

                $DB = new Database();
                //save to database

                // check if email is repeated 
                $data = array();
                $data['email'] = $POST['email'];
                $query = "select * from users where email = :email limit 1";
                $result = $DB->read($query, $data);
                if ($result) {
                    $this->errors[] = "That email is already registered";
                }
                if (count($this->errors) == 0) {
                    $query = "insert into users (username,email,password,date) values (:username,:email,:password,:date)";
                    $data = array();
                    $data['username'] = $POST['username'];
                    $data['email'] = $POST['email'];
                    $data['password'] = $POST['password'];
                    $data['date'] = date("Y-m-d H:i:s");

                    $result = $DB->write($query, $data);
                    if (!$result) {
                        $this->errors[] = "Your Data could not be saved";
                    }
                }
                return $this->errors;
            }
        }
    }
}
