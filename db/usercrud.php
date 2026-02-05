<?php

$DEBUG = false;
if ($DEBUG) {
    echo "<h1 class='text-center text-success'>defining usercrud...</h1>";

    ini_set('display_errors', 'on');
    error_reporting(E_ALL);
}

class usercrud
{
    // private database object
    private $db;

    // constructor to initialize private variable to the database connection
    public function __construct($conn)
    {
        $this->db = $conn;
    }

    public function insertUser($givenname, $familyname, $dob, $email, $phone, $username, $plaintext_password)
    {
        $DEBUG = false;
        if ($DEBUG) {
            echo "<h1 class='text-center text-danger'>username:".$username."</h1>";
        }
        try {
            $result = $this->getUserbyUsername($username);
            if ($result['num'] > 0) {
                // There is already at least 1 usercrud by that username, so do nothing
                if ($DEBUG) {
                    echo "<h1 class='text-center text-warning'>sql:".'There is already at least 1 usercrud by that username, so do nothing'."</h1>";
                }
                return false;
            } else {
                $hashed_password = password_hash($plaintext_password, PASSWORD_DEFAULT); // Hash the password using the default hash

                // Check if there are any users. If not, make this current user the admin. All other users are "reviewers" and have limited privileges
                $users = $this->getUsers();
                if ($users->rowCount() == 0) {
                    $role_id = 2;
                } else {
                    $role_id = 1;
                }

                $sql = 'INSERT INTO `users`(`username`, `password`, `givenname`, `familyname`, `dateofbirth`, `emailaddress`, `contactnumber`, `role_id`) VALUES (:username,:password,:givenname,:familyname,:dateofbirth,:emailaddress,:contactnumber,:role_id)';
                if ($DEBUG) {
                    echo "<h1 class='text-center text-success'>sql:" . $sql."</h1>";
                    // echo "<h2>$username, $hashed_password, $givenname, $familyname, $dob, $email, $phone, $role_id</h2>";
                }
                $stmt = $this->db->prepare($sql);

                $stmt->bindparam(':username', $username);
                $stmt->bindparam(':password', $hashed_password);
                $stmt->bindparam(':givenname', $givenname);
                $stmt->bindparam(':familyname', $familyname);
                $stmt->bindparam(':dateofbirth', $dob);
                $stmt->bindparam(':emailaddress', $email);
                $stmt->bindparam(':contactnumber', $phone);
                $stmt->bindparam(':role_id', $role_id);
                if ($DEBUG) {
                    echo "<h1 class='text-center text-success'>calling execute...</h1>";
                }
                $stmt->execute();
                if ($DEBUG) {
                    echo "<h1 class='text-center text-success'>execute finished</h1>";
                }
                return true;
            }
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
        return false;
    }

    public function getUser($username, $plaintext_password)
    {
        $DEBUG = false;
        if ($DEBUG) {
            echo "<h1 class='text-center text-success'>getUser called</h1>";
        }

        $sql = "SELECT * FROM `users` u inner join `roles` r on u.role_id = r.role_id WHERE username = :username;";
        if ($DEBUG) {
            echo "<h1 class='text-center text-success'>sql:".$sql."</h1>";
        }
        try {
            $stmt = $this->db->prepare($sql);
            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>".'$stmt = $this->db->prepare($sql); is done'."</h1>";
            }
            $stmt->bindparam(':username', $username);
            $stmt->execute();
            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>".'$stmt->execute(); is done'."</h1>";
            }
            $result = $stmt->fetch();
            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>".'$result = $stmt->fetch(); is done'."</h1>";
            }
            if (isset($result) && is_array($result)) {
                $hash = $result['password'];
                if (isset($hash) && is_string($hash)) {
                    // TODO: Verify the hash against the password entered using PHP's password_verify function
                    $verify = password_verify($plaintext_password, $hash);

                    // Print the result depending if they match
                    if ($verify) {
                        if ($DEBUG) {
                            echo "<h1 class='text-center text-success'>Password Verified!</h1>";
                            echo '<h2>$result[\'user_id\']'.$result['user_id']."</h2>";
                        }
                    } else {
                        if ($DEBUG) {
                            echo "<h1 class='text-center text-danger'>An error occured: Incorrect Password! $verify $hash </h1>";
                        }
                        return false;
                    }
                } else {
                    if ($DEBUG) {
                        echo "<h1 class='text-center text-danger'>An error occured: hashed password is not a string but:'.$hash.'</h1>";
                    }
                    return false;
                }
            } else {
                if ($DEBUG) {
                    echo "<h1 class='text-center text-danger'>An error occured: result is not an array but:'.$result.'</h1>";
                }
                return false;
            }
        } catch (PDOException $e) {
            if ($DEBUG) {
                echo "<h1 class='text-center text-danger'>An error occured:'.$e->getMessage().'</h1>";
            }
            return false;
        }
        return $result;
    }

    public function getUserbyUsername($username)
    {
        if ($DEBUG) {
            echo "<h1 class='text-center text-success'>getUser called</h1>";
        }
        $sql = "SELECT count(*) as num FROM `users` WHERE username = :username;";
        if ($DEBUG) {
            echo "<h1 class='text-center text-success'>sql:".$sql."</h1>";
        }
        try {
            $stmt = $this->db->prepare($sql);
            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>".'$stmt = $this->db->prepare($sql); is done'."</h1>";
            }
            $stmt->bindparam(':username', $username);
            $stmt->execute();
            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>".'$stmt->execute(); is done'."</h1>";
            }
            $result = $stmt->fetch();
            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>".'$result = $stmt->fetch(); is done'."</h1>";
            }
        } catch (PDOException $e) {
            if ($DEBUG) {
                echo "<h1 class='text-center text-danger'>An error occured:'.$e->getMessage().'</h1>";
            }
            return false;
        }
        return $result;
    }
    // function to get all the records from the users database table
    public function getUsers()
    {
        $DEBUG = false;
        if ($DEBUG) {
            echo "<h1 class='text-center text-success'>getUsers called</h1>";
        }
        $sql = "SELECT * FROM `users` u inner join `roles` r on u.role_id = r.role_id;";
        if ($DEBUG) {
            echo "<h1 class='text-center text-success'>sql:".$sql."</h1>";
        }
        try {
            $result = $this->db->query($sql);

            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>".'$result = $this->db->query($sql); is done'."</h1>";
            }
        } catch (PDOException $e) {
            if ($DEBUG) {
                echo "<h1 class='text-center text-danger'>An error occured:'.$e->getMessage().'</h1>";
            }
            return false;
        }
        return $result;
    }

    // function to get all the info on a user by user_id
    public function getUserDetails($id)
    {
        $DEBUG = false;
        if ($DEBUG) {
            echo "<h1 class='text-center text-success'>getUserDetails called</h1>";
        }
        $sql = "SELECT * FROM `users` u inner join `roles` r on u.role_id = r.role_id WHERE user_id = :id;";
        if ($DEBUG) {
            echo "<h1 class='text-center text-success'>sql:".$sql."</h1>";
        }
        try {
            $stmt = $this->db->prepare($sql);
            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>".'$stmt = $this->db->prepare($sql); is done'."</h1>";
            }
            $stmt->bindparam(':id', $id);
            $stmt->execute();
            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>".'$stmt->execute(); is done'."</h1>";
            }
            $result = $stmt->fetch();
            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>".'$result = $stmt->fetch(); is done'."</h1>";
            }
        } catch (PDOException $e) {
            if ($DEBUG) {
                echo "<h1 class='text-center text-danger'>An error occured:'.$e->getMessage().'</h1>";
            }
            return false;
        }
        return $result;
    }
    // function to get all the records from the roles database
    public function getRoles()
    {
        $DEBUG = false;
        if ($DEBUG) {
            echo "<h1 class='text-center text-success'>getRoles called</h1>";
        }
        $sql = "SELECT * FROM `roles`;";
        if ($DEBUG) {
            echo "<h1 class='text-center text-success'>sql:".$sql."</h1>";
        }
        try {
            $result = $this->db->query($sql);

            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>".'$result = $this->db->query($sql); is done'."</h1>";
            }
        } catch (PDOException $e) {
            if ($DEBUG) {
                echo "<h1 class='text-center text-danger'>An error occured:'.$e->getMessage().'</h1>";
            }
            return false;
        }
        return $result;
    }

    public function editUser($user_id, $givenname, $familyname, $dob, $email, $contactnumber, $role_id)
    {
        $DEBUG = false;
        try {
            $sql = "UPDATE `users` SET `givenname`=:givenname,`familyname`=:familyname,`dateofbirth`=:dob,`emailaddress`=:email,`contactnumber`=:contactnumber,`role_id`=:role_id WHERE user_id=:user_id";
            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>sql:".$sql."</h1>";
            }
            $stmt = $this->db->prepare($sql);

            $stmt->bindparam(':user_id', $user_id);
            $stmt->bindparam(':givenname', $givenname);
            $stmt->bindparam(':familyname', $familyname);
            $stmt->bindparam(':dob', $dob);
            $stmt->bindparam(':email', $email);
            $stmt->bindparam(':contactnumber', $contactnumber);
            $stmt->bindparam(':role_id', $role_id);
            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>calling execute...</h1>";
            }
            $stmt->execute();
            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>execute finished</h1>";
            }
            return true;
        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    public function deleteUser($id)
    {
        $DEBUG = false;
        if ($DEBUG) {
            echo "<h1 class='text-center text-success'>deleteUser called</h1>";
        }
        $sql = "DELETE FROM `users` WHERE user_id = :id;";
        if ($DEBUG) {
            echo "<h1 class='text-center text-success'>sql:".$sql."</h1>";
        }
        try {
            $stmt = $this->db->prepare($sql);
            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>".'$stmt = $this->db->prepare($sql); is done'."</h1>";
            }
            $stmt->bindparam(':id', $id);
            $stmt->execute();
            if ($DEBUG) {
                echo "<h1 class='text-center text-success'>".'$stmt->execute(); is done'."</h1>";
            }
            return true;
        } catch (PDOException $e) {
            if ($DEBUG) {
                echo "<h1 class='text-center text-danger'>An error occured:".$e->getMessage().'</h1>';
            }
            return false;
        }
        return false;
    }
}
